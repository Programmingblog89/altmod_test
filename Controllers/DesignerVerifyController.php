<?php
namespace Controllers;

use Models\Designer;
use Models\OTP;
use Models\Setting;

class DesignerVerifyController extends Controller {

    private $designerModel;
    private $otpModel;
    private $settingModel;

    public function __construct() {
        $this->designerModel = new Designer();
        $this->otpModel      = new OTP();
        $this->settingModel  = new Setting();
    }

    // ── Auth guard ────────────────────────────────────────────────────────────
    private function getDesigner(): ?array {
        if (!isset($_SESSION['designer_id'])) {
            $this->redirect('/designer/login');
            return null;
        }
        $designer = $this->designerModel->find((int)$_SESSION['designer_id']);
        if (!$designer) {
            $this->redirect('/designer/login');
            return null;
        }
        return $designer;
    }

    // =========================================================================
    // EMAIL VERIFICATION
    // =========================================================================

    /**
     * Send verification email
     * GET /designer/verify/email/send
     */
    public function sendEmailVerification() {
        $designer = $this->getDesigner();
        if (!$designer) return;

        if ((int)$designer['email_verified'] === 1) {
            $_SESSION['success'] = 'Your email is already verified.';
            $this->redirect('/designer/dashboard');
            return;
        }

        // Rate limit: don't resend if token was created < 2 minutes ago
        if (!empty($designer['email_verify_token_exp'])) {
            $expTime     = strtotime($designer['email_verify_token_exp']);
            $tokenWindow = $expTime - (24 * 3600); // token was created at exp - 24h
            if (time() - $tokenWindow < 120) {
                $_SESSION['error'] = 'Please wait a moment before requesting another verification email.';
                $this->redirect('/designer/dashboard');
                return;
            }
        }

        $token    = bin2hex(random_bytes(32));
        $settings = $this->settingModel->getAllAsArray();
        $siteName = $settings['site_name'] ?? 'ALTmod';

        $this->designerModel->setEmailVerifyToken((int)$designer['id'], $token);

        $verifyUrl    = BASE_URL . '/designer/verify/email/' . $token;
        $designerName = $designer['first_name'] . ' ' . $designer['last_name'];

        // Build email HTML
        $htmlBody = '<!DOCTYPE html><html><body style="font-family:sans-serif;background:#f5f5f5;padding:20px;">
        <div style="max-width:500px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;">
            <div style="background:#1a1a1a;padding:24px;text-align:center;">
                <h2 style="color:#c9a96e;margin:0;">' . htmlspecialchars($siteName) . '</h2>
            </div>
            <div style="padding:32px;">
                <h3 style="color:#1a1a1a;">Verify Your Email Address</h3>
                <p style="color:#555;">Hi ' . htmlspecialchars($designerName) . ',</p>
                <p style="color:#555;">Please click the button below to verify your email address. This link expires in 24 hours.</p>
                <div style="text-align:center;margin:32px 0;">
                    <a href="' . $verifyUrl . '"
                       style="background:#c9a96e;color:#fff;padding:14px 32px;border-radius:8px;
                              text-decoration:none;font-weight:700;font-size:1rem;">
                        Verify Email Address
                    </a>
                </div>
                <p style="color:#999;font-size:.82rem;">
                    Or copy this link: <a href="' . $verifyUrl . '">' . $verifyUrl . '</a>
                </p>
                <p style="color:#999;font-size:.78rem;">
                    If you did not request this, please ignore this email.
                </p>
            </div>
        </div></body></html>';

        sendEmail(
            $designer['email'],
            $designerName,
            'Verify your email — ' . $siteName,
            $htmlBody
        );

        $_SESSION['success'] = 'Verification email sent to ' . $designer['email'] . '. Please check your inbox (and spam folder).';
        $this->redirect('/designer/dashboard');
    }

    /**
     * Handle email verify link click
     * GET /designer/verify/email/{token}
     */
    public function verifyEmail($token) {
        $designer = $this->designerModel->findByEmailVerifyToken($token);

        if (!$designer) {
            $_SESSION['error'] = 'This verification link is invalid or has expired. Please request a new one.';
            $this->redirect('/designer/dashboard');
            return;
        }

        $this->designerModel->markEmailVerified((int)$designer['id']);

        // Update session if this is the logged-in designer
        if (isset($_SESSION['designer_id']) && (int)$_SESSION['designer_id'] === (int)$designer['id']) {
            $_SESSION['success'] = 'Email verified successfully! ✅';
        } else {
            // Log them in or just redirect to login
            $_SESSION['success'] = 'Email verified! Please log in to continue.';
            $this->redirect('/designer/login');
            return;
        }

        $this->redirect('/designer/dashboard');
    }

    // =========================================================================
    // PHONE / OTP VERIFICATION
    // =========================================================================

    /**
     * Show phone verification page
     * GET /designer/verify/phone
     */
    public function showPhoneVerify() {
        $designer = $this->getDesigner();
        if (!$designer) return;

        if ((int)$designer['phone_verified'] === 1) {
            $_SESSION['success'] = 'Your phone is already verified.';
            $this->redirect('/designer/dashboard');
            return;
        }

        $settings = $this->settingModel->getAllAsArray();
        $this->view('designer/verify/phone', [
            'designer' => $designer,
            'settings' => $settings,
        ]);
    }

    /**
     * Send OTP via MessageCentral
     * POST /designer/verify/phone/send  (AJAX → JSON)
     */
    public function sendPhoneOTP() {
        header('Content-Type: application/json');

        $designer = $this->getDesigner();
        if (!$designer) {
            echo json_encode(['success' => false, 'message' => 'Not logged in']);
            exit;
        }

        if ((int)$designer['phone_verified'] === 1) {
            echo json_encode(['success' => false, 'message' => 'Phone already verified']);
            exit;
        }

        try {
            $mobile = $designer['personal_contact'];

            // Clean mobile number — remove +91 or 0 prefix, keep 10 digits
            $mobile = preg_replace('/\D/', '', $mobile);
            if (strlen($mobile) === 11 && $mobile[0] === '0') {
                $mobile = substr($mobile, 1);
            }
            if (strlen($mobile) === 12 && substr($mobile, 0, 2) === '91') {
                $mobile = substr($mobile, 2);
            }

            if (strlen($mobile) !== 10) {
                echo json_encode(['success' => false, 'message' => 'Invalid mobile number on your account: ' . $designer['personal_contact']]);
                exit;
            }

            // Generate OTP in DB
            $otpCode = $this->otpModel->generateOTP($mobile, 'phone_verify');

            // Send via MessageCentral
            $sent = $this->sendViaMC($mobile, $otpCode);

            if (!$sent) {
                echo json_encode(['success' => false, 'message' => 'Failed to send OTP. Please try again.']);
                exit;
            }

            echo json_encode([
                'success' => true,
                'message' => 'OTP sent to ' . substr($mobile, 0, 5) . 'XXXXX',
                'mobile'  => $mobile,
            ]);

        } catch (\Throwable $e) {
            error_log('sendPhoneOTP error: ' . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
        exit;
    }

    /**
     * Verify the OTP entered by designer
     * POST /designer/verify/phone/verify  (AJAX → JSON)
     */
    public function verifyPhoneOTP() {
        header('Content-Type: application/json');

        $designer = $this->getDesigner();
        if (!$designer) {
            echo json_encode(['success' => false, 'message' => 'Not logged in']);
            exit;
        }

        try {
            $otpCode = trim($this->input('otp_code') ?? '');
            $mobile  = preg_replace('/\D/', '', $designer['personal_contact']);

            if (strlen($mobile) === 11 && $mobile[0] === '0') $mobile = substr($mobile, 1);
            if (strlen($mobile) === 12 && substr($mobile, 0, 2) === '91') $mobile = substr($mobile, 2);

            if (empty($otpCode)) {
                echo json_encode(['success' => false, 'message' => 'Please enter the OTP']);
                exit;
            }

            $verified = $this->otpModel->verifyOTP($mobile, $otpCode, 'phone_verify');

            if (!$verified) {
                echo json_encode(['success' => false, 'message' => 'Invalid or expired OTP. Please try again.']);
                exit;
            }

            $this->designerModel->markPhoneVerified((int)$designer['id']);

            echo json_encode([
                'success'  => true,
                'message'  => 'Phone number verified successfully! ✅',
                'redirect' => BASE_URL . '/designer/dashboard',
            ]);

        } catch (\Throwable $e) {
            error_log('verifyPhoneOTP error: ' . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
        exit;
    }

    // =========================================================================
    // MessageCentral SMS helper
    // =========================================================================

    private function sendViaMC(string $mobile, string $otpCode): bool {
        try {
            // ── Step 1: Get auth token ────────────────────────────────────────
            $customerId = defined('MC_CUSTOMER_ID') ? MC_CUSTOMER_ID : ($_ENV['MC_CUSTOMER_ID'] ?? '');
            $key        = defined('MC_API_KEY')     ? MC_API_KEY     : ($_ENV['MC_API_KEY']     ?? '');

            if (empty($customerId) || empty($key)) {
                error_log('MessageCentral: MC_CUSTOMER_ID or MC_API_KEY not configured');
                return false;
            }

            $authUrl = 'https://cpaas.messagecentral.com/auth/v1/authentication/token'
                     . '?customerId=' . urlencode($customerId)
                     . '&key=' . urlencode(base64_encode($key))
                     . '&scope=NEW'
                     . '&country=91'
                     . '&email=' . urlencode($customerId);

            $ch = curl_init($authUrl);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 10,
            ]);
            $authResponse = curl_exec($ch);
            curl_close($ch);

            $authData = json_decode($authResponse, true);
            $token    = $authData['token'] ?? null;

            if (!$token) {
                error_log('MessageCentral: Failed to get auth token. Response: ' . $authResponse);
                return false;
            }

            // ── Step 2: Send OTP ──────────────────────────────────────────────
            $message = 'Your ALTmod verification OTP is: ' . $otpCode . '. Valid for 10 minutes. Do not share this.';

            $smsUrl = 'https://cpaas.messagecentral.com/verification/v3/send'
                    . '?countryCode=91'
                    . '&customerId=' . urlencode($customerId)
                    . '&flowType=SMS'
                    . '&mobileNumber=' . urlencode($mobile);

            $ch = curl_init($smsUrl);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 10,
                CURLOPT_HTTPHEADER     => [
                    'authToken: ' . $token,
                    'Content-Type: application/json',
                ],
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => json_encode(['message' => $message]),
            ]);
            $smsResponse = curl_exec($ch);
            $httpCode    = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            error_log('MessageCentral SMS response (' . $httpCode . '): ' . $smsResponse);

            return $httpCode >= 200 && $httpCode < 300;

        } catch (\Throwable $e) {
            error_log('MessageCentral sendViaMC error: ' . $e->getMessage());
            return false;
        }
    }
}
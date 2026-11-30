<?php
namespace Services;

class SMSService
{
    private $accountSid;
    private $authToken;
    private $verifySid;
    private $devMode;
    private $otpLength = 6;

    public function __construct()
    {
        $this->accountSid = $_ENV['TWILIO_ACCOUNT_SID'] ?? '';
        $this->authToken  = $_ENV['TWILIO_AUTH_TOKEN']  ?? '';
        $this->verifySid  = $_ENV['TWILIO_VERIFY_SID']  ?? '';
        $this->devMode    = filter_var($_ENV['DEV_MODE'] ?? false, FILTER_VALIDATE_BOOLEAN);
    }

    /* ══════════════════════════════════════════════════════
       SEND OTP
    ══════════════════════════════════════════════════════ */
    public function sendOTP($mobile, $otp = null)
    {
        $mobile = $this->normalizeMobile($mobile);
        if (!$mobile) {
            return ['success' => false, 'message' => 'Invalid mobile number'];
        }

        if ($this->devMode || empty($this->accountSid) || empty($this->verifySid)) {
            return $this->sendOTPDev($mobile);
        }

        return $this->sendViaTwilioVerify($mobile);
    }

    /* ══════════════════════════════════════════════════════
       VALIDATE OTP — Twilio Verify server side check
    ══════════════════════════════════════════════════════ */
    public function validateOTP($mobile, $verificationId, $code)
    {
        $mobile = $this->normalizeMobile($mobile);

        if ($this->devMode || empty($this->accountSid) || empty($this->verifySid)) {
            return ['success' => true, 'message' => 'Dev mode'];
        }

        return $this->checkViaTwilioVerify($mobile, $code);
    }

    /* ══════════════════════════════════════════════════════
       TWILIO VERIFY — SEND (SMS Channel)
    ══════════════════════════════════════════════════════ */
    private function sendViaTwilioVerify($mobile)
    {
        try {
            $url = "https://verify.twilio.com/v2/Services/{$this->verifySid}/Verifications";

            // SMS channel use karo — kisi bhi number pe jaata hai
            $data = [
                'To'      => '+91' . $mobile,
                'Channel' => 'sms',   // 'whatsapp' nahi — 'sms' use karo
            ];

            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL            => $url,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => http_build_query($data),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_TIMEOUT        => 20,
                CURLOPT_USERPWD        => $this->accountSid . ':' . $this->authToken,
                CURLOPT_HTTPHEADER     => [
                    'Content-Type: application/x-www-form-urlencoded',
                ],
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr  = curl_error($ch);
            curl_close($ch);

            error_log("Twilio Verify Send HTTP $httpCode → $response");

            if ($curlErr) {
                error_log("Twilio cURL error: " . $curlErr);
                return ['success' => false, 'message' => 'Network error. Please try again.'];
            }

            $result = json_decode($response, true);

            // Success
            if ($httpCode === 201 && isset($result['sid']) && $result['status'] === 'pending') {
                return [
                    'success'        => true,
                    'message'        => 'OTP sent successfully',
                    'verificationId' => $result['sid'],
                ];
            }

            $errorMsg = $this->getTwilioErrorMessage(
                $result['code'] ?? 0,
                $result['message'] ?? ''
            );
            return ['success' => false, 'message' => $errorMsg];

        } catch (\Exception $e) {
            error_log("Twilio Verify Send exception: " . $e->getMessage());
            return ['success' => false, 'message' => 'OTP service error. Please try again.'];
        }
    }

    /* ══════════════════════════════════════════════════════
       TWILIO VERIFY — CHECK
    ══════════════════════════════════════════════════════ */
    private function checkViaTwilioVerify($mobile, $code)
    {
        try {
            $url = "https://verify.twilio.com/v2/Services/{$this->verifySid}/VerificationCheck";

            $data = [
                'To'   => '+91' . $mobile,
                'Code' => $code,
            ];

            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL            => $url,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => http_build_query($data),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_TIMEOUT        => 20,
                CURLOPT_USERPWD        => $this->accountSid . ':' . $this->authToken,
                CURLOPT_HTTPHEADER     => [
                    'Content-Type: application/x-www-form-urlencoded',
                ],
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr  = curl_error($ch);
            curl_close($ch);

            error_log("Twilio Verify Check HTTP $httpCode → $response");

            if ($curlErr) {
                return ['success' => false, 'message' => 'Network error. Please try again.'];
            }

            $result = json_decode($response, true);

            if ($httpCode === 200 && isset($result['status']) && $result['status'] === 'approved') {
                return ['success' => true, 'message' => 'OTP verified'];
            }

            if (isset($result['status']) && $result['status'] === 'pending') {
                return ['success' => false, 'message' => 'Incorrect OTP. Please try again.'];
            }

            $errorMsg = $this->getTwilioErrorMessage(
                $result['code'] ?? 0,
                $result['message'] ?? ''
            );
            return ['success' => false, 'message' => $errorMsg];

        } catch (\Exception $e) {
            error_log("Twilio Verify Check exception: " . $e->getMessage());
            return ['success' => false, 'message' => 'OTP verification error. Please try again.'];
        }
    }

    /* ══════════════════════════════════════════════════════
       TWILIO ERROR MESSAGES
    ══════════════════════════════════════════════════════ */
    private function getTwilioErrorMessage($code, $defaultMsg = '')
    {
        $errors = [
            20003 => 'Authentication failed. Please contact support.',
            20404 => 'OTP service not configured. Please contact support.',
            60200 => 'Invalid mobile number.',
            60202 => 'Maximum OTP attempts exceeded. Please try after 10 minutes.',
            60203 => 'Maximum send attempts reached. Please try after 10 minutes.',
            60212 => 'Too many requests. Please wait and try again.',
            60410 => 'OTP expired. Please request a new one.',
        ];

        return $errors[$code] ?? ($defaultMsg ?: 'Something went wrong. Please try again.');
    }

    /* ══════════════════════════════════════════════════════
       DEV MODE
    ══════════════════════════════════════════════════════ */
    private function sendOTPDev($mobile)
    {
        $otp     = str_pad(rand(1000, 9999), $this->otpLength, '0', STR_PAD_LEFT);
        $logDir  = dirname(__DIR__) . '/logs';
        $logFile = $logDir . '/sms-otp.log';

        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        $msg = sprintf(
            "[%s] Mobile: +91%s | OTP: %s\n",
            date('Y-m-d H:i:s'),
            $mobile,
            $otp
        );
        file_put_contents($logFile, $msg, FILE_APPEND | LOCK_EX);
        error_log("DEV OTP → +91{$mobile}: {$otp}");

        return [
            'success'        => true,
            'message'        => 'OTP sent (DEV mode)',
            'dev_otp'        => $otp,
            'verificationId' => 'DEV-' . time(),
        ];
    }

    /* ══════════════════════════════════════════════════════
       HELPER
    ══════════════════════════════════════════════════════ */
    private function normalizeMobile($mobile)
    {
        $mobile = preg_replace('/[^0-9]/', '', $mobile);
        if (strlen($mobile) === 12 && substr($mobile, 0, 2) === '91') {
            $mobile = substr($mobile, 2);
        }
        return preg_match('/^[6-9]\d{9}$/', $mobile) ? $mobile : null;
    }
}
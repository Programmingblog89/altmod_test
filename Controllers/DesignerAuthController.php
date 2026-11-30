<?php
namespace Controllers;

use Models\Designer;
use Models\DesignerOnboarding;
use Models\Setting;

class DesignerAuthController extends Controller {

    private $designerModel;
    private $onboardingModel;
    private $settingModel;

    public function __construct() {
        $this->designerModel   = new Designer();
        $this->onboardingModel = new DesignerOnboarding();
        $this->settingModel    = new Setting();
    }

    // ----------------------------------------------------------------
    // Show Login
    // ----------------------------------------------------------------
    public function showLogin() {
        if (isset($_SESSION['designer_id'])) {
            $this->redirect('/designer/dashboard');
            return;
        }
        $settings = $this->settingModel->getAllAsArray();
        $this->view('designer/auth/login', ['settings' => $settings]);
    }

    // ----------------------------------------------------------------
    // Login POST
    // ----------------------------------------------------------------
    public function login() {
        try {
            $email    = trim($this->input('email'));
            $password = $this->input('password');

            if (empty($email) || empty($password)) {
                $_SESSION['error'] = 'Email and password are required';
                $this->redirect('/designer/login');
                return;
            }

            $designer = $this->designerModel->findByEmail($email);

            if (!$designer) {
                $_SESSION['error'] = 'Invalid email or password';
                $this->redirect('/designer/login');
                return;
            }

            if ($designer['status'] !== 'approved') {
                $_SESSION['error'] = $designer['status'] === 'pending'
                    ? 'Your application is under review.'
                    : 'Your application has been rejected. Please contact support.';
                $this->redirect('/designer/login');
                return;
            }

            if (!password_verify($password, $designer['password'])) {
                $_SESSION['error'] = 'Invalid email or password';
                $this->redirect('/designer/login');
                return;
            }

            $_SESSION['designer_id']    = (int) $designer['id'];
            $_SESSION['designer_name']  = $designer['first_name'] . ' ' . $designer['last_name'];
            $_SESSION['designer_email'] = $designer['email'];
            $_SESSION['role']           = 'designer';

            $_SESSION['success'] = 'Welcome back, ' . $designer['first_name'] . '!';
            $this->redirect('/designer/dashboard');

        } catch (\Exception $e) {
            error_log("Designer login error: " . $e->getMessage());
            $_SESSION['error'] = 'Login failed. Please try again.';
            $this->redirect('/designer/login');
        }
    }

    // ----------------------------------------------------------------
    // Logout
    // ----------------------------------------------------------------
     public function logout() {
        session_destroy();
        session_start();
        $_SESSION['success'] = 'Logged out successfully';
        $this->redirect('/designer/login');
    }

    // ----------------------------------------------------------------
    // Dashboard
    // ----------------------------------------------------------------
    public function dashboard() {
        if (!isset($_SESSION['designer_id'])) {
            $_SESSION['error'] = 'Please login first';
            $this->redirect('/designer/login');
            return;
        }

        // Load designer using model (no $this->db needed)
        $designer = $this->designerModel->find((int) $_SESSION['designer_id']);

        if (!$designer) {
            unset($_SESSION['designer_id'], $_SESSION['designer_name'],
                  $_SESSION['designer_email'], $_SESSION['role']);
            $_SESSION['error'] = 'Session expired. Please login again.';
            $this->redirect('/designer/login');
            return;
        }

        if ($designer['status'] !== 'approved') {
            $this->redirect('/designer/status');
            return;
        }

        $onboarding = $this->onboardingModel->getByDesigner($designer['id']);

        if (!$onboarding || $onboarding['onboarding_status'] !== 'completed') {
            if (!$onboarding) {
                $this->onboardingModel->initOnboarding($designer['id']);
            }
            $this->redirect('/designer/onboarding');
            return;
        }

        $settings     = $this->settingModel->getAllAsArray();
        // Get stats via models — no raw DB in controller
        $productStats = $this->designerModel->getProductStats($designer['id']);
        $orderStats   = $this->designerModel->getOrderStats($designer['id']);

        $this->view('designer/dashboard', [
            'designer'     => $designer,
            'onboarding'   => $onboarding,
            'settings'     => $settings,
            'productStats' => $productStats,
            'orderStats'   => $orderStats,
        ]);
    }

    // ----------------------------------------------------------------
    // Profile
    // ----------------------------------------------------------------
    public function profile() {
        if (!isset($_SESSION['designer_id'])) {
            $this->redirect('/designer/login');
            return;
        }
        $designer = $this->designerModel->find((int) $_SESSION['designer_id']);
        if (!$designer) {
            $this->redirect('/designer/login');
            return;
        }
        $settings = $this->settingModel->getAllAsArray();
        $this->view('designer/profile', [
            'designer' => $designer,
            'settings' => $settings,
        ]);
    }


    // ── Show Forgot Password form ─────────────────────────────────────────────
    public function showForgotPassword() {
        if (isset($_SESSION['designer_id'])) {
            $this->redirect('/designer/dashboard');
            return;
        }
        $settings = $this->settingModel->getAllAsArray();
        $this->view('designer/auth/forgot-password', ['settings' => $settings]);
    }

    // ── Handle Forgot Password POST ───────────────────────────────────────────
   public function forgotPassword() {
        $email = trim($this->input('email'));

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Please enter a valid email address.';
            $this->redirect('/designer/forgot-password');
            return;
        }

        $settings = $this->settingModel->getAllAsArray();
        $designer = $this->designerModel->findByEmail($email);

        // Always same message — prevents email enumeration
        if (!$designer || $designer['status'] !== 'approved') {
            $_SESSION['success'] = 'If that email exists in our system, a reset link has been sent.';
            $this->redirect('/designer/forgot-password');
            return;
        }

        $token = bin2hex(random_bytes(32));
        $this->designerModel->setResetToken($designer['id'], $token);

        $siteName     = $settings['site_name']  ?? 'ALTmod';
        $supportEmail = $settings['site_email'] ?? 'support@altmod.in';
        $resetUrl     = BASE_URL . '/designer/reset-password/' . $token;
        $designerName = $designer['first_name'] . ' ' . $designer['last_name'];

        // Render template from components folder
        $htmlBody = renderEmailTemplate('components/emails/password-reset', [
            'designerName' => $designerName,
            'resetUrl'     => $resetUrl,
            'siteName'     => $siteName,
            'supportEmail' => $supportEmail,
        ]);

        // Send via PHPMailer SMTP
        sendEmail(
            $designer['email'],
            $designerName,
            'Reset Your ' . $siteName . ' Designer Password',
            $htmlBody
        );

        $_SESSION['success'] = 'If that email exists in our system, a reset link has been sent. Check your inbox (and spam folder).';
        $this->redirect('/designer/forgot-password');
    }

    // ── Show Reset Password form ──────────────────────────────────────────────
    public function showResetPassword($token) {
        $designer = $this->designerModel->findByResetToken($token);

        if (!$designer) {
            $_SESSION['error'] = 'This reset link is invalid or has expired. Please request a new one.';
            $this->redirect('/designer/forgot-password');
            return;
        }

        $settings = $this->settingModel->getAllAsArray();
        $this->view('designer/auth/reset-password', [
            'settings' => $settings,
            'token'    => $token,
        ]);
    }

    // ── Handle Reset Password POST ────────────────────────────────────────────
    public function resetPassword() {
        $token    = trim($this->input('token'));
        $password = $this->input('password');
        $confirm  = $this->input('password_confirm');

        $designer = $this->designerModel->findByResetToken($token);

        if (!$designer) {
            $_SESSION['error'] = 'This reset link is invalid or has expired.';
            $this->redirect('/designer/forgot-password');
            return;
        }

        if (empty($password) || strlen($password) < 8) {
            $_SESSION['error'] = 'Password must be at least 8 characters.';
            $this->redirect('/designer/reset-password/' . $token);
            return;
        }

        if ($password !== $confirm) {
            $_SESSION['error'] = 'Passwords do not match.';
            $this->redirect('/designer/reset-password/' . $token);
            return;
        }

        $this->designerModel->updatePassword($designer['id'], $password);
        $this->designerModel->clearResetToken($designer['id']);

        $_SESSION['success'] = 'Password reset successfully! You can now log in with your new password.';
        $this->redirect('/designer/login');
    }

    public function showAadhaarResubmit() {
        if (!isset($_SESSION['designer_id'])) {
            $this->redirect('/designer/login');
            return;
        }

        $designer = $this->designerModel->find((int)$_SESSION['designer_id']);

        if (!$designer) {
            $this->redirect('/designer/login');
            return;
        }

        // Only show this page if Aadhaar was actually flagged
        if (empty($designer['aadhaar_flagged_at'])) {
            $this->redirect('/designer/dashboard');
            return;
        }

        $settings = $this->settingModel->getAllAsArray();
        $this->view('designer/aadhaar-resubmit', [
            'designer' => $designer,
            'settings' => $settings,
        ]);
    }


    public function resubmitAadhaar() {
        header('Content-Type: application/json');
        try {
            // Auth check
            if (!isset($_SESSION['designer_id'])) {
                echo json_encode(['success' => false, 'message' => 'Not logged in']);
                exit;
            }
    
            $designerId = (int)$_SESSION['designer_id'];
            $designer   = $this->designerModel->find($designerId);
    
            if (!$designer) {
                echo json_encode(['success' => false, 'message' => 'Designer not found']);
                exit;
            }
    
            // ── Validate Aadhaar number ───────────────────────────────────────
            $rawNumber = preg_replace('/\s+/', '', $this->input('aadhaar_number') ?? '');
    
            if (empty($rawNumber)) {
                echo json_encode(['success' => false, 'message' => 'Aadhaar number is required']);
                exit;
            }
    
            if (!preg_match('/^\d{12}$/', $rawNumber)) {
                echo json_encode(['success' => false, 'message' => 'Aadhaar number must be exactly 12 digits']);
                exit;
            }
    
            // ── Duplicate check (exclude self) ────────────────────────────────
            if ($this->designerModel->aadhaarExists($rawNumber, $designerId)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'This Aadhaar number is already registered with another account.'
                ]);
                exit;
            }
    
            // ── File validation ───────────────────────────────────────────────
            if (empty($_FILES['aadhaar_front']) || $_FILES['aadhaar_front']['error'] !== UPLOAD_ERR_OK) {
                $errCode = $_FILES['aadhaar_front']['error'] ?? 'missing';
                echo json_encode(['success' => false, 'message' => 'Aadhaar front image is required (error: ' . $errCode . ')']);
                exit;
            }
    
            if (empty($_FILES['aadhaar_back']) || $_FILES['aadhaar_back']['error'] !== UPLOAD_ERR_OK) {
                $errCode = $_FILES['aadhaar_back']['error'] ?? 'missing';
                echo json_encode(['success' => false, 'message' => 'Aadhaar back image is required (error: ' . $errCode . ')']);
                exit;
            }
    
            // ── Upload directory ──────────────────────────────────────────────
            $uploadDir = BASE_PATH . '/public/uploads/designers/' . $designerId . '/';
    
            if (!is_dir($uploadDir)) {
                if (!mkdir($uploadDir, 0755, true)) {
                    echo json_encode(['success' => false, 'message' => 'Failed to create upload directory']);
                    exit;
                }
            }
    
            $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
            $maxSize = 500 * 1024;
    
            // ── Upload front ──────────────────────────────────────────────────
            $frontFile = $_FILES['aadhaar_front'];
            if ($frontFile['size'] > $maxSize) {
                echo json_encode(['success' => false, 'message' => 'Front image exceeds 500 KB limit']);
                exit;
            }
            $frontExt = strtolower(pathinfo($frontFile['name'], PATHINFO_EXTENSION));
            if (!in_array($frontExt, $allowed)) {
                echo json_encode(['success' => false, 'message' => 'Front image must be JPG, PNG or PDF']);
                exit;
            }
            $frontFilename = 'aadhaar_front_' . time() . '_' . uniqid() . '.' . $frontExt;
            if (!move_uploaded_file($frontFile['tmp_name'], $uploadDir . $frontFilename)) {
                echo json_encode(['success' => false, 'message' => 'Failed to save front image. Check folder permissions.']);
                exit;
            }
            $frontPath = 'uploads/designers/' . $designerId . '/' . $frontFilename;
    
            // ── Upload back ───────────────────────────────────────────────────
            $backFile = $_FILES['aadhaar_back'];
            if ($backFile['size'] > $maxSize) {
                @unlink($uploadDir . $frontFilename); // clean up front
                echo json_encode(['success' => false, 'message' => 'Back image exceeds 500 KB limit']);
                exit;
            }
            $backExt = strtolower(pathinfo($backFile['name'], PATHINFO_EXTENSION));
            if (!in_array($backExt, $allowed)) {
                @unlink($uploadDir . $frontFilename);
                echo json_encode(['success' => false, 'message' => 'Back image must be JPG, PNG or PDF']);
                exit;
            }
            $backFilename = 'aadhaar_back_' . time() . '_' . uniqid() . '.' . $backExt;
            if (!move_uploaded_file($backFile['tmp_name'], $uploadDir . $backFilename)) {
                @unlink($uploadDir . $frontFilename);
                echo json_encode(['success' => false, 'message' => 'Failed to save back image. Check folder permissions.']);
                exit;
            }
            $backPath = 'uploads/designers/' . $designerId . '/' . $backFilename;
    
            // ── Delete old files ──────────────────────────────────────────────
            foreach (['aadhaar_front_file', 'aadhaar_back_file'] as $col) {
                if (!empty($designer[$col])) {
                    $old = BASE_PATH . '/public/' . $designer[$col];
                    if (file_exists($old)) {
                        @unlink($old);
                    }
                }
            }
    
            // ── Save to DB ────────────────────────────────────────────────────
            $this->designerModel->resubmitAadhaar($designerId, $rawNumber);
            $this->designerModel->updateAadhaarFiles($designerId, $frontPath, $backPath);
    
            echo json_encode([
                'success'  => true,
                'message'  => 'Aadhaar details re-submitted successfully! Admin will verify shortly.',
                'redirect' => BASE_URL . '/designer/dashboard',
            ]);
    
        } catch (\Throwable $e) {
            // Catch ANY error including fatal errors
            error_log('resubmitAadhaar error: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
            echo json_encode([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ]);
        }
    
        exit;
    }

    
    /**
     * Save a single Aadhaar file and return relative path.
     */
    private function saveAadhaarFile(array $file, string $dir, string $type, int $designerId, array $allowed, int $maxSize): string {
        if ($file['size'] > $maxSize) {
            throw new \Exception('File exceeds 500 KB limit');
        }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            throw new \Exception('Only JPG, PNG or PDF allowed for Aadhaar images');
        }
        $filename = $type . '_' . time() . '_' . uniqid() . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $dir . $filename)) {
            throw new \Exception('Failed to save ' . $type . ' image');
        }
        return 'uploads/designers/' . $designerId . '/' . $filename;
    }



}
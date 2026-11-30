<?php
namespace Controllers;

use Models\User;
use Models\OTP;
use Services\SMSService;
use Services\GoogleAuthService;
use Models\Setting;

class AuthController extends Controller
{
    private $userModel;
    private $otpModel;
    private $smsService;
    private $googleService;
    private $settingModel;

    public function __construct()
    {
        $this->userModel = new User();
        $this->otpModel = new OTP();
        $this->smsService = new SMSService();
        $this->googleService = new GoogleAuthService();
        $this->settingModel = new Setting();
    }

    /* ===================== AUTH PAGES ===================== */

    public function showLogin()
    {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/product');
        }

        $googleLoginUrl = '#';
        try {
            $googleLoginUrl = $this->googleService->getAuthUrl();
        } catch (\Exception $e) {}

        $settings = $this->settingModel->getAllAsArray();
        $this->view('auth/login', [
            'csrf_token' => $this->generateCsrf(),
            'google_login_url' => $googleLoginUrl,
            'settings' => $settings,
        ]);
    }

    public function showRegister()
    {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/product');
        }

        $googleLoginUrl = '#';
        try {
            $googleLoginUrl = $this->googleService->getAuthUrl();
        } catch (\Exception $e) {}
        $settings = $this->settingModel->getAllAsArray();
        $this->view('auth/register', [
            'csrf_token' => $this->generateCsrf(),
            'google_login_url' => $googleLoginUrl,
            'settings' => $settings,
        ]);
    }

    /* ===================== REGISTRATION OTP ===================== */

    public function sendRegistrationOTP(){
        header('Content-Type: application/json');
        try {
            $mobile = preg_replace('/[^0-9]/', '', $this->input('mobile'));
            if (strlen($mobile) === 12 && substr($mobile, 0, 2) === '91') {
                $mobile = substr($mobile, 2);
            }
            if (!preg_match('/^[6-9]\d{9}$/', $mobile)) {
                echo json_encode(['success' => false, 'message' => 'Invalid mobile number']);
                exit;
            }
            if ($this->userModel->mobileExists($mobile)) {
                echo json_encode(['success' => false, 'message' => 'Mobile already registered']);
                exit;
            }

            $otp    = $this->otpModel->generateOTP($mobile, 'registration');
            $result = $this->smsService->sendOTP($mobile, $otp);

            if ($result['success']) {
                $_SESSION['temp_registration_mobile'] = $mobile;
                $_SESSION['temp_registration_time']   = time();

                $response = [
                    'success' => true,
                    'message' => 'OTP sent to +91' . $mobile,
                    'mobile'  => $mobile,
                    'hash'    => $this->getOTPHash($mobile), // For Web OTP API
                ];
                // Only expose OTP in dev mode
                if (!empty($result['dev_otp'])) {
                    $response['dev_otp'] = $result['dev_otp'];
                }
                echo json_encode($response);
            } else {
                echo json_encode($result);
            }
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    public function verifyRegistrationOTP()
    {
        header('Content-Type: application/json');

        try {
            $mobile      = $_SESSION['temp_registration_mobile'] ?? null;
            $sessionTime = $_SESSION['temp_registration_time'] ?? 0;

            $otp  = trim($this->input('otp'));
            $name = trim($this->input('name'));

            if (!$mobile || (time() - $sessionTime) > 900) {
                echo json_encode(['success' => false, 'message' => 'Session expired']);
                exit;
            }

            if (strlen($otp) !== 6 || empty($name)) {
                echo json_encode(['success' => false, 'message' => 'Invalid input']);
                exit;
            }

            if (!$this->otpModel->verifyOTP($mobile, $otp, 'registration')) {
                echo json_encode(['success' => false, 'message' => 'Invalid or expired OTP']);
                exit;
            }

            if ($this->userModel->mobileExists($mobile)) {
                echo json_encode(['success' => false, 'message' => 'Mobile already registered']);
                exit;
            }

            $userId = $this->userModel->registerWithMobile($mobile, $name);
            $user   = $this->userModel->findById($userId);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role'];

            unset($_SESSION['temp_registration_mobile'], $_SESSION['temp_registration_time']);

            echo json_encode([
                'success'  => true,
                'message'  => 'Registration successful',
                'redirect' => BASE_URL . '/product'
            ]);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    /* ===================== LOGIN OTP ===================== */

    public function sendLoginOTP(){
        header('Content-Type: application/json');
        try {
            $mobile = preg_replace('/[^0-9]/', '', $this->input('mobile'));
            if (strlen($mobile) === 12 && substr($mobile, 0, 2) === '91') {
                $mobile = substr($mobile, 2);
            }
            if (!$this->userModel->mobileExists($mobile)) {
                echo json_encode(['success' => false, 'message' => 'Mobile not registered']);
                exit;
            }

            $otp    = $this->otpModel->generateOTP($mobile, 'login');
            $result = $this->smsService->sendOTP($mobile, $otp);

            if ($result['success']) {
                $_SESSION['temp_login_mobile'] = $mobile;
                $_SESSION['temp_login_time']   = time();

                $response = [
                    'success' => true,
                    'message' => 'OTP sent',
                    'mobile'  => $mobile,
                    'hash'    => $this->getOTPHash($mobile),
                ];
                if (!empty($result['dev_otp'])) {
                    $response['dev_otp'] = $result['dev_otp'];
                }
                echo json_encode($response);
            } else {
                echo json_encode($result);
            }
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    public function verifyLoginOTP()
    {
        header('Content-Type: application/json');

        try {
            $mobile      = $_SESSION['temp_login_mobile'] ?? null;
            $sessionTime = $_SESSION['temp_login_time'] ?? 0;
            $otp         = trim($this->input('otp'));

            if (!$mobile || (time() - $sessionTime) > 900) {
                echo json_encode(['success' => false, 'message' => 'Session expired']);
                exit;
            }

            if (!$this->otpModel->verifyOTP($mobile, $otp, 'login')) {
                echo json_encode(['success' => false, 'message' => 'Invalid OTP']);
                exit;
            }

            $user = $this->userModel->findByPhone($mobile);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role'];

            unset($_SESSION['temp_login_mobile'], $_SESSION['temp_login_time']);

            echo json_encode([
                'success'  => true,
                'message'  => 'Login successful',
                'redirect' => BASE_URL . '/product'
            ]);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    private function getOTPHash($mobile){
        return $_SERVER['HTTP_HOST'] ?? '';
    }

    /* ===================== GOOGLE AUTH ===================== */

    public function googleCallback()
    {
        if (!isset($_GET['code'])) {
            $_SESSION['error'] = 'Google authentication failed';
            $this->redirect('/login');
            return;
        }

        $code = $_GET['code'];

        try {
            // Authenticate with Google
            $result = $this->googleService->authenticate($code);

            if (!$result['success']) {
                $_SESSION['error'] = $result['message'];
                $this->redirect('/login');
                return;
            }

            $googleData = $result['data'];

            // Check if user exists by Google ID
            $user = $this->userModel->findByGoogleId($googleData['google_id']);

            if (!$user) {
                // Check by email
                $user = $this->userModel->findByEmail($googleData['email']);
            }

            if ($user) {
                // Login existing user
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                $this->redirect('/product');
            } else {
                // Register new user
                $userId = $this->userModel->registerWithGoogle($googleData);

                if ($userId) {
                    $user = $this->userModel->findById($userId);

                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['name'] = $user['name'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];

                    $_SESSION['success'] = 'Welcome to altMod!';
                    $this->redirect('/product');
                } else {
                    $_SESSION['error'] = 'Failed to create account';
                    $this->redirect('/login');
                }
            }
        } catch (\Exception $e) {
            $_SESSION['error'] = 'Google login error: ' . $e->getMessage();
            $this->redirect('/login');
        }
    }

    /* ===================== LOGOUT ===================== */

    public function logout()
    {
        session_destroy();
        $this->redirect('/login');
    }
}
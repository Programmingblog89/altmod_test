<?php
namespace Controllers;

use Models\User;
use Services\GoogleAuthService;
use Models\Setting;

class AuthController extends Controller
{
    private $userModel;
    private $googleService;
    private $settingModel;

    public function __construct()
    {
        $this->userModel     = new User();
        $this->googleService = new GoogleAuthService();
        $this->settingModel  = new Setting();
    }

    public function showLogin()
    {
        if (isset($_SESSION['user_id'])) { $this->redirect('/product'); }
        $googleLoginUrl = '#';
        try { $googleLoginUrl = $this->googleService->getAuthUrl(); } catch (\Exception $e) {}
        $settings = $this->settingModel->getAllAsArray();
        $this->view('auth/login', [
            'google_login_url' => $googleLoginUrl,
            'settings'         => $settings,
        ]);
    }

    public function showRegister()
    {
        if (isset($_SESSION['user_id'])) { $this->redirect('/product'); }
        $googleLoginUrl = '#';
        try { $googleLoginUrl = $this->googleService->getAuthUrl(); } catch (\Exception $e) {}
        $settings = $this->settingModel->getAllAsArray();
        $this->view('auth/register', [
            'google_login_url' => $googleLoginUrl,
            'settings'         => $settings,
        ]);
    }

    /* ===================== GOOGLE AUTH ===================== */

    public function googleCallback()
    {
        if (!isset($_GET['code'])) {
            $_SESSION['error'] = 'Google authentication failed';
            $this->redirect('/login'); return;
        }
        try {
            $result = $this->googleService->authenticate($_GET['code']);
            if (!$result['success']) {
                $_SESSION['error'] = $result['message'];
                $this->redirect('/login'); return;
            }
            $googleData = $result['data'];
            $user = $this->userModel->findByGoogleId($googleData['google_id'])
                 ?: $this->userModel->findByEmail($googleData['email']);
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name']    = $user['name'];
                $_SESSION['email']   = $user['email'];
                $_SESSION['role']    = $user['role'];
            } else {
                $userId = $this->userModel->registerWithGoogle($googleData);
                if ($userId) {
                    $user = $this->userModel->findById($userId);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['name']    = $user['name'];
                    $_SESSION['email']   = $user['email'];
                    $_SESSION['role']    = $user['role'];
                    $_SESSION['success'] = 'Welcome to altMod!';
                } else {
                    $_SESSION['error'] = 'Failed to create account';
                    $this->redirect('/login'); return;
                }
            }
            session_write_close();
            $this->redirect('/auth/google-cart-handler');
        } catch (\Exception $e) {
            $_SESSION['error'] = 'Google login error: ' . $e->getMessage();
            $this->redirect('/login');
        }
    }

    public function googleCartHandler()
    {
        if (!isset($_SESSION['user_id'])) { $this->redirect('/login'); return; }
        $settings = $this->settingModel->getAllAsArray();
        $this->view('auth/google_cart_handler', ['settings' => $settings]);
    }

    /* ===================== LOGOUT ===================== */

    public function logout()
    {
        session_destroy();
        $this->redirect('/login');
    }
}
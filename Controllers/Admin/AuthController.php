<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\User;
use Models\Setting;

class AuthController extends Controller {
    private $userModel;
    private $settingModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->settingModel = new Setting();
    }
    
    public function showLogin() {
        if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
            $this->redirect('/admin/dashboard');
        }
        $this->view('admin.auth.login', [
            'csrf_token' => $this->generateCsrf(),
            'settings'   => $this->settingModel->getAllAsArray(),
        ]);
    }
    
    public function login() {
        $this->validateCsrf();
        
        $email = $this->input('email');
        $password = $this->input('password');
        
        $user = $this->userModel->authenticate($email, $password);
        
        if ($user && $user['role'] === 'admin') {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            $this->redirect('/admin/dashboard');
        }
        
        $_SESSION['error'] = 'Invalid admin credentials';
        $this->redirect('/auth/login/admin-xyz-xxxxxxxxxxxxxxx');
    }
    
    public function logout() {
        session_destroy();
        $this->redirect('/auth/login/admin-xyz-xxxxxxxxxxxxxxx');
    }
}
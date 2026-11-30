<?php
// Controllers/Designer/AuthController.php
namespace Controllers\Designer;

use Controllers\Controller;
use Models\User;

class AuthController extends Controller {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    public function showLogin() {
        if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'designer') {
            $this->redirect('/designer/dashboard');
        }
        $this->view('designer.auth.login', ['csrf_token' => $this->generateCsrf()]);
    }
    
    public function login() {
        $this->validateCsrf();
        
        $email = $this->input('email');
        $password = $this->input('password');
        
        $user = $this->userModel->authenticate($email, $password);
        
        if ($user && $user['role'] === 'designer') {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            $this->redirect('/designer/dashboard');
        }
        
        $_SESSION['error'] = 'Invalid designer credentials';
        $this->redirect('/designer/login');
    }
    
    public function logout() {
        session_destroy();
        $this->redirect('/designer/login');
    }
}
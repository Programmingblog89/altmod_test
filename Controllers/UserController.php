<?php

namespace Controllers;

use Models\User;
use Models\Order;
use Models\Address;
use Models\Setting;

class UserController extends Controller {
    private $userModel;
    private $orderModel;
    private $addressModel;
    private $settingModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->orderModel = new Order();
        $this->addressModel = new Address();
        $this->settingModel = new Setting();
    }
    
    /**
     * User Dashboard
     */
    public function dashboard() {
        // Check if user is logged in
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Please login to access dashboard';
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        
        // Get user details
        $user = $this->userModel->findById($userId);
        
        if (!$user) {
            $_SESSION['error'] = 'User not found';
            header('Location: ' . BASE_URL . '/logout');
            exit;
        }
        
        // Get recent orders (last 5)
        try {
            $recentOrders = $this->orderModel->getUserOrders($userId);
            if (!empty($recentOrders)) {
                $recentOrders = array_slice($recentOrders, 0, 5);
            } else {
                $recentOrders = [];
            }
        } catch (\Exception $e) {
            $recentOrders = [];
        }
        
        // Get user addresses
        try {
            $addresses = $this->addressModel->getUserAddresses($userId);
        } catch (\Exception $e) {
            $addresses = [];
        }
        
        // Get order statistics
        $orderStats = $this->getOrderStatistics($userId);
        $settings = $this->settingModel->getAllAsArray();
        
        $data = [
            'title' => 'My Dashboard',
            'user' => $user,
            'recent_orders' => $recentOrders,
            'addresses' => $addresses,
            'order_stats' => $orderStats,
            'settings' => $settings,
        ];
        
        $this->view('user/dashboard', $data);
    }
    
    /**
     * User Profile
     */
    public function profile() {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Please login to access profile';
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        $user = $this->userModel->findById($userId);
        
        if (!$user) {
            $_SESSION['error'] = 'User not found';
            header('Location: ' . BASE_URL . '/logout');
            exit;
        }
        $settings = $this->settingModel->getAllAsArray();
        
        $data = [
            'title' => 'My Profile',
            'user' => $user,
            'settings' => $settings,
        ];
        
        $this->view('user/profile', $data);
    }
    
    /**
     * Update Profile
     */
    public function updateProfile() {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Unauthorized';
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/user/profile');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        
        // Get form data - using 'name' instead of 'full_name' to match DB
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        // Validation
        $errors = [];
        
        if (empty($name)) {
            $errors[] = 'Name is required';
        }
        
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email is required';
        }
        
        if (!empty($phone) && !preg_match('/^[6-9]\d{9}$/', $phone)) {
            $errors[] = 'Valid 10-digit phone number is required';
        }
        
        // Check if email already exists for another user
        $existingUser = $this->userModel->findByEmail($email);
        if ($existingUser && $existingUser['id'] != $userId) {
            $errors[] = 'Email already exists';
        }
        
        // Password change validation
        if (!empty($currentPassword) || !empty($newPassword) || !empty($confirmPassword)) {
            $user = $this->userModel->findById($userId);
            
            if (!password_verify($currentPassword, $user['password'])) {
                $errors[] = 'Current password is incorrect';
            }
            
            if (empty($newPassword)) {
                $errors[] = 'New password is required';
            } elseif (strlen($newPassword) < 6) {
                $errors[] = 'New password must be at least 6 characters';
            }
            
            if ($newPassword !== $confirmPassword) {
                $errors[] = 'Passwords do not match';
            }
        }
        
        if (!empty($errors)) {
            $_SESSION['error'] = implode('<br>', $errors);
            header('Location: ' . BASE_URL . '/user/profile');
            exit;
        }
        $settings = $this->settingModel->getAllAsArray();
        
        // Update user data
       $updateData = [
            'name' => $name,
            'email' => $email,
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        
        if (!empty($phone)) {
            $updateData['phone'] = $phone;
        }
        
        // Add password to update if changing
        if (!empty($newPassword)) {
            $updateData['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }
        
        if ($this->userModel->update($userId, $updateData)) {
            // Update session
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            
            $_SESSION['success'] = 'Profile updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update profile';
        }
        
        header('Location: ' . BASE_URL . '/user/profile');
        exit;
    }
    
    /**
     * Get order statistics for user
     */
    private function getOrderStatistics($userId) {
        try {
            $orders = $this->orderModel->getUserOrders($userId);
            
            $stats = [
                'total_orders' => count($orders),
                'pending' => 0,
                'delivered' => 0,
                'cancelled' => 0,
                'total_spent' => 0
            ];
            
            foreach ($orders as $order) {
                if (in_array($order['order_status'], ['pending', 'confirmed'])) {
                    $stats['pending']++;
                }
                
                if ($order['order_status'] == 'delivered') {
                    $stats['delivered']++;
                }
                
                if ($order['order_status'] == 'cancelled') {
                    $stats['cancelled']++;
                }
                
                if ($order['order_status'] != 'cancelled') {
                    $stats['total_spent'] += $order['total_amount'];
                }
            }
            
            return $stats;
        } catch (\Exception $e) {
            return [
                'total_orders' => 0,
                'pending' => 0,
                'delivered' => 0,
                'cancelled' => 0,
                'total_spent' => 0
            ];
        }
    }
    
    /**
     * Helper method to check if user is logged in
     */
    private function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
}
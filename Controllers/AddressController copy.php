<?php
// Controllers/AddressController.php
namespace Controllers;

use Models\Address;
use Models\Setting;

class AddressController extends Controller {
    private $addressModel;
    private $settingModel;
    // public function __construct() {
    //     parent::__construct();
    //     $this->addressModel = new Address();
    // }

    public function __construct() {
        $this->addressModel = new Address();
        $this->settingModel = new Setting();
    }
    
    /**
     * Display all addresses
     */
    public function index() {
        if (!$this->isLoggedIn()) {
            $this->setFlash('error', 'Please login to manage addresses');
            $this->redirect('/login');
        }
        
        $userId = $_SESSION['user_id'];
        $addresses = $this->addressModel->getUserAddresses($userId);
        
        $settings = $this->settingModel->getAllAsArray();
        $data = [
            'title' => 'My Addresses',
            'addresses' => $addresses,
            'settings' => $settings,
        ];
        
        $this->view('user/addresses/index', $data);
    }
    
    /**
     * Show add address form
     */
    public function create() {
        if (!$this->isLoggedIn()) {
            $this->setFlash('error', 'Please login first');
            $this->redirect('/login');
        }
        $settings = $this->settingModel->getAllAsArray();
        $data = [
            'title' => 'Add New Address',
            'settings' => $settings,
        ];
        
        $this->view('user/addresses/create', $data);
    }
    
    /**
     * Store new address
     */
    public function store() {
        if (!$this->isLoggedIn()) {
            $this->setFlash('error', 'Unauthorized');
            $this->redirect('/login');
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/user/addresses');
        }
        
        // Validate CSRF
        if (!$this->validateCSRF()) {
            $this->setFlash('error', 'Invalid request');
            $this->redirect('/user/addresses/create');
        }
        
        $userId = $_SESSION['user_id'];
        
        // Validate input
        $errors = [];
    
        $addressLine1 = trim($_POST['address_line1'] ?? '');
        $addressLine2 = trim($_POST['address_line2'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $state = trim($_POST['state'] ?? '');
        $pincode = trim($_POST['pincode'] ?? '');
        $landmark = trim($_POST['landmark'] ?? '');
        $addressType = $_POST['address_type'] ?? 'home';
        $isDefault = isset($_POST['is_default']) ? 1 : 0;
        
        if (empty($addressLine1)) {
            $errors[] = 'Address line 1 is required';
        }
        
        if (empty($city)) {
            $errors[] = 'City is required';
        }
        
        if (empty($state)) {
            $errors[] = 'State is required';
        }
        
        if (empty($pincode) || !preg_match('/^\d{6}$/', $pincode)) {
            $errors[] = 'Valid 6-digit pincode is required';
        }
        
        if (!empty($errors)) {
            $this->setFlash('error', implode('<br>', $errors));
            $this->redirect('/user/addresses/create');
        }
        
        // If this is set as default, remove default from others
        if ($isDefault) {
            $this->addressModel->setAsDefault($userId, 0);
        }
        
        // Create address
        $addressData = [
            'user_id' => $userId,
            'address_line1' => $addressLine1,
            'address_line2' => $addressLine2,
            'city' => $city,
            'state' => $state,
            'pincode' => $pincode,
            'landmark' => $landmark,
            'address_type' => $addressType,
            'is_default' => $isDefault,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        if ($this->addressModel->create($addressData)) {
            $this->setFlash('success', 'Address added successfully');
        } else {
            $this->setFlash('error', 'Failed to add address');
        }
        
        $this->redirect('/user/addresses');
    }
    
    /**
     * Show edit address form
     */
    public function edit($addressId) {
        if (!$this->isLoggedIn()) {
            $this->setFlash('error', 'Please login first');
            $this->redirect('/login');
        }
        
        $userId = $_SESSION['user_id'];
        
        // Get address
        $address = $this->addressModel->find($addressId);
        
        if (!$address || $address['user_id'] != $userId) {
            $this->setFlash('error', 'Address not found');
            $this->redirect('/user/addresses');
        }
        $settings = $this->settingModel->getAllAsArray();
        $data = [
            'title' => 'Edit Address',
            'address' => $address,
            'settings' => $settings,
        ];
        
        $this->view('user/addresses/edit', $data);
    }
    
    /**
     * Update address
     */
    public function update($addressId) {
        if (!$this->isLoggedIn()) {
            $this->setFlash('error', 'Unauthorized');
            $this->redirect('/login');
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/user/addresses');
        }
        
        // Validate CSRF
        if (!$this->validateCSRF()) {
            $this->setFlash('error', 'Invalid request');
            $this->redirect('/user/addresses/edit/' . $addressId);
        }
        
        $userId = $_SESSION['user_id'];
        
        // Verify address belongs to user
        if (!$this->addressModel->verifyUserAddress($userId, $addressId)) {
            $this->setFlash('error', 'Address not found');
            $this->redirect('/user/addresses');
        }
        
        // Validate input
        $errors = [];
        
        $addressLine1 = trim($_POST['address_line1'] ?? '');
        $addressLine2 = trim($_POST['address_line2'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $state = trim($_POST['state'] ?? '');
        $pincode = trim($_POST['pincode'] ?? '');
        $landmark = trim($_POST['landmark'] ?? '');
        $addressType = $_POST['address_type'] ?? 'home';
        $isDefault = isset($_POST['is_default']) ? 1 : 0;
        
        if (empty($addressLine1)) {
            $errors[] = 'Address line 1 is required';
        }
        
        if (empty($city)) {
            $errors[] = 'City is required';
        }
        
        if (empty($state)) {
            $errors[] = 'State is required';
        }
        
        if (empty($pincode) || !preg_match('/^\d{6}$/', $pincode)) {
            $errors[] = 'Valid 6-digit pincode is required';
        }
        
        if (!empty($errors)) {
            $this->setFlash('error', implode('<br>', $errors));
            $this->redirect('/user/addresses/edit/' . $addressId);
        }
        
        // If this is set as default, remove default from others
        if ($isDefault) {
            $this->addressModel->setAsDefault($userId, 0);
        }
        
        // Update address
        $addressData = [
            'address_line1' => $addressLine1,
            'address_line2' => $addressLine2,
            'city' => $city,
            'state' => $state,
            'pincode' => $pincode,
            'landmark' => $landmark,
            'address_type' => $addressType,
            'is_default' => $isDefault,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($this->addressModel->update($addressId, $addressData)) {
            $this->setFlash('success', 'Address updated successfully');
        } else {
            $this->setFlash('error', 'Failed to update address');
        }
        
        $this->redirect('/user/addresses');
    }
    
    /**
     * Delete address
     */
    public function delete($addressId) {
        if (!$this->isLoggedIn()) {
            $this->setFlash('error', 'Unauthorized');
            $this->redirect('/login');
        }
        
        $userId = $_SESSION['user_id'];
        
        if ($this->addressModel->deleteUserAddress($userId, $addressId)) {
            $this->setFlash('success', 'Address deleted successfully');
        } else {
            $this->setFlash('error', 'Failed to delete address');
        }
        
        $this->redirect('/user/addresses');
    }
    
    /**
     * Set address as default (AJAX)
     */
    public function setDefault() {
        header('Content-Type: application/json');
        
        if (!$this->isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            exit;
        }
        
        $addressId = $_POST['address_id'] ?? null;
        $userId = $_SESSION['user_id'];
        
        if (!$addressId) {
            echo json_encode(['success' => false, 'message' => 'Address ID is required']);
            exit;
        }
        
        // Verify address belongs to user
        if (!$this->addressModel->verifyUserAddress($userId, $addressId)) {
            echo json_encode(['success' => false, 'message' => 'Address not found']);
            exit;
        }
        
        if ($this->addressModel->setAsDefault($userId, $addressId)) {
            echo json_encode(['success' => true, 'message' => 'Default address updated']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update default address']);
        }
        exit;
    }

    /**
     * Helper method to check if user is logged in
     */
    protected function isLoggedIn(): bool {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    protected function setFlash(string $type, string $message): void {
        $_SESSION[$type] = $message;
    }

    protected function redirect($url): void {
        header('Location: ' . BASE_URL . $url);
        exit;
    }

    protected function validateCSRF(): bool {
        $token = $_POST['csrf_token'] ?? '';
        return !empty($token) 
            && isset($_SESSION['csrf_token']) 
            && hash_equals($_SESSION['csrf_token'], $token);
    }

}
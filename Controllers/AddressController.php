<?php
// Controllers/AddressController.php
namespace Controllers;

use Models\Address;
use Models\Setting;

class AddressController extends Controller {
    private $addressModel;
    private $settingModel;

    public function __construct() {
        $this->addressModel = new Address();
        $this->settingModel = new Setting();
    }

    /* ===================== INDEX ===================== */

    public function index() {
        if (!$this->isLoggedIn()) {
            $this->setFlash('error', 'Please login to manage addresses');
            $this->redirect('/login');
        }
        $userId    = $_SESSION['user_id'];
        $addresses = $this->addressModel->getUserAddresses($userId);
        $settings  = $this->settingModel->getAllAsArray();

        $this->view('user/addresses/index', [
            'title'     => 'My Addresses',
            'addresses' => $addresses,
            'settings'  => $settings,
        ]);
    }

    /* ===================== CREATE / STORE ===================== */

    public function create() {
        if (!$this->isLoggedIn()) {
            $this->setFlash('error', 'Please login first');
            $this->redirect('/login');
        }
        $settings = $this->settingModel->getAllAsArray();
        $this->view('user/addresses/create', [
            'title'    => 'Add New Address',
            'settings' => $settings,
        ]);
    }

    public function store() {
        if (!$this->isLoggedIn()) {
            $this->setFlash('error', 'Unauthorized');
            $this->redirect('/login');
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/user/addresses');
        }
        if (!$this->validateCSRF()) {
            $this->setFlash('error', 'Invalid request');
            $this->redirect('/user/addresses/create');
        }

        $userId = $_SESSION['user_id'];
        $data   = $this->extractAddressInput();
        $errors = $this->validateAddressInput($data);

        if (!empty($errors)) {
            $this->setFlash('error', implode('<br>', $errors));
            $this->redirect('/user/addresses/create');
        }

        if ($data['is_default']) {
            $this->addressModel->setAsDefault($userId, 0);
        }

        $data['user_id']    = $userId;
        $data['created_at'] = date('Y-m-d H:i:s');

        if ($this->addressModel->create($data)) {
            $this->setFlash('success', 'Address added successfully');
        } else {
            $this->setFlash('error', 'Failed to add address');
        }

        $this->redirect('/user/addresses');
    }

    /* ===================== STORE VIA AJAX (checkout inline) ===================== */

    public function storeAjax() {
        header('Content-Type: application/json');

        if (!$this->isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']); exit;
        }
        if (!$this->validateCSRF()) {
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']); exit;
        }

        $userId = $_SESSION['user_id'];
        $data   = $this->extractAddressInput();
        $errors = $this->validateAddressInput($data);

        if (!empty($errors)) {
            echo json_encode(['success' => false, 'message' => implode(', ', $errors)]); exit;
        }

        if ($data['is_default']) {
            $this->addressModel->setAsDefault($userId, 0);
        }

        $data['user_id']    = $userId;
        $data['created_at'] = date('Y-m-d H:i:s');

        $newId = $this->addressModel->create($data);

        if ($newId) {
            $address = $this->addressModel->find($newId);
            echo json_encode(['success' => true, 'message' => 'Address saved', 'address' => $address]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to save address']);
        }
        exit;
    }

    /* ===================== EDIT / UPDATE ===================== */

    public function edit($addressId) {
        if (!$this->isLoggedIn()) {
            $this->setFlash('error', 'Please login first');
            $this->redirect('/login');
        }
        $userId  = $_SESSION['user_id'];
        $address = $this->addressModel->find($addressId);

        if (!$address || $address['user_id'] != $userId) {
            $this->setFlash('error', 'Address not found');
            $this->redirect('/user/addresses');
        }
        $settings = $this->settingModel->getAllAsArray();
        $this->view('user/addresses/edit', [
            'title'    => 'Edit Address',
            'address'  => $address,
            'settings' => $settings,
        ]);
    }

    public function update($addressId) {
        if (!$this->isLoggedIn()) {
            $this->setFlash('error', 'Unauthorized');
            $this->redirect('/login');
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/user/addresses');
        }
        if (!$this->validateCSRF()) {
            $this->setFlash('error', 'Invalid request');
            $this->redirect('/user/addresses/edit/' . $addressId);
        }

        $userId = $_SESSION['user_id'];
        if (!$this->addressModel->verifyUserAddress($userId, $addressId)) {
            $this->setFlash('error', 'Address not found');
            $this->redirect('/user/addresses');
        }

        $data   = $this->extractAddressInput();
        $errors = $this->validateAddressInput($data);

        if (!empty($errors)) {
            $this->setFlash('error', implode('<br>', $errors));
            $this->redirect('/user/addresses/edit/' . $addressId);
        }

        if ($data['is_default']) {
            $this->addressModel->setAsDefault($userId, 0);
        }

        $data['updated_at'] = date('Y-m-d H:i:s');
        unset($data['user_id'], $data['created_at']);

        if ($this->addressModel->update($addressId, $data)) {
            $this->setFlash('success', 'Address updated successfully');
        } else {
            $this->setFlash('error', 'Failed to update address');
        }
        $this->redirect('/user/addresses');
    }

    /* ===================== DELETE ===================== */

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

    /* ===================== SET DEFAULT (AJAX) ===================== */

    public function setDefault() {
        header('Content-Type: application/json');

        if (!$this->isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']); exit;
        }

        $addressId = $_POST['address_id'] ?? null;
        $userId    = $_SESSION['user_id'];

        if (!$addressId) {
            echo json_encode(['success' => false, 'message' => 'Address ID required']); exit;
        }
        if (!$this->addressModel->verifyUserAddress($userId, $addressId)) {
            echo json_encode(['success' => false, 'message' => 'Address not found']); exit;
        }

        if ($this->addressModel->setAsDefault($userId, $addressId)) {
            echo json_encode(['success' => true, 'message' => 'Default address updated']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update default address']);
        }
        exit;
    }

    /* ===================== PRIVATE HELPERS ===================== */

    private function extractAddressInput() {
        return [
            'address_line1' => trim($_POST['address_line1'] ?? ''),
            'address_line2' => trim($_POST['address_line2'] ?? ''),
            'city'          => trim($_POST['city']          ?? ''),
            'state'         => trim($_POST['state']         ?? ''),
            'pincode'       => trim($_POST['pincode']       ?? ''),
            'landmark'      => trim($_POST['landmark']      ?? ''),
            'address_type'  => $_POST['address_type'] ?? 'home',
            'is_default'    => isset($_POST['is_default']) ? 1 : 0,
        ];
    }

    private function validateAddressInput($data) {
        $errors = [];
        if (empty($data['address_line1']))                                          $errors[] = 'Address line 1 is required';
        if (empty($data['city']))                                                   $errors[] = 'City is required';
        if (empty($data['state']))                                                  $errors[] = 'State is required';
        if (empty($data['pincode']) || !preg_match('/^\d{6}$/', $data['pincode'])) $errors[] = 'Valid 6-digit pincode is required';
        return $errors;
    }

    /* ── Override base methods WITHOUT type hints to match parent signature ── */

    protected function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    protected function setFlash($type, $message) {
        $_SESSION[$type] = $message;
    }

    protected function validateCSRF() {
        $token = $_POST['csrf_token'] ?? '';
        return !empty($token)
            && isset($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }
}
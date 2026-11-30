<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\Designer;

class DesignerManagementController extends Controller {
    private $designerModel;
    
    public function __construct() {
        $this->designerModel = new Designer();
    }
    
    /**
     * Display all designers
     */
    public function index() {
        $this->checkRole('admin');
        
        $this->view('admin/designers/index');
    }
    
    /**
     * Show Add Designer form page
     */
    public function create() {
        $this->checkRole('admin');
        
        $this->view('admin/designers/form', [
            'designer' => null,
            'mode'     => 'create',
        ]);
    }
    
    /**
     * Store new designer — admin created (AJAX POST)
     */
    public function store() {
        $this->checkRole('admin');
        
        header('Content-Type: application/json');
        
        try {
            $data   = $this->collectFormData();
            $errors = $this->validateDesignerData($data, null);
            
            if (!empty($errors)) {
                echo json_encode(['success' => false, 'errors' => $errors]);
                exit;
            }
            
            // Duplicate e-mail check
            if ($this->designerModel->emailExists($data['email'])) {
                echo json_encode(['success' => false, 'message' => 'Email is already registered']);
                exit;
            }
            
            // Duplicate contact check
            if ($this->designerModel->contactExists($data['personal_contact'])) {
                echo json_encode(['success' => false, 'message' => 'Contact number is already registered']);
                exit;
            }
            
            // Auto-generate username when left blank
            if (empty($data['username'])) {
                $data['username'] = $this->generateUsername(
                    $data['first_name'],
                    $data['last_name']
                );
            }
            
            // File uploads
            foreach (['signature', 'resume', 'photo'] as $key) {
                if (isset($_FILES[$key]) && $_FILES[$key]['error'] === UPLOAD_ERR_OK) {
                    $path = $this->handleFileUpload($_FILES[$key], $key);
                    if ($path) {
                        $data[$key . '_file'] = $path;
                    }
                }
            }

            // Aadhaar file uploads
            foreach (['aadhaar_front', 'aadhaar_back'] as $key) {
                if (isset($_FILES[$key]) && $_FILES[$key]['error'] === UPLOAD_ERR_OK) {
                    $path = $this->handleFileUpload($_FILES[$key], $key);
                    if ($path) {
                        $data[$key . '_file'] = $path;
                    }
                }
            }
            
            // Hash password
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            
            // Resolve status defaults
            if (empty($data['status'])) {
                $data['status'] = 'approved';
            }
            
            if ($data['status'] === 'approved') {
                $data['approved_by'] = $_SESSION['user_id'];
                $data['approved_at'] = date('Y-m-d H:i:s');
            }
            
            if ($data['status'] !== 'rejected') {
                $data['rejection_reason'] = null;
            }
            
            $id = $this->designerModel->adminCreate($data);
            
            if ($id) {
                error_log("Admin ID {$_SESSION['user_id']} created designer ID $id");
                echo json_encode([
                    'success' => true,
                    'message' => 'Designer added successfully',
                    'id'      => $id,
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to create designer']);
            }
            
        } catch (\Exception $e) {
            error_log("Designer store error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Failed to create designer']);
        }
        
        exit;
    }
    
    /**
     * Show Edit Designer form page
     */
    public function edit($id) {
        $this->checkRole('admin');
        
        $designer = $this->designerModel->find($id);
        
        if (!$designer) {
            $_SESSION['error'] = 'Designer not found';
            $this->redirect('/admin/designers');
        }
        
        $this->view('admin/designers/form', [
            'designer' => $designer,
            'mode'     => 'edit',
        ]);
    }
    
    /**
     * Update designer — admin full update (AJAX POST)
     */
    public function update($id) {
        $this->checkRole('admin');
        
        header('Content-Type: application/json');
        
        try {
            $designer = $this->designerModel->find($id);
            
            if (!$designer) {
                echo json_encode(['success' => false, 'message' => 'Designer not found']);
                exit;
            }
            
            $data   = $this->collectFormData();
            $errors = $this->validateDesignerData($data, $id);
            
            if (!empty($errors)) {
                echo json_encode(['success' => false, 'errors' => $errors]);
                exit;
            }
            
            // Duplicate e-mail check excluding current record
            if ($this->designerModel->emailExistsExcept($data['email'], $id)) {
                echo json_encode(['success' => false, 'message' => 'Email is already used by another designer']);
                exit;
            }
            
            // Duplicate contact check excluding current record
            if ($this->designerModel->contactExistsExcept($data['personal_contact'], $id)) {
                echo json_encode(['success' => false, 'message' => 'Contact number is already used by another designer']);
                exit;
            }
            
            // File uploads — keep existing file when no new file is sent
            foreach (['signature', 'resume', 'photo', 'aadhaar_front', 'aadhaar_back'] as $key) {
                $col = $key . '_file';
                if (isset($_FILES[$key]) && $_FILES[$key]['error'] === UPLOAD_ERR_OK) {
                    $path       = $this->handleFileUpload($_FILES[$key], $key);
                    $data[$col] = $path ?: $designer[$col];
                } else {
                    $data[$col] = $designer[$col];
                }
            }
            
            // Only re-hash when a new password is supplied
            if (!empty($data['password'])) {
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            } else {
                unset($data['password']);
            }
            
            // Status transition helpers
            $newStatus = !empty($data['status']) ? $data['status'] : $designer['status'];
            
            if ($newStatus === 'approved' && $designer['status'] !== 'approved') {
                $data['approved_by'] = $_SESSION['user_id'];
                $data['approved_at'] = date('Y-m-d H:i:s');
            }
            
            if ($newStatus !== 'rejected') {
                $data['rejection_reason'] = null;
            }
            
            $result = $this->designerModel->adminUpdate($id, $data);
            
            if ($result) {
                error_log("Admin ID {$_SESSION['user_id']} updated designer ID $id");
                echo json_encode(['success' => true, 'message' => 'Designer updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update designer']);
            }
            
        } catch (\Exception $e) {
            error_log("Designer update error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Failed to update designer']);
        }
        
        exit;
    }
    
    /**
     * Get designers list (AJAX)
     */
    public function list() {
        $this->checkRole('admin');
        
        header('Content-Type: application/json');
        
        try {
            $designers = $this->designerModel->getAll();
            
            echo json_encode([
                'success' => true,
                'data'    => $designers,
            ]);
        } catch (\Exception $e) {
            error_log("Designer list error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Failed to load designers']);
        }
        
        exit;
    }
    
    /**
     * Get statistics (AJAX)
     */
    public function statistics() {
        $this->checkRole('admin');
        
        header('Content-Type: application/json');
        
        try {
            $stats = $this->designerModel->getStatistics();
            
            echo json_encode([
                'success' => true,
                'data'    => $stats,
            ]);
        } catch (\Exception $e) {
            error_log("Designer statistics error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Failed to load statistics']);
        }
        
        exit;
    }
    
    /**
     * Show single designer details (AJAX)
     */
    public function show($id) {
        $this->checkRole('admin');
        
        header('Content-Type: application/json');
        
        try {
            $designer = $this->designerModel->find($id);
            
            if (!$designer) {
                echo json_encode(['success' => false, 'message' => 'Designer not found']);
                exit;
            }
            
            echo json_encode(['success' => true, 'data' => $designer]);
        } catch (\Exception $e) {
            error_log("Designer show error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Failed to load designer details']);
        }
        
        exit;
    }
    
    /**
     * Approve designer
     */
    public function approve($id) {
        $this->checkRole('admin');
        
        header('Content-Type: application/json');
        
        try {
            $designer = $this->designerModel->find($id);
            
            if (!$designer) {
                echo json_encode(['success' => false, 'message' => 'Designer not found']);
                exit;
            }
            
            if ($designer['status'] !== 'pending') {
                echo json_encode([
                    'success' => false,
                    'message' => 'Designer is already ' . $designer['status'],
                ]);
                exit;
            }
            
            $adminId = $_SESSION['user_id'];
            $result  = $this->designerModel->approve($id, $adminId);
            
            if ($result) {
                error_log("Designer ID $id approved by admin ID $adminId");
                echo json_encode(['success' => true, 'message' => 'Designer approved successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to approve designer']);
            }
        } catch (\Exception $e) {
            error_log("Designer approval error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Failed to approve designer']);
        }
        
        exit;
    }
    
    /**
     * Reject designer
     */
    public function reject($id) {
        $this->checkRole('admin');
        
        header('Content-Type: application/json');
        
        try {
            $reason = trim($this->input('reason'));
            
            if (empty($reason)) {
                echo json_encode(['success' => false, 'message' => 'Rejection reason is required']);
                exit;
            }
            
            $designer = $this->designerModel->find($id);
            
            if (!$designer) {
                echo json_encode(['success' => false, 'message' => 'Designer not found']);
                exit;
            }
            
            if ($designer['status'] !== 'pending') {
                echo json_encode([
                    'success' => false,
                    'message' => 'Designer is already ' . $designer['status'],
                ]);
                exit;
            }
            
            $result = $this->designerModel->reject($id, $reason);
            
            if ($result) {
                error_log("Designer ID $id rejected by admin ID " . $_SESSION['user_id']);
                echo json_encode(['success' => true, 'message' => 'Designer rejected successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to reject designer']);
            }
        } catch (\Exception $e) {
            error_log("Designer rejection error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Failed to reject designer']);
        }
        
        exit;
    }
    
    /**
     * Export designers to CSV
     */
    public function export() {
        $this->checkRole('admin');
        
        try {
            $designers = $this->designerModel->getAll();
            
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="designers_' . date('Y-m-d') . '.csv"');
            
            $output = fopen('php://output', 'w');
            
            fputcsv($output, [
                'ID', 'First Name', 'Last Name', 'Email', 'Contact',
                'Alumni Of', 'Status', 'Applied On',
            ]);
            
            foreach ($designers as $designer) {
                fputcsv($output, [
                    $designer['id'],
                    $designer['first_name'],
                    $designer['last_name'],
                    $designer['email'],
                    $designer['personal_contact'],
                    $designer['alumni_of'] ?? '',
                    $designer['status'],
                    $designer['created_at'],
                ]);
            }
            
            fclose($output);
            exit;
        } catch (\Exception $e) {
            error_log("Designer export error: " . $e->getMessage());
            $_SESSION['error'] = 'Failed to export designers';
            $this->redirect('/admin/designers');
        }
    }
    
    // =========================================================================
    // Private helpers
    // =========================================================================
    
    /**
     * Collect + trim every expected POST field into one array
     */
    private function collectFormData(): array {
        $fields = [
            'username', 'first_name', 'middle_name', 'last_name',
            'date_of_birth',
            'alternate_contact',
            'personal_contact', 'email',
            'complete_address', 'area_location',
            'country', 'state', 'district', 'city', 'zip_code',
            'aadhaar_number',
            'alumni_of', 'industrial_experience', 'fashion_show_participation',
            'work_portfolio',
            'password', 'status', 'rejection_reason',
        ];

        $data = [];
        foreach ($fields as $field) {
            $val          = $this->input($field);
            $data[$field] = ($val !== null) ? trim($val) : null;
        }

        // Strip spaces from Aadhaar number if provided
        if (!empty($data['aadhaar_number'])) {
            $data['aadhaar_number'] = preg_replace('/\s+/', '', $data['aadhaar_number']);
        }

        return $data;
    }
    
    /**
     * Validate required fields + basic format checks
     * Pass $excludeId = null for create, integer for update
     */
    private function validateDesignerData(array $data, $excludeId = null): array {
        $errors = [];

        $required = [
            'first_name'       => 'First name',
            'last_name'        => 'Last name',
            'date_of_birth'    => 'Date of birth',
            'personal_contact' => 'Personal contact',
            'email'            => 'Email',
            'complete_address' => 'Complete address',
            'area_location'    => 'Area / location',
            'country'          => 'Country',
            'state'            => 'State',
            'district'         => 'District',
            'city'             => 'City',
            'zip_code'         => 'ZIP code',
        ];

        foreach ($required as $key => $label) {
            if (empty($data[$key])) {
                $errors[$key] = "$label is required";
            }
        }

        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email address';
        }

        if (!empty($data['personal_contact'])
            && !preg_match('/^[0-9+\-\s]{7,15}$/', $data['personal_contact'])
        ) {
            $errors['personal_contact'] = 'Invalid contact number';
        }

        if (!empty($data['aadhaar_number'])
            && !preg_match('/^\d{12}$/', $data['aadhaar_number'])
        ) {
            $errors['aadhaar_number'] = 'Aadhaar must be exactly 12 digits';
        }

        // Password only required on create
        if ($excludeId === null && empty($data['password'])) {
            $errors['password'] = 'Password is required';
        }

        return $errors;
    }
    
    /**
     * Move an uploaded file into /public/uploads/designers/
     * Returns the path relative to /public/ or null on failure
     */
    private function handleFileUpload(array $file, string $type): ?string {
        $allowedMimes = [
            'signature'     => ['image/jpeg', 'image/png', 'image/gif'],
            'photo'         => ['image/jpeg', 'image/png'],
            'resume'        => ['application/pdf'],
            'aadhaar_front' => ['image/jpeg', 'image/png', 'application/pdf'],
            'aadhaar_back'  => ['image/jpeg', 'image/png', 'application/pdf'],
        ];
        
        $mimes = $allowedMimes[$type] ?? ['image/jpeg', 'image/png', 'application/pdf'];
        
        if (!in_array($file['type'], $mimes, true)) {
            return null;
        }
        
        if ($file['size'] > 5 * 1024 * 1024) {   // 5 MB hard cap
            return null;
        }
        
        $ext       = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename  = $type . '_' . time() . '_' . uniqid() . '.' . $ext;
        $uploadDir = BASE_PATH . '/public/uploads/designers/';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            return 'uploads/designers/' . $filename;
        }
        
        return null;
    }
    
    /**
     * Build a unique username from first + last name
     */
    private function generateUsername(string $first, string $last): string {
        $base     = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $first . $last));
        $username = $base;
        $i        = 1;
        
        while ($this->designerModel->usernameExists($username)) {
            $username = $base . $i++;
        }
        
        return $username;
    }


    // ── New method: Verify Aadhaar ────────────────────────────────────────────────
    public function verifyAadhaar($id) {
        $this->checkRole('admin');
        header('Content-Type: application/json');

        try {
            $designer = $this->designerModel->find((int)$id);

            if (!$designer) {
                echo json_encode(['success' => false, 'message' => 'Designer not found']);
                exit;
            }

            if (empty($designer['aadhaar_number'])) {
                echo json_encode(['success' => false, 'message' => 'No Aadhaar number on record']);
                exit;
            }

            if (empty($designer['aadhaar_front_file'])) {
                echo json_encode(['success' => false, 'message' => 'No Aadhaar image uploaded yet']);
                exit;
            }

            $this->designerModel->markAadhaarVerified((int)$id);

            error_log("Aadhaar verified for designer ID $id by admin ID " . ($_SESSION['user_id'] ?? '?'));

            echo json_encode([
                'success' => true,
                'message' => 'Aadhaar verified successfully',
            ]);

        } catch (\Exception $e) {
            error_log("Aadhaar verify error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Failed to verify Aadhaar']);
        }
        exit;
    }

    
    public function flagAadhaar($id) {
        $this->checkRole('admin');
        header('Content-Type: application/json');

        try {
            $reason   = trim($this->input('reason'));
            $designer = $this->designerModel->find((int)$id);

            if (!$designer) {
                echo json_encode(['success' => false, 'message' => 'Designer not found']);
                exit;
            }

            if (empty($reason)) {
                echo json_encode(['success' => false, 'message' => 'Please provide a reason for flagging']);
                exit;
            }

            // Delete physical files
            foreach (['aadhaar_front_file', 'aadhaar_back_file'] as $col) {
                if (!empty($designer[$col])) {
                    $path = BASE_PATH . '/public/' . $designer[$col];
                    if (file_exists($path)) @unlink($path);
                }
            }

            $this->designerModel->flagAadhaarMismatch((int)$id, $reason);

            error_log("Aadhaar flagged for designer ID $id by admin ID " .
                    ($_SESSION['user_id'] ?? '?') . ". Reason: $reason");

            echo json_encode([
                'success' => true,
                'message' => 'Aadhaar flagged. Designer will be notified to re-upload.',
            ]);

        } catch (\Exception $e) {
            error_log("Aadhaar flag error: " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Failed to flag Aadhaar']);
        }
        exit;
    }


}
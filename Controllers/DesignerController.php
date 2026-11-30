<?php
namespace Controllers;

use Models\Designer;
use Models\Setting;
use Models\Product;
use Models\ProductImage;
use Models\Discount;
use Models\Review;

class DesignerController extends Controller {
    private $designerModel;
    private $settingModel;
    
    public function __construct() {
        $this->designerModel = new Designer();
        $this->settingModel = new Setting();
    }
    
    /**
     * Show registration form
     */
    public function showRegistration() {
        $settings = $this->settingModel->getAllAsArray();
        $this->view('designer/auth/register', [
            'settings' => $settings,
        ]);
    }
    
    /**
     * Handle registration - NO CSRF VALIDATION
     */
    public function register() {
        header('Content-Type: application/json');
        
        try {
            // Collect email first for validation
            $email = trim(strtolower($this->input('email')));
            
            if (empty($email)) {
                throw new \Exception('Email is required');
            }
            
            // Check if email exists
            if ($this->designerModel->emailExists($email)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Email already registered'
                ]);
                exit;
            }
            
            // Collect all form data
            $data = $this->collectFormData();
            
            // Validate required fields
            $this->validateRequiredFields($data);
            
            // Create designer record
            $designerId = $this->designerModel->register($data);
            
            if (!$designerId) {
                throw new \Exception('Failed to register designer');
            }
            
            // Handle file uploads (mandatory — failures should not silently pass)
            try {
                $this->handleFileUploads($designerId);
            } catch (\Exception $e) {
                error_log("File upload error: " . $e->getMessage());
                throw $e;
            }
            
            // Log success
            error_log("Designer registered successfully: ID $designerId, Email: $email");
            
            echo json_encode([
                'success' => true,
                'message' => 'Registration submitted successfully! You will receive an email once approved.',
                'designer_id' => $designerId
            ]);
            
        } catch (\Exception $e) {
            error_log("Designer Registration Error: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
        
        exit;
    }
    
    /**
     * Collect form data
     */
    private function collectFormData() {
        return [
            // Personal
            'first_name'              => trim($this->input('first_name')),
            'middle_name'             => trim($this->input('middle_name')),
            'last_name'               => trim($this->input('last_name')),
            'date_of_birth'           => $this->input('date_of_birth'),

            // Contact — renamed guardian_contact → alternate_contact
            'personal_contact'        => $this->input('personal_contact'),
            'alternate_contact'       => $this->input('alternate_contact'),
            'email'                   => trim(strtolower($this->input('email'))),
            'complete_address'        => trim($this->input('complete_address')),
            'area_location'           => trim($this->input('area_location')),
            'country'                 => $this->input('country'),
            'state'                   => $this->input('state'),
            'district'                => $this->input('district'),
            'city'                    => $this->input('city'),
            'zip_code'                => $this->input('zip_code'),

            // Aadhaar — strip spaces before storing
            'aadhaar_number'          => preg_replace('/\s+/', '', $this->input('aadhaar_number')),

            // Qualifications & Experience
            'alumni_of'                  => trim($this->input('alumni_of')),
            'industrial_experience'      => trim($this->input('industrial_experience')),
            'fashion_show_participation' => trim($this->input('fashion_show_participation')),

            // Professional
            'work_portfolio'          => trim($this->input('work_portfolio')),
            'password'                => $this->input('password'),
        ];
    }
    
    /**
     * Validate required fields
     */
    private function validateRequiredFields($data) {
        $required = [
            'first_name'            => 'First name',
            'last_name'             => 'Last name',
            'date_of_birth'         => 'Date of birth',
            'personal_contact'      => 'Personal contact number',
            'email'                 => 'Email',
            'complete_address'      => 'Complete address',
            'area_location'         => 'Area/Location',
            'country'               => 'Country',
            'state'                 => 'State',
            'district'              => 'District',
            'city'                  => 'City',
            'zip_code'              => 'Zip code',
            'aadhaar_number'        => 'Aadhaar number',
            'alumni_of'             => 'Alumni of',
            'industrial_experience' => 'Industrial experience',
            'password'              => 'Password',
        ];

        foreach ($required as $field => $label) {
            if (empty($data[$field])) {
                throw new \Exception($label . ' is required');
            }
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new \Exception('Invalid email address format');
        }

        if (strlen($data['password']) < 8) {
            throw new \Exception('Password must be at least 8 characters long');
        }

        if (!preg_match('/^[0-9+\-\s()]{10,15}$/', $data['personal_contact'])) {
            throw new \Exception('Invalid personal contact number format');
        }

        // Validate Aadhaar — must be exactly 12 digits
        if (!preg_match('/^\d{12}$/', $data['aadhaar_number'])) {
            throw new \Exception('Aadhaar number must be exactly 12 digits');
        }

        // Validate portfolio URL if provided
        if (!empty($data['work_portfolio']) && !filter_var($data['work_portfolio'], FILTER_VALIDATE_URL)) {
            throw new \Exception('Invalid work portfolio URL format');
        }
    }
    
    /**
     * Handle file uploads
     */
    private function handleFileUploads($designerId) {
        $uploadDir = BASE_PATH . '/public/uploads/designers/' . $designerId . '/';

        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0755, true)) {
                throw new \Exception('Failed to create upload directory');
            }
        }

        // ── Mandatory uploads ───────────────────────────────────────────────
        if (!isset($_FILES['signature']) || $_FILES['signature']['error'] !== UPLOAD_ERR_OK) {
            throw new \Exception('Signature upload is required');
        }
        if (!isset($_FILES['resume']) || $_FILES['resume']['error'] !== UPLOAD_ERR_OK) {
            throw new \Exception('Resume upload is required');
        }
        if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            throw new \Exception('Professional photo upload is required');
        }

        $this->uploadFile($_FILES['signature'], $uploadDir, 'signature', 20 * 1024, $designerId);
        $this->uploadFile($_FILES['resume'],    $uploadDir, 'resume',    500 * 1024, $designerId);
        $this->uploadFile($_FILES['photo'],     $uploadDir, 'photo',     100 * 1024, $designerId);

        // ── Aadhaar uploads (required) ────────────────────────────────────────
        if (!isset($_FILES['aadhaar_front']) || $_FILES['aadhaar_front']['error'] !== UPLOAD_ERR_OK) {
            throw new \Exception('Aadhaar front image is required');
        }
        if (!isset($_FILES['aadhaar_back']) || $_FILES['aadhaar_back']['error'] !== UPLOAD_ERR_OK) {
            throw new \Exception('Aadhaar back image is required');
        }

        $this->uploadFile($_FILES['aadhaar_front'], $uploadDir, 'aadhaar_front', 500 * 1024, $designerId);
        $this->uploadFile($_FILES['aadhaar_back'],  $uploadDir, 'aadhaar_back',  500 * 1024, $designerId);
    }
    
    /**
     * Upload single file
     */
    private function uploadFile($file, $uploadDir, $type, $maxSize, $designerId) {
        if ($file['size'] > $maxSize) {
            throw new \Exception(ucfirst(str_replace('_', ' ', $type)) . ' file exceeds maximum allowed (' . ($maxSize / 1024) . ' KB)');
        }
        if ($file['size'] === 0) {
            throw new \Exception(ucfirst(str_replace('_', ' ', $type)) . ' file is empty');
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        $allowed = [
            'signature'     => ['jpg', 'jpeg', 'png'],
            'resume'        => ['pdf', 'doc', 'docx'],
            'photo'         => ['jpg', 'jpeg', 'png'],
            'aadhaar_front' => ['jpg', 'jpeg', 'png', 'pdf'],
            'aadhaar_back'  => ['jpg', 'jpeg', 'png', 'pdf'],
        ];

        if (!isset($allowed[$type]) || !in_array($ext, $allowed[$type])) {
            throw new \Exception('Invalid file type for ' . $type . '. Allowed: ' . implode(', ', $allowed[$type]));
        }

        $filename = $type . '_' . time() . '_' . uniqid() . '.' . $ext;
        $filepath = $uploadDir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $filepath)) {
            throw new \Exception('Failed to save ' . $type . ' file');
        }

        $relativePath = 'uploads/designers/' . $designerId . '/' . $filename;
        $this->designerModel->updateFiles($designerId, $type, $relativePath);

        error_log("File uploaded: $relativePath");
    }
    
    /**
     * Show status check page
     */
    public function showStatus() {
        $settings = $this->settingModel->getAllAsArray();
        $this->view('designer/status', [
            'settings' => $settings
        ]);
    }
    
    /**
     * Check registration status via AJAX
     */
    public function checkStatus() {
        header('Content-Type: application/json');
        
        $email = trim($this->input('email'));
        
        if (empty($email)) {
            echo json_encode([
                'success' => false,
                'message' => 'Email address is required'
            ]);
            exit;
        }
        
        $designer = $this->designerModel->findByEmail($email);
        
        if (!$designer) {
            echo json_encode([
                'success' => false,
                'message' => 'No registration found with this email address'
            ]);
            exit;
        }
        
        echo json_encode([
            'success' => true,
            'status' => $designer['status'],
            'message' => $this->getStatusMessage($designer['status']),
            'rejection_reason' => $designer['rejection_reason'] ?? null,
            'registered_on' => date('F j, Y', strtotime($designer['created_at']))
        ]);
        exit;
    }
    
    /**
     * Get human-readable status message
     */
    private function getStatusMessage($status) {
        $messages = [
            'pending' => 'Your application is currently under review. We will notify you once a decision has been made.',
            'approved' => 'Congratulations! Your application has been approved. You can now login to your designer account.',
            'rejected' => 'We regret to inform you that your application has been rejected.'
        ];
        
        return $messages[$status] ?? 'Application status unknown';
    }


    /**
     * Update designer profile
     */
    public function updateProfile() {
        header('Content-Type: application/json');
        
        // Check if designer is logged in
        if (!isset($_SESSION['designer_id'])) {
            echo json_encode([
                'success' => false,
                'message' => 'Please login to update your profile'
            ]);
            exit;
        }
        
        try {
            $designerId = $_SESSION['designer_id'];
            
            // Collect all form data
            $data = [
                // Personal Information
                'first_name' => trim($this->input('first_name')),
                'middle_name' => trim($this->input('middle_name')),
                'last_name' => trim($this->input('last_name')),
                'date_of_birth' => $this->input('date_of_birth'),
                'blood_group' => $this->input('blood_group'),
                
                // Family Information
                'father_husband_name' => trim($this->input('father_husband_name')),
                'mother_name' => trim($this->input('mother_name')),
                'spouse_name' => trim($this->input('spouse_name')),
                'guardian_occupation' => trim($this->input('guardian_occupation')),
                'alternate_contact' => $this->input('alternate_contact'),
                
                // Address Information
                'complete_address' => trim($this->input('complete_address')),
                'area_location' => trim($this->input('area_location')),
                'country' => $this->input('country'),
                'state' => $this->input('state'),
                'district' => $this->input('district'),
                'city' => $this->input('city'),
                'zip_code' => $this->input('zip_code'),
                
                // Qualifications & Experience
                'alumni_of' => trim($this->input('alumni_of')),
                'industrial_experience' => trim($this->input('industrial_experience')),
                'fashion_show_participation' => trim($this->input('fashion_show_participation')),
                
                // Professional Details
                'work_portfolio' => trim($this->input('work_portfolio'))
            ];
            
            // Validate required fields
            $this->validateProfileUpdate($data);
            
            // Update profile
            $updated = $this->designerModel->updateProfile($designerId, $data);
            
            if (!$updated) {
                throw new \Exception('Failed to update profile');
            }
            
            error_log("Designer profile updated successfully: ID $designerId");
            
            echo json_encode([
                'success' => true,
                'message' => 'Profile updated successfully!'
            ]);
            
        } catch (\Exception $e) {
            error_log("Profile Update Error: " . $e->getMessage());
            
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
        
        exit;
    }

    /**
     * Validate profile update data
     */
    private function validateProfileUpdate($data) {
        $required = [
            'first_name' => 'First name',
            'last_name' => 'Last name',
            'date_of_birth' => 'Date of birth',
            'complete_address' => 'Complete address',
            'area_location' => 'Area/Location',
            'country' => 'Country',
            'state' => 'State',
            'district' => 'District',
            'city' => 'City',
            'zip_code' => 'Zip code',
            'alumni_of' => 'Alumni of',
            'industrial_experience' => 'Industrial experience',
        ];
        
        foreach ($required as $field => $label) {
            if (empty($data[$field])) {
                throw new \Exception($label . ' is required');
            }
        }
        
        // Validate URL if provided
        if (!empty($data['work_portfolio']) && !filter_var($data['work_portfolio'], FILTER_VALIDATE_URL)) {
            throw new \Exception('Invalid work portfolio URL format');
        }
    }

    /**
     * Change password
     */
    public function changePassword() {
        header('Content-Type: application/json');
        
        // Check if designer is logged in
        if (!isset($_SESSION['designer_id'])) {
            echo json_encode([
                'success' => false,
                'message' => 'Please login to change your password'
            ]);
            exit;
        }
        
        try {
            $designerId = $_SESSION['designer_id'];
            $currentPassword = $this->input('current_password');
            $newPassword = $this->input('new_password');
            
            // Validate inputs
            if (empty($currentPassword) || empty($newPassword)) {
                throw new \Exception('Both current and new password are required');
            }
            
            if (strlen($newPassword) < 8) {
                throw new \Exception('New password must be at least 8 characters long');
            }
            
            // Verify current password
            if (!$this->designerModel->verifyPassword($designerId, $currentPassword)) {
                throw new \Exception('Current password is incorrect');
            }
            
            // Update password
            $updated = $this->designerModel->updatePassword($designerId, $newPassword);
            
            if (!$updated) {
                throw new \Exception('Failed to update password');
            }
            
            error_log("Designer password changed successfully: ID $designerId");
            
            echo json_encode([
                'success' => true,
                'message' => 'Password changed successfully!'
            ]);
            
        } catch (\Exception $e) {
            error_log("Password Change Error: " . $e->getMessage());
            
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
        
        exit;
    }


    public function profile($username) {
        $productModel = new Product();
        $productImageModel = new ProductImage();
        $discountModel = new Discount();
        $reviewModel = new Review();
        
        // Find designer by username
        $designer = $this->designerModel->findByUsername($username);
        
        if (!$designer || $designer['status'] !== 'approved') {
            $_SESSION['error'] = 'Designer not found or not approved';
            $this->redirect('/');
            return;
        }
        
        // Get all products by this designer
        $products = $productModel->getByDesigner($designer['id']);
        
        // Apply discounts and get images for products
        $products = $this->applyDiscountsToProducts($products, $productImageModel, $discountModel, $reviewModel);
        
        // Get settings
        $settings = $this->settingModel->getAllAsArray();
        
        // Calculate designer stats
        $totalProducts = count($products);
        
        $this->view('designer-profile', [
            'designer' => $designer,
            'products' => $products,
            'totalProducts' => $totalProducts,
            'settings' => $settings
        ]);
    }

    /**
     * Apply discounts to products (reusable method)
     */
    private function applyDiscountsToProducts($products, $productImageModel, $discountModel, $reviewModel) {
        foreach ($products as &$product) {
            // Get primary image
            $images = $productImageModel->getByProduct($product['id']);
            $product['primary_image'] = null;
            
            if (!empty($images)) {
                foreach ($images as $image) {
                    if ($image['is_primary']) {
                        $product['primary_image'] = $image['image_path'];
                        break;
                    }
                }
                if (!$product['primary_image'] && !empty($images)) {
                    $product['primary_image'] = $images[0]['image_path'];
                }
            }
            
            // Get applicable discount
            $discount = $discountModel->getForProduct($product['id'], $product['category_id']);
            
            if ($discount) {
                $originalPrice = floatval($product['product_price']);
                $discountAmount = 0;
                
                switch ($discount['discount_type']) {
                    case 'flat':
                        $discountAmount = floatval($discount['discount_value']);
                        break;
                        
                    case 'percentage':
                        $discountAmount = ($originalPrice * floatval($discount['discount_value'])) / 100;
                        if (!empty($discount['max_discount_amount'])) {
                            $discountAmount = min($discountAmount, floatval($discount['max_discount_amount']));
                        }
                        break;
                        
                    case 'bxgy':
                        if (!empty($discount['buy_quantity']) && !empty($discount['get_quantity'])) {
                            $totalItems = intval($discount['buy_quantity']) + intval($discount['get_quantity']);
                            $freeItems = intval($discount['get_quantity']);
                            $effectiveDiscount = ($freeItems / $totalItems) * 100;
                            $discountAmount = ($originalPrice * $effectiveDiscount) / 100;
                        }
                        break;
                        
                    case 'bulk':
                        $discountAmount = ($originalPrice * floatval($discount['discount_value'])) / 100;
                        break;
                        
                    default:
                        $discountAmount = ($originalPrice * floatval($discount['discount_value'])) / 100;
                        break;
                }
                
                $product['discount_price'] = max(0, $originalPrice - $discountAmount);
                $product['discount_amount'] = $discountAmount;
                $product['discount_percentage'] = $originalPrice > 0 ? round(($discountAmount / $originalPrice) * 100) : 0;
                $product['discount_name'] = $discount['discount_name'];
            } else {
                $product['discount_price'] = null;
                $product['discount_amount'] = 0;
                $product['discount_percentage'] = 0;
                $product['discount_name'] = null;
            }
            
            // Get ratings
            $ratingData = $reviewModel->getAverageRating($product['id']);
            $product['average_rating'] = $ratingData['avg_rating'] ?? 0;
            $product['review_count'] = $ratingData['total_reviews'] ?? 0;
        }
        
        return $products;
    }

}
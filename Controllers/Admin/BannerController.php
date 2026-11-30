<?php

namespace Controllers\Admin;

use Controllers\Controller;
use Models\Banner;
use Models\Discount;
use Models\Category;
use Models\Product;

class BannerController extends Controller {
    private $bannerModel;
    private $discountModel;
    private $categoryModel;
    private $productModel;
    
    public function __construct() {
        $this->bannerModel = new Banner();
        $this->discountModel = new Discount();
        $this->categoryModel = new Category();
        $this->productModel = new Product();
    }
    
    /**
     * LIST ALL BANNERS
     */
    public function index() {
        $this->checkRole('admin');
        
        $banners = $this->bannerModel->getAllForAdmin();
        
        $this->view('admin/banners/index', [
            'title' => 'Manage Banners',
            'banners' => $banners,
            'breadcrumbs' => [
                ['title' => 'Banners', 'url' => '']
            ]
        ]);
    }
    
    /**
     * SHOW CREATE FORM
     */
    public function create() {
        $this->checkRole('admin');
        
        // Get data for dropdowns (from existing tables)
        $discounts = $this->discountModel->getActive();
        $categories = $this->categoryModel->getActive();
        $products = $this->productModel->getAll();
        
        $this->view('admin/banners/create', [
            'title' => 'Create Banner',
            'discounts' => $discounts,
            'categories' => $categories,
            'products' => $products,
            'breadcrumbs' => [
                ['title' => 'Banners', 'url' => '/admin/banners'],
                ['title' => 'Create', 'url' => '']
            ]
        ]);
    }
    
    /**
     * STORE NEW BANNER
     */
    public function store() {
        $this->checkRole('admin');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/admin/banners');
            exit;
        }
        
        // Validate input
        $errors = $this->validateBanner($_POST, $_FILES);
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old_input'] = $_POST;
            header('Location: ' . BASE_URL . '/admin/banners/create');
            exit;
        }
        
        // Handle image uploads
        $bannerImage = $this->uploadBannerImage($_FILES['banner_image'], 'desktop');
        
        if (!$bannerImage) {
            $_SESSION['error'] = 'Failed to upload banner image';
            $_SESSION['old_input'] = $_POST;
            header('Location: ' . BASE_URL . '/admin/banners/create');
            exit;
        }
        
        $bannerImageMobile = null;
        if (!empty($_FILES['banner_image_mobile']['name'])) {
            $bannerImageMobile = $this->uploadBannerImage($_FILES['banner_image_mobile'], 'mobile');
        }
        
        // Prepare data
        $data = [
            'banner_title' => trim($_POST['banner_title']),
            'banner_subtitle' => !empty($_POST['banner_subtitle']) ? trim($_POST['banner_subtitle']) : null,
            'banner_image' => $bannerImage,
            'banner_image_mobile' => $bannerImageMobile,
            'link_type' => $_POST['link_type'],
            'link_id' => !empty($_POST['link_id']) ? (int)$_POST['link_id'] : null,
            'link_url' => !empty($_POST['link_url']) ? trim($_POST['link_url']) : null,
            'button_text' => !empty($_POST['button_text']) ? trim($_POST['button_text']) : null,
            'text_position' => $_POST['text_position'] ?? 'center',
            'text_color' => $_POST['text_color'] ?? '#FFFFFF',
            'button_color' => $_POST['button_color'] ?? '#007bff',
            'display_order' => isset($_POST['display_order']) ? (int)$_POST['display_order'] : 0,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'show_on_mobile' => isset($_POST['show_on_mobile']) ? 1 : 0,
            'show_on_desktop' => isset($_POST['show_on_desktop']) ? 1 : 0,
            'show_on_product_page' => isset($_POST['show_on_product_page']) ? 1 : 0,
            'show_on_homepage' => isset($_POST['show_on_homepage']) ? 1 : 0,
            'show_on_newdroppage' => isset($_POST['show_on_newdroppage']) ? 1 : 0,
            'start_date' => !empty($_POST['start_date']) ? $_POST['start_date'] : null,
            'end_date' => !empty($_POST['end_date']) ? $_POST['end_date'] : null,
            'created_by' => $_SESSION['user_id']
        ];
        
        // Create banner
        $bannerId = $this->bannerModel->create($data);
        
        if ($bannerId) {
            $_SESSION['success'] = 'Banner created successfully!';
            header('Location: ' . BASE_URL . '/admin/banners');
        } else {
            $_SESSION['error'] = 'Failed to create banner';
            header('Location: ' . BASE_URL . '/admin/banners/create');
        }
        exit;
    }
    
    /**
     * SHOW EDIT FORM
     */
    public function edit($id) {
        $this->checkRole('admin');
        
        $banner = $this->bannerModel->findWithRelations($id);
        
        if (!$banner) {
            $_SESSION['error'] = 'Banner not found';
            header('Location: ' . BASE_URL . '/admin/banners');
            exit;
        }
        
        // Get data for dropdowns
        $discounts = $this->discountModel->getActive();
        $categories = $this->categoryModel->getActive();
        $products = $this->productModel->getAll();
        
        $this->view('admin/banners/edit', [
            'title' => 'Edit Banner',
            'banner' => $banner,
            'discounts' => $discounts,
            'categories' => $categories,
            'products' => $products,
            'breadcrumbs' => [
                ['title' => 'Banners', 'url' => '/admin/banners'],
                ['title' => 'Edit', 'url' => '']
            ]
        ]);
    }
    
    /**
     * UPDATE BANNER
     */
    public function update($id) {
        $this->checkRole('admin');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/admin/banners');
            exit;
        }
        
        $banner = $this->bannerModel->find($id);
        
        if (!$banner) {
            $_SESSION['error'] = 'Banner not found';
            header('Location: ' . BASE_URL . '/admin/banners');
            exit;
        }
        
        // Validate input
        $errors = $this->validateBanner($_POST, $_FILES, $id);
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old_input'] = $_POST;
            header('Location: ' . BASE_URL . '/admin/banners/edit/' . $id);
            exit;
        }
        
        // Prepare update data
        $updateData = [
            'banner_title' => trim($_POST['banner_title']),
            'banner_subtitle' => !empty($_POST['banner_subtitle']) ? trim($_POST['banner_subtitle']) : null,
            'link_type' => $_POST['link_type'],
            'link_id' => !empty($_POST['link_id']) ? (int)$_POST['link_id'] : null,
            'link_url' => !empty($_POST['link_url']) ? trim($_POST['link_url']) : null,
            'button_text' => !empty($_POST['button_text']) ? trim($_POST['button_text']) : null,
            'text_position' => $_POST['text_position'] ?? 'center',
            'text_color' => $_POST['text_color'] ?? '#FFFFFF',
            'button_color' => $_POST['button_color'] ?? '#007bff',
            'display_order' => isset($_POST['display_order']) ? (int)$_POST['display_order'] : 0,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'show_on_mobile' => isset($_POST['show_on_mobile']) ? 1 : 0,
            'show_on_desktop' => isset($_POST['show_on_desktop']) ? 1 : 0,
            'show_on_product_page' => isset($_POST['show_on_product_page']) ? 1 : 0,
            'show_on_homepage' => isset($_POST['show_on_homepage']) ? 1 : 0,
            'show_on_newdroppage' => isset($_POST['show_on_newdroppage']) ? 1 : 0,
            'start_date' => !empty($_POST['start_date']) ? $_POST['start_date'] : null,
            'end_date' => !empty($_POST['end_date']) ? $_POST['end_date'] : null
        ];
        
        // Handle desktop image upload
        if (!empty($_FILES['banner_image']['name'])) {
            $newImage = $this->uploadBannerImage($_FILES['banner_image'], 'desktop');
            if ($newImage) {
                // Delete old image
                if (!empty($banner['banner_image'])) {
                    $oldPath = BASE_PATH . '/public/images/banners/' . $banner['banner_image'];
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                $updateData['banner_image'] = $newImage;
            }
        }
        
        // Handle mobile image upload
        if (!empty($_FILES['banner_image_mobile']['name'])) {
            $newMobileImage = $this->uploadBannerImage($_FILES['banner_image_mobile'], 'mobile');
            if ($newMobileImage) {
                // Delete old mobile image
                if (!empty($banner['banner_image_mobile'])) {
                    $oldPath = BASE_PATH . '/public/images/banners/' . $banner['banner_image_mobile'];
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                $updateData['banner_image_mobile'] = $newMobileImage;
            }
        }
        
        // Update banner
        $result = $this->bannerModel->update($id, $updateData);
        
        if ($result) {
            $_SESSION['success'] = 'Banner updated successfully!';
        } else {
            $_SESSION['error'] = 'Failed to update banner';
        }
        
        header('Location: ' . BASE_URL . '/admin/banners');
        exit;
    }
    
    /**
     * DELETE BANNER
     */
    public function delete($id) {
        $this->checkRole('admin');
        
        $banner = $this->bannerModel->find($id);
        
        if (!$banner) {
            $_SESSION['error'] = 'Banner not found';
        } elseif ($this->bannerModel->delete($id)) {
            $_SESSION['success'] = 'Banner deleted successfully!';
        } else {
            $_SESSION['error'] = 'Failed to delete banner';
        }
        
        header('Location: ' . BASE_URL . '/admin/banners');
        exit;
    }
    
    /**
     * TOGGLE STATUS
     */
    public function toggleStatus($id) {
        $this->checkRole('admin');
        
        if ($this->bannerModel->toggleStatus($id)) {
            $_SESSION['success'] = 'Banner status updated!';
        } else {
            $_SESSION['error'] = 'Failed to update status';
        }
        
        header('Location: ' . BASE_URL . '/admin/banners');
        exit;
    }
    
    /**
     * VALIDATE BANNER DATA
     */
    private function validateBanner($data, $files, $id = null) {
        $errors = [];
        
        // Title required
        if (empty(trim($data['banner_title']))) {
            $errors['banner_title'] = 'Banner title is required';
        }
        
        // Image required for new banners
        if (!$id && empty($files['banner_image']['name'])) {
            $errors['banner_image'] = 'Banner image is required';
        }
        
        // Validate image type
        if (!empty($files['banner_image']['name'])) {
            $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            if (!in_array($files['banner_image']['type'], $allowed)) {
                $errors['banner_image'] = 'Invalid image format. Allowed: JPG, PNG, WEBP';
            }
            
            // Check file size (max 5MB)
            if ($files['banner_image']['size'] > 5 * 1024 * 1024) {
                $errors['banner_image'] = 'Image size must be less than 5MB';
            }
        }
        
        // Link type required
        if (empty($data['link_type'])) {
            $errors['link_type'] = 'Link type is required';
        }
        
        // Validate link_id for discount/product/category
        if (in_array($data['link_type'], ['discount', 'product', 'category'])) {
            if (empty($data['link_id'])) {
                $errors['link_id'] = 'Please select a ' . $data['link_type'];
            }
        }
        
        // Validate URL for external/page
        if (in_array($data['link_type'], ['external', 'page'])) {
            if (empty(trim($data['link_url'] ?? ''))) {
                $errors['link_url'] = 'URL is required for ' . $data['link_type'];
            }
        }
        
        // Validate dates
        if (!empty($data['start_date']) && !empty($data['end_date'])) {
            if (strtotime($data['end_date']) < strtotime($data['start_date'])) {
                $errors['end_date'] = 'End date must be after start date';
            }
        }
        
        return $errors;
    }
    
    /**
     * UPLOAD BANNER IMAGE
     */
    private function uploadBannerImage($file, $type = 'desktop') {
        if (empty($file['name'])) {
            return null;
        }
        
        $uploadDir = BASE_PATH . '/public/images/banners/';
        
        // Create directory if not exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = 'banner_' . $type . '_' . time() . '_' . uniqid() . '.' . $extension;
        $targetPath = $uploadDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return $filename;
        }
        
        return null;
    }
}
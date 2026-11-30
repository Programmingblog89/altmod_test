<?php
// Controllers/Admin/BrandController.php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\Brand;

class BrandController extends Controller {
    private $brandModel;
    
    public function __construct() {
        $this->brandModel = new Brand();
    }
    
    public function index() {
        $this->checkRole('admin');
        
        $brands = $this->brandModel->getAll();
        
        $this->view('admin.brands.index', [
            'brands' => $brands
        ]);
    }
    
    public function create() {
        $this->checkRole('admin');
        
        $this->view('admin.brands.create', [
            'csrf_token' => $this->generateCsrf()
        ]);
    }
    
    public function store() {
        $this->checkRole('admin');
        $this->validateCsrf();
        
        // Handle image upload
        $imageName = 'default.jpg';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $imageName = $this->uploadBrandImage($_FILES['image']);
            if (!$imageName) {
                $_SESSION['error'] = 'Failed to upload image';
                $this->redirect('/admin/brands/create');
            }
        }
        
        // Create brand
        $data = [
            'name' => $this->input('name'),
            'image' => $imageName,
            'is_active' => $this->input('is_active') ? 1 : 0,
            'added_by' => $_SESSION['user_id'],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $brandId = $this->brandModel->create($data);
        
        if ($brandId) {
            $_SESSION['success'] = 'Brand created successfully';
            $this->redirect('/admin/brands');
        } else {
            $_SESSION['error'] = 'Failed to create brand';
            $this->redirect('/admin/brands/create');
        }
    }
    
    public function edit($id) {
        $this->checkRole('admin');
        
        $brand = $this->brandModel->find($id);
        
        if (!$brand) {
            $_SESSION['error'] = 'Brand not found';
            $this->redirect('/admin/brands');
        }
        
        $this->view('admin.brands.edit', [
            'brand' => $brand,
            'csrf_token' => $this->generateCsrf()
        ]);
    }
    
    public function update($id) {
        $this->checkRole('admin');
        $this->validateCsrf();
        
        $brand = $this->brandModel->find($id);
        
        if (!$brand) {
            $_SESSION['error'] = 'Brand not found';
            $this->redirect('/admin/brands');
        }
        
        // Handle image upload
        $imageName = $brand['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $newImage = $this->uploadBrandImage($_FILES['image']);
            if ($newImage) {
                // Delete old image
                if ($brand['image'] && $brand['image'] !== 'default.jpg') {
                    $oldImagePath = BASE_PATH . '/public/images/brands/' . $brand['image'];
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
                $imageName = $newImage;
            }
        }
        
        // Update brand
        $data = [
            'name' => $this->input('name'),
            'image' => $imageName,
            'is_active' => $this->input('is_active') ? 1 : 0,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $result = $this->brandModel->update($id, $data);
        
        if ($result) {
            $_SESSION['success'] = 'Brand updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update brand';
        }
        
        $this->redirect('/admin/brands');
    }
    
    public function delete($id) {
        $this->checkRole('admin');
        
        $brand = $this->brandModel->find($id);
        
        if (!$brand) {
            $_SESSION['error'] = 'Brand not found';
            $this->redirect('/admin/brands');
        }
        
        // Delete image file
        if ($brand['image'] && $brand['image'] !== 'default.jpg') {
            $imagePath = BASE_PATH . '/public/images/brands/' . $brand['image'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        
        // Delete brand
        $result = $this->brandModel->delete($id);
        
        if ($result) {
            $_SESSION['success'] = 'Brand deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete brand';
        }
        
        $this->redirect('/admin/brands');
    }
    
    private function uploadBrandImage($file) {
        $uploadDir = BASE_PATH . '/public/images/brands/';
        
        // Create directory if not exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Validate file
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($file['type'], $allowedTypes)) {
            return false;
        }
        
        if ($file['size'] > 2 * 1024 * 1024) { // 2MB
            return false;
        }
        
        // Generate unique filename
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'brand_' . time() . '_' . uniqid() . '.' . $extension;
        
        // Move file
        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            return $filename;
        }
        
        return false;
    }
}

?>
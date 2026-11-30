<?php
// Controllers/Admin/CustomizationController.php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\CustomizationCategory;
use Models\CustomizationOption;
use Models\Product;
use Models\ProductImage;
use Models\ProductCustomization;
use Models\CustomizationBanner;

class CustomizationController extends Controller {
    private $categoryModel;
    private $optionModel;
    private $bannerModel;
    
    public function __construct() {
        $this->categoryModel = new CustomizationCategory();
        $this->optionModel = new CustomizationOption();
        $this->bannerModel   = new CustomizationBanner();
    }
    
    // List all categories
    public function categories() {
        $this->checkRole('admin');
        
        $categories = $this->categoryModel->getAll();
        
        $this->view('admin.customization.categories', [
            'categories' => $categories
        ]);
    }
    
    // Add category
    public function addCategory() {
        $this->checkRole('admin');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            
            $data = [
                'category_name' => $this->input('category_name'),
                'category_key' => strtolower(str_replace(' ', '_', $this->input('category_name'))),
                'display_order' => $this->input('display_order', 0),
                'is_active' => $this->input('is_active', 1)
            ];
            
            $id = $this->categoryModel->create($data);
            
            if ($id) {
                $_SESSION['success'] = 'Customization category added successfully';
                $this->redirect('/admin/customization/categories');
            }
        }
        
        $this->view('admin.customization.add-category', [
            'csrf_token' => $this->generateCsrf()
        ]);
    }
    
    // Edit category
    public function editCategory($id) {
        $this->checkRole('admin');
        
        $category = $this->categoryModel->find($id);
        
        if (!$category) {
            $_SESSION['error'] = 'Category not found';
            $this->redirect('/admin/customization/categories');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            
            $data = [
                'category_name' => $this->input('category_name'),
                'category_key' => strtolower(str_replace(' ', '_', $this->input('category_name'))),
                'display_order' => $this->input('display_order', 0),
                'is_active' => $this->input('is_active', 1)
            ];
            
            $this->categoryModel->update($id, $data);
            
            $_SESSION['success'] = 'Category updated successfully';
            $this->redirect('/admin/customization/categories');
        }
        
        $this->view('admin.customization.edit-category', [
            'category' => $category,
            'csrf_token' => $this->generateCsrf()
        ]);
    }
    
    // Delete category
    public function deleteCategory($id) {
        $this->checkRole('admin');
        $this->validateCsrf();
        
        $this->categoryModel->delete($id);
        
        $_SESSION['success'] = 'Category deleted successfully';
        $this->redirect('/admin/customization/categories');
    }
    
    // List all options
    public function options() {
        $this->checkRole('admin');
        
        $options = $this->optionModel->getAllWithCategory();
        $categories = $this->categoryModel->getActive();
        
        $this->view('admin.customization.options', [
            'options' => $options,
            'categories' => $categories
        ]);
    }
    
    // Add option
    public function addOption() {
        $this->checkRole('admin');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            
            $data = [
                'category_id' => $this->input('category_id'),
                'option_name' => $this->input('option_name'),
                'option_key' => strtolower(str_replace(' ', '_', $this->input('option_name'))),
                'price_adjustment' => $this->input('price_adjustment', 0),
                'display_order' => $this->input('display_order', 0),
                'is_default' => $this->input('is_default', 0),
                'is_active' => $this->input('is_active', 1)
            ];
            
            // Handle image upload
            if (isset($_FILES['option_image']) && $_FILES['option_image']['error'] === 0) {
                $imagePath = $this->uploadOptionImage($_FILES['option_image']);
                if ($imagePath) {
                    $data['option_image'] = $imagePath;
                }
            }
            
            $id = $this->optionModel->create($data);
            
            if ($id) {
                $_SESSION['success'] = 'Customization option added successfully';
                $this->redirect('/admin/customization/options');
            }
        }
        
        $categories = $this->categoryModel->getActive();
        
        $this->view('admin.customization.add-option', [
            'categories' => $categories,
            'csrf_token' => $this->generateCsrf()
        ]);
    }
    
    // Edit option
    public function editOption($id) {
        $this->checkRole('admin');
        
        $option = $this->optionModel->find($id);
        
        if (!$option) {
            $_SESSION['error'] = 'Option not found';
            $this->redirect('/admin/customization/options');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            
            $data = [
                'category_id' => $this->input('category_id'),
                'option_name' => $this->input('option_name'),
                'option_key' => strtolower(str_replace(' ', '_', $this->input('option_name'))),
                'price_adjustment' => $this->input('price_adjustment', 0),
                'display_order' => $this->input('display_order', 0),
                'is_default' => $this->input('is_default', 0),
                'is_active' => $this->input('is_active', 1)
            ];
            
            // Handle image upload
            if (isset($_FILES['option_image']) && $_FILES['option_image']['error'] === 0) {
                $imagePath = $this->uploadOptionImage($_FILES['option_image']);
                if ($imagePath) {
                    // Delete old image
                    if ($option['option_image']) {
                        @unlink(BASE_PATH . '/public/images/customizations/' . $option['option_image']);
                    }
                    $data['option_image'] = $imagePath;
                }
            }
            
            $this->optionModel->update($id, $data);
            
            $_SESSION['success'] = 'Option updated successfully';
            $this->redirect('/admin/customization/options');
        }
        
        $categories = $this->categoryModel->getActive();
        
        $this->view('admin.customization.edit-option', [
            'option' => $option,
            'categories' => $categories,
            'csrf_token' => $this->generateCsrf()
        ]);
    }
    
    // Delete option
    public function deleteOption($id) {
        $this->checkRole('admin');
        $this->validateCsrf();
        
        $option = $this->optionModel->find($id);
        
        if ($option && $option['option_image']) {
            @unlink(BASE_PATH . '/public/images/customizations/' . $option['option_image']);
        }
        
        $this->optionModel->delete($id);
        
        $_SESSION['success'] = 'Option deleted successfully';
        $this->redirect('/admin/customization/options');
    }
    
    // Upload option image
    private function uploadOptionImage($file) {
        $uploadDir = BASE_PATH . '/public/images/customizations/';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file['type'], $allowedTypes)) {
            return false;
        }
        
        if ($file['size'] > 2 * 1024 * 1024) {
            return false;
        }
        
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'option_' . time() . '_' . rand(1000, 9999) . '.' . $extension;
        
        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            return $filename;
        }
        
        return false;
    }
    
    // Manage product customizations
    public function productCustomizations() {
        $this->checkRole('admin');
        
        $productModel = new Product();
        $productImageModel = new ProductImage();
        $productCustomizationModel = new ProductCustomization();
        
        $products = $productModel->getAll();
        
        // Get primary image and customization count for each product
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
                if (!$product['primary_image'] && isset($images[0])) {
                    $product['primary_image'] = $images[0]['image_path'];
                }
            }
            
            // Get customization count
            $customizations = $productCustomizationModel->getByProduct($product['id']);
            $product['customization_count'] = count($customizations);
        }
        
        $this->view('admin.customization.product-customizations', [
            'products' => $products
        ]);
    }

    // **UPDATED: Assign customizations with AUTO-DETECTION**
    public function assignToProduct($productId) {
        $this->checkRole('admin');
        
        $productModel = new Product();
        $productImageModel = new ProductImage();
        $productCustomizationModel = new ProductCustomization();
        
        $product = $productModel->find($productId);
        
        if (!$product) {
            $_SESSION['error'] = 'Product not found';
            $this->redirect('/admin/customization/products');
            return;
        }
        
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
            if (!$product['primary_image'] && isset($images[0])) {
                $product['primary_image'] = $images[0]['image_path'];
            }
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            
            $categories = $_POST['categories'] ?? [];
            $required = $_POST['required'] ?? [];
            $categoryOptions = $_POST['category_options'] ?? [];
            $layerPositions = $_POST['layer_positions'] ?? [];
            
            $database = \Database::getInstance();
            $db = $database->getConnection();
            
            // Handle base customization image upload
            if (isset($_FILES['base_customization_image']) && $_FILES['base_customization_image']['error'] === 0) {
                $baseImagePath = $this->uploadCustomizationImage($_FILES['base_customization_image'], 'base');
                if ($baseImagePath) {
                    if (!empty($product['customization_base_image'])) {
                        $oldPath = BASE_PATH . '/public/images/customizations/layers/' . $product['customization_base_image'];
                        if (file_exists($oldPath)) {
                            @unlink($oldPath);
                        }
                    }
                    
                    $sql = "UPDATE products SET customization_base_image = ? WHERE id = ?";
                    $stmt = $db->prepare($sql);
                    $stmt->execute([$baseImagePath, $productId]);
                }
            }
            
            // Get old assignments and images
            $sql = "SELECT category_id, option_id FROM product_customization_options WHERE product_id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$productId]);
            $oldAssignments = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            
            $sql = "SELECT * FROM product_customization_images WHERE product_id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$productId]);
            $oldLayerImages = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            
            $oldAssignmentKeys = [];
            foreach ($oldAssignments as $old) {
                $oldAssignmentKeys[] = $old['category_id'] . '_' . $old['option_id'];
            }
            
            // Remove existing customizations
            $sql = "DELETE FROM product_customizations WHERE product_id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$productId]);
            
            $sql = "DELETE FROM product_customization_options WHERE product_id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$productId]);
            
            $sql = "DELETE FROM product_customization_images WHERE product_id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$productId]);
            
            $newAssignmentKeys = [];
            
            // Add new customizations
            foreach ($categories as $categoryId) {
                $isRequired = in_array($categoryId, $required) ? 1 : 0;
                $productCustomizationModel->addToProduct($productId, $categoryId, $isRequired);
                
                if (isset($categoryOptions[$categoryId]) && !empty($categoryOptions[$categoryId])) {
                    foreach ($categoryOptions[$categoryId] as $optionId) {
                        $assignmentKey = $categoryId . '_' . $optionId;
                        $newAssignmentKeys[] = $assignmentKey;
                        
                        $sql = "INSERT INTO product_customization_options (product_id, category_id, option_id) 
                                VALUES (?, ?, ?)";
                        $stmt = $db->prepare($sql);
                        $stmt->execute([$productId, $categoryId, $optionId]);
                        
                        $layerPosition = $layerPositions[$categoryId][$optionId] ?? 0;
                        
                        $parts = ['left', 'right', 'center'];
                        
                        foreach ($parts as $part) {
                            $fileKey = "layer_image_{$categoryId}_{$optionId}_{$part}";
                            
                            $isNewFileUploaded = isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] === 0;
                            
                            if ($isNewFileUploaded) {
                                // **AUTO-DETECT DIMENSIONS**
                                $layerImagePath = $this->uploadCustomizationImageWithDimensions(
                                    $_FILES[$fileKey], 
                                    "layer_{$productId}_{$optionId}_{$part}",
                                    $db,
                                    $productId,
                                    $categoryId,
                                    $optionId,
                                    $layerPosition,
                                    $part
                                );
                                
                                if ($layerImagePath) {
                                    // Delete old image
                                    foreach ($oldLayerImages as $oldImage) {
                                        if ($oldImage['option_id'] == $optionId && $oldImage['part_position'] == $part) {
                                            $oldImagePath = BASE_PATH . '/public/images/customizations/layers/' . $oldImage['layer_image'];
                                            if (file_exists($oldImagePath)) {
                                                @unlink($oldImagePath);
                                            }
                                            break;
                                        }
                                    }
                                }
                            } else {
                                // Preserve old image
                                foreach ($oldLayerImages as $oldImage) {
                                    if ($oldImage['category_id'] == $categoryId && 
                                        $oldImage['option_id'] == $optionId && 
                                        $oldImage['part_position'] == $part) {
                                        
                                        $sql = "INSERT INTO product_customization_images 
                                                (product_id, category_id, option_id, layer_image, image_width, image_height, layer_position, part_position, part_name) 
                                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                                        $stmt = $db->prepare($sql);
                                        $stmt->execute([
                                            $productId, 
                                            $categoryId, 
                                            $optionId, 
                                            $oldImage['layer_image'],
                                            $oldImage['image_width'],
                                            $oldImage['image_height'],
                                            $layerPosition,
                                            $part,
                                            $oldImage['part_name']
                                        ]);
                                        break;
                                    }
                                }
                            }
                        }
                    }
                }
            }
            
            // Delete removed images
            foreach ($oldLayerImages as $oldImage) {
                $oldKey = $oldImage['category_id'] . '_' . $oldImage['option_id'];
                
                if (!in_array($oldKey, $newAssignmentKeys)) {
                    $imagePath = BASE_PATH . '/public/images/customizations/layers/' . $oldImage['layer_image'];
                    if (file_exists($imagePath)) {
                        @unlink($imagePath);
                    }
                }
            }
            
            $_SESSION['success'] = 'Product customizations updated successfully with auto-detected dimensions';
            $this->redirect('/admin/customization/products');
            return;
        }
        
        // Get all categories
        $allCategories = $this->categoryModel->getActive();
        
        // Get assigned categories
        $assignedCustomizations = $productCustomizationModel->getByProduct($productId);
        $assignedCategoryIds = array_column($assignedCustomizations, 'category_id');
        $requiredCategoryIds = [];
        
        foreach ($assignedCustomizations as $custom) {
            if ($custom['is_required']) {
                $requiredCategoryIds[] = $custom['category_id'];
            }
        }
        
        $database = \Database::getInstance();
        $db = $database->getConnection();
        
        $assignedOptions = [];
        $sql = "SELECT category_id, option_id FROM product_customization_options WHERE product_id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$productId]);
        $optionResults = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        foreach ($optionResults as $opt) {
            if (!isset($assignedOptions[$opt['category_id']])) {
                $assignedOptions[$opt['category_id']] = [];
            }
            $assignedOptions[$opt['category_id']][] = $opt['option_id'];
        }
        
        // Get existing layer images with dimensions
        $existingLayerImages = [];
        $sql = "SELECT * FROM product_customization_images WHERE product_id = ? ORDER BY part_position";
        $stmt = $db->prepare($sql);
        $stmt->execute([$productId]);
        $layerResults = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        foreach ($layerResults as $layer) {
            $key = $layer['category_id'] . '_' . $layer['option_id'];
            if (!isset($existingLayerImages[$key])) {
                $existingLayerImages[$key] = [];
            }
            $existingLayerImages[$key][$layer['part_position']] = $layer;
        }
        
        $this->view('admin.customization.assign-to-product', [
            'product' => $product,
            'allCategories' => $allCategories,
            'assignedCategoryIds' => $assignedCategoryIds,
            'requiredCategoryIds' => $requiredCategoryIds,
            'assignedOptions' => $assignedOptions,
            'existingLayerImages' => $existingLayerImages,
            'csrf_token' => $this->generateCsrf()
        ]);
    }

    // **NEW: Upload with auto-dimension detection**
    private function uploadCustomizationImageWithDimensions($file, $prefix, $db, $productId, $categoryId, $optionId, $layerPosition, $part) {
        $uploadDir = BASE_PATH . '/public/images/customizations/layers/';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $allowedTypes = ['image/png', 'image/webp', 'image/jpeg', 'image/jpg'];
        if (!in_array($file['type'], $allowedTypes)) {
            return false;
        }
        
        // **AUTO-DETECT DIMENSIONS**
        list($width, $height, $type) = getimagesize($file['tmp_name']);
        
        if (!$width || !$height) {
            return false;
        }
        
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = $prefix . '_' . time() . '_' . uniqid() . '.' . $extension;
        
        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            // **SAVE WITH DIMENSIONS**
            $sql = "INSERT INTO product_customization_images 
                    (product_id, category_id, option_id, layer_image, image_width, image_height, layer_position, part_position, part_name) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                $productId, 
                $categoryId, 
                $optionId, 
                $filename,
                $width,
                $height,
                $layerPosition,
                $part,
                ucfirst($part) . ' Part'
            ]);
            
            return $filename;
        }
        
        return false;
    }

    // Original upload method (for base image)
    private function uploadCustomizationImage($file, $prefix) {
        $uploadDir = BASE_PATH . '/public/images/customizations/layers/';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $allowedTypes = ['image/png', 'image/webp', 'image/jpeg', 'image/jpg'];
        if (!in_array($file['type'], $allowedTypes)) {
            return false;
        }
        
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = $prefix . '_' . time() . '_' . uniqid() . '.' . $extension;
        
        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            return $filename;
        }
        
        return false;
    }

    // Remove customization from product
    public function removeFromProduct($productId, $categoryId) {
        $this->checkRole('admin');
        $this->validateCsrf();
        
        $productCustomizationModel = new ProductCustomization();
        $productCustomizationModel->removeFromProduct($productId, $categoryId);
        
        $_SESSION['success'] = 'Customization removed from product';
        $this->redirect('/admin/customization/products');
    }
}
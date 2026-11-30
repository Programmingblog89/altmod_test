<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\Product;
use Models\ProductImage;
use Models\ProductSize;
use Models\ProductSizeChart;
use Models\Category;
use Models\SubCategory;
use Models\Brand;
use Models\Size;
use Models\SizeChart;
use Models\Designer;

class ProductController extends Controller {
    private $productModel;
    private $productImageModel;
    private $productSizeModel;
    private $productSizeChartModel;
    private $categoryModel;
    private $subcategoryModel;
    private $brandModel;
    private $sizeModel;
    private $sizeChartModel;
    private $designerModel;
    
    public function __construct() {
        $this->productModel = new Product();
        $this->productImageModel = new ProductImage();
        $this->productSizeModel = new ProductSize();
        $this->productSizeChartModel = new ProductSizeChart();
        $this->categoryModel = new Category();
        $this->subcategoryModel = new SubCategory();
        $this->brandModel = new Brand();
        $this->sizeModel = new Size();
        $this->sizeChartModel = new SizeChart();
        $this->designerModel = new Designer();
    }
    
    // LIST ALL PRODUCTS
    public function index() {
        $this->checkRole('admin');
        
        $products = $this->productModel->getAll();
        
        // Get primary image for each product
        foreach ($products as &$product) {
            $images = $this->productImageModel->getByProduct($product['id']);
            $product['primary_image'] = null;
            
            if (!empty($images)) {
                foreach ($images as $image) {
                    if ($image['is_primary']) {
                        $product['primary_image'] = $image['image_path'];
                        break;
                    }
                }
                // If no primary, use first image
                if (!$product['primary_image']) {
                    $product['primary_image'] = $images[0]['image_path'];
                }
            }
        }
        
        $this->view('admin.products.index', [
            'products' => $products
        ]);
    }
    
    // SHOW CREATE FORM
    public function create() {
        $this->checkRole('admin');
        
        $categories = $this->categoryModel->getActive();
        $subcategories = $this->subcategoryModel->getAll();
        $brands = $this->brandModel->getActive();
        $sizes = $this->sizeModel->getActive();
        $sizeCharts = $this->sizeChartModel->getActive();
        
        // Get only approved designers
        $designers = $this->designerModel->getApproved();
        
        $this->view('admin.products.create', [
            'categories' => $categories,
            'subcategories' => $subcategories,
            'brands' => $brands,
            'sizes' => $sizes,
            'sizeCharts' => $sizeCharts,
            'designers' => $designers,
            'csrf_token' => $this->generateCsrf()
        ]);
    }
    
    // STORE NEW PRODUCT
    public function store() {
        $this->checkRole('admin');
        $this->validateCsrf();
        
        // Validate designer
        $designerId = $this->input('designed_by');
        if (!$designerId) {
            $_SESSION['error'] = 'Please select a designer';
            $this->redirect('/admin/products/create');
            return;
        }
        
        $designer = $this->designerModel->findById($designerId);
        if (!$designer || $designer['status'] !== 'approved') {
            $_SESSION['error'] = 'Invalid or unapproved designer selected';
            $this->redirect('/admin/products/create');
            return;
        }
        
        // Generate unique slug
        $slug = $this->productModel->generateSlug($this->input('product_name'));
        
        // Prepare product data
        $productData = [
            'product_name' => $this->input('product_name'),
            'product_slug' => $slug,
            'category_id' => $this->input('category_id'),
            'subcategory_id' => $this->input('subcategory_id') ?: null,
            'brand_id' => $this->input('brand_id') ?: null,
            'product_price' => $this->input('product_price'),
            'stock' => $this->input('stock') ?: 0,
            'product_description' => $this->input('product_description'),
            'meta_description' => $this->input('meta_description'),
            'youtube_url' => $this->input('youtube_url'),
            'is_active' => $this->input('is_active') ? 1 : 0,
            'is_featured' => $this->input('is_featured') ? 1 : 0,
            'designed_by' => $designerId,
            'added_by' => $_SESSION['user_id'],
            'added_date' => date('Y-m-d H:i:s'),
            'updated_date' => date('Y-m-d H:i:s')
        ];
        
        // Create product
        $productId = $this->productModel->create($productData);
        
        if ($productId) {
            // Handle image uploads
            if (isset($_FILES['product_images']) && !empty($_FILES['product_images']['name'][0])) {
                $this->uploadProductImages($productId, $_FILES['product_images']);
            }
            
            // Handle product sizes
            $this->saveProductSizes($productId);
            
            // Handle size charts
            $this->saveSizeCharts($productId);
            
            $_SESSION['success'] = 'Product created successfully';
            $this->redirect('/admin/products');
        } else {
            $_SESSION['error'] = 'Failed to create product';
            $this->redirect('/admin/products/create');
        }
    }
    
    // SHOW EDIT FORM
    public function edit($id) {
        $this->checkRole('admin');
        
        $product = $this->productModel->getWithDetails($id);
        
        if (!$product) {
            $_SESSION['error'] = 'Product not found';
            $this->redirect('/admin/products');
            return;
        }
        
        $categories = $this->categoryModel->getActive();
        $subcategories = $this->subcategoryModel->getAll();
        $brands = $this->brandModel->getActive();
        $sizes = $this->sizeModel->getActive();
        $sizeCharts = $this->sizeChartModel->getActive();
        
        // Get only approved designers
        $designers = $this->designerModel->getApproved();
        
        $this->view('admin.products.edit', [
            'product' => $product,
            'categories' => $categories,
            'subcategories' => $subcategories,
            'brands' => $brands,
            'sizes' => $sizes,
            'sizeCharts' => $sizeCharts,
            'designers' => $designers,
            'csrf_token' => $this->generateCsrf()
        ]);
    }
    
    // UPDATE PRODUCT
    public function update($id) {
        $this->checkRole('admin');
        $this->validateCsrf();
        
        $product = $this->productModel->find($id);
        
        if (!$product) {
            $_SESSION['error'] = 'Product not found';
            $this->redirect('/admin/products');
            return;
        }
        
        // Validate designer
        $designerId = $this->input('designed_by');
        if (!$designerId) {
            $_SESSION['error'] = 'Please select a designer';
            $this->redirect('/admin/products/edit/' . $id);
            return;
        }
        
        $designer = $this->designerModel->findById($designerId);
        if (!$designer || $designer['status'] !== 'approved') {
            $_SESSION['error'] = 'Invalid or unapproved designer selected';
            $this->redirect('/admin/products/edit/' . $id);
            return;
        }
        
        // Generate slug if name changed
        $slug = $product['product_slug'];
        if ($this->input('product_name') !== $product['product_name']) {
            $slug = $this->productModel->generateSlug($this->input('product_name'), $id);
        }
        
        // Prepare update data
        $productData = [
            'product_name' => $this->input('product_name'),
            'product_slug' => $slug,
            'category_id' => $this->input('category_id'),
            'subcategory_id' => $this->input('subcategory_id') ?: null,
            'brand_id' => $this->input('brand_id') ?: null,
            'product_price' => $this->input('product_price'),
            'stock' => $this->input('stock') ?: 0,
            'product_description' => $this->input('product_description'),
            'meta_description' => $this->input('meta_description'),
            'youtube_url' => $this->input('youtube_url'),
            'is_active' => $this->input('is_active') ? 1 : 0,
            'is_featured' => $this->input('is_featured') ? 1 : 0,
            'designed_by' => $designerId,
            'updated_date' => date('Y-m-d H:i:s')
        ];
        
        // Update product
        $result = $this->productModel->update($id, $productData);
        
        if ($result) {
            // Handle primary image change for existing images (always runs)
            if (isset($_POST['primary_image_index']) && !empty($_POST['primary_image_index'])) {
                $newPrimaryId   = (int) $_POST['primary_image_index'];
                $existingImages = $this->productImageModel->getByProduct($id);
                foreach ($existingImages as $img) {
                    $this->productImageModel->update($img['id'], [
                        'is_primary' => ($img['id'] === $newPrimaryId) ? 1 : 0
                    ]);
                }
            }

            // Handle new image uploads
            if (isset($_FILES['product_images']) && !empty($_FILES['product_images']['name'][0])) {
                $this->uploadProductImages($id, $_FILES['product_images']);
            }
            
            // Update product sizes
            $this->productSizeModel->deleteByProduct($id);
            $this->saveProductSizes($id);
            
            // Update size charts
            $this->productSizeChartModel->deleteByProduct($id);
            $this->saveSizeCharts($id);
            
            $_SESSION['success'] = 'Product updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update product';
        }
        
        $this->redirect('/admin/products');
    }
    
    // DELETE PRODUCT
    public function delete($id) {
        $this->checkRole('admin');
        
        $product = $this->productModel->find($id);
        
        if (!$product) {
            $_SESSION['error'] = 'Product not found';
            $this->redirect('/admin/products');
            return;
        }
        
        // Get all product images and delete files
        $images = $this->productImageModel->getByProduct($id);
        foreach ($images as $image) {
            $imagePath = BASE_PATH . '/public/images/products/' . $image['image_path'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        
        // Delete product (cascade will handle related records)
        $result = $this->productModel->delete($id);
        
        if ($result) {
            $_SESSION['success'] = 'Product deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete product';
        }
        
        $this->redirect('/admin/products');
    }
    
    // DELETE SINGLE IMAGE
    public function deleteImage($imageId) {
        $this->checkRole('admin');
        
        $image = $this->productImageModel->find($imageId);
        
        if (!$image) {
            $_SESSION['error'] = 'Image not found';
            $this->redirect('/admin/products');
            return;
        }
        
        $productId = $image['product_id'];
        
        // Delete image file
        $imagePath = BASE_PATH . '/public/images/products/' . $image['image_path'];
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        
        // Delete from database
        $this->productImageModel->delete($imageId);
        
        $_SESSION['success'] = 'Image deleted successfully';
        $this->redirect('/admin/products/edit/' . $productId);
    }
    
    // PRIVATE: Upload product images
    private function uploadProductImages($productId, $files) {
        $uploadDir = BASE_PATH . '/public/images/products/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Read the primary index submitted from the form
        $primaryIndex    = isset($_POST['primary_image_index']) 
                        ? (int) $_POST['primary_image_index'] 
                        : 0;
        $fileCount       = count($files['name']);
        $existingImages  = $this->productImageModel->getByProduct($productId);
        $hasExisting     = !empty($existingImages);

        // Track actual upload position (skipped files shift the index)
        $uploadedCount = 0;

        for ($i = 0; $i < $fileCount; $i++) {
            if ($files['error'][$i] !== 0) {
                continue;
            }

            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($files['type'][$i], $allowedTypes)) {
                continue;
            }

            if ($files['size'][$i] > 5 * 1024 * 1024) {
                continue;
            }

            $extension = pathinfo($files['name'][$i], PATHINFO_EXTENSION);
            $filename  = 'product_' . $productId . '_' . time() . '_' . uniqid() . '.' . $extension;

            if (move_uploaded_file($files['tmp_name'][$i], $uploadDir . $filename)) {

                // This image is primary if:
                // - No existing images yet AND its position matches primaryIndex
                // - OR existing images exist but none is already primary (edge case)
                $isPrimary = (!$hasExisting && $i === $primaryIndex) ? 1 : 0;

                $imageData = [
                    'product_id'    => $productId,
                    'image_path'    => $filename,
                    'is_primary'    => $isPrimary,
                    'sort_order'    => $i,
                    'uploaded_date' => date('Y-m-d H:i:s'),
                ];

                $this->productImageModel->create($imageData);
                $uploadedCount++;
            }
        }

        // If no image got marked primary (e.g. primaryIndex was out of range),
        // fall back to marking the first uploaded image as primary
        if (!$hasExisting && $uploadedCount > 0) {
            $allImages   = $this->productImageModel->getByProduct($productId);
            $hasPrimary  = false;
            foreach ($allImages as $img) {
                if ($img['is_primary']) { $hasPrimary = true; break; }
            }
            if (!$hasPrimary && !empty($allImages)) {
                $this->productImageModel->update($allImages[0]['id'], ['is_primary' => 1]);
            }
        }
    }
    
    // PRIVATE: Save product sizes
    private function saveProductSizes($productId) {
        $selectedSizes = $_POST['sizes'] ?? [];
        
        foreach ($selectedSizes as $sizeId => $sizeData) {
            if (isset($sizeData['selected']) && $sizeData['selected'] == '1') {
                $sizeInsertData = [
                    'product_id' => $productId,
                    'size_id' => $sizeId,
                    'stock_quantity' => $sizeData['stock_quantity'] ?? 0,
                    'price_adjustment' => $sizeData['price_adjustment'] ?? 0.00,
                    'is_available' => isset($sizeData['is_available']) ? 1 : 0
                ];
                $this->productSizeModel->create($sizeInsertData);
            }
        }
    }
    
    // PRIVATE: Save size charts
    private function saveSizeCharts($productId) {
        $selectedSizeCharts = $_POST['size_charts'] ?? [];
        
        foreach ($selectedSizeCharts as $chartId) {
            $this->productSizeChartModel->linkToProduct($productId, $chartId);
        }
    }

    // Manage product customizations
    public function customizations($id) {
        $this->checkRole('admin');
        
        $product = $this->productModel->find($id);
        
        if (!$product) {
            $_SESSION['error'] = 'Product not found';
            $this->redirect('/admin/products');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            
            $categoryIds = $_POST['category_ids'] ?? [];
            $requiredCategories = $_POST['required'] ?? [];
            
            // First, remove all existing customizations
            $this->db->query("DELETE FROM product_customizations WHERE product_id = $id");
            
            // Then add selected ones
            foreach ($categoryIds as $categoryId) {
                $isRequired = in_array($categoryId, $requiredCategories) ? 1 : 0;
                
                $sql = "INSERT INTO product_customizations (product_id, category_id, is_required) 
                        VALUES (:product_id, :category_id, :is_required)";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([
                    'product_id' => $id,
                    'category_id' => $categoryId,
                    'is_required' => $isRequired
                ]);
            }
            
            $_SESSION['success'] = 'Product customizations updated successfully';
            $this->redirect('/admin/products');
        }
        
        $allCategories = $this->db->query("SELECT * FROM customization_categories WHERE is_active = 1 ORDER BY display_order")->fetchAll();
        $selectedCategories = $this->db->query("SELECT category_id, is_required FROM product_customizations WHERE product_id = $id")->fetchAll();
        
        $selectedIds = array_column($selectedCategories, 'category_id');
        $requiredIds = [];
        foreach ($selectedCategories as $sc) {
            if ($sc['is_required']) {
                $requiredIds[] = $sc['category_id'];
            }
        }
        
        $this->view('admin.products.customizations', [
            'product' => $product,
            'allCategories' => $allCategories,
            'selectedIds' => $selectedIds,
            'requiredIds' => $requiredIds,
            'csrf_token' => $this->generateCsrf()
        ]);
    }

    // REVIEW QUEUE
    public function reviewQueue() {
        $this->checkRole('admin');
        $products = $this->productModel->getPendingReview();

        foreach ($products as &$product) {
            $images = $this->productImageModel->getByProduct($product['id']);
            $product['primary_image'] = null;
            foreach ($images as $img) {
                if ($img['is_primary']) { $product['primary_image'] = $img['image_path']; break; }
            }
            if (!$product['primary_image'] && !empty($images))
                $product['primary_image'] = $images[0]['image_path'];
        }

        $this->view('admin.products.review', ['products' => $products]);
    }

    // APPROVE
    public function approve($id) {
        $this->checkRole('admin');
        
        $product = $this->productModel->find($id);
        if (!$product) { 
            $_SESSION['error'] = 'Product not found'; 
            $this->redirect('/admin/products/review'); 
            return; 
        }

        // Mark product active (using the model - this is the correct way)
        $this->productModel->approve($id);

        // Update review status to approved
        $stmt = $this->productModel->getDb()->prepare(
            "UPDATE product_review_status
             SET review_status = 'approved', 
                 reviewed_by = ?, 
                 reviewed_at = NOW(), 
                 updated_at = NOW()
             WHERE product_id = ?"
        );
        $stmt->execute([$_SESSION['user_id'], $id]);

        $_SESSION['success'] = 'Product approved and is now live!';
        $this->redirect('/admin/products/review');
    }

    // REJECT
    public function reject($id) {
        $this->checkRole('admin');
        
        $product = $this->productModel->find($id);
        if (!$product) { 
            $_SESSION['error'] = 'Product not found'; 
            $this->redirect('/admin/products/review'); 
            return; 
        }

        $reason = trim($_POST['rejection_reason'] ?? '');
        if (empty($reason)) { 
            $_SESSION['error'] = 'Please provide a rejection reason'; 
            $this->redirect('/admin/products/review'); 
            return; 
        }

        // Keep product inactive
        $this->productModel->reject($id);

        // Update review status to rejected with reason
        $stmt = $this->productModel->getDb()->prepare(
            "UPDATE product_review_status
             SET review_status = 'rejected', 
                 rejection_reason = ?, 
                 reviewed_by = ?, 
                 reviewed_at = NOW(), 
                 updated_at = NOW()
             WHERE product_id = ?"
        );
        $stmt->execute([$reason, $_SESSION['user_id'], $id]);

        $_SESSION['success'] = 'Product rejected.';
        $this->redirect('/admin/products/review');
    }



}
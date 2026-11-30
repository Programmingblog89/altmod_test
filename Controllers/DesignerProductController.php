<?php
namespace Controllers;

use Models\Designer;
use Models\DesignerOnboarding;
use Models\Product;
use Models\ProductImage;
use Models\Brand;
use Models\Setting;

class DesignerProductController extends Controller {

    private $designerModel;
    private $onboardingModel;
    private $productModel;
    private $productImageModel;
    private $brandModel;
    private $settingModel;

    public function __construct() {
        $this->designerModel     = new Designer();
        $this->onboardingModel   = new DesignerOnboarding();
        $this->productModel      = new Product();
        $this->productImageModel = new ProductImage();
        $this->brandModel        = new Brand();
        $this->settingModel      = new Setting();
    }

    // ── Guard ─────────────────────────────────────────────────────────────────
    private function requireOnboarded() {
        if (!isset($_SESSION['designer_id'])) {
            $this->redirect('/designer/login'); exit;
        }
        $designer = $this->designerModel->find((int)$_SESSION['designer_id']);
        if (!$designer || $designer['status'] !== 'approved') {
            $this->redirect('/designer/status'); exit;
        }
        if (!$this->onboardingModel->isCompleted($designer['id'])) {
            $this->redirect('/designer/onboarding'); exit;
        }
        return $designer;
    }

    private function requireVerified(): bool {
        $designer  = $this->designerModel->find((int)$_SESSION['designer_id']);
        $emailOk   = (int)($designer['email_verified'] ?? 0) === 1;
        $phoneOk   = (int)($designer['phone_verified'] ?? 0) === 1;
        if (!$emailOk && !$phoneOk) {
            $_SESSION['error'] = 'Verify your email and phone before uploading products.';
            $this->redirect('/designer/dashboard'); return false;
        }
        if (!$emailOk) {
            $_SESSION['error'] = 'Please verify your email before uploading products.';
            $this->redirect('/designer/dashboard'); return false;
        }
        if (!$phoneOk) {
            $_SESSION['error'] = 'Please verify your phone via OTP before uploading products.';
            $this->redirect('/designer/verify/phone'); return false;
        }
        return true;
    }

    // ── Product List ──────────────────────────────────────────────────────────
    public function index() {
        $designer = $this->requireOnboarded();
        $products = $this->productModel->getByDesignerAll($designer['id']);
        $stats    = $this->productModel->getDesignerStats($designer['id']);
        $settings = $this->settingModel->getAllAsArray();
        foreach ($products as &$product) {
            $images = $this->productImageModel->getByProduct($product['id']);
            $product['primary_image'] = null;
            foreach ($images as $img) {
                if ($img['is_primary']) { $product['primary_image'] = $img['image_path']; break; }
            }
            if (!$product['primary_image'] && !empty($images))
                $product['primary_image'] = $images[0]['image_path'];
        }
        $this->view('designer/products/index', [
            'designer' => $designer,
            'products' => $products,
            'stats'    => $stats,
            'settings' => $settings,
        ]);
    }

    // ── Add Product ───────────────────────────────────────────────────────────
    public function showAdd() {
        if (!$this->requireVerified()) return;
        $designer   = $this->requireOnboarded();
        $settings   = $this->settingModel->getAllAsArray();
        $categories = $this->productModel->getActiveCategories();
        $sizes      = $this->productModel->getAllSizes();
        // Only this designer's APPROVED brands
        $brands     = $this->brandModel->getApprovedForDesigner((int)$designer['id']);
        $this->view('designer/products/add', [
            'designer'   => $designer,
            'categories' => $categories,
            'sizes'      => $sizes,
            'brands'     => $brands,
            'settings'   => $settings,
        ]);
    }

    public function store() {
        if (!$this->requireVerified()) return;
        header('Content-Type: application/json');
        $designer = $this->requireOnboarded();
        try {
            $data = $this->collectProductData($designer['id']);
            $this->validateProductData($data);

            $productId = $this->productModel->createProduct($data);
            if (!$productId) throw new \Exception('Failed to create product');

            $this->productModel->createReviewStatus($productId);
            $this->syncProductSizes($productId);

            $uploaded = $this->handleProductImages($productId);
            if (empty($uploaded)) throw new \Exception('At least one product image is required');

            echo json_encode([
                'success'    => true,
                'message'    => 'Product saved! Submit for review when ready.',
                'product_id' => $productId,
                'redirect'   => BASE_URL . '/designer/products',
            ]);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    // ── Edit Product ──────────────────────────────────────────────────────────
    public function showEdit($id) {
        if (!$this->requireVerified()) return;
        $designer = $this->requireOnboarded();
        $product  = $this->productModel->findByDesignerAndId($id, $designer['id']);
        if (!$product) {
            $_SESSION['error'] = 'Product not found';
            $this->redirect('/designer/products'); return;
        }
        $images        = $this->productImageModel->getByProduct($id);
        $categories    = $this->productModel->getActiveCategories();
        $sizes         = $this->productModel->getAllSizes();
        $productSizes  = $this->productModel->getSizes($id);
        $subCategories = $this->productModel->getSubCategories($product['category_id']);
        $brands        = $this->brandModel->getApprovedForDesigner((int)$designer['id']);
        $settings      = $this->settingModel->getAllAsArray();
        $this->view('designer/products/edit', [
            'designer'      => $designer,
            'product'       => $product,
            'images'        => $images,
            'categories'    => $categories,
            'subCategories' => $subCategories,
            'sizes'         => $sizes,
            'productSizes'  => $productSizes,
            'brands'        => $brands,
            'settings'      => $settings,
        ]);
    }

    public function update($id) {
        if (!$this->requireVerified()) return;
        header('Content-Type: application/json');
        $designer = $this->requireOnboarded();
        try {
            $product = $this->productModel->findByDesignerAndId($id, $designer['id']);
            if (!$product) throw new \Exception('Product not found');
            if (($product['review_status'] ?? '') === 'under_review')
                throw new \Exception('Cannot edit a product currently under review');
            $data = $this->collectProductData($designer['id']);
            $this->validateProductData($data);
            $this->productModel->updateProduct($id, $designer['id'], $data);
            $this->productModel->resetReviewStatus($id);
            $this->syncProductSizes($id);
            $this->handleProductImages($id);
            echo json_encode(['success' => true, 'message' => 'Product updated successfully!']);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    // ── AJAX: Image actions ───────────────────────────────────────────────────
    // POST /designer/products/image/set-primary
    public function setImagePrimary() {
        header('Content-Type: application/json');
        $designer = $this->requireOnboarded();
        $imageId  = (int)$this->input('image_id');
        $productId = (int)$this->input('product_id');
        $product  = $this->productModel->findByDesignerAndId($productId, $designer['id']);
        if (!$product) { echo json_encode(['success'=>false,'message'=>'Not found']); exit; }
        $ok = $this->productImageModel->setPrimary($imageId, $productId);
        echo json_encode(['success' => $ok]);
        exit;
    }

    // POST /designer/products/image/delete
    public function deleteImage() {
        header('Content-Type: application/json');
        $designer  = $this->requireOnboarded();
        $imageId   = (int)$this->input('image_id');
        $productId = (int)$this->input('product_id');
        $product   = $this->productModel->findByDesignerAndId($productId, $designer['id']);
        if (!$product) { echo json_encode(['success'=>false,'message'=>'Not found']); exit; }
        $path = $this->productImageModel->deleteImage($imageId, $productId);
        if ($path) {
            // path is filename only, same as admin pattern
            $fp = BASE_PATH . '/public/images/products/' . $path;
            if (file_exists($fp)) unlink($fp);
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Image not found']);
        }
        exit;
    }

    // POST /designer/products/image/reorder
    public function reorderImages() {
        header('Content-Type: application/json');
        $designer = $this->requireOnboarded();
        $order    = $this->input('order'); // array of image IDs in new order
        if (!is_array($order)) { echo json_encode(['success'=>false]); exit; }
        foreach ($order as $sort => $imageId) {
            $stmt = $this->db->prepare(
                "UPDATE product_images SET sort_order = ? WHERE id = ?"
            );
            $stmt->execute([$sort, (int)$imageId]);
        }
        echo json_encode(['success' => true]);
        exit;
    }

    // ── Submit for Review ─────────────────────────────────────────────────────
    public function submitReview($id) {
        header('Content-Type: application/json');
        $designer = $this->requireOnboarded();
        try {
            $product = $this->productModel->findByDesignerAndId($id, $designer['id']);
            if (!$product) throw new \Exception('Product not found');
            if ($product['is_active']) throw new \Exception('This product is already live');
            if ($this->productImageModel->countByProduct($id) === 0)
                throw new \Exception('Please add at least one image before submitting');
            $this->productModel->submitForReview($id);
            echo json_encode(['success' => true, 'message' => 'Product submitted for ALTmod review!']);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    // ── Delete Product ────────────────────────────────────────────────────────
    public function delete($id) {
        header('Content-Type: application/json');
        $designer = $this->requireOnboarded();
        try {
            $product = $this->productModel->findByDesignerAndId($id, $designer['id']);
            if (!$product) throw new \Exception('Product not found');
            if ($product['is_active']) throw new \Exception('Cannot delete a live product.');
            foreach ($this->productImageModel->getByProduct($id) as $img) {
                // image_path is filename only
                $fp = BASE_PATH . '/public/images/products/' . $img['image_path'];
                if (file_exists($fp)) unlink($fp);
            }
            if (!$this->productModel->deleteProduct($id, $designer['id']))
                throw new \Exception('Could not delete product');
            echo json_encode(['success' => true, 'message' => 'Product deleted']);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }

    // ── AJAX: subcategories ───────────────────────────────────────────────────
    public function getSubcategoriesAjax() {
        header('Content-Type: application/json');
        $categoryId = (int)($_GET['category_id'] ?? $this->input('category_id'));
        if (!$categoryId) { echo json_encode(['success'=>true,'data'=>[]]); exit; }
        echo json_encode([
            'success' => true,
            'data'    => $this->productModel->getSubCategories($categoryId),
        ]);
        exit;
    }

    // ── Private Helpers ───────────────────────────────────────────────────────
    private function collectProductData($designerId) {
        return [
            'product_name'        => trim($this->input('product_name')),
            'category_id'         => $this->input('category_id') ?: null,
            'subcategory_id'      => $this->input('subcategory_id') ?: null,
            'brand_id'            => $this->input('brand_id') ?: null,
            'product_description' => trim($this->input('product_description')),
            'meta_description'    => trim($this->input('meta_description')),
            'product_price'       => $this->input('product_price'),
            'stock'               => $this->input('stock') ?: 0,
            'buy_return_policy'   => trim($this->input('buy_return_policy')),
            'youtube_url'         => trim($this->input('youtube_url')),
            'designed_by'         => $designerId,
            'added_by'            => $designerId,
        ];
    }

    private function validateProductData($data) {
        if (empty($data['product_name']))
            throw new \Exception('Product name is required');
        if (empty($data['category_id']))
            throw new \Exception('Please select a category');
        if (empty($data['product_description']))
            throw new \Exception('Product description is required');
        if (empty($data['product_price']) || !is_numeric($data['product_price']) || $data['product_price'] <= 0)
            throw new \Exception('Valid product price is required');
    }

    private function handleProductImages($productId) {
        $uploaded  = [];
        if (!isset($_FILES['product_images'])) return $uploaded;

        // Save to public/images/products/ — URL: BASE_URL/public/images/products/filename
        $uploadDir = BASE_PATH . '/public/images/products/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $files    = $_FILES['product_images'];
        $count    = count($files['name']);
        $existing = $this->productImageModel->countByProduct($productId);
        $allowed  = 8 - $existing;

        for ($i = 0; $i < $count && $i < $allowed; $i++) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) continue;
            if ($files['size'][$i]  > 2 * 1024 * 1024) continue;
            $ext = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg','jpeg','png','webp'])) continue;

            // Filename: product_{productId}_{timestamp}_{uniqid}.ext
            $filename = 'product_' . $productId . '_' . time() . '_' . uniqid() . '.' . $ext;
            if (move_uploaded_file($files['tmp_name'][$i], $uploadDir . $filename)) {
                // Store filename only — same as admin ProductController
                // Admin displays: BASE_URL/public/images/products/ + filename
                $rel = $filename;
                $isPrimary = ($existing === 0 && empty($uploaded)) ? 1 : 0;
                $this->productImageModel->addImage($productId, $rel, $isPrimary);
                $uploaded[] = $rel;
            }
        }
        return $uploaded;
    }

    private function syncProductSizes($productId) {
        $sizeIds = $this->input('size_ids');
        if (empty($sizeIds) || !is_array($sizeIds)) return;
        $sizeStocks = $this->input('size_stocks');
        $sizeAdj    = $this->input('size_price_adj');
        $sizeData   = [];
        foreach ($sizeIds as $i => $sizeId) {
            if (!$sizeId) continue;
            $sizeData[] = [
                'size_id'          => (int)$sizeId,
                'stock_quantity'   => (int)($sizeStocks[$i] ?? 0),
                'price_adjustment' => (float)($sizeAdj[$i] ?? 0),
            ];
        }
        if (!empty($sizeData)) $this->productModel->syncSizes($productId, $sizeData);
    }
}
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
use Models\IsiraProduct;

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
    private $isiraProductModel;

    public function __construct() {
        $this->productModel          = new Product();
        $this->productImageModel     = new ProductImage();
        $this->productSizeModel      = new ProductSize();
        $this->productSizeChartModel = new ProductSizeChart();
        $this->categoryModel         = new Category();
        $this->subcategoryModel      = new SubCategory();
        $this->brandModel            = new Brand();
        $this->sizeModel             = new Size();
        $this->sizeChartModel        = new SizeChart();
        $this->designerModel         = new Designer();
        $this->isiraProductModel     = new IsiraProduct();
    }

    // =========================================================================
    // LIST
    // =========================================================================
    public function index() {
        $this->checkRole('admin');

        $products   = $this->productModel->getAll();
        $pendingRaw = $this->productModel->getPendingReview();
        $pendingMap = [];
        foreach ($pendingRaw as $pr) {
            $pendingMap[$pr['id']] = [
                'review_status' => $pr['review_status'],
                'submitted_at'  => $pr['submitted_at'] ?? null,
            ];
        }

        foreach ($products as &$product) {
            $images = $this->productImageModel->getByProduct($product['id']);
            $product['primary_image'] = null;
            if (!empty($images)) {
                foreach ($images as $image) {
                    if ($image['is_primary']) { $product['primary_image'] = $image['image_path']; break; }
                }
                if (!$product['primary_image']) $product['primary_image'] = $images[0]['image_path'];
            }
            if (isset($pendingMap[$product['id']])) {
                $product['review_status'] = $pendingMap[$product['id']]['review_status'];
                $product['submitted_at']  = $pendingMap[$product['id']]['submitted_at'];
            } else {
                $product['review_status'] = null;
                $product['submitted_at']  = null;
            }
        }
        unset($product);

        $this->view('admin.products.index', [
            'products'  => $products,
            'activeTab' => $_GET['tab'] ?? 'all',
        ]);
    }

    // =========================================================================
    // CREATE FORM
    // =========================================================================
    public function create() {
        $this->checkRole('admin');

        $this->view('admin.products.create', [
            'categories'     => $this->categoryModel->getActive(),
            'subcategories'  => $this->subcategoryModel->getAll(),
            'brands'         => $this->brandModel->getActive(),
            'sizes'          => $this->sizeModel->getActive(),
            'sizeCharts'     => $this->sizeChartModel->getActive(),
            'designers'      => $this->designerModel->getApproved(),
            'isiraProducts'  => $this->isiraProductModel->getActiveForSelect(),
            'csrf_token'     => $this->generateCsrf(),
        ]);
    }

    // =========================================================================
    // STORE
    // =========================================================================
    public function store() {
        $this->checkRole('admin');
        $this->validateCsrf();

        // ── Validate designer ──────────────────────────────────────────────
        $designerId = $this->input('designed_by');
        if (!$designerId) {
            $_SESSION['error'] = 'Please select a designer.';
            $this->redirect('/admin/products/create');
            return;
        }
        $designer = $this->designerModel->find($designerId);
        if (!$designer || $designer['status'] !== 'approved') {
            $_SESSION['error'] = 'Invalid or unapproved designer selected.';
            $this->redirect('/admin/products/create');
            return;
        }

        // ── Validate categories (multi-select array) ───────────────────────
        // category_id[] comes in as $_POST['category_id'], an array.
        // It must NEVER be passed through to $productData directly — the
        // products table has NO category_id/subcategory_id columns at all;
        // categorization lives entirely in the product_categories /
        // product_subcategories junction tables via syncCategories() /
        // syncSubcategories() below.
        $rawCategoryIds = $_POST['category_id'] ?? [];
        if (!is_array($rawCategoryIds)) {
            $rawCategoryIds = [$rawCategoryIds]; // defensive
        }
        $categoryIds = array_values(array_filter(array_map('intval', $rawCategoryIds)));

        if (empty($categoryIds)) {
            $_SESSION['error'] = 'Please select at least one category.';
            $this->redirect('/admin/products/create');
            return;
        }

        $rawSubcategoryIds = $_POST['subcategory_id'] ?? [];
        if (!is_array($rawSubcategoryIds)) {
            $rawSubcategoryIds = [$rawSubcategoryIds];
        }
        $subcategoryIds = array_values(array_filter(array_map('intval', $rawSubcategoryIds)));

        // ── Isira accessory products (multi-select, optional) ──────────────
        // isira_product_ids[] comes in as $_POST['isira_product_ids'], an
        // array. Never passed into $productData — persisted via
        // syncIsiraProducts() against the isira_product_altmod junction table.
        $rawIsiraIds = $_POST['isira_product_ids'] ?? [];
        if (!is_array($rawIsiraIds)) {
            $rawIsiraIds = [$rawIsiraIds];
        }
        $isiraProductIds = array_values(array_filter(array_map('intval', $rawIsiraIds)));

        // ── Validate product_code ──────────────────────────────────────────
        $productCode = trim($this->input('product_code') ?? '');
        if ($productCode === '') {
            $_SESSION['error'] = 'Product ID / SKU is required.';
            $this->redirect('/admin/products/create');
            return;
        }
        if ($this->productModel->productCodeExists($productCode)) {
            $_SESSION['error'] = 'Product ID / SKU "' . htmlspecialchars($productCode) . '" is already taken.';
            $this->redirect('/admin/products/create');
            return;
        }

        // ── Validate style_no ──────────────────────────────────────────────
        $styleNo = trim($this->input('style_no') ?? '');
        if ($styleNo === '') {
            $_SESSION['error'] = 'Style No. is required.';
            $this->redirect('/admin/products/create');
            return;
        }
        if ($this->productModel->styleNoExists($styleNo)) {
            $_SESSION['error'] = 'Style No. "' . htmlspecialchars($styleNo) . '" is already taken.';
            $this->redirect('/admin/products/create');
            return;
        }

        // ── Build data array ───────────────────────────────────────────────
        // 'category_id' and 'subcategory_id' are NOT in here — products
        // table has no such columns. Categorization is persisted below via
        // syncCategories()/syncSubcategories() against the junction tables.
        $productData = [
            'product_name'            => $this->input('product_name'),
            'product_code'            => $productCode,
            'style_no'                => $styleNo,
            'product_slug'            => $this->productModel->generateSlug($this->input('product_name')),
            'brand_id'                => $this->input('brand_id') ?: null,
            'product_price'           => $this->input('product_price'),
            'online_payment_discount' => $this->input('online_payment_discount') ?: 0,
            'stock'                   => $this->input('stock') ?: 0,
            'product_description'     => $this->input('product_description'),
            'meta_description'        => $this->input('meta_description'),
            'youtube_url'             => $this->input('youtube_url'),
            'is_active'               => $this->input('is_active') ? 1 : 0,
            'is_featured'             => $this->input('is_featured') ? 1 : 0,
            'designed_by'             => $designerId,
            'added_by'                => $_SESSION['user_id'],
            'added_date'              => date('Y-m-d H:i:s'),
            'updated_date'            => date('Y-m-d H:i:s'),
        ];

        // Extra safety net: guarantee no array values ever reach Model->create()
        foreach ($productData as $key => $value) {
            if (is_array($value)) {
                $_SESSION['error'] = "Internal error: field '$key' was an array and has been blocked.";
                $this->redirect('/admin/products/create');
                return;
            }
        }

        $productId = $this->productModel->create($productData);

        if ($productId) {
            // Persist full multi category/subcategory selections (separate tables)
            $this->productModel->syncCategories($productId, $categoryIds);
            $this->productModel->syncSubcategories($productId, $subcategoryIds);

            // Persist linked Isira accessory products (isira_product_altmod)
            $this->productModel->syncIsiraProducts($productId, $isiraProductIds);

            if (isset($_FILES['product_images']) && !empty($_FILES['product_images']['name'][0])) {
                $this->uploadProductImages($productId, $_FILES['product_images']);
            }
            $this->saveProductSizes($productId);
            $this->saveSizeCharts($productId);

            $_SESSION['success'] = 'Product created successfully.';
            $this->redirect('/admin/products');
        } else {
            $_SESSION['error'] = 'Failed to create product.';
            $this->redirect('/admin/products/create');
        }
    }

    // =========================================================================
    // EDIT FORM
    // =========================================================================
    public function edit($id) {
        $this->checkRole('admin');

        $product = $this->productModel->getWithDetails($id);
        if (!$product) {
            $_SESSION['error'] = 'Product not found.';
            $this->redirect('/admin/products');
            return;
        }

        $this->view('admin.products.edit', [
            'product'              => $product,
            'categories'           => $this->categoryModel->getActive(),
            'subcategories'        => $this->subcategoryModel->getAll(),
            'brands'               => $this->brandModel->getActive(),
            'sizes'                => $this->sizeModel->getActive(),
            'sizeCharts'           => $this->sizeChartModel->getActive(),
            'designers'            => $this->designerModel->getApproved(),
            'isiraProducts'        => $this->isiraProductModel->getActiveForSelect(),
            'selectedIsiraIds'     => $this->productModel->getLinkedIsiraProductIds((int)$id),
            'csrf_token'           => $this->generateCsrf(),
        ]);
    }

    // =========================================================================
    // UPDATE
    // =========================================================================
    public function update($id) {
        $this->checkRole('admin');
        $this->validateCsrf();

        $product = $this->productModel->find($id);
        if (!$product) {
            $_SESSION['error'] = 'Product not found.';
            $this->redirect('/admin/products');
            return;
        }

        // ── Validate designer ──────────────────────────────────────────────
        $designerId = $this->input('designed_by');
        if (!$designerId) {
            $_SESSION['error'] = 'Please select a designer.';
            $this->redirect('/admin/products/edit/' . $id);
            return;
        }
        $designer = $this->designerModel->find($designerId);
        if (!$designer || $designer['status'] !== 'approved') {
            $_SESSION['error'] = 'Invalid or unapproved designer selected.';
            $this->redirect('/admin/products/edit/' . $id);
            return;
        }

        // ── Validate categories (multi-select array) ───────────────────────
        $rawCategoryIds = $_POST['category_id'] ?? [];
        if (!is_array($rawCategoryIds)) {
            $rawCategoryIds = [$rawCategoryIds]; // defensive
        }
        $categoryIds = array_values(array_filter(array_map('intval', $rawCategoryIds)));

        if (empty($categoryIds)) {
            $_SESSION['error'] = 'Please select at least one category.';
            $this->redirect('/admin/products/edit/' . $id);
            return;
        }

        $rawSubcategoryIds = $_POST['subcategory_id'] ?? [];
        if (!is_array($rawSubcategoryIds)) {
            $rawSubcategoryIds = [$rawSubcategoryIds];
        }
        $subcategoryIds = array_values(array_filter(array_map('intval', $rawSubcategoryIds)));

        // ── Isira accessory products (multi-select, optional) ──────────────
        $rawIsiraIds = $_POST['isira_product_ids'] ?? [];
        if (!is_array($rawIsiraIds)) {
            $rawIsiraIds = [$rawIsiraIds];
        }
        $isiraProductIds = array_values(array_filter(array_map('intval', $rawIsiraIds)));

        // ── Validate product_code (unique, excluding self) ─────────────────
        $productCode = trim($this->input('product_code') ?? '');
        if ($productCode === '') {
            $_SESSION['error'] = 'Product ID / SKU is required.';
            $this->redirect('/admin/products/edit/' . $id);
            return;
        }
        if ($this->productModel->productCodeExists($productCode, $id)) {
            $_SESSION['error'] = 'Product ID / SKU "' . htmlspecialchars($productCode) . '" is already used by another product.';
            $this->redirect('/admin/products/edit/' . $id);
            return;
        }

        // ── Validate style_no (unique, excluding self) ─────────────────────
        $styleNo = trim($this->input('style_no') ?? '');
        if ($styleNo === '') {
            $_SESSION['error'] = 'Style No. is required.';
            $this->redirect('/admin/products/edit/' . $id);
            return;
        }
        if ($this->productModel->styleNoExists($styleNo, $id)) {
            $_SESSION['error'] = 'Style No. "' . htmlspecialchars($styleNo) . '" is already used by another product.';
            $this->redirect('/admin/products/edit/' . $id);
            return;
        }

        // ── Build slug only if name changed ───────────────────────────────
        $slug = $product['product_slug'];
        if ($this->input('product_name') !== $product['product_name']) {
            $slug = $this->productModel->generateSlug($this->input('product_name'), $id);
        }

        // 'category_id' and 'subcategory_id' are NOT in here — products
        // table has no such columns. Categorization is persisted below via
        // syncCategories()/syncSubcategories() against the junction tables.
        $productData = [
            'product_name'            => $this->input('product_name'),
            'product_code'            => $productCode,
            'style_no'                => $styleNo,
            'product_slug'            => $slug,
            'brand_id'                => $this->input('brand_id') ?: null,
            'product_price'           => $this->input('product_price'),
            'online_payment_discount' => $this->input('online_payment_discount') ?: 0,
            'stock'                   => $this->input('stock') ?: 0,
            'product_description'     => $this->input('product_description'),
            'meta_description'        => $this->input('meta_description'),
            'youtube_url'             => $this->input('youtube_url'),
            'is_active'               => $this->input('is_active') ? 1 : 0,
            'is_featured'             => $this->input('is_featured') ? 1 : 0,
            'designed_by'             => $designerId,
            'updated_date'            => date('Y-m-d H:i:s'),
        ];

        // Extra safety net: guarantee no array values ever reach Model->update()
        foreach ($productData as $key => $value) {
            if (is_array($value)) {
                $_SESSION['error'] = "Internal error: field '$key' was an array and has been blocked.";
                $this->redirect('/admin/products/edit/' . $id);
                return;
            }
        }

        $result = $this->productModel->update($id, $productData);

        if ($result) {
            // Sync full multi category/subcategory selections (separate tables)
            $this->productModel->syncCategories($id, $categoryIds);
            $this->productModel->syncSubcategories($id, $subcategoryIds);

            // Sync linked Isira accessory products (isira_product_altmod)
            $this->productModel->syncIsiraProducts((int)$id, $isiraProductIds);

            // Handle primary image change
            if (!empty($_POST['primary_image_index'])) {
                $newPrimaryId   = (int) $_POST['primary_image_index'];
                $existingImages = $this->productImageModel->getByProduct($id);
                foreach ($existingImages as $img) {
                    $this->productImageModel->update($img['id'], [
                        'is_primary' => ($img['id'] === $newPrimaryId) ? 1 : 0,
                    ]);
                }
            }

            if (isset($_FILES['product_images']) && !empty($_FILES['product_images']['name'][0])) {
                $this->uploadProductImages($id, $_FILES['product_images']);
            }

            $this->productSizeModel->deleteByProduct($id);
            $this->saveProductSizes($id);

            $this->productSizeChartModel->deleteByProduct($id);
            $this->saveSizeCharts($id);

            $_SESSION['success'] = 'Product updated successfully.';
        } else {
            $_SESSION['error'] = 'Failed to update product.';
        }

        $this->redirect('/admin/products');
    }

    // =========================================================================
    // DELETE
    // =========================================================================
    public function delete($id) {
        $this->checkRole('admin');

        $product = $this->productModel->find($id);
        if (!$product) {
            $_SESSION['error'] = 'Product not found.';
            $this->redirect('/admin/products');
            return;
        }

        $images = $this->productImageModel->getByProduct($id);
        foreach ($images as $image) {
            $imagePath = BASE_PATH . '/public/images/products/' . $image['image_path'];
            if (file_exists($imagePath)) unlink($imagePath);
        }

        $result = $this->productModel->delete($id);
        $_SESSION[$result ? 'success' : 'error'] = $result
            ? 'Product deleted successfully.'
            : 'Failed to delete product.';

        $this->redirect('/admin/products');
    }

    // =========================================================================
    // DELETE IMAGE
    // =========================================================================
    public function deleteImage($imageId) {
        $this->checkRole('admin');

        $image = $this->productImageModel->find($imageId);
        if (!$image) {
            $_SESSION['error'] = 'Image not found.';
            $this->redirect('/admin/products');
            return;
        }

        $productId = $image['product_id'];
        $imagePath = BASE_PATH . '/public/images/products/' . $image['image_path'];
        if (file_exists($imagePath)) unlink($imagePath);

        $this->productImageModel->delete($imageId);
        $_SESSION['success'] = 'Image deleted successfully.';
        $this->redirect('/admin/products/edit/' . $productId);
    }

    // =========================================================================
    // APPROVE / REJECT
    // =========================================================================
    public function approve($id) {
        $this->checkRole('admin');

        $product = $this->productModel->find($id);
        if (!$product) {
            $_SESSION['error'] = 'Product not found.';
            $this->redirect('/admin/products?tab=review');
            return;
        }

        $this->productModel->approve($id);
        $this->productModel->approveReviewStatus($id, $_SESSION['user_id']);
        $_SESSION['success'] = 'Product approved and is now live!';
        $this->redirect('/admin/products?tab=review');
    }

    public function reject($id) {
        $this->checkRole('admin');

        $product = $this->productModel->find($id);
        if (!$product) {
            $_SESSION['error'] = 'Product not found.';
            $this->redirect('/admin/products?tab=review');
            return;
        }

        $reason = trim($_POST['rejection_reason'] ?? '');
        if (empty($reason)) {
            $_SESSION['error'] = 'Please provide a rejection reason.';
            $this->redirect('/admin/products?tab=review');
            return;
        }

        $this->productModel->reject($id);
        $this->productModel->rejectReviewStatus($id, $_SESSION['user_id'], $reason);
        $_SESSION['success'] = 'Product rejected.';
        $this->redirect('/admin/products?tab=review');
    }

    // =========================================================================
    // CUSTOMIZATIONS
    // =========================================================================
    public function customizations($id) {
        $this->checkRole('admin');

        $product = $this->productModel->find($id);
        if (!$product) {
            $_SESSION['error'] = 'Product not found.';
            $this->redirect('/admin/products');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $categoryIds        = $_POST['category_ids'] ?? [];
            $requiredCategories = $_POST['required'] ?? [];

            $this->db->query("DELETE FROM product_customizations WHERE product_id = $id");

            foreach ($categoryIds as $categoryId) {
                $isRequired = in_array($categoryId, $requiredCategories) ? 1 : 0;
                $stmt = $this->db->prepare(
                    "INSERT INTO product_customizations (product_id, category_id, is_required)
                     VALUES (:product_id, :category_id, :is_required)"
                );
                $stmt->execute([
                    'product_id'  => $id,
                    'category_id' => $categoryId,
                    'is_required' => $isRequired,
                ]);
            }

            $_SESSION['success'] = 'Product customizations updated successfully.';
            $this->redirect('/admin/products');
        }

        $allCategories = $this->db->query(
            "SELECT * FROM customization_categories WHERE is_active = 1 ORDER BY display_order"
        )->fetchAll();
        $selectedCategories = $this->db->query(
            "SELECT category_id, is_required FROM product_customizations WHERE product_id = $id"
        )->fetchAll();

        $selectedIds = array_column($selectedCategories, 'category_id');
        $requiredIds = [];
        foreach ($selectedCategories as $sc) {
            if ($sc['is_required']) $requiredIds[] = $sc['category_id'];
        }

        $this->view('admin.products.customizations', [
            'product'       => $product,
            'allCategories' => $allCategories,
            'selectedIds'   => $selectedIds,
            'requiredIds'   => $requiredIds,
            'csrf_token'    => $this->generateCsrf(),
        ]);
    }

    // =========================================================================
    // PRIVATE HELPERS
    // =========================================================================

    private function uploadProductImages($productId, $files) {
        $uploadDir = BASE_PATH . '/public/images/products/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $primaryIndex   = isset($_POST['primary_image_index']) ? (int) $_POST['primary_image_index'] : 0;
        $fileCount      = count($files['name']);
        $existingImages = $this->productImageModel->getByProduct($productId);
        $hasExisting    = !empty($existingImages);
        $uploadedCount  = 0;

        for ($i = 0; $i < $fileCount; $i++) {
            if ($files['error'][$i] !== 0) continue;
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($files['type'][$i], $allowedTypes)) continue;
            if ($files['size'][$i] > 5 * 1024 * 1024) continue;

            $extension = pathinfo($files['name'][$i], PATHINFO_EXTENSION);
            $filename  = 'product_' . $productId . '_' . time() . '_' . uniqid() . '.' . $extension;

            if (move_uploaded_file($files['tmp_name'][$i], $uploadDir . $filename)) {
                $this->productImageModel->create([
                    'product_id'    => $productId,
                    'image_path'    => $filename,
                    'is_primary'    => (!$hasExisting && $i === $primaryIndex) ? 1 : 0,
                    'sort_order'    => $i,
                    'uploaded_date' => date('Y-m-d H:i:s'),
                ]);
                $uploadedCount++;
            }
        }

        if (!$hasExisting && $uploadedCount > 0) {
            $allImages  = $this->productImageModel->getByProduct($productId);
            $hasPrimary = false;
            foreach ($allImages as $img) {
                if ($img['is_primary']) { $hasPrimary = true; break; }
            }
            if (!$hasPrimary && !empty($allImages)) {
                $this->productImageModel->update($allImages[0]['id'], ['is_primary' => 1]);
            }
        }
    }

    private function saveProductSizes($productId) {
        foreach ($_POST['sizes'] ?? [] as $sizeId => $sizeData) {
            if (isset($sizeData['selected']) && $sizeData['selected'] == '1') {
                $this->productSizeModel->create([
                    'product_id'       => $productId,
                    'size_id'          => $sizeId,
                    'stock_quantity'   => $sizeData['stock_quantity']   ?? 0,
                    'price_adjustment' => $sizeData['price_adjustment'] ?? 0.00,
                    'is_available'     => isset($sizeData['is_available']) ? 1 : 0,
                ]);
            }
        }
    }

    private function saveSizeCharts($productId) {
        foreach ($_POST['size_charts'] ?? [] as $chartId) {
            $this->productSizeChartModel->linkToProduct($productId, $chartId);
        }
    }
}
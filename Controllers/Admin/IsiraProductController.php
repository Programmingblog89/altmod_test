<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\IsiraCategory;
use Models\IsiraProduct;

class IsiraProductController extends Controller {
    private $productModel;
    private $categoryModel;

    public function __construct() {
        $this->productModel  = new IsiraProduct();
        $this->categoryModel = new IsiraCategory();
    }

    // =========================================================================
    // LIST
    // =========================================================================
    public function index() {
        $this->checkRole('admin');

        $categoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : null;
        $products   = $this->productModel->getAll($categoryId ?: null);
        $categories = $this->categoryModel->getAll();

        $this->view('admin.isira.products.index', [
            'products'   => $products,
            'categories' => $categories,
            'categoryId' => $categoryId,
        ]);
    }

    // =========================================================================
    // CREATE FORM
    // =========================================================================
    public function create() {
        $this->checkRole('admin');

        $this->view('admin.isira.products.create', [
            'categories'     => $this->categoryModel->getActive(),
            'altmodProducts' => $this->getAltmodProductOptions(),
            'csrf_token'     => $this->generateCsrf(),
        ]);
    }

    // =========================================================================
    // STORE
    // =========================================================================
    public function store() {
        $this->checkRole('admin');
        $this->validateCsrf();

        $name       = trim($this->input('name') ?? '');
        $sku        = trim($this->input('sku') ?? '');
        $categoryId = (int)($this->input('category_id') ?? 0);

        if ($name === '' || $sku === '' || $categoryId < 1) {
            $_SESSION['error'] = 'Name, SKU and category are required.';
            $this->redirect('/admin/isira/products/create');
            return;
        }

        if ($this->productModel->skuExists($sku)) {
            $_SESSION['error'] = 'SKU already exists. Please use a unique product code.';
            $this->redirect('/admin/isira/products/create');
            return;
        }

        $slug = IsiraProduct::nameToSlug($name) . '-' . substr(md5($sku), 0, 6);

        $productId = $this->productModel->create([
            'category_id'       => $categoryId,
            'name'              => $name,
            'slug'              => $slug,
            'sku'               => $sku,
            'material'          => trim($this->input('material') ?? ''),
            'short_description' => trim($this->input('short_description') ?? ''),
            'description'       => trim($this->input('description') ?? ''),
            'care_instructions' => trim($this->input('care_instructions') ?? ''),
            'specification'     => trim($this->input('specification') ?? ''),
            'selling_price'     => (float)($this->input('selling_price') ?? 0),
            'mrp'               => ($this->input('mrp') !== '' && $this->input('mrp') !== null)
                                    ? (float)$this->input('mrp') : null,
            'stock'             => (int)($this->input('stock') ?? 0),
            'manage_stock'      => $this->input('manage_stock') ? 1 : 0,
            'stock_alert'       => (int)($this->input('stock_alert') ?? 5),
            'is_active'         => $this->input('is_active') ? 1 : 0,
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ]);

        if (!$productId) {
            $_SESSION['error'] = 'Failed to create product.';
            $this->redirect('/admin/isira/products/create');
            return;
        }

        $this->handleImageUploads((int)$productId, true);
        $this->productModel->syncAltmodLinks((int)$productId, $_POST['altmod_product_ids'] ?? []);

        $_SESSION['success'] = 'Isira product created successfully.';
        $this->redirect('/admin/isira/products');
    }

    // =========================================================================
    // EDIT FORM
    // =========================================================================
    public function edit($id) {
        $this->checkRole('admin');

        $product = $this->productModel->find($id);
        if (!$product) {
            $_SESSION['error'] = 'Product not found.';
            $this->redirect('/admin/isira/products');
            return;
        }

        $this->view('admin.isira.products.edit', [
            'product'        => $product,
            'images'         => $this->productModel->getImages((int)$id),
            'categories'     => $this->categoryModel->getActive(),
            'altmodProducts' => $this->getAltmodProductOptions(),
            'linkedIds'      => $this->productModel->getLinkedAltmodIds((int)$id),
            'csrf_token'     => $this->generateCsrf(),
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
            $this->redirect('/admin/isira/products');
            return;
        }

        $name       = trim($this->input('name') ?? '');
        $sku        = trim($this->input('sku') ?? '');
        $categoryId = (int)($this->input('category_id') ?? 0);

        if ($name === '' || $sku === '' || $categoryId < 1) {
            $_SESSION['error'] = 'Name, SKU and category are required.';
            $this->redirect('/admin/isira/products/edit/' . $id);
            return;
        }

        if ($this->productModel->skuExists($sku, (int)$id)) {
            $_SESSION['error'] = 'SKU already exists. Please use a unique product code.';
            $this->redirect('/admin/isira/products/edit/' . $id);
            return;
        }

        $ok = $this->productModel->update($id, [
            'category_id'       => $categoryId,
            'name'              => $name,
            'sku'               => $sku,
            'material'          => trim($this->input('material') ?? ''),
            'short_description' => trim($this->input('short_description') ?? ''),
            'description'       => trim($this->input('description') ?? ''),
            'care_instructions' => trim($this->input('care_instructions') ?? ''),
            'specification'     => trim($this->input('specification') ?? ''),
            'selling_price'     => (float)($this->input('selling_price') ?? 0),
            'mrp'               => ($this->input('mrp') !== '' && $this->input('mrp') !== null)
                                    ? (float)$this->input('mrp') : null,
            'stock'             => (int)($this->input('stock') ?? 0),
            'manage_stock'      => $this->input('manage_stock') ? 1 : 0,
            'stock_alert'       => (int)($this->input('stock_alert') ?? 5),
            'is_active'         => $this->input('is_active') ? 1 : 0,
            'updated_at'        => date('Y-m-d H:i:s'),
        ]);

        $this->handleImageUploads((int)$id, false);
        $this->productModel->syncAltmodLinks((int)$id, $_POST['altmod_product_ids'] ?? []);

        $_SESSION[$ok ? 'success' : 'error'] = $ok
            ? 'Product updated successfully.'
            : 'Failed to update product.';

        $this->redirect('/admin/isira/products/edit/' . $id);
    }

    // =========================================================================
    // DELETE PRODUCT
    // =========================================================================
    public function delete($id) {
        $this->checkRole('admin');

        $product = $this->productModel->find($id);
        if (!$product) {
            $_SESSION['error'] = 'Product not found.';
            $this->redirect('/admin/isira/products');
            return;
        }

        $images = $this->productModel->getImages((int)$id);
        foreach ($images as $img) {
            $path = BASE_PATH . '/public/images/isira/products/' . $img['image_path'];
            if (is_file($path)) {
                @unlink($path);
            }
        }

        $ok = $this->productModel->delete($id);
        $_SESSION[$ok ? 'success' : 'error'] = $ok
            ? 'Product deleted successfully.'
            : 'Failed to delete product.';

        $this->redirect('/admin/isira/products');
    }

    // =========================================================================
    // DELETE SINGLE IMAGE
    // =========================================================================
    public function deleteImage($id) {
        $this->checkRole('admin');

        $image = $this->productModel->findImage((int)$id);
        if (!$image) {
            $_SESSION['error'] = 'Image not found.';
            $this->redirect('/admin/isira/products');
            return;
        }

        $productId  = (int)$image['product_id'];
        $wasPrimary = !empty($image['is_primary']);

        $path = BASE_PATH . '/public/images/isira/products/' . $image['image_path'];
        if (is_file($path)) {
            @unlink($path);
        }

        $this->productModel->deleteImage((int)$id);

        if ($wasPrimary) {
            $remaining = $this->productModel->getImages($productId);
            if (!empty($remaining[0])) {
                $this->productModel->setPrimaryImage($productId, (int)$remaining[0]['id']);
            }
        }

        $_SESSION['success'] = 'Image deleted.';
        $this->redirect('/admin/isira/products/edit/' . $productId);
    }

    // =========================================================================
    // SET PRIMARY IMAGE
    // =========================================================================
    public function setPrimaryImage($id) {
        $this->checkRole('admin');
        $this->validateCsrf();

        $image = $this->productModel->findImage((int)$id);
        if (!$image) {
            $_SESSION['error'] = 'Image not found.';
            $this->redirect('/admin/isira/products');
            return;
        }

        $this->productModel->setPrimaryImage((int)$image['product_id'], (int)$id);
        $_SESSION['success'] = 'Primary image updated.';
        $this->redirect('/admin/isira/products/edit/' . $image['product_id']);
    }

    // =========================================================================
    // AJAX — search Altmod products (optional live server search)
    // Route: GET /admin/isira/products/search-altmod?q=...
    // =========================================================================
    public function searchAltmod() {
        $this->checkRole('admin');
        header('Content-Type: application/json');

        $q = trim($_GET['q'] ?? '');
        if (mb_strlen($q) < 1) {
            echo json_encode(['success' => true, 'products' => $this->getAltmodProductOptions(80)]);
            exit;
        }

        echo json_encode([
            'success'  => true,
            'products' => $this->searchAltmodProducts($q, 80),
        ]);
        exit;
    }

    // =========================================================================
    // PRIVATE — IMAGE UPLOADS
    // =========================================================================
    private function handleImageUploads(int $productId, bool $isCreate = false): void {
        if (empty($_FILES['images']['name']) || !is_array($_FILES['images']['name'])) {
            return;
        }
        if (empty($_FILES['images']['name'][0]) && (int)($_FILES['images']['error'][0] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return;
        }

        $uploadDir = BASE_PATH . '/public/images/isira/products/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $allowed  = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $existing = $this->productModel->getImages($productId);
        $sort     = count($existing);

        $hasExistingPrimary = false;
        foreach ($existing as $e) {
            if (!empty($e['is_primary'])) {
                $hasExistingPrimary = true;
                break;
            }
        }

        $primaryIndex = (int)($_POST['primary_image_index'] ?? 0);
        $saved = [];

        foreach ($_FILES['images']['name'] as $i => $name) {
            if ((int)$_FILES['images']['error'][$i] !== UPLOAD_ERR_OK) {
                continue;
            }
            $type = $_FILES['images']['type'][$i] ?? '';
            $size = (int)($_FILES['images']['size'][$i] ?? 0);
            if (!in_array($type, $allowed, true) || $size > 3 * 1024 * 1024) {
                continue;
            }
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
                continue;
            }
            $filename = 'isira_' . $productId . '_' . time() . '_' . uniqid() . '.' . $ext;
            $tmp = $_FILES['images']['tmp_name'][$i];
            if (!is_uploaded_file($tmp)) {
                continue;
            }
            if (move_uploaded_file($tmp, $uploadDir . $filename)) {
                $saved[] = ['path' => $filename, 'index' => count($saved), 'sort' => $sort];
                $sort++;
            }
        }

        if (empty($saved)) {
            return;
        }

        foreach ($saved as $item) {
            $isPrimary = false;
            if ($isCreate || !$hasExistingPrimary) {
                $isPrimary = ($item['index'] === $primaryIndex);
            }
            $this->productModel->addImage($productId, $item['path'], $isPrimary, $item['sort']);
            if ($isPrimary) {
                $hasExistingPrimary = true;
            }
        }

        if (!$hasExistingPrimary) {
            $imgs = $this->productModel->getImages($productId);
            if (!empty($imgs[0])) {
                $this->productModel->setPrimaryImage($productId, (int)$imgs[0]['id']);
            }
        }
    }

    // =========================================================================
    // PRIVATE — Altmod product lists
    // =========================================================================
    private function getAltmodProductOptions(int $limit = 500): array {
        try {
            $db = \Database::getInstance()->getConnection();
            $limit = max(1, min(1000, $limit));
            $stmt = $db->query(
                "SELECT p.id,
                        p.product_name,
                        p.product_code,
                        p.product_slug,
                        p.product_price,
                        (SELECT pi.image_path
                         FROM product_images pi
                         WHERE pi.product_id = p.id AND pi.is_primary = 1
                         LIMIT 1) AS primary_image
                 FROM products p
                 WHERE p.is_active = 1
                 ORDER BY p.product_name ASC
                 LIMIT {$limit}"
            );
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            error_log('getAltmodProductOptions: ' . $e->getMessage());
            return [];
        }
    }

    private function searchAltmodProducts(string $q, int $limit = 80): array {
        try {
            $db = \Database::getInstance()->getConnection();
            $limit = max(1, min(200, $limit));
            $like = '%' . $q . '%';
            $stmt = $db->prepare(
                "SELECT p.id,
                        p.product_name,
                        p.product_code,
                        p.product_slug,
                        p.product_price,
                        (SELECT pi.image_path
                         FROM product_images pi
                         WHERE pi.product_id = p.id AND pi.is_primary = 1
                         LIMIT 1) AS primary_image
                 FROM products p
                 WHERE p.is_active = 1
                   AND (
                        p.product_name LIKE ?
                     OR p.product_code LIKE ?
                     OR CAST(p.id AS CHAR) = ?
                   )
                 ORDER BY
                    CASE WHEN p.product_name LIKE ? THEN 0 ELSE 1 END,
                    p.product_name ASC
                 LIMIT {$limit}"
            );
            $starts = $q . '%';
            $stmt->execute([$like, $like, $q, $starts]);
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            error_log('searchAltmodProducts: ' . $e->getMessage());
            return [];
        }
    }
}
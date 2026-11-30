<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\Category;

class CategoryController extends Controller {
    private $categoryModel;

    public function __construct() {
        $this->categoryModel = new Category();
    }

    // =========================================================================
    // List
    // =========================================================================

    public function index() {
        $this->checkRole('admin');

        $categories = $this->categoryModel->getAll();

        $this->view('admin.categories.index', [
            'categories' => $categories,
        ]);
    }

    // =========================================================================
    // Create
    // =========================================================================

    public function create() {
        $this->checkRole('admin');

        $this->view('admin.categories.create', [
            'csrf_token' => $this->generateCsrf(),
        ]);
    }

    public function store() {
        $this->checkRole('admin');
        $this->validateCsrf();

        $categoryName = trim($this->input('category_name'));
        if (empty($categoryName)) {
            $_SESSION['error'] = 'Category name is required';
            $this->redirect('/admin/categories/create');
            return;
        }

        // Handle image upload
        $imageName = null;
        if (isset($_FILES['category_image']) && $_FILES['category_image']['error'] === 0) {
            $imageName = $this->uploadCategoryFile($_FILES['category_image'], 'category');
            if (!$imageName) {
                $_SESSION['error'] = 'Failed to upload image. Allowed: JPG, PNG, GIF, WebP (max 2MB)';
                $this->redirect('/admin/categories/create');
                return;
            }
        }

        // Handle banner upload
        $bannerName = null;
        if (isset($_FILES['category_banner']) && $_FILES['category_banner']['error'] === 0) {
            $bannerName = $this->uploadCategoryFile($_FILES['category_banner'], 'banner');
            if (!$bannerName) {
                $_SESSION['error'] = 'Failed to upload banner. Allowed: JPG, PNG, GIF, WebP (max 2MB)';
                $this->redirect('/admin/categories/create');
                return;
            }
        }

        $data = [
            'category_name'             => $categoryName,
            'category_image'            => $imageName,
            'category_banner'           => $bannerName,
            // FIX: is_active is enum('active','inactive') in the schema, not
            // tinyint — writing 1/0 relies on MySQL's enum index coercion and
            // silently produces '' instead of 'inactive' when unchecked.
            'is_active'                 => $this->input('is_active') ? 'active' : 'inactive',
            'homepage_category_display' => $this->input('homepage_category_display') ? 1 : 0,
            'added_by'                  => $_SESSION['user_id'],
            'added_date'                => date('Y-m-d H:i:s'),
            'updated_date'              => date('Y-m-d H:i:s'),
        ];

        $categoryId = $this->categoryModel->create($data);

        if ($categoryId) {
            $_SESSION['success'] = 'Category created successfully';
            $this->redirect('/admin/categories');
        } else {
            $_SESSION['error'] = 'Failed to create category';
            $this->redirect('/admin/categories/create');
        }
    }

    // =========================================================================
    // Edit
    // =========================================================================

    public function edit($id) {
        $this->checkRole('admin');

        $category = $this->categoryModel->find($id);
        if (!$category) {
            $_SESSION['error'] = 'Category not found';
            $this->redirect('/admin/categories');
            return;
        }

        $this->view('admin.categories.edit', [
            'category'   => $category,
            'csrf_token' => $this->generateCsrf(),
        ]);
    }

    public function update($id) {
        $this->checkRole('admin');
        $this->validateCsrf();

        $category = $this->categoryModel->find($id);
        if (!$category) {
            $_SESSION['error'] = 'Category not found';
            $this->redirect('/admin/categories');
            return;
        }

        $categoryName = trim($this->input('category_name'));
        if (empty($categoryName)) {
            $_SESSION['error'] = 'Category name is required';
            $this->redirect('/admin/categories/edit/' . $id);
            return;
        }

        // Handle image upload
        $imageName = $category['category_image'];
        if (isset($_FILES['category_image']) && $_FILES['category_image']['error'] === 0) {
            $newImage = $this->uploadCategoryFile($_FILES['category_image'], 'category');
            if ($newImage) {
                // Delete old image file
                if ($category['category_image']) {
                    $oldPath = BASE_PATH . '/public/images/categories/' . $category['category_image'];
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }
                $imageName = $newImage;
            } else {
                $_SESSION['error'] = 'Failed to upload image. Allowed: JPG, PNG, GIF, WebP (max 2MB)';
                $this->redirect('/admin/categories/edit/' . $id);
                return;
            }
        }

        // Handle banner upload
        $bannerName = $category['category_banner'] ?? null;
        if (isset($_FILES['category_banner']) && $_FILES['category_banner']['error'] === 0) {
            $newBanner = $this->uploadCategoryFile($_FILES['category_banner'], 'banner');
            if ($newBanner) {
                // Delete old banner file
                if (!empty($category['category_banner'])) {
                    $oldBannerPath = BASE_PATH . '/public/images/categories/' . $category['category_banner'];
                    if (file_exists($oldBannerPath)) {
                        unlink($oldBannerPath);
                    }
                }
                $bannerName = $newBanner;
            } else {
                $_SESSION['error'] = 'Failed to upload banner. Allowed: JPG, PNG, GIF, WebP (max 2MB)';
                $this->redirect('/admin/categories/edit/' . $id);
                return;
            }
        }

        $data = [
            'category_name'             => $categoryName,
            'category_image'            => $imageName,
            'category_banner'           => $bannerName,
            // FIX: same enum coercion issue as store() — write 'active'/'inactive'
            // rather than 1/0 to match the categories.is_active enum column.
            'is_active'                 => $this->input('is_active') ? 'active' : 'inactive',
            'homepage_category_display' => $this->input('homepage_category_display') ? 1 : 0,
            'updated_date'              => date('Y-m-d H:i:s'),
        ];

        $result = $this->categoryModel->update($id, $data);

        if ($result) {
            $_SESSION['success'] = 'Category updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update category';
        }

        $this->redirect('/admin/categories');
    }

    // =========================================================================
    // Delete — BLOCKED if category has products
    // =========================================================================

    public function delete($id) {
        $this->checkRole('admin');

        $category = $this->categoryModel->find($id);
        if (!$category) {
            $_SESSION['error'] = 'Category not found';
            $this->redirect('/admin/categories');
            return;
        }

        // ── GUARD: do not delete if products are linked ──────────────────
        if ($this->categoryModel->hasProducts((int) $id)) {
            $count = $this->categoryModel->getProductCount((int) $id);
            $_SESSION['error'] = "Cannot delete \"{$category['category_name']}\" — "
                               . "it has {$count} product(s) linked to it. "
                               . "Please reassign or delete those products first.";
            $this->redirect('/admin/categories');
            return;
        }
        // ─────────────────────────────────────────────────────────────────

        // Safe to delete — remove image + banner files first
        if ($category['category_image']) {
            $imagePath = BASE_PATH . '/public/images/categories/' . $category['category_image'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        if (!empty($category['category_banner'])) {
            $bannerPath = BASE_PATH . '/public/images/categories/' . $category['category_banner'];
            if (file_exists($bannerPath)) {
                unlink($bannerPath);
            }
        }

        $result = $this->categoryModel->delete($id);

        if ($result) {
            $_SESSION['success'] = "Category \"{$category['category_name']}\" deleted successfully";
        } else {
            $_SESSION['error'] = 'Failed to delete category';
        }

        $this->redirect('/admin/categories');
    }

    // =========================================================================
    // Private helpers
    // =========================================================================

    /**
     * Shared upload handler for both category_image and category_banner.
     * $prefix distinguishes the generated filename (e.g. 'category_' vs 'banner_')
     * so the two uploads never collide in /public/images/categories/.
     */
    private function uploadCategoryFile(array $file, string $prefix): ?string {
        $uploadDir = BASE_PATH . '/public/images/categories/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file['type'], $allowedTypes)) {
            return null;
        }

        if ($file['size'] > 2 * 1024 * 1024) { // 2 MB
            return null;
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename  = $prefix . '_' . time() . '_' . uniqid() . '.' . $extension;

        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            return $filename;
        }

        return null;
    }
}
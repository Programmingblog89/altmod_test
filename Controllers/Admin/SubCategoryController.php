<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\SubCategory;
use Models\Category;

class SubCategoryController extends Controller {
    private $subCategoryModel;
    private $categoryModel;

    public function __construct() {
        $this->subCategoryModel = new SubCategory();
        $this->categoryModel    = new Category();
    }

    // =========================================================================
    // List
    // =========================================================================

    public function index() {
        $this->checkRole('admin');

        $subCategories = $this->subCategoryModel->getAll();

        $this->view('admin.subcategories.index', [
            'subCategories' => $subCategories,
        ]);
    }

    // =========================================================================
    // Create
    // =========================================================================

    public function create() {
        $this->checkRole('admin');

        $categories = $this->categoryModel->getActive();

        $this->view('admin.subcategories.create', [
            'categories' => $categories,
            'csrf_token' => $this->generateCsrf(),
        ]);
    }

    public function store() {
        $this->checkRole('admin');
        $this->validateCsrf();

        $name       = trim($this->input('sub_category_name'));
        $categoryId = (int) $this->input('category_id');

        if (empty($name)) {
            $_SESSION['error'] = 'Sub-category name is required';
            $this->redirect('/admin/subcategories/create');
        }
        if ($categoryId <= 0) {
            $_SESSION['error'] = 'Please select a parent category';
            $this->redirect('/admin/subcategories/create');
        }

        // Optional image upload
        $imageName = null;
        if (isset($_FILES['sub_category_image']) && $_FILES['sub_category_image']['error'] === 0) {
            $imageName = $this->uploadImage($_FILES['sub_category_image']);
            if (!$imageName) {
                $_SESSION['error'] = 'Failed to upload image. Allowed: JPG, PNG, GIF, WebP (max 2 MB)';
                $this->redirect('/admin/subcategories/create');
            }
        }

        $data = [
            'sub_category_name'  => $name,
            'sub_category_image' => $imageName,
            'category_id'        => $categoryId,
            'added_by'           => $_SESSION['user_id'],
            'added_date'         => date('Y-m-d H:i:s'),
            'updated_date'       => date('Y-m-d H:i:s'),
        ];

        $id = $this->subCategoryModel->create($data);

        if ($id) {
            $_SESSION['success'] = 'Sub-category created successfully';
            $this->redirect('/admin/subcategories');
        } else {
            $_SESSION['error'] = 'Failed to create sub-category';
            $this->redirect('/admin/subcategories/create');
        }
    }

    // =========================================================================
    // Edit
    // =========================================================================

    public function edit($id) {
        $this->checkRole('admin');

        $subCategory = $this->subCategoryModel->find($id);
        if (!$subCategory) {
            $_SESSION['error'] = 'Sub-category not found';
            $this->redirect('/admin/subcategories');
        }

        $categories = $this->categoryModel->getActive();

        $this->view('admin.subcategories.edit', [
            'subCategory' => $subCategory,
            'categories'  => $categories,
            'csrf_token'  => $this->generateCsrf(),
        ]);
    }

    public function update($id) {
        $this->checkRole('admin');
        $this->validateCsrf();

        $subCategory = $this->subCategoryModel->find($id);
        if (!$subCategory) {
            $_SESSION['error'] = 'Sub-category not found';
            $this->redirect('/admin/subcategories');
        }

        $name       = trim($this->input('sub_category_name'));
        $categoryId = (int) $this->input('category_id');

        if (empty($name)) {
            $_SESSION['error'] = 'Sub-category name is required';
            $this->redirect('/admin/subcategories/edit/' . $id);
        }
        if ($categoryId <= 0) {
            $_SESSION['error'] = 'Please select a parent category';
            $this->redirect('/admin/subcategories/edit/' . $id);
        }

        // Optional image upload — keep existing if none supplied
        $imageName = $subCategory['sub_category_image'];

        if (isset($_FILES['sub_category_image']) && $_FILES['sub_category_image']['error'] === 0) {
            $newImage = $this->uploadImage($_FILES['sub_category_image']);
            if ($newImage) {
                // Delete old image file
                $this->deleteImageFile($subCategory['sub_category_image']);
                $imageName = $newImage;
            } else {
                $_SESSION['error'] = 'Failed to upload image. Allowed: JPG, PNG, GIF, WebP (max 2 MB)';
                $this->redirect('/admin/subcategories/edit/' . $id);
            }
        }

        // Allow removing the existing image via checkbox
        if ($this->input('remove_image') && $imageName) {
            $this->deleteImageFile($imageName);
            $imageName = null;
        }

        $data = [
            'sub_category_name'  => $name,
            'sub_category_image' => $imageName,
            'category_id'        => $categoryId,
            'updated_date'       => date('Y-m-d H:i:s'),
        ];

        $result = $this->subCategoryModel->update($id, $data);

        if ($result) {
            $_SESSION['success'] = 'Sub-category updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update sub-category';
        }

        $this->redirect('/admin/subcategories');
    }

    // =========================================================================
    // Delete — blocked if products are linked
    // =========================================================================

    public function delete($id) {
        $this->checkRole('admin');

        $subCategory = $this->subCategoryModel->find($id);
        if (!$subCategory) {
            $_SESSION['error'] = 'Sub-category not found';
            $this->redirect('/admin/subcategories');
        }

        // ── GUARD: do not delete if products are linked ──────────────────
        if ($this->subCategoryModel->hasProducts((int) $id)) {
            $count = $this->subCategoryModel->getProductCount((int) $id);
            $_SESSION['error'] = "Cannot delete \"{$subCategory['sub_category_name']}\" — "
                               . "it has {$count} product(s) linked to it. "
                               . "Please reassign or delete those products first.";
            $this->redirect('/admin/subcategories');
        }
        // ─────────────────────────────────────────────────────────────────

        // Delete image file first
        $this->deleteImageFile($subCategory['sub_category_image']);

        $result = $this->subCategoryModel->delete($id);

        if ($result) {
            $_SESSION['success'] = "Sub-category \"{$subCategory['sub_category_name']}\" deleted successfully";
        } else {
            $_SESSION['error'] = 'Failed to delete sub-category';
        }

        $this->redirect('/admin/subcategories');
    }

    // =========================================================================
    // Private helpers
    // =========================================================================

    private function uploadImage(array $file): ?string {
        $uploadDir = BASE_PATH . '/public/images/subcategories/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file['type'], $allowedTypes)) {
            return null;
        }
        if ($file['size'] > 2 * 1024 * 1024) {
            return null;
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename  = 'subcat_' . time() . '_' . uniqid() . '.' . $extension;

        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            return $filename;
        }

        return null;
    }

    private function deleteImageFile(?string $imageName): void {
        if (!$imageName) return;
        $path = BASE_PATH . '/public/images/subcategories/' . $imageName;
        if (file_exists($path)) {
            unlink($path);
        }
    }
}
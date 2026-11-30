<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\IsiraCategory;

class IsiraCategoryController extends Controller {
    private $categoryModel;

    public function __construct() {
        $this->categoryModel = new IsiraCategory();
    }

    public function index() {
        $this->checkRole('admin');
        $categories = $this->categoryModel->getAll();
        $this->view('admin.isira.categories.index', [
            'categories' => $categories,
        ]);
    }

    public function create() {
        $this->checkRole('admin');
        $this->view('admin.isira.categories.create', [
            'csrf_token' => $this->generateCsrf(),
        ]);
    }

    public function store() {
        $this->checkRole('admin');
        $this->validateCsrf();

        $name = trim($this->input('name') ?? '');
        if ($name === '') {
            $_SESSION['error'] = 'Category name is required';
            $this->redirect('/admin/isira/categories/create');
            return;
        }

        $slug = IsiraCategory::nameToSlug($name);
        if ($this->categoryModel->slugExists($slug)) {
            $slug .= '-' . time();
        }

        $imageName = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $imageName = $this->uploadCategoryImage($_FILES['image']);
            if (!$imageName) {
                $_SESSION['error'] = 'Failed to upload image (JPG/PNG/GIF, max 2MB)';
                $this->redirect('/admin/isira/categories/create');
                return;
            }
        }

        $id = $this->categoryModel->create([
            'name'        => $name,
            'slug'        => $slug,
            'image'       => $imageName,
            'description' => trim($this->input('description') ?? ''),
            'is_active'   => $this->input('is_active') ? 1 : 0,
            'sort_order'  => (int)($this->input('sort_order') ?? 0),
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);

        if ($id) {
            $_SESSION['success'] = 'Isira category created successfully';
            $this->redirect('/admin/isira/categories');
        } else {
            $_SESSION['error'] = 'Failed to create category';
            $this->redirect('/admin/isira/categories/create');
        }
    }

    public function edit($id) {
        $this->checkRole('admin');
        $category = $this->categoryModel->find($id);
        if (!$category) {
            $_SESSION['error'] = 'Category not found';
            $this->redirect('/admin/isira/categories');
            return;
        }
        $this->view('admin.isira.categories.edit', [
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
            $this->redirect('/admin/isira/categories');
            return;
        }

        $name = trim($this->input('name') ?? '');
        if ($name === '') {
            $_SESSION['error'] = 'Category name is required';
            $this->redirect('/admin/isira/categories/edit/' . $id);
            return;
        }

        $slug = IsiraCategory::nameToSlug($name);
        if ($this->categoryModel->slugExists($slug, (int)$id)) {
            $slug .= '-' . $id;
        }

        $imageName = $category['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $newImage = $this->uploadCategoryImage($_FILES['image']);
            if ($newImage) {
                if ($imageName) {
                    $old = BASE_PATH . '/public/images/isira/categories/' . $imageName;
                    if (file_exists($old)) {
                        unlink($old);
                    }
                }
                $imageName = $newImage;
            }
        }

        $ok = $this->categoryModel->update($id, [
            'name'        => $name,
            'slug'        => $slug,
            'image'       => $imageName,
            'description' => trim($this->input('description') ?? ''),
            'is_active'   => $this->input('is_active') ? 1 : 0,
            'sort_order'  => (int)($this->input('sort_order') ?? 0),
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);

        $_SESSION[$ok ? 'success' : 'error'] = $ok
            ? 'Category updated successfully'
            : 'Failed to update category';
        $this->redirect('/admin/isira/categories');
    }

    public function delete($id) {
        $this->checkRole('admin');
        $category = $this->categoryModel->find($id);
        if (!$category) {
            $_SESSION['error'] = 'Category not found';
            $this->redirect('/admin/isira/categories');
            return;
        }

        if ($this->categoryModel->hasProducts((int)$id)) {
            $_SESSION['error'] = 'Cannot delete: category has products. Move or delete products first.';
            $this->redirect('/admin/isira/categories');
            return;
        }

        if ($category['image']) {
            $path = BASE_PATH . '/public/images/isira/categories/' . $category['image'];
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $ok = $this->categoryModel->delete($id);
        $_SESSION[$ok ? 'success' : 'error'] = $ok
            ? 'Category deleted successfully'
            : 'Failed to delete category';
        $this->redirect('/admin/isira/categories');
    }

    private function uploadCategoryImage(array $file): string|false {
        $uploadDir = BASE_PATH . '/public/images/isira/categories/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file['type'], $allowed) || $file['size'] > 2 * 1024 * 1024) {
            return false;
        }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = 'isira_cat_' . time() . '_' . uniqid() . '.' . $ext;
        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            return $filename;
        }
        return false;
    }
}
<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\Brand;

class BrandController extends Controller {

    private $brandModel;

    public function __construct() {
        $this->brandModel = new Brand();
    }

    // ── index: ONLY admin-created site brands ─────────────────────────────────
    public function index() {
        $this->checkRole('admin');

        // getAll() returns only designer_id IS NULL brands, joined with users table
        $brands = $this->brandModel->getAll();

        $this->view('admin/brands/index', [
            'brands' => $brands,
        ]);
    }

    // ── create form ───────────────────────────────────────────────────────────
    public function create() {
        $this->checkRole('admin');
        $this->view('admin/brands/create', [
            'csrf_token' => $this->generateCsrf(),
        ]);
    }

    // ── store new site brand ──────────────────────────────────────────────────
    public function store() {
        $this->checkRole('admin');
        $this->validateCsrf();

        $imageName = 'default.jpg';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $imageName = $this->uploadBrandImage($_FILES['image']);
            if (!$imageName) {
                $_SESSION['error'] = 'Failed to upload image';
                $this->redirect('/admin/brands/create');
                return;
            }
        }

        $data = [
            'name'       => $this->input('name'),
            'image'      => $imageName,
            'is_active'  => $this->input('is_active') ? 1 : 0,
            'is_global'  => 1,
            'status'     => 'approved',
            'added_by'   => $_SESSION['user_id'],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $brandId = $this->brandModel->create($data);
        $_SESSION[$brandId ? 'success' : 'error'] = $brandId
            ? 'Brand created successfully'
            : 'Failed to create brand';
        $this->redirect('/admin/brands');
    }

    // ── edit form ─────────────────────────────────────────────────────────────
    public function edit($id) {
        $this->checkRole('admin');
        $brand = $this->brandModel->find($id);
        if (!$brand) {
            $_SESSION['error'] = 'Brand not found';
            $this->redirect('/admin/brands');
            return;
        }
        $this->view('admin/brands/edit', [
            'brand'      => $brand,
            'csrf_token' => $this->generateCsrf(),
        ]);
    }

    // ── update site brand ─────────────────────────────────────────────────────
    public function update($id) {
        $this->checkRole('admin');
        $this->validateCsrf();

        $brand = $this->brandModel->find($id);
        if (!$brand) {
            $_SESSION['error'] = 'Brand not found';
            $this->redirect('/admin/brands');
            return;
        }

        $imageName = $brand['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $newImage = $this->uploadBrandImage($_FILES['image']);
            if ($newImage) {
                if ($brand['image'] && $brand['image'] !== 'default.jpg') {
                    $old = BASE_PATH . '/public/images/brands/' . $brand['image'];
                    if (file_exists($old)) unlink($old);
                }
                $imageName = $newImage;
            }
        }

        $data = [
            'name'       => $this->input('name'),
            'image'      => $imageName,
            'is_active'  => $this->input('is_active') ? 1 : 0,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $result = $this->brandModel->update($id, $data);
        $_SESSION[$result ? 'success' : 'error'] = $result
            ? 'Brand updated successfully'
            : 'Failed to update brand';
        $this->redirect('/admin/brands');
    }

    // ── delete site brand ─────────────────────────────────────────────────────
    public function delete($id) {
        $this->checkRole('admin');
        $brand = $this->brandModel->find($id);
        if (!$brand) {
            $_SESSION['error'] = 'Brand not found';
            $this->redirect('/admin/brands');
            return;
        }
        if ($brand['image'] && $brand['image'] !== 'default.jpg') {
            $path = BASE_PATH . '/public/images/brands/' . $brand['image'];
            if (file_exists($path)) unlink($path);
        }
        $result = $this->brandModel->delete($id);
        $_SESSION[$result ? 'success' : 'error'] = $result
            ? 'Brand deleted successfully'
            : 'Failed to delete brand';
        $this->redirect('/admin/brands');
    }

    // ── private: upload image ─────────────────────────────────────────────────
    private function uploadBrandImage($file) {
        $uploadDir = BASE_PATH . '/public/images/brands/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $allowed = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($file['type'], $allowed)) return false;
        if ($file['size'] > 2 * 1024 * 1024) return false;
        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'brand_' . time() . '_' . uniqid() . '.' . $ext;
        return move_uploaded_file($file['tmp_name'], $uploadDir . $filename) ? $filename : false;
    }
}
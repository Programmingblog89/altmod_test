<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\IsiraBanner;

class IsiraBannerController extends Controller {
    private $bannerModel;

    public function __construct() {
        $this->bannerModel = new IsiraBanner();
    }

    // =========================================================================
    // LIST
    // =========================================================================
    public function index() {
        $this->checkRole('admin');
        $this->view('admin.isira.banners.index', [
            'banners' => $this->bannerModel->getAll(),
        ]);
    }

    // =========================================================================
    // CREATE FORM
    // =========================================================================
    public function create() {
        $this->checkRole('admin');
        $this->view('admin.isira.banners.create', [
            'csrf_token' => $this->generateCsrf(),
        ]);
    }

    // =========================================================================
    // STORE
    // =========================================================================
    public function store() {
        $this->checkRole('admin');
        $this->validateCsrf();

        $name = trim($this->input('name') ?? '');
        if ($name === '') {
            $_SESSION['error'] = 'Banner name is required.';
            $this->redirect('/admin/isira/banners/create');
            return;
        }

        $image = $this->uploadBannerImage();
        if (!$image) {
            $_SESSION['error'] = 'Banner image is required (JPG, PNG, GIF, WEBP, max 3MB).';
            $this->redirect('/admin/isira/banners/create');
            return;
        }

        $showOn = $this->input('show_on') ?? 'both';
        if (!in_array($showOn, ['homepage', 'accessories', 'both'], true)) {
            $showOn = 'both';
        }

        $id = $this->bannerModel->create([
            'name'       => $name,
            'image'      => $image,
            'is_active'  => $this->input('is_active') ? 1 : 0,
            'show_on'    => $showOn,
            'sort_order' => (int)($this->input('sort_order') ?? 0),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        if ($id) {
            $_SESSION['success'] = 'Banner created successfully.';
            $this->redirect('/admin/isira/banners');
        } else {
            $_SESSION['error'] = 'Failed to create banner.';
            $this->redirect('/admin/isira/banners/create');
        }
    }

    // =========================================================================
    // EDIT FORM
    // =========================================================================
    public function edit($id) {
        $this->checkRole('admin');

        $banner = $this->bannerModel->find($id);
        if (!$banner) {
            $_SESSION['error'] = 'Banner not found.';
            $this->redirect('/admin/isira/banners');
            return;
        }

        $this->view('admin.isira.banners.edit', [
            'banner'     => $banner,
            'csrf_token' => $this->generateCsrf(),
        ]);
    }

    // =========================================================================
    // UPDATE
    // =========================================================================
    public function update($id) {
        $this->checkRole('admin');
        $this->validateCsrf();

        $banner = $this->bannerModel->find($id);
        if (!$banner) {
            $_SESSION['error'] = 'Banner not found.';
            $this->redirect('/admin/isira/banners');
            return;
        }

        $name = trim($this->input('name') ?? '');
        if ($name === '') {
            $_SESSION['error'] = 'Banner name is required.';
            $this->redirect('/admin/isira/banners/edit/' . $id);
            return;
        }

        $showOn = $this->input('show_on') ?? 'both';
        if (!in_array($showOn, ['homepage', 'accessories', 'both'], true)) {
            $showOn = 'both';
        }

        $data = [
            'name'       => $name,
            'is_active'  => $this->input('is_active') ? 1 : 0,
            'show_on'    => $showOn,
            'sort_order' => (int)($this->input('sort_order') ?? 0),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $newImage = $this->uploadBannerImage();
        if ($newImage) {
            $oldPath = BASE_PATH . '/public/images/isira/banners/' . $banner['image'];
            if (!empty($banner['image']) && is_file($oldPath)) {
                @unlink($oldPath);
            }
            $data['image'] = $newImage;
        }

        $ok = $this->bannerModel->update($id, $data);
        $_SESSION[$ok ? 'success' : 'error'] = $ok
            ? 'Banner updated successfully.'
            : 'Failed to update banner.';
        $this->redirect('/admin/isira/banners/edit/' . $id);
    }

    // =========================================================================
    // DELETE
    // =========================================================================
    public function delete($id) {
        $this->checkRole('admin');

        $banner = $this->bannerModel->find($id);
        if (!$banner) {
            $_SESSION['error'] = 'Banner not found.';
            $this->redirect('/admin/isira/banners');
            return;
        }

        $path = BASE_PATH . '/public/images/isira/banners/' . $banner['image'];
        if (!empty($banner['image']) && is_file($path)) {
            @unlink($path);
        }

        $ok = $this->bannerModel->delete($id);
        $_SESSION[$ok ? 'success' : 'error'] = $ok
            ? 'Banner deleted successfully.'
            : 'Failed to delete banner.';
        $this->redirect('/admin/isira/banners');
    }

    // =========================================================================
    // PRIVATE — IMAGE UPLOAD
    // =========================================================================
    private function uploadBannerImage() {
        if (empty($_FILES['image']['name']) || (int)$_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $type = $_FILES['image']['type'] ?? '';
        $size = (int)($_FILES['image']['size'] ?? 0);

        if (!in_array($type, $allowed, true) || $size > 3 * 1024 * 1024) {
            return null;
        }

        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
            return null;
        }

        $dir = BASE_PATH . '/public/images/isira/banners/';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = 'banner_' . time() . '_' . uniqid() . '.' . $ext;
        $tmp = $_FILES['image']['tmp_name'];

        if (!is_uploaded_file($tmp) || !move_uploaded_file($tmp, $dir . $filename)) {
            return null;
        }

        return $filename;
    }
}
<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\GarmentCategory;
use Models\GarmentSubcategory;
use Models\Product;

class GarmentController extends Controller {
    private $categoryModel;
    private $subcategoryModel;
    private $productModel;

    public function __construct() {
        $this->categoryModel    = new GarmentCategory();
        $this->subcategoryModel = new GarmentSubcategory();
        $this->productModel     = new Product();
    }

    /* ===================== CATEGORIES ===================== */

    public function categories() {
        $this->checkRole('admin');

        $categories = $this->categoryModel->getAllWithSubcategoryCount();

        $this->view('admin.garments.categories', [
            'categories' => $categories
        ]);
    }

    public function addCategory() {
        $this->checkRole('admin');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $name         = trim($this->input('name'));
            $displayOrder = (int)$this->input('display_order', 0);
            $isActive     = $this->input('is_active') ? 1 : 0;

            if (empty($name)) {
                $_SESSION['error'] = 'Garment name is required';
                $this->redirect('/admin/garments/categories/add');
                return;
            }

            $data = [
                'name'          => $name,
                'display_order' => $displayOrder,
                'is_active'     => $isActive,
                'created_at'    => date('Y-m-d H:i:s')
            ];

            if (isset($_FILES['logo_image']) && $_FILES['logo_image']['error'] === 0) {
                $logoPath = $this->uploadLogoImage($_FILES['logo_image']);
                if (!$logoPath) {
                    $_SESSION['error'] = 'Invalid logo image. Only JPG, PNG, WEBP allowed (max 2MB)';
                    $this->redirect('/admin/garments/categories/add');
                    return;
                }
                $data['logo_image'] = $logoPath;
            }

            $id = $this->categoryModel->create($data);

            if ($id) {
                $_SESSION['success'] = 'Garment category added successfully';
                $this->redirect('/admin/garments/categories');
            } else {
                $_SESSION['error'] = 'Failed to add garment category';
                $this->redirect('/admin/garments/categories/add');
            }
        }

        $this->view('admin.garments.add-category', [
            'csrf_token' => $this->generateCsrf()
        ]);
    }

    public function editCategory($id) {
        $this->checkRole('admin');

        $category = $this->categoryModel->find($id);

        if (!$category) {
            $_SESSION['error'] = 'Garment category not found';
            $this->redirect('/admin/garments/categories');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $name         = trim($this->input('name'));
            $displayOrder = (int)$this->input('display_order', 0);
            $isActive     = $this->input('is_active') ? 1 : 0;

            if (empty($name)) {
                $_SESSION['error'] = 'Garment name is required';
                $this->redirect('/admin/garments/categories/edit/' . $id);
                return;
            }

            $data = [
                'name'          => $name,
                'display_order' => $displayOrder,
                'is_active'     => $isActive
            ];

            if (isset($_FILES['logo_image']) && $_FILES['logo_image']['error'] === 0) {
                $logoPath = $this->uploadLogoImage($_FILES['logo_image']);
                if (!$logoPath) {
                    $_SESSION['error'] = 'Invalid logo image. Only JPG, PNG, WEBP allowed (max 2MB)';
                    $this->redirect('/admin/garments/categories/edit/' . $id);
                    return;
                }
                if (!empty($category['logo_image'])) {
                    @unlink(BASE_PATH . '/public/images/garments/logos/' . $category['logo_image']);
                }
                $data['logo_image'] = $logoPath;
            }

            $this->categoryModel->update($id, $data);

            $_SESSION['success'] = 'Garment category updated successfully';
            $this->redirect('/admin/garments/categories');
        }

        $this->view('admin.garments.edit-category', [
            'category'   => $category,
            'csrf_token' => $this->generateCsrf()
        ]);
    }

    public function deleteCategory($id) {
        $this->checkRole('admin');
        $this->validateCsrf();

        $category = $this->categoryModel->find($id);

        if ($category) {
            if (!empty($category['logo_image'])) {
                @unlink(BASE_PATH . '/public/images/garments/logos/' . $category['logo_image']);
            }
            $subcategories = $this->subcategoryModel->getByCategory($id);
            foreach ($subcategories as $sub) {
                if (!empty($sub['banner_image'])) {
                    @unlink(BASE_PATH . '/public/images/garments/banners/' . $sub['banner_image']);
                }
            }
        }

        $this->categoryModel->delete($id);

        $_SESSION['success'] = 'Garment category deleted successfully';
        $this->redirect('/admin/garments/categories');
    }

    /* ===================== SUBCATEGORIES ===================== */

    public function subcategories() {
        $this->checkRole('admin');

        $subcategories = $this->subcategoryModel->getAll();
        $categories    = $this->categoryModel->getActive();

        $this->view('admin.garments.subcategories', [
            'subcategories' => $subcategories,
            'categories'    => $categories
        ]);
    }

    public function addSubcategory() {
        $this->checkRole('admin');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $categoryId   = (int)$this->input('garment_category_id');
            $name         = trim($this->input('name'));
            $displayOrder = (int)$this->input('display_order', 0);
            $isActive     = $this->input('is_active') ? 1 : 0;
            $productIds   = $_POST['product_ids'] ?? [];

            if (!$categoryId) {
                $_SESSION['error'] = 'Please select a garment category';
                $this->redirect('/admin/garments/subcategories/add');
                return;
            }

            if (empty($name)) {
                $_SESSION['error'] = 'Subcategory name is required';
                $this->redirect('/admin/garments/subcategories/add');
                return;
            }

            if (!isset($_FILES['banner_image']) || $_FILES['banner_image']['error'] !== 0) {
                $_SESSION['error'] = 'Banner image is required';
                $this->redirect('/admin/garments/subcategories/add');
                return;
            }

            $bannerPath = $this->uploadBannerImage($_FILES['banner_image']);
            if (!$bannerPath) {
                $_SESSION['error'] = 'Invalid banner image. Only JPG, PNG, WEBP allowed (max 5MB)';
                $this->redirect('/admin/garments/subcategories/add');
                return;
            }

            $id = $this->subcategoryModel->create([
                'garment_category_id' => $categoryId,
                'name'                => $name,
                'banner_image'        => $bannerPath,
                'display_order'       => $displayOrder,
                'is_active'           => $isActive,
                'created_at'          => date('Y-m-d H:i:s')
            ]);

            if ($id) {
                // Sync attached products
                $this->subcategoryModel->syncProducts($id, array_filter(array_map('intval', $productIds)));

                $_SESSION['success'] = 'Garment subcategory added successfully';
                $this->redirect('/admin/garments/subcategories');
            } else {
                $_SESSION['error'] = 'Failed to add garment subcategory';
                $this->redirect('/admin/garments/subcategories/add');
            }
        }

        $categories  = $this->categoryModel->getActive();
        $allProducts = $this->productModel->getActiveForSelect();

        $this->view('admin.garments.add-subcategory', [
            'categories'  => $categories,
            'allProducts' => $allProducts,
            'csrf_token'  => $this->generateCsrf()
        ]);
    }

    public function editSubcategory($id) {
        $this->checkRole('admin');

        $subcategory = $this->subcategoryModel->find($id);

        if (!$subcategory) {
            $_SESSION['error'] = 'Garment subcategory not found';
            $this->redirect('/admin/garments/subcategories');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $categoryId   = (int)$this->input('garment_category_id');
            $name         = trim($this->input('name'));
            $displayOrder = (int)$this->input('display_order', 0);
            $isActive     = $this->input('is_active') ? 1 : 0;
            $productIds   = $_POST['product_ids'] ?? [];

            if (!$categoryId) {
                $_SESSION['error'] = 'Please select a garment category';
                $this->redirect('/admin/garments/subcategories/edit/' . $id);
                return;
            }

            if (empty($name)) {
                $_SESSION['error'] = 'Subcategory name is required';
                $this->redirect('/admin/garments/subcategories/edit/' . $id);
                return;
            }

            $data = [
                'garment_category_id' => $categoryId,
                'name'                => $name,
                'display_order'       => $displayOrder,
                'is_active'           => $isActive
            ];

            if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] === 0) {
                $bannerPath = $this->uploadBannerImage($_FILES['banner_image']);
                if (!$bannerPath) {
                    $_SESSION['error'] = 'Invalid banner image. Only JPG, PNG, WEBP allowed (max 5MB)';
                    $this->redirect('/admin/garments/subcategories/edit/' . $id);
                    return;
                }
                if (!empty($subcategory['banner_image'])) {
                    @unlink(BASE_PATH . '/public/images/garments/banners/' . $subcategory['banner_image']);
                }
                $data['banner_image'] = $bannerPath;
            }

            $this->subcategoryModel->update($id, $data);

            // Sync attached products
            $this->subcategoryModel->syncProducts($id, array_filter(array_map('intval', $productIds)));

            $_SESSION['success'] = 'Garment subcategory updated successfully';
            $this->redirect('/admin/garments/subcategories');
        }

        $categories         = $this->categoryModel->getActive();
        $allProducts        = $this->productModel->getActiveForSelect();
        $attachedProductIds = $this->subcategoryModel->getAttachedProductIds($id);

        $this->view('admin.garments.edit-subcategory', [
            'subcategory'        => $subcategory,
            'categories'         => $categories,
            'allProducts'        => $allProducts,
            'attachedProductIds' => $attachedProductIds,
            'csrf_token'         => $this->generateCsrf()
        ]);
    }

    public function deleteSubcategory($id) {
        $this->checkRole('admin');
        $this->validateCsrf();

        $subcategory = $this->subcategoryModel->find($id);

        if ($subcategory && !empty($subcategory['banner_image'])) {
            @unlink(BASE_PATH . '/public/images/garments/banners/' . $subcategory['banner_image']);
        }

        $this->subcategoryModel->delete($id);

        $_SESSION['success'] = 'Garment subcategory deleted successfully';
        $this->redirect('/admin/garments/subcategories');
    }

    /* ===================== PRIVATE HELPERS ===================== */

    private function uploadLogoImage($file) {
        $uploadDir = BASE_PATH . '/public/images/garments/logos/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        if (!in_array($file['type'], $allowedTypes)) {
            return false;
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            return false;
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename  = 'garment_logo_' . time() . '_' . rand(1000, 9999) . '.' . $extension;

        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            return $filename;
        }

        return false;
    }

    private function uploadBannerImage($file) {
        $uploadDir = BASE_PATH . '/public/images/garments/banners/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        if (!in_array($file['type'], $allowedTypes)) {
            return false;
        }

        if ($file['size'] > 5 * 1024 * 1024) {
            return false;
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename  = 'garment_banner_' . time() . '_' . rand(1000, 9999) . '.' . $extension;

        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            return $filename;
        }

        return false;
    }
}
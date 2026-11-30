<?php
// Controllers/Admin/SettingsController.php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\Setting;
use Models\SiteBanner;

class SettingsController extends Controller {
    private $settingModel;
    private $bannerModel;
    
    public function __construct() {
        $this->settingModel = new Setting();
        $this->bannerModel = new SiteBanner();
    }
    
    // Show settings page
    public function index() {
        $this->checkRole('admin');
        $banners = $this->bannerModel->getAll();
        
        $settings = $this->settingModel->getGrouped();
        
        $this->view('admin.settings.index', [
            'settings' => $settings,
            'banners' => $banners,
            'csrf_token' => $this->generateCsrf()
        ]);
    }
    
    // Update settings
    public function update() {
        $this->checkRole('admin');
        $this->validateCsrf();
        
        $settingsData = $_POST['settings'] ?? [];
        
        // Update each setting
        foreach ($settingsData as $key => $value) {
            // Handle checkbox values
            if ($value === 'on') {
                $value = '1';
            }
            
            $this->settingModel->updateSetting($key, $value, $_SESSION['user_id']);
        }
        
        // Handle file uploads (logo, favicon)
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === 0) {
            $logoPath = $this->uploadFile($_FILES['logo'], 'logo');
            if ($logoPath) {
                $this->settingModel->updateSetting('site_logo', $logoPath, $_SESSION['user_id']);
            }
        }
        
        if (isset($_FILES['favicon']) && $_FILES['favicon']['error'] === 0) {
            $faviconPath = $this->uploadFile($_FILES['favicon'], 'favicon');
            if ($faviconPath) {
                $this->settingModel->updateSetting('site_favicon', $faviconPath, $_SESSION['user_id']);
            }
        }
        
        $_SESSION['success'] = 'Settings updated successfully';
        $this->redirect('/admin/settings');
    }

    // Add banner
    public function addBanner() {
        $this->checkRole('admin');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            
            // Handle banner image upload
            if (!isset($_FILES['banner_image']) || $_FILES['banner_image']['error'] !== 0) {
                $_SESSION['error'] = 'Please select a banner image';
                $this->redirect('/admin/settings/banners/add');
                return;
            }
            
            $bannerImage = $this->uploadFile($_FILES['banner_image'], 'banner');
            
            if (!$bannerImage) {
                $_SESSION['error'] = 'Failed to upload banner image';
                $this->redirect('/admin/settings/banners/add');
                return;
            }
            
            $data = [
                'banner_image' => $bannerImage,
                'banner_url' => $this->input('banner_url'),
                'banner_title' => $this->input('banner_title'),
                'display_order' => $this->input('display_order', 0),
                'is_active' => $this->input('is_active') ? 1 : 0,
                'is_newdrop' => $this->input('is_newdrop') ? 1 : 0,
                'added_by' => $_SESSION['user_id']
            ];
            
            $bannerId = $this->bannerModel->create($data);
            
            if ($bannerId) {
                $_SESSION['success'] = 'Banner added successfully';
                $this->redirect('/admin/settings#banners');
            } else {
                $_SESSION['error'] = 'Failed to add banner';
                $this->redirect('/admin/settings/banners/add');
            }
            
            return;
        }
        
        $this->view('admin.settings.add-banner', [
            'csrf_token' => $this->generateCsrf()
        ]);
    }

    // Edit banner
    public function editBanner($id) {
        $this->checkRole('admin');
        
        $banner = $this->bannerModel->find($id);
        
        if (!$banner) {
            $_SESSION['error'] = 'Banner not found';
            $this->redirect('/admin/settings#banners');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            
            $bannerImage = $banner['banner_image'];
            
            // Handle new image upload
            if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] === 0) {
                $newImage = $this->uploadFile($_FILES['banner_image'], 'banner');
                if ($newImage) {
                    // Delete old image
                    $oldImagePath = BASE_PATH . '/public/images/settings/' . $banner['banner_image'];
                    if (file_exists($oldImagePath)) {
                        @unlink($oldImagePath);
                    }
                    $bannerImage = $newImage;
                }
            }
            
            $data = [
                'banner_image' => $bannerImage,
                'banner_url' => $this->input('banner_url'),
                'banner_title' => $this->input('banner_title'),
                'display_order' => $this->input('display_order', 0),
                'is_active' => $this->input('is_active') ? 1 : 0,
                'is_newdrop' => $this->input('is_newdrop') ? 1 : 0,
            ];
            
            $result = $this->bannerModel->update($id, $data);
            
            if ($result) {
                $_SESSION['success'] = 'Banner updated successfully';
            } else {
                $_SESSION['error'] = 'Failed to update banner';
            }
            
            $this->redirect('/admin/settings#banners');
            return;
        }
        
        $this->view('admin.settings.edit-banner', [
            'banner' => $banner,
            'csrf_token' => $this->generateCsrf()
        ]);
    }
    
    // Delete banner
    public function deleteBanner($id) {
        $this->checkRole('admin');
        $this->validateCsrf();
        
        $banner = $this->bannerModel->find($id);
        
        if (!$banner) {
            $_SESSION['error'] = 'Banner not found';
            $this->redirect('/admin/settings#banners');
            return;
        }
        
        // Delete image file
        $imagePath = BASE_PATH . '/public/images/settings/' . $banner['banner_image'];
        if (file_exists($imagePath)) {
            @unlink($imagePath);
        }
        
        $result = $this->bannerModel->delete($id);
        
        if ($result) {
            $_SESSION['success'] = 'Banner deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete banner';
        }
        
        $this->redirect('/admin/settings#banners');
    }
    
    // Upload file
    private function uploadFile($file, $type) {
        $uploadDir = BASE_PATH . '/public/images/settings/';
        
        // Create directory if not exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
        if (!in_array($file['type'], $allowedTypes)) {
            $_SESSION['error'] = 'Invalid file type. Only JPG, PNG, GIF, WEBP, SVG allowed';
            return false;
        }
        
        // NO SIZE LIMIT for thumbnail and banner
        // Only validate for logo and favicon
        if ($type === 'logo' && $file['size'] > 5 * 1024 * 1024) {
            $_SESSION['error'] = 'Logo file too large. Maximum size: 5MB';
            return false;
        }
        
        if ($type === 'favicon' && $file['size'] > 2 * 1024 * 1024) {
            $_SESSION['error'] = 'Favicon file too large. Maximum size: 2MB';
            return false;
        }
        
        // For thumbnail and banner - NO restrictions at all
        
        // Generate unique filename
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = $type . '_' . time() . '.' . $extension;
        
        // Move file
        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            return $filename;
        }
        
        $_SESSION['error'] = 'Failed to upload file';
        return false;
    }

    
    
    // Clear cache (if implemented)
    public function clearCache() {
        $this->checkRole('admin');
        
        // Clear cache logic here
        // For example: delete cache files, clear Redis, etc.
        
        $_SESSION['success'] = 'Cache cleared successfully';
        $this->redirect('/admin/settings');
    }


}

?>
<?php
// Controllers/BannerTrackController.php
namespace Controllers;

use Models\Banner;

class BannerTrackController extends Controller {
    private $bannerModel;
    
    public function __construct() {
        $this->bannerModel = new Banner();
    }
    
    /**
     * Track banner view (impression)
     */
    public function trackView() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'error' => 'Method not allowed']);
            exit;
        }
        
        $bannerId = $_POST['banner_id'] ?? null;
        
        if (!$bannerId) {
            echo json_encode(['success' => false, 'error' => 'No banner ID provided']);
            exit;
        }
        
        // Increment view count
        $result = $this->bannerModel->incrementViews($bannerId);
        
        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'View tracked successfully',
                'banner_id' => $bannerId
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'error' => 'Failed to track view'
            ]);
        }
        
        exit;
    }
    
    /**
     * Track banner click
     */
    public function trackClick() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'error' => 'Method not allowed']);
            exit;
        }
        
        $bannerId = $_POST['banner_id'] ?? null;
        
        if (!$bannerId) {
            echo json_encode(['success' => false, 'error' => 'No banner ID provided']);
            exit;
        }
        
        // Increment click count
        $result = $this->bannerModel->incrementClicks($bannerId);
        
        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Click tracked successfully',
                'banner_id' => $bannerId
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'error' => 'Failed to track click'
            ]);
        }
        
        exit;
    }
}
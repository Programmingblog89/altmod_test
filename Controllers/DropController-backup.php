<?php
// Controllers/DropController.php
namespace Controllers;

use Models\Setting;
use Models\Product;
use Models\ProductImage;

class DropController extends Controller {
    
    private $settingModel;
    private $productModel;
    private $productImageModel;

    public function __construct() {
        $this->settingModel = new Setting();
        $this->productModel = new Product();
        $this->productImageModel = new ProductImage();
    }

    public function index() {
        // Get new drop products (20 products)
        $newDropProducts = $this->getNewDropProducts(20);
        
        // Get trending products (20 products)
        $trendingProducts = $this->getTrendingProducts(20);
        
        // Get settings
        $settings = $this->settingModel->getAllAsArray();
        
        // Render view
        $this->view('drop', [
            'newDropProducts' => $newDropProducts,
            'trendingProducts' => $trendingProducts,
            'settings' => $settings,
        ]);
    }

    // Get new drop products (uploaded within last 60 days)
    private function getNewDropProducts($limit = 20) {
        // Calculate date 60 days ago
        $sixtyDaysAgo = date('Y-m-d', strtotime('-60 days'));
        
        // Get all active products
        $allProducts = $this->productModel->getActive();
        
        // Filter products added in last 60 days
        $newProducts = array_filter($allProducts, function($product) use ($sixtyDaysAgo) {
            return $product['added_date'] >= $sixtyDaysAgo;
        });
        
        // Sort by newest first
        usort($newProducts, function($a, $b) {
            return strtotime($b['added_date']) - strtotime($a['added_date']);
        });
        
        // Limit results
        $newProducts = array_slice($newProducts, 0, $limit);
        
        // Add product details (images, discount percentage, ratings)
        foreach ($newProducts as &$product) {
            // Get primary image
            $images = $this->productImageModel->getByProduct($product['id']);
            $product['primary_image'] = null;
            
            if (!empty($images)) {
                foreach ($images as $image) {
                    if ($image['is_primary']) {
                        $product['primary_image'] = $image['image_path'];
                        break;
                    }
                }
                if (!$product['primary_image'] && !empty($images)) {
                    $product['primary_image'] = $images[0]['image_path'];
                }
            }
            
            // Calculate discount percentage
            if (!empty($product['discount_price'])) {
                $product['discount_percentage'] = round((($product['product_price'] - $product['discount_price']) / $product['product_price']) * 100);
            }
            
            // Add ratings
            $product['average_rating'] = 4.5;
            $product['review_count'] = 0;
        }
        
        return $newProducts;
    }

    // Get trending products
    private function getTrendingProducts($limit = 20) {
        // Get all active products
        $allProducts = $this->productModel->getActive();
        
        // Sort by discount percentage
        usort($allProducts, function($a, $b) {
            $discountA = 0;
            $discountB = 0;
            
            if ($a['discount_price']) {
                $discountA = (($a['product_price'] - $a['discount_price']) / $a['product_price']) * 100;
            }
            if ($b['discount_price']) {
                $discountB = (($b['product_price'] - $b['discount_price']) / $b['product_price']) * 100;
            }
            
            return $discountB - $discountA;
        });
        
        // Limit results
        $allProducts = array_slice($allProducts, 0, $limit);
        
        // Add product details
        foreach ($allProducts as &$product) {
            // Get primary image
            $images = $this->productImageModel->getByProduct($product['id']);
            $product['primary_image'] = null;
            
            if (!empty($images)) {
                foreach ($images as $image) {
                    if ($image['is_primary']) {
                        $product['primary_image'] = $image['image_path'];
                        break;
                    }
                }
                if (!$product['primary_image'] && !empty($images)) {
                    $product['primary_image'] = $images[0]['image_path'];
                }
            }
            
            // Calculate discount percentage
            if (!empty($product['discount_price'])) {
                $product['discount_percentage'] = round((($product['product_price'] - $product['discount_price']) / $product['product_price']) * 100);
            }
            
            // Add ratings
            $product['average_rating'] = 4.5;
            $product['review_count'] = 0;
        }
        
        return $allProducts;
    }
}
?>
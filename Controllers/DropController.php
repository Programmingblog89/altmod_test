<?php

/*
namespace Controllers;

use Models\Setting;
use Models\Product;
use Models\ProductImage;
use Models\Discount;
use Models\Banner;

class DropController extends Controller {
    
    private $settingModel;
    private $productModel;
    private $productImageModel;
    private $discountModel;
    private $bannerModel;

    public function __construct() {
        $this->settingModel = new Setting();
        $this->productModel = new Product();
        $this->productImageModel = new ProductImage();
        $this->discountModel = new Discount();
        $this->bannerModel = new Banner();
    }

    public function index() {
        // Get new drop products (20 products)
        $newDropProducts = $this->getNewDropProducts(20);
        
        // Get trending products (20 products)
        $trendingProducts = $this->getTrendingProducts(20);
        
        // Get settings
        $settings = $this->settingModel->getAllAsArray();

        $newDropBanners = $this->bannerModel->getForNewDropPage();
        foreach ($newDropBanners as &$b) {
            $b['computed_link'] = $this->bannerModel->getBannerLink($b);
        }
        unset($b);
        
        // Render view
        $this->view('drop', [
            'newDropProducts' => $newDropProducts,
            'trendingProducts' => $trendingProducts,
            'settings' => $settings,
            'newDropBanners' => $newDropBanners,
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
            
            // ========== CALCULATE DISCOUNT ==========
            $discount = $this->discountModel->getForProduct($product['id'], $product['category_id']);
            
            if ($discount) {
                $originalPrice = $product['product_price'];
                $discountAmount = 0;
                
                // Calculate based on discount type
                if ($discount['discount_type'] === 'flat') {
                    $discountAmount = $discount['discount_value'];
                } elseif ($discount['discount_type'] === 'percentage') {
                    $discountAmount = ($originalPrice * $discount['discount_value']) / 100;
                    
                    // Apply max discount cap if set
                    if (!empty($discount['max_discount_amount'])) {
                        $discountAmount = min($discountAmount, $discount['max_discount_amount']);
                    }
                }
                
                $product['discount_price'] = max(0, $originalPrice - $discountAmount);
                $product['discount_amount'] = $discountAmount;
                $product['discount_percentage'] = $originalPrice > 0 
                    ? round(($discountAmount / $originalPrice) * 100) 
                    : 0;
                $product['active_discount'] = $discount;
            } else {
                $product['discount_price'] = null;
                $product['discount_amount'] = 0;
                $product['discount_percentage'] = 0;
                $product['active_discount'] = null;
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
        
        // First calculate discounts for all products
        foreach ($allProducts as &$product) {
            $discount = $this->discountModel->getForProduct($product['id'], $product['category_id']);
            
            if ($discount) {
                $originalPrice = $product['product_price'];
                $discountAmount = 0;
                
                if ($discount['discount_type'] === 'flat') {
                    $discountAmount = $discount['discount_value'];
                } elseif ($discount['discount_type'] === 'percentage') {
                    $discountAmount = ($originalPrice * $discount['discount_value']) / 100;
                    
                    if (!empty($discount['max_discount_amount'])) {
                        $discountAmount = min($discountAmount, $discount['max_discount_amount']);
                    }
                }
                
                $product['discount_price'] = max(0, $originalPrice - $discountAmount);
                $product['discount_percentage'] = $originalPrice > 0 
                    ? round(($discountAmount / $originalPrice) * 100) 
                    : 0;
            } else {
                $product['discount_price'] = null;
                $product['discount_percentage'] = 0;
            }
        }
        
        // Sort by discount percentage
        usort($allProducts, function($a, $b) {
            return $b['discount_percentage'] - $a['discount_percentage'];
        });
        
        // Limit results
        $allProducts = array_slice($allProducts, 0, $limit);
        
        // Add product details (images and ratings)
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
            
            // Add ratings
            $product['average_rating'] = 4.5;
            $product['review_count'] = 0;
        }
        
        return $allProducts;
    }
}

*/


namespace Controllers;

use Models\Setting;
use Models\Product;
use Models\ProductImage;
use Models\Discount;
use Models\Banner;

class DropController extends Controller {
    
    private $settingModel;
    private $productModel;
    private $productImageModel;
    private $discountModel;
    private $bannerModel;

    public function __construct() {
        $this->settingModel = new Setting();
        $this->productModel = new Product();
        $this->productImageModel = new ProductImage();
        $this->discountModel = new Discount();
        $this->bannerModel = new Banner();
    }

    public function index() {
        // Get new drop products (20 products)
        $newDropProducts = $this->getNewDropProducts(20);
        
        // Get trending products (20 products)
        $trendingProducts = $this->getTrendingProducts(20);
        
        // Get settings
        $settings = $this->settingModel->getAllAsArray();

        $newDropBanners = $this->bannerModel->getForNewDropPage();
        foreach ($newDropBanners as &$b) {
            $b['computed_link'] = $this->bannerModel->getBannerLink($b);
        }
        unset($b);
        
        // Render view
        $this->view('drop', [
            'newDropProducts' => $newDropProducts,
            'trendingProducts' => $trendingProducts,
            'settings' => $settings,
            'newDropBanners' => $newDropBanners,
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
            
            // ========== CALCULATE DISCOUNT ==========
            // FIX: products no longer have a single category_id column —
            // categorization is many-to-many via product_categories. Pull
            // the product's linked category IDs and use the first one as
            // its "primary" category for the discount check. A product
            // with no categories linked passes null — no error, no match.
            $categoryIds       = $this->productModel->getCategoryIds((int) $product['id']);
            $primaryCategoryId = $categoryIds[0] ?? null;

            $discount = $this->discountModel->getForProduct($product['id'], $primaryCategoryId);
            
            if ($discount) {
                $originalPrice = $product['product_price'];
                $discountAmount = 0;
                
                // Calculate based on discount type
                if ($discount['discount_type'] === 'flat') {
                    $discountAmount = $discount['discount_value'];
                } elseif ($discount['discount_type'] === 'percentage') {
                    $discountAmount = ($originalPrice * $discount['discount_value']) / 100;
                    
                    // Apply max discount cap if set
                    if (!empty($discount['max_discount_amount'])) {
                        $discountAmount = min($discountAmount, $discount['max_discount_amount']);
                    }
                }
                
                $product['discount_price'] = max(0, $originalPrice - $discountAmount);
                $product['discount_amount'] = $discountAmount;
                $product['discount_percentage'] = $originalPrice > 0 
                    ? round(($discountAmount / $originalPrice) * 100) 
                    : 0;
                $product['active_discount'] = $discount;
            } else {
                $product['discount_price'] = null;
                $product['discount_amount'] = 0;
                $product['discount_percentage'] = 0;
                $product['active_discount'] = null;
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
        
        // First calculate discounts for all products
        foreach ($allProducts as &$product) {
            // FIX: same as getNewDropProducts() above — category_id doesn't
            // exist on products; derive the primary category via the
            // product_categories junction table instead.
            $categoryIds       = $this->productModel->getCategoryIds((int) $product['id']);
            $primaryCategoryId = $categoryIds[0] ?? null;

            $discount = $this->discountModel->getForProduct($product['id'], $primaryCategoryId);
            
            if ($discount) {
                $originalPrice = $product['product_price'];
                $discountAmount = 0;
                
                if ($discount['discount_type'] === 'flat') {
                    $discountAmount = $discount['discount_value'];
                } elseif ($discount['discount_type'] === 'percentage') {
                    $discountAmount = ($originalPrice * $discount['discount_value']) / 100;
                    
                    if (!empty($discount['max_discount_amount'])) {
                        $discountAmount = min($discountAmount, $discount['max_discount_amount']);
                    }
                }
                
                $product['discount_price'] = max(0, $originalPrice - $discountAmount);
                $product['discount_percentage'] = $originalPrice > 0 
                    ? round(($discountAmount / $originalPrice) * 100) 
                    : 0;
            } else {
                $product['discount_price'] = null;
                $product['discount_percentage'] = 0;
            }
        }
        
        // Sort by discount percentage
        usort($allProducts, function($a, $b) {
            return $b['discount_percentage'] - $a['discount_percentage'];
        });
        
        // Limit results
        $allProducts = array_slice($allProducts, 0, $limit);
        
        // Add product details (images and ratings)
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
            
            // Add ratings
            $product['average_rating'] = 4.5;
            $product['review_count'] = 0;
        }
        
        return $allProducts;
    }
}





?>
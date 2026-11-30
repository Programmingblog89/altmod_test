<?php
// Controllers/HomeController.php
namespace Controllers;

use Models\Product;
use Models\ProductImage;
use Models\Setting;
use Models\Category;
use Models\Banner;
use Models\Discount;
use Models\Review;
use Models\Designer;

class HomeController extends Controller {
    private $productModel;
    private $productImageModel;
    private $settingModel;
    private $categoryModel;
    private $bannerModel;
    private $discountModel;
    private $reviewModel;
    private $designerModel;
    
    public function __construct() {
        $this->productModel = new Product();
        $this->productImageModel = new ProductImage();
        $this->settingModel = new Setting();
        $this->categoryModel = new Category();
        $this->bannerModel = new Banner();
        $this->discountModel = new Discount();
        $this->reviewModel = new Review();
        $this->designerModel = new Designer(); 
    }
    
    public function index() {
        // Get active banners for slider
        $banners = $this->bannerModel->getActiveForHomepage();
        
        // Get new arrivals (latest 12 products with discounts)
        $newArrivals = $this->getNewArrivals(12);
        
        // Get featured or random products for "We Recommend" section
        $recommendedProducts = $this->getRecommendedProducts(8);
        
        $settings = $this->settingModel->getAllAsArray();
        $topCategories = $this->categoryModel->getTopCategories();

        $designers = $this->designerModel->getApproved(8);
        
        $this->view('home', [
            'banners' => $banners,
            'bannerModel' => $this->bannerModel,
            'newArrivals' => $newArrivals,
            'recommendedProducts' => $recommendedProducts,
            'settings' => $settings,
            'topCategories' => $topCategories,
            'designers' => $designers
        ]);
    }
    
    /**
     * Get new arrivals with full discount information
     */
    private function getNewArrivals($limit = 12) {
        // Get latest active products ordered by added_date DESC
        $products = $this->productModel->getActive();
        
        // Sort by added_date descending (newest first)
        usort($products, function($a, $b) {
            return strtotime($b['added_date']) - strtotime($a['added_date']);
        });
        
        // Limit the results
        $products = array_slice($products, 0, $limit);
        
        // Apply discounts and get all product details
        $products = $this->applyDiscountsToProducts($products);
        
        return $products;
    }
    
    /**
     * Get recommended products with discounts
     */
    private function getRecommendedProducts($limit = 8) {
        // Get active products
        $products = $this->productModel->getActive();
        
        // Limit the results
        $products = array_slice($products, 0, $limit);
        
        // Apply discounts and get all product details
        $products = $this->applyDiscountsToProducts($products);
        
        return $products;
    }
    
    /**
     * Apply discounts to products (same logic as ProductController)
     */
    private function applyDiscountsToProducts($products) {
        foreach ($products as &$product) {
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
            
            // Get applicable discount
            $discount = $this->discountModel->getForProduct(
                $product['id'], 
                $product['category_id']
            );
            
            if ($discount) {
                $originalPrice = floatval($product['product_price']);
                $discountAmount = 0;
                
                // Calculate discount based on type
                switch ($discount['discount_type']) {
                    case 'flat':
                        $discountAmount = floatval($discount['discount_value']);
                        break;
                        
                    case 'percentage':
                        $discountAmount = ($originalPrice * floatval($discount['discount_value'])) / 100;
                        
                        // Apply max discount cap if set
                        if (!empty($discount['max_discount_amount'])) {
                            $discountAmount = min($discountAmount, floatval($discount['max_discount_amount']));
                        }
                        break;
                        
                    case 'bxgy':
                        // Buy X Get Y - show as percentage discount for listing
                        if (!empty($discount['buy_quantity']) && !empty($discount['get_quantity'])) {
                            $totalItems = intval($discount['buy_quantity']) + intval($discount['get_quantity']);
                            $freeItems = intval($discount['get_quantity']);
                            $effectiveDiscount = ($freeItems / $totalItems) * 100;
                            $discountAmount = ($originalPrice * $effectiveDiscount) / 100;
                        }
                        break;
                        
                    case 'bulk':
                    case 'seasonal':
                    case 'category':
                    case 'product':
                        $discountAmount = ($originalPrice * floatval($discount['discount_value'])) / 100;
                        break;
                }
                
                $product['discount_price'] = max(0, $originalPrice - $discountAmount);
                $product['discount_amount'] = $discountAmount;
                $product['discount_percentage'] = $originalPrice > 0 
                    ? round(($discountAmount / $originalPrice) * 100) 
                    : 0;
                $product['active_discount'] = $discount;
                $product['discount_name'] = $discount['discount_name'];
            } else {
                $product['discount_price'] = null;
                $product['discount_amount'] = 0;
                $product['discount_percentage'] = 0;
                $product['active_discount'] = null;
                $product['discount_name'] = null;
            }
            
            // Get ratings from reviews
            $ratingData = $this->reviewModel->getAverageRating($product['id']);
            $product['average_rating'] = $ratingData['avg_rating'] ?? 4.5;
            $product['review_count'] = $ratingData['total_reviews'] ?? 0;
        }
        
        return $products;
    }

    public function ourStory() {
        $settings = $this->settingModel->getAllAsArray();
        $this->view('our-story', [
            'settings' => $settings,
        ]);
    }
}
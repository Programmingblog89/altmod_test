<?php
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
        
        // Get featured products (5-6 products with designer info)
        $featuredProducts = $this->getFeaturedProducts(6);
        
        // Get recommended products for "We Recommend" section
        $recommendedProducts = $this->getRecommendedProducts(8);
        
        $settings = $this->settingModel->getAllAsArray();
        $topCategories = $this->categoryModel->getTopCategories();
        $designers = $this->designerModel->getApproved(8);
        
        $this->view('home', [
            'banners' => $banners,
            'bannerModel' => $this->bannerModel,
            'newArrivals' => $newArrivals,
            'featuredProducts' => $featuredProducts,
            'recommendedProducts' => $recommendedProducts,
            'settings' => $settings,
            'topCategories' => $topCategories,
            'designers' => $designers
        ]);
    }
    
    /**
     * Get featured products with designer info
     */
    private function getFeaturedProducts($limit = 6) {
        // Get featured products from model
        $products = $this->productModel->getFeatured($limit);
        
        // Apply discounts and get all product details
        $products = $this->applyDiscountsToProducts($products);
        
        return $products;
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
                        // Fixed amount off
                        $discountAmount = floatval($discount['discount_value']);
                        break;

                    case 'percentage':
                    case 'coupon':
                        // Percentage off (coupon is always percentage based)
                        $discountAmount = ($originalPrice * floatval($discount['discount_value'])) / 100;
                        break;

                    case 'product':
                        // Product-specific percentage discount
                        $discountAmount = ($originalPrice * floatval($discount['discount_value'])) / 100;
                        break;

                    case 'cart_percentage':
                    case 'bulk_percentage':
                        // Cart/bulk percentage reward — show on product card
                        $discountAmount = ($originalPrice * floatval($discount['discount_value'])) / 100;
                        break;

                    case 'shipping':
                    case 'cart_shipping':
                    case 'bulk_shipping':
                        // Free shipping discounts — no price reduction to show on card
                        $discountAmount = 0;
                        break;

                    default:
                        $discountAmount = 0;
                        break;
                }
                
               if ($discountAmount > 0) {
                    $product['discount_price'] = max(0, $originalPrice - $discountAmount);
                    $product['discount_amount'] = $discountAmount;
                    $product['discount_percentage'] = round(($discountAmount / $originalPrice) * 100);
                    $product['active_discount'] = $discount;
                    $product['discount_name'] = $discount['discount_name'];
                } else {
                    // Shipping-only or zero-value discounts — still show the badge name but no price change
                    $product['discount_price']      = null;
                    $product['discount_amount']     = 0;
                    $product['discount_percentage'] = 0;
                    $product['active_discount']     = $discount;
                    $product['discount_name']       = in_array($discount['discount_type'], ['shipping', 'cart_shipping', 'bulk_shipping'])
                                                        ? 'Free Shipping' 
                                                        : null;
                }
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
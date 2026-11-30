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
        $banners = $this->bannerModel->getActiveForHomepage();
        $newArrivals = $this->getNewArrivals(12);
        $featuredProducts = $this->getFeaturedProducts(6);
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
    
    private function getFeaturedProducts($limit = 6) {
        $products = $this->productModel->getFeatured($limit);
        return $this->applyDiscountsToProducts($products);
    }
    
    private function getNewArrivals($limit = 12) {
        $products = $this->productModel->getActive();
        usort($products, fn($a, $b) => strtotime($b['added_date']) - strtotime($a['added_date']));
        $products = array_slice($products, 0, $limit);
        return $this->applyDiscountsToProducts($products);
    }
    
    private function getRecommendedProducts($limit = 8) {
        $products = $this->productModel->getActive();
        $products = array_slice($products, 0, $limit);
        return $this->applyDiscountsToProducts($products);
    }

    /**
     * Shared discount+image+rating loader.
     * Handles all current discount_type values:
     *   flat, percentage, product,
     *   cart_shipping, cart_percentage,
     *   shipping
     * Coupon (is_auto_apply=0) never reaches here.
     */
    private function applyDiscountsToProducts($products) {
        foreach ($products as &$product) {

            // ── Primary image ─────────────────────────────────────────────────
            $images = $this->productImageModel->getByProduct($product['id']);
            $product['primary_image'] = null;
            if (!empty($images)) {
                foreach ($images as $img) {
                    if ($img['is_primary']) { $product['primary_image'] = $img['image_path']; break; }
                }
                if (!$product['primary_image']) {
                    $product['primary_image'] = $images[0]['image_path'];
                }
            }

            // ── Discount ──────────────────────────────────────────────────────
            $discount = $this->discountModel->getForProduct(
                $product['id'],
                $product['category_id']
            );

            $product = $this->calculateDiscount($product, $discount);

            // ── Ratings ───────────────────────────────────────────────────────
            $ratingData = $this->reviewModel->getAverageRating($product['id']);
            $product['average_rating'] = $ratingData['avg_rating'] ?? 4.5;
            $product['review_count'] = $ratingData['total_reviews'] ?? 0;
        }
        return $products;
    }

    /**
     * Calculate discount amount from a discount row and set product fields.
     * Shared logic — same in HomeController and ProductController.
     */
    private function calculateDiscount($product, $discount) {
        if (!$discount) {
            $product['discount_price'] = null;
            $product['discount_amount'] = 0;
            $product['discount_percentage'] = 0;
            $product['active_discount'] = null;
            $product['discount_name'] = null;
            return $product;
        }

        $originalPrice  = floatval($product['product_price']);
        $discountAmount = 0;
        $type = $discount['discount_type'];

        switch ($type) {
            case 'flat':
                // Fixed rupee amount
                $discountAmount = floatval($discount['discount_value']);
                break;

            case 'percentage':
                // Straight percentage off
                $discountAmount = ($originalPrice * floatval($discount['discount_value'])) / 100;
                break;

            case 'product':
                // Product-specific percentage
                $discountAmount = ($originalPrice * floatval($discount['discount_value'])) / 100;
                break;

            case 'cart_percentage':
                // Cart-threshold percentage — show as a saving teaser on card
                $discountAmount = ($originalPrice * floatval($discount['discount_value'])) / 100;
                break;

            case 'shipping':
            case 'cart_shipping':
                // Free shipping — no price reduction on card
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
            // Free-shipping badge — no price change
            $product['discount_price'] = null;
            $product['discount_amount'] = 0;
            $product['discount_percentage'] = 0;
            $product['active_discount'] = $discount;
            $product['discount_name'] = in_array($type, ['shipping', 'cart_shipping'])
                                                ? 'Free Shipping'
                                                : null;
        }

        return $product;
    }

    public function ourStory() {
        $settings = $this->settingModel->getAllAsArray();
        $this->view('our-story', ['settings' => $settings]);
    }
}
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
use Models\CustomizationBanner;

class HomeController extends Controller {
    private $productModel;
    private $productImageModel;
    private $settingModel;
    private $categoryModel;
    private $bannerModel;
    private $discountModel;
    private $reviewModel;
    private $designerModel;
    private $customizationBannerModel;

    public function __construct() {
        $this->productModel             = new Product();
        $this->productImageModel        = new ProductImage();
        $this->settingModel             = new Setting();
        $this->categoryModel            = new Category();
        $this->bannerModel              = new Banner();
        $this->discountModel            = new Discount();
        $this->reviewModel              = new Review();
        $this->designerModel            = new Designer();
        $this->customizationBannerModel = new CustomizationBanner();
    }

    public function index() {
        $banners             = $this->bannerModel->getActiveForHomepage();
        $newArrivals         = $this->getNewArrivals(12);
        $featuredProducts    = $this->getFeaturedProducts(6);
        $recommendedProducts = $this->getRecommendedProducts(8);
        $settings            = $this->settingModel->getAllAsArray();
        $topCategories       = $this->categoryModel->getTopCategories();
        $designers           = $this->designerModel->getApproved(8);

        // Get single active customization banner (first by display_order)
        $customizationBanner = $this->customizationBannerModel->getFirstActive();

        $this->view('home', [
            'banners'             => $banners,
            'bannerModel'         => $this->bannerModel,
            'newArrivals'         => $newArrivals,
            'featuredProducts'    => $featuredProducts,
            'recommendedProducts' => $recommendedProducts,
            'settings'            => $settings,
            'topCategories'       => $topCategories,
            'designers'           => $designers,
            'customizationBanner' => $customizationBanner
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

    private function applyDiscountsToProducts($products) {
        foreach ($products as &$product) {

            // ── Primary image ─────────────────────────────────────────────────
            $images                  = $this->productImageModel->getByProduct($product['id']);
            $product['primary_image'] = null;
            if (!empty($images)) {
                foreach ($images as $img) {
                    if ($img['is_primary']) {
                        $product['primary_image'] = $img['image_path'];
                        break;
                    }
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
            $ratingData                = $this->reviewModel->getAverageRating($product['id']);
            $product['average_rating'] = $ratingData['avg_rating'] ?? 4.5;
            $product['review_count']   = $ratingData['total_reviews'] ?? 0;
        }
        return $products;
    }

    private function calculateDiscount($product, $discount) {
        if (!$discount) {
            $product['discount_price']      = null;
            $product['discount_amount']     = 0;
            $product['discount_percentage'] = 0;
            $product['active_discount']     = null;
            $product['discount_name']       = null;
            return $product;
        }

        $originalPrice  = floatval($product['product_price']);
        $discountAmount = 0;
        $type           = $discount['discount_type'];

        switch ($type) {
            case 'flat':
                $discountAmount = floatval($discount['discount_value']);
                break;
            case 'percentage':
                $discountAmount = ($originalPrice * floatval($discount['discount_value'])) / 100;
                break;
            case 'product':
                $discountAmount = ($originalPrice * floatval($discount['discount_value'])) / 100;
                break;
            case 'cart_percentage':
                $discountAmount = ($originalPrice * floatval($discount['discount_value'])) / 100;
                break;
            case 'shipping':
            case 'cart_shipping':
                $discountAmount = 0;
                break;
            default:
                $discountAmount = 0;
                break;
        }

        if ($discountAmount > 0) {
            $product['discount_price']      = max(0, $originalPrice - $discountAmount);
            $product['discount_amount']     = $discountAmount;
            $product['discount_percentage'] = round(($discountAmount / $originalPrice) * 100);
            $product['active_discount']     = $discount;
            $product['discount_name']       = $discount['discount_name'];
        } else {
            $product['discount_price']      = null;
            $product['discount_amount']     = 0;
            $product['discount_percentage'] = 0;
            $product['active_discount']     = $discount;
            $product['discount_name']       = in_array($type, ['shipping', 'cart_shipping'])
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
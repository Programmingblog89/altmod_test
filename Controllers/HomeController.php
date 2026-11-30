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
use Models\GarmentCategory;
use Models\Brand;
use Models\IsiraBanner;
use Models\IsiraCategory;
use Models\IsiraProduct;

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
    private $garmentCategoryModel;
    private $brandModel;
    private $isiraBannerModel;

    public function __construct() {
        $this->productModel = new Product();
        $this->productImageModel = new ProductImage();
        $this->settingModel = new Setting();
        $this->categoryModel = new Category();
        $this->bannerModel = new Banner();
        $this->discountModel = new Discount();
        $this->reviewModel = new Review();
        $this->designerModel = new Designer();
        $this->customizationBannerModel = new CustomizationBanner();
        $this->garmentCategoryModel = new GarmentCategory();
        $this->brandModel = new Brand();
        $this->isiraBannerModel = new IsiraBanner();
    }

    public function index() {
        $banners             = $this->bannerModel->getActiveForHomepage();
        $newArrivals         = $this->getNewArrivals(12);
        $featuredProducts    = $this->getFeaturedProducts(6);
        $recommendedProducts = $this->getRecommendedProducts(8);
        $settings            = $this->settingModel->getAllAsArray();
        $topCategories       = $this->categoryModel->getTopCategories();
        $designers           = $this->designerModel->getApproved(8);
        $customizationBanner = $this->customizationBannerModel->getFirstActive();
        $themeGarment        = $this->garmentCategoryModel->getFirstActiveWithSubcategories();
        $designerBrands = $this->brandModel->getApprovedDesignerBrandsForHomepage(24);
        $isiraBanners = $this->isiraBannerModel->getActive();

        // NEW — category product display sections
        $categoryProductSections = $this->getCategoryProductSections();

        $this->view('home', [
            'banners'                  => $banners,
            'bannerModel'              => $this->bannerModel,
            'newArrivals'              => $newArrivals,
            'featuredProducts'         => $featuredProducts,
            'recommendedProducts'      => $recommendedProducts,
            'settings'                 => $settings,
            'topCategories'            => $topCategories,
            'designers'                => $designers,
            'customizationBanner'      => $customizationBanner,
            'themeGarment'             => $themeGarment,
            'categoryProductSections'  => $categoryProductSections,
            'designerBrands' => $designerBrands,
            'isiraBanners' => $isiraBanners,
        ]);
    }



    // === ISIRA / BANNER ADD === entire method
    public function accessories() {
        $categoryModel = new IsiraCategory();
        $productModel  = new IsiraProduct();

        $banners    = $this->isiraBannerModel->getForAccessories();
        $categories = method_exists($categoryModel, 'getActive')
            ? $categoryModel->getActive()
            : $categoryModel->getAll();

        $categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;

        if (method_exists($productModel, 'getActiveForListing')) {
            $products = $productModel->getActiveForListing($categoryId ?: null, 48);
        } else {
            $products = [];
        }

        foreach ($products as &$p) {
            $imgs = method_exists($productModel, 'getImages')
                ? $productModel->getImages((int)$p['id'])
                : [];
            $p['primary_image'] = null;
            foreach ($imgs as $img) {
                if (!empty($img['is_primary'])) {
                    $p['primary_image'] = $img['image_path'];
                    break;
                }
            }
            if (!$p['primary_image'] && !empty($imgs[0])) {
                $p['primary_image'] = $imgs[0]['image_path'];
            }
        }
        unset($p);

        $this->view('accessories', [
            'banners'    => $banners,
            'categories' => $categories,
            'products'   => $products,
            'categoryId' => $categoryId,
            'settings'   => $this->settingModel->getAllAsArray(),
        ]);
    }




    private function getCategoryProductSections() {
        $categories = $this->categoryModel->getHomeDisplayCategories();
        $sections   = [];

        foreach ($categories as $category) {
            // FIX: getByCategory() previously queried the nonexistent
            // p.category_id column and threw a fatal error. It now joins
            // through the product_categories junction table and supports
            // the $limit argument being passed here.
            $products = $this->productModel->getByCategory((int)$category['id'], 12);

            if (empty($products)) continue;

            $products = $this->applyDiscountsToProducts($products);

            $sections[] = [
                'category' => $category,
                'products' => $products,
            ];
        }

        return $sections;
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

            $images                   = $this->productImageModel->getByProduct($product['id']);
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

            // FIX: products no longer have a single category_id column —
            // categorization is many-to-many via product_categories. Pull
            // the product's linked category IDs and use the first one (its
            // "primary" category) for the category-level discount check.
            // A product with no categories linked passes null, which just
            // means no category-wide discount will match — it won't error.
            $categoryIds       = $this->productModel->getCategoryIds((int) $product['id']);
            $primaryCategoryId = $categoryIds[0] ?? null;

            $discount = $this->discountModel->getForProduct(
                $product['id'],
                $primaryCategoryId
            );
            $product = $this->calculateDiscount($product, $discount);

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

    public function privacyPolicy() {
        $settings = $this->settingModel->getAllAsArray();
        $this->view('privacy-policy', ['settings' => $settings]);
    }

    public function termsConditions() {
        $settings = $this->settingModel->getAllAsArray();
        $this->view('terms-conditions', ['settings' => $settings]);
    }

    public function shippingPolicy() {
        $settings = $this->settingModel->getAllAsArray();
        $this->view('shipping-policy', ['settings' => $settings]);
    }

    public function returnPolicy() {
        $settings = $this->settingModel->getAllAsArray();
        $this->view('return-policy', ['settings' => $settings]);
    }

    public function customOrderPolicy() {
        $settings = $this->settingModel->getAllAsArray();
        $this->view('custom-order-policy', ['settings' => $settings]);
    }

    public function aboutUs() {
        $settings = $this->settingModel->getAllAsArray();
        $this->view('about-us', ['settings' => $settings]);
    }

}
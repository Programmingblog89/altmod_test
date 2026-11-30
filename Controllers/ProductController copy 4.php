<?php
namespace Controllers;

use Models\Product;
use Models\ProductImage;
use Models\ProductSize;
use Models\ProductSizeChart;
use Models\SizeChart;
use Models\Category;
use Models\Brand;
use Models\Setting;
use Models\Review;
use Models\Discount;
use Models\GarmentSubcategory;

class ProductController extends Controller {
    private $productModel;
    private $productImageModel;
    private $productSizeModel;
    private $productSizeChartModel;
    private $sizeChartModel;
    private $categoryModel;
    private $brandModel;
    private $settingModel;
    private $reviewModel;
    private $discountModel;
    private $garmentSubcategoryModel;

    public function __construct() {
        $this->productModel            = new Product();
        $this->productImageModel       = new ProductImage();
        $this->productSizeModel        = new ProductSize();
        $this->productSizeChartModel   = new ProductSizeChart();
        $this->sizeChartModel          = new SizeChart();
        $this->categoryModel           = new Category();
        $this->brandModel              = new Brand();
        $this->settingModel            = new Setting();
        $this->reviewModel             = new Review();
        $this->discountModel           = new Discount();
        $this->garmentSubcategoryModel = new GarmentSubcategory();
    }

    public function index() {
        $categories      = $_GET['categories'] ?? [];
        $brands          = $_GET['brands'] ?? [];
        $priceRanges     = $_GET['price'] ?? [];
        $discountFilters = $_GET['discount'] ?? [];
        $ratings         = $_GET['rating'] ?? [];
        $sortBy          = $_GET['sort'] ?? 'relevance';
        $search          = $_GET['search'] ?? '';
        $garmentSubId    = isset($_GET['garment_sub']) ? (int)$_GET['garment_sub'] : 0;

        $products = $this->productModel->getActive();
        $products = $this->applyDiscountsToProducts($products);

        // ── Garment subcategory filter ───────────────────────────────────────
        $activeGarmentSub = null;
        if ($garmentSubId > 0) {
            $activeGarmentSub = $this->garmentSubcategoryModel->find($garmentSubId);
            if ($activeGarmentSub) {
                $attachedIds = $this->garmentSubcategoryModel->getAttachedProductIds($garmentSubId);
                $products    = array_filter($products, fn($p) => in_array($p['id'], $attachedIds));
                $products    = array_values($products);
            }
        }

        if (!empty($search))          $products = $this->filterBySearch($products, $search);
        if (!empty($categories))      $products = $this->filterByCategories($products, $categories);
        if (!empty($brands))          $products = $this->filterByBrands($products, $brands);
        if (!empty($priceRanges))     $products = $this->filterByPriceRanges($products, $priceRanges);
        if (!empty($discountFilters)) $products = $this->filterByDiscounts($products, $discountFilters);
        if (!empty($ratings))         $products = $this->filterByRatings($products, $ratings);

        $products      = $this->sortProducts($products, $sortBy);
        $allCategories = $this->categoryModel->getActive();
        $allBrands     = $this->brandModel->getActive();
        $settings      = $this->settingModel->getAllAsArray();

        $this->view('product', [
            'products'            => $products,
            'allCategories'       => $allCategories,
            'allBrands'           => $allBrands,
            'productCount'        => count($products),
            'selectedCategories'  => $categories,
            'selectedBrands'      => $brands,
            'selectedPriceRanges' => $priceRanges,
            'selectedDiscounts'   => $discountFilters,
            'selectedRatings'     => $ratings,
            'currentSort'         => $sortBy,
            'settings'            => $settings,
            'searchQuery'         => $search,
            'garmentSubId'        => $garmentSubId,
            'activeGarmentSub'    => $activeGarmentSub
        ]);
    }

    private function applyDiscountsToProducts($products) {
        foreach ($products as &$product) {

            $images                   = $this->productImageModel->getByProduct($product['id']);
            $product['primary_image'] = null;
            if (!empty($images)) {
                foreach ($images as $img) {
                    if ($img['is_primary']) { $product['primary_image'] = $img['image_path']; break; }
                }
                if (!$product['primary_image']) {
                    $product['primary_image'] = $images[0]['image_path'];
                }
            }

            $discount = $this->discountModel->getForProduct(
                $product['id'],
                $product['category_id']
            );
            $product = $this->calculateDiscount($product, $discount);

            $ratingData                = $this->reviewModel->getAverageRating($product['id']);
            $product['average_rating'] = $ratingData['avg_rating']    ?? 4.5;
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

    private function filterBySearch($products, $search) {
        return array_filter($products, function ($p) use ($search) {
            return stripos($p['product_name'], $search) !== false
                || stripos($p['product_description'] ?? '', $search) !== false
                || stripos($p['category_name'] ?? '', $search) !== false
                || stripos($p['brand_name'] ?? '', $search) !== false;
        });
    }

    private function filterByCategories($products, $categories) {
        return array_filter($products, fn($p) => in_array($p['category_id'], $categories));
    }

    private function filterByBrands($products, $brands) {
        return array_filter($products, fn($p) => in_array($p['brand_id'], $brands));
    }

    private function filterByPriceRanges($products, $priceRanges) {
        return array_filter($products, function ($p) use ($priceRanges) {
            $price = !empty($p['discount_price']) ? floatval($p['discount_price']) : floatval($p['product_price']);
            foreach ($priceRanges as $range) {
                if ($range === 'under-1000'  && $price < 1000)                     return true;
                if ($range === '1000-2000'   && $price >= 1000 && $price <= 2000)  return true;
                if ($range === '2000-3000'   && $price >= 2000 && $price <= 3000)  return true;
                if ($range === '3000-5000'   && $price >= 3000 && $price <= 5000)  return true;
                if ($range === 'above-5000'  && $price > 5000)                     return true;
            }
            return false;
        });
    }

    private function filterByDiscounts($products, $discountFilters) {
        return array_filter($products, function ($p) use ($discountFilters) {
            if (empty($p['discount_price'])) return false;
            $pct = floatval($p['discount_percentage']);
            foreach ($discountFilters as $min) {
                if ($pct >= floatval($min)) return true;
            }
            return false;
        });
    }

    private function filterByRatings($products, $ratings) {
        return array_filter($products, function ($p) use ($ratings) {
            $r = floatval($p['average_rating']);
            foreach ($ratings as $min) {
                if ($r >= floatval($min)) return true;
            }
            return false;
        });
    }

    private function sortProducts($products, $sortBy) {
        switch ($sortBy) {
            case 'price-low':
                usort($products, function ($a, $b) {
                    $pa = !empty($a['discount_price']) ? $a['discount_price'] : $a['product_price'];
                    $pb = !empty($b['discount_price']) ? $b['discount_price'] : $b['product_price'];
                    return $pa - $pb;
                });
                break;
            case 'price-high':
                usort($products, function ($a, $b) {
                    $pa = !empty($a['discount_price']) ? $a['discount_price'] : $a['product_price'];
                    $pb = !empty($b['discount_price']) ? $b['discount_price'] : $b['product_price'];
                    return $pb - $pa;
                });
                break;
            case 'discount':
                usort($products, fn($a, $b) => $b['discount_percentage'] - $a['discount_percentage']);
                break;
            case 'newest':
                usort($products, fn($a, $b) => strtotime($b['added_date']) - strtotime($a['added_date']));
                break;
            case 'rating':
                usort($products, function ($a, $b) {
                    if ($b['average_rating'] == $a['average_rating'])
                        return $b['review_count'] - $a['review_count'];
                    return $b['average_rating'] - $a['average_rating'];
                });
                break;
            case 'popular':
                usort($products, fn($a, $b) => $b['review_count'] - $a['review_count']);
                break;
        }
        return array_values($products);
    }

    public function show($slug) {
        $product  = $this->productModel->findBySlug($slug);
        $settings = $this->settingModel->getAllAsArray();

        if (!$product || !$product['is_active']) {
            $_SESSION['error'] = 'Product not found';
            $this->redirect('/');
        }

        $products = $this->applyDiscountsToProducts([$product]);
        $product  = $products[0];

        $product['images']      = $this->productImageModel->getByProduct($product['id']);
        $product['sizes']       = $this->productSizeModel->getByProduct($product['id']);
        $product['size_charts'] = [];

        foreach ($this->productSizeChartModel->getByProduct($product['id']) as $chartData) {
            $chart = $this->sizeChartModel->getWithMeasurements($chartData['id']);
            if ($chart) $product['size_charts'][] = $chart;
        }

        $relatedProducts = $this->getRelatedProducts($product['category_id'], $product['id'], 8);

        $productCustomizationModel = new \Models\ProductCustomization();
        $customizations            = $productCustomizationModel->getProductCustomizations($product['id']);

        $database = \Database::getInstance();
        $db       = $database->getConnection();
        foreach ($customizations as &$category) {
            foreach ($category['options'] as &$option) {
                $sql  = "SELECT * FROM product_customization_images 
                         WHERE product_id = ? AND option_id = ? 
                         ORDER BY layer_position, part_position";
                $stmt = $db->prepare($sql);
                $stmt->execute([$product['id'], $option['id']]);
                $option['layer_images'] = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            }
        }

        $reviews            = $this->reviewModel->getByProduct($product['id']);
        $ratingData         = $this->reviewModel->getAverageRating($product['id']);
        $ratingDistribution = $this->reviewModel->getRatingDistribution($product['id']);

        $hasUserReviewed = false;
        if (isset($_SESSION['user_id'])) {
            $hasUserReviewed = $this->reviewModel->hasUserReviewed($product['id'], $_SESSION['user_id']);
        }

        $this->view('product-details', [
            'product'            => $product,
            'customizations'     => $customizations,
            'relatedProducts'    => $relatedProducts,
            'settings'           => $settings,
            'reviews'            => $reviews,
            'averageRating'      => round($ratingData['avg_rating'] ?? 0, 1),
            'totalReviews'       => $ratingData['total_reviews'] ?? 0,
            'ratingDistribution' => $ratingDistribution,
            'hasUserReviewed'    => $hasUserReviewed,
            'reviewProductId'    => $product['id']
        ]);
    }

    private function getRelatedProducts($categoryId, $excludeId, $limit = 8) {
        $currentProduct = $this->productModel->find($excludeId);
        if (!$currentProduct) return [];

        $allProducts    = $this->productModel->getActive();
        $scoredProducts = [];

        foreach ($allProducts as $product) {
            if ($product['id'] == $excludeId) continue;
            $score = 0;
            if ($product['category_id'] == $categoryId) $score += 10;
            if (!empty($product['subcategory_id']) && !empty($currentProduct['subcategory_id'])
                && $product['subcategory_id'] == $currentProduct['subcategory_id']) $score += 5;
            if (!empty($product['brand_id']) && !empty($currentProduct['brand_id'])
                && $product['brand_id'] == $currentProduct['brand_id']) $score += 3;
            if ($score > 0) {
                $product['relevance_score'] = $score;
                $scoredProducts[]           = $product;
            }
        }

        usort($scoredProducts, function ($a, $b) {
            if ($b['relevance_score'] == $a['relevance_score'])
                return strtotime($b['added_date']) - strtotime($a['added_date']);
            return $b['relevance_score'] - $a['relevance_score'];
        });

        return $this->applyDiscountsToProducts(array_slice($scoredProducts, 0, $limit));
    }
}
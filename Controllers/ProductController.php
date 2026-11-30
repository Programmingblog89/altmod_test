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
use Models\Banner;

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
    private $bannerModel;

    public function __construct() {
        $this->productModel            = new Product();
        $this->productImageModel       = new ProductImage();
        $this->productSizeModel        = new ProductSize();
        $this->productSizeChartModel   = new ProductSizeChart();
        $this->sizeChartModel          = new SizeChart();
        $this->categoryModel           = new Category();
        $this->brandModel               = new Brand();
        $this->settingModel            = new Setting();
        $this->reviewModel              = new Review();
        $this->discountModel           = new Discount();
        $this->garmentSubcategoryModel = new GarmentSubcategory();
        $this->bannerModel              = new Banner();
    }

    public function index() {
        $categories         = $_GET['categories'] ?? [];
        $brands             = $_GET['brands'] ?? [];
        $priceRanges        = $_GET['price'] ?? [];
        $discountFilters    = $_GET['discount'] ?? [];
        $ratings            = $_GET['rating'] ?? [];
        $sortBy             = $_GET['sort'] ?? 'relevance';
        $search             = $_GET['search'] ?? '';
        $garmentSubId       = isset($_GET['garment_sub']) ? (int)$_GET['garment_sub'] : 0;
        $selectedSubcats    = $_GET['subcategories'] ?? [];   // ← NEW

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
        if (!empty($selectedSubcats)) $products = $this->filterBySubcategories($products, $selectedSubcats); // ← NEW
        if (!empty($brands))          $products = $this->filterByBrands($products, $brands);
        if (!empty($priceRanges))     $products = $this->filterByPriceRanges($products, $priceRanges);
        if (!empty($discountFilters)) $products = $this->filterByDiscounts($products, $discountFilters);
        if (!empty($ratings))         $products = $this->filterByRatings($products, $ratings);

        $products      = $this->sortProducts($products, $sortBy);
        $allCategories = $this->categoryModel->getActive();
        $allBrands     = $this->brandModel->getActive();
        $settings      = $this->settingModel->getAllAsArray();

        // ── Subcategories: load for selected categories (or all if none selected)
        $catsForSubs    = !empty($categories) ? $categories : array_column($allCategories, 'id');
        $allSubcategories = $this->productModel->getSubcategoriesByCategories($catsForSubs);

        // ── Banners for product page (show_on_product_page = 1) ─────────────
        $productPageBanners = $this->bannerModel->getForProductPage();
        foreach ($productPageBanners as &$pb) {
            $pb['computed_link'] = $this->bannerModel->getBannerLink($pb);
        }
        unset($pb);

        $this->view('product', [
            'products'            => $products,
            'allCategories'       => $allCategories,
            'allBrands'           => $allBrands,
            'allSubcategories'    => $allSubcategories,
            'productCount'        => count($products),
            'selectedCategories'  => $categories,
            'selectedSubcats'     => $selectedSubcats,
            'selectedBrands'      => $brands,
            'selectedPriceRanges' => $priceRanges,
            'selectedDiscounts'   => $discountFilters,
            'selectedRatings'     => $ratings,
            'currentSort'         => $sortBy,
            'settings'            => $settings,
            'searchQuery'         => $search,
            'garmentSubId'        => $garmentSubId,
            'activeGarmentSub'    => $activeGarmentSub,
            'productPageBanners'  => $productPageBanners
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

            // FIX: products no longer have single category_id/subcategory_id
            // columns — categorization is many-to-many via product_categories
            // and product_subcategories. Attach the full ID lists here so
            // filterByCategories()/filterBySubcategories()/getRelatedProducts()
            // below can use them instead of a nonexistent scalar column.
            // The first category ID (if any) is used as the "primary" one
            // for the category-level discount check.
            $product['category_ids']    = $this->productModel->getCategoryIds((int) $product['id']);
            $product['subcategory_ids'] = $this->productModel->getSubcategoryIds((int) $product['id']);
            $primaryCategoryId          = $product['category_ids'][0] ?? null;

            $discount = $this->discountModel->getForProduct(
                $product['id'],
                $primaryCategoryId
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
            // FIX: Product::getActive() returns 'category_names' (plural,
            // pipe-delimited) — 'category_name' (singular) never existed
            // here, so this half of the search silently never matched.
            return stripos($p['product_name'], $search) !== false
                || stripos($p['product_description'] ?? '', $search) !== false
                || stripos($p['category_names'] ?? '', $search) !== false
                || stripos($p['brand_name'] ?? '', $search) !== false;
        });
    }

    /**
     * FIX: filters against the per-product category_ids array (attached in
     * applyDiscountsToProducts()) instead of a nonexistent category_id column,
     * since a product can belong to multiple categories now.
     */
    private function filterByCategories($products, $categories) {
        $categories = array_map('intval', $categories);
        return array_filter($products, function ($p) use ($categories) {
            return !empty(array_intersect($p['category_ids'] ?? [], $categories));
        });
    }

    /**
     * FIX: same as above, for subcategories.
     */
    private function filterBySubcategories($products, $subcategories) {
        $subcategories = array_map('intval', $subcategories);
        return array_filter($products, function ($p) use ($subcategories) {
            return !empty(array_intersect($p['subcategory_ids'] ?? [], $subcategories));
        });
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

        $primaryCategoryId = $product['categories'][0]['id'] ?? null;
        $relatedProducts   = $this->getRelatedProducts($primaryCategoryId, $product['id'], 8);

        $database = \Database::getInstance();
        $db       = $database->getConnection();

        $reviews            = $this->reviewModel->getByProduct($product['id']);
        $ratingData         = $this->reviewModel->getAverageRating($product['id']);
        $ratingDistribution = $this->reviewModel->getRatingDistribution($product['id']);

        $hasUserReviewed = false;
        if (isset($_SESSION['user_id'])) {
            $hasUserReviewed = $this->reviewModel->hasUserReviewed($product['id'], $_SESSION['user_id']);
        }

        $this->view('product-details', [
            'product'            => $product,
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

    /**
     * FIX: rewritten to compare category/subcategory MEMBERSHIP via the
     * junction tables instead of a scalar category_id/subcategory_id column
     * that no longer exists. $categoryId here is the current product's
     * "primary" (first) category, resolved by the caller in show().
     *
     * Note: this fetches category/subcategory IDs for every active product
     * in the catalog to score relevance — an extra couple of queries per
     * candidate product. Fine for a modest catalog; worth batching into the
     * main product query (like getAll() already does for category_names)
     * if the catalog grows large or this page gets slow.
     */
    private function getRelatedProducts($categoryId, $excludeId, $limit = 8) {
        $currentProduct = $this->productModel->find($excludeId);
        if (!$currentProduct) return [];

        $currentSubcategoryIds = $this->productModel->getSubcategoryIds((int) $excludeId);

        $allProducts    = $this->productModel->getActive();
        $scoredProducts = [];

        foreach ($allProducts as $product) {
            if ($product['id'] == $excludeId) continue;

            $productCategoryIds    = $this->productModel->getCategoryIds((int) $product['id']);
            $productSubcategoryIds = $this->productModel->getSubcategoryIds((int) $product['id']);

            $score = 0;
            if ($categoryId && in_array((int) $categoryId, $productCategoryIds, true)) {
                $score += 10;
            }
            if (!empty($productSubcategoryIds) && !empty($currentSubcategoryIds)
                && array_intersect($productSubcategoryIds, $currentSubcategoryIds)) {
                $score += 5;
            }
            if (!empty($product['brand_id']) && !empty($currentProduct['brand_id'])
                && $product['brand_id'] == $currentProduct['brand_id']) {
                $score += 3;
            }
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
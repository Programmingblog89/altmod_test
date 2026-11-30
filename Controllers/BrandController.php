<?php
namespace Controllers;

use Models\Brand;
use Models\Product;
use Models\Discount;
use Models\Review;
use Models\Setting;

class BrandController extends Controller {

    private Brand $brandModel;
    private Product $productModel;
    private Discount $discountModel;
    private Review $reviewModel;
    private $settingModel;

    public function __construct() {
        $this->brandModel    = new Brand();
        $this->productModel  = new Product();
        $this->discountModel = new Discount();
        $this->reviewModel   = new Review();
        $this->settingModel = new Setting();
    }

    public function index(): void {
        $brands = $this->brandModel->getAllApprovedBrands();
        $settings = $this->settingModel->getAllAsArray();
        $this->view('brand.index', [
            'brands' => $brands,
            'settings' => $settings,
        ]);
    }

    public function profile(string $slug): void {
        $slug  = strtolower(trim(preg_replace('/[^a-zA-Z0-9-]+/', '', $slug), '-'));
        $brand = $this->brandModel->findBySlug($slug);
        $settings = $this->settingModel->getAllAsArray();

        if (!$brand) {
            http_response_code(404);
            $this->view('errors.404', ['message' => 'Brand not found.']);
            return;
        }

        $allProducts = $this->brandModel->getProductsByBrand((int) $brand['id']);
        $allProducts = $this->applyDiscountsToProducts($allProducts);

        $selectedCategories  = array_map('intval', $_GET['categories'] ?? []);
        $selectedSubcats     = array_map('intval', $_GET['subcategories'] ?? []);
        $selectedPriceRanges = $_GET['price'] ?? [];
        $selectedDiscounts   = $_GET['discount'] ?? [];
        $currentSort         = $_GET['sort'] ?? 'relevance';

        $allCategories    = [];
        $allSubcategories = [];
        foreach ($allProducts as $p) {
            if (!empty($p['category_id']) && !isset($allCategories[$p['category_id']])) {
                $allCategories[$p['category_id']] = [
                    'id'            => (int) $p['category_id'],
                    'category_name' => $p['category_name'] ?? '',
                ];
            }
            if (!empty($p['subcategory_id']) && !isset($allSubcategories[$p['subcategory_id']])) {
                $allSubcategories[$p['subcategory_id']] = [
                    'id'                 => (int) $p['subcategory_id'],
                    'category_id'        => (int) $p['category_id'],
                    'sub_category_name'  => $p['sub_category_name'] ?? '',
                ];
            }
        }
        $allCategories    = array_values($allCategories);
        $allSubcategories = array_values($allSubcategories);

        // ── Apply filters ──
        $products = array_values(array_filter($allProducts, function ($p) use (
            $selectedCategories, $selectedSubcats, $selectedPriceRanges, $selectedDiscounts
        ) {
            if (!empty($selectedCategories) && !in_array((int) $p['category_id'], $selectedCategories)) {
                return false;
            }
            if (!empty($selectedSubcats) && !in_array((int) ($p['subcategory_id'] ?? 0), $selectedSubcats)) {
                return false;
            }
            if (!empty($selectedPriceRanges) && !$this->matchesPriceRange((float) $p['product_price'], $selectedPriceRanges)) {
                return false;
            }
            if (!empty($selectedDiscounts) && !$this->matchesDiscount($p['discount_percentage'] ?? 0, $selectedDiscounts)) {
                return false;
            }
            return true;
        }));

        $products = $this->sortProducts($products, $currentSort);

        $otherBrands = array_values(array_filter(
            $this->brandModel->getApprovedDesignerBrandsForHomepage(20),
            fn($b) => (int) $b['id'] !== (int) $brand['id']
        ));

        $this->view('brand.product-brand', [
            'brand'               => $brand,
            'products'            => $products,
            'allCategories'       => $allCategories,
            'allSubcategories'    => $allSubcategories,
            'selectedCategories'  => $selectedCategories,
            'selectedSubcats'     => $selectedSubcats,
            'selectedPriceRanges' => $selectedPriceRanges,
            'selectedDiscounts'   => $selectedDiscounts,
            'currentSort'         => $currentSort,
            'otherBrands'         => $otherBrands,
            'settings'            => $settings,
        ]);
    }

    // =========================================================================
    // FILTER HELPERS
    // =========================================================================

    private function matchesPriceRange(float $price, array $ranges): bool {
        foreach ($ranges as $range) {
            switch ($range) {
                case 'under-1000': if ($price < 1000) return true; break;
                case '1000-2000':  if ($price >= 1000 && $price < 2000) return true; break;
                case '2000-3000':  if ($price >= 2000 && $price < 3000) return true; break;
                case '3000-5000':  if ($price >= 3000 && $price < 5000) return true; break;
                case 'above-5000': if ($price >= 5000) return true; break;
            }
        }
        return false;
    }

    private function matchesDiscount($productDiscountPct, array $selectedDiscounts): bool {
        $productDiscountPct = (float) $productDiscountPct;
        foreach ($selectedDiscounts as $minPct) {
            if ($productDiscountPct >= (float) $minPct) return true;
        }
        return false;
    }

    private function sortProducts(array $products, string $sort): array {
        switch ($sort) {
            case 'price-low':
                usort($products, fn($a, $b) => $a['product_price'] <=> $b['product_price']);
                break;
            case 'price-high':
                usort($products, fn($a, $b) => $b['product_price'] <=> $a['product_price']);
                break;
            case 'newest':
                usort($products, fn($a, $b) =>
                    strtotime($b['added_date'] ?? 'now') - strtotime($a['added_date'] ?? 'now'));
                break;
            case 'discount':
                usort($products, fn($a, $b) =>
                    ($b['discount_percentage'] ?? 0) <=> ($a['discount_percentage'] ?? 0));
                break;
            case 'rating':
                usort($products, fn($a, $b) =>
                    ($b['average_rating'] ?? 0) <=> ($a['average_rating'] ?? 0));
                break;
            case 'relevance':
            default:
                // leave as-is (already ordered by added_date DESC from the model)
                break;
        }
        return $products;
    }


    private function applyDiscountsToProducts(array $products): array {
        foreach ($products as &$product) {
            $discount = $this->discountModel->getForProduct(
                $product['id'],
                $product['category_id'] ?? null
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
            case 'product':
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
}
<?php
// Controllers/ProductController.php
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
    
    public function __construct() {
        $this->productModel = new Product();
        $this->productImageModel = new ProductImage();
        $this->productSizeModel = new ProductSize();
        $this->productSizeChartModel = new ProductSizeChart();
        $this->sizeChartModel = new SizeChart();
        $this->categoryModel = new Category();
        $this->brandModel = new Brand();
        $this->settingModel = new Setting();
        $this->reviewModel = new Review();
        $this->discountModel = new Discount();
    }

    public function index(){
        // Get filter parameters
        $categories = $_GET['categories'] ?? [];
        $brands = $_GET['brands'] ?? [];
        $priceRanges = $_GET['price'] ?? [];
        $discountFilters = $_GET['discount'] ?? [];
        $ratings = $_GET['rating'] ?? [];
        $sortBy = $_GET['sort'] ?? 'relevance';
        $search = $_GET['search'] ?? '';

        // Get all active products
        $products = $this->productModel->getActive();
        
        // ========== STEP 1: APPLY DISCOUNTS TO ALL PRODUCTS ==========
        $products = $this->applyDiscountsToProducts($products);
        
        // ========== STEP 2: APPLY FILTERS ==========
        
        // Search filter
        if (!empty($search)) {
            $products = $this->filterBySearch($products, $search);
        }

        // Category filter
        if (!empty($categories)) {
            $products = $this->filterByCategories($products, $categories);
        }

        // Brand filter
        if (!empty($brands)) {
            $products = $this->filterByBrands($products, $brands);
        }

        // Price range filter (uses discounted price if available)
        if (!empty($priceRanges)) {
            $products = $this->filterByPriceRanges($products, $priceRanges);
        }

        // Discount percentage filter (e.g., discount[]=10 means 10% or more)
        if (!empty($discountFilters)) {
            $products = $this->filterByDiscounts($products, $discountFilters);
        }

        // Rating filter
        if (!empty($ratings)) {
            $products = $this->filterByRatings($products, $ratings);
        }

        // ========== STEP 3: SORT PRODUCTS ==========
        $products = $this->sortProducts($products, $sortBy);
        
        // ========== STEP 4: GET FILTER OPTIONS ==========
        $allCategories = $this->categoryModel->getActive();
        $allBrands = $this->brandModel->getActive();
        $settings = $this->settingModel->getAllAsArray();
        
        $this->view('product', [
            'products' => $products,
            'allCategories' => $allCategories,
            'allBrands' => $allBrands,
            'productCount' => count($products),
            'selectedCategories' => $categories,
            'selectedBrands' => $brands,
            'selectedPriceRanges' => $priceRanges,
            'selectedDiscounts' => $discountFilters,
            'selectedRatings' => $ratings,
            'currentSort' => $sortBy,
            'settings' => $settings,
            'searchQuery' => $search
        ]);
    }

    /**
     * Apply discounts to all products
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
                    $product['discount_price'] = null;
                    $product['discount_amount'] = 0;
                    $product['discount_percentage'] = 0;
                    $product['active_discount']  = $discount;
                    $product['discount_name'] = in_array($discount['discount_type'], ['shipping', 'cart_shipping', 'bulk_shipping'])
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

    /**
     * Filter by search query
     */
    private function filterBySearch($products, $search) {
        return array_filter($products, function($product) use ($search) {
            $searchLower = strtolower($search);
            return stripos($product['product_name'], $searchLower) !== false ||
                   stripos($product['product_description'] ?? '', $searchLower) !== false ||
                   stripos($product['category_name'] ?? '', $searchLower) !== false ||
                   stripos($product['brand_name'] ?? '', $searchLower) !== false;
        });
    }

    /**
     * Filter by categories
     */
    private function filterByCategories($products, $categories) {
        return array_filter($products, function($product) use ($categories) {
            return in_array($product['category_id'], $categories);
        });
    }

    /**
     * Filter by brands
     */
    private function filterByBrands($products, $brands) {
        return array_filter($products, function($product) use ($brands) {
            return in_array($product['brand_id'], $brands);
        });
    }

    /**
     * Filter by price ranges
     */
    private function filterByPriceRanges($products, $priceRanges) {
        return array_filter($products, function($product) use ($priceRanges) {
            $price = !empty($product['discount_price']) 
                ? floatval($product['discount_price']) 
                : floatval($product['product_price']);
            
            foreach ($priceRanges as $range) {
                switch ($range) {
                    case 'under-1000':
                        if ($price < 1000) return true;
                        break;
                    case '1000-2000':
                        if ($price >= 1000 && $price <= 2000) return true;
                        break;
                    case '2000-3000':
                        if ($price >= 2000 && $price <= 3000) return true;
                        break;
                    case '3000-5000':
                        if ($price >= 3000 && $price <= 5000) return true;
                        break;
                    case 'above-5000':
                        if ($price > 5000) return true;
                        break;
                }
            }
            return false;
        });
    }

    /**
     * Filter by discount percentages
     * Example: discount[]=10 means show products with 10% or more discount
     */
    private function filterByDiscounts($products, $discountFilters) {
        return array_filter($products, function($product) use ($discountFilters) {
            // Only show products with discount
            if (empty($product['discount_price'])) {
                return false;
            }
            
            $discountPercent = floatval($product['discount_percentage']);
            
            foreach ($discountFilters as $minDiscount) {
                $minDiscount = floatval($minDiscount);
                if ($discountPercent >= $minDiscount) {
                    return true;
                }
            }
            return false;
        });
    }

    /**
     * Filter by ratings
     */
    private function filterByRatings($products, $ratings) {
        return array_filter($products, function($product) use ($ratings) {
            $rating = floatval($product['average_rating']);
            
            foreach ($ratings as $minRating) {
                $minRating = floatval($minRating);
                if ($rating >= $minRating) return true;
            }
            return false;
        });
    }

    /**
     * Sort products
     */
    private function sortProducts($products, $sortBy) {
        switch ($sortBy) {
            case 'price-low':
                usort($products, function($a, $b) {
                    $priceA = !empty($a['discount_price']) ? $a['discount_price'] : $a['product_price'];
                    $priceB = !empty($b['discount_price']) ? $b['discount_price'] : $b['product_price'];
                    return $priceA - $priceB;
                });
                break;
                
            case 'price-high':
                usort($products, function($a, $b) {
                    $priceA = !empty($a['discount_price']) ? $a['discount_price'] : $a['product_price'];
                    $priceB = !empty($b['discount_price']) ? $b['discount_price'] : $b['product_price'];
                    return $priceB - $priceA;
                });
                break;
                
            case 'discount':
                usort($products, function($a, $b) {
                    return $b['discount_percentage'] - $a['discount_percentage'];
                });
                break;
                
            case 'newest':
                usort($products, function($a, $b) {
                    return strtotime($b['added_date']) - strtotime($a['added_date']);
                });
                break;
                
            case 'rating':
                usort($products, function($a, $b) {
                    if ($b['average_rating'] == $a['average_rating']) {
                        return $b['review_count'] - $a['review_count'];
                    }
                    return $b['average_rating'] - $a['average_rating'];
                });
                break;
                
            case 'popular':
                usort($products, function($a, $b) {
                    return $b['review_count'] - $a['review_count'];
                });
                break;
                
            case 'relevance':
            default:
                // Keep default order
                break;
        }
        
        return array_values($products);
    }

    /**
     * Show product details page
     */
    public function show($slug) {
        $product = $this->productModel->findBySlug($slug);
        $settings = $this->settingModel->getAllAsArray();
        
        if (!$product || !$product['is_active']) {
            $_SESSION['error'] = 'Product not found';
            $this->redirect('/');
        }
        
        // Apply discount to main product
        $products = [$product];
        $products = $this->applyDiscountsToProducts($products);
        $product = $products[0];
        
        // Get all product images
        $images = $this->productImageModel->getByProduct($product['id']);
        $product['images'] = $images;
        
        // Get available sizes
        $sizes = $this->productSizeModel->getByProduct($product['id']);
        $product['sizes'] = $sizes;
        
        // Get size charts
        $sizeChartIds = $this->productSizeChartModel->getByProduct($product['id']);
        $product['size_charts'] = [];
        
        foreach ($sizeChartIds as $chartData) {
            $chart = $this->sizeChartModel->getWithMeasurements($chartData['id']);
            if ($chart) {
                $product['size_charts'][] = $chart;
            }
        }
        
        // Get related products with discounts
        $relatedProducts = $this->getRelatedProducts($product['category_id'], $product['id'], 8);

        // Get product customizations
        $productCustomizationModel = new \Models\ProductCustomization();
        $customizations = $productCustomizationModel->getProductCustomizations($product['id']);

        // Get layer images
        $database = \Database::getInstance();
        $db = $database->getConnection();

        foreach ($customizations as &$category) {
            foreach ($category['options'] as &$option) {
                $sql = "SELECT * FROM product_customization_images 
                        WHERE product_id = ? AND option_id = ? 
                        ORDER BY layer_position, part_position";
                $stmt = $db->prepare($sql);
                $stmt->execute([$product['id'], $option['id']]);
                $option['layer_images'] = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            }
        }

        // Get reviews
        $reviews = $this->reviewModel->getByProduct($product['id']);
        $ratingData = $this->reviewModel->getAverageRating($product['id']);
        $ratingDistribution = $this->reviewModel->getRatingDistribution($product['id']);
        
        $hasUserReviewed = false;
        if (isset($_SESSION['user_id'])) {
            $hasUserReviewed = $this->reviewModel->hasUserReviewed($product['id'], $_SESSION['user_id']);
        }

        $this->view('product-details', [
            'product' => $product,
            'customizations' => $customizations,
            'relatedProducts' => $relatedProducts,
            'settings' => $settings,
            'reviews' => $reviews,
            'averageRating' => round($ratingData['avg_rating'] ?? 0, 1),
            'totalReviews' => $ratingData['total_reviews'] ?? 0,
            'ratingDistribution' => $ratingDistribution,
            'hasUserReviewed' => $hasUserReviewed,
            'reviewProductId' => $product['id']
        ]);
    }

    /**
     * Get related products with discounts
     */
    private function getRelatedProducts($categoryId, $excludeId, $limit = 8) {
        $currentProduct = $this->productModel->find($excludeId);
        
        if (!$currentProduct) {
            return [];
        }
        
        $allProducts = $this->productModel->getActive();
        $scoredProducts = [];
        
        foreach ($allProducts as $product) {
            if ($product['id'] == $excludeId) {
                continue;
            }
            
            $score = 0;
            
            if ($product['category_id'] == $categoryId) {
                $score += 10;
            }
            
            if (isset($product['subcategory_id']) && isset($currentProduct['subcategory_id']) 
                && $product['subcategory_id'] == $currentProduct['subcategory_id']) {
                $score += 5;
            }
            
            if (isset($product['brand_id']) && isset($currentProduct['brand_id']) 
                && $product['brand_id'] == $currentProduct['brand_id']) {
                $score += 3;
            }
            
            if ($score > 0) {
                $product['relevance_score'] = $score;
                $scoredProducts[] = $product;
            }
        }
        
        usort($scoredProducts, function($a, $b) {
            if ($b['relevance_score'] == $a['relevance_score']) {
                return strtotime($b['added_date']) - strtotime($a['added_date']);
            }
            return $b['relevance_score'] - $a['relevance_score'];
        });
        
        $relatedProducts = array_slice($scoredProducts, 0, $limit);
        $relatedProducts = $this->applyDiscountsToProducts($relatedProducts);
        
        return $relatedProducts;
    }
}
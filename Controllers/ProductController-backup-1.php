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
use Models\Discount; // ADD THIS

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
    private $discountModel; // ADD THIS
    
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
        $this->discountModel = new Discount(); // ADD THIS
    }

    public function index(){
        // Get filter parameters
        $categories = $_GET['categories'] ?? [];
        $brands = $_GET['brands'] ?? [];
        $priceRanges = $_GET['price'] ?? [];
        $discounts = $_GET['discount'] ?? [];
        $ratings = $_GET['rating'] ?? [];
        $sortBy = $_GET['sort'] ?? 'relevance';
        $search = $_GET['search'] ?? '';

        // Get all active products
        $products = $this->productModel->getActive();
        
        // Apply search filter
        if (!empty($search)) {
            $products = array_filter($products, function($product) use ($search) {
                return stripos($product['product_name'], $search) !== false ||
                       stripos($product['product_description'], $search) !== false ||
                       stripos($product['category_name'], $search) !== false ||
                       stripos($product['brand_name'], $search) !== false;
            });
        }

        // Apply category filter
        if (!empty($categories)) {
            $products = array_filter($products, function($product) use ($categories) {
                return in_array($product['category_id'], $categories);
            });
        }

        // Apply brand filter
        if (!empty($brands)) {
            $products = array_filter($products, function($product) use ($brands) {
                return in_array($product['brand_id'], $brands);
            });
        }

        // ========== CALCULATE DISCOUNTS FOR ALL PRODUCTS ==========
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
                if (!$product['primary_image']) {
                    $product['primary_image'] = $images[0]['image_path'];
                }
            }
            
            // Calculate discount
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

        // Apply price range filters (AFTER discount calculation)
        if (!empty($priceRanges)) {
            $products = array_filter($products, function($product) use ($priceRanges) {
                $price = $product['discount_price'] ?: $product['product_price'];
                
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

        // Apply discount filters
        if (!empty($discounts)) {
            $products = array_filter($products, function($product) use ($discounts) {
                if (!$product['discount_price']) return false;
                
                $discountPercent = $product['discount_percentage'];
                
                foreach ($discounts as $discount) {
                    $minDiscount = intval($discount);
                    if ($discountPercent >= $minDiscount) return true;
                }
                return false;
            });
        }

        // Apply sorting
        $products = $this->sortProducts($products, $sortBy);
        
        // Get all categories and brands for filters
        $allCategories = $this->categoryModel->getActive();
        $allBrands = $this->brandModel->getActive();
        
        // Get product count
        $productCount = count($products);

        $settings = $this->settingModel->getAllAsArray();

        $this->view('product', [
            'products' => $products,
            'allCategories' => $allCategories,
            'allBrands' => $allBrands,
            'productCount' => $productCount,
            'selectedCategories' => $categories,
            'selectedBrands' => $brands,
            'selectedPriceRanges' => $priceRanges,
            'selectedDiscounts' => $discounts,
            'selectedRatings' => $ratings,
            'currentSort' => $sortBy,
            'settings' => $settings,
        ]);
    }

    // Sort products
    private function sortProducts($products, $sortBy) {
        switch ($sortBy) {
            case 'price-low':
                usort($products, function($a, $b) {
                    $priceA = $a['discount_price'] ?: $a['product_price'];
                    $priceB = $b['discount_price'] ?: $b['product_price'];
                    return $priceA - $priceB;
                });
                break;
                
            case 'price-high':
                usort($products, function($a, $b) {
                    $priceA = $a['discount_price'] ?: $a['product_price'];
                    $priceB = $b['discount_price'] ?: $b['product_price'];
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
                
            case 'relevance':
            default:
                // Keep default order or implement relevance logic
                break;
        }
        
        return $products;
    }
    
    // Show product details page
    public function show($slug) {
        // Get product by slug
        $product = $this->productModel->findBySlug($slug);
        $settings = $this->settingModel->getAllAsArray();
        
        if (!$product || !$product['is_active']) {
            $_SESSION['error'] = 'Product not found';
            $this->redirect('/');
        }
        
        // ========== CALCULATE DISCOUNT FOR MAIN PRODUCT ==========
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
        
        // Get all product images
        $images = $this->productImageModel->getByProduct($product['id']);
        $product['images'] = $images;
        
        // Set primary image
        $product['primary_image'] = null;
        if (!empty($images)) {
            foreach ($images as $image) {
                if ($image['is_primary']) {
                    $product['primary_image'] = $image['image_path'];
                    break;
                }
            }
            if (!$product['primary_image']) {
                $product['primary_image'] = $images[0]['image_path'];
            }
        }
        
        // Get available sizes
        $sizes = $this->productSizeModel->getByProduct($product['id']);
        $product['sizes'] = $sizes;
        
        // Get size charts with measurements
        $sizeChartIds = $this->productSizeChartModel->getByProduct($product['id']);
        $product['size_charts'] = [];
        
        foreach ($sizeChartIds as $chartData) {
            $chart = $this->sizeChartModel->getWithMeasurements($chartData['id']);
            if ($chart) {
                $product['size_charts'][] = $chart;
            }
        }
        
        // Get related products (same category) with discounts
        $relatedProducts = $this->getRelatedProducts($product['category_id'], $product['id'], 8);

        // Get product customizations with layer images
        $productCustomizationModel = new \Models\ProductCustomization();
        $customizations = $productCustomizationModel->getProductCustomizations($product['id']);

        // Get layer images for each option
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

        // Get reviews data
        $reviews = $this->reviewModel->getByProduct($product['id']);
        $ratingData = $this->reviewModel->getAverageRating($product['id']);
        $ratingDistribution = $this->reviewModel->getRatingDistribution($product['id']);
        
        // Check if current user has reviewed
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

    private function getRelatedProducts($categoryId, $excludeId, $limit = 8) {
        $currentProduct = $this->productModel->find($excludeId);
        
        if (!$currentProduct) {
            return [];
        }
        
        // Get all active products
        $allProducts = $this->productModel->getActive();
        
        // Score products by relevance
        $scoredProducts = [];
        
        foreach ($allProducts as $product) {
            // Skip current product
            if ($product['id'] == $excludeId) {
                continue;
            }
            
            $score = 0;
            
            // Same category (highest priority)
            if ($product['category_id'] == $categoryId) {
                $score += 10;
            }
            
            // Same subcategory
            if (isset($product['subcategory_id']) && isset($currentProduct['subcategory_id']) 
                && $product['subcategory_id'] == $currentProduct['subcategory_id']) {
                $score += 5;
            }
            
            // Same brand
            if (isset($product['brand_id']) && isset($currentProduct['brand_id']) 
                && $product['brand_id'] == $currentProduct['brand_id']) {
                $score += 3;
            }
            
            // Name similarity
            $currentName = strtolower($currentProduct['product_name']);
            $productName = strtolower($product['product_name']);
            
            $stopwords = ['the', 'a', 'an', 'and', 'or', 'but', 'in', 'on', 'at', 'to', 'for', 'of', 'with'];
            $currentWords = array_diff(explode(' ', $currentName), $stopwords);
            $productWords = array_diff(explode(' ', $productName), $stopwords);
            
            $matchingWords = array_intersect($currentWords, $productWords);
            $score += count($matchingWords) * 2;
            
            // ========== CALCULATE DISCOUNT FOR RELATED PRODUCT ==========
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
            
            // Similar price range (use discounted price if available)
            $currentPrice = $currentProduct['product_price'];
            $productPrice = $product['discount_price'] ?: $product['product_price'];
            $priceDiff = abs($currentPrice - $productPrice);
            
            if ($priceDiff < 500) {
                $score += 2;
            } elseif ($priceDiff < 1000) {
                $score += 1;
            }
            
            if ($score > 0) {
                $product['relevance_score'] = $score;
                $scoredProducts[] = $product;
            }
        }
        
        // Sort by relevance score
        usort($scoredProducts, function($a, $b) {
            if ($b['relevance_score'] == $a['relevance_score']) {
                return strtotime($b['added_date']) - strtotime($a['added_date']);
            }
            return $b['relevance_score'] - $a['relevance_score'];
        });
        
        // Take top products and add details
        $relatedProducts = [];
        $count = 0;
        
        foreach ($scoredProducts as $product) {
            if ($count >= $limit) {
                break;
            }
            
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
            
            $relatedProducts[] = $product;
            $count++;
        }
        
        return $relatedProducts;
    }
}
?>
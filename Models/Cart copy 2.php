<?php
// Models/Cart.php
namespace Models;

use Models\Discount;

class Cart extends Model {
    protected $table = 'cart';
    private $discountModel;
    
    public function __construct() {
        parent::__construct();
        $this->discountModel = new Discount();
    }
    
    /**
     * Get cart items for a user with product details and discounts
     */
    public function getUserCart($userId) {
        $sql = "SELECT c.*, 
                       p.product_name,
                       p.product_slug,
                       p.product_price,
                       p.category_id,
                       p.stock,
                       p.is_active,
                       pi.image_path as product_image,
                       s.size_name,
                       s.size_code,
                       ps.price_adjustment,
                       cat.category_name,
                       b.name as brand_name
                FROM {$this->table} c
                INNER JOIN products p ON c.product_id = p.id
                LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                LEFT JOIN sizes s ON c.size_id = s.id
                LEFT JOIN product_sizes ps ON (c.product_id = ps.product_id AND c.size_id = ps.size_id)
                LEFT JOIN categories cat ON p.category_id = cat.id
                LEFT JOIN brands b ON p.brand_id = b.id
                WHERE c.user_id = ?
                ORDER BY c.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        $items = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Calculate discounts for each item
        foreach ($items as &$item) {
            $this->calculateItemDiscount($item);
        }
        
        return $items;
    }
    
    /**
     * Calculate discount for a cart item
     */
    private function calculateItemDiscount(&$item) {
        // Get base price (size adjustment or product price)
        $basePrice = $item['price_adjustment'] ?: $item['product_price'];
        
        // Get applicable discount
        $discount = $this->discountModel->getForProduct($item['product_id'], $item['category_id']);
        
        if ($discount) {
            $discountAmount = 0;
            
            if ($discount['discount_type'] === 'flat') {
                $discountAmount = $discount['discount_value'];
            } elseif ($discount['discount_type'] === 'percentage') {
                $discountAmount = ($basePrice * $discount['discount_value']) / 100;
                
                if (!empty($discount['max_discount_amount'])) {
                    $discountAmount = min($discountAmount, $discount['max_discount_amount']);
                }
            }
            
            $item['base_price'] = $basePrice;
            $item['discount_amount'] = $discountAmount;
            $item['discount_percentage'] = $basePrice > 0 ? round(($discountAmount / $basePrice) * 100) : 0;
            $item['final_price'] = max(0, $basePrice - $discountAmount);
            $item['active_discount'] = $discount;
        } else {
            $item['base_price'] = $basePrice;
            $item['discount_amount'] = 0;
            $item['discount_percentage'] = 0;
            $item['final_price'] = $basePrice;
            $item['active_discount'] = null;
        }
        
        // Calculate item total
        $item['item_total'] = $item['final_price'] * $item['quantity'];
        $item['item_savings'] = $item['discount_amount'] * $item['quantity'];
    }
    
    /**
     * Add item to cart with discount calculation
     */
    public function addToCart($userId, $productId, $sizeId = null, $quantity = 1) {
        // Check if item already exists with same size
        $existing = $this->getByProductAndSize($userId, $productId, $sizeId);
        
        if ($existing) {
            return [
                'exists' => true,
                'cart_id' => $existing['id'],
                'message' => 'Product already in cart'
            ];
        }
        
        // Get product details
        $product = $this->getProductDetails($productId, $sizeId);
        
        if (!$product) {
            return [
                'exists' => false,
                'cart_id' => false,
                'message' => 'Product not found'
            ];
        }
        
        // Add new item
        $data = [
            'user_id' => $userId,
            'product_id' => $productId,
            'size_id' => $sizeId,
            'quantity' => $quantity,
            'price' => $product['base_price'], // Store base price
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $cartId = $this->create($data);
        return [
            'exists' => false,
            'cart_id' => $cartId,
            'message' => 'Product added to cart'
        ];
    }
    
    /**
     * Get product details with size
     */
    private function getProductDetails($productId, $sizeId = null) {
        if ($sizeId) {
            $sql = "SELECT p.product_price, p.category_id, ps.price_adjustment
                    FROM products p
                    LEFT JOIN product_sizes ps ON (p.id = ps.product_id AND ps.size_id = ?)
                    WHERE p.id = ? AND p.is_active = 1";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$sizeId, $productId]);
            $product = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            if ($product) {
                $product['base_price'] = $product['price_adjustment'] ?: $product['product_price'];
                return $product;
            }
        } else {
            $sql = "SELECT product_price as base_price, category_id 
                    FROM products 
                    WHERE id = ? AND is_active = 1";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$productId]);
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        }
        
        return false;
    }
    
    /**
     * Get cart item by product and size
     */
    public function getByProductAndSize($userId, $productId, $sizeId = null) {
        if ($sizeId) {
            $sql = "SELECT * FROM {$this->table} WHERE user_id = ? AND product_id = ? AND size_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$userId, $productId, $sizeId]);
        } else {
            $sql = "SELECT * FROM {$this->table} WHERE user_id = ? AND product_id = ? AND (size_id IS NULL OR size_id = 0)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$userId, $productId]);
        }
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Get cart summary with discounts
     */
    public function getCartSummary($userId) {
        $items = $this->getUserCart($userId);
        
        $subtotal = 0;
        $totalDiscount = 0;
        $totalItems = 0;
        $totalSavings = 0;
        
        foreach ($items as $item) {
            $subtotal += $item['item_total'];
            $totalSavings += $item['item_savings'];
            $totalItems += $item['quantity'];
        }
        
        // Calculate shipping
        $shippingCharge = $subtotal >= 500 ? 0 : 50;
        
        // Calculate final total
        $total = $subtotal + $shippingCharge;
        
        return [
            'subtotal' => $subtotal,
            'total_savings' => $totalSavings,
            'shipping_charge' => $shippingCharge,
            'total' => $total,
            'total_items' => $totalItems,
            'items' => $items
        ];
    }
    
    /**
     * Update cart item quantity
     */
    public function updateQuantity($cartId, $quantity) {
        $sql = "UPDATE {$this->table} SET quantity = ?, updated_at = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$quantity, date('Y-m-d H:i:s'), $cartId]);
    }
    
    /**
     * Get cart item by user and cart ID
     */
    public function getByUserAndId($userId, $cartId) {
        $sql = "SELECT c.*, 
                       p.product_name,
                       p.product_price,
                       p.category_id,
                       ps.price_adjustment
                FROM {$this->table} c
                INNER JOIN products p ON c.product_id = p.id
                LEFT JOIN product_sizes ps ON (c.product_id = ps.product_id AND c.size_id = ps.size_id)
                WHERE c.id = ? AND c.user_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$cartId, $userId]);
        $item = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if ($item) {
            $this->calculateItemDiscount($item);
        }
        
        return $item;
    }
    
    /**
     * Delete cart item by user and cart ID
     */
    public function deleteByUserAndId($userId, $cartId) {
        $sql = "DELETE FROM {$this->table} WHERE id = ? AND user_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$cartId, $userId]);
    }
    
    /**
     * Get total items count in cart
     */
    public function getItemCount($userId) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }
    
    /**
     * Clear user's cart
     */
    public function clearCart($userId) {
        $sql = "DELETE FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$userId]);
    }
    
    /**
     * Validate cart items
     */
    public function validateCart($userId) {
        $sql = "DELETE c FROM {$this->table} c
                LEFT JOIN products p ON c.product_id = p.id
                WHERE c.user_id = ? 
                AND (p.id IS NULL OR p.is_active = 0)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$userId]);
    }
    
    /**
     * Apply coupon code to cart
     */
    public function applyCoupon($userId, $couponCode) {
        // Get discount by code
        $discount = $this->discountModel->getByCode($couponCode);
        
        if (!$discount) {
            return ['success' => false, 'message' => 'Invalid coupon code'];
        }
        
        if (!$discount['is_active']) {
            return ['success' => false, 'message' => 'This coupon is inactive'];
        }
        
        // Check date validity
        $now = date('Y-m-d H:i:s');
        if ($discount['start_date'] && $discount['start_date'] > $now) {
            return ['success' => false, 'message' => 'This coupon is not yet valid'];
        }
        if ($discount['end_date'] && $discount['end_date'] < $now) {
            return ['success' => false, 'message' => 'This coupon has expired'];
        }
        
        // Check usage limit
        if ($discount['usage_limit'] && $discount['usage_count'] >= $discount['usage_limit']) {
            return ['success' => false, 'message' => 'This coupon has reached its usage limit'];
        }
        
        // Store coupon in session
        $_SESSION['applied_coupon'] = [
            'code' => $couponCode,
            'discount_id' => $discount['id'],
            'discount_type' => $discount['discount_type'],
            'discount_value' => $discount['discount_value']
        ];
        
        return ['success' => true, 'message' => 'Coupon applied successfully', 'discount' => $discount];
    }
}
?>
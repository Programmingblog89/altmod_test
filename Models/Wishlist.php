<?php

/*
namespace Models;

class Wishlist extends Model {
    protected $table = 'wishlist';

    public function addToWishlist($userId, $productId) {
        // Check if already exists
        if ($this->checkExists($userId, $productId)) {
            return [
                'exists' => true,
                'message' => 'Product already in wishlist'
            ];
        }
        
        // Add new item
        $data = [
            'user_id' => $userId,
            'product_id' => $productId,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $wishlistId = $this->create($data);
        return [
            'exists' => false,
            'wishlist_id' => $wishlistId,
            'message' => 'Product added to wishlist'
        ];
    }
    
  
    public function getUserWishlist($userId) {
        $sql = "SELECT w.*, 
                       p.id as product_id,
                       p.product_name,
                       p.product_slug,
                       p.product_price,
                       p.stock,
                       p.is_active,
                       p.category_id,
                       pi.image_path as product_image,
                       cat.category_name,
                       b.name as brand_name
                FROM {$this->table} w
                INNER JOIN products p ON w.product_id = p.id
                LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                LEFT JOIN categories cat ON p.category_id = cat.id
                LEFT JOIN brands b ON p.brand_id = b.id
                WHERE w.user_id = ?
                ORDER BY w.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        $items = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Calculate discounts for each item
        $discountModel = new \Models\Discount();
        
        foreach ($items as &$item) {
            // Get applicable discount for this product
            $discount = $discountModel->getForProduct($item['product_id'], $item['category_id']);
            
            if ($discount) {
                $originalPrice = $item['product_price'];
                $discountedPrice = $this->calculateDiscountedPrice($originalPrice, $discount);
                
                $item['discount_id'] = $discount['id'];
                $item['discount_name'] = $discount['discount_name'];
                $item['discount_type'] = $discount['discount_type'];
                $item['discount_value'] = $discount['discount_value'];
                $item['discount_price'] = $discountedPrice;
                $item['discount_amount'] = $originalPrice - $discountedPrice;
                $item['discount_percentage'] = round((($originalPrice - $discountedPrice) / $originalPrice) * 100);
            } else {
                $item['discount_id'] = null;
                $item['discount_name'] = null;
                $item['discount_type'] = null;
                $item['discount_value'] = null;
                $item['discount_price'] = null;
                $item['discount_amount'] = 0;
                $item['discount_percentage'] = 0;
            }
        }
        
        return $items;
    }
    
  
    private function calculateDiscountedPrice($originalPrice, $discount) {
        if (!$discount) {
            return $originalPrice;
        }
        
        $discountedPrice = $originalPrice;
        
        if ($discount['discount_type'] === 'percentage') {
            $discountAmount = ($originalPrice * $discount['discount_value']) / 100;
            $discountedPrice = $originalPrice - $discountAmount;
            
            // Apply max discount cap if set
            if ($discount['max_discount_amount'] && $discountAmount > $discount['max_discount_amount']) {
                $discountedPrice = $originalPrice - $discount['max_discount_amount'];
            }
        } elseif ($discount['discount_type'] === 'flat') {
            $discountedPrice = $originalPrice - $discount['discount_value'];
        }
        
        // Ensure price doesn't go below 0
        return max(0, $discountedPrice);
    }
    
   
    public function checkExists($userId, $productId) {
        $sql = "SELECT id FROM {$this->table} 
                WHERE user_id = ? AND product_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $productId]);
        
        return $stmt->fetch() ? true : false;
    }
    
   
    public function getItemCount($userId) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }
    
   
    public function deleteByUserAndId($userId, $wishlistId) {
        $sql = "DELETE FROM {$this->table} 
                WHERE id = ? AND user_id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$wishlistId, $userId]);
    }
    
   
    public function clearWishlist($userId) {
        $sql = "DELETE FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$userId]);
    }
    
   
    public function cleanWishlist($userId) {
        $sql = "DELETE w FROM {$this->table} w
                LEFT JOIN products p ON w.product_id = p.id
                WHERE w.user_id = ? 
                AND (p.id IS NULL OR p.is_active = 0)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$userId]);
    }
    
   
    public function getByProduct($userId, $productId) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE user_id = ? AND product_id = ? 
                LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $productId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}


*/


namespace Models;

class Wishlist extends Model {
    protected $table = 'wishlist';

    public function addToWishlist($userId, $productId) {
        // Check if already exists
        if ($this->checkExists($userId, $productId)) {
            return [
                'exists' => true,
                'message' => 'Product already in wishlist'
            ];
        }
        
        // Add new item
        $data = [
            'user_id' => $userId,
            'product_id' => $productId,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $wishlistId = $this->create($data);
        return [
            'exists' => false,
            'wishlist_id' => $wishlistId,
            'message' => 'Product added to wishlist'
        ];
    }
    
    /**
     * Get user's wishlist with product details and applicable discounts
     *
     * FIX: products.category_id doesn't exist — categorization is many-to-many
     * via product_categories now. category_id/category_name below are resolved
     * via correlated subqueries picking the product's first linked category,
     * so calculateDiscountedPrice()/discount lookup below didn't need to
     * change shape — same pattern used to fix Models/Cart.php.
     */
    public function getUserWishlist($userId) {
        $sql = "SELECT w.*, 
                       p.id as product_id,
                       p.product_name,
                       p.product_slug,
                       p.product_price,
                       p.stock,
                       p.is_active,
                       (SELECT pc.category_id
                          FROM product_categories pc
                         WHERE pc.product_id = p.id
                         LIMIT 1)             as category_id,
                       pi.image_path as product_image,
                       (SELECT cat.category_name
                          FROM product_categories pc2
                          JOIN categories cat ON cat.id = pc2.category_id
                         WHERE pc2.product_id = p.id
                         LIMIT 1)             as category_name,
                       b.name as brand_name
                FROM {$this->table} w
                INNER JOIN products p ON w.product_id = p.id
                LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                LEFT JOIN brands b ON p.brand_id = b.id
                WHERE w.user_id = ?
                ORDER BY w.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        $items = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Calculate discounts for each item
        $discountModel = new \Models\Discount();
        
        foreach ($items as &$item) {
            // Get applicable discount for this product.
            // FIX: category_id can genuinely be NULL now (product has no
            // category linked) — pass null through rather than letting it
            // silently become 0 and possibly match a real category id 0.
            $categoryId = isset($item['category_id']) && $item['category_id'] !== null
                ? (int) $item['category_id']
                : null;

            $discount = $discountModel->getForProduct($item['product_id'], $categoryId);
            
            if ($discount) {
                $originalPrice = $item['product_price'];
                $discountedPrice = $this->calculateDiscountedPrice($originalPrice, $discount);
                
                $item['discount_id'] = $discount['id'];
                $item['discount_name'] = $discount['discount_name'];
                $item['discount_type'] = $discount['discount_type'];
                $item['discount_value'] = $discount['discount_value'];
                $item['discount_price'] = $discountedPrice;
                $item['discount_amount'] = $originalPrice - $discountedPrice;
                $item['discount_percentage'] = round((($originalPrice - $discountedPrice) / $originalPrice) * 100);
            } else {
                $item['discount_id'] = null;
                $item['discount_name'] = null;
                $item['discount_type'] = null;
                $item['discount_value'] = null;
                $item['discount_price'] = null;
                $item['discount_amount'] = 0;
                $item['discount_percentage'] = 0;
            }
        }
        
        return $items;
    }
    
    /**
     * Calculate discounted price based on discount
     */
    private function calculateDiscountedPrice($originalPrice, $discount) {
        if (!$discount) {
            return $originalPrice;
        }
        
        $discountedPrice = $originalPrice;
        
        if ($discount['discount_type'] === 'percentage') {
            $discountAmount = ($originalPrice * $discount['discount_value']) / 100;
            $discountedPrice = $originalPrice - $discountAmount;
            
            // Apply max discount cap if set
            if ($discount['max_discount_amount'] && $discountAmount > $discount['max_discount_amount']) {
                $discountedPrice = $originalPrice - $discount['max_discount_amount'];
            }
        } elseif ($discount['discount_type'] === 'flat') {
            $discountedPrice = $originalPrice - $discount['discount_value'];
        }
        
        // Ensure price doesn't go below 0
        return max(0, $discountedPrice);
    }
    
    /**
     * Check if product exists in wishlist
     */
    public function checkExists($userId, $productId) {
        $sql = "SELECT id FROM {$this->table} 
                WHERE user_id = ? AND product_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $productId]);
        
        return $stmt->fetch() ? true : false;
    }
    
    /**
     * Get wishlist item count
     */
    public function getItemCount($userId) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }
    
    /**
     * Delete by user and wishlist ID
     */
    public function deleteByUserAndId($userId, $wishlistId) {
        $sql = "DELETE FROM {$this->table} 
                WHERE id = ? AND user_id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$wishlistId, $userId]);
    }
    
    /**
     * Clear all wishlist items
     */
    public function clearWishlist($userId) {
        $sql = "DELETE FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$userId]);
    }
    
    /**
     * Clean wishlist (remove inactive products)
     */
    public function cleanWishlist($userId) {
        $sql = "DELETE w FROM {$this->table} w
                LEFT JOIN products p ON w.product_id = p.id
                WHERE w.user_id = ? 
                AND (p.id IS NULL OR p.is_active = 0)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$userId]);
    }
    
    /**
     * Get wishlist by product ID
     */
    public function getByProduct($userId, $productId) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE user_id = ? AND product_id = ? 
                LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $productId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}
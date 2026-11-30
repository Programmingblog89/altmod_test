<?php
// Models/Wishlist.php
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
     * Get user's wishlist with product details
     */
    public function getUserWishlist($userId) {
        $sql = "SELECT w.*, 
                       p.product_name,
                       p.product_slug,
                       p.product_price,
                       p.stock,
                       p.is_active,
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
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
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
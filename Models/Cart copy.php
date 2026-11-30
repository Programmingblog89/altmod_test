<?php
// Models/Cart.php
namespace Models;

class Cart extends Model {
    protected $table = 'cart';
    
    /**
     * Get cart items with product details
     */
    public function getCartWithProducts($userId) {
        $sql = "SELECT c.*, 
                       p.name, 
                       p.image, 
                       p.price, 
                       p.designer_id, 
                       p.status,
                       u.name as designer_name
                FROM {$this->table} c
                JOIN products p ON c.product_id = p.id
                JOIN users u ON p.designer_id = u.id
                WHERE c.user_id = ?
                ORDER BY c.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Add item to cart
     */
    public function addItem($userId, $productId, $quantity = 1) {
        // Check if item already in cart
        $sql = "SELECT * FROM {$this->table} WHERE user_id = ? AND product_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $productId]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Update quantity
            $newQuantity = $existing['quantity'] + $quantity;
            return $this->updateQuantity($existing['id'], $newQuantity);
        } else {
            // Insert new item
            return $this->create([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $quantity,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
    }
    
    /**
     * Update cart item quantity
     */
    public function updateQuantity($cartId, $quantity) {
        if ($quantity <= 0) {
            return $this->delete($cartId);
        }
        
        return $this->update($cartId, ['quantity' => $quantity]);
    }
    
    /**
     * Remove item from cart
     */
    public function removeItem($cartId) {
        return $this->delete($cartId);
    }
    
    /**
     * Get total items count in cart
     */
    public function getItemCount($userId) {
        $sql = "SELECT SUM(quantity) as total FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
    
    /**
     * Get cart subtotal
     */
    public function getSubtotal($userId) {
        $sql = "SELECT SUM(c.quantity * p.price) as subtotal
                FROM {$this->table} c
                JOIN products p ON c.product_id = p.id
                WHERE c.user_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        return $result['subtotal'] ?? 0;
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
     * Check if product is in cart
     */
    public function isInCart($userId, $productId) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE user_id = ? AND product_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $productId]);
        $result = $stmt->fetch();
        return $result['total'] > 0;
    }
    
    /**
     * Get cart item by product ID
     */
    public function getByProduct($userId, $productId) {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = ? AND product_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $productId]);
        return $stmt->fetch();
    }
    
    /**
     * Validate cart items (check if products still exist and are active)
     */
    public function validateCart($userId) {
        $sql = "DELETE c FROM {$this->table} c
                LEFT JOIN products p ON c.product_id = p.id
                WHERE c.user_id = ? 
                AND (p.id IS NULL OR p.status = 'inactive')";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$userId]);
    }
}
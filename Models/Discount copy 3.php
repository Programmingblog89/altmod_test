<?php
// Models/Discount.php
namespace Models;

class Discount extends Model {
    protected $table = 'discounts';

    /**
     * Get all active discounts
     */
    public function getActive() {
        $sql = "SELECT * FROM {$this->table} 
                WHERE is_active = 1 
                AND (start_date IS NULL OR start_date <= NOW())
                AND (end_date IS NULL OR end_date >= NOW())
                ORDER BY priority DESC, created_at DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Get all discounts with details
     */
    public function getAllWithDetails() {
        $sql = "SELECT d.*, u.name as created_by_name,
                COUNT(DISTINCT du.id) as usage_count_actual
                FROM {$this->table} d
                LEFT JOIN users u ON d.created_by = u.id
                LEFT JOIN discount_usage du ON d.id = du.discount_id
                GROUP BY d.id
                ORDER BY d.created_at DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Get discount by code
     */
    public function getByCode($code) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE discount_code = :code 
                AND is_active = 1
                AND (start_date IS NULL OR start_date <= NOW())
                AND (end_date IS NULL OR end_date >= NOW())";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':code', $code);
        $stmt->execute();
        
        return $stmt->fetch();
    }

    /**
     * Get auto-apply discounts
     */
    public function getAutoApply() {
        $sql = "SELECT * FROM {$this->table} 
                WHERE is_active = 1 
                AND is_auto_apply = 1
                AND (start_date IS NULL OR start_date <= NOW())
                AND (end_date IS NULL OR end_date >= NOW())
                ORDER BY priority DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Get discount with all relations
     */
    public function getWithRelations($id) {
        $discount = $this->find($id);
        
        if (!$discount) {
            return null;
        }

        // Get linked categories
        $sql = "SELECT c.* FROM categories c
                INNER JOIN discount_categories dc ON c.id = dc.category_id
                WHERE dc.discount_id = :discount_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':discount_id', $id);
        $stmt->execute();
        $discount['categories'] = $stmt->fetchAll();

        // Get linked products
        $sql = "SELECT p.id, p.product_name, p.product_slug FROM products p
                INNER JOIN discount_products dp ON p.id = dp.product_id
                WHERE dp.discount_id = :discount_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':discount_id', $id);
        $stmt->execute();
        $discount['products'] = $stmt->fetchAll();

        // Get user groups
        $sql = "SELECT user_group FROM discount_user_groups
                WHERE discount_id = :discount_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':discount_id', $id);
        $stmt->execute();
        $discount['user_groups'] = $stmt->fetchAll(\PDO::FETCH_COLUMN);

        return $discount;
    }

    /**
     * Check if code exists
     */
    public function codeExists($code, $excludeId = null) {
        $sql = "SELECT id FROM {$this->table} WHERE discount_code = :code";
        if ($excludeId) {
            $sql .= " AND id != :exclude_id";
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':code', $code);
        if ($excludeId) {
            $stmt->bindParam(':exclude_id', $excludeId);
        }
        $stmt->execute();
        
        return $stmt->fetch() !== false;
    }

    /**
     * Increment usage count
     */
    public function incrementUsage($discountId) {
        $sql = "UPDATE {$this->table} SET usage_count = usage_count + 1 WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $discountId);
        return $stmt->execute();
    }

    /**
     * Record discount usage
     */
    public function recordUsage($discountId, $userId, $orderId, $discountAmount) {
        $sql = "INSERT INTO discount_usage (discount_id, user_id, order_id, discount_amount) 
                VALUES (:discount_id, :user_id, :order_id, :discount_amount)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':discount_id' => $discountId,
            ':user_id' => $userId,
            ':order_id' => $orderId,
            ':discount_amount' => $discountAmount
        ]);
        
        return $stmt->rowCount() > 0;
    }

    /**
     * Get applicable discount for a product
     * This method finds the best discount for a specific product
     */
    public function getForProduct($productId, $categoryId = null) {
        $sql = "SELECT DISTINCT d.* 
                FROM {$this->table} d
                WHERE d.is_active = 1 
                AND d.is_auto_apply = 1
                AND (d.start_date IS NULL OR d.start_date <= NOW())
                AND (d.end_date IS NULL OR d.end_date >= NOW())
                AND (
                    -- Apply to ALL products
                    d.apply_to = 'all'
                    
                    -- Apply to specific PRODUCT
                    OR (d.apply_to = 'product' AND EXISTS (
                        SELECT 1 FROM discount_products dp 
                        WHERE dp.discount_id = d.id AND dp.product_id = :product_id
                    ))
                    
                    -- Apply to CATEGORY
                    OR (d.apply_to = 'category' AND :category_id IS NOT NULL AND EXISTS (
                        SELECT 1 FROM discount_categories dc 
                        WHERE dc.discount_id = d.id AND dc.category_id = :category_id
                    ))
                )
                ORDER BY d.priority DESC, d.discount_value DESC
                LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':product_id', $productId, \PDO::PARAM_INT);
        $stmt->bindParam(':category_id', $categoryId, \PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    /**
     * Get all applicable discounts (for filtering)
     * Returns all active auto-apply discounts
     */
    public function getAllApplicableDiscounts() {
        $sql = "SELECT DISTINCT d.* FROM {$this->table} d
                WHERE d.is_active = 1 
                AND d.is_auto_apply = 1
                AND (d.start_date IS NULL OR d.start_date <= NOW())
                AND (d.end_date IS NULL OR d.end_date >= NOW())
                ORDER BY d.priority DESC, d.discount_value DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Check if discount is applicable for user
     */
    public function isApplicableForUser($discountId, $userGroup = 'regular') {
        $sql = "SELECT COUNT(*) as count FROM discount_user_groups 
                WHERE discount_id = :discount_id 
                AND (user_group = :user_group OR user_group = 'all')";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':discount_id' => $discountId,
            ':user_group' => $userGroup
        ]);
        
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }

    /**
     * Get products in discount
     */
    public function getDiscountProducts($discountId) {
        $sql = "SELECT p.* FROM products p
                INNER JOIN discount_products dp ON p.id = dp.product_id
                WHERE dp.discount_id = :discount_id AND p.is_active = 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':discount_id', $discountId);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Get categories in discount
     */
    public function getDiscountCategories($discountId) {
        $sql = "SELECT c.* FROM categories c
                INNER JOIN discount_categories dc ON c.id = dc.category_id
                WHERE dc.discount_id = :discount_id AND c.is_active = 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':discount_id', $discountId);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Link discount to products
     */
    public function linkProducts($discountId, $productIds) {
        // First, remove existing links
        $sql = "DELETE FROM discount_products WHERE discount_id = :discount_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':discount_id', $discountId);
        $stmt->execute();

        // Then add new links
        if (!empty($productIds)) {
            $sql = "INSERT INTO discount_products (discount_id, product_id) VALUES (:discount_id, :product_id)";
            $stmt = $this->db->prepare($sql);
            
            foreach ($productIds as $productId) {
                $stmt->execute([
                    ':discount_id' => $discountId,
                    ':product_id' => $productId
                ]);
            }
        }
        
        return true;
    }

    /**
     * Link discount to categories
     */
    public function linkCategories($discountId, $categoryIds) {
        // First, remove existing links
        $sql = "DELETE FROM discount_categories WHERE discount_id = :discount_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':discount_id', $discountId);
        $stmt->execute();

        // Then add new links
        if (!empty($categoryIds)) {
            $sql = "INSERT INTO discount_categories (discount_id, category_id) VALUES (:discount_id, :category_id)";
            $stmt = $this->db->prepare($sql);
            
            foreach ($categoryIds as $categoryId) {
                $stmt->execute([
                    ':discount_id' => $discountId,
                    ':category_id' => $categoryId
                ]);
            }
        }
        
        return true;
    }

    /**
     * Link discount to user groups
     */
    public function linkUserGroups($discountId, $userGroups) {
        // First, remove existing links
        $sql = "DELETE FROM discount_user_groups WHERE discount_id = :discount_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':discount_id', $discountId);
        $stmt->execute();

        // Then add new links
        if (!empty($userGroups)) {
            $sql = "INSERT INTO discount_user_groups (discount_id, user_group) VALUES (:discount_id, :user_group)";
            $stmt = $this->db->prepare($sql);
            
            foreach ($userGroups as $userGroup) {
                $stmt->execute([
                    ':discount_id' => $discountId,
                    ':user_group' => $userGroup
                ]);
            }
        }
        
        return true;
    }
}
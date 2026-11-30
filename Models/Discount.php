<?php
namespace Models;

class Discount extends Model {
    protected $table = 'discounts';

    public function getActive() {
        $sql = "SELECT * FROM {$this->table} 
                WHERE is_active = 1 
                AND (start_date IS NULL OR start_date <= NOW())
                AND (end_date IS NULL OR end_date >= NOW())
                ORDER BY priority DESC, created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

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

    public function getWithRelations($id) {
        $discount = $this->find($id);
        if (!$discount) return null;

        $sql = "SELECT c.* FROM categories c
                INNER JOIN discount_categories dc ON c.id = dc.category_id
                WHERE dc.discount_id = :discount_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':discount_id', $id);
        $stmt->execute();
        $discount['categories'] = $stmt->fetchAll();

        $sql = "SELECT p.id, p.product_name, p.product_slug FROM products p
                INNER JOIN discount_products dp ON p.id = dp.product_id
                WHERE dp.discount_id = :discount_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':discount_id', $id);
        $stmt->execute();
        $discount['products'] = $stmt->fetchAll();

        // user_groups table removed — return empty array
        $discount['user_groups'] = [];

        return $discount;
    }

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

    public function incrementUsage($discountId) {
        $sql = "UPDATE {$this->table} SET usage_count = usage_count + 1 WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $discountId);
        return $stmt->execute();
    }

    public function recordUsage($discountId, $userId, $orderId, $discountAmount) {
        $sql = "INSERT INTO discount_usage (discount_id, user_id, order_id, discount_amount) 
                VALUES (:discount_id, :user_id, :order_id, :discount_amount)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':discount_id'     => $discountId,
            ':user_id'         => $userId,
            ':order_id'        => $orderId,
            ':discount_amount' => $discountAmount
        ]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Get the best applicable auto-apply discount for a product.
     *
     * Current discount_type values stored in DB:
     *   flat, percentage, coupon (is_auto_apply=0 so excluded),
     *   cart_shipping, cart_percentage,
     *   product, shipping
     *
     * apply_to values: all, category, product, cart
     *
     * Tier order (most specific wins):
     *   1. product  (apply_to = 'product',  linked via discount_products)
     *   2. category (apply_to = 'category', linked via discount_categories)
     *   3. all      (apply_to = 'all')
     *   4. cart     (apply_to = 'cart' — cart_shipping / cart_percentage)
     *
     * Within each tier, highest discount_value wins.
     * Coupon (is_auto_apply=0) is excluded — applied at checkout only.
     */
    public function getForProduct($productId, $categoryId = null) {

        $activeWhere = "d.is_active     = 1
                        AND d.is_auto_apply = 1
                        AND (d.start_date IS NULL OR d.start_date <= NOW())
                        AND (d.end_date   IS NULL OR d.end_date   >= NOW())";

        // ── Tier 1: product-specific ──────────────────────────────────────────
        $sql = "SELECT d.*
                FROM {$this->table} d
                INNER JOIN discount_products dp ON dp.discount_id = d.id
                WHERE {$activeWhere}
                AND   d.apply_to    = 'product'
                AND   dp.product_id = :product_id
                ORDER BY d.discount_value DESC, d.priority DESC
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':product_id', $productId, \PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch();
        if ($result) return $result;   // most specific — return immediately

        // ── Tier 2: category-specific ─────────────────────────────────────────
        if ($categoryId) {
            $sql = "SELECT d.*
                    FROM {$this->table} d
                    INNER JOIN discount_categories dc ON dc.discount_id = d.id
                    WHERE {$activeWhere}
                    AND   d.apply_to     = 'category'
                    AND   dc.category_id = :category_id
                    ORDER BY d.discount_value DESC, d.priority DESC
                    LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':category_id', $categoryId, \PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch();
            if ($result) return $result;
        }

        // ── Tier 3: all products ──────────────────────────────────────────────
        $sql = "SELECT d.*
                FROM {$this->table} d
                WHERE {$activeWhere}
                AND   d.apply_to = 'all'
                ORDER BY d.discount_value DESC, d.priority DESC
                LIMIT 1";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch();
        if ($result) return $result;

        // ── Tier 4: cart-based (shown on card as a teaser) ───────────────────
        $sql = "SELECT d.*
                FROM {$this->table} d
                WHERE {$activeWhere}
                AND   d.apply_to = 'cart'
                ORDER BY d.discount_value DESC, d.priority DESC
                LIMIT 1";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function getAllApplicableDiscounts() {
        $sql = "SELECT DISTINCT d.* FROM {$this->table} d
                WHERE d.is_active     = 1
                AND   d.is_auto_apply = 1
                AND   (d.start_date IS NULL OR d.start_date <= NOW())
                AND   (d.end_date   IS NULL OR d.end_date   >= NOW())
                ORDER BY d.priority DESC, d.discount_value DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getDiscountProducts($discountId) {
        $sql = "SELECT p.* FROM products p
                INNER JOIN discount_products dp ON p.id = dp.product_id
                WHERE dp.discount_id = :discount_id AND p.is_active = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':discount_id', $discountId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getDiscountCategories($discountId) {
        $sql = "SELECT c.* FROM categories c
                INNER JOIN discount_categories dc ON c.id = dc.category_id
                WHERE dc.discount_id = :discount_id AND c.is_active = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':discount_id', $discountId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function linkProducts($discountId, $productIds) {
        $sql = "DELETE FROM discount_products WHERE discount_id = :discount_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':discount_id', $discountId);
        $stmt->execute();
        if (!empty($productIds)) {
            $sql  = "INSERT INTO discount_products (discount_id, product_id) VALUES (:discount_id, :product_id)";
            $stmt = $this->db->prepare($sql);
            foreach ($productIds as $pid) {
                $stmt->execute([':discount_id' => $discountId, ':product_id' => $pid]);
            }
        }
        return true;
    }

    public function linkCategories($discountId, $categoryIds) {
        $sql = "DELETE FROM discount_categories WHERE discount_id = :discount_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':discount_id', $discountId);
        $stmt->execute();
        if (!empty($categoryIds)) {
            $sql  = "INSERT INTO discount_categories (discount_id, category_id) VALUES (:discount_id, :category_id)";
            $stmt = $this->db->prepare($sql);
            foreach ($categoryIds as $cid) {
                $stmt->execute([':discount_id' => $discountId, ':category_id' => $cid]);
            }
        }
        return true;
    }
}
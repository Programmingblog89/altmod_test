<?php
namespace Models;

class Category extends Model {
    protected $table = 'categories';

    /**
     * Get all active categories
     */
    public function getActive() {
        $stmt = $this->db->query(
            "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY category_name ASC"
        );
        return $stmt->fetchAll();
    }

    /**
     * Get all categories with creator info + product count.
     *
     * FIX: products.category_id does not exist — categorization now lives
     * entirely in the product_categories junction table. Count distinct
     * products via that table instead.
     */
    public function getAll() {
        $sql = "SELECT c.*,
                       u.name AS added_by_name,
                       COUNT(DISTINCT pc.product_id) AS product_count
                FROM {$this->table} c
                LEFT JOIN users u             ON c.added_by = u.id
                LEFT JOIN product_categories pc ON pc.category_id = c.id
                GROUP BY c.id
                ORDER BY c.added_date DESC";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Check if a category has any products linked to it.
     *
     * FIX: query the junction table, not a nonexistent products.category_id column.
     */
    public function hasProducts(int $categoryId): bool {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM product_categories WHERE category_id = ? LIMIT 1"
        );
        $stmt->execute([$categoryId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Count how many products belong to this category.
     *
     * FIX: query the junction table, not a nonexistent products.category_id column.
     */
    public function getProductCount(int $categoryId): int {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM product_categories WHERE category_id = ?"
        );
        $stmt->execute([$categoryId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Get top categories shown on homepage (homepage_category_display = 1)
     */
    public function getTopCategories() {
        $sql = "SELECT * FROM {$this->table}
                WHERE homepage_category_display = 1 AND is_active = 1
                ORDER BY category_name ASC";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getHomeDisplayCategories() {
        $sql = "SELECT * FROM {$this->table}
                WHERE is_category_product_display_at_home = 1
                AND is_active = 'active'
                ORDER BY category_name ASC";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

}
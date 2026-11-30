<?php
namespace Models;

class GarmentSubcategory extends Model {
    protected $table = 'garment_subcategories';

    public function getAll() {
        $sql  = "SELECT s.*, g.name as category_name
                 FROM {$this->table} s
                 LEFT JOIN garment_categories g ON s.garment_category_id = g.id
                 ORDER BY s.display_order ASC, s.name ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getActive() {
        $sql  = "SELECT s.*, g.name as category_name
                 FROM {$this->table} s
                 LEFT JOIN garment_categories g ON s.garment_category_id = g.id
                 WHERE s.is_active = 1
                 ORDER BY s.display_order ASC, s.name ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getByCategory($categoryId) {
        $sql  = "SELECT * FROM {$this->table}
                 WHERE garment_category_id = ?
                 ORDER BY display_order ASC, name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll();
    }

    public function getActiveByCategory($categoryId) {
        $sql  = "SELECT * FROM {$this->table}
                 WHERE garment_category_id = ? AND is_active = 1
                 ORDER BY display_order ASC, name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll();
    }

    /* ── Products attached to subcategory ── */

    public function getAttachedProductIds($subcategoryId) {
        $sql  = "SELECT product_id FROM garment_subcategory_products
                 WHERE garment_subcategory_id = ?
                 ORDER BY display_order ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$subcategoryId]);
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    public function syncProducts($subcategoryId, array $productIds) {
        // Remove all existing
        $sql  = "DELETE FROM garment_subcategory_products WHERE garment_subcategory_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$subcategoryId]);

        if (empty($productIds)) {
            return;
        }

        // Re-insert
        $sql  = "INSERT INTO garment_subcategory_products (garment_subcategory_id, product_id, display_order, created_at)
                 VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);

        foreach ($productIds as $order => $productId) {
            $productId = (int)$productId;
            if ($productId > 0) {
                $stmt->execute([$subcategoryId, $productId, $order, date('Y-m-d H:i:s')]);
            }
        }
    }

    public function removeAllProducts($subcategoryId) {
        $sql  = "DELETE FROM garment_subcategory_products WHERE garment_subcategory_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$subcategoryId]);
    }
}
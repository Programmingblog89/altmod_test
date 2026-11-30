<?php
namespace Models;

class ProductImage extends Model {
    protected $table = 'product_images';

    public function getByProduct($productId) {
        $sql  = "SELECT * FROM {$this->table} WHERE product_id = ? ORDER BY is_primary DESC, sort_order ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$productId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getPrimary($productId) {
        $sql  = "SELECT * FROM {$this->table} WHERE product_id = ? ORDER BY is_primary DESC LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$productId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function addImage($productId, $imagePath, $isPrimary = 0) {
        // If setting as primary, unset all others
        if ($isPrimary) {
            $this->unsetAllPrimary($productId);
        }

        $sql  = "INSERT INTO {$this->table} (product_id, image_path, is_primary, sort_order) 
                 VALUES (?, ?, ?, (SELECT COALESCE(MAX(sort_order), 0) + 1 FROM {$this->table} t2 WHERE t2.product_id = ?))";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$productId, $imagePath, $isPrimary ? 1 : 0, $productId]);
        return $this->db->lastInsertId();
    }

    public function setPrimary($id, $productId) {
        $this->unsetAllPrimary($productId);
        $sql  = "UPDATE {$this->table} SET is_primary = 1 WHERE id = ? AND product_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id, $productId]);
    }

    public function deleteImage($id, $productId) {
        // Get the path before deleting
        $sql  = "SELECT image_path FROM {$this->table} WHERE id = ? AND product_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id, $productId]);
        $image = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$image) return false;

        $sql  = "DELETE FROM {$this->table} WHERE id = ? AND product_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id, $productId]);

        return $image['image_path'];
    }

    private function unsetAllPrimary($productId) {
        $sql  = "UPDATE {$this->table} SET is_primary = 0 WHERE product_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$productId]);
    }

    public function countByProduct($productId) {
        $sql  = "SELECT COUNT(*) FROM {$this->table} WHERE product_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$productId]);
        return (int)$stmt->fetchColumn();
    }
}
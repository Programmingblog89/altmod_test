<?php
namespace Models;

class GarmentCategory extends Model {
    protected $table = 'garment_categories';

    public function getAll() {
        $sql  = "SELECT * FROM {$this->table} ORDER BY display_order ASC, name ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getActive() {
        $sql  = "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY display_order ASC, name ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getAllWithSubcategoryCount() {
        $sql  = "SELECT g.*,
                 (SELECT COUNT(*) FROM garment_subcategories s WHERE s.garment_category_id = g.id) as subcategory_count
                 FROM {$this->table} g
                 ORDER BY g.display_order ASC, g.name ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

     /* ── Get first active category with its subcategories for homepage ── */
    public function getFirstActiveWithSubcategories() {
        $sql  = "SELECT * FROM {$this->table}
                 WHERE is_active = 1
                 ORDER BY display_order ASC, name ASC
                 LIMIT 1";
        $stmt = $this->db->query($sql);
        $category = $stmt->fetch();

        if (!$category) return null;

        $sql  = "SELECT * FROM garment_subcategories
                 WHERE garment_category_id = ? AND is_active = 1
                 ORDER BY display_order ASC, name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$category['id']]);
        $category['subcategories'] = $stmt->fetchAll();

        return $category;
    }
    
}
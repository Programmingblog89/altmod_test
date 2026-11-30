<?php
// Models/CustomizationCategory.php
namespace Models;

class CustomizationCategory extends Model {
    protected $table = 'customization_categories';
    
    public function getAll() {
        $sql = "SELECT * FROM {$this->table} ORDER BY display_order ASC, category_name ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getActive() {
        $sql = "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY display_order ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getWithOptions($categoryId) {
        $sql = "SELECT c.*, 
                (SELECT COUNT(*) FROM customization_options WHERE category_id = c.id AND is_active = 1) as options_count
                FROM {$this->table} c
                WHERE c.id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $categoryId);
        $stmt->execute();
        
        return $stmt->fetch();
    }
}
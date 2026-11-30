<?php
// Models/SizeChartCategory.php
namespace Models;

class SizeChartCategory extends Model {
    protected $table = 'size_chart_categories';
    
    /**
     * Get all active categories
     */
    public function getActive() {
        $stmt = $this->db->query("SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY category_name ASC");
        return $stmt->fetchAll();
    }
    
    /**
     * Get all categories with creator info
     */
    public function getAll() {
        $sql = "SELECT sc.*, u.name as added_by_name 
                FROM {$this->table} sc
                LEFT JOIN users u ON sc.added_by = u.id
                ORDER BY sc.category_name ASC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}

?>
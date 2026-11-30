<?php
// Models/Size.php
namespace Models;

class Size extends Model {
    protected $table = 'sizes';
    
    /**
     * Get all active sizes ordered by sort_order
     */
    public function getActive() {
        $stmt = $this->db->query("SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY sort_order ASC");
        return $stmt->fetchAll();
    }
    
    /**
     * Get all sizes with creator info
     */
    public function getAll() {
        $sql = "SELECT s.*, u.name as added_by_name 
                FROM {$this->table} s
                LEFT JOIN users u ON s.added_by = u.id
                ORDER BY s.sort_order ASC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Check if size code already exists
     */
    public function sizeCodeExists($code, $excludeId = null) {
        $sql = "SELECT id FROM {$this->table} WHERE size_code = :code";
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
}
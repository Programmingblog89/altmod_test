<?php
namespace Models;

class CustomizationBanner extends Model {
    protected $table = 'customization_banners';

    public function getAll() {
        $sql  = "SELECT * FROM {$this->table} ORDER BY display_order ASC, created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getActive() {
        $sql  = "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY display_order ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Get single first active banner for homepage craft section
     */
    public function getFirstActive() {
        $sql  = "SELECT * FROM {$this->table} 
                 WHERE is_active = 1 
                 ORDER BY display_order ASC, created_at DESC 
                 LIMIT 1";
        $stmt = $this->db->query($sql);
        return $stmt->fetch();
    }
}
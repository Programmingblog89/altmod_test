<?php
// Models/NewdropBanner.php
namespace Models;

class SiteBanner extends Model {
    protected $table = 'site_banners';
    
    /**
     * Get all banners ordered by display order
     */
    public function getAll() {
        $sql = "SELECT * FROM {$this->table} ORDER BY display_order ASC, id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Get active banners only
     */
    public function getActive() {
        $sql = "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY display_order ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Create new banner
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table} 
                (banner_image, banner_url, banner_title, display_order, is_newdrop, is_active, added_by, created_at) 
                VALUES 
                (:banner_image, :banner_url, :banner_title, :display_order, :is_newdrop, :is_active, :added_by, NOW())";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);
        
        return $this->db->lastInsertId();
    }
    
    /**
     * Update banner
     */
    public function update($id, $data) {
        $sql = "UPDATE {$this->table} 
                SET banner_image = :banner_image,
                    banner_url = :banner_url,
                    banner_title = :banner_title,
                    display_order = :display_order,
                    is_newdrop = :is_newdrop,
                    is_active = :is_active,
                    updated_at = NOW()
                WHERE id = :id";
        
        $data['id'] = $id;
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute($data);
    }
    
    /**
     * Delete banner
     */
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
    
    /**
     * Find single banner
     */
    public function find($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
}
?>
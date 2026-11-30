<?php
// Models/ProductSize.php
namespace Models;

class ProductSize extends Model {
    protected $table = 'product_sizes';
    
    public function getByProduct($productId) {
        $sql = "SELECT ps.*, s.size_name, s.size_code
                FROM {$this->table} ps
                LEFT JOIN sizes s ON ps.size_id = s.id
                WHERE ps.product_id = :product_id
                ORDER BY s.sort_order ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':product_id', $productId);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    public function deleteByProduct($productId) {
        $sql = "DELETE FROM {$this->table} WHERE product_id = :product_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':product_id', $productId);
        return $stmt->execute();
    }
}

?>
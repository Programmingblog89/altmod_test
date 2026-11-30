<?php
// Models/ProductSizeChart.php
namespace Models;

class ProductSizeChart extends Model {
    protected $table = 'product_size_charts';
    
    public function getByProduct($productId) {
        $sql = "SELECT sc.*, psc.product_id
                FROM size_charts sc
                INNER JOIN {$this->table} psc ON sc.id = psc.size_chart_id
                WHERE psc.product_id = :product_id";
        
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
    
    public function linkToProduct($productId, $sizeChartId) {
        $sql = "INSERT INTO {$this->table} (product_id, size_chart_id) VALUES (:product_id, :size_chart_id)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':product_id', $productId);
        $stmt->bindParam(':size_chart_id', $sizeChartId);
        return $stmt->execute();
    }
}

?>
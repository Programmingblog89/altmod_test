<?php
// Models/SizeChart.php
namespace Models;

class SizeChart extends Model {
    protected $table = 'size_charts';
    
    /**
     * Get all active size charts
     */
    public function getActive() {
        $sql = "SELECT sc.*, c.category_name, sub.sub_category_name 
                FROM {$this->table} sc
                LEFT JOIN categories c ON sc.category_id = c.id
                LEFT JOIN sub_categories sub ON sc.subcategory_id = sub.id
                WHERE sc.is_active = 1 
                ORDER BY sc.chart_name ASC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Get all size charts with related info
     */
    public function getAll() {
        $sql = "SELECT sc.*, c.category_name, sub.sub_category_name, u.name as added_by_name 
                FROM {$this->table} sc
                LEFT JOIN categories c ON sc.category_id = c.id
                LEFT JOIN sub_categories sub ON sc.subcategory_id = sub.id
                LEFT JOIN users u ON sc.added_by = u.id
                ORDER BY sc.added_date DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Get size charts by category
     */
    public function getByCategory($categoryId) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE category_id = :category_id AND is_active = 1 
                ORDER BY chart_name ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':category_id', $categoryId);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Get size charts by subcategory
     */
    public function getBySubcategory($subcategoryId) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE subcategory_id = :subcategory_id AND is_active = 1 
                ORDER BY chart_name ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':subcategory_id', $subcategoryId);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Get size chart with measurements
     */
    public function getWithMeasurements($id) {
        $chart = $this->find($id);
        if (!$chart) {
            return null;
        }
        
        // Get category and subcategory names
        $sql = "SELECT c.category_name, sub.sub_category_name
                FROM {$this->table} sc
                LEFT JOIN categories c ON sc.category_id = c.id
                LEFT JOIN sub_categories sub ON sc.subcategory_id = sub.id
                WHERE sc.id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $details = $stmt->fetch();
        
        if ($details) {
            $chart['category_name'] = $details['category_name'];
            $chart['subcategory_name'] = $details['sub_category_name'];
        }
        
        // Get measurements
        $sql = "SELECT scm.*, s.size_name, s.size_code
                FROM size_chart_measurements scm
                LEFT JOIN sizes s ON scm.size_id = s.id
                WHERE scm.size_chart_id = :chart_id
                ORDER BY s.sort_order ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':chart_id', $id);
        $stmt->execute();
        
        $chart['measurements'] = $stmt->fetchAll();
        
        return $chart;
    }
    
    /**
     * Delete measurements for a size chart
     */
    public function deleteMeasurements($chartId) {
        $sql = "DELETE FROM size_chart_measurements WHERE size_chart_id = :chart_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':chart_id', $chartId);
        return $stmt->execute();
    }
    
    /**
     * Add measurement for a size chart
     */
    public function addMeasurement($data) {
        $sql = "INSERT INTO size_chart_measurements 
                (size_chart_id, size_id, chest, waist, hip, shoulder, sleeve, length, inseam, neck)
                VALUES (:size_chart_id, :size_id, :chest, :waist, :hip, :shoulder, :sleeve, :length, :inseam, :neck)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
}
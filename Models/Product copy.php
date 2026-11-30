<?php
namespace Models;

class Product extends Model {
    protected $table = 'products';

    /**
     * Get total count of products
     */
    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM {$this->table}");
        return $stmt->fetch()['total'];
    }

    public function getTopSelling($limit = 5) {
        $sql = "SELECT p.*, u.name as added_by_name, b.name as brand_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                COUNT(oi.id) as sales_count,
                SUM(oi.quantity) as total_quantity
                FROM {$this->table} p
                JOIN users u ON p.added_by = u.id
                LEFT JOIN designers d ON p.designed_by = d.id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN order_items oi ON p.id = oi.product_id
                WHERE p.is_active = 1
                GROUP BY p.id
                ORDER BY sales_count DESC, total_quantity DESC
                LIMIT " . intval($limit);
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getAll() {
        $sql = "SELECT p.*, 
                c.category_name, 
                sc.sub_category_name, 
                b.name as brand_name, 
                u.name as added_by_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.designer_qualification,
                d.city as designer_city,
                d.state as designer_state
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN sub_categories sc ON p.subcategory_id = sc.id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN users u ON p.added_by = u.id
                LEFT JOIN designers d ON p.designed_by = d.id
                ORDER BY p.added_date DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getActive() {
        $sql = "SELECT p.*, 
                c.category_name, 
                sc.sub_category_name, 
                b.name as brand_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.designer_qualification,
                d.city as designer_city,
                d.state as designer_state
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN sub_categories sc ON p.subcategory_id = sc.id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN designers d ON p.designed_by = d.id
                WHERE p.is_active = 1
                ORDER BY p.added_date DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function slugExists($slug, $excludeId = null) {
        $sql = "SELECT id FROM {$this->table} WHERE product_slug = :slug";
        if ($excludeId) {
            $sql .= " AND id != :exclude_id";
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':slug', $slug);
        if ($excludeId) {
            $stmt->bindParam(':exclude_id', $excludeId);
        }
        $stmt->execute();
        
        return $stmt->fetch() !== false;
    }
    
    public function generateSlug($productName, $excludeId = null) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $productName)));
        $originalSlug = $slug;
        $counter = 1;
        
        while ($this->slugExists($slug, $excludeId)) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
    
    public function getWithDetails($id) {
        // Get basic product with designer info
        $sql = "SELECT p.*, 
                c.category_name, 
                sc.sub_category_name, 
                b.name as brand_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.designer_qualification,
                d.city as designer_city,
                d.state as designer_state,
                d.photo_file as designer_photo
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN sub_categories sc ON p.subcategory_id = sc.id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN designers d ON p.designed_by = d.id
                WHERE p.id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $product = $stmt->fetch();
        
        if (!$product) {
            return null;
        }
        
        // Get images
        $sql = "SELECT * FROM product_images WHERE product_id = :product_id ORDER BY is_primary DESC, sort_order ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':product_id', $id);
        $stmt->execute();
        $product['images'] = $stmt->fetchAll();
        
        // Get sizes
        $sql = "SELECT ps.*, s.size_name, s.size_code
                FROM product_sizes ps
                LEFT JOIN sizes s ON ps.size_id = s.id
                WHERE ps.product_id = :product_id
                ORDER BY s.sort_order ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':product_id', $id);
        $stmt->execute();
        $product['sizes'] = $stmt->fetchAll();
        
        // Get size charts
        $sql = "SELECT sc.id, sc.chart_name
                FROM size_charts sc
                INNER JOIN product_size_charts psc ON sc.id = psc.size_chart_id
                WHERE psc.product_id = :product_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':product_id', $id);
        $stmt->execute();
        $product['size_charts'] = $stmt->fetchAll();
        
        return $product;
    }

    /**
     * Find product by slug
     */
    public function findBySlug($slug) {
        $sql = "SELECT p.*, 
                c.category_name, 
                sc.sub_category_name, 
                b.name as brand_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.designer_qualification,
                d.city as designer_city,
                d.state as designer_state,
                d.photo_file as designer_photo
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN sub_categories sc ON p.subcategory_id = sc.id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN designers d ON p.designed_by = d.id
                WHERE p.product_slug = :slug";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':slug', $slug);
        $stmt->execute();
        
        return $stmt->fetch();
    }

    /**
     * Get products by category
     */
    public function getByCategory($categoryId) {
        $sql = "SELECT DISTINCT p.*, 
                c.category_name, 
                sc.sub_category_name, 
                b.name as brand_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name,
                d.designer_qualification,
                d.city as designer_city,
                d.state as designer_state
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN sub_categories sc ON p.subcategory_id = sc.id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN designers d ON p.designed_by = d.id
                WHERE p.category_id = :category_id AND p.is_active = 1
                GROUP BY p.id
                ORDER BY p.added_date DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':category_id', $categoryId);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Get products by designer
     */
    public function getByDesigner($designerId) {
        $sql = "SELECT p.*, 
                c.category_name, 
                sc.sub_category_name, 
                b.name as brand_name,
                CONCAT(d.first_name, ' ', d.last_name) as designer_name
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN sub_categories sc ON p.subcategory_id = sc.id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN designers d ON p.designed_by = d.id
                WHERE p.designed_by = :designer_id AND p.is_active = 1
                ORDER BY p.added_date DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['designer_id' => $designerId]);
        
        return $stmt->fetchAll();
    }

    /**
     * Update product stock
     */
    public function updateStock($productId, $quantity) {
        $sql = "UPDATE {$this->table} SET stock = stock + ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$quantity, $productId]);
    }
}
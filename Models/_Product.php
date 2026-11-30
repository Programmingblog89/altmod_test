<?php
// Models/Product.php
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
    
    /**
     * Get products by designer ID
     */
    public function getByDesigner($designerId) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE designer_id = ? ORDER BY created_at DESC");
        $stmt->execute([$designerId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get only active products
     */
    public function getActive() {
        $stmt = $this->db->query("SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
    
    /**
     * Get product with designer information
     */
    public function getWithDesigner($id) {
        $sql = "SELECT p.*, u.name as designer_name, u.email as designer_email 
                FROM {$this->table} p 
                JOIN users u ON p.designer_id = u.id 
                WHERE p.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Get all products with designer names
     */
    public function getAllWithDesigners() {
        $sql = "SELECT p.*, u.name as designer_name 
                FROM {$this->table} p 
                JOIN users u ON p.designer_id = u.id 
                ORDER BY p.created_at DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Search products by keyword
     */
    public function search($keyword) {
        $sql = "SELECT p.*, u.name as designer_name 
                FROM {$this->table} p
                JOIN users u ON p.designer_id = u.id
                WHERE (p.name LIKE ? OR p.description LIKE ?) 
                AND p.status = 'active'
                ORDER BY p.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $searchTerm = "%$keyword%";
        $stmt->execute([$searchTerm, $searchTerm]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get filtered products with pagination
     */
    public function getFiltered($filters = []) {
        $sql = "SELECT p.*, u.name as designer_name 
                FROM {$this->table} p 
                JOIN users u ON p.designer_id = u.id 
                WHERE 1=1";
        
        $params = [];
        
        // Category filter
        if (!empty($filters['category'])) {
            $sql .= " AND p.category = ?";
            $params[] = $filters['category'];
        }
        
        // Status filter
        if (!empty($filters['status'])) {
            $sql .= " AND p.status = ?";
            $params[] = $filters['status'];
        } else {
            $sql .= " AND p.status = 'active'";
        }
        
        // Price range filter
        if (!empty($filters['price_range'])) {
            if (strpos($filters['price_range'], '+') !== false) {
                $min = (int)str_replace('+', '', $filters['price_range']);
                $sql .= " AND p.price >= ?";
                $params[] = $min;
            } else {
                list($min, $max) = explode('-', $filters['price_range']);
                $sql .= " AND p.price BETWEEN ? AND ?";
                $params[] = $min;
                $params[] = $max;
            }
        }
        
        // Search filter
        if (!empty($filters['search'])) {
            $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
            $searchTerm = "%{$filters['search']}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        // Order by
        $sql .= " ORDER BY p.created_at DESC";
        
        // Pagination - FIXED
        if (isset($filters['limit'])) {
            $sql .= " LIMIT " . intval($filters['limit']) . " OFFSET " . intval($filters['offset'] ?? 0);
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Get filtered products count
     */
    public function getFilteredCount($filters = []) {
        $sql = "SELECT COUNT(*) as total 
                FROM {$this->table} p 
                WHERE p.status = 'active'";
        
        $params = [];
        
        if (!empty($filters['category'])) {
            $sql .= " AND p.category = ?";
            $params[] = $filters['category'];
        }
        
        if (!empty($filters['price_range'])) {
            if (strpos($filters['price_range'], '+') !== false) {
                $min = (int)str_replace('+', '', $filters['price_range']);
                $sql .= " AND p.price >= ?";
                $params[] = $min;
            } else {
                list($min, $max) = explode('-', $filters['price_range']);
                $sql .= " AND p.price BETWEEN ? AND ?";
                $params[] = $min;
                $params[] = $max;
            }
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
            $searchTerm = "%{$filters['search']}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result['total'];
    }
    
    /**
     * Get related products by category - FIXED
     */
    public function getRelated($excludeId, $category, $limit = 4) {
        $sql = "SELECT p.*, u.name as designer_name 
                FROM {$this->table} p 
                JOIN users u ON p.designer_id = u.id 
                WHERE p.id != ? 
                AND p.category = ? 
                AND p.status = 'active' 
                ORDER BY RAND() 
                LIMIT " . intval($limit);
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$excludeId, $category]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get top selling products - FIXED
     */
    public function getTopSelling($limit = 5) {
        $sql = "SELECT p.*, u.name as designer_name,
                COUNT(oi.id) as sales_count,
                SUM(oi.quantity) as total_quantity
                FROM {$this->table} p
                JOIN users u ON p.designer_id = u.id
                LEFT JOIN order_items oi ON p.id = oi.product_id
                WHERE p.status = 'active'
                GROUP BY p.id
                ORDER BY sales_count DESC, total_quantity DESC
                LIMIT " . intval($limit);
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Search with autocomplete - FIXED
     */
    public function searchAutocomplete($keyword, $limit = 5) {
        $sql = "SELECT id, name, image, price 
                FROM {$this->table} 
                WHERE (name LIKE ? OR description LIKE ?) 
                AND status = 'active' 
                LIMIT " . intval($limit);
        
        $stmt = $this->db->prepare($sql);
        $searchTerm = "%$keyword%";
        $stmt->execute([$searchTerm, $searchTerm]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get products by category - FIXED
     */
    public function getByCategory($category, $limit = null) {
        $sql = "SELECT p.*, u.name as designer_name 
                FROM {$this->table} p 
                JOIN users u ON p.designer_id = u.id 
                WHERE p.category = ? AND p.status = 'active' 
                ORDER BY p.created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT " . intval($limit);
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$category]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get all categories
     */
    public function getCategories() {
        $sql = "SELECT DISTINCT category FROM {$this->table} WHERE status = 'active' ORDER BY category ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }
    
    /**
     * Update product status
     */
    public function updateStatus($id, $status) {
        return $this->update($id, ['status' => $status]);
    }
}
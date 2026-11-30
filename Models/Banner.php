<?php
namespace Models;

class Banner extends Model {
    protected $table = 'banners';
    
    /**
     * Get all active banners for homepage slider
     */
    public function getActiveForHomepage() {
        $sql = "SELECT b.*, 
                       d.discount_name, d.discount_code, d.discount_type, d.discount_value, d.apply_to,
                       c.category_name,
                       p.product_name, p.product_slug
                FROM {$this->table} b
                LEFT JOIN discounts d ON b.link_type = 'discount' AND b.link_id = d.id AND d.is_active = 1
                LEFT JOIN categories c ON b.link_type = 'category' AND b.link_id = c.id AND c.is_active = 1
                LEFT JOIN products p ON b.link_type = 'product' AND b.link_id = p.id AND p.is_active = 1
                WHERE b.is_active = 1
                AND b.show_on_homepage = 1
                AND (b.start_date IS NULL OR b.start_date <= NOW())
                AND (b.end_date IS NULL OR b.end_date >= NOW())
                ORDER BY b.display_order ASC, b.created_at DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Get active banners for product listing page (show_on_product_page = 1)
     */
    public function getForProductPage() {
        $sql = "SELECT b.*, 
                       d.discount_name, d.discount_code, d.discount_type, d.discount_value, d.apply_to,
                       c.category_name,
                       p.product_name, p.product_slug
                FROM {$this->table} b
                LEFT JOIN discounts d ON b.link_type = 'discount' AND b.link_id = d.id AND d.is_active = 1
                LEFT JOIN categories c ON b.link_type = 'category' AND b.link_id = c.id AND c.is_active = 1
                LEFT JOIN products p ON b.link_type = 'product' AND b.link_id = p.id AND p.is_active = 1
                WHERE b.is_active = 1
                AND b.show_on_product_page = 1
                AND (b.start_date IS NULL OR b.start_date <= NOW())
                AND (b.end_date IS NULL OR b.end_date >= NOW())
                ORDER BY b.display_order ASC, b.created_at DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Get all banners for admin with details
     */
    public function getAllForAdmin() {
        $sql = "SELECT b.*, 
                       u.name as created_by_name,
                       CASE 
                           WHEN b.link_type = 'discount' THEN CONCAT(d.discount_name, ' (', d.discount_type, ')')
                           WHEN b.link_type = 'category' THEN c.category_name
                           WHEN b.link_type = 'product' THEN p.product_name
                           WHEN b.link_type = 'external' THEN b.link_url
                           WHEN b.link_type = 'page' THEN b.link_url
                           ELSE 'No Link'
                       END as linked_item_name
                FROM {$this->table} b
                LEFT JOIN users u ON b.created_by = u.id
                LEFT JOIN discounts d ON b.link_type = 'discount' AND b.link_id = d.id
                LEFT JOIN categories c ON b.link_type = 'category' AND b.link_id = c.id
                LEFT JOIN products p ON b.link_type = 'product' AND b.link_id = p.id
                ORDER BY b.display_order ASC, b.created_at DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Get banner by ID with related data
     */
    public function findWithRelations($id) {
        $sql = "SELECT b.*,
                       d.discount_name, d.discount_code, d.discount_type, d.discount_value, d.apply_to,
                       c.category_name,
                       p.product_name, p.product_slug
                FROM {$this->table} b
                LEFT JOIN discounts d ON b.link_type = 'discount' AND b.link_id = d.id
                LEFT JOIN categories c ON b.link_type = 'category' AND b.link_id = c.id
                LEFT JOIN products p ON b.link_type = 'product' AND b.link_id = p.id
                WHERE b.id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Create new banner
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table} 
                (banner_title, banner_subtitle, banner_image, banner_image_mobile,
                 link_type, link_id, link_url, button_text,
                 text_position, text_color, button_color,
                 display_order, is_active, show_on_mobile, show_on_desktop,
                 show_on_product_page, show_on_homepage, show_on_newdroppage,
                 start_date, end_date, created_by) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            $data['banner_title'],
            $data['banner_subtitle'] ?? null,
            $data['banner_image'],
            $data['banner_image_mobile'] ?? null,
            $data['link_type'],
            $data['link_id'] ?? null,
            $data['link_url'] ?? null,
            $data['button_text'] ?? null,
            $data['text_position'] ?? 'center',
            $data['text_color'] ?? '#FFFFFF',
            $data['button_color'] ?? '#007bff',
            $data['display_order'] ?? 0,
            $data['is_active'] ?? 1,
            $data['show_on_mobile'] ?? 1,
            $data['show_on_desktop'] ?? 1,
            $data['show_on_product_page'] ?? 1,
            $data['show_on_homepage'] ?? 1,
            $data['show_on_newdroppage'] ?? 1,
            $data['start_date'] ?? null,
            $data['end_date'] ?? null,
            $data['created_by']
        ]);
        
        return $result ? $this->db->lastInsertId() : false;
    }
    
    /**
     * Update banner
     */
    public function update($id, $data) {
        $setClauses = [];
        $params = [];
        
        $allowedFields = [
            'banner_title', 'banner_subtitle', 'banner_image', 'banner_image_mobile',
            'link_type', 'link_id', 'link_url', 'button_text',
            'text_position', 'text_color', 'button_color',
            'display_order', 'is_active', 'show_on_mobile', 'show_on_desktop',
            'show_on_product_page', 'show_on_homepage', 'show_on_newdroppage',
            'start_date', 'end_date'
        ];
        
        foreach ($allowedFields as $field) {
            if (array_key_exists($field, $data)) {
                $setClauses[] = "`$field` = ?";
                $params[] = $data[$field];
            }
        }
        
        if (empty($setClauses)) {
            return false;
        }
        
        $params[] = $id;
        $sql = "UPDATE {$this->table} SET " . implode(', ', $setClauses) . " WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    
    /**
     * Delete banner and its images
     */
    public function delete($id) {
        $banner = $this->find($id);
        
        if ($banner) {
            // Delete desktop image
            if (!empty($banner['banner_image'])) {
                $imagePath = BASE_PATH . '/public/images/banners/' . $banner['banner_image'];
                if (file_exists($imagePath)) {
                    @unlink($imagePath);
                }
            }
            
            // Delete mobile image
            if (!empty($banner['banner_image_mobile'])) {
                $mobileImagePath = BASE_PATH . '/public/images/banners/' . $banner['banner_image_mobile'];
                if (file_exists($mobileImagePath)) {
                    @unlink($mobileImagePath);
                }
            }
        }
        
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
    
    /**
     * Get banner link URL
     * FIXED: Check apply_to='all' FIRST before checking categories
     */
    public function getBannerLink($banner) {
        switch ($banner['link_type']) {
            case 'discount':
                if (!empty($banner['link_id']) && !empty($banner['discount_value'])) {
                    $percentage = intval($banner['discount_value']);
                    
                    // CASE 1: Discount applies to ALL products (CHECK THIS FIRST!)
                    if (empty($banner['apply_to']) || $banner['apply_to'] === 'all') {
                        // Simple percentage filter for all products
                        return BASE_URL . '/product?discount%5B%5D=' . $percentage . '&sort=relevance';
                    }
                    
                    // CASE 2: Discount applies to SPECIFIC CATEGORIES
                    elseif ($banner['apply_to'] === 'category') {
                        // Get the categories this discount applies to
                        $discountModel = new \Models\Discount();
                        $categories = $discountModel->getDiscountCategories($banner['link_id']);
                        
                        if (!empty($categories)) {
                            // Build URL with category filters
                            $categoryIds = array_map(function($cat) {
                                return 'categories[]=' . $cat['id'];
                            }, $categories);
                            
                            return BASE_URL . '/product?' . implode('&', $categoryIds) . 
                                   '&discount%5B%5D=' . $percentage . '&sort=relevance';
                        }
                    }
                    
                    // CASE 3: Discount applies to SPECIFIC PRODUCTS
                    elseif ($banner['apply_to'] === 'product') {
                        // Use percentage filter (specific products already have discount)
                        return BASE_URL . '/product?discount%5B%5D=' . $percentage . '&sort=relevance';
                    }
                }
                
                // Fallback
                return BASE_URL . '/product';
                
            case 'product':
                // Link to specific product page
                if (!empty($banner['product_slug'])) {
                    return BASE_URL . '/product/' . $banner['product_slug'];
                } elseif (!empty($banner['link_id'])) {
                    $productModel = new \Models\Product();
                    $product = $productModel->find($banner['link_id']);
                    if ($product && !empty($product['product_slug'])) {
                        return BASE_URL . '/product/' . $product['product_slug'];
                    }
                }
                return BASE_URL . '/product';
                
            case 'category':
                // Link to products page with category filter
                if (!empty($banner['link_id'])) {
                    return BASE_URL . '/product?categories[]=' . $banner['link_id'];
                }
                return BASE_URL . '/product';
                
            case 'external':
                return $banner['link_url'] ?? '#';
                
            case 'page':
                $url = $banner['link_url'] ?? '#';
                if ($url !== '#' && strpos($url, 'http') !== 0) {
                    return BASE_URL . $url;
                }
                return $url;
                
            case 'none':
            default:
                return '#';
        }
    }


    /**
     * Get active banners for new drop page (show_on_newdroppage = 1)
     */
    public function getForNewDropPage() {
        $sql = "SELECT b.*, 
                       d.discount_name, d.discount_code, d.discount_type, d.discount_value, d.apply_to,
                       c.category_name,
                       p.product_name, p.product_slug
                FROM {$this->table} b
                LEFT JOIN discounts d ON b.link_type = 'discount' AND b.link_id = d.id AND d.is_active = 1
                LEFT JOIN categories c ON b.link_type = 'category' AND b.link_id = c.id AND c.is_active = 1
                LEFT JOIN products p ON b.link_type = 'product' AND b.link_id = p.id AND p.is_active = 1
                WHERE b.is_active = 1
                AND b.show_on_newdroppage = 1
                AND (b.start_date IS NULL OR b.start_date <= NOW())
                AND (b.end_date IS NULL OR b.end_date >= NOW())
                ORDER BY b.display_order ASC, b.created_at DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Toggle active status
     */
    public function toggleStatus($id) {
        $sql = "UPDATE {$this->table} SET is_active = NOT is_active WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}
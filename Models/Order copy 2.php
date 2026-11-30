<?php
// Models/Order.php
namespace Models;

class Order extends Model {
    protected $table = 'orders';
    
    /**
     * Create new order with order items
     */
    public function createOrder($orderData, $orderItems) {
        try {
            $this->db->beginTransaction();
            
            // Generate unique order number
            $orderData['order_number'] = $this->generateOrderNumber();
            $orderData['created_at'] = date('Y-m-d H:i:s');
            $orderData['updated_at'] = date('Y-m-d H:i:s');
            
            // Insert order
            $orderId = $this->create($orderData);
            
            if (!$orderId) {
                throw new \Exception('Failed to create order');
            }
            
            // Insert order items
            foreach ($orderItems as $item) {
                $itemData = [
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'size_id' => $item['size_id'],
                    'product_name' => $item['product_name'],
                    'size_name' => $item['size_name'] ?? null,
                    'quantity' => $item['quantity'],
                    'base_price' => $item['base_price'],
                    'discount_amount' => $item['discount_amount'],
                    'final_price' => $item['final_price'],
                    'subtotal' => $item['final_price'] * $item['quantity'],
                    'created_at' => date('Y-m-d H:i:s')
                ];
                
                $sql = "INSERT INTO order_items (order_id, product_id, size_id, product_name, size_name, 
                        quantity, base_price, discount_amount, final_price, subtotal, created_at) 
                        VALUES (:order_id, :product_id, :size_id, :product_name, :size_name, 
                        :quantity, :base_price, :discount_amount, :final_price, :subtotal, :created_at)";
                
                $stmt = $this->db->prepare($sql);
                $stmt->execute($itemData);
            }
            
            $this->db->commit();
            return $orderId;
            
        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log('Order creation failed: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Generate unique order number
     */
    private function generateOrderNumber() {
        $prefix = 'ORD';
        $timestamp = date('YmdHis');
        $random = str_pad(mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);
        return $prefix . $timestamp . $random;
    }
    
    /**
     * Get order by ID with items
     */
    public function getOrderWithItems($orderId) {
        // Get order
        $order = $this->find($orderId);
        
        if (!$order) {
            return null;
        }
        
        // Get order items
        $sql = "SELECT oi.*, p.product_slug, pi.image_path
                FROM order_items oi
                LEFT JOIN products p ON oi.product_id = p.id
                LEFT JOIN product_images pi ON (p.id = pi.product_id AND pi.is_primary = 1)
                WHERE oi.order_id = ?
                ORDER BY oi.id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderId]);
        $order['items'] = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        return $order;
    }
    
    /**
     * Get order by order number
     */
    public function getByOrderNumber($orderNumber) {
        $sql = "SELECT * FROM {$this->table} WHERE order_number = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderNumber]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Get all orders for a user
     */
    public function getUserOrders($userId, $limit = null, $offset = 0) {
        $sql = "SELECT o.*, 
                       COUNT(oi.id) as total_items,
                       COUNT(oi.id) as item_count
                FROM {$this->table} o
                LEFT JOIN order_items oi ON o.id = oi.order_id
                WHERE o.user_id = ?
                GROUP BY o.id
                ORDER BY o.created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$userId, $limit, $offset]);
        } else {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$userId]);
        }
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Get order by ID with full details
     */
    public function getOrderDetails($orderId) {
        $sql = "SELECT o.*, 
                       u.name as customer_name,
                       u.email as customer_email,
                       u.phone as customer_mobile
                FROM {$this->table} o
                LEFT JOIN users u ON o.user_id = u.id
                WHERE o.id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderId]);
        $order = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if ($order) {
            // Get order items
            $sql = "SELECT oi.*, p.product_slug, pi.image_path
                    FROM order_items oi
                    LEFT JOIN products p ON oi.product_id = p.id
                    LEFT JOIN product_images pi ON (p.id = pi.product_id AND pi.is_primary = 1)
                    WHERE oi.order_id = ?
                    ORDER BY oi.id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$orderId]);
            $order['items'] = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }
        
        return $order;
    }
    
    /**
     * Get recent orders
     */
    public function getRecent($limit = 10) {
        $sql = "SELECT o.*, 
                    u.name as customer_name,
                    COUNT(oi.id) as total_items
                FROM {$this->table} o
                LEFT JOIN users u ON o.user_id = u.id
                LEFT JOIN order_items oi ON o.id = oi.order_id
                GROUP BY o.id
                ORDER BY o.created_at DESC
                LIMIT ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Get recent orders (alias for compatibility)
     */
    public function getRecentOrders($limit = 10) {
        return $this->getRecent($limit);
    }
    
    /**
     * Get orders by status
     */
    public function getOrdersByStatus($status) {
        $sql = "SELECT o.*, 
                       u.name as customer_name,
                       COUNT(oi.id) as total_items
                FROM {$this->table} o
                LEFT JOIN users u ON o.user_id = u.id
                LEFT JOIN order_items oi ON o.id = oi.order_id
                WHERE o.order_status = ?
                GROUP BY o.id
                ORDER BY o.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$status]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Update order status
     */
    public function updateStatus($orderId, $status, $notes = null) {
        $data = [
            'order_status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($notes) {
            $data['admin_notes'] = $notes;
        }
        
        // Update specific status dates
        if ($status === 'confirmed') {
            $data['confirmed_at'] = date('Y-m-d H:i:s');
        } elseif ($status === 'shipped') {
            $data['shipped_at'] = date('Y-m-d H:i:s');
        } elseif ($status === 'delivered') {
            $data['delivered_at'] = date('Y-m-d H:i:s');
        } elseif ($status === 'cancelled') {
            $data['cancelled_at'] = date('Y-m-d H:i:s');
        }
        
        return $this->update($orderId, $data);
    }
    
    /**
     * Update order status (alias for compatibility)
     */
    public function updateOrderStatus($orderId, $status) {
        return $this->updateStatus($orderId, $status);
    }
    
    /**
     * Update payment status
     */
    public function updatePaymentStatus($orderId, $status, $transactionId = null) {
        $data = [
            'payment_status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($transactionId) {
            $data['transaction_id'] = $transactionId;
        }
        
        if ($status === 'paid') {
            $data['paid_at'] = date('Y-m-d H:i:s');
        }
        
        return $this->update($orderId, $data);
    }
    
    /**
     * Get order statistics
     */
    public function getOrderStats($userId = null) {
        $whereClause = $userId ? "WHERE user_id = ?" : "";
        
        $sql = "SELECT 
                    COUNT(*) as total_orders,
                    SUM(CASE WHEN order_status = 'pending' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN order_status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
                    SUM(CASE WHEN order_status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
                    SUM(CASE WHEN order_status = 'confirmed' THEN 1 ELSE 0 END) as confirmed_orders,
                    SUM(CASE WHEN order_status = 'processing' THEN 1 ELSE 0 END) as processing,
                    SUM(CASE WHEN order_status = 'shipped' THEN 1 ELSE 0 END) as shipped,
                    SUM(CASE WHEN order_status = 'shipped' THEN 1 ELSE 0 END) as shipped_orders,
                    SUM(CASE WHEN order_status = 'delivered' THEN 1 ELSE 0 END) as delivered,
                    SUM(CASE WHEN order_status = 'delivered' THEN 1 ELSE 0 END) as delivered_orders,
                    SUM(CASE WHEN order_status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
                    SUM(CASE WHEN order_status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_orders,
                    SUM(total_amount) as total_revenue,
                    AVG(total_amount) as average_order_value
                FROM {$this->table}
                {$whereClause}";
        
        $stmt = $this->db->prepare($sql);
        if ($userId) {
            $stmt->execute([$userId]);
        } else {
            $stmt->execute();
        }
        
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Count total orders
     */
    public function count() {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }
    
    /**
     * Count orders by status
     */
    public function countByStatus($status) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE order_status = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$status]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }
    
    /**
     * Get total revenue
     */
    public function getTotalRevenue() {
        $sql = "SELECT SUM(total_amount) as revenue FROM {$this->table} WHERE payment_status = 'paid'";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result['revenue'] ?? 0;
    }
    
    /**
     * Get today's orders count
     */
    public function getTodayOrders() {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE DATE(created_at) = CURDATE()";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }
    
    /**
     * Get today's revenue
     */
    public function getTodayRevenue() {
        $sql = "SELECT SUM(total_amount) as revenue FROM {$this->table} 
                WHERE DATE(created_at) = CURDATE() AND payment_status = 'paid'";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result['revenue'] ?? 0;
    }
    
    /**
     * Get monthly sales for chart
     */
    public function getMonthlySales() {
        $sql = "SELECT 
                    DATE_FORMAT(created_at, '%Y-%m') as month,
                    COUNT(*) as total_orders,
                    SUM(total_amount) as revenue
                FROM {$this->table}
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
                GROUP BY DATE_FORMAT(created_at, '%Y-%m')
                ORDER BY month ASC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Cancel order
     */
    public function cancelOrder($orderId, $reason = null) {
        $data = [
            'order_status' => 'cancelled',
            'cancelled_at' => date('Y-m-d H:i:s'),
            'cancellation_reason' => $reason,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        return $this->update($orderId, $data);
    }
    
    /**
     * Check if user can cancel order
     */
    public function canCancel($orderId, $userId) {
        $order = $this->find($orderId);
        
        if (!$order || $order['user_id'] != $userId) {
            return false;
        }
        
        // Can only cancel if pending or confirmed
        return in_array($order['order_status'], ['pending', 'confirmed']);
    }
}
?>
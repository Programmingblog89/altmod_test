<?php
// Models/Order.php
namespace Models;

class Order extends Model {
    protected $table = 'orders';
    
    /**
     * Get total count of orders
     */
    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM {$this->table}");
        return $stmt->fetch()['total'];
    }
    
    /**
     * Count orders by status
     */
    public function countByStatus($status) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE status = ?");
        $stmt->execute([$status]);
        return $stmt->fetch()['total'];
    }
    
    /**
     * Get total revenue from completed orders
     */
    public function getTotalRevenue() {
        $stmt = $this->db->query("SELECT SUM(total_amount) as total FROM {$this->table} WHERE status = 'completed'");
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
    
    /**
     * Get today's orders count
     */
    public function getTodayOrders() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM {$this->table} WHERE DATE(created_at) = CURDATE()");
        return $stmt->fetch()['total'];
    }
    
    /**
     * Get today's revenue
     */
    public function getTodayRevenue() {
        $stmt = $this->db->query("SELECT SUM(total_amount) as total FROM {$this->table} WHERE DATE(created_at) = CURDATE() AND status = 'completed'");
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
    
    /**
     * Get recent orders with customer info - FIXED
     */
    public function getRecent($limit = 5) {
        $sql = "SELECT o.*, u.name as customer_name, u.email as customer_email,
                (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as items_count
                FROM {$this->table} o 
                JOIN users u ON o.user_id = u.id 
                ORDER BY o.created_at DESC 
                LIMIT " . intval($limit);
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Get monthly sales data for charts
     */
    public function getMonthlySales() {
        $sql = "SELECT 
                    DATE_FORMAT(created_at, '%b %Y') as month,
                    SUM(total_amount) as total,
                    COUNT(*) as order_count
                FROM {$this->table}
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
                AND status = 'completed'
                GROUP BY YEAR(created_at), MONTH(created_at)
                ORDER BY created_at ASC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Get all orders with customer information
     */
    public function getAllWithCustomers() {
        $sql = "SELECT o.*, 
                       u.name as customer_name, 
                       u.email as customer_email,
                       (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as items_count,
                       'pending' as payment_status
                FROM {$this->table} o
                JOIN users u ON o.user_id = u.id
                ORDER BY o.created_at DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Get order with full details
     */
    public function getWithDetails($id) {
        $sql = "SELECT o.*, 
                       u.name as customer_name, 
                       u.email as customer_email,
                       u.phone as customer_phone,
                       u.created_at as customer_created_at,
                       (SELECT COUNT(*) FROM orders WHERE user_id = u.id) as customer_total_orders
                FROM {$this->table} o
                JOIN users u ON o.user_id = u.id
                WHERE o.id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $order = $stmt->fetch();
        
        if ($order) {
            // Get order items
            $order['items'] = $this->getOrderItems($id);
            
            // Get order timeline
            $order['timeline'] = $this->getOrderTimeline($id);
            
            // Calculate breakdown
            $order['subtotal'] = 0;
            foreach ($order['items'] as $item) {
                $order['subtotal'] += $item['price'] * $item['quantity'];
            }
            $order['shipping'] = 10.00;
            $order['tax'] = $order['subtotal'] * 0.1;
        }
        
        return $order;
    }
    
    /**
     * Get order items with product details
     */
    public function getOrderItems($orderId) {
        $sql = "SELECT oi.*, 
                       p.name as product_name, 
                       p.image, 
                       u.name as designer_name
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                JOIN users u ON p.designer_id = u.id
                WHERE oi.order_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get order timeline/history
     */
    public function getOrderTimeline($orderId) {
        $order = $this->find($orderId);
        
        if (!$order) {
            return [];
        }
        
        $timeline = [
            [
                'title' => 'Order Placed',
                'description' => 'Order has been successfully placed',
                'type' => 'success',
                'created_at' => $order['created_at']
            ]
        ];
        
        if ($order['status'] === 'processing' || $order['status'] === 'completed') {
            $timeline[] = [
                'title' => 'Order Processing',
                'description' => 'Order is being processed',
                'type' => 'info',
                'created_at' => $order['updated_at']
            ];
        }
        
        if ($order['status'] === 'completed') {
            $timeline[] = [
                'title' => 'Order Completed',
                'description' => 'Order has been delivered',
                'type' => 'success',
                'created_at' => $order['updated_at']
            ];
        }
        
        if ($order['status'] === 'cancelled') {
            $timeline[] = [
                'title' => 'Order Cancelled',
                'description' => 'Order has been cancelled',
                'type' => 'danger',
                'created_at' => $order['updated_at']
            ];
        }
        
        return $timeline;
    }
    
    /**
     * Get orders by user
     */
    public function getByUser($userId) {
        $sql = "SELECT o.*, 
                (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as items_count
                FROM {$this->table} o
                WHERE o.user_id = ?
                ORDER BY o.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get order statistics
     */
    public function getStats() {
        return [
            'total' => $this->count(),
            'pending' => $this->countByStatus('pending'),
            'processing' => $this->countByStatus('processing'),
            'completed' => $this->countByStatus('completed'),
            'cancelled' => $this->countByStatus('cancelled')
        ];
    }
    
    /**
     * Create order with items
     */
    public function createWithItems($orderData, $items) {
        try {
            $this->db->beginTransaction();
            
            // Create order
            $orderId = $this->create($orderData);
            
            // Create order items
            foreach ($items as $item) {
                $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                        VALUES (?, ?, ?, ?)";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([
                    $orderId,
                    $item['product_id'],
                    $item['quantity'],
                    $item['price']
                ]);
            }
            
            $this->db->commit();
            return $orderId;
            
        } catch (\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
    
    /**
     * Update order status
     */
    public function updateStatus($id, $status) {
        $data = [
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        return $this->update($id, $data);
    }
    
    /**
     * Get weekly sales comparison
     */
    public function getWeeklySales() {
        $sql = "SELECT 
                    SUM(CASE WHEN WEEK(created_at) = WEEK(NOW()) THEN total_amount ELSE 0 END) as this_week,
                    SUM(CASE WHEN WEEK(created_at) = WEEK(NOW()) - 1 THEN total_amount ELSE 0 END) as last_week
                FROM {$this->table}
                WHERE status = 'completed'
                AND created_at >= DATE_SUB(NOW(), INTERVAL 2 WEEK)";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetch();
    }
}
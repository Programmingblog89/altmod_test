<?php
namespace Models;

class OrderItem extends Model {
    protected $table = 'order_items';

    // =========================================================================
    // YOUR ORIGINAL METHODS — unchanged
    // =========================================================================

    /**
     * Get all items for an order
     */
    public function getOrderItems($orderId) {
        $sql = "SELECT oi.*, 
                       p.product_name,
                       p.product_slug,
                       pi.image_path as product_image,
                       s.size_name,
                       s.size_code
                FROM {$this->table} oi
                INNER JOIN products p ON oi.product_id = p.id
                LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                LEFT JOIN sizes s ON oi.size_id = s.id
                WHERE oi.order_id = ?
                ORDER BY oi.created_at";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get order item by ID
     */
    public function getOrderItemDetails($itemId) {
        $sql = "SELECT oi.*, 
                       p.product_name,
                       p.product_slug,
                       p.product_price,
                       pi.image_path as product_image,
                       s.size_name,
                       o.order_number,
                       o.order_status
                FROM {$this->table} oi
                INNER JOIN products p ON oi.product_id = p.id
                INNER JOIN orders o ON oi.order_id = o.id
                LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                LEFT JOIN sizes s ON oi.size_id = s.id
                WHERE oi.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$itemId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Get total items count for an order
     */
    public function getOrderItemCount($orderId) {
        $sql = "SELECT SUM(quantity) as total FROM {$this->table} WHERE order_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    /**
     * Get best selling products
     */
    public function getBestSellingProducts($limit = 10) {
        $sql = "SELECT p.id,
                       p.product_name,
                       p.product_slug,
                       pi.image_path as product_image,
                       SUM(oi.quantity) as total_sold,
                       SUM(oi.subtotal) as total_revenue
                FROM {$this->table} oi
                INNER JOIN products p ON oi.product_id = p.id
                LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                INNER JOIN orders o ON oi.order_id = o.id
                WHERE o.order_status NOT IN ('cancelled', 'returned')
                GROUP BY p.id
                ORDER BY total_sold DESC
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$limit]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // =========================================================================
    // NEW METHODS — Designer Order Management
    // =========================================================================

    /**
     * Create one order item when customer places an order.
     * Call once per product in cart AFTER inserting into orders table.
     *
     * Required $data keys:
     *   order_id, product_id, designer_id, size_id (nullable),
     *   product_name, size_name (nullable),
     *   quantity, unit_price, price_adjustment, discount_amount,
     *   item_total, subtotal,
     *   commission_percentage (default 25),
     *   commission_amount, designer_payout
     */
    public function createItem(array $data) {
        $data['item_status'] = 'pending';
        $data['created_at']  = date('Y-m-d H:i:s');
        $data['updated_at']  = date('Y-m-d H:i:s');
        return $this->create($data);
    }

    /**
     * Update item_status with automatic timestamp fields.
     * Used by designer to progress item through production pipeline.
     *
     * Designer-allowed transitions:
     *   pending -> confirmed -> production_started -> quality_check -> packed -> shipped
     * Admin/system sets: delivered, cancelled, returned
     *
     * @param int    $id          order_items.id
     * @param int    $designerId  must match item's designer_id (ownership check)
     * @param string $newStatus
     * @param array  $extraFields courier_name, tracking_number, expected_delivery, cancel_reason
     */
    public function updateStatus($id, $designerId, $newStatus, array $extraFields = []) {
        $allowed = [
            'pending', 'confirmed', 'production_started',
            'quality_check', 'packed', 'shipped',
            'delivered', 'cancelled', 'returned'
        ];

        if (!in_array($newStatus, $allowed)) return false;

        $setClauses = ['`item_status` = ?'];
        $params     = [$newStatus];

        // Auto-set timestamp columns per status
        $timestampMap = [
            'production_started' => 'production_started_at',
            'quality_check'      => 'quality_checked_at',
            'packed'             => 'packed_at',
            'shipped'            => 'shipped_at',
            'delivered'          => 'delivered_at',
            'cancelled'          => 'cancelled_at',
        ];

        if (isset($timestampMap[$newStatus])) {
            $setClauses[] = "`{$timestampMap[$newStatus]}` = NOW()";
        }

        // Optional extra columns
        $extraAllowed = ['courier_name', 'tracking_number', 'expected_delivery', 'cancel_reason'];
        foreach ($extraAllowed as $col) {
            if (array_key_exists($col, $extraFields)) {
                $setClauses[] = "`{$col}` = ?";
                $params[]     = $extraFields[$col];
            }
        }

        $setClauses[] = '`updated_at` = NOW()';
        $params[]     = $id;
        $params[]     = $designerId;

        $sql  = "UPDATE {$this->table} SET " . implode(', ', $setClauses)
              . " WHERE id = ? AND designer_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Mark a single item payout as processed (called during payout run).
     */
    public function markPayoutProcessed($id) {
        $sql  = "UPDATE {$this->table} SET payout_status = 'processed', updated_at = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    /**
     * Get a single order item with full order + customer address context.
     * Used by designer order detail page.
     * NOTE: This is different from getOrderItemDetails() above —
     *       this one pulls shipping address + payment info from orders table.
     */
    public function findByIdForDesigner($id) {
        $sql = "SELECT oi.*,
                       o.order_number,
                       o.full_name,
                       o.email,
                       o.phone,
                       o.address_line1,
                       o.address_line2,
                       o.city,
                       o.state,
                       o.pincode,
                       o.country,
                       o.payment_method,
                       o.payment_status,
                       o.order_status        AS overall_order_status,
                       o.created_at          AS order_placed_at,
                       pi.image_path         AS product_image,
                       s.size_name,
                       s.size_code
                FROM {$this->table} oi
                JOIN   orders o             ON o.id  = oi.order_id
                LEFT JOIN product_images pi ON pi.product_id = oi.product_id AND pi.is_primary = 1
                LEFT JOIN sizes s           ON s.id  = oi.size_id
                WHERE oi.id = ?
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Get all order items for a designer with customer + product info.
     * Powers the designer orders list page.
     *
     * @param int         $designerId
     * @param string|null $status     item_status filter (null = all)
     * @param int         $limit
     * @param int         $offset
     */
    public function getByDesigner($designerId, $status = null, $limit = 50, $offset = 0) {
        $limit  = (int) $limit;
        $offset = (int) $offset;

        $sql    = "SELECT oi.*,
                          o.order_number,
                          o.full_name,
                          o.email,
                          o.phone,
                          o.city,
                          o.state,
                          o.pincode,
                          o.payment_method,
                          o.payment_status,
                          o.created_at      AS order_placed_at,
                          pi.image_path     AS product_image,
                          s.size_name
                   FROM {$this->table} oi
                   JOIN   orders o             ON o.id  = oi.order_id
                   LEFT JOIN product_images pi ON pi.product_id = oi.product_id AND pi.is_primary = 1
                   LEFT JOIN sizes s           ON s.id  = oi.size_id
                   WHERE oi.designer_id = ?";
        $params = [$designerId];

        if ($status) {
            $sql     .= " AND oi.item_status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY oi.created_at DESC LIMIT {$limit} OFFSET {$offset}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get all items for a given order — admin view with designer names.
     * NOTE: Extends the original concept of getOrderItems() with designer context.
     */
    public function getByOrder($orderId) {
        $sql = "SELECT oi.*,
                       CONCAT(d.first_name, ' ', d.last_name) AS designer_name,
                       d.photo_file  AS designer_photo,
                       pi.image_path AS product_image,
                       s.size_name
                FROM {$this->table} oi
                LEFT JOIN designers d       ON d.id  = oi.designer_id
                LEFT JOIN product_images pi ON pi.product_id = oi.product_id AND pi.is_primary = 1
                LEFT JOIN sizes s           ON s.id  = oi.size_id
                WHERE oi.order_id = ?
                ORDER BY oi.id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // =========================================================================
    // Designer Stats & Earnings
    // =========================================================================

    /**
     * Summary counts + earnings for designer dashboard header cards.
     */
    public function getDesignerStats($designerId) {
        $sql = "SELECT
                    COUNT(*)                                                                      AS total_orders,
                    COUNT(CASE WHEN item_status = 'pending'            THEN 1 END)               AS new_orders,
                    COUNT(CASE WHEN item_status = 'production_started' THEN 1 END)               AS in_production,
                    COUNT(CASE WHEN item_status = 'shipped'            THEN 1 END)               AS shipped,
                    COUNT(CASE WHEN item_status = 'delivered'          THEN 1 END)               AS delivered,
                    COUNT(CASE WHEN item_status = 'cancelled'          THEN 1 END)               AS cancelled,
                    COALESCE(SUM(CASE WHEN item_status = 'delivered'
                                     THEN designer_payout ELSE 0 END), 0)                        AS total_earned,
                    COALESCE(SUM(CASE WHEN payout_status = 'pending'
                                      AND item_status   = 'delivered'
                                     THEN designer_payout ELSE 0 END), 0)                        AS pending_payout
                FROM {$this->table}
                WHERE designer_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$designerId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Monthly revenue for last N months — for earnings chart on designer dashboard.
     */
    public function getMonthlyRevenue($designerId, $months = 6) {
        $sql = "SELECT
                    DATE_FORMAT(created_at, '%Y-%m') AS month,
                    COUNT(*)                          AS order_count,
                    COALESCE(SUM(designer_payout), 0) AS revenue
                FROM {$this->table}
                WHERE designer_id = ?
                  AND item_status = 'delivered'
                  AND created_at >= DATE_SUB(NOW(), INTERVAL ? MONTH)
                GROUP BY DATE_FORMAT(created_at, '%Y-%m')
                ORDER BY month ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$designerId, $months]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Items ready to pay out — delivered but payout still pending.
     * Used by admin payout generation process.
     */
    public function getPendingPayoutItems($designerId) {
        $sql = "SELECT oi.*, o.order_number
                FROM {$this->table} oi
                JOIN orders o ON o.id = oi.order_id
                WHERE oi.designer_id   = ?
                  AND oi.item_status   = 'delivered'
                  AND oi.payout_status = 'pending'
                ORDER BY oi.delivered_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$designerId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
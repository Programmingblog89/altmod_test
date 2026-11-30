<?php
namespace Models;

class OrderItem extends Model {
    protected $table = 'order_items';

    /**
     * Get all order items for a designer with full order + product details.
     */
    public function getByDesigner($designerId, $status = null) {
        $where  = $status ? "AND oi.item_status = ?" : "";
        $params = $status ? [$designerId, $status] : [$designerId];

        $sql = "SELECT
                    oi.*,
                    oi.final_price       AS unit_price,
                    oi.subtotal          AS item_total,
                    o.order_number, o.full_name, o.phone,
                    o.address_line1, o.address_line2,
                    o.city, o.state, o.pincode,
                    o.payment_method, o.order_notes,
                    o.created_at        AS order_placed_at,
                    p.product_name      AS product_name_fallback,
                    pi.image_path       AS product_image
                FROM order_items oi
                JOIN orders o           ON oi.order_id   = o.id
                JOIN products p         ON oi.product_id = p.id
                LEFT JOIN product_images pi
                    ON pi.product_id = p.id AND pi.is_primary = 1
                WHERE p.designed_by = ?
                {$where}
                ORDER BY oi.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        foreach ($rows as &$row) {
            if (empty($row['product_name'])) {
                $row['product_name'] = $row['product_name_fallback'];
            }
        }
        return $rows;
    }

    /**
     * Get a single order item by ID with full details.
     */
    public function findById($id) {
        $sql = "SELECT
                    oi.*,
                    oi.final_price       AS unit_price,
                    oi.subtotal          AS item_total,
                    o.order_number, o.full_name, o.phone,
                    o.address_line1, o.address_line2,
                    o.city, o.state, o.pincode,
                    o.payment_method, o.order_notes,
                    o.created_at        AS order_placed_at,
                    p.product_name      AS product_name_fallback,
                    p.product_slug,
                    pi.image_path       AS product_image
                FROM order_items oi
                JOIN orders o           ON oi.order_id   = o.id
                JOIN products p         ON oi.product_id = p.id
                LEFT JOIN product_images pi
                    ON pi.product_id = p.id AND pi.is_primary = 1
                WHERE oi.id = ?
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($row && empty($row['product_name'])) {
            $row['product_name'] = $row['product_name_fallback'];
        }
        return $row ?: null;
    }

    /**
     * Update item status with optional shipping fields.
     * Scoped by designer via the products table (designed_by).
     */
    public function updateStatus($id, $designerId, $newStatus, $extra = []) {
        // First verify this item belongs to this designer
        $checkSql  = "SELECT oi.id FROM order_items oi
                      JOIN products p ON oi.product_id = p.id
                      WHERE oi.id = ? AND p.designed_by = ?
                      LIMIT 1";
        $checkStmt = $this->db->prepare($checkSql);
        $checkStmt->execute([$id, $designerId]);
        if (!$checkStmt->fetch()) {
            return false; // not this designer's item
        }

        $setClauses = ['item_status = ?', 'updated_at = NOW()'];
        $params     = [$newStatus];

        $timestampMap = [
            'confirmed'           => 'confirmed_at',
            'production_started'  => 'production_started_at',
            'quality_check'       => 'quality_checked_at',
            'packed'              => 'packed_at',
            'shipped'             => 'shipped_at',
            'delivered'           => 'delivered_at',
            'cancelled'           => 'cancelled_at',
        ];

        if (isset($timestampMap[$newStatus])) {
            $setClauses[] = "`{$timestampMap[$newStatus]}` = NOW()";
        }

        // Shipping-specific fields
        $allowedExtra = ['tracking_number', 'courier_name', 'expected_delivery'];
        foreach ($allowedExtra as $col) {
            if (array_key_exists($col, $extra) && $extra[$col] !== null) {
                $setClauses[] = "`{$col}` = ?";
                $params[]     = $extra[$col];
            }
        }

        $params[] = $id;

        $sql  = "UPDATE {$this->table}
                 SET " . implode(', ', $setClauses) . "
                 WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Dashboard stats for a designer.
     * Uses products.designed_by since order_items has no designer_id column.
     */
    public function getDesignerStats($designerId) {
        $sql = "SELECT
                    COUNT(*)                                                                AS total_orders,
                    SUM(CASE WHEN oi.item_status IN ('pending','confirmed')
                             THEN 1 ELSE 0 END)                                            AS new_orders,
                    SUM(CASE WHEN oi.item_status IN ('production_started','quality_check','packed')
                             THEN 1 ELSE 0 END)                                            AS in_production,
                    SUM(CASE WHEN oi.item_status = 'shipped'
                             THEN 1 ELSE 0 END)                                            AS shipped,
                    SUM(CASE WHEN oi.item_status = 'delivered'
                             THEN 1 ELSE 0 END)                                            AS delivered,
                    COALESCE(SUM(oi.designer_payout), 0)                                   AS total_earned,
                    COALESCE(SUM(CASE WHEN oi.payout_status = 'pending'
                                      THEN oi.designer_payout ELSE 0 END), 0)              AS pending_payout
                FROM {$this->table} oi
                JOIN products p ON oi.product_id = p.id
                WHERE p.designed_by = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$designerId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: [
            'total_orders'   => 0,
            'new_orders'     => 0,
            'in_production'  => 0,
            'shipped'        => 0,
            'delivered'      => 0,
            'total_earned'   => 0,
            'pending_payout' => 0,
        ];
    }

    /**
     * Get all items for a specific order — used by admin order detail page.
     * Gets designer info via products.designed_by (no designer_id on order_items).
     */
    public function getOrderItems($orderId) {
        $sql = "SELECT
                    oi.*,
                    oi.final_price        AS unit_price,
                    oi.subtotal           AS item_total,
                    p.product_slug,
                    pi.image_path        AS product_image,
                    d.id                 AS designer_id,
                    d.first_name         AS designer_first_name,
                    d.last_name          AS designer_last_name
                FROM order_items oi
                JOIN products p              ON oi.product_id  = p.id
                LEFT JOIN product_images pi  ON pi.product_id  = p.id AND pi.is_primary = 1
                LEFT JOIN designers d        ON p.designed_by  = d.id
                WHERE oi.order_id = ?
                ORDER BY oi.id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderId]);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        foreach ($rows as &$row) {
            $row['designer_name'] = trim(
                ($row['designer_first_name'] ?? '') . ' ' . ($row['designer_last_name'] ?? '')
            );
        }
        return $rows;
    }

    /**
     * Alias — some controllers call getByOrder() instead.
     */
    public function getByOrder($orderId) {
        return $this->getOrderItems($orderId);
    }


    public function markReturned(int $itemId): bool {
        $sql  = "UPDATE {$this->table} SET item_status = 'returned', updated_at = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$itemId]);
    }


}
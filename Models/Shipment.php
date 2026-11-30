<?php
// namespace Models;

// class Shipment extends Model {
//     protected $table = 'shipments';

//     /**
//      * Create a new shipment record after successful eShipz API call.
//      */
    
//     public function createShipment(array $data): int|false {
//         $allowed = [
//             'order_id', 'eshipz_shipment_id', 'awb_number', 'carrier', 'slug',
//             'service_type', 'is_cod', 'label_url', 'status', 'eshipz_status',
//             'tracking_url', 'ship_from_name', 'ship_from_address', 'ship_from_city',
//             'ship_from_state', 'ship_from_pincode', 'ship_from_phone',
//             'ship_to_name', 'ship_to_address', 'ship_to_city', 'ship_to_state',
//             'ship_to_pincode', 'ship_to_phone', 'weight_kg', 'customer_reference',
//             'eshipz_response', 'created_by',
//         ];

//         $insertData = [];
//         foreach ($allowed as $col) {
//             if (array_key_exists($col, $data)) {
//                 $insertData[$col] = $data[$col];
//             }
//         }

//         $insertData['created_at'] = date('Y-m-d H:i:s');
//         $insertData['updated_at'] = date('Y-m-d H:i:s');

//         $columns      = implode(', ', array_map(fn($c) => "`{$c}`", array_keys($insertData)));
//         $placeholders = implode(', ', array_map(fn($c) => ":{$c}", array_keys($insertData)));

//         $sql  = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
//         $stmt = $this->db->prepare($sql);

//         foreach ($insertData as $col => $val) {
//             $stmt->bindValue(":{$col}", $val);
//         }

//         if ($stmt->execute()) {
//             return (int) $this->db->lastInsertId();
//         }

//         error_log('Shipment::createShipment failed: ' . json_encode($stmt->errorInfo()));
//         return false;
//     }

//     /**
//      * Get shipment by order ID.
//      */
//     public function getByOrderId(int $orderId): ?array {
//         $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE order_id = ? LIMIT 1");
//         $stmt->execute([$orderId]);
//         $row = $stmt->fetch(\PDO::FETCH_ASSOC);
//         return $row ?: null;
//     }

//     /**
//      * Update shipment status.
//      */
//     public function updateStatus(int $shipmentId, string $status, ?string $eshipzStatus = null): bool {
//         $data = ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')];
//         if ($eshipzStatus) $data['eshipz_status'] = $eshipzStatus;
//         return $this->update($shipmentId, $data);
//     }

//     /**
//      * Get all shipments with order info for admin listing.
//      */
//     public function getAllWithOrders(int $limit = 50, int $offset = 0): array {
//         $sql = "SELECT s.*, o.order_number, o.full_name AS customer_name,
//                        o.total_amount, o.payment_method
//                 FROM {$this->table} s
//                 JOIN orders o ON s.order_id = o.id
//                 ORDER BY s.created_at DESC
//                 LIMIT ? OFFSET ?";
//         $stmt = $this->db->prepare($sql);
//         $stmt->bindValue(1, $limit,  \PDO::PARAM_INT);
//         $stmt->bindValue(2, $offset, \PDO::PARAM_INT);
//         $stmt->execute();
//         return $stmt->fetchAll(\PDO::FETCH_ASSOC);
//     }
// }



/*

namespace Models;

class Shipment extends Model {
    protected $table = 'shipments';

    public function createShipment(array $data): int|false {
        $allowed = [
            'order_id', 'eshipz_shipment_id', 'awb_number', 'carrier', 'slug',
            'service_type', 'is_cod', 'label_url', 'status', 'eshipz_status',
            'tracking_url', 'ship_from_name', 'ship_from_address', 'ship_from_city',
            'ship_from_state', 'ship_from_pincode', 'ship_from_phone',
            'ship_to_name', 'ship_to_address', 'ship_to_city', 'ship_to_state',
            'ship_to_pincode', 'ship_to_phone', 'weight_kg', 'dimensions',
            'customer_reference', 'eshipz_response', 'created_by',
        ];

        $insertData = [];
        foreach ($allowed as $col) {
            if (array_key_exists($col, $data)) {
                $insertData[$col] = $data[$col];
            }
        }

        $insertData['created_at'] = date('Y-m-d H:i:s');
        $insertData['updated_at'] = date('Y-m-d H:i:s');

        $columns      = implode(', ', array_map(fn($c) => "`{$c}`", array_keys($insertData)));
        $placeholders = implode(', ', array_map(fn($c) => ":{$c}", array_keys($insertData)));

        $sql  = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($sql);

        foreach ($insertData as $col => $val) {
            $stmt->bindValue(":{$col}", $val);
        }

        if ($stmt->execute()) {
            return (int) $this->db->lastInsertId();
        }

        error_log('Shipment::createShipment failed: ' . json_encode($stmt->errorInfo()));
        return false;
    }

    public function getByOrderId(int $orderId): ?array {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE order_id = ? LIMIT 1");
        $stmt->execute([$orderId]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function updateStatus(int $shipmentId, string $status, ?string $eshipzStatus = null): bool {
        $data = ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')];
        if ($eshipzStatus) $data['eshipz_status'] = $eshipzStatus;
        return $this->update($shipmentId, $data);
    }

    public function getAllWithOrders(int $limit = 50, int $offset = 0): array {
        $sql = "SELECT s.*, o.order_number, o.full_name AS customer_name,
                       o.total_amount, o.payment_method
                FROM {$this->table} s
                JOIN orders o ON s.order_id = o.id
                ORDER BY s.created_at DESC
                LIMIT ? OFFSET ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $limit,  \PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}

*/




namespace Models;

class Shipment extends Model {
    protected $table = 'shipments';

    public function createShipment(array $data): int|false {
        $allowed = [
            'order_id', 'eshipz_shipment_id', 'awb_number', 'carrier', 'slug',
            'service_type', 'is_cod', 'label_url', 'status', 'eshipz_status',
            'tracking_url', 'ship_from_name', 'ship_from_address', 'ship_from_city',
            'ship_from_state', 'ship_from_pincode', 'ship_from_phone',
            'ship_to_name', 'ship_to_address', 'ship_to_city', 'ship_to_state',
            'ship_to_pincode', 'ship_to_phone', 'weight_kg', 'dimensions',
            'pickup_scheduled_at', 'return_pickup_at', 'return_awb_number', 'return_eshipz_id', 'customer_reference',
        ];

        $insertData = [];
        foreach ($allowed as $col) {
            if (array_key_exists($col, $data)) {
                $insertData[$col] = $data[$col];
            }
        }

        $insertData['created_at'] = date('Y-m-d H:i:s');
        $insertData['updated_at'] = date('Y-m-d H:i:s');

        $columns      = implode(', ', array_map(fn($c) => "`{$c}`", array_keys($insertData)));
        $placeholders = implode(', ', array_map(fn($c) => ":{$c}", array_keys($insertData)));

        $sql  = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($sql);

        foreach ($insertData as $col => $val) {
            $stmt->bindValue(":{$col}", $val);
        }

        if ($stmt->execute()) {
            return (int) $this->db->lastInsertId();
        }

        error_log('Shipment::createShipment failed: ' . json_encode($stmt->errorInfo()));
        return false;
    }

    /**
     * Get shipment by order_id.
     */
    public function getByOrderId(int $orderId): ?array {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE order_id = ? LIMIT 1"
        );
        $stmt->execute([$orderId]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Get shipment by eShipz shipment ID — used to prevent duplicates.
     */
    public function findByEshipzId(string $eshipzId): ?array {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE eshipz_shipment_id = ? LIMIT 1"
        );
        $stmt->execute([$eshipzId]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Update shipment status.
     */
    public function updateStatus(int $shipmentId, string $status, ?string $eshipzStatus = null): bool {
        $data = ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')];
        if ($eshipzStatus) $data['eshipz_status'] = $eshipzStatus;
        return $this->update($shipmentId, $data);
    }

    /**
     * Get all shipments with order info for admin listing.
     */
    public function getAllWithOrders(int $limit = 50, int $offset = 0): array {
        $sql = "SELECT s.*, o.order_number, o.full_name AS customer_name,
                       o.total_amount, o.payment_method
                FROM {$this->table} s
                JOIN orders o ON s.order_id = o.id
                ORDER BY s.created_at DESC
                LIMIT ? OFFSET ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $limit,  \PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
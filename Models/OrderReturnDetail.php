<?php
namespace Models;

class OrderReturnDetail extends Model {
    protected $table = 'order_return_details';

    public function createForOrder(array $data): int|false {
        $allowed = [
            'order_id', 'user_id', 'refund_method',
            'upi_id', 'account_holder_name', 'account_number',
            'ifsc_code', 'bank_name', 'return_reason', 'return_notes',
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

        error_log('OrderReturnDetail::createForOrder failed: ' . json_encode($stmt->errorInfo()));
        return false;
    }

    public function getByOrderId(int $orderId): ?array {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE order_id = ? LIMIT 1"
        );
        $stmt->execute([$orderId]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }
}
<?php
namespace Models;

class CustomizationRequest extends Model {
    protected $table = 'product_customization_requests';

    /**
     * Create a "Start Custom Design" consultation request. Can arrive two
     * ways:
     *  - Standalone (no product context) → product_id/style_no stay NULL,
     *    request_type = 'general'.
     *  - Launched from a product's "Request Customization" button →
     *    product_id/style_no are populated and request_type = 'product',
     *    while category_id is still whatever the user picked in the form
     *    (pre-selected to the product's category, but changeable).
     */
    public function createGeneralRequest(array $data): int {
        $productId = !empty($data['product_id']) ? (int) $data['product_id'] : null;

        $insertData = [
            'request_type'           => $productId ? 'product' : 'general',
            'product_id'             => $productId,
            'style_no'               => $data['style_no'] ?: null,
            'category_id'            => $data['category_id'] ?: null,
            'other_category_text'    => $data['other_category_text'] ?: null,
            'full_name'              => $data['full_name'],
            'phone_number'           => $data['phone_number'],
            'email'                  => $data['email'] ?: '',
            'city'                   => $data['city'] ?: null,
            'customization_details'  => $data['additional_instructions'] ?: null,
            'reference_images'       => !empty($data['reference_images'])
                                            ? json_encode(array_values($data['reference_images']))
                                            : null,
            'reference_link'         => $data['reference_link'] ?: null,
            'fabric_preference'      => $data['fabric_preference'] ?: null,
            'color_preference'       => $data['color_preference'] ?: null,
            'embroidery'             => $data['embroidery'] ?: null,
            'print_preference'       => $data['print_preference'] ?: null,
            'occasion'               => $data['occasion'] ?: null,
            'budget_range'           => $data['budget_range'] ?: null,
            'measurement_type'       => $data['measurement_type'] ?: null,
            'standard_size'          => $data['standard_size'] ?: null,
            'delivery_date'           => $data['delivery_date'] ?: null,
            'delivery_address_line1'  => $data['delivery_address_line1'] ?: null,
            'delivery_address_line2'  => $data['delivery_address_line2'] ?: null,
            'delivery_city'           => $data['delivery_city'] ?: null,
            'delivery_state'          => $data['delivery_state'] ?: null,
            'delivery_pincode'        => $data['delivery_pincode'] ?: null,
            'delivery_landmark'       => $data['delivery_landmark'] ?: null,
            'status'                 => 'pending',
            'created_at'             => date('Y-m-d H:i:s'),
            'updated_at'             => date('Y-m-d H:i:s'),
        ];

        return $this->create($insertData);
    }

    /**
     * Fetch a single general request with its category name joined in —
     * used to build the admin notification email right after creation.
     */
    public function getGeneralRequestWithCategory(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT r.*, c.category_name
             FROM {$this->table} r
             LEFT JOIN categories c ON c.id = r.category_id
             WHERE r.id = ?
             LIMIT 1"
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Admin listing — general design-consultation requests only,
     * newest first, optionally filtered by status.
     */
    public function getGeneralRequests(?string $status = null): array {
        $sql    = "SELECT r.*, c.category_name
                   FROM {$this->table} r
                   LEFT JOIN categories c ON c.id = r.category_id
                   WHERE r.request_type = 'general'";
        $params = [];

        if ($status) {
            $sql     .= " AND r.status = ?";
            $params[] = $status;
        }
        $sql .= " ORDER BY r.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Admin listing — ALL requests (both 'product' and 'general' types),
     * newest first, optionally filtered by status. This is the list the
     * admin fulfillment dashboard uses; getGeneralRequests() above is kept
     * as-is since other code may already rely on its narrower behaviour.
     */
    public function getAllForAdmin(?string $status = null): array {
        $sql    = "SELECT r.*,
                          c.category_name,
                          p.product_name AS source_product_name
                   FROM {$this->table} r
                   LEFT JOIN categories c ON c.id = r.category_id
                   LEFT JOIN products   p ON p.id = r.product_id";
        $params = [];

        if ($status) {
            $sql     .= " WHERE r.status = ?";
            $params[] = $status;
        }
        $sql .= " ORDER BY r.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Single request with everything the admin fulfillment page needs:
     * category name, the original product it was launched from (if any),
     * and — once fulfilled — the product that was created for it and the
     * order it turned into.
     */
    public function getFullDetail(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT r.*,
                    c.category_name,
                    p.product_name        AS source_product_name,
                    p.product_slug        AS source_product_slug,
                    fp.product_name       AS fulfilled_product_name,
                    fp.product_slug       AS fulfilled_product_slug
             FROM {$this->table} r
             LEFT JOIN categories c  ON c.id = r.category_id
             LEFT JOIN products p    ON p.id = r.product_id
             LEFT JOIN products fp   ON fp.id = r.fulfilled_product_id
             WHERE r.id = ?
             LIMIT 1"
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Record that a request has been fulfilled — the new product and the
     * order created from it — and flip its status to 'in_progress' (the
     * order still needs its advance payment collected).
     */
    public function markConverted(int $id, int $productId, int $orderId): bool {
        return $this->update($id, [
            'fulfilled_product_id' => $productId,
            'converted_order_id'   => $orderId,
            'status'               => 'in_progress',
            'updated_at'           => date('Y-m-d H:i:s'),
        ]);
    }

    public function updateStatus(int $id, string $status, ?string $adminNotes = null): bool {
        $data = ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')];
        if ($adminNotes !== null) {
            $data['admin_notes'] = $adminNotes;
        }
        return $this->update($id, $data);
    }
}
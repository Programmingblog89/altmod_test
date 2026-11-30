<?php
// Models/Cart.php
namespace Models;

use Models\Discount;

class Cart extends Model {

    protected $table = 'cart';
    private   $discountModel;

    public function __construct() {
        parent::__construct();
        $this->discountModel = new Discount();
    }

    // =========================================================================
    // Reads
    // =========================================================================

    /**
     * All cart rows for a user with full product / size / brand / category info
     */
    public function getUserCart(int $userId): array {
        $sql = "SELECT
                    c.*,
                    p.product_name,
                    p.product_slug,
                    p.product_price,
                    p.category_id,
                    p.stock,
                    p.is_active,
                    pi.image_path   AS product_image,
                    s.size_name,
                    s.size_code,
                    ps.price_adjustment,
                    cat.category_name,
                    b.name          AS brand_name
                FROM {$this->table} c
                INNER JOIN products p        ON c.product_id   = p.id
                LEFT  JOIN product_images pi ON p.id           = pi.product_id AND pi.is_primary = 1
                LEFT  JOIN sizes s           ON c.size_id      = s.id
                LEFT  JOIN product_sizes ps  ON (c.product_id  = ps.product_id  AND c.size_id = ps.size_id)
                LEFT  JOIN categories cat    ON p.category_id  = cat.id
                LEFT  JOIN brands b          ON p.brand_id     = b.id
                WHERE c.user_id = ?
                ORDER BY c.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        $items = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        foreach ($items as &$item) {
            $this->applyDiscount($item);
        }

        return $items;
    }

    /**
     * Single cart row (ownership-verified).  Returns null if not found.
     */
    public function getByUserAndId(int $userId, int $cartId): ?array {
        $sql  = "SELECT
                     c.*,
                     p.product_name,
                     p.product_price,
                     p.category_id,
                     ps.price_adjustment
                 FROM {$this->table} c
                 INNER JOIN products p       ON c.product_id  = p.id
                 LEFT  JOIN product_sizes ps ON (c.product_id = ps.product_id AND c.size_id = ps.size_id)
                 WHERE c.id = ? AND c.user_id = ?
                 LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$cartId, $userId]);
        $item = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($item) {
            $this->applyDiscount($item);
            return $item;
        }
        return null;
    }

    /**
     * Find a row matching user + product + size (NULL-safe).
     *
     * Called to detect exact duplicates before inserting.
     * Returns null when not found → safe to insert.
     */
    public function getByProductAndSize(int $userId, int $productId, ?int $sizeId): ?array {
        if ($sizeId) {
            $sql  = "SELECT * FROM {$this->table}
                     WHERE user_id = ? AND product_id = ? AND size_id = ?
                     LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$userId, $productId, $sizeId]);
        } else {
            // Products without sizes — size_id IS NULL in the row
            $sql  = "SELECT * FROM {$this->table}
                     WHERE user_id = ? AND product_id = ? AND size_id IS NULL
                     LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$userId, $productId]);
        }

        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    // =========================================================================
    // Writes
    // =========================================================================

    /**
     * Add an item to the cart.
     *
     * Returns:
     *   { exists: true,  cart_id: <id>   }  — exact duplicate, not inserted
     *   { exists: false, cart_id: <id>   }  — new row inserted
     *   { exists: false, cart_id: false  }  — product not found / error
     *
     * Key behaviour:
     *   • Same product + same size  → duplicate, not inserted
     *   • Same product + diff size  → NEW row (separate cart entry, own price)
     *   • No-size product           → one row per product
     */
    public function addToCart(int $userId, int $productId, ?int $sizeId, int $quantity = 1): array {
        // ── Duplicate check (exact product + size match) ──────────────────────
        $existing = $this->getByProductAndSize($userId, $productId, $sizeId);
        if ($existing) {
            return [
                'exists'  => true,
                'cart_id' => (int) $existing['id'],
                'message' => 'Product with this size already in cart',
            ];
        }

        // ── Resolve stored price ──────────────────────────────────────────────
        $detail = $this->resolveProductPrice($productId, $sizeId);
        if (!$detail) {
            return ['exists' => false, 'cart_id' => false, 'message' => 'Product not found'];
        }

        // ── Insert new row ────────────────────────────────────────────────────
        $cartId = $this->create([
            'user_id'    => $userId,
            'product_id' => $productId,
            'size_id'    => $sizeId,         // NULL stored as NULL
            'quantity'   => $quantity,
            'price'      => $detail['stored_price'],
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return [
            'exists'  => false,
            'cart_id' => $cartId ?: false,
            'message' => $cartId ? 'Product added to cart' : 'Failed to insert cart row',
        ];
    }

    /**
     * Update the quantity of a specific cart row
     */
    public function updateQuantity(int $cartId, int $quantity): bool {
        $sql  = "UPDATE {$this->table} SET quantity = ?, updated_at = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$quantity, date('Y-m-d H:i:s'), $cartId]);
    }

    /**
     * Delete a specific cart row (user-ownership verified in SQL)
     */
    public function deleteByUserAndId(int $userId, int $cartId): bool {
        $sql  = "DELETE FROM {$this->table} WHERE id = ? AND user_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$cartId, $userId]);
    }

    /**
     * Delete all rows for a user
     */
    public function clearCart(int $userId): bool {
        $sql  = "DELETE FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$userId]);
    }

    /**
     * Remove stale rows (product deleted or deactivated)
     */
    public function validateCart(int $userId): bool {
        $sql  = "DELETE c FROM {$this->table} c
                 LEFT JOIN products p ON c.product_id = p.id
                 WHERE c.user_id = ?
                   AND (p.id IS NULL OR p.is_active = 0)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$userId]);
    }

    // =========================================================================
    // Summary / aggregates
    // =========================================================================

    /**
     * Full cart summary including per-item and total discount/price calculations
     */
    public function getCartSummary(int $userId): array {
        $items       = $this->getUserCart($userId);
        $subtotal    = 0.0;
        $totalSavings= 0.0;
        $totalItems  = 0;

        foreach ($items as $item) {
            $subtotal     += (float) $item['item_total'];
            $totalSavings += (float) $item['item_savings'];
            $totalItems   += (int)   $item['quantity'];
        }

        $shipping = $subtotal >= 500 ? 0.0 : 50.0;
        $total    = $subtotal + $shipping;

        return [
            'items'          => $items,
            'subtotal'       => $subtotal,
            'total_savings'  => $totalSavings,
            'shipping_charge'=> $shipping,
            'total'          => $total,
            'total_items'    => $totalItems,
        ];
    }

    /**
     * Total number of distinct cart rows for a user (for nav badge)
     */
    public function getItemCount(int $userId): int {
        $sql  = "SELECT COUNT(*) FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    }

    // =========================================================================
    // Coupon
    // =========================================================================

    /**
     * Validate and store a coupon in session
     */
    public function applyCoupon(int $userId, string $couponCode): array {
        $discount = $this->discountModel->getByCode($couponCode);

        if (!$discount) {
            return ['success' => false, 'message' => 'Invalid coupon code'];
        }
        if (!$discount['is_active']) {
            return ['success' => false, 'message' => 'This coupon is inactive'];
        }

        $now = date('Y-m-d H:i:s');
        if (!empty($discount['start_date']) && $discount['start_date'] > $now) {
            return ['success' => false, 'message' => 'This coupon is not yet valid'];
        }
        if (!empty($discount['end_date']) && $discount['end_date'] < $now) {
            return ['success' => false, 'message' => 'This coupon has expired'];
        }
        if (!empty($discount['usage_limit']) && $discount['usage_count'] >= $discount['usage_limit']) {
            return ['success' => false, 'message' => 'This coupon has reached its usage limit'];
        }

        $_SESSION['applied_coupon'] = [
            'code'          => $couponCode,
            'discount_id'   => $discount['id'],
            'discount_type' => $discount['discount_type'],
            'discount_value'=> $discount['discount_value'],
        ];

        return ['success' => true, 'message' => 'Coupon applied successfully', 'discount' => $discount];
    }

    // =========================================================================
    // Private helpers
    // =========================================================================

    /**
     * Calculate discount and final price for one cart item.
     * Mutates $item in place.
     */
    private function applyDiscount(array &$item): void {
        // Price stored at add-time; size adjustment already baked in if set
        $basePrice = !empty($item['price_adjustment'])
            ? (float) $item['price_adjustment']
            : (float) $item['product_price'];

        $discount       = $this->discountModel->getForProduct(
            (int) $item['product_id'],
            (int) $item['category_id']
        );
        $discountAmount = 0.0;

        if ($discount) {
            if ($discount['discount_type'] === 'flat') {
                $discountAmount = (float) $discount['discount_value'];
            } elseif ($discount['discount_type'] === 'percentage') {
                $discountAmount = ($basePrice * (float) $discount['discount_value']) / 100;
                if (!empty($discount['max_discount_amount'])) {
                    $discountAmount = min($discountAmount, (float) $discount['max_discount_amount']);
                }
            }
        }

        $finalPrice = max(0.0, $basePrice - $discountAmount);

        $item['base_price']          = $basePrice;
        $item['discount_amount']     = $discountAmount;
        $item['discount_percentage'] = $basePrice > 0
            ? round(($discountAmount / $basePrice) * 100)
            : 0;
        $item['final_price']         = $finalPrice;
        $item['active_discount']     = $discount;
        $item['item_total']          = $finalPrice    * (int) $item['quantity'];
        $item['item_savings']        = $discountAmount * (int) $item['quantity'];
    }

    /**
     * Resolve the price to store for a new cart row.
     *
     * For a sized product: stored price = size price_adjustment when set,
     *                       else product_price.
     * For a non-sized product: stored price = product_price.
     *
     * Returns null when the product does not exist / is inactive.
     */
    private function resolveProductPrice(int $productId, ?int $sizeId): ?array {
        if ($sizeId) {
            $sql  = "SELECT p.product_price, ps.price_adjustment
                     FROM products p
                     LEFT JOIN product_sizes ps
                           ON (p.id = ps.product_id AND ps.size_id = ?)
                     WHERE p.id = ? AND p.is_active = 1
                     LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$sizeId, $productId]);
            $row  = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$row) return null;

            $row['stored_price'] = !empty($row['price_adjustment'])
                ? (float) $row['price_adjustment']
                : (float) $row['product_price'];
            return $row;
        }

        $sql  = "SELECT product_price AS stored_price
                 FROM products
                 WHERE id = ? AND is_active = 1
                 LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$productId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
    }
}
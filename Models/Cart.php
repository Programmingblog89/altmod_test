<?php
// namespace Models;

// use Models\Discount;

// class Cart extends Model {

//     protected $table = 'cart';
//     private   $discountModel;

//     public function __construct() {
//         parent::__construct();
//         $this->discountModel = new Discount();
//     }

//     // =========================================================================
//     // Reads
//     // =========================================================================

//     /**
//      * All cart rows with full product / size / brand / category info.
//      * Stock resolved per-size: product_sizes.stock_quantity → fallback products.stock
//      */
//     public function getUserCart(int $userId): array {
//         $sql = "SELECT
//                     c.*,
//                     p.product_name,
//                     p.product_slug,
//                     p.product_price,
//                     p.online_payment_discount,
//                     p.category_id,
//                     p.is_active,
//                     pi.image_path             AS product_image,
//                     s.size_name,
//                     s.size_code,
//                     ps.price_adjustment,
//                     ps.is_available           AS size_is_available,
//                     COALESCE(ps.stock_quantity, p.stock) AS stock,
//                     cat.category_name,
//                     b.name                    AS brand_name
//                 FROM {$this->table} c
//                 INNER JOIN products p        ON c.product_id  = p.id
//                 LEFT  JOIN product_images pi ON p.id          = pi.product_id AND pi.is_primary = 1
//                 LEFT  JOIN sizes s           ON c.size_id     = s.id
//                 LEFT  JOIN product_sizes ps  ON (c.product_id = ps.product_id AND c.size_id = ps.size_id)
//                 LEFT  JOIN categories cat    ON p.category_id = cat.id
//                 LEFT  JOIN brands b          ON p.brand_id    = b.id
//                 WHERE c.user_id = ?
//                 ORDER BY c.created_at DESC";

//         $stmt = $this->db->prepare($sql);
//         $stmt->execute([$userId]);
//         $items = $stmt->fetchAll(\PDO::FETCH_ASSOC);

//         foreach ($items as &$item) {
//             $this->applyDiscount($item);
//         }

//         return $items;
//     }

//     /**
//      * Single cart row (ownership-verified). Returns null if not found.
//      */
//     public function getByUserAndId(int $userId, int $cartId): ?array {
//         $sql = "SELECT
//                     c.*,
//                     p.product_name,
//                     p.product_price,
//                     p.category_id,
//                     ps.price_adjustment,
//                     COALESCE(ps.stock_quantity, p.stock) AS stock
//                 FROM {$this->table} c
//                 INNER JOIN products p       ON c.product_id  = p.id
//                 LEFT  JOIN product_sizes ps ON (c.product_id = ps.product_id AND c.size_id = ps.size_id)
//                 WHERE c.id = ? AND c.user_id = ?
//                 LIMIT 1";

//         $stmt = $this->db->prepare($sql);
//         $stmt->execute([$cartId, $userId]);
//         $item = $stmt->fetch(\PDO::FETCH_ASSOC);

//         if ($item) {
//             $this->applyDiscount($item);
//             return $item;
//         }
//         return null;
//     }

//     /**
//      * Find a row matching user + product + size (NULL-safe).
//      */
//     public function getByProductAndSize(int $userId, int $productId, ?int $sizeId): ?array {
//         if ($sizeId) {
//             $sql  = "SELECT * FROM {$this->table}
//                      WHERE user_id = ? AND product_id = ? AND size_id = ?
//                      LIMIT 1";
//             $stmt = $this->db->prepare($sql);
//             $stmt->execute([$userId, $productId, $sizeId]);
//         } else {
//             $sql  = "SELECT * FROM {$this->table}
//                      WHERE user_id = ? AND product_id = ? AND size_id IS NULL
//                      LIMIT 1";
//             $stmt = $this->db->prepare($sql);
//             $stmt->execute([$userId, $productId]);
//         }
//         $row = $stmt->fetch(\PDO::FETCH_ASSOC);
//         return $row ?: null;
//     }

//     /**
//      * Get available stock for a product+size combination.
//      * With sizeId  → product_sizes.stock_quantity (fallback products.stock)
//      * Without size → products.stock
//      */
//     public function getAvailableStock(int $productId, ?int $sizeId): int {
//         if ($sizeId) {
//             $sql  = "SELECT COALESCE(ps.stock_quantity, p.stock) AS stock
//                      FROM products p
//                      LEFT JOIN product_sizes ps
//                            ON (p.id = ps.product_id AND ps.size_id = ?)
//                      WHERE p.id = ?
//                      LIMIT 1";
//             $stmt = $this->db->prepare($sql);
//             $stmt->execute([$sizeId, $productId]);
//         } else {
//             $sql  = "SELECT stock FROM products WHERE id = ? LIMIT 1";
//             $stmt = $this->db->prepare($sql);
//             $stmt->execute([$productId]);
//         }
//         $row = $stmt->fetch(\PDO::FETCH_ASSOC);
//         return $row ? (int) $row['stock'] : 0;
//     }

//     // =========================================================================
//     // Writes
//     // =========================================================================

//     public function addToCart(int $userId, int $productId, ?int $sizeId, int $quantity = 1): array {
//         $existing = $this->getByProductAndSize($userId, $productId, $sizeId);
//         if ($existing) {
//             return [
//                 'exists'  => true,
//                 'cart_id' => (int) $existing['id'],
//                 'message' => 'Product with this size already in cart',
//             ];
//         }

//         $detail = $this->resolveProductPrice($productId, $sizeId);
//         if (!$detail) {
//             return ['exists' => false, 'cart_id' => false, 'message' => 'Product not found'];
//         }

//         $cartId = $this->create([
//             'user_id'    => $userId,
//             'product_id' => $productId,
//             'size_id'    => $sizeId,
//             'quantity'   => $quantity,
//             'price'      => $detail['stored_price'],
//             'created_at' => date('Y-m-d H:i:s'),
//         ]);

//         return [
//             'exists'  => false,
//             'cart_id' => $cartId ?: false,
//             'message' => $cartId ? 'Product added to cart' : 'Failed to insert cart row',
//         ];
//     }

//     public function updateQuantity(int $cartId, int $quantity): bool {
//         $sql  = "UPDATE {$this->table} SET quantity = ?, updated_at = ? WHERE id = ?";
//         $stmt = $this->db->prepare($sql);
//         return $stmt->execute([$quantity, date('Y-m-d H:i:s'), $cartId]);
//     }

//     public function deleteByUserAndId(int $userId, int $cartId): bool {
//         $sql  = "DELETE FROM {$this->table} WHERE id = ? AND user_id = ?";
//         $stmt = $this->db->prepare($sql);
//         return $stmt->execute([$cartId, $userId]);
//     }

//     public function clearCart(int $userId): bool {
//         $sql  = "DELETE FROM {$this->table} WHERE user_id = ?";
//         $stmt = $this->db->prepare($sql);
//         return $stmt->execute([$userId]);
//     }

//     public function validateCart(int $userId): bool {
//         $sql  = "DELETE c FROM {$this->table} c
//                  LEFT JOIN products p ON c.product_id = p.id
//                  WHERE c.user_id = ?
//                    AND (p.id IS NULL OR p.is_active = 0)";
//         $stmt = $this->db->prepare($sql);
//         return $stmt->execute([$userId]);
//     }

//     // =========================================================================
//     // Stock deduction — called by CheckoutController after order confirmed
//     // =========================================================================

//     /**
//      * Deduct stock for a list of order items.
//      * With size_id  → decrements product_sizes.stock_quantity
//      * Without size  → decrements products.stock
//      */
//     public function deductStock(array $orderItems): void {
//         foreach ($orderItems as $item) {
//             if (!empty($item['size_id'])) {
//                 $sql  = "UPDATE product_sizes
//                          SET stock_quantity = GREATEST(0, stock_quantity - ?)
//                          WHERE product_id = ? AND size_id = ?";
//                 $stmt = $this->db->prepare($sql);
//                 $stmt->execute([(int)$item['quantity'], (int)$item['product_id'], (int)$item['size_id']]);
//             } else {
//                 $sql  = "UPDATE products
//                          SET stock = GREATEST(0, stock - ?)
//                          WHERE id = ?";
//                 $stmt = $this->db->prepare($sql);
//                 $stmt->execute([(int)$item['quantity'], (int)$item['product_id']]);
//             }
//         }
//     }

//     // =========================================================================
//     // Summary — NO donation here, donation is checkout-only
//     // =========================================================================

//     public function getCartSummary(int $userId): array {
//         $items        = $this->getUserCart($userId);
//         $subtotal     = 0.0;
//         $totalSavings = 0.0;
//         $totalItems   = 0;

//         foreach ($items as $item) {
//             $subtotal     += (float) $item['item_total'];
//             $totalSavings += (float) $item['item_savings'];
//             $totalItems   += (int)   $item['quantity'];
//         }

//         $shipping = $subtotal >= 500 ? 0.0 : 50.0;

//         return [
//             'items'           => $items,
//             'subtotal'        => $subtotal,
//             'total_savings'   => $totalSavings,
//             'shipping_charge' => $shipping,
//             'total'           => $subtotal + $shipping,
//             'total_items'     => $totalItems,
//         ];
//     }

//     public function getItemCount(int $userId): int {
//         $sql  = "SELECT COUNT(*) FROM {$this->table} WHERE user_id = ?";
//         $stmt = $this->db->prepare($sql);
//         $stmt->execute([$userId]);
//         return (int) $stmt->fetchColumn();
//     }

//     // =========================================================================
//     // Coupon
//     // =========================================================================

//     public function applyCoupon(int $userId, string $couponCode): array {
//         $discount = $this->discountModel->getByCode($couponCode);

//         if (!$discount)              return ['success' => false, 'message' => 'Invalid coupon code'];
//         if (!$discount['is_active']) return ['success' => false, 'message' => 'This coupon is inactive'];

//         $now = date('Y-m-d H:i:s');
//         if (!empty($discount['start_date']) && $discount['start_date'] > $now)
//             return ['success' => false, 'message' => 'This coupon is not yet valid'];
//         if (!empty($discount['end_date']) && $discount['end_date'] < $now)
//             return ['success' => false, 'message' => 'This coupon has expired'];
//         if (!empty($discount['usage_limit']) && $discount['usage_count'] >= $discount['usage_limit'])
//             return ['success' => false, 'message' => 'This coupon has reached its usage limit'];

//         $_SESSION['applied_coupon'] = [
//             'code'           => $couponCode,
//             'discount_id'    => $discount['id'],
//             'discount_type'  => $discount['discount_type'],
//             'discount_value' => $discount['discount_value'],
//         ];

//         return ['success' => true, 'message' => 'Coupon applied successfully', 'discount' => $discount];
//     }

//     // =========================================================================
//     // Private helpers
//     // =========================================================================

//     private function applyDiscount(array &$item): void {
//         $basePrice = (!empty($item['price_adjustment']) && (float) $item['price_adjustment'] > 0)
//             ? (float) $item['price_adjustment']
//             : (float) $item['product_price'];

//         $discount       = $this->discountModel->getForProduct(
//             (int) $item['product_id'],
//             (int) $item['category_id']
//         );
//         $discountAmount = 0.0;

//         if ($discount) {
//             if ($discount['discount_type'] === 'flat') {
//                 $discountAmount = (float) $discount['discount_value'];
//             } elseif ($discount['discount_type'] === 'percentage') {
//                 $discountAmount = ($basePrice * (float) $discount['discount_value']) / 100;
//                 if (!empty($discount['max_discount_amount'])) {
//                     $discountAmount = min($discountAmount, (float) $discount['max_discount_amount']);
//                 }
//             }
//         }

//         $finalPrice = max(0.0, $basePrice - $discountAmount);

//         $item['base_price']          = $basePrice;
//         $item['discount_amount']     = $discountAmount;
//         $item['discount_percentage'] = $basePrice > 0
//             ? round(($discountAmount / $basePrice) * 100)
//             : 0;
//         $item['final_price']         = $finalPrice;
//         $item['active_discount']     = $discount;
//         $item['item_total']          = $finalPrice    * (int) $item['quantity'];
//         $item['item_savings']        = $discountAmount * (int) $item['quantity'];
//     }

//     private function resolveProductPrice(int $productId, ?int $sizeId): ?array {
//         if ($sizeId) {
//             $sql  = "SELECT p.product_price, ps.price_adjustment
//                      FROM products p
//                      LEFT JOIN product_sizes ps ON (p.id = ps.product_id AND ps.size_id = ?)
//                      WHERE p.id = ? AND p.is_active = 1
//                      LIMIT 1";
//             $stmt = $this->db->prepare($sql);
//             $stmt->execute([$sizeId, $productId]);
//             $row  = $stmt->fetch(\PDO::FETCH_ASSOC);
//             if (!$row) return null;
//             $row['stored_price'] = (!empty($row['price_adjustment']) && (float) $row['price_adjustment'] > 0)
//                 ? (float) $row['price_adjustment']
//                 : (float) $row['product_price'];
//             return $row;
//         }

//         $sql  = "SELECT product_price AS stored_price
//                  FROM products WHERE id = ? AND is_active = 1 LIMIT 1";
//         $stmt = $this->db->prepare($sql);
//         $stmt->execute([$productId]);
//         return $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
//     }
// }



/*
namespace Models;

use Models\Discount;
use Helpers\OffersCalculator;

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

    public function getUserCart(int $userId): array {
        $sql = "SELECT
                    c.*,
                    p.product_name,
                    p.product_slug,
                    p.product_price,
                    p.online_payment_discount,
                    p.category_id,
                    p.is_active,
                    pi.image_path             AS product_image,
                    s.size_name,
                    s.size_code,
                    ps.price_adjustment,
                    ps.is_available           AS size_is_available,
                    COALESCE(ps.stock_quantity, p.stock) AS stock,
                    cat.category_name,
                    b.name                    AS brand_name
                FROM {$this->table} c
                INNER JOIN products p        ON c.product_id  = p.id
                LEFT  JOIN product_images pi ON p.id          = pi.product_id AND pi.is_primary = 1
                LEFT  JOIN sizes s           ON c.size_id     = s.id
                LEFT  JOIN product_sizes ps  ON (c.product_id = ps.product_id AND c.size_id = ps.size_id)
                LEFT  JOIN categories cat    ON p.category_id = cat.id
                LEFT  JOIN brands b          ON p.brand_id    = b.id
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

  
    public function getByUserAndId(int $userId, int $cartId): ?array {
        $sql = "SELECT
                    c.*,
                    p.product_name,
                    p.product_price,
                    p.category_id,
                    ps.price_adjustment,
                    COALESCE(ps.stock_quantity, p.stock) AS stock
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

  
    public function getByProductAndSize(int $userId, int $productId, ?int $sizeId): ?array {
        if ($sizeId) {
            $sql  = "SELECT * FROM {$this->table}
                     WHERE user_id = ? AND product_id = ? AND size_id = ?
                     LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$userId, $productId, $sizeId]);
        } else {
            $sql  = "SELECT * FROM {$this->table}
                     WHERE user_id = ? AND product_id = ? AND size_id IS NULL
                     LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$userId, $productId]);
        }
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

  
    public function getAvailableStock(int $productId, ?int $sizeId): int {
        if ($sizeId) {
            $sql  = "SELECT COALESCE(ps.stock_quantity, p.stock) AS stock
                     FROM products p
                     LEFT JOIN product_sizes ps
                           ON (p.id = ps.product_id AND ps.size_id = ?)
                     WHERE p.id = ?
                     LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$sizeId, $productId]);
        } else {
            $sql  = "SELECT stock FROM products WHERE id = ? LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$productId]);
        }
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ? (int) $row['stock'] : 0;
    }

    // =========================================================================
    // Writes
    // =========================================================================

    public function addToCart(int $userId, int $productId, ?int $sizeId, int $quantity = 1): array {
        $existing = $this->getByProductAndSize($userId, $productId, $sizeId);
        if ($existing) {
            return [
                'exists'  => true,
                'cart_id' => (int) $existing['id'],
                'message' => 'Product with this size already in cart',
            ];
        }

        $detail = $this->resolveProductPrice($productId, $sizeId);
        if (!$detail) {
            return ['exists' => false, 'cart_id' => false, 'message' => 'Product not found'];
        }

        $cartId = $this->create([
            'user_id'    => $userId,
            'product_id' => $productId,
            'size_id'    => $sizeId,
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

    public function updateQuantity(int $cartId, int $quantity): bool {
        $sql  = "UPDATE {$this->table} SET quantity = ?, updated_at = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$quantity, date('Y-m-d H:i:s'), $cartId]);
    }

    public function deleteByUserAndId(int $userId, int $cartId): bool {
        $sql  = "DELETE FROM {$this->table} WHERE id = ? AND user_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$cartId, $userId]);
    }

    public function clearCart(int $userId): bool {
        $sql  = "DELETE FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$userId]);
    }

    public function validateCart(int $userId): bool {
        $sql  = "DELETE c FROM {$this->table} c
                 LEFT JOIN products p ON c.product_id = p.id
                 WHERE c.user_id = ?
                   AND (p.id IS NULL OR p.is_active = 0)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$userId]);
    }

    // =========================================================================
    // Stock deduction — called by CheckoutController after order confirmed
    // =========================================================================

  
    public function deductStock(array $orderItems): void {
        foreach ($orderItems as $item) {
            if (!empty($item['size_id'])) {
                $sql  = "UPDATE product_sizes
                         SET stock_quantity = GREATEST(0, stock_quantity - ?)
                         WHERE product_id = ? AND size_id = ?";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([(int)$item['quantity'], (int)$item['product_id'], (int)$item['size_id']]);
            } else {
                $sql  = "UPDATE products
                         SET stock = GREATEST(0, stock - ?)
                         WHERE id = ?";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([(int)$item['quantity'], (int)$item['product_id']]);
            }
        }
    }

    // =========================================================================
    // Summary — NO donation here, donation is checkout-only
    // =========================================================================

    public function getCartSummary(int $userId): array {
        $items        = $this->getUserCart($userId);
        $subtotal     = 0.0;
        $totalSavings = 0.0;
        $totalItems   = 0;

        foreach ($items as $item) {
            $subtotal     += (float) $item['item_total'];
            $totalSavings += (float) $item['item_savings'];
            $totalItems   += (int)   $item['quantity'];
        }

        // NOTE: was hardcoded `$subtotal >= 500 ? 0 : 50` — now uses the
        // same threshold/fee as checkout (₹1,999 / ₹99) via the shared
        // OffersCalculator, so cart and checkout never disagree again.
        $shipping = OffersCalculator::computeShipping($subtotal);

        return [
            'items'           => $items,
            'subtotal'        => $subtotal,
            'total_savings'   => $totalSavings,
            'shipping_charge' => $shipping,
            'total'           => $subtotal + $shipping,
            'total_items'     => $totalItems,
        ];
    }

    public function getItemCount(int $userId): int {
        $sql  = "SELECT COUNT(*) FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    }

    // =========================================================================
    // Coupon
    // =========================================================================

    public function applyCoupon(int $userId, string $couponCode): array {
        $discount = $this->discountModel->getByCode($couponCode);

        if (!$discount)              return ['success' => false, 'message' => 'Invalid coupon code'];
        if (!$discount['is_active']) return ['success' => false, 'message' => 'This coupon is inactive'];

        $now = date('Y-m-d H:i:s');
        if (!empty($discount['start_date']) && $discount['start_date'] > $now)
            return ['success' => false, 'message' => 'This coupon is not yet valid'];
        if (!empty($discount['end_date']) && $discount['end_date'] < $now)
            return ['success' => false, 'message' => 'This coupon has expired'];
        if (!empty($discount['usage_limit']) && $discount['usage_count'] >= $discount['usage_limit'])
            return ['success' => false, 'message' => 'This coupon has reached its usage limit'];

        $_SESSION['applied_coupon'] = [
            'code'           => $couponCode,
            'discount_id'    => $discount['id'],
            'discount_type'  => $discount['discount_type'],
            'discount_value' => $discount['discount_value'],
        ];

        return ['success' => true, 'message' => 'Coupon applied successfully', 'discount' => $discount];
    }

    // =========================================================================
    // Private helpers
    // =========================================================================

    private function applyDiscount(array &$item): void {
        $basePrice = (!empty($item['price_adjustment']) && (float) $item['price_adjustment'] > 0)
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

    private function resolveProductPrice(int $productId, ?int $sizeId): ?array {
        if ($sizeId) {
            $sql  = "SELECT p.product_price, ps.price_adjustment
                     FROM products p
                     LEFT JOIN product_sizes ps ON (p.id = ps.product_id AND ps.size_id = ?)
                     WHERE p.id = ? AND p.is_active = 1
                     LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$sizeId, $productId]);
            $row  = $stmt->fetch(\PDO::FETCH_ASSOC);
            if (!$row) return null;
            $row['stored_price'] = (!empty($row['price_adjustment']) && (float) $row['price_adjustment'] > 0)
                ? (float) $row['price_adjustment']
                : (float) $row['product_price'];
            return $row;
        }

        $sql  = "SELECT product_price AS stored_price
                 FROM products WHERE id = ? AND is_active = 1 LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$productId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
    }
}

*/



namespace Models;

use Models\Discount;
use Helpers\OffersCalculator;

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
     * All cart rows with full product / size / brand / category info.
     * Stock resolved per-size: product_sizes.stock_quantity → fallback products.stock
     *
     * FIX: products.category_id doesn't exist — categorization is many-to-many
     * via product_categories now. category_id/category_name below are resolved
     * via correlated subqueries picking the product's first linked category,
     * so the rest of this file (applyDiscount(), any view using category_name)
     * didn't need to change shape.
     */
    public function getUserCart(int $userId): array {
        $sql = "SELECT
                    c.*,
                    p.product_name,
                    p.product_slug,
                    p.product_price,
                    p.online_payment_discount,
                    (SELECT pc.category_id
                       FROM product_categories pc
                      WHERE pc.product_id = p.id
                      LIMIT 1)             AS category_id,
                    p.is_active,
                    pi.image_path             AS product_image,
                    s.size_name,
                    s.size_code,
                    ps.price_adjustment,
                    ps.is_available           AS size_is_available,
                    COALESCE(ps.stock_quantity, p.stock) AS stock,
                    (SELECT cat.category_name
                       FROM product_categories pc2
                       JOIN categories cat ON cat.id = pc2.category_id
                      WHERE pc2.product_id = p.id
                      LIMIT 1)             AS category_name,
                    b.name                    AS brand_name
                FROM {$this->table} c
                INNER JOIN products p        ON c.product_id  = p.id
                LEFT  JOIN product_images pi ON p.id          = pi.product_id AND pi.is_primary = 1
                LEFT  JOIN sizes s           ON c.size_id     = s.id
                LEFT  JOIN product_sizes ps  ON (c.product_id = ps.product_id AND c.size_id = ps.size_id)
                LEFT  JOIN brands b          ON p.brand_id    = b.id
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
     * Single cart row (ownership-verified). Returns null if not found.
     *
     * FIX: same as getUserCart() — category_id resolved via subquery instead
     * of a nonexistent products.category_id column.
     */
    public function getByUserAndId(int $userId, int $cartId): ?array {
        $sql = "SELECT
                    c.*,
                    p.product_name,
                    p.product_price,
                    (SELECT pc.category_id
                       FROM product_categories pc
                      WHERE pc.product_id = p.id
                      LIMIT 1)             AS category_id,
                    ps.price_adjustment,
                    COALESCE(ps.stock_quantity, p.stock) AS stock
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
     */
    public function getByProductAndSize(int $userId, int $productId, ?int $sizeId): ?array {
        if ($sizeId) {
            $sql  = "SELECT * FROM {$this->table}
                     WHERE user_id = ? AND product_id = ? AND size_id = ?
                     LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$userId, $productId, $sizeId]);
        } else {
            $sql  = "SELECT * FROM {$this->table}
                     WHERE user_id = ? AND product_id = ? AND size_id IS NULL
                     LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$userId, $productId]);
        }
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Get available stock for a product+size combination.
     * With sizeId  → product_sizes.stock_quantity (fallback products.stock)
     * Without size → products.stock
     */
    public function getAvailableStock(int $productId, ?int $sizeId): int {
        if ($sizeId) {
            $sql  = "SELECT COALESCE(ps.stock_quantity, p.stock) AS stock
                     FROM products p
                     LEFT JOIN product_sizes ps
                           ON (p.id = ps.product_id AND ps.size_id = ?)
                     WHERE p.id = ?
                     LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$sizeId, $productId]);
        } else {
            $sql  = "SELECT stock FROM products WHERE id = ? LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$productId]);
        }
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ? (int) $row['stock'] : 0;
    }

    // =========================================================================
    // Writes
    // =========================================================================

    public function addToCart(int $userId, int $productId, ?int $sizeId, int $quantity = 1): array {
        $existing = $this->getByProductAndSize($userId, $productId, $sizeId);
        if ($existing) {
            return [
                'exists'  => true,
                'cart_id' => (int) $existing['id'],
                'message' => 'Product with this size already in cart',
            ];
        }

        $detail = $this->resolveProductPrice($productId, $sizeId);
        if (!$detail) {
            return ['exists' => false, 'cart_id' => false, 'message' => 'Product not found'];
        }

        $cartId = $this->create([
            'user_id'    => $userId,
            'product_id' => $productId,
            'size_id'    => $sizeId,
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

    public function updateQuantity(int $cartId, int $quantity): bool {
        $sql  = "UPDATE {$this->table} SET quantity = ?, updated_at = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$quantity, date('Y-m-d H:i:s'), $cartId]);
    }

    public function deleteByUserAndId(int $userId, int $cartId): bool {
        $sql  = "DELETE FROM {$this->table} WHERE id = ? AND user_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$cartId, $userId]);
    }

    public function clearCart(int $userId): bool {
        $sql  = "DELETE FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$userId]);
    }

    public function validateCart(int $userId): bool {
        $sql  = "DELETE c FROM {$this->table} c
                 LEFT JOIN products p ON c.product_id = p.id
                 WHERE c.user_id = ?
                   AND (p.id IS NULL OR p.is_active = 0)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$userId]);
    }

    // =========================================================================
    // Stock deduction — called by CheckoutController after order confirmed
    // =========================================================================

    /**
     * Deduct stock for a list of order items.
     * With size_id  → decrements product_sizes.stock_quantity
     * Without size  → decrements products.stock
     */
    public function deductStock(array $orderItems): void {
        foreach ($orderItems as $item) {
            if (!empty($item['size_id'])) {
                $sql  = "UPDATE product_sizes
                         SET stock_quantity = GREATEST(0, stock_quantity - ?)
                         WHERE product_id = ? AND size_id = ?";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([(int)$item['quantity'], (int)$item['product_id'], (int)$item['size_id']]);
            } else {
                $sql  = "UPDATE products
                         SET stock = GREATEST(0, stock - ?)
                         WHERE id = ?";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([(int)$item['quantity'], (int)$item['product_id']]);
            }
        }
    }

    // =========================================================================
    // Summary — NO donation here, donation is checkout-only
    // =========================================================================

    public function getCartSummary(int $userId): array {
        $items        = $this->getUserCart($userId);
        $subtotal     = 0.0;
        $totalSavings = 0.0;
        $totalItems   = 0;

        foreach ($items as $item) {
            $subtotal     += (float) $item['item_total'];
            $totalSavings += (float) $item['item_savings'];
            $totalItems   += (int)   $item['quantity'];
        }

        // NOTE: was hardcoded `$subtotal >= 500 ? 0 : 50` — now uses the
        // same threshold/fee as checkout (₹1,999 / ₹99) via the shared
        // OffersCalculator, so cart and checkout never disagree again.
        $shipping = OffersCalculator::computeShipping($subtotal);

        return [
            'items'           => $items,
            'subtotal'        => $subtotal,
            'total_savings'   => $totalSavings,
            'shipping_charge' => $shipping,
            'total'           => $subtotal + $shipping,
            'total_items'     => $totalItems,
        ];
    }

    public function getItemCount(int $userId): int {
        $sql  = "SELECT COUNT(*) FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    }

    // =========================================================================
    // Coupon
    // =========================================================================

    public function applyCoupon(int $userId, string $couponCode): array {
        $discount = $this->discountModel->getByCode($couponCode);

        if (!$discount)              return ['success' => false, 'message' => 'Invalid coupon code'];
        if (!$discount['is_active']) return ['success' => false, 'message' => 'This coupon is inactive'];

        $now = date('Y-m-d H:i:s');
        if (!empty($discount['start_date']) && $discount['start_date'] > $now)
            return ['success' => false, 'message' => 'This coupon is not yet valid'];
        if (!empty($discount['end_date']) && $discount['end_date'] < $now)
            return ['success' => false, 'message' => 'This coupon has expired'];
        if (!empty($discount['usage_limit']) && $discount['usage_count'] >= $discount['usage_limit'])
            return ['success' => false, 'message' => 'This coupon has reached its usage limit'];

        $_SESSION['applied_coupon'] = [
            'code'           => $couponCode,
            'discount_id'    => $discount['id'],
            'discount_type'  => $discount['discount_type'],
            'discount_value' => $discount['discount_value'],
        ];

        return ['success' => true, 'message' => 'Coupon applied successfully', 'discount' => $discount];
    }

    // =========================================================================
    // Private helpers
    // =========================================================================

    private function applyDiscount(array &$item): void {
        $basePrice = (!empty($item['price_adjustment']) && (float) $item['price_adjustment'] > 0)
            ? (float) $item['price_adjustment']
            : (float) $item['product_price'];

        // FIX: category_id now comes from the correlated subquery above and
        // can genuinely be NULL (product has no category linked) — cast to
        // int only when present so we don't silently turn NULL into 0 and
        // accidentally match a real category with id 0.
        $categoryId = isset($item['category_id']) && $item['category_id'] !== null
            ? (int) $item['category_id']
            : null;

        $discount       = $this->discountModel->getForProduct(
            (int) $item['product_id'],
            $categoryId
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

    private function resolveProductPrice(int $productId, ?int $sizeId): ?array {
        if ($sizeId) {
            $sql  = "SELECT p.product_price, ps.price_adjustment
                     FROM products p
                     LEFT JOIN product_sizes ps ON (p.id = ps.product_id AND ps.size_id = ?)
                     WHERE p.id = ? AND p.is_active = 1
                     LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$sizeId, $productId]);
            $row  = $stmt->fetch(\PDO::FETCH_ASSOC);
            if (!$row) return null;
            $row['stored_price'] = (!empty($row['price_adjustment']) && (float) $row['price_adjustment'] > 0)
                ? (float) $row['price_adjustment']
                : (float) $row['product_price'];
            return $row;
        }

        $sql  = "SELECT product_price AS stored_price
                 FROM products WHERE id = ? AND is_active = 1 LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$productId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
    }
}
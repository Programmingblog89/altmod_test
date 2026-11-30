<?php
namespace Helpers;

/**
 * Single source of truth for all checkout/cart promotional discounts.
 * Both CartController (preview, before payment method is chosen) and
 * CheckoutController (final charge) call this — so the numbers shown on
 * the cart page always match what checkout actually charges.
 */
class OffersCalculator {

    public const FREE_SHIPPING_THRESHOLD  = 1999;  // ₹
    public const FLAT_SHIPPING_FEE        = 99;    // ₹ — charged below the threshold
    public const FIRST_ORDER_DISCOUNT_PCT = 10;    // % of subtotal, auto-applied on a user's first order
    public const MULTI_BUY_MIN_QTY        = 2;     // total item quantity in cart
    public const MULTI_BUY_DISCOUNT_PCT   = 10;    // % — computed on subtotal AFTER first-order discount
    public const PREPAID_DISCOUNT_PCT     = 5;     // % — computed on subtotal AFTER first-order discount

    /**
     * Shipping charge for a given subtotal — the ONE place this threshold
     * lives. Cart::getCartSummary() and anywhere else needing shipping
     * should call this instead of hardcoding a number.
     */
    public static function computeShipping(float $subtotal): float {
        return $subtotal >= self::FREE_SHIPPING_THRESHOLD ? 0.0 : (float) self::FLAT_SHIPPING_FEE;
    }

    /**
     * Full discount breakdown from cart items + subtotal.
     *
     * Order of operations (matters for the exact numbers):
     *   1. First-order discount = % of raw subtotal (only if isFirstOrder)
     *   2. Base after first-order = subtotal - firstOrderDiscount
     *   3. Multi-buy discount     = % of (base after first-order)
     *   4. Prepaid discount       = per-product online_payment_discount sum
     *                               + % of (base after first-order)
     *      (multi-buy and prepaid are each computed off the SAME reduced
     *      base — they don't compound on top of each other)
     */
    public static function computeDiscountBreakdown(array $cartItems, float $subtotal, bool $isFirstOrder): array {
        $totalQty = array_sum(array_map(fn($i) => (int) $i['quantity'], $cartItems));

        $firstOrderDiscount = $isFirstOrder
            ? round($subtotal * (self::FIRST_ORDER_DISCOUNT_PCT / 100), 2)
            : 0.0;

        $baseAfterFirstOrder = $subtotal - $firstOrderDiscount;

        $qualifiesMultiBuy = $totalQty >= self::MULTI_BUY_MIN_QTY;
        $multiBuyDiscount  = $qualifiesMultiBuy
            ? round($baseAfterFirstOrder * (self::MULTI_BUY_DISCOUNT_PCT / 100), 2)
            : 0.0;

        // Existing per-product online discount (products.online_payment_discount)
        $perProductOnlineDiscount = 0.0;
        foreach ($cartItems as $item) {
            $perUnit = (float) ($item['online_payment_discount'] ?? 0);
            $perProductOnlineDiscount += $perUnit * (int) $item['quantity'];
        }
        $perProductOnlineDiscount = round($perProductOnlineDiscount, 2);

        $prepaidExtraDiscount = round($baseAfterFirstOrder * (self::PREPAID_DISCOUNT_PCT / 100), 2);
        $prepaidDiscount      = round($perProductOnlineDiscount + $prepaidExtraDiscount, 2);

        return [
            'total_qty'              => $totalQty,
            'qualifies_multi_buy'    => $qualifiesMultiBuy,
            'first_order_discount'   => $firstOrderDiscount,
            'base_after_first_order' => $baseAfterFirstOrder,
            'multi_buy_discount'     => $multiBuyDiscount,
            'prepaid_discount'       => $prepaidDiscount,
        ];
    }
}
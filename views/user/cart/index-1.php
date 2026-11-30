<?php 
$pageCss = ['style', 'product'];
ob_start(); 
?>

<div class="cart-container py-5">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Home</a></li>
                    <li class="breadcrumb-item active">Shopping Cart</li>
                </ol>
            </nav>
        </div>
    </div>

    <?php if ($cart_summary['total_items'] > 0): ?>
    <div class="row">

        <!-- ── LEFT: Cart Items ─────────────────────────────────────── -->
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        Shopping Cart
                        <span class="badge bg-dark ms-1"><?= $cart_summary['total_items'] ?></span>
                    </h5>
                </div>

                <div class="card-body p-0">
                    <?php foreach ($cart_items as $item):
                        $stockQty = (int) $item['stock']; // COALESCE(ps.stock_quantity, p.stock)
                    ?>
                    <div class="cart-item p-3 border-bottom" data-cart-id="<?= $item['id'] ?>">
                        <div class="row align-items-center">

                            <!-- Image -->
                            <div class="col-md-2 col-3">
                                <a href="<?= BASE_URL ?>/product/<?= $item['product_slug'] ?>">
                                    <img src="<?= BASE_URL ?>/public/images/products/<?= $item['product_image'] ?? 'no-image.png' ?>"
                                         alt="<?= htmlspecialchars($item['product_name']) ?>"
                                         class="img-fluid rounded">
                                </a>
                            </div>

                            <!-- Details -->
                            <div class="col-md-3 col-9">
                                <h6 class="mb-1">
                                    <a href="<?= BASE_URL ?>/product/<?= $item['product_slug'] ?>"
                                       class="text-decoration-none text-dark">
                                        <?= htmlspecialchars($item['product_name']) ?>
                                    </a>
                                </h6>
                                <?php if (!empty($item['size_code'])): ?>
                                    <small class="text-muted d-block">
                                        Size: <strong><?= htmlspecialchars($item['size_code']) ?></strong>
                                    </small>
                                <?php endif; ?>
                                <?php if (!empty($item['brand_name'])): ?>
                                    <small class="text-muted d-block">Brand: <?= htmlspecialchars($item['brand_name']) ?></small>
                                <?php endif; ?>
                                <?php if ($item['discount_amount'] > 0): ?>
                                    <span class="badge bg-discount-cart-page mt-1">
                                        <?= $item['discount_percentage'] ?>% OFF
                                    </span>
                                <?php endif; ?>
                            </div>

                            <!-- Price -->
                            <div class="col-md-2 col-4 mt-2 mt-md-0">
                                <div class="fw-bold text-dark">₹<?= number_format($item['final_price'], 2) ?></div>
                                <?php if ($item['discount_amount'] > 0): ?>
                                    <small class="text-muted text-decoration-line-through d-block">
                                        ₹<?= number_format($item['base_price'], 2) ?>
                                    </small>
                                    <small class="text-success d-block">
                                        Save ₹<?= number_format($item['discount_amount'], 2) ?>
                                    </small>
                                <?php endif; ?>
                            </div>

                            <!-- Quantity — max = size-specific stock_quantity -->
                            <div class="col-md-2 col-4 mt-2 mt-md-0">
                                <div class="input-group input-group-sm">
                                    <button class="btn btn-outline-dark btn-qty-decrease" type="button"
                                            <?= $stockQty === 0 ? 'disabled' : '' ?>>
                                        <i class="bi bi-dash"></i>
                                    </button>
                                    <input type="number"
                                           class="form-control text-center cart-quantity"
                                           value="<?= $item['quantity'] ?>"
                                           min="1"
                                           max="<?= $stockQty ?>"
                                           readonly
                                           <?= $stockQty === 0 ? 'disabled' : '' ?>>
                                    <button class="btn btn-outline-dark btn-qty-increase" type="button"
                                            <?= $stockQty === 0 ? 'disabled' : '' ?>>
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                                <?php if ($stockQty === 0): ?>
                                    <small class="d-block mt-1 text-center text-danger fw-semibold">Out of stock</small>
                                <?php elseif ($stockQty <= 5): ?>
                                    <small class="d-block mt-1 text-center text-danger fw-semibold">
                                        Only <?= $stockQty ?> left!
                                    </small>
                                <?php else: ?>
                                    <small class="d-block mt-1 text-center text-muted">Stock: <?= $stockQty ?></small>
                                <?php endif; ?>
                            </div>

                            <!-- Item Total -->
                            <div class="col-md-2 col-4 mt-2 mt-md-0 text-center">
                                <div class="fw-bold item-total">₹<?= number_format($item['item_total'], 2) ?></div>
                                <?php if ($item['item_savings'] > 0): ?>
                                    <small class="text-success d-block item-savings">
                                        Saved: ₹<?= number_format($item['item_savings'], 2) ?>
                                    </small>
                                <?php endif; ?>
                            </div>

                            <!-- Remove -->
                            <div class="col-md-1 col-12 mt-2 mt-md-0 text-end">
                                <button class="btn btn-sm btn-outline-danger-remove btn-remove-cart"
                                        data-cart-id="<?= $item['id'] ?>">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>

                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="card-footer bg-white py-3">
                    <div class="row">
                        <div class="col-md-6">
                            <a href="<?= BASE_URL ?>/product" class="btn btn-outline-primary">
                                <i class="bi bi-arrow-left"></i> Continue Shopping
                            </a>
                        </div>
                        <div class="col-md-6 text-end">
                            <button class="btn btn-outline-danger-remove" id="btnClearCart">
                                <i class="bi bi-trash"></i> Clear Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── RIGHT: Order Summary ──────────────────────────────────── -->
        <div class="col-lg-4 summary-section">
            <div class="card shadow-sm mb-4 _sticky-top">
                <div class="card-header bg-dark-header text-white">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">

                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal (<?= $cart_summary['total_items'] ?> items)</span>
                        <span class="fw-bold" id="cartSubtotal">₹<?= number_format($cart_summary['subtotal'], 2) ?></span>
                    </div>

                    <?php if ($cart_summary['total_savings'] > 0): ?>
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span><i class="bi bi-tag-fill"></i> Total Savings</span>
                        <span class="fw-bold" id="cartSavings">-₹<?= number_format($cart_summary['total_savings'], 2) ?></span>
                    </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping</span>
                        <span id="shippingCharge">
                            <?= $cart_summary['shipping_charge'] == 0
                                ? '<span class="text-success fw-bold">FREE</span>'
                                : '₹' . number_format($cart_summary['shipping_charge'], 2) ?>
                        </span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="h5 mb-0">Total</span>
                        <span class="h5 mb-0 text-dark" id="cartTotal">
                            ₹<?= number_format($cart_summary['total'], 2) ?>
                        </span>
                    </div>

                    <?php if ($cart_summary['shipping_charge'] > 0): ?>
                    <div class="alert alert-info py-2 px-3 small mb-3" id="shippingNudge">
                        <i class="bi bi-info-circle"></i>
                        Add ₹<?= number_format(500 - $cart_summary['subtotal'], 2) ?> more for FREE shipping!
                    </div>
                    <?php else: ?>
                    <div class="alert alert-success py-2 px-3 small mb-3" id="shippingNudge">
                        <i class="bi bi-check-circle"></i> You're getting FREE shipping!
                    </div>
                    <?php endif; ?>

                    <!-- Coupon -->
                    <div class="mb-3">
                        <label class="form-label small">Have a Coupon Code?</label>
                        <div class="input-group input-group-sm">
                            <input type="text" class="form-control" id="couponCode" placeholder="Enter code">
                            <button class="btn btn-outline-coupon" type="button" id="btnApplyCoupon">Apply</button>
                        </div>
                        <div id="couponMessage" class="mt-1"></div>
                    </div>

                    <a href="<?= BASE_URL ?>/user/checkout" class="btn btn-dark w-100 btn-lg mb-2">
                        <i class="bi bi-lock"></i> Proceed to Checkout
                    </a>
                    <div class="text-center small text-muted mt-2">
                        <i class="bi bi-shield-check"></i> Safe and Secure Payments
                    </div>
                </div>
            </div>

            <!-- Offers -->
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-tag-fill text-success"></i> Available Offers</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0 small">
                        <li class="mb-2"><i class="bi bi-check-circle text-success"></i> Free shipping on orders above ₹500</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success"></i> 10% off on first order</li>
                        <li class="mb-0"><i class="bi bi-check-circle text-success"></i> Easy returns within 7 days</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

    <?php else: ?>
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm text-center py-5">
                <div class="card-body">
                    <i class="bi bi-cart-x display-1 text-muted mb-3"></i>
                    <h3>Your cart is empty</h3>
                    <p class="text-muted">Looks like you haven't added anything yet.</p>
                    <a href="<?= BASE_URL ?>/product" class="btn btn-dark mt-3 px-4 py-2">
                        <i class="bi bi-shop"></i> Start Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
.cart-item { transition: background-color .2s; }
.cart-item:hover { background-color: #f8f9fa; }
.cart-quantity { width: 52px; }
</style>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/app.php';
?>

<script>
$(document).ready(function () {

    /* ── Quantity +/- ──────────────────────────────────────── */
    $(document).on('click', '.btn-qty-increase, .btn-qty-decrease', function () {
        const $item   = $(this).closest('.cart-item');
        const cartId  = $item.data('cart-id');
        const $input  = $item.find('.cart-quantity');
        const current = parseInt($input.val());
        const maxQty  = parseInt($input.attr('max'));
        let   newQty  = current;

        if ($(this).hasClass('btn-qty-increase')) {
            if (current >= maxQty) {
                showNotification('error', 'Maximum available stock reached (' + maxQty + ' units)');
                return;
            }
            newQty = current + 1;
        } else {
            newQty = Math.max(current - 1, 1);
        }

        if (newQty !== current) updateCartQuantity(cartId, newQty, $item);
    });

    /* ── Remove ────────────────────────────────────────────── */
    $(document).on('click', '.btn-remove-cart', function () {
        const cartId = $(this).data('cart-id');
        const $item  = $(this).closest('.cart-item');
        if (confirm('Remove this item from cart?')) removeFromCart(cartId, $item);
    });

    /* ── Clear cart ────────────────────────────────────────── */
    $('#btnClearCart').on('click', function () {
        if (confirm('Clear your entire cart?')) {
            window.location.href = '<?= BASE_URL ?>/user/cart/clear';
        }
    });

    /* ── Coupon ────────────────────────────────────────────── */
    $('#btnApplyCoupon').on('click', function () {
        const code = $('#couponCode').val().trim();
        if (!code) { showCouponMessage('Please enter a coupon code', 'danger'); return; }
        applyCoupon(code);
    });

    /* ================================================================
       AJAX helpers
    ================================================================ */
    function updateCartQuantity(cartId, quantity, $item) {
        $.ajax({
            url:      '<?= BASE_URL ?>/user/cart/update',
            method:   'POST',
            data:     { cart_id: cartId, quantity: quantity },
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    $item.find('.cart-quantity').val(quantity).attr('max', res.max_qty);
                    $item.find('.item-total').text('₹' + fmt(res.item_total));
                    if (res.item_savings > 0) {
                        $item.find('.item-savings').text('Saved: ₹' + fmt(res.item_savings));
                    }
                    updateSummary(res);
                    showNotification('success', 'Cart updated');
                } else {
                    if (res.max_qty !== undefined) {
                        $item.find('.cart-quantity').attr('max', res.max_qty);
                    }
                    showNotification('error', res.message);
                }
            },
            error: function () { showNotification('error', 'Failed to update quantity'); }
        });
    }

    function removeFromCart(cartId, $item) {
        $.ajax({
            url:      '<?= BASE_URL ?>/user/cart/remove',
            method:   'POST',
            data:     { cart_id: cartId },
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    $item.fadeOut(300, function () {
                        $(this).remove();
                        if ($('.cart-item').length === 0) {
                            location.reload();
                        } else {
                            updateSummary(res);
                        }
                    });
                    showNotification('success', 'Item removed');
                } else {
                    showNotification('error', res.message);
                }
            },
            error: function () { showNotification('error', 'Failed to remove item'); }
        });
    }

    function applyCoupon(code) {
        $.ajax({
            url:      '<?= BASE_URL ?>/user/cart/apply-coupon',
            method:   'POST',
            data:     { coupon_code: code },
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    showCouponMessage(res.message, 'success');
                    updateSummary(res);
                    $('#couponCode').val('').prop('disabled', true);
                    $('#btnApplyCoupon').text('Remove').attr('id', 'btnRemoveCoupon');
                } else {
                    showCouponMessage(res.message, 'danger');
                }
            },
            error: function () { showCouponMessage('Failed to apply coupon', 'danger'); }
        });
    }

    function updateSummary(res) {
        if (res.cart_subtotal !== undefined) $('#cartSubtotal').text('₹' + fmt(res.cart_subtotal));
        if (res.cart_savings  !== undefined) $('#cartSavings').text('-₹' + fmt(res.cart_savings));
        if (res.cart_total    !== undefined) $('#cartTotal').text('₹' + fmt(res.cart_total));
        if (res.cart_shipping !== undefined) {
            if (parseFloat(res.cart_shipping) === 0) {
                $('#shippingCharge').html('<span class="text-success fw-bold">FREE</span>');
                $('#shippingNudge')
                    .removeClass('alert-info').addClass('alert-success')
                    .html('<i class="bi bi-check-circle"></i> You\'re getting FREE shipping!');
            } else {
                $('#shippingCharge').text('₹' + fmt(res.cart_shipping));
            }
        }
    }

    function showCouponMessage(msg, type) {
        const cls = type === 'success' ? 'alert-success' : 'alert-danger';
        $('#couponMessage').html('<div class="alert ' + cls + ' py-1 px-2 small mb-0">' + msg + '</div>');
        setTimeout(function () {
            $('#couponMessage').fadeOut(function () { $(this).html('').show(); });
        }, 3500);
    }

    function showNotification(type, message) {
        const cls = type === 'success' ? 'alert-success' : 'alert-danger';
        const $n  = $('<div class="alert ' + cls + ' alert-dismissible fade show position-fixed shadow" '
                    + 'style="top:20px;right:20px;z-index:9999;min-width:220px;" role="alert">'
                    + message
                    + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
        $('body').append($n);
        setTimeout(function () { $n.alert('close'); }, 3000);
    }

    function fmt(n) { return parseFloat(n).toFixed(2); }
});
</script>
<?php 
$pageCss = ['style', 'product', 'cart'];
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
            <div class="cart-card">
                <div class="cart-card-header">
                    <h5>
                        Shopping Cart
                        <span class="cart-count-badge"><?= $cart_summary['total_items'] ?></span>
                    </h5>
                </div>

                <div class="cart-card-body">
                    <?php foreach ($cart_items as $item):
                        $stockQty = (int) $item['stock']; // COALESCE(ps.stock_quantity, p.stock)
                    ?>
                    <div class="cart-item" data-cart-id="<?= $item['id'] ?>">
                        <div class="row align-items-center">

                            <!-- Image -->
                            <div class="col-md-2 col-3">
                                <a href="<?= BASE_URL ?>/product/<?= $item['product_slug'] ?>">
                                    <img src="<?= BASE_URL ?>/public/images/products/<?= $item['product_image'] ?? 'no-image.png' ?>"
                                         alt="<?= htmlspecialchars($item['product_name']) ?>"
                                         class="cart-item-img">
                                </a>
                            </div>

                            <!-- Details -->
                            <div class="col-md-3 col-9">
                                <h6 class="mb-1">
                                    <a href="<?= BASE_URL ?>/product/<?= $item['product_slug'] ?>"
                                       class="cart-item-name">
                                        <?= htmlspecialchars($item['product_name']) ?>
                                    </a>
                                </h6>
                                <?php if (!empty($item['size_code'])): ?>
                                    <small class="cart-item-meta">
                                        Size: <strong><?= htmlspecialchars($item['size_code']) ?></strong>
                                    </small>
                                <?php endif; ?>
                                <?php if (!empty($item['brand_name'])): ?>
                                    <small class="cart-item-meta">Brand: <?= htmlspecialchars($item['brand_name']) ?></small>
                                <?php endif; ?>
                                <?php if ($item['discount_amount'] > 0): ?>
                                    <span class="cart-discount-pill">
                                        <?= $item['discount_percentage'] ?>% OFF
                                    </span>
                                <?php endif; ?>
                            </div>

                            <!-- Price -->
                            <div class="col-md-2 col-4 mt-2 mt-md-0">
                                <div class="cart-item-price">₹<?= number_format($item['final_price'], 2) ?></div>
                                <?php if ($item['discount_amount'] > 0): ?>
                                    <small class="cart-item-price-strike">
                                        ₹<?= number_format($item['base_price'], 2) ?>
                                    </small>
                                    <small class="cart-item-savings">
                                        Save ₹<?= number_format($item['discount_amount'], 2) ?>
                                    </small>
                                <?php endif; ?>
                            </div>

                            <!-- Quantity — max = size-specific stock_quantity -->
                            <div class="col-md-2 col-4 mt-2 mt-md-0">
                                <div class="cart-qty-group">
                                    <button class="cart-qty-btn btn-qty-decrease" type="button"
                                            <?= $stockQty === 0 ? 'disabled' : '' ?>>
                                        <i class="bi bi-dash"></i>
                                    </button>
                                    <input type="number"
                                           class="cart-qty-input cart-quantity"
                                           value="<?= $item['quantity'] ?>"
                                           min="1"
                                           max="<?= $stockQty ?>"
                                           readonly
                                           <?= $stockQty === 0 ? 'disabled' : '' ?>>
                                    <button class="cart-qty-btn btn-qty-increase" type="button"
                                            <?= $stockQty === 0 ? 'disabled' : '' ?>>
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                                <?php if ($stockQty === 0): ?>
                                    <small class="cart-stock-note cart-stock-out">Out of stock</small>
                                <?php elseif ($stockQty <= 5): ?>
                                    <small class="cart-stock-note cart-stock-low">
                                        Only <?= $stockQty ?> left!
                                    </small>
                                <?php else: ?>
                                    <small class="cart-stock-note cart-stock-ok">Stock: <?= $stockQty ?></small>
                                <?php endif; ?>
                            </div>

                            <!-- Item Total -->
                            <div class="col-md-2 col-4 mt-2 mt-md-0">
                                <div class="cart-item-total item-total">₹<?= number_format($item['item_total'], 2) ?></div>
                                <?php if ($item['item_savings'] > 0): ?>
                                    <small class="cart-item-savings-mini item-savings">
                                        Saved: ₹<?= number_format($item['item_savings'], 2) ?>
                                    </small>
                                <?php endif; ?>
                            </div>

                            <!-- Remove -->
                            <div class="col-md-1 col-12 mt-2 mt-md-0 text-end">
                                <button class="cart-remove-btn btn-remove-cart"
                                        data-cart-id="<?= $item['id'] ?>">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>

                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-card-footer">
                    <div class="row">
                        <div class="col-md-6">
                            <a href="<?= BASE_URL ?>/product" class="cart-btn cart-btn-outline">
                                <i class="bi bi-arrow-left"></i> Continue Shopping
                            </a>
                        </div>
                        <div class="col-md-6 text-end">
                            <button class="cart-btn cart-btn-danger-outline" id="btnClearCart">
                                <i class="bi bi-trash"></i> Clear Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── RIGHT: Order Summary ──────────────────────────────────── -->
        <div class="col-lg-4 summary-section">
            <div class="cart-summary-card">
                <div class="cart-summary-header">
                    <h5>🛍️ Order Summary</h5>
                </div>
                <div class="cart-summary-body">

                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal (<?= $cart_summary['total_items'] ?> items)</span>
                        <span class="fw-bold" id="cartSubtotal">₹<?= number_format($cart_summary['subtotal'], 2) ?></span>
                    </div>

                    <?php if ($cart_summary['total_savings'] > 0 || $isFirstOrder || $qualifiesMultiBuy): ?>
                    <div class="discounts-applied-label" id="discountsAppliedLabel">Discounts Applied</div>
                    <?php endif; ?>

                    <?php if ($cart_summary['total_savings'] > 0): ?>
                    <div class="d-flex justify-content-between mb-1 text-success" id="productDiscountRow">
                        <span>🏷️ Product Discount</span>
                        <span id="cartSavings">-₹<?= number_format($cart_summary['total_savings'], 2) ?></span>
                    </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between mb-1 text-success <?= $isFirstOrder ? '' : 'd-none' ?>" id="firstOrderRow">
                        <span>🎁 WELCOME10 (First Order)</span>
                        <span id="firstOrderAmt">-₹<?= number_format($firstOrderDiscount, 2) ?></span>
                    </div>

                    <div class="d-flex justify-content-between mb-1 text-success <?= $qualifiesMultiBuy ? '' : 'd-none' ?>" id="multiBuyRow">
                        <span>🛍️ Buy 2 &amp; Save 10%</span>
                        <span id="multiBuyAmt">-₹<?= number_format($multiBuyDiscount, 2) ?></span>
                    </div>

                    <?php if (!$qualifiesMultiBuy): ?>
                    <a href="<?= BASE_URL ?>/product" class="cart-btn cart-btn-outline w-100 my-2" id="multiBuyNudge" style="padding:8px;font-size:0.8rem;">
                        <i class="bi bi-plus-circle"></i> Add 1 More Item & Save 10%
                    </a>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between mb-1 mt-2">
                        <span>Shipping</span>
                        <span id="shippingCharge">
                            <?= $cart_summary['shipping_charge'] == 0
                                ? '<span class="text-success fw-bold">FREE</span>'
                                : '₹' . number_format($cart_summary['shipping_charge'], 2) ?>
                        </span>
                    </div>
                    <div class="shipping-subnote">₹<?= $flatShippingFee ?> for orders below ₹<?= number_format($freeShippingThreshold) ?></div>

                    <hr>

                    <div class="cart-total-row mb-3">
                        <span class="label">Total</span>
                        <span class="value" id="cartTotal">
                            ₹<?= number_format(max(0, $cart_summary['total'] - $firstOrderDiscount - $multiBuyDiscount), 2) ?>
                        </span>
                    </div>

                    <?php if ($cart_summary['shipping_charge'] > 0): ?>
                    <div class="cart-nudge cart-nudge-info" id="shippingNudge">
                        <i class="bi bi-info-circle"></i>
                        Add ₹<?= number_format($amountToFreeShipping, 2) ?> more for FREE shipping!
                    </div>
                    <?php else: ?>
                    <div class="cart-nudge cart-nudge-success" id="shippingNudge">
                        <i class="bi bi-check-circle"></i> You're getting FREE shipping!
                    </div>
                    <?php endif; ?>

                    <!-- Coupon -->
                    <div class="mb-3">
                        <label class="form-label small">Have a Coupon Code?</label>
                        <div class="cart-coupon-group">
                            <input type="text" class="cart-coupon-input" id="couponCode" placeholder="Enter code">
                            <button class="cart-coupon-btn" type="button" id="btnApplyCoupon">Apply</button>
                        </div>
                        <div id="couponMessage" class="mt-1"></div>
                    </div>

                    <a href="<?= BASE_URL ?>/user/checkout" class="cart-btn cart-btn-dark cart-btn-lg mb-2">
                        <i class="bi bi-lock"></i> Proceed to Checkout
                    </a>
                    <div class="text-center small text-muted mt-2">
                        <i class="bi bi-shield-check"></i> Safe and Secure Payments
                    </div>
                </div>
            </div>

            <!-- Offers -->
            <div class="cart-offers-card">
                <div class="cart-offers-header">
                    <h6><i class="bi bi-tag-fill"></i> Available Offers</h6>
                </div>
                <div class="cart-offers-body">
                    <ul class="offers-mini-list">
                        <li>
                            <i class="bi bi-<?= $isFirstOrder ? 'check-circle-fill text-success' : 'gift text-muted' ?>"></i>
                            10% OFF on your first order : (code WELCOME10, auto-applied)
                        </li>
                        <li>
                            <i class="bi bi-truck text-success"></i>
                            FREE shipping on orders above ₹<?= number_format($freeShippingThreshold) ?>
                        </li>
                        <li>
                            <i class="bi bi-credit-card text-success"></i>
                            Extra 5% OFF on prepaid orders (UPI, Cards, Net Banking)
                        </li>
                        <li>
                            <i class="bi bi-<?= $qualifiesMultiBuy ? 'check-circle-fill text-success' : 'bag text-muted' ?>"></i>
                            Buy 2 or more &amp; save an extra 10%
                        </li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

    <?php else: ?>
    <div class="row">
        <div class="col-12">
            <div class="cart-empty-card">
                <i class="bi bi-cart-x"></i>
                <h3>Your cart is empty</h3>
                <p>Looks like you haven't added anything yet.</p>
                <a href="<?= BASE_URL ?>/product" class="cart-btn cart-btn-dark px-4 py-2">
                    <i class="bi bi-shop"></i> Start Shopping
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<div id="customConfirmOverlay" class="custom-confirm-overlay">
    <div class="custom-confirm-box">
        <div class="custom-confirm-icon">
            <i class="bi bi-exclamation-triangle"></i>
        </div>
        <h5 class="custom-confirm-title" id="customConfirmTitle">Are you sure?</h5>
        <p class="custom-confirm-msg" id="customConfirmMsg"></p>
        <div class="custom-confirm-actions">
            <button type="button" class="custom-confirm-btn custom-confirm-cancel" id="customConfirmCancel">Cancel</button>
            <button type="button" class="custom-confirm-btn custom-confirm-ok" id="customConfirmOk">Confirm</button>
        </div>
    </div>
</div>


<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/app.php';
?>

<script>
$(document).ready(function () {

    function showCustomConfirm(message, onConfirm) {
        const $overlay = $('#customConfirmOverlay');
        $('#customConfirmMsg').text(message);
        $overlay.addClass('show');

        function close() {
            $overlay.removeClass('show');
            $('#customConfirmOk').off('click');
            $('#customConfirmCancel').off('click');
            $overlay.off('click');
        }

        $('#customConfirmOk').one('click', function () {
            close();
            onConfirm();
        });
        $('#customConfirmCancel').one('click', close);
        $overlay.one('click', function (e) {
            if (e.target === this) close();
        });
    }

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

    $(document).on('click', '.btn-remove-cart', function () {
        const cartId = $(this).data('cart-id');
        const $item  = $(this).closest('.cart-item');
        showCustomConfirm('Remove this item from cart?', function () {
            removeFromCart(cartId, $item);
        });
    });

    $('#btnClearCart').on('click', function () {
        showCustomConfirm('Clear your entire cart?', function () {
            window.location.href = '<?= BASE_URL ?>/user/cart/clear';
        });
    });

    $('#btnApplyCoupon').on('click', function () {
        const code = $('#couponCode').val().trim();
        if (!code) { showCouponMessage('Please enter a coupon code', 'danger'); return; }
        applyCoupon(code);
    });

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
                    .removeClass('cart-nudge-info').addClass('cart-nudge-success')
                    .html('<i class="bi bi-check-circle"></i> You\'re getting FREE shipping!');
            } else {
                $('#shippingCharge').text('₹' + fmt(res.cart_shipping));
            }
        }

        if (res.qualifies_multi_buy !== undefined) {
            if (res.qualifies_multi_buy) {
                $('#multiBuyAmt').text('-₹' + fmt(res.multi_buy_discount));
                $('#multiBuyRow').removeClass('d-none');
                $('#multiBuyNudge').hide();
            } else {
                $('#multiBuyRow').addClass('d-none');
                $('#multiBuyNudge').show();
            }
        }

        if (res.first_order_discount !== undefined) {
            if (res.is_first_order && res.first_order_discount > 0) {
                $('#firstOrderAmt').text('-₹' + fmt(res.first_order_discount));
                $('#firstOrderRow').removeClass('d-none');
            } else {
                $('#firstOrderRow').addClass('d-none');
            }
        }

        var anyDiscountVisible = $('#productDiscountRow').is(':visible')
            || !$('#firstOrderRow').hasClass('d-none')
            || !$('#multiBuyRow').hasClass('d-none');
        $('#discountsAppliedLabel').toggle(anyDiscountVisible);
    }

    function showCouponMessage(msg, type) {
        const cls = type === 'success' ? 'cart-toast-success' : 'cart-toast-danger';
        $('#couponMessage').html('<div class="cart-toast ' + cls + '">' + msg + '</div>');
        setTimeout(function () {
            $('#couponMessage').fadeOut(function () { $(this).html('').show(); });
        }, 3500);
    }

    function showNotification(type, message) {
        const cls = type === 'success' ? 'cart-toast-success' : 'cart-toast-danger';
        const $n  = $('<div class="cart-toast ' + cls + ' position-fixed" '
                    + 'style="top:20px;right:20px;z-index:9999;min-width:220px;" role="alert">'
                    + message + '</div>');
        $('body').append($n);
        setTimeout(function () { $n.fadeOut(300, function(){ $(this).remove(); }); }, 3000);
    }

    function fmt(n) { return parseFloat(n).toFixed(2); }
});
</script>
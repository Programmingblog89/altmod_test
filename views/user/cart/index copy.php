<?php
// views/user/cart/index.php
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
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Shopping Cart (<?= $cart_summary['total_items'] ?> items)</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php foreach ($cart_items as $item): ?>
                        <div class="cart-item p-3 border-bottom" data-cart-id="<?= $item['id'] ?>">
                            <div class="row align-items-center">
                                <!-- Product Image -->
                                <div class="col-md-2 col-3">
                                    <a href="<?= BASE_URL ?>/product/<?= $item['product_slug'] ?>">
                                        <img src="<?= BASE_URL ?>/public/images/products/<?= $item['product_image'] ?? 'no-image.png' ?>" 
                                             alt="<?= htmlspecialchars($item['product_name']) ?>" 
                                             class="img-fluid rounded">
                                    </a>
                                </div>
                                
                                <!-- Product Details -->
                                <div class="col-md-3 col-9">
                                    <h6 class="mb-1">
                                        <a href="<?= BASE_URL ?>/product/<?= $item['product_slug'] ?>" 
                                           class="text-decoration-none text-dark">
                                            <?= htmlspecialchars($item['product_name']) ?>
                                        </a>
                                    </h6>
                                    <?php if ($item['size_code']): ?>
                                        <small class="text-muted d-block">Size: <?= htmlspecialchars($item['size_code']) ?></small>
                                    <?php endif; ?>
                                    <?php if ($item['brand_name']): ?>
                                        <small class="text-muted d-block">Brand: <?= htmlspecialchars($item['brand_name']) ?></small>
                                    <?php endif; ?>
                                    
                                    <!-- Discount Badge -->
                                    <?php if ($item['discount_amount'] > 0): ?>
                                        <span class="badge bg-discount-cart-page mt-1">
                                            <?= $item['discount_percentage'] ?>% OFF
                                        </span>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Price -->
                                <div class="col-md-2 col-4 mt-2 mt-md-0">
                                    <div class="price-info">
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
                                </div>
                                
                                <!-- Quantity -->
                                <div class="col-md-2 col-4 mt-2 mt-md-0">
                                    <div class="input-group input-group-sm">
                                        <button class="btn btn-outline-dark btn-qty-decrease" type="button">
                                            <i class="bi bi-dash"></i>
                                        </button>
                                        <input type="number" class="form-control text-center cart-quantity" 
                                               value="<?= $item['quantity'] ?>" 
                                               min="1" 
                                               max="<?= $item['stock'] ?>" 
                                               readonly>
                                        <button class="btn btn-outline-dark btn-qty-increase" type="button">
                                            <i class="bi bi-plus"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted d-block mt-1 text-center">Stock: <?= $item['stock'] ?></small>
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
                                
                                <!-- Remove Button -->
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

            <!-- Order Summary -->
            <div class="col-lg-4 summary-section">
                <div class="card shadow-sm mb-4 _sticky-top">
                    <div class="card-header bg-dark-header text-white">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <!-- Subtotal -->
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal (<?= $cart_summary['total_items'] ?> items)</span>
                            <span class="fw-bold" id="cartSubtotal">₹<?= number_format($cart_summary['subtotal'], 2) ?></span>
                        </div>
                        
                        <!-- Savings -->
                        <?php if ($cart_summary['total_savings'] > 0): ?>
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span><i class="bi bi-tag-fill"></i> Total Savings</span>
                            <span class="fw-bold" id="cartSavings">-₹<?= number_format($cart_summary['total_savings'], 2) ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Shipping -->
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span>
                            <span id="shippingCharge">
                                <?= $cart_summary['shipping_charge'] === 0 ? '<span class="text-success fw-bold">FREE</span>' : '₹' . number_format($cart_summary['shipping_charge'], 2) ?>
                            </span>
                        </div>
                        
                        <hr>
                        
                        <!-- Total -->
                        <div class="d-flex justify-content-between mb-3">
                            <span class="h5 mb-0">Total</span>
                            <span class="h5 mb-0 text-dark" id="cartTotal">
                                ₹<?= number_format($cart_summary['total'], 2) ?>
                            </span>
                        </div>
                        
                        <!-- Free Shipping Alert -->
                        <?php if ($cart_summary['shipping_charge'] > 0): ?>
                        <div class="alert alert-info py-2 px-3 small mb-3">
                            <i class="bi bi-info-circle"></i> Add ₹<?= number_format(500 - $cart_summary['subtotal'], 2) ?> more to get FREE shipping!
                        </div>
                        <?php else: ?>
                        <div class="alert alert-success py-2 px-3 small mb-3">
                            <i class="bi bi-check-circle"></i> You're getting FREE shipping!
                        </div>
                        <?php endif; ?>
                        
                        <!-- Coupon Code -->
                        <div class="mb-3">
                            <label class="form-label small">Have a Coupon Code?</label>
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control" id="couponCode" placeholder="Enter code">
                                <button class="btn btn-outline-coupon" type="button" id="btnApplyCoupon">
                                    Apply
                                </button>
                            </div>
                            <div id="couponMessage" class="mt-1"></div>
                        </div>

                        <!-- Checkout Button -->
                        <a href="<?= BASE_URL ?>/user/checkout" class="btn btn-dark w-100 btn-lg mb-2">
                            <i class="bi bi-lock"></i> Proceed to Checkout
                        </a>
                        
                        <div class="text-center small text-muted mt-2">
                            <i class="bi bi-shield-check"></i> Safe and Secure Payments
                        </div>
                    </div>
                </div>

                <!-- Offers Card -->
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
        <!-- Empty Cart -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm text-center py-5">
                    <div class="card-body">
                        <i class="bi bi-cart-x display-1 text-muted mb-3"></i>
                        <h3>Your cart is empty</h3>
                        <p class="text-muted">Looks like you haven't added anything to your cart yet.</p>
                        <a href="<?= BASE_URL ?>/product" class="btn btn-dark mt-3 ps-4 pe-4 pt-2 pb-2">
                            <i class="bi bi-shop"></i> Start Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.cart-item {
    transition: background-color 0.2s;
}
.cart-item:hover {
    background-color: #f8f9fa;
}
.cart-quantity {
    width: 60px;
}
.btn-qty-decrease,
.btn-qty-increase {
    padding: 0.25rem 0.5rem;
}
.price-info {
    line-height: 1.4;
}
</style>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/app.php';
?>

<script>
$(document).ready(function() {
    
    // Update quantity
    $('.btn-qty-increase, .btn-qty-decrease').on('click', function() {
        const $cartItem = $(this).closest('.cart-item');
        const cartId = $cartItem.data('cart-id');
        const $qtyInput = $cartItem.find('.cart-quantity');
        const currentQty = parseInt($qtyInput.val());
        const maxQty = parseInt($qtyInput.attr('max'));
        
        let newQty = currentQty;
        
        if ($(this).hasClass('btn-qty-increase')) {
            newQty = Math.min(currentQty + 1, maxQty);
        } else {
            newQty = Math.max(currentQty - 1, 1);
        }
        
        if (newQty !== currentQty) {
            updateCartQuantity(cartId, newQty, $cartItem);
        }
    });
    
    // Remove from cart
    $('.btn-remove-cart').on('click', function() {
        const cartId = $(this).data('cart-id');
        const $cartItem = $(this).closest('.cart-item');
        
        if (confirm('Are you sure you want to remove this item?')) {
            removeFromCart(cartId, $cartItem);
        }
    });
    
    // Clear cart
    $('#btnClearCart').on('click', function() {
        if (confirm('Are you sure you want to clear your entire cart?')) {
            window.location.href = '<?= BASE_URL ?>/user/cart/clear';
        }
    });
    
    // Apply coupon
    $('#btnApplyCoupon').on('click', function() {
        const couponCode = $('#couponCode').val().trim();
        
        if (!couponCode) {
            showCouponMessage('Please enter a coupon code', 'danger');
            return;
        }
        
        applyCoupon(couponCode);
    });
    
    // Update cart quantity function
    function updateCartQuantity(cartId, quantity, $cartItem) {
        $.ajax({
            url: '<?= BASE_URL ?>/user/cart/update',
            method: 'POST',
            data: {
                cart_id: cartId,
                quantity: quantity
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Update item total
                    $cartItem.find('.item-total').text('₹' + formatNumber(response.item_total));
                    
                    if (response.item_savings > 0) {
                        $cartItem.find('.item-savings').text('Saved: ₹' + formatNumber(response.item_savings));
                    }
                    
                    // Update quantity input
                    $cartItem.find('.cart-quantity').val(quantity);
                    
                    // Update cart summary
                    $('#cartSubtotal').text('₹' + formatNumber(response.cart_subtotal));
                    $('#cartSavings').text('-₹' + formatNumber(response.cart_savings));
                    $('#cartTotal').text('₹' + formatNumber(response.cart_total));
                    
                    // Update shipping
                    if (response.cart_shipping === 0) {
                        $('#shippingCharge').html('<span class="text-success fw-bold">FREE</span>');
                    } else {
                        $('#shippingCharge').text('₹' + formatNumber(response.cart_shipping));
                    }
                    
                    showNotification('success', 'Cart updated successfully');
                } else {
                    showNotification('error', response.message);
                }
            },
            error: function() {
                showNotification('error', 'Failed to update quantity');
            }
        });
    }
    
    // Remove from cart function
    function removeFromCart(cartId, $cartItem) {
        $.ajax({
            url: '<?= BASE_URL ?>/user/cart/remove',
            method: 'POST',
            data: {
                cart_id: cartId
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $cartItem.fadeOut(300, function() {
                        $(this).remove();
                        
                        // Check if cart is empty
                        if ($('.cart-item').length === 0) {
                            location.reload();
                        } else {
                            // Update cart summary
                            $('#cartSubtotal').text('₹' + formatNumber(response.cart_subtotal));
                            $('#cartSavings').text('-₹' + formatNumber(response.cart_savings));
                            $('#cartTotal').text('₹' + formatNumber(response.cart_total));
                            
                            if (response.cart_shipping === 0) {
                                $('#shippingCharge').html('<span class="text-success fw-bold">FREE</span>');
                            } else {
                                $('#shippingCharge').text('₹' + formatNumber(response.cart_shipping));
                            }
                        }
                    });
                    
                    showNotification('success', 'Product removed from cart');
                } else {
                    showNotification('error', response.message);
                }
            },
            error: function() {
                showNotification('error', 'Failed to remove item');
            }
        });
    }
    
    // Apply coupon function
    function applyCoupon(couponCode) {
        $.ajax({
            url: '<?= BASE_URL ?>/user/cart/apply-coupon',
            method: 'POST',
            data: {
                coupon_code: couponCode
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showCouponMessage(response.message, 'success');
                    
                    // Update cart summary
                    $('#cartSubtotal').text('₹' + formatNumber(response.cart_subtotal));
                    $('#cartSavings').text('-₹' + formatNumber(response.cart_savings));
                    $('#cartTotal').text('₹' + formatNumber(response.cart_total));
                    
                    $('#couponCode').val('').prop('disabled', true);
                    $('#btnApplyCoupon').text('Remove').attr('id', 'btnRemoveCoupon');
                } else {
                    showCouponMessage(response.message, 'danger');
                }
            },
            error: function() {
                showCouponMessage('Failed to apply coupon', 'danger');
            }
        });
    }
    
    // Show coupon message
    function showCouponMessage(message, type) {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        $('#couponMessage').html(`<div class="alert ${alertClass} py-1 px-2 small mb-0">${message}</div>`);
        
        setTimeout(function() {
            $('#couponMessage').fadeOut(function() {
                $(this).html('').show();
            });
        }, 3000);
    }
    
    // Format number
    function formatNumber(num) {
        return parseFloat(num).toFixed(2);
    }
    
    // Show notification
    function showNotification(type, message) {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const notification = $(`<div class="alert ${alertClass} alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999;" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>`);
        
        $('body').append(notification);
        
        setTimeout(function() {
            notification.alert('close');
        }, 3000);
    }
});
</script>
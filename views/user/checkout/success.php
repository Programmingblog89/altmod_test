<?php 
$pageCss = ['style', 'product', 'checkout'];
ob_start(); 
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Success Message -->
            <div class="confirm-success-card">
                <div class="confirm-success-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <h2>Order Placed Successfully!</h2>
                <p class="subtitle">
                    Thank you for your order. We've received your order and will process it soon.
                </p>

                <div class="confirm-order-number-box">
                    <p>Your Order Number</p>
                    <h3><?= htmlspecialchars($order['order_number']) ?></h3>
                </div>

                <p class="confirm-email-note">
                    A confirmation email has been sent to <strong><?= htmlspecialchars($order['email']) ?></strong>
                </p>
            </div>

            <!-- Order Details -->
            <div class="confirm-card">
                <div class="confirm-card-header">
                    <h5>Order Details</h5>
                </div>
                <div class="confirm-card-body">
                    <div class="row mb-3">
                        <div class="col-6">
                            <p class="confirm-label">Order Number</p>
                            <p class="confirm-value"><?= htmlspecialchars($order['order_number']) ?></p>
                        </div>
                        <div class="col-6">
                            <p class="confirm-label">Order Date</p>
                            <p class="confirm-value"><?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-6">
                            <p class="confirm-label">Payment Method</p>
                            <p class="confirm-value text-capitalize">
                                <?= $order['payment_method'] === 'cod' ? 'Cash on Delivery' : 'Online Payment' ?>
                            </p>
                        </div>
                        <div class="col-6">
                            <p class="confirm-label">Order Status</p>
                            <span class="confirm-status-badge"><?= $order['order_status'] ?></span>
                        </div>
                    </div>

                    <hr style="border-color:#f0ece6;">

                    <h6 class="mb-3" style="font-weight:700;color:#2c2c2c;">Shipping Address</h6>
                    <address class="confirm-address">
                        <strong><?= htmlspecialchars($order['full_name']) ?></strong><br>
                        <?= htmlspecialchars($order['address_line1']) ?><br>
                        <?php if ($order['address_line2']): ?>
                            <?= htmlspecialchars($order['address_line2']) ?><br>
                        <?php endif; ?>
                        <?= htmlspecialchars($order['city']) ?>, <?= htmlspecialchars($order['state']) ?> - <?= htmlspecialchars($order['pincode']) ?><br>
                        <?= htmlspecialchars($order['country']) ?><br>
                        Phone: <?= htmlspecialchars($order['phone']) ?>
                    </address>
                </div>
            </div>

            <!-- Order Items -->
            <div class="confirm-card">
                <div class="confirm-card-header">
                    <h5>Ordered Items</h5>
                </div>
                <div class="confirm-card-body p-0" style="padding:0;">
                    <div class="table-responsive">
                        <table class="confirm-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Size</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Price</th>
                                    <th class="text-end">Discount</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order['items'] as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if ($item['image_path']): ?>
                                                <img src="<?= BASE_URL ?>/public/images/products/<?= $item['image_path'] ?>" 
                                                     alt="<?= htmlspecialchars($item['product_name']) ?>" 
                                                     class="confirm-item-img me-2">
                                            <?php endif; ?>
                                            <div>
                                                <div class="confirm-item-name"><?= htmlspecialchars($item['product_name']) ?></div>
                                                <?php if ($item['product_slug']): ?>
                                                    <a href="<?= BASE_URL ?>/product/<?= $item['product_slug'] ?>" 
                                                       class="confirm-item-link">View Product</a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?= $item['size_name'] ? htmlspecialchars($item['size_name']) : '-' ?>
                                    </td>
                                    <td class="text-center"><?= $item['quantity'] ?></td>
                                    <td class="text-end">
                                        <div><?= '₹' . number_format($item['final_price'], 2) ?></div>
                                        <?php if ($item['discount_amount'] > 0): ?>
                                            <span class="confirm-price-strike">
                                                ₹<?= number_format($item['base_price'], 2) ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end" style="color:#15803D;">
                                        <?php if ($item['discount_amount'] > 0): ?>
                                            -₹<?= number_format($item['discount_amount'], 2) ?>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end confirm-item-name">₹<?= number_format($item['subtotal'], 2) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="confirm-table-footer">
                    <div class="confirm-totals">
                        <div class="confirm-totals-row">
                            <span>Subtotal</span>
                            <span>₹<?= number_format($order['subtotal'], 2) ?></span>
                        </div>

                        <?php if ($order['discount_amount'] > 0): ?>
                        <div class="confirm-totals-row discount">
                            <span><i class="bi bi-tag-fill"></i> Total Discount</span>
                            <span>-₹<?= number_format($order['discount_amount'], 2) ?></span>
                        </div>
                        <?php endif; ?>

                        <div class="confirm-totals-row">
                            <span>Shipping</span>
                            <span>
                                <?= $order['shipping_charge'] == 0 ? '<span style="color:#15803D;font-weight:700;">FREE</span>' : '₹' . number_format($order['shipping_charge'], 2) ?>
                            </span>
                        </div>

                        <hr style="border-color:#f0ece6;">

                        <div class="confirm-totals-grand">
                            <span>Total Amount</span>
                            <span>₹<?= number_format($order['total_amount'], 2) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="confirm-actions-card">
                <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                    <a href="<?= BASE_URL ?>/user/orders" class="confirm-btn">
                        <i class="bi bi-list-ul"></i> View All Orders
                    </a>
                    <a href="<?= BASE_URL ?>/product" class="confirm-btn">
                        <i class="bi bi-shop"></i> Continue Shopping
                    </a>
                </div>

                <p class="confirm-help-note">
                    Need help? <a href="<?= BASE_URL ?>/contact">Contact Us</a>
                </p>
            </div>

            <!-- What's Next -->
            <div class="confirm-next-card">
                <h6><i class="bi bi-info-circle"></i> What Happens Next?</h6>
                <ul>
                    <li>We'll send you an email confirmation shortly</li>
                    <li>Your order will be processed within 1-2 business days</li>
                    <li>You'll receive tracking information once shipped</li>
                    <li>Expected delivery: 5-7 business days</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/app.php';
?>
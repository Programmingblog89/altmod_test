<?php
$pageCss = ['style', 'user'];
ob_start();

$statusColors = [
    'pending'    => 'warning',
    'confirmed'  => 'info',
    'processing' => 'primary',
    'awaiting_balance_payment' => 'warning',
    'shipped'    => 'info',
    'delivered'  => 'success',
    'cancelled'  => 'danger',
    'returned'   => 'secondary',
];
$statusColor  = $statusColors[$order['order_status']] ?? 'secondary';

$paymentStatusColors = [
    'pending'  => 'warning',
    'paid'     => 'success',
    'failed'   => 'danger',
    'refunded' => 'info',
];
$paymentColor = $paymentStatusColors[$order['payment_status']] ?? 'secondary';

$returnStatusLabels = [
    'none'                     => null,
    'return_requested'         => 'Return Requested',
    'return_under_review'      => 'Return Under Review',
    'return_approved'          => 'Return Approved',
    'return_rejected'          => 'Return Rejected',
    'return_pickup_scheduled'  => 'Pickup Scheduled',
    'return_pickup_failed'     => 'Pickup Failed',
    'return_picked_up'         => 'Picked Up',
    'return_in_transit'        => 'Return In Transit',
    'return_received'          => 'Return Received',
    'qc_in_progress'           => 'QC In Progress',
    'qc_passed'                => 'QC Passed',
    'qc_failed'                => 'QC Failed',
    'refund_initiated'         => 'Refund Initiated',
    'refund_completed'         => 'Refund Completed',
];

$returnStatusColors = [
    'return_requested'         => 'warning',
    'return_under_review'      => 'info',
    'return_approved'          => 'primary',
    'return_rejected'          => 'danger',
    'return_pickup_scheduled'  => 'info',
    'return_pickup_failed'     => 'danger',
    'return_picked_up'         => 'info',
    'return_in_transit'        => 'primary',
    'return_received'          => 'primary',
    'qc_in_progress'           => 'warning',
    'qc_passed'                => 'success',
    'qc_failed'                => 'danger',
    'refund_initiated'         => 'info',
    'refund_completed'         => 'success',
];

$rs = $order['return_status'] ?? 'none';

// Collect tracking info from items
$trackingInfo = [];
foreach ($order_items as $item) {
    if (!empty($item['tracking_number'])) {
        $trackingInfo[] = $item;
    }
}

// FIX: custom order awaiting the second (balance) payment — production is
// done, balance not yet collected, and a live payment link is on file.
$balanceDueForPay = !empty($order['is_custom_order'])
    && !empty($order['production_completed_at'])
    && empty($order['balance_collected_at'])
    && (float) ($order['balance_amount'] ?? 0) > 0
    && !empty($order['razorpay_payment_link_url']);
?>

<style>
.dash-balance-banner-lg {
    display: flex; align-items: center; justify-content: space-between; gap: 16px;
    background: #fffbeb; border: 1.5px solid #fde68a; border-radius: 6px;
    padding: 16px 20px; margin-bottom: 20px; flex-wrap: wrap;
}
.dash-balance-banner-lg .bb-title { font-size: .95rem; font-weight: 700; color: #78350f; margin-bottom: 3px; }
.dash-balance-banner-lg .bb-sub { font-size: .82rem; color: #92400e; }
.btn-pay-remaining-lg {
    background: #eb2627; color: #fff; border: 1.5px solid #eb2627; border-radius: 4px;
    padding: 10px 22px; font-size: .88rem; font-weight: 700; text-decoration: none;
    white-space: nowrap; display: inline-flex; align-items: center; gap: 8px;
}
.btn-pay-remaining-lg:hover { background: #c41f20; border-color: #c41f20; color: #fff; }
</style>

<div class="wishlist-container py-5">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/user/orders">My Orders</a></li>
                    <li class="breadcrumb-item active">Order #<?= htmlspecialchars($order['order_number']) ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <?php if ($balanceDueForPay): ?>
    <div class="row">
        <div class="col-12">
            <div class="dash-balance-banner-lg">
                <div>
                    <div class="bb-title"><i class="bi bi-exclamation-circle me-1"></i> Your custom order is ready!</div>
                    <div class="bb-sub">Pay the remaining balance to move your order to shipping.</div>
                </div>
                <a href="<?= htmlspecialchars($order['razorpay_payment_link_url']) ?>" target="_blank" class="btn-pay-remaining-lg">
                    <i class="bi bi-credit-card"></i> Pay Remaining ₹<?= number_format($order['balance_amount'], 2) ?>
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Order Details</h2>
            <p class="text-muted">Order #<?= htmlspecialchars($order['order_number']) ?></p>
        </div>
        <div class="col-md-4">
            <div class="dash-detail-actions">
                <?php if (in_array($order['order_status'], ['pending', 'confirmed'])): ?>
                <a href="<?= BASE_URL ?>/user/orders/cancel/<?= $order['id'] ?>"
                   class="dash-btn dash-btn-danger-solid"
                   onclick="return confirm('Are you sure you want to cancel this order?')">
                    <i class="bi bi-x-circle"></i> Cancel Order
                </a>
                <?php endif; ?>

                <?php if ($order['order_status'] === 'delivered'): ?>
                <a href="<?= BASE_URL ?>/user/orders/invoice/<?= $order['id'] ?>"
                   class="dash-btn dash-btn-outline" target="_blank">
                    <i class="bi bi-download"></i> Download Invoice
                </a>
                <?php endif; ?>

                <?php
                $canReturn = false;
                if (($order['order_status'] ?? '') === 'delivered'
                    && $rs === 'none'
                    && !empty($order['delivered_at'])) {
                    $canReturn = (time() - strtotime($order['delivered_at'])) <= (3 * 24 * 60 * 60);
                }
                ?>
                <?php if ($canReturn): ?>
                <a href="<?= BASE_URL ?>/user/orders/return/<?= $order['id'] ?>"
                   class="dash-btn dash-btn-outline">
                    <i class="bi bi-arrow-return-left"></i> Request Return
                </a>
                <?php elseif (($order['order_status'] ?? '') === 'delivered' && $rs === 'none'): ?>
                <span class="dash-badge-closed">Return window closed (3 days)</span>
                <?php endif; ?>

                <?php if ($rs !== 'none'): ?>
                <div class="dash-return-note mt-1">
                    <i class="bi bi-arrow-return-left me-1"></i>
                    <strong><?= $returnStatusLabels[$rs] ?? ucfirst(str_replace('_', ' ', $rs)) ?></strong>
                    <?= !empty($order['returned_at']) ? ' · Requested on ' . date('d M Y', strtotime($order['returned_at'])) : '' ?>
                    <?php if (!empty($order['return_reason'])): ?>
                        <br>Reason: <?= htmlspecialchars($order['return_reason']) ?>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="row">

        <!-- ── LEFT ─────────────────────────────────────────── -->
        <div class="col-lg-8">

            <!-- Order Status -->
            <div class="dash-panel">
                <div class="dash-panel-header">
                    <h5><i class="bi bi-truck"></i>Order Status</h5>
                </div>
                <div class="dash-account-body">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <div>
                            <span class="dash-status-pill status-<?= $statusColor === 'secondary' ? 'returned' : $order['order_status'] ?>" style="font-size:0.8rem;padding:6px 14px;">
                                <?= ucfirst(str_replace('_', ' ', $order['order_status'])) ?>
                            </span>
                            <?php if ($rs !== 'none'): ?>
                            <span class="dash-return-pill rs-<?= $returnStatusColors[$rs] ?? 'secondary' ?> ms-1" style="font-size:0.78rem;padding:5px 13px;">
                                <?= $returnStatusLabels[$rs] ?? ucfirst(str_replace('_', ' ', $rs)) ?>
                            </span>
                            <?php endif; ?>
                        </div>
                        <div class="dash-order-meta mb-0">
                            Placed: <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?>
                        </div>
                    </div>

                    <!-- Order Timeline -->
                    <div class="dash-timeline mt-4">
                        <?php
                        $steps = [
                            ['label' => 'Order Placed',    'statuses' => ['pending','confirmed','processing','awaiting_balance_payment','shipped','delivered'], 'date' => $order['created_at']],
                            ['label' => 'Order Confirmed', 'statuses' => ['confirmed','processing','awaiting_balance_payment','shipped','delivered'],           'date' => $order['confirmed_at'] ?? null],
                            ['label' => 'Processing',      'statuses' => ['processing','awaiting_balance_payment','shipped','delivered'],                      'date' => null],
                            ['label' => 'Shipped',         'statuses' => ['shipped','delivered'],                                   'date' => $order['shipped_at'] ?? null],
                            ['label' => 'Delivered',       'statuses' => ['delivered'],                                             'date' => $order['delivered_at'] ?? null],
                        ];
                        foreach ($steps as $step):
                            $isActive = in_array($order['order_status'], $step['statuses']);
                        ?>
                        <div class="dash-timeline-item <?= $isActive ? 'active' : '' ?>">
                            <div class="dash-timeline-marker"></div>
                            <div class="dash-timeline-content">
                                <h6><?= $step['label'] ?></h6>
                                <?php if ($isActive && !empty($step['date'])): ?>
                                    <small><?= date('d M Y, h:i A', strtotime($step['date'])) ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Tracking from order_items -->
                    <?php if (!empty($trackingInfo)): ?>
                    <div class="mt-3 pt-3" style="border-top:1.5px solid #f0ece6;">
                        <?php foreach ($trackingInfo as $ti): ?>
                        <div class="dash-tracking-line">
                            <i class="bi bi-truck me-1"></i>
                            <strong><?= htmlspecialchars($ti['product_name']) ?></strong> —
                            <?= htmlspecialchars($ti['courier_name'] ?? '') ?>
                            · Tracking: <strong><?= htmlspecialchars($ti['tracking_number']) ?></strong>
                            <?php if (!empty($ti['expected_delivery'])): ?>
                                · Expected: <?= date('d M Y', strtotime($ti['expected_delivery'])) ?>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Return Progress (all statuses visible) -->
            <?php if ($rs !== 'none'):
                $returnSteps = [
                    'return_requested',
                    'return_under_review',
                    'return_approved',
                    'return_pickup_scheduled',
                    'return_picked_up',
                    'return_in_transit',
                    'return_received',
                    'qc_in_progress',
                    'qc_passed',
                    'refund_initiated',
                    'refund_completed',
                ];
                $stepIndex  = array_search($rs, $returnSteps, true);
                $isRejected = in_array($rs, ['return_rejected', 'return_pickup_failed', 'qc_failed'], true);
            ?>
            <div class="dash-panel">
                <div class="dash-panel-header">
                    <h5>
                        <i class="bi bi-arrow-return-left"></i>Return Progress
                        <span class="dash-return-pill rs-<?= $returnStatusColors[$rs] ?? 'secondary' ?> ms-2">
                            <?= $returnStatusLabels[$rs] ?? ucfirst(str_replace('_', ' ', $rs)) ?>
                        </span>
                    </h5>
                </div>
                <div class="dash-account-body">
                    <?php if ($isRejected): ?>
                    <div class="dash-inline-alert dash-inline-alert-danger">
                        <i class="bi bi-x-circle me-1"></i>
                        Current status: <strong><?= $returnStatusLabels[$rs] ?? $rs ?></strong>
                        <?php if (!empty($order['return_reason'])): ?>
                            <br>Reason: <?= htmlspecialchars($order['return_reason']) ?>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <div class="dash-timeline mt-2">
                        <?php foreach ($returnSteps as $i => $stepKey):
                            if ($rs === 'return_rejected') {
                                $isActive = in_array($stepKey, ['return_requested', 'return_under_review'], true);
                            } elseif ($isRejected) {
                                $isActive = ($stepIndex !== false && $i <= $stepIndex);
                            } else {
                                $isActive = ($stepIndex !== false && $i <= $stepIndex);
                            }
                        ?>
                        <div class="dash-timeline-item <?= $isActive ? 'active' : '' ?>">
                            <div class="dash-timeline-marker"></div>
                            <div class="dash-timeline-content">
                                <h6 class="mb-0"><?= $returnStatusLabels[$stepKey] ?></h6>
                                <?php if ($stepKey === $rs): ?>
                                    <small>Current</small>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if (!empty($order['returned_at'])): ?>
                    <p class="dash-order-meta mb-0 mt-3">
                        Return requested on <?= date('d M Y, h:i A', strtotime($order['returned_at'])) ?>
                    </p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Return & Refund Details (COD bank/UPI) -->
            <?php if ($rs !== 'none' && !empty($return_detail)): ?>
            <div class="dash-panel">
                <div class="dash-panel-header">
                    <h5><i class="bi bi-arrow-return-left"></i>Return & Refund Details</h5>
                </div>
                <div class="dash-account-body" style="font-size:0.88rem;">
                    <p class="mb-2">
                        <strong>Return status:</strong>
                        <span class="dash-return-pill rs-<?= $returnStatusColors[$rs] ?? 'secondary' ?>">
                            <?= $returnStatusLabels[$rs] ?? ucfirst(str_replace('_', ' ', $rs)) ?>
                        </span>
                        <?= !empty($order['returned_at']) ? ' · ' . date('d M Y', strtotime($order['returned_at'])) : '' ?>
                    </p>
                    <?php if (!empty($return_detail['return_reason'])): ?>
                        <p class="mb-2"><strong>Reason:</strong> <?= htmlspecialchars($return_detail['return_reason']) ?></p>
                    <?php endif; ?>

                    <?php if (($order['payment_method'] ?? '') === 'cod'): ?>
                        <hr class="dash-summary-divider">
                        <p class="dash-order-meta mb-2">Refund will be sent to (details cannot be edited):</p>
                        <?php if (($return_detail['refund_method'] ?? '') === 'upi'): ?>
                            <p class="mb-0"><strong>UPI:</strong> <?= htmlspecialchars($return_detail['upi_id'] ?? '') ?></p>
                        <?php else: ?>
                            <p class="mb-1"><strong>Account holder:</strong> <?= htmlspecialchars($return_detail['account_holder_name'] ?? '') ?></p>
                            <p class="mb-1"><strong>Account number:</strong>
                                <?php
                                    $acc = $return_detail['account_number'] ?? '';
                                    echo htmlspecialchars(strlen($acc) > 4 ? str_repeat('*', strlen($acc) - 4) . substr($acc, -4) : '****');
                                ?>
                            </p>
                            <p class="mb-1"><strong>IFSC:</strong> <?= htmlspecialchars($return_detail['ifsc_code'] ?? '') ?></p>
                            <p class="mb-0"><strong>Bank:</strong> <?= htmlspecialchars($return_detail['bank_name'] ?? '') ?></p>
                        <?php endif; ?>
                    <?php else: ?>
                        <p class="mb-0 dash-order-meta">Online payment — refund will go to original payment method after approval.</p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Order Items -->
            <div class="dash-panel">
                <div class="dash-panel-header">
                    <h5><i class="bi bi-bag-check"></i>Order Items</h5>
                </div>
                <div class="dash-panel-body">
                    <?php foreach ($order_items as $item): ?>
                    <div class="dash-item-row">
                        <div class="row align-items-center">
                            <div class="col-md-2 col-3">
                                <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($item['product_image'] ?? 'images/no-image.png') ?>"
                                     alt="<?= htmlspecialchars($item['product_name']) ?>"
                                     class="dash-item-img">
                            </div>
                            <div class="col-md-6 col-9">
                                <h6 class="mb-1">
                                    <?php if (!empty($item['product_slug'])): ?>
                                    <a href="<?= BASE_URL ?>/product/<?= $item['product_slug'] ?>"
                                       class="dash-item-name">
                                        <?= htmlspecialchars($item['product_name']) ?>
                                    </a>
                                    <?php else: ?>
                                        <span class="dash-item-name"><?= htmlspecialchars($item['product_name']) ?></span>
                                    <?php endif; ?>
                                </h6>
                                <?php if (!empty($item['size_name'])): ?>
                                    <span class="dash-item-meta">Size: <?= htmlspecialchars($item['size_name']) ?></span><br>
                                <?php endif; ?>
                                <span class="dash-item-meta">Quantity: <?= (int)$item['quantity'] ?></span>
                            </div>
                            <div class="col-md-4 col-12 text-md-end mt-2 mt-md-0">
                                <div class="dash-item-price">₹<?= number_format($item['item_total'], 2) ?></div>
                                <span class="dash-item-unit">₹<?= number_format($item['unit_price'], 2) ?> each</span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Delivery Address -->
            <div class="dash-panel">
                <div class="dash-panel-header">
                    <h5><i class="bi bi-geo-alt"></i>Delivery Address</h5>
                </div>
                <div class="dash-account-body">
                    <div class="dash-address-name"><?= htmlspecialchars($order['full_name']) ?></div>
                    <p class="dash-address-line"><?= htmlspecialchars($order['address_line1']) ?></p>
                    <?php if (!empty($order['address_line2'])): ?>
                        <p class="dash-address-line"><?= htmlspecialchars($order['address_line2']) ?></p>
                    <?php endif; ?>
                    <p class="dash-address-line">
                        <?= htmlspecialchars($order['city']) ?>,
                        <?= htmlspecialchars($order['state']) ?> —
                        <?= htmlspecialchars($order['pincode']) ?>
                    </p>
                    <p class="dash-address-contact mb-0">
                        <i class="bi bi-telephone me-1"></i><?= htmlspecialchars($order['phone']) ?>
                    </p>
                    <?php if (!empty($order['email'])): ?>
                    <p class="dash-address-contact muted mb-0">
                        <i class="bi bi-envelope me-1"></i><?= htmlspecialchars($order['email']) ?>
                    </p>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <!-- ── RIGHT ────────────────────────────────────────── -->
        <div class="col-lg-4">

            <div class="dash-summary-card sticky-top" style="top:100px;">
                <div class="dash-summary-header">
                    <h5>Order Summary</h5>
                </div>
                <div class="dash-summary-body">
                    <div class="dash-summary-row">
                        <span>Subtotal</span>
                        <span>₹<?= number_format($order['subtotal'], 2) ?></span>
                    </div>
                    <?php if (($order['discount_amount'] ?? 0) > 0): ?>
                    <div class="dash-summary-row discount">
                        <span><i class="bi bi-tag-fill me-1"></i>Discount</span>
                        <span>-₹<?= number_format($order['discount_amount'], 2) ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="dash-summary-row">
                        <span>Shipping</span>
                        <span><?= ($order['shipping_charge'] ?? 0) == 0
                            ? '<span class="free-tag">FREE</span>'
                            : '₹' . number_format($order['shipping_charge'], 2) ?></span>
                    </div>
                    <?php if (($order['donation_amount'] ?? 0) > 0): ?>
                    <div class="dash-summary-row">
                        <span><i class="bi bi-heart-fill" style="color:var(--dark-red);"></i> Designer Tip</span>
                        <span>₹<?= number_format($order['donation_amount'], 2) ?></span>
                    </div>
                    <?php endif; ?>
                    <hr class="dash-summary-divider">
                    <div class="dash-summary-total">
                        <span>Total</span>
                        <span>₹<?= number_format($order['total_amount'], 2) ?></span>
                    </div>

                    <?php if (!empty($order['is_custom_order'])): ?>
                    <hr class="dash-summary-divider">
                    <div class="dash-summary-row">
                        <span>Advance Paid</span>
                        <span><?= $order['payment_status'] === 'paid' ? '✓ ' : '' ?>₹<?= number_format($order['advance_amount'], 2) ?></span>
                    </div>
                    <div class="dash-summary-row">
                        <span>Balance <?= !empty($order['balance_collected_at']) ? 'Paid' : 'Due' ?></span>
                        <span><?= !empty($order['balance_collected_at']) ? '✓ ' : '' ?>₹<?= number_format($order['balance_amount'], 2) ?></span>
                    </div>
                    <?php if ($balanceDueForPay): ?>
                    <a href="<?= htmlspecialchars($order['razorpay_payment_link_url']) ?>" target="_blank"
                       class="btn-pay-remaining-lg mt-2" style="width:100%;justify-content:center;">
                        <i class="bi bi-credit-card"></i> Pay Remaining ₹<?= number_format($order['balance_amount'], 2) ?>
                    </a>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="dash-panel">
                <div class="dash-panel-header">
                    <h5><i class="bi bi-credit-card"></i>Payment Information</h5>
                </div>
                <div class="dash-account-body">
                    <div class="dash-payment-row">
                        <strong>Method</strong>
                        <span class="dash-payment-value"><?= str_replace('_', ' ', $order['payment_method']) ?></span>
                    </div>
                    <div class="dash-payment-row">
                        <strong>Status</strong>
                        <span class="dash-payment-badge pay-<?= $paymentColor ?>"><?= ucfirst($order['payment_status']) ?></span>
                    </div>
                    <?php if (!empty($order['transaction_id'])): ?>
                    <div class="dash-payment-row mb-0">
                        <strong>Transaction ID</strong>
                        <span class="dash-order-meta mb-0"><?= htmlspecialchars($order['transaction_id']) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="dash-panel">
                <div class="dash-help-card">
                    <i class="bi bi-headset dash-help-icon"></i>
                    <h6>Need Help?</h6>
                    <p>Contact our support for any queries</p>
                    <a href="<?= BASE_URL ?>/contact-us" class="dash-btn-sm dash-btn-sm-dark">
                        <i class="bi bi-chat-dots"></i>Contact Support
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/app.php';
?>
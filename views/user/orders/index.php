<?php
$pageCss = ['style', 'product', 'user'];
ob_start();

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
?>

<style>
/* Balance-due banner for custom orders — matches the site's existing
   red/black accent without needing a new stylesheet import. */
.dash-balance-banner {
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
    background: #fffbeb; border: 1.5px solid #fde68a; border-radius: 6px;
    padding: 12px 16px; margin: 10px 0; flex-wrap: wrap;
}
.dash-balance-banner .bb-text { font-size: .85rem; color: #92400e; }
.dash-balance-banner .bb-text strong { color: #78350f; }
.btn-pay-remaining {
    background: #eb2627; color: #fff; border: 1.5px solid #eb2627; border-radius: 4px;
    padding: 8px 18px; font-size: .82rem; font-weight: 700; text-decoration: none;
    white-space: nowrap; display: inline-flex; align-items: center; gap: 6px;
}
.btn-pay-remaining:hover { background: #c41f20; border-color: #c41f20; color: #fff; }
</style>

<div class="dashboard-section py-5">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Home</a></li>
                    <li class="breadcrumb-item active">My Orders</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-8">
            <h2>My Orders</h2>
            <p class="text-muted">View and track all your orders</p>
        </div>
    </div>

    <?php if (!empty($orders)): ?>
        <div class="row">
            <div class="col-lg-4">
                <div class="dash-panel">
                    <div class="dash-panel-header">
                        <h5><i class="bi bi-list-ul"></i> Quick Links</h5>
                    </div>
                    <div class="dash-panel-body">
                        <a href="<?= BASE_URL ?>/user/dashboard" class="dash-link-item">
                            <i class="bi bi-bar-chart-fill"></i> My Dashboard
                        </a>
                        <a href="<?= BASE_URL ?>/user/profile" class="dash-link-item">
                            <i class="bi bi-person"></i> My Profile
                        </a>
                        <a href="<?= BASE_URL ?>/user/orders" class="dash-link-item dash-link-active">
                            <i class="bi bi-bag-check"></i> My Orders
                        </a>
                        <a href="<?= BASE_URL ?>/user/wishlist" class="dash-link-item">
                            <i class="bi bi-heart"></i> Wishlist
                        </a>
                        <a href="<?= BASE_URL ?>/user/addresses" class="dash-link-item">
                            <i class="bi bi-geo-alt"></i> Saved Addresses
                        </a>
                        <a href="<?= BASE_URL ?>/user/cart" class="dash-link-item">
                            <i class="bi bi-cart"></i> Shopping Cart
                        </a>
                    </div>
                </div>

                <div class="dash-panel d-none d-lg-block">
                    <div class="dash-account-body text-center">
                        <a href="<?= BASE_URL ?>/logout">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </div>
                </div>
               
            </div>

            <div class="col-lg-8">
                <?php foreach ($orders as $order):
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
                    $statusColor = $statusColors[$order['order_status']] ?? 'secondary';
                    $totalItems  = (int)($order['total_items'] ?? 0);
                    $hasShipment = !empty($order['awb_number']);
                    $rs          = $order['return_status'] ?? 'none';

                    $canReturn = false;
                    if (($order['order_status'] ?? '') === 'delivered'
                        && $rs === 'none'
                        && !empty($order['delivered_at'])) {
                        $canReturn = (time() - strtotime($order['delivered_at'])) <= (3 * 24 * 60 * 60);
                    }

                    // FIX: custom order awaiting the second (balance) payment —
                    // production is done, balance not yet collected, and we
                    // have a live payment link to send the customer to.
                    $balanceDueForPay = !empty($order['is_custom_order'])
                        && !empty($order['production_completed_at'])
                        && empty($order['balance_collected_at'])
                        && (float) ($order['balance_amount'] ?? 0) > 0
                        && !empty($order['razorpay_payment_link_url']);
                ?>
                <div class="dash-order-card">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center mb-2 flex-wrap gap-2">
                                <h5 class="dash-order-card-title me-1">Order #<?= htmlspecialchars($order['order_number']) ?></h5>
                                <span class="dash-status-pill status-<?= $statusColor === 'secondary' ? 'returned' : $order['order_status'] ?>">
                                    <?= ucfirst(str_replace('_', ' ', $order['order_status'])) ?>
                                </span>
                                <?php if ($rs !== 'none'): ?>
                                <span class="dash-return-pill rs-<?= $returnStatusColors[$rs] ?? 'secondary' ?>">
                                    <?= $returnStatusLabels[$rs] ?? ucfirst(str_replace('_', ' ', $rs)) ?>
                                </span>
                                <?php endif; ?>
                            </div>
                            <div class="dash-order-meta">
                                <i class="bi bi-calendar"></i> Placed on <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?>
                            </div>
                            <div class="dash-order-meta">
                                <i class="bi bi-box-seam"></i> <?= $totalItems ?> item(s)
                            </div>
                            <div class="dash-order-meta">
                                <i class="bi bi-geo-alt"></i> Deliver to:
                                <?php
                                    $addressParts = array_filter([
                                        $order['address_line1'] ?? '',
                                        $order['address_line2'] ?? '',
                                        $order['city'] ?? '',
                                        $order['state'] ?? '',
                                        $order['pincode'] ?? '',
                                        $order['country'] ?? '',
                                    ]);
                                    echo htmlspecialchars(implode(', ', $addressParts));
                                ?>
                            </div>

                            <?php if ($balanceDueForPay): ?>
                                <div class="dash-balance-banner">
                                    <div class="bb-text">
                                        <i class="bi bi-exclamation-circle me-1"></i>
                                        Your custom order is ready — pay the remaining
                                        <strong>₹<?= number_format($order['balance_amount'], 2) ?></strong> to proceed to shipping.
                                    </div>
                                    <a href="<?= htmlspecialchars($order['razorpay_payment_link_url']) ?>" target="_blank" class="btn-pay-remaining">
                                        <i class="bi bi-credit-card"></i> Pay ₹<?= number_format($order['balance_amount'], 2) ?>
                                    </a>
                                </div>
                            <?php endif; ?>

                            <?php if ($hasShipment): ?>
                                <div class="dash-order-meta mt-1">
                                    <i class="bi bi-truck"></i>
                                    <?= htmlspecialchars(ucfirst($order['carrier'] ?? 'Courier')) ?>
                                    <?php if (!empty($order['awb_number'])): ?>
                                        · AWB/Tracking Number: <strong><?= htmlspecialchars($order['awb_number']) ?></strong>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($order['tracking_url'])): ?>
                                    <div class="dash-order-meta mt-1">
                                        <a href="<?= htmlspecialchars($order['tracking_url']) ?>" target="_blank" rel="noopener">
                                            <i class="bi bi-box-arrow-up-right"></i> Track Order
                                        </a>
                                    </div>
                                <?php endif; ?>
                            <?php elseif (in_array($order['order_status'], ['shipped', 'delivered'])): ?>
                                <div class="dash-order-meta mt-1">
                                    <i class="bi bi-truck"></i> Shipment details will appear soon
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4 text-md-end mt-1 mt-md-0">
                            <div class="dash-order-card-total">₹<?= number_format((float)$order['total_amount'], 2) ?></div>
                            <div class="flex-column align-items-md-end gap-2">
                                <a href="<?= BASE_URL ?>/user/orders/<?= $order['id'] ?>" class="dash-btn-sm dash-btn-sm-dark">
                                    <i class="bi bi-eye"></i> View Details
                                </a>
                                <?php if (in_array($order['order_status'], ['pending', 'confirmed'])): ?>
                                    <a href="<?= BASE_URL ?>/user/orders/cancel/<?= $order['id'] ?>"
                                       class="dash-btn-sm dash-btn-sm-danger"
                                       onclick="return confirm('Are you sure you want to cancel this order?')">
                                        <i class="bi bi-x-circle"></i> Cancel
                                    </a>
                                <?php endif; ?>

                                <?php if ($canReturn): ?>
                                    <a href="<?= BASE_URL ?>/user/orders/return/<?= $order['id'] ?>"
                                       class="dash-btn-sm dash-btn-sm-dark">
                                        <i class="bi bi-arrow-return-left"></i> Return
                                    </a>
                                <?php elseif (($order['order_status'] ?? '') === 'delivered' && $rs === 'none'): ?>
                                    <div class="dash-return-closed-note">Return window closed</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-12">
                <div class="dash-panel text-center py-5">
                    <div class="dash-empty-state">
                        <i class="bi bi-bag-x"></i>
                        <h3 class="mb-2" style="color: var(--primary-color);">No orders yet</h3>
                        <p>You haven't placed any orders yet. Start shopping to see your orders here.</p>
                        <a href="<?= BASE_URL ?>/" class="btn-start-shopping">
                            <i class="bi bi-shop"></i> Start Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
        <div class="dash-panel d-block d-lg-none">
            <div class="dash-account-body text-center">
                <a href="<?= BASE_URL ?>/logout">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>

        </div>
    </div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/app.php';
?>
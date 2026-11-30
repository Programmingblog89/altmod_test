<?php 
$pageCss = ['designer', 'style'];
ob_start(); 
?>

<button class="sidebar-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>

<div class="dash-wrap">

    <?php require BASE_PATH . '/views/layouts/designer-sidebar.php'; ?>

    <div class="dash-main">

        <div class="dash-topbar">
            <div>
                <a href="<?= BASE_URL ?>/designer/orders" class="order-detail-back">
                    <i class="bi bi-arrow-left me-1"></i>Orders
                </a>
                <span class="text-muted small">/</span>
                <span class="ms-2 fw-bold order-detail-number"><?= htmlspecialchars($order['order_number']) ?></span>
            </div>
            <?php $sCls = 's-' . ($order['item_status'] ?? 'pending'); ?>
            <span class="status-pill <?= $sCls ?>"><?= ucwords(str_replace('_', ' ', $order['item_status'])) ?></span>
        </div>

        <div class="dash-body">
            <div id="alertBox" class="mb-3"></div>

            <div class="row g-4">

                <!-- LEFT COLUMN -->
                <div class="col-lg-8">

                    <!-- Product Info -->
                    <div class="detail-card">
                        <h6 class="fw-bold mb-3"><i class="bi bi-box-seam me-2"></i>Product</h6>
                        <div class="d-flex gap-3 align-items-start">
                            <?php if (!empty($order['product_image'])): ?>
                            <img src="<?= BASE_URL ?>/public/<?= htmlspecialchars($order['product_image']) ?>"
                                 class="order-product-thumb" alt="">
                            <?php else: ?>
                            <div class="order-product-thumb-placeholder">
                                <i class="bi bi-image"></i>
                            </div>
                            <?php endif; ?>
                            <div>
                                <div class="fw-bold order-product-name">
                                    <?= htmlspecialchars($order['product_name']) ?>
                                </div>
                                <?php if (!empty($order['size_name'])): ?>
                                <div class="text-muted small mt-1">Size: <?= htmlspecialchars($order['size_name']) ?></div>
                                <?php endif; ?>
                                <div class="text-muted small">Qty: <?= (int)$order['quantity'] ?></div>
                                <div class="mt-2">
                                    <span class="pay-badge-method <?= ($order['payment_method'] ?? '') === 'online' ? 'pay-badge-method-online' : 'pay-badge-method-cod' ?>">
                                        <?= strtoupper($order['payment_method'] ?? 'COD') ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Customer & Delivery -->
                    <div class="detail-card">
                        <h6 class="fw-bold mb-3"><i class="bi bi-person me-2"></i>Customer & Delivery</h6>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="detail-label">Customer Name</div>
                                <div class="detail-value"><?= htmlspecialchars($order['full_name']) ?></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="detail-label">Phone</div>
                                <div class="detail-value"><?= htmlspecialchars($order['phone'] ?? '—') ?></div>
                            </div>
                            <div class="col-12">
                                <div class="detail-label">Delivery Address</div>
                                <div class="detail-value">
                                    <?= htmlspecialchars($order['address_line1']) ?>
                                    <?php if (!empty($order['address_line2'])): ?>, <?= htmlspecialchars($order['address_line2']) ?><?php endif; ?><br>
                                    <?= htmlspecialchars($order['city']) ?>, <?= htmlspecialchars($order['state']) ?> — <?= htmlspecialchars($order['pincode']) ?>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="detail-label">Order Placed</div>
                                <div class="detail-value"><?= date('d M Y, h:i A', strtotime($order['order_placed_at'])) ?></div>
                            </div>
                            <?php if (!empty($order['order_notes'])): ?>
                            <div class="col-12">
                                <div class="detail-label">Order Notes</div>
                                <div class="detail-value text-muted"><?= htmlspecialchars($order['order_notes']) ?></div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Shipping Info (if shipped) -->
                    <?php if (!empty($order['tracking_number'])): ?>
                    <div class="detail-card">
                        <h6 class="fw-bold mb-3 shipping-info-title"><i class="bi bi-truck me-2"></i>Shipping Info</h6>
                        <div class="row g-3">
                            <div class="col-sm-4">
                                <div class="detail-label">Courier</div>
                                <div class="detail-value"><?= htmlspecialchars($order['courier_name']) ?></div>
                            </div>
                            <div class="col-sm-4">
                                <div class="detail-label">Tracking Number</div>
                                <div class="detail-value fw-bold"><?= htmlspecialchars($order['tracking_number']) ?></div>
                            </div>
                            <?php if (!empty($order['expected_delivery'])): ?>
                            <div class="col-sm-4">
                                <div class="detail-label">Expected Delivery</div>
                                <div class="detail-value"><?= date('d M Y', strtotime($order['expected_delivery'])) ?></div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Order Timeline -->
                    <div class="detail-card">
                        <h6 class="fw-bold mb-4"><i class="bi bi-clock-history me-2"></i>Order Timeline</h6>
                        <?php
                        $allSteps = [
                            'pending'            => ['Pending',          'bi-hourglass'],
                            'confirmed'          => ['Confirmed',         'bi-check-circle'],
                            'production_started' => ['In Production',     'bi-tools'],
                            'quality_check'      => ['Quality Check',     'bi-shield-check'],
                            'packed'             => ['Packed',            'bi-box'],
                            'shipped'            => ['Shipped',           'bi-truck'],
                            'delivered'          => ['Delivered',         'bi-house-check'],
                        ];
                        $statusOrder = array_keys($allSteps);
                        $currentIdx  = array_search($order['item_status'], $statusOrder);
                        foreach ($allSteps as $sKey => [$sLabel, $sIcon]):
                            $idx = array_search($sKey, $statusOrder);
                            if ($idx < $currentIdx)       $dotCls = 'dot-done';
                            elseif ($idx === $currentIdx) $dotCls = 'dot-current';
                            else                          $dotCls = 'dot-pending';
                        ?>
                        <div class="timeline-step">
                            <div class="timeline-dot <?= $dotCls ?>">
                                <i class="bi <?= $sIcon ?>"></i>
                            </div>
                            <div class="pt-1">
                                <div class="fw-semibold timeline-step-label <?= $dotCls === 'dot-pending' ? 'text-muted' : '' ?>">
                                    <?= $sLabel ?>
                                </div>
                                <?php if ($dotCls === 'dot-current'): ?>
                                <div class="timeline-step-current">Current status</div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                </div>

                <!-- RIGHT COLUMN -->
                <div class="col-lg-4">

                    <!-- Pricing -->
                    <div class="detail-card mb-4">
                        <h6 class="fw-bold mb-3"><i class="bi bi-receipt me-2"></i>Pricing</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Unit Price</span>
                            <span class="small fw-semibold">₹<?= number_format($order['unit_price'], 2) ?></span>
                        </div>
                        <?php if (!empty($order['price_adjustment']) && $order['price_adjustment'] != 0): ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Size Adjustment</span>
                            <span class="small">₹<?= number_format($order['price_adjustment'], 2) ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($order['discount_amount']) && $order['discount_amount'] > 0): ?>
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span class="small">Discount</span>
                            <span class="small">-₹<?= number_format($order['discount_amount'], 2) ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Qty</span>
                            <span class="small">× <?= (int)$order['quantity'] ?></span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-bold">Item Total</span>
                            <span class="fw-bold">₹<?= number_format($order['item_total'], 2) ?></span>
                        </div>
                    </div>

                    <!-- Payout -->
                    <div class="payout-box mb-4">
                        <div class="fw-bold mb-3"><i class="bi bi-wallet2 me-2"></i>Your Payout</div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Item Total</span>
                            <span class="small">₹<?= number_format($order['item_total'], 2) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Platform Fee (<?= number_format($order['commission_percentage'], 0) ?>%)</span>
                            <span class="small text-danger">-₹<?= number_format($order['commission_amount'], 2) ?></span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold">Your Earnings</span>
                            <span class="fw-bold fs-5 payout-status-paid">₹<?= number_format($order['designer_payout'], 2) ?></span>
                        </div>
                        <div class="mt-2 payout-status-text">
                            Payout status:
                            <span class="<?= $order['payout_status'] === 'paid' ? 'payout-status-paid' : 'payout-status-pending' ?>">
                                <?= ucfirst($order['payout_status'] ?? 'pending') ?>
                            </span>
                        </div>
                    </div>

                    <!-- Actions -->
                    <?php
                    $nextMap = [
                        'pending'            => ['confirmed',          'Confirm Order'],
                        'confirmed'          => ['production_started', 'Start Production'],
                        'production_started' => ['quality_check',      'Quality Check Done'],
                        'quality_check'      => ['packed',             'Mark as Packed'],
                        'packed'             => ['shipped',            'Mark as Shipped'],
                    ];
                    if (isset($nextMap[$order['item_status']])): 
                        [$nextStatus, $nextLabel] = $nextMap[$order['item_status']];
                    ?>
                    <div class="detail-card next-action-card">
                        <h6 class="fw-bold mb-3"><i class="bi bi-lightning me-2"></i>Next Action</h6>
                        <button class="btn w-100 btn-save"
                                onclick="<?= $nextStatus === 'shipped' ? "openShipModal({$order['id']})" : "updateStatus({$order['id']}, '{$nextStatus}')" ?>">
                            <i class="bi bi-arrow-right-circle me-2"></i><?= $nextLabel ?>
                        </button>
                    </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Shipping Modal -->
<div class="modal fade" id="shipModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content ship-modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold ship-modal-title">Shipping Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="shipItemId">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Courier Name <span class="text-danger">*</span></label>
                    <input type="text" id="courierName" class="form-control" placeholder="e.g. Delhivery, Blue Dart, DTDC">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tracking Number <span class="text-danger">*</span></label>
                    <input type="text" id="trackingNumber" class="form-control" placeholder="AWB / Tracking ID">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Expected Delivery Date</label>
                    <input type="date" id="expectedDelivery" class="form-control" min="<?= date('Y-m-d') ?>">
                </div>
                <div id="shipAlertBox"></div>
            </div>
            <div class="modal-footer border-0">
                <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn fw-bold btn-confirm-shipped" onclick="submitShipping()">
                    Confirm Shipped
                </button>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<script>
async function updateStatus(itemId, newStatus) {
    const formData = new FormData();
    formData.append('item_status', newStatus);
    try {
        const res  = await fetch(`<?= BASE_URL ?>/designer/orders/${itemId}/status`, { method:'POST', body: formData });
        const data = await res.json();
        showAlert(data.success ? 'success' : 'danger', data.message);
        if (data.success) setTimeout(() => location.reload(), 1200);
    } catch(e) { showAlert('danger', 'Server error'); }
}

function openShipModal(itemId) {
    document.getElementById('shipItemId').value       = itemId;
    document.getElementById('shipAlertBox').innerHTML  = '';
    document.getElementById('courierName').value       = '';
    document.getElementById('trackingNumber').value    = '';
    document.getElementById('expectedDelivery').value  = '';
    new bootstrap.Modal(document.getElementById('shipModal')).show();
}

async function submitShipping() {
    const itemId   = document.getElementById('shipItemId').value;
    const courier  = document.getElementById('courierName').value.trim();
    const tracking = document.getElementById('trackingNumber').value.trim();
    const delivery = document.getElementById('expectedDelivery').value;

    if (!courier || !tracking) {
        document.getElementById('shipAlertBox').innerHTML =
            '<div class="alert alert-danger p-2 small">Courier name and tracking number are required.</div>';
        return;
    }

    const formData = new FormData();
    formData.append('item_status',       'shipped');
    formData.append('courier_name',      courier);
    formData.append('tracking_number',   tracking);
    formData.append('expected_delivery', delivery);

    try {
        const res  = await fetch(`<?= BASE_URL ?>/designer/orders/${itemId}/status`, { method:'POST', body: formData });
        const data = await res.json();
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('shipModal')).hide();
            showAlert('success', data.message);
            setTimeout(() => location.reload(), 1200);
        } else {
            document.getElementById('shipAlertBox').innerHTML =
                `<div class="alert alert-danger p-2 small">${data.message}</div>`;
        }
    } catch(e) {
        document.getElementById('shipAlertBox').innerHTML =
            '<div class="alert alert-danger p-2 small">Server error</div>';
    }
}

function showAlert(type, msg) {
    const box = document.getElementById('alertBox');
    box.innerHTML = `<div class="alert alert-${type} alert-dismissible fade show">
        <i class="bi bi-${type === 'success' ? 'check' : 'exclamation'}-circle me-2"></i>${msg}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>`;
    setTimeout(() => box.innerHTML = '', 4000);
}
</script>
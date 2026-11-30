<?php 
$pageCss = ['designer', 'style'];
ob_start(); 
?>

<button class="sidebar-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>

<div class="dash-wrap">

    <?php require BASE_PATH . '/views/layouts/designer-sidebar.php'; ?>

    <div class="dash-main">

        <div class="dash-topbar">
            <h1 class="page-title"><i class="bi bi-cart-check me-2"></i>My Orders</h1>
        </div>

        <div class="dash-body">

            <!-- Stats -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-2">
                    <div class="orders-stat-box orders-stat-total">
                        <div class="orders-stat-value"><?= $stats['total_orders'] ?? 0 ?></div>
                        <div class="orders-stat-label">Total</div>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="orders-stat-box orders-stat-new">
                        <div class="orders-stat-value"><?= $stats['new_orders'] ?? 0 ?></div>
                        <div class="orders-stat-label">New</div>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="orders-stat-box orders-stat-production">
                        <div class="orders-stat-value"><?= $stats['in_production'] ?? 0 ?></div>
                        <div class="orders-stat-label">In Production</div>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="orders-stat-box orders-stat-delivered">
                        <div class="orders-stat-value"><?= $stats['delivered'] ?? 0 ?></div>
                        <div class="orders-stat-label">Delivered</div>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="orders-stat-box orders-stat-earned">
                        <div class="orders-stat-value">₹<?= number_format($stats['total_earned'] ?? 0, 0) ?></div>
                        <div class="orders-stat-label">Total Earned</div>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="orders-stat-box orders-stat-pending-payout">
                        <div class="orders-stat-value">₹<?= number_format($stats['pending_payout'] ?? 0, 0) ?></div>
                        <div class="orders-stat-label">Pending Payout</div>
                    </div>
                </div>
            </div>

            <!-- Filter Tabs -->
            <div class="mb-4 d-flex flex-wrap gap-2">
                <?php
                $tabs = [
                    null                 => 'All',
                    'pending'            => 'New',
                    'confirmed'          => 'Confirmed',
                    'production_started' => 'In Production',
                    'shipped'            => 'Shipped',
                    'delivered'          => 'Delivered',
                    'cancelled'          => 'Cancelled',
                ];
                foreach ($tabs as $val => $label):
                    $active = ($current_status === $val) ? 'active' : '';
                    $url    = BASE_URL . '/designer/orders' . ($val ? '?status=' . $val : '');
                ?>
                <a href="<?= $url ?>" class="filter-tab <?= $active ?>"><?= $label ?></a>
                <?php endforeach; ?>
            </div>

            <div id="alertBox" class="mb-3"></div>

            <?php if (empty($orders)): ?>
            <div class="empty-state">
                <i class="bi bi-inbox empty-state-icon"></i>
                <h5 class="mt-3">No orders found</h5>
                <p class="small">Orders will appear here once customers purchase your products</p>
            </div>
            <?php else: ?>

            <?php foreach ($orders as $item): ?>
            <div class="order-row d-flex align-items-center gap-3 flex-wrap">

                <!-- Product Image -->
                <?php if (!empty($item['product_image'])): ?>
                <img src="<?= BASE_URL ?>/public/<?= htmlspecialchars($item['product_image']) ?>" class="order-img" alt="">
                <?php else: ?>
                <div class="order-img-placeholder"><i class="bi bi-image"></i></div>
                <?php endif; ?>

                <!-- Main Info -->
                <div class="flex-grow-1 min-width-0">
                    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                        <strong class="order-number-text"><?= htmlspecialchars($item['order_number']) ?></strong>
                        <?php $sCls = 's-' . ($item['item_status'] ?? 'pending'); ?>
                        <span class="status-pill <?= $sCls ?>"><?= ucwords(str_replace('_', ' ', $item['item_status'])) ?></span>
                        <span class="pay-badge pay-badge-<?= $item['payment_method'] ?>"><?= strtoupper($item['payment_method']) ?></span>
                    </div>
                    <div class="fw-semibold order-product-line">
                        <?= htmlspecialchars($item['product_name']) ?>
                        <?php if (!empty($item['size_name'])): ?>
                            <span class="text-muted">· Size: <?= htmlspecialchars($item['size_name']) ?></span>
                        <?php endif; ?>
                        <span class="text-muted">· Qty: <?= (int)$item['quantity'] ?></span>
                    </div>
                    <div class="order-meta-line mt-1">
                        <i class="bi bi-person me-1"></i><?= htmlspecialchars($item['full_name']) ?>
                        <span class="mx-2">·</span>
                        <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($item['city']) ?>, <?= htmlspecialchars($item['state']) ?>
                        <span class="mx-2">·</span>
                        <?= date('d M Y, h:i A', strtotime($item['order_placed_at'])) ?>
                    </div>
                    <?php if ($item['item_status'] === 'shipped' && !empty($item['tracking_number'])): ?>
                    <div class="order-shipping-line mt-1">
                        <i class="bi bi-truck me-1"></i>
                        <?= htmlspecialchars($item['courier_name']) ?> — <?= htmlspecialchars($item['tracking_number']) ?>
                        <?php if (!empty($item['expected_delivery'])): ?>
                            <span class="text-muted">· Expected: <?= date('d M Y', strtotime($item['expected_delivery'])) ?></span>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Pricing -->
                <div class="order-price-block">
                    <div class="order-price-total">₹<?= number_format($item['item_total'], 0) ?></div>
                    <div class="order-price-label">Your cut:</div>
                    <div class="order-price-payout">₹<?= number_format($item['designer_payout'], 0) ?></div>
                </div>

                <!-- Actions -->
                <div class="d-flex gap-2 flex-wrap align-items-center">
                    <a href="<?= BASE_URL ?>/designer/orders/<?= $item['id'] ?>" class="btn btn-details">Details</a>
                    <?php
                    $nextMap = [
                        'pending'            => ['confirmed',          'Confirm'],
                        'confirmed'          => ['production_started', 'Start Production'],
                        'production_started' => ['quality_check',      'Quality Check'],
                        'quality_check'      => ['packed',             'Mark Packed'],
                        'packed'             => ['shipped',            'Mark Shipped'],
                    ];
                    if (isset($nextMap[$item['item_status']])):
                        [$nextStatus, $nextLabel] = $nextMap[$item['item_status']];
                    ?>
                    <button class="btn-status"
                            onclick="<?= $nextStatus === 'shipped'
                                ? "openShipModal({$item['id']})"
                                : "updateStatus({$item['id']}, '{$nextStatus}')" ?>">
                        <?= $nextLabel ?>
                    </button>
                    <?php endif; ?>
                </div>

            </div>
            <?php endforeach; ?>

            <?php endif; ?>

        </div><!-- /dash-body -->
    </div><!-- /dash-main -->
</div><!-- /dash-wrap -->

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
        if (data.success) setTimeout(() => location.reload(), 1000);
    } catch(e) { showAlert('danger', 'Server error'); }
}

function openShipModal(itemId) {
    document.getElementById('shipItemId').value      = itemId;
    document.getElementById('shipAlertBox').innerHTML = '';
    document.getElementById('courierName').value      = '';
    document.getElementById('trackingNumber').value   = '';
    document.getElementById('expectedDelivery').value = '';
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
            setTimeout(() => location.reload(), 1000);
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
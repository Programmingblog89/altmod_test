<?php
ob_start();
$pageTitle   = 'Orders';
$breadcrumbs = [
    ['title' => 'Orders', 'url' => '']
];

$returnStatusLabels = [
    'none'                     => null,
    'return_requested'         => 'Return Requested',
    'return_under_review'      => 'Under Review',
    'return_approved'          => 'Approved',
    'return_rejected'          => 'Rejected',
    'return_pickup_scheduled'  => 'Pickup Scheduled',
    'return_pickup_failed'     => 'Pickup Failed',
    'return_picked_up'         => 'Picked Up',
    'return_in_transit'        => 'In Transit',
    'return_received'          => 'Received',
    'qc_in_progress'           => 'QC Progress',
    'qc_passed'                => 'QC Passed',
    'qc_failed'                => 'QC Failed',
    'refund_initiated'         => 'Refund Started',
    'refund_completed'         => 'Refunded',
];

$returnStatusColors = [
    'return_requested'         => 'warning',
    'return_under_review'      => 'info',
    'return_approved'          => 'primary',
    'return_rejected'          => 'danger',
    'return_pickup_scheduled'  => 'info',
    'return_pickup_failed'     => 'danger',
    'return_picked_up'         => 'info',
    'return_in_transit'        => 'info',
    'return_received'          => 'primary',
    'qc_in_progress'           => 'warning',
    'qc_passed'                => 'success',
    'qc_failed'                => 'danger',
    'refund_initiated'         => 'info',
    'refund_completed'         => 'success',
];

$returnStatus = $returnStatus ?? ($_GET['return_status'] ?? '');
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@600;700&display=swap');

:root {
    --red: #eb2627;
    --red-dark: #c41f20;
    --black: #000000;
    --white: #ffffff;
    --gray-50: #fafafa;
    --gray-100: #f3f3f3;
    --gray-200: #e8e8e8;
    --gray-400: #a0a0a0;
    --gray-600: #555555;
    --radius: 4px;
}

body, .card, .form-control, .form-select {
    font-family: 'Barlow', sans-serif;
}

/* ── STAT CARDS ── */
.stat-card-link {
    text-decoration: none;
    display: block;
    height: 100%;
}

.stat-card {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    background: var(--white);
    text-align: center;
    padding: 16px 10px;
    height: 100%;
    transition: border-color 0.15s, background 0.15s;
    position: relative;
    overflow: hidden;
}

.stat-card:hover {
    border-color: var(--red);
    background: #fff5f5;
}

.stat-card.active-stat {
    border-left: 4px solid var(--red);
    background: #fff5f5;
}

.stat-card .stat-num {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 1.75rem;
    line-height: 1;
    color: var(--black);
    margin-bottom: 4px;
}

.stat-card .stat-num.text-warning  { color: #d97706 !important; }
.stat-card .stat-num.text-primary  { color: var(--red) !important; }
.stat-card .stat-num.text-info     { color: #0284c7 !important; }
.stat-card .stat-num.text-secondary{ color: var(--gray-600) !important; }
.stat-card .stat-num.text-success  { color: #16a34a !important; }
.stat-card .stat-num.text-danger   { color: var(--red) !important; }

.stat-card .stat-label {
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--gray-600);
}

.stat-card-revenue {
    border: 1.5px solid var(--black);
    border-radius: var(--radius);
    background: var(--black);
    text-align: center;
    padding: 16px 10px;
    height: 100%;
}

.stat-card-revenue .stat-num {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 1.4rem;
    line-height: 1;
    color: var(--white);
    margin-bottom: 4px;
}

.stat-card-revenue .stat-label {
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.6);
}

/* ── FILTER CARD ── */
.filter-card {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    background: var(--white);
    overflow: hidden;
    margin-bottom: 20px;
}

.filter-card .card-body {
    padding: 16px 20px;
}

.form-label.small {
    font-size: 0.72rem !important;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--black);
    margin-bottom: 5px;
}

.form-control,
.form-select {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    font-size: 0.875rem;
    color: var(--black);
    background: var(--white);
    padding: 8px 12px;
    transition: border-color 0.15s;
    font-family: 'Barlow', sans-serif;
}

.form-control-sm,
.form-select-sm {
    padding: 6px 10px;
    font-size: 0.82rem;
}

.form-control:focus,
.form-select:focus {
    border-color: var(--red);
    outline: none;
    box-shadow: none;
    background: var(--white);
}

.btn-filter {
    background: var(--red);
    border: none;
    border-radius: var(--radius);
    color: var(--white);
    padding: 7px 12px;
    font-size: 0.82rem;
    transition: background 0.15s;
    cursor: pointer;
}

.btn-filter:hover {
    background: var(--red-dark);
    color: var(--white);
}

.btn-reset {
    background: transparent;
    border: 1.5px solid var(--black);
    border-radius: var(--radius);
    color: var(--black);
    padding: 6px 12px;
    font-size: 0.82rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: background 0.15s, color 0.15s;
}

.btn-reset:hover {
    background: var(--black);
    color: var(--white);
}

/* ── ORDERS HEADER ── */
.orders-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
}

.orders-header h5 {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 1.1rem;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--black);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.orders-header h5::before {
    content: '';
    display: inline-block;
    width: 4px;
    height: 18px;
    background: var(--red);
    border-radius: 2px;
}

/* ── TABLE CARD ── */
.card {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    background: var(--white);
    overflow: hidden;
}

#ordersTable {
    font-size: 0.875rem;
    font-family: 'Barlow', sans-serif;
    width: 100% !important;
    margin: 0 !important;
}

#ordersTable thead tr {
    background: var(--black);
}

#ordersTable thead th {
    background: var(--black);
    color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 600;
    font-size: 0.75rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 12px 14px;
    border: none;
    white-space: nowrap;
}

#ordersTable tbody tr {
    border-bottom: 1px solid var(--gray-200);
    transition: background 0.1s;
}

#ordersTable tbody tr:hover {
    background: #fff5f5 !important;
}

#ordersTable tbody td {
    padding: 10px 14px;
    vertical-align: middle;
    border: none;
    color: var(--black);
}

#ordersTable tbody td small {
    font-size: 0.76rem;
    color: var(--gray-600);
}

/* Badges */
.badge {
    border-radius: 2px;
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 600;
    letter-spacing: 0.05em;
    font-size: 0.72rem;
    padding: 3px 9px;
}

.badge.bg-warning   { background: #d97706 !important; color: #fff !important; }
.badge.bg-primary   { background: var(--red) !important; color: #fff !important; }
.badge.bg-info      { background: #0284c7 !important; color: #fff !important; }
.badge.bg-secondary { background: var(--gray-600) !important; color: #fff !important; }
.badge.bg-success   { background: #16a34a !important; }
.badge.bg-danger    { background: var(--red) !important; }
.badge.bg-dark      { background: var(--black) !important; }
.badge.bg-light     { background: var(--gray-100) !important; color: var(--black) !important; border: 1px solid var(--gray-200) !important; }

.text-primary { color: var(--red) !important; }
.text-success { color: #16a34a !important; }
.text-muted   { color: var(--gray-400) !important; }

/* Action buttons */
.btn-group .btn-sm {
    border-radius: var(--radius) !important;
    font-size: 0.78rem;
    padding: 5px 9px;
    border-width: 1.5px;
    transition: background 0.15s, color 0.15s, border-color 0.15s;
}

.btn-outline-primary {
    border-color: var(--black);
    color: var(--black);
    background: transparent;
}

.btn-outline-primary:hover {
    background: var(--black);
    border-color: var(--black);
    color: var(--white);
}

.btn-outline-secondary {
    border-color: var(--red);
    color: var(--red);
    background: transparent;
}

.btn-outline-secondary:hover {
    background: var(--red);
    border-color: var(--red);
    color: var(--white);
}

/* Empty state */
.empty-state-cell {
    text-align: center;
    padding: 48px 20px;
    color: var(--gray-400);
}

.empty-state-cell i {
    font-size: 2rem;
    display: block;
    margin-bottom: 12px;
    opacity: 0.3;
}

/* Pagination */
.pagination-wrap {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 16px;
}

.pagination-wrap small {
    font-size: 0.8rem;
    color: var(--gray-400);
}

.pagination {
    gap: 3px;
    margin: 0;
}

.page-link {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius) !important;
    color: var(--black);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 600;
    font-size: 0.8rem;
    padding: 5px 11px;
    transition: background 0.15s, color 0.15s, border-color 0.15s;
}

.page-link:hover {
    background: var(--black);
    border-color: var(--black);
    color: var(--white);
}

.page-item.active .page-link {
    background: var(--red);
    border-color: var(--red);
    color: var(--white);
}

.page-item.disabled .page-link {
    color: var(--gray-400);
    border-color: var(--gray-200);
    background: transparent;
}

/* Modal */
.modal-content {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    overflow: hidden;
}

.modal-header {
    background: var(--black);
    border-bottom: none;
    padding: 14px 20px;
}

.modal-title {
    color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 1rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    display: flex;
    align-items: center;
    gap: 8px;
}

.modal-title i {
    color: var(--red);
}

.btn-close {
    filter: invert(1);
    opacity: 0.7;
}

.modal-body {
    padding: 20px;
}

.modal-body .form-label {
    font-weight: 600;
    font-size: 0.78rem;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--black);
    margin-bottom: 6px;
    display: block;
}

.modal-footer {
    border-top: 1.5px solid var(--gray-200);
    background: var(--gray-50);
    padding: 12px 20px;
}

.modal-footer .btn-secondary {
    background: transparent;
    border: 1.5px solid var(--black);
    border-radius: var(--radius);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    font-size: 0.85rem;
    color: var(--black);
    padding: 8px 20px;
    transition: background 0.15s, color 0.15s;
}

.modal-footer .btn-secondary:hover {
    background: var(--black);
    color: var(--white);
}

.modal-footer .btn-primary {
    background: var(--red);
    border: 1.5px solid var(--red);
    border-radius: var(--radius);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    font-size: 0.85rem;
    color: var(--white);
    padding: 8px 20px;
    transition: background 0.15s;
}

.modal-footer .btn-primary:hover {
    background: var(--red-dark);
    border-color: var(--red-dark);
}

#modalMsg.alert-success  { background: #f0fdf4; border: 1.5px solid #16a34a; border-radius: var(--radius); color: #15803d; padding: 10px 14px; font-size: 0.85rem; }
#modalMsg.alert-danger   { background: #fff5f5; border: 1.5px solid var(--red); border-radius: var(--radius); color: var(--red-dark); padding: 10px 14px; font-size: 0.85rem; }
#modalMsg.alert-secondary{ background: var(--gray-50); border: 1.5px solid var(--gray-200); border-radius: var(--radius); color: var(--gray-600); padding: 10px 14px; font-size: 0.85rem; }
</style>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3 col-xl">
        <a href="<?= BASE_URL ?>/admin/orders" class="stat-card-link">
            <div class="stat-card <?= empty($status) && empty($returnStatus) ? 'active-stat' : '' ?>">
                <div class="stat-num"><?= number_format($stats['total_orders'] ?? 0) ?></div>
                <div class="stat-label">All Orders</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <a href="<?= BASE_URL ?>/admin/orders?status=pending" class="stat-card-link">
            <div class="stat-card <?= $status === 'pending' ? 'active-stat' : '' ?>">
                <div class="stat-num text-warning"><?= number_format($stats['pending_orders'] ?? 0) ?></div>
                <div class="stat-label">Pending</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <a href="<?= BASE_URL ?>/admin/orders?status=confirmed" class="stat-card-link">
            <div class="stat-card <?= $status === 'confirmed' ? 'active-stat' : '' ?>">
                <div class="stat-num text-primary"><?= number_format($stats['confirmed_orders'] ?? 0) ?></div>
                <div class="stat-label">Confirmed</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <a href="<?= BASE_URL ?>/admin/orders?status=processing" class="stat-card-link">
            <div class="stat-card <?= $status === 'processing' ? 'active-stat' : '' ?>">
                <div class="stat-num text-info"><?= number_format($stats['processing_orders'] ?? 0) ?></div>
                <div class="stat-label">Processing</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <a href="<?= BASE_URL ?>/admin/orders?status=shipped" class="stat-card-link">
            <div class="stat-card <?= $status === 'shipped' ? 'active-stat' : '' ?>">
                <div class="stat-num text-secondary"><?= number_format($stats['shipped_orders'] ?? 0) ?></div>
                <div class="stat-label">Shipped</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <a href="<?= BASE_URL ?>/admin/orders?status=delivered" class="stat-card-link">
            <div class="stat-card <?= $status === 'delivered' ? 'active-stat' : '' ?>">
                <div class="stat-num text-success"><?= number_format($stats['delivered_orders'] ?? 0) ?></div>
                <div class="stat-label">Delivered</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <a href="<?= BASE_URL ?>/admin/orders?status=cancelled" class="stat-card-link">
            <div class="stat-card <?= $status === 'cancelled' ? 'active-stat' : '' ?>">
                <div class="stat-num text-danger"><?= number_format($stats['cancelled_orders'] ?? 0) ?></div>
                <div class="stat-label">Cancelled</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <a href="<?= BASE_URL ?>/admin/orders?return_status=return_requested" class="stat-card-link">
            <div class="stat-card <?= $returnStatus === 'return_requested' ? 'active-stat' : '' ?>">
                <div class="stat-num text-warning"><?= number_format($stats['return_requested_orders'] ?? 0) ?></div>
                <div class="stat-label">Returns</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <div class="stat-card-revenue">
            <div class="stat-num">₹<?= number_format($stats['total_revenue'] ?? 0, 0) ?></div>
            <div class="stat-label">Total Revenue</div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="filter-card">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-2">
                <label class="form-label small fw-semibold mb-1">Search</label>
                <input type="search" name="search" class="form-control form-control-sm"
                       placeholder="Order#, name, email, phone..."
                       value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">Order Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <?php foreach (['pending','confirmed','processing','shipped','delivered','cancelled','returned'] as $s): ?>
                        <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">Return Status</label>
                <select name="return_status" class="form-select form-select-sm">
                    <option value="">All Returns</option>
                    <?php
                    $returnFilterOptions = [
                        'return_requested', 'return_under_review', 'return_approved', 'return_rejected',
                        'return_pickup_scheduled', 'return_pickup_failed', 'return_picked_up',
                        'return_in_transit', 'return_received',
                        'qc_in_progress', 'qc_passed', 'qc_failed',
                        'refund_initiated', 'refund_completed',
                    ];
                    foreach ($returnFilterOptions as $rsOpt):
                    ?>
                        <option value="<?= $rsOpt ?>" <?= $returnStatus === $rsOpt ? 'selected' : '' ?>>
                            <?= $returnStatusLabels[$rsOpt] ?? $rsOpt ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">Payment Status</label>
                <select name="payment" class="form-select form-select-sm">
                    <option value="">All Payments</option>
                    <?php foreach (['pending','paid','failed','refunded'] as $p): ?>
                        <option value="<?= $p ?>" <?= ($payment ?? '') === $p ? 'selected' : '' ?>><?= ucfirst($p) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-1">
                <label class="form-label small fw-semibold mb-1">From Date</label>
                <input type="date" name="date_from" class="form-control form-control-sm"
                       value="<?= htmlspecialchars($dateFrom) ?>">
            </div>
            <div class="col-6 col-md-1">
                <label class="form-label small fw-semibold mb-1">To Date</label>
                <input type="date" name="date_to" class="form-control form-control-sm"
                       value="<?= htmlspecialchars($dateTo) ?>">
            </div>
            <div class="col-12 col-md-2 d-flex gap-1">
                <button type="submit" class="btn-filter flex-fill">
                    <i class="fas fa-filter"></i>
                </button>
                <a href="<?= BASE_URL ?>/admin/orders" class="btn-reset flex-fill">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Orders Table -->
<div class="orders-header">
    <h5>
        Orders
        <span class="badge bg-secondary ms-1"><?= number_format($totalCount) ?></span>
    </h5>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="ordersTable" class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Order Status</th>
                        <th>Date</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="8">
                                <div class="empty-state-cell">
                                    <i class="fas fa-inbox"></i>
                                    No orders found. Try adjusting your filters.
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order):
                            $rs = $order['return_status'] ?? 'none';
                        ?>
                            <tr>
                                <td>
                                    <strong style="font-size:12px;color:var(--red);">
                                        <?= htmlspecialchars($order['order_number']) ?>
                                    </strong><br>
                                    <small><?= strtoupper($order['payment_method']) ?></small>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($order['full_name']) ?></strong><br>
                                    <small><?= htmlspecialchars($order['email']) ?></small><br>
                                    <small><?= htmlspecialchars($order['phone']) ?></small>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light">
                                        <?= $order['total_items'] ?? 0 ?> items
                                    </span>
                                </td>
                                <td>
                                    <strong style="font-family:'Barlow Condensed',sans-serif;font-size:0.95rem;">₹<?= number_format($order['total_amount'], 2) ?></strong>
                                    <?php if (($order['discount_amount'] ?? 0) > 0): ?>
                                        <br><small class="text-success">
                                            <i class="fas fa-tag"></i> -₹<?= number_format($order['discount_amount'], 2) ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $payColors = [
                                        'pending'  => 'warning',
                                        'paid'     => 'success',
                                        'failed'   => 'danger',
                                        'refunded' => 'info',
                                    ];
                                    $pc = $payColors[$order['payment_status']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?= $pc ?>">
                                        <?= ucfirst($order['payment_status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $orderColors = [
                                        'pending'    => 'warning',
                                        'confirmed'  => 'primary',
                                        'processing' => 'info',
                                        'shipped'    => 'secondary',
                                        'delivered'  => 'success',
                                        'cancelled'  => 'danger',
                                        'returned'   => 'dark',
                                    ];
                                    $oc = $orderColors[$order['order_status']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?= $oc ?>" id="status-badge-<?= $order['id'] ?>">
                                        <?= ucfirst($order['order_status']) ?>
                                    </span>
                                    <?php if ($rs !== 'none'): ?>
                                        <br>
                                        <span class="badge bg-<?= $returnStatusColors[$rs] ?? 'secondary' ?>" style="margin-top:4px;">
                                            <?= $returnStatusLabels[$rs] ?? ucfirst(str_replace('_', ' ', $rs)) ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small><?= date('d M Y', strtotime($order['created_at'])) ?></small><br>
                                    <small><?= date('h:i A', strtotime($order['created_at'])) ?></small>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="<?= BASE_URL ?>/admin/orders/<?= $order['id'] ?>"
                                           class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button onclick="openStatusModal(<?= $order['id'] ?>, '<?= $order['order_status'] ?>', '<?= htmlspecialchars($order['order_number'], ENT_QUOTES) ?>')"
                                                class="btn btn-sm btn-outline-secondary" title="Update Status">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination -->
<?php if ($totalPages > 1): ?>
    <?php
    $queryParams = array_filter([
        'status'        => $status,
        'return_status' => $returnStatus,
        'payment'       => $payment ?? '',
        'search'        => $search,
        'date_from'     => $dateFrom,
        'date_to'       => $dateTo,
    ]);
    ?>
    <nav class="mt-3">
        <div class="pagination-wrap">
            <small>Showing <?= count($orders) ?> of <?= number_format($totalCount) ?> orders</small>
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?<?= http_build_query(array_merge($queryParams, ['page' => $currentPage - 1])) ?>">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
                <?php
                $start = max(1, $currentPage - 2);
                $end   = min($totalPages, $currentPage + 2);
                for ($i = $start; $i <= $end; $i++):
                ?>
                    <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                        <a class="page-link" href="?<?= http_build_query(array_merge($queryParams, ['page' => $i])) ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="?<?= http_build_query(array_merge($queryParams, ['page' => $currentPage + 1])) ?>">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
<?php endif; ?>

<!-- Quick Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit"></i>Update Order Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p style="font-size:0.8rem;color:var(--gray-400);margin-bottom:16px;" id="modalOrderNum"></p>

                <div class="mb-3">
                    <label class="form-label">Order Status</label>
                    <select id="modalStatus" class="form-select">
                        <?php foreach (['pending','confirmed','processing','shipped','delivered','cancelled','returned'] as $s): ?>
                            <option value="<?= $s ?>"><?= ucfirst($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Admin Note <span style="font-weight:400;color:var(--gray-400);">(optional)</span></label>
                    <input type="text" id="modalNote" class="form-control" placeholder="Add a note...">
                </div>

                <div id="modalMsg" class="d-none"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitStatusUpdate()">
                    <i class="fas fa-save me-1"></i> Update Status
                </button>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script>
$(document).ready(function() {
    if ($.fn.DataTable && <?= json_encode(empty($filters)) ?>) {
        $('#ordersTable').DataTable({
            order: [],
            pageLength: 20,
            searching: false,
            paging: false,
            info: false
        });
    }
});

let currentOrderId = null;
const statusModal  = new bootstrap.Modal(document.getElementById('statusModal'));

function openStatusModal(orderId, currentStatus, orderNum) {
    currentOrderId = orderId;
    document.getElementById('modalOrderNum').textContent = 'Order: ' + orderNum;
    document.getElementById('modalStatus').value         = currentStatus;
    document.getElementById('modalNote').value           = '';
    const msg = document.getElementById('modalMsg');
    msg.className = 'd-none';
    msg.textContent = '';
    statusModal.show();
}

function submitStatusUpdate() {
    const status = document.getElementById('modalStatus').value;
    const note   = document.getElementById('modalNote').value;
    const msg    = document.getElementById('modalMsg');

    msg.className   = 'alert-secondary';
    msg.textContent = 'Updating...';

    const fd = new FormData();
    fd.append('order_status', status);
    fd.append('admin_notes',  note);

    fetch(`<?= BASE_URL ?>/admin/orders/${currentOrderId}/status`, { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                msg.className   = 'alert-success';
                msg.textContent = res.message;
                const badge = document.getElementById('status-badge-' + currentOrderId);
                if (badge) {
                    const colorMap = {
                        pending: 'warning', confirmed: 'primary', processing: 'info',
                        shipped: 'secondary', delivered: 'success',
                        cancelled: 'danger', returned: 'dark'
                    };
                    badge.className = 'badge bg-' + (colorMap[res.new_status] || 'secondary');
                    badge.textContent = res.new_status.charAt(0).toUpperCase() + res.new_status.slice(1);
                }
                setTimeout(() => statusModal.hide(), 1000);
            } else {
                msg.className   = 'alert-danger';
                msg.textContent = res.message;
            }
        })
        .catch(() => {
            msg.className   = 'alert-danger';
            msg.textContent = 'Network error. Please try again.';
        });
}
</script>
<?php
ob_start();
$pageTitle   = 'Orders';
$breadcrumbs = [
    ['title' => 'Orders', 'url' => '']
];
?>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3 col-xl">
        <a href="<?= BASE_URL ?>/admin/orders" class="text-decoration-none">
            <div class="card text-center border-0 shadow-sm h-100 <?= empty($status) ? 'border-start border-primary border-4' : '' ?>">
                <div class="card-body py-3">
                    <div class="fs-4 fw-bold text-dark"><?= number_format($stats['total_orders'] ?? 0) ?></div>
                    <div class="small text-muted">All Orders</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <a href="<?= BASE_URL ?>/admin/orders?status=pending" class="text-decoration-none">
            <div class="card text-center border-0 shadow-sm h-100 <?= $status === 'pending' ? 'border-start border-warning border-4' : '' ?>">
                <div class="card-body py-3">
                    <div class="fs-4 fw-bold text-warning"><?= number_format($stats['pending_orders'] ?? 0) ?></div>
                    <div class="small text-muted">Pending</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <a href="<?= BASE_URL ?>/admin/orders?status=confirmed" class="text-decoration-none">
            <div class="card text-center border-0 shadow-sm h-100 <?= $status === 'confirmed' ? 'border-start border-primary border-4' : '' ?>">
                <div class="card-body py-3">
                    <div class="fs-4 fw-bold text-primary"><?= number_format($stats['confirmed_orders'] ?? 0) ?></div>
                    <div class="small text-muted">Confirmed</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <a href="<?= BASE_URL ?>/admin/orders?status=processing" class="text-decoration-none">
            <div class="card text-center border-0 shadow-sm h-100 <?= $status === 'processing' ? 'border-start border-info border-4' : '' ?>">
                <div class="card-body py-3">
                    <div class="fs-4 fw-bold text-info"><?= number_format($stats['processing_orders'] ?? 0) ?></div>
                    <div class="small text-muted">Processing</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <a href="<?= BASE_URL ?>/admin/orders?status=shipped" class="text-decoration-none">
            <div class="card text-center border-0 shadow-sm h-100 <?= $status === 'shipped' ? 'border-start border-secondary border-4' : '' ?>">
                <div class="card-body py-3">
                    <div class="fs-4 fw-bold text-secondary"><?= number_format($stats['shipped_orders'] ?? 0) ?></div>
                    <div class="small text-muted">Shipped</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <a href="<?= BASE_URL ?>/admin/orders?status=delivered" class="text-decoration-none">
            <div class="card text-center border-0 shadow-sm h-100 <?= $status === 'delivered' ? 'border-start border-success border-4' : '' ?>">
                <div class="card-body py-3">
                    <div class="fs-4 fw-bold text-success"><?= number_format($stats['delivered_orders'] ?? 0) ?></div>
                    <div class="small text-muted">Delivered</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <a href="<?= BASE_URL ?>/admin/orders?status=cancelled" class="text-decoration-none">
            <div class="card text-center border-0 shadow-sm h-100 <?= $status === 'cancelled' ? 'border-start border-danger border-4' : '' ?>">
                <div class="card-body py-3">
                    <div class="fs-4 fw-bold text-danger"><?= number_format($stats['cancelled_orders'] ?? 0) ?></div>
                    <div class="small text-muted">Cancelled</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <div class="card text-center border-0 shadow-sm h-100 bg-dark text-white">
            <div class="card-body py-3">
                <div class="fs-5 fw-bold">₹<?= number_format($stats['total_revenue'] ?? 0, 0) ?></div>
                <div class="small opacity-75">Total Revenue</div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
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
                <label class="form-label small fw-semibold mb-1">Payment Status</label>
                <select name="payment" class="form-select form-select-sm">
                    <option value="">All Payments</option>
                    <?php foreach (['pending','paid','failed','refunded'] as $p): ?>
                        <option value="<?= $p ?>" <?= ($payment ?? '') === $p ? 'selected' : '' ?>><?= ucfirst($p) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">From Date</label>
                <input type="date" name="date_from" class="form-control form-control-sm"
                       value="<?= htmlspecialchars($dateFrom) ?>">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">To Date</label>
                <input type="date" name="date_to" class="form-control form-control-sm"
                       value="<?= htmlspecialchars($dateTo) ?>">
            </div>
            <div class="col-12 col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-fill">
                    <i class="fas fa-filter"></i>
                </button>
                <a href="<?= BASE_URL ?>/admin/orders" class="btn btn-outline-secondary btn-sm flex-fill">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Orders Table -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">
        Orders
        <span class="badge bg-secondary ms-1"><?= number_format($totalCount) ?></span>
    </h5>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="ordersTable" class="table table-hover mb-0">
                <thead class="table-light">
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
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                No orders found. Try adjusting your filters.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>
                                    <strong class="text-primary" style="font-size:12px;">
                                        <?= htmlspecialchars($order['order_number']) ?>
                                    </strong><br>
                                    <small class="text-muted"><?= strtoupper($order['payment_method']) ?></small>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($order['full_name']) ?></strong><br>
                                    <small class="text-muted"><?= htmlspecialchars($order['email']) ?></small><br>
                                    <small class="text-muted"><?= htmlspecialchars($order['phone']) ?></small>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border">
                                        <?= $order['total_items'] ?? 0 ?> items
                                    </span>
                                </td>
                                <td>
                                    <strong>₹<?= number_format($order['total_amount'], 2) ?></strong>
                                    <?php if ($order['discount_amount'] > 0): ?>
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
                                </td>
                                <td>
                                    <small><?= date('d M Y', strtotime($order['created_at'])) ?></small><br>
                                    <small class="text-muted"><?= date('h:i A', strtotime($order['created_at'])) ?></small>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="<?= BASE_URL ?>/admin/orders/<?= $order['id'] ?>"
                                           class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button onclick="openStatusModal(<?= $order['id'] ?>, '<?= $order['order_status'] ?>', '<?= htmlspecialchars($order['order_number']) ?>')"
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
        'status'    => $status,
        'payment'   => $payment ?? '',
        'search'    => $search,
        'date_from' => $dateFrom,
        'date_to'   => $dateTo,
    ]);
    ?>
    <nav class="mt-3">
        <div class="d-flex align-items-center justify-content-between">
            <small class="text-muted">
                Showing <?= count($orders) ?> of <?= number_format($totalCount) ?> orders
            </small>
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
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Update Order Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3" id="modalOrderNum"></p>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Order Status</label>
                    <select id="modalStatus" class="form-select">
                        <?php foreach (['pending','confirmed','processing','shipped','delivered','cancelled','returned'] as $s): ?>
                            <option value="<?= $s ?>"><?= ucfirst($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Admin Note <span class="text-muted fw-normal">(optional)</span></label>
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
    // DataTable without server-side (we already filter server-side)
    // Just add basic features to the table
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

    msg.className   = 'alert alert-secondary';
    msg.textContent = 'Updating...';

    const fd = new FormData();
    fd.append('order_status', status);
    fd.append('admin_notes',  note);

    fetch(`<?= BASE_URL ?>/admin/orders/${currentOrderId}/status`, { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                msg.className   = 'alert alert-success';
                msg.textContent = res.message;
                // Update badge in table immediately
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
                msg.className   = 'alert alert-danger';
                msg.textContent = res.message;
            }
        })
        .catch(() => {
            msg.className   = 'alert alert-danger';
            msg.textContent = 'Network error. Please try again.';
        });
}
</script>
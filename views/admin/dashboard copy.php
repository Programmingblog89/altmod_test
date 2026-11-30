<?php
ob_start();
$pageTitle   = 'Dashboard';
$breadcrumbs = [
    ['title' => 'Dashboard', 'url' => '']
];

// ── Helper: order status badge colour ────────────────────────────────────────
$orderColors = [
    'pending'    => 'warning',
    'confirmed'  => 'primary',
    'processing' => 'info',
    'shipped'    => 'secondary',
    'delivered'  => 'success',
    'cancelled'  => 'danger',
    'returned'   => 'dark',
];
$payColors = [
    'pending'  => 'warning',
    'paid'     => 'success',
    'failed'   => 'danger',
    'refunded' => 'info',
];
?>

<!-- ═══════════════════════════════════════════════════════════
     ROW 1 — STAT CARDS
════════════════════════════════════════════════════════════ -->
<div class="row g-3 mb-4">

    <!-- Total Orders -->
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:52px;height:52px;">
                    <i class="fas fa-shopping-bag text-primary fs-5"></i>
                </div>
                <div>
                    <div class="fs-3 fw-bold lh-1"><?= number_format($stats['total_orders']) ?></div>
                    <div class="small text-muted">Total Orders</div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-2 px-3">
                <a href="<?= BASE_URL ?>/admin/orders" class="small text-primary text-decoration-none">
                    View all <i class="fas fa-arrow-right ms-1" style="font-size:10px;"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Pending Orders -->
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-warning bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:52px;height:52px;">
                    <i class="fas fa-clock text-warning fs-5"></i>
                </div>
                <div>
                    <div class="fs-3 fw-bold lh-1"><?= number_format($stats['pending_orders']) ?></div>
                    <div class="small text-muted">Pending Orders</div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-2 px-3">
                <a href="<?= BASE_URL ?>/admin/orders?status=pending" class="small text-warning text-decoration-none">
                    View pending <i class="fas fa-arrow-right ms-1" style="font-size:10px;"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Total Revenue -->
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:52px;height:52px;">
                    <i class="fas fa-rupee-sign text-success fs-5"></i>
                </div>
                <div>
                    <div class="fs-4 fw-bold lh-1">₹<?= number_format($stats['total_revenue'], 0) ?></div>
                    <div class="small text-muted">Total Revenue</div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-2 px-3">
                <span class="small text-success">
                    <i class="fas fa-check-circle me-1"></i>Paid orders only
                </span>
            </div>
        </div>
    </div>

    <!-- Today Revenue -->
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-info bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:52px;height:52px;">
                    <i class="fas fa-calendar-day text-info fs-5"></i>
                </div>
                <div>
                    <div class="fs-4 fw-bold lh-1">₹<?= number_format($stats['today_revenue'], 0) ?></div>
                    <div class="small text-muted">Today's Revenue</div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-2 px-3">
                <span class="small text-info">
                    <i class="fas fa-box me-1"></i><?= number_format($stats['today_orders']) ?> orders today
                </span>
            </div>
        </div>
    </div>

    <!-- Total Products -->
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-dark bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:52px;height:52px;">
                    <i class="fas fa-tshirt text-dark fs-5"></i>
                </div>
                <div>
                    <div class="fs-3 fw-bold lh-1"><?= number_format($stats['total_products']) ?></div>
                    <div class="small text-muted">Total Products</div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-2 px-3">
                <a href="<?= BASE_URL ?>/admin/products" class="small text-dark text-decoration-none">
                    Manage <i class="fas fa-arrow-right ms-1" style="font-size:10px;"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Total Customers -->
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:52px;height:52px;">
                    <i class="fas fa-users text-primary fs-5"></i>
                </div>
                <div>
                    <div class="fs-3 fw-bold lh-1"><?= number_format($stats['total_users']) ?></div>
                    <div class="small text-muted">Customers</div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-2 px-3">
                <a href="<?= BASE_URL ?>/admin/users?role=user" class="small text-primary text-decoration-none">
                    View all <i class="fas fa-arrow-right ms-1" style="font-size:10px;"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Designers -->
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-info bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:52px;height:52px;">
                    <i class="fas fa-paint-brush text-info fs-5"></i>
                </div>
                <div>
                    <div class="fs-3 fw-bold lh-1"><?= number_format($stats['total_designers']) ?></div>
                    <div class="small text-muted">Designers</div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-2 px-3">
                <a href="<?= BASE_URL ?>/admin/users?role=designer" class="small text-info text-decoration-none">
                    View all <i class="fas fa-arrow-right ms-1" style="font-size:10px;"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Today Orders -->
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:52px;height:52px;">
                    <i class="fas fa-truck text-success fs-5"></i>
                </div>
                <div>
                    <div class="fs-3 fw-bold lh-1"><?= number_format($stats['today_orders']) ?></div>
                    <div class="small text-muted">Today's Orders</div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0 pb-2 px-3">
                <a href="<?= BASE_URL ?>/admin/orders?date_from=<?= date('Y-m-d') ?>&date_to=<?= date('Y-m-d') ?>"
                   class="small text-success text-decoration-none">
                    View <i class="fas fa-arrow-right ms-1" style="font-size:10px;"></i>
                </a>
            </div>
        </div>
    </div>

</div><!-- /row 1 -->

<!-- ═══════════════════════════════════════════════════════════
     ROW 2 — CHART  +  TOP PRODUCTS
════════════════════════════════════════════════════════════ -->
<div class="row g-4 mb-4">

    <!-- Monthly Sales Chart -->
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                <h5 class="mb-0"><i class="fas fa-chart-bar text-primary me-2"></i>Monthly Sales</h5>
                <small class="text-muted">Last 12 months</small>
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="90"></canvas>
            </div>
        </div>
    </div>

    <!-- Top Products -->
    <div class="col-12 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                <h5 class="mb-0"><i class="fas fa-fire text-danger me-2"></i>Top Products</h5>
                <a href="<?= BASE_URL ?>/admin/products" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($topProducts)): ?>
                    <?php foreach ($topProducts as $i => $product): ?>
                        <div class="d-flex align-items-center gap-3 p-3 <?= $i < count($topProducts) - 1 ? 'border-bottom' : '' ?>">
                            <span class="fw-bold text-muted" style="min-width:20px;"><?= $i + 1 ?></span>
                            <?php
                            $img = null;
                            if (!empty($product['images'][0]['image_path'])) {
                                $img = $product['images'][0]['image_path'];
                            }
                            ?>
                            <?php if ($img): ?>
                                <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($img) ?>"
                                     class="rounded" width="40" height="40" style="object-fit:cover;flex-shrink:0;">
                            <?php else: ?>
                                <div class="rounded bg-light d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width:40px;height:40px;">
                                    <i class="fas fa-tshirt text-muted"></i>
                                </div>
                            <?php endif; ?>
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="fw-semibold text-truncate small"
                                     title="<?= htmlspecialchars($product['product_name']) ?>">
                                    <?= htmlspecialchars($product['product_name']) ?>
                                </div>
                                <div class="text-muted" style="font-size:11px;">
                                    <?= number_format($product['sales_count'] ?? 0) ?> sales
                                </div>
                            </div>
                            <div class="text-end flex-shrink-0">
                                <div class="fw-bold small">₹<?= number_format($product['product_price'] ?? 0, 0) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-box-open fa-2x mb-2 d-block opacity-25"></i>
                        No sales data yet
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div><!-- /row 2 -->

<!-- ═══════════════════════════════════════════════════════════
     ROW 3 — RECENT ORDERS  +  RECENT USERS
════════════════════════════════════════════════════════════ -->
<div class="row g-4">

    <!-- Recent Orders -->
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                <h5 class="mb-0"><i class="fas fa-shopping-bag text-primary me-2"></i>Recent Orders</h5>
                <a href="<?= BASE_URL ?>/admin/orders" class="btn btn-sm btn-outline-dark">View All</a>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($recentOrders)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentOrders as $order): ?>
                                    <tr>
                                        <td>
                                            <strong style="font-size:12px;" class="text-primary">
                                                <?= htmlspecialchars($order['order_number']) ?>
                                            </strong>
                                            <br>
                                            <small class="text-muted"><?= date('d M Y', strtotime($order['created_at'])) ?></small>
                                        </td>
                                        <td>
                                            <div class="fw-semibold small"><?= htmlspecialchars($order['full_name']) ?></div>
                                            <?php if (!empty($order['customer_name']) && $order['customer_name'] !== $order['full_name']): ?>
                                                <small class="text-muted"><?= htmlspecialchars($order['customer_name']) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong>₹<?= number_format($order['total_amount'], 2) ?></strong>
                                        </td>
                                        <td>
                                            <?php $pc = $payColors[$order['payment_status']] ?? 'secondary'; ?>
                                            <span class="badge bg-<?= $pc ?>">
                                                <?= ucfirst($order['payment_status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php $oc = $orderColors[$order['order_status']] ?? 'secondary'; ?>
                                            <span class="badge bg-<?= $oc ?>">
                                                <?= ucfirst($order['order_status']) ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= BASE_URL ?>/admin/orders/<?= $order['id'] ?>"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-inbox fa-2x mb-2 d-block opacity-25"></i>
                        No orders yet
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Users -->
    <div class="col-12 col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                <h5 class="mb-0"><i class="fas fa-user-plus text-success me-2"></i>New Users</h5>
                <a href="<?= BASE_URL ?>/admin/users" class="btn btn-sm btn-outline-dark">View All</a>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($recentUsers)): ?>
                    <?php foreach ($recentUsers as $i => $u): ?>
                        <div class="d-flex align-items-center gap-3 p-3 <?= $i < count($recentUsers) - 1 ? 'border-bottom' : '' ?>">
                            <!-- Avatar -->
                            <?php if (!empty($u['avatar'])): ?>
                                <img src="<?= htmlspecialchars($u['avatar']) ?>"
                                     class="rounded-circle flex-shrink-0" width="38" height="38"
                                     style="object-fit:cover;">
                            <?php else: ?>
                                <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
                                     style="width:38px;height:38px;font-size:14px;">
                                    <?= strtoupper(substr($u['name'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="fw-semibold small text-truncate"><?= htmlspecialchars($u['name']) ?></div>
                                <div class="text-muted text-truncate" style="font-size:11px;">
                                    <?= !empty($u['email']) ? htmlspecialchars($u['email']) : htmlspecialchars($u['phone'] ?? '—') ?>
                                </div>
                            </div>
                            <div class="text-end flex-shrink-0">
                                <?php
                                $rc = ['admin' => 'danger', 'designer' => 'info', 'user' => 'primary'][$u['role']] ?? 'secondary';
                                ?>
                                <span class="badge bg-<?= $rc ?>" style="font-size:10px;"><?= ucfirst($u['role']) ?></span>
                                <div class="text-muted mt-1" style="font-size:10px;">
                                    <?= date('d M', strtotime($u['created_at'])) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-users fa-2x mb-2 d-block opacity-25"></i>
                        No users yet
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div><!-- /row 3 -->

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function () {
    // Build data from PHP
    const rawData = <?= json_encode($monthlySales) ?>;

    const labels  = rawData.map(r => {
        const [y, m] = r.month.split('-');
        return new Date(y, m - 1).toLocaleString('default', { month: 'short', year: '2-digit' });
    });
    const orders  = rawData.map(r => parseInt(r.total_orders));
    const revenue = rawData.map(r => parseFloat(r.revenue));

    const ctx = document.getElementById('salesChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Orders',
                    data: orders,
                    backgroundColor: 'rgba(13,110,253,0.15)',
                    borderColor: 'rgba(13,110,253,0.8)',
                    borderWidth: 2,
                    borderRadius: 4,
                    yAxisID: 'y',
                },
                {
                    label: 'Revenue (₹)',
                    data: revenue,
                    type: 'line',
                    borderColor: '#198754',
                    backgroundColor: 'rgba(25,135,84,0.08)',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#198754',
                    pointRadius: 4,
                    tension: 0.35,
                    fill: true,
                    yAxisID: 'y1',
                }
            ]
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { position: 'top', labels: { boxWidth: 12, font: { size: 12 } } },
                tooltip: {
                    callbacks: {
                        label: ctx => ctx.dataset.label === 'Revenue (₹)'
                            ? ' ₹' + ctx.parsed.y.toLocaleString('en-IN')
                            : ' ' + ctx.parsed.y + ' orders'
                    }
                }
            },
            scales: {
                y:  { position: 'left',  grid: { color: '#f0f0f0' }, ticks: { font: { size: 11 } } },
                y1: { position: 'right', grid: { drawOnChartArea: false },
                      ticks: { font: { size: 11 }, callback: v => '₹' + v.toLocaleString('en-IN') } },
                x:  { grid: { display: false }, ticks: { font: { size: 11 } } }
            }
        }
    });
})();
</script>
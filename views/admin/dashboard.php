<?php
ob_start();
$pageTitle   = 'Dashboard';
$breadcrumbs = [
    ['title' => 'Dashboard', 'url' => '']
];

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

<!-- ROW 1 — STAT CARDS -->
<div class="row g-3 mb-4">

    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="card-body">
                <div class="stat-icon red"><i class="fas fa-shopping-bag"></i></div>
                <div>
                    <div class="stat-value"><?= number_format($stats['total_orders']) ?></div>
                    <div class="stat-label">Total Orders</div>
                </div>
            </div>
            <div class="card-footer">
                <a href="<?= BASE_URL ?>/admin/orders">View all <i class="fas fa-arrow-right ms-1 stat-arrow"></i></a>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="card-body">
                <div class="stat-icon black"><i class="fas fa-clock"></i></div>
                <div>
                    <div class="stat-value"><?= number_format($stats['pending_orders']) ?></div>
                    <div class="stat-label">Pending Orders</div>
                </div>
            </div>
            <div class="card-footer">
                <a href="<?= BASE_URL ?>/admin/orders?status=pending">View pending <i class="fas fa-arrow-right ms-1 stat-arrow"></i></a>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="card-body">
                <div class="stat-icon red"><i class="fas fa-rupee-sign"></i></div>
                <div>
                    <div class="stat-value stat-value-sm">₹<?= number_format($stats['total_revenue'], 0) ?></div>
                    <div class="stat-label">Total Revenue</div>
                </div>
            </div>
            <div class="card-footer">
                <span><i class="fas fa-check-circle me-1 icon-red"></i>Paid orders only</span>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="card-body">
                <div class="stat-icon black"><i class="fas fa-calendar-day"></i></div>
                <div>
                    <div class="stat-value stat-value-sm">₹<?= number_format($stats['today_revenue'], 0) ?></div>
                    <div class="stat-label">Today's Revenue</div>
                </div>
            </div>
            <div class="card-footer">
                <span><i class="fas fa-box me-1"></i><?= number_format($stats['today_orders']) ?> orders today</span>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="card-body">
                <div class="stat-icon gray"><i class="fas fa-tshirt"></i></div>
                <div>
                    <div class="stat-value"><?= number_format($stats['total_products']) ?></div>
                    <div class="stat-label">Total Products</div>
                </div>
            </div>
            <div class="card-footer">
                <a href="<?= BASE_URL ?>/admin/products">Manage <i class="fas fa-arrow-right ms-1 stat-arrow"></i></a>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="card-body">
                <div class="stat-icon red"><i class="fas fa-users"></i></div>
                <div>
                    <div class="stat-value"><?= number_format($stats['total_users']) ?></div>
                    <div class="stat-label">Customers</div>
                </div>
            </div>
            <div class="card-footer">
                <a href="<?= BASE_URL ?>/admin/users?role=user">View all <i class="fas fa-arrow-right ms-1 stat-arrow"></i></a>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="card-body">
                <div class="stat-icon black"><i class="fas fa-paint-brush"></i></div>
                <div>
                    <div class="stat-value"><?= number_format($stats['total_designers']) ?></div>
                    <div class="stat-label">Designers</div>
                </div>
            </div>
            <div class="card-footer">
                <a href="<?= BASE_URL ?>/admin/users?role=designer">View all <i class="fas fa-arrow-right ms-1 stat-arrow"></i></a>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="card-body">
                <div class="stat-icon red"><i class="fas fa-truck"></i></div>
                <div>
                    <div class="stat-value"><?= number_format($stats['today_orders']) ?></div>
                    <div class="stat-label">Today's Orders</div>
                </div>
            </div>
            <div class="card-footer">
                <a href="<?= BASE_URL ?>/admin/orders?date_from=<?= date('Y-m-d') ?>&date_to=<?= date('Y-m-d') ?>">View <i class="fas fa-arrow-right ms-1 stat-arrow"></i></a>
            </div>
        </div>
    </div>

</div>

<!-- ROW 2 — CHART + TOP PRODUCTS -->
<div class="row g-4 mb-4">

    <div class="col-12 col-lg-8">
        <div class="dash-card">
            <div class="card-header">
                <h5><i class="fas fa-chart-bar"></i>Monthly Sales</h5>
                <small>Last 12 months</small>
            </div>
            <div class="chart-body">
                <canvas id="salesChart" height="90"></canvas>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="dash-card">
            <div class="card-header">
                <h5><i class="fas fa-fire"></i>Top Products</h5>
                <a href="<?= BASE_URL ?>/admin/products" class="btn btn-sm">View All</a>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($topProducts)): ?>
                    <?php foreach ($topProducts as $i => $product): ?>
                        <?php
                        $img = null;
                        if (!empty($product['images'][0]['image_path'])) {
                            $img = $product['images'][0]['image_path'];
                        }
                        ?>
                        <div class="top-product-row">
                            <div class="top-product-rank <?= $i === 0 ? 'rank-1' : '' ?>"><?= $i + 1 ?></div>
                            <?php if ($img): ?>
                                <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($img) ?>"
                                     class="top-product-img" alt="">
                            <?php else: ?>
                                <div class="top-product-placeholder"><i class="fas fa-tshirt"></i></div>
                            <?php endif; ?>
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="top-product-name" title="<?= htmlspecialchars($product['product_name']) ?>">
                                    <?= htmlspecialchars($product['product_name']) ?>
                                </div>
                                <div class="top-product-sales"><?= number_format($product['sales_count'] ?? 0) ?> sales</div>
                            </div>
                            <div class="top-product-price">₹<?= number_format($product['product_price'] ?? 0, 0) ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state"><i class="fas fa-box-open"></i><span>No sales data yet</span></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<!-- ROW 3 — RECENT ORDERS + RECENT USERS -->
<div class="row g-4">

    <div class="col-12 col-lg-8">
        <div class="dash-card">
            <div class="card-header">
                <h5><i class="fas fa-shopping-bag"></i>Recent Orders</h5>
                <a href="<?= BASE_URL ?>/admin/orders" class="btn btn-sm">View All</a>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($recentOrders)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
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
                                            <strong class="order-number">
                                                <?= htmlspecialchars($order['order_number']) ?>
                                            </strong>
                                            <br>
                                            <small class="order-date"><?= date('d M Y', strtotime($order['created_at'])) ?></small>
                                        </td>
                                        <td>
                                            <div class="customer-name"><?= htmlspecialchars($order['full_name']) ?></div>
                                            <?php if (!empty($order['customer_name']) && $order['customer_name'] !== $order['full_name']): ?>
                                                <small class="customer-sub"><?= htmlspecialchars($order['customer_name']) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong class="order-amount">₹<?= number_format($order['total_amount'], 2) ?></strong>
                                        </td>
                                        <td>
                                            <?php $pc = $payColors[$order['payment_status']] ?? 'secondary'; ?>
                                            <span class="badge bg-<?= $pc ?>"><?= ucfirst($order['payment_status']) ?></span>
                                        </td>
                                        <td>
                                            <?php $oc = $orderColors[$order['order_status']] ?? 'secondary'; ?>
                                            <span class="badge bg-<?= $oc ?>"><?= ucfirst($order['order_status']) ?></span>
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
                    <div class="empty-state"><i class="fas fa-inbox"></i><span>No orders yet</span></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="dash-card">
            <div class="card-header">
                <h5><i class="fas fa-user-plus"></i>New Users</h5>
                <a href="<?= BASE_URL ?>/admin/users" class="btn btn-sm">View All</a>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($recentUsers)): ?>
                    <?php foreach ($recentUsers as $i => $u): ?>
                        <div class="recent-user-row">
                            <?php if (!empty($u['avatar'])): ?>
                                <img src="<?= htmlspecialchars($u['avatar']) ?>" class="user-avatar-img" alt="">
                            <?php else: ?>
                                <div class="user-avatar-letter"><?= strtoupper(substr($u['name'], 0, 1)) ?></div>
                            <?php endif; ?>
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="user-name"><?= htmlspecialchars($u['name']) ?></div>
                                <div class="user-contact">
                                    <?= !empty($u['email']) ? htmlspecialchars($u['email']) : htmlspecialchars($u['phone'] ?? '—') ?>
                                </div>
                            </div>
                            <div class="text-end flex-shrink-0">
                                <?php
                                $rc = ['admin' => 'danger', 'designer' => 'info', 'user' => 'primary'][$u['role']] ?? 'secondary';
                                ?>
                                <span class="badge bg-<?= $rc ?>"><?= ucfirst($u['role']) ?></span>
                                <div class="user-date"><?= date('d M', strtotime($u['created_at'])) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state"><i class="fas fa-users"></i><span>No users yet</span></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function () {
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
                    backgroundColor: 'rgba(235,38,39,0.12)',
                    borderColor: 'rgba(235,38,39,0.8)',
                    borderWidth: 2,
                    borderRadius: 4,
                    yAxisID: 'y',
                },
                {
                    label: 'Revenue (₹)',
                    data: revenue,
                    type: 'line',
                    borderColor: '#000000',
                    backgroundColor: 'rgba(0,0,0,0.04)',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#eb2627',
                    pointBorderColor: '#000',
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
                legend: { position: 'top', labels: { boxWidth: 12, font: { size: 12, family: 'Barlow' } } },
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
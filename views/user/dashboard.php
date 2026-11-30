<?php
$pageCss = ['style', 'user'];
ob_start();
?>

<div class="dashboard-section py-5">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Home</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <h2>Welcome back, <?= htmlspecialchars($user['name'] ?? 'User') ?>!</h2>
            <p class="text-muted">Manage your orders, addresses, and account settings</p>
        </div>
    </div>

    <!-- Order Statistics -->
    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="dash-stat-card">
                <i class="bi bi-bag-check dash-stat-icon icon-total"></i>
                <div class="dash-stat-number"><?= $order_stats['total_orders'] ?></div>
                <p class="dash-stat-label">Total Orders</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="dash-stat-card">
                <i class="bi bi-clock-history dash-stat-icon icon-pending"></i>
                <div class="dash-stat-number"><?= $order_stats['pending'] ?></div>
                <p class="dash-stat-label">Pending Orders</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="dash-stat-card">
                <i class="bi bi-check-circle dash-stat-icon icon-delivered"></i>
                <div class="dash-stat-number"><?= $order_stats['delivered'] ?></div>
                <p class="dash-stat-label">Delivered</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <!-- Quick Links -->
            <div class="dash-panel">
                <div class="dash-panel-header">
                    <h5><i class="bi bi-list-ul"></i> Quick Links</h5>
                </div>
                <div class="dash-panel-body">
                    <a href="<?= BASE_URL ?>/user/dashboard" class="dash-link-item dash-link-active">
                        <i class="bi bi-bar-chart-fill"></i> My Dashboard
                    </a>
                    <a href="<?= BASE_URL ?>/user/profile" class="dash-link-item">
                        <i class="bi bi-person"></i> My Profile
                    </a>
                    <a href="<?= BASE_URL ?>/user/orders" class="dash-link-item">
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

            <!-- Account Details -->
            <div class="dash-panel">
                <div class="dash-panel-header">
                    <h5><i class="bi bi-person-circle"></i> Account Details</h5>
                </div>
                <div class="dash-account-body">
                    <div class="dash-account-row">
                        <small>Name</small>
                        <div class="fw-bold"><?= htmlspecialchars($user['name'] ?? 'N/A') ?></div>
                    </div>
                    <div class="dash-account-row">
                        <small>Email</small>
                        <div class="fw-bold"><?= htmlspecialchars($user['email'] ?? 'N/A') ?></div>
                    </div>
                    <div class="dash-account-row">
                        <small>Phone</small>
                        <div class="fw-bold"><?= htmlspecialchars($user['phone'] ?? 'Not added') ?></div>
                    </div>
                    <a href="<?= BASE_URL ?>/user/profile" class="btn-edit-profile-dash">
                        <i class="bi bi-pencil"></i> Edit Profile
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
            <!-- Recent Orders -->
            <div class="dash-panel mb-4">
                <div class="dash-panel-header d-flex justify-content-between align-items-center">
                    <h5><i class="bi bi-bag"></i> Recent Orders</h5>
                    <a href="<?= BASE_URL ?>/user/orders" class="btn-view-all-dash">View All</a>
                </div>
                <div class="dash-panel-body">
                    <?php if (!empty($recent_orders)): ?>
                        <?php foreach ($recent_orders as $order):
                            $statusClasses = [
                                'pending'    => 'dash-status-pending',
                                'confirmed'  => 'dash-status-confirmed',
                                'processing' => 'dash-status-processing',
                                'shipped'    => 'dash-status-shipped',
                                'delivered'  => 'dash-status-delivered',
                                'cancelled'  => 'dash-status-cancelled'
                            ];
                            $statusClass = $statusClasses[$order['order_status']] ?? 'dash-status-pending';
                        ?>
                        <div class="dash-order-row">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="dash-order-number">Order #<?= $order['order_number'] ?></div>
                                    <span class="dash-order-date">
                                        <i class="bi bi-calendar"></i> <?= date('d M Y', strtotime($order['created_at'])) ?>
                                    </span>
                                    <br>
                                    <span class="dash-status-badge <?= $statusClass ?>">
                                        <?= ucfirst($order['order_status']) ?>
                                    </span>
                                </div>
                                <div class="col-md-4 text-md-end mt-2 mt-md-0">
                                    <div class="dash-order-amount">₹<?= number_format($order['total_amount'], 2) ?></div>
                                    <a href="<?= BASE_URL ?>/user/orders/<?= $order['id'] ?>" class="dash-view-details">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="dash-empty-state">
                            <i class="bi bi-bag-x"></i>
                            <p>No orders yet</p>
                            <a href="<?= BASE_URL ?>/" class="btn-start-shopping">Start Shopping</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

             <div class="dash-panel d-block d-lg-none">
               
                <div class="dash-account-body text-center">
                    <a href="<?= BASE_URL ?>/logout">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/app.php';
?>
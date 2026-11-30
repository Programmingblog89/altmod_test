<?php
ob_start();
$pageTitle   = 'User: ' . htmlspecialchars($user['name']);
$breadcrumbs = [
    ['title' => 'Users', 'url' => BASE_URL . '/admin/users'],
    ['title' => htmlspecialchars($user['name']), 'url' => ''],
];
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

body, .card, .form-control {
    font-family: 'Barlow', sans-serif;
}

/* Page header */
.page-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 28px;
}

.user-hero {
    display: flex;
    align-items: center;
    gap: 16px;
}

.user-avatar-img {
    width: 56px;
    height: 56px;
    border-radius: var(--radius);
    object-fit: cover;
    border: 2px solid var(--gray-200);
    flex-shrink: 0;
}

.user-avatar-letter {
    width: 56px;
    height: 56px;
    border-radius: var(--radius);
    background: var(--black);
    color: var(--white);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 1.5rem;
    flex-shrink: 0;
}

.user-hero h4 {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 1.4rem;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: var(--black);
    margin: 0 0 4px;
}

.user-hero small {
    font-size: 0.78rem;
    color: var(--gray-400);
}

.btn-back {
    background: transparent;
    border: 1.5px solid var(--black);
    border-radius: var(--radius);
    color: var(--black);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 0.8rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    padding: 8px 16px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background 0.15s, color 0.15s;
    white-space: nowrap;
}

.btn-back:hover {
    background: var(--black);
    color: var(--white);
}

/* Cards */
.card {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    background: var(--white);
    overflow: hidden;
}

.card-header {
    background: var(--black);
    padding: 12px 18px;
    border-bottom: none;
    display: flex;
    align-items: center;
    gap: 8px;
}

.card-header strong {
    color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 0.9rem;
    letter-spacing: 0.07em;
    text-transform: uppercase;
}

.card-header i {
    color: var(--red);
    font-size: 0.85rem;
}

.card-header .badge {
    margin-left: auto;
}

.card-body {
    padding: 18px;
}

/* Profile info table */
.info-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.875rem;
}

.info-table tr {
    border-bottom: 1px solid var(--gray-200);
}

.info-table tr:last-child {
    border-bottom: none;
}

.info-table td {
    padding: 8px 0;
    vertical-align: top;
}

.info-label {
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--gray-600);
    width: 110px;
    padding-right: 12px;
}

/* Card footer buttons */
.card-footer {
    background: var(--gray-50);
    border-top: 1.5px solid var(--gray-200);
    padding: 14px 18px;
    display: flex;
    gap: 10px;
}

.btn-toggle-active {
    background: #d97706;
    border: none;
    border-radius: var(--radius);
    color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 0.82rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    padding: 8px 14px;
    cursor: pointer;
    flex: 1;
    transition: background 0.15s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}

.btn-toggle-active:hover { background: #b45309; }

.btn-toggle-inactive {
    background: #16a34a;
    border: none;
    border-radius: var(--radius);
    color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 0.82rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    padding: 8px 14px;
    cursor: pointer;
    flex: 1;
    transition: background 0.15s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}

.btn-toggle-inactive:hover { background: #15803d; }

.btn-delete {
    background: transparent;
    border: 1.5px solid var(--red);
    border-radius: var(--radius);
    color: var(--red);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 0.82rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    padding: 7px 14px;
    cursor: pointer;
    flex: 1;
    transition: background 0.15s, color 0.15s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}

.btn-delete:hover {
    background: var(--red);
    color: var(--white);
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

.badge.bg-danger    { background: var(--red) !important; }
.badge.bg-info      { background: #0284c7 !important; color: #fff !important; }
.badge.bg-primary   { background: var(--red) !important; }
.badge.bg-secondary { background: var(--gray-600) !important; }
.badge.bg-success   { background: #16a34a !important; }
.badge.bg-dark      { background: var(--black) !important; }
.badge.bg-warning   { background: #d97706 !important; color: #fff !important; }
.badge.bg-light     { background: var(--gray-100) !important; color: var(--black) !important; border: 1px solid var(--gray-200) !important; }

.text-primary   { color: var(--red) !important; }
.text-success   { color: #16a34a !important; }
.text-danger    { color: var(--red) !important; }
.text-info      { color: #0284c7 !important; }
.text-secondary { color: var(--gray-600) !important; }
.text-muted     { color: var(--gray-400) !important; }

/* Address cards */
.address-row {
    padding: 14px 18px;
    border-bottom: 1px solid var(--gray-200);
    font-size: 0.875rem;
}

.address-row:last-child {
    border-bottom: none;
}

.address-row:hover {
    background: #fff5f5;
}

.addr-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 6px;
}

.addr-text {
    font-size: 0.78rem;
    color: var(--gray-600);
    line-height: 1.65;
    margin-top: 3px;
}

/* Empty states */
.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: var(--gray-400);
}

.empty-state i {
    font-size: 2rem;
    display: block;
    margin-bottom: 10px;
    opacity: 0.3;
}

.empty-state span {
    font-size: 0.875rem;
}

/* Orders table */
.table {
    font-size: 0.875rem;
    font-family: 'Barlow', sans-serif;
    margin: 0;
}

.table thead th {
    background: var(--gray-50);
    color: var(--black);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 0.72rem;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    padding: 10px 14px;
    border-bottom: 2px solid var(--gray-200);
    border-top: none;
    white-space: nowrap;
}

.table tbody tr {
    border-bottom: 1px solid var(--gray-200);
    transition: background 0.1s;
}

.table tbody tr:hover {
    background: #fff5f5;
}

.table tbody td {
    padding: 10px 14px;
    vertical-align: middle;
    border: none;
    border-bottom: 1px solid var(--gray-200);
}

.table tbody tr:last-child td {
    border-bottom: none;
}

/* View order button */
.btn-outline-primary {
    border: 1.5px solid var(--black);
    border-radius: var(--radius) !important;
    color: var(--black);
    background: transparent;
    font-size: 0.78rem;
    padding: 5px 9px;
    transition: background 0.15s, color 0.15s;
}

.btn-outline-primary:hover {
    background: var(--black);
    color: var(--white);
    border-color: var(--black);
}

/* View all orders footer */
.view-all-footer {
    border-top: 1.5px solid var(--gray-200);
    padding: 12px 18px;
    text-align: center;
    background: var(--gray-50);
}

.btn-view-all {
    background: transparent;
    border: 1.5px solid var(--black);
    border-radius: var(--radius);
    color: var(--black);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 0.82rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    padding: 7px 18px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background 0.15s, color 0.15s;
}

.btn-view-all:hover {
    background: var(--black);
    color: var(--white);
}
</style>

<!-- Page Header -->
<div class="page-top">
    <div class="user-hero">
        <?php if (!empty($user['avatar'])): ?>
            <img src="<?= htmlspecialchars($user['avatar']) ?>" class="user-avatar-img" alt="">
        <?php else: ?>
            <div class="user-avatar-letter"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
        <?php endif; ?>
        <div>
            <h4><?= htmlspecialchars($user['name']) ?></h4>
            <small>
                Joined <?= date('d M Y', strtotime($user['created_at'])) ?>
                &nbsp;·&nbsp; ID #<?= $user['id'] ?>
            </small>
        </div>
    </div>
    <a href="<?= BASE_URL ?>/admin/users" class="btn-back">
        <i class="fas fa-arrow-left"></i> Back to Users
    </a>
</div>

<?php
$roleColors = ['admin' => 'danger', 'designer' => 'info', 'user' => 'primary'];
$rc = $roleColors[$user['role']] ?? 'secondary';
$loginIcons = [
    'google'     => ['icon' => 'fab fa-google',    'color' => 'danger',   'label' => 'Google'],
    'mobile_otp' => ['icon' => 'fas fa-mobile-alt', 'color' => 'success',  'label' => 'Mobile OTP'],
    'password'   => ['icon' => 'fas fa-key',        'color' => 'secondary','label' => 'Password'],
];
$lt = $loginIcons[$user['login_type']] ?? $loginIcons['password'];
$orderColors = [
    'pending'    => 'warning',  'confirmed'  => 'primary',
    'processing' => 'info',     'shipped'    => 'secondary',
    'delivered'  => 'success',  'cancelled'  => 'danger',
    'returned'   => 'dark',
];
$payColors = ['pending' => 'warning', 'paid' => 'success', 'failed' => 'danger', 'refunded' => 'info'];
?>

<div class="row g-4">

    <!-- LEFT COLUMN -->
    <div class="col-12 col-xl-4">

        <!-- Profile Card -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-user"></i>
                <strong>Profile Information</strong>
                <span class="badge bg-<?= $user['is_active'] ? 'success' : 'danger' ?>" id="profile-status-badge">
                    <?= $user['is_active'] ? 'Active' : 'Inactive' ?>
                </span>
            </div>
            <div class="card-body">
                <table class="info-table">
                    <tr>
                        <td class="info-label">Name</td>
                        <td><strong><?= htmlspecialchars($user['name']) ?></strong></td>
                    </tr>
                    <tr>
                        <td class="info-label">Email</td>
                        <td>
                            <?php if (!empty($user['email'])): ?>
                                <?= htmlspecialchars($user['email']) ?>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="info-label">Phone</td>
                        <td>
                            <?php if (!empty($user['phone'])): ?>
                                <?= htmlspecialchars($user['phone']) ?>
                                <?php if ($user['mobile_verified']): ?>
                                    <i class="fas fa-check-circle text-success ms-1" title="Verified" style="font-size:11px;"></i>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="info-label">Role</td>
                        <td><span class="badge bg-<?= $rc ?>"><?= ucfirst($user['role']) ?></span></td>
                    </tr>
                    <tr>
                        <td class="info-label">Login Via</td>
                        <td>
                            <small class="text-<?= $lt['color'] ?>">
                                <i class="<?= $lt['icon'] ?> me-1"></i><?= $lt['label'] ?>
                            </small>
                        </td>
                    </tr>
                    <?php if (!empty($user['google_id'])): ?>
                        <tr>
                            <td class="info-label">Google ID</td>
                            <td style="font-size:0.72rem;"><?= htmlspecialchars(substr($user['google_id'], 0, 20)) ?>...</td>
                        </tr>
                    <?php endif; ?>
                    <tr>
                        <td class="info-label">Joined</td>
                        <td><?= date('d M Y, h:i A', strtotime($user['created_at'])) ?></td>
                    </tr>
                    <tr>
                        <td class="info-label">Updated</td>
                        <td><?= date('d M Y', strtotime($user['updated_at'])) ?></td>
                    </tr>
                </table>
            </div>
            <?php if ((int)$user['id'] !== (int)($_SESSION['user_id'] ?? 0)): ?>
                <div class="card-footer">
                    <?php if ($user['is_active']): ?>
                        <button onclick="toggleStatus(<?= $user['id'] ?>, 1)" class="btn-toggle-active" id="toggle-btn">
                            <i class="fas fa-ban"></i> Deactivate
                        </button>
                    <?php else: ?>
                        <button onclick="toggleStatus(<?= $user['id'] ?>, 0)" class="btn-toggle-inactive" id="toggle-btn">
                            <i class="fas fa-check"></i> Activate
                        </button>
                    <?php endif; ?>
                    <button onclick="deleteUser(<?= $user['id'] ?>, '<?= htmlspecialchars(addslashes($user['name'])) ?>')"
                            class="btn-delete">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            <?php endif; ?>
        </div>

        <!-- Saved Addresses -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-map-marker-alt"></i>
                <strong>Saved Addresses</strong>
                <span class="badge bg-secondary ms-auto"><?= count($addresses) ?></span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($addresses)): ?>
                    <div class="empty-state">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>No saved addresses</span>
                    </div>
                <?php else: ?>
                    <?php foreach ($addresses as $i => $addr): ?>
                        <div class="address-row">
                            <div class="addr-meta">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-light text-capitalize">
                                        <?= htmlspecialchars($addr['address_type']) ?>
                                    </span>
                                    <?php if ($addr['is_default']): ?>
                                        <span class="badge bg-primary">Default</span>
                                    <?php endif; ?>
                                </div>
                                <small class="text-muted">#<?= $addr['id'] ?></small>
                            </div>
                            <div style="font-size:0.875rem;">
                                <strong><?= htmlspecialchars($addr['full_name']) ?></strong>
                                &nbsp;<span class="text-muted"><?= htmlspecialchars($addr['mobile']) ?></span>
                            </div>
                            <div class="addr-text">
                                <?= htmlspecialchars($addr['address_line1']) ?>
                                <?php if (!empty($addr['address_line2'])): ?>, <?= htmlspecialchars($addr['address_line2']) ?><?php endif; ?><br>
                                <?= htmlspecialchars($addr['city']) ?>, <?= htmlspecialchars($addr['state']) ?> – <?= htmlspecialchars($addr['pincode']) ?>
                                <?php if (!empty($addr['landmark'])): ?>
                                    <br>Near: <?= htmlspecialchars($addr['landmark']) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- RIGHT COLUMN -->
    <div class="col-12 col-xl-8">

        <div class="card">
            <div class="card-header">
                <i class="fas fa-shopping-bag"></i>
                <strong>Recent Orders</strong>
                <span class="badge bg-secondary ms-auto"><?= count($orders) ?></span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($orders)): ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <span>No orders placed yet</span>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th class="text-center">Items</th>
                                    <th>Amount</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td>
                                            <strong style="font-size:12px;color:var(--red);">
                                                <?= htmlspecialchars($order['order_number']) ?>
                                            </strong>
                                            <br>
                                            <small class="text-muted"><?= strtoupper($order['payment_method']) ?></small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-light"><?= $order['item_count'] ?? 0 ?></span>
                                        </td>
                                        <td>
                                            <strong style="font-family:'Barlow Condensed',sans-serif;font-size:0.95rem;">₹<?= number_format($order['total_amount'], 2) ?></strong>
                                            <?php if ($order['discount_amount'] > 0): ?>
                                                <br><small class="text-success">-₹<?= number_format($order['discount_amount'], 2) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php $pc = $payColors[$order['payment_status']] ?? 'secondary'; ?>
                                            <span class="badge bg-<?= $pc ?>"><?= ucfirst($order['payment_status']) ?></span>
                                        </td>
                                        <td>
                                            <?php $oc = $orderColors[$order['order_status']] ?? 'secondary'; ?>
                                            <span class="badge bg-<?= $oc ?>"><?= ucfirst($order['order_status']) ?></span>
                                        </td>
                                        <td>
                                            <small><?= date('d M Y', strtotime($order['created_at'])) ?></small>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= BASE_URL ?>/admin/orders/<?= $order['id'] ?>"
                                               class="btn btn-sm btn-outline-primary" title="View Order">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if (count($orders) === 10): ?>
                        <div class="view-all-footer">
                            <a href="<?= BASE_URL ?>/admin/orders?search=<?= urlencode($user['email'] ?: $user['phone']) ?>"
                               class="btn-view-all">
                                <i class="fas fa-list"></i> View All Orders
                            </a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

    </div>

</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script>
const USER_ID = <?= (int)$user['id'] ?>;

function toggleStatus(userId, currentStatus) {
    const action = currentStatus ? 'deactivate' : 'activate';
    if (!confirm('Are you sure you want to ' + action + ' this user?')) return;

    fetch(`<?= BASE_URL ?>/admin/users/${userId}/toggle-status`, { method: 'POST' })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                const badge = document.getElementById('profile-status-badge');
                const btn   = document.getElementById('toggle-btn');
                if (res.new_status) {
                    badge.className   = 'badge bg-success';
                    badge.textContent = 'Active';
                    btn.className     = btn.className.replace('btn-toggle-inactive', 'btn-toggle-active');
                    btn.innerHTML     = '<i class="fas fa-ban"></i> Deactivate';
                    btn.setAttribute('onclick', `toggleStatus(${userId}, 1)`);
                } else {
                    badge.className   = 'badge bg-danger';
                    badge.textContent = 'Inactive';
                    btn.className     = btn.className.replace('btn-toggle-active', 'btn-toggle-inactive');
                    btn.innerHTML     = '<i class="fas fa-check"></i> Activate';
                    btn.setAttribute('onclick', `toggleStatus(${userId}, 0)`);
                }
            } else {
                alert(res.message || 'Failed to update status');
            }
        })
        .catch(() => alert('Network error. Please try again.'));
}

function deleteUser(id, name) {
    if (confirm('Are you sure you want to delete user "' + name + '"?\nThis action cannot be undone.')) {
        window.location.href = '<?= BASE_URL ?>/admin/users/' + id + '/delete';
    }
}
</script>
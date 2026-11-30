<?php
ob_start();
$pageTitle   = 'User: ' . htmlspecialchars($user['name']);
$breadcrumbs = [
    ['title' => 'Users', 'url' => BASE_URL . '/admin/users'],
    ['title' => htmlspecialchars($user['name']), 'url' => ''],
];
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-start mb-4">
    <div class="d-flex align-items-center gap-3">
        <!-- Avatar -->
        <?php if (!empty($user['avatar'])): ?>
            <img src="<?= htmlspecialchars($user['avatar']) ?>"
                 class="rounded-circle" width="56" height="56" style="object-fit:cover;">
        <?php else: ?>
            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold"
                 style="width:56px;height:56px;font-size:22px;">
                <?= strtoupper(substr($user['name'], 0, 1)) ?>
            </div>
        <?php endif; ?>
        <div>
            <h4 class="mb-0"><?= htmlspecialchars($user['name']) ?></h4>
            <small class="text-muted">
                Joined <?= date('d M Y', strtotime($user['created_at'])) ?>
                &nbsp;·&nbsp; ID #<?= $user['id'] ?>
            </small>
        </div>
    </div>
    <a href="<?= BASE_URL ?>/admin/users" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to Users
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
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fas fa-user text-primary"></i>
                <strong>Profile Information</strong>
                <!-- Status badge top-right -->
                <span class="ms-auto badge bg-<?= $user['is_active'] ? 'success' : 'danger' ?>" id="profile-status-badge">
                    <?= $user['is_active'] ? 'Active' : 'Inactive' ?>
                </span>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted small" style="width:110px;">Name</td>
                        <td><strong><?= htmlspecialchars($user['name']) ?></strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Email</td>
                        <td>
                            <?php if (!empty($user['email'])): ?>
                                <?= htmlspecialchars($user['email']) ?>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Phone</td>
                        <td>
                            <?php if (!empty($user['phone'])): ?>
                                <?= htmlspecialchars($user['phone']) ?>
                                <?php if ($user['mobile_verified']): ?>
                                    <i class="fas fa-check-circle text-success ms-1" title="Verified" style="font-size:12px;"></i>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Role</td>
                        <td><span class="badge bg-<?= $rc ?>"><?= ucfirst($user['role']) ?></span></td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Login Via</td>
                        <td>
                            <small class="text-<?= $lt['color'] ?>">
                                <i class="<?= $lt['icon'] ?> me-1"></i><?= $lt['label'] ?>
                            </small>
                        </td>
                    </tr>
                    <?php if (!empty($user['google_id'])): ?>
                        <tr>
                            <td class="text-muted small">Google ID</td>
                            <td style="font-size:11px;"><?= htmlspecialchars(substr($user['google_id'], 0, 20)) ?>...</td>
                        </tr>
                    <?php endif; ?>
                    <tr>
                        <td class="text-muted small">Joined</td>
                        <td><?= date('d M Y, h:i A', strtotime($user['created_at'])) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Updated</td>
                        <td><?= date('d M Y', strtotime($user['updated_at'])) ?></td>
                    </tr>
                </table>
            </div>
            <?php if ((int)$user['id'] !== (int)($_SESSION['user_id'] ?? 0)): ?>
                <div class="card-footer d-flex gap-2">
                    <button onclick="toggleStatus(<?= $user['id'] ?>, <?= $user['is_active'] ?>)"
                            class="btn btn-sm btn-<?= $user['is_active'] ? 'warning' : 'success' ?> flex-fill"
                            id="toggle-btn">
                        <i class="fas fa-<?= $user['is_active'] ? 'ban' : 'check' ?> me-1"></i>
                        <?= $user['is_active'] ? 'Deactivate' : 'Activate' ?>
                    </button>
                    <button onclick="deleteUser(<?= $user['id'] ?>, '<?= htmlspecialchars(addslashes($user['name'])) ?>')"
                            class="btn btn-sm btn-outline-danger flex-fill">
                        <i class="fas fa-trash me-1"></i> Delete
                    </button>
                </div>
            <?php endif; ?>
        </div>

        <!-- Saved Addresses -->
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fas fa-map-marker-alt text-danger"></i>
                <strong>Saved Addresses</strong>
                <span class="badge bg-secondary ms-auto"><?= count($addresses) ?></span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($addresses)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-map-marker-alt fa-2x mb-2 d-block opacity-25"></i>
                        No saved addresses
                    </div>
                <?php else: ?>
                    <?php foreach ($addresses as $i => $addr): ?>
                        <div class="p-3 <?= $i < count($addresses) - 1 ? 'border-bottom' : '' ?>">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-light text-dark border text-capitalize">
                                        <?= htmlspecialchars($addr['address_type']) ?>
                                    </span>
                                    <?php if ($addr['is_default']): ?>
                                        <span class="badge bg-primary" style="font-size:10px;">Default</span>
                                    <?php endif; ?>
                                </div>
                                <small class="text-muted">#<?= $addr['id'] ?></small>
                            </div>
                            <div style="font-size:13px;">
                                <strong><?= htmlspecialchars($addr['full_name']) ?></strong>
                                &nbsp;<span class="text-muted"><?= htmlspecialchars($addr['mobile']) ?></span>
                            </div>
                            <div style="font-size:12px;color:#6b7280;line-height:1.6;margin-top:3px;">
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

    </div><!-- /left -->

    <!-- RIGHT COLUMN -->
    <div class="col-12 col-xl-8">

        <!-- Recent Orders -->
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fas fa-shopping-bag text-primary"></i>
                <strong>Recent Orders</strong>
                <span class="badge bg-secondary ms-auto"><?= count($orders) ?></span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($orders)): ?>
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-inbox fa-2x mb-2 d-block opacity-25"></i>
                        No orders placed yet
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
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
                                            <strong class="text-primary" style="font-size:12px;">
                                                <?= htmlspecialchars($order['order_number']) ?>
                                            </strong>
                                            <br>
                                            <small class="text-muted"><?= strtoupper($order['payment_method']) ?></small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-light text-dark border">
                                                <?= $order['item_count'] ?? 0 ?>
                                            </span>
                                        </td>
                                        <td>
                                            <strong>₹<?= number_format($order['total_amount'], 2) ?></strong>
                                            <?php if ($order['discount_amount'] > 0): ?>
                                                <br><small class="text-success">
                                                    -₹<?= number_format($order['discount_amount'], 2) ?>
                                                </small>
                                            <?php endif; ?>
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
                        <div class="card-footer text-center">
                            <a href="<?= BASE_URL ?>/admin/orders?search=<?= urlencode($user['email'] ?: $user['phone']) ?>"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-list me-1"></i> View All Orders
                            </a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

    </div><!-- /right -->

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
                    badge.className   = 'ms-auto badge bg-success';
                    badge.textContent = 'Active';
                    btn.className     = btn.className.replace('btn-success', 'btn-warning');
                    btn.innerHTML     = '<i class="fas fa-ban me-1"></i> Deactivate';
                    btn.setAttribute('onclick', `toggleStatus(${userId}, 1)`);
                } else {
                    badge.className   = 'ms-auto badge bg-danger';
                    badge.textContent = 'Inactive';
                    btn.className     = btn.className.replace('btn-warning', 'btn-success');
                    btn.innerHTML     = '<i class="fas fa-check me-1"></i> Activate';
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
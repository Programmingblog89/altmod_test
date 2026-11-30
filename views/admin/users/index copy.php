<?php
ob_start();
$pageTitle   = 'Users';
$breadcrumbs = [
    ['title' => 'Users', 'url' => '']
];
?>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <a href="<?= BASE_URL ?>/admin/users" class="text-decoration-none">
            <div class="card text-center border-0 shadow-sm h-100 <?= (empty($role) && $status === '') ? 'border-bottom border-primary border-3' : '' ?>">
                <div class="card-body py-3">
                    <div class="fs-4 fw-bold text-dark"><?= number_format($stats['total_users'] ?? 0) ?></div>
                    <div class="small text-muted">All Users</div>
                </div>
            </div>
        </a>
    </div>
    
    <div class="col-6 col-md-4 col-xl-2">
        <a href="<?= BASE_URL ?>/admin/users?role=user" class="text-decoration-none">
            <div class="card text-center border-0 shadow-sm h-100 <?= $role === 'user' ? 'border-bottom border-primary border-3' : '' ?>">
                <div class="card-body py-3">
                    <div class="fs-4 fw-bold text-primary"><?= number_format($stats['total_customers'] ?? 0) ?></div>
                    <div class="small text-muted">Customers</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <a href="<?= BASE_URL ?>/admin/users?role=designer" class="text-decoration-none">
            <div class="card text-center border-0 shadow-sm h-100 <?= $role === 'designer' ? 'border-bottom border-info border-3' : '' ?>">
                <div class="card-body py-3">
                    <div class="fs-4 fw-bold text-info"><?= number_format($stats['total_designers'] ?? 0) ?></div>
                    <div class="small text-muted">Designers</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <a href="<?= BASE_URL ?>/admin/users?status=1" class="text-decoration-none">
            <div class="card text-center border-0 shadow-sm h-100 <?= $status === '1' ? 'border-bottom border-success border-3' : '' ?>">
                <div class="card-body py-3">
                    <div class="fs-4 fw-bold text-success"><?= number_format($stats['active_users'] ?? 0) ?></div>
                    <div class="small text-muted">Active</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <a href="<?= BASE_URL ?>/admin/users?status=0" class="text-decoration-none">
            <div class="card text-center border-0 shadow-sm h-100 <?= $status === '0' ? 'border-bottom border-danger border-3' : '' ?>">
                <div class="card-body py-3">
                    <div class="fs-4 fw-bold text-danger"><?= number_format($stats['inactive_users'] ?? 0) ?></div>
                    <div class="small text-muted">Inactive</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card text-center border-0 shadow-sm h-100 bg-success bg-opacity-10">
            <div class="card-body py-3">
                <div class="fs-4 fw-bold text-success"><?= number_format($stats['today_registrations'] ?? 0) ?></div>
                <div class="small text-muted">Today</div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label class="form-label small fw-semibold mb-1">Search</label>
                <input type="search" name="search" class="form-control form-control-sm"
                       placeholder="Search by name, email or phone..."
                       value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">Role</label>
                <select name="role" class="form-select form-select-sm">
                    <option value="">All Roles</option>
                    <option value="user"     <?= $role === 'user'     ? 'selected' : '' ?>>Customer</option>
                    <option value="designer" <?= $role === 'designer' ? 'selected' : '' ?>>Designer</option>
                    <option value="admin"    <?= $role === 'admin'    ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="1" <?= $status === '1' ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= $status === '0' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-fill">
                    <i class="fas fa-search me-1"></i> Search
                </button>
                <a href="<?= BASE_URL ?>/admin/users" class="btn btn-outline-secondary btn-sm flex-fill">
                    <i class="fas fa-times me-1"></i> Clear
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">
        User Management
        <span class="badge bg-secondary ms-1"><?= count($users) ?></span>
    </h5>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="usersTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Avatar</th>
                        <th>Name</th>
                        <th>Email / Phone</th>
                        <th>Role</th>
                        <th>Login Type</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr id="user-row-<?= $user['id'] ?>">
                            <td><?= $user['id'] ?></td>
                            <td>
                                <?php if (!empty($user['avatar'])): ?>
                                    <img src="<?= htmlspecialchars($user['avatar']) ?>"
                                         class="rounded-circle" width="40" height="40"
                                         style="object-fit:cover;">
                                <?php else: ?>
                                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white fw-bold"
                                         style="width:40px;height:40px;font-size:15px;">
                                        <?= strtoupper(substr($user['name'], 0, 1)) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($user['name']) ?></strong>
                                <?php if (!empty($user['mobile_verified']) && $user['mobile_verified']): ?>
                                    <i class="fas fa-check-circle text-success ms-1" title="Mobile Verified" style="font-size:12px;"></i>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($user['email'])): ?>
                                    <div><?= htmlspecialchars($user['email']) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($user['phone'])): ?>
                                    <small class="text-muted"><?= htmlspecialchars($user['phone']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                $roleColors = [
                                    'admin'    => 'danger',
                                    'designer' => 'info',
                                    'user'     => 'primary',
                                ];
                                $rc = $roleColors[$user['role']] ?? 'secondary';
                                ?>
                                <span class="badge bg-<?= $rc ?>">
                                    <?= ucfirst($user['role']) ?>
                                </span>
                            </td>
                            <td>
                                <?php
                                $loginIcons = [
                                    'google'     => ['icon' => 'fab fa-google',   'color' => 'danger',  'label' => 'Google'],
                                    'mobile_otp' => ['icon' => 'fas fa-mobile-alt','color' => 'success', 'label' => 'Mobile OTP'],
                                    'password'   => ['icon' => 'fas fa-key',      'color' => 'secondary','label' => 'Password'],
                                ];
                                $lt = $loginIcons[$user['login_type']] ?? $loginIcons['password'];
                                ?>
                                <small class="text-<?= $lt['color'] ?>">
                                    <i class="<?= $lt['icon'] ?> me-1"></i><?= $lt['label'] ?>
                                </small>
                            </td>
                            <td>
                                <?php if ($user['is_active']): ?>
                                    <span class="badge bg-success" id="status-badge-<?= $user['id'] ?>">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger" id="status-badge-<?= $user['id'] ?>">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <small><?= date('d M Y', strtotime($user['created_at'])) ?></small>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="<?= BASE_URL ?>/admin/users/<?= $user['id'] ?>"
                                       class="btn btn-sm btn-outline-primary" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <?php if ((int)$user['id'] !== (int)($_SESSION['user_id'] ?? 0)): ?>
                                        <button onclick="toggleStatus(<?= $user['id'] ?>, <?= $user['is_active'] ?>)"
                                                class="btn btn-sm btn-outline-<?= $user['is_active'] ? 'warning' : 'success' ?>"
                                                id="toggle-btn-<?= $user['id'] ?>"
                                                title="<?= $user['is_active'] ? 'Deactivate' : 'Activate' ?>">
                                            <i class="fas fa-<?= $user['is_active'] ? 'ban' : 'check' ?>"></i>
                                        </button>
                                        <button onclick="deleteUser(<?= $user['id'] ?>, '<?= htmlspecialchars(addslashes($user['name'])) ?>')"
                                                class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script>
$(document).ready(function() {
    $('#usersTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 25,
        columnDefs: [
            { orderable: false, targets: [1, 8] }
        ]
    });
});

function toggleStatus(userId, currentStatus) {
    const action = currentStatus ? 'deactivate' : 'activate';
    if (!confirm('Are you sure you want to ' + action + ' this user?')) return;

    fetch(`<?= BASE_URL ?>/admin/users/${userId}/toggle-status`, { method: 'POST' })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                const badge  = document.getElementById('status-badge-' + userId);
                const btn    = document.getElementById('toggle-btn-' + userId);
                if (res.new_status) {
                    badge.className   = 'badge bg-success';
                    badge.textContent = 'Active';
                    btn.className     = btn.className.replace('btn-outline-success', 'btn-outline-warning');
                    btn.title         = 'Deactivate';
                    btn.querySelector('i').className = 'fas fa-ban';
                    btn.setAttribute('onclick', `toggleStatus(${userId}, 1)`);
                } else {
                    badge.className   = 'badge bg-danger';
                    badge.textContent = 'Inactive';
                    btn.className     = btn.className.replace('btn-outline-warning', 'btn-outline-success');
                    btn.title         = 'Activate';
                    btn.querySelector('i').className = 'fas fa-check';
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
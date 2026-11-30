<?php
ob_start();
$pageTitle   = 'Users';
$breadcrumbs = [
    ['title' => 'Users', 'url' => '']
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
}

.stat-card:hover {
    border-color: var(--red);
    background: #fff5f5;
}

.stat-card.active-stat {
    border-bottom: 3px solid var(--red);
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

.stat-card .stat-num.c-red     { color: var(--red) !important; }
.stat-card .stat-num.c-blue    { color: #0284c7 !important; }
.stat-card .stat-num.c-green   { color: #16a34a !important; }
.stat-card .stat-num.c-danger  { color: var(--red) !important; }

.stat-card .stat-label {
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--gray-600);
}

.stat-card-today {
    border: 1.5px solid #16a34a;
    border-radius: var(--radius);
    background: #f0fdf4;
    text-align: center;
    padding: 16px 10px;
    height: 100%;
}

.stat-card-today .stat-num {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 1.75rem;
    color: #16a34a;
    line-height: 1;
    margin-bottom: 4px;
}

.stat-card-today .stat-label {
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: #16a34a;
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
}

.btn-search {
    background: var(--red);
    border: none;
    border-radius: var(--radius);
    color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 0.82rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    padding: 7px 14px;
    cursor: pointer;
    transition: background 0.15s;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.btn-search:hover { background: var(--red-dark); color: var(--white); }

.btn-clear {
    background: transparent;
    border: 1.5px solid var(--black);
    border-radius: var(--radius);
    color: var(--black);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 0.82rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    padding: 6px 14px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: background 0.15s, color 0.15s;
}

.btn-clear:hover { background: var(--black); color: var(--white); }

/* ── TABLE HEADER ── */
.table-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
}

.table-header h5 {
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

.table-header h5::before {
    content: '';
    display: inline-block;
    width: 4px;
    height: 18px;
    background: var(--red);
    border-radius: 2px;
}

/* ── CARD & TABLE ── */
.card {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    background: var(--white);
    overflow: hidden;
}

.card-body {
    padding: 0;
}

#usersTable {
    font-size: 0.875rem;
    font-family: 'Barlow', sans-serif;
    width: 100% !important;
    margin: 0 !important;
}

#usersTable thead tr {
    background: var(--black);
}

#usersTable thead th {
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

#usersTable thead th.sorting_asc::after,
#usersTable thead th.sorting_desc::after,
#usersTable thead th.sorting::after {
    color: rgba(255,255,255,0.5) !important;
}

#usersTable tbody tr {
    border-bottom: 1px solid var(--gray-200);
    transition: background 0.1s;
}

#usersTable tbody tr:hover {
    background: #fff5f5 !important;
}

#usersTable tbody td {
    padding: 10px 14px;
    vertical-align: middle;
    border: none;
    color: var(--black);
}

/* Avatar */
.user-avatar-img {
    width: 40px;
    height: 40px;
    border-radius: var(--radius);
    object-fit: cover;
    border: 1.5px solid var(--gray-200);
    display: block;
}

.user-avatar-letter {
    width: 40px;
    height: 40px;
    border-radius: var(--radius);
    background: var(--black);
    color: var(--white);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 1rem;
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

.text-success { color: #16a34a !important; }
.text-danger  { color: var(--red) !important; }
.text-info    { color: #0284c7 !important; }
.text-muted   { color: var(--gray-400) !important; }
.text-secondary { color: var(--gray-600) !important; }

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

.btn-outline-warning {
    border-color: #d97706;
    color: #d97706;
    background: transparent;
}

.btn-outline-warning:hover {
    background: #d97706;
    border-color: #d97706;
    color: var(--white);
}

.btn-outline-success {
    border-color: #16a34a;
    color: #16a34a;
    background: transparent;
}

.btn-outline-success:hover {
    background: #16a34a;
    border-color: #16a34a;
    color: var(--white);
}

.btn-outline-danger {
    border-color: var(--red);
    color: var(--red);
    background: transparent;
}

.btn-outline-danger:hover {
    background: var(--red);
    border-color: var(--red);
    color: var(--white);
}

/* DataTable controls */
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter,
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate {
    font-family: 'Barlow', sans-serif;
    font-size: 0.83rem;
    color: var(--gray-600);
    padding: 14px 16px;
}

.dataTables_wrapper .dataTables_filter input {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    padding: 6px 10px;
    font-size: 0.85rem;
    font-family: 'Barlow', sans-serif;
    outline: none;
    transition: border-color 0.15s;
    margin-left: 6px;
}

.dataTables_wrapper .dataTables_filter input:focus {
    border-color: var(--red);
}

.dataTables_wrapper .dataTables_length select {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    padding: 5px 8px;
    font-size: 0.85rem;
    font-family: 'Barlow', sans-serif;
    outline: none;
    margin: 0 6px;
}

.dataTables_wrapper .dataTables_paginate .paginate_button {
    border-radius: var(--radius) !important;
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 600;
    font-size: 0.8rem;
    padding: 4px 10px !important;
    border: 1.5px solid var(--gray-200) !important;
    margin: 0 2px;
    color: var(--black) !important;
    transition: background 0.15s, color 0.15s;
}

.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: var(--black) !important;
    border-color: var(--black) !important;
    color: var(--white) !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current,
.dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
    background: var(--red) !important;
    border-color: var(--red) !important;
    color: var(--white) !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
.dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
    color: var(--gray-400) !important;
    background: transparent !important;
    border-color: var(--gray-200) !important;
    cursor: not-allowed;
}

.dataTables_wrapper .dataTables_filter,
.dataTables_wrapper .dataTables_length {
    border-bottom: 1px solid var(--gray-200);
}

.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate {
    border-top: 1px solid var(--gray-200);
}
</style>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <a href="<?= BASE_URL ?>/admin/users" class="stat-card-link">
            <div class="stat-card <?= (empty($role) && $status === '') ? 'active-stat' : '' ?>">
                <div class="stat-num"><?= number_format($stats['total_users'] ?? 0) ?></div>
                <div class="stat-label">All Users</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <a href="<?= BASE_URL ?>/admin/users?role=user" class="stat-card-link">
            <div class="stat-card <?= $role === 'user' ? 'active-stat' : '' ?>">
                <div class="stat-num c-red"><?= number_format($stats['total_customers'] ?? 0) ?></div>
                <div class="stat-label">Customers</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <a href="<?= BASE_URL ?>/admin/users?role=designer" class="stat-card-link">
            <div class="stat-card <?= $role === 'designer' ? 'active-stat' : '' ?>">
                <div class="stat-num c-blue"><?= number_format($stats['total_designers'] ?? 0) ?></div>
                <div class="stat-label">Designers</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <a href="<?= BASE_URL ?>/admin/users?status=1" class="stat-card-link">
            <div class="stat-card <?= $status === '1' ? 'active-stat' : '' ?>">
                <div class="stat-num c-green"><?= number_format($stats['active_users'] ?? 0) ?></div>
                <div class="stat-label">Active</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <a href="<?= BASE_URL ?>/admin/users?status=0" class="stat-card-link">
            <div class="stat-card <?= $status === '0' ? 'active-stat' : '' ?>">
                <div class="stat-num c-danger"><?= number_format($stats['inactive_users'] ?? 0) ?></div>
                <div class="stat-label">Inactive</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card-today">
            <div class="stat-num"><?= number_format($stats['today_registrations'] ?? 0) ?></div>
            <div class="stat-label">Today</div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="filter-card">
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
                <button type="submit" class="btn-search flex-fill">
                    <i class="fas fa-search"></i> Search
                </button>
                <a href="<?= BASE_URL ?>/admin/users" class="btn-clear flex-fill">
                    <i class="fas fa-times"></i> Clear
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Table Header -->
<div class="table-header">
    <h5>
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
                                         class="user-avatar-img" alt="">
                                <?php else: ?>
                                    <div class="user-avatar-letter">
                                        <?= strtoupper(substr($user['name'], 0, 1)) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($user['name']) ?></strong>
                                <?php if (!empty($user['mobile_verified']) && $user['mobile_verified']): ?>
                                    <i class="fas fa-check-circle text-success ms-1" title="Mobile Verified" style="font-size:11px;"></i>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($user['email'])): ?>
                                    <div style="font-size:0.85rem;"><?= htmlspecialchars($user['email']) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($user['phone'])): ?>
                                    <small class="text-muted"><?= htmlspecialchars($user['phone']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                $roleColors = ['admin' => 'danger', 'designer' => 'info', 'user' => 'primary'];
                                $rc = $roleColors[$user['role']] ?? 'secondary';
                                ?>
                                <span class="badge bg-<?= $rc ?>"><?= ucfirst($user['role']) ?></span>
                            </td>
                            <td>
                                <?php
                                $loginIcons = [
                                    'google'     => ['icon' => 'fab fa-google',    'color' => 'danger',    'label' => 'Google'],
                                    'mobile_otp' => ['icon' => 'fas fa-mobile-alt','color' => 'success',   'label' => 'Mobile OTP'],
                                    'password'   => ['icon' => 'fas fa-key',       'color' => 'secondary', 'label' => 'Password'],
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
                const badge = document.getElementById('status-badge-' + userId);
                const btn   = document.getElementById('toggle-btn-' + userId);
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
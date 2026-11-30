<?php
ob_start();
$pageTitle = 'Customization Requests';
$breadcrumbs = [
    ['title' => 'Customization Requests', 'url' => '']
];
?>

<style>
:root {
    --red: #eb2627; --red-dk: #c41f20; --black: #000; --white: #fff;
    --gray-50: #f7f7f7; --gray-100: #efefef; --gray-200: #e0e0e0;
    --gray-400: #a0a0a0; --gray-600: #555; --radius: 4px;
}
.cr-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; padding-bottom:16px; border-bottom:2px solid var(--red); }
.cr-header h2 { font-size:1.55rem; font-weight:700; color:var(--black); margin:0; }
.cr-header h2 span { color:var(--red); }

.cr-tabs { display:flex; gap:6px; margin-bottom:20px; flex-wrap:wrap; }
.cr-tab { padding:8px 16px; border-radius:20px; font-size:.82rem; font-weight:600; text-decoration:none; border:1.5px solid var(--gray-200); color:var(--gray-600); }
.cr-tab.active { background:var(--red); border-color:var(--red); color:#fff; }

.cr-card { background:#fff; border:1px solid var(--gray-200); border-radius:var(--radius); overflow:hidden; }
.cr-table { width:100%; border-collapse:collapse; font-size:.84rem; }
.cr-table thead tr { background:var(--black); color:#fff; }
.cr-table thead th { padding:11px 14px; font-weight:600; font-size:.78rem; text-transform:uppercase; letter-spacing:.4px; text-align:left; }
.cr-table tbody tr { border-bottom:1px solid var(--gray-100); }
.cr-table tbody tr:hover { background:#fff8f8; }
.cr-table tbody td { padding:11px 14px; vertical-align:middle; }

.cr-badge { display:inline-block; padding:3px 9px; border-radius:var(--radius); font-size:.72rem; font-weight:700; }
.cr-badge-pending     { background:#fffbeb; color:#92400e; border:1px solid #fde68a; }
.cr-badge-in_progress { background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; }
.cr-badge-completed   { background:#e8f8ef; color:#166534; border:1px solid #bbf7d0; }
.cr-badge-cancelled   { background:#fff0f0; color:var(--red); border:1px solid #fecaca; }
.cr-badge-type-general { background:#f3f4f6; color:#374151; border:1px solid #d1d5db; }
.cr-badge-type-product { background:#f0f9ff; color:#0369a1; border:1px solid #bae6fd; }

.btn-cr-view { display:inline-flex; align-items:center; gap:5px; padding:6px 12px; border-radius:var(--radius); font-size:.78rem; font-weight:600; border:1.5px solid var(--black); color:var(--black); text-decoration:none; }
.btn-cr-view:hover { background:var(--black); color:#fff; }

.cr-empty { text-align:center; padding:60px 20px; color:var(--gray-400); }
</style>

<div class="cr-header">
    <h2><span>Customization</span> Requests</h2>
</div>

<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success mb-3"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
<?php endif; ?>
<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger mb-3"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
<?php endif; ?>

<div class="cr-tabs">
    <a href="<?= BASE_URL ?>/admin/customization-requests" class="cr-tab <?= !$activeStatus ? 'active' : '' ?>">All</a>
    <a href="<?= BASE_URL ?>/admin/customization-requests?status=pending" class="cr-tab <?= $activeStatus === 'pending' ? 'active' : '' ?>">Pending</a>
    <a href="<?= BASE_URL ?>/admin/customization-requests?status=in_progress" class="cr-tab <?= $activeStatus === 'in_progress' ? 'active' : '' ?>">In Progress</a>
    <a href="<?= BASE_URL ?>/admin/customization-requests?status=completed" class="cr-tab <?= $activeStatus === 'completed' ? 'active' : '' ?>">Completed</a>
    <a href="<?= BASE_URL ?>/admin/customization-requests?status=cancelled" class="cr-tab <?= $activeStatus === 'cancelled' ? 'active' : '' ?>">Cancelled</a>
</div>

<div class="cr-card">
    <?php if (empty($requests)): ?>
        <div class="cr-empty">
            <i class="fas fa-inbox fa-2x mb-3"></i>
            <p>No customization requests found.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="cr-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Type</th>
                        <th>What / Which Product</th>
                        <th>Budget</th>
                        <th>Status</th>
                        <th>Fulfilled?</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $budgetLabels = [
                            'under_2000' => 'Under ₹2,000', '2000_5000' => '₹2,000–₹5,000',
                            '5000_10000' => '₹5,000–₹10,000', '10000_plus' => '₹10,000+',
                        ];
                    ?>
                    <?php foreach ($requests as $r): ?>
                        <tr>
                            <td><?= date('d M Y', strtotime($r['created_at'])) ?><br><small class="text-muted"><?= date('h:i A', strtotime($r['created_at'])) ?></small></td>
                            <td>
                                <strong><?= htmlspecialchars($r['full_name']) ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($r['phone_number']) ?></small>
                            </td>
                            <td>
                                <span class="cr-badge cr-badge-type-<?= $r['request_type'] ?>">
                                    <?= $r['request_type'] === 'product' ? 'Product' : 'General' ?>
                                </span>
                            </td>
                            <td>
                                <?= htmlspecialchars($r['category_name'] ?? $r['other_category_text'] ?? '—') ?>
                                <?php if (!empty($r['source_product_name'])): ?>
                                    <br><small class="text-muted">From: <?= htmlspecialchars($r['source_product_name']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td><?= !empty($r['budget_range']) ? htmlspecialchars($budgetLabels[$r['budget_range']] ?? $r['budget_range']) : '—' ?></td>
                            <td><span class="cr-badge cr-badge-<?= $r['status'] ?>"><?= str_replace('_', ' ', ucfirst($r['status'])) ?></span></td>
                            <td>
                                <?= !empty($r['fulfilled_product_id']) ? '<i class="fas fa-check-circle text-success"></i>' : '<i class="fas fa-times-circle text-muted"></i>' ?>
                            </td>
                            <td>
                                <a href="<?= BASE_URL ?>/admin/customization-requests/show/<?= $r['id'] ?>" class="btn-cr-view">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>
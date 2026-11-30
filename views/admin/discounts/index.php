<?php 
ob_start(); 
$pageTitle = 'Manage Discounts';
$breadcrumbs = [
    ['title' => 'Discounts', 'url' => '']
];
?>

<div class="page-header">
    <h4>All Discounts</h4>
    <a href="<?= BASE_URL ?>/admin/discounts/create" class="btn-add">
        <i class="fas fa-plus"></i> Create New Discount
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="discounts-table table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Code</th>
                        <th>Value</th>
                        <th>Dates</th>
                        <th>Usage</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($discounts)): ?>
                        <?php foreach ($discounts as $discount): ?>
                            <tr>
                                <td><?= $discount['id'] ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($discount['discount_name']) ?></strong>
                                    <?php if ($discount['is_auto_apply']): ?>
                                        <span class="badge bg-info ms-1">Auto Apply</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">
                                        <?= ucfirst($discount['discount_type']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($discount['discount_code']): ?>
                                        <code class="discount-code"><?= $discount['discount_code'] ?></code>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong>
                                    <?php if ($discount['discount_type'] == 'percentage'): ?>
                                        <?= $discount['discount_value'] ?>%
                                    <?php else: ?>
                                        ₹<?= number_format($discount['discount_value'], 2) ?>
                                    <?php endif; ?>
                                    </strong>
                                </td>
                                <td>
                                    <small>
                                        <?php if ($discount['start_date']): ?>
                                            <?= date('d M Y', strtotime($discount['start_date'])) ?>
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                        &rarr;
                                        <?php if ($discount['end_date']): ?>
                                            <?= date('d M Y', strtotime($discount['end_date'])) ?>
                                        <?php else: ?>
                                            ∞
                                        <?php endif; ?>
                                    </small>
                                </td>
                                <td>
                                    <?= $discount['usage_count_actual'] ?? 0 ?>
                                    <?php if ($discount['usage_limit']): ?>
                                        <span class="usage-limit">/ <?= $discount['usage_limit'] ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($discount['is_active']): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= BASE_URL ?>/admin/discounts/edit/<?= $discount['id'] ?>"
                                           class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="<?= BASE_URL ?>/admin/discounts/toggle-status/<?= $discount['id'] ?>"
                                              method="POST" class="btn-inline-form">
                                            <button type="submit" class="btn btn-sm btn-outline-warning"
                                                    title="Toggle Status">
                                                <i class="fas fa-power-off"></i>
                                            </button>
                                        </form>
                                        <form action="<?= BASE_URL ?>/admin/discounts/delete/<?= $discount['id'] ?>"
                                              method="POST" class="btn-inline-form"
                                              onsubmit="return confirm('Delete this discount?');">
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9">
                                <div class="empty-state empty-state-lg">
                                    <i class="fas fa-percent pm-empty-icon"></i>
                                    <p>No discounts found. Create your first discount!</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>
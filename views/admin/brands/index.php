<?php 
ob_start(); 
$pageTitle   = 'Brands';
$breadcrumbs = [['title' => 'Brands', 'url' => '']];
?>

<?php if (!empty($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible fade show mb-3">
    <?= htmlspecialchars($_SESSION['success']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['success']); endif; ?>

<?php if (!empty($_SESSION['error'])): ?>
<div class="alert alert-danger alert-dismissible fade show mb-3">
    <?= htmlspecialchars($_SESSION['error']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['error']); endif; ?>

<div class="pm-header">
    <h2>Brand <span>Management</span></h2>
    <a href="<?= BASE_URL ?>/admin/brands/create" class="btn-pm-primary">
        <i class="fas fa-plus"></i> Add New Brand
    </a>
</div>

<div class="pm-card">
    <div class="table-responsive">
        <table id="brandsTable" class="pm-table table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Brand Name</th>
                    <th>Status</th>
                    <th>Added By</th>
                    <th>Created</th>
                    <th>Updated</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($brands as $brand): ?>
                <tr>
                    <td class="pm-id">#<?= $brand['id'] ?></td>
                    <td>
                        <?php $img = $brand['brand_logo'] ?? $brand['image'] ?? ''; ?>
                        <?php if ($img && $img !== 'default.jpg'): ?>
                            <img src="<?= BASE_URL ?>/public/images/brands/<?= htmlspecialchars($img) ?>"
                                 class="pm-thumb">
                        <?php else: ?>
                            <div class="pm-thumb-placeholder">No img</div>
                        <?php endif; ?>
                    </td>
                    <td class="pm-name"><?= htmlspecialchars($brand['name']) ?></td>
                    <td>
                        <?php if ($brand['is_active']): ?>
                            <span class="pm-badge pm-badge-active">Active</span>
                        <?php else: ?>
                            <span class="pm-badge pm-badge-inactive">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td class="pm-meta"><?= htmlspecialchars($brand['added_by_name'] ?? 'Unknown') ?></td>
                    <td class="pm-date"><?= date('M d, Y', strtotime($brand['created_at'])) ?></td>
                    <td class="pm-date"><?= date('M d, Y', strtotime($brand['updated_at'])) ?></td>
                    <td>
                        <div class="btn-act-group">
                            <a href="<?= BASE_URL ?>/admin/brands/edit/<?= $brand['id'] ?>"
                               class="btn-act btn-act-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button onclick="deleteBrand(<?= $brand['id'] ?>)"
                                    class="btn-act btn-act-del" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($brands)): ?>
                <tr>
                    <td colspan="8">
                        <div class="pm-empty">
                            <i class="fas fa-tag pm-empty-icon"></i>
                            No brands yet. <a href="<?= BASE_URL ?>/admin/brands/create">Add the first one</a>.
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script>
$(document).ready(function() {
    $('#brandsTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 25
    });
});

function deleteBrand(id) {
    if (confirm('Are you sure you want to delete this brand?')) {
        window.location.href = BASE_URL + '/admin/brands/delete/' + id;
    }
}
</script>
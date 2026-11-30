<?php
ob_start();
$pageTitle   = 'Isira Categories';
$breadcrumbs = [['title' => 'Isira Categories', 'url' => '']];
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
    <h2>Isira <span>Categories</span></h2>
    <a href="<?= BASE_URL ?>/admin/isira/categories/create" class="btn-pm-primary">
        <i class="fas fa-plus"></i> Add Category
    </a>
</div>

<div class="pm-card">
    <div class="table-responsive">
        <table id="isiraCatTable" class="pm-table table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Products</th>
                    <th>Status</th>
                    <th>Sort</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                <tr>
                    <td class="pm-id">#<?= (int)$cat['id'] ?></td>
                    <td>
                        <?php if (!empty($cat['image'])): ?>
                            <img src="<?= BASE_URL ?>/public/images/isira/categories/<?= htmlspecialchars($cat['image']) ?>" class="pm-thumb" alt="">
                        <?php else: ?>
                            <div class="pm-thumb-placeholder">No img</div>
                        <?php endif; ?>
                    </td>
                    <td class="pm-name"><?= htmlspecialchars($cat['name']) ?></td>
                    <td><span class="badge bg-light text-dark"><?= (int)$cat['product_count'] ?></span></td>
                    <td>
                        <?php if ($cat['is_active']): ?>
                            <span class="pm-badge pm-badge-active">Active</span>
                        <?php else: ?>
                            <span class="pm-badge pm-badge-inactive">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td><?= (int)$cat['sort_order'] ?></td>
                    <td>
                        <div class="btn-act-group">
                            <a href="<?= BASE_URL ?>/admin/isira/categories/edit/<?= $cat['id'] ?>" class="btn-act btn-act-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" onclick="if(confirm('Delete this category?')) location.href='<?= BASE_URL ?>/admin/isira/categories/delete/<?= $cat['id'] ?>'" class="btn-act btn-act-del" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($categories)): ?>
                <tr>
                    <td colspan="7">
                        <div class="pm-empty">
                            <i class="fas fa-gem pm-empty-icon"></i>
                            No Isira categories yet.
                            <a href="<?= BASE_URL ?>/admin/isira/categories/create">Add the first one</a>.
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
$(function(){ $('#isiraCatTable').DataTable({ order:[[0,'desc']], pageLength:25 }); });
</script>
<?php
ob_start();
$pageTitle   = 'Isira Products';
$breadcrumbs = [['title' => 'Isira Products', 'url' => '']];
?>

<?php if (!empty($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible fade show mb-3"><?= htmlspecialchars($_SESSION['success']) ?>
<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php unset($_SESSION['success']); endif; ?>
<?php if (!empty($_SESSION['error'])): ?>
<div class="alert alert-danger alert-dismissible fade show mb-3"><?= htmlspecialchars($_SESSION['error']) ?>
<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php unset($_SESSION['error']); endif; ?>

<div class="pm-header">
    <h2>Isira <span>Accessories</span></h2>
    <a href="<?= BASE_URL ?>/admin/isira/products/create" class="btn-pm-primary">
        <i class="fas fa-plus"></i> Add Product
    </a>
</div>

<div class="filter-card mb-3">
    <form method="GET" class="row g-2 align-items-end p-3">
        <div class="col-md-4">
            <label class="form-label small">Filter by category</label>
            <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">All categories</option>
                <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= ($categoryId ?? '') == $c['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>
</div>

<div class="pm-card">
    <div class="table-responsive">
        <table id="isiraProdTable" class="pm-table table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name / SKU</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Altmod links</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td class="pm-id">#<?= (int)$p['id'] ?></td>
                    <td>
                        <?php if (!empty($p['primary_image'])): ?>
                            <img src="<?= BASE_URL ?>/public/images/isira/products/<?= htmlspecialchars($p['primary_image']) ?>" class="pm-thumb" alt="">
                        <?php else: ?>
                            <div class="pm-thumb-placeholder">No img</div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="pm-name"><?= htmlspecialchars($p['name']) ?></div>
                        <small class="text-muted"><?= htmlspecialchars($p['sku']) ?></small>
                    </td>
                    <td><?= htmlspecialchars($p['category_name'] ?? '—') ?></td>
                    <td>
                        <strong>₹<?= number_format($p['selling_price'], 2) ?></strong>
                        <?php if (!empty($p['mrp']) && $p['mrp'] > $p['selling_price']): ?>
                            <br><small class="text-muted text-decoration-line-through">₹<?= number_format($p['mrp'], 2) ?></small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($p['manage_stock']): ?>
                            <?php $low = (int)$p['stock'] <= (int)$p['stock_alert']; ?>
                            <span class="badge <?= $low ? 'bg-danger' : 'bg-success' ?>">
                                <?= (int)$p['stock'] ?>
                            </span>
                            <?php if ($low): ?><br><small class="text-danger">Low stock</small><?php endif; ?>
                        <?php else: ?>
                            <span class="text-muted">Not tracked</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge bg-light text-dark"><?= (int)$p['altmod_count'] ?></span></td>
                    <td>
                        <?php if ($p['is_active']): ?>
                            <span class="pm-badge pm-badge-active">Active</span>
                        <?php else: ?>
                            <span class="pm-badge pm-badge-inactive">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="btn-act-group">
                            <a href="<?= BASE_URL ?>/admin/isira/products/edit/<?= $p['id'] ?>" class="btn-act btn-act-edit"><i class="fas fa-edit"></i></a>
                            <button type="button" onclick="if(confirm('Delete this product?')) location.href='<?= BASE_URL ?>/admin/isira/products/delete/<?= $p['id'] ?>'" class="btn-act btn-act-del"><i class="fas fa-trash"></i></button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($products)): ?>
                <tr><td colspan="9"><div class="pm-empty">No Isira products yet. <a href="<?= BASE_URL ?>/admin/isira/products/create">Add one</a>.</div></td></tr>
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
$(function(){ $('#isiraProdTable').DataTable({ order:[[0,'desc']], pageLength:25 }); });
</script>
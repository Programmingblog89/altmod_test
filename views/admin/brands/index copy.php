<?php 
ob_start(); 
$pageTitle   = 'Brands';
$breadcrumbs = [['title' => 'Brands', 'url' => '']];
?>

<?php if (!empty($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible fade show">
    <?= htmlspecialchars($_SESSION['success']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['success']); endif; ?>

<?php if (!empty($_SESSION['error'])): ?>
<div class="alert alert-danger alert-dismissible fade show">
    <?= htmlspecialchars($_SESSION['error']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['error']); endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Brand Management</h2>
    <a href="<?= BASE_URL ?>/admin/brands/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Brand
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="brandsTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Brand Name</th>
                        <th>Status</th>
                        <th>Added By</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($brands as $brand): ?>
                    <tr>
                        <td><?= $brand['id'] ?></td>
                        <td>
                            <?php $img = $brand['brand_logo'] ?? $brand['image'] ?? ''; ?>
                            <?php if ($img && $img !== 'default.jpg'): ?>
                                <img src="<?= BASE_URL ?>/public/images/brands/<?= htmlspecialchars($img) ?>"
                                     class="img-thumbnail" width="60" height="60"
                                     style="object-fit:cover;">
                            <?php else: ?>
                                <div class="bg-light text-center text-muted"
                                     style="width:60px;height:60px;line-height:60px;font-size:.65rem;">
                                    No img
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= htmlspecialchars($brand['name']) ?></strong></td>
                        <td>
                            <?php if ($brand['is_active']): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <!-- added_by_name = from USERS table (via getAll() JOIN) -->
                            <?= htmlspecialchars($brand['added_by_name'] ?? 'Unknown') ?>
                        </td>
                        <td><?= date('M d, Y', strtotime($brand['created_at'])) ?></td>
                        <td><?= date('M d, Y', strtotime($brand['updated_at'])) ?></td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="<?= BASE_URL ?>/admin/brands/edit/<?= $brand['id'] ?>"
                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="deleteBrand(<?= $brand['id'] ?>)"
                                        class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($brands)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            No brands yet. <a href="<?= BASE_URL ?>/admin/brands/create">Add the first one</a>.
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
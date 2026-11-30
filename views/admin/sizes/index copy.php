<?php 
ob_start(); 
$pageTitle = 'Size Management';
$breadcrumbs = [
    ['title' => 'Sizes', 'url' => '']
];
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Size Management</h2>
    <a href="<?= BASE_URL ?>/admin/sizes/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Size
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="sizesTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Size Name</th>
                        <th>Size Code</th>
                        <th>Sort Order</th>
                        <th>Status</th>
                        <th>Added By</th>
                        <th>Added Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sizes as $size): ?>
                        <tr>
                            <td><?= $size['id'] ?></td>
                            <td><strong><?= htmlspecialchars($size['size_name']) ?></strong></td>
                            <td><span class="badge bg-dark"><?= htmlspecialchars($size['size_code']) ?></span></td>
                            <td><?= $size['sort_order'] ?></td>
                            <td>
                                <?php if ($size['is_active']): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($size['added_by_name'] ?? 'Unknown') ?></td>
                            <td><?= date('M d, Y', strtotime($size['added_date'])) ?></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="<?= BASE_URL ?>/admin/sizes/edit/<?= $size['id'] ?>" 
                                       class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button onclick="deleteSize(<?= $size['id'] ?>)" 
                                            class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#sizesTable').DataTable({
        order: [[3, 'asc']], // Sort by sort_order
        pageLength: 25
    });
});

function deleteSize(id) {
    if (confirm('Are you sure you want to delete this size? This may affect products using this size.')) {
        window.location.href = BASE_URL + '/admin/sizes/delete/' + id;
    }
}
</script>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>
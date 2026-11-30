<?php 
ob_start(); 
$pageTitle = 'Size Charts';
$breadcrumbs = [
    ['title' => 'Size Charts', 'url' => '']
];
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Size Chart Management</h2>
    <a href="<?= BASE_URL ?>/admin/size-charts/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Size Chart
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="chartsTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Chart Image</th>
                        <th>Chart Name</th>
                        <th>Category</th>
                        <th>Subcategory</th>
                        <th>Status</th>
                        <th>Added By</th>
                        <th>Added Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($charts as $chart): ?>
                        <tr>
                            <td><?= $chart['id'] ?></td>
                            <td>
                                <?php if ($chart['chart_image']): ?>
                                    <img src="<?= BASE_URL ?>/public/images/size_charts/<?= htmlspecialchars($chart['chart_image']) ?>" 
                                         class="img-thumbnail" width="60" height="60">
                                <?php else: ?>
                                    <div class="bg-light text-center" style="width:60px;height:60px;line-height:60px;">
                                        <i class="fas fa-ruler-combined"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= htmlspecialchars($chart['chart_name']) ?></strong></td>
                            <td>
                                <?php if ($chart['category_name']): ?>
                                    <span class="badge bg-primary">
                                        <?= htmlspecialchars($chart['category_name']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($chart['sub_category_name']): ?>
                                    <span class="badge bg-info">
                                        <?= htmlspecialchars($chart['sub_category_name']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($chart['is_active']): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($chart['added_by_name'] ?? 'Unknown') ?></td>
                            <td><?= date('M d, Y', strtotime($chart['added_date'])) ?></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="<?= BASE_URL ?>/admin/size-charts/view/<?= $chart['id'] ?>" 
                                       class="btn btn-sm btn-outline-info" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>/admin/size-charts/edit/<?= $chart['id'] ?>" 
                                       class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button onclick="deleteChart(<?= $chart['id'] ?>)" 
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
    $('#chartsTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 25
    });
});

function deleteChart(id) {
    if (confirm('Are you sure you want to delete this size chart? This action cannot be undone.')) {
        window.location.href = BASE_URL + '/admin/size-charts/delete/' + id;
    }
}
</script>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>
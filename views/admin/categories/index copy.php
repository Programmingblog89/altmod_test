<?php
ob_start();
$pageTitle   = 'Categories';
$breadcrumbs = [
    ['title' => 'Categories', 'url' => '']
];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Category Management</h2>
    <a href="<?= BASE_URL ?>/admin/categories/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Category
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="categoriesTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Category Name</th>
                        <th>Products</th>
                        <th>Status</th>
                        <th>Homepage</th>
                        <th>Added By</th>
                        <th>Added Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category):
                        $productCount = (int) ($category['product_count'] ?? 0);
                        $hasProducts  = $productCount > 0;
                    ?>
                    <tr>
                        <td><?= $category['id'] ?></td>

                        <td>
                            <?php if ($category['category_image']): ?>
                                <img src="<?= BASE_URL ?>/public/images/categories/<?= htmlspecialchars($category['category_image']) ?>"
                                     class="img-thumbnail" width="60" height="60"
                                     style="object-fit:cover;">
                            <?php else: ?>
                                <img src="<?= BASE_URL ?>/public/images/ina.jpg"
                                     class="img-thumbnail" width="60" height="60"
                                     style="object-fit:cover;">
                            <?php endif; ?>
                        </td>

                        <td><strong><?= htmlspecialchars($category['category_name']) ?></strong></td>

                        <!-- Product count badge -->
                        <td>
                            <?php if ($hasProducts): ?>
                                <a href="<?= BASE_URL ?>/admin/products?category=<?= $category['id'] ?>"
                                   class="badge bg-primary text-decoration-none"
                                   title="View products in this category">
                                    <?= $productCount ?> product<?= $productCount !== 1 ? 's' : '' ?>
                                </a>
                            <?php else: ?>
                                <span class="badge bg-secondary">0 products</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php if ($category['is_active']): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Inactive</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php if ($category['homepage_category_display'] ?? 0): ?>
                                <span class="badge bg-info text-dark"><i class="fas fa-home me-1"></i>Yes</span>
                            <?php else: ?>
                                <span class="text-muted small">—</span>
                            <?php endif; ?>
                        </td>

                        <td><?= htmlspecialchars($category['added_by_name'] ?? 'Unknown') ?></td>
                        <td><?= date('M d, Y', strtotime($category['added_date'])) ?></td>

                        <td>
                            <div class="btn-group" role="group">
                                <a href="<?= BASE_URL ?>/admin/categories/edit/<?= $category['id'] ?>"
                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <?php if ($hasProducts): ?>
                                    <!-- Disabled — category has products -->
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger disabled"
                                            title="Cannot delete: <?= $productCount ?> product(s) linked"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                <?php else: ?>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Delete category"
                                            onclick="deleteCategory(<?= $category['id'] ?>, '<?= htmlspecialchars(addslashes($category['category_name'])) ?>')">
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
$(document).ready(function () {
    $('#categoriesTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 10,
        columnDefs: [
            { orderable: false, targets: [1, 8] } // image + actions not sortable
        ]
    });

    // Bootstrap tooltips on disabled delete buttons
    $('[data-bs-toggle="tooltip"]').each(function () {
        new bootstrap.Tooltip(this);
    });
});

function deleteCategory(id, name) {
    if (confirm('Delete category "' + name + '"?\n\nThis cannot be undone.')) {
        window.location.href = BASE_URL + '/admin/categories/delete/' + id;
    }
}
</script>
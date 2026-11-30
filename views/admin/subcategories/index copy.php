<?php
ob_start();
$pageTitle   = 'Sub-Categories';
$breadcrumbs = [
    ['title' => 'Sub-Categories', 'url' => ''],
];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Sub-Category Management</h2>
    <a href="<?= BASE_URL ?>/admin/subcategories/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Sub-Category
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="subCategoriesTable" class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Sub-Category Name</th>
                        <th>Parent Category</th>
                        <th>Products</th>
                        <th>Added By</th>
                        <th>Added Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subCategories as $subCategory):
                        $productCount = (int) ($subCategory['product_count'] ?? 0);
                        $hasProducts  = $productCount > 0;
                    ?>
                    <tr>
                        <td><?= $subCategory['id'] ?></td>

                        <!-- Image -->
                        <td>
                            <?php if (!empty($subCategory['sub_category_image'])): ?>
                                <img src="<?= BASE_URL ?>/public/images/subcategories/<?= htmlspecialchars($subCategory['sub_category_image']) ?>"
                                     class="img-thumbnail"
                                     style="width:56px;height:56px;object-fit:cover;"
                                     alt="<?= htmlspecialchars($subCategory['sub_category_name']) ?>">
                            <?php else: ?>
                                <div class="bg-light border rounded d-flex align-items-center justify-content-center"
                                     style="width:56px;height:56px;">
                                    <i class="fas fa-image text-muted"></i>
                                </div>
                            <?php endif; ?>
                        </td>

                        <td><strong><?= htmlspecialchars($subCategory['sub_category_name']) ?></strong></td>

                        <td>
                            <span class="badge bg-info text-dark">
                                <?= htmlspecialchars($subCategory['category_name'] ?? 'N/A') ?>
                            </span>
                        </td>

                        <!-- Product count — linked / disabled delete -->
                        <td>
                            <?php if ($hasProducts): ?>
                                <a href="<?= BASE_URL ?>/admin/products?subcategory=<?= $subCategory['id'] ?>"
                                   class="badge bg-primary text-decoration-none"
                                   title="View products">
                                    <?= $productCount ?> product<?= $productCount !== 1 ? 's' : '' ?>
                                </a>
                            <?php else: ?>
                                <span class="badge bg-secondary">0 products</span>
                            <?php endif; ?>
                        </td>

                        <td><?= htmlspecialchars($subCategory['added_by_name'] ?? 'Unknown') ?></td>
                        <td><?= date('M d, Y', strtotime($subCategory['added_date'])) ?></td>

                        <td>
                            <div class="btn-group" role="group">
                                <a href="<?= BASE_URL ?>/admin/subcategories/edit/<?= $subCategory['id'] ?>"
                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <?php if ($hasProducts): ?>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger disabled"
                                            title="Cannot delete — <?= $productCount ?> product(s) linked"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                <?php else: ?>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Delete"
                                            onclick="deleteSubCategory(<?= $subCategory['id'] ?>, '<?= htmlspecialchars(addslashes($subCategory['sub_category_name'])) ?>')">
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
    $('#subCategoriesTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 25,
        columnDefs: [
            { orderable: false, targets: [1, 7] } // image + actions
        ]
    });

    // Enable Bootstrap tooltips on disabled delete buttons
    $('[data-bs-toggle="tooltip"]').each(function () {
        new bootstrap.Tooltip(this);
    });
});

function deleteSubCategory(id, name) {
    if (confirm('Delete sub-category "' + name + '"?\n\nThis cannot be undone.')) {
        window.location.href = BASE_URL + '/admin/subcategories/delete/' + id;
    }
}
</script>
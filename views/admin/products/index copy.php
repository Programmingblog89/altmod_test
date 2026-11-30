<?php 
ob_start(); 
$pageTitle = 'Products';
$breadcrumbs = [
    ['title' => 'Products', 'url' => '']
];
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Product Management</h2>
    <a href="<?= BASE_URL ?>/admin/products/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Product
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="productsTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Designer</th>
                        <th>Category</th>
                        <th>Brand</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= $product['id'] ?></td>
                            <td>
                                <?php if (isset($product['primary_image']) && $product['primary_image']): ?>
                                    <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($product['primary_image']) ?>" 
                                         class="img-thumbnail" width="60" height="60" style="object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light text-center d-flex align-items-center justify-content-center" 
                                         style="width:60px;height:60px;">
                                        <i class="fas fa-image text-muted"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($product['product_name']) ?></strong>
                                <br><small class="text-muted"><?= htmlspecialchars($product['product_slug']) ?></small>
                            </td>
                            <td>
                                <?php if (!empty($product['designer_name'])): ?>
                                    <strong><?= htmlspecialchars($product['designer_name']) ?></strong>
                                <?php else: ?>
                                    <span class="text-muted">Not assigned</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-primary"><?= htmlspecialchars($product['category_name'] ?? 'N/A') ?></span>
                                <?php if (!empty($product['sub_category_name'])): ?>
                                    <br><span class="badge bg-info mt-1"><?= htmlspecialchars($product['sub_category_name']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($product['brand_name'] ?? '-') ?></td>
                            <td>
                                <strong>₹<?= number_format($product['product_price'], 2) ?></strong>
                            </td>
                            <td>
                                <?php if ($product['stock'] > 10): ?>
                                    <span class="badge bg-success"><?= $product['stock'] ?></span>
                                <?php elseif ($product['stock'] > 0): ?>
                                    <span class="badge bg-warning text-dark"><?= $product['stock'] ?></span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Out of Stock</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($product['is_active']): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Inactive</span>
                                <?php endif; ?>
                                <?php if ($product['is_featured']): ?>
                                    <br><i class="fas fa-star text-warning mt-1" title="Featured"></i>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="<?= BASE_URL ?>/admin/products/edit/<?= $product['id'] ?>" 
                                       class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>/admin/products/customizations/<?= $product['id'] ?>" 
                                       class="btn btn-sm btn-outline-info" title="Customizations">
                                        <i class="fas fa-palette"></i>
                                    </a>
                                    <button onclick="deleteProduct(<?= $product['id'] ?>)" 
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

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script>
$(document).ready(function() {
    $('#productsTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 25,
        columnDefs: [
            { orderable: false, targets: [1, 9] }
        ]
    });
});

function deleteProduct(id) {
    if (confirm('Are you sure you want to delete this product? This action cannot be undone and will delete all related data.')) {
        window.location.href = BASE_URL + '/admin/products/delete/' + id;
    }
}
</script>
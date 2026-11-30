<?php 
ob_start(); 
$pageTitle = 'Product Customizations';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-palette me-2"></i>Product Customizations</h2>
    <a href="<?= BASE_URL ?>/admin/customization/categories" class="btn btn-outline-primary">
        <i class="fas fa-list me-2"></i>Manage Categories
    </a>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-2"></i><?= $_SESSION['success'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Assign Customizations to Products</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th style="width: 80px;">Image</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th style="width: 150px;">Customizations</th>
                        <th style="width: 120px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($product['primary_image'])): ?>
                                        <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($product['primary_image']) ?>" 
                                             class="img-thumbnail" 
                                             style="width: 60px; height: 60px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-light d-flex align-items-center justify-content-center" 
                                             style="width: 60px; height: 60px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($product['product_name']) ?></strong>
                                </td>
                                <td>
                                    <?= htmlspecialchars($product['category_name'] ?? 'N/A') ?>
                                </td>
                                <td>
                                    <?php if ($product['customization_count'] > 0): ?>
                                        <span class="badge bg-success">
                                            <?= $product['customization_count'] ?> assigned
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">None</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= BASE_URL ?>/admin/customization/products/assign/<?= $product['id'] ?>" 
                                       class="btn btn-sm btn-primary">
                                        <i class="fas fa-cog"></i> Manage
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No products found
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
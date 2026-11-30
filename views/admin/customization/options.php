<?php 
ob_start(); 
$pageTitle = 'Customization Options';
$breadcrumbs = [
    ['title' => 'Customization', 'url' => ''],
    ['title' => 'Options', 'url' => '']
];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Customization Options</h2>
    <a href="<?= BASE_URL ?>/admin/customization/options/add" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i> Add Option
    </a>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-2"></i>
        <?= $_SESSION['success'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Category</th>
                        <th>Option Name</th>
                        <th>Price Adjustment</th>
                        <th>Order</th>
                        <th>Default</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($options)): ?>
                        <?php foreach ($options as $option): ?>
                            <tr>
                                <td>
                                    <?php if ($option['option_image']): ?>
                                        <img src="<?= BASE_URL ?>/public/images/customizations/<?= $option['option_image'] ?>" 
                                             class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-light d-flex align-items-center justify-content-center" 
                                             style="width: 50px; height: 50px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?= htmlspecialchars($option['category_name']) ?></span>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($option['option_name']) ?></strong><br>
                                    <small class="text-muted"><code><?= htmlspecialchars($option['option_key']) ?></code></small>
                                </td>
                                <td>
                                    <?php if ($option['price_adjustment'] > 0): ?>
                                        <span class="text-success">+₹<?= number_format($option['price_adjustment'], 2) ?></span>
                                    <?php elseif ($option['price_adjustment'] < 0): ?>
                                        <span class="text-danger">₹<?= number_format($option['price_adjustment'], 2) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">Free</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $option['display_order'] ?></td>
                                <td>
                                    <?php if ($option['is_default']): ?>
                                        <span class="badge bg-primary">Default</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($option['is_active']): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= BASE_URL ?>/admin/customization/options/edit/<?= $option['id'] ?>" 
                                       class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" class="d-inline" 
                                          action="<?= BASE_URL ?>/admin/customization/options/delete/<?= $option['id'] ?>"
                                          onsubmit="return confirm('Are you sure?')">
                                        <input type="hidden" name="csrf_token" value="<?= $this->generateCsrf() ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No options found. Add your first option!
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
<?php 
ob_start(); 
$pageTitle = 'Customization Categories';
$breadcrumbs = [
    ['title' => 'Customization', 'url' => ''],
    ['title' => 'Categories', 'url' => '']
];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Customization Categories</h2>
    <a href="<?= BASE_URL ?>/admin/customization/categories/add" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i> Add Category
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
                        <th>Order</th>
                        <th>Category Name</th>
                        <th>Category Key</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td><?= $category['display_order'] ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($category['category_name']) ?></strong>
                                </td>
                                <td>
                                    <code><?= htmlspecialchars($category['category_key']) ?></code>
                                </td>
                                <td>
                                    <?php if ($category['is_active']): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('M d, Y', strtotime($category['created_at'])) ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>/admin/customization/categories/edit/<?= $category['id'] ?>" 
                                       class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" class="d-inline" 
                                          action="<?= BASE_URL ?>/admin/customization/categories/delete/<?= $category['id'] ?>"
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
                            <td colspan="6" class="text-center text-muted py-4">
                                No categories found. Add your first category!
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
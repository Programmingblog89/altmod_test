<?php
ob_start();
$pageTitle   = 'Garment Categories';
$breadcrumbs = [
    ['title' => 'Garments', 'url' => '/admin/garments/categories'],
    ['title' => 'Categories', 'url' => '']
];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">Garment Categories</h5>
    <a href="<?= BASE_URL ?>/admin/garments/categories/add" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i> Add Category
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($categories)): ?>
            <div class="text-center py-5">
                <i class="fas fa-tshirt fa-3x text-muted mb-3"></i>
                <p class="text-muted">No garment categories found. Add your first category.</p>
                <a href="<?= BASE_URL ?>/admin/garments/categories/add" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i> Add Category
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="80">Logo</th>
                            <th>Name</th>
                            <th width="120">Subcategories</th>
                            <th width="80">Order</th>
                            <th width="80">Status</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($category['logo_image'])): ?>
                                        <img src="<?= BASE_URL ?>/public/images/garments/logos/<?= htmlspecialchars($category['logo_image']) ?>"
                                             alt="<?= htmlspecialchars($category['name']) ?>"
                                             class="rounded"
                                             style="width:45px;height:45px;object-fit:cover;">
                                    <?php else: ?>
                                        <div class="rounded bg-light d-flex align-items-center justify-content-center"
                                             style="width:45px;height:45px;">
                                            <i class="fas fa-tshirt text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold"><?= htmlspecialchars($category['name']) ?></td>
                                <td>
                                    <span class="badge bg-info">
                                        <?= (int)$category['subcategory_count'] ?> subcategories
                                    </span>
                                </td>
                                <td><?= (int)$category['display_order'] ?></td>
                                <td>
                                    <?php if ($category['is_active']): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?= BASE_URL ?>/admin/garments/categories/edit/<?= $category['id'] ?>"
                                           class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST"
                                              action="<?= BASE_URL ?>/admin/garments/categories/delete/<?= $category['id'] ?>"
                                              onsubmit="return confirm('Delete this category and all its subcategories?')">
                                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>
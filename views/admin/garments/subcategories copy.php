<?php
ob_start();
$pageTitle   = 'Garment Subcategories';
$breadcrumbs = [
    ['title' => 'Garments',       'url' => '/admin/garments/categories'],
    ['title' => 'Subcategories',  'url' => '']
];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">Garment Subcategories</h5>
    <a href="<?= BASE_URL ?>/admin/garments/subcategories/add" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i> Add Subcategory
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($subcategories)): ?>
            <div class="text-center py-5">
                <i class="fas fa-layer-group fa-3x text-muted mb-3"></i>
                <p class="text-muted">No subcategories found. Add your first subcategory.</p>
                <a href="<?= BASE_URL ?>/admin/garments/subcategories/add" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i> Add Subcategory
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="100">Banner</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th width="80">Order</th>
                            <th width="80">Status</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($subcategories as $sub): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($sub['banner_image'])): ?>
                                        <img src="<?= BASE_URL ?>/public/images/garments/banners/<?= htmlspecialchars($sub['banner_image']) ?>"
                                             alt="<?= htmlspecialchars($sub['name']) ?>"
                                             class="rounded"
                                             style="width:70px;height:45px;object-fit:cover;">
                                    <?php else: ?>
                                        <div class="rounded bg-light d-flex align-items-center justify-content-center"
                                             style="width:70px;height:45px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold"><?= htmlspecialchars($sub['name']) ?></td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <?= htmlspecialchars($sub['category_name'] ?? '—') ?>
                                    </span>
                                </td>
                                <td><?= (int)$sub['display_order'] ?></td>
                                <td>
                                    <?php if ($sub['is_active']): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?= BASE_URL ?>/admin/garments/subcategories/edit/<?= $sub['id'] ?>"
                                           class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST"
                                              action="<?= BASE_URL ?>/admin/garments/subcategories/delete/<?= $sub['id'] ?>"
                                              onsubmit="return confirm('Are you sure you want to delete this subcategory?')">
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
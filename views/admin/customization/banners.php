<?php
ob_start();
$pageTitle   = 'Customization Banners';
$breadcrumbs = [
    ['title' => 'Customization', 'url' => '/admin/customization/categories'],
    ['title' => 'Banners', 'url' => '']
];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">Customization Banners</h5>
    <a href="<?= BASE_URL ?>/admin/customization/banners/add" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i> Add Banner
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($banners)): ?>
            <div class="text-center py-5">
                <i class="fas fa-image fa-3x text-muted mb-3"></i>
                <p class="text-muted">No banners found. Add your first banner.</p>
                <a href="<?= BASE_URL ?>/admin/customization/banners/add" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i> Add Banner
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="80">Image</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th width="80">Order</th>
                            <th width="80">Status</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($banners as $banner): ?>
                            <tr>
                                <td>
                                    <img src="<?= BASE_URL ?>/public/images/customizations/banners/<?= htmlspecialchars($banner['banner_image']) ?>"
                                         alt="<?= htmlspecialchars($banner['title']) ?>"
                                         class="rounded"
                                         style="width:60px;height:40px;object-fit:cover;">
                                </td>
                                <td class="fw-semibold"><?= htmlspecialchars($banner['title']) ?></td>
                                <td class="text-muted">
                                    <?= htmlspecialchars(mb_strimwidth($banner['description'] ?? '', 0, 80, '...')) ?>
                                </td>
                                <td><?= (int)$banner['display_order'] ?></td>
                                <td>
                                    <?php if ($banner['is_active']): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?= BASE_URL ?>/admin/customization/banners/edit/<?= $banner['id'] ?>"
                                           class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST"
                                              action="<?= BASE_URL ?>/admin/customization/banners/delete/<?= $banner['id'] ?>"
                                              onsubmit="return confirm('Are you sure you want to delete this banner?')">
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
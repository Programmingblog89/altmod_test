<?php 
ob_start(); 
$pageTitle = 'Manage Banners';
$breadcrumbs = [
    ['title' => 'Banners', 'url' => '']
];
?>

<div class="page-header">
    <h4><i class="fas fa-images"></i> Manage Banners</h4>
    <a href="<?= BASE_URL ?>/admin/banners/create" class="btn-add">
        <i class="fas fa-plus"></i> Create New Banner
    </a>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show mb-3">
        <?= $_SESSION['success'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show mb-3">
        <?= $_SESSION['error'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <?php if (empty($banners)): ?>
            <div class="empty-state empty-state-lg">
                <i class="fas fa-images"></i>
                <h5>No Banners Found</h5>
                <p>Create your first banner to get started</p>
                <a href="<?= BASE_URL ?>/admin/banners/create" class="btn-add">
                    <i class="fas fa-plus"></i> Create Banner
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover" id="bannersTable">
                    <thead>
                        <tr>
                            <th width="80">Preview</th>
                            <th>Title</th>
                            <th>Link Type</th>
                            <th>Linked To</th>
                            <th width="100">Order</th>
                            <th width="120">Status</th>
                            <th width="120">Schedule</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($banners as $banner): ?>
                            <?php
                                // FIX 1: Safely resolve linked_item_name - null se bachao
                                $linkedItemName = '';
                                $linkType = $banner['link_type'] ?? 'none';

                                if (!empty($banner['linked_item_name'])) {
                                    $linkedItemName = $banner['linked_item_name'];
                                } else {
                                    switch ($linkType) {
                                        case 'external':
                                        case 'page':
                                            $linkedItemName = $banner['link_url'] ?? '';
                                            break;
                                        case 'none':
                                            $linkedItemName = '';
                                            break;
                                        default:
                                            $linkedItemName = '';
                                    }
                                }

                                // FIX 2: is_active ko strict int check karo
                                $isActive = isset($banner['is_active']) && (int)$banner['is_active'] === 1;
                            ?>
                            <tr>
                                <td>
                                    <img src="<?= BASE_URL ?>/public/images/banners/<?= htmlspecialchars($banner['banner_image'] ?? '') ?>" 
                                         class="banner-thumb"
                                         alt="<?= htmlspecialchars($banner['banner_title'] ?? '') ?>"
                                         style="width:60px;height:40px;object-fit:cover;border-radius:4px;">
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($banner['banner_title'] ?? '') ?></strong>
                                    <?php if (!empty($banner['banner_subtitle'])): ?>
                                        <br><small class="text-muted"><?= htmlspecialchars($banner['banner_subtitle']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        <?= ucfirst(htmlspecialchars($linkType)) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($linkType !== 'none'): ?>
                                        <small><?= htmlspecialchars($linkedItemName) ?></small>
                                    <?php else: ?>
                                        <small class="text-muted">Display Only</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?= (int)($banner['display_order'] ?? 0) ?></span>
                                </td>
                                <td>
                                    <?php if ($isActive): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Inactive</span>
                                    <?php endif; ?>
                                    <br>
                                    <small class="text-muted mt-1 d-inline-flex gap-1">
                                        <?php if (!empty($banner['show_on_desktop']) && (int)$banner['show_on_desktop'] === 1): ?>
                                            <i class="fas fa-desktop" title="Desktop"></i>
                                        <?php endif; ?>
                                        <?php if (!empty($banner['show_on_mobile']) && (int)$banner['show_on_mobile'] === 1): ?>
                                            <i class="fas fa-mobile-alt" title="Mobile"></i>
                                        <?php endif; ?>
                                    </small>
                                </td>
                                <td>
                                    <?php if (!empty($banner['start_date']) || !empty($banner['end_date'])): ?>
                                        <small>
                                            <?php if (!empty($banner['start_date'])): ?>
                                                <i class="fas fa-play text-success"></i> <?= date('d/m/y', strtotime($banner['start_date'])) ?><br>
                                            <?php endif; ?>
                                            <?php if (!empty($banner['end_date'])): ?>
                                                <i class="fas fa-stop text-danger"></i> <?= date('d/m/y', strtotime($banner['end_date'])) ?>
                                            <?php endif; ?>
                                        </small>
                                    <?php else: ?>
                                        <small class="text-muted">Always</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= BASE_URL ?>/admin/banners/edit/<?= (int)$banner['id'] ?>" 
                                           class="btn btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?= BASE_URL ?>/admin/banners/toggle-status/<?= (int)$banner['id'] ?>" 
                                           class="btn btn-outline-warning" title="Toggle Status"
                                           onclick="return confirm('Toggle banner status?')">
                                            <i class="fas fa-power-off"></i>
                                        </a>
                                        <a href="<?= BASE_URL ?>/admin/banners/delete/<?= (int)$banner['id'] ?>" 
                                           class="btn btn-outline-danger" title="Delete"
                                           onclick="return confirm('Are you sure you want to delete this banner? This action cannot be undone.')">
                                            <i class="fas fa-trash"></i>
                                        </a>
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

<script>
$(document).ready(function() {
    <?php if (!empty($banners)): ?>
    $('#bannersTable').DataTable({
        order: [[4, 'asc']],
        pageLength: 25,
        language: {
            search: "Search banners:",
            lengthMenu: "Show _MENU_ banners"
        }
    });
    <?php endif; ?>
});
</script>
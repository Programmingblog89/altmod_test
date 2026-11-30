<?php 
ob_start(); 
$pageTitle = 'Manage Banners';
$breadcrumbs = [
    ['title' => 'Banners', 'url' => '']
];
?>

<div class="row mb-3">
    <div class="col-md-6">
        <h4><i class="fas fa-images"></i> Manage Banners</h4>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= BASE_URL ?>/admin/banners/create" class="btn btn-success">
            <i class="fas fa-plus"></i> Create New Banner
        </a>
    </div>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= $_SESSION['success'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= $_SESSION['error'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <?php if (empty($banners)): ?>
            <div class="text-center py-5">
                <i class="fas fa-images fa-4x text-muted mb-3"></i>
                <h5>No Banners Found</h5>
                <p class="text-muted">Create your first banner to get started</p>
                <a href="<?= BASE_URL ?>/admin/banners/create" class="btn btn-success">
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
                            <tr>
                                <td>
                                    <img src="<?= BASE_URL ?>/public/images/banners/<?= htmlspecialchars($banner['banner_image']) ?>" 
                                         class="img-thumbnail" 
                                         style="max-width: 80px; max-height: 50px; object-fit: cover;"
                                         alt="<?= htmlspecialchars($banner['banner_title']) ?>">
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($banner['banner_title']) ?></strong>
                                    <?php if (!empty($banner['banner_subtitle'])): ?>
                                        <br><small class="text-muted"><?= htmlspecialchars($banner['banner_subtitle']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        <?= ucfirst($banner['link_type']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($banner['link_type'] !== 'none'): ?>
                                        <small><?= htmlspecialchars($banner['linked_item_name']) ?></small>
                                    <?php else: ?>
                                        <small class="text-muted">Display Only</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?= $banner['display_order'] ?></span>
                                </td>
                                <td>
                                    <?php if ($banner['is_active']): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Inactive</span>
                                    <?php endif; ?>
                                    <br>
                                    <small class="text-muted">
                                        <?php if ($banner['show_on_desktop']): ?>
                                            <i class="fas fa-desktop" title="Desktop"></i>
                                        <?php endif; ?>
                                        <?php if ($banner['show_on_mobile']): ?>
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
                                        <a href="<?= BASE_URL ?>/admin/banners/edit/<?= $banner['id'] ?>" 
                                           class="btn btn-outline-primary" 
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?= BASE_URL ?>/admin/banners/toggle-status/<?= $banner['id'] ?>" 
                                           class="btn btn-outline-warning" 
                                           title="Toggle Status"
                                           onclick="return confirm('Toggle banner status?')">
                                            <i class="fas fa-power-off"></i>
                                        </a>
                                        <a href="<?= BASE_URL ?>/admin/banners/delete/<?= $banner['id'] ?>" 
                                           class="btn btn-outline-danger" 
                                           title="Delete"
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
        order: [[4, 'asc']], // Sort by display order
        pageLength: 25,
        language: {
            search: "Search banners:",
            lengthMenu: "Show _MENU_ banners"
        }
    });
    <?php endif; ?>
});
</script>
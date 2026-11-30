<?php
ob_start();
$pageTitle   = 'Edit Garment Category';
$breadcrumbs = [
    ['title' => 'Garments',      'url' => '/admin/garments/categories'],
    ['title' => 'Categories',    'url' => '/admin/garments/categories'],
    ['title' => 'Edit Category', 'url' => '']
];
?>

<div class="row justify-content-center">
    <div class="col-lg-11">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Garment Category</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                    <div class="mb-3">
                        <label class="form-label">Garment Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required
                               value="<?= htmlspecialchars($category['name']) ?>">
                        <small class="text-muted">This will be displayed to customers</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Logo Image <span class="text-muted">(Optional)</span></label>
                        <?php if (!empty($category['logo_image'])): ?>
                            <div class="mb-2">
                                <p class="text-muted small mb-1">Current logo:</p>
                                <img src="<?= BASE_URL ?>/public/images/garments/logos/<?= htmlspecialchars($category['logo_image']) ?>"
                                     alt="Current Logo"
                                     class="rounded"
                                     style="width:80px;height:80px;object-fit:cover;">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="logo_image" class="form-control"
                               accept="image/jpeg,image/jpg,image/png,image/webp"
                               onchange="previewLogo(this)">
                        <small class="text-muted">Leave empty to keep current logo. JPG, PNG or WEBP — max 2MB</small>
                        <div id="logoPreview" class="mt-2" style="display:none;">
                            <p class="text-muted small mb-1">New logo preview:</p>
                            <img id="previewImg" src="" alt="Preview"
                                 class="rounded" style="width:80px;height:80px;object-fit:cover;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="display_order" class="form-control"
                               value="<?= (int)$category['display_order'] ?>" min="0">
                        <small class="text-muted">Lower numbers appear first</small>
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                   <?= $category['is_active'] ? 'checked' : '' ?>>
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Update Category
                        </button>
                        <a href="<?= BASE_URL ?>/admin/garments/categories" class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewLogo(input) {
    var preview = document.getElementById('logoPreview');
    var img     = document.getElementById('previewImg');
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            img.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
    }
}
</script>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>
<?php
ob_start();
$pageTitle   = 'Add Garment Category';
$breadcrumbs = [
    ['title' => 'Garments',     'url' => '/admin/garments/categories'],
    ['title' => 'Categories',   'url' => '/admin/garments/categories'],
    ['title' => 'Add Category', 'url' => '']
];
?>

<div class="row justify-content-center">
    <div class="col-lg-11">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Add Garment Category</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                    <div class="mb-3">
                        <label class="form-label">Garment Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required
                               placeholder="">
                        <small class="text-muted">This will be displayed to customers</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Logo Image <span class="text-muted">(Optional)</span></label>
                        <input type="file" name="logo_image" class="form-control"
                               accept="image/jpeg,image/jpg,image/png,image/webp"
                               onchange="previewLogo(this)">
                        <small class="text-muted">JPG, PNG or WEBP — max 2MB. Recommended: square image</small>
                        <div id="logoPreview" class="mt-2" style="display:none;">
                            <img id="previewImg" src="" alt="Preview"
                                 class="rounded" style="width:80px;height:80px;object-fit:cover;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="display_order" class="form-control" value="0" min="0">
                        <small class="text-muted">Lower numbers appear first</small>
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Save Category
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
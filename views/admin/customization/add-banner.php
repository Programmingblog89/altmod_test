<?php
ob_start();
$pageTitle   = 'Add Customization Banner';
$breadcrumbs = [
    ['title' => 'Customization', 'url' => '/admin/customization/categories'],
    ['title' => 'Banners',       'url' => '/admin/customization/banners'],
    ['title' => 'Add Banner',    'url' => '']
];
?>

<div class="row justify-content-center">
    <div class="col-lg-11">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Add New Customization Banner</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                    <div class="mb-3">
                        <label class="form-label">Title 1 <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required
                               placeholder="e.g., Customize Your Perfect Look">
                        <small class="text-muted">This will be displayed as the banner heading</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Title 2 <span class="text-danger">*</span></label>
                        <input type="text" name="title_2" class="form-control" required
                               placeholder="e.g., Customize Your Perfect Look">
                        <small class="text-muted">This will be displayed as the banner heading</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="e.g., Choose from hundreds of options to create your unique style"></textarea>
                        <small class="text-muted">Optional short description shown below the title</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Banner Image <span class="text-danger">*</span></label>
                        <input type="file" name="banner_image" class="form-control" required
                               accept="image/jpeg,image/jpg,image/png,image/webp"
                               onchange="previewImage(this)">
                        <small class="text-muted">JPG, PNG or WEBP — max 5MB. Recommended size: 1920×600px</small>
                        <div id="imagePreview" class="mt-2" style="display:none;">
                            <img id="previewImg" src="" alt="Preview"
                                 class="rounded" style="max-width:100%;max-height:200px;object-fit:cover;">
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
                            <i class="fas fa-save me-2"></i> Save Banner
                        </button>
                        <a href="<?= BASE_URL ?>/admin/customization/banners" class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    var preview = document.getElementById('imagePreview');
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
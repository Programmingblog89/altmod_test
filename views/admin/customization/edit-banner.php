<?php
ob_start();
$pageTitle   = 'Edit Customization Banner';
$breadcrumbs = [
    ['title' => 'Customization', 'url' => '/admin/customization/categories'],
    ['title' => 'Banners',       'url' => '/admin/customization/banners'],
    ['title' => 'Edit Banner',   'url' => '']
];
?>

<div class="row justify-content-center">
    <div class="col-lg-11">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Customization Banner</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required
                               value="<?= htmlspecialchars($banner['title']) ?>">
                        <small class="text-muted">This will be displayed as the banner heading</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Title 2<span class="text-danger">*</span></label>
                        <input type="text" name="title_2" class="form-control" required
                               value="<?= htmlspecialchars($banner['title_2']) ?>">
                        <small class="text-muted">This will be displayed as the banner heading</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($banner['description'] ?? '') ?></textarea>
                        <small class="text-muted">Optional short description shown below the title</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Banner Image</label>
                        <!-- Current image -->
                        <?php if (!empty($banner['banner_image'])): ?>
                            <div class="mb-2">
                                <p class="text-muted small mb-1">Current image:</p>
                                <img src="<?= BASE_URL ?>/public/images/customizations/banners/<?= htmlspecialchars($banner['banner_image']) ?>"
                                     alt="Current Banner"
                                     class="rounded"
                                     style="max-width:100%;max-height:200px;object-fit:cover;">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="banner_image" class="form-control"
                               accept="image/jpeg,image/jpg,image/png,image/webp"
                               onchange="previewImage(this)">
                        <small class="text-muted">Leave empty to keep current image. JPG, PNG or WEBP — max 5MB</small>
                        <div id="imagePreview" class="mt-2" style="display:none;">
                            <p class="text-muted small mb-1">New image preview:</p>
                            <img id="previewImg" src="" alt="Preview"
                                 class="rounded" style="max-width:100%;max-height:200px;object-fit:cover;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="display_order" class="form-control"
                               value="<?= (int)$banner['display_order'] ?>" min="0">
                        <small class="text-muted">Lower numbers appear first</small>
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                   <?= $banner['is_active'] ? 'checked' : '' ?>>
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Update Banner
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
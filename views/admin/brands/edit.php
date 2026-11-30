<?php 
ob_start(); 
$pageTitle = 'Edit Brand';
$breadcrumbs = [
    ['title' => 'Brands', 'url' => '/admin/brands'],
    ['title' => 'Edit Brand', 'url' => '']
];
?>

<div class="cat-wrapper">
    <div class="cat-card">

        <div class="cat-card-header">
            <div class="header-icon"><i class="fas fa-pen"></i></div>
            <h5>Edit Brand</h5>
        </div>

        <form action="<?= BASE_URL ?>/admin/brands/update/<?= $brand['id'] ?>" method="POST" enctype="multipart/form-data">

            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

            <div class="cat-card-body">

                <!-- Brand Name -->
                <div class="mb-4">
                    <label class="cat-form-label">Brand Name <span class="req">*</span></label>
                    <input type="text" name="name" class="cat-input"
                           value="<?= htmlspecialchars($brand['name']) ?>" required>
                </div>

                <!-- Current Image -->
                <?php if ($brand['image']): ?>
                <div class="mb-4">
                    <label class="cat-form-label">Current Image</label>
                    <div class="cat-current-block">
                        <img src="<?= BASE_URL ?>/public/images/brands/<?= htmlspecialchars($brand['image']) ?>"
                             class="cat-current-img" alt="Current brand image">
                        <div>
                            <div class="cat-current-label">Live preview</div>
                            <div class="cat-current-hint">Upload a new image below to replace it.</div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Change Image -->
                <div class="mb-4">
                    <label class="cat-form-label">Change Brand Image</label>
                    <div class="cat-file-wrap" id="fileWrap">
                        <input type="file" name="image" id="brandImageInput" accept="image/*">
                        <span class="cat-file-icon"><i class="fas fa-cloud-upload-alt"></i></span>
                        <div class="cat-file-label">Click or drag &amp; drop to replace image</div>
                        <div class="cat-file-hint">JPG, PNG, GIF &mdash; max 2MB &mdash; leave empty to keep current</div>
                    </div>

                    <div class="cat-preview-wrap" id="imagePreviewWrap">
                        <img id="imagePreview" src="#" class="cat-preview-img" alt="Preview">
                        <div class="cat-preview-info">
                            <div class="cat-preview-name" id="previewName"></div>
                            <div class="cat-preview-size" id="previewSize"></div>
                        </div>
                        <button type="button" class="btn-remove-img" onclick="clearImage()">
                            <i class="fas fa-times"></i> Clear
                        </button>
                    </div>
                </div>

                <div class="cat-divider"></div>

                <!-- Status -->
                <div class="mb-0">
                    <div class="cat-switch-row">
                        <div class="cat-switch-info">
                            <div class="cat-switch-title">Active</div>
                            <div class="cat-switch-desc">Brand will be visible and available for product assignment</div>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                   <?= $brand['is_active'] ? 'checked' : '' ?>>
                        </div>
                    </div>
                </div>

            </div>

            <div class="cat-footer">
                <a href="<?= BASE_URL ?>/admin/brands" class="btn-cancel">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Update Brand
                </button>
            </div>

        </form>
    </div>
</div>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script>
document.getElementById('brandImageInput').addEventListener('change', function () {
    if (this.files && this.files[0]) {
        const file   = this.files[0];
        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('imagePreview').src        = e.target.result;
            document.getElementById('previewName').textContent = file.name;
            document.getElementById('previewSize').textContent = (file.size / 1024).toFixed(1) + ' KB';
            document.getElementById('imagePreviewWrap').classList.add('show');
            document.getElementById('fileWrap').style.borderColor = 'var(--red)';
        };
        reader.readAsDataURL(file);
    }
});

function clearImage() {
    document.getElementById('brandImageInput').value          = '';
    document.getElementById('imagePreview').src               = '#';
    document.getElementById('previewName').textContent        = '';
    document.getElementById('previewSize').textContent        = '';
    document.getElementById('imagePreviewWrap').classList.remove('show');
    document.getElementById('fileWrap').style.borderColor     = 'var(--gray-200)';
}
</script>
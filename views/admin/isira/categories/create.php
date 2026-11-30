<?php
ob_start();
$pageTitle = 'Add Isira Category';
$breadcrumbs = [
    ['title' => 'Isira Categories', 'url' => '/admin/isira/categories'],
    ['title' => 'Add Category', 'url' => '']
];
?>

<div class="cat-wrapper">
    <div class="cat-card">
        <div class="cat-card-header">
            <div class="header-icon"><i class="fas fa-gem"></i></div>
            <h5>Add Isira Category</h5>
        </div>
        <form action="<?= BASE_URL ?>/admin/isira/categories/store" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
            <div class="cat-card-body">
                <div class="mb-4">
                    <label class="cat-form-label">Category Name <span class="req">*</span></label>
                    <input type="text" name="name" class="cat-input" placeholder="e.g. Earrings, Necklaces" required>
                </div>
                <div class="mb-4">
                    <label class="cat-form-label">Description</label>
                    <textarea name="description" class="cat-input" rows="3" placeholder="Optional description"></textarea>
                </div>
                <div class="mb-4">
                    <label class="cat-form-label">Category Image</label>
                    <div class="cat-file-wrap" id="fileWrap">
                        <input type="file" name="image" id="catImageInput" accept="image/*">
                        <span class="cat-file-icon"><i class="fas fa-cloud-upload-alt"></i></span>
                        <div class="cat-file-label">Click or drag &amp; drop to upload</div>
                        <div class="cat-file-hint">JPG, PNG, GIF, WEBP — max 2MB</div>
                    </div>
                    <div class="cat-preview-wrap" id="imagePreviewWrap">
                        <img id="imagePreview" src="#" class="cat-preview-img" alt="Preview">
                        <div class="cat-preview-info">
                            <div class="cat-preview-name" id="previewName"></div>
                            <div class="cat-preview-size" id="previewSize"></div>
                        </div>
                        <button type="button" class="btn-remove-img" onclick="clearImage()">
                            <i class="fas fa-times"></i> Remove
                        </button>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="cat-form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="cat-input" value="0" min="0">
                </div>
                <div class="cat-divider"></div>
                <div class="cat-switch-row">
                    <div class="cat-switch-info">
                        <div class="cat-switch-title">Active</div>
                        <div class="cat-switch-desc">Category visible for product assignment</div>
                    </div>
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                    </div>
                </div>
            </div>
            <div class="cat-footer">
                <a href="<?= BASE_URL ?>/admin/isira/categories" class="btn-cancel"><i class="fas fa-arrow-left"></i> Cancel</a>
                <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Create Category</button>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>
<script>
document.getElementById('catImageInput').addEventListener('change', function () {
    if (this.files && this.files[0]) {
        const file = this.files[0];
        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('previewName').textContent = file.name;
            document.getElementById('previewSize').textContent = (file.size / 1024).toFixed(1) + ' KB';
            document.getElementById('imagePreviewWrap').classList.add('show');
            document.getElementById('fileWrap').style.borderColor = 'var(--red)';
        };
        reader.readAsDataURL(file);
    }
});
function clearImage() {
    document.getElementById('catImageInput').value = '';
    document.getElementById('imagePreview').src = '#';
    document.getElementById('imagePreviewWrap').classList.remove('show');
    document.getElementById('fileWrap').style.borderColor = 'var(--gray-200)';
}
</script>
<?php 
ob_start(); 
$pageTitle = 'Add New Category';
$breadcrumbs = [
    ['title' => 'Categories', 'url' => '/admin/categories'],
    ['title' => 'Add New Category', 'url' => '']
];
?>

<div class="cat-wrapper">
    <div class="cat-card">

        <div class="cat-card-header">
            <div class="header-icon"><i class="fas fa-tag"></i></div>
            <h5>Add New Category</h5>
        </div>

        <form action="<?= BASE_URL ?>/admin/categories/store" method="POST" enctype="multipart/form-data">

            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

            <div class="cat-card-body">

                <!-- Category Name -->
                <div class="mb-4">
                    <label class="cat-form-label">Category Name <span class="req">*</span></label>
                    <input type="text" name="category_name" class="cat-input"
                           placeholder="e.g. Sarees, Kurtis, Lehengas" required>
                </div>

                <!-- Category Image -->
                <div class="mb-4">
                    <label class="cat-form-label">Category Image</label>
                    <div class="cat-file-wrap" id="fileWrap">
                        <input type="file" name="category_image" accept="image/*" id="categoryImageInput">
                        <span class="cat-file-icon"><i class="fas fa-cloud-upload-alt"></i></span>
                        <div class="cat-file-label">Click or drag &amp; drop to upload</div>
                        <div class="cat-file-hint">JPG, PNG, GIF &mdash; max 2MB</div>
                        <div class="cat-file-name" id="fileName"></div>
                    </div>
                </div>

                <!-- Category Banner -->
                <div class="mb-4">
                    <label class="cat-form-label">Category Banner</label>
                    <div class="cat-file-wrap" id="bannerWrap">
                        <input type="file" name="category_banner" accept="image/*" id="categoryBannerInput">
                        <span class="cat-file-icon"><i class="fas fa-cloud-upload-alt"></i></span>
                        <div class="cat-file-label">Click or drag &amp; drop to upload</div>
                        <div class="cat-file-hint">JPG, PNG, GIF &mdash; max 2MB &mdash; recommended wide banner size</div>
                        <div class="cat-file-name" id="bannerName"></div>
                    </div>
                </div>

                <div class="cat-divider"></div>

                <!-- Status -->
                <div class="mb-3">
                    <div class="cat-switch-row">
                        <div class="cat-switch-info">
                            <div class="cat-switch-title">Active</div>
                            <div class="cat-switch-desc">Category will be visible on the storefront</div>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                        </div>
                    </div>
                </div>

                <!-- Homepage display -->
                <div class="mb-0">
                    <div class="cat-switch-row">
                        <div class="cat-switch-info">
                            <div class="cat-switch-title">Homepage Category Display</div>
                            <div class="cat-switch-desc">Show this category in the homepage section</div>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="homepage_category_display" value="0">
                        </div>
                    </div>
                </div>

            </div>

            <div class="cat-footer">
                <a href="<?= BASE_URL ?>/admin/categories" class="btn-cancel">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Create Category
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
document.getElementById('categoryImageInput').addEventListener('change', function() {
    const nameEl = document.getElementById('fileName');
    if (this.files && this.files[0]) {
        nameEl.textContent = this.files[0].name;
        nameEl.style.display = 'block';
        document.getElementById('fileWrap').style.borderColor = 'var(--red)';
    } else {
        nameEl.style.display = 'none';
        document.getElementById('fileWrap').style.borderColor = 'var(--gray-200)';
    }
});

document.getElementById('categoryBannerInput').addEventListener('change', function() {
    const nameEl = document.getElementById('bannerName');
    if (this.files && this.files[0]) {
        nameEl.textContent = this.files[0].name;
        nameEl.style.display = 'block';
        document.getElementById('bannerWrap').style.borderColor = 'var(--red)';
    } else {
        nameEl.style.display = 'none';
        document.getElementById('bannerWrap').style.borderColor = 'var(--gray-200)';
    }
});
</script>
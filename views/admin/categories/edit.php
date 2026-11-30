<?php 
ob_start(); 
$pageTitle = 'Edit Category';
$breadcrumbs = [
    ['title' => 'Categories', 'url' => '/admin/categories'],
    ['title' => 'Edit Category', 'url' => '']
];
?>

<div class="cat-wrapper">
    <div class="cat-card">

        <div class="cat-card-header">
            <div class="header-icon"><i class="fas fa-pen"></i></div>
            <h5>Edit Category</h5>
        </div>

        <form action="<?= BASE_URL ?>/admin/categories/update/<?= $category['id'] ?>" method="POST" enctype="multipart/form-data">

            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

            <div class="cat-card-body">

                <!-- Category Name -->
                <div class="mb-4">
                    <label class="cat-form-label">Category Name <span class="req">*</span></label>
                    <input type="text" name="category_name" class="cat-input"
                           value="<?= htmlspecialchars($category['category_name']) ?>" required>
                </div>

                <!-- Current Image -->
                <?php if ($category['category_image']): ?>
                    <div class="mb-4">
                        <label class="cat-form-label">Current Image</label>
                        <div class="cat-current-img-wrap">
                            <span class="cat-img-label">Live preview</span>
                            <img src="<?= BASE_URL ?>/public/images/categories/<?= htmlspecialchars($category['category_image']) ?>"
                                 class="cat-current-img">
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Change Image -->
                <div class="mb-4">
                    <label class="cat-form-label">Change Category Image</label>
                    <div class="cat-file-wrap" id="fileWrap">
                        <input type="file" name="category_image" accept="image/*" id="categoryImageInput">
                        <span class="cat-file-icon"><i class="fas fa-cloud-upload-alt"></i></span>
                        <div class="cat-file-label">Click or drag &amp; drop to replace image</div>
                        <div class="cat-file-hint">JPG, PNG, GIF &mdash; max 2MB &mdash; leave empty to keep current</div>
                        <div class="cat-file-name" id="fileName"></div>
                    </div>
                </div>

                <!-- Current Banner -->
                <?php if (!empty($category['category_banner'])): ?>
                    <div class="mb-4">
                        <label class="cat-form-label">Current Banner</label>
                        <div class="cat-current-img-wrap">
                            <span class="cat-img-label">Live preview</span>
                            <img src="<?= BASE_URL ?>/public/images/categories/<?= htmlspecialchars($category['category_banner']) ?>"
                                 class="cat-current-img">
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Change Banner -->
                <div class="mb-4">
                    <label class="cat-form-label">Change Category Banner</label>
                    <div class="cat-file-wrap" id="bannerWrap">
                        <input type="file" name="category_banner" accept="image/*" id="categoryBannerInput">
                        <span class="cat-file-icon"><i class="fas fa-cloud-upload-alt"></i></span>
                        <div class="cat-file-label">Click or drag &amp; drop to replace banner</div>
                        <div class="cat-file-hint">JPG, PNG, GIF &mdash; max 2MB &mdash; leave empty to keep current</div>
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
                            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                   <?= $category['is_active'] === 'active' ? 'checked' : '' ?>>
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
                            <input class="form-check-input" type="checkbox" name="homepage_category_display" value="1"
                                   <?= $category['homepage_category_display'] ? 'checked' : '' ?>>
                        </div>
                    </div>
                </div>

            </div>

            <div class="cat-footer">
                <a href="<?= BASE_URL ?>/admin/categories" class="btn-cancel">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Update Category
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
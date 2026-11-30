<?php 
ob_start(); 
$pageTitle = 'Edit Category';
$breadcrumbs = [
    ['title' => 'Categories', 'url' => '/admin/categories'],
    ['title' => 'Edit Category', 'url' => '']
];
?>

<div class="row">
    <div class="col-lg-10 m-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Category</h5>
            </div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/admin/categories/update/<?= $category['id'] ?>" method="POST" enctype="multipart/form-data">
                    
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <!-- Category Name -->
                    <div class="mb-3">
                        <label class="form-label">Category Name <span class="text-danger">*</span></label>
                        <input type="text" name="category_name" class="form-control" 
                               value="<?= htmlspecialchars($category['category_name']) ?>" required>
                    </div>
                    
                    <!-- Current Image -->
                    <?php if ($category['category_image']): ?>
                        <div class="mb-3">
                            <label class="form-label">Current Image</label>
                            <div>
                                <img src="<?= BASE_URL ?>/public/images/categories/<?= htmlspecialchars($category['category_image']) ?>" 
                                     class="img-thumbnail" width="200">
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Category Image -->
                    <div class="mb-3">
                        <label class="form-label">Change Category Image</label>
                        <input type="file" name="category_image" class="form-control" accept="image/*">
                        <small class="text-muted">Leave empty to keep current image. Supported: JPG, PNG, GIF. Max: 2MB</small>
                    </div>
                    
                    <!-- Status -->
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" 
                                   <?= $category['is_active'] ? 'checked' : '' ?>>
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="homepage_category_display" value="1" 
                                   <?= $category['homepage_category_display'] ? 'checked' : '' ?>>
                            <label class="form-check-label">Homepage Category display</label>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="d-flex justify-content-between">
                        <a href="<?= BASE_URL ?>/admin/categories" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Category
                        </button>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>
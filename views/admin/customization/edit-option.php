<?php 
ob_start(); 
$pageTitle = 'Edit Customization Option';
$breadcrumbs = [
    ['title' => 'Customization', 'url' => '/admin/customization/options'],
    ['title' => 'Edit Option', 'url' => '']
];
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Customization Option</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Category <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $category['id'] ?>" 
                                        <?= $option['category_id'] == $category['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($category['category_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Option Name <span class="text-danger">*</span></label>
                        <input type="text" name="option_name" class="form-control" required
                               value="<?= htmlspecialchars($option['option_name']) ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Option Image</label>
                        <?php if ($option['option_image']): ?>
                            <div class="mb-2">
                                <img src="<?= BASE_URL ?>/public/images/customizations/<?= $option['option_image'] ?>" 
                                     class="img-thumbnail" style="max-width: 200px;">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="option_image" class="form-control" accept="image/*">
                        <small class="text-muted">Upload new image to replace existing (max 2MB)</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Price Adjustment (₹)</label>
                        <input type="number" name="price_adjustment" class="form-control" 
                               value="<?= $option['price_adjustment'] ?>" step="0.01" min="0">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="display_order" class="form-control" 
                               value="<?= $option['display_order'] ?>" min="0">
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_default" value="1"
                                   <?= $option['is_default'] ? 'checked' : '' ?>>
                            <label class="form-check-label">Set as Default Option</label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                   <?= $option['is_active'] ? 'checked' : '' ?>>
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Update Option
                        </button>
                        <a href="<?= BASE_URL ?>/admin/customization/options" class="btn btn-secondary">
                            Cancel
                        </a>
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
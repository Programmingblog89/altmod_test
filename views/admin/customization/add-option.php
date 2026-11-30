<?php 
ob_start(); 
$pageTitle = 'Add Customization Option';
$breadcrumbs = [
    ['title' => 'Customization', 'url' => '/admin/customization/options'],
    ['title' => 'Add Option', 'url' => '']
];
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Add New Customization Option</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Category <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $category['id'] ?>">
                                    <?= htmlspecialchars($category['category_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Option Name <span class="text-danger">*</span></label>
                        <input type="text" name="option_name" class="form-control" required
                               placeholder="e.g., High V, V Neck, Short Length">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Option Image</label>
                        <input type="file" name="option_image" class="form-control" accept="image/*">
                        <small class="text-muted">Upload an image showing this customization option (max 2MB)</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Price Adjustment (₹)</label>
                        <input type="number" name="price_adjustment" class="form-control" 
                               value="0" step="0.01" min="0">
                        <small class="text-muted">Additional cost for this option (0 = Free)</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="display_order" class="form-control" value="0" min="0">
                        <small class="text-muted">Lower numbers appear first</small>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_default" value="1">
                            <label class="form-check-label">Set as Default Option</label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Save Option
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
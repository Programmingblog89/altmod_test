<?php 
ob_start(); 
$pageTitle = 'Edit Size';
$breadcrumbs = [
    ['title' => 'Sizes', 'url' => '/admin/sizes'],
    ['title' => 'Edit Size', 'url' => '']
];
?>
<div class="row">
    <div class="col-lg-8 m-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Size</h5>
            </div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/admin/sizes/update/<?= $size['id'] ?>" method="POST">
                    
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <!-- Size Name -->
                    <div class="mb-3">
                        <label class="form-label">Size Name <span class="text-danger">*</span></label>
                        <input type="text" name="size_name" class="form-control" 
                               value="<?= htmlspecialchars($size['size_name']) ?>" required>
                        <small class="text-muted">Full name of the size</small>
                    </div>
                    
                    <!-- Size Code -->
                    <div class="mb-3">
                        <label class="form-label">Size Code <span class="text-danger">*</span></label>
                        <input type="text" name="size_code" class="form-control" 
                               value="<?= htmlspecialchars($size['size_code']) ?>" required 
                               style="text-transform: uppercase;">
                        <small class="text-muted">Short code (e.g., XS, S, M, L, XL, 2XL)</small>
                    </div>
                    
                    <!-- Sort Order -->
                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" 
                               value="<?= $size['sort_order'] ?>" min="0">
                        <small class="text-muted">Lower numbers appear first</small>
                    </div>
                    
                    <!-- Status -->
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" 
                                   <?= $size['is_active'] ? 'checked' : '' ?>>
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="d-flex justify-content-between">
                        <a href="<?= BASE_URL ?>/admin/sizes" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Size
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
<?php 
ob_start(); 
$pageTitle = 'Add New Brand';
$breadcrumbs = [
    ['title' => 'Brands', 'url' => '/admin/brands'],
    ['title' => 'Add New Brand', 'url' => '']
];
?>

<div class="row">
    <div class="col-lg-10 m-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Add New Brand</h5>
            </div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/admin/brands/store" method="POST" enctype="multipart/form-data">
                    
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <!-- Brand Name -->
                    <div class="mb-3">
                        <label class="form-label">Brand Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    
                    <!-- Brand Image -->
                    <div class="mb-3">
                        <label class="form-label">Brand Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">Supported: JPG, PNG, GIF. Max size: 2MB</small>
                    </div>
                    
                    <!-- Status -->
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="d-flex justify-content-between">
                        <a href="<?= BASE_URL ?>/admin/brands" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Brand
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
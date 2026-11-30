<?php 
ob_start(); 
$pageTitle = 'Add Banner';
$breadcrumbs = [
    ['title' => 'Settings', 'url' => '/admin/settings'],
    ['title' => 'Add Banner', 'url' => '']
];
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Add New Banner</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            Banner Image <span class="text-danger">*</span>
                        </label>
                        <input type="file" name="banner_image" class="form-control" accept="image/*" required>
                        <small class="text-muted">Recommended size: 1920x600px | Max 2MB</small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Banner Title</label>
                        <input type="text" name="banner_title" class="form-control" placeholder="e.g., Summer Sale 2024">
                        <small class="text-muted">Optional: Used for alt text and identification</small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Banner URL/Link</label>
                        <input type="url" name="banner_url" class="form-control" placeholder="https://example.com/sale">
                        <small class="text-muted">Where users will be redirected when clicking the banner (optional)</small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Display Order</label>
                        <input type="number" name="display_order" class="form-control" value="0" min="0">
                        <small class="text-muted">Lower numbers appear first (0 = highest priority)</small>
                    </div>
                    
                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="is_active" class="form-check-input" value="1" checked id="is_active">
                            <label class="form-check-label fw-bold" for="is_active">Active</label>
                        </div>
                         <small class="text-muted">Inactive banners will not be displayed on the website</small>

                        <div class="form-check form-switch">
                            <input type="checkbox" name="is_newdrop" class="form-check-input" value="1" checked id="is_newdrop">
                            <label class="form-check-label fw-bold" for="is_newdrop">Is Newdrop</label>
                        </div>

                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Save Banner
                        </button>
                        <a href="<?= BASE_URL ?>/admin/settings#banners" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i> Cancel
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
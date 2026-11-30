<?php 
ob_start(); 
$pageTitle = 'Create Banner';
$breadcrumbs = [
    ['title' => 'Banners', 'url' => '/admin/banners'],
    ['title' => 'Create', 'url' => '']
];
?>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-plus-circle"></i> Create New Banner</h5>
            </div>
            <div class="card-body">
                
                <?php if (isset($_SESSION['errors'])): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($_SESSION['errors'] as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php unset($_SESSION['errors']); ?>
                <?php endif; ?>
                
                <form action="<?= BASE_URL ?>/admin/banners/store" method="POST" enctype="multipart/form-data" id="bannerForm">
                    
                    <!-- Banner Title -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Banner Title <span class="text-danger">*</span></label>
                        <input type="text" name="banner_title" class="form-control" required 
                               value="<?= $_SESSION['old_input']['banner_title'] ?? '' ?>"
                               placeholder="e.g., Summer Sale 2025">
                    </div>
                    
                    <!-- Banner Subtitle -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Banner Subtitle</label>
                        <input type="text" name="banner_subtitle" class="form-control"
                               value="<?= $_SESSION['old_input']['banner_subtitle'] ?? '' ?>"
                               placeholder="e.g., Get up to 50% OFF on all products">
                        <small class="text-muted">Optional secondary text</small>
                    </div>
                    
                    <!-- Desktop Image -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Banner Image (Desktop) <span class="text-danger">*</span></label>
                        <input type="file" name="banner_image" class="form-control" accept="image/*" required id="desktopImage">
                        <small class="text-muted">Recommended: 1920x500px (JPG, PNG, WEBP, Max 5MB)</small>
                        <div id="desktopPreview" class="mt-2"></div>
                    </div>
                    
                    <!-- Mobile Image -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Banner Image (Mobile)</label>
                        <input type="file" name="banner_image_mobile" class="form-control" accept="image/*" id="mobileImage">
                        <small class="text-muted">Recommended: 768x400px (Optional - uses desktop image if not provided)</small>
                        <div id="mobilePreview" class="mt-2"></div>
                    </div>
                    
                    <hr class="my-4">
                    <h6 class="mb-3 text-primary"><i class="fas fa-link"></i> Link Configuration</h6>
                    
                    <!-- Link Type -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Link Type <span class="text-danger">*</span></label>
                        <select name="link_type" id="link_type" class="form-select" required>
                            <option value="none">No Link (Display Only)</option>
                            <option value="discount">Discount/Offer</option>
                            <option value="category">Category</option>
                            <option value="product">Product</option>
                            <option value="page">Custom Page</option>
                            <option value="external">External URL</option>
                        </select>
                        <small class="text-muted">Where should this banner link to?</small>
                    </div>
                    
                    <!-- Link ID (for discount/category/product) -->
                    <div class="mb-3" id="link_id_group" style="display: none;">
                        <label class="form-label fw-bold" id="link_id_label">Select Item</label>
                        <select name="link_id" class="form-select" id="link_id">
                            <option value="">-- Select --</option>
                        </select>
                    </div>
                    
                    <!-- Custom URL -->
                    <div class="mb-3" id="link_url_group" style="display: none;">
                        <label class="form-label fw-bold">URL</label>
                        <input type="text" name="link_url" class="form-control" 
                               placeholder="https://example.com or /about"
                               value="<?= $_SESSION['old_input']['link_url'] ?? '' ?>">
                        <small class="text-muted">Enter full URL for external links or path for internal pages</small>
                    </div>
                    
                    <!-- Button Text -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Button Text</label>
                        <input type="text" name="button_text" class="form-control" placeholder="Shop Now"
                               value="<?= $_SESSION['old_input']['button_text'] ?? '' ?>">
                        <small class="text-muted">Call-to-action button text (leave empty to hide button)</small>
                    </div>
                    
                    <hr class="my-4">
                    <h6 class="mb-3 text-primary"><i class="fas fa-palette"></i> Design Options</h6>
                    
                    <!-- Text Position -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Text Position</label>
                        <select name="text_position" class="form-select">
                            <option value="left">Left</option>
                            <option value="center" selected>Center</option>
                            <option value="right">Right</option>
                            <option value="top">Top</option>
                            <option value="bottom">Bottom</option>
                        </select>
                        <small class="text-muted">Where to display text overlay on banner</small>
                    </div>
                    
                    <!-- Colors -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Text Color</label>
                            <input type="color" name="text_color" class="form-control form-control-color w-100" 
                                   value="#FFFFFF" style="height: 45px;">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Button Color</label>
                            <input type="color" name="button_color" class="form-control form-control-color w-100" 
                                   value="#007bff" style="height: 45px;">
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    <h6 class="mb-3 text-primary"><i class="fas fa-cog"></i> Display Settings</h6>
                    
                    <!-- Display Order -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Display Order</label>
                        <input type="number" name="display_order" class="form-control" value="0" min="0">
                        <small class="text-muted">Lower numbers appear first (0 = first)</small>
                    </div>
                    
                    <!-- Checkboxes -->
                    <div class="mb-3">
                        <div class="form-check form-switch mb-2">
                            <input type="checkbox" name="is_active" class="form-check-input" id="is_active" 
                                   checked style="width: 3em; height: 1.5em;">
                            <label class="form-check-label fw-bold" for="is_active">
                                Active (Banner will be visible on homepage)
                            </label>
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input type="checkbox" name="show_on_desktop" class="form-check-input" id="show_on_desktop" 
                                   checked style="width: 3em; height: 1.5em;">
                            <label class="form-check-label fw-bold" for="show_on_desktop">
                                Show on Desktop
                            </label>
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input type="checkbox" name="show_on_mobile" class="form-check-input" id="show_on_mobile" 
                                   checked style="width: 3em; height: 1.5em;">
                            <label class="form-check-label fw-bold" for="show_on_mobile">
                                Show on Mobile
                            </label>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    <h6 class="mb-3 text-primary"><i class="fas fa-calendar"></i> Schedule (Optional)</h6>
                    
                    <!-- Schedule -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Start Date & Time</label>
                            <input type="datetime-local" name="start_date" class="form-control">
                            <small class="text-muted">When to start showing (leave empty for immediate)</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">End Date & Time</label>
                            <input type="datetime-local" name="end_date" class="form-control">
                            <small class="text-muted">When to stop showing (leave empty for always)</small>
                        </div>
                    </div>
                    
                    <!-- Buttons -->
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-save"></i> Create Banner
                        </button>
                        <a href="<?= BASE_URL ?>/admin/banners" class="btn btn-secondary btn-lg">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Preview Panel -->
    <div class="col-lg-4">
        <div class="card sticky-top" style="top: 100px;">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="fas fa-eye"></i> Preview</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-info" id="previewPlaceholder">
                    <small><i class="fas fa-info-circle"></i> Upload an image to see preview</small>
                </div>
                <div id="bannerPreview" style="display: none;">
                    <img id="previewImage" src="" alt="Preview" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
unset($_SESSION['old_input']);
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script>
(function() {
    'use strict';
    
    if (typeof jQuery === 'undefined') {
        console.error('jQuery is not loaded!');
        return;
    }
    
    jQuery(document).ready(function($) {
        
        // Image preview for desktop
        $('#desktopImage').on('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#desktopPreview').html('<div class="border rounded p-2 bg-light mt-2"><img src="' + e.target.result + '" class="img-fluid rounded" style="max-height: 200px;"></div>');
                    $('#previewPlaceholder').hide();
                    $('#bannerPreview').show();
                    $('#previewImage').attr('src', e.target.result);
                };
                reader.readAsDataURL(file);
            }
        });
        
        // Image preview for mobile
        $('#mobileImage').on('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#mobilePreview').html('<div class="border rounded p-2 bg-light mt-2"><img src="' + e.target.result + '" class="img-fluid rounded" style="max-height: 200px;"></div>');
                };
                reader.readAsDataURL(file);
            }
        });
        
        // Handle link type changes
        $('#link_type').on('change', function() {
            const linkType = $(this).val();
            
            $('#link_id_group, #link_url_group').hide();
            $('#link_id').prop('required', false).html('<option value="">-- Select --</option>');
            
            if (linkType === 'discount') {
                $('#link_id_group').show();
                $('#link_id_label').text('Select Discount');
                $('#link_id').prop('required', true);
                loadDiscounts();
            } else if (linkType === 'category') {
                $('#link_id_group').show();
                $('#link_id_label').text('Select Category');
                $('#link_id').prop('required', true);
                loadCategories();
            } else if (linkType === 'product') {
                $('#link_id_group').show();
                $('#link_id_label').text('Select Product');
                $('#link_id').prop('required', true);
                loadProducts();
            } else if (linkType === 'page' || linkType === 'external') {
                $('#link_url_group').show();
            }
        });
        
        // Load discounts
        function loadDiscounts() {
            const $select = $('#link_id');
            $select.html('<option value="">-- Select Discount --</option>');
            <?php if (isset($discounts) && is_array($discounts)): ?>
                <?php foreach ($discounts as $discount): ?>
                    $select.append('<option value="<?= $discount['id'] ?>"><?= addslashes(htmlspecialchars($discount['discount_name'])) ?> (<?= $discount['discount_type'] ?>)</option>');
                <?php endforeach; ?>
            <?php endif; ?>
        }
        
        // Load categories
        function loadCategories() {
            const $select = $('#link_id');
            $select.html('<option value="">-- Select Category --</option>');
            <?php if (isset($categories) && is_array($categories)): ?>
                <?php foreach ($categories as $category): ?>
                    $select.append('<option value="<?= $category['id'] ?>"><?= addslashes(htmlspecialchars($category['category_name'])) ?></option>');
                <?php endforeach; ?>
            <?php endif; ?>
        }
        
        // Load products
        function loadProducts() {
            const $select = $('#link_id');
            $select.html('<option value="">-- Select Product --</option>');
            <?php if (isset($products) && is_array($products)): ?>
                <?php foreach ($products as $product): ?>
                    $select.append('<option value="<?= $product['id'] ?>"><?= addslashes(htmlspecialchars($product['product_name'])) ?></option>');
                <?php endforeach; ?>
            <?php endif; ?>
        }
        
        // Form validation
        $('#bannerForm').on('submit', function(e) {
            const linkType = $('#link_type').val();
            if (['discount', 'category', 'product'].includes(linkType)) {
                const linkId = $('#link_id').val();
                if (!linkId) {
                    e.preventDefault();
                    alert('Please select a ' + linkType);
                    $('#link_id').focus();
                    return false;
                }
            }
        });
    });
})();
</script>
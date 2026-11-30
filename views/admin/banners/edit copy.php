<?php 
ob_start(); 
$pageTitle = 'Edit Banner';
$breadcrumbs = [
    ['title' => 'Banners', 'url' => '/admin/banners'],
    ['title' => 'Edit', 'url' => '']
];
?>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-edit"></i> Edit Banner: <?= htmlspecialchars($banner['banner_title']) ?></h5>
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
                
                <form action="<?= BASE_URL ?>/admin/banners/update/<?= $banner['id'] ?>" method="POST" enctype="multipart/form-data" id="bannerForm">
                    
                    <!-- Banner Title -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Banner Title <span class="text-danger">*</span></label>
                        <input type="text" name="banner_title" class="form-control" required 
                               value="<?= htmlspecialchars($banner['banner_title']) ?>">
                    </div>
                    
                    <!-- Banner Subtitle -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Banner Subtitle</label>
                        <input type="text" name="banner_subtitle" class="form-control"
                               value="<?= htmlspecialchars($banner['banner_subtitle'] ?? '') ?>">
                        <small class="text-muted">Optional secondary text</small>
                    </div>
                    
                    <!-- Current Desktop Image -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Current Banner Image (Desktop)</label>
                        <div class="mb-2 border rounded p-2 bg-light">
                            <img src="<?= BASE_URL ?>/public/images/banners/<?= htmlspecialchars($banner['banner_image']) ?>" 
                                 class="img-fluid rounded" style="max-height: 200px;">
                        </div>
                        <label class="form-label">Replace Desktop Image</label>
                        <input type="file" name="banner_image" class="form-control" accept="image/*" id="desktopImage">
                        <small class="text-muted">Recommended: 1920x500px | Leave empty to keep current image</small>
                        <div id="desktopPreview" class="mt-2"></div>
                    </div>
                    
                    <!-- Current Mobile Image -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Current Mobile Image</label>
                        <?php if (!empty($banner['banner_image_mobile'])): ?>
                            <div class="mb-2 border rounded p-2 bg-light">
                                <img src="<?= BASE_URL ?>/public/images/banners/<?= htmlspecialchars($banner['banner_image_mobile']) ?>" 
                                     class="img-fluid rounded" style="max-height: 200px;">
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info mb-2">
                                <i class="fas fa-info-circle"></i> No mobile image set (using desktop image)
                            </div>
                        <?php endif; ?>
                        <label class="form-label">Replace Mobile Image</label>
                        <input type="file" name="banner_image_mobile" class="form-control" accept="image/*" id="mobileImage">
                        <small class="text-muted">Recommended: 768x400px | Optional</small>
                        <div id="mobilePreview" class="mt-2"></div>
                    </div>
                    
                    <hr class="my-4">
                    <h6 class="mb-3 text-primary"><i class="fas fa-link"></i> Link Configuration</h6>
                    
                    <!-- Link Type -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Link Type <span class="text-danger">*</span></label>
                        <select name="link_type" id="link_type" class="form-select" required>
                            <option value="none" <?= $banner['link_type'] === 'none' ? 'selected' : '' ?>>No Link (Display Only)</option>
                            <option value="discount" <?= $banner['link_type'] === 'discount' ? 'selected' : '' ?>>Discount/Offer</option>
                            <option value="category" <?= $banner['link_type'] === 'category' ? 'selected' : '' ?>>Category</option>
                            <option value="product" <?= $banner['link_type'] === 'product' ? 'selected' : '' ?>>Product</option>
                            <option value="page" <?= $banner['link_type'] === 'page' ? 'selected' : '' ?>>Custom Page</option>
                            <option value="external" <?= $banner['link_type'] === 'external' ? 'selected' : '' ?>>External URL</option>
                        </select>
                    </div>
                    
                    <!-- Link ID (for discount/category/product) -->
                    <div class="mb-3" id="link_id_group" style="display: <?= in_array($banner['link_type'], ['discount', 'category', 'product']) ? 'block' : 'none' ?>;">
                        <label class="form-label fw-bold" id="link_id_label">Select Item</label>
                        <select name="link_id" class="form-select" id="link_id">
                            <option value="">-- Select --</option>
                            <?php if ($banner['link_type'] === 'discount'): ?>
                                <?php foreach ($discounts as $discount): ?>
                                    <option value="<?= $discount['id'] ?>" <?= $banner['link_id'] == $discount['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($discount['discount_name']) ?> (<?= $discount['discount_type'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            <?php elseif ($banner['link_type'] === 'category'): ?>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category['id'] ?>" <?= $banner['link_id'] == $category['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($category['category_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php elseif ($banner['link_type'] === 'product'): ?>
                                <?php foreach ($products as $product): ?>
                                    <option value="<?= $product['id'] ?>" <?= $banner['link_id'] == $product['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($product['product_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    
                    <!-- Custom URL -->
                    <div class="mb-3" id="link_url_group" style="display: <?= in_array($banner['link_type'], ['page', 'external']) ? 'block' : 'none' ?>;">
                        <label class="form-label fw-bold">URL</label>
                        <input type="text" name="link_url" class="form-control" 
                               value="<?= htmlspecialchars($banner['link_url'] ?? '') ?>" 
                               placeholder="https://example.com or /about">
                        <small class="text-muted">Enter full URL for external links or path for internal pages</small>
                    </div>
                    
                    <!-- Button Text -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Button Text</label>
                        <input type="text" name="button_text" class="form-control" 
                               value="<?= htmlspecialchars($banner['button_text'] ?? '') ?>" 
                               placeholder="Shop Now">
                        <small class="text-muted">Call-to-action button text | Leave empty to hide button</small>
                    </div>
                    
                    <hr class="my-4">
                    <h6 class="mb-3 text-primary"><i class="fas fa-palette"></i> Design Options</h6>
                    
                    <!-- Text Position -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Text Position</label>
                        <select name="text_position" class="form-select">
                            <option value="left" <?= $banner['text_position'] === 'left' ? 'selected' : '' ?>>Left</option>
                            <option value="center" <?= $banner['text_position'] === 'center' ? 'selected' : '' ?>>Center</option>
                            <option value="right" <?= $banner['text_position'] === 'right' ? 'selected' : '' ?>>Right</option>
                            <option value="top" <?= $banner['text_position'] === 'top' ? 'selected' : '' ?>>Top</option>
                            <option value="bottom" <?= $banner['text_position'] === 'bottom' ? 'selected' : '' ?>>Bottom</option>
                        </select>
                    </div>
                    
                    <!-- Colors -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Text Color</label>
                            <input type="color" name="text_color" class="form-control form-control-color w-100" 
                                   value="<?= htmlspecialchars($banner['text_color']) ?>" style="height: 45px;">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Button Color</label>
                            <input type="color" name="button_color" class="form-control form-control-color w-100" 
                                   value="<?= htmlspecialchars($banner['button_color']) ?>" style="height: 45px;">
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    <h6 class="mb-3 text-primary"><i class="fas fa-cog"></i> Display Settings</h6>
                    
                    <!-- Display Order -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Display Order</label>
                        <input type="number" name="display_order" class="form-control" 
                               value="<?= $banner['display_order'] ?>" min="0">
                        <small class="text-muted">Lower numbers appear first (0 = first)</small>
                    </div>
                    
                    <!-- Checkboxes -->
                    <div class="mb-3">
                        <div class="form-check form-switch mb-2">
                            <input type="checkbox" name="is_active" class="form-check-input" id="is_active" 
                                   <?= $banner['is_active'] ? 'checked' : '' ?> style="width: 3em; height: 1.5em;">
                            <label class="form-check-label fw-bold" for="is_active">
                                Active (Banner will be visible on homepage)
                            </label>
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input type="checkbox" name="show_on_desktop" class="form-check-input" id="show_on_desktop" 
                                   <?= $banner['show_on_desktop'] ? 'checked' : '' ?> style="width: 3em; height: 1.5em;">
                            <label class="form-check-label fw-bold" for="show_on_desktop">
                                Show on Desktop
                            </label>
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input type="checkbox" name="show_on_mobile" class="form-check-input" id="show_on_mobile" 
                                   <?= $banner['show_on_mobile'] ? 'checked' : '' ?> style="width: 3em; height: 1.5em;">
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
                            <input type="datetime-local" name="start_date" class="form-control"
                                   value="<?= !empty($banner['start_date']) ? date('Y-m-d\TH:i', strtotime($banner['start_date'])) : '' ?>">
                            <small class="text-muted">When to start showing</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">End Date & Time</label>
                            <input type="datetime-local" name="end_date" class="form-control"
                                   value="<?= !empty($banner['end_date']) ? date('Y-m-d\TH:i', strtotime($banner['end_date'])) : '' ?>">
                            <small class="text-muted">When to stop showing</small>
                        </div>
                    </div>
                    
                    <!-- Buttons -->
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Update Banner
                        </button>
                        <a href="<?= BASE_URL ?>/admin/banners" class="btn btn-secondary btn-lg">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="button" class="btn btn-danger btn-lg ms-auto" onclick="confirmDelete()">
                            <i class="fas fa-trash"></i> Delete Banner
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Preview Panel -->
    <div class="col-lg-4">
        <!-- Preview Card -->
        <div class="card sticky-top" style="top: 100px;">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0"><i class="fas fa-eye"></i> Current Preview</h6>
            </div>
            <div class="card-body p-2">
                <img src="<?= BASE_URL ?>/public/images/banners/<?= htmlspecialchars($banner['banner_image']) ?>" 
                     class="img-fluid rounded" id="currentPreview">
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
                    $('#currentPreview').attr('src', e.target.result);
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
            $('#link_id').prop('required', false);
            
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
            const currentValue = '<?= $banner['link_id'] ?? '' ?>';
            $select.html('<option value="">-- Select Discount --</option>');
            <?php foreach ($discounts as $discount): ?>
                $select.append('<option value="<?= $discount['id'] ?>" ' + (currentValue == '<?= $discount['id'] ?>' ? 'selected' : '') + '><?= addslashes(htmlspecialchars($discount['discount_name'])) ?> (<?= $discount['discount_type'] ?>)</option>');
            <?php endforeach; ?>
        }
        
        // Load categories
        function loadCategories() {
            const $select = $('#link_id');
            const currentValue = '<?= $banner['link_id'] ?? '' ?>';
            $select.html('<option value="">-- Select Category --</option>');
            <?php foreach ($categories as $category): ?>
                $select.append('<option value="<?= $category['id'] ?>" ' + (currentValue == '<?= $category['id'] ?>' ? 'selected' : '') + '><?= addslashes(htmlspecialchars($category['category_name'])) ?></option>');
            <?php endforeach; ?>
        }
        
        // Load products
        function loadProducts() {
            const $select = $('#link_id');
            const currentValue = '<?= $banner['link_id'] ?? '' ?>';
            $select.html('<option value="">-- Select Product --</option>');
            <?php foreach ($products as $product): ?>
                $select.append('<option value="<?= $product['id'] ?>" ' + (currentValue == '<?= $product['id'] ?>' ? 'selected' : '') + '><?= addslashes(htmlspecialchars($product['product_name'])) ?></option>');
            <?php endforeach; ?>
        }
        
        // Form validation
        $('#bannerForm').on('submit', function(e) {
            const linkType = $('#link_type').val();
            if (['discount', 'category', 'product'].includes(linkType)) {
                const linkId = $('#link_id').val();
                if (!linkId) {
                    e.preventDefault();
                    alert('Please select a ' + linkType);
                    return false;
                }
            }
            return true;
        });
    });
})();

function confirmDelete() {
    if (confirm('Are you sure you want to delete this banner?\n\nThis action cannot be undone.')) {
        window.location.href = '<?= BASE_URL ?>/admin/banners/delete/<?= $banner['id'] ?>';
    }
}
</script>
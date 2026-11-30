<?php 
ob_start(); 
$pageTitle = 'Create Banner';
$breadcrumbs = [
    ['title' => 'Banners', 'url' => '/admin/banners'],
    ['title' => 'Create', 'url' => '']
];
?>

<div class="banner-layout">

    <!-- ── Main Form ── -->
    <div>
        <div class="cat-card">
            <div class="cat-card-header">
                <div class="header-icon"><i class="fas fa-plus-circle"></i></div>
                <h5>Create New Banner</h5>
            </div>

            <?php if (isset($_SESSION['errors'])): ?>
                <div style="padding:16px 22px 0;">
                    <div class="pm-alert-danger">
                        <ul>
                            <?php foreach ($_SESSION['errors'] as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <?php unset($_SESSION['errors']); ?>
            <?php endif; ?>

            <form action="<?= BASE_URL ?>/admin/banners/store" method="POST"
                  enctype="multipart/form-data" id="bannerForm">

                <div class="cat-card-body">

                    <!-- Title & Subtitle -->
                    <div class="mb-3">
                        <label class="cat-form-label">Banner Title <span class="req">*</span></label>
                        <input type="text" name="banner_title" class="cat-input" required
                               value="<?= $_SESSION['old_input']['banner_title'] ?? '' ?>"
                               placeholder="e.g. Summer Sale 2025">
                    </div>
                    <div class="mb-0">
                        <label class="cat-form-label">Banner Subtitle <span class="hint">(optional)</span></label>
                        <input type="text" name="banner_subtitle" class="cat-input"
                               value="<?= $_SESSION['old_input']['banner_subtitle'] ?? '' ?>"
                               placeholder="e.g. Get up to 50% OFF on all products">
                    </div>

                    <!-- Images -->
                    <div class="section-sep">
                        <div class="section-sep-line"></div>
                        <div class="section-sep-label"><i class="fas fa-images"></i> Images</div>
                        <div class="section-sep-line"></div>
                    </div>

                    <div class="mb-4">
                        <label class="cat-form-label">Desktop Image <span class="req">*</span> <span class="hint">1920×500px · JPG, PNG, WEBP · max 5MB</span></label>
                        <div class="cat-file-wrap" id="desktopFileWrap">
                            <input type="file" name="banner_image" id="desktopImage" accept="image/*" required>
                            <span class="cat-file-icon"><i class="fas fa-cloud-upload-alt"></i></span>
                            <div class="cat-file-label">Click or drag &amp; drop to upload</div>
                            <div class="cat-file-hint">Required — shown on desktop devices</div>
                        </div>
                        <div class="new-preview-wrap" id="desktopPreviewWrap">
                            <img id="desktopPreviewImg" src="#" class="new-preview-img">
                            <div class="new-preview-info">
                                <div class="new-preview-name" id="desktopPreviewName"></div>
                                <div class="new-preview-size" id="desktopPreviewSize"></div>
                            </div>
                            <button type="button" class="btn-clear-img" onclick="clearFile('desktop')">
                                <i class="fas fa-times"></i> Clear
                            </button>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="cat-form-label">Mobile Image <span class="hint">(optional · 768×400px)</span></label>
                        <div class="cat-file-wrap" id="mobileFileWrap">
                            <input type="file" name="banner_image_mobile" id="mobileImage" accept="image/*">
                            <span class="cat-file-icon"><i class="fas fa-mobile-alt"></i></span>
                            <div class="cat-file-label">Click or drag &amp; drop to upload</div>
                            <div class="cat-file-hint">Optional — falls back to desktop image if not provided</div>
                        </div>
                        <div class="new-preview-wrap" id="mobilePreviewWrap">
                            <img id="mobilePreviewImg" src="#" class="new-preview-img">
                            <div class="new-preview-info">
                                <div class="new-preview-name" id="mobilePreviewName"></div>
                                <div class="new-preview-size" id="mobilePreviewSize"></div>
                            </div>
                            <button type="button" class="btn-clear-img" onclick="clearFile('mobile')">
                                <i class="fas fa-times"></i> Clear
                            </button>
                        </div>
                    </div>

                    <!-- Link Configuration -->
                    <div class="section-sep">
                        <div class="section-sep-line"></div>
                        <div class="section-sep-label"><i class="fas fa-link"></i> Link Configuration</div>
                        <div class="section-sep-line"></div>
                    </div>

                    <div class="mb-3">
                        <label class="cat-form-label">Link Type <span class="req">*</span></label>
                        <div class="cat-select-wrap">
                            <select name="link_type" id="link_type" class="cat-select" required>
                                <option value="none">No Link (Display Only)</option>
                                <option value="discount">Discount / Offer</option>
                                <option value="category">Category</option>
                                <option value="product">Product</option>
                                <option value="page">Custom Page</option>
                                <option value="external">External URL</option>
                            </select>
                        </div>
                        <div class="field-hint">Where should this banner link to?</div>
                    </div>

                    <div class="mb-3" id="link_id_group" style="display:none;">
                        <label class="cat-form-label" id="link_id_label">Select Item</label>
                        <div class="cat-select-wrap">
                            <select name="link_id" class="cat-select" id="link_id">
                                <option value="">-- Select --</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3" id="link_url_group" style="display:none;">
                        <label class="cat-form-label">URL</label>
                        <input type="text" name="link_url" class="cat-input"
                               placeholder="https://example.com or /about"
                               value="<?= $_SESSION['old_input']['link_url'] ?? '' ?>">
                        <div class="field-hint">Full URL for external links, path for internal pages.</div>
                    </div>

                    <div class="mb-0">
                        <label class="cat-form-label">Button Text <span class="hint">(leave empty to hide button)</span></label>
                        <input type="text" name="button_text" class="cat-input"
                               placeholder="Shop Now"
                               value="<?= $_SESSION['old_input']['button_text'] ?? '' ?>">
                    </div>

                    <!-- Design Options -->
                    <div class="section-sep">
                        <div class="section-sep-line"></div>
                        <div class="section-sep-label"><i class="fas fa-palette"></i> Design Options</div>
                        <div class="section-sep-line"></div>
                    </div>

                    <div class="mb-3">
                        <label class="cat-form-label">Text Position</label>
                        <div class="cat-select-wrap">
                            <select name="text_position" class="cat-select">
                                <option value="left">Left</option>
                                <option value="center" selected>Center</option>
                                <option value="right">Right</option>
                                <option value="top">Top</option>
                                <option value="bottom">Bottom</option>
                            </select>
                        </div>
                    </div>

                    <div class="two-col mb-0">
                        <div>
                            <label class="cat-form-label">Text Color</label>
                            <input type="color" name="text_color" class="cat-color-input" value="#FFFFFF">
                        </div>
                        <div>
                            <label class="cat-form-label">Button Color</label>
                            <input type="color" name="button_color" class="cat-color-input" value="#007bff">
                        </div>
                    </div>

                    <!-- Display Settings -->
                    <div class="section-sep">
                        <div class="section-sep-line"></div>
                        <div class="section-sep-label"><i class="fas fa-cog"></i> Display Settings</div>
                        <div class="section-sep-line"></div>
                    </div>

                    <div class="mb-4">
                        <label class="cat-form-label">Display Order <span class="hint">(lower = appears first)</span></label>
                        <input type="number" name="display_order" class="cat-input input-narrow"
                               value="0" min="0">
                    </div>

                    <div class="mb-0">
                        <div class="switch-row">
                            <div class="switch-row-title">Active</div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" checked>
                            </div>
                        </div>
                        <div class="switch-row">
                            <div class="switch-row-title">Show on Desktop</div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="show_on_desktop" id="show_on_desktop" checked>
                            </div>
                        </div>
                        <div class="switch-row">
                            <div class="switch-row-title">Show on Mobile</div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="show_on_mobile" id="show_on_mobile" checked>
                            </div>
                        </div>
                        <div class="switch-row">
                            <div class="switch-row-title">Show on Product Page</div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="show_on_product_page" id="show_on_product_page" >
                            </div>
                        </div>

                        <div class="switch-row">
                            <div class="switch-row-title">Show on Homepage</div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="show_on_homepage" id="show_on_homepage" >
                            </div>
                        </div>

                        <div class="switch-row">
                            <div class="switch-row-title">Show on Newdrop page</div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="show_on_newdroppage" id="show_on_newdroppage" >
                            </div>
                        </div>
                    </div>

                    <!-- Schedule -->
                    <div class="section-sep">
                        <div class="section-sep-line"></div>
                        <div class="section-sep-label">
                            <i class="fas fa-calendar"></i> Schedule
                            <span class="sep-note">(optional)</span>
                        </div>
                        <div class="section-sep-line"></div>
                    </div>

                    <div class="two-col mb-0">
                        <div>
                            <label class="cat-form-label">Start Date &amp; Time</label>
                            <input type="datetime-local" name="start_date" class="cat-input">
                            <div class="field-hint">Leave empty to show immediately</div>
                        </div>
                        <div>
                            <label class="cat-form-label">End Date &amp; Time</label>
                            <input type="datetime-local" name="end_date" class="cat-input">
                            <div class="field-hint">Leave empty to show always</div>
                        </div>
                    </div>

                </div>

                <div class="cat-footer">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Create Banner
                    </button>
                    <a href="<?= BASE_URL ?>/admin/banners" class="btn-cancel">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>

    <!-- ── Preview Panel ── -->
    <div class="preview-sticky">
        <div class="cat-card">
            <div class="cat-card-header hdr-preview">
                <div class="header-icon"><i class="fas fa-eye"></i></div>
                <h5>Image Preview</h5>
            </div>
            <div id="previewPlaceholder" class="preview-placeholder">
                <i class="fas fa-image"></i>
                Upload an image to see preview
            </div>
            <div class="preview-img-wrap" id="bannerPreview">
                <img id="previewImage" src="" alt="Preview">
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
    if (typeof jQuery === 'undefined') { console.error('jQuery not loaded'); return; }

    jQuery(document).ready(function($) {

        function setupFileInput(inputId, wrapId, previewWrapId, previewImgId, previewNameId, previewSizeId, mainPreviewId) {
            $('#' + inputId).on('change', function() {
                const file = this.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#' + previewImgId).attr('src', e.target.result);
                    $('#' + previewNameId).text(file.name);
                    $('#' + previewSizeId).text((file.size / 1024).toFixed(1) + ' KB');
                    $('#' + previewWrapId).addClass('show');
                    $('#' + wrapId).css('border-color', 'var(--red)');
                    if (mainPreviewId) {
                        $('#previewPlaceholder').hide();
                        $('#bannerPreview').show();
                        $('#' + mainPreviewId).attr('src', e.target.result);
                    }
                };
                reader.readAsDataURL(file);
            });
        }

        setupFileInput('desktopImage', 'desktopFileWrap', 'desktopPreviewWrap',
            'desktopPreviewImg', 'desktopPreviewName', 'desktopPreviewSize', 'previewImage');
        setupFileInput('mobileImage', 'mobileFileWrap', 'mobilePreviewWrap',
            'mobilePreviewImg', 'mobilePreviewName', 'mobilePreviewSize', null);

        $('#link_type').on('change', function() {
            const linkType = $(this).val();
            $('#link_id_group, #link_url_group').hide();
            $('#link_id').prop('required', false).html('<option value="">-- Select --</option>');
            if (linkType === 'discount') {
                $('#link_id_group').show();
                $('#link_id_label').text('SELECT DISCOUNT');
                $('#link_id').prop('required', true);
                loadDiscounts();
            } else if (linkType === 'category') {
                $('#link_id_group').show();
                $('#link_id_label').text('SELECT CATEGORY');
                $('#link_id').prop('required', true);
                loadCategories();
            } else if (linkType === 'product') {
                $('#link_id_group').show();
                $('#link_id_label').text('SELECT PRODUCT');
                $('#link_id').prop('required', true);
                loadProducts();
            } else if (linkType === 'page' || linkType === 'external') {
                $('#link_url_group').show();
            }
        });

        function loadDiscounts() {
            const $s = $('#link_id');
            $s.html('<option value="">-- Select Discount --</option>');
            <?php if (isset($discounts) && is_array($discounts)): ?>
                <?php foreach ($discounts as $discount): ?>
                    $s.append('<option value="<?= $discount['id'] ?>"><?= addslashes(htmlspecialchars($discount['discount_name'])) ?> (<?= $discount['discount_type'] ?>)</option>');
                <?php endforeach; ?>
            <?php endif; ?>
        }
        function loadCategories() {
            const $s = $('#link_id');
            $s.html('<option value="">-- Select Category --</option>');
            <?php if (isset($categories) && is_array($categories)): ?>
                <?php foreach ($categories as $category): ?>
                    $s.append('<option value="<?= $category['id'] ?>"><?= addslashes(htmlspecialchars($category['category_name'])) ?></option>');
                <?php endforeach; ?>
            <?php endif; ?>
        }
        function loadProducts() {
            const $s = $('#link_id');
            $s.html('<option value="">-- Select Product --</option>');
            <?php if (isset($products) && is_array($products)): ?>
                <?php foreach ($products as $product): ?>
                    $s.append('<option value="<?= $product['id'] ?>"><?= addslashes(htmlspecialchars($product['product_name'])) ?></option>');
                <?php endforeach; ?>
            <?php endif; ?>
        }

        $('#bannerForm').on('submit', function(e) {
            const linkType = $('#link_type').val();
            if (['discount', 'category', 'product'].includes(linkType)) {
                if (!$('#link_id').val()) {
                    e.preventDefault();
                    alert('Please select a ' + linkType);
                    $('#link_id').focus();
                    return false;
                }
            }
        });
    });
})();

function clearFile(type) {
    const map = {
        desktop: { input: 'desktopImage', wrap: 'desktopFileWrap', previewWrap: 'desktopPreviewWrap', name: 'desktopPreviewName', size: 'desktopPreviewSize', img: 'desktopPreviewImg' },
        mobile:  { input: 'mobileImage',  wrap: 'mobileFileWrap',  previewWrap: 'mobilePreviewWrap',  name: 'mobilePreviewName',  size: 'mobilePreviewSize',  img: 'mobilePreviewImg' }
    };
    const m = map[type];
    document.getElementById(m.input).value          = '';
    document.getElementById(m.img).src              = '#';
    document.getElementById(m.name).textContent     = '';
    document.getElementById(m.size).textContent     = '';
    document.getElementById(m.previewWrap).classList.remove('show');
    document.getElementById(m.wrap).style.borderColor = 'var(--gray-200)';
    if (type === 'desktop') {
        document.getElementById('previewPlaceholder').style.display = '';
        document.getElementById('bannerPreview').style.display      = 'none';
    }
}
</script>
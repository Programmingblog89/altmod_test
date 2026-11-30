<?php 
ob_start(); 
$pageTitle = 'Edit Banner';
$breadcrumbs = [
    ['title' => 'Banners', 'url' => '/admin/banners'],
    ['title' => 'Edit', 'url' => '']
];
?>

<div class="banner-layout">

    <!-- ── Main Form ── -->
    <div>
        <div class="cat-card">
            <div class="cat-card-header">
                <div class="header-icon"><i class="fas fa-pen"></i></div>
                <h5>Edit Banner: <?= htmlspecialchars($banner['banner_title']) ?></h5>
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

            <form action="<?= BASE_URL ?>/admin/banners/update/<?= $banner['id'] ?>"
                  method="POST" enctype="multipart/form-data" id="bannerForm">

                <div class="cat-card-body">

                    <!-- Title & Subtitle -->
                    <div class="mb-3">
                        <label class="cat-form-label">Banner Title <span class="req">*</span></label>
                        <input type="text" name="banner_title" class="cat-input" required
                               value="<?= htmlspecialchars($banner['banner_title']) ?>">
                    </div>
                    <div class="mb-0">
                        <label class="cat-form-label">Banner Subtitle <span class="hint">(optional)</span></label>
                        <input type="text" name="banner_subtitle" class="cat-input"
                               value="<?= htmlspecialchars($banner['banner_subtitle'] ?? '') ?>"
                               placeholder="Optional secondary text">
                    </div>

                    <!-- Images -->
                    <div class="section-sep">
                        <div class="section-sep-line"></div>
                        <div class="section-sep-label"><i class="fas fa-images"></i> Images</div>
                        <div class="section-sep-line"></div>
                    </div>

                    <div class="mb-4">
                        <label class="cat-form-label">Desktop Image <span class="hint">(1920×500px · Leave empty to keep current)</span></label>
                        <?php if (!empty($banner['banner_image'])): ?>
                            <div class="current-img-block">
                                <img src="<?= BASE_URL ?>/public/images/banners/<?= htmlspecialchars($banner['banner_image']) ?>">
                                <div class="current-img-label">Current desktop image</div>
                            </div>
                        <?php endif; ?>
                        <div class="cat-file-wrap" id="desktopFileWrap">
                            <input type="file" name="banner_image" id="desktopImage" accept="image/*">
                            <span class="cat-file-icon"><i class="fas fa-cloud-upload-alt"></i></span>
                            <div class="cat-file-label">Click or drag to replace desktop image</div>
                            <div class="cat-file-hint">Leave empty to keep current</div>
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
                        <?php if (!empty($banner['banner_image_mobile'])): ?>
                            <div class="current-img-block">
                                <img src="<?= BASE_URL ?>/public/images/banners/<?= htmlspecialchars($banner['banner_image_mobile']) ?>">
                                <div class="current-img-label">Current mobile image</div>
                            </div>
                        <?php else: ?>
                            <div class="no-mobile-notice">
                                <i class="fas fa-info-circle me-1"></i> No mobile image set — desktop image will be used.
                            </div>
                        <?php endif; ?>
                        <div class="cat-file-wrap" id="mobileFileWrap">
                            <input type="file" name="banner_image_mobile" id="mobileImage" accept="image/*">
                            <span class="cat-file-icon"><i class="fas fa-mobile-alt"></i></span>
                            <div class="cat-file-label">Click or drag to <?= !empty($banner['banner_image_mobile']) ? 'replace' : 'upload' ?> mobile image</div>
                            <div class="cat-file-hint">Leave empty to keep current</div>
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
                                <option value="none"     <?= $banner['link_type'] === 'none'     ? 'selected' : '' ?>>No Link (Display Only)</option>
                                <option value="discount" <?= $banner['link_type'] === 'discount' ? 'selected' : '' ?>>Discount / Offer</option>
                                <option value="category" <?= $banner['link_type'] === 'category' ? 'selected' : '' ?>>Category</option>
                                <option value="product"  <?= $banner['link_type'] === 'product'  ? 'selected' : '' ?>>Product</option>
                                <option value="page"     <?= $banner['link_type'] === 'page'     ? 'selected' : '' ?>>Custom Page</option>
                                <option value="external" <?= $banner['link_type'] === 'external' ? 'selected' : '' ?>>External URL</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3" id="link_id_group"
                         style="display:<?= in_array($banner['link_type'], ['discount','category','product']) ? 'block' : 'none' ?>;">
                        <label class="cat-form-label" id="link_id_label">Select Item</label>
                        <div class="cat-select-wrap">
                            <select name="link_id" class="cat-select" id="link_id">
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
                    </div>

                    <div class="mb-3" id="link_url_group"
                         style="display:<?= in_array($banner['link_type'], ['page','external']) ? 'block' : 'none' ?>;">
                        <label class="cat-form-label">URL</label>
                        <input type="text" name="link_url" class="cat-input"
                               value="<?= htmlspecialchars($banner['link_url'] ?? '') ?>"
                               placeholder="https://example.com or /about">
                        <div class="field-hint">Full URL for external links, path for internal pages.</div>
                    </div>

                    <div class="mb-0">
                        <label class="cat-form-label">Button Text <span class="hint">(leave empty to hide button)</span></label>
                        <input type="text" name="button_text" class="cat-input"
                               value="<?= htmlspecialchars($banner['button_text'] ?? '') ?>"
                               placeholder="Shop Now">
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
                                <option value="left"   <?= $banner['text_position'] === 'left'   ? 'selected' : '' ?>>Left</option>
                                <option value="center" <?= $banner['text_position'] === 'center' ? 'selected' : '' ?>>Center</option>
                                <option value="right"  <?= $banner['text_position'] === 'right'  ? 'selected' : '' ?>>Right</option>
                                <option value="top"    <?= $banner['text_position'] === 'top'    ? 'selected' : '' ?>>Top</option>
                                <option value="bottom" <?= $banner['text_position'] === 'bottom' ? 'selected' : '' ?>>Bottom</option>
                            </select>
                        </div>
                    </div>

                    <div class="two-col mb-0">
                        <div>
                            <label class="cat-form-label">Text Color</label>
                            <input type="color" name="text_color" class="cat-color-input"
                                   value="<?= htmlspecialchars($banner['text_color']) ?>">
                        </div>
                        <div>
                            <label class="cat-form-label">Button Color</label>
                            <input type="color" name="button_color" class="cat-color-input"
                                   value="<?= htmlspecialchars($banner['button_color']) ?>">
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
                               value="<?= $banner['display_order'] ?>" min="0">
                    </div>

                    <div class="mb-0">
                        <div class="switch-row">
                            <div class="switch-row-info">
                                <div class="switch-row-title">Active</div>
                            </div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                                       <?= $banner['is_active'] ? 'checked' : '' ?>>
                            </div>
                        </div>
                        <div class="switch-row">
                            <div class="switch-row-info">
                                <div class="switch-row-title">Show on Desktop</div>
                            </div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="show_on_desktop" id="show_on_desktop"
                                       <?= $banner['show_on_desktop'] ? 'checked' : '' ?>>
                            </div>
                        </div>
                        <div class="switch-row">
                            <div class="switch-row-info">
                                <div class="switch-row-title">Show on Mobile</div>
                            </div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="show_on_mobile" id="show_on_mobile"
                                       <?= $banner['show_on_mobile'] ? 'checked' : '' ?>>
                            </div>
                        </div>
                        <div class="switch-row">
                            <div class="switch-row-info">
                                <div class="switch-row-title">Show on Product Page</div>
                            </div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="show_on_product_page" id="show_on_product_page"
                                       <?= $banner['show_on_product_page'] ? 'checked' : '' ?>>
                            </div>
                        </div>
                        <div class="switch-row">
                            <div class="switch-row-info">
                                <div class="switch-row-title">Show on Homepage</div>
                            </div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="show_on_homepage" id="show_on_homepage"
                                       <?= $banner['show_on_homepage'] ? 'checked' : '' ?>>
                            </div>
                        </div>
                        <div class="switch-row">
                            <div class="switch-row-info">
                                <div class="switch-row-title">Show on Newdrop page</div>
                            </div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="show_on_newdroppage" id="show_on_newdroppage"
                                       <?= $banner['show_on_newdroppage'] ? 'checked' : '' ?>>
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
                            <input type="datetime-local" name="start_date" class="cat-input"
                                   value="<?= !empty($banner['start_date']) ? date('Y-m-d\TH:i', strtotime($banner['start_date'])) : '' ?>">
                            <div class="field-hint">When to start showing</div>
                        </div>
                        <div>
                            <label class="cat-form-label">End Date &amp; Time</label>
                            <input type="datetime-local" name="end_date" class="cat-input"
                                   value="<?= !empty($banner['end_date']) ? date('Y-m-d\TH:i', strtotime($banner['end_date'])) : '' ?>">
                            <div class="field-hint">When to stop showing</div>
                        </div>
                    </div>

                </div>

                <div class="cat-footer">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Update Banner
                    </button>
                    <a href="<?= BASE_URL ?>/admin/banners" class="btn-cancel">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="button" class="btn-delete" onclick="confirmDelete()">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- ── Preview Panel ── -->
    <div class="preview-sticky">
        <div class="cat-card">
            <div class="cat-card-header hdr-preview hdr-preview-edit">
                <div class="header-icon"><i class="fas fa-eye"></i></div>
                <h5>Current Preview</h5>
            </div>
            <div class="preview-img-wrap preview-visible">
                <img src="<?= BASE_URL ?>/public/images/banners/<?= htmlspecialchars($banner['banner_image']) ?>"
                     id="currentPreview">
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
                    if (mainPreviewId) $('#' + mainPreviewId).attr('src', e.target.result);
                };
                reader.readAsDataURL(file);
            });
        }

        setupFileInput('desktopImage', 'desktopFileWrap', 'desktopPreviewWrap',
            'desktopPreviewImg', 'desktopPreviewName', 'desktopPreviewSize', 'currentPreview');
        setupFileInput('mobileImage', 'mobileFileWrap', 'mobilePreviewWrap',
            'mobilePreviewImg', 'mobilePreviewName', 'mobilePreviewSize', null);

        $('#link_type').on('change', function() {
            const linkType = $(this).val();
            $('#link_id_group, #link_url_group').hide();
            $('#link_id').prop('required', false);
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
            const $s = $('#link_id'), cur = '<?= $banner['link_id'] ?? '' ?>';
            $s.html('<option value="">-- Select Discount --</option>');
            <?php foreach ($discounts as $discount): ?>
                $s.append('<option value="<?= $discount['id'] ?>" ' + (cur == '<?= $discount['id'] ?>' ? 'selected' : '') + '><?= addslashes(htmlspecialchars($discount['discount_name'])) ?> (<?= $discount['discount_type'] ?>)</option>');
            <?php endforeach; ?>
        }
        function loadCategories() {
            const $s = $('#link_id'), cur = '<?= $banner['link_id'] ?? '' ?>';
            $s.html('<option value="">-- Select Category --</option>');
            <?php foreach ($categories as $category): ?>
                $s.append('<option value="<?= $category['id'] ?>" ' + (cur == '<?= $category['id'] ?>' ? 'selected' : '') + '><?= addslashes(htmlspecialchars($category['category_name'])) ?></option>');
            <?php endforeach; ?>
        }
        function loadProducts() {
            const $s = $('#link_id'), cur = '<?= $banner['link_id'] ?? '' ?>';
            $s.html('<option value="">-- Select Product --</option>');
            <?php foreach ($products as $product): ?>
                $s.append('<option value="<?= $product['id'] ?>" ' + (cur == '<?= $product['id'] ?>' ? 'selected' : '') + '><?= addslashes(htmlspecialchars($product['product_name'])) ?></option>');
            <?php endforeach; ?>
        }

        $('#bannerForm').on('submit', function(e) {
            const linkType = $('#link_type').val();
            if (['discount', 'category', 'product'].includes(linkType)) {
                if (!$('#link_id').val()) {
                    e.preventDefault();
                    alert('Please select a ' + linkType);
                    return false;
                }
            }
            return true;
        });
    });
})();

function clearFile(type) {
    const map = {
        desktop: { input: 'desktopImage', wrap: 'desktopFileWrap', previewWrap: 'desktopPreviewWrap', name: 'desktopPreviewName', size: 'desktopPreviewSize', img: 'desktopPreviewImg' },
        mobile:  { input: 'mobileImage',  wrap: 'mobileFileWrap',  previewWrap: 'mobilePreviewWrap',  name: 'mobilePreviewName',  size: 'mobilePreviewSize',  img: 'mobilePreviewImg' }
    };
    const m = map[type];
    document.getElementById(m.input).value = '';
    document.getElementById(m.img).src     = '#';
    document.getElementById(m.name).textContent = '';
    document.getElementById(m.size).textContent = '';
    document.getElementById(m.previewWrap).classList.remove('show');
    document.getElementById(m.wrap).style.borderColor = 'var(--gray-200)';
}

function confirmDelete() {
    if (confirm('Are you sure you want to delete this banner?\n\nThis action cannot be undone.')) {
        window.location.href = '<?= BASE_URL ?>/admin/banners/delete/<?= $banner['id'] ?>';
    }
}
</script>
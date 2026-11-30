<?php 
ob_start(); 
$pageTitle = 'Add New Product';
$breadcrumbs = [
    ['title' => 'Products', 'url' => '/admin/products'],
    ['title' => 'Add New Product', 'url' => '']
];
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@600;700&display=swap');

:root {
    --red: #eb2627;
    --red-dark: #c41f20;
    --black: #000000;
    --white: #ffffff;
    --gray-50: #fafafa;
    --gray-100: #f3f3f3;
    --gray-200: #e8e8e8;
    --gray-400: #a0a0a0;
    --gray-600: #555555;
    --radius: 4px;
}

body, .card, .form-control, .form-select {
    font-family: 'Barlow', sans-serif;
}

.card {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    background: var(--white);
    overflow: hidden;
}

.card-header {
    background: var(--black);
    padding: 16px 24px;
    border-bottom: none;
}

.card-header h5 {
    color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 1.25rem;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.card-header h5::before {
    content: '';
    display: inline-block;
    width: 4px;
    height: 22px;
    background: var(--red);
    border-radius: 2px;
}

.card-body {
    padding: 24px;
    background: var(--white);
}

.card-footer {
    background: var(--gray-50);
    border-top: 1.5px solid var(--gray-200);
    padding: 16px 24px;
}

.section-header {
    background: var(--black);
    padding: 9px 16px;
    margin: 28px -24px 20px -24px;
    border-left: none;
    display: flex;
    align-items: center;
}

.section-header h6 {
    color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 600;
    font-size: 0.85rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.section-header h6 i {
    color: var(--red);
    font-size: 0.9rem;
}

.form-label {
    font-weight: 600;
    font-size: 0.8rem;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--black);
    margin-bottom: 6px;
}

.form-label .text-danger {
    color: var(--red) !important;
}

.form-control,
.form-select {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    font-size: 0.9rem;
    color: var(--black);
    background: var(--white);
    padding: 9px 13px;
    transition: border-color 0.15s;
}

.form-control:focus,
.form-select:focus {
    border-color: var(--red);
    outline: none;
    box-shadow: none;
    background: var(--white);
}

.form-control::placeholder {
    color: var(--gray-400);
    font-weight: 400;
}

.form-control-sm {
    padding: 6px 10px;
    font-size: 0.82rem;
}

.form-check-input {
    border: 1.5px solid var(--gray-400);
    border-radius: 2px;
    cursor: pointer;
}

.form-check-input:checked {
    background-color: var(--red);
    border-color: var(--red);
}

.form-check-input:focus {
    box-shadow: none;
    border-color: var(--red);
}

.form-switch .form-check-input {
    border-radius: 10px;
}

.form-switch .form-check-input:checked {
    background-color: var(--red);
    border-color: var(--red);
}

small.text-muted {
    font-size: 0.76rem;
    color: var(--gray-600) !important;
    margin-top: 4px;
    display: block;
}

.image-preview-container {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 12px;
}

.image-preview {
    position: relative;
    width: 100px;
    height: 100px;
    border: 2px solid var(--gray-200);
    border-radius: var(--radius);
    overflow: hidden;
}

.image-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.designer-info {
    display: none;
    padding: 10px 14px;
    background: #fff5f5;
    border-left: 3px solid var(--red);
    border-radius: var(--radius);
    margin-top: 8px;
}

.designer-info.show {
    display: block;
}

.designer-info small {
    color: var(--black) !important;
    font-size: 0.8rem;
    line-height: 1.8;
}

.designer-info small i {
    color: var(--red);
    width: 14px;
}

.ck-editor__editable {
    min-height: 300px !important;
}

.table {
    border-radius: var(--radius);
    overflow: hidden;
    border: 1.5px solid var(--gray-200);
    font-size: 0.88rem;
}

.table thead th {
    background: var(--black);
    color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    font-size: 0.78rem;
    border: none;
    padding: 10px 12px;
}

.table tbody tr {
    border-bottom: 1px solid var(--gray-200);
    transition: background 0.1s;
}

.table tbody tr:hover {
    background: #fff5f5;
}

.table tbody td {
    vertical-align: middle;
    padding: 8px 12px;
    border-color: var(--gray-200);
}

.table-bordered {
    border: 1.5px solid var(--gray-200);
}

.table-bordered td,
.table-bordered th {
    border: 1px solid var(--gray-200);
}

.alert-info {
    background: #fff5f5;
    border: 1.5px solid var(--red);
    border-radius: var(--radius);
    color: var(--black);
    font-size: 0.88rem;
    padding: 12px 16px;
}

.alert-info a {
    color: var(--red);
    font-weight: 600;
}

.form-check-label {
    font-size: 0.88rem;
    color: var(--black);
    padding-left: 4px;
}

.form-check-label strong {
    font-weight: 700;
    font-size: 0.9rem;
}

.btn-primary {
    background: var(--red);
    border: 1.5px solid var(--red);
    border-radius: var(--radius);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-size: 0.9rem;
    padding: 10px 24px;
    color: var(--white);
    transition: background 0.15s;
}

.btn-primary:hover,
.btn-primary:focus {
    background: var(--red-dark);
    border-color: var(--red-dark);
    color: var(--white);
    box-shadow: none;
}

.btn-secondary {
    background: transparent;
    border: 1.5px solid var(--black);
    border-radius: var(--radius);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-size: 0.9rem;
    padding: 10px 24px;
    color: var(--black);
    transition: background 0.15s, color 0.15s;
}

.btn-secondary:hover,
.btn-secondary:focus {
    background: var(--black);
    color: var(--white);
    box-shadow: none;
}

.badge.bg-primary {
    background: var(--red) !important;
    border-radius: 2px;
    font-family: 'Barlow Condensed', sans-serif;
    letter-spacing: 0.05em;
}

input[type="file"].form-control {
    padding: 8px 12px;
    cursor: pointer;
}

input[type="file"].form-control::-webkit-file-upload-button {
    background: var(--black);
    color: var(--white);
    border: none;
    border-radius: 2px;
    padding: 4px 12px;
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    font-size: 0.78rem;
    cursor: pointer;
    margin-right: 10px;
}

.col-md-4 .form-check {
    padding: 10px 12px 10px 34px;
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    margin-bottom: 6px;
    transition: border-color 0.15s;
}

.col-md-4 .form-check:hover {
    border-color: var(--red);
}

.col-md-4 .form-check label strong {
    font-size: 0.88rem;
    color: var(--black);
}

/* ── Select2 theming to match admin style ── */
.select2-container--default .select2-selection--multiple {
    border: 1.5px solid var(--gray-200) !important;
    border-radius: var(--radius) !important;
    min-height: 42px;
    padding: 3px 4px;
}
.select2-container--default.select2-container--focus .select2-selection--multiple {
    border-color: var(--red) !important;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background: var(--black) !important;
    border: none !important;
    color: var(--white) !important;
    border-radius: 20px !important;
    padding: 4px 10px !important;
    font-size: 0.8rem;
    font-weight: 600;
    display: flex;
    align-items: center;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    color: var(--white) !important;
    background: var(--red) !important;
    border-radius: 50% !important;
    width: 16px;
    height: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-right: 6px !important;
    border: none !important;
    font-size: 12px;
    order: 2;
    margin-left: 6px;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
    background: var(--red-dark) !important;
    color: var(--white) !important;
}
.select2-container--default .select2-results__option--highlighted[aria-selected] {
    background: var(--red) !important;
}
.select2-container--default .select2-selection--multiple .select2-selection__rendered {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
}
.select2-search--inline .select2-search__field {
    font-family: 'Barlow', sans-serif;
    font-size: 0.9rem;
}
</style>

<div class="row">
    <div class="col-lg-12">
        <form action="<?= BASE_URL ?>/admin/products/store" method="POST" enctype="multipart/form-data" id="productForm">
            
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
            
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Add New Product</h5>
                </div>
                <div class="card-body">
                    
                    <!-- BASIC INFORMATION -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-info-circle"></i> Basic Information</h6>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="product_name" class="form-control" 
                                   placeholder="Enter product name" required>
                            <small class="text-muted">URL slug will be generated automatically</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Product ID</label>
                            <input type="text" name="product_code" class="form-control"
                                placeholder="Enter Product Id">
                            <small class="text-muted">Unique product identifier</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Style No.</label>
                            <input type="text" name="style_no" class="form-control"
                                placeholder="Enter Style No.">
                            <small class="text-muted">Style number or collection reference</small>
                        </div>
                        
                        <!-- ══ MULTI CATEGORY (Select2) ══ -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Categories <span class="text-danger">*</span></label>
                            <select name="category_id[]" id="category_id" class="form-select" multiple required>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category['id'] ?>">
                                        <?= htmlspecialchars($category['category_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Select one or more categories that apply to this product</small>
                        </div>

                        <!-- ══ MULTI SUBCATEGORY (Select2) ══ -->
                       <div class="col-md-6 mb-3">
                            <label class="form-label">Subcategories</label>
                            <select name="subcategory_id[]" id="subcategory_id" class="form-select" multiple>
                                
                            </select>
                            <small class="text-muted">Options update automatically based on categories selected above</small>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Brand</label>
                            <select name="brand_id" class="form-select">
                                <option value="">Select Brand</option>
                                <?php foreach ($brands as $brand): ?>
                                    <option value="<?= $brand['id'] ?>">
                                        <?= htmlspecialchars($brand['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Designer <span class="text-danger">*</span></label>
                            <select name="designed_by" id="designed_by" class="form-select" required>
                                <option value="">Select Designer</option>
                                <?php foreach ($designers as $designer): ?>
                                    <option value="<?= $designer['id'] ?>" 
                                            data-qualification="<?= htmlspecialchars($designer['designer_qualification'] ?? '') ?>"
                                            data-city="<?= htmlspecialchars($designer['city'] ?? '') ?>"
                                            data-state="<?= htmlspecialchars($designer['state'] ?? '') ?>">
                                        <?= htmlspecialchars($designer['first_name'] . ' ' . $designer['last_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div id="designerInfo" class="designer-info">
                                <small>
                                    <i class="fas fa-user-graduate"></i> <span id="designerQualification"></span><br>
                                    <i class="fas fa-map-marker-alt"></i> <span id="designerLocation"></span>
                                </small>
                            </div>
                        </div>

                        <!-- ══ ISIRA ACCESSORY PRODUCTS (Select2) ══ -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Suggested Isira Accessories</label>
                            <select name="isira_product_ids[]" id="isira_product_ids" class="form-select" multiple>
                                <?php foreach ($isiraProducts as $isira): ?>
                                    <option value="<?= (int)$isira['id'] ?>">
                                        <?= htmlspecialchars($isira['name']) ?>
                                        <?= $isira['sku'] ? ' (' . htmlspecialchars($isira['sku']) . ')' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                    </div>
                    
                    <!-- PRICING & STOCK -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-rupee-sign"></i> Pricing & Stock</h6>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Regular Price <span class="text-danger">*</span></label>
                            <input type="number" name="product_price" class="form-control" 
                                   step="0.01" min="0" placeholder="0.00" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Total Stock Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="stock" class="form-control" 
                                   min="0" value="0" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Online Payment Discount (₹) <span class="text-danger">*</span></label>
                            <input type="number" name="online_payment_discount" class="form-control" 
                                   min="0" value="0" required>
                        </div>

                    </div>
                    
                    <!-- PRODUCT IMAGES -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-images"></i> Product Images</h6>
                    </div>
                    <input type="hidden" name="primary_image_index" id="primaryImageIndex" value="0">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Upload Product Images</label>
                            <input type="file" name="product_images[]" class="form-control" 
                                   accept="image/*" multiple id="productImages">
                            <small class="text-muted">Select multiple images. First image will be primary. Max 5MB each. Formats: JPG, PNG, GIF, WEBP</small>
                            <div id="imagePreviewContainer" class="image-preview-container"></div>
                        </div>
                    </div>
                    
                    <!-- SIZES -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-ruler-horizontal"></i> Available Sizes</h6>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="60">
                                                <input type="checkbox" id="selectAllSizes" class="form-check-input">
                                            </th>
                                            <th>Size</th>
                                            <th width="150">Stock Quantity</th>
                                            <th width="150">Price Adjustment (₹)</th>
                                            
                                            <th width="100" class="text-center">
                                                 <input type="checkbox" id="selectAllSizes1" class="form-check-input">
                                                Available
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($sizes as $size): ?>
                                            <tr>
                                                <td class="text-center">
                                                    <input type="checkbox" name="sizes[<?= $size['id'] ?>][selected]" 
                                                           value="1" class="form-check-input size-checkbox">
                                                </td>
                                                <td>
                                                    <strong><?= htmlspecialchars($size['size_code']) ?></strong> - 
                                                    <?= htmlspecialchars($size['size_name']) ?>
                                                </td>
                                                <td>
                                                    <input type="number" name="sizes[<?= $size['id'] ?>][stock_quantity]" 
                                                           class="form-control form-control-sm" value="0" min="0">
                                                </td>
                                                <td>
                                                    <input type="number" name="sizes[<?= $size['id'] ?>][price_adjustment]" 
                                                           class="form-control form-control-sm" value="0.00" step="0.01">
                                                </td>
                                                <td class="text-center">
                                                    <input type="checkbox" name="sizes[<?= $size['id'] ?>][is_available]" 
                                                           value="1" class="form-check-input size-checkbox1">
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> Select applicable sizes for this product. 
                                Stock quantity per size is optional. Price adjustment adds extra cost for specific sizes.
                            </small>
                        </div>
                    </div>
                    
                    <!-- SIZE CHARTS -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-ruler-combined"></i> Size Charts</h6>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <?php if (!empty($sizeCharts)): ?>
                                <div class="row">
                                    <?php foreach ($sizeCharts as $chart): ?>
                                        <div class="col-md-4 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" 
                                                       name="size_charts[]" value="<?= $chart['id'] ?>" 
                                                       id="chart_<?= $chart['id'] ?>">
                                                <label class="form-check-label" for="chart_<?= $chart['id'] ?>">
                                                    <strong><?= htmlspecialchars($chart['chart_name']) ?></strong>
                                                    <?php if ($chart['category_name']): ?>
                                                        <br><small class="text-muted">
                                                            <i class="fas fa-tag"></i> <?= htmlspecialchars($chart['category_name']) ?>
                                                        </small>
                                                    <?php endif; ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i> No size charts available. 
                                    <a href="<?= BASE_URL ?>/admin/size-charts/create">Create one</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- DESCRIPTIONS -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-align-left"></i> Descriptions</h6>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Product Description</label>
                            <textarea name="product_description" class="form-control" rows="6" 
                                      placeholder="Enter detailed product description" id="product_description"  ></textarea>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Meta Description (SEO)</label>
                            <textarea name="meta_description" class="form-control" rows="2" 
                                      maxlength="500" placeholder="Enter meta description for search engines"></textarea>
                            <small class="text-muted">Maximum 500 characters. Used for SEO.</small>
                        </div>
                        
                    </div>
                    
                    <!-- ADDITIONAL INFO -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-video"></i> Additional Information</h6>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">YouTube Video URL</label>
                            <input type="url" name="youtube_url" class="form-control" 
                                   placeholder="https://www.youtube.com/watch?v=...">
                            <small class="text-muted">Add a product demo or review video (optional)</small>
                        </div>
                    </div>
                    
                    <!-- STATUS -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-toggle-on"></i> Status</h6>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" 
                                       value="1" id="is_active" checked>
                                <label class="form-check-label" for="is_active">
                                    <strong>Active</strong>
                                    <br><small class="text-muted">Product will be visible on the website</small>
                                </label>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_featured" 
                                       value="1" id="is_featured">
                                <label class="form-check-label" for="is_featured">
                                    <strong>Featured Product</strong>
                                    <br><small class="text-muted">Show in featured products section</small>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                </div>
                
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <a href="<?= BASE_URL ?>/admin/products" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Product
                        </button>
                    </div>
                </div>
            </div>
            
        </form>
    </div>
</div>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>


<script>
const allSubcategories = <?= json_encode(array_map(function($sc) {
    return [
        'id'          => (int) $sc['id'],
        'name'        => $sc['sub_category_name'],
        'category_id' => (int) $sc['category_id'],
    ];
}, $subcategories)) ?>;

$(function() {

    // ── Init Select2 for categories ──────────────────────────────
    $('#category_id').select2({
        placeholder: 'Select one or more categories',
        width: '100%',
        allowClear: true
    });

    // ── Init Select2 for subcategories ───────────────────────────
    $('#subcategory_id').select2({
        placeholder: 'Select one or more subcategories',
        width: '100%',
        allowClear: true
    });

    $('#isira_product_ids').select2({
        placeholder: 'Select Isira accessory products (optional)',
        width: '100%',
        allowClear: true
    });

    // Preselected subcategory IDs (only meaningful on edit.php;
    // create.php will just have an empty array, which is fine)
    let preselectedSubcategoryIds = (<?= json_encode(array_map('intval', $selectedSubcategoryIds ?? [])) ?>).map(String);

    // ── Rebuild subcategory <option> list based on selected categories ──
    function rebuildSubcategoryOptions() {
        const selectedCategoryIds = ($('#category_id').val() || []).map(String);

        // Keep track of what's currently checked by the user (not just DB preselect)
        const currentlySelected = ($('#subcategory_id').val() || []).map(String);

        // Union: anything currently selected OR belonging to a selected category
        const relevant = allSubcategories.filter(function(sc) {
            return selectedCategoryIds.includes(String(sc.category_id));
        });

        const $select = $('#subcategory_id');
        $select.empty();

        relevant.forEach(function(sc) {
            const isSelected = currentlySelected.includes(String(sc.id)) ||
                                preselectedSubcategoryIds.includes(String(sc.id));
            $select.append(
                new Option(sc.name, sc.id, isSelected, isSelected)
            );
        });

        $select.trigger('change'); // repaint Select2 with the new option list
    }

    // Initial build — respects DB-selected subcategories for edit.php
    rebuildSubcategoryOptions();

    // Rebuild every time the category selection changes
    $('#category_id').on('change', function() {
        // Once the user actively changes categories, stop force-including
        // old preselected subcategories that no longer belong to any
        // selected category.
        preselectedSubcategoryIds = [];
        rebuildSubcategoryOptions();
    });

    // ── Validate at least one category selected before submit ────
    $('#productForm').on('submit', function(e) {
        if (!$('#category_id').val() || $('#category_id').val().length === 0) {
            e.preventDefault();
            alert('Please select at least one category.');
            $('#category_id').select2('open');
        }
    });

});

// Initialize CKEditor for Description
let productDescriptionEditor;
ClassicEditor
    .create(document.querySelector('#product_description'), {
        toolbar: {
            items: [
                'undo', 'redo', '|',
                'heading', '|',
                'bold', 'italic', '|',
                'bulletedList', 'numberedList', '|',
                'link', 'insertTable', '|',
                'sourceEditing'
            ]
        },
        heading: {
            options: [
                { model: 'paragraph',  title: 'Paragraph',  class: 'ck-heading_paragraph' },
                { model: 'heading1',   title: 'Heading 1',  view: 'h1', class: 'ck-heading_heading1' },
                { model: 'heading2',   title: 'Heading 2',  view: 'h2', class: 'ck-heading_heading2' },
                { model: 'heading3',   title: 'Heading 3',  view: 'h3', class: 'ck-heading_heading3' },
            ]
        }
    })
    .then(function(editor) {
        productDescriptionEditor = editor;
    })
    .catch(function(error) {
        console.error('CKEditor init error:', error);
    });

// Sync CKEditor content back to textarea before form submit
document.getElementById('productForm').addEventListener('submit', function() {
    if (productDescriptionEditor) {
        document.getElementById('product_description').value = 
            productDescriptionEditor.getData();
    }
});

// Show designer info when selected
document.getElementById('designed_by').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const designerInfo = document.getElementById('designerInfo');
    
    if (this.value) {
        const qualification = selectedOption.dataset.qualification || 'Not specified';
        const city = selectedOption.dataset.city || '';
        const state = selectedOption.dataset.state || '';
        const location = [city, state].filter(Boolean).join(', ') || 'Not specified';
        
        document.getElementById('designerQualification').textContent = qualification;
        document.getElementById('designerLocation').textContent = location;
        designerInfo.classList.add('show');
    } else {
        designerInfo.classList.remove('show');
    }
});

// Image preview
let accumulatedFiles = new DataTransfer();
let primaryIndex = 0;

function rebuildPreviews() {
    const container = document.getElementById('imagePreviewContainer');
    container.innerHTML = '';

    const slots = [];
    Array.from(accumulatedFiles.files).forEach(function(file, i) {
        const div = document.createElement('div');
        div.className    = 'image-preview';
        div.style.position = 'relative';
        div.style.cursor   = 'pointer';
        div.style.border   = i === primaryIndex ? '2px solid #eb2627' : '2px solid #e8e8e8';
        div.dataset.index  = i;
        container.appendChild(div);
        slots.push(div);
    });

    Array.from(accumulatedFiles.files).forEach(function(file, i) {
        const div    = slots[i];
        const reader = new FileReader();

        reader.onload = function(e) {
            div.innerHTML = '<img src="' + e.target.result + '" alt="Preview" style="width:100%;height:100%;object-fit:cover;">';

            const badge = document.createElement('span');
            badge.className     = 'badge bg-primary';
            badge.style.cssText = 'position:absolute;top:5px;left:5px;font-size:10px;';
            badge.textContent   = 'Primary';
            badge.style.display = i === primaryIndex ? 'block' : 'none';
            div.appendChild(badge);

            const setBtn = document.createElement('button');
            setBtn.type          = 'button';
            setBtn.textContent   = 'Set Primary';
            setBtn.style.cssText = [
                'position:absolute', 'bottom:0', 'left:0', 'right:0',
                'background:rgba(235,38,39,0.88)', 'color:#fff',
                'border:none', 'font-size:10px', 'padding:3px 0',
                'display:none', 'width:100%', 'cursor:pointer'
            ].join(';');

            const removeBtn = document.createElement('button');
            removeBtn.type          = 'button';
            removeBtn.textContent   = '×';
            removeBtn.style.cssText = [
                'position:absolute', 'top:3px', 'right:3px',
                'background:rgba(0,0,0,0.75)', 'color:#fff',
                'border:none', 'border-radius:50%',
                'width:18px', 'height:18px', 'font-size:12px',
                'line-height:1', 'cursor:pointer', 'display:none', 'padding:0'
            ].join(';');

            div.addEventListener('mouseenter', function() {
                if (parseInt(div.dataset.index) !== primaryIndex) {
                    setBtn.style.display = 'block';
                }
                removeBtn.style.display = 'block';
            });
            div.addEventListener('mouseleave', function() {
                setBtn.style.display    = 'none';
                removeBtn.style.display = 'none';
            });

            setBtn.addEventListener('click', function(ev) {
                ev.stopPropagation();
                primaryIndex = parseInt(div.dataset.index);
                document.getElementById('primaryImageIndex').value = primaryIndex;
                rebuildPreviews();
            });

            removeBtn.addEventListener('click', function(ev) {
                ev.stopPropagation();
                const idx   = parseInt(div.dataset.index);
                const newDT = new DataTransfer();
                Array.from(accumulatedFiles.files).forEach(function(f, fi) {
                    if (fi !== idx) newDT.items.add(f);
                });
                accumulatedFiles = newDT;

                if (primaryIndex >= idx && primaryIndex > 0) primaryIndex--;
                if (accumulatedFiles.files.length === 0) primaryIndex = 0;

                document.getElementById('primaryImageIndex').value = primaryIndex;
                document.getElementById('productImages').files     = accumulatedFiles.files;
                rebuildPreviews();
            });

            div.appendChild(setBtn);
            div.appendChild(removeBtn);
        };

        reader.readAsDataURL(file);
    });
}

document.getElementById('productImages').addEventListener('change', function(e) {
    Array.from(e.target.files).forEach(function(newFile) {
        let isDuplicate = false;
        Array.from(accumulatedFiles.files).forEach(function(existing) {
            if (existing.name === newFile.name && existing.size === newFile.size) {
                isDuplicate = true;
            }
        });
        if (!isDuplicate) {
            accumulatedFiles.items.add(newFile);
        }
    });

    this.files = accumulatedFiles.files;
    rebuildPreviews();
});

// Select all sizes
document.getElementById('selectAllSizes').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.size-checkbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
});

document.getElementById('selectAllSizes1').addEventListener('change', function() {
    const checkboxes1 = document.querySelectorAll('.size-checkbox1');
    checkboxes1.forEach(cb => cb.checked = this.checked);
});


// Prevent size stock from exceeding total stock
const totalStockInput = document.querySelector('input[name="stock"]');

document.querySelectorAll('input[name$="[stock_quantity]"]').forEach(function(input) {
    input.addEventListener('input', function() {
        const totalStock = parseInt(totalStockInput.value) || 0;

        if (parseInt(this.value) < 0) {
            this.value = 0;
        }

        let otherTotal = 0;
        document.querySelectorAll('input[name$="[stock_quantity]"]').forEach(function(i) {
            if (i !== input) otherTotal += parseInt(i.value) || 0;
        });

        const remaining = Math.max(0, totalStock - otherTotal);

        if ((parseInt(this.value) || 0) > remaining) {
            this.setCustomValidity(
                'Size stocks sum cannot exceed total stock (' + totalStock + '). ' +
                'Max allowed for this size: ' + remaining
            );
            this.reportValidity();
            this.value = remaining;
        } else {
            this.setCustomValidity('');
        }
    });
});

// If total stock is reduced, clamp size stocks from last to first
totalStockInput.addEventListener('input', function() {
    const totalStock = parseInt(this.value) || 0;

    let sizeTotal = 0;
    document.querySelectorAll('input[name$="[stock_quantity]"]').forEach(function(i) {
        sizeTotal += parseInt(i.value) || 0;
    });

    if (sizeTotal > totalStock) {
        const sizeInputs = Array.from(
            document.querySelectorAll('input[name$="[stock_quantity]"]')
        ).reverse();

        let remaining = totalStock;
        sizeInputs.forEach(function(inp) {
            const val = parseInt(inp.value) || 0;
            if (remaining <= 0) {
                inp.value = 0;
            } else if (val > remaining) {
                inp.value = remaining;
                remaining = 0;
            } else {
                remaining -= val;
            }
        });

        this.setCustomValidity(
            'Total stock reduced. Size stocks have been adjusted to fit within ' + totalStock
        );
        this.reportValidity();
        this.setCustomValidity('');
    }
});
</script>
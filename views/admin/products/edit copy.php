<?php 
ob_start(); 
$pageTitle = 'Edit Product';
$breadcrumbs = [
    ['title' => 'Products', 'url' => '/admin/products'],
    ['title' => 'Edit Product', 'url' => '']
];

// Create lookups for easier access
$productSizesLookup = [];
foreach ($product['sizes'] as $productSize) {
    $productSizesLookup[$productSize['size_id']] = $productSize;
}

$productSizeChartsLookup = [];
foreach ($product['size_charts'] as $chart) {
    $productSizeChartsLookup[$chart['id']] = true;
}
?>

<style>
.section-header {
    background: #f8f9fa;
    padding: 10px 15px;
    margin: 20px -15px 15px -15px;
    border-left: 4px solid #007bff;
}
.image-preview-container {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 10px;
}
.image-preview {
    position: relative;
    width: 100px;
    height: 100px;
    border: 2px solid #ddd;
    border-radius: 5px;
    overflow: hidden;
}
.image-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.image-preview .delete-btn {
    position: absolute;
    top: 5px;
    right: 5px;
    background: rgba(220, 53, 69, 0.9);
    color: white;
    border: none;
    border-radius: 50%;
    width: 25px;
    height: 25px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
}
.image-preview .delete-btn:hover {
    background: rgba(220, 53, 69, 1);
}
.designer-info {
    display: none;
    padding: 10px;
    background: #e7f3ff;
    border-radius: 5px;
    margin-top: 10px;
}
.designer-info.show {
    display: block;
}
</style>

<div class="row">
    <div class="col-lg-12">
        <form action="<?= BASE_URL ?>/admin/products/update/<?= $product['id'] ?>" method="POST" enctype="multipart/form-data">
            
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
            
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Edit Product: <?= htmlspecialchars($product['product_name']) ?></h5>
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
                                   value="<?= htmlspecialchars($product['product_name']) ?>" required>
                            <small class="text-muted">Current slug: <?= htmlspecialchars($product['product_slug']) ?></small>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category['id'] ?>" 
                                            <?= $category['id'] == $product['category_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($category['category_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Subcategory</label>
                            <select name="subcategory_id" id="subcategory_id" class="form-select">
                                <option value="">Select Subcategory</option>
                                <?php foreach ($subcategories as $subcategory): ?>
                                    <option value="<?= $subcategory['id'] ?>" 
                                            data-category="<?= $subcategory['category_id'] ?>"
                                            <?= $subcategory['id'] == $product['subcategory_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($subcategory['sub_category_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Brand</label>
                            <select name="brand_id" class="form-select">
                                <option value="">Select Brand</option>
                                <?php foreach ($brands as $brand): ?>
                                    <option value="<?= $brand['id'] ?>" 
                                            <?= $brand['id'] == $product['brand_id'] ? 'selected' : '' ?>>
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
                                            data-state="<?= htmlspecialchars($designer['state'] ?? '') ?>"
                                            <?= $product['designed_by'] == $designer['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($designer['first_name'] . ' ' . $designer['last_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div id="designerInfo" class="designer-info <?= $product['designed_by'] ? 'show' : '' ?>">
                                <small>
                                    <i class="fas fa-user-graduate"></i> <span id="designerQualification"><?= htmlspecialchars($product['designer_qualification'] ?? '') ?></span><br>
                                    <i class="fas fa-map-marker-alt"></i> <span id="designerLocation"><?php 
                                        $location = array_filter([$product['designer_city'] ?? '', $product['designer_state'] ?? '']);
                                        echo htmlspecialchars(implode(', ', $location) ?: 'Not specified');
                                    ?></span>
                                </small>
                            </div>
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
                                   step="0.01" min="0" value="<?= $product['product_price'] ?>" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Total Stock Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="stock" class="form-control" 
                                   min="0" value="<?= $product['stock'] ?>" required>
                        </div>
                    </div>
                    
                    <!-- CURRENT IMAGES -->
                    <?php if (!empty($product['images'])): ?>
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-images"></i> Current Product Images</h6>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <div class="image-preview-container">
                                <?php foreach ($product['images'] as $image): ?>
                                    <div class="image-preview">
                                        <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($image['image_path']) ?>" 
                                             alt="Product Image">
                                        <button type="button" class="delete-btn" 
                                                onclick="deleteImage(<?= $image['id'] ?>)" title="Delete Image">
                                            <i class="fas fa-times"></i>
                                        </button>
                                        <?php if ($image['is_primary']): ?>
                                            <span class="badge bg-primary" 
                                                  style="position: absolute; bottom: 5px; left: 5px;">Primary</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- ADD NEW IMAGES -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-plus-circle"></i> Add New Images</h6>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Upload Additional Images</label>
                            <input type="file" name="product_images[]" class="form-control" 
                                   accept="image/*" multiple id="productImages">
                            <small class="text-muted">Select multiple images. Max 5MB each. Formats: JPG, PNG, GIF, WEBP</small>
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
                                            <th width="100" class="text-center">Available</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($sizes as $size): 
                                            $productSize = $productSizesLookup[$size['id']] ?? null;
                                            $isSelected = $productSize !== null;
                                        ?>
                                            <tr>
                                                <td class="text-center">
                                                    <input type="checkbox" name="sizes[<?= $size['id'] ?>][selected]" 
                                                           value="1" class="form-check-input size-checkbox" 
                                                           <?= $isSelected ? 'checked' : '' ?>>
                                                </td>
                                                <td>
                                                    <strong><?= htmlspecialchars($size['size_code']) ?></strong> - 
                                                    <?= htmlspecialchars($size['size_name']) ?>
                                                </td>
                                                <td>
                                                    <input type="number" name="sizes[<?= $size['id'] ?>][stock_quantity]" 
                                                           class="form-control form-control-sm" 
                                                           value="<?= $productSize ? $productSize['stock_quantity'] : 0 ?>" min="0">
                                                </td>
                                                <td>
                                                    <input type="number" name="sizes[<?= $size['id'] ?>][price_adjustment]" 
                                                           class="form-control form-control-sm" 
                                                           value="<?= $productSize ? $productSize['price_adjustment'] : '0.00' ?>" step="0.01">
                                                </td>
                                                <td class="text-center">
                                                    <input type="checkbox" name="sizes[<?= $size['id'] ?>][is_available]" 
                                                           value="1" class="form-check-input" 
                                                           <?= $productSize && $productSize['is_available'] ? 'checked' : '' ?>>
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
                                                       id="chart_<?= $chart['id'] ?>"
                                                       <?= isset($productSizeChartsLookup[$chart['id']]) ? 'checked' : '' ?>>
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
                                      id="product_description"><?= htmlspecialchars($product['product_description'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Meta Description (SEO)</label>
                            <textarea name="meta_description" class="form-control" rows="2" 
                                      maxlength="500"><?= htmlspecialchars($product['meta_description'] ?? '') ?></textarea>
                            <small class="text-muted">Maximum 500 characters. Used for SEO.</small>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Buy & Return Policy</label>
                            <textarea name="buy_return_policy" class="form-control" rows="4"><?= htmlspecialchars($product['buy_return_policy'] ?? '') ?></textarea>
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
                                   value="<?= htmlspecialchars($product['youtube_url'] ?? '') ?>"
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
                                       value="1" id="is_active" <?= $product['is_active'] ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_active">
                                    <strong>Active</strong>
                                    <br><small class="text-muted">Product will be visible on the website</small>
                                </label>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_featured" 
                                       value="1" id="is_featured" <?= $product['is_featured'] ? 'checked' : '' ?>>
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
                            <i class="fas fa-save"></i> Update Product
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
// Initialize TinyMCE for Description
tinymce.init({
    selector: '#product_description',
    height: 300,
    menubar: false,
    plugins: ['lists', 'link', 'table', 'code'],
    toolbar: 'undo redo | formatselect | bold italic | bullist numlist | link | code',
    content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 14px; }',
    branding: false
});
// Filter subcategories
document.getElementById('category_id').addEventListener('change', function() {
    const categoryId = this.value;
    const subcategorySelect = document.getElementById('subcategory_id');
    const options = subcategorySelect.querySelectorAll('option');
    
    options.forEach(function(option) {
        if (option.value === '') {
            option.style.display = 'block';
            return;
        }
        
        if (categoryId === '' || option.dataset.category === categoryId) {
            option.style.display = 'block';
        } else {
            option.style.display = 'none';
        }
    });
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

// Image preview for new uploads
document.getElementById('productImages').addEventListener('change', function(e) {
    const container = document.getElementById('imagePreviewContainer');
    container.innerHTML = '';
    
    const files = e.target.files;
    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const div = document.createElement('div');
            div.className = 'image-preview';
            div.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
            container.appendChild(div);
        };
        
        reader.readAsDataURL(file);
    }
});

// Delete image
function deleteImage(imageId) {
    if (confirm('Are you sure you want to delete this image?')) {
        window.location.href = BASE_URL + '/admin/products/delete-image/' + imageId;
    }
}

// Select all sizes
document.getElementById('selectAllSizes').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.size-checkbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
});

// Initialize
document.getElementById('category_id').dispatchEvent(new Event('change'));
</script>
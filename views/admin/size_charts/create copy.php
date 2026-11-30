<?php 
ob_start(); 
$pageTitle = 'Add New Size Chart';
$breadcrumbs = [
    ['title' => 'Size Charts', 'url' => '/admin/size-charts'],
    ['title' => 'Add New Size Chart', 'url' => '']
];
?>
<div class="row">
    <div class="col-lg-10 m-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Add New Size Chart</h5>
            </div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/admin/size-charts/store" method="POST" enctype="multipart/form-data">
                    
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <!-- Chart Name -->
                    <div class="mb-3">
                        <label class="form-label">Chart Name <span class="text-danger">*</span></label>
                        <input type="text" name="chart_name" class="form-control" 
                               placeholder="e.g., Men's T-Shirt Size Chart" required>
                        <small class="text-muted">Give a descriptive name for this size chart</small>
                    </div>
                    
                    <div class="row">
                        <!-- Category -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category (Optional)</label>
                            <select name="category_id" id="category_id" class="form-select">
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category['id'] ?>">
                                        <?= htmlspecialchars($category['category_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Link this size chart to a category</small>
                        </div>
                        
                        <!-- Subcategory -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Subcategory (Optional)</label>
                            <select name="subcategory_id" id="subcategory_id" class="form-select">
                                <option value="">Select Subcategory</option>
                                <?php foreach ($subcategories as $subcategory): ?>
                                    <option value="<?= $subcategory['id'] ?>" data-category="<?= $subcategory['category_id'] ?>">
                                        <?= htmlspecialchars($subcategory['sub_category_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Link this size chart to a subcategory</small>
                        </div>
                    </div>
                    
                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" 
                                  placeholder="Additional information about this size chart (e.g., 'All measurements are in inches')"></textarea>
                    </div>
                    
                    <!-- Chart Image (Optional) -->
                    <div class="mb-3">
                        <label class="form-label">Size Chart Image (Optional)</label>
                        <input type="file" name="chart_image" class="form-control" accept="image/*">
                        <small class="text-muted">Upload a visual size chart image. Supported: JPG, PNG, GIF. Max size: 5MB</small>
                    </div>
                    
                    <!-- Measurements Section -->
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2 mb-3">
                            <i class="fas fa-ruler-horizontal"></i> Size Measurements
                        </h5>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> 
                            <strong>Instructions:</strong> Enter measurements for each size. Leave fields blank if not applicable for this product type. 
                            You can use inches (e.g., "36-38") or centimeters (e.g., "91-97 cm").
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 100px;">Size</th>
                                        <th>Chest</th>
                                        <th>Waist</th>
                                        <th>Hip</th>
                                        <th>Shoulder</th>
                                        <th>Sleeve</th>
                                        <th>Length</th>
                                        <th>Inseam</th>
                                        <th>Neck</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($sizes as $size): ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($size['size_code']) ?></strong>
                                                <small class="d-block text-muted"><?= htmlspecialchars($size['size_name']) ?></small>
                                            </td>
                                            <td>
                                                <input type="text" name="sizes[<?= $size['id'] ?>][chest]" 
                                                       class="form-control form-control-sm" placeholder="e.g., 36-38">
                                            </td>
                                            <td>
                                                <input type="text" name="sizes[<?= $size['id'] ?>][waist]" 
                                                       class="form-control form-control-sm" placeholder="e.g., 30-32">
                                            </td>
                                            <td>
                                                <input type="text" name="sizes[<?= $size['id'] ?>][hip]" 
                                                       class="form-control form-control-sm" placeholder="e.g., 38-40">
                                            </td>
                                            <td>
                                                <input type="text" name="sizes[<?= $size['id'] ?>][shoulder]" 
                                                       class="form-control form-control-sm" placeholder="e.g., 17-18">
                                            </td>
                                            <td>
                                                <input type="text" name="sizes[<?= $size['id'] ?>][sleeve]" 
                                                       class="form-control form-control-sm" placeholder="e.g., 24-25">
                                            </td>
                                            <td>
                                                <input type="text" name="sizes[<?= $size['id'] ?>][length]" 
                                                       class="form-control form-control-sm" placeholder="e.g., 28-29">
                                            </td>
                                            <td>
                                                <input type="text" name="sizes[<?= $size['id'] ?>][inseam]" 
                                                       class="form-control form-control-sm" placeholder="e.g., 32-33">
                                            </td>
                                            <td>
                                                <input type="text" name="sizes[<?= $size['id'] ?>][neck]" 
                                                       class="form-control form-control-sm" placeholder="e.g., 15-16">
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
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
                        <a href="<?= BASE_URL ?>/admin/size-charts" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Size Chart
                        </button>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Filter subcategories based on selected category
document.getElementById('category_id').addEventListener('change', function() {
    const categoryId = this.value;
    const subcategorySelect = document.getElementById('subcategory_id');
    const subcategoryOptions = subcategorySelect.querySelectorAll('option');
    
    subcategoryOptions.forEach(function(option) {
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
    
    // Reset subcategory selection if it's not valid for new category
    const selectedSubcategory = subcategorySelect.options[subcategorySelect.selectedIndex];
    if (selectedSubcategory && selectedSubcategory.dataset.category !== categoryId && categoryId !== '') {
        subcategorySelect.value = '';
    }
});

// Initialize on page load
document.getElementById('category_id').dispatchEvent(new Event('change'));
</script>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>
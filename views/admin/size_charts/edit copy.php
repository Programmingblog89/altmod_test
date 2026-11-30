<?php 
ob_start(); 
$pageTitle = 'Edit Size Chart';
$breadcrumbs = [
    ['title' => 'Size Charts', 'url' => '/admin/size-charts'],
    ['title' => 'Edit Size Chart', 'url' => '']
];

// Create a measurements lookup array
$measurementsLookup = [];
foreach ($chart['measurements'] as $measurement) {
    $measurementsLookup[$measurement['size_id']] = $measurement;
}
?>
<div class="row">
    <div class="col-lg-10 m-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Size Chart</h5>
            </div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/admin/size-charts/update/<?= $chart['id'] ?>" method="POST" enctype="multipart/form-data">
                    
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <!-- Chart Name -->
                    <div class="mb-3">
                        <label class="form-label">Chart Name <span class="text-danger">*</span></label>
                        <input type="text" name="chart_name" class="form-control" 
                               value="<?= htmlspecialchars($chart['chart_name']) ?>" required>
                    </div>
                    
                    <div class="row">
                        <!-- Category -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category (Optional)</label>
                            <select name="category_id" id="category_id" class="form-select">
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category['id'] ?>" 
                                            <?= $category['id'] == $chart['category_id'] ? 'selected' : '' ?>>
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
                                    <option value="<?= $subcategory['id'] ?>" 
                                            data-category="<?= $subcategory['category_id'] ?>"
                                            <?= $subcategory['id'] == $chart['subcategory_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($subcategory['subcategory_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Link this size chart to a subcategory</small>
                        </div>
                    </div>
                    
                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($chart['description'] ?? '') ?></textarea>
                    </div>
                    
                    <!-- Current Image -->
                    <?php if ($chart['chart_image']): ?>
                        <div class="mb-3">
                            <label class="form-label">Current Chart Image</label>
                            <div>
                                <img src="<?= BASE_URL ?>/public/images/size_charts/<?= htmlspecialchars($chart['chart_image']) ?>" 
                                     class="img-thumbnail" style="max-width: 400px;">
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Chart Image -->
                    <div class="mb-3">
                        <label class="form-label">Change Chart Image</label>
                        <input type="file" name="chart_image" class="form-control" accept="image/*">
                        <small class="text-muted">Leave empty to keep current image. Supported: JPG, PNG, GIF. Max: 5MB</small>
                    </div>
                    
                    <!-- Measurements Section -->
                    <div class="mb-4">
                        <h5 class="border-bottom pb-2 mb-3">
                            <i class="fas fa-ruler-horizontal"></i> Size Measurements
                        </h5>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> 
                            <strong>Instructions:</strong> Update measurements for each size. Leave fields blank if not applicable.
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
                                    <?php foreach ($sizes as $size): 
                                        $measurement = $measurementsLookup[$size['id']] ?? null;
                                    ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($size['size_code']) ?></strong>
                                                <small class="d-block text-muted"><?= htmlspecialchars($size['size_name']) ?></small>
                                            </td>
                                            <td>
                                                <input type="text" name="sizes[<?= $size['id'] ?>][chest]" 
                                                       class="form-control form-control-sm"
                                                       value="<?= htmlspecialchars($measurement['chest'] ?? '') ?>">
                                            </td>
                                            <td>
                                                <input type="text" name="sizes[<?= $size['id'] ?>][waist]" 
                                                       class="form-control form-control-sm"
                                                       value="<?= htmlspecialchars($measurement['waist'] ?? '') ?>">
                                            </td>
                                            <td>
                                                <input type="text" name="sizes[<?= $size['id'] ?>][hip]" 
                                                       class="form-control form-control-sm"
                                                       value="<?= htmlspecialchars($measurement['hip'] ?? '') ?>">
                                            </td>
                                            <td>
                                                <input type="text" name="sizes[<?= $size['id'] ?>][shoulder]" 
                                                       class="form-control form-control-sm"
                                                       value="<?= htmlspecialchars($measurement['shoulder'] ?? '') ?>">
                                            </td>
                                            <td>
                                                <input type="text" name="sizes[<?= $size['id'] ?>][sleeve]" 
                                                       class="form-control form-control-sm"
                                                       value="<?= htmlspecialchars($measurement['sleeve'] ?? '') ?>">
                                            </td>
                                            <td>
                                                <input type="text" name="sizes[<?= $size['id'] ?>][length]" 
                                                       class="form-control form-control-sm"
                                                       value="<?= htmlspecialchars($measurement['length'] ?? '') ?>">
                                            </td>
                                            <td>
                                                <input type="text" name="sizes[<?= $size['id'] ?>][inseam]" 
                                                       class="form-control form-control-sm"
                                                       value="<?= htmlspecialchars($measurement['inseam'] ?? '') ?>">
                                            </td>
                                            <td>
                                                <input type="text" name="sizes[<?= $size['id'] ?>][neck]" 
                                                       class="form-control form-control-sm"
                                                       value="<?= htmlspecialchars($measurement['neck'] ?? '') ?>">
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
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" 
                                   <?= $chart['is_active'] ? 'checked' : '' ?>>
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="d-flex justify-content-between">
                        <a href="<?= BASE_URL ?>/admin/size-charts" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Size Chart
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
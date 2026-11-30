<?php 
ob_start(); 
$pageTitle = 'Assign Customizations - ' . $product['product_name'];
?>

<div class="mb-4">
    <a href="<?= BASE_URL ?>/admin/customization/products" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Products
    </a>
</div>

<div class="row">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-palette me-2"></i>
                    Assign Customizations: <?= htmlspecialchars($product['product_name']) ?>
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-magic me-2"></i>
                    <strong>Auto-Detection Enabled!</strong> Image dimensions are automatically detected when you upload. No manual configuration needed!
                </div>
                
                <form method="POST" action="" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <?php if (!empty($allCategories)): ?>
                        <!-- Base Customization Image -->
                        <div class="card mb-4 border-warning">
                            <div class="card-header bg-warning text-dark">
                                <h6 class="mb-0"><i class="fas fa-image me-2"></i>Step 1: Upload Base Product Image</h6>
                            </div>
                            <div class="card-body">
                                <p class="mb-2">Main body image without any customizations (plain dress body, transparent PNG).</p>
                                <input type="file" name="base_customization_image" class="form-control mb-2" accept="image/png,image/webp">
                                <small class="text-muted">Transparent PNG recommended (376x560px for best results)</small>
                                
                                <?php if (!empty($product['customization_base_image'])): ?>
                                    <div class="mt-3 p-3 bg-light rounded">
                                        <strong class="d-block mb-2">Current base image:</strong>
                                        <img src="<?= BASE_URL ?>/public/images/customizations/layers/<?= $product['customization_base_image'] ?>" 
                                             style="max-width: 200px; border: 2px solid #ddd;" 
                                             class="img-thumbnail">
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <h6 class="mb-3"><i class="fas fa-layer-group me-2"></i>Step 2: Select Categories & Upload Layer Parts</h6>
                        
                        <?php 
                        foreach ($allCategories as $category): 
                            $optionModel = new \Models\CustomizationOption();
                            $isAssigned = in_array($category['id'], $assignedCategoryIds);
                            $isRequired = in_array($category['id'], $requiredCategoryIds);
                            $options = $optionModel->getByCategory($category['id']);
                            $assignedOptionsForCategory = $assignedOptions[$category['id']] ?? [];
                        ?>
                            <div class="card mb-4 category-card border-primary" data-category="<?= $category['id'] ?>">
                                <div class="card-header bg-light">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="form-check">
                                            <input type="checkbox" 
                                                   name="categories[]" 
                                                   value="<?= $category['id'] ?>" 
                                                   class="form-check-input category-checkbox"
                                                   id="cat_<?= $category['id'] ?>"
                                                   <?= $isAssigned ? 'checked' : '' ?>>
                                            <label for="cat_<?= $category['id'] ?>" class="form-check-label fw-bold">
                                                <?= htmlspecialchars($category['category_name']) ?>
                                                <span class="badge bg-info ms-2"><?= count($options) ?> options</span>
                                            </label>
                                        </div>
                                        <div class="form-check form-switch">
                                            <input type="checkbox" 
                                                   name="required[]" 
                                                   value="<?= $category['id'] ?>" 
                                                   class="form-check-input"
                                                   id="req_<?= $category['id'] ?>"
                                                   <?= $isRequired ? 'checked' : '' ?>>
                                            <label for="req_<?= $category['id'] ?>" class="form-check-label small">
                                                Required
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <?php if (!empty($options)): ?>
                                    <div class="card-body options-container" style="<?= $isAssigned ? '' : 'display:none;' ?>">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th width="40">Select</th>
                                                        <th width="150">Option Name</th>
                                                        <th width="80">Price</th>
                                                        <th width="80">Layer Pos</th>
                                                        <th>Upload Layer Parts (Auto-Detect Dimensions)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($options as $option): 
                                                        $layerKey = $category['id'] . '_' . $option['id'];
                                                        $existingLayers = $existingLayerImages[$layerKey] ?? [];
                                                    ?>
                                                        <tr>
                                                            <td class="text-center align-middle">
                                                                <input type="checkbox" 
                                                                       name="category_options[<?= $category['id'] ?>][]" 
                                                                       value="<?= $option['id'] ?>" 
                                                                       class="form-check-input option-checkbox"
                                                                       <?= in_array($option['id'], $assignedOptionsForCategory) ? 'checked' : '' ?>>
                                                            </td>
                                                            <td class="align-middle">
                                                                <strong><?= htmlspecialchars($option['option_name']) ?></strong>
                                                            </td>
                                                            <td class="align-middle">
                                                                <?php if ($option['price_adjustment'] != 0): ?>
                                                                    <span class="<?= $option['price_adjustment'] > 0 ? 'text-success' : 'text-danger' ?>">
                                                                        <?= $option['price_adjustment'] > 0 ? '+' : '' ?>₹<?= number_format($option['price_adjustment'], 0) ?>
                                                                    </span>
                                                                <?php else: ?>
                                                                    <span class="text-muted">₹0</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td class="align-middle">
                                                                <input type="number" 
                                                                       name="layer_positions[<?= $category['id'] ?>][<?= $option['id'] ?>]" 
                                                                       class="form-control form-control-sm" 
                                                                       value="<?= $existingLayers['left']['layer_position'] ?? $category['display_order'] ?>" 
                                                                       min="0" max="2"
                                                                       placeholder="0">
                                                                <small class="text-muted">0-2</small>
                                                            </td>
                                                            <td>
                                                                <div class="row g-2">
                                                                    <!-- Left Part -->
                                                                    <div class="col-md-4">
                                                                        <label class="form-label small mb-1">
                                                                            <i class="fas fa-arrow-left text-primary"></i> Left Part
                                                                        </label>
                                                                        <?php if (isset($existingLayers['left'])): ?>
                                                                            <div class="mb-1 p-2 bg-light rounded">
                                                                                <img src="<?= BASE_URL ?>/public/images/customizations/layers/<?= $existingLayers['left']['layer_image'] ?>" 
                                                                                     style="max-height: 60px; border: 1px solid #ddd;" 
                                                                                     class="d-block mb-1">
                                                                                <small class="text-success d-block">
                                                                                    <i class="fas fa-check-circle"></i> 
                                                                                    <?= $existingLayers['left']['image_width'] ?>x<?= $existingLayers['left']['image_height'] ?>px
                                                                                </small>
                                                                            </div>
                                                                        <?php endif; ?>
                                                                        <input type="file" 
                                                                               name="layer_image_<?= $category['id'] ?>_<?= $option['id'] ?>_left" 
                                                                               class="form-control form-control-sm" 
                                                                               accept="image/png,image/webp,image/jpeg">
                                                                    </div>
                                                                    
                                                                    <!-- Right Part -->
                                                                    <div class="col-md-4">
                                                                        <label class="form-label small mb-1">
                                                                            <i class="fas fa-arrow-right text-success"></i> Right Part
                                                                        </label>
                                                                        <?php if (isset($existingLayers['right'])): ?>
                                                                            <div class="mb-1 p-2 bg-light rounded">
                                                                                <img src="<?= BASE_URL ?>/public/images/customizations/layers/<?= $existingLayers['right']['layer_image'] ?>" 
                                                                                     style="max-height: 60px; border: 1px solid #ddd;" 
                                                                                     class="d-block mb-1">
                                                                                <small class="text-success d-block">
                                                                                    <i class="fas fa-check-circle"></i> 
                                                                                    <?= $existingLayers['right']['image_width'] ?>x<?= $existingLayers['right']['image_height'] ?>px
                                                                                </small>
                                                                            </div>
                                                                        <?php endif; ?>
                                                                        <input type="file" 
                                                                               name="layer_image_<?= $category['id'] ?>_<?= $option['id'] ?>_right" 
                                                                               class="form-control form-control-sm" 
                                                                               accept="image/png,image/webp,image/jpeg">
                                                                    </div>
                                                                    
                                                                    <!-- Center Part -->
                                                                    <div class="col-md-4">
                                                                        <label class="form-label small mb-1">
                                                                            <i class="fas fa-circle text-info"></i> Center
                                                                        </label>
                                                                        <?php if (isset($existingLayers['center'])): ?>
                                                                            <div class="mb-1 p-2 bg-light rounded">
                                                                                <img src="<?= BASE_URL ?>/public/images/customizations/layers/<?= $existingLayers['center']['layer_image'] ?>" 
                                                                                     style="max-height: 60px; border: 1px solid #ddd;" 
                                                                                     class="d-block mb-1">
                                                                                <small class="text-success d-block">
                                                                                    <i class="fas fa-check-circle"></i> 
                                                                                    <?= $existingLayers['center']['image_width'] ?>x<?= $existingLayers['center']['image_height'] ?>px
                                                                                </small>
                                                                            </div>
                                                                        <?php endif; ?>
                                                                        <input type="file" 
                                                                               name="layer_image_<?= $category['id'] ?>_<?= $option['id'] ?>_center" 
                                                                               class="form-control form-control-sm" 
                                                                               accept="image/png,image/webp,image/jpeg">
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        
                                        <div class="mt-2">
                                            <button type="button" class="btn btn-sm btn-outline-primary select-all-options" data-category="<?= $category['id'] ?>">
                                                <i class="fas fa-check-double"></i> Select All
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary deselect-all-options" data-category="<?= $category['id'] ?>">
                                                <i class="fas fa-times"></i> Deselect All
                                            </button>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="card-body text-muted small">
                                        No options available
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-success btn-lg px-5">
                                <i class="fas fa-save me-2"></i>Save All Customizations
                            </button>
                            <a href="<?= BASE_URL ?>/admin/customization/products" class="btn btn-outline-secondary btn-lg">
                                Cancel
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            No categories available. 
                            <a href="<?= BASE_URL ?>/admin/customization/categories">Create categories first</a>.
                        </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3">
        <div class="card mb-3 sticky-top" style="top: 20px;">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0">Product Info</h6>
            </div>
            <div class="card-body">
                <?php if (!empty($product['primary_image'])): ?>
                    <img src="<?= BASE_URL ?>/public/images/products/<?= $product['primary_image'] ?>" 
                         class="img-fluid rounded mb-3">
                <?php endif; ?>
                
                <h6><?= htmlspecialchars($product['product_name']) ?></h6>
                <p class="small mb-1"><strong>Price:</strong> ₹<?= number_format($product['product_price'], 0) ?></p>
            </div>
        </div>
        
        <div class="card bg-light">
            <div class="card-body">
                <h6><i class="fas fa-magic"></i> Auto-Detection</h6>
                <ul class="small ps-3 mb-0">
                    <li>Upload images - dimensions detected automatically</li>
                    <li>No manual pixel entry needed</li>
                    <li>System calculates positions automatically</li>
                    <li>Works for any product size!</li>
                </ul>
                <hr>
                <h6><i class="fas fa-info-circle"></i> Instructions</h6>
                <ol class="small ps-3 mb-0">
                    <li>Upload base body image (376x560px recommended)</li>
                    <li>Check categories to enable</li>
                    <li>For each option, upload:
                        <ul>
                            <li><strong>Left:</strong> Left arm/sleeve</li>
                            <li><strong>Right:</strong> Right arm/sleeve</li>
                            <li><strong>Center:</strong> Body center</li>
                        </ul>
                    </li>
                    <li>Layer Position: 0=base, 1=middle, 2=top</li>
                    <li>All images should be transparent PNG</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.category-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const card = this.closest('.category-card');
        const optionsContainer = card.querySelector('.options-container');
        optionsContainer.style.display = this.checked ? 'block' : 'none';
    });
});

document.querySelectorAll('.select-all-options').forEach(btn => {
    btn.addEventListener('click', function() {
        const categoryId = this.dataset.category;
        const card = document.querySelector(`[data-category="${categoryId}"]`);
        card.querySelectorAll('.option-checkbox').forEach(cb => cb.checked = true);
    });
});

document.querySelectorAll('.deselect-all-options').forEach(btn => {
    btn.addEventListener('click', function() {
        const categoryId = this.dataset.category;
        const card = document.querySelector(`[data-category="${categoryId}"]`);
        card.querySelectorAll('.option-checkbox').forEach(cb => cb.checked = false);
    });
});
</script>

<style>
.category-card { border-left: 5px solid #007bff; }
.options-container { background: #f8f9fa; border-top: 2px solid #dee2e6; }
.sticky-top { position: sticky; top: 20px; }
</style>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>
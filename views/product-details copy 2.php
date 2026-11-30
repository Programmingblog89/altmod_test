<?php 
ob_start(); 
?>

<!-- Product Detail Section -->
<section class="product-detail-section py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Product Images -->
            <div class="col-lg-6">
                <div class="product-images">
                    <?php if (!empty($product['images'])): ?>
                        <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($product['primary_image']) ?>" 
                             alt="<?= htmlspecialchars($product['product_name']) ?>" 
                             class="main-image img-fluid rounded-3 shadow-sm" id="mainImage">
                        
                        <?php if (count($product['images']) > 1): ?>
                            <div class="thumbnail-images mt-3">
                                <?php foreach ($product['images'] as $image): ?>
                                    <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($image['image_path']) ?>" 
                                         class="thumbnail-img <?= $image['is_primary'] ? 'active' : '' ?>" 
                                         onclick="changeMainImage(this.src, this)">
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-lg-6">
                <div class="product-info">
                    <h1 class="product-title"><?= htmlspecialchars($product['product_name']) ?></h1>
                    
                    <p class="text-muted mb-3">
                        <?= htmlspecialchars($product['category_name']) ?>
                    </p>

                    <!-- Stock Status -->
                    <?php if ($product['stock'] > 10): ?>
                        <span class="stock-badge in-stock">
                            <i class="bi bi-check-circle"></i> In Stock
                        </span>
                    <?php elseif ($product['stock'] > 0): ?>
                        <span class="stock-badge low-stock">
                            <i class="bi bi-exclamation-circle"></i> Only <?= $product['stock'] ?> left!
                        </span>
                    <?php else: ?>
                        <span class="stock-badge out-of-stock">
                            <i class="bi bi-x-circle"></i> Out of Stock
                        </span>
                    <?php endif; ?>

                    <!-- Price -->
                    <div class="price-box">
                        <?php if ($product['discount_price']): ?>
                            <span class="current-price">₹<?= number_format($product['discount_price'], 0) ?></span>
                            <span class="original-price">₹<?= number_format($product['product_price'], 0) ?></span>
                            <span class="discount-badge"><?= $product['discount_percentage'] ?>% OFF</span>
                        <?php else: ?>
                            <span class="current-price">₹<?= number_format($product['product_price'], 0) ?></span>
                        <?php endif; ?>
                    </div>

                    <!-- Customization Button -->
                    <?php if (!empty($customizations)): ?>
                        <div class="customization-section mt-4">
                            <button type="button" class="btn-customize w-100" data-bs-toggle="modal" data-bs-target="#customizeModal">
                                <i class="bi bi-palette me-2"></i>
                                Customize Your Style
                                <span class="badge bg-light text-dark ms-2"><?= count($customizations) ?> Options Available</span>
                            </button>
                            <p class="text-center text-muted mt-2 mb-0">
                                <small>Customize neckline, sleeves, length & more</small>
                            </p>
                        </div>
                    <?php endif; ?>

                    <!-- Size Selector -->
                    <?php if (!empty($product['sizes'])): ?>
                        <div class="size-selector mt-4">
                            <h6 class="mb-3">Select Size</h6>
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach ($product['sizes'] as $size): ?>
                                    <button type="button" 
                                            class="size-btn <?= !$size['is_available'] || $size['stock_quantity'] <= 0 ? 'unavailable' : '' ?>" 
                                            data-size-id="<?= $size['size_id'] ?>"
                                            <?= !$size['is_available'] || $size['stock_quantity'] <= 0 ? 'disabled' : '' ?>>
                                        <?= htmlspecialchars($size['size_code']) ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Action Buttons -->
                    <?php if ($product['stock'] > 0): ?>
                        <div class="action-buttons mt-4">
                            <button class="btn-add-cart" onclick="addToCart()">
                                <i class="bi bi-bag-plus"></i> Add to Cart
                            </button>
                            <button class="btn-wishlist">
                                <i class="bi bi-heart"></i>
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Customization Modal -->
<?php if (!empty($customizations)): ?>
<div class="modal fade" id="customizeModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Customize your style with eShakti FX</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-2">
                <p class="text-center text-muted mb-4">Click on any box and see the style change!</p>
                
                <div class="row">
                    <!-- Image Preview Column -->
                    <div class="col-lg-4 order-2 order-lg-1">
                        <div class="customize-image-wrapper sticky-top" style="top: 20px;">
                            <div class="model-img" id="fxImageHolder">
                                <!-- Layers will be dynamically inserted here -->
                            </div>
                            
                            <div class="selected-summary mt-3">
                                <h6 class="fw-bold mb-2">Selected style options:</h6>
                                <p class="mb-0 text-muted" id="selectedSummary">Loading...</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Options Column -->
                    <div class="col-lg-8 order-1 order-lg-2">
                        <?php foreach ($customizations as $catIndex => $category): ?>
                            <div class="customization-category mb-5">
                                <!-- Category Header -->
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="category-title mb-0">
                                        <?= strtoupper(htmlspecialchars($category['category_name'])) ?>
                                        <?php if ($category['is_required']): ?>
                                            <span class="text-danger">*</span>
                                        <?php endif; ?>
                                    </h6>
                                    <div>
                                        <span class="text-muted small me-2">Selected:</span>
                                        <span class="selected-badge" id="badge_<?= $category['category_key'] ?>">
                                            <?= htmlspecialchars($category['options'][0]['option_name']) ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <p class="change-style-title">Click to change <?= htmlspecialchars($category['category_name']) ?></p>
                                
                                <!-- Options Row -->
                                <div class="style-contain">
                                    <!-- As Shown (Default) -->
                                    <label class="img-container as-shown active">
                                        <p class="img-txt-top">As Shown</p>
                                        <input type="radio" 
                                               name="custom_<?= $category['category_key'] ?>" 
                                               value="<?= $category['options'][0]['id'] ?>"
                                               data-category-key="<?= $category['category_key'] ?>"
                                               data-option-name="<?= htmlspecialchars($category['options'][0]['option_name']) ?>"
                                               data-price="<?= $category['options'][0]['price_adjustment'] ?>"
                                               data-layer-images='<?= json_encode($category['options'][0]['layer_images']) ?>'
                                               class="d-none style-check"
                                               checked>
                                        <div class="img-wrp default-wrp">
                                            <span class="default-text">DEFAULT</span>
                                        </div>
                                        <p class="img-txt-bottom"><?= htmlspecialchars($category['options'][0]['option_name']) ?></p>
                                    </label>
                                    
                                    <!-- Other Options -->
                                    <div class="styleThumbSlider">
                                        <div class="options-scroll">
                                            <?php foreach ($category['options'] as $optIndex => $option): ?>
                                                <?php if ($optIndex === 0) continue; ?>
                                                <label class="img-container">
                                                    <input type="radio" 
                                                           name="custom_<?= $category['category_key'] ?>" 
                                                           value="<?= $option['id'] ?>"
                                                           data-category-key="<?= $category['category_key'] ?>"
                                                           data-option-name="<?= htmlspecialchars($option['option_name']) ?>"
                                                           data-price="<?= $option['price_adjustment'] ?>"
                                                           data-layer-images='<?= json_encode($option['layer_images']) ?>'
                                                           class="d-none style-check">
                                                    <div class="img-wrp">
                                                        <?php if ($option['option_image']): ?>
                                                            <img src="<?= BASE_URL ?>/public/images/customizations/<?= $option['option_image'] ?>" 
                                                                 alt="<?= htmlspecialchars($option['option_name']) ?>"
                                                                 class="style-img">
                                                        <?php endif; ?>
                                                    </div>
                                                    <p class="img-txt-bottom"><?= htmlspecialchars($option['option_name']) ?></p>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <!-- Modal Footer -->
            <div class="modal-footer border-top">
                <div class="price-summary-footer">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Base Price:</span>
                        <strong>₹<?= number_format($product['discount_price'] ?: $product['product_price'], 0) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>Customization:</span>
                        <strong id="customCost" class="text-success">₹0</strong>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between">
                        <h5 class="mb-0">Total:</h5>
                        <h5 class="mb-0 text-primary" id="totalPrice">
                            ₹<?= number_format($product['discount_price'] ?: $product['product_price'], 0) ?>
                        </h5>
                    </div>
                </div>
                
                <div class="modal-actions">
                    <button type="button" class="btn btn-outline-secondary" onclick="saveStyle()">
                        <i class="bi bi-bookmark me-2"></i> Save Style
                    </button>
                    <button type="button" class="btn btn-primary btn-lg px-5" data-bs-dismiss="modal">
                        <i class="bi bi-check-circle me-2"></i> Select style & proceed
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<input type="hidden" id="productId" value="<?= $product['id'] ?>">
<input type="hidden" id="basePrice" value="<?= $product['discount_price'] ?: $product['product_price'] ?>">

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<style>
/* Product Page Styles */
.product-images {
    position: sticky;
    top: 20px;
}

.main-image {
    width: 100%;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.thumbnail-images {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.thumbnail-img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border: 2px solid #dee2e6;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.thumbnail-img:hover,
.thumbnail-img.active {
    border-color: #007bff;
    transform: scale(1.05);
    box-shadow: 0 4px 12px rgba(0,123,255,0.3);
}

.product-title {
    font-size: 2rem;
    font-weight: 700;
    color: #212529;
    margin-bottom: 1rem;
}

.stock-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 0.875rem;
    font-weight: 600;
    margin-bottom: 1rem;
}

.stock-badge.in-stock {
    background: #d4edda;
    color: #155724;
}

.stock-badge.low-stock {
    background: #fff3cd;
    color: #856404;
}

.stock-badge.out-of-stock {
    background: #f8d7da;
    color: #721c24;
}

.price-box {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 1.5rem;
}

.current-price {
    font-size: 2rem;
    font-weight: 700;
    color: #007bff;
}

.original-price {
    font-size: 1.25rem;
    text-decoration: line-through;
    margin-left: 12px;
}

.discount-badge {
    background: #28a745;
    color: white;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.875rem;
    margin-left: 12px;
}

/* Customization Button */
.btn-customize {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 16px 24px;
    border-radius: 12px;
    font-size: 1.1rem;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102,126,234,0.3);
}

.btn-customize:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(102,126,234,0.5);
    color: white;
}

/* Size Selector */
.size-btn {
    min-width: 60px;
    padding: 14px 20px;
    border: 2px solid #dee2e6;
    background: white;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.size-btn:hover:not(:disabled) {
    border-color: #007bff;
    background: #e7f3ff;
    transform: translateY(-2px);
}

.size-btn.active {
    border-color: #007bff;
    background: #007bff;
    color: white;
}

.size-btn:disabled {
    opacity: 0.4;
    cursor: not-allowed;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 12px;
    margin-top: 2rem;
}

.btn-add-cart {
    flex: 1;
    background: #007bff;
    color: white;
    border: none;
    padding: 16px 24px;
    border-radius: 12px;
    font-size: 1.1rem;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0,123,255,0.3);
}

.btn-add-cart:hover {
    background: #0056b3;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,123,255,0.5);
}

.btn-wishlist {
    background: white;
    border: 2px solid #dee2e6;
    padding: 16px 20px;
    border-radius: 12px;
    font-size: 1.25rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-wishlist:hover {
    border-color: #dc3545;
    color: #dc3545;
    transform: translateY(-2px);
}

/* Modal Customization Styles */
.modal-xl {
    max-width: 1400px;
}

.customize-image-wrapper {
    background: #f8f9fa;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

.model-img {
    width: 100%;
    max-width: 376px;
    height: 560px;
    position: relative;
    margin: 0 auto;
    background: linear-gradient(180deg, #f5e6d3 0%, #f8f8f8 100%); /* Skin tone gradient */
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.fxImageDiv {
    position: absolute;
    overflow: hidden;
    transition: opacity 0.4s ease;
}

.fxImageDiv img {
    width: 100%;
    height: auto !important;  /* Changed to auto for natural scaling */
    display: block;
    max-height: 100%;
}

.selected-summary {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

/* Category Styles */
.customization-category {
    border-bottom: 1px solid #e9ecef;
    padding-bottom: 2rem;
}

.customization-category:last-child {
    border-bottom: none;
}

.category-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: #212529;
    letter-spacing: 0.5px;
}

.selected-badge {
    background: #007bff;
    color: white;
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 600;
}

.change-style-title {
    font-size: 0.9rem;
    color: #6c757d;
    margin-bottom: 1rem;
}

/* Style Options */
.style-contain {
    display: flex;
    gap: 20px;
    align-items: flex-start;
}

.img-container {
    cursor: pointer;
    transition: all 0.3s ease;
    flex-shrink: 0;
}

.img-container.as-shown {
    width: 120px;
}

.img-txt-top {
    font-size: 0.875rem;
    font-weight: 600;
    text-align: center;
    margin-bottom: 8px;
    color: #495057;
}

.img-wrp {
    width: 100px;
    height: 100px;
    border: 3px solid #dee2e6;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    transition: all 0.3s ease;
    background: white;
}

.img-wrp.default-wrp {
    background: #f8f9fa;
}

.default-text {
    font-size: 0.875rem;
    font-weight: 700;
    color: #6c757d;
    text-align: center;
}

.img-wrp img.style-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.img-txt-bottom {
    font-size: 0.813rem;
    text-align: center;
    margin-top: 8px;
    color: #495057;
    line-height: 1.3;
    margin-bottom: 0;
}

.img-container:hover .img-wrp {
    border-color: #007bff;
    box-shadow: 0 4px 12px rgba(0,123,255,0.2);
    transform: translateY(-3px);
}

.img-container.active .img-wrp {
    border-color: #007bff;
    border-width: 4px;
    box-shadow: 0 6px 16px rgba(0,123,255,0.3);
    background: #e7f3ff;
}

/* Options Scroll */
.styleThumbSlider {
    flex: 1;
    overflow: hidden;
}

.options-scroll {
    display: flex;
    gap: 16px;
    overflow-x: auto;
    padding-bottom: 12px;
    scrollbar-width: thin;
    scrollbar-color: #007bff #f1f1f1;
}

.options-scroll::-webkit-scrollbar {
    height: 8px;
}

.options-scroll::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.options-scroll::-webkit-scrollbar-thumb {
    background: #007bff;
    border-radius: 10px;
}

.options-scroll::-webkit-scrollbar-thumb:hover {
    background: #0056b3;
}

/* Modal Footer */
.modal-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    padding: 24px;
}

.price-summary-footer {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 12px;
    min-width: 280px;
}

.modal-actions {
    display: flex;
    gap: 12px;
}

/* Responsive */
@media (max-width: 991px) {
    .model-img {
        max-width: 300px;
        height: 450px;
    }
    
    .style-contain {
        flex-direction: column;
    }
    
    .img-container.as-shown {
        width: 100%;
        max-width: 120px;
    }
    
    .styleThumbSlider {
        width: 100%;
    }
}

@media (max-width: 767px) {
    .modal-footer {
        flex-direction: column;
        align-items: stretch;
    }
    
    .price-summary-footer {
        width: 100%;
    }
    
    .modal-actions {
        width: 100%;
        flex-direction: column;
    }
    
    .modal-actions button {
        width: 100%;
    }
}
</style>

<script>
$(document).ready(function() {
    const basePrice = parseFloat($('#basePrice').val());
    let selectedCustomizations = {};
    let totalCustomizationCost = 0;
    
    function initializeCustomization() {
        $('.style-check:checked').each(function() {
            const categoryKey = $(this).data('category-key');
            const optionName = $(this).data('option-name');
            const price = parseFloat($(this).data('price')) || 0;
            const layerImages = $(this).data('layer-images') || [];
            
            selectedCustomizations[categoryKey] = {
                optionName: optionName,
                price: price,
                layerImages: layerImages
            };
        });
        
        updateDisplay();
        renderLayers();
    }
    
    $(document).on('change', '.style-check', function() {
        const $this = $(this);
        const categoryKey = $this.data('category-key');
        const optionName = $this.data('option-name');
        const price = parseFloat($this.data('price')) || 0;
        const layerImages = $this.data('layer-images') || [];
        
        $this.closest('.customization-category').find('.img-container').removeClass('active');
        $this.closest('.img-container').addClass('active');
        $(`#badge_${categoryKey}`).text(optionName);
        
        selectedCustomizations[categoryKey] = {
            optionName: optionName,
            price: price,
            layerImages: layerImages
        };
        
        updateDisplay();
        renderLayers();
    });
    
    function renderLayers() {
        const $holder = $('#fxImageHolder');
        $holder.empty();
        
        let allLayers = [];
        
        $.each(selectedCustomizations, function(categoryKey, data) {
            if (data.layerImages && data.layerImages.length > 0) {
                $.each(data.layerImages, function(i, layer) {
                    allLayers.push({
                        categoryKey: categoryKey,
                        src: '<?= BASE_URL ?>/public/images/customizations/layers/' + layer.layer_image,
                        layerPosition: parseInt(layer.layer_position) || 0,
                        partPosition: layer.part_position || 'center'
                    });
                });
            }
        });
        
        allLayers.sort((a, b) => a.layerPosition - b.layerPosition);
        
        $.each(allLayers, function(index, layer) {
            const config = getExactLayerConfig(layer.categoryKey, layer.partPosition);
            
            const $layerDiv = $('<div>', {
                class: 'fxImageDiv',
                css: {
                    position: 'absolute',
                    width: config.width + 'px',
                    height: config.height + 'px',
                    left: config.left + 'px',
                    top: config.top + 'px',
                    zIndex: layer.layerPosition,
                    overflow: 'hidden'
                }
            });
            
            const $img = $('<img>', {
                src: layer.src,
                css: {
                    width: '100%',
                    height: 'auto',
                    display: 'block',
                    maxHeight: '100%'
                }
            });
            
            $layerDiv.append($img);
            $holder.append($layerDiv);
        });
    }
    
    function getExactLayerConfig(categoryKey, partPosition) {
        const holderWidth = 376;
        const holderHeight = 560;
        
        let config = { width: holderWidth, height: holderHeight, left: 0, top: 0 };
        
        const key = categoryKey.toLowerCase().replace(/[_\s-]/g, '');
        const part = (partPosition || 'center').toLowerCase();
        
        // NECKLINE - FULL WIDTH
        if (key.includes('neck')) {
            config = { 
                width: 376,
                height: 252,
                left: 0,
                top: 0 
            };
        }
        // SLEEVE TYPE - PERFECTLY SYMMETRICAL
        else if (key.includes('sleeve')) {
            if (part === 'left') {
                config = { 
                    width: 188,      // Exactly half
                    height: 252,
                    left: 0,
                    top: 0 
                };
            } 
            else if (part === 'right') {
                config = { 
                    width: 188,      // Exactly half
                    height: 252,
                    left: 188,       // Perfectly aligned
                    top: 0 
                };
            }
            else if (part === 'center') {
                config = { 
                    width: 376,
                    height: 252,
                    left: 0,
                    top: 0 
                };
            }
            else {
                config = { 
                    width: 376,
                    height: 252,
                    left: 0, 
                    top: 0 
                };
            }
        }
        // LENGTH
        else if (key.includes('length')) {
            config = { 
                width: 376,
                height: 308,
                left: 0, 
                top: 252
            };
        }
        // OTHER
        else if (key.includes('other')) {
            config = { width: 376, height: 560, left: 0, top: 0 };
        }
        
        return config;
    }
    
    function updateDisplay() {
        totalCustomizationCost = 0;
        let summary = [];
        
        $.each(selectedCustomizations, function(key, data) {
            totalCustomizationCost += data.price;
            summary.push(data.optionName);
        });
        
        const finalPrice = basePrice + totalCustomizationCost;
        
        $('#customCost').text((totalCustomizationCost > 0 ? '+' : '') + '₹' + Math.round(totalCustomizationCost));
        $('#totalPrice').text('₹' + Math.round(finalPrice));
        $('#selectedSummary').text(summary.join(', '));
    }
    
    $('#customizeModal').on('shown.bs.modal', function() {
        if (Object.keys(selectedCustomizations).length === 0) {
            initializeCustomization();
        }
    });
    
    $('.size-btn').on('click', function() {
        if (!$(this).is(':disabled')) {
            $('.size-btn').removeClass('active');
            $(this).addClass('active');
        }
    });
    
    window.changeMainImage = function(src, element) {
        $('#mainImage').attr('src', src);
        $('.thumbnail-img').removeClass('active');
        $(element).addClass('active');
    };
    
    window.saveStyle = function() {
        sessionStorage.setItem('customization_' + $('#productId').val(), JSON.stringify(selectedCustomizations));
        alert('Style saved successfully!');
    };
    
    window.addToCart = function() {
        const selectedSize = $('.size-btn.active').data('size-id');
        console.log('Adding to cart:', {
            productId: $('#productId').val(),
            sizeId: selectedSize,
            customizations: selectedCustomizations
        });
    };
});
</script>
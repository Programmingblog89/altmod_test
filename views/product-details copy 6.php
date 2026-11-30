<?php 
ob_start(); 

// ✅ CRITICAL FIX: Store main product ID before any loops
$mainProductId = $product['id'];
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
                        <?php if (!empty($product['brand_name'])): ?>
                            | Brand: <strong><?= htmlspecialchars($product['brand_name']) ?></strong>
                        <?php endif; ?>
                    </p>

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

                    <div class="price-box">
                        <?php if ($product['discount_price']): ?>
                            <span class="current-price">₹<?= number_format($product['discount_price'], 0) ?></span>
                            <span class="original-price">₹<?= number_format($product['product_price'], 0) ?></span>
                            <span class="discount-badge"><?= $product['discount_percentage'] ?>% OFF</span>
                        <?php else: ?>
                            <span class="current-price">₹<?= number_format($product['product_price'], 0) ?></span>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($product['sizes'])): ?>
                        <div class="size-selector mt-4">
                            <h6 class="mb-3">Select Size</h6>
                            
                            <div class="d-flex flex-wrap">
                                <?php foreach ($product['sizes'] as $size): ?>
                                    <button type="button" 
                                            class="size-btn <?= !$size['is_available'] || $size['stock_quantity'] <= 0 ? 'unavailable' : '' ?>" 
                                            data-size-id="<?= $size['size_id'] ?>"
                                            data-stock="<?= $size['stock_quantity'] ?>"
                                            <?= !$size['is_available'] || $size['stock_quantity'] <= 0 ? 'disabled' : '' ?>>
                                        <?= htmlspecialchars($size['size_code']) ?>
                                        <?php if ($size['price_adjustment'] > 0): ?>
                                            <small class="d-block">(₹<?= number_format($size['price_adjustment'], 0) ?>)</small>
                                        <?php endif; ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($product['stock'] > 0): ?>
                        <div class="action-buttons mt-4">
                            <button class="btn-add-cart" onclick="addToCart()">
                                <i class="bi bi-bag-plus"></i> Add to Cart
                            </button>
                            <button class="btn-wishlist" onclick="toggleWishlist()">
                                <i class="bi bi-heart"></i>
                            </button>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($customizations)): ?>
                        <div class="customization-section mt-4 text-center">
                            <div class="mb-3">OR</div>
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

                </div>
            </div>
        </div>

        <!-- Product Description & Reviews Tabs -->
        <div class="product-info-tabs mt-5">
            <ul class="nav nav-tabs nav-tabs-custom" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-description">
                        <i class="bi bi-file-text me-2"></i>Description
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-chartsize">
                        <i class="bi bi-rulers me-2"></i>View Chart Size
                    </button>
                </li>
                <?php if ($product['buy_return_policy']): ?>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-returns">
                            <i class="bi bi-arrow-return-left me-2"></i>Returns
                        </button>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="tab-content tab-content-custom">
                <!-- Description Tab -->
                <div class="tab-pane fade show active" id="tab-description">
                    <?php if ($product['product_description']): ?>
                        <div class="description-text">
                            <?= nl2br(htmlspecialchars($product['product_description'])) ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center py-5">No description available</p>
                    <?php endif; ?>
                </div>

                <!-- Size Chart Tab -->
                <?php if (!empty($product['size_charts'])): ?>
                    <div id="tab-chartsize" class="tab-pane fade">
                        <?php foreach ($product['size_charts'] as $chart): ?>
                            <h5 class="mb-3"><?= htmlspecialchars($chart['chart_name']) ?></h5>
                            
                            <?php if ($chart['description']): ?>
                                <p class="text-muted"><?= htmlspecialchars($chart['description']) ?></p>
                            <?php endif; ?>

                            <?php if ($chart['chart_image']): ?>
                                <img src="<?= BASE_URL ?>/public/images/size_charts/<?= htmlspecialchars($chart['chart_image']) ?>" 
                                        alt="<?= htmlspecialchars($chart['chart_name']) ?>" 
                                        class="img-fluid mb-4" style="max-width: 600px;">
                            <?php endif; ?>

                            <?php if (!empty($chart['measurements'])): ?>
                                <div class="table-responsive">
                                    <table class="size-chart-table">
                                        <thead>
                                            <tr>
                                                <th>Size</th>
                                                <?php
                                                $hasChest = false; $hasWaist = false; $hasHip = false;
                                                $hasShoulder = false; $hasSleeve = false; $hasLength = false;
                                                $hasInseam = false; $hasNeck = false;
                                                
                                                foreach ($chart['measurements'] as $measurement) {
                                                    if ($measurement['chest']) $hasChest = true;
                                                    if ($measurement['waist']) $hasWaist = true;
                                                    if ($measurement['hip']) $hasHip = true;
                                                    if ($measurement['shoulder']) $hasShoulder = true;
                                                    if ($measurement['sleeve']) $hasSleeve = true;
                                                    if ($measurement['length']) $hasLength = true;
                                                    if ($measurement['inseam']) $hasInseam = true;
                                                    if ($measurement['neck']) $hasNeck = true;
                                                }
                                                ?>
                                                <?php if ($hasChest): ?><th>Chest</th><?php endif; ?>
                                                <?php if ($hasWaist): ?><th>Waist</th><?php endif; ?>
                                                <?php if ($hasHip): ?><th>Hip</th><?php endif; ?>
                                                <?php if ($hasShoulder): ?><th>Shoulder</th><?php endif; ?>
                                                <?php if ($hasSleeve): ?><th>Sleeve</th><?php endif; ?>
                                                <?php if ($hasLength): ?><th>Length</th><?php endif; ?>
                                                <?php if ($hasInseam): ?><th>Inseam</th><?php endif; ?>
                                                <?php if ($hasNeck): ?><th>Neck</th><?php endif; ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($chart['measurements'] as $measurement): ?>
                                                <tr>
                                                    <td><strong><?= htmlspecialchars($measurement['size_code']) ?></strong></td>
                                                    <?php if ($hasChest): ?><td><?= htmlspecialchars($measurement['chest'] ?? '-') ?></td><?php endif; ?>
                                                    <?php if ($hasWaist): ?><td><?= htmlspecialchars($measurement['waist'] ?? '-') ?></td><?php endif; ?>
                                                    <?php if ($hasHip): ?><td><?= htmlspecialchars($measurement['hip'] ?? '-') ?></td><?php endif; ?>
                                                    <?php if ($hasShoulder): ?><td><?= htmlspecialchars($measurement['shoulder'] ?? '-') ?></td><?php endif; ?>
                                                    <?php if ($hasSleeve): ?><td><?= htmlspecialchars($measurement['sleeve'] ?? '-') ?></td><?php endif; ?>
                                                    <?php if ($hasLength): ?><td><?= htmlspecialchars($measurement['length'] ?? '-') ?></td><?php endif; ?>
                                                    <?php if ($hasInseam): ?><td><?= htmlspecialchars($measurement['inseam'] ?? '-') ?></td><?php endif; ?>
                                                    <?php if ($hasNeck): ?><td><?= htmlspecialchars($measurement['neck'] ?? '-') ?></td><?php endif; ?>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Returns Tab -->
                <?php if ($product['buy_return_policy']): ?>
                    <div class="tab-pane fade" id="tab-returns">
                        <div class="policy-text">
                            <?= nl2br(htmlspecialchars($product['buy_return_policy'])) ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Related Products -->
        <?php if (!empty($relatedProducts)): ?>
            <div class="related-products-wrapper mt-5">
                <div class="section-header-related mb-4">
                    <h3>You May Also Like</h3>
                    <p class="text-muted">Similar products you might be interested in</p>
                </div>
                <div class="row g-4">
                   <?php 
                   // ✅ CRITICAL FIX: Use different variable name to avoid overwriting $product
                   foreach ($relatedProducts as $relatedProduct): 
                       // Temporarily assign to $product for the product-card component
                       $product = $relatedProduct;
                   ?>
                        <div class="col-6 col-md-4 col-lg-3">
                            <?php include BASE_PATH . '/views/components/product-card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php 
// ✅ CRITICAL FIX: Use the stored main product ID for reviews
$reviewProductId = $mainProductId; 
include BASE_PATH . '/views/components/customer-reviews.php'; 
?>

<!-- Customization Modal -->
<?php if (!empty($customizations)): ?>
<div class="modal fade" id="customizeModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-magic me-2"></i>Customize your style with eShakti FX
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-2">
                <p class="text-center text-muted mb-4">
                    <i class="bi bi-hand-index me-2"></i>Click on any box and see the style change!
                </p>
                
                <div class="row">
                    <div class="col-lg-4 order-2 order-lg-1">
                        <div class="customize-image-wrapper sticky-top" style="top: 20px;">
                            <div class="model-img mx-auto" id="fxImageHolder">
                                <!-- Layers inserted here dynamically -->
                            </div>
                            
                            <div class="selected-summary mt-3">
                                <h6 class="fw-bold mb-2">
                                    <i class="bi bi-check2-square me-2"></i>Selected options
                                </h6>
                                <p class="mb-0 text-muted small" id="selectedSummary">Loading...</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-8 order-1 order-lg-2">
                        <?php foreach ($customizations as $catIndex => $category): ?>
                            <div class="customization-category mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="category-title mb-0">
                                        <?= strtoupper(htmlspecialchars($category['category_name'])) ?>
                                    </h6>
                                    <div>
                                        <span class="text-muted small me-2">Selected:</span>
                                        <span class="selected-badge" id="badge_<?= $category['category_key'] ?>">
                                            <?= htmlspecialchars($category['options'][0]['option_name']) ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <p class="change-style-title">
                                    <i class="bi bi-cursor me-1"></i>Click to change <?= htmlspecialchars($category['category_name']) ?>
                                </p>
                                
                                <div class="style-contain">
                                    <label class="img-container as-shown active">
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
            
            <div class="modal-footer border-top">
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

<!-- Hidden fields for JavaScript -->
<input type="hidden" id="basePrice" value="<?= $product['discount_price'] ?: $product['product_price'] ?>">
<input type="hidden" id="mainProductId" value="<?= $mainProductId ?>">

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<style>
    .star-rating input[type="radio"] {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
        pointer-events: none;
    }
</style>

<script>
$(document).ready(function() {
    const basePrice = parseFloat($('#basePrice').val());
    const mainProductId = parseInt($('#mainProductId').val());
    let selectedCustomizations = {};
    let totalCustomizationCost = 0;
    
    // ✅ Debug: Log product ID on page load
    console.log('🔍 Main Product ID:', mainProductId);
    console.log('🔍 Review Form Product ID:', $('#reviewProductId').val());
    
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
                        partPosition: (layer.part_position || 'center').toLowerCase().trim(),
                        imageWidth: parseInt(layer.image_width) || 0,
                        imageHeight: parseInt(layer.image_height) || 0
                    });
                });
            }
        });
        
        allLayers.sort((a, b) => a.layerPosition - b.layerPosition);
        const positions = calculateLayerPositions(allLayers);
        
        $.each(allLayers, function(index, layer) {
            const posKey = layer.partPosition + '_' + layer.layerPosition;
            const pos = positions[posKey];
            
            if (pos) {
                $holder.append(`
                    <div class="fxImageDiv" style="
                        left: ${pos.left}px;
                        top: ${pos.top}px;
                        width: ${pos.width}px;
                        z-index: ${layer.layerPosition};
                    ">
                        <img src="${layer.src}">
                    </div>
                `);
            }
        });
    }
    
    function calculateLayerPositions(layers) {
        const positions = {};
        const CONTAINER_WIDTH = 300;
        
        let upperLayers = layers.filter(l => l.layerPosition <= 1);
        let lowerLayers = layers.filter(l => l.layerPosition === 2);
        
        let leftWidth = 0, centerWidth = 0, rightWidth = 0, maxUpperHeight = 0;
        
        upperLayers.forEach(layer => {
            if (layer.partPosition === 'left') {
                if (layer.imageWidth > leftWidth) leftWidth = layer.imageWidth;
                if (layer.imageHeight > maxUpperHeight) maxUpperHeight = layer.imageHeight;
            }
            else if (layer.partPosition === 'center') {
                if (layer.imageWidth > centerWidth) centerWidth = layer.imageWidth;
                if (layer.imageHeight > maxUpperHeight) maxUpperHeight = layer.imageHeight;
            }
            else if (layer.partPosition === 'right') {
                if (layer.imageWidth > rightWidth) rightWidth = layer.imageWidth;
                if (layer.imageHeight > maxUpperHeight) maxUpperHeight = layer.imageHeight;
            }
        });
        
        let lowerHeight = 0;
        lowerLayers.forEach(layer => {
            if (layer.imageHeight > lowerHeight) lowerHeight = layer.imageHeight;
        });
        
        const totalWidth = leftWidth + centerWidth + rightWidth;
        if (totalWidth === 0) return positions;
        
        const scale = CONTAINER_WIDTH / totalWidth;
        
        leftWidth = Math.round(leftWidth * scale);
        centerWidth = Math.round(centerWidth * scale);
        rightWidth = Math.round(rightWidth * scale);
        maxUpperHeight = Math.round(maxUpperHeight * scale);
        lowerHeight = Math.round(lowerHeight * scale);
        
        const actualWidth = leftWidth + centerWidth + rightWidth;
        if (actualWidth !== CONTAINER_WIDTH) {
            rightWidth += (CONTAINER_WIDTH - actualWidth);
        }
        
        const overlapRatio = 0.035;
        const overlap = Math.max(3, Math.min(15, Math.round(maxUpperHeight * overlapRatio)));
        const waistPosition = maxUpperHeight - overlap;
        
        positions['left_0'] = { left: 0, top: 0, width: leftWidth };
        positions['left_1'] = { left: 0, top: 0, width: leftWidth };
        positions['center_0'] = { left: leftWidth, top: 0, width: centerWidth };
        positions['center_1'] = { left: leftWidth, top: 0, width: centerWidth };
        positions['right_0'] = { left: leftWidth + centerWidth, top: 0, width: rightWidth };
        positions['right_1'] = { left: leftWidth + centerWidth, top: 0, width: rightWidth };
        
        positions['left_2'] = { left: 0, top: waistPosition, width: CONTAINER_WIDTH };
        positions['center_2'] = { left: 0, top: waistPosition, width: CONTAINER_WIDTH };
        positions['right_2'] = { left: 0, top: waistPosition, width: CONTAINER_WIDTH };
        
        return positions;
    }
    
    function updateDisplay() {
        totalCustomizationCost = 0;
        let summary = [];
        
        $.each(selectedCustomizations, function(key, data) {
            totalCustomizationCost += data.price;
            summary.push(data.optionName);
        });
        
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
        sessionStorage.setItem('customization_' + mainProductId, JSON.stringify(selectedCustomizations));
        alert('Style saved successfully!');
    };

   



    // Check if user is logged in
    const isLoggedIn = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;
    
    // Add to cart
    window.addToCart = function() {
        // Check if user is logged in
        if (!isLoggedIn) {
            showNotification('error', 'Please login first to add items to cart');
            setTimeout(function() {
                window.location.href = '<?= BASE_URL ?>/login';
            }, 1500);
            return;
        }

        const $selectedSize = $('.size-btn.active');
        
        <?php if (!empty($product['sizes'])): ?>
        if ($selectedSize.length === 0) {
            showNotification('error', 'Please select a size');
            return;
        }
        const sizeId = $selectedSize.data('size-id');
        <?php else: ?>
        const sizeId = null;
        <?php endif; ?>
        
        // Prepare data
        const formData = new FormData();
        formData.append('product_id', <?= $product['id'] ?>);
        if (sizeId) {
            formData.append('size_id', sizeId);
        }
        formData.append('quantity', 1);
        
        // Show loading
        const $addToCartBtn = $('.btn-add-cart');
        const originalText = $addToCartBtn.html();
        $addToCartBtn.html('<span class="spinner-border spinner-border-sm me-2"></span>Adding...');
        $addToCartBtn.prop('disabled', true);
        
        // Send AJAX request
        $.ajax({
            url: '<?= BASE_URL ?>/user/cart/add',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(data) {
                if (data.success) {
                    showNotification('success', data.message);
                    updateCartCount(data.cart_count);
                    
                    // Ask if user wants to go to cart
                    setTimeout(function() {
                        if (confirm('Product added to cart! Do you want to view your cart?')) {
                            window.location.href = '<?= BASE_URL ?>/user/cart';
                        }
                    }, 500);
                } else if (data.already_in_cart) {
                    showNotification('info', data.message);
                    updateCartCount(data.cart_count);
                    
                    // Ask if user wants to go to cart
                    setTimeout(function() {
                        if (confirm('This product is already in your cart. Do you want to view your cart?')) {
                            window.location.href = '<?= BASE_URL ?>/user/cart';
                        }
                    }, 500);
                } else {
                    showNotification('error', data.message);
                }
                
                $addToCartBtn.html(originalText);
                $addToCartBtn.prop('disabled', false);
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                console.error('Response:', xhr.responseText);
                showNotification('error', 'Failed to add product to cart');
                $addToCartBtn.html(originalText);
                $addToCartBtn.prop('disabled', false);
            }
        });
    };
    
    // Wishlist functionality
    let isInWishlist = false;
    
    // Handle main wishlist button
    $('.btn-wishlist').on('click', function(e) {
        e.preventDefault();
        toggleWishlist($(this));
    });
    
    // Handle wishlist buttons on related products
    $('.wishlist-btn').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        if (!isLoggedIn) {
            showNotification('error', 'Please login first to add items to wishlist');
            setTimeout(function() {
                window.location.href = '<?= BASE_URL ?>/login';
            }, 1500);
            return;
        }
        
        toggleWishlistIcon($(this).find('i'));
    });
    
    function toggleWishlist($btn) {
        if (!isLoggedIn) {
            showNotification('error', 'Please login first to add items to wishlist');
            setTimeout(function() {
                window.location.href = '<?= BASE_URL ?>/login';
            }, 1500);
            return;
        }

        if (isInWishlist) {
            showNotification('info', 'To remove from wishlist, please visit your wishlist page');
        } else {
            addToWishlist($btn);
        }
    }
    
    function addToWishlist($btn) {
        const formData = new FormData();
        formData.append('product_id', <?= $product['id'] ?>);
        
        $.ajax({
            url: '<?= BASE_URL ?>/user/wishlist/add',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(data) {
                if (data.success) {
                    showNotification('success', data.message);
                    
                    // Update icon
                    const $icon = $btn.find('i');
                    $icon.removeClass('bi-heart').addClass('bi-heart-fill').css('color', '#dc3545');
                    
                    isInWishlist = true;
                    updateWishlistCount(data.wishlist_count);
                } else if (data.already_in_wishlist) {
                    showNotification('info', data.message);
                    updateWishlistCount(data.wishlist_count);
                    
                    // Ask if user wants to go to wishlist
                    setTimeout(function() {
                        if (confirm('This product is already in your wishlist. Do you want to view your wishlist?')) {
                            window.location.href = '<?= BASE_URL ?>/wishlist';
                        }
                    }, 500);
                } else {
                    showNotification('error', data.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                showNotification('error', 'Failed to add to wishlist');
            }
        });
    }
    
    function toggleWishlistIcon($icon) {
        if ($icon.hasClass('bi-heart')) {
            $icon.removeClass('bi-heart').addClass('bi-heart-fill').css('color', '#dc3545');
        } else {
            $icon.removeClass('bi-heart-fill').addClass('bi-heart').css('color', '');
        }
    }
    
    // Update cart count in header
    function updateCartCount(count) {
        $('.cart-count').each(function() {
            $(this).text(count);
            $(this).css('transform', 'scale(1.5)');
            setTimeout(() => {
                $(this).css('transform', 'scale(1)');
            }, 300);
        });
    }
    
    // Update wishlist count in header
    function updateWishlistCount(count) {
        $('.wishlist-count').each(function() {
            $(this).text(count);
            $(this).css('transform', 'scale(1.5)');
            setTimeout(() => {
                $(this).css('transform', 'scale(1)');
            }, 300);
        });
    }
    
    // Show notification
    function showNotification(type, message) {
        // Remove any existing notifications
        $('.custom-notification').remove();

        // Create notification element
        const $notification = $('<div>')
            .addClass(`custom-notification custom-notification-${type}`)
            .html(`
                <div class="custom-notification-content">
                    <i class="bi bi-${type === 'success' ? 'check-circle-fill' : type === 'error' ? 'x-circle-fill' : 'info-circle-fill'}"></i>
                    <span>${message}</span>
                </div>
            `);
        
        $('body').append($notification);
        
        // Show notification
        setTimeout(() => {
            $notification.addClass('show');
        }, 100);
        
        // Hide notification after 3 seconds
        setTimeout(() => {
            $notification.removeClass('show');
            setTimeout(() => {
                $notification.remove();
            }, 300);
        }, 3000);
    }





    // ====================================
    // REVIEW SYSTEM
    // ====================================
    
    let selectedRating = 0;
    
    $('.star-rating .star-label').on('click', function() {
        const clickedStar = $(this);
        const rating = parseInt(clickedStar.prev('input').val());
        selectedRating = rating;
        clickedStar.prev('input').prop('checked', true);
        updateStars(rating);
    });
    
    $('.star-rating .star-label').on('mouseenter', function() {
        const hoverRating = parseInt($(this).prev('input').val());
        updateStars(hoverRating, true);
    });
    
    $('.star-rating').on('mouseleave', function() {
        updateStars(selectedRating > 0 ? selectedRating : 0);
    });
    
    function updateStars(rating, isHover = false) {
        $('.star-rating .star-label').each(function() {
            const starValue = parseInt($(this).prev('input').val());
            const icon = $(this).find('i');
            
            if (starValue <= rating) {
                icon.removeClass('bi-star').addClass('bi-star-fill');
                $(this).addClass('active').css('color', '#ffc107');
            } else {
                icon.removeClass('bi-star-fill').addClass('bi-star');
                $(this).removeClass('active').css('color', '#ddd');
            }
        });
    }

    // Review Form Submission
    $('#reviewForm').on('submit', function(e) {
        e.preventDefault();
        
        const form = $(this);
        const submitBtn = $('#submitReviewBtn');
        
        const formData = {
            product_id: form.find('input[name="product_id"]').val(),
            rating: form.find('input[name="rating"]:checked').val(),
            comment: form.find('textarea[name="comment"]').val().trim()
        };
        
        // ✅ Debug logging
        console.log('📤 Submitting Review:', formData);
        
        if (!formData.rating) {
            showAlert('Please select a rating', 'danger');
            return;
        }
        
        if (!formData.comment || formData.comment.length < 10) {
            showAlert('Please write a review (minimum 10 characters)', 'danger');
            return;
        }
        
        if (formData.comment.length > 1000) {
            showAlert('Review is too long (maximum 1000 characters)', 'danger');
            return;
        }
        
        submitBtn.prop('disabled', true);
        submitBtn.html('<i class="bi bi-hourglass-split me-2"></i>Submitting...');
        
        $.ajax({
            url: "<?= BASE_URL ?>/review/submit",
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                console.log('✅ Server Response:', response);
                
                if (response.success) {
                    showAlert(response.message, 'success');
                    form[0].reset();
                    selectedRating = 0;
                    updateStars(0);
                    
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                } else {
                    showAlert(response.message, 'danger');
                }
            },
            error: function(xhr, status, error) {
                console.error('❌ Error:', error);
                console.error('Response:', xhr.responseText);
                showAlert('An error occurred. Please try again.', 'danger');
            },
            complete: function() {
                submitBtn.prop('disabled', false);
                submitBtn.html('<i class="bi bi-send me-2"></i>Submit Review');
            }
        });
    });
    
    function showAlert(message, type) {
        const alertDiv = $('#reviewAlert');
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const icon = type === 'success' ? 'bi-check-circle' : 'bi-exclamation-circle';
        
        alertDiv.removeClass('alert-success alert-danger')
                .addClass(`alert ${alertClass}`)
                .html(`<i class="bi ${icon} me-2"></i>${message}`)
                .fadeIn();
        
        if (type === 'danger') {
            setTimeout(function() {
                alertDiv.fadeOut();
            }, 5000);
        }
    }
    
    $('#reviewComment').on('input', function() {
        const length = $(this).val().length;
        const maxLength = 1000;
        
        if (!$(this).next('.char-counter').length) {
            $(this).after(`<small class="char-counter text-muted"></small>`);
        }
        
        const counter = $(this).next('.char-counter');
        counter.text(`${length}/${maxLength} characters`);
        
        if (maxLength - length < 50) {
            counter.removeClass('text-muted text-warning').addClass('text-danger');
        } else if (maxLength - length < 100) {
            counter.removeClass('text-muted text-danger').addClass('text-warning');
        } else {
            counter.removeClass('text-warning text-danger').addClass('text-muted');
        }
    });
    
    $('#reviewForm button[type="reset"]').on('click', function() {
        selectedRating = 0;
        updateStars(0);
        $('#reviewAlert').fadeOut();
        $('.char-counter').remove();
    });



});
</script>
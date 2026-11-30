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

<input type="hidden" id="productId" value="<?= $product['id'] ?>">
<input type="hidden" id="basePrice" value="<?= $product['discount_price'] ?: $product['product_price'] ?>">

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<style>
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

/* ===========================
   CUSTOMIZATION MODAL STYLES
   =========================== */

.modal-xl {
    max-width: 1200px;
}

#customizeModal .modal-content {
    border: none;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
}

#customizeModal .modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px 28px;
    border-bottom: none;
}

#customizeModal .modal-header .modal-title {
    font-size: 1.35rem;
    font-weight: 700;
    letter-spacing: 0.5px;
}

#customizeModal .modal-header .btn-close {
    background: transparent url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23fff'%3e%3cpath d='M.293.293a1 1 0 011.414 0L8 6.586 14.293.293a1 1 0 111.414 1.414L9.414 8l6.293 6.293a1 1 0 01-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 01-1.414-1.414L6.586 8 .293 1.707a1 1 0 010-1.414z'/%3e%3c/svg%3e") center/1em auto no-repeat;
    opacity: 1;
    filter: brightness(0) invert(1);
}

#customizeModal .modal-body {
    padding: 24px 28px;
    background: #fafbfc;
}

#customizeModal .modal-body > p {
    font-size: 0.95rem;
    color: #6c757d;
    font-weight: 500;
}

.customize-image-wrapper {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 6px 24px rgba(0,0,0,0.08);
    border: 1px solid #e9ecef;
}

.model-img {
    width: 300px;
    height: 440px;
    position: relative;
    margin: 0 auto;
    background: linear-gradient(180deg, #f5e6d3 0%, #f8f8f8 100%);
    border-radius: 14px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    overflow: hidden;
}

.selected-summary {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 16px;
    border-radius: 14px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
    border: 1px solid #dee2e6;
}

.selected-summary h6 {
    color: #495057;
    font-size: 0.9rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 10px;
}

.selected-summary p {
    font-size: 0.85rem;
    color: #6c757d;
    line-height: 1.5;
}

.customization-category {
    background: white;
    border-radius: 14px;
    padding: 18px;
    margin-bottom: 16px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.customization-category:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    transform: translateY(-2px);
}

.customization-category:last-child {
    margin-bottom: 0;
}

.category-title {
    font-size: 1rem;
    font-weight: 800;
    color: #212529;
    letter-spacing: 0.8px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.selected-badge {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 700;
    box-shadow: 0 3px 10px rgba(102,126,234,0.3);
    letter-spacing: 0.3px;
}

.change-style-title {
    font-size: 0.85rem;
    color: #6c757d;
    margin-bottom: 12px;
    font-weight: 500;
    font-style: italic;
}

.style-contain {
    display: flex;
    gap: 16px;
    align-items: flex-start;
}

.img-container {
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    flex-shrink: 0;
    text-align: center;
}

.img-container.as-shown {
    width: 90px;
}

.img-txt-top {
    font-size: 0.75rem;
    font-weight: 700;
    text-align: center;
    margin-bottom: 8px;
    color: #495057;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.img-wrp {
    width: 75px;
    height: 75px;
    border: 2.5px solid #dee2e6;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    background: white;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    position: relative;
}

.img-wrp::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(102,126,234,0.1) 0%, rgba(118,75,162,0.1) 100%);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.img-wrp.default-wrp {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.default-text {
    font-size: 0.7rem;
    font-weight: 800;
    color: #6c757d;
    text-align: center;
    letter-spacing: 0.5px;
}

.img-wrp img.style-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.img-txt-bottom {
    font-size: 0.75rem;
    text-align: center;
    margin-top: 6px;
    color: #495057;
    line-height: 1.3;
    margin-bottom: 0;
    font-weight: 600;
}

.img-container:hover .img-wrp {
    border-color: #667eea;
    box-shadow: 0 4px 14px rgba(102,126,234,0.25);
    transform: translateY(-3px) scale(1.02);
}

.img-container:hover .img-wrp::before {
    opacity: 1;
}

.img-container:hover .img-wrp img.style-img {
    transform: scale(1.05);
}

.img-container.active .img-wrp {
    border-color: #667eea;
    border-width: 3px;
    box-shadow: 0 6px 20px rgba(102,126,234,0.4);
    background: linear-gradient(135deg, #fff 0%, #f8f9ff 100%);
    transform: scale(1.05);
}

.img-container.active .img-wrp::before {
    opacity: 1;
}

.img-container.active .img-txt-bottom {
    color: #667eea;
    font-weight: 700;
}

.styleThumbSlider {
    flex: 1;
    overflow: hidden;
    position: relative;
}

.options-scroll {
    display: flex;
    gap: 14px;
    overflow-x: auto;
    padding: 6px 4px 12px 4px;
    scrollbar-width: thin;
    scrollbar-color: #667eea #f1f3f5;
}

.options-scroll::-webkit-scrollbar {
    height: 6px;
}

.options-scroll::-webkit-scrollbar-track {
    background: #f1f3f5;
    border-radius: 10px;
}

.options-scroll::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 10px;
}

.options-scroll::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
}

#customizeModal .modal-footer {
    background: linear-gradient(to bottom, #ffffff 0%, #f8f9fa 100%);
    border-top: 2px solid #e9ecef;
    display: flex;
    justify-content: end;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.price-summary-footer {
    background: white;
    padding: 18px;
    border-radius: 14px;
    min-width: 280px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    border: 2px solid #e9ecef;
}

.price-summary-footer .d-flex {
    font-size: 0.95rem;
    color: #495057;
}

.price-summary-footer strong {
    font-weight: 700;
}

.price-summary-footer hr {
    border-top: 2px solid #e9ecef;
    margin: 12px 0;
}

.price-summary-footer h5 {
    font-weight: 800;
    font-size: 1.2rem;
}

.price-summary-footer .text-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.modal-actions {
    display: flex;
    gap: 12px;
    align-items: center;
}

.modal-actions .btn {
    padding: 12px 28px;
    font-weight: 700;
    border-radius: 10px;
    transition: all 0.3s ease;
    font-size: 0.95rem;
}

.modal-actions .btn-outline-secondary {
    border: 2px solid #6c757d;
    color: #6c757d;
}

.modal-actions .btn-outline-secondary:hover {
    background: #6c757d;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(108,117,125,0.3);
}

.modal-actions .btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    box-shadow: 0 4px 16px rgba(102,126,234,0.4);
}

.modal-actions .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 24px rgba(102,126,234,0.6);
}

.fxImageDiv {
    position: absolute;
}

.fxImageDiv img {
    display: block;
    width: 100%;
    height: auto;
}

@media (max-width: 991px) {
    .model-img {
        width: 280px;
        height: 400px;
    }
    
    #customizeModal .modal-body {
        padding: 20px;
    }
    
    .customization-category {
        padding: 16px;
    }
    
    .price-summary-footer {
        min-width: 100%;
    }
    
    .modal-actions {
        width: 100%;
        flex-direction: column;
    }
    
    .modal-actions .btn {
        width: 100%;
    }
}

@media (max-width: 767px) {
    #customizeModal .modal-header {
        padding: 18px;
    }
    
    #customizeModal .modal-header .modal-title {
        font-size: 1.15rem;
    }
    
    .customize-image-wrapper {
        padding: 16px;
    }
    
    .img-wrp {
        width: 65px;
        height: 65px;
    }
    
    .img-container.as-shown {
        width: 80px;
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
        
        let topCenterLayers = [];
        let bottomCenterLayers = [];
        let leftLayers = [];
        let rightLayers = [];
        
        // Collect and separate layers by position
        $.each(selectedCustomizations, function(categoryKey, data) {
            if (data.layerImages && data.layerImages.length > 0) {
                $.each(data.layerImages, function(i, layer) {
                    const layerData = {
                        categoryKey: categoryKey,
                        src: '<?= BASE_URL ?>/public/images/customizations/layers/' + layer.layer_image,
                        layerPosition: parseInt(layer.layer_position) || 0,
                        partPosition: (layer.part_position || 'center').toLowerCase().trim()
                    };
                    
                    if (layerData.partPosition === 'center') {
                        // Separate center layers by layer_position
                        if (layerData.layerPosition === 2) {
                            bottomCenterLayers.push(layerData);
                        } else {
                            topCenterLayers.push(layerData);
                        }
                    } else if (layerData.partPosition === 'left') {
                        leftLayers.push(layerData);
                    } else if (layerData.partPosition === 'right') {
                        rightLayers.push(layerData);
                    }
                });
            }
        });
        
        // Sort by layer_position
        topCenterLayers.sort((a, b) => a.layerPosition - b.layerPosition);
        bottomCenterLayers.sort((a, b) => a.layerPosition - b.layerPosition);
        leftLayers.sort((a, b) => a.layerPosition - b.layerPosition);
        rightLayers.sort((a, b) => a.layerPosition - b.layerPosition);
        
        // Render TOP CENTER layers (layer_position 0, 1 - upper body)
        $.each(topCenterLayers, function(index, layer) {
            $holder.append(`
                <div class="fxImageDiv" style="left: 150px; top: 0; width: 69px; z-index: ${layer.layerPosition};">
                    <img src="${layer.src}">
                </div>
            `);
        });
        
        // Render BOTTOM CENTER layers (layer_position 2 - lower body/length)
        $.each(bottomCenterLayers, function(index, layer) {
            $holder.append(`
                <div class="fxImageDiv" style="left: 0; top: 248px; width: 375px; z-index: ${layer.layerPosition};">
                    <img src="${layer.src}">
                </div>
            `);
        });
        
        // Render LEFT layers (seamlessly connected to center)
        $.each(leftLayers, function(index, layer) {
            $holder.append(`
                <div class="fxImageDiv" style="left: 0; top: 0; width: 150px; z-index: ${layer.layerPosition};">
                    <img src="${layer.src}">
                </div>
            `);
        });
        
        // Render RIGHT layers (seamlessly connected to center)
        $.each(rightLayers, function(index, layer) {
            $holder.append(`
                <div class="fxImageDiv" style="left: 219px; top: 0; width: 157px; z-index: ${layer.layerPosition};">
                    <img src="${layer.src}">
                </div>
            `);
        });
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
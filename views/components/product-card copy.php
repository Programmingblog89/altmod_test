<?php
// views/components/product-card.php
$product['average_rating'] = $product['average_rating'] ?? 4.5;
$product['review_count'] = $product['review_count'] ?? 0;

// Calculate discount percentage if not already set
if (!isset($product['discount_percentage']) && isset($product['discount_price']) && $product['discount_price']) {
    $product['discount_percentage'] = round((($product['product_price'] - $product['discount_price']) / $product['product_price']) * 100);
}
?>
<div class="product-card">
    <div class="product-img-wrapper">
        <a href="<?= BASE_URL ?>/product/<?= htmlspecialchars($product['product_slug']) ?>">
            <div class="product-img">
                <?php if (!empty($product['primary_image'])): ?>
                    <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($product['primary_image']) ?>" 
                         alt="<?= htmlspecialchars($product['product_name']) ?>"
                         class="main-img">
                <?php else: ?>
                    <img src="https://via.placeholder.com/500x600?text=No+Image" 
                         alt="<?= htmlspecialchars($product['product_name']) ?>"
                         class="main-img">
                <?php endif; ?>
                
                <!-- Discount Name Badge (if available) -->
                <?php if (!empty($product['discount_name'])): ?>
                    <div class="discount-name-tag" title="<?= htmlspecialchars($product['discount_name']) ?>">
                        <i class="bi bi-tag-fill"></i> <?= htmlspecialchars($product['discount_name']) ?>
                    </div>
                <?php endif; ?>
                
                <!-- Rating Badge on Image (Bottom Left) -->
                <div class="rating-badge-on-image">
                    <span class="rating-value"><?= number_format($product['average_rating'], 1) ?></span>
                    <i class="bi bi-star-fill"></i>
                    <span class="rating-separator">|</span>
                    <span class="review-count"><?= $product['review_count'] ?></span>
                </div>

                <div class="product-actions">
                    <button class="action-btn wishlist-btn" 
                            data-product-id="<?= $product['id'] ?>" 
                            title="Add to Wishlist">
                        <i class="bi bi-heart"></i>
                    </button>
                </div>
            </div>
        </a>
        
        <div class="product-info">
            <!-- Brand Name -->
            <?php if (!empty($product['brand_name'])): ?>
                <p class="brand-name"><?= htmlspecialchars($product['brand_name']) ?></p>
            <?php endif; ?>
            
            <!-- Product Title -->
            <h6 class="product-title">
                <a href="<?= BASE_URL ?>/product/<?= htmlspecialchars($product['product_slug']) ?>">
                    <?= htmlspecialchars($product['product_name']) ?>
                </a>
            </h6>
            
            <!-- Price Section -->
            <div class="price-section">
                <?php if (!empty($product['discount_price'])): ?>
                    <div class="price-row">
                        <span class="current-price">Rs. <?= number_format($product['discount_price'], 0) ?></span>
                        <span class="original-price">Rs. <?= number_format($product['product_price'], 0) ?></span>
                        <?php if ($product['discount_percentage'] > 0): ?>
                            <span class="discount-percent">(<?= $product['discount_percentage'] ?>% OFF)</span>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <span class="current-price">Rs. <?= number_format($product['product_price'], 0) ?></span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>

/* Responsive */
@media (max-width: 767px) {
    .product-img {
        aspect-ratio: 3/4;
    }
    
    .rating-badge-on-image {
        padding: 5px 10px;
        font-size: 11px;
        bottom: 8px;
        left: 8px;
    }
    
    .discount-name-tag {
        top: 8px;
        left: 8px;
        padding: 4px 10px;
        font-size: 10px;
    }
    
    .action-btn {
        width: 32px;
        height: 32px;
    }
    
    .action-btn i {
        font-size: 16px;
    }
    
    .brand-name {
        font-size: 12px;
    }
    
    .product-title {
        font-size: 13px;
    }
    
    .current-price {
        font-size: 15px;
    }
    
    .original-price {
        font-size: 13px;
    }
    
    .discount-percent {
        font-size: 12px;
    }
}

@media (max-width: 420px) {
    .product-card {
        margin-bottom: 20px;
    }
    
    .rating-badge-on-image {
        padding: 4px 8px;
        font-size: 10px;
    }
}
</style>
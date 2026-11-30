<?php 
ob_start(); 
?>

    <!-- Product Detail Section -->
    <section class="product-detail-section">
        <div class="container">
            <div class="row g-5">
                <!-- Product Images -->
                <div class="col-lg-6">
                    <div class="product-images">
                        <?php if (!empty($product['images'])): ?>
                            <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($product['primary_image']) ?>" 
                                    alt="<?= htmlspecialchars($product['product_name']) ?>" 
                                    class="main-image" id="mainImage">
                            
                            <?php if (count($product['images']) > 1): ?>
                                <div class="thumbnail-images">
                                    <?php foreach ($product['images'] as $index => $image): ?>
                                        <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($image['image_path']) ?>" 
                                                alt="<?= htmlspecialchars($product['product_name']) ?>" 
                                                class="thumbnail-img <?= $image['is_primary'] ? 'active' : '' ?>" 
                                                onclick="changeMainImage(this.src, this)">
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <img src="https://via.placeholder.com/600x800?text=No+Image" 
                                    alt="<?= htmlspecialchars($product['product_name']) ?>" 
                                    class="main-image">
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="col-lg-6">
                    <div class="product-info">
                        <?php if ($product['brand_name']): ?>
                            <div class="product-brand"><?= htmlspecialchars($product['brand_name']) ?></div>
                        <?php endif; ?>
                        
                        <h1 class="product-title"><?= htmlspecialchars($product['product_name']) ?></h1>
                        
                        <p class="text-muted mb-3">
                            <?= htmlspecialchars($product['category_name']) ?>
                            <?php if ($product['sub_category_name']): ?>
                                • <?= htmlspecialchars($product['sub_category_name']) ?>
                            <?php endif; ?>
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
                            <p class="text-muted mb-0 mt-2">
                                <small>Price inclusive of all taxes</small>
                            </p>
                        </div>

                        <!-- Size Selector -->
                        <?php if (!empty($product['sizes'])): ?>
                            <div class="size-selector">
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
                                                <small class="d-block">(+₹<?= number_format($size['price_adjustment'], 0) ?>)</small>
                                            <?php endif; ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                                <a href="#sizeChart" class="text-decoration-none small mt-2 d-inline-block">
                                    <i class="bi bi-ruler"></i> View Size Chart
                                </a>
                            </div>
                        <?php endif; ?>

                        <!-- Action Buttons -->
                        <?php if ($product['stock'] > 0): ?>
                            <div class="action-buttons">
                                <button class="btn-add-cart" onclick="addToCart()">
                                    <i class="bi bi-bag-plus"></i> Add to Cart
                                </button>
                                <button class="btn-wishlist">
                                    <i class="bi bi-heart"></i>
                                </button>
                            </div>
                        <?php else: ?>
                            <button class="btn-add-cart" disabled style="opacity: 0.5;">
                                Out of Stock
                            </button>
                        <?php endif; ?>

                        <!-- YouTube Video -->
                        <?php if ($product['youtube_url']): ?>
                            <div class="mb-4">
                                <h6 class="mb-3">Product Video</h6>
                                <?php
                                // Extract YouTube video ID
                                preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/', $product['youtube_url'], $match);
                                $videoId = $match[1] ?? '';
                                ?>
                                <?php if ($videoId): ?>
                                    <div class="ratio ratio-16x9">
                                        <iframe src="https://www.youtube.com/embed/<?= $videoId ?>" 
                                                allowfullscreen></iframe>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Product Info Tabs -->
            <div class="product-info-tabs">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#description">Description</a>
                    </li>
                    <?php if (!empty($product['size_charts'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#sizeChart">Size Chart</a>
                        </li>
                    <?php endif; ?>
                    <?php if ($product['buy_return_policy']): ?>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#policy">Buy & Return Policy</a>
                        </li>
                    <?php endif; ?>
                </ul>

                <div class="tab-content">
                    <!-- Description Tab -->
                    <div id="description" class="tab-pane fade show active">
                        <h5 class="mb-3">Product Description</h5>
                        <?php if ($product['product_description']): ?>
                            <p><?= nl2br(htmlspecialchars($product['product_description'])) ?></p>
                        <?php else: ?>
                            <p class="text-muted">No description available.</p>
                        <?php endif; ?>
                    </div>

                    <!-- Size Chart Tab -->
                    <?php if (!empty($product['size_charts'])): ?>
                        <div id="sizeChart" class="tab-pane fade">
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
                                                    // Determine which columns to show
                                                    $hasChest = false;
                                                    $hasWaist = false;
                                                    $hasHip = false;
                                                    $hasShoulder = false;
                                                    $hasSleeve = false;
                                                    $hasLength = false;
                                                    $hasInseam = false;
                                                    $hasNeck = false;
                                                    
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

                    <!-- Policy Tab -->
                    <?php if ($product['buy_return_policy']): ?>
                        <div id="policy" class="tab-pane fade">
                            <h5 class="mb-3">Buy & Return Policy</h5>
                            <p><?= nl2br(htmlspecialchars($product['buy_return_policy'])) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Related Products -->
            <?php if (!empty($relatedProducts)): ?>
                <section class="product-section mt-5">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="section-title mb-0">You May Also Like</h3>
                    </div>
                    <div class="row g-4">
                        <?php foreach ($relatedProducts as $relProduct): ?>
                            <div class="col-lg-3 col-md-6">
                                <div class="product-card">
                                    <a href="<?= BASE_URL ?>/products/<?= htmlspecialchars($relProduct['product_slug']) ?>">
                                        <div class="product-img">
                                            <?php if ($relProduct['primary_image']): ?>
                                                <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($relProduct['primary_image']) ?>" 
                                                        alt="<?= htmlspecialchars($relProduct['product_name']) ?>">
                                            <?php else: ?>
                                                <img src="https://via.placeholder.com/500x600?text=No+Image" 
                                                        alt="<?= htmlspecialchars($relProduct['product_name']) ?>">
                                            <?php endif; ?>
                                            <div class="wishlist-btn">
                                                <i class="bi bi-heart"></i>
                                            </div>
                                        </div>
                                    </a>
                                    <div class="p-3">
                                        <h5 class="fw-bold">
                                            <a href="<?= BASE_URL ?>/products/<?= htmlspecialchars($relProduct['product_slug']) ?>" 
                                                class="text-decoration-none text-dark">
                                                <?= htmlspecialchars($relProduct['product_name']) ?>
                                            </a>
                                        </h5>
                                        <div class="price-section">
                                            <?php if ($relProduct['discount_price']): ?>
                                                <span class="current-price">₹<?= number_format($relProduct['discount_price'], 0) ?></span>
                                                <span class="original-price">₹<?= number_format($relProduct['product_price'], 0) ?></span>
                                                <span class="discount-badge"><?= $relProduct['discount_percentage'] ?>% off</span>
                                            <?php else: ?>
                                                <span class="current-price">₹<?= number_format($relProduct['product_price'], 0) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>
        </div>

    </section>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>


<style>
/* Notification Styles */
.custom-notification {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    min-width: 300px;
    max-width: 400px;
    padding: 16px 20px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transform: translateX(450px);
    transition: transform 0.3s ease;
}

.custom-notification.show {
    transform: translateX(0);
}

.custom-notification-content {
    display: flex;
    align-items: center;
    gap: 12px;
}

.custom-notification-content i {
    font-size: 24px;
}

.custom-notification-success {
    border-left: 4px solid #28a745;
}

.custom-notification-success i {
    color: #28a745;
}

.custom-notification-error {
    border-left: 4px solid #dc3545;
}

.custom-notification-error i {
    color: #dc3545;
}

.custom-notification-info {
    border-left: 4px solid #17a2b8;
}

.custom-notification-info i {
    color: #17a2b8;
}

/* Button loading state */
.btn-add-cart:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Wishlist button active state */
.btn-wishlist i.bi-heart-fill {
    color: #dc3545 !important;
}

/* Cart count badge animation */
.cart-count,
.wishlist-count {
    transition: transform 0.3s ease;
}
</style>

<script>
$(document).ready(function() {
    
    // Change main image on thumbnail click
    window.changeMainImage = function(src, element) {
        $('#mainImage').attr('src', src);
        $('.thumbnail-img').removeClass('active');
        $(element).addClass('active');
    };
    
    // Size selection
    $('.size-btn').on('click', function() {
        if (!$(this).is(':disabled')) {
            $('.size-btn').removeClass('active');
            $(this).addClass('active');
        }
    });
    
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
                            window.location.href = '<?= BASE_URL ?>/cart';
                        }
                    }, 500);
                } else if (data.already_in_cart) {
                    showNotification('info', data.message);
                    updateCartCount(data.cart_count);
                    
                    // Ask if user wants to go to cart
                    setTimeout(function() {
                        if (confirm('This product is already in your cart. Do you want to view your cart?')) {
                            window.location.href = '<?= BASE_URL ?>/cart';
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
});
</script>
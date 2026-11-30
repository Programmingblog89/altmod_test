<?php 
ob_start(); 

// ✅ CRITICAL FIX: Store main product ID before any loops
$mainProductId = $product['id'];
?>

<!-- Product Detail Section -->
<section class="product-detail-section py-5">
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
                        <button class="btn-wishlist wishlist-btn" data-product-id="<?= $product['id'] ?>">
                            <i class="bi bi-heart"></i>
                        </button>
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
</section>

<?php 
// ✅ CRITICAL FIX: Use the stored main product ID for reviews
$reviewProductId = $mainProductId; 
include BASE_PATH . '/views/components/customer-reviews.php'; 
?>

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
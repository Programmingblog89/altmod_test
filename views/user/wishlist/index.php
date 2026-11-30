<?php
$pageCss = ['designer', 'style'];
ob_start();
?>

<div class="wishlist-container py-5">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Home</a></li>
                    <li class="breadcrumb-item active">My Wishlist</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-8">
            <h2>My Wishlist</h2>
            <p class="text-muted">You have <?= $total_items ?> items in your wishlist</p>
        </div>
        <?php if ($total_items > 0): ?>
        <div class="col-md-4 text-end">
            <a href="<?= BASE_URL ?>/user/wishlist/clear" class="btn btn-outline-danger btn-clear-wishlist">
                <i class="bi bi-trash"></i> Clear Wishlist
            </a>
        </div>
        <?php endif; ?>
    </div>

    <?php if ($total_items > 0): ?>
        <div class="row g-4">
            <?php foreach ($wishlist_items as $item): ?>
            <div class="col-lg-3 col-md-4 col-sm-6 wishlist-item" data-wishlist-id="<?= $item['id'] ?>">
                <div class="card h-100 shadow-sm position-relative">
                    <button class="btn btn-sm btn-light position-absolute top-0 end-0 m-2 btn-remove-wishlist" 
                            data-wishlist-id="<?= $item['id'] ?>"
                            style="z-index: 10;">
                        <i class="bi bi-x-lg"></i>
                    </button>
                    
                    <?php if ($item['discount_id']): ?>
                    <div class="position-absolute top-0 start-0 m-2" style="z-index: 10;">
                        <span class="badge bg-danger">
                            <?= $item['discount_percentage'] ?>% OFF
                        </span>
                    </div>
                    <?php endif; ?>
                    
                    <a href="<?= BASE_URL ?>/product/<?= $item['product_slug'] ?>" class="text-decoration-none">
                        <img src="<?= BASE_URL ?>/public/images/products/<?= $item['product_image'] ?? 'no-image.png' ?>" 
                             class="card-img-top" 
                             alt="<?= htmlspecialchars($item['product_name']) ?>">
                    </a>
                    
                    <div class="card-body">
                        <h6 class="card-title">
                            <a href="<?= BASE_URL ?>/product/<?= $item['product_slug'] ?>" 
                               class="text-decoration-none text-dark">
                                <?= htmlspecialchars($item['product_name']) ?>
                            </a>
                        </h6>
                        
                        <?php if ($item['brand_name']): ?>
                            <p class="text-muted small mb-2"><?= htmlspecialchars($item['brand_name']) ?></p>
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <?php if ($item['discount_id']): ?>
                                <span class="h5 text-dark mb-0">₹<?= number_format($item['discount_price'], 2) ?></span>
                                <span class="text-discount-wishlist text-decoration-line-through ms-2">
                                    ₹<?= number_format($item['product_price'], 2) ?>
                                </span>
                                <div class="small text-success mt-1">
                                    You save ₹<?= number_format($item['discount_amount'], 2) ?>
                                </div>
                            <?php else: ?>
                                <span class="h5 mb-0">₹<?= number_format($item['product_price'], 2) ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($item['stock'] > 0 && $item['is_active']): ?>
                            <button class="btn btn-dark w-100 btn-move-to-cart" 
                                    data-wishlist-id="<?= $item['id'] ?>">
                                <i class="bi bi-cart-plus"></i> Move to Cart
                            </button>
                        <?php else: ?>
                            <button class="btn btn-secondary w-100" disabled>
                                Out of Stock
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <!-- Empty Wishlist -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm text-center py-5">
                    <div class="card-body">
                        <i class="bi bi-heart display-1 text-muted mb-3"></i>
                        <h3>Your wishlist is empty</h3>
                        <p class="text-muted">Save your favorite items here for later.</p>
                        <a href="<?= BASE_URL ?>/" class="btn btn-dark mt-2 wishlist-expore">
                            Explore Products
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/app.php';
?>


<script>
$(document).ready(function() {
    // Clear wishlist confirmation
    $('.btn-clear-wishlist').on('click', function(e) {
        e.preventDefault();
        const url = $(this).attr('href');
        
        toastr.warning(
            '<div>Are you sure you want to clear your entire wishlist?</div>' +
            '<div class="mt-2">' +
            '<button type="button" class="btn btn-sm btn-light me-2" id="confirm-clear">Yes, Clear</button>' +
            '<button type="button" class="btn btn-sm btn-secondary" id="cancel-clear">Cancel</button>' +
            '</div>',
            'Clear Wishlist',
            {
                closeButton: false,
                timeOut: 0,
                extendedTimeOut: 0,
                tapToDismiss: false,
                allowHtml: true,
                onShown: function() {
                    $('#confirm-clear').on('click', function() {
                        window.location.href = url;
                    });
                    $('#cancel-clear').on('click', function() {
                        toastr.clear();
                    });
                }
            }
        );
    });
    
    // Remove from wishlist
    $('.btn-remove-wishlist').on('click', function() {
        const wishlistId = $(this).data('wishlist-id');
        const $wishlistItem = $(this).closest('.wishlist-item');
        
        $.ajax({
            url: '<?= BASE_URL ?>/user/wishlist/remove',
            method: 'POST',
            data: {
                wishlist_id: wishlistId,
                csrf_token: '<?= $_SESSION['csrf_token'] ?? '' ?>'
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $wishlistItem.fadeOut(300, function() {
                        $(this).remove();
                        
                        // Check if wishlist is empty
                        if ($('.wishlist-item').length === 0) {
                            location.reload();
                        }
                    });
                    
                    // Update wishlist count
                    $('.wishlist-count').text(response.wishlist_count);
                    
                    toastr.success(response.message);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function() {
                toastr.error('Failed to remove item');
            }
        });
    });
    
    // Move to cart
    $('.btn-move-to-cart').on('click', function() {
        const wishlistId = $(this).data('wishlist-id');
        const $wishlistItem = $(this).closest('.wishlist-item');
        
        $.ajax({
            url: '<?= BASE_URL ?>/user/wishlist/moveToCart',
            method: 'POST',
            data: {
                wishlist_id: wishlistId,
                csrf_token: '<?= $_SESSION['csrf_token'] ?? '' ?>'
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $wishlistItem.fadeOut(300, function() {
                        $(this).remove();
                        
                        // Check if wishlist is empty
                        if ($('.wishlist-item').length === 0) {
                            location.reload();
                        }
                    });
                    
                    // Update counts
                    $('.wishlist-count').text(response.wishlist_count);
                    $('.cart-count').text(response.cart_count);
                    
                    toastr.success(response.message);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function() {
                toastr.error('Failed to move item to cart');
            }
        });
    });
});
</script>
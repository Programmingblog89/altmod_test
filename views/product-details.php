<?php 
$pageCss = ['style', 'product'];
ob_start(); 

$mainProductId       = (int) $product['id'];
$mainProductName     = $product['product_name'];
$mainProductPrice    = (float) $product['product_price'];
$mainDiscountPrice   = (float) ($product['discount_price'] ?? 0);
$mainProductStock    = (int) $product['stock'];
$mainProductHasSizes = !empty($product['sizes']);
$mainProductSizes    = $product['sizes'] ?? [];
$mainBasePrice       = $mainDiscountPrice ?: $mainProductPrice;

$productCategoryNames = !empty($product['categories'])
    ? implode(', ', array_column($product['categories'], 'category_name'))
    : '';

$primaryCategoryId = $product['categories'][0]['id'] ?? '';


$currentUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
              . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

$ogImage = !empty($product['primary_image'])
    ? BASE_URL . '/public/images/products/' . $product['primary_image']
    : BASE_URL . '/public/images/default-og.jpg'; // fallback if no product image


$rawDescription = $product['product_description'] ?? '';

$spacedDescription = preg_replace(
    '/<\s*(br|\/p|\/li|\/div|\/h[1-6])\s*\/?>/i',
    ' | ',
    $rawDescription
);

$cleanDescription = trim(strip_tags($spacedDescription));
$cleanDescription = preg_replace('/\s*\|\s*/', ' | ', $cleanDescription);
$cleanDescription = preg_replace('/\s+/', ' ', $cleanDescription);
$cleanDescription = trim($cleanDescription, " |");

if (mb_strlen($cleanDescription) > 160) {
    $cleanDescription = mb_substr($cleanDescription, 0, 157) . '...';
}


$ogPriceText = $mainDiscountPrice
    ? '₹' . number_format($mainDiscountPrice, 0) . ' (was ₹' . number_format($mainProductPrice, 0) . ')'
    : '₹' . number_format($mainProductPrice, 0);

$ogTitle = $mainProductName . ' — ' . $ogPriceText;

$ogDescription = $cleanDescription ?: ($mainProductName . '. Shop now on ' . ($_ENV['SITE_NAME'] ?? 'our store') . '.');

// This is what app.php will read to render <meta> tags
$og = [
    'title'       => $ogTitle,
    'description' => $ogDescription,
    'image'       => $ogImage,
    'url'         => $currentUrl,
    'type'        => 'product',
    'price'       => number_format($mainBasePrice, 2, '.', ''),
    'currency'    => 'INR',
    'availability'=> $mainProductStock > 0 ? 'in stock' : 'out of stock',
];


?>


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
                    <?= htmlspecialchars($productCategoryNames) ?>
                    <?php if (!empty($product['brand_name'])): ?>
                        | Label: <strong><?= htmlspecialchars($product['brand_name']) ?></strong>
                    <?php endif; ?>
                </p>

                <!-- Stock badge -->
                <?php if ($mainProductStock > 10): ?>
                    <span class="stock-badge in-stock">
                        <i class="bi bi-check-circle"></i> In Stock
                    </span>
                <?php elseif ($mainProductStock > 0): ?>
                    <span class="stock-badge low-stock">
                        <i class="bi bi-exclamation-circle"></i> Only <?= $mainProductStock ?> left!
                    </span>
                <?php else: ?>
                    <span class="stock-badge out-of-stock">
                        <i class="bi bi-x-circle"></i> Out of Stock
                    </span>
                <?php endif; ?>

                <!-- Price -->
                <div class="price-box">
                    <?php if ($mainDiscountPrice): ?>
                        <span class="current-price" id="currentPrice">
                            ₹<?= number_format($mainDiscountPrice, 0) ?>
                        </span>
                        <span class="original-price" id="originalPrice">
                            ₹<?= number_format($mainProductPrice, 0) ?>
                        </span>
                        <span class="discount-badge" id="discountBadge">
                            <?= $product['discount_percentage'] ?>% OFF
                        </span>
                    <?php else: ?>
                        <span class="current-price" id="currentPrice">
                            ₹<?= number_format($mainProductPrice, 0) ?>
                        </span>
                        <span class="original-price d-none" id="originalPrice"></span>
                        <span class="discount-badge  d-none" id="discountBadge"></span>
                    <?php endif; ?>
                </div>

                <!-- ── Size Selector ─────────────────────────────────────── -->
                <?php if ($mainProductHasSizes): ?>
                    <div class="size-selector mt-4" id="sizeSelectorWrapper">
                        <h6 class="mb-2">
                            Select Size <span class="text-danger">*</span>
                            <small class="text-danger ms-2 fw-normal" id="sizeRequiredMsg" style="display:none;">
                                ← Please select a size
                            </small>
                        </h6>

                        <div class="d-flex flex-wrap gap-2" id="sizeBtnsContainer">
                            <?php foreach ($mainProductSizes as $size):
                                $unavailable  = !$size['is_available'] || $size['stock_quantity'] <= 0;
                                $adjPrice     = $mainBasePrice + (float)($size['price_adjustment'] ?? 0);
                            ?>
                                <button type="button"
                                        class="size-btn <?= $unavailable ? 'unavailable' : '' ?>"
                                        data-size-id="<?= (int)$size['size_id'] ?>"
                                        data-stock="<?= (int)$size['stock_quantity'] ?>"
                                        data-adjusted-price="<?= $adjPrice ?>"
                                        data-adjustment="<?= (float)($size['price_adjustment'] ?? 0) ?>"
                                        <?= $unavailable ? 'disabled' : '' ?>>
                                    <?= htmlspecialchars($size['size_code']) ?>
                                    <?php if (($size['price_adjustment'] ?? 0) > 0): ?>
                                        <small class="d-block">
                                            ₹<?= number_format($size['price_adjustment'], 0) ?>
                                        </small>
                                    <?php endif; ?>
                                </button>
                            <?php endforeach; ?>
                        </div>

                        <p class="mt-2 mb-0 small text-success" id="selectedSizeInfo" style="display:none;"></p>
                    </div>
                <?php endif; ?>

                <!-- Action Buttons -->
                <?php if ($mainProductStock > 0): ?>
                    <div class="action-buttons mt-4 mb-2">
                        <button class="btn-add-cart" id="addToCartBtn" onclick="addToCart()">
                            <i class="bi bi-bag-plus"></i> Add to Cart
                        </button>
                        <button class="btn-wishlist wishlist-btn"
                                data-product-id="<?= $mainProductId ?>">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>
                <?php endif; ?>

                                <!-- Social Share -->
                <h5 class="mt-3 mb-3"><i class="fa-regular fa-hand-point-right me-1"></i>Share Now</h5>
                <div class="product-share mt-2 mb-3">
                    <div class="share-icons">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>"
                           target="_blank" rel="noopener noreferrer" class="share-btn share-facebook" title="Share on Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?= urlencode((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>&text=<?= urlencode($mainProductName) ?>"
                           target="_blank" rel="noopener noreferrer" class="share-btn share-twitter" title="Share on X">
                            <i class="bi bi-twitter-x"></i>
                        </a>
                        <a href="https://api.whatsapp.com/send?text=<?= urlencode($mainProductName . ' ' . ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'])) ?>"
                           target="_blank" rel="noopener noreferrer" class="share-btn share-whatsapp" title="Share on WhatsApp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <a href="https://pinterest.com/pin/create/button/?url=<?= urlencode((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>&description=<?= urlencode($mainProductName) ?>"
                           target="_blank" rel="noopener noreferrer" class="share-btn share-pinterest" title="Share on Pinterest">
                            <i class="bi bi-pinterest"></i>
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>"
                           target="_blank" rel="noopener noreferrer" class="share-btn share-linkedin" title="Share on LinkedIn">
                            <i class="bi bi-linkedin"></i>
                        </a>
                        <a href="mailto:?subject=<?= rawurlencode($mainProductName) ?>&body=<?= rawurlencode('Check out this product: ' . ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'])) ?>"
                           class="share-btn share-email" title="Share via Email">
                            <i class="bi bi-envelope"></i>
                        </a>
                    </div>
                </div>

                <a href="<?= BASE_URL ?>/customize-now?product_id=<?= $mainProductId ?><?= $primaryCategoryId ? '&category_id=' . $primaryCategoryId : '' ?>"
                   >
                    Request Customization
                </a>

            </div><!-- /.product-info -->
        </div>
    </div><!-- /.row -->

    <!-- ── Tabs ────────────────────────────────────────────────────────── -->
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

            <!-- Description -->
            <div class="tab-pane fade show active" id="tab-description">
                <?php if ($product['product_description']): ?>
                    <div class="description-text">
                        <?= $product['product_description'] ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center py-5">No description available</p>
                <?php endif; ?>
            </div>

            <!-- Size Chart -->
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
                                 class="img-fluid mb-4">
                        <?php endif; ?>

                        <?php if (!empty($chart['measurements'])): ?>
                            <?php
                            $hC=$hW=$hH=$hSh=$hSl=$hL=$hI=$hN = false;
                            foreach ($chart['measurements'] as $m) {
                                if ($m['chest'])    $hC  = true;
                                if ($m['waist'])    $hW  = true;
                                if ($m['hip'])      $hH  = true;
                                if ($m['shoulder']) $hSh = true;
                                if ($m['sleeve'])   $hSl = true;
                                if ($m['length'])   $hL  = true;
                                if ($m['inseam'])   $hI  = true;
                                if ($m['neck'])     $hN  = true;
                            }
                            ?>
                            <div class="table-responsive">
                                <table class="size-chart-table">
                                    <thead>
                                        <tr>
                                            <th>Size</th>
                                            <?php if ($hC):  ?><th>Chest</th><?php endif; ?>
                                            <?php if ($hW):  ?><th>Waist</th><?php endif; ?>
                                            <?php if ($hH):  ?><th>Hip</th><?php endif; ?>
                                            <?php if ($hSh): ?><th>Shoulder</th><?php endif; ?>
                                            <?php if ($hSl): ?><th>Sleeve</th><?php endif; ?>
                                            <?php if ($hL):  ?><th>Length</th><?php endif; ?>
                                            <?php if ($hI):  ?><th>Inseam</th><?php endif; ?>
                                            <?php if ($hN):  ?><th>Neck</th><?php endif; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($chart['measurements'] as $m): ?>
                                            <tr>
                                                <td><strong><?= htmlspecialchars($m['size_code']) ?></strong></td>
                                                <?php if ($hC):  ?><td><?= htmlspecialchars($m['chest']    ?? '-') ?></td><?php endif; ?>
                                                <?php if ($hW):  ?><td><?= htmlspecialchars($m['waist']    ?? '-') ?></td><?php endif; ?>
                                                <?php if ($hH):  ?><td><?= htmlspecialchars($m['hip']      ?? '-') ?></td><?php endif; ?>
                                                <?php if ($hSh): ?><td><?= htmlspecialchars($m['shoulder'] ?? '-') ?></td><?php endif; ?>
                                                <?php if ($hSl): ?><td><?= htmlspecialchars($m['sleeve']   ?? '-') ?></td><?php endif; ?>
                                                <?php if ($hL):  ?><td><?= htmlspecialchars($m['length']   ?? '-') ?></td><?php endif; ?>
                                                <?php if ($hI):  ?><td><?= htmlspecialchars($m['inseam']   ?? '-') ?></td><?php endif; ?>
                                                <?php if ($hN):  ?><td><?= htmlspecialchars($m['neck']     ?? '-') ?></td><?php endif; ?>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Returns -->
            <?php if ($product['buy_return_policy']): ?>
                <div class="tab-pane fade" id="tab-returns">
                    <div class="policy-text">
                        <?= nl2br(htmlspecialchars($product['buy_return_policy'])) ?>
                    </div>
                </div>
            <?php endif; ?>

        </div><!-- /.tab-content -->
    </div><!-- /.product-info-tabs -->

    <!-- ── Related Products ─────────────────────────────────────────────── -->
    <?php if (!empty($relatedProducts)): ?>
        <div class="related-products-wrapper mt-5">
            <div class="section-header-related mb-4">
                <h3>You May Also Like</h3>
                <p class="text-muted">Similar products you might be interested in</p>
            </div>
            <div class="row g-4">
                <?php foreach ($relatedProducts as $relatedProduct):
                    // component expects $product — safe because we've already
                    // captured everything we need into $mainProduct* variables
                    $product = $relatedProduct;
                ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <?php include BASE_PATH . '/views/components/product-card.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

</section><!-- /.product-detail-section -->

<?php
$reviewProductId = $mainProductId;
include BASE_PATH . '/views/components/customer-reviews.php';
?>

<!-- ══════════════════════════════════════════════════════════════════
     Hidden data for JavaScript
     NOTE: productHasSizes is written from the $mainProductHasSizes
     variable that was captured BEFORE the related-products loop ran.
════════════════════════════════════════════════════════════════════ -->
<input type="hidden" id="mainProductId"    value="<?= $mainProductId ?>">
<input type="hidden" id="mainBasePrice"    value="<?= $mainBasePrice ?>">
<input type="hidden" id="mainProductPrice" value="<?= $mainProductPrice ?>">
<input type="hidden" id="mainDiscountPrice" value="<?= $mainDiscountPrice ?>">
<input type="hidden" id="productHasSizes"  value="<?= $mainProductHasSizes ? '1' : '0' ?>">

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>


<!-- ══════════════════════════════════════════════════════════════════
     SCRIPTS
════════════════════════════════════════════════════════════════════ -->
<script>
$(document).ready(function () {

    /* ── Read data written before the related-products loop ────────── */
    const MAIN_PRODUCT_ID    = parseInt($('#mainProductId').val(),    10);
    const MAIN_BASE_PRICE    = parseFloat($('#mainBasePrice').val());
    const MAIN_PRODUCT_PRICE = parseFloat($('#mainProductPrice').val());
    const MAIN_DISCOUNT_PRICE= parseFloat($('#mainDiscountPrice').val());
    const PRODUCT_HAS_SIZES  = $('#productHasSizes').val() === '1';
    const IS_LOGGED_IN       = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;

    /* ── Show success toast if redirected back after auto-add ───────── */
    const justAdded = sessionStorage.getItem('cart_just_added');
    if (justAdded) {
        sessionStorage.removeItem('cart_just_added');
        toastr.success('Product added to cart successfully!');
    }

    /* ── Image switcher ─────────────────────────────────────────────── */
    window.changeMainImage = function (src, el) {
        $('#mainImage').attr('src', src);
        $('.thumbnail-img').removeClass('active');
        $(el).addClass('active');
    };

    /* ── Cart-count badge updater ───────────────────────────────────── */
    function updateCartCount(count) {
        const $b = $('.cart-count, #cart-count, .cart-badge, #cartCount, [data-cart-count]');
        $b.text(count);
        $('[data-cart-count]').attr('data-cart-count', count);
        count > 0 ? $b.show() : $b.hide();
    }

    /* ── Size button click ──────────────────────────────────────────── */
    $(document).on('click', '.size-btn', function () {
        if ($(this).is('[disabled]')) return;

        $('.size-btn').removeClass('active');
        $(this).addClass('active');

        $('#sizeSelectorWrapper').removeClass('needs-selection do-shake');
        $('#sizeRequiredMsg').hide();

        const adj  = parseFloat($(this).data('adjustment') || 0);
        const code = $(this).text().trim().split('\n')[0].trim();

        if (adj > 0) {
            $('#selectedSizeInfo')
                .html('Selected: <strong>' + code + '</strong> ' +
                    '<span class="text-muted">(₹' + Math.round(adj).toLocaleString('en-IN') + ' for this size)</span>')
                .show();
        } else {
            $('#selectedSizeInfo')
                .html('Selected: <strong>' + code + '</strong>')
                .show();
        }
    });

    /* ── Size gate helper ───────────────────────────────────────────── */
    function checkSizeSelected() {
        if (PRODUCT_HAS_SIZES && $('.size-btn.active').length === 0) {
            const $wrap = $('#sizeSelectorWrapper');
            $wrap.addClass('needs-selection');
            $('#sizeRequiredMsg').show();
            $wrap.removeClass('do-shake');
            requestAnimationFrame(() => $wrap.addClass('do-shake'));
            toastr.warning(
                'Please select a size before adding to cart',
                'Size Required',
                { positionClass: 'toast-top-right', timeOut: 3000 }
            );
            $('html,body').animate({ scrollTop: $wrap.offset().top - 120 }, 300);
            return false;
        }
        return true;
    }

    /* ══════════════════════════════════════════════════════════════════
       ADD TO CART
    ══════════════════════════════════════════════════════════════════ */
    window.addToCart = function () {

        /* 1. Size gate first — before any login check */
        if (!checkSizeSelected()) return;

        /* 2. Login check — save intent and redirect */
        if (!IS_LOGGED_IN) {
            const $active = $('.size-btn.active');
            const sizeId  = (PRODUCT_HAS_SIZES && $active.length) ? $active.data('size-id') : null;
            const price   = (PRODUCT_HAS_SIZES && $active.length)
                            ? parseFloat($active.data('adjusted-price'))
                            : MAIN_BASE_PRICE;

            // Save cart intent to sessionStorage
            sessionStorage.setItem('cart_intent', JSON.stringify({
                product_id:    MAIN_PRODUCT_ID,
                size_id:       sizeId,
                price:         price,
                redirect_back: window.location.href
            }));

            toastr.info('Please login first to add items to cart');
            setTimeout(() => window.location.href = '<?= BASE_URL ?>/login', 1500);
            return;
        }

        /* 3. Collect data */
        const $active = $('.size-btn.active');
        const sizeId  = (PRODUCT_HAS_SIZES && $active.length) ? $active.data('size-id')          : null;
        const price   = (PRODUCT_HAS_SIZES && $active.length) ? parseFloat($active.data('adjusted-price')) : MAIN_BASE_PRICE;

        /* 4. Submit */
        submitAddToCart(MAIN_PRODUCT_ID, sizeId, price, 1);
    };

    /* ── Core AJAX add-to-cart function (reused for auto-add) ───────── */
    function submitAddToCart(productId, sizeId, price, quantity) {
        const fd = new FormData();
        fd.append('product_id', productId);
        fd.append('quantity',   quantity);
        fd.append('price',      price);
        if (sizeId) fd.append('size_id', sizeId);

        const $btn     = $('#addToCartBtn');
        const origHTML = $btn.html();
        $btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Adding…')
            .prop('disabled', true);

        $.ajax({
            url:         '<?= BASE_URL ?>/user/cart/add',
            method:      'POST',
            data:        fd,
            processData: false,
            contentType: false,
            dataType:    'json',
            success: function (res) {
                if (res.success) {
                    toastr.success(res.message || 'Product added to cart!');
                    updateCartCount(res.cart_count);
                    setTimeout(function () {
                            window.location.href = '<?= BASE_URL ?>/user/cart';
                    }, 500);

                } else if (res.already_in_cart) {
                    toastr.info(res.message || 'This product with this size is already in your cart.');
                    updateCartCount(res.cart_count);
                    setTimeout(function () {
                            window.location.href = '<?= BASE_URL ?>/user/cart';
                    }, 500);

                } else if (res.needs_size) {
                    toastr.warning(res.message || 'Please select a size.', 'Size Required',
                        { positionClass: 'toast-top-center', timeOut: 3000 });

                } else {
                    toastr.error(res.message || 'Failed to add product to cart.');
                }
            },
            error: function (xhr) {
                console.error('Cart AJAX error:', xhr.responseText);
                toastr.error('Failed to add product to cart. Please try again.');
            },
            complete: function () {
                $btn.html(origHTML).prop('disabled', false);
            }
        });
    }

    /* ══════════════════════════════════════════════════════════════════
       REVIEW SYSTEM
    ══════════════════════════════════════════════════════════════════ */
    let selectedRating = 0;

    $('.star-rating .star-label').on('click', function () {
        selectedRating = parseInt($(this).prev('input').val(), 10);
        $(this).prev('input').prop('checked', true);
        updateStars(selectedRating);
    });

    $('.star-rating .star-label').on('mouseenter', function () {
        updateStars(parseInt($(this).prev('input').val(), 10));
    });

    $('.star-rating').on('mouseleave', function () {
        updateStars(selectedRating || 0);
    });

    function updateStars(rating) {
        $('.star-rating .star-label').each(function () {
            const v = parseInt($(this).prev('input').val(), 10);
            $(this).find('i')
                   .toggleClass('bi-star-fill', v <= rating)
                   .toggleClass('bi-star',      v >  rating);
            $(this).toggleClass('active', v <= rating)
                   .css('color', v <= rating ? '#ffc107' : '#ddd');
        });
    }

    $('#reviewForm').on('submit', function (e) {
        e.preventDefault();
        const form      = $(this);
        const submitBtn = $('#submitReviewBtn');
        const payload   = {
            product_id: form.find('input[name="product_id"]').val(),
            rating:     form.find('input[name="rating"]:checked').val(),
            comment:    form.find('textarea[name="comment"]').val().trim(),
        };

        if (!payload.rating)                                  { showReviewAlert('Please select a rating', 'danger'); return; }
        if (!payload.comment || payload.comment.length < 10) { showReviewAlert('Review must be at least 10 characters', 'danger'); return; }
        if (payload.comment.length > 1000)                   { showReviewAlert('Review must be under 1000 characters', 'danger'); return; }

        submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-2"></i>Submitting…');

        $.ajax({
            url:      '<?= BASE_URL ?>/review/submit',
            type:     'POST',
            data:     payload,
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    showReviewAlert(res.message, 'success');
                    form[0].reset();
                    selectedRating = 0;
                    updateStars(0);
                    setTimeout(() => location.reload(), 2000);
                } else {
                    showReviewAlert(res.message, 'danger');
                }
            },
            error: function (xhr) {
                console.error('Review error:', xhr.responseText);
                showReviewAlert('An error occurred. Please try again.', 'danger');
            },
            complete: function () {
                submitBtn.prop('disabled', false).html('<i class="bi bi-send me-2"></i>Submit Review');
            }
        });
    });

    function showReviewAlert(msg, type) {
        const cls  = type === 'success' ? 'alert-success' : 'alert-danger';
        const icon = type === 'success' ? 'bi-check-circle' : 'bi-exclamation-circle';
        $('#reviewAlert')
            .removeClass('alert-success alert-danger')
            .addClass('alert ' + cls)
            .html('<i class="bi ' + icon + ' me-2"></i>' + msg)
            .fadeIn();
        if (type === 'danger') setTimeout(() => $('#reviewAlert').fadeOut(), 5000);
    }

    $('#reviewComment').on('input', function () {
        const len = $(this).val().length, max = 1000;
        if (!$(this).next('.char-counter').length)
            $(this).after('<small class="char-counter text-muted"></small>');
        $(this).next('.char-counter')
               .text(len + '/' + max + ' characters')
               .removeClass('text-muted text-warning text-danger')
               .addClass(max - len < 50 ? 'text-danger' : max - len < 100 ? 'text-warning' : 'text-muted');
    });

    $('#reviewForm button[type="reset"]').on('click', function () {
        selectedRating = 0; updateStars(0);
        $('#reviewAlert').fadeOut();
        $('.char-counter').remove();
    });

}); // end ready
</script>
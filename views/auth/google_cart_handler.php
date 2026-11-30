<?php ob_start(); ?>
<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-4 text-center">
            <div class="spinner-border text-danger mb-3" role="status"></div>
            <p class="text-muted">Setting up your account...</p>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<script>
$(document).ready(function () {

    var cartIntentStr     = sessionStorage.getItem('cart_intent');
    var wishlistIntentStr = sessionStorage.getItem('wishlist_intent');

    /* ── Cart intent takes priority ── */
    if (cartIntentStr) {
        var intent;
        try { intent = JSON.parse(cartIntentStr); }
        catch (e) {
            sessionStorage.removeItem('cart_intent');
            window.location.href = '<?= BASE_URL ?>/product';
            return;
        }
        sessionStorage.removeItem('cart_intent');

        $.ajax({
            url:  '<?= BASE_URL ?>/user/cart/add',
            type: 'POST',
            data: {
                product_id: intent.product_id,
                quantity:   1,
                price:      intent.price,
                size_id:    intent.size_id || ''
            },
            dataType: 'json',
            success: function () {
                sessionStorage.setItem('cart_just_added', '1');
                window.location.href = '<?= BASE_URL ?>/user/cart';
            },
            error: function () {
                window.location.href = intent.redirect_back || '<?= BASE_URL ?>/product';
            }
        });

    /* ── Wishlist intent ── */
    } else if (wishlistIntentStr) {
        var intent;
        try { intent = JSON.parse(wishlistIntentStr); }
        catch (e) {
            sessionStorage.removeItem('wishlist_intent');
            window.location.href = '<?= BASE_URL ?>/product';
            return;
        }
        sessionStorage.removeItem('wishlist_intent');

        $.ajax({
            url:  '<?= BASE_URL ?>/user/wishlist/add',
            type: 'POST',
            data: { product_id: intent.product_id },
            dataType: 'json',
            success: function (res) {
                if (res.success || res.already_in_wishlist) {
                    sessionStorage.setItem('wishlist_just_added', '1');
                }
                window.location.href = intent.redirect_back || '<?= BASE_URL ?>/product';
            },
            error: function () {
                window.location.href = intent.redirect_back || '<?= BASE_URL ?>/product';
            }
        });

    /* ── No intent — just go to products ── */
    } else {
        window.location.href = '<?= BASE_URL ?>/product';
    }
});
</script>
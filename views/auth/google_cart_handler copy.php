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
    const intentStr = sessionStorage.getItem('cart_intent');

    if (!intentStr) {
        window.location.href = '<?= BASE_URL ?>/product';
        return;
    }

    let intent;
    try {
        intent = JSON.parse(intentStr);
    } catch (e) {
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
        success: function (res) {
            window.location.href = '<?= BASE_URL ?>/user/cart';
        },
        error: function () {
            window.location.href = intent.redirect_back || '<?= BASE_URL ?>/product';
        }
    });
});
</script>
<?php 
$pageCss = ['style', 'product', 'checkout'];
ob_start(); 
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">

            <div class="payment-card">
                <div class="payment-card-header">
                    <h5><i class="bi bi-credit-card"></i> Complete Payment</h5>
                </div>
                <div class="payment-card-body">

                    <p class="payment-label">Order</p>
                    <div class="payment-order-number"><?= htmlspecialchars($order['order_number']) ?></div>

                    <p class="payment-label">Amount to Pay</p>
                    <div class="payment-amount">₹<?= number_format($order['total_amount'], 2) ?></div>

                    <button id="rzp-pay-btn" class="payment-pay-btn">
                        <i class="bi bi-lock-fill"></i> Pay Now
                    </button>

                    <div>
                        <a href="<?= BASE_URL ?>/user/orders" class="payment-cancel-link">
                            Cancel and go to orders
                        </a>
                    </div>

                    <p class="payment-secure-note">
                        <i class="bi bi-shield-check"></i>
                        Secured by Razorpay
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Hidden form — submitted after Razorpay success -->
<form id="rzp-callback-form"
      action="<?= BASE_URL ?>/user/checkout/payment/callback"
      method="POST">
    <input type="hidden" name="csrf_token"           value="<?= $csrf_token ?>">
    <input type="hidden" name="order_id"             value="<?= $order['id'] ?>">
    <input type="hidden" name="razorpay_payment_id"  id="rzp_payment_id">
    <input type="hidden" name="razorpay_order_id"    id="rzp_order_id">
    <input type="hidden" name="razorpay_signature"   id="rzp_signature">
</form>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
var options = {
    key:         '<?= htmlspecialchars($razorpay_key_id) ?>',
    amount:      '<?= $amount_paise ?>',
    currency:    'INR',
    name:        '<?= htmlspecialchars($settings['site_name'] ?? 'Store') ?>',
    description: 'Order #<?= htmlspecialchars($order['order_number']) ?>',
    order_id:    '<?= htmlspecialchars($razorpay_order_id) ?>',
    prefill: {
        name:    '<?= htmlspecialchars($order['full_name']) ?>',
        email:   '<?= htmlspecialchars($order['email']) ?>',
        contact: '<?= htmlspecialchars($order['phone']) ?>'
    },
    theme: { color: '#eb2627' },

    handler: function (response) {
        // Populate hidden form and submit for server-side verification
        document.getElementById('rzp_payment_id').value = response.razorpay_payment_id;
        document.getElementById('rzp_order_id').value   = response.razorpay_order_id;
        document.getElementById('rzp_signature').value  = response.razorpay_signature;
        document.getElementById('rzp-callback-form').submit();
    },

    modal: {
        ondismiss: function () {
            document.getElementById('rzp-pay-btn').disabled = false;
            document.getElementById('rzp-pay-btn').innerHTML =
                '<i class="bi bi-lock-fill me-2"></i> Pay Now';
        }
    }
};

var rzp = new Razorpay(options);

document.getElementById('rzp-pay-btn').onclick = function (e) {
    e.preventDefault();
    this.disabled = true;
    this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Opening...';
    rzp.open();
};
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/app.php';
?>
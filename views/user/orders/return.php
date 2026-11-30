<?php
$pageCss = ['style', 'product', 'user'];
ob_start();
$isCod = !empty($is_cod);
?>

<div class="dashboard-section py-5">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/user/orders">My Orders</a></li>
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/user/orders/<?= $order['id'] ?>">Order #<?= htmlspecialchars($order['order_number']) ?></a></li>
                    <li class="breadcrumb-item active">Return</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Return Order</h2>
            <p class="text-muted">
                Order #<?= htmlspecialchars($order['order_number']) ?>
                <?php if (!empty($order['delivered_at'])): ?>
                    · Delivered on <?= date('d M Y', strtotime($order['delivered_at'])) ?>
                <?php endif; ?>
            </p>
        </div>
    </div>

    <div class="row">
        <!-- LEFT -->
        <div class="col-lg-8">
            <div class="dash-panel">
                <div class="dash-panel-header">
                    <h5><i class="bi bi-arrow-return-left"></i>Return Request</h5>
                </div>
                <div class="dash-account-body">
                    <div class="dash-notice dash-notice-warning">
                        <i class="bi bi-info-circle me-1"></i>
                        Returns are accepted only within <strong>7 days</strong> of delivery.
                        Product must be unused, with original tags and packaging.
                    </div>

                    <form method="POST" action="<?= BASE_URL ?>/user/orders/return/<?= $order['id'] ?>" autocomplete="off">
                        <div class="mb-3">
                            <label class="dash-form-label">Reason for return <span class="req">*</span></label>
                            <select name="return_reason" class="dash-form-select" required>
                                <option value="">Select reason</option>
                                <option value="Wrong size / fit issue">Wrong size / fit issue</option>
                                <option value="Product damaged / defective">Product damaged / defective</option>
                                <option value="Received incorrect product">Received incorrect product</option>
                                <option value="Quality not as expected">Quality not as expected</option>
                                <option value="Changed mind">Changed mind</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="dash-form-label">Additional notes (optional)</label>
                            <textarea name="return_notes" class="dash-form-control" rows="3" placeholder="Any extra details..."></textarea>
                        </div>

                        <?php if ($isCod): ?>
                        <!-- COD refund details -->
                        <div class="dash-refund-box">
                            <h6><i class="bi bi-bank"></i> Refund details (COD order)</h6>
                            <p class="dash-form-hint mb-3">
                                Amount will be transferred to the UPI / bank account you provide below after inspection.
                                Please enter correct details. These cannot be changed after submission.
                            </p>

                            <div class="mb-3">
                                <label class="dash-form-label">Refund method <span class="req">*</span></label>
                                <div class="dash-radio-group">
                                    <label class="dash-radio-option" for="refund_upi">
                                        <input type="radio" name="refund_method" id="refund_upi" value="upi" checked onchange="toggleRefundFields()">
                                        UPI
                                    </label>
                                    <label class="dash-radio-option" for="refund_bank">
                                        <input type="radio" name="refund_method" id="refund_bank" value="bank" onchange="toggleRefundFields()">
                                        Bank transfer
                                    </label>
                                </div>
                            </div>

                            <!-- UPI fields -->
                            <div id="upi_fields">
                                <div class="mb-0">
                                    <label class="dash-form-label">UPI ID <span class="req">*</span></label>
                                    <input type="text"
                                           name="upi_id"
                                           id="upi_id"
                                           class="dash-form-control"
                                           placeholder="name@oksbi"
                                           maxlength="100"
                                           pattern="[a-zA-Z0-9.\-_]{2,256}@[a-zA-Z]{2,64}"
                                           title="Valid UPI ID e.g. name@oksbi"
                                           autocomplete="off">
                                    <div class="dash-form-hint-text">Example: yourname@oksbi / yourname@paytm</div>
                                </div>
                            </div>

                            <!-- Bank fields (hidden by default) -->
                            <div id="bank_fields" style="display:none;">
                                <div class="mb-3">
                                    <label class="dash-form-label">Account holder name <span class="req">*</span></label>
                                    <input type="text"
                                           name="account_holder_name"
                                           id="account_holder_name"
                                           class="dash-form-control"
                                           maxlength="150"
                                           pattern="[A-Za-z ]{3,150}"
                                           title="Letters and spaces only"
                                           autocomplete="off">
                                </div>
                                <div class="mb-3">
                                    <label class="dash-form-label">Account number <span class="req">*</span></label>
                                    <input type="text"
                                           name="account_number"
                                           id="account_number"
                                           class="dash-form-control"
                                           inputmode="numeric"
                                           maxlength="18"
                                           pattern="\d{9,18}"
                                           title="9 to 18 digits only"
                                           autocomplete="off"
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                </div>
                                <div class="mb-3">
                                    <label class="dash-form-label">IFSC code <span class="req">*</span></label>
                                    <input type="text"
                                           name="ifsc_code"
                                           id="ifsc_code"
                                           class="dash-form-control text-uppercase"
                                           maxlength="11"
                                           pattern="[A-Za-z]{4}0[A-Za-z0-9]{6}"
                                           title="e.g. SBIN0001234"
                                           autocomplete="off"
                                           oninput="this.value = this.value.toUpperCase()">
                                </div>
                                <div class="mb-0">
                                    <label class="dash-form-label">Bank name <span class="req">*</span></label>
                                    <input type="text"
                                           name="bank_name"
                                           id="bank_name"
                                           class="dash-form-control"
                                           maxlength="150"
                                           autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="dash-notice dash-notice-neutral">
                            <i class="bi bi-credit-card me-1"></i>
                            This order was paid online. After approval, refund will be credited to your original payment method (usually 5–7 working days).
                        </div>
                        <?php endif; ?>

                        <div class="dash-notice dash-notice-neutral">
                            <i class="bi bi-cash-coin me-1"></i>
                            <strong>About refunds:</strong>
                            Refund is processed only after we receive and inspect the product.
                            Shipping charges are non-refundable unless the return is due to our error.
                        </div>

                        <div class="d-flex gap-3">
                            <button type="submit" class="dash-btn dash-btn-primary"
                                    onclick="return confirm('Submit return request? Refund details cannot be changed later.')">
                                <i class="bi bi-arrow-return-left"></i> Submit
                            </button>
                            <a href="<?= BASE_URL ?>/user/orders/<?= $order['id'] ?>" class="dash-btn dash-btn-outline">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="dash-panel">
                <div class="dash-panel-header">
                    <h5>Items in this order</h5>
                </div>
                <div class="dash-panel-body">
                    <?php foreach ($order_items as $item): ?>
                    <div class="dash-return-item-row">
                        <div class="row align-items-center">
                            <div class="col-md-2 col-3">
                                <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($item['product_image'] ?? 'images/no-image.png') ?>"
                                     alt="" class="dash-return-item-img">
                            </div>
                            <div class="col-md-7 col-9">
                                <h6 class="mb-0" style="color:var(--primary-color);"><?= htmlspecialchars($item['product_name']) ?></h6>
                                <?php if (!empty($item['size_name'])): ?>
                                    <span class="dash-item-meta">Size: <?= htmlspecialchars($item['size_name']) ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <span class="dash-item-price">₹<?= number_format((float)($item['item_total'] ?? $item['subtotal'] ?? 0), 2) ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- RIGHT: Policy (same as before) -->
        <div class="col-lg-4">
            <div class="dash-policy-card">
                <div class="dash-policy-header">
                    <h5><i class="bi bi-shield-check me-2"></i>AltMod Return & Exchange Policy</h5>
                </div>
                <div class="dash-policy-body">
                    <p>
                        At Altmod, every product is carefully inspected and packed before dispatch. To ensure hygiene, quality, and the best shopping experience, the following policy applies:
                    </p>
                    <h6>Returns & Exchanges</h6>
                    <ul>
                        <li>Returns or exchanges can be requested within 7 days of delivery.</li>
                        <li>The product must be unused, unwashed, unworn, and returned with all original tags, accessories, and packaging intact.</li>
                        <li>Please preserve the original AltMod box and packaging until the return period ends. Products damaged due to improper return packaging may not be eligible for a full refund.</li>
                    </ul>
                    <h6>Non-Returnable Products</h6>
                    <p>For hygiene and quality reasons, the following are not eligible for return unless received damaged, defective, or incorrect:</p>
                    <ul>
                        <li>Customized or made-to-order products</li>
                        <li>Altered or personalized garments</li>
                        <li>Products showing signs of use, washing, perfume, stains, makeup marks, deodorant stains, or damage</li>
                        <li>Products returned without original tags or packaging</li>
                    </ul>
                    <h6>Padded Blouses & Structured Garments</h6>
                    <ul>
                        <li>Padded blouses and structured garments must be returned in their original box with the protective packing intact.</li>
                        <li>Damage to cups, padding, embellishments, embroidery, or garment structure due to improper return packing may result in rejection of the return or a partial refund after inspection.</li>
                    </ul>
                    <h6>Return Approval Process</h6>
                    <ul>
                        <li>Before approving a return, AltMod may request clear photos or videos of the product.</li>
                        <li>After the returned parcel is received, it will undergo a quality inspection before the refund or exchange is processed.</li>
                    </ul>
                    <h6>Damaged or Incorrect Products</h6>
                    <p>
                        If you receive a damaged, defective, or incorrect product, please contact us within 48 hours of delivery with photos or videos. We will arrange a replacement or refund after verification.
                    </p>
                    <h6>Refunds</h6>
                    <ul class="mb-0">
                        <li>Refunds will be processed only after successful quality inspection of the returned product.</li>
                        <li>Shipping charges (if applicable) are non-refundable unless the return is due to an error on AltMod's part.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleRefundFields() {
    const isUpi = document.getElementById('refund_upi').checked;
    document.getElementById('upi_fields').style.display  = isUpi ? 'block' : 'none';
    document.getElementById('bank_fields').style.display = isUpi ? 'none'  : 'block';

    // required attributes so browser validation matches visible fields
    document.getElementById('upi_id').required = isUpi;
    ['account_holder_name','account_number','ifsc_code','bank_name'].forEach(function(id) {
        document.getElementById(id).required = !isUpi;
    });
}
document.addEventListener('DOMContentLoaded', toggleRefundFields);
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/app.php';
?>
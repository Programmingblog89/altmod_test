<?php
ob_start();
$pageTitle = 'Customization Request #' . $request['id'];
$breadcrumbs = [
    ['title' => 'Customization Requests', 'url' => '/admin/customization-requests'],
    ['title' => '#' . $request['id'], 'url' => '']
];

$isFulfilled = !empty($request['fulfilled_product_id']);
$budgetLabels = [
    'under_2000' => 'Under ₹2,000', '2000_5000' => '₹2,000 – ₹5,000',
    '5000_10000' => '₹5,000 – ₹10,000', '10000_plus' => '₹10,000+',
];
$measurementLabels = [
    'standard_size' => 'Standard Size: ' . ($request['standard_size'] ?? '—'),
    'provide_later' => "Will provide measurements later",
    'need_assistance' => 'Needs measurement assistance',
];
?>

<style>
:root {
    --red: #eb2627; --red-dk: #c41f20; --black: #000; --white: #fff;
    --gray-50: #f7f7f7; --gray-100: #efefef; --gray-200: #e0e0e0;
    --gray-400: #a0a0a0; --gray-600: #555; --radius: 4px;
}
.crd-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; padding-bottom:16px; border-bottom:2px solid var(--red); }
.crd-header h2 { font-size:1.5rem; font-weight:700; margin:0; }
.crd-back { color:var(--gray-600); font-size:.85rem; text-decoration:none; }

.crd-grid { display:grid; grid-template-columns: 1fr 1.4fr; gap:24px; align-items:start; }
@media (max-width: 992px) { .crd-grid { grid-template-columns: 1fr; } }

.crd-card { background:#fff; border:1px solid var(--gray-200); border-radius:var(--radius); padding:22px; margin-bottom:20px; }
.crd-card h5 { font-size:.95rem; font-weight:700; text-transform:uppercase; letter-spacing:.4px; color:var(--gray-600); margin-bottom:14px; border-bottom:1px solid var(--gray-100); padding-bottom:8px; }
.crd-row { display:flex; justify-content:space-between; gap:10px; font-size:.86rem; padding:6px 0; border-bottom:1px solid var(--gray-50); }
.crd-row:last-child { border-bottom:none; }
.crd-row-label { color:var(--gray-400); }
.crd-row-value { text-align:right; color:var(--black); font-weight:600; }

.crd-ref-imgs { display:flex; flex-wrap:wrap; gap:8px; margin-top:8px; }
.crd-ref-imgs img { width:80px; height:80px; object-fit:cover; border-radius:var(--radius); border:1px solid var(--gray-200); }

.crd-field { margin-bottom:16px; }
.crd-label { display:block; font-size:.82rem; font-weight:600; color:var(--black); margin-bottom:5px; }
.crd-input, .crd-select, .crd-textarea {
    width:100%; border:1.5px solid var(--gray-200); border-radius:var(--radius);
    padding:9px 12px; font-size:.88rem; outline:none;
}
.crd-input:focus, .crd-select:focus, .crd-textarea:focus { border-color:var(--red); }
.crd-checkbox-grid { display:flex; flex-wrap:wrap; gap:10px; }
.crd-checkbox-grid label { display:flex; align-items:center; gap:6px; font-size:.85rem; border:1.5px solid var(--gray-200); padding:7px 12px; border-radius:var(--radius); cursor:pointer; }
.crd-checkbox-grid input:checked + span, .crd-checkbox-grid label:has(input:checked) { border-color:var(--red); color:var(--red); }

.btn-crd-submit { background:var(--red); border:1.5px solid var(--red); color:#fff; padding:11px 24px; border-radius:var(--radius); font-weight:700; font-size:.88rem; cursor:pointer; }
.btn-crd-submit:hover { background:var(--red-dk); }
.btn-crd-secondary { background:#fff; border:1.5px solid var(--black); color:var(--black); padding:9px 18px; border-radius:var(--radius); font-weight:600; font-size:.82rem; cursor:pointer; text-decoration:none; display:inline-block; }
.btn-crd-secondary:hover { background:var(--gray-100); }

.crd-status-box { padding:16px 18px; border-radius:var(--radius); margin-bottom:14px; }
.crd-status-paid { background:#e8f8ef; border:1.5px solid #bbf7d0; }
.crd-status-pending { background:#fffbeb; border:1.5px solid #fde68a; }
.crd-link-box { display:flex; gap:8px; margin-top:10px; }
.crd-link-box input { flex:1; font-size:.8rem; padding:8px 10px; border:1.5px solid var(--gray-200); border-radius:var(--radius); background:#f9f9f9; }
.crd-link-box button { padding:8px 14px; border-radius:var(--radius); border:1.5px solid var(--black); background:#fff; cursor:pointer; font-size:.8rem; }
</style>

<div class="crd-header">
    <div>
        <a href="<?= BASE_URL ?>/admin/customization-requests" class="crd-back"><i class="fas fa-arrow-left"></i> Back to list</a>
        <h2 class="mt-1">Request #<?= $request['id'] ?> — <?= htmlspecialchars($request['full_name']) ?></h2>
    </div>
</div>

<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success mb-3"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
<?php endif; ?>
<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger mb-3"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
<?php endif; ?>

<div class="crd-grid">

    <!-- ═══════════ LEFT: Everything the customer submitted ═══════════ -->
    <div>
        <div class="crd-card">
            <h5>Customer Details</h5>
            <div class="crd-row"><span class="crd-row-label">Name</span><span class="crd-row-value"><?= htmlspecialchars($request['full_name']) ?></span></div>
            <div class="crd-row"><span class="crd-row-label">Phone</span><span class="crd-row-value"><?= htmlspecialchars($request['phone_number']) ?></span></div>
            <div class="crd-row"><span class="crd-row-label">Email</span><span class="crd-row-value"><?= htmlspecialchars($request['email'] ?: '—') ?></span></div>
            <div class="crd-row"><span class="crd-row-label">City</span><span class="crd-row-value"><?= htmlspecialchars($request['city'] ?: '—') ?></span></div>
        </div>

        <div class="crd-card">
            <h5>What They Want</h5>
            <div class="crd-row"><span class="crd-row-label">Category</span><span class="crd-row-value"><?= htmlspecialchars($request['category_name'] ?? $request['other_category_text'] ?? '—') ?></span></div>
            <?php if (!empty($request['source_product_name'])): ?>
                <div class="crd-row"><span class="crd-row-label">Launched from</span><span class="crd-row-value"><?= htmlspecialchars($request['source_product_name']) ?></span></div>
            <?php endif; ?>
            <?php if (!empty($request['style_no'])): ?>
                <div class="crd-row"><span class="crd-row-label">Style No.</span><span class="crd-row-value"><?= htmlspecialchars($request['style_no']) ?></span></div>
            <?php endif; ?>
            <div class="crd-row"><span class="crd-row-label">Fabric</span><span class="crd-row-value"><?= htmlspecialchars($request['fabric_preference'] ?: '—') ?></span></div>
            <div class="crd-row"><span class="crd-row-label">Color</span><span class="crd-row-value"><?= htmlspecialchars($request['color_preference'] ?: '—') ?></span></div>
            <div class="crd-row"><span class="crd-row-label">Embroidery</span><span class="crd-row-value"><?= !empty($request['embroidery']) ? ucfirst($request['embroidery']) : '—' ?></span></div>
            <div class="crd-row"><span class="crd-row-label">Print</span><span class="crd-row-value"><?= htmlspecialchars($request['print_preference'] ?: '—') ?></span></div>
            <div class="crd-row"><span class="crd-row-label">Occasion</span><span class="crd-row-value"><?= htmlspecialchars($request['occasion'] ?: '—') ?></span></div>
            <div class="crd-row"><span class="crd-row-label">Budget</span><span class="crd-row-value"><?= !empty($request['budget_range']) ? htmlspecialchars($budgetLabels[$request['budget_range']] ?? $request['budget_range']) : '—' ?></span></div>
            <div class="crd-row"><span class="crd-row-label">Measurements</span><span class="crd-row-value"><?= htmlspecialchars($measurementLabels[$request['measurement_type'] ?? ''] ?? '—') ?></span></div>

            <?php if (!empty($request['reference_link'])): ?>
                <div class="crd-row"><span class="crd-row-label">Reference Link</span>
                    <span class="crd-row-value"><a href="<?= htmlspecialchars($request['reference_link']) ?>" target="_blank">Open ↗</a></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($request['reference_images_decoded'])): ?>
                <div class="crd-ref-imgs">
                    <?php foreach ($request['reference_images_decoded'] as $img): ?>
                        <a href="<?= BASE_URL ?>/public/images/custom-design/<?= htmlspecialchars($img) ?>" target="_blank">
                            <img src="<?= BASE_URL ?>/public/images/custom-design/<?= htmlspecialchars($img) ?>">
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($request['customization_details'])): ?>
                <div class="crd-row" style="display:block;margin-top:10px;">
                    <span class="crd-row-label">Additional Instructions</span>
                    <p style="margin-top:6px;font-size:.85rem;"><?= nl2br(htmlspecialchars($request['customization_details'])) ?></p>
                </div>
            <?php endif; ?>
        </div>

        <div class="crd-card">
            <h5>Delivery Address</h5>
            <?php if (!empty($request['delivery_date'])): ?>
                <div class="crd-row"><span class="crd-row-label">Required by</span><span class="crd-row-value"><?= date('d M Y', strtotime($request['delivery_date'])) ?></span></div>
            <?php endif; ?>
            <div class="crd-row" style="display:block;">
                <p style="margin:0;font-size:.85rem;">
                    <?= htmlspecialchars($request['delivery_address_line1'] ?: '—') ?><br>
                    <?php if (!empty($request['delivery_address_line2'])): ?><?= htmlspecialchars($request['delivery_address_line2']) ?><br><?php endif; ?>
                    <?php if (!empty($request['delivery_landmark'])): ?>Landmark: <?= htmlspecialchars($request['delivery_landmark']) ?><br><?php endif; ?>
                    <?= htmlspecialchars(implode(', ', array_filter([$request['delivery_city'], $request['delivery_state'], $request['delivery_pincode']]))) ?>
                </p>
            </div>
        </div>
    </div>

    <!-- ═══════════ RIGHT: Fulfillment form OR order/payment status ═══════════ -->
    <div>
        <?php if (!$isFulfilled): ?>

            <div class="crd-card">
                <h5>Fulfill This Request</h5>
                <p class="text-muted small mb-3">
                    After calling the customer and finalizing details, create the product and generate the advance payment link here.
                </p>

                <form action="<?= BASE_URL ?>/admin/customization-requests/convert/<?= $request['id'] ?>" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                    <div class="crd-field">
                        <label class="crd-label">Product Name *</label>
                        <input type="text" name="product_name" class="crd-input" required>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="crd-field">
                                <label class="crd-label">Product Code / SKU *</label>
                                <input type="text" name="product_code" class="crd-input" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="crd-field">
                                <label class="crd-label">Style No. *</label>
                                <input type="text" name="style_no" class="crd-input" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="crd-field">
                                <label class="crd-label">Price (₹) *</label>
                                <input type="number" name="product_price" class="crd-input" min="1" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="crd-field">
                                <label class="crd-label">Advance Percentage *</label>
                                <input type="number" name="advance_percentage" class="crd-input" min="1" max="100" value="50" required>
                                <small class="text-muted">Customer pays this % now via payment link.</small>
                            </div>
                        </div>
                    </div>

                    <div class="crd-field">
                        <label class="crd-label">Categories *</label>
                        <div class="crd-checkbox-grid">
                            <?php foreach ($categories as $cat): ?>
                                <label>
                                    <input type="checkbox" name="category_id[]" value="<?= $cat['id'] ?>"
                                           <?= (!empty($request['category_id']) && (int)$request['category_id'] === (int)$cat['id']) ? 'checked' : '' ?>>
                                    <span><?= htmlspecialchars($cat['category_name']) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="crd-field">
                                <label class="crd-label">Brand</label>
                                <select name="brand_id" class="crd-select">
                                    <option value="">— None —</option>
                                    <?php foreach ($brands as $b): ?>
                                        <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="crd-field">
                                <label class="crd-label">Assign Designer *</label>
                                <select name="designed_by" class="crd-select" required>
                                    <option value="">— Select —</option>
                                    <?php foreach ($designers as $d): ?>
                                        <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['first_name'] . ' ' . $d['last_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="crd-field">
                                <label class="crd-label">Size</label>
                                <select name="size_id" class="crd-select">
                                    <option value="">— Not applicable —</option>
                                    <?php foreach ($sizes as $s): ?>
                                        <option value="<?= $s['id'] ?>" <?= (!empty($request['standard_size']) && $request['standard_size'] === $s['size_code']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($s['size_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="crd-field">
                                <label class="crd-label">Stock</label>
                                <input type="number" name="stock" class="crd-input" min="1" value="1">
                            </div>
                        </div>
                    </div>

                    <div class="crd-field">
                        <label class="crd-label">Description</label>
                        <textarea name="product_description" class="crd-textarea" rows="3"><?= htmlspecialchars($request['customization_details'] ?? '') ?></textarea>
                    </div>

                    <div class="crd-field">
                        <label class="crd-label">Product Images</label>
                        <input type="file" name="product_images[]" accept="image/*" multiple class="crd-input">
                    </div>

                    <button type="submit" class="btn-crd-submit w-100">
                        <i class="fas fa-check"></i> Create Product &amp; Generate Payment Link
                    </button>
                </form>
            </div>

        <?php else: ?>

            <div class="crd-card">
                <h5>Fulfilled Product</h5>
                <div class="crd-row"><span class="crd-row-label">Product</span>
                    <span class="crd-row-value"><?= htmlspecialchars($request['fulfilled_product_name']) ?></span>
                </div>
                <a href="<?= BASE_URL ?>/admin/products/edit/<?= $request['fulfilled_product_id'] ?>" class="btn-crd-secondary mt-2">
                    <i class="fas fa-edit"></i> Edit Product
                </a>
            </div>

            <?php if ($order): ?>
                <div class="crd-card">
                    <h5>Order #<?= htmlspecialchars($order['order_number']) ?></h5>
                    <div class="crd-row"><span class="crd-row-label">Total</span><span class="crd-row-value">₹<?= number_format($order['total_amount'], 2) ?></span></div>
                    <div class="crd-row"><span class="crd-row-label">Advance</span><span class="crd-row-value">₹<?= number_format($order['advance_amount'], 2) ?></span></div>
                    <div class="crd-row"><span class="crd-row-label">Balance</span><span class="crd-row-value">₹<?= number_format($order['balance_amount'], 2) ?></span></div>

                    <div class="crd-status-box <?= $order['payment_status'] === 'paid' ? 'crd-status-paid' : 'crd-status-pending' ?>" style="margin-top:14px;">
                        <strong><?= $order['payment_status'] === 'paid' ? '✓ Advance Received' : '⏳ Awaiting Advance Payment' ?></strong>
                        <?php if (!empty($order['razorpay_payment_link_url'])): ?>
                            <div class="crd-link-box">
                                <input type="text" readonly value="<?= htmlspecialchars($order['razorpay_payment_link_url']) ?>" id="paymentLinkInput">
                                <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('paymentLinkInput').value); this.textContent='Copied!'">Copy</button>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($order['payment_status'] === 'paid'): ?>
                        <div class="crd-status-box <?= !empty($order['balance_collected_at']) ? 'crd-status-paid' : 'crd-status-pending' ?>">
                            <strong><?= !empty($order['balance_collected_at']) ? '✓ Balance Collected' : '⏳ Balance Pending (₹' . number_format($order['balance_amount'], 2) . ')' ?></strong>

                            <?php if (empty($order['balance_collected_at']) && (float)$order['balance_amount'] > 0): ?>
                                <div class="mt-2 d-flex gap-2">
                                    <form action="<?= BASE_URL ?>/admin/customization-requests/resend-payment-link/<?= $request['id'] ?>" method="POST">
                                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                        <button type="submit" class="btn-crd-secondary">Send Balance Payment Link</button>
                                    </form>
                                    <form action="<?= BASE_URL ?>/admin/customization-requests/mark-balance-paid/<?= $request['id'] ?>" method="POST"
                                          onsubmit="return confirm('Mark the balance as collected (e.g. via COD)?')">
                                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                        <button type="submit" class="btn-crd-secondary">Mark Collected Manually</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <form action="<?= BASE_URL ?>/admin/customization-requests/resend-payment-link/<?= $request['id'] ?>" method="POST" class="mt-2">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                            <button type="submit" class="btn-crd-secondary">Resend / Regenerate Advance Link</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        <?php endif; ?>
    </div>

</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>
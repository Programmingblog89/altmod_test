<?php 
$pageCss = ['style', 'product'];
ob_start(); 

$totalOnlineDiscount = 0;
foreach ($cart_summary['items'] as $item) {
    $perUnit = (float)($item['online_payment_discount'] ?? 0);
    $totalOnlineDiscount += $perUnit * (int)$item['quantity'];
}
$totalOnlineDiscount = round($totalOnlineDiscount, 2);
?>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/user/cart">Cart</a></li>
                    <li class="breadcrumb-item active">Checkout</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-3">Checkout</h2>
            <div class="checkout-steps">
                <div class="step active">
                    <div class="step-number">1</div>
                    <div class="step-text">Shipping Details</div>
                </div>
                <div class="step-line"></div>
                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-text">Payment</div>
                </div>
                <div class="step-line"></div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-text">Confirmation</div>
                </div>
            </div>
        </div>
    </div>

    <form action="<?= BASE_URL ?>/user/checkout/process" method="POST" id="checkoutForm">
        <input type="hidden" name="csrf_token"            value="<?= $csrf_token ?>">
        <input type="hidden" name="selected_address_id"   id="selectedAddressId"  value="">
        <input type="hidden" name="full_name"             id="hiddenFullName"      value="">
        <input type="hidden" name="email"                 id="hiddenEmail"         value="<?= htmlspecialchars($user['email'] ?? '') ?>">
        <input type="hidden" name="phone"                 id="hiddenPhone"         value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
        <input type="hidden" name="address_line1"         id="hiddenAddressLine1"  value="">
        <input type="hidden" name="address_line2"         id="hiddenAddressLine2"  value="">
        <input type="hidden" name="city"                  id="hiddenCity"          value="">
        <input type="hidden" name="state"                 id="hiddenState"         value="">
        <input type="hidden" name="pincode"               id="hiddenPincode"       value="">
        <input type="hidden" name="country"               value="India">
        <input type="hidden" name="donation_amount"       id="hiddenDonation"      value="0">
        <!-- Online payment discount sent to backend -->
        <input type="hidden" name="online_payment_discount" id="hiddenOnlineDiscount" value="0">

        <div class="row">
            <!-- ── LEFT COLUMN ──────────────────────────────────── -->
            <div class="col-lg-8">

                <!-- SAVED ADDRESSES -->
                <div class="card shadow-sm mb-4" id="savedAddressesCard">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-geo-alt"></i> Select Delivery Address</h5>
                        <button type="button" class="btn btn-sm btn-outline-dark" id="toggleAddNewAddress">
                            <i class="bi bi-plus-circle me-1"></i> Add New Address
                        </button>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($addresses)): ?>
                        <div class="row g-3" id="addressCardsList">
                            <?php foreach ($addresses as $addr): ?>
                            <div class="col-md-6">
                                <div class="address-card <?= $addr['is_default'] ? 'selected' : '' ?>"
                                     data-address-id="<?= $addr['id'] ?>"
                                     data-full-name="<?= htmlspecialchars($user['name'] ?? '') ?>"
                                     data-address-line1="<?= htmlspecialchars($addr['address_line1']) ?>"
                                     data-address-line2="<?= htmlspecialchars($addr['address_line2'] ?? '') ?>"
                                     data-city="<?= htmlspecialchars($addr['city']) ?>"
                                     data-state="<?= htmlspecialchars($addr['state']) ?>"
                                     data-pincode="<?= htmlspecialchars($addr['pincode']) ?>"
                                     onclick="selectAddress(this)">
                                    <div class="address-card-check"><i class="bi bi-check-circle-fill"></i></div>
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <span class="badge bg-<?= $addr['address_type'] === 'home' ? 'success' : ($addr['address_type'] === 'work' ? 'dark' : 'secondary') ?> me-1">
                                                <?= ucfirst($addr['address_type'] ?? 'other') ?>
                                            </span>
                                            <?php if ($addr['is_default']): ?>
                                                <span class="badge bg-warning text-dark">Default</span>
                                            <?php endif; ?>
                                        </div>
                                        <a href="<?= BASE_URL ?>/user/addresses/edit/<?= $addr['id'] ?>"
                                           class="btn btn-sm btn-light py-0 px-1"
                                           onclick="event.stopPropagation()" title="Edit">
                                            <i class="bi bi-pencil small"></i>
                                        </a>
                                    </div>
                                    <p class="mb-1 fw-semibold small"><?= htmlspecialchars($user['name'] ?? '') ?></p>
                                    <p class="mb-1 small text-muted"><?= htmlspecialchars($addr['address_line1']) ?></p>
                                    <?php if (!empty($addr['address_line2'])): ?>
                                        <p class="mb-1 small text-muted"><?= htmlspecialchars($addr['address_line2']) ?></p>
                                    <?php endif; ?>
                                    <p class="mb-0 small text-muted">
                                        <?= htmlspecialchars($addr['city']) ?>,
                                        <?= htmlspecialchars($addr['state']) ?> — <?= htmlspecialchars($addr['pincode']) ?>
                                    </p>
                                    <?php if (!empty($addr['landmark'])): ?>
                                        <p class="mb-0 small text-muted">Near: <?= htmlspecialchars($addr['landmark']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Contact override -->
                        <div class="mt-4 pt-3 border-top" id="contactOverride">
                            <p class="fw-semibold mb-2 small text-muted text-uppercase">Confirm contact details</p>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label small">Email <span class="text-danger">*</span></label>
                                    <input type="email" id="visibleEmail" class="form-control form-control-sm"
                                           value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small">Phone <span class="text-danger">*</span></label>
                                    <input type="tel" id="visiblePhone" class="form-control form-control-sm"
                                           value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                                           maxlength="10" required>
                                </div>
                            </div>
                        </div>

                        <?php else: ?>
                        <div class="text-center py-4" id="noAddressMsg">
                            <i class="bi bi-geo-alt display-4 text-muted mb-3 d-block"></i>
                            <p class="text-muted">No saved addresses. Add one below.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- INLINE ADD ADDRESS -->
                <div class="card shadow-sm mb-4" id="addAddressCard" style="display:none;">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Add New Address</h5>
                        <?php if (!empty($addresses)): ?>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="cancelAddAddress">
                            <i class="bi bi-x me-1"></i> Cancel
                        </button>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small">Address Line 1 <span class="text-danger">*</span></label>
                                <input type="text" id="newAddressLine1" class="form-control" placeholder="House No., Building Name">
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Address Line 2</label>
                                <input type="text" id="newAddressLine2" class="form-control" placeholder="Road Name, Area, Colony">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small">City <span class="text-danger">*</span></label>
                                <input type="text" id="newCity" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small">State <span class="text-danger">*</span></label>
                                <select id="newState" class="form-select">
                                    <option value="">Select State</option>
                                    <?php
                                    $states = ['Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh',
                                               'Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka',
                                               'Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya',
                                               'Mizoram','Nagaland','Odisha','Punjab','Rajasthan','Sikkim',
                                               'Tamil Nadu','Telangana','Tripura','Uttar Pradesh','Uttarakhand',
                                               'West Bengal','Delhi','Jammu and Kashmir','Ladakh',
                                               'Chandigarh','Puducherry'];
                                    foreach ($states as $s): ?>
                                    <option value="<?= $s ?>"><?= $s ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small">Pincode <span class="text-danger">*</span></label>
                                <input type="text" id="newPincode" class="form-control" placeholder="6-digit pincode" maxlength="6">
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Landmark (Optional)</label>
                                <input type="text" id="newLandmark" class="form-control" placeholder="Nearby landmark">
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Address Type</label>
                                <div class="btn-group" role="group">
                                    <input type="radio" class="btn-check" name="new_address_type" id="newHome" value="home" checked>
                                    <label class="btn btn-outline-dark btn-sm" for="newHome"><i class="bi bi-house me-1"></i>Home</label>
                                    <input type="radio" class="btn-check" name="new_address_type" id="newWork" value="work">
                                    <label class="btn btn-outline-dark btn-sm" for="newWork"><i class="bi bi-briefcase me-1"></i>Work</label>
                                    <input type="radio" class="btn-check" name="new_address_type" id="newOther" value="other">
                                    <label class="btn btn-outline-dark btn-sm" for="newOther"><i class="bi bi-geo-alt me-1"></i>Other</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label class="form-label small">Email <span class="text-danger">*</span></label>
                                        <input type="email" id="newEmail" class="form-control"
                                               value="<?= htmlspecialchars($user['email'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small">Phone <span class="text-danger">*</span></label>
                                        <input type="tel" id="newPhone" class="form-control"
                                               value="<?= htmlspecialchars($user['phone'] ?? '') ?>" maxlength="10">
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="newIsDefault">
                                    <label class="form-check-label small" for="newIsDefault">Save as default address</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="button" class="btn btn-dark" id="saveAndUseAddress">
                                    <i class="bi bi-check-circle me-1"></i> Save & Use This Address
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PAYMENT METHOD -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-credit-card"></i> Payment Method</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check payment-option mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked>
                            <label class="form-check-label w-100" for="cod">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-cash-coin text-success fs-4 me-3"></i>
                                    <div>
                                        <strong>Cash on Delivery</strong>
                                        <p class="mb-0 text-muted small">Pay when you receive</p>
                                    </div>
                                </div>
                            </label>
                        </div>
                        <div class="form-check payment-option mb-0">
                            <input class="form-check-input" type="radio" name="payment_method" id="online" value="online">
                            <label class="form-check-label w-100" for="online">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-credit-card text-primary fs-4 me-3"></i>
                                    <div>
                                        <strong>Online Payment</strong>
                                        <p class="mb-0 text-muted small">UPI, Cards, Netbanking</p>
                                        <?php if ($totalOnlineDiscount > 0): ?>
                                        <p class="mb-0 mt-1">
                                            <span class="badge online-discount-badge">
                                                <i class="bi bi-tag-fill me-1"></i>
                                                Save extra ₹<?= number_format($totalOnlineDiscount, 2) ?> on this order!
                                            </span>
                                        </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </label>
                        </div>
                        <?php if (isset($_SESSION['errors']['payment_method'])): ?>
                            <div class="text-danger small mt-2"><?= $_SESSION['errors']['payment_method'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- ── DESIGNER DONATION ──────────────────────────── -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-heart-fill text-danger fs-5"></i>
                            <div>
                                <h6 class="mb-0 fw-semibold">Help Build the Future of Fashion</h6>
                                <small class="text-muted">Your optional donation supports new designers and helps them bring their creativity to the world.</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="donation-boxes d-flex flex-wrap gap-3 mb-3">

                            <div class="donation-box" data-amount="50" onclick="selectDonation(this, 50)">
                                <span class="donation-amount">₹50</span>
                                <span class="donation-label">Tip</span>
                            </div>

                            <div class="donation-box" data-amount="100" onclick="selectDonation(this, 100)">
                                <span class="donation-amount">₹100</span>
                                <span class="donation-label">Support</span>
                            </div>

                            <div class="donation-box" data-amount="150" onclick="selectDonation(this, 150)">
                                <span class="donation-amount">₹150</span>
                                <span class="donation-label">Champion</span>
                            </div>

                            <div class="donation-box" data-amount="other" id="donationBoxOther"
                                 onclick="selectDonation(this, 'other')">
                                <span class="donation-amount" style="font-size:13px;">Custom</span>
                                <span class="donation-label">Amount</span>
                            </div>

                            <div class="donation-box selected" data-amount="0" onclick="selectDonation(this, 0)">
                                <i class="bi bi-x-lg donation-amount" style="font-size:16px;"></i>
                                <span class="donation-label">No thanks</span>
                            </div>

                        </div>

                        <!-- Custom amount input -->
                        <div class="dontationCustomWrap" id="donationCustomWrap" class="d-none mb-3">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text fw-semibold rupees_symbol_donation_span">&nbsp;&nbsp;₹</span>
                                <input type="number" id="donationCustomInput" class="form-control dontation_input"
                                       placeholder="Enter amount (max ₹10,000)" min="1" max="10000">
                                <button class="btn btn-dark btn-sm dontation_submit_btn" id="btnApplyCustomDonation" type="button">
                                    Apply
                                </button>
                            </div>
                            <div id="donationCustomError" class="text-danger small mt-1"></div>
                        </div>

                        <div id="donationSuccessMsg" class="alert alert-dark py-2 px-3 small mb-0 d-none">
                            <i class="bi bi-heart-fill text-danger me-1"></i>
                            <span id="donationSuccessText"></span>
                        </div>
                    </div>
                </div>
                <!-- ── END DONATION ───────────────────────────────── -->

            </div>

            <!-- ── RIGHT COLUMN: Order Summary ──────────────────── -->
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">

                        <!-- Selected address pill -->
                        <div id="selectedAddressPill" class="border d-none mb-3 py-2 px-3">
                            <p class="mb-0 small fw-semibold">
                                <i class="bi bi-geo-alt-fill text-success me-1"></i>
                                <span id="pillAddressText">—</span>
                            </p>
                        </div>

                        <!-- Items -->
                        <div class="order-items mb-3">
                            <?php foreach ($cart_summary['items'] as $item): ?>
                            <div class="d-flex mb-3 pb-3 border-bottom">
                                <img src="<?= BASE_URL ?>/public/images/products/<?= $item['product_image'] ?? 'no-image.png' ?>"
                                     alt="<?= htmlspecialchars($item['product_name']) ?>"
                                     class="rounded me-2" style="width:60px;height:60px;object-fit:cover;">
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 small"><?= htmlspecialchars($item['product_name']) ?></h6>
                                    <?php if (!empty($item['size_code'])): ?>
                                        <small class="text-muted">Size: <?= $item['size_code'] ?></small>
                                    <?php endif; ?>
                                    <div class="d-flex justify-content-between mt-1">
                                        <span class="small text-muted">Qty: <?= $item['quantity'] ?></span>
                                        <span class="small fw-bold">₹<?= number_format($item['item_total'], 2) ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Price breakdown -->
                        <div class="price-breakdown">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal (<?= $cart_summary['total_items'] ?> items)</span>
                                <span>₹<?= number_format($cart_summary['subtotal'], 2) ?></span>
                            </div>

                            <?php if ($cart_summary['total_savings'] > 0): ?>
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span><i class="bi bi-tag-fill"></i> Discount</span>
                                <span>-₹<?= number_format($cart_summary['total_savings'], 2) ?></span>
                            </div>
                            <?php endif; ?>

                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping</span>
                                <span><?= $cart_summary['shipping_charge'] == 0
                                    ? '<span class="text-success fw-bold">FREE</span>'
                                    : '₹' . number_format($cart_summary['shipping_charge'], 2) ?></span>
                            </div>

                            <!-- Online payment discount row — shown only when online is selected -->
                            <div class="d-flex justify-content-between mb-2 text-success d-none" id="summaryOnlineDiscountRow">
                                <span>
                                    <i class="bi bi-lightning-charge-fill"></i> Online Discount
                                </span>
                                <span class="fw-bold" id="summaryOnlineDiscountAmt">
                                    -₹<?= number_format($totalOnlineDiscount, 2) ?>
                                </span>
                            </div>

                            <!-- Donation row — shown only when donation > 0 -->
                            <div class="d-flex justify-content-between mb-2 d-none" id="summaryDonationRow">
                                <span><i class="bi bi-heart-fill text-danger me-1"></i>Designer Tip</span>
                                <span class="fw-bold text-danger" id="summaryDonationAmt">₹0.00</span>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="h5 mb-0">Total</span>
                                <span class="h5 mb-0 text-dark" id="summaryTotal">
                                    ₹<?= number_format($cart_summary['total'], 2) ?>
                                </span>
                            </div>

                            <!-- Online payment savings callout — shown when online selected -->
                            <?php if ($totalOnlineDiscount > 0): ?>
                            <div class="online-saving-callout d-none mb-3" id="onlineSavingCallout">
                                <i class="bi bi-shield-check me-1"></i>
                                You save <strong>₹<?= number_format($totalOnlineDiscount, 2) ?></strong> by paying online!
                            </div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-dark w-100 btn-lg" id="placeOrderBtn">
                            <i class="bi bi-check-circle me-2"></i>Place Order
                        </button>
                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <i class="bi bi-shield-check"></i> Your payment info is safe with us
                            </small>
                        </div>
                        <div class="text-center mt-2">
                            <a href="<?= BASE_URL ?>/user/cart" class="text-decoration-none small">
                                <i class="bi bi-arrow-left"></i> Back to Cart
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
/* ── Steps ──────────────────────────────────────────── */
.checkout-steps { display:flex; align-items:center; justify-content:center; margin:30px 0; }
.step { display:flex; flex-direction:column; align-items:center; }
.step-number {
    width:40px; height:40px; border-radius:50%; background:#e9ecef;
    display:flex; align-items:center; justify-content:center;
    font-weight:bold; color:#6c757d; margin-bottom:10px;
}
.step.active .step-number { background:#000; color:#fff; }
.step-text { font-size:14px; color:#6c757d; }
.step.active .step-text { color:#000; font-weight:600; }
.step-line { width:100px; height:2px; background:#e9ecef; margin:0 10px 30px; }

/* ── Address cards ──────────────────────────────────── */
.address-card {
    border:2px solid #e9ecef; border-radius:10px;
    padding:16px; cursor:pointer; position:relative;
    transition:border-color .2s, box-shadow .2s; height:100%; background:#fff;
}
.address-card:hover { border-color:#adb5bd; }
.address-card.selected { border-color:#000; box-shadow:0 0 0 1px #000; background:#fafafa; }
.address-card-check { position:absolute; top:10px; right:10px; font-size:18px; color:#ccc; transition:color .2s; }
.address-card.selected .address-card-check { color:#000; }

/* ── Payment options ────────────────────────────────── */
.payment-option { border:2px solid #e9ecef; padding:15px; border-radius:8px; cursor:pointer; transition:border-color .2s; }
.payment-option:has(input:checked) { border-color:#000; background:#fafafa; }

/* ── Online discount badge (inside payment option label) */
.online-discount-badge {
    background: linear-gradient(135deg, #198754, #20c997);
    color: #fff;
    font-size: 11px;
    padding: 3px 8px;
    border-radius: 20px;
    font-weight: 600;
    letter-spacing: 0.2px;
}

/* ── Online saving callout (inside order summary) */
.online-saving-callout {
    background: #f0fdf4;
    border: 1.5px solid #86efac;
    border-radius: 6px;
    padding: 8px 12px;
    font-size: 13px;
    color: #166534;
    text-align: center;
}

/* ── Order items ────────────────────────────────────── */
.order-items { max-height:280px; overflow-y:auto; }
.order-items::-webkit-scrollbar { width:5px; }
.order-items::-webkit-scrollbar-thumb { background:#dee2e6; border-radius:3px; }

/* ── Donation boxes ─────────────────────────────────── */
.donation-boxes { user-select:none; }
.donation-box {
    display:flex; flex-direction:column; align-items:center; justify-content:center;
    width:82px; height:74px; border:2px solid #dee2e6; border-radius:12px;
    cursor:pointer; transition:border-color .2s, background .2s, transform .15s, box-shadow .2s;
    background:#fff; padding:6px 4px;
}
.donation-box:hover { border-color:#adb5bd; background:#f8f9fa; transform:translateY(-2px); box-shadow:0 4px 12px rgba(0,0,0,.08); }
.donation-box.selected { border-color:#dc3545; background:#fff5f5; box-shadow:0 0 0 1px #dc3545, 0 4px 12px rgba(220,53,69,.15); transform:translateY(-2px); }
.donation-amount { font-size:15px; font-weight:700; color:#212529; line-height:1.2; }
.donation-box.selected .donation-amount { color:#dc3545; }
.donation-label { font-size:10px; color:#6c757d; margin-top:3px; text-transform:uppercase; letter-spacing:.5px; }
.donation-box.selected .donation-label { color:#dc3545; }
</style>

<?php
unset($_SESSION['errors'], $_SESSION['old_input']);
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/app.php';
?>

<script>
// ── PHP → JS constants ────────────────────────────────────────────────────
var BASE_SUBTOTAL         = <?= (float)$cart_summary['subtotal'] ?>;
var BASE_SHIPPING         = <?= (float)$cart_summary['shipping_charge'] ?>;
var BASE_TOTAL            = <?= (float)$cart_summary['total'] ?>;   // subtotal + shipping (no discounts)
var ONLINE_DISCOUNT       = <?= (float)$totalOnlineDiscount ?>;     // extra ₹ off for online payment

// Current state
var currentDonation       = 0;
var onlinePaymentSelected = false;

$(document).ready(function () {

    /* ── Pre-select default / first address ────────────── */
    var $cards = $('.address-card');
    if ($cards.length) {
        var $default = $cards.filter('.selected');
        if (!$default.length) $default = $cards.first();
        $default.addClass('selected');
        fillHiddenFields($default[0]);
        updatePill($default[0]);
    } else {
        showAddForm();
    }

    /* ── Select address card ───────────────────────────── */
    window.selectAddress = function (el) {
        $('.address-card').removeClass('selected');
        $(el).addClass('selected');
        fillHiddenFields(el);
        updatePill(el);
        hideAddForm();
    };

    function fillHiddenFields(el) {
        var $el = $(el);
        $('#selectedAddressId').val($el.data('address-id'));
        $('#hiddenFullName').val($el.data('full-name'));
        $('#hiddenAddressLine1').val($el.data('address-line1'));
        $('#hiddenAddressLine2').val($el.data('address-line2'));
        $('#hiddenCity').val($el.data('city'));
        $('#hiddenState').val($el.data('state'));
        $('#hiddenPincode').val($el.data('pincode'));
    }

    function updatePill(el) {
        var $el  = $(el);
        var text = $el.data('city') + ', ' + $el.data('state') + ' — ' + $el.data('pincode');
        $('#pillAddressText').text(text);
        $('#selectedAddressPill').removeClass('d-none');
    }

    /* ── Contact sync ──────────────────────────────────── */
    $('#visibleEmail').on('input', function () { $('#hiddenEmail').val($(this).val()); });
    $('#visiblePhone').on('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
        $('#hiddenPhone').val($(this).val());
    });
    $('#hiddenEmail').val($('#visibleEmail').val());
    $('#hiddenPhone').val($('#visiblePhone').val());

    /* ── Payment method change → update summary ────────── */
    $('input[name="payment_method"]').on('change', function () {
        onlinePaymentSelected = (this.value === 'online');
        recalcTotal();
    });

    /* ── Toggle add-address form ───────────────────────── */
    $('#toggleAddNewAddress').on('click', function () {
        $('#addAddressCard').is(':visible') ? hideAddForm() : showAddForm();
    });
    $('#cancelAddAddress').on('click', hideAddForm);

    function showAddForm() {
        $('#addAddressCard').slideDown(250);
        $('#toggleAddNewAddress').html('<i class="bi bi-x me-1"></i> Cancel');
    }
    function hideAddForm() {
        $('#addAddressCard').slideUp(200);
        $('#toggleAddNewAddress').html('<i class="bi bi-plus-circle me-1"></i> Add New Address');
    }

    /* ── Input filters ─────────────────────────────────── */
    $('#newPincode').on('input', function () { this.value = this.value.replace(/[^0-9]/g,'').slice(0,6); });
    $('#newPhone').on('input',   function () { this.value = this.value.replace(/[^0-9]/g,'').slice(0,10); });

    /* ── Save & Use new address (AJAX) ────────────────── */
    $('#saveAndUseAddress').on('click', function () {
        var addressLine1 = $('#newAddressLine1').val().trim();
        var city         = $('#newCity').val().trim();
        var state        = $('#newState').val();
        var pincode      = $('#newPincode').val().trim();
        var email        = $('#newEmail').val().trim();
        var phone        = $('#newPhone').val().trim();

        if (!addressLine1)                    { alert('Address Line 1 is required'); return; }
        if (!city)                            { alert('City is required');            return; }
        if (!state)                           { alert('Please select a state');       return; }
        if (!/^\d{6}$/.test(pincode))         { alert('Enter a valid 6-digit pincode'); return; }
        if (!/\S+@\S+\.\S+/.test(email))      { alert('Enter a valid email address');  return; }
        if (!/^\d{10}$/.test(phone))          { alert('Enter a valid 10-digit phone'); return; }

        var $btn = $(this);
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');

        $.ajax({
            url:      '<?= BASE_URL ?>/user/addresses/store-ajax',
            method:   'POST',
            dataType: 'json',
            data: {
                csrf_token:    '<?= $csrf_token ?>',
                address_line1: addressLine1,
                address_line2: $('#newAddressLine2').val().trim(),
                city:          city,
                state:         state,
                pincode:       pincode,
                landmark:      $('#newLandmark').val().trim(),
                address_type:  $('input[name="new_address_type"]:checked').val(),
                is_default:    $('#newIsDefault').is(':checked') ? 1 : 0,
            },
            success: function (res) {
                if (res.success) {
                    var newCard = buildAddressCard(res.address, '<?= htmlspecialchars($user['name'] ?? '') ?>');
                    if ($('#addressCardsList').length) {
                        $('#noAddressMsg').hide();
                        $('#addressCardsList').append(newCard);
                    } else {
                        $('#savedAddressesCard .card-body').prepend(
                            '<div class="row g-3" id="addressCardsList">' + newCard + '</div>'
                        );
                    }
                    var $newCard = $('#addr-' + res.address.id);
                    $('.address-card').removeClass('selected');
                    $newCard.addClass('selected');
                    fillHiddenFieldsDirect(res.address, '<?= htmlspecialchars($user['name'] ?? '') ?>');
                    updatePillDirect(res.address);
                    $('#hiddenEmail').val(email);
                    $('#hiddenPhone').val(phone);
                    hideAddForm();
                    $('#newAddressLine1,#newAddressLine2,#newCity,#newPincode,#newLandmark').val('');
                    $('#newState').val('');
                    $('#newIsDefault').prop('checked', false);
                    $('input[name="new_address_type"][value="home"]').prop('checked', true);
                } else {
                    alert(res.message || 'Failed to save address');
                }
            },
            error: function () { alert('Error saving address.'); },
            complete: function () {
                $btn.prop('disabled', false).html('<i class="bi bi-check-circle me-1"></i> Save & Use This Address');
            }
        });
    });

    /* ================================================================
       DONATION — updates hidden field + recalculates total
    ================================================================ */
    window.selectDonation = function (el, amount) {
        $('.donation-box').removeClass('selected');
        $(el).addClass('selected');

        if (amount === 'other') {
            $('#donationCustomWrap').removeClass('d-none');
            $('#donationCustomInput').focus();
            return;
        }
        $('#donationCustomWrap').addClass('d-none');
        $('#donationCustomError').text('');
        applyDonation(parseFloat(amount));
    };

    $('#btnApplyCustomDonation').on('click', applyCustomDonation);
    $('#donationCustomInput').on('keydown', function (e) {
        if (e.key === 'Enter') applyCustomDonation();
    });

    function applyCustomDonation() {
        var val = parseFloat($('#donationCustomInput').val());
        $('#donationCustomError').text('');
        if (!val || val < 1)  { $('#donationCustomError').text('Enter a valid amount (min ₹1)');  return; }
        if (val > 10000)      { $('#donationCustomError').text('Maximum donation is ₹10,000');    return; }
        applyDonation(val);
    }

    function applyDonation(amount) {
        currentDonation = amount;
        $('#hiddenDonation').val(amount);

        if (amount > 0) {
            $('#summaryDonationAmt').text('₹' + fmt(amount));
            $('#summaryDonationRow').removeClass('d-none');
            $('#donationSuccessText').text('Thank you! ₹' + fmt(amount) + ' added for the designer.');
            $('#donationSuccessMsg').removeClass('d-none');
        } else {
            $('#summaryDonationRow').addClass('d-none');
            $('#donationSuccessMsg').addClass('d-none');
        }

        recalcTotal();
    }

    /* ================================================================
       RECALCULATE TOTAL
       Formula:
         base = subtotal + shipping
         if online selected → subtract ONLINE_DISCOUNT
         always add donation
    ================================================================ */
    function recalcTotal() {
        var discount = onlinePaymentSelected ? ONLINE_DISCOUNT : 0;
        var newTotal = BASE_TOTAL - discount + currentDonation;

        // Update the hidden field for backend
        $('#hiddenOnlineDiscount').val(discount);

        // Show / hide the online discount row in summary
        if (onlinePaymentSelected && ONLINE_DISCOUNT > 0) {
            $('#summaryOnlineDiscountRow').removeClass('d-none');
            $('#onlineSavingCallout').removeClass('d-none');
        } else {
            $('#summaryOnlineDiscountRow').addClass('d-none');
            $('#onlineSavingCallout').addClass('d-none');
        }

        $('#summaryTotal').text('₹' + fmt(newTotal));
    }

    /* ── Form submit validation ────────────────────────── */
    $('#checkoutForm').on('submit', function (e) {
        if ($('#addAddressCard').is(':visible') && !$('#selectedAddressId').val()) {
            e.preventDefault();
            alert('Please save and select an address before placing the order.');
            return false;
        }
        if (!$('#selectedAddressId').val()) {
            e.preventDefault();
            alert('Please select a delivery address.');
            return false;
        }
        var email = $('#hiddenEmail').val().trim();
        var phone = $('#hiddenPhone').val().trim();
        if (!email || !/\S+@\S+\.\S+/.test(email)) {
            e.preventDefault(); alert('Please enter a valid email address.'); return false;
        }
        if (!/^\d{10}$/.test(phone)) {
            e.preventDefault(); alert('Please enter a valid 10-digit phone number.'); return false;
        }
        $(this).find('#placeOrderBtn').prop('disabled', true)
               .html('<span class="spinner-border spinner-border-sm me-2"></span>Processing...');
    });

    /* ── Address card builder ──────────────────────────── */
    function buildAddressCard(addr, userName) {
        var typeBadge = addr.address_type === 'home' ? 'success' : (addr.address_type === 'work' ? 'dark' : 'secondary');
        var line2     = addr.address_line2 ? '<p class="mb-1 small text-muted">' + esc(addr.address_line2) + '</p>' : '';
        var landmark  = addr.landmark      ? '<p class="mb-0 small text-muted">Near: ' + esc(addr.landmark) + '</p>' : '';
        var defBadge  = addr.is_default    ? '<span class="badge bg-warning text-dark">Default</span>' : '';
        return '<div class="col-md-6">'
             + '<div class="address-card" id="addr-' + addr.id + '"'
             + ' data-address-id="'    + addr.id               + '"'
             + ' data-full-name="'     + esc(userName)         + '"'
             + ' data-address-line1="' + esc(addr.address_line1)    + '"'
             + ' data-address-line2="' + esc(addr.address_line2||'') + '"'
             + ' data-city="'          + esc(addr.city)        + '"'
             + ' data-state="'         + esc(addr.state)       + '"'
             + ' data-pincode="'       + esc(addr.pincode)     + '"'
             + ' onclick="selectAddress(this)">'
             + '<div class="address-card-check"><i class="bi bi-check-circle-fill"></i></div>'
             + '<div class="d-flex justify-content-between align-items-start mb-2">'
             + '<div><span class="badge bg-' + typeBadge + ' me-1">' + ucf(addr.address_type) + '</span>' + defBadge + '</div>'
             + '<a href="<?= BASE_URL ?>/user/addresses/edit/' + addr.id + '" class="btn btn-sm btn-light py-0 px-1" onclick="event.stopPropagation()"><i class="bi bi-pencil small"></i></a>'
             + '</div>'
             + '<p class="mb-1 fw-semibold small">' + esc(userName) + '</p>'
             + '<p class="mb-1 small text-muted">' + esc(addr.address_line1) + '</p>'
             + line2
             + '<p class="mb-0 small text-muted">' + esc(addr.city) + ', ' + esc(addr.state) + ' — ' + esc(addr.pincode) + '</p>'
             + landmark
             + '</div></div>';
    }

    function fillHiddenFieldsDirect(addr, userName) {
        $('#selectedAddressId').val(addr.id);
        $('#hiddenFullName').val(userName);
        $('#hiddenAddressLine1').val(addr.address_line1);
        $('#hiddenAddressLine2').val(addr.address_line2 || '');
        $('#hiddenCity').val(addr.city);
        $('#hiddenState').val(addr.state);
        $('#hiddenPincode').val(addr.pincode);
    }

    function updatePillDirect(addr) {
        $('#pillAddressText').text(addr.city + ', ' + addr.state + ' — ' + addr.pincode);
        $('#selectedAddressPill').removeClass('d-none');
    }

    function esc(str)  { return String(str||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
    function ucf(str)  { return str ? str.charAt(0).toUpperCase() + str.slice(1) : ''; }
    function fmt(n)    { return parseFloat(n).toFixed(2); }
});
</script>
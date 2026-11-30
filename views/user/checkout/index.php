<?php 
$pageCss = ['style', 'product', 'checkout'];
ob_start(); 
?>

<div class="cart-container py-5">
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
        <!-- Online payment discount sent to backend (server recomputes independently anyway) -->
        <input type="hidden" name="online_payment_discount" id="hiddenOnlineDiscount" value="0">

        <div class="row">
            <!-- ── LEFT COLUMN ──────────────────────────────────── -->
            <div class="col-lg-8">

                <!-- SAVED ADDRESSES -->
                <div class="checkout-card" id="savedAddressesCard">
                    <div class="checkout-card-header">
                        <h5><i class="bi bi-geo-alt"></i> Select Delivery Address</h5>
                        <button type="button" class="checkout-btn checkout-btn-outline checkout-btn-sm" id="toggleAddNewAddress">
                            <i class="bi bi-plus-circle"></i> Add New Address
                        </button>
                    </div>
                    <div class="checkout-card-body">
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
                                    <div class="address-card-check"></div>
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <span class="checkout-badge type-<?= $addr['address_type'] ?: 'other' ?> me-1">
                                                <?= ucfirst($addr['address_type'] ?? 'other') ?>
                                            </span>
                                            <?php if ($addr['is_default']): ?>
                                                <span class="checkout-badge type-default">Default</span>
                                            <?php endif; ?>
                                        </div>
                                        <a href="<?= BASE_URL ?>/user/addresses/edit/<?= $addr['id'] ?>"
                                           class="checkout-icon-btn"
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
                                    <label class="checkout-form-label">Email <span class="req">*</span></label>
                                    <input type="email" id="visibleEmail" class="checkout-form-control"
                                           value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="checkout-form-label">Phone <span class="req">*</span></label>
                                    <input type="tel" id="visiblePhone" class="checkout-form-control"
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
                <div class="checkout-card" id="addAddressCard" style="display:none;">
                    <div class="checkout-card-header">
                        <h5><i class="bi bi-plus-circle"></i> Add New Address</h5>
                        <?php if (!empty($addresses)): ?>
                        <button type="button" class="checkout-btn checkout-btn-outline checkout-btn-sm" id="cancelAddAddress">
                            <i class="bi bi-x"></i> Cancel
                        </button>
                        <?php endif; ?>
                    </div>
                    <div class="checkout-card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="checkout-form-label">Address Line 1 <span class="req">*</span></label>
                                <input type="text" id="newAddressLine1" class="checkout-form-control" placeholder="House No., Building Name">
                            </div>
                            <div class="col-12">
                                <label class="checkout-form-label">Address Line 2</label>
                                <input type="text" id="newAddressLine2" class="checkout-form-control" placeholder="Road Name, Area, Colony">
                            </div>
                            <div class="col-md-4">
                                <label class="checkout-form-label">City <span class="req">*</span></label>
                                <input type="text" id="newCity" class="checkout-form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="checkout-form-label">State <span class="req">*</span></label>
                                <select id="newState" class="checkout-form-select">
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
                                <label class="checkout-form-label">Pincode <span class="req">*</span></label>
                                <input type="text" id="newPincode" class="checkout-form-control" placeholder="6-digit pincode" maxlength="6">
                            </div>
                            <div class="col-12">
                                <label class="checkout-form-label">Landmark (Optional)</label>
                                <input type="text" id="newLandmark" class="checkout-form-control" placeholder="Nearby landmark">
                            </div>
                            <div class="col-12">
                                <label class="checkout-form-label">Address Type</label>
                                <div class="checkout-type-toggle">
                                    <label class="checkout-type-option" for="newHome">
                                        <input type="radio" name="new_address_type" id="newHome" value="home" checked>
                                        <i class="bi bi-house"></i> Home
                                    </label>
                                    <label class="checkout-type-option" for="newWork">
                                        <input type="radio" name="new_address_type" id="newWork" value="work">
                                        <i class="bi bi-briefcase"></i> Work
                                    </label>
                                    <label class="checkout-type-option" for="newOther">
                                        <input type="radio" name="new_address_type" id="newOther" value="other">
                                        <i class="bi bi-geo-alt"></i> Other
                                    </label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label class="checkout-form-label">Email <span class="req">*</span></label>
                                        <input type="email" id="newEmail" class="checkout-form-control"
                                               value="<?= htmlspecialchars($user['email'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="checkout-form-label">Phone <span class="req">*</span></label>
                                        <input type="tel" id="newPhone" class="checkout-form-control"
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
                                <button type="button" class="checkout-btn checkout-btn-dark" id="saveAndUseAddress">
                                    <i class="bi bi-check-circle"></i> Save & Use This Address
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PAYMENT METHOD -->
                <div class="checkout-card">
                    <div class="checkout-card-header">
                        <h5><i class="bi bi-credit-card"></i> Payment Method</h5>
                    </div>
                    <div class="checkout-card-body">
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
                                    <i class="bi bi-credit-card fs-4 me-3" style="color:#eb2627;"></i>
                                    <div>
                                        <strong>Online Payment</strong>
                                        <p class="mb-0 text-muted small">UPI, Cards, Netbanking</p>
                                        <?php if ($prepaidDiscount > 0): ?>
                                        <p class="mb-0 mt-1">
                                            <span class="badge online-discount-badge">
                                                <i class="bi bi-tag-fill me-1"></i>
                                                Save extra ₹<?= number_format($prepaidDiscount, 0) ?> on this order!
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
                <div class="checkout-card">
                    <div class="checkout-card-header" style="justify-content:flex-start;">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-heart-fill" style="color:#eb2627;font-size:1.2rem;"></i>
                            <div>
                                <h6 class="mb-0 fw-semibold">Help Build the Future of Fashion</h6>
                                <small class="text-muted">Your optional donation supports new designers and helps them bring their creativity to the world.</small>
                            </div>
                        </div>
                    </div>
                    <div class="checkout-card-body">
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
                                <button class="checkout-btn checkout-btn-dark checkout-btn-sm dontation_submit_btn" id="btnApplyCustomDonation" type="button">
                                    Apply
                                </button>
                            </div>
                            <div id="donationCustomError" class="text-danger small mt-1"></div>
                        </div>

                        <div id="donationSuccessMsg" class="alert alert-dark py-2 px-3 small mb-0 d-none">
                            <i class="bi bi-heart-fill me-1" style="color:#eb2627;"></i>
                            <span id="donationSuccessText"></span>
                        </div>
                    </div>
                </div>
                <!-- ── END DONATION ───────────────────────────────── -->

            </div>

            <!-- ── RIGHT COLUMN: Order Summary ──────────────────── -->
            <div class="col-lg-4">
                <div class="checkout-summary-card">
                    <div class="checkout-summary-header">
                        <h5>🛍️ Order Summary</h5>
                    </div>
                    <div class="checkout-summary-body">

                        <!-- Selected address pill -->
                        <div id="selectedAddressPill" class="checkout-address-pill d-none mb-3">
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

                        <?php if (!$qualifiesMultiBuy): ?>
                        <a href="<?= BASE_URL ?>/product" class="checkout-btn checkout-btn-outline checkout-btn-sm w-100 mb-3">
                            <i class="bi bi-plus-circle"></i> Add 1 More Item & Save 10%
                        </a>
                        <?php endif; ?>

                        <!-- ══ PRICE BREAKDOWN — receipt-style ══ -->
                        <div class="price-breakdown premium-summary">

                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal</span>
                                <span>₹<?= number_format($cart_summary['subtotal'], 0) ?></span>
                            </div>

                            <?php if ($cart_summary['total_savings'] > 0 || $isFirstOrder || $qualifiesMultiBuy || $prepaidDiscount > 0): ?>
                            <div class="discounts-applied-label">Discounts Applied</div>

                            <?php if ($cart_summary['total_savings'] > 0): ?>
                            <div class="d-flex justify-content-between mb-1 text-success">
                                <span>🏷️ Product Discount</span>
                                <span>-₹<?= number_format($cart_summary['total_savings'], 0) ?></span>
                            </div>
                            <?php endif; ?>

                            <?php if ($isFirstOrder): ?>
                            <div class="d-flex justify-content-between mb-1 text-success">
                                <span>🎁 WELCOME10 (First Order)</span>
                                <span>-₹<?= number_format($firstOrderDiscount, 0) ?></span>
                            </div>
                            <?php endif; ?>

                            <!-- Prepaid discount row — toggled by JS when Online Payment is selected -->
                            <div class="d-flex justify-content-between mb-1 text-success d-none" id="summaryPrepaidRow">
                                <span>💳 Prepaid Order Discount</span>
                                <span id="summaryPrepaidAmt">-₹<?= number_format($prepaidDiscount, 0) ?></span>
                            </div>

                            <?php if ($qualifiesMultiBuy): ?>
                            <div class="d-flex justify-content-between mb-1 text-success">
                                <span>🛍️ Buy 2 &amp; Save 10%</span>
                                <span>-₹<?= number_format($multiBuyDiscount, 0) ?></span>
                            </div>
                            <?php endif; ?>
                            <?php endif; ?>

                            <div class="d-flex justify-content-between mb-1 mt-2">
                                <span>Shipping</span>
                                <span><?= $cart_summary['shipping_charge'] == 0
                                    ? '<span class="text-success fw-bold">FREE</span>'
                                    : '₹' . number_format($cart_summary['shipping_charge'], 0) ?></span>
                            </div>
                            <div class="shipping-subnote">₹<?= $flatShippingFee ?> for orders below ₹<?= number_format($freeShippingThreshold) ?></div>

                            <div class="d-flex justify-content-between mb-2 mt-2">
                                <span>Taxes</span>
                                <span class="text-muted">Included</span>
                            </div>

                            <!-- Donation row — shown only when donation > 0 -->
                            <div class="d-flex justify-content-between mb-2 d-none" id="summaryDonationRow">
                                <span><i class="bi bi-heart-fill me-1" style="color:#eb2627;"></i>Designer Tip</span>
                                <span class="fw-bold" style="color:#eb2627;" id="summaryDonationAmt">₹0.00</span>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between mb-2 total-savings-row" id="summaryTotalSavingsRow"
                                 style="<?= ($cart_summary['total_savings'] + $firstOrderDiscount + $multiBuyDiscount) > 0 ? '' : 'display:none;' ?>">
                                <span>💰 Total Savings</span>
                                <span class="fw-bold" id="summaryTotalSavingsAmt">
                                    ₹<?= number_format($cart_summary['total_savings'] + $firstOrderDiscount + $multiBuyDiscount, 0) ?>
                                </span>
                            </div>

                            <div class="checkout-total-row">
                                <span class="label">Total Payable</span>
                                <span class="value" id="summaryTotal">
                                    ₹<?= number_format(max(0, $cart_summary['total'] - $firstOrderDiscount - $multiBuyDiscount), 0) ?>
                                </span>
                            </div>

                        </div>
                        <!-- ══ END PRICE BREAKDOWN ══ -->

                        <button type="submit" class="checkout-btn checkout-btn-dark checkout-btn-lg mt-3" id="placeOrderBtn">
                            <i class="bi bi-check-circle"></i>Place Order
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

    <!-- ══════════════════════════════════════════════════════════════════
         AVAILABLE OFFERS — premium promo card below checkout
    ════════════════════════════════════════════════════════════════════ -->
    <div class="row mt-4">
        <div class="col-lg-8">
            <div class="offers-card">
                <div class="offers-card-header">
                    <span class="offers-icon">🎁</span>
                    <h5 class="mb-0">Available Offers</h5>
                </div>

                <div class="offers-list">

                    <!-- 10% off first order -->
                    <div class="offer-item <?= $isFirstOrder ? 'offer-highlighted' : '' ?>">
                        <div class="offer-icon">✨</div>
                        <div class="offer-body">
                            <div class="offer-title">10% OFF on Your First Order</div>
                            <div class="offer-text">
                                Code <span class="offer-code">WELCOME10</span> —
                                <?= $isFirstOrder ? 'applied automatically at checkout.' : 'for new customers, applied automatically on their first order.' ?>
                            </div>
                        </div>
                        <?php if ($isFirstOrder): ?>
                            <span class="offer-tag offer-tag-new">Applied</span>
                        <?php endif; ?>
                    </div>

                    <!-- Free shipping -->
                    <div class="offer-item">
                        <div class="offer-icon">🚚</div>
                        <div class="offer-body">
                            <div class="offer-title">FREE Shipping on orders above ₹<?= number_format($freeShippingThreshold) ?></div>
                            <?php if ($cart_summary['shipping_charge'] == 0): ?>
                                <div class="offer-text offer-text-success">
                                    <i class="bi bi-check-circle-fill"></i> You've unlocked FREE shipping on this order!
                                </div>
                            <?php else: ?>
                                <div class="offer-text">
                                    Add <strong>₹<?= number_format($amountToFreeShipping, 2) ?></strong> more to unlock free shipping.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Extra 5% prepaid -->
                    <div class="offer-item">
                        <div class="offer-icon">💳</div>
                        <div class="offer-body">
                            <div class="offer-title">Extra 5% OFF on all prepaid orders</div>
                            <div class="offer-text">UPI, Cards &amp; Net Banking — applied automatically when you choose Online Payment above.</div>
                        </div>
                    </div>

                    <!-- Buy 2+ save 10% -->
                    <div class="offer-item">
                        <div class="offer-icon">🛍️</div>
                        <div class="offer-body">
                            <div class="offer-title">Buy 2 or More &amp; Save 10%</div>
                            <?php if ($qualifiesMultiBuy): ?>
                                <div class="offer-text offer-text-success">
                                    <i class="bi bi-check-circle-fill"></i> Applied — you're saving ₹<?= number_format($multiBuyDiscount, 2) ?> on this order!
                                </div>
                            <?php else: ?>
                                <div class="offer-text">
                                    <a href="<?= BASE_URL ?>/product" class="offer-link">Add one more item</a> to unlock this discount.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>

                <div class="offers-pricing-promise">
                    <div class="offer-title mb-1">📌 Transparent Pricing Promise</div>
                    <p class="mb-1">
                        We believe in <strong>fair and transparent pricing</strong>. Instead of inflating our product
                        prices to include shipping, we charge a <strong>flat ₹<?= $flatShippingFee ?> shipping fee</strong> on orders below
                        <strong>₹<?= number_format($freeShippingThreshold) ?></strong>. Enjoy <strong>FREE Shipping</strong>
                        on orders of <strong>₹<?= number_format($freeShippingThreshold) ?> and above</strong>.
                    </p>
                    <p class="mb-0 small text-muted"><em>All prices are inclusive of applicable taxes.</em></p>
                </div>
            </div>
        </div>

        <!-- ══ THE ALTMOD PROMISE ══════════════════════════════════════ -->
        <div class="col-lg-4">
            <div class="promise-card">
                <div class="promise-header">
                    <span>✨</span> The AltMod Promise <span>⭐</span>
                </div>
                <ul class="promise-list">
                    <li><i class="bi bi-check-circle-fill"></i> Authentic Designer Labels</li>
                    <li><i class="bi bi-check-circle-fill"></i> Support Fresh Designers</li>
                    <li><i class="bi bi-check-circle-fill"></i> Customization Available*</li>
                    <li><i class="bi bi-check-circle-fill"></i> Premium Quality</li>
                    <li><i class="bi bi-check-circle-fill"></i> Secure Payments</li>
                    <li><i class="bi bi-check-circle-fill"></i> Proudly Made in India 🇮🇳</li>
                    <li><i class="bi bi-check-circle-fill"></i> Easy Exchange on Eligible Products*</li>
                </ul>
                <p class="promise-footnote">
                    *Customized products are made exclusively for you and are not eligible for return or exchange.
                </p>
            </div>
        </div>
    </div>

</div>


<?php
unset($_SESSION['errors'], $_SESSION['old_input']);
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/app.php';
?>

<script>
// ── PHP → JS constants ────────────────────────────────────────────────────
var BASE_SUBTOTAL         = <?= (float)$cart_summary['subtotal'] ?>;
var BASE_SHIPPING         = <?= (float)$cart_summary['shipping_charge'] ?>;
var BASE_TOTAL            = <?= (float)$cart_summary['total'] ?>;       // subtotal - product discounts + shipping (no promo discounts)
var CART_PRODUCT_SAVINGS  = <?= (float)$cart_summary['total_savings'] ?>;
var FIRST_ORDER_DISCOUNT  = <?= (float)$firstOrderDiscount ?>;          // always subtracted (if first order)
var MULTI_BUY_DISCOUNT    = <?= (float)$multiBuyDiscount ?>;            // always subtracted (if qty >= 2)
var PREPAID_DISCOUNT      = <?= (float)$prepaidDiscount ?>;             // subtracted only when Online Payment selected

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
                        $('#savedAddressesCard .checkout-card-body').prepend(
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
         base = subtotal - existing product discounts + shipping (BASE_TOTAL)
         minus FIRST_ORDER_DISCOUNT (always, if first order)
         minus MULTI_BUY_DISCOUNT (always, if qty >= 2)
         minus PREPAID_DISCOUNT (only if online payment selected)
         plus donation
    ================================================================ */
    function recalcTotal() {
        var discount = onlinePaymentSelected ? PREPAID_DISCOUNT : 0;
        var newTotal = BASE_TOTAL - FIRST_ORDER_DISCOUNT - MULTI_BUY_DISCOUNT - discount + currentDonation;

        // Update the hidden field for backend (server recomputes independently anyway)
        $('#hiddenOnlineDiscount').val(discount);

        // Show / hide the prepaid discount row in summary
        if (onlinePaymentSelected && PREPAID_DISCOUNT > 0) {
            $('#summaryPrepaidRow').removeClass('d-none');
        } else {
            $('#summaryPrepaidRow').addClass('d-none');
        }

        // Total Savings line reflects whichever discounts are currently active
        var totalSavings = CART_PRODUCT_SAVINGS + FIRST_ORDER_DISCOUNT + MULTI_BUY_DISCOUNT + discount;
        if (totalSavings > 0) {
            $('#summaryTotalSavingsAmt').text('₹' + Math.round(totalSavings).toLocaleString('en-IN'));
            $('#summaryTotalSavingsRow').show();
        } else {
            $('#summaryTotalSavingsRow').hide();
        }

        $('#summaryTotal').text('₹' + Math.round(newTotal).toLocaleString('en-IN'));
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
        var typeBadge = 'type-' + (addr.address_type || 'other');
        var line2     = addr.address_line2 ? '<p class="mb-1 small text-muted">' + esc(addr.address_line2) + '</p>' : '';
        var landmark  = addr.landmark      ? '<p class="mb-0 small text-muted">Near: ' + esc(addr.landmark) + '</p>' : '';
        var defBadge  = addr.is_default    ? '<span class="checkout-badge type-default">Default</span>' : '';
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
             + '<div class="address-card-check"></div>'
             + '<div class="d-flex justify-content-between align-items-start mb-2">'
             + '<div><span class="checkout-badge ' + typeBadge + ' me-1">' + ucf(addr.address_type) + '</span>' + defBadge + '</div>'
             + '<a href="<?= BASE_URL ?>/user/addresses/edit/' + addr.id + '" class="checkout-icon-btn" onclick="event.stopPropagation()"><i class="bi bi-pencil small"></i></a>'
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
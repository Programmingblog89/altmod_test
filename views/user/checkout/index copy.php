<?php
ob_start();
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
        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
        
        <div class="row">
            <!-- Left Column - Forms -->
            <div class="col-lg-8">
                
                <!-- Shipping Information -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-truck"></i> Shipping Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control" 
                                       value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
                                <?php if (isset($_SESSION['errors']['full_name'])): ?>
                                    <div class="text-danger small"><?= $_SESSION['errors']['full_name'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" 
                                       value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                                <?php if (isset($_SESSION['errors']['email'])): ?>
                                    <div class="text-danger small"><?= $_SESSION['errors']['email'] ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone <span class="text-danger">*</span></label>
                                <input type="tel" name="phone" class="form-control" 
                                       value="<?= htmlspecialchars($user['phone'] ?? '') ?>" 
                                       placeholder="10 digit mobile number" required>
                                <?php if (isset($_SESSION['errors']['phone'])): ?>
                                    <div class="text-danger small"><?= $_SESSION['errors']['phone'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Address Line 1 <span class="text-danger">*</span></label>
                                <input type="text" name="address_line1" class="form-control" 
                                       placeholder="House No., Building Name" required>
                                <?php if (isset($_SESSION['errors']['address_line1'])): ?>
                                    <div class="text-danger small"><?= $_SESSION['errors']['address_line1'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Address Line 2</label>
                                <input type="text" name="address_line2" class="form-control" 
                                       placeholder="Road Name, Area, Colony">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">City <span class="text-danger">*</span></label>
                                <input type="text" name="city" class="form-control" required>
                                <?php if (isset($_SESSION['errors']['city'])): ?>
                                    <div class="text-danger small"><?= $_SESSION['errors']['city'] ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">State <span class="text-danger">*</span></label>
                                <select name="state" class="form-select" required>
                                    <option value="">Select State</option>
                                    <option value="Andhra Pradesh">Andhra Pradesh</option>
                                    <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                    <option value="Assam">Assam</option>
                                    <option value="Bihar">Bihar</option>
                                    <option value="Chhattisgarh">Chhattisgarh</option>
                                    <option value="Goa">Goa</option>
                                    <option value="Gujarat">Gujarat</option>
                                    <option value="Haryana">Haryana</option>
                                    <option value="Himachal Pradesh">Himachal Pradesh</option>
                                    <option value="Jharkhand">Jharkhand</option>
                                    <option value="Karnataka">Karnataka</option>
                                    <option value="Kerala">Kerala</option>
                                    <option value="Madhya Pradesh">Madhya Pradesh</option>
                                    <option value="Maharashtra">Maharashtra</option>
                                    <option value="Manipur">Manipur</option>
                                    <option value="Meghalaya">Meghalaya</option>
                                    <option value="Mizoram">Mizoram</option>
                                    <option value="Nagaland">Nagaland</option>
                                    <option value="Odisha">Odisha</option>
                                    <option value="Punjab">Punjab</option>
                                    <option value="Rajasthan">Rajasthan</option>
                                    <option value="Sikkim">Sikkim</option>
                                    <option value="Tamil Nadu">Tamil Nadu</option>
                                    <option value="Telangana">Telangana</option>
                                    <option value="Tripura">Tripura</option>
                                    <option value="Uttar Pradesh">Uttar Pradesh</option>
                                    <option value="Uttarakhand">Uttarakhand</option>
                                    <option value="West Bengal">West Bengal</option>
                                </select>
                                <?php if (isset($_SESSION['errors']['state'])): ?>
                                    <div class="text-danger small"><?= $_SESSION['errors']['state'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pincode <span class="text-danger">*</span></label>
                                <input type="text" name="pincode" class="form-control" 
                                       placeholder="6 digit pincode" maxlength="6" required>
                                <?php if (isset($_SESSION['errors']['pincode'])): ?>
                                    <div class="text-danger small"><?= $_SESSION['errors']['pincode'] ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Country</label>
                                <input type="text" name="country" class="form-control" value="India" readonly>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Method -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-credit-card"></i> Payment Method</h5>
                    </div>
                    <div class="card-body">
                        <div class="payment-methods">
                            <div class="form-check payment-option mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                       id="cod" value="cod" checked>
                                <label class="form-check-label w-100" for="cod">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <i class="bi bi-cash-coin text-success fs-4 me-2"></i>
                                            <strong>Cash on Delivery</strong>
                                            <p class="mb-0 text-muted small">Pay when you receive</p>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            
                            <div class="form-check payment-option mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                       id="online" value="online">
                                <label class="form-check-label w-100" for="online">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <i class="bi bi-credit-card text-primary fs-4 me-2"></i>
                                            <strong>Online Payment</strong>
                                            <p class="mb-0 text-muted small">UPI, Cards, Netbanking</p>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                        <?php if (isset($_SESSION['errors']['payment_method'])): ?>
                            <div class="text-danger small"><?= $_SESSION['errors']['payment_method'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Order Notes -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-chat-left-text"></i> Order Notes (Optional)</h5>
                    </div>
                    <div class="card-body">
                        <textarea name="order_notes" class="form-control" rows="3" 
                                  placeholder="Any special instructions for delivery?"></textarea>
                    </div>
                </div>
                
            </div>
            
            <!-- Right Column - Order Summary -->
            <div class="col-lg-4 summary-section">
                <div class="card shadow-sm _sticky-top">
                    <div class="card-header bg-dark-header text-white">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <!-- Order Items -->
                        <div class="order-items mb-3">
                            <?php foreach ($cart_summary['items'] as $item): ?>
                            <div class="d-flex mb-3 pb-3 border-bottom">
                                <img src="<?= BASE_URL ?>/public/images/products/<?= $item['product_image'] ?? 'no-image.png' ?>" 
                                     alt="<?= htmlspecialchars($item['product_name']) ?>" 
                                     class="rounded me-2" style="width: 60px; height: 60px; object-fit: cover;">
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 small"><?= htmlspecialchars($item['product_name']) ?></h6>
                                    <?php if ($item['size_code']): ?>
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
                        
                        <!-- Price Breakdown -->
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
                                <span><?= $cart_summary['shipping_charge'] === 0 ? '<span class="text-success fw-bold">FREE</span>' : '₹' . number_format($cart_summary['shipping_charge'], 2) ?></span>
                            </div>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between mb-3">
                                <span class="h5 mb-0">Total</span>
                                <span class="h5 mb-0 text-dark">₹<?= number_format($cart_summary['total'], 2) ?></span>
                            </div>
                        </div>
                        
                        <!-- Place Order Button -->
                        <button type="submit" class="btn btn-place-order w-100 btn-lg">
                            <i class="bi bi-check-circle"></i> Place Order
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
.checkout-steps {
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 30px 0;
}

.step {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.step-number {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    color: #6c757d;
    margin-bottom: 10px;
}

.step.active .step-number {
    background: #000;
    color: white;
}

.step-text {
    font-size: 14px;
    color: #6c757d;
}

.step.active .step-text {
    color: #000;
    font-weight: 600;
}

.step-line {
    width: 100px;
    height: 2px;
    background: #e9ecef;
    margin: 0 10px 30px;
}

.payment-option {
    border: 2px solid #e9ecef;
    padding: 15px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s;
}

.payment-option:hover {
    border-color: #007bff;
    background: #f8f9fa;
}

.payment-option input:checked ~ label {
    border-color: #007bff;
}

.order-items {
    max-height: 300px;
    overflow-y: auto;
}

.order-items::-webkit-scrollbar {
    width: 6px;
}

.order-items::-webkit-scrollbar-thumb {
    background: #dee2e6;
    border-radius: 3px;
}
</style>

<?php
// Clear errors after displaying
unset($_SESSION['errors']);
unset($_SESSION['old_input']);

$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/app.php';
?>

<script>
$(document).ready(function() {
    // Phone number validation
    $('input[name="phone"]').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
    });
    
    // Pincode validation
    $('input[name="pincode"]').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
    });
    
    // Form submission
    $('#checkoutForm').on('submit', function(e) {
        const phone = $('input[name="phone"]').val();
        const pincode = $('input[name="pincode"]').val();
        
        if (phone.length !== 10) {
            e.preventDefault();
            alert('Please enter a valid 10-digit phone number');
            return false;
        }
        
        if (pincode.length !== 6) {
            e.preventDefault();
            alert('Please enter a valid 6-digit pincode');
            return false;
        }
        
        // Show loading state
        $(this).find('button[type="submit"]').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Processing...');
    });
});
</script>
<?php 
ob_start(); 
$pageTitle = 'Create New Discount';
$breadcrumbs = [
    ['title' => 'Discounts', 'url' => '/admin/discounts'],
    ['title' => 'Create New Discount', 'url' => '']
];
?>

<style>
.section-header {
    background: #f8f9fa;
    padding: 10px 15px;
    margin: 20px -15px 15px -15px;
    border-left: 4px solid #007bff;
}
.conditional-field {
    display: none;
}
.reward-option {
    border: 2px solid #dee2e6;
    border-radius: 8px;
    padding: 15px;
    cursor: pointer;
    transition: all 0.2s;
}
.reward-option:hover {
    border-color: #0d6efd;
    background: #f0f7ff;
}
.reward-option.selected {
    border-color: #0d6efd;
    background: #e7f3ff;
}
</style>

<div class="row">
    <div class="col-lg-12">
        <form action="<?= BASE_URL ?>/admin/discounts/store" method="POST" id="discountForm">
            
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
            
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Create New Discount</h5>
                </div>
                <div class="card-body">
                    
                    <!-- BASIC INFORMATION -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-info-circle"></i> Basic Information</h6>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Discount Name <span class="text-danger">*</span></label>
                            <input type="text" name="discount_name" class="form-control" 
                                   placeholder="e.g., Summer Sale 2024" required>
                        </div>
                    
                    </div>

                    <!-- DISCOUNT TYPE -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-tags"></i> Discount Type</h6>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Discount Type <span class="text-danger">*</span></label>
                            <select name="discount_type" id="discount_type" class="form-select" required>
                                <option value="">Select Type</option>
                                <option value="flat">Flat Amount (e.g. ₹200 off)</option>
                                <option value="percentage">Percentage</option>
                                <option value="coupon">Coupon Code</option>
                                <option value="cart">Cart Value Based</option>
                                <option value="product">Product Specific</option>
                                <option value="shipping">Free Shipping</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3" id="discount_code_field" style="display:none;">
                            <label class="form-label">Coupon Code <span class="text-danger">*</span></label>
                            <input type="text" name="discount_code" id="discount_code" class="form-control" 
                                placeholder="e.g., SUMMER10" maxlength="50"
                                style="text-transform:uppercase;">
                            <small class="text-muted">Code customer enters at checkout</small>
                        </div>

                        <!-- Discount value (hidden for shipping/bulk/cart which use reward section) -->
                        <div class="col-md-4 mb-3" id="discount_value_field">
                            <label class="form-label">Discount Value <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text" id="valuePrefix">₹</span>
                                <input type="number" name="discount_value" id="discount_value"
                                       class="form-control" step="0.01" min="0" placeholder="0.00">
                            </div>
                            <small class="text-muted" id="valueHint">Enter discount amount</small>
                        </div>
                    </div>

                    <!-- FLAT / PERCENTAGE extra info -->
                    <div class="row conditional-field" id="coupon_hint_field">
                        <div class="col-md-12 mb-3">
                            <div class="alert alert-info mb-0">
                                <i class="fas fa-info-circle"></i>
                                Coupon code discounts require the customer to enter a code at checkout. 
                                Make sure to fill the <strong>Discount Code</strong> field above.
                            </div>
                        </div>
                    </div>

                    <!-- BULK DISCOUNT FIELDS -->
                    <div class="conditional-field" id="bulk_fields">
                        <div class="section-header">
                            <h6 class="mb-0"><i class="fas fa-boxes"></i> Bulk Discount Settings</h6>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Minimum Quantity <span class="text-danger">*</span></label>
                                <input type="number" name="min_quantity" class="form-control" 
                                       min="1" placeholder="e.g. 5">
                                <small class="text-muted">Minimum items in cart to qualify</small>
                            </div>
                        </div>
                        <!-- Reward choice for bulk -->
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <label class="form-label">Reward Type <span class="text-danger">*</span></label>
                            </div>
                            <div class="col-md-5 mb-3">
                                <div class="reward-option" id="bulk_reward_shipping" onclick="selectReward('bulk', 'shipping')">
                                    <input type="radio" name="bulk_reward_type" value="shipping" class="me-2">
                                    <strong><i class="fas fa-shipping-fast text-primary"></i> Free Shipping</strong>
                                    <p class="text-muted mb-0 mt-1" style="font-size:12px;">
                                        Customer gets free shipping when they buy the minimum quantity.
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-5 mb-3">
                                <div class="reward-option" id="bulk_reward_percentage" onclick="selectReward('bulk', 'percentage')">
                                    <input type="radio" name="bulk_reward_type" value="percentage" class="me-2">
                                    <strong><i class="fas fa-percent text-success"></i> Percentage Discount</strong>
                                    <p class="text-muted mb-0 mt-1" style="font-size:12px;">
                                        Customer gets X% off when they buy the minimum quantity.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="row conditional-field" id="bulk_percentage_value">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Percentage Discount (%) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="bulk_discount_value" class="form-control"
                                           step="0.01" min="0" max="100" placeholder="e.g. 10">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CART VALUE BASED FIELDS -->
                    <div class="conditional-field" id="cart_fields">
                        <div class="section-header">
                            <h6 class="mb-0"><i class="fas fa-shopping-cart"></i> Cart Value Settings</h6>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Minimum Cart Value (₹) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" name="min_purchase_amount" class="form-control" 
                                           step="0.01" min="0" placeholder="e.g. 500">
                                </div>
                                <small class="text-muted">Minimum cart total to qualify</small>
                            </div>
                        </div>
                        <!-- Reward choice for cart -->
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <label class="form-label">Reward Type <span class="text-danger">*</span></label>
                            </div>
                            <div class="col-md-5 mb-3">
                                <div class="reward-option" id="cart_reward_shipping" onclick="selectReward('cart', 'shipping')">
                                    <input type="radio" name="cart_reward_type" value="shipping" class="me-2">
                                    <strong><i class="fas fa-shipping-fast text-primary"></i> Free Shipping</strong>
                                    <p class="text-muted mb-0 mt-1" style="font-size:12px;">
                                        Customer gets free shipping when cart value is reached.
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-5 mb-3">
                                <div class="reward-option" id="cart_reward_percentage" onclick="selectReward('cart', 'percentage')">
                                    <input type="radio" name="cart_reward_type" value="percentage" class="me-2">
                                    <strong><i class="fas fa-percent text-success"></i> Percentage Discount</strong>
                                    <p class="text-muted mb-0 mt-1" style="font-size:12px;">
                                        Customer gets X% off their cart when the minimum value is reached.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="row conditional-field" id="cart_percentage_value">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Percentage Discount (%) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="cart_discount_value" class="form-control"
                                           step="0.01" min="0" max="100" placeholder="e.g. 15">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- APPLY TO -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-bullseye"></i> Apply To</h6>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Apply Discount To</label>
                            <select name="apply_to" id="apply_to" class="form-select">
                                <option value="all">All Products</option>
                                <option value="category">Specific Categories</option>
                                <option value="product">Specific Products</option>
                                <option value="cart">Cart Total</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- CATEGORY SELECTION -->
                    <div class="row conditional-field" id="category_selection">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Select Categories</label>
                            <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                                <?php if (!empty($categories)): ?>
                                    <?php foreach ($categories as $category): ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   name="category_ids[]" value="<?= $category['id'] ?>" 
                                                   id="cat_<?= $category['id'] ?>">
                                            <label class="form-check-label" for="cat_<?= $category['id'] ?>">
                                                <?= htmlspecialchars($category['category_name']) ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-muted">No categories available</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- PRODUCT SELECTION -->
                    <div class="row conditional-field" id="product_selection">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Select Products</label>
                            <input type="text" id="productSearchBox" class="form-control mb-2" 
                                   placeholder="Search products by name...">
                            <small class="text-muted d-block mb-2">
                                <span id="productMatchCount"></span>
                            </small>
                            <div class="border rounded p-3" style="max-height: 250px; overflow-y: auto;" id="productListContainer">
                                <?php if (!empty($products)): ?>
                                    <?php foreach ($products as $product): ?>
                                        <div class="form-check product-item" 
                                             data-name="<?= strtolower(htmlspecialchars($product['product_name'])) ?>">
                                            <input class="form-check-input" type="checkbox" 
                                                   name="product_ids[]" value="<?= $product['id'] ?>" 
                                                   id="prod_<?= $product['id'] ?>">
                                            <label class="form-check-label" for="prod_<?= $product['id'] ?>">
                                                <?= htmlspecialchars($product['product_name']) ?>
                                                <small class="text-muted">(₹<?= number_format($product['product_price'], 2) ?>)</small>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-muted">No products available</p>
                                <?php endif; ?>
                            </div>
                            <div class="mt-1">
                                <small>
                                    <a href="#" id="selectAllVisible" class="me-2">Select All Visible</a>
                                    <a href="#" id="clearAllProducts">Clear All</a>
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- VALIDITY & LIMITS -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-calendar"></i> Validity & Limits</h6>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="datetime-local" name="start_date" class="form-control">
                            <small class="text-muted">Leave empty for immediate start</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">End Date</label>
                            <input type="datetime-local" name="end_date" class="form-control">
                            <small class="text-muted">Leave empty for no end date</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Priority</label>
                            <input type="number" name="priority" class="form-control" value="0" min="0">
                            <small class="text-muted">Higher priority applies first</small>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Total Usage Limit</label>
                            <input type="number" name="usage_limit" class="form-control" 
                                   min="0" placeholder="Unlimited">
                            <small class="text-muted">Maximum times this discount can be used</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Per User Limit</label>
                            <input type="number" name="usage_per_user" class="form-control" 
                                   min="0" placeholder="Unlimited">
                            <small class="text-muted">Maximum times per user</small>
                        </div>
                    </div>

                    <!-- ADDITIONAL INFO -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-file-alt"></i> Additional Information</h6>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" 
                                      placeholder="Enter discount description for customers"></textarea>
                        </div>
                    </div>
                    
                    <!-- STATUS -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-toggle-on"></i> Status</h6>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" 
                                       value="1" id="is_active" checked>
                                <label class="form-check-label" for="is_active">
                                    <strong>Active</strong>
                                    <br><small class="text-muted">Discount will be available</small>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_auto_apply" 
                                       value="1" id="is_auto_apply" checked>
                                <label class="form-check-label" for="is_auto_apply">
                                    <strong>Auto Apply</strong>
                                    <br><small class="text-muted">Automatically apply without code</small>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                </div>
                
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <a href="<?= BASE_URL ?>/admin/discounts" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Discount
                        </button>
                    </div>
                </div>
            </div>
            
        </form>
    </div>
</div>


<script>
// ── Discount type change ─────────────────────────────────────────────────────
document.getElementById('discount_type').addEventListener('change', function() {
    const type           = this.value;
    const valueField     = document.getElementById('discount_value_field');
    const valueHint      = document.getElementById('valueHint');
    const prefix         = document.getElementById('valuePrefix');
    const codeField      = document.getElementById('discount_code_field');
    const codeInput      = document.getElementById('discount_code');
    const couponHint     = document.getElementById('coupon_hint_field');
    const cartFields     = document.getElementById('cart_fields');

    // Hide all conditional sections first
    document.querySelectorAll('.conditional-field').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.reward-option').forEach(el => el.classList.remove('selected'));

    // Hide code field by default, remove required
    codeField.style.display = 'none';
    codeInput.required      = false;

    // Hide discount value by default
    valueField.style.display = 'none';
    document.getElementById('discount_value').required = false;
    delete document.getElementById('discount_value').max;

    switch (type) {
        case 'flat':
            valueField.style.display = 'block';
            prefix.textContent       = '₹';
            valueHint.textContent    = 'Flat amount deducted from order total';
            document.getElementById('discount_value').required = true;
            break;

        case 'percentage':
            valueField.style.display = 'block';
            prefix.textContent       = '%';
            valueHint.textContent    = 'Percentage off (e.g. enter 10 for 10% off)';
            document.getElementById('discount_value').required = true;
            document.getElementById('discount_value').max      = 100;
            break;

        case 'coupon':
            // Coupon is always percentage based
            valueField.style.display = 'block';
            prefix.textContent       = '%';
            valueHint.textContent    = 'Percentage off applied when customer uses the code';
            document.getElementById('discount_value').required = true;
            document.getElementById('discount_value').max      = 100;
            // Show code field and make it required
            codeField.style.display = 'block';
            codeInput.required      = true;
            document.getElementById('coupon_hint_field').style.display = 'block';
            break;

        case 'cart':
            document.getElementById('discount_value').required = false;
            document.getElementById('cart_fields').style.display = 'block';
            break;

        case 'product':
            valueField.style.display = 'block';
            prefix.textContent       = '%';
            valueHint.textContent    = 'Percentage discount on selected products';
            document.getElementById('discount_value').required = true;
            document.getElementById('discount_value').max      = 100;
            break;

        case 'shipping':
            valueField.style.display = 'none';
            valueHint.textContent    = 'Free shipping — no value needed';
            break;
    }
});

// ── Reward type selector (cart only now) ─────────────────────────────────────
function selectReward(context, type) {
    document.getElementById(context + '_reward_shipping').classList.remove('selected');
    document.getElementById(context + '_reward_percentage').classList.remove('selected');
    document.getElementById(context + '_percentage_value').style.display = 'none';

    document.getElementById(context + '_reward_' + type).classList.add('selected');
    document.getElementById(context + '_reward_' + type).querySelector('input[type="radio"]').checked = true;

    if (type === 'percentage') {
        document.getElementById(context + '_percentage_value').style.display = 'flex';
    }
}

// ── Apply To change ──────────────────────────────────────────────────────────
document.getElementById('apply_to').addEventListener('change', function() {
    document.getElementById('category_selection').style.display = 'none';
    document.getElementById('product_selection').style.display  = 'none';

    if (this.value === 'category') {
        document.getElementById('category_selection').style.display = 'block';
    } else if (this.value === 'product') {
        document.getElementById('product_selection').style.display = 'block';
        const total = document.querySelectorAll('.product-item').length;
        document.getElementById('productMatchCount').textContent = total + ' products available';
    }
});

// ── Product search ───────────────────────────────────────────────────────────
document.getElementById('productSearchBox').addEventListener('input', function() {
    const query = this.value.toLowerCase().trim();
    const items = document.querySelectorAll('.product-item');
    let visible = 0;

    items.forEach(function(item) {
        const match = query === '' || item.dataset.name.includes(query);
        item.style.display = match ? 'block' : 'none';
        if (match) visible++;
    });

    document.getElementById('productMatchCount').textContent = query === ''
        ? items.length + ' products available'
        : visible + ' of ' + items.length + ' products match';
});

document.getElementById('selectAllVisible').addEventListener('click', function(e) {
    e.preventDefault();
    document.querySelectorAll('.product-item').forEach(function(item) {
        if (item.style.display !== 'none') {
            item.querySelector('input[type="checkbox"]').checked = true;
        }
    });
});

document.getElementById('clearAllProducts').addEventListener('click', function(e) {
    e.preventDefault();
    document.querySelectorAll('.product-item input[type="checkbox"]').forEach(cb => cb.checked = false);
});

// ── Auto-uppercase discount code ─────────────────────────────────────────────
document.getElementById('discount_code').addEventListener('input', function() {
    this.value = this.value.toUpperCase();
});
</script>


<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>
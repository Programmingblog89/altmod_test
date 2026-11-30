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
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Discount Code (Optional)</label>
                            <input type="text" name="discount_code" class="form-control" 
                                   placeholder="e.g., SUMMER10" maxlength="50">
                            <small class="text-muted">Leave empty for auto-apply discounts</small>
                        </div>
                    </div>
                    
                    <!-- DISCOUNT TYPE & VALUE -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-percent"></i> Discount Type & Value</h6>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Discount Type <span class="text-danger">*</span></label>
                            <select name="discount_type" id="discount_type" class="form-select" required>
                                <option value="">Select Type</option>
                                <option value="flat">Flat Amount</option>
                                <option value="percentage">Percentage</option>
                                <option value="bxgy">Buy X Get Y Free</option>
                                <option value="bulk">Bulk/Quantity Discount</option>
                                <option value="coupon">Coupon Code</option>
                                <option value="category">Category Based</option>
                                <option value="product">Product Specific</option>
                                <option value="user">User Group Based</option>
                                <option value="cart">Cart Value Based</option>
                                <option value="seasonal">Seasonal/Time Based</option>
                                <option value="shipping">Free Shipping</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Discount Value <span class="text-danger">*</span></label>
                            <input type="number" name="discount_value" class="form-control" 
                                   step="0.01" min="0" placeholder="0.00" required>
                            <small class="text-muted" id="valueHint">Amount in ₹ or percentage</small>
                        </div>
                        
                        <div class="col-md-4 mb-3 conditional-field" id="max_discount_field">
                            <label class="form-label">Maximum Discount Cap</label>
                            <input type="number" name="max_discount_amount" class="form-control" 
                                   step="0.01" min="0" placeholder="0.00">
                            <small class="text-muted">For percentage discounts</small>
                        </div>
                    </div>
                    
                    <!-- CONDITIONAL FIELDS (shown based on discount type) -->
                    <div class="row conditional-field" id="bxgy_fields">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Buy Quantity</label>
                            <input type="number" name="buy_quantity" class="form-control" 
                                   min="1" placeholder="2">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Get Free Quantity</label>
                            <input type="number" name="get_quantity" class="form-control" 
                                   min="1" placeholder="1">
                        </div>
                    </div>
                    
                    <div class="row conditional-field" id="bulk_fields">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Minimum Quantity</label>
                            <input type="number" name="min_quantity" class="form-control" 
                                   min="1" placeholder="5">
                            <small class="text-muted">Minimum items to qualify</small>
                        </div>
                    </div>
                    
                    <div class="row conditional-field" id="cart_fields">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Minimum Purchase Amount</label>
                            <input type="number" name="min_purchase_amount" class="form-control" 
                                   step="0.01" min="0" placeholder="0.00">
                            <small class="text-muted">Minimum cart value required</small>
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
                                <option value="user">Specific User Groups</option>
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

                            <!-- Search box -->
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
                    
                    <!-- USER GROUP SELECTION -->
                    <div class="row conditional-field" id="user_group_selection">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Select User Groups</label>
                            <div class="border rounded p-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                           name="user_groups[]" value="all" id="user_all">
                                    <label class="form-check-label" for="user_all">
                                        All Users
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                           name="user_groups[]" value="new" id="user_new">
                                    <label class="form-check-label" for="user_new">
                                        New Users (First Purchase)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                           name="user_groups[]" value="regular" id="user_regular">
                                    <label class="form-check-label" for="user_regular">
                                        Regular Users
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                           name="user_groups[]" value="premium" id="user_premium">
                                    <label class="form-check-label" for="user_premium">
                                        Premium Users
                                    </label>
                                </div>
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
                            <input type="number" name="priority" class="form-control" 
                                   value="0" min="0">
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
                        
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Terms & Conditions</label>
                            <textarea name="terms_conditions" class="form-control" rows="4" 
                                      placeholder="Enter terms and conditions"></textarea>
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
// Show/hide fields based on discount type
document.getElementById('discount_type').addEventListener('change', function() {
    const type = this.value;
    const valueHint = document.getElementById('valueHint');
    
    // Hide all conditional fields first
    document.querySelectorAll('.conditional-field').forEach(field => {
        field.style.display = 'none';
    });
    
    // Show relevant fields based on type
    if (type === 'percentage') {
        document.getElementById('max_discount_field').style.display = 'block';
        valueHint.textContent = 'Percentage value (e.g., 10 for 10%)';
    } else if (type === 'flat') {
        valueHint.textContent = 'Flat amount in ₹';
    } else if (type === 'bxgy') {
        document.getElementById('bxgy_fields').style.display = 'flex';
        valueHint.textContent = 'Discount value for free item';
    } else if (type === 'bulk') {
        document.getElementById('bulk_fields').style.display = 'flex';
        valueHint.textContent = 'Percentage or flat discount';
    } else if (type === 'cart') {
        document.getElementById('cart_fields').style.display = 'flex';
        valueHint.textContent = 'Discount on cart total';
    }
});

// Show/hide selection boxes based on apply_to
document.getElementById('apply_to').addEventListener('change', function() {
    const applyTo = this.value;
    
    document.getElementById('category_selection').style.display = 'none';
    document.getElementById('product_selection').style.display = 'none';
    document.getElementById('user_group_selection').style.display = 'none';
    
    if (applyTo === 'category') {
        document.getElementById('category_selection').style.display = 'block';
    } else if (applyTo === 'product') {
        document.getElementById('product_selection').style.display = 'block';
    } else if (applyTo === 'user') {
        document.getElementById('user_group_selection').style.display = 'block';
    }

    // Product search box
    document.getElementById('productSearchBox').addEventListener('input', function() {
        const query   = this.value.toLowerCase().trim();
        const items   = document.querySelectorAll('.product-item');
        let visible   = 0;

        items.forEach(function(item) {
            const name = item.dataset.name;
            if (query === '' || name.includes(query)) {
                item.style.display = 'block';
                visible++;
            } else {
                item.style.display = 'none';
            }
        });

        const total = items.length;
        const countEl = document.getElementById('productMatchCount');
        if (query === '') {
            countEl.textContent = total + ' products available';
        } else {
            countEl.textContent = visible + ' of ' + total + ' products match';
        }
    });

    // Select all visible products
    document.getElementById('selectAllVisible').addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelectorAll('.product-item').forEach(function(item) {
            if (item.style.display !== 'none') {
                item.querySelector('input[type="checkbox"]').checked = true;
            }
        });
    });

    // Clear all product selections
    document.getElementById('clearAllProducts').addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelectorAll('.product-item input[type="checkbox"]').forEach(function(cb) {
            cb.checked = false;
        });
    });

    // Show initial count when product section becomes visible
    document.getElementById('apply_to').addEventListener('change', function() {
        if (this.value === 'product') {
            const total = document.querySelectorAll('.product-item').length;
            document.getElementById('productMatchCount').textContent = total + ' products available';
            document.getElementById('productSearchBox').value = '';
            document.querySelectorAll('.product-item').forEach(function(item) {
                item.style.display = 'block';
            });
        }
    });

});
</script>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>
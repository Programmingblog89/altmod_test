<?php 
$pageCss = ['style', 'product', 'user'];
ob_start(); 
?>

<div class="dashboard-section py-5">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/user/addresses">My Addresses</a></li>
                    <li class="breadcrumb-item active">Add New Address</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <!-- Quick Links -->
            <div class="dash-panel">
                <div class="dash-panel-header">
                    <h5><i class="bi bi-list-ul"></i> Quick Links</h5>
                </div>
                <div class="dash-panel-body">
                     <a href="<?= BASE_URL ?>/user/dashboard" class="dash-link-item">
                        <i class="bi bi-bar-chart-fill"></i> My Dashboard
                    </a>
                    <a href="<?= BASE_URL ?>/user/profile" class="dash-link-item">
                        <i class="bi bi-person"></i> My Profile
                    </a>
                    <a href="<?= BASE_URL ?>/user/orders" class="dash-link-item">
                        <i class="bi bi-bag-check"></i> My Orders
                    </a>
                    <a href="<?= BASE_URL ?>/user/wishlist" class="dash-link-item">
                        <i class="bi bi-heart"></i> Wishlist
                    </a>
                    <a href="<?= BASE_URL ?>/user/addresses" class="dash-link-item dash-link-active">
                        <i class="bi bi-geo-alt"></i> Saved Addresses
                    </a>
                    <a href="<?= BASE_URL ?>/user/cart" class="dash-link-item">
                        <i class="bi bi-cart"></i> Shopping Cart
                    </a>
                </div>
            </div>
             <div class="dash-panel d-none d-lg-block">
               
                <div class="dash-account-body text-center">
                    <a href="<?= BASE_URL ?>/logout">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="dash-panel">
                <div class="dash-panel-header">
                    <h5>Add New Address</h5>
                </div>
                <div class="dash-account-body">
                    <form method="POST" action="<?= BASE_URL ?>/user/addresses/store" id="addressForm">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                        
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="address_line1" class="dash-form-label">Address Line 1 <span class="req">*</span></label>
                                <input type="text" class="dash-form-control" id="address_line1" name="address_line1" 
                                       placeholder="House No., Building Name" required>
                            </div>
                            
                            <div class="col-12">
                                <label for="address_line2" class="dash-form-label">Address Line 2</label>
                                <input type="text" class="dash-form-control" id="address_line2" name="address_line2" 
                                       placeholder="Road Name, Area, Colony">
                            </div>
                            
                            <div class="col-md-4">
                                <label for="city" class="dash-form-label">City <span class="req">*</span></label>
                                <input type="text" class="dash-form-control" id="city" name="city" required>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="state" class="dash-form-label">State <span class="req">*</span></label>
                                <select class="dash-form-select" id="state" name="state" required>
                                    <option value="">Select State</option>
                                    <option value="Andhra Pradesh">Andhra Pradesh</option>
                                    <option value="Bihar">Bihar</option>
                                    <option value="Delhi">Delhi</option>
                                    <option value="Gujarat">Gujarat</option>
                                    <option value="Karnataka">Karnataka</option>
                                    <option value="Kerala">Kerala</option>
                                    <option value="Maharashtra">Maharashtra</option>
                                    <option value="Tamil Nadu">Tamil Nadu</option>
                                    <option value="Uttar Pradesh">Uttar Pradesh</option>
                                    <option value="West Bengal">West Bengal</option>
                                    <!-- Add all Indian states -->
                                </select>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="pincode" class="dash-form-label">Pincode <span class="req">*</span></label>
                                <input type="text" class="dash-form-control" id="pincode" name="pincode" 
                                       pattern="[0-9]{6}" maxlength="6" required>
                            </div>
                            
                            <div class="col-12">
                                <label for="landmark" class="dash-form-label">Landmark (Optional)</label>
                                <input type="text" class="dash-form-control" id="landmark" name="landmark" 
                                       placeholder="Nearby landmark for easy location">
                            </div>
                            
                            <div class="col-12">
                                <label class="dash-form-label">Address Type</label>
                                <div class="dash-type-toggle">
                                    <label class="dash-type-option" for="home">
                                        <input type="radio" name="address_type" id="home" value="home" checked>
                                        <i class="bi bi-house"></i> Home
                                    </label>
                                    <label class="dash-type-option" for="work">
                                        <input type="radio" name="address_type" id="work" value="work">
                                        <i class="bi bi-briefcase"></i> Work
                                    </label>
                                    <label class="dash-type-option" for="other">
                                        <input type="radio" name="address_type" id="other" value="other">
                                        <i class="bi bi-geo-alt"></i> Other
                                    </label>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="dash-check-row">
                                    <input type="checkbox" id="is_default" name="is_default">
                                    <label for="is_default">Set as default address</label>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="d-flex gap-3">
                                    <button type="submit" class="dash-btn dash-btn-primary">
                                        <i class="bi bi-check-circle"></i> Save Address
                                    </button>
                                    <a href="<?= BASE_URL ?>/user/addresses" class="dash-btn dash-btn-outline">
                                        Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="dash-panel d-block d-lg-none">
                <div class="dash-account-body text-center">
                    <a href="<?= BASE_URL ?>/logout">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/app.php';
?>
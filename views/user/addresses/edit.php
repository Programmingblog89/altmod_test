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
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/addresses">My Addresses</a></li>
                    <li class="breadcrumb-item active">Edit Address</li>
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
                    <h5>Edit Address</h5>
                </div>
                <div class="dash-account-body">
                    <form method="POST" action="<?= BASE_URL ?>/user/addresses/update/<?= $address['id'] ?>" id="addressForm">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                        
                        <div class="row g-3">
                            
                            <div class="col-12">
                                <label for="address_line1" class="dash-form-label">Address Line 1 <span class="req">*</span></label>
                                <input type="text" class="dash-form-control" id="address_line1" name="address_line1" 
                                       value="<?= htmlspecialchars($address['address_line1']) ?>"
                                       placeholder="House No., Building Name" required>
                            </div>
                            
                            <div class="col-12">
                                <label for="address_line2" class="dash-form-label">Address Line 2</label>
                                <input type="text" class="dash-form-control" id="address_line2" name="address_line2" 
                                       value="<?= htmlspecialchars($address['address_line2'] ?? '') ?>"
                                       placeholder="Road Name, Area, Colony">
                            </div>
                            
                            <div class="col-md-4">
                                <label for="city" class="dash-form-label">City <span class="req">*</span></label>
                                <input type="text" class="dash-form-control" id="city" name="city" 
                                       value="<?= htmlspecialchars($address['city']) ?>" required>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="state" class="dash-form-label">State <span class="req">*</span></label>
                                <select class="dash-form-select" id="state" name="state" required>
                                    <option value="">Select State</option>
                                    <option value="Andhra Pradesh" <?= $address['state'] == 'Andhra Pradesh' ? 'selected' : '' ?>>Andhra Pradesh</option>
                                    <option value="Bihar" <?= $address['state'] == 'Bihar' ? 'selected' : '' ?>>Bihar</option>
                                    <option value="Delhi" <?= $address['state'] == 'Delhi' ? 'selected' : '' ?>>Delhi</option>
                                    <option value="Gujarat" <?= $address['state'] == 'Gujarat' ? 'selected' : '' ?>>Gujarat</option>
                                    <option value="Karnataka" <?= $address['state'] == 'Karnataka' ? 'selected' : '' ?>>Karnataka</option>
                                    <option value="Kerala" <?= $address['state'] == 'Kerala' ? 'selected' : '' ?>>Kerala</option>
                                    <option value="Maharashtra" <?= $address['state'] == 'Maharashtra' ? 'selected' : '' ?>>Maharashtra</option>
                                    <option value="Tamil Nadu" <?= $address['state'] == 'Tamil Nadu' ? 'selected' : '' ?>>Tamil Nadu</option>
                                    <option value="Uttar Pradesh" <?= $address['state'] == 'Uttar Pradesh' ? 'selected' : '' ?>>Uttar Pradesh</option>
                                    <option value="West Bengal" <?= $address['state'] == 'West Bengal' ? 'selected' : '' ?>>West Bengal</option>
                                </select>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="pincode" class="dash-form-label">Pincode <span class="req">*</span></label>
                                <input type="text" class="dash-form-control" id="pincode" name="pincode" 
                                       value="<?= htmlspecialchars($address['pincode']) ?>"
                                       pattern="[0-9]{6}" maxlength="6" required>
                            </div>
                            
                            <div class="col-12">
                                <label for="landmark" class="dash-form-label">Landmark (Optional)</label>
                                <input type="text" class="dash-form-control" id="landmark" name="landmark" 
                                       value="<?= htmlspecialchars($address['landmark'] ?? '') ?>"
                                       placeholder="Nearby landmark for easy location">
                            </div>
                            
                            <div class="col-12">
                                <label class="dash-form-label">Address Type</label>
                                <div class="dash-type-toggle">
                                    <label class="dash-type-option" for="home">
                                        <input type="radio" name="address_type" id="home" value="home" 
                                               <?= $address['address_type'] == 'home' ? 'checked' : '' ?>>
                                        <i class="bi bi-house"></i> Home
                                    </label>
                                    <label class="dash-type-option" for="work">
                                        <input type="radio" name="address_type" id="work" value="work"
                                               <?= $address['address_type'] == 'work' ? 'checked' : '' ?>>
                                        <i class="bi bi-briefcase"></i> Work
                                    </label>
                                    <label class="dash-type-option" for="other">
                                        <input type="radio" name="address_type" id="other" value="other"
                                               <?= $address['address_type'] == 'other' ? 'checked' : '' ?>>
                                        <i class="bi bi-geo-alt"></i> Other
                                    </label>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="dash-check-row">
                                    <input type="checkbox" id="is_default" name="is_default"
                                           <?= $address['is_default'] ? 'checked' : '' ?>>
                                    <label for="is_default">Set as default address</label>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="d-flex gap-3">
                                    <button type="submit" class="dash-btn dash-btn-primary">
                                        <i class="bi bi-check-circle"></i> Update
                                    </button>
                                    <a href="<?= BASE_URL ?>/addresses" class="dash-btn dash-btn-outline">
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
<?php
$pageCss = ['style', 'user'];
ob_start();
?>

<div class="dashboard-section py-5">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/user/dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">My Profile</li>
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
                    <a href="<?= BASE_URL ?>/user/profile" class="dash-link-item dash-link-active">
                        <i class="bi bi-person"></i> My Profile
                    </a>
                    <a href="<?= BASE_URL ?>/user/orders" class="dash-link-item">
                        <i class="bi bi-bag-check"></i> My Orders
                    </a>
                    <a href="<?= BASE_URL ?>/user/wishlist" class="dash-link-item">
                        <i class="bi bi-heart"></i> Wishlist
                    </a>
                    <a href="<?= BASE_URL ?>/user/addresses" class="dash-link-item">
                        <i class="bi bi-geo-alt"></i> Saved Addresses
                    </a>
                    <a href="<?= BASE_URL ?>/user/cart" class="dash-link-item">
                        <i class="bi bi-cart"></i> Shopping Cart
                    </a>
                </div>
            </div>

            <!-- Account Details -->
            <div class="dash-panel">
                <div class="dash-panel-header">
                    <h5><i class="bi bi-person-circle"></i> Account Details</h5>
                </div>
                <div class="dash-account-body">
                    <div class="dash-account-row">
                        <small>Name</small>
                        <div class="fw-bold"><?= htmlspecialchars($user['name'] ?? 'N/A') ?></div>
                    </div>
                    <div class="dash-account-row">
                        <small>Email</small>
                        <div class="fw-bold"><?= htmlspecialchars($user['email'] ?? 'N/A') ?></div>
                    </div>
                    <div class="dash-account-row">
                        <small>Phone</small>
                        <div class="fw-bold"><?= htmlspecialchars($user['phone'] ?? 'Not added') ?></div>
                    </div>
                    <a href="<?= BASE_URL ?>/user/profile" class="btn-edit-profile-dash">
                        <i class="bi bi-pencil"></i> Edit Profile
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
                    <h5><i class="bi bi-person-circle"></i> My Profile</h5>
                </div>
                <div class="dash-account-body">
                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="dash-alert dash-alert-success" role="alert">
                            <span><?= $_SESSION['success'] ?></span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php unset($_SESSION['success']); ?>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="dash-alert dash-alert-danger" role="alert">
                            <span><?= $_SESSION['error'] ?></span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php unset($_SESSION['error']); ?>
                    <?php endif; ?>

                    <form method="POST" action="<?= BASE_URL ?>/user/profile/update" id="profileForm">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="dash-form-section-title">Personal Information</div>
                            </div>

                            <div class="col-md-6">
                                <label for="name" class="dash-form-label">Name <span class="req">*</span></label>
                                <input type="text" class="dash-form-control" id="name" name="name"
                                       value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="dash-form-label">Email <span class="req">*</span></label>
                                <input type="email" class="dash-form-control" id="email" name="email"
                                       value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="dash-form-label">Phone Number</label>
                                <input type="tel" class="dash-form-control" id="phone" name="phone"
                                       value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                                       pattern="[6-9][0-9]{9}">
                                <div class="dash-form-hint-text">10 digit phone number</div>
                            </div>

                            <div class="col-12 mt-4">
                                <div class="dash-form-section-title">Change Password (Optional)</div>
                                <p class="dash-form-hint mt-2">Leave blank if you don't want to change password</p>
                            </div>

                            <div class="col-md-12">
                                <label for="current_password" class="dash-form-label">Current Password</label>
                                <input type="password" class="dash-form-control" id="current_password" name="current_password">
                            </div>

                            <div class="col-md-6">
                                <label for="new_password" class="dash-form-label">New Password</label>
                                <input type="password" class="dash-form-control" id="new_password" name="new_password" minlength="6">
                                <div class="dash-form-hint-text">Minimum 6 characters</div>
                            </div>

                            <div class="col-md-6">
                                <label for="confirm_password" class="dash-form-label">Confirm New Password</label>
                                <input type="password" class="dash-form-control" id="confirm_password" name="confirm_password">
                            </div>

                            <div class="col-12 mt-2">
                                <div class="d-flex gap-3">
                                    <button type="submit" class="dash-btn dash-btn-primary">
                                        <i class="bi bi-check-circle"></i> Update Profile
                                    </button>
                                    <a href="<?= BASE_URL ?>/user/dashboard" class="dash-btn dash-btn-outline">
                                        Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Account Info -->
            <div class="dash-panel mt-4">
                <div class="dash-info-mini">
                    <h6>Account Information</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <small>Member Since</small>
                            <div class="info-value"><?= date('d M Y', strtotime($user['created_at'])) ?></div>
                        </div>
                        <div class="col-md-6">
                            <small>Last Updated</small>
                            <div class="info-value"><?= date('d M Y', strtotime($user['updated_at'])) ?></div>
                        </div>
                    </div>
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

<script>
// Password validation
document.getElementById('profileForm').addEventListener('submit', function(e) {
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const currentPassword = document.getElementById('current_password').value;

    // If any password field is filled, all should be filled
    if (currentPassword || newPassword || confirmPassword) {
        if (!currentPassword) {
            e.preventDefault();
            alert('Please enter current password');
            return false;
        }
        if (!newPassword) {
            e.preventDefault();
            alert('Please enter new password');
            return false;
        }
        if (newPassword !== confirmPassword) {
            e.preventDefault();
            alert('New password and confirm password do not match');
            return false;
        }
    }
});
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/app.php';
?>
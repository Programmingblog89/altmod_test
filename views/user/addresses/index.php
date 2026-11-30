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
                    <li class="breadcrumb-item active">My Addresses</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-8">
            <h2>My Addresses</h2>
            <p class="text-muted">Manage your delivery addresses</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="<?= BASE_URL ?>/user/addresses/create" class="dash-btn-add">
                <i class="bi bi-plus-circle"></i> Add New Address
            </a>
        </div>
    </div>

    <?php if (!empty($addresses)): ?>
        <div class="row g-4">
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
            
            <?php foreach ($addresses as $address): ?>
            <div class="col-lg-4">
                <div class="dash-addr-card <?= $address['is_default'] ? 'is-default' : '' ?>">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="dash-addr-name"><?= htmlspecialchars($address['full_name']) ?></div>
                            <span class="dash-addr-badge type-<?= $address['address_type'] ?>">
                                <?= ucfirst($address['address_type']) ?>
                            </span>
                            <?php if ($address['is_default']): ?>
                                <span class="dash-addr-badge type-default">Default</span>
                            <?php endif; ?>
                        </div>
                        <div class="dropdown">
                            <button class="dash-addr-menu-btn" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="<?= BASE_URL ?>/user/addresses/edit/<?= $address['id'] ?>">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                </li>
                                <?php if (!$address['is_default']): ?>
                                <li>
                                    <button class="dropdown-item btn-set-default" data-address-id="<?= $address['id'] ?>">
                                        <i class="bi bi-star"></i> Set as Default
                                    </button>
                                </li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" 
                                       href="<?= BASE_URL ?>/user/addresses/delete/<?= $address['id'] ?>"
                                       onclick="return confirm('Are you sure you want to delete this address?')">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="dash-addr-details">
                        <p><?= htmlspecialchars($address['address_line1']) ?></p>
                        <?php if ($address['address_line2']): ?>
                            <p><?= htmlspecialchars($address['address_line2']) ?></p>
                        <?php endif; ?>
                        <p>
                            <?= htmlspecialchars($address['city']) ?>, 
                            <?= htmlspecialchars($address['state']) ?> - 
                            <?= htmlspecialchars($address['pincode']) ?>
                        </p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <!-- No Addresses -->
        <div class="row">
            <div class="col-12">
                <div class="dash-panel text-center py-5">
                    <div class="dash-empty-state">
                        <i class="bi bi-geo-alt"></i>
                        <h3 class="mb-2" style="color: var(--primary-color);">No addresses saved</h3>
                        <p>Add a delivery address to make checkout faster.</p>
                        <a href="<?= BASE_URL ?>/user/addresses/create" class="dash-btn-add">
                            <i class="bi bi-plus-circle"></i> Add Address
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="dash-panel d-block d-lg-none mt-4">      
        <div class="dash-account-body text-center">
            <a href="<?= BASE_URL ?>/logout">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>

</div>



<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/app.php';
?>

<script>
$(document).ready(function() {
    // Set default address
    $('.btn-set-default').on('click', function() {
        const addressId = $(this).data('address-id');
        
        $.ajax({
            url: '<?= BASE_URL ?>/user/addresses/setDefault',
            method: 'POST',
            data: {
                address_id: addressId,
                csrf_token: '<?= $_SESSION['csrf_token'] ?? '' ?>'
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    alert(response.message);
                }
            },
            error: function() {
                alert('Failed to update default address');
            }
        });
    });
});
</script>
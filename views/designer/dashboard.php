<?php 
$pageCss = ['designer', 'style'];
ob_start();
?>

<?php
$onboardingStep = $onboarding['onboarding_step'] ?? 1;
$brandName      = !empty($onboarding['brand_name'])
    ? htmlspecialchars($onboarding['brand_name'])
    : htmlspecialchars($designer['first_name'] . ' ' . $designer['last_name']);

$pStats = $productStats ?? ['total' => 0, 'approved' => 0, 'draft' => 0, 'under_review' => 0, 'rejected' => 0];
$oStats = $orderStats   ?? ['total_orders' => 0, 'new_orders' => 0, 'shipped' => 0, 'delivered' => 0, 'total_earned' => 0, 'pending_payout' => 0];

// Aadhaar flag check
$aadhaarFlagged = !empty($designer['aadhaar_flagged_at']) && !(int)($designer['aadhaar_verified']);
$flagReason     = $designer['aadhaar_flag_reason'] ?? 'The Aadhaar number entered does not match the uploaded images.';

// Verification checks
$emailVerified = (int)($designer['email_verified'] ?? 0) === 1;
$phoneVerified = (int)($designer['phone_verified'] ?? 0) === 1;
$needsVerification = !$emailVerified || !$phoneVerified;
?>


<!-- Sidebar overlay (click to close) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar toggle button -->
<button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
    <i class="bi bi-list"></i>
</button>

<div class="dash-wrap _d-flex">
    <?php require BASE_PATH . '/views/layouts/designer-sidebar.php'; ?>

    <div class="dash-main">
        <div class="dash-topbar">
            <h1 class="page-title">Dashboard</h1>
            <div class="d-flex align-items-center gap-3">
                <span class="date_designer"><?= date('D, d M Y') ?></span>
                <a href="<?= BASE_URL ?>/designer/products/add" class="btn btn-sm product-add-btn">
                    <i class="bi bi-plus-lg me-1"></i>Add Product
                </a>
            </div>
        </div>

        <div class="dash-body">

            <!-- ══ VERIFICATION BANNERS ══════════════════════════════════════ -->
            <?php if ($needsVerification): ?>
            <div class="mb-3">

                <?php if (!$emailVerified): ?>
                <div class="verify-banner email-banner">
                    <div class="verify-banner-icon">
                        <i class="bi bi-envelope-exclamation-fill"></i>
                    </div>
                    <div class="verify-banner-body">
                        <div class="verify-banner-title">
                            <i class="bi bi-exclamation-circle me-1"></i>Email Not Verified
                        </div>
                        <div class="verify-banner-text">
                            Verify your email address to upload and edit products.
                            A verification link will be sent to
                            <strong><?= htmlspecialchars($designer['email']) ?></strong>
                        </div>
                        <a href="<?= BASE_URL ?>/designer/verify/email/send" class="btn-verify-email">
                            <i class="bi bi-send me-1"></i>Send Verification Email
                        </a>
                    </div>
                    <div class="flex-shrink-0">
                        <span class="custom-badge text-dark">Pending</span>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!$phoneVerified): ?>
                <div class="verify-banner phone-banner">
                    <div class="verify-banner-icon">
                        <i class="bi bi-phone-fill"></i>
                    </div>
                    <div class="verify-banner-body">
                        <div class="verify-banner-title">
                            <i class="bi bi-exclamation-circle me-1"></i>Phone Not Verified
                        </div>
                        <div class="verify-banner-text">
                            Verify your phone number via OTP to upload and edit products.
                            OTP will be sent to
                            <strong><?= htmlspecialchars($designer['personal_contact']) ?></strong>
                        </div>
                        <a href="<?= BASE_URL ?>/designer/verify/phone" class="btn-verify-phone">
                            <i class="bi bi-phone me-1"></i>Verify Phone via OTP
                        </a>
                    </div>
                    <div class="flex-shrink-0">
                        <span class="custom-badge">Pending</span>
                    </div>
                </div>
                <?php endif; ?>

            </div>
            <?php endif; ?>

            <!-- ══ AADHAAR FLAG BANNER ════════════════════════════════════════ -->
            <?php if ($aadhaarFlagged): ?>
            <div class="aadhaar-flag-banner">
                <div class="aadhaar-flag-icon">
                    <i class="bi bi-shield-exclamation"></i>
                </div>
                <div class="aadhaar-flag-content">
                    <div class="aadhaar-flag-title">Action Required — Aadhaar Verification Failed</div>
                    <div class="aadhaar-flag-reason">
                        <strong>Reason:</strong> <?= htmlspecialchars($flagReason) ?>
                    </div>
                    <div class="aadhaar-flag-steps">
                        Please correct the following and re-submit:
                        <ul>
                            <li>Make sure the <strong>12-digit Aadhaar number</strong> matches exactly what is printed on your card</li>
                            <li>Upload a <strong>clear, unedited photo</strong> of the front side of your Aadhaar card</li>
                            <li>Upload a <strong>clear photo</strong> of the back side of your Aadhaar card</li>
                            <li>Ensure your <strong>name and date of birth</strong> on the card match your registration details</li>
                        </ul>
                    </div>
                    <div class="aadhaar-flag-actions">
                        <a href="<?= BASE_URL ?>/designer/aadhaar/resubmit" class="btn-fix-aadhaar">
                            <i class="bi bi-arrow-repeat me-2"></i>Fix & Re-submit Aadhaar
                        </a>
                        <span class="aadhaar-flag-note">
                            <i class="bi bi-info-circle me-1"></i>
                            Your account remains active. Products already live will continue selling.
                        </span>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Flash messages -->
            <?php if (!empty($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($_SESSION['success']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>
            <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($_SESSION['error']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <!-- Welcome Bar -->
            <div class="welcome-bar">
                <div>
                    <span class="brand-tag">Altmod</span>
                    <h5 class="mb-0 mt-2 fw-bold text-white">
                        Welcome back, <?= htmlspecialchars($designer['first_name']) ?>! 👋
                    </h5>
                    <p class="mb-0 mt-1 text-white">
                        <?= $brandName ?> &bull; <?= htmlspecialchars($designer['city']) ?>, <?= htmlspecialchars($designer['state']) ?>
                    </p>
                </div>
                <div class="text-end d-none d-md-block">
                    <?php if ($designer['photo_file']): ?>
                        <img src="<?= BASE_URL ?>/public/<?= htmlspecialchars($designer['photo_file']) ?>"
                             class="photo_file_designer_dashboard" alt="">
                    <?php else: ?>
                        <div class="photo_div_dashboard"><i class="bi bi-person-fill"></i></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ============ STATS ROW ============ -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-icon gold"><i class="bi bi-box-seam"></i></div>
                        <div><div class="stat-val"><?= (int)$pStats['total'] ?></div><div class="stat-lbl">Products</div></div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-icon green"><i class="bi bi-check-circle"></i></div>
                        <div><div class="stat-val"><?= (int)$pStats['approved'] ?></div><div class="stat-lbl">Live</div></div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-icon blue"><i class="bi bi-cart-check"></i></div>
                        <div><div class="stat-val"><?= (int)$oStats['total_orders'] ?></div><div class="stat-lbl">Orders</div></div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-icon purple"><i class="bi bi-bell"></i></div>
                        <div><div class="stat-val"><?= (int)$oStats['new_orders'] ?></div><div class="stat-lbl">New</div></div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-icon green"><i class="bi bi-currency-rupee"></i></div>
                        <div><div class="stat-val">₹<?= number_format($oStats['total_earned'], 0) ?></div><div class="stat-lbl">Earned</div></div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-icon gold"><i class="bi bi-clock-history"></i></div>
                        <div><div class="stat-val">₹<?= number_format($oStats['pending_payout'], 0) ?></div><div class="stat-lbl">Pending</div></div>
                    </div>
                </div>
            </div>

            <!-- ============ QUICK ACTIONS ============ -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <a href="<?= BASE_URL ?>/designer/products/add" class="qa-btn">
                        <i class="bi bi-plus-circle-fill"></i>Add Product
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="<?= BASE_URL ?>/designer/products" class="qa-btn">
                        <i class="bi bi-grid-3x3-gap-fill"></i>My Products
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="<?= BASE_URL ?>/designer/orders" class="qa-btn">
                        <i class="bi bi-bag-check-fill"></i>View Orders
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <?php if ($aadhaarFlagged): ?>
                    <a href="<?= BASE_URL ?>/designer/aadhaar/resubmit" class="qa-btn qa-btn-alert">
                        <i class="bi bi-shield-exclamation"></i>
                        Fix Aadhaar
                        <span class="qa-alert-dot">!</span>
                    </a>
                    <?php elseif ($needsVerification): ?>
                    <a href="<?= !$emailVerified ? BASE_URL . '/designer/verify/email/send' : BASE_URL . '/designer/verify/phone' ?>"
                       class="qa-btn qa-btn-warn">
                        <i class="bi bi-shield-exclamation icon-warn"></i>
                        <?= !$emailVerified ? 'Verify Email' : 'Verify Phone' ?>
                        <span class="qa-alert-dot warn-dot">!</span>
                    </a>
                    <?php else: ?>
                    <a href="<?= BASE_URL ?>/designer/profile" class="qa-btn">
                        <i class="bi bi-person-badge-fill"></i>My Profile
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ============ PRODUCT BREAKDOWN + ACCOUNT INFO ============ -->
            <div class="row g-3 mb-4">
                <div class="col-md-5">
                    <div class="section-card">
                        <div class="card-head">
                            <h6><i class="bi bi-pie-chart me-2"></i>Product Status</h6>
                            <a href="<?= BASE_URL ?>/designer/products">View All →</a>
                        </div>
                        <div class="card-body-pad">
                            <?php
                            $statuses = [
                                ['Live / Approved', 'approved',     $pStats['approved']],
                                ['Under Review',    'under_review', $pStats['under_review']],
                                ['Draft',           'draft',        $pStats['draft']],
                                ['Rejected',        'rejected',     $pStats['rejected']],
                            ];
                            foreach ($statuses as [$label, $cls, $count]):
                            ?>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="status-badge <?= $cls ?>"><?= $label ?></span>
                                <strong><?= (int)$count ?></strong>
                            </div>
                            <?php endforeach; ?>
                            <?php if ((int)$pStats['total'] === 0): ?>
                            <div class="text-center py-3">
                                <p class="text-muted small mt-2 mb-3">No products yet</p>
                                <a href="<?= BASE_URL ?>/designer/products/add" class="btn btn-sm product-add-btn">
                                    + Add First Product
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-7">
                    <div class="section-card">
                        <div class="card-head">
                            <h6><i class="bi bi-person-circle me-2"></i>Account Information</h6>
                            <a href="<?= BASE_URL ?>/designer/onboarding/setup">Edit Setup →</a>
                        </div>
                        <div class="card-body-pad">

                            <!-- Verification status row -->
                            <?php if ($needsVerification): ?>
                            <div class="mb-3 verify-status-card verify-status-warn">
                                <div>
                                    <div class="verify-status-label">Account Verification</div>
                                    <div class="verify-status-value">
                                        <?php if (!$emailVerified && !$phoneVerified): ?>
                                            <span class="text-warning"><i class="bi bi-exclamation-triangle-fill me-1"></i>Email & Phone not verified</span>
                                        <?php elseif (!$emailVerified): ?>
                                            <span class="text-warning"><i class="bi bi-exclamation-triangle-fill me-1"></i>Email not verified</span>
                                        <?php else: ?>
                                            <span class="text-primary"><i class="bi bi-phone me-1"></i>Phone not verified</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <a href="<?= !$emailVerified ? BASE_URL . '/designer/verify/email/send' : BASE_URL . '/designer/verify/phone' ?>"
                                   class="btn btn-warning btn-sm fw-bold text-white">
                                    Verify Now
                                </a>
                            </div>
                            <?php else: ?>
                            <div class="mb-3 verify-status-card account_info_div">
                                <div>
                                    <div class="verify-status-label">Account Verification</div>
                                    <div class="verify-status-value text-success">
                                        <i class="bi bi-shield-fill-check me-1"></i>Email & Phone Verified
                                    </div>
                                </div>
                                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                            </div>
                            <?php endif; ?>

                            <!-- Aadhaar status -->
                            <div class="mb-3 aadhaar-status-card <?= $aadhaarFlagged ? 'aadhaar-flagged' : 'account_info_div' ?>">
                                <div>
                                    <div class="aadhaar-status-label">Aadhaar Verification</div>
                                    <div class="aadhaar-status-value">
                                        <?php if ($aadhaarFlagged): ?>
                                            <span class="text-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i>Action Required</span>
                                        <?php elseif ((int)($designer['aadhaar_verified'])): ?>
                                            <span class="text-success"><i class="bi bi-shield-fill-check me-1"></i>Verified</span>
                                        <?php elseif (!empty($designer['aadhaar_number'])): ?>
                                            <span class="text-warning"><i class="bi bi-clock me-1"></i>Pending Review</span>
                                        <?php else: ?>
                                            <span class="text-muted">Not Submitted</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php if ($aadhaarFlagged): ?>
                                <a href="<?= BASE_URL ?>/designer/aadhaar/resubmit" class="btn btn-danger btn-sm fw-bold">
                                    <i class="bi bi-arrow-repeat me-1"></i>Fix Now
                                </a>
                                <?php endif; ?>
                            </div>

                            <div class="row g-2" style="font-size:0.85rem;">
                                <div class="col-sm-6">
                                    <div class="p-3 rounded account_info_div">
                                        <div>Brand Name</div>
                                        <div class="fw-semibold mt-1">
                                            <?= !empty($onboarding['brand_name']) ? htmlspecialchars($onboarding['brand_name']) : '<span class="text-muted">—</span>' ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-3 rounded account_info_div">
                                        <div>Commission</div>
                                        <div class="fw-semibold mt-1"><?= number_format($onboarding['commission_percentage'] ?? 25, 0) ?>% platform fee</div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-3 rounded account_info_div">
                                        <div>Payout Schedule</div>
                                        <div class="fw-semibold mt-1">
                                            <?php
                                            $scheduleMap = ['weekly' => 'Weekly', 'biweekly' => 'Every 15 Days', 'monthly' => 'Monthly'];
                                            echo $scheduleMap[$onboarding['payout_schedule'] ?? 'biweekly'] ?? 'Every 15 Days';
                                            ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-3 rounded account_info_div">
                                        <div>Manufacturing</div>
                                        <div class="fw-semibold mt-1">
                                            <?php
                                            $mfgMap = ['made_to_order' => 'Made to Order', 'ready_stock' => 'Ready Stock', 'both' => 'Both'];
                                            echo $mfgMap[$onboarding['manufacturing_type'] ?? 'made_to_order'] ?? 'Made to Order';
                                            ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-3 rounded account_info_div">
                                        <div>Pickup City</div>
                                        <div class="fw-semibold mt-1">
                                            <?= !empty($onboarding['pickup_city']) ? htmlspecialchars($onboarding['pickup_city']) : htmlspecialchars($designer['city']) ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-3 rounded account_info_div">
                                        <div>Bank</div>
                                        <div class="fw-semibold mt-1">
                                            <?= !empty($onboarding['bank_name']) ? htmlspecialchars($onboarding['bank_name']) : '<span class="text-muted">—</span>' ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ ORDER PIPELINE ============ -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <div class="section-card">
                        <div class="card-head">
                            <h6><i class="bi bi-arrow-right-circle me-2"></i>Order Pipeline</h6>
                            <a href="<?= BASE_URL ?>/designer/orders">View All →</a>
                        </div>
                        <div class="card-body-pad">
                            <div class="row g-3 text-center">
                                <?php
                                $pipeline = [
                                    ['New Orders',    $oStats['new_orders'],    'bi-bell-fill',    'pipeline-blue'],
                                    ['Shipped',       $oStats['shipped'],       'bi-truck',        'pipeline-orange'],
                                    ['Delivered',     $oStats['delivered'],     'bi-check2-circle','pipeline-green'],
                                    ['Pending Payout','₹'.number_format($oStats['pending_payout'],0),'bi-cash-coin','pipeline-gold'],
                                ];
                                foreach ($pipeline as [$lbl, $val, $icon, $colorCls]):
                                ?>
                                <div class="col-6 col-md-3">
                                    <div class="order-pipeline-card <?= $colorCls ?>">
                                        <i class="bi <?= $icon ?> pipeline-icon"></i>
                                        <div class="pipeline-value"><?= $val ?></div>
                                        <div class="pipeline-label"><?= $lbl ?></div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php if ((int)$oStats['total_orders'] === 0): ?>
                            <div class="text-center py-4 mt-2">
                                <i class="bi bi-cart-x empty-state-icon"></i>
                                <p class="text-muted small mt-2">No orders yet. Get your products approved to start selling!</p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ HELP & INFO ============ -->
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="section-card">
                        <div class="card-head"><h6><i class="bi bi-info-circle me-2"></i>How It Works</h6></div>
                        <div class="card-body-pad">
                            <?php
                            $steps = [
                                ['bi-plus-circle',    'Add a Product',     'Upload photos, set price & description'],
                                ['bi-send',           'Submit for Review', 'ALTmod team reviews your listing'],
                                ['bi-check-circle',   'Go Live',           'Approved products appear on the store'],
                                ['bi-currency-rupee', 'Get Paid',          '75% payout after delivery confirmation'],
                            ];
                            foreach ($steps as [$icon, $title, $desc]):
                            ?>
                            <div class="d-flex gap-3 mb-3">
                                <div class="howitworks-step-icon">
                                    <i class="bi <?= $icon ?>"></i>
                                </div>
                                <div>
                                    <div class="howitworks-title"><?= $title ?></div>
                                    <div class="howitworks-desc"><?= $desc ?></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="section-card section-card-last">
                        <div class="card-head"><h6><i class="bi bi-life-preserver me-2"></i>Support</h6></div>
                        <div class="card-body-pad">
                            <div class="mb-3 p-3 rounded account_info_div">
                                <div>Email Support</div>
                                <a href="mailto:support@altmod.in">support@altmod.in</a>
                            </div>
                            <div class="mb-3 p-3 rounded account_info_div">
                                <div>Designer Member Since</div>
                                <div><?= date('M Y', strtotime($designer['created_at'])) ?></div>
                            </div>
                            <div class="p-3 rounded account_info_div">
                                <div>Account Status</div>
                                <span class="badge bg-success">Approved & Active</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<script>
(function () {
    const sidebar  = document.getElementById('sidebar');
    const toggle   = document.getElementById('sidebarToggle');
    const overlay  = document.getElementById('sidebarOverlay');

    if (!sidebar || !toggle || !overlay) return;

    function openSidebar() {
        sidebar.classList.add('open');
        overlay.classList.add('active');
        toggle.setAttribute('aria-expanded', 'true');
        toggle.querySelector('i').className = 'bi bi-x-lg';
    }

    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.querySelector('i').className = 'bi bi-list';
    }

    toggle.addEventListener('click', function (e) {
        e.stopPropagation();
        sidebar.classList.contains('open') ? closeSidebar() : openSidebar();
    });

    overlay.addEventListener('click', closeSidebar);

    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth < 992) closeSidebar();
        });
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 992) {
            closeSidebar();
        }
    });
})();
</script>
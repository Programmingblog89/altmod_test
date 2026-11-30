<?php 
$pageCss = ['designer', 'style'];
ob_start();
?>

<button class="sidebar-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>

<div class="dash-wrap">
    <?php require BASE_PATH . '/views/layouts/designer-sidebar.php'; ?>

    <div class="dash-main">
        <div class="dash-topbar">
            <h1 class="page-title"><i class="bi bi-gear me-2"></i>Account Setup</h1>
            <span class="small text-muted">Complete all 4 steps to start selling</span>
        </div>

        <div class="dash-body">
            <?php
            $ob         = $onboarding ?? [];
            $stepNum    = (int)($ob['onboarding_step'] ?? 1);
            $isComplete = ($ob['onboarding_status'] ?? '') === 'completed';

            function obStep($n, $cur, $done) {
                if ($done || $n < $cur) return 'done';
                if ($n === $cur)        return 'current';
                return 'pending';
            }
            ?>

            <!-- ── Progress Bar ──────────────────────────────── -->
            <div class="progress-wrap">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="fw-bold" style="color:var(--dark);">Setup Progress</div>
                    <?php if ($isComplete): ?>
                        <span style="background:#d4edda;color:#155724;font-size:.75rem;font-weight:700;padding:4px 14px;border-radius:4px;">
                            <i class="bi bi-patch-check-fill me-1"></i>Complete
                        </span>
                    <?php else: ?>
                        <span style="background:#fff3cd;color:#856404;font-size:.75rem;font-weight:700;padding:4px 14px;border-radius:20px;">
                            Step <?= min($stepNum, 4) ?> of 4
                        </span>
                    <?php endif; ?>
                </div>
                <div class="progress-steps">
                    <?php foreach (['Business','Bank','Shipping','Agreement'] as $i => $lbl):
                        $n   = $i + 1;
                        $cls = obStep($n, $stepNum, $isComplete);
                    ?>
                    <div class="progress-step <?= $cls ?>">
                        <div class="step-circle">
                            <?= $cls === 'done' ? '<i class="bi bi-check-lg"></i>' : $n ?>
                        </div>
                        <div class="step-label"><?= $lbl ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php if (!$isComplete): ?>
                <div class="mt-3 pt-3 border-top">
                    <?php
                    $continueUrl = match(true) {
                        $stepNum <= 1 => BASE_URL . '/designer/onboarding/business',
                        $stepNum == 2 => BASE_URL . '/designer/onboarding/bank',
                        $stepNum == 3 => BASE_URL . '/designer/onboarding/shipping',
                        default       => BASE_URL . '/designer/onboarding/agreement',
                    };
                    ?>
                    <a href="<?= $continueUrl ?>" class="btn btn-sm fw-bold"
                       style="background:linear-gradient(135deg,var(--gold),var(--gold-light));color:var(--dark);border:none;border-radius:8px;padding:8px 22px;">
                        <i class="bi bi-arrow-right-circle me-1"></i>Continue Setup
                    </a>
                    <span class="small text-muted ms-2">Pick up where you left off</span>
                </div>
                <?php endif; ?>
            </div>

            <!-- ── STEP 1: Business Details ──────────────────── -->
            <?php $s1 = obStep(1, $stepNum, $isComplete); ?>
            <div class="setup-card">
                <div class="setup-card-head">
                    <div class="d-flex align-items-center gap-3">
                        <div class="step-badge <?= $s1 ?>">
                            <?= $s1 === 'done' ? '<i class="bi bi-check-lg"></i>' : '1' ?>
                        </div>
                        <div>
                            <div class="fw-bold" style="color:var(--dark);">Business Details</div>
                            <div class="small text-muted">Brand name, GST, PAN, business type</div>
                        </div>
                    </div>
                    <?php if ($s1 !== 'pending'): ?>
                    <button class="btn-edit-step" onclick="openModal('business')">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </button>
                    <?php endif; ?>
                </div>
                <?php if ($s1 !== 'pending'): ?>
                <div class="setup-card-body">
                    <div class="row g-3">
                        <?php
                        // ✅ Exact column names from saveBusinessDetails()
                        $bizFields = [
                            ['Brand Name',          $ob['brand_name'] ?? null],
                            ['GST Number',          $ob['gst_number'] ?? null],
                            ['PAN Number',          $ob['pan_number'] ?? null],
                            ['Business Type',       $ob['business_type'] ?? null],
                            ['Reg. Number',         $ob['business_registration_number'] ?? null],
                            ['Manufacturing Type',  $ob['manufacturing_type'] ?? null],
                            ['Production Capacity', !empty($ob['production_capacity']) ? $ob['production_capacity'] . ' units/mo' : null],
                        ];
                        foreach ($bizFields as [$lbl, $val]):
                        ?>
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="info-label"><?= $lbl ?></div>
                            <div class="info-value <?= empty($val) ? 'empty' : '' ?>">
                                <?= empty($val) ? '—' : htmlspecialchars($val) ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php else: ?>
                <div class="setup-card-body text-muted small py-3">
                    <i class="bi bi-lock me-1"></i>Complete previous steps to unlock.
                </div>
                <?php endif; ?>
            </div>

            <!-- ── STEP 2: Bank Details ──────────────────────── -->
            <?php $s2 = obStep(2, $stepNum, $isComplete); ?>
            <div class="setup-card">
                <div class="setup-card-head">
                    <div class="d-flex align-items-center gap-3">
                        <div class="step-badge <?= $s2 ?>">
                            <?= $s2 === 'done' ? '<i class="bi bi-check-lg"></i>' : '2' ?>
                        </div>
                        <div>
                            <div class="fw-bold" style="color:var(--dark);">Bank Details</div>
                            <div class="small text-muted">Account number, IFSC, branch for payouts</div>
                        </div>
                    </div>
                    <?php if ($s2 !== 'pending'): ?>
                    <button class="btn-edit-step" onclick="openModal('bank')">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </button>
                    <?php endif; ?>
                </div>
                <?php if ($s2 !== 'pending'): ?>
                <div class="setup-card-body">
                    <div class="row g-3">
                        <?php
                        // ✅ Exact column names from saveBankDetails()
                        $rawAcc  = $ob['bank_account_number'] ?? null;
                        $masked  = $rawAcc
                            ? str_repeat('•', max(0, strlen($rawAcc) - 4)) . substr($rawAcc, -4)
                            : null;
                        $bankFields = [
                            ['Account Holder', $ob['bank_account_holder'] ?? null],
                            ['Bank Name',      $ob['bank_name'] ?? null],
                            ['Account Number', $masked],
                            ['IFSC Code',      $ob['bank_ifsc'] ?? null],
                            ['Branch',         $ob['bank_branch'] ?? null],
                        ];
                        foreach ($bankFields as [$lbl, $val]):
                        ?>
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="info-label"><?= $lbl ?></div>
                            <div class="info-value <?= empty($val) ? 'empty' : '' ?>">
                                <?= empty($val) ? '—' : htmlspecialchars($val) ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php else: ?>
                <div class="setup-card-body text-muted small py-3">
                    <i class="bi bi-lock me-1"></i>Complete previous steps to unlock.
                </div>
                <?php endif; ?>
            </div>

            <!-- ── STEP 3: Shipping Details ──────────────────── -->
            <?php $s3 = obStep(3, $stepNum, $isComplete); ?>
            <div class="setup-card">
                <div class="setup-card-head">
                    <div class="d-flex align-items-center gap-3">
                        <div class="step-badge <?= $s3 ?>">
                            <?= $s3 === 'done' ? '<i class="bi bi-check-lg"></i>' : '3' ?>
                        </div>
                        <div>
                            <div class="fw-bold" style="color:var(--dark);">Shipping & Return Address</div>
                            <div class="small text-muted">Pickup location and return address</div>
                        </div>
                    </div>
                    <?php if ($s3 !== 'pending'): ?>
                    <button class="btn-edit-step" onclick="openModal('shipping')">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </button>
                    <?php endif; ?>
                </div>
                <?php if ($s3 !== 'pending'): ?>
                <div class="setup-card-body">
                    <div class="row g-4">
                        <!-- Pickup -->
                        <div class="col-12 col-md-6">
                            <div class="fw-semibold small mb-2" style="color:var(--dark);">
                                <i class="bi bi-box-arrow-up-right me-1 text-primary"></i>Pickup Address
                            </div>
                            <div class="row g-2">
                                <?php
                                // ✅ Exact column names from saveShippingDetails()
                                $pickupRows = [
                                    ['Address', $ob['pickup_address'] ?? null],
                                    ['City',    $ob['pickup_city'] ?? null],
                                    ['State',   $ob['pickup_state'] ?? null],
                                    ['PIN',     $ob['pickup_zip'] ?? null],      // ✅ pickup_zip not pickup_pincode
                                    ['Country', $ob['pickup_country'] ?? null],
                                ];
                                foreach ($pickupRows as [$lbl, $val]):
                                ?>
                                <div class="col-6">
                                    <div class="info-label"><?= $lbl ?></div>
                                    <div class="info-value <?= empty($val) ? 'empty' : '' ?>">
                                        <?= empty($val) ? '—' : htmlspecialchars($val) ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <!-- Return -->
                        <div class="col-12 col-md-6">
                            <div class="fw-semibold small mb-2" style="color:var(--dark);">
                                <i class="bi bi-arrow-return-left me-1 text-warning"></i>Return Address
                                <?php if (!empty($ob['return_same_as_pickup'])): ?>
                                    <span class="text-muted fw-normal small">(same as pickup)</span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($ob['return_same_as_pickup'])): ?>
                                <div class="text-muted small">Same as pickup address.</div>
                            <?php else: ?>
                            <div class="row g-2">
                                <?php
                                // ✅ Exact column names from saveShippingDetails()
                                $returnRows = [
                                    ['Address', $ob['return_address'] ?? null],
                                    ['City',    $ob['return_city'] ?? null],
                                    ['State',   $ob['return_state'] ?? null],
                                    ['PIN',     $ob['return_zip'] ?? null],      // ✅ return_zip not return_pincode
                                ];
                                foreach ($returnRows as [$lbl, $val]):
                                ?>
                                <div class="col-6">
                                    <div class="info-label"><?= $lbl ?></div>
                                    <div class="info-value <?= empty($val) ? 'empty' : '' ?>">
                                        <?= empty($val) ? '—' : htmlspecialchars($val) ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="setup-card-body text-muted small py-3">
                    <i class="bi bi-lock me-1"></i>Complete previous steps to unlock.
                </div>
                <?php endif; ?>
            </div>

            <!-- ── STEP 4: Agreement ─────────────────────────── -->
            <?php $s4 = obStep(4, $stepNum, $isComplete); ?>
            <div class="setup-card">
                <div class="setup-card-head">
                    <div class="d-flex align-items-center gap-3">
                        <div class="step-badge <?= $s4 ?>">
                            <?= $s4 === 'done' ? '<i class="bi bi-check-lg"></i>' : '4' ?>
                        </div>
                        <div>
                            <div class="fw-bold" style="color:var(--dark);">Designer Agreement</div>
                            <div class="small text-muted">Platform terms and commission agreement</div>
                        </div>
                    </div>
                    <?php if ($isComplete): ?>
                        <span style="background:#d4edda;color:#155724;font-size:.72rem;font-weight:700;padding:4px 12px;border-radius:4px;">
                            <i class="bi bi-check-circle-fill me-1"></i>Signed
                        </span>
                    <?php elseif ($s4 === 'current'): ?>
                        <a href="<?= BASE_URL ?>/designer/onboarding/agreement"
                           class="btn-edit-step" style="border-color:var(--dark);color:var(--dark);">
                            <i class="bi bi-pen me-1"></i>Sign Now
                        </a>
                    <?php endif; ?>
                </div>
                <?php if ($s4 !== 'pending'): ?>
                <div class="setup-card-body">
                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <div class="info-label">Commission Rate</div>
                            <div class="info-value fw-bold" style="color:var(--gold);">
                                <?= number_format($ob['commission_percentage'] ?? 25, 0) ?>%
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="info-label">Status</div>
                            <div class="info-value">
                                <?php if (!empty($ob['agreement_signed_at'])): ?>
                                    <span style="color:#155724;font-weight:600;">
                                        <i class="bi bi-check-circle-fill me-1"></i>Signed
                                    </span>
                                <?php else: ?>
                                    <span class="empty">Awaiting signature</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if (!empty($ob['agreement_signed_at'])): ?>
                        <div class="col-6 col-md-3">
                            <div class="info-label">Signed On</div>
                            <div class="info-value">
                                <?= date('d M Y, h:i A', strtotime($ob['agreement_signed_at'])) ?>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($ob['agreement_ip'])): ?>
                        <div class="col-6 col-md-3">
                            <div class="info-label">Signed From IP</div>
                            <div class="info-value"><?= htmlspecialchars($ob['agreement_ip']) ?></div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php else: ?>
                <div class="setup-card-body text-muted small py-3">
                    <i class="bi bi-lock me-1"></i>Complete previous steps to unlock.
                </div>
                <?php endif; ?>
            </div>

        </div><!-- /dash-body -->
    </div><!-- /dash-main -->
</div><!-- /dash-wrap -->

<!-- ═══════════════════════════════════════
     MODAL: Business Details
     Fields match controller saveBusiness():
     brand_name, gst_number, pan_number,
     business_registration_number,
     business_type, manufacturing_type, production_capacity
════════════════════════════════════════ -->
<div class="modal fade" id="modal-business" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-shop me-2"></i>Edit Business Details</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div id="alert-business" class="mb-3"></div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Brand Name <span class="text-danger">*</span></label>
                        <input type="text" id="b_brand_name" class="form-control"
                               value="<?= htmlspecialchars($ob['brand_name'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">GST Number</label>
                        <input type="text" id="b_gst_number" class="form-control"
                               placeholder="22AAAAA0000A1Z5" style="text-transform:uppercase;"
                               value="<?= htmlspecialchars($ob['gst_number'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">PAN Number</label>
                        <input type="text" id="b_pan_number" class="form-control"
                               placeholder="AAAAA9999A" style="text-transform:uppercase;"
                               value="<?= htmlspecialchars($ob['pan_number'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Business Registration No.</label>
                        <input type="text" id="b_business_registration_number" class="form-control"
                               value="<?= htmlspecialchars($ob['business_registration_number'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Business Type</label>
                        <select id="b_business_type" class="form-select">
                            <option value="">Select</option>
                            <?php foreach (['Sole Proprietorship','Partnership','Private Limited','LLP','Individual'] as $bt): ?>
                            <option value="<?= $bt ?>" <?= ($ob['business_type'] ?? '') === $bt ? 'selected' : '' ?>><?= $bt ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Manufacturing Type</label>
                        <select id="b_manufacturing_type" class="form-select">
                            <option value="">Select</option>
                            <?php foreach (['In-house','Outsourced','Both','made_to_order'] as $mt): ?>
                            <option value="<?= $mt ?>" <?= ($ob['manufacturing_type'] ?? '') === $mt ? 'selected' : '' ?>><?= ucwords(str_replace('_',' ',$mt)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Monthly Production Capacity (units)</label>
                        <input type="number" id="b_production_capacity" class="form-control"
                               placeholder="e.g. 100"
                               value="<?= htmlspecialchars($ob['production_capacity'] ?? '') ?>">
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button class="btn-edit-step" data-bs-dismiss="modal"><i class="bi bi-x-circle me-2"></i>Cancel</button>
                <button class="btn-edit-step" onclick="saveStep('business')">
                    <i class="bi bi-check-circle me-1"></i>Save Business Details
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════
     MODAL: Bank Details
     Fields match controller saveBank():
     bank_account_holder, bank_account_number,
     bank_name, bank_ifsc, bank_branch
════════════════════════════════════════ -->
<div class="modal fade" id="modal-bank" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-bank me-2"></i>Edit Bank Details</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div id="alert-bank" class="mb-3"></div>
                <div class="alert py-2 small" style="background:#f2e5d2;color:#784c0a;border:none;border-radius:8px;">
                    <i class="bi bi-shield-lock me-1"></i>Bank details are used only for payout processing.
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Account Holder Name <span class="text-danger">*</span></label>
                        <!-- ✅ id prefix bk_ + field = bank_account_holder -->
                        <input type="text" id="bk_bank_account_holder" class="form-control"
                               value="<?= htmlspecialchars($ob['bank_account_holder'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Bank Name <span class="text-danger">*</span></label>
                        <input type="text" id="bk_bank_name" class="form-control"
                               placeholder="e.g. SBI, HDFC, ICICI"
                               value="<?= htmlspecialchars($ob['bank_name'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Account Number <span class="text-danger">*</span></label>
                        <!-- Don't pre-fill account number for security -->
                        <input type="text" id="bk_bank_account_number" class="form-control"
                               placeholder="Enter to update">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Confirm Account Number <span class="text-danger">*</span></label>
                        <input type="text" id="bk_bank_account_number_confirm" class="form-control"
                               placeholder="Re-enter account number">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">IFSC Code <span class="text-danger">*</span></label>
                        <input type="text" id="bk_bank_ifsc" class="form-control"
                               placeholder="SBIN0001234" style="text-transform:uppercase;"
                               value="<?= htmlspecialchars($ob['bank_ifsc'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Branch Name</label>
                        <input type="text" id="bk_bank_branch" class="form-control"
                               value="<?= htmlspecialchars($ob['bank_branch'] ?? '') ?>">
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button class="btn-edit-step" data-bs-dismiss="modal"><i class="bi bi-x-circle me-2"></i>Cancel</button>
                <button class="btn-edit-step" onclick="saveStep('bank')">
                    <i class="bi bi-check-circle me-1"></i>Save Bank Details
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════
     MODAL: Shipping Details
     Fields match controller saveShipping():
     pickup_address, pickup_city, pickup_state,
     pickup_zip, pickup_country,
     return_same_as_pickup,
     return_address, return_city, return_state, return_zip
════════════════════════════════════════ -->
<div class="modal fade" id="modal-shipping" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-truck me-2"></i>Edit Shipping & Return Address</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div id="alert-shipping" class="mb-3"></div>
                <div class="row g-4">
                    <div class="col-12">
                        <h6 class="fw-bold mb-3" style="color:var(--dark);">
                            <i class="bi bi-box-arrow-up-right me-2 text-primary"></i>Pickup Address
                        </h6>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold small">Address <span class="text-danger">*</span></label>
                                <textarea id="sh_pickup_address" class="form-control" rows="2"><?= htmlspecialchars($ob['pickup_address'] ?? '') ?></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">City <span class="text-danger">*</span></label>
                                <input type="text" id="sh_pickup_city" class="form-control"
                                       value="<?= htmlspecialchars($ob['pickup_city'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">State <span class="text-danger">*</span></label>
                                <input type="text" id="sh_pickup_state" class="form-control"
                                       value="<?= htmlspecialchars($ob['pickup_state'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <!-- ✅ pickup_zip not pickup_pincode -->
                                <label class="form-label fw-semibold small">PIN Code <span class="text-danger">*</span></label>
                                <input type="text" id="sh_pickup_zip" class="form-control"
                                       placeholder="6-digit PIN"
                                       value="<?= htmlspecialchars($ob['pickup_zip'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Country</label>
                                <input type="text" id="sh_pickup_country" class="form-control"
                                       value="<?= htmlspecialchars($ob['pickup_country'] ?? 'India') ?>">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 border-top pt-3">
                        <h6 class="fw-bold mb-2" style="color:var(--dark);">
                            <i class="bi bi-arrow-return-left me-2 text-warning"></i>Return Address
                        </h6>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="sh_same_as_pickup"
                                   onchange="toggleReturnFields(this.checked)"
                                   <?= !empty($ob['return_same_as_pickup']) ? 'checked' : '' ?>>
                            <label class="form-check-label fw-semibold small" for="sh_same_as_pickup">
                                Same as pickup address
                            </label>
                        </div>
                        <div id="returnFields" style="<?= !empty($ob['return_same_as_pickup']) ? 'display:none' : '' ?>">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-semibold small">Address</label>
                                    <textarea id="sh_return_address" class="form-control" rows="2"><?= htmlspecialchars($ob['return_address'] ?? '') ?></textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small">City</label>
                                    <input type="text" id="sh_return_city" class="form-control"
                                           value="<?= htmlspecialchars($ob['return_city'] ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small">State</label>
                                    <input type="text" id="sh_return_state" class="form-control"
                                           value="<?= htmlspecialchars($ob['return_state'] ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <!-- ✅ return_zip not return_pincode -->
                                    <label class="form-label fw-semibold small">PIN Code</label>
                                    <input type="text" id="sh_return_zip" class="form-control"
                                           value="<?= htmlspecialchars($ob['return_zip'] ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button class="btn-edit-step" data-bs-dismiss="modal"><i class="bi bi-x-circle me-2"></i>Cancel</button>
                <button class="btn-edit-step" onclick="saveStep('shipping')">
                    <i class="bi bi-check-circle me-1"></i>Save Shipping Details
                </button>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<script>
const BASE = '<?= BASE_URL ?>';

function openModal(step) {
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modal-' + step)).show();
}
function toggleReturnFields(checked) {
    document.getElementById('returnFields').style.display = checked ? 'none' : '';
}
function showAlert(step, success, msg) {
    const el = document.getElementById('alert-' + step);
    el.innerHTML = `<div class="alert alert-${success ? 'success' : 'danger'} py-2 small mb-0">
        <i class="bi bi-${success ? 'check' : 'exclamation'}-circle me-1"></i>${msg}
    </div>`;
    if (success) setTimeout(() => location.reload(), 1100);
}
function gv(id) {
    const el = document.getElementById(id);
    return el ? el.value.trim() : '';
}

async function saveStep(step) {
    const fd = new FormData();

    if (step === 'business') {
        if (!gv('b_brand_name')) { showAlert('business', false, 'Brand name is required.'); return; }
        // ✅ Appended keys must match $this->input('xxx') in saveBusiness()
        fd.append('brand_name',                   gv('b_brand_name'));
        fd.append('gst_number',                   gv('b_gst_number'));
        fd.append('pan_number',                   gv('b_pan_number'));
        fd.append('business_registration_number', gv('b_business_registration_number'));
        fd.append('business_type',                gv('b_business_type'));
        fd.append('manufacturing_type',           gv('b_manufacturing_type'));
        fd.append('production_capacity',          gv('b_production_capacity'));

    } else if (step === 'bank') {
        if (!gv('bk_bank_account_holder') || !gv('bk_bank_name') ||
            !gv('bk_bank_account_number') || !gv('bk_bank_ifsc')) {
            showAlert('bank', false, 'Account holder, bank name, account number and IFSC are required.'); return;
        }
        if (gv('bk_bank_account_number') !== gv('bk_bank_account_number_confirm')) {
            showAlert('bank', false, 'Account numbers do not match.'); return;
        }
        // ✅ Must match $this->input('bank_account_holder') etc. in saveBank()
        fd.append('bank_account_holder', gv('bk_bank_account_holder'));
        fd.append('bank_name',           gv('bk_bank_name'));
        fd.append('bank_account_number', gv('bk_bank_account_number'));
        fd.append('bank_ifsc',           gv('bk_bank_ifsc').toUpperCase());
        fd.append('bank_branch',         gv('bk_bank_branch'));

    } else if (step === 'shipping') {
        if (!gv('sh_pickup_address') || !gv('sh_pickup_city') ||
            !gv('sh_pickup_state')   || !gv('sh_pickup_zip')) {
            showAlert('shipping', false, 'Pickup address, city, state and PIN are required.'); return;
        }
        const same = document.getElementById('sh_same_as_pickup').checked;
        // ✅ Must match $this->input('pickup_address') etc. in saveShipping()
        fd.append('pickup_address',       gv('sh_pickup_address'));
        fd.append('pickup_city',          gv('sh_pickup_city'));
        fd.append('pickup_state',         gv('sh_pickup_state'));
        fd.append('pickup_zip',           gv('sh_pickup_zip'));   // ✅ pickup_zip
        fd.append('pickup_country',       gv('sh_pickup_country') || 'India');
        fd.append('return_same_as_pickup',same ? '1' : '0');
        if (!same) {
            fd.append('return_address', gv('sh_return_address'));
            fd.append('return_city',    gv('sh_return_city'));
            fd.append('return_state',   gv('sh_return_state'));
            fd.append('return_zip',     gv('sh_return_zip'));     // ✅ return_zip
        }
    }

    const urls = {
        business: `${BASE}/designer/onboarding/business/save`,
        bank:     `${BASE}/designer/onboarding/bank/save`,
        shipping: `${BASE}/designer/onboarding/shipping/save`,
    };

    try {
        const res  = await fetch(urls[step], { method:'POST', body:fd });
        const data = await res.json();
        showAlert(step, data.success, data.message || (data.success ? 'Saved successfully!' : 'Failed to save.'));
    } catch(e) {
        showAlert(step, false, 'Network error. Please try again.');
    }
}
</script>
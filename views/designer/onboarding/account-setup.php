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

            $businessTypeOptions = [
                'sole_proprietor' => 'Sole Proprietor',
                'partnership'     => 'Partnership',
                'private_limited' => 'Private Limited',
                'llp'             => 'LLP',
                'other'           => 'Other',
            ];
            $mfgTypeOptions = [
                'made_to_order' => 'Made to Order',
                'ready_stock'   => 'Ready Stock',
                'both'          => 'Both',
            ];
            ?>

            <!-- Progress Bar -->
            <div class="progress-wrap">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="fw-bold setup-progress-title">Setup Progress</div>
                    <?php if ($isComplete): ?>
                        <span class="badge-setup-complete">
                            <i class="bi bi-patch-check-fill me-1"></i>Complete
                        </span>
                    <?php else: ?>
                        <span class="badge-setup-pending">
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
                    <a href="<?= $continueUrl ?>" class="btn btn-sm fw-bold btn-continue-setup">
                        <i class="bi bi-arrow-right-circle me-1"></i>Continue Setup
                    </a>
                    <span class="small text-muted ms-2">Pick up where you left off</span>
                </div>
                <?php endif; ?>
            </div>

            <!-- ══ STEP 1: Business Details ══════════════════════════════ -->
            <?php $s1 = obStep(1, $stepNum, $isComplete); ?>
            <div class="setup-card">
                <div class="setup-card-head">
                    <div class="d-flex align-items-center gap-3">
                        <div class="step-badge <?= $s1 ?>">
                            <?= $s1 === 'done' ? '<i class="bi bi-check-lg"></i>' : '1' ?>
                        </div>
                        <div>
                            <div class="fw-bold setup-step-title">Business Details</div>
                            <div class="small text-muted">Brands, GST, PAN, business type</div>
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

                    <!-- ── Brands section ── -->
                    <div class="mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="info-label mb-0">Your Brands</div>
                            <button type="button"
                                    class="btn btn-sm btn-add-brand-outline"
                                    onclick="openModal('brands')">
                                <i class="bi bi-plus-circle me-1"></i>Add Brand
                            </button>
                        </div>

                        <?php if (empty($brands)): ?>
                        <div class="text-muted small">
                            No brands added yet.
                            <button type="button" onclick="openModal('brands')" class="btn-link-gold">
                                Add your first brand →
                            </button>
                        </div>
                        <?php else: ?>
                        <div class="d-flex flex-wrap gap-2" id="brandPillsDisplay">
                            <?php foreach ($brands as $b):
                                $st = $b['status'] ?? 'approved';
                                $stCls = match($st) {
                                    'approved' => 'b-status approved',
                                    'pending'  => 'b-status pending',
                                    'rejected' => 'b-status rejected',
                                    default    => 'b-status',
                                };
                            ?>
                            <div class="brand-pills-box" id="brand-pill-<?= $b['id'] ?>">
                                <?php if (!empty($b['brand_logo']) && $b['brand_logo'] !== 'default.jpg'): ?>
                                <img src="<?= BASE_URL ?>/public/images/brands/<?= htmlspecialchars($logo) ?>" class="brand-pill-logo">
                                <?php else: ?>
                                <div class="brand-pill-logo-placeholder">
                                    <i class="bi bi-shop"></i>
                                </div>
                                <?php endif; ?>
                                <span class="brand-pill-name">
                                    <?= htmlspecialchars($b['name']) ?>
                                </span>
                                <span class="<?= $stCls ?>">
                                    <?= ucfirst($st) ?>
                                </span>
                                <?php if ($st === 'pending'): ?>
                                <button type="button"
                                        onclick="deleteBrand(<?= $b['id'] ?>, this)"
                                        class="brand-pill-remove" title="Remove">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- ── Other business fields ── -->
                    <div class="row g-3">
                        <?php
                        $bizFields = [
                            ['GST Number',          $ob['gst_number']                   ?? null],
                            ['PAN Number',          $ob['pan_number']                   ?? null],
                            ['Business Type',       $businessTypeOptions[$ob['business_type'] ?? ''] ?? ($ob['business_type'] ?? null)],
                            ['Reg. Number',         $ob['business_registration_number'] ?? null],
                            ['Manufacturing Type',  $mfgTypeOptions[$ob['manufacturing_type'] ?? ''] ?? ($ob['manufacturing_type'] ?? null)],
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

            <!-- ══ STEP 2: Bank Details ══════════════════════════════════ -->
            <?php $s2 = obStep(2, $stepNum, $isComplete); ?>
            <div class="setup-card">
                <div class="setup-card-head">
                    <div class="d-flex align-items-center gap-3">
                        <div class="step-badge <?= $s2 ?>">
                            <?= $s2 === 'done' ? '<i class="bi bi-check-lg"></i>' : '2' ?>
                        </div>
                        <div>
                            <div class="fw-bold setup-step-title">Bank Details</div>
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
                        $rawAcc  = $ob['bank_account_number'] ?? null;
                        $masked  = $rawAcc
                            ? str_repeat('•', max(0, strlen($rawAcc) - 4)) . substr($rawAcc, -4)
                            : null;
                        foreach ([
                            ['Account Holder', $ob['bank_account_holder'] ?? null],
                            ['Bank Name',      $ob['bank_name']           ?? null],
                            ['Account Number', $masked],
                            ['IFSC Code',      $ob['bank_ifsc']           ?? null],
                            ['Branch',         $ob['bank_branch']         ?? null],
                        ] as [$lbl, $val]):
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

            <!-- ══ STEP 3: Shipping Details ══════════════════════════════ -->
            <?php $s3 = obStep(3, $stepNum, $isComplete); ?>
            <div class="setup-card">
                <div class="setup-card-head">
                    <div class="d-flex align-items-center gap-3">
                        <div class="step-badge <?= $s3 ?>">
                            <?= $s3 === 'done' ? '<i class="bi bi-check-lg"></i>' : '3' ?>
                        </div>
                        <div>
                            <div class="fw-bold setup-step-title">Shipping & Return Address</div>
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
                        <div class="col-12 col-md-6">
                            <div class="fw-semibold small mb-2 address-section-title">
                                <i class="bi bi-box-arrow-up-right me-1 text-primary"></i>Pickup Address
                            </div>
                            <div class="row g-2">
                                <?php foreach ([
                                    ['Address', $ob['pickup_address'] ?? null],
                                    ['City',    $ob['pickup_city']    ?? null],
                                    ['State',   $ob['pickup_state']   ?? null],
                                    ['PIN',     $ob['pickup_zip']     ?? null],
                                    ['Country', $ob['pickup_country'] ?? null],
                                ] as [$lbl, $val]): ?>
                                <div class="col-6">
                                    <div class="info-label"><?= $lbl ?></div>
                                    <div class="info-value <?= empty($val) ? 'empty' : '' ?>">
                                        <?= empty($val) ? '—' : htmlspecialchars($val) ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="fw-semibold small mb-2 address-section-title">
                                <i class="bi bi-arrow-return-left me-1 text-warning"></i>Return Address
                                <?php if (!empty($ob['return_same_as_pickup'])): ?>
                                <span class="text-muted fw-normal small">(same as pickup)</span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($ob['return_same_as_pickup'])): ?>
                                <div class="text-muted small">Same as pickup address.</div>
                            <?php else: ?>
                            <div class="row g-2">
                                <?php foreach ([
                                    ['Address', $ob['return_address'] ?? null],
                                    ['City',    $ob['return_city']    ?? null],
                                    ['State',   $ob['return_state']   ?? null],
                                    ['PIN',     $ob['return_zip']     ?? null],
                                ] as [$lbl, $val]): ?>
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

            <!-- ══ STEP 4: Agreement ══════════════════════════════════════ -->
            <?php $s4 = obStep(4, $stepNum, $isComplete); ?>
            <div class="setup-card">
                <div class="setup-card-head">
                    <div class="d-flex align-items-center gap-3">
                        <div class="step-badge <?= $s4 ?>">
                            <?= $s4 === 'done' ? '<i class="bi bi-check-lg"></i>' : '4' ?>
                        </div>
                        <div>
                            <div class="fw-bold setup-step-title">Designer Agreement</div>
                            <div class="small text-muted">Platform terms and commission agreement</div>
                        </div>
                    </div>
                    <?php if ($isComplete): ?>
                        <span class="badge-agreement-signed">
                            <i class="bi bi-check-circle-fill me-1"></i>Signed
                        </span>
                    <?php elseif ($s4 === 'current'): ?>
                        <a href="<?= BASE_URL ?>/designer/onboarding/agreement"
                           class="btn-edit-step btn-edit-step-dark">
                            <i class="bi bi-pen me-1"></i>Sign Now
                        </a>
                    <?php endif; ?>
                </div>
                <?php if ($s4 !== 'pending'): ?>
                <div class="setup-card-body">
                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <div class="info-label">Commission Rate</div>
                            <div class="info-value fw-bold commission-rate-value">
                                <?= number_format($ob['commission_percentage'] ?? 25, 0) ?>%
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="info-label">Status</div>
                            <div class="info-value">
                                <?php if (!empty($ob['agreement_signed_at'])): ?>
                                    <span class="agreement-status-signed">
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

<!-- ══ MODAL: Add Brand (inline — no redirect) ══════════════════════════ -->
<div class="modal fade" id="modal-brands" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-shop me-2"></i>Add a Brand
                </h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div id="alert-brands" class="mb-3"></div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">
                        Brand Name <span class="text-danger">*</span>
                    </label>
                    <div class="brand-name-input-wrap">
                        <input type="text" id="nb_name" class="form-control"
                               placeholder="e.g. Silk &amp; Thread"
                               maxlength="100" autocomplete="off"
                               oninput="onBrandNameInput(this)">
                        <span id="nb_icon" class="brand-name-status-icon"></span>
                    </div>
                    <div id="nb_feedback" class="brand-name-feedback"></div>
                    <!-- Suggestions -->
                    <div id="nb_suggestions" class="brand-name-suggestions"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">
                        Description
                        <span class="text-muted fw-normal">(optional)</span>
                    </label>
                    <textarea id="nb_desc" class="form-control" rows="2"
                              maxlength="500"
                              placeholder="Brief description of your brand style..."></textarea>
                </div>

                <div class="mb-1">
                    <label class="form-label fw-semibold small">
                        Logo
                        <span class="text-muted fw-normal">(optional · JPG/PNG/SVG · max 1 MB)</span>
                    </label>
                    <input type="file" id="nb_logo" class="form-control form-control-sm"
                           accept="image/jpeg,image/png,image/webp,image/svg+xml"
                           onchange="previewBrandLogo(this)">
                    <img id="nb_logo_preview" src="" alt="Preview" class="brand-logo-modal-preview">
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button class="btn-edit-step" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Cancel
                </button>
                <button class="btn-edit-step" id="nb_submitBtn"
                        onclick="submitBrand()" disabled>
                    <i class="bi bi-send me-1"></i>Submit for Approval
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ══ MODAL: Edit Business Details ════════════════════════════════════ -->
<div class="modal fade" id="modal-business" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-shop me-2"></i>Edit Business Details
                </h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div id="alert-business" class="mb-3"></div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">GST Number</label>
                        <input type="text" id="b_gst_number" class="form-control input-uppercase"
                               placeholder="22AAAAA0000A1Z5"
                               value="<?= htmlspecialchars($ob['gst_number'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">PAN Number</label>
                        <input type="text" id="b_pan_number" class="form-control input-uppercase"
                               placeholder="AAAAA9999A"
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
                            <option value="">— Select —</option>
                            <?php foreach ($businessTypeOptions as $val => $lbl): ?>
                            <option value="<?= $val ?>"
                                <?= ($ob['business_type'] ?? '') === $val ? 'selected' : '' ?>>
                                <?= $lbl ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Manufacturing Type</label>
                        <select id="b_manufacturing_type" class="form-select">
                            <option value="">— Select —</option>
                            <?php foreach ($mfgTypeOptions as $val => $lbl): ?>
                            <option value="<?= $val ?>"
                                <?= ($ob['manufacturing_type'] ?? '') === $val ? 'selected' : '' ?>>
                                <?= $lbl ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Monthly Production Capacity (units)</label>
                        <input type="number" id="b_production_capacity" class="form-control"
                               placeholder="e.g. 100" min="1"
                               value="<?= htmlspecialchars($ob['production_capacity'] ?? '') ?>">
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button class="btn-edit-step" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Cancel
                </button>
                <button class="btn-edit-step" onclick="saveStep('business')">
                    <i class="bi bi-check-circle me-1"></i>Save Business Details
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ══ MODAL: Bank Details ═══════════════════════════════════════════════ -->
<div class="modal fade" id="modal-bank" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-bank me-2"></i>Edit Bank Details
                </h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div id="alert-bank" class="mb-3"></div>
                <div class="alert py-2 small bank-security-note">
                    <i class="bi bi-shield-lock me-1"></i>Bank details are used only for payout processing.
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Account Holder Name <span class="text-danger">*</span></label>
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
                        <input type="text" id="bk_bank_ifsc" class="form-control input-uppercase"
                               placeholder="SBIN0001234"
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
                <button class="btn-edit-step" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Cancel
                </button>
                <button class="btn-edit-step" onclick="saveStep('bank')">
                    <i class="bi bi-check-circle me-1"></i>Save Bank Details
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ══ MODAL: Shipping Details ═══════════════════════════════════════════ -->
<div class="modal fade" id="modal-shipping" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-truck me-2"></i>Edit Shipping & Return Address
                </h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div id="alert-shipping" class="mb-3"></div>
                <div class="row g-4">
                    <div class="col-12">
                        <h6 class="fw-bold mb-3 address-modal-heading">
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
                        <h6 class="fw-bold mb-2 address-modal-heading">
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
                        <div id="returnFields" class="<?= !empty($ob['return_same_as_pickup']) ? 'd-none' : '' ?>">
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
                <button class="btn-edit-step" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Cancel
                </button>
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
const BASE       = '<?= BASE_URL ?>';
const DESIGNER_ID = <?= (int)$designer['id'] ?>;

// ── Modal helper ──────────────────────────────────────────────
function openModal(step) {
    // Reset brand modal when opening
    if (step === 'brands') {
        document.getElementById('nb_name').value          = '';
        document.getElementById('nb_desc').value          = '';
        document.getElementById('nb_logo').value          = '';
        document.getElementById('nb_feedback').textContent = '';
        document.getElementById('nb_icon').textContent    = '';
        document.getElementById('nb_suggestions').style.display = 'none';
        document.getElementById('nb_logo_preview').style.display = 'none';
        document.getElementById('nb_submitBtn').disabled  = true;
        document.getElementById('alert-brands').innerHTML = '';
        brandNameValid = false;
    }
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modal-' + step)).show();
}

function toggleReturnFields(checked) {
    document.getElementById('returnFields').classList.toggle('d-none', checked);
}

// ══ BRAND ADD LOGIC ═══════════════════════════════════════════

let brandNameTimer = null;
let brandNameValid = false;

function onBrandNameInput(input) {
    const name  = input.value.trim();
    const fb    = document.getElementById('nb_feedback');
    const icon  = document.getElementById('nb_icon');
    const btn   = document.getElementById('nb_submitBtn');
    const sugg  = document.getElementById('nb_suggestions');

    brandNameValid = false;
    btn.disabled   = true;
    sugg.style.display = 'none';

    if (name.length === 0) { fb.textContent = ''; icon.textContent = ''; return; }
    if (name.length < 2)   {
        fb.textContent = 'Minimum 2 characters';
        fb.classList.add('feedback-error');
        fb.classList.remove('feedback-success', 'feedback-warning');
        icon.textContent = '';
        return;
    }

    fb.textContent   = 'Checking…';
    fb.classList.remove('feedback-error', 'feedback-success', 'feedback-warning');
    icon.textContent = '';

    clearTimeout(brandNameTimer);
    brandNameTimer = setTimeout(async () => {
        try {
            const res  = await fetch(BASE + '/designer/brands/check?name=' + encodeURIComponent(name),
                { credentials: 'same-origin' });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();

            if (data.available) {
                fb.textContent   = '✓ "' + name + '" is available';
                fb.classList.add('feedback-success');
                fb.classList.remove('feedback-error', 'feedback-warning');
                icon.textContent = '✅';
                brandNameValid   = true;
                btn.disabled     = false;
            } else {
                const c   = data.conflict || {};
                const who = c.is_global
                    ? 'a global brand'
                    : (c.designer_id == DESIGNER_ID ? 'your own brand' : "another designer's brand");
                fb.innerHTML = '✗ Already exists as <strong>' + who + '</strong>';
                fb.classList.add('feedback-error');
                fb.classList.remove('feedback-success', 'feedback-warning');
                icon.textContent = '❌';
                brandNameValid   = false;
            }

            // Suggestions
            if (data.suggestions && data.suggestions.length) {
                let html = '<div class="suggestion-header">Similar names:</div>';
                data.suggestions.forEach(s => {
                    const st = s.status || 'approved';
                    const stCls = st === 'approved' ? 'sugg-badge-approved' : st === 'pending' ? 'sugg-badge-pending' : 'sugg-badge-rejected';
                    html += `<div class="suggestion-row">
                        <span class="suggestion-name">${s.name}</span>
                        <span class="suggestion-badge ${stCls}">${st}</span>
                    </div>`;
                });
                sugg.innerHTML     = html;
                sugg.style.display = 'block';
            }

        } catch(err) {
            // On error let them submit anyway
            fb.textContent   = 'Could not verify — proceed with caution';
            fb.classList.add('feedback-warning');
            fb.classList.remove('feedback-error', 'feedback-success');
            icon.textContent = '';
            brandNameValid   = true;
            btn.disabled     = false;
        }
    }, 400);
}

// Hide suggestions on outside click
document.addEventListener('click', e => {
    if (!e.target.closest('#modal-brands'))
        document.getElementById('nb_suggestions').style.display = 'none';
});

function previewBrandLogo(input) {
    const preview = document.getElementById('nb_logo_preview');
    if (input.files && input.files[0]) {
        if (input.files[0].size > 1024 * 1024) {
            alert('Logo exceeds 1 MB. Please choose a smaller file.');
            input.value = '';
            preview.style.display = 'none';
            return;
        }
        const reader = new FileReader();
        reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; };
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
    }
}

async function submitBrand() {
    const name = document.getElementById('nb_name').value.trim();
    if (!name) return;

    const btn     = document.getElementById('nb_submitBtn');
    const alertEl = document.getElementById('alert-brands');
    btn.disabled  = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Submitting…';

    const fd = new FormData();
    fd.append('brand_name',        name);
    fd.append('brand_description', document.getElementById('nb_desc').value.trim());
    const logo = document.getElementById('nb_logo').files[0];
    if (logo) fd.append('brand_logo', logo);

    try {
        const res  = await fetch(BASE + '/designer/brands/add',
            { method: 'POST', body: fd, credentials: 'same-origin' });
        const data = await res.json();

        if (data.success) {
            // Show success inside modal
            alertEl.innerHTML = `<div class="alert alert-success py-2 small mb-0">
                <i class="bi bi-check-circle me-1"></i>${data.message}
            </div>`;
            // Append new brand pill to the display — no page reload
            appendBrandPill(data.brand);
            // Reset form fields, keep modal open so designer can add another
            document.getElementById('nb_name').value          = '';
            document.getElementById('nb_desc').value          = '';
            document.getElementById('nb_logo').value          = '';
            document.getElementById('nb_logo_preview').style.display = 'none';
            document.getElementById('nb_feedback').textContent = '';
            document.getElementById('nb_icon').textContent    = '';
            document.getElementById('nb_suggestions').style.display = 'none';
            brandNameValid = false;
        } else {
            alertEl.innerHTML = `<div class="alert alert-danger py-2 small mb-0">
                <i class="bi bi-exclamation-circle me-1"></i>${data.message}
            </div>`;
        }
    } catch(e) {
        alertEl.innerHTML = `<div class="alert alert-danger py-2 small mb-0">
            Network error. Please try again.
        </div>`;
    }

    btn.disabled  = false;
    btn.innerHTML = '<i class="bi bi-send me-1"></i>Submit for Approval';
}

// Append brand pill to the page without reload
function appendBrandPill(brand) {
    // Remove "no brands" message if present
    const noMsg = document.querySelector('#brandPillsDisplay')?.parentElement
        ?.querySelector('.text-muted.small');

    // Get or create the pills container
    let container = document.getElementById('brandPillsDisplay');
    if (!container) {
        // Replace the "no brands" text with a pill container
        const parent = document.querySelector('.info-label')?.closest('.mb-3');
        if (parent) {
            const emptyDiv = parent.querySelector('.text-muted.small');
            if (emptyDiv) emptyDiv.remove();
            container = document.createElement('div');
            container.className = 'd-flex flex-wrap gap-2';
            container.id        = 'brandPillsDisplay';
            parent.appendChild(container);
        }
    }

    if (!container) return;

    const pill = document.createElement('div');
    pill.id    = 'brand-pill-' + brand.id;
    pill.className = 'brand-pills-box';
    pill.innerHTML = `
        <div class="brand-pill-logo-placeholder">
            <i class="bi bi-shop"></i>
        </div>
        <span class="brand-pill-name">
            ${brand.name}
        </span>
        <span class="b-status pending">
            Pending
        </span>
        <button type="button"
                onclick="deleteBrand(${brand.id}, this)"
                class="brand-pill-remove" title="Remove">
            <i class="bi bi-x-circle"></i>
        </button>`;
    container.appendChild(pill);
}

// Delete a pending brand pill
async function deleteBrand(id, btn) {
    if (!confirm('Remove this pending brand?')) return;
    try {
        const res  = await fetch(BASE + '/designer/brands/delete/' + id,
            { method: 'POST', credentials: 'same-origin' });
        const data = await res.json();
        if (data.success) {
            document.getElementById('brand-pill-' + id)?.remove();
            // If no pills left, show empty message
            const container = document.getElementById('brandPillsDisplay');
            if (container && container.children.length === 0) {
                container.outerHTML = `<div class="text-muted small">
                    No brands added yet.
                    <button type="button" onclick="openModal('brands')" class="btn-link-gold">
                        Add your first brand →
                    </button>
                </div>`;
            }
        } else {
            alert(data.message || 'Could not remove brand');
        }
    } catch(e) {
        alert('Network error. Please try again.');
    }
}

// ══ STEP SAVE LOGIC ═══════════════════════════════════════════

function showAlert(step, success, msg) {
    const el = document.getElementById('alert-' + step);
    if (!el) return;
    el.innerHTML = `<div class="alert alert-${success ? 'success' : 'danger'} py-2 small mb-0">
        <i class="bi bi-${success ? 'check' : 'exclamation'}-circle me-1"></i>${msg}
    </div>`;
    if (success) setTimeout(() => location.reload(), 1000);
}

function gv(id) {
    const el = document.getElementById(id);
    return el ? el.value.trim() : '';
}

async function saveStep(step) {
    const fd = new FormData();

    if (step === 'business') {
        fd.append('gst_number',                   gv('b_gst_number'));
        fd.append('pan_number',                   gv('b_pan_number'));
        fd.append('business_registration_number', gv('b_business_registration_number'));
        fd.append('business_type',                gv('b_business_type'));
        fd.append('manufacturing_type',           gv('b_manufacturing_type'));
        fd.append('production_capacity',          gv('b_production_capacity'));

    } else if (step === 'bank') {
        if (!gv('bk_bank_account_holder') || !gv('bk_bank_name') ||
            !gv('bk_bank_account_number') || !gv('bk_bank_ifsc')) {
            showAlert('bank', false, 'Account holder, bank name, account number and IFSC are required.');
            return;
        }
        if (gv('bk_bank_account_number') !== gv('bk_bank_account_number_confirm')) {
            showAlert('bank', false, 'Account numbers do not match.');
            return;
        }
        fd.append('bank_account_holder', gv('bk_bank_account_holder'));
        fd.append('bank_name',           gv('bk_bank_name'));
        fd.append('bank_account_number', gv('bk_bank_account_number'));
        fd.append('bank_ifsc',           gv('bk_bank_ifsc').toUpperCase());
        fd.append('bank_branch',         gv('bk_bank_branch'));

    } else if (step === 'shipping') {
        if (!gv('sh_pickup_address') || !gv('sh_pickup_city') ||
            !gv('sh_pickup_state')   || !gv('sh_pickup_zip')) {
            showAlert('shipping', false, 'Pickup address, city, state and PIN are required.');
            return;
        }
        const same = document.getElementById('sh_same_as_pickup').checked;
        fd.append('pickup_address',        gv('sh_pickup_address'));
        fd.append('pickup_city',           gv('sh_pickup_city'));
        fd.append('pickup_state',          gv('sh_pickup_state'));
        fd.append('pickup_zip',            gv('sh_pickup_zip'));
        fd.append('pickup_country',        gv('sh_pickup_country') || 'India');
        fd.append('return_same_as_pickup', same ? '1' : '0');
        if (!same) {
            fd.append('return_address', gv('sh_return_address'));
            fd.append('return_city',    gv('sh_return_city'));
            fd.append('return_state',   gv('sh_return_state'));
            fd.append('return_zip',     gv('sh_return_zip'));
        }
    }

    const urls = {
        business: `${BASE}/designer/onboarding/business/save`,
        bank:     `${BASE}/designer/onboarding/bank/save`,
        shipping: `${BASE}/designer/onboarding/shipping/save`,
    };

    try {
        const res  = await fetch(urls[step], { method: 'POST', body: fd });
        const data = await res.json();
        showAlert(step, data.success,
            data.message || (data.success ? 'Saved!' : 'Failed to save.'));
    } catch(e) {
        showAlert(step, false, 'Network error. Please try again.');
    }
}
</script>
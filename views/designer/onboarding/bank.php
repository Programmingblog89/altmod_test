<?php 
$pageCss = ['designer', 'style'];
ob_start(); 
?>

<div class="onboard-header">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <span class="step-badge">Step 2 of 4</span>
                <h4 class="mb-0 mt-2">Bank Account Details</h4>
                <p class="mb-0 opacity-75 small">For receiving your sales payouts</p>
            </div>
            <div style="width:200px;">
                <div class="step-progress">
                    <div class="sp-dot done"></div>
                    <div class="sp-dot active"></div>
                    <div class="sp-dot"></div>
                    <div class="sp-dot"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="py-5 business_wrapper">
    <div class="container">

        <div class="security-note mb-4">
            <i class="bi bi-shield-lock-fill text-success me-2"></i>
            <strong>Secure:</strong> Your bank details are encrypted and only used for payout transfers. We never charge your account.
        </div>

        <div id="alertBox"></div>

        <form id="bankForm">
            <div class="form-card card p-4 mb-4">
                <div class="section-title"><i class="bi bi-bank me-1"></i> Bank Account Information</div>
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label">Account Holder Name <span class="text-danger">*</span></label>
                        <input type="text" name="bank_account_holder" class="form-control"
                               placeholder="As per your bank records"
                               value="<?= htmlspecialchars($onboarding['bank_account_holder'] ?? $designer['first_name'] . ' ' . $designer['last_name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Bank Account Number <span class="text-danger">*</span></label>
                        <input type="text" name="bank_account_number" class="form-control"
                               placeholder="Enter account number"
                               value="<?= htmlspecialchars($onboarding['bank_account_number'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">IFSC Code <span class="text-danger">*</span></label>
                        <input type="text" name="bank_ifsc" class="form-control input-uppercase"
                               placeholder="e.g. SBIN0001234"
                               value="<?= htmlspecialchars($onboarding['bank_ifsc'] ?? '') ?>"
                               maxlength="11" required>
                        <div class="form-text">11-character IFSC code on your cheque</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Bank Name <span class="text-danger">*</span></label>
                        <input type="text" name="bank_name" class="form-control"
                               placeholder="e.g. State Bank of India"
                               value="<?= htmlspecialchars($onboarding['bank_name'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Branch Name</label>
                        <input type="text" name="bank_branch" class="form-control"
                               placeholder="e.g. MG Road, Bengaluru"
                               value="<?= htmlspecialchars($onboarding['bank_branch'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <div class="form-card card p-4 mb-4">
                <div class="section-title"><i class="bi bi-calendar-check me-1"></i> Payout Information</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Commission Rate</label>
                        <input type="text" class="form-control readonly-field" value="25% (Platform Fee)" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Payout Schedule</label>
                        <input type="text" class="form-control readonly-field" value="Every 15 Days (Bi-weekly)" readonly>
                    </div>
                    <div class="col-12">
                        <div class="payout-example-box">
                            <strong>Payout Example:</strong> If your product sells for ₹10,000 — ALTmod deducts 25% (₹2,500) and you receive ₹7,500 within 15 days of delivery confirmation.
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <a href="<?= BASE_URL ?>/designer/onboarding/business" class="btn back-btn">← Back</a>
                <button type="submit" class="btn btn-save">Save & Continue →</button>
            </div>
        </form>

    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<script>
document.getElementById('bankForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = this.querySelector('[type=submit]');
    btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Saving...';

    const formData = new FormData(this);
    try {
        const res  = await fetch('<?= BASE_URL ?>/designer/onboarding/bank/save', { method: 'POST', body: formData });
        const data = await res.json();
        const box  = document.getElementById('alertBox');
        if (data.success) {
            box.innerHTML = '<div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>' + data.message + '</div>';
            setTimeout(() => window.location = '<?= BASE_URL ?>/designer/onboarding/shipping', 800);
        } else {
            box.innerHTML = '<div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i>' + data.message + '</div>';
        }
    } catch(err) {
        document.getElementById('alertBox').innerHTML = '<div class="alert alert-danger">Server error. Please try again.</div>';
    }
    btn.disabled = false; btn.innerHTML = 'Save & Continue →';
});
</script>
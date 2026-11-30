<?php 
$pageCss = ['designer', 'style'];
ob_start(); 
?>

<div class="onboard-header">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <span class="step-badge">Step 3 of 4</span>
                <h4 class="mb-0 mt-2">Shipping Address</h4>
                <p class="mb-0 opacity-75 small">Where will you ship orders from?</p>
            </div>
            <div style="width:200px;">
                <div class="step-progress">
                    <div class="sp-dot done"></div>
                    <div class="sp-dot done"></div>
                    <div class="sp-dot active"></div>
                    <div class="sp-dot"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="py-5 business_wrapper">
    <div class="container">

        <div id="alertBox"></div>

        <form id="shippingForm">
            <div class="form-card card p-4 mb-4">
                <div class="section-title"><i class="bi bi-geo-alt-fill me-1"></i> Pickup / Dispatch Address</div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Full Address <span class="text-danger">*</span></label>
                        <textarea name="pickup_address" class="form-control" rows="2"
                                  placeholder="House/Shop No, Street, Area"
                                  required><?= htmlspecialchars($onboarding['pickup_address'] ?? $designer['complete_address'] ?? '') ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">City <span class="text-danger">*</span></label>
                        <input type="text" name="pickup_city" class="form-control"
                               value="<?= htmlspecialchars($onboarding['pickup_city'] ?? $designer['city'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">State <span class="text-danger">*</span></label>
                        <input type="text" name="pickup_state" class="form-control"
                               value="<?= htmlspecialchars($onboarding['pickup_state'] ?? $designer['state'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">PIN <span class="text-danger">*</span></label>
                        <input type="text" name="pickup_zip" class="form-control"
                               value="<?= htmlspecialchars($onboarding['pickup_zip'] ?? $designer['zip_code'] ?? '') ?>"
                               maxlength="6" pattern="[0-9]{6}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Country</label>
                        <input type="text" name="pickup_country" class="form-control"
                               value="<?= htmlspecialchars($onboarding['pickup_country'] ?? 'India') ?>">
                    </div>
                </div>
            </div>

            <div class="form-card card p-4 mb-4">
                <div class="section-title"><i class="bi bi-arrow-return-left me-1"></i> Return Address</div>
                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="returnSame" name="return_same_as_pickup"
                               value="1" <?= ($onboarding['return_same_as_pickup'] ?? 1) ? 'checked' : '' ?> onchange="toggleReturn()">
                        <label class="form-check-label fw-semibold" for="returnSame">
                            Same as pickup address
                        </label>
                    </div>
                </div>
                <div id="returnFields" class="<?= ($onboarding['return_same_as_pickup'] ?? 1) ? 'd-none' : '' ?>">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Return Address</label>
                            <textarea name="return_address" class="form-control" rows="2"
                                      placeholder="Return pickup address"><?= htmlspecialchars($onboarding['return_address'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">City</label>
                            <input type="text" name="return_city" class="form-control"
                                   value="<?= htmlspecialchars($onboarding['return_city'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">State</label>
                            <input type="text" name="return_state" class="form-control"
                                   value="<?= htmlspecialchars($onboarding['return_state'] ?? '') ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">PIN</label>
                            <input type="text" name="return_zip" class="form-control"
                                   value="<?= htmlspecialchars($onboarding['return_zip'] ?? '') ?>" maxlength="6">
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <a href="<?= BASE_URL ?>/designer/onboarding/bank" class="btn back-btn">← Back</a>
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
function toggleReturn() {
    document.getElementById('returnFields').classList.toggle(
        'd-none',
        document.getElementById('returnSame').checked
    );
}

document.getElementById('shippingForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = this.querySelector('[type=submit]');
    btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Saving...';

    const formData = new FormData(this);
    if (!document.getElementById('returnSame').checked) {
        formData.delete('return_same_as_pickup');
    }

    try {
        const res  = await fetch('<?= BASE_URL ?>/designer/onboarding/shipping/save', { method: 'POST', body: formData });
        const data = await res.json();
        const box  = document.getElementById('alertBox');
        if (data.success) {
            box.innerHTML = '<div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>' + data.message + '</div>';
            setTimeout(() => window.location = '<?= BASE_URL ?>/designer/onboarding/agreement', 800);
        } else {
            box.innerHTML = '<div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i>' + data.message + '</div>';
        }
    } catch(err) {
        document.getElementById('alertBox').innerHTML = '<div class="alert alert-danger">Server error. Please try again.</div>';
    }
    btn.disabled = false; btn.innerHTML = 'Save & Continue →';
});
</script>
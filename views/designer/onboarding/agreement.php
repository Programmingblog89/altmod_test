<?php 
$pageCss = ['designer', 'style'];
ob_start(); 
?>

<div class="onboard-header">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <span class="step-badge">Step 4 of 4</span>
                <h4 class="mb-0 mt-2">Designer Agreement</h4>
                <p class="mb-0 opacity-75 small">Please read and accept the terms to complete onboarding</p>
            </div>
            <div style="width:200px;">
                <div class="step-progress">
                    <div class="sp-dot done"></div>
                    <div class="sp-dot done"></div>
                    <div class="sp-dot done"></div>
                    <div class="sp-dot active"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="py-5 business_wrapper">
    <div class="container">

        <div id="alertBox"></div>

        <!-- Key Terms Summary -->
        <div class="form-card card p-4 mb-4">
            <h6 class="fw-bold mb-3 key-terms-heading">Key Terms at a Glance</h6>
            <div class="term-item">
                <i class="bi bi-percent term-icon"></i>
                <div><strong>Commission:</strong> ALTmod deducts 25% from each sale. You receive 75% of the product price.</div>
            </div>
            <div class="term-item">
                <i class="bi bi-calendar-check term-icon"></i>
                <div><strong>Payout Cycle:</strong> Payouts are processed every 15 days (bi-weekly) after delivery confirmation.</div>
            </div>
            <div class="term-item">
                <i class="bi bi-clock-history term-icon"></i>
                <div><strong>Delivery Timeline:</strong> You must dispatch orders within your stated production time. Delays must be notified to ALTmod.</div>
            </div>
            <div class="term-item">
                <i class="bi bi-shield-check term-icon"></i>
                <div><strong>Quality Standards:</strong> All products must match listings. ALTmod may request production photos before dispatch.</div>
            </div>
            <div class="term-item">
                <i class="bi bi-arrow-repeat term-icon"></i>
                <div><strong>Returns:</strong> Customer returns due to damage or wrong item are the designer's responsibility.</div>
            </div>
            <div class="term-item term-item-last">
                <i class="bi bi-lightbulb term-icon"></i>
                <div><strong>IP Protection:</strong> All designs must be original. Copying other designers is grounds for immediate deactivation.</div>
            </div>
        </div>

        <!-- Full Agreement -->
        <div class="form-card card p-4 mb-4">
            <h6 class="fw-bold mb-3 key-terms-heading"><i class="bi bi-file-text me-2"></i>Full Designer Agreement</h6>
            <div class="agreement-box" id="agreementText">
                <p>This Designer Agreement ("Agreement") is entered into between ALTmod Fashion Marketplace ("ALTmod", "Platform") and you ("Designer") upon completion of the onboarding process.</p>

                <h6>1. Eligibility & Approval</h6>
                <p>Designers on ALTmod are individually reviewed and approved. Approval does not guarantee sales or visibility. ALTmod reserves the right to deactivate any account at its discretion.</p>

                <h6>2. Commission & Payouts</h6>
                <p>ALTmod charges a platform commission of 25% on each successful sale. The remaining 75% is credited to the Designer's registered bank account within 15 working days of delivery confirmation. Payouts may be withheld in case of active return claims or disputes.</p>

                <h6>3. Product Listings</h6>
                <p>Designers are responsible for accurate product descriptions, images, sizing, and fabric information. ALTmod reserves the right to approve, reject, or remove listings at its discretion. Misleading product listings will result in immediate deactivation.</p>

                <h6>4. Production & Delivery</h6>
                <p>Designers must fulfil orders within the production time stated in their listings. If production is delayed, ALTmod must be notified immediately. Consistent delays may result in account suspension. Designers are responsible for safe packaging and timely dispatch.</p>

                <h6>5. Quality Standards</h6>
                <p>All products must match their listings in terms of fabric, size, colour, and finish. ALTmod may request production photos or videos before dispatch. Products failing quality standards will be returned at the Designer's cost.</p>

                <h6>6. Returns & Refunds</h6>
                <p>Returns due to damaged, wrong, or significantly misrepresented products are the Designer's responsibility. Return shipping costs in such cases will be deducted from the Designer's payout. ALTmod's decision in return disputes is final.</p>

                <h6>7. Intellectual Property</h6>
                <p>Designers confirm that all listed products are their original work. Reproducing or closely imitating another designer's work is strictly prohibited and will result in immediate and permanent deactivation.</p>

                <h6>8. Conduct & Termination</h6>
                <p>ALTmod may terminate this agreement and deactivate a Designer's account for: high cancellation or return rates, poor quality, IP violations, fraudulent activity, or violation of any terms herein. Designers may deactivate their account by providing 30 days written notice to ALTmod.</p>

                <h6>9. Limitation of Liability</h6>
                <p>ALTmod is not liable for any loss of business, indirect or consequential damages arising from the use of the platform. The platform is provided "as is" and may be updated or discontinued at any time.</p>

                <h6>10. Governing Law</h6>
                <p>This Agreement is governed by the laws of India. Any disputes shall be subject to the exclusive jurisdiction of courts in [Your City], India.</p>
            </div>
            <p class="text-muted small mt-2 mb-0"><i class="bi bi-info-circle me-1"></i>Scroll through the full agreement above before accepting.</p>
        </div>

        <!-- Acceptance -->
        <div class="form-card card p-4 mb-4">
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="agreeCheck" onchange="toggleSubmit()">
                <label class="form-check-label fw-semibold agreement-check-label" for="agreeCheck">
                    I, <strong><?= htmlspecialchars($designer['first_name'] . ' ' . $designer['last_name']) ?></strong>, have read and agree to the ALTmod Designer Agreement.
                </label>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <a href="<?= BASE_URL ?>/designer/onboarding/shipping" class="btn back-btn">← Back</a>
                <button type="button" class="btn btn-save" id="signBtn" disabled onclick="signAgreement()">
                    <i class="bi bi-pen me-2"></i>Sign & Complete Onboarding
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
function toggleSubmit() {
    document.getElementById('signBtn').disabled = !document.getElementById('agreeCheck').checked;
}

async function signAgreement() {
    const btn = document.getElementById('signBtn');
    btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Processing...';

    const formData = new FormData();
    formData.append('agreed', '1');

    try {
        const res  = await fetch('<?= BASE_URL ?>/designer/onboarding/agreement/sign', { method: 'POST', body: formData });
        const data = await res.json();
        const box  = document.getElementById('alertBox');
        if (data.success) {
            box.innerHTML = '<div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>' + data.message + ' Redirecting to dashboard...</div>';
            setTimeout(() => window.location = data.redirect || '<?= BASE_URL ?>/designer/dashboard', 1200);
        } else {
            box.innerHTML = '<div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i>' + data.message + '</div>';
            toggleSubmit();
        }
    } catch(err) {
        document.getElementById('alertBox').innerHTML = '<div class="alert alert-danger">Server error. Please try again.</div>';
        toggleSubmit();
    }
}
</script>
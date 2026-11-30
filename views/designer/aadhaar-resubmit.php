<?php
$pageCss = ['designer', 'style'];
ob_start();
?>

<button class="sidebar-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>

<div class="dash-wrap">
    <?php require BASE_PATH . '/views/layouts/designer-sidebar.php'; ?>

    <div class="dash-main">
        <div class="dash-topbar">
            <h1 class="page-title">
                <i class="bi bi-shield-exclamation me-2 text-danger"></i>Fix Aadhaar Details
            </h1>
            <a href="<?= BASE_URL ?>/designer/dashboard"
               class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
            </a>
        </div>

        <div class="dash-body">
            <div class="resubmit-wrap">

                <!-- Header -->
                <div class="resubmit-header">
                    <div class="resubmit-header-icon">
                        <i class="bi bi-shield-exclamation"></i>
                    </div>
                    <div class="resubmit-header-text">
                        <h2>Aadhaar Verification Failed</h2>
                        <p>Correct your Aadhaar details and re-submit for admin review.</p>
                    </div>
                </div>

                <!-- Admin reason -->
                <?php if (!empty($designer['aadhaar_flag_reason'])): ?>
                <div class="reason-box">
                    <div class="reason-label">
                        <i class="bi bi-exclamation-triangle me-1"></i>Reason from Admin
                    </div>
                    <div class="reason-text">
                        <?= htmlspecialchars($designer['aadhaar_flag_reason']) ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Checklist -->
                <div class="resubmit-card">
                    <div class="resubmit-card-title">
                        <i class="bi bi-clipboard-check"></i>
                        What to check before re-submitting
                    </div>
                    <ul class="resubmit-checklist">
                        <li>The <strong>12-digit Aadhaar number</strong> must exactly match your card</li>
                        <li>Upload a <strong>clear, well-lit photo</strong> — the number must be readable</li>
                        <li>Do <strong>not crop, edit, or blur</strong> any part of the card</li>
                        <li>Name on card must match:
                            <strong><?= htmlspecialchars($designer['first_name'] . ' ' . $designer['last_name']) ?></strong>
                        </li>
                        <li>DOB on card must match: <strong><?= htmlspecialchars($designer['date_of_birth']) ?></strong></li>
                    </ul>
                </div>

                <!-- Form -->
                <div class="resubmit-card">
                    <div class="resubmit-card-title">
                        <i class="bi bi-id-card"></i>
                        Re-submit Aadhaar Details
                    </div>

                    <div id="alertBox" class="mb-3" style="display:none;"></div>

                    <!-- Aadhaar Number -->
                    <div class="mb-4">
                        <label class="form-label-custom">
                            Aadhaar Number <span class="req">*</span>
                        </label>
                        <input type="text" id="aadhaarNumber"
                               class="form-control-custom"
                               placeholder="XXXX XXXX XXXX"
                               maxlength="14"
                               autocomplete="off"
                               oninput="formatAadhaar(this)"
                               value="<?= htmlspecialchars(
                                   preg_replace('/(\d{4})(\d{4})(\d{4})/', '$1 $2 $3',
                                       $designer['aadhaar_number'] ?? '')
                               ) ?>">
                        <div class="aadhaar-helper-text">
                            Enter the 12-digit number exactly as shown on your Aadhaar card
                        </div>
                    </div>

                    <!-- Upload: Front + Back -->
                    <div class="row g-3 mb-4">

                        <!-- Front -->
                        <div class="col-12 col-md-6">
                            <label class="form-label-custom">
                                Front Side <span class="req">*</span>
                                <span class="opt">(Max 500 KB)</span>
                            </label>
                            <div class="upload-zone" id="frontZone"
                                 onclick="document.getElementById('frontFile').click()">
                                <div class="upload-icon">
                                    <i class="bi bi-id-card-fill"></i>
                                </div>
                                <div class="upload-label">Click to upload front side</div>
                                <div class="upload-sub-label">JPG, PNG, PDF</div>
                                <input type="file" id="frontFile" name="aadhaar_front"
                                       style="display:none;"
                                       accept="image/jpeg,image/png,application/pdf"
                                       onchange="handleUpload(this,'frontZone','frontPreview',
                                                 'frontName',500*1024,'front')">
                                <div class="file-name" id="frontName"></div>
                            </div>
                            <div id="frontPreview" style="display:none;text-align:center;">
                                <img id="frontImg" src="" class="preview-img">
                            </div>
                        </div>

                        <!-- Back -->
                        <div class="col-12 col-md-6">
                            <label class="form-label-custom">
                                Back Side <span class="req">*</span>
                                <span class="opt">(Max 500 KB)</span>
                            </label>
                            <div class="upload-zone" id="backZone"
                                 onclick="document.getElementById('backFile').click()">
                                <div class="upload-icon">
                                    <i class="bi bi-id-card"></i>
                                </div>
                                <div class="upload-label">Click to upload back side</div>
                                <div class="upload-sub-label">JPG, PNG, PDF</div>
                                <input type="file" id="backFile" name="aadhaar_back"
                                       style="display:none;"
                                       accept="image/jpeg,image/png,application/pdf"
                                       onchange="handleUpload(this,'backZone','backPreview',
                                                 'backName',500*1024,'back')">
                                <div class="file-name" id="backName"></div>
                            </div>
                            <div id="backPreview" style="display:none;text-align:center;">
                                <img id="backImg" src="" class="preview-img">
                            </div>
                        </div>
                    </div>

                    <!-- Consent -->
                    <div class="mb-4 consent-box">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   id="consentCheck" onchange="checkReady()">
                            <label class="form-check-label" for="consentCheck">
                                I confirm the Aadhaar number and uploaded images are genuine,
                                accurate, and belong to me.
                            </label>
                        </div>
                    </div>

                    <!-- Submit -->
                    <button type="button" class="btn-submit-aadhaar"
                            id="submitBtn" onclick="submitAadhaar()" disabled>
                        <i class="bi bi-shield-check"></i>
                        Submit Corrected Aadhaar
                    </button>

                    <p class="submit-footer-note">
                        Admin will verify your details within 24–48 hours.
                    </p>
                </div>

            </div>
        </div><!-- /dash-body -->
    </div><!-- /dash-main -->
</div><!-- /dash-wrap -->

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<script>
// ── Format as XXXX XXXX XXXX while typing ─────────────────────
function formatAadhaar(input) {
    let digits = input.value.replace(/\D/g, '').substring(0, 12);
    input.value = digits.replace(/(\d{4})(?=\d)/g, '$1 ').trim();
    checkReady();
}

// ── Basic validation: exactly 12 digits ──────────────────────
function isAadhaarValid() {
    const digits = document.getElementById('aadhaarNumber').value.replace(/\s/g, '');
    return digits.length === 12 && /^\d{12}$/.test(digits);
}

// ── File upload handler ───────────────────────────────────────
function handleUpload(input, zoneId, previewId, nameId, maxSize, side) {
    const file = input.files[0];
    const zone = document.getElementById(zoneId);
    const name = document.getElementById(nameId);

    if (!file) {
        zone.classList.remove('has-file');
        name.textContent = '';
        return;
    }

    // Size check
    if (file.size > maxSize) {
        alert(`"${file.name}" exceeds 500 KB. Please use a smaller image.`);
        input.value = '';
        zone.classList.remove('has-file');
        name.textContent = '';
        return;
    }

    // Type check
    const allowed = ['image/jpeg', 'image/png', 'application/pdf'];
    if (!allowed.includes(file.type)) {
        alert('Only JPG, PNG or PDF files are accepted.');
        input.value = '';
        zone.classList.remove('has-file');
        name.textContent = '';
        return;
    }

    zone.classList.add('has-file');
    name.textContent = '✓ ' + file.name;

    // Image preview (not for PDF)
    if (file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = e => {
            const preview = document.getElementById(previewId);
            const img     = document.getElementById(side === 'front' ? 'frontImg' : 'backImg');
            img.src               = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }

    checkReady();
}

// ── Enable submit when number + both files + consent ready ────
function checkReady() {
    const numberOk  = isAadhaarValid();
    const frontOk   = document.getElementById('frontFile').files.length > 0;
    const backOk    = document.getElementById('backFile').files.length > 0;
    const consentOk = document.getElementById('consentCheck').checked;

    document.getElementById('submitBtn').disabled =
        !(numberOk && frontOk && backOk && consentOk);
}

// ── Format pre-filled number on page load ─────────────────────
window.addEventListener('DOMContentLoaded', () => {
    const inp = document.getElementById('aadhaarNumber');
    if (inp.value.trim()) checkReady();
});

// ── Alert helper ──────────────────────────────────────────────
function showAlert(success, msg) {
    const box = document.getElementById('alertBox');
    box.style.display = 'block';
    box.innerHTML = `
        <div class="alert alert-${success ? 'success' : 'danger'}
                    d-flex align-items-start gap-2 py-2 mb-0">
            <i class="bi bi-${success ? 'check' : 'exclamation'}-circle-fill
                       mt-1 flex-shrink-0"></i>
            <div>${msg}</div>
        </div>`;
    box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

// ── Submit ────────────────────────────────────────────────────
async function submitAadhaar() {
    const digits = document.getElementById('aadhaarNumber').value.replace(/\s/g, '');
    if (digits.length !== 12) {
        showAlert(false, 'Please enter your complete 12-digit Aadhaar number.');
        return;
    }
    if (!document.getElementById('frontFile').files.length) {
        showAlert(false, 'Please upload the front side of your Aadhaar card.');
        return;
    }
    if (!document.getElementById('backFile').files.length) {
        showAlert(false, 'Please upload the back side of your Aadhaar card.');
        return;
    }

    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Submitting...';

    const fd = new FormData();
    fd.append('aadhaar_number', digits);
    fd.append('aadhaar_front',  document.getElementById('frontFile').files[0]);
    fd.append('aadhaar_back',   document.getElementById('backFile').files[0]);

    try {
        const res  = await fetch(BASE_URL + '/designer/aadhaar/resubmit', {
            method: 'POST',
            body: fd
        });
        const data = await res.json();

        if (data.success) {
            showAlert(true, data.message);
            setTimeout(() => {
                window.location.href = data.redirect || BASE_URL + '/designer/dashboard';
            }, 1500);
        } else {
            showAlert(false, data.message || 'Submission failed. Please try again.');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-shield-check"></i> Submit Corrected Aadhaar';
        }
    } catch (e) {
        showAlert(false, 'Network error. Please try again.');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-shield-check"></i> Submit Corrected Aadhaar';
    }
}

function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
}
</script>
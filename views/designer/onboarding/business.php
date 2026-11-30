<?php 
$pageCss = ['designer', 'style'];
ob_start();
?>

<div class="onboard-header">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <span class="step-badge">Step 1 of 4</span>
                <h4 class="mb-0 mt-2">Business Details</h4>
                <p class="mb-0 opacity-75 small">Your brands & registration information</p>
            </div>
            <div style="width:200px;">
                <div class="step-progress">
                    <div class="sp-dot active"></div>
                    <div class="sp-dot"></div>
                    <div class="sp-dot"></div>
                    <div class="sp-dot"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="py-5 business_wrapper">
    <div class="container">

        <div id="alertBox"></div>

        <form id="businessForm">

            <!-- ══ BRANDS SECTION ════════════════════════════════════════════ -->
            <div class="form-card card p-4 mb-4">
                <div class="section-title">
                    <i class="bi bi-shop me-1"></i> Your Brands
                </div>
                <p class="text-muted small mb-3">
                    Brand Sent to admin for verification. You can
                    <strong>"+ Add Another Brand"</strong>.
                </p>

                <!-- ── Brands list ── -->
                <div id="brandsList">
                    <?php if (empty($brands)): ?>
                    <div id="noBrandsMsg">
                        <i class="bi bi-shop d-block mb-2 no-brands-icon"></i>
                        No brands yet. Add your first brand below.
                    </div>
                    <?php else: ?>
                    <?php foreach ($brands as $b): ?>
                    <div class="brand-item" id="brand-row-<?= $b['id'] ?>">
                        <div class="brand-logo-wrap">
                            <?php $logo = $b['brand_logo'] ?? $b['image'] ?? ''; ?>
                            <?php if ($logo && $logo !== 'default.jpg'): ?>
                                <img src="<?= BASE_URL ?>/public/images/brands/<?= htmlspecialchars($logo) ?>" alt="">
                            <?php else: ?>
                                <i class="bi bi-shop"></i>
                            <?php endif; ?>
                        </div>
                        <div class="brand-info">
                            <div class="brand-name"><?= htmlspecialchars($b['name']) ?></div>
                            <?php if (!empty($b['brand_description'])): ?>
                            <div class="brand-desc"><?= htmlspecialchars($b['brand_description']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($b['is_global'])): ?>
                            <span class="brand-tag"><i class="bi bi-globe me-1"></i>Global</span>
                            <?php endif; ?>
                            <?php if (($b['status'] ?? '') === 'rejected' && !empty($b['rejection_reason'])): ?>
                            <div class="text-danger mt-1 rejection-note"><i class="bi bi-info-circle me-1"></i><?= htmlspecialchars($b['rejection_reason']) ?></div>
                            <?php endif; ?>
                        </div>
                        <span class="b-status <?= $b['status'] ?? 'approved' ?>">
                            <?= ucfirst($b['status'] ?? 'approved') ?>
                        </span>
                        <?php if (!empty($b['designer_id']) && ($b['status'] ?? '') === 'pending'): ?>
                        <button type="button" class="btn btn-sm btn-outline-danger"
                                onclick="deleteBrand(<?= $b['id'] ?>)" title="Remove pending brand">
                            <i class="bi bi-trash"></i>
                        </button>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- ── Toggle button — always visible ── -->
                <button type="button" id="toggleAddBtn"
                        class="btn add-your-first-brand mt-3"
                        onclick="openAddPanel()">
                    <i class="bi bi-plus-circle me-1"></i>
                    <?= empty($brands) ? 'Add Your First Brand' : 'Add Another Brand' ?>
                </button>

                <!-- ── Add brand panel ── -->
                <div class="add-brand-panel" id="addBrandPanel">
                    <div class="add-brand-header">
                        <i class="bi bi-plus-circle text-success me-1"></i>New Brand
                        <button type="button" onclick="closeAddPanel()" class="add-brand-close">×</button>
                    </div>
                    <div class="add-brand-body">

                        <!-- Brand name with live check -->
                        <div class="mb-3">
                            <label class="form-label form-label-sm-bold">
                                Brand Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="newBrandName"
                                class="form-control"
                                placeholder="e.g. Silk &amp; Thread, Urban Khaddar"
                                maxlength="100"
                                autocomplete="off"
                                oninput="onBrandNameType(this)">
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label class="form-label form-label-sm-bold">
                                Description
                                <span class="text-muted fw-normal">(optional)</span>
                            </label>
                            <textarea id="newBrandDesc" class="form-control" rows="2"
                                      maxlength="500"
                                      placeholder="e.g. Handcrafted sarees inspired by Bengal weaves"></textarea>
                        </div>

                        <!-- Logo -->
                        <div class="mb-4">
                            <label class="form-label form-label-sm-bold">
                                Brand Logo
                                <span class="text-muted fw-normal">(optional · JPG/PNG/SVG · max 1 MB)</span>
                            </label>
                            <input type="file" id="newBrandLogo" class="form-control form-control-sm"
                                   accept="image/jpeg,image/png,image/webp,image/svg+xml"
                                   onchange="previewLogo(this)">
                            <img id="logoPreview" src="" alt="Preview">
                        </div>

                        <div class="d-flex gap-2 align-items-center">
                            <button type="button" class="btn-submit-brand"
                                    id="submitBrandBtn"
                                    onclick="submitBrand()" disabled>
                                <i class="bi bi-send me-1"></i>Submit for Approval
                            </button>
                            <button type="button" class="btn btn-submit-brand"
                                    onclick="closeAddPanel()">
                                Cancel
                            </button>
                            <span class="text-muted admin-review-note">
                                Admin will review within 24–48 hrs
                            </span>
                        </div>

                    </div>
                </div>

            </div><!-- /brands card -->

            <!-- ══ MANUFACTURING ══════════════════════════════════════════════ -->
            <div class="form-card card p-4 mb-4">
                <div class="section-title"><i class="bi bi-gear me-1"></i> Manufacturing</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Manufacturing Type <span class="text-danger">*</span></label>
                        <select name="manufacturing_type" class="form-select" required>
                            <option value="made_to_order" <?= ($onboarding['manufacturing_type'] ?? '') === 'made_to_order' ? 'selected' : '' ?>>Made to Order</option>
                            <option value="ready_stock"   <?= ($onboarding['manufacturing_type'] ?? '') === 'ready_stock'   ? 'selected' : '' ?>>Ready Stock</option>
                            <option value="both"          <?= ($onboarding['manufacturing_type'] ?? '') === 'both'          ? 'selected' : '' ?>>Both</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Monthly Production Capacity (pieces)</label>
                        <input type="number" name="production_capacity" class="form-control"
                               placeholder="e.g. 50" min="1"
                               value="<?= htmlspecialchars($onboarding['production_capacity'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <!-- ══ LEGAL ══════════════════════════════════════════════════════ -->
            <div class="form-card card p-4 mb-4">
                <div class="section-title"><i class="bi bi-file-earmark-text me-1"></i> Legal & Tax</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Business Type</label>
                        <select name="business_type" class="form-select">
                            <option value="sole_proprietor" <?= ($onboarding['business_type'] ?? '') === 'sole_proprietor' ? 'selected' : '' ?>>Sole Proprietor</option>
                            <option value="partnership"     <?= ($onboarding['business_type'] ?? '') === 'partnership'     ? 'selected' : '' ?>>Partnership</option>
                            <option value="private_limited" <?= ($onboarding['business_type'] ?? '') === 'private_limited' ? 'selected' : '' ?>>Private Limited</option>
                            <option value="llp"             <?= ($onboarding['business_type'] ?? '') === 'llp'             ? 'selected' : '' ?>>LLP</option>
                            <option value="other"           <?= ($onboarding['business_type'] ?? '') === 'other'           ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">GST Number</label>
                        <input type="text" name="gst_number" class="form-control input-uppercase"
                               placeholder="e.g. 29ABCDE1234F1Z5" maxlength="15"
                               value="<?= htmlspecialchars($onboarding['gst_number'] ?? '') ?>">
                        <div class="form-text">Leave blank if not registered</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">PAN Number</label>
                        <input type="text" name="pan_number" class="form-control input-uppercase"
                               placeholder="e.g. ABCDE1234F" maxlength="10"
                               value="<?= htmlspecialchars($onboarding['pan_number'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Business Registration No.</label>
                        <input type="text" name="business_registration_number" class="form-control"
                               placeholder="Optional"
                               value="<?= htmlspecialchars($onboarding['business_registration_number'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <a href="<?= BASE_URL ?>/designer/onboarding" class="btn back-btn">← Back</a>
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
let nameCheckTimer = null;
const DESIGNER_ID  = <?= (int)$designer['id'] ?>;

// ── Open / close add brand panel ──────────────────────────────
function openAddPanel() {
    const panel = document.getElementById('addBrandPanel');
    panel.classList.add('open');
    document.getElementById('toggleAddBtn').style.display = 'none';
    setTimeout(() => document.getElementById('newBrandName').focus(), 50);
}

function closeAddPanel() {
    document.getElementById('toggleAddBtn').style.display = 'inline-flex';
    // Reset form
    document.getElementById('newBrandName').value  = '';
    document.getElementById('newBrandDesc').value  = '';
    document.getElementById('newBrandLogo').value  = '';
    document.getElementById('logoPreview').style.display = 'none';
    document.getElementById('submitBrandBtn').disabled = true;
}

// ── Live brand name check (debounced 400ms) ───────────────────
function onBrandNameType(input) {
    const btn = document.getElementById('submitBrandBtn');
    btn.disabled = input.value.trim().length < 2;
}

// ── Logo preview ──────────────────────────────────────────────
function previewLogo(input) {
    const preview = document.getElementById('logoPreview');
    if (input.files && input.files[0]) {
        const file = input.files[0];
        if (file.size > 1024 * 1024) {
            alert('Logo exceeds 1 MB. Please choose a smaller image.');
            input.value = '';
            preview.style.display = 'none';
            return;
        }
        const reader = new FileReader();
        reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; };
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
    }
}

// ── Submit new brand ──────────────────────────────────────────
async function submitBrand() {
    const name = document.getElementById('newBrandName').value.trim();
    if (!name || name.length < 2) { return; }

    const btn     = document.getElementById('submitBrandBtn');
    btn.disabled  = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Checking…';

    // Step 1: Check availability
    try {
        const checkRes  = await fetch(BASE_URL + '/designer/brands/check?name=' + encodeURIComponent(name),
            { credentials: 'same-origin' });
        const checkData = await checkRes.json();

        if (!checkData.available) {
            const c   = checkData.conflict || {};
            const who = c.is_global
                ? 'a global brand'
                : (c.designer_id == DESIGNER_ID ? 'your own brand' : "another designer's brand");
            showAlert(false, '"' + name + '" already exists as ' + who + '.');
            btn.disabled  = false;
            btn.innerHTML = '<i class="bi bi-send me-1"></i>Submit for Approval';
            return;
        }
    } catch(e) {
        // Check failed — continue to submit, server will validate
    }

    // Step 2: Submit the brand
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Submitting…';

    try {
        const fd = new FormData();
        fd.append('brand_name',        name);
        fd.append('brand_description', document.getElementById('newBrandDesc').value.trim());
        const logo = document.getElementById('newBrandLogo').files[0];
        if (logo) fd.append('brand_logo', logo);

        const res  = await fetch(BASE_URL + '/designer/brands/add', {
            method: 'POST', body: fd, credentials: 'same-origin'
        });
        const data = await res.json();

        if (data.success) {
            appendBrandRow(data.brand);
            document.getElementById('toggleAddBtn').innerHTML =
                '<i class="bi bi-plus-circle me-1"></i>Add Another Brand';
            showAlert(true, '✅ ' + data.message
                + ' — You can add more brands by clicking <strong>"Add Another Brand"</strong> below.');
            closeAddPanel();
        } else {
            showAlert(false, data.message);
        }
    } catch(e) {
        showAlert(false, 'Network error. Please try again.');
    }

    btn.disabled  = false;
    btn.innerHTML = '<i class="bi bi-send me-1"></i>Submit for Approval';
}

// ── Add brand row to list after successful submission ─────────
function appendBrandRow(brand) {
    document.getElementById('noBrandsMsg')?.remove();

    const list  = document.getElementById('brandsList');
    const logo  = (brand.brand_logo || brand.image) && brand.brand_logo !== 'default.jpg'
        ? `<img src="${BASE_URL}/public/images/brands/${brand.brand_logo || brand.image}" style="width:100%;height:100%;object-fit:cover;">`
        : `<i class="bi bi-shop"></i>`;
    const desc  = brand.brand_description
        ? `<div class="brand-desc">${brand.brand_description}</div>` : '';

    const row = document.createElement('div');
    row.className = 'brand-item';
    row.id        = 'brand-row-' + brand.id;
    row.innerHTML = `
        <div class="brand-logo-wrap">${logo}</div>
        <div class="brand-info">
            <div class="brand-name">${brand.name}</div>
            ${desc}
        </div>
        <span class="b-status pending">Pending</span>
        <button type="button" class="btn btn-sm btn-outline-danger"
                onclick="deleteBrand(${brand.id})" title="Remove this pending brand">
            <i class="bi bi-trash"></i>
        </button>`;
    list.appendChild(row);
}

// ── Delete a pending brand ────────────────────────────────────
async function deleteBrand(id) {
    if (!confirm('Remove this brand? This cannot be undone.')) return;
    try {
        const res  = await fetch(BASE_URL + '/designer/brands/delete/' + id, {
            method: 'POST', credentials: 'same-origin'
        });
        const data = await res.json();
        if (data.success) {
            document.getElementById('brand-row-' + id)?.remove();
            // Show empty state if no brands left
            if (!document.querySelector('#brandsList .brand-item')) {
                const list = document.getElementById('brandsList');
                list.innerHTML = `<div id="noBrandsMsg">
                    <i class="bi bi-shop d-block mb-2 no-brands-icon"></i>
                    No brands yet. Add your first brand below.
                </div>`;
                document.getElementById('toggleAddBtn').innerHTML =
                    '<i class="bi bi-plus-circle me-1"></i>Add Your First Brand';
            }
        } else {
            alert(data.message || 'Could not remove brand');
        }
    } catch(e) {
        alert('Network error. Please try again.');
    }
}

// ── Alert box ─────────────────────────────────────────────────
function showAlert(success, msg) {
    const box = document.getElementById('alertBox');
    box.innerHTML = `<div class="alert alert-${success ? 'success' : 'danger'} alert-dismissible fade show">
        <i class="bi bi-${success ? 'check' : 'exclamation'}-circle me-2"></i>${msg}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>`;
    box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

// ── Business form: save manufacturing + legal ─────────────────
document.getElementById('businessForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = this.querySelector('[type=submit]');
    btn.disabled  = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Saving…';

    try {
        const res  = await fetch('<?= BASE_URL ?>/designer/onboarding/business/save', {
            method: 'POST', body: new FormData(this), credentials: 'same-origin'
        });
        const data = await res.json();
        if (data.success) {
            document.getElementById('alertBox').innerHTML =
                '<div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>'
                + data.message + '</div>';
            setTimeout(() => window.location.href = '<?= BASE_URL ?>/designer/onboarding/bank', 800);
        } else {
            document.getElementById('alertBox').innerHTML =
                '<div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i>'
                + data.message + '</div>';
        }
    } catch(err) {
        document.getElementById('alertBox').innerHTML =
            '<div class="alert alert-danger">Server error. Please try again.</div>';
    }

    btn.disabled  = false;
    btn.innerHTML = 'Save & Continue →';
});
</script>
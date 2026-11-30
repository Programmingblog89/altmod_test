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

<style>
/* ── Brand list items ────────────────────────────────────────── */
.brand-item {
    display:flex; align-items:center; gap:12px;
    padding:12px 16px; border-radius:10px;
    border:1.5px solid #e9e4dc; background:#fdfaf6;
    margin-bottom:10px; transition:border-color .2s;
}
.brand-item:hover { border-color:#c9a96e; }
.brand-logo-wrap {
    width:44px; height:44px; border-radius:8px;
    background:#f0ebe2; display:flex; align-items:center;
    justify-content:center; flex-shrink:0;
    color:#c9a96e; font-size:1.2rem; overflow:hidden;
}
.brand-logo-wrap img { width:100%; height:100%; object-fit:cover; }
.brand-info  { flex:1; min-width:0; }
.brand-name  { font-weight:700; font-size:.9rem; color:#1a1a1a; }
.brand-desc  { font-size:.75rem; color:#888; margin-top:2px;
               white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.brand-tag   { font-size:.65rem; background:#e8f0fe; color:#1a73e8;
               padding:2px 7px; border-radius:20px; font-weight:600; }
.b-status    { font-size:.72rem; font-weight:700; padding:4px 10px;
               border-radius:20px; white-space:nowrap; flex-shrink:0; }
.b-status.pending  { background:#fff3cd; color:#856404; }
.b-status.approved { background:#d1e7dd; color:#0a3622; }
.b-status.rejected { background:#f8d7da; color:#58151c; }

.add-brand-body { padding:16px; }

/* ── Name check feedback ─────────────────────────────────────── */
#nameCheckBar {
    height:3px; border-radius:3px; background:#eee;
    margin-top:6px; overflow:hidden;
}
#nameCheckBarFill { height:100%; width:0; border-radius:3px; transition:all .3s; }
#nameFeedback { font-size:.74rem; margin-top:4px; min-height:16px; font-weight:500; }
.fb-ok   { color:#28a745; }
.fb-warn { color:#dc3545; }
.fb-wait { color:#999; }

/* ── Suggestions dropdown ────────────────────────────────────── */
#nameSuggestions {
    border:1.5px solid #e0d8cc; border-top:none;
    border-radius:0 0 8px 8px; background:#fff;
    display:none; max-height:200px; overflow-y:auto;
    box-shadow:0 4px 12px rgba(0,0,0,.06);
}
.suggestion-row {
    padding:9px 14px; font-size:.82rem;
    display:flex; align-items:center; gap:8px;
    border-bottom:1px solid #f5f2ec;
    cursor:default;
}
.suggestion-row:last-child { border-bottom:none; }

/* ── Logo preview ────────────────────────────────────────────── */
#logoPreview { max-height:70px; border-radius:6px;
               border:1px solid #e0d8cc; margin-top:8px; display:none; }



/* ── Empty state ─────────────────────────────────────────────── */
#noBrandsMsg { padding:20px; text-align:center; color:#000; font-size:.82rem; }
</style>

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
                    Add one or more brands. Each brand requires admin approval before it goes live.
                    You can add as many brands as you need — just click
                    <strong>"+ Add Another Brand"</strong> after each submission.
                </p>

                <!-- ── Brands list ── -->
                <div id="brandsList">
                    <?php if (empty($brands)): ?>
                    <div id="noBrandsMsg">
                        <i class="bi bi-shop" style="font-size:2rem;display:block;margin-bottom:8px;color:#000;"></i>
                        No brands yet. Add your first brand below.
                    </div>
                    <?php else: ?>
                    <?php foreach ($brands as $b): ?>
                    <div class="brand-item" id="brand-row-<?= $b['id'] ?>">
                        <div class="brand-logo-wrap">
                            <?php $logo = $b['brand_logo'] ?? $b['image'] ?? ''; ?>
                            <?php if ($logo && $logo !== 'default.jpg'): ?>
                                <img src="<?= BASE_URL ?>/public/<?= htmlspecialchars($logo) ?>" alt="">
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
                            <div class="text-danger mt-1" style="font-size:.72rem;">
                                <i class="bi bi-info-circle me-1"></i><?= htmlspecialchars($b['rejection_reason']) ?>
                            </div>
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
                        <button type="button" onclick="closeAddPanel()"
                                style="float:right;background:none;border:none;
                                       color:#999;font-size:1.6rem;cursor:pointer;line-height:1;">
                            ×
                        </button>
                    </div>
                    <div class="add-brand-body">

                        <!-- Brand name with live check -->
                        <div class="mb-3">
                            <label class="form-label" style="font-size:.8rem;font-weight:700;">
                                Brand Name <span class="text-danger">*</span>
                            </label>
                            <div style="position:relative;">
                                <input type="text" id="newBrandName"
                                       class="form-control"
                                       placeholder="e.g. Silk &amp; Thread, Urban Khaddar"
                                       maxlength="100"
                                       autocomplete="off"
                                       oninput="onNameInput(this)">
                                <span id="nameIcon"
                                      style="position:absolute;right:12px;top:50%;
                                             transform:translateY(-50%);font-size:1rem;"></span>
                            </div>
                            <div id="nameCheckBar"><div id="nameCheckBarFill"></div></div>
                            <div id="nameFeedback"></div>
                            <!-- Suggestions dropdown -->
                            <div id="nameSuggestions"></div>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label class="form-label" style="font-size:.8rem;font-weight:700;">
                                Description
                                <span class="text-muted" style="font-weight:400;">(optional)</span>
                            </label>
                            <textarea id="newBrandDesc" class="form-control" rows="2"
                                      maxlength="500"
                                      placeholder="e.g. Handcrafted sarees inspired by Bengal weaves"></textarea>
                        </div>

                        <!-- Logo -->
                        <div class="mb-4">
                            <label class="form-label" style="font-size:.8rem;font-weight:700;">
                                Brand Logo
                                <span class="text-muted" style="font-weight:400;">(optional · JPG/PNG/SVG · max 1 MB)</span>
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
                            <span class="text-muted" style="font-size:.72rem;margin-left:4px;">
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
                        <input type="text" name="gst_number" class="form-control"
                               placeholder="e.g. 29ABCDE1234F1Z5" maxlength="15"
                               style="text-transform:uppercase;"
                               value="<?= htmlspecialchars($onboarding['gst_number'] ?? '') ?>">
                        <div class="form-text">Leave blank if not registered</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">PAN Number</label>
                        <input type="text" name="pan_number" class="form-control"
                               placeholder="e.g. ABCDE1234F" maxlength="10"
                               style="text-transform:uppercase;"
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
let nameIsValid    = false;
const DESIGNER_ID  = <?= (int)$designer['id'] ?>;

// ── Open / close add brand panel ──────────────────────────────
function openAddPanel() {
    const panel = document.getElementById('addBrandPanel');
    panel.classList.add('open');
    document.getElementById('toggleAddBtn').style.display = 'none';
    setTimeout(() => document.getElementById('newBrandName').focus(), 50);
}

function closeAddPanel() {
    document.getElementById('addBrandPanel').classList.remove('open');
    document.getElementById('toggleAddBtn').style.display = 'inline-flex';
    // Reset form
    document.getElementById('newBrandName').value  = '';
    document.getElementById('newBrandDesc').value  = '';
    document.getElementById('newBrandLogo').value  = '';
    document.getElementById('logoPreview').style.display = 'none';
    document.getElementById('nameFeedback').textContent  = '';
    document.getElementById('nameIcon').textContent      = '';
    document.getElementById('nameCheckBarFill').style.width = '0';
    document.getElementById('nameSuggestions').style.display = 'none';
    document.getElementById('submitBrandBtn').disabled = true;
    nameIsValid = false;
}

// ── Live brand name check (debounced 400ms) ───────────────────
function onNameInput(input) {
    const name = input.value.trim();
    const fb   = document.getElementById('nameFeedback');
    const icon = document.getElementById('nameIcon');
    const bar  = document.getElementById('nameCheckBarFill');
    const btn  = document.getElementById('submitBrandBtn');
    const sugg = document.getElementById('nameSuggestions');

    nameIsValid   = false;
    btn.disabled  = true;
    sugg.style.display = 'none';

    if (name.length === 0) {
        fb.textContent = ''; icon.textContent = '';
        bar.style.width = '0';
        return;
    }
    if (name.length < 2) {
        fb.textContent = 'Minimum 2 characters';
        fb.className   = 'fb-warn';
        icon.textContent = '';
        bar.style.width = '20%'; bar.style.background = '#ffc107';
        return;
    }

    fb.textContent   = 'Checking availability…';
    fb.className     = 'fb-wait';
    icon.textContent = '';
    bar.style.width  = '60%'; bar.style.background = '#aaa';

    clearTimeout(nameCheckTimer);
    nameCheckTimer = setTimeout(async () => {
        try {
            const url = BASE_URL + '/designer/brands/check?name=' + encodeURIComponent(name);
            const res = await fetch(url, { credentials: 'same-origin' });

            if (!res.ok) {
                throw new Error('HTTP ' + res.status);
            }

            const data = await res.json();

            if (data.available) {
                fb.textContent   = '✓ "' + name + '" is available';
                fb.className     = 'fb-ok';
                icon.textContent = '✅';
                bar.style.width  = '100%'; bar.style.background = '#28a745';
                nameIsValid      = true;
                btn.disabled     = false;
            } else {
                const c   = data.conflict || {};
                const who = c.is_global
                    ? 'a global brand'
                    : (c.designer_id == DESIGNER_ID ? 'your own brand' : "another designer's brand");
                fb.innerHTML = '✗ Already exists as <strong>' + who + '</strong>'
                    + (c.status ? ' <span class="b-status ' + c.status + '" style="font-size:.62rem;padding:2px 6px;">'
                        + c.status + '</span>' : '');
                fb.className     = 'fb-warn';
                icon.textContent = '❌';
                bar.style.width  = '100%'; bar.style.background = '#dc3545';
                nameIsValid      = false;
            }

            // Show similar brand names below input
            if (data.suggestions && data.suggestions.length) {
                let html = '<div style="padding:7px 12px;font-size:.68rem;color:#aaa;font-weight:600;text-transform:uppercase;letter-spacing:.5px;">Similar brands:</div>';
                data.suggestions.forEach(s => {
                    const who = s.is_global ? 'Global' : (s.designer_id == DESIGNER_ID ? 'Yours' : 'Other designer');
                    html += `<div class="suggestion-row">
                        <i class="bi bi-shop" style="color:#c9a96e;flex-shrink:0;"></i>
                        <span style="font-weight:600;flex:1;">${s.name}</span>
                        ${s.is_global ? '<span class="brand-tag">Global</span>' : ''}
                        <span class="b-status ${s.status}" style="font-size:.62rem;padding:2px 7px;">${s.status}</span>
                    </div>`;
                });
                sugg.innerHTML     = html;
                sugg.style.display = 'block';
            }

        } catch(err) {
            console.error('Brand check error:', err);
            // Don't block the user — show neutral state
            fb.textContent   = 'Could not verify — proceed with caution';
            fb.className     = 'fb-wait';
            icon.textContent = '';
            bar.style.width  = '100%'; bar.style.background = '#ffc107';
            // Allow submit even on check failure
            nameIsValid  = true;
            btn.disabled = false;
        }
    }, 400);
}

// Hide suggestions when clicking outside
document.addEventListener('click', e => {
    if (!e.target.closest('#addBrandPanel'))
        document.getElementById('nameSuggestions').style.display = 'none';
});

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
    if (!name) { return; }

    const btn     = document.getElementById('submitBrandBtn');
    btn.disabled  = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Submitting…';

    const fd = new FormData();
    fd.append('brand_name',        name);
    fd.append('brand_description', document.getElementById('newBrandDesc').value.trim());
    const logo = document.getElementById('newBrandLogo').files[0];
    if (logo) fd.append('brand_logo', logo);

    try {
        const res  = await fetch(BASE_URL + '/designer/brands/add', {
            method: 'POST',
            body:   fd,
            credentials: 'same-origin',
        });
        const data = await res.json();

        if (data.success) {
            // Add brand row to list
            appendBrandRow(data.brand);
            // Update toggle button text
            document.getElementById('toggleAddBtn').innerHTML =
                '<i class="bi bi-plus-circle me-1"></i>Add Another Brand';
            // Show success in alert box
            showAlert(true, '✅ ' + data.message
                + ' — You can add more brands by clicking <strong>"Add Another Brand"</strong> below.');
            // Close the panel
            closeAddPanel();
        } else {
            showAlert(false, data.message);
            btn.disabled  = false;
            btn.innerHTML = '<i class="bi bi-send me-1"></i>Submit for Approval';
        }
    } catch(e) {
        showAlert(false, 'Network error. Please try again.');
        btn.disabled  = false;
        btn.innerHTML = '<i class="bi bi-send me-1"></i>Submit for Approval';
    }
}

// ── Add brand row to list after successful submission ─────────
function appendBrandRow(brand) {
    document.getElementById('noBrandsMsg')?.remove();

    const list  = document.getElementById('brandsList');
    const logo  = (brand.brand_logo || brand.image) && brand.brand_logo !== 'default.jpg'
        ? `<img src="${BASE_URL}/public/${brand.brand_logo || brand.image}" style="width:100%;height:100%;object-fit:cover;">`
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
                    <i class="bi bi-shop" style="font-size:2rem;display:block;margin-bottom:8px;color:#000;"></i>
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
<?php 
ob_start();
$pageTitle   = 'Designer Brand Submissions';
$breadcrumbs = [
    ['title' => 'Brands',          'url' => '/admin/brands'],
    ['title' => 'Designer Brands', 'url' => ''],
];
?>

<!-- Stats -->
<div class="row mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-warning text-center p-3">
            <i class="fas fa-clock fa-2x text-warning mb-1"></i>
            <h3 class="mb-0" id="statPending"><?= (int)($stats['pending']  ?? 0) ?></h3>
            <small class="text-muted">Pending</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-success text-center p-3">
            <i class="fas fa-check-circle fa-2x text-success mb-1"></i>
            <h3 class="mb-0" id="statApproved"><?= (int)($stats['approved'] ?? 0) ?></h3>
            <small class="text-muted">Approved</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-danger text-center p-3">
            <i class="fas fa-times-circle fa-2x text-danger mb-1"></i>
            <h3 class="mb-0" id="statRejected"><?= (int)($stats['rejected'] ?? 0) ?></h3>
            <small class="text-muted">Rejected</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-primary text-center p-3">
            <i class="fas fa-globe fa-2x text-primary mb-1"></i>
            <h3 class="mb-0" id="statGlobal"><?= (int)($stats['global_brands'] ?? 0) ?></h3>
            <small class="text-muted">Global Brands</small>
        </div>
    </div>
</div>

<!-- Page header -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0"><i class="fas fa-palette me-2"></i>Designer Brand Submissions</h4>
        <small class="text-muted">Brands submitted by designers — pending admin approval</small>
    </div>
    <button class="btn btn-success btn-sm"
            data-bs-toggle="modal" data-bs-target="#createGlobalModal">
        <i class="fas fa-globe me-1"></i>Create Global Brand
    </button>
</div>

<!-- Filter buttons -->
<div class="d-flex gap-2 mb-3 flex-wrap">
    <button class="btn btn-warning btn-sm active" id="btn-pending"
            onclick="filterRows('pending', this)">
        <i class="fas fa-clock me-1"></i>Pending
        <span class="badge bg-dark ms-1" id="pendingBadge">
            <?= (int)($stats['pending'] ?? 0) ?>
        </span>
    </button>
    <button class="btn btn-outline-success btn-sm" id="btn-approved"
            onclick="filterRows('approved', this)">
        <i class="fas fa-check me-1"></i>Approved
    </button>
    <button class="btn btn-outline-danger btn-sm" id="btn-rejected"
            onclick="filterRows('rejected', this)">
        <i class="fas fa-times me-1"></i>Rejected
    </button>
    <button class="btn btn-outline-secondary btn-sm" id="btn-all"
            onclick="filterRows('all', this)">
        <i class="fas fa-list me-1"></i>All
    </button>
</div>

<!-- Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="dbTable">
                <thead class="table-light">
                    <tr>
                        <th width="60">Logo</th>
                        <th>Brand Name</th>
                        <th>Designer</th>
                        <th width="110">Status</th>
                        <th width="110">Submitted</th>
                        <th width="190">Actions</th>
                    </tr>
                </thead>
                <tbody id="tableBody">

                <?php foreach ($brands as $b): ?>
                <tr id="row-<?= $b['id'] ?>"
                    data-status="<?= htmlspecialchars($b['status']) ?>"
                    <?= $b['status'] !== 'pending' ? 'style="display:none;"' : '' ?>>

                    <!-- Logo -->
                    <td>
                        <?php $logo = $b['brand_logo'] ?? $b['image'] ?? ''; ?>
                        <?php if ($logo && $logo !== 'default.jpg'): ?>
                        <img src="<?= BASE_URL ?>/public/images/brands/<?= htmlspecialchars($logo) ?>"
                             style="width:44px;height:44px;border-radius:8px;
                                    object-fit:cover;border:1px solid #dee2e6;">
                        <?php else: ?>
                        <div style="width:44px;height:44px;border-radius:8px;background:#f0ebe2;
                                    display:flex;align-items:center;justify-content:center;
                                    color:#c9a96e;font-size:1.2rem;border:1px solid #e9e4dc;">
                            <i class="fas fa-trademark"></i>
                        </div>
                        <?php endif; ?>
                    </td>

                    <!-- Brand name + description + rejection reason -->
                    <td>
                        <strong><?= htmlspecialchars($b['name']) ?></strong>
                        <?php if (!empty($b['brand_description'])): ?>
                        <br><small class="text-muted">
                            <?= htmlspecialchars(mb_substr($b['brand_description'], 0, 60)) ?>
                            <?= mb_strlen($b['brand_description']) > 60 ? '…' : '' ?>
                        </small>
                        <?php endif; ?>
                        <?php if ($b['status'] === 'rejected' && !empty($b['rejection_reason'])): ?>
                        <br><small class="text-danger rejection-note">
                            <i class="fas fa-info-circle me-1"></i>
                            <?= htmlspecialchars($b['rejection_reason']) ?>
                        </small>
                        <?php endif; ?>
                    </td>

                    <!-- Designer name + email — from designers table -->
                    <td>
                        <strong>
                            <?php
                            $dname = trim(($b['first_name'] ?? '') . ' ' . ($b['last_name'] ?? ''));
                            echo htmlspecialchars($dname ?: 'Unknown');
                            ?>
                        </strong>
                        <br>
                        <small class="text-muted">
                            <i class="fas fa-envelope me-1"></i>
                            <?= htmlspecialchars($b['designer_email'] ?? '') ?>
                        </small>
                    </td>

                    <!-- Status badge -->
                    <td id="status-<?= $b['id'] ?>">
                        <?php if ($b['status'] === 'approved'): ?>
                            <span class="badge bg-success">Approved</span>
                        <?php elseif ($b['status'] === 'pending'): ?>
                            <span class="badge bg-warning text-dark">Pending</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Rejected</span>
                        <?php endif; ?>
                    </td>

                    <!-- Submitted date -->
                    <td>
                        <small><?= date('d M Y', strtotime($b['created_at'])) ?></small>
                    </td>

                    <!-- Action buttons -->
                    <td id="actions-<?= $b['id'] ?>">
                        <?php if ($b['status'] === 'pending'): ?>
                        <button class="btn btn-success btn-sm me-1"
                                onclick="approveBrand(<?= $b['id'] ?>, this)">
                            <i class="fas fa-check me-1"></i>Approve
                        </button>
                        <button class="btn btn-danger btn-sm"
                                onclick="openRejectModal(<?= $b['id'] ?>)">
                            <i class="fas fa-times me-1"></i>Reject
                        </button>
                        <?php else: ?>
                        <span class="text-muted small">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>

                <?php if (empty($brands)): ?>
                <tr id="emptyRow">
                    <td colspan="6" class="text-center text-muted py-5">
                        <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                        No designer brand submissions yet.
                    </td>
                </tr>
                <?php endif; ?>

                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Reject modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-times-circle me-2"></i>Reject Brand
                </h5>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="rejectId">
                <label class="form-label fw-semibold">
                    Reason <span class="text-danger">*</span>
                    <small class="text-muted fw-normal">(shown to designer on their dashboard)</small>
                </label>
                <textarea class="form-control" id="rejectReason" rows="3"
                          placeholder="e.g. Brand name too similar to an existing brand..."></textarea>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger fw-bold" id="confirmRejectBtn"
                        onclick="confirmReject()">
                    <i class="fas fa-times me-1"></i>Reject Brand
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Create global brand modal -->
<div class="modal fade" id="createGlobalModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-globe me-2"></i>Create Global Brand
                </h5>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info small mb-3">
                    <i class="fas fa-info-circle me-1"></i>
                    Global brands are <strong>immediately approved</strong> and
                    visible to all designers during onboarding.
                </div>
                <div id="globalAlertBox"></div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Brand Name <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="globalName"
                           maxlength="100" placeholder="e.g. Indian Handloom">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea class="form-control" id="globalDesc" rows="2"
                              maxlength="500" placeholder="Brief description..."></textarea>
                </div>
                <div>
                    <label class="form-label fw-semibold">
                        Logo <small class="text-muted fw-normal">(optional · max 2 MB)</small>
                    </label>
                    <input type="file" class="form-control" id="globalLogo"
                           accept="image/jpeg,image/png,image/webp,image/svg+xml">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-primary fw-bold" id="createGlobalBtn"
                        onclick="createGlobalBrand()">
                    <i class="fas fa-plus me-1"></i>Create Global Brand
                </button>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script>
let currentFilter = 'pending';

function filterRows(status, btn) {
    currentFilter = status;
    const map = {
        'pending':  ['btn-warning',   'btn-outline-warning'],
        'approved': ['btn-success',   'btn-outline-success'],
        'rejected': ['btn-danger',    'btn-outline-danger'],
        'all':      ['btn-secondary', 'btn-outline-secondary'],
    };
    Object.keys(map).forEach(k => {
        const b = document.getElementById('btn-' + k);
        if (!b) return;
        if (k === status) {
            b.classList.remove(map[k][1]); b.classList.add(map[k][0], 'active');
        } else {
            b.classList.remove(map[k][0], 'active'); b.classList.add(map[k][1]);
        }
    });
    document.querySelectorAll('#tableBody tr[data-status]').forEach(row => {
        row.style.display =
            (status === 'all' || row.dataset.status === status) ? '' : 'none';
    });
}

function approveBrand(id, btn) {
    if (!confirm('Approve this brand?')) return;
    const origHtml = btn.innerHTML;
    btn.disabled   = true;
    btn.innerHTML  = '<i class="fas fa-spinner fa-spin me-1"></i>Approving...';
    $.ajax({
        url: BASE_URL + '/admin/designer-brands/' + id + '/approve',
        method: 'POST', dataType: 'json',
        success: function(r) {
            if (r.success) {
                document.getElementById('status-'  + id).innerHTML =
                    '<span class="badge bg-success">Approved</span>';
                document.getElementById('actions-' + id).innerHTML =
                    '<span class="text-muted small">—</span>';
                const row = document.getElementById('row-' + id);
                if (row) row.dataset.status = 'approved';
                adjustStat('statPending',  -1);
                adjustStat('statApproved', +1);
                adjustBadge(-1);
                showToast(r.message, 'success');
            } else {
                btn.disabled = false; btn.innerHTML = origHtml;
                showToast(r.message || 'Failed', 'danger');
            }
        },
        error: function() {
            btn.disabled = false; btn.innerHTML = origHtml;
            showToast('Network error. Please try again.', 'danger');
        }
    });
}

function openRejectModal(id) {
    document.getElementById('rejectId').value     = id;
    document.getElementById('rejectReason').value = '';
    $('#rejectModal').modal('show');
}

function confirmReject() {
    const id     = document.getElementById('rejectId').value;
    const reason = document.getElementById('rejectReason').value.trim();
    if (!reason) { alert('Please provide a rejection reason.'); return; }
    const btn     = document.getElementById('confirmRejectBtn');
    btn.disabled  = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Rejecting...';
    $.ajax({
        url: BASE_URL + '/admin/designer-brands/' + id + '/reject',
        method: 'POST', data: { reason: reason }, dataType: 'json',
        success: function(r) {
            if (r.success) {
                $('#rejectModal').modal('hide');
                document.getElementById('status-'  + id).innerHTML =
                    '<span class="badge bg-danger">Rejected</span>';
                document.getElementById('actions-' + id).innerHTML =
                    '<span class="text-muted small">—</span>';
                const row = document.getElementById('row-' + id);
                if (row) {
                    row.dataset.status = 'rejected';
                    const nameTd = row.querySelector('td:nth-child(2)');
                    if (nameTd) {
                        const old = nameTd.querySelector('.rejection-note');
                        if (old) { old.previousSibling?.remove(); old.remove(); }
                        const br   = document.createElement('br');
                        const note = document.createElement('small');
                        note.className = 'text-danger rejection-note';
                        note.innerHTML = '<i class="fas fa-info-circle me-1"></i>'
                            + escapeHtml(reason);
                        nameTd.appendChild(br);
                        nameTd.appendChild(note);
                    }
                }
                adjustStat('statPending',  -1);
                adjustStat('statRejected', +1);
                adjustBadge(-1);
                showToast(r.message, 'danger');
            } else {
                showToast(r.message || 'Failed', 'danger');
            }
        },
        error: () => showToast('Network error.', 'danger'),
        complete: () => {
            btn.disabled  = false;
            btn.innerHTML = '<i class="fas fa-times me-1"></i>Reject Brand';
        }
    });
}

async function createGlobalBrand() {
    const name = document.getElementById('globalName').value.trim();
    const desc = document.getElementById('globalDesc').value.trim();
    const logo = document.getElementById('globalLogo').files[0];
    const box  = document.getElementById('globalAlertBox');
    if (!name) {
        box.innerHTML = '<div class="alert alert-danger py-2 mb-2">Brand name is required</div>';
        return;
    }
    const btn = document.getElementById('createGlobalBtn');
    btn.disabled  = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Creating...';
    const fd = new FormData();
    fd.append('brand_name', name);
    fd.append('brand_description', desc);
    if (logo) fd.append('brand_logo', logo);
    try {
        const res  = await fetch(BASE_URL + '/admin/designer-brands/create-global',
            { method: 'POST', body: fd });
        const data = await res.json();
        if (data.success) {
            box.innerHTML = '<div class="alert alert-success py-2 mb-2">'
                + '<i class="fas fa-check-circle me-1"></i>' + data.message + '</div>';
            document.getElementById('globalName').value = '';
            document.getElementById('globalDesc').value = '';
            document.getElementById('globalLogo').value = '';
            adjustStat('statGlobal', +1);
            showToast(data.message, 'success');
            setTimeout(() => $('#createGlobalModal').modal('hide'), 1000);
        } else {
            box.innerHTML = '<div class="alert alert-danger py-2 mb-2">' + data.message + '</div>';
        }
    } catch(e) {
        box.innerHTML = '<div class="alert alert-danger py-2 mb-2">Network error.</div>';
    }
    btn.disabled  = false;
    btn.innerHTML = '<i class="fas fa-plus me-1"></i>Create Global Brand';
}

function adjustStat(elId, delta) {
    const el = document.getElementById(elId);
    if (el) el.textContent = Math.max(0, parseInt(el.textContent || '0') + delta);
}

function adjustBadge(delta) {
    const el = document.getElementById('pendingBadge');
    if (el) {
        const n = Math.max(0, parseInt(el.textContent || '0') + delta);
        el.textContent   = n;
        el.style.display = n > 0 ? '' : 'none';
    }
}

function escapeHtml(str) {
    return str.replace(/&/g,'&amp;').replace(/</g,'&lt;')
              .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function showToast(msg, type) {
    const colors    = { success:'#28a745', danger:'#dc3545', warning:'#ffc107' };
    const textColor = type === 'warning' ? '#000' : '#fff';
    const t = $(`<div style="position:fixed;top:20px;right:20px;z-index:99999;
        background:${colors[type]||'#28a745'};color:${textColor};padding:12px 20px;
        border-radius:10px;font-weight:600;box-shadow:0 4px 16px rgba(0,0,0,.15);
        display:flex;gap:10px;align-items:center;max-width:320px;">
        <span>${msg}</span>
        <button onclick="$(this).parent().remove()"
                style="background:none;border:none;color:${textColor};cursor:pointer;">×</button>
    </div>`);
    $('body').append(t);
    setTimeout(() => t.fadeOut(300, () => t.remove()), 4000);
}
</script>
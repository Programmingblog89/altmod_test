<?php 
ob_start();
$pageTitle   = 'Designer Brand Submissions';
$breadcrumbs = [
    ['title' => 'Brands',          'url' => '/admin/brands'],
    ['title' => 'Designer Brands', 'url' => ''],
];
?>

<!-- Stats -->
<div class="stat-grid">
    <div class="stat-card stat-pending">
        <span class="stat-icon"><i class="fas fa-clock"></i></span>
        <div class="stat-num" id="statPending"><?= (int)($stats['pending']  ?? 0) ?></div>
        <div class="stat-label">Pending</div>
    </div>
    <div class="stat-card stat-approved">
        <span class="stat-icon"><i class="fas fa-check-circle"></i></span>
        <div class="stat-num" id="statApproved"><?= (int)($stats['approved'] ?? 0) ?></div>
        <div class="stat-label">Approved</div>
    </div>
    <div class="stat-card stat-rejected">
        <span class="stat-icon"><i class="fas fa-times-circle"></i></span>
        <div class="stat-num" id="statRejected"><?= (int)($stats['rejected'] ?? 0) ?></div>
        <div class="stat-label">Rejected</div>
    </div>
    <div class="stat-card stat-global">
        <span class="stat-icon"><i class="fas fa-globe"></i></span>
        <div class="stat-num" id="statGlobal"><?= (int)($stats['global_brands'] ?? 0) ?></div>
        <div class="stat-label">Global Brands</div>
    </div>
</div>

<!-- Page header -->
<div class="pm-header">
    <div class="pm-header-left">
        <h4><span>Designer</span> Brand Submissions</h4>
        <div class="pm-header-sub">Brands submitted by designers — pending admin approval</div>
    </div>
    <button class="btn-pm-global" data-bs-toggle="modal" data-bs-target="#createGlobalModal">
        <i class="fas fa-globe"></i> Create Global Brand
    </button>
</div>

<!-- Filter pills -->
<div class="filter-bar">
    <button class="filter-pill active-pending" id="btn-pending"
            onclick="filterRows('pending', this)">
        <i class="fas fa-clock"></i> Pending
        <span class="pill-badge" id="pendingBadge"><?= (int)($stats['pending'] ?? 0) ?></span>
    </button>
    <button class="filter-pill" id="btn-approved"
            onclick="filterRows('approved', this)">
        <i class="fas fa-check"></i> Approved
    </button>
    <button class="filter-pill" id="btn-rejected"
            onclick="filterRows('rejected', this)">
        <i class="fas fa-times"></i> Rejected
    </button>
    <button class="filter-pill" id="btn-all"
            onclick="filterRows('all', this)">
        <i class="fas fa-list"></i> All
    </button>
</div>

<!-- Table -->
<div class="pm-card">
    <div class="table-responsive">
        <table class="pm-table" id="dbTable">
            <thead>
                <tr>
                    <th width="60">Logo</th>
                    <th>Brand Name</th>
                    <th>About Brand</th>
                    <th>Designer</th>
                    <th width="110">Status</th>
                    <th width="110">Submitted</th>
                    <th width="220">Actions</th>
                </tr>
            </thead>
            <tbody id="tableBody">

            <?php foreach ($brands as $b): ?>
            <tr id="row-<?= $b['id'] ?>"
                data-status="<?= htmlspecialchars($b['status']) ?>"
                <?= $b['status'] !== 'pending' ? 'class="row-hidden"' : '' ?>>

                <td>
                    <?php $logo = $b['brand_logo'] ?? $b['image'] ?? ''; ?>
                    <?php if ($logo && $logo !== 'default.jpg'): ?>
                        <img src="<?= BASE_URL ?>/public/images/brands/<?= htmlspecialchars($logo) ?>"
                             class="brand-logo" id="logo-<?= $b['id'] ?>">
                    <?php else: ?>
                        <div class="brand-logo-placeholder" id="logo-<?= $b['id'] ?>"><i class="fas fa-trademark"></i></div>
                    <?php endif; ?>
                </td>

                <td id="name-<?= $b['id'] ?>">
                    <div class="pm-brand-name"><?= htmlspecialchars($b['name']) ?></div>
                    <?php if ($b['status'] === 'rejected' && !empty($b['rejection_reason'])): ?>
                        <div class="pm-reject-note rejection-note">
                            <i class="fas fa-info-circle me-1"></i>
                            <?= htmlspecialchars($b['rejection_reason']) ?>
                        </div>
                    <?php endif; ?>
                </td>

                <td id="about-<?= $b['id'] ?>">
                    <?php if (!empty($b['about_brand'])): ?>
                        <div class="pm-about-brand">
                            <?= htmlspecialchars(mb_substr($b['about_brand'], 0, 70)) ?>
                            <?= mb_strlen($b['about_brand']) > 70 ? '…' : '' ?>
                        </div>
                    <?php else: ?>
                        <span class="pm-empty-cell">—</span>
                    <?php endif; ?>
                </td>

                <td>
                    <div class="pm-designer-name">
                        <?php
                        $dname = trim(($b['first_name'] ?? '') . ' ' . ($b['last_name'] ?? ''));
                        echo htmlspecialchars($dname ?: 'Unknown');
                        ?>
                    </div>
                    <div class="pm-designer-email">
                        <i class="fas fa-envelope me-1"></i>
                        <?= htmlspecialchars($b['designer_email'] ?? '') ?>
                    </div>
                </td>

                <td id="status-<?= $b['id'] ?>">
                    <?php if ($b['status'] === 'approved'): ?>
                        <span class="pm-badge pm-badge-approved">Approved</span>
                    <?php elseif ($b['status'] === 'pending'): ?>
                        <span class="pm-badge pm-badge-pending">Pending</span>
                    <?php else: ?>
                        <span class="pm-badge pm-badge-rejected">Rejected</span>
                    <?php endif; ?>
                </td>

                <td class="pm-date"><?= date('d M Y', strtotime($b['created_at'])) ?></td>

                <td id="actions-<?= $b['id'] ?>">
                    <div class="btn-act-group">
                        <button class="btn-act btn-act-edit" onclick="openEditModal(<?= $b['id'] ?>)">
                            <i class="fas fa-pen"></i> Edit
                        </button>
                        <?php if ($b['status'] === 'pending'): ?>
                            <button class="btn-act btn-act-approve"
                                    onclick="approveBrand(<?= $b['id'] ?>, this)">
                                <i class="fas fa-check"></i> Approve
                            </button>
                            <button class="btn-act btn-act-reject"
                                    onclick="openRejectModal(<?= $b['id'] ?>)">
                                <i class="fas fa-times"></i> Reject
                            </button>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>

            <?php if (empty($brands)): ?>
            <tr id="emptyRow">
                <td colspan="7">
                    <div class="pm-empty">
                        <i class="fas fa-inbox"></i>
                        No designer brand submissions yet.
                    </div>
                </td>
            </tr>
            <?php endif; ?>

            </tbody>
        </table>
    </div>
</div>

<!-- Edit modal -->
<div class="modal fade pm-modal" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header hdr-global">
                <h5 class="modal-title"><i class="fas fa-pen me-2"></i>Edit Brand</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="editId">
                <div id="editAlertBox"></div>

                <div class="mb-3">
                    <label class="modal-label">Brand Name <span class="req">*</span></label>
                    <input type="text" class="pm-input" id="editName" maxlength="100">
                </div>

                <div class="mb-3">
                    <label class="modal-label">
                        About Brand
                        <span class="hint">(longer story shown on the brand's public profile page)</span>
                    </label>
                    <textarea class="pm-textarea" id="editAboutBrand" rows="4" maxlength="3000"></textarea>
                </div>

                <div class="mb-3">
                    <label class="modal-label">Status</label>
                    <select class="pm-input" id="editStatus" onchange="toggleEditRejectionReason()">
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>

                <div class="mb-3" id="editRejectionReasonWrap" style="display:none;">
                    <label class="modal-label">
                        Rejection Reason <span class="req">*</span>
                        <span class="hint">(shown to designer on their dashboard)</span>
                    </label>
                    <textarea class="pm-textarea" id="editRejectionReason" rows="2"
                              placeholder="e.g. Brand name too similar to an existing brand..."></textarea>
                </div>

                <div>
                    <label class="modal-label">
                        Replace Logo <span class="hint">(optional · leave empty to keep current logo · max 2MB)</span>
                    </label>
                    <input type="file" class="pm-input" id="editLogo"
                           accept="image/jpeg,image/png,image/webp,image/svg+xml">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
                <button class="btn-modal-create" id="saveEditBtn" onclick="saveEdit()">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Reject modal -->
<div class="modal fade pm-modal" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header hdr-reject">
                <h5 class="modal-title"><i class="fas fa-times-circle me-2"></i>Reject Brand</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="rejectId">
                <label class="modal-label">
                    Reason <span class="req">*</span>
                    <span class="hint">(shown to designer on their dashboard)</span>
                </label>
                <textarea class="pm-textarea" id="rejectReason" rows="3"
                          placeholder="e.g. Brand name too similar to an existing brand..."></textarea>
            </div>
            <div class="modal-footer">
                <button class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
                <button class="btn-modal-reject" id="confirmRejectBtn" onclick="confirmReject()">
                    <i class="fas fa-times"></i> Reject Brand
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Create global brand modal -->
<div class="modal fade pm-modal" id="createGlobalModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header hdr-global">
                <h5 class="modal-title"><i class="fas fa-globe me-2"></i>Create Global Brand</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="info-box">
                    <i class="fas fa-info-circle me-1"></i>
                    Global brands are <strong>immediately approved</strong> and visible to all designers during onboarding.
                </div>
                <div id="globalAlertBox"></div>
                <div class="mb-3">
                    <label class="modal-label">Brand Name <span class="req">*</span></label>
                    <input type="text" class="pm-input" id="globalName"
                           maxlength="100" placeholder="e.g. Indian Handloom">
                </div>
                <div class="mb-3">
                    <label class="modal-label">Description</label>
                    <textarea class="pm-textarea" id="globalDesc" rows="2"
                              maxlength="500" placeholder="Brief description..."></textarea>
                </div>
                <div>
                    <label class="modal-label">
                        Logo <span class="hint">(optional · max 2MB)</span>
                    </label>
                    <input type="file" class="pm-input" id="globalLogo"
                           accept="image/jpeg,image/png,image/webp,image/svg+xml">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
                <button class="btn-modal-create" id="createGlobalBtn" onclick="createGlobalBrand()">
                    <i class="fas fa-plus"></i> Create Global Brand
                </button>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<style>
.pm-about-brand {
    font-size: .82rem;
    color: #666;
    max-width: 220px;
}
.pm-empty-cell { color: #ccc; }
.btn-act-edit {
    background: #eef2ff;
    color: #3949ab;
    border: 1px solid #c5cae9;
}
.btn-act-edit:hover { background: #3949ab; color: #fff; }
</style>

<script>
let currentFilter = 'pending';

function filterRows(status, btn) {
    currentFilter = status;
    const ids = ['pending', 'approved', 'rejected', 'all'];
    const activeMap = {
        pending:  'active-pending',
        approved: 'active-approved',
        rejected: 'active-rejected',
        all:      'active-all',
    };
    ids.forEach(k => {
        const b = document.getElementById('btn-' + k);
        if (!b) return;
        Object.values(activeMap).forEach(c => b.classList.remove(c));
        if (k === status) b.classList.add(activeMap[k]);
    });
    document.querySelectorAll('#tableBody tr[data-status]').forEach(row => {
        row.classList.toggle('row-hidden',
            !(status === 'all' || row.dataset.status === status));
    });
}

function actionsHtmlFor(id, status) {
    let html = '<div class="btn-act-group">'
        + '<button class="btn-act btn-act-edit" onclick="openEditModal(' + id + ')"><i class="fas fa-pen"></i> Edit</button>';
    if (status === 'pending') {
        html += '<button class="btn-act btn-act-approve" onclick="approveBrand(' + id + ', this)"><i class="fas fa-check"></i> Approve</button>'
              + '<button class="btn-act btn-act-reject" onclick="openRejectModal(' + id + ')"><i class="fas fa-times"></i> Reject</button>';
    }
    html += '</div>';
    return html;
}

function statusBadgeHtml(status) {
    if (status === 'approved') return '<span class="pm-badge pm-badge-approved">Approved</span>';
    if (status === 'pending')  return '<span class="pm-badge pm-badge-pending">Pending</span>';
    return '<span class="pm-badge pm-badge-rejected">Rejected</span>';
}

function statKeyFor(status) {
    return { pending: 'statPending', approved: 'statApproved', rejected: 'statRejected' }[status];
}

function approveBrand(id, btn) {
    if (!confirm('Approve this brand?')) return;
    const origHtml = btn.innerHTML;
    btn.disabled   = true;
    btn.innerHTML  = '<i class="fas fa-spinner fa-spin"></i>';
    $.ajax({
        url: BASE_URL + '/admin/designer-brands/' + id + '/approve',
        method: 'POST', dataType: 'json',
        success: function(r) {
            if (r.success) {
                document.getElementById('status-'  + id).innerHTML = statusBadgeHtml('approved');
                document.getElementById('actions-' + id).innerHTML = actionsHtmlFor(id, 'approved');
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
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Rejecting...';
    $.ajax({
        url: BASE_URL + '/admin/designer-brands/' + id + '/reject',
        method: 'POST', data: { reason: reason }, dataType: 'json',
        success: function(r) {
            if (r.success) {
                $('#rejectModal').modal('hide');
                document.getElementById('status-'  + id).innerHTML = statusBadgeHtml('rejected');
                document.getElementById('actions-' + id).innerHTML = actionsHtmlFor(id, 'rejected');
                const row = document.getElementById('row-' + id);
                if (row) {
                    row.dataset.status = 'rejected';
                    setRejectionNote(id, reason);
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
            btn.innerHTML = '<i class="fas fa-times"></i> Reject Brand';
        }
    });
}

function setRejectionNote(id, reason) {
    const nameTd = document.getElementById('name-' + id);
    if (!nameTd) return;
    const old = nameTd.querySelector('.rejection-note');
    if (old) old.remove();
    if (!reason) return;
    const note = document.createElement('div');
    note.className = 'pm-reject-note rejection-note';
    note.innerHTML = '<i class="fas fa-info-circle me-1"></i>' + escapeHtml(reason);
    nameTd.appendChild(note);
}

/* ══════════════════════════════════════════════════════════════════
   EDIT BRAND (name, about_brand, status, logo)
══════════════════════════════════════════════════════════════════ */
function toggleEditRejectionReason() {
    const status = document.getElementById('editStatus').value;
    document.getElementById('editRejectionReasonWrap').style.display =
        status === 'rejected' ? '' : 'none';
}

function openEditModal(id) {
    const box = document.getElementById('editAlertBox');
    box.innerHTML = '';
    document.getElementById('editId').value               = id;
    document.getElementById('editName').value              = '';
    document.getElementById('editAboutBrand').value        = '';
    document.getElementById('editStatus').value             = 'pending';
    document.getElementById('editRejectionReason').value   = '';
    document.getElementById('editLogo').value               = '';
    document.getElementById('editRejectionReasonWrap').style.display = 'none';

    $.ajax({
        url: BASE_URL + '/admin/designer-brands/' + id + '/edit',
        method: 'GET', dataType: 'json',
        success: function(r) {
            if (r.success && r.brand) {
                document.getElementById('editName').value       = r.brand.name || '';
                document.getElementById('editAboutBrand').value = r.brand.about_brand || '';
                document.getElementById('editStatus').value     = r.brand.status || 'pending';
                document.getElementById('editRejectionReason').value = r.brand.rejection_reason || '';
                toggleEditRejectionReason();
                $('#editModal').modal('show');
            } else {
                showToast(r.message || 'Failed to load brand.', 'danger');
            }
        },
        error: () => showToast('Network error loading brand.', 'danger')
    });
}

function saveEdit() {
    const id       = document.getElementById('editId').value;
    const name     = document.getElementById('editName').value.trim();
    const status   = document.getElementById('editStatus').value;
    const box      = document.getElementById('editAlertBox');

    if (!name) {
        box.innerHTML = '<div class="modal-alert modal-alert-error">Brand name is required.</div>';
        return;
    }
    if (status === 'rejected' && !document.getElementById('editRejectionReason').value.trim()) {
        box.innerHTML = '<div class="modal-alert modal-alert-error">Rejection reason is required when status is Rejected.</div>';
        return;
    }

    const btn = document.getElementById('saveEditBtn');
    btn.disabled  = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

    const row       = document.getElementById('row-' + id);
    const oldStatus = row ? row.dataset.status : null;

    const fd = new FormData();
    fd.append('brand_name', name);
    fd.append('about_brand', document.getElementById('editAboutBrand').value.trim());
    fd.append('status', status);
    if (status === 'rejected') {
        fd.append('rejection_reason', document.getElementById('editRejectionReason').value.trim());
    }
    const logoFile = document.getElementById('editLogo').files[0];
    if (logoFile) fd.append('brand_logo', logoFile);

    fetch(BASE_URL + '/admin/designer-brands/' + id + '/update', { method: 'POST', body: fd })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                box.innerHTML = '<div class="modal-alert modal-alert-success"><i class="fas fa-check-circle me-1"></i>' + data.message + '</div>';

                const nameDiv = document.querySelector('#name-' + id + ' .pm-brand-name');
                if (nameDiv) nameDiv.textContent = data.brand.name;

                const aboutCell = document.getElementById('about-' + id);
                if (aboutCell) {
                    const aboutText = data.brand.about_brand || '';
                    aboutCell.innerHTML = aboutText
                        ? '<div class="pm-about-brand">' + escapeHtml(aboutText.length > 70 ? aboutText.slice(0, 70) + '…' : aboutText) + '</div>'
                        : '<span class="pm-empty-cell">—</span>';
                }

                if (data.brand.brand_logo) {
                    const logoEl = document.getElementById('logo-' + id);
                    if (logoEl && logoEl.tagName === 'IMG') {
                        logoEl.src = BASE_URL + '/public/images/brands/' + data.brand.brand_logo + '?v=' + Date.now();
                    }
                }

                // ── Status changed: update badge, actions, stat cards, pending badge ──
                const newStatus = data.brand.status;
                if (row) row.dataset.status = newStatus;
                document.getElementById('status-'  + id).innerHTML = statusBadgeHtml(newStatus);
                document.getElementById('actions-' + id).innerHTML = actionsHtmlFor(id, newStatus);
                setRejectionNote(id, newStatus === 'rejected' ? data.brand.rejection_reason : null);

                if (oldStatus && oldStatus !== newStatus) {
                    const oldKey = statKeyFor(oldStatus);
                    const newKey = statKeyFor(newStatus);
                    if (oldKey) adjustStat(oldKey, -1);
                    if (newKey) adjustStat(newKey, +1);
                    if (oldStatus === 'pending') adjustBadge(-1);
                    if (newStatus === 'pending') adjustBadge(+1);
                }

                showToast(data.message, 'success');
                setTimeout(() => $('#editModal').modal('hide'), 800);
            } else {
                box.innerHTML = '<div class="modal-alert modal-alert-error">' + data.message + '</div>';
            }
        })
        .catch(() => {
            box.innerHTML = '<div class="modal-alert modal-alert-error">Network error.</div>';
        })
        .finally(() => {
            btn.disabled  = false;
            btn.innerHTML = '<i class="fas fa-save"></i> Save Changes';
        });
}

async function createGlobalBrand() {
    const name = document.getElementById('globalName').value.trim();
    const desc = document.getElementById('globalDesc').value.trim();
    const logo = document.getElementById('globalLogo').files[0];
    const box  = document.getElementById('globalAlertBox');
    if (!name) {
        box.innerHTML = '<div class="modal-alert modal-alert-error">Brand name is required.</div>';
        return;
    }
    const btn = document.getElementById('createGlobalBtn');
    btn.disabled  = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating...';
    const fd = new FormData();
    fd.append('brand_name', name);
    fd.append('brand_description', desc);
    if (logo) fd.append('brand_logo', logo);
    try {
        const res  = await fetch(BASE_URL + '/admin/designer-brands/create-global',
            { method: 'POST', body: fd });
        const data = await res.json();
        if (data.success) {
            box.innerHTML = '<div class="modal-alert modal-alert-success"><i class="fas fa-check-circle me-1"></i>' + data.message + '</div>';
            document.getElementById('globalName').value = '';
            document.getElementById('globalDesc').value = '';
            document.getElementById('globalLogo').value = '';
            adjustStat('statGlobal', +1);
            showToast(data.message, 'success');
            setTimeout(() => $('#createGlobalModal').modal('hide'), 1000);
        } else {
            box.innerHTML = '<div class="modal-alert modal-alert-error">' + data.message + '</div>';
        }
    } catch(e) {
        box.innerHTML = '<div class="modal-alert modal-alert-error">Network error.</div>';
    }
    btn.disabled  = false;
    btn.innerHTML = '<i class="fas fa-plus"></i> Create Global Brand';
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
    const t = document.createElement('div');
    t.className = 'pm-toast pm-toast-' + (type === 'success' ? 'success' : 'danger');
    t.innerHTML = '<span>' + msg + '</span>'
        + '<button class="pm-toast-close" onclick="this.parentElement.remove()">×</button>';
    document.body.appendChild(t);
    setTimeout(() => {
        t.style.opacity = '0';
        setTimeout(() => t.remove(), 300);
    }, 4000);
}
</script>
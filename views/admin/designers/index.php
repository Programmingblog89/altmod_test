<?php 
ob_start(); 
$pageTitle   = 'Designer Applications';
$breadcrumbs = [['title' => 'Designers', 'url' => '']];
?>

<style>
#designersTable th,
#designersTable td {
    text-align: left;
    vertical-align: middle;
}

#designersTable th:nth-child(1),
#designersTable td:nth-child(1) {
    text-align: center;
}

#designersTable th:nth-child(8),
#designersTable td:nth-child(8) {
    text-align: center;
    white-space: nowrap;
}

#designersTable th:nth-child(9),
#designersTable td:nth-child(9) {
    text-align: left;
    min-width: 180px;
}

/* ── Stat cards ─────────────────────────────── */
.stat-card-idx {
    background: #fff;
    border-radius: 4px;
    padding: 20px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    border-left: 4px solid #dee2e6;
    position: relative;
    overflow: hidden;
}
.stat-card-idx.warning  { border-left-color: #ffc107; }
.stat-card-idx.success  { border-left-color: #28a745; }
.stat-card-idx.danger   { border-left-color: #eb2627; }
.stat-card-idx.primary  { border-left-color: #1a1a1a; }
.stat-card-idx h3       { font-family: 'Barlow Condensed', sans-serif; font-weight: 700; font-size: 2rem; color: #1a1a1a; }
.stat-card-idx small    { font-family: 'Barlow', sans-serif; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: #999; }
.stat-icon {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 36px;
    opacity: 0.08;
    color: #1a1a1a;
}

/* ── Designer avatar ────────────────────────── */
.designer-avatar {
    width: 44px;
    height: 44px;
    object-fit: cover;
    border-radius: 4px;
    border: 1px solid #eee;
}

/* ── Flag note ──────────────────────────────── */
.flag-note {
    color: #eb2627;
    font-size: 11px;
    line-height: 1.3;
    display: block;
    margin-top: 3px;
}

/* ── Aadhaar verify modal ───────────────────── */
.aadhaar-info-strip {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
}
.aadhaar-number-display {
    font-family: 'Courier New', monospace;
    font-size: 1.15rem;
    font-weight: 700;
    color: #1a1a1a;
    letter-spacing: 2px;
}
.aadhaar-img-frame {
    border: 2px solid #dee2e6;
    border-radius: 8px;
    overflow: hidden;
    background: #f8f9fa;
    cursor: zoom-in;
}
.aadhaar-img-frame img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    display: block;
    transition: transform .2s;
}
.aadhaar-img-frame img:hover { transform: scale(1.03); }
.aadhaar-img-frame-gold { border-color: #c9a96e; }
.aadhaar-checklist {
    background: #fff9f0;
    border: 1px solid #f0e0c0;
    border-radius: 8px;
    padding: 14px 18px;
}
.aadhaar-checklist-title {
    font-size: 13px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 10px;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.flag-reason-text { display: none; }

</style>

<div class="page-header">
    <h4><i class="fas fa-palette"></i> Designer Applications</h4>
    <div class="header-actions">
        <a href="<?= BASE_URL ?>/admin/designers/create" class="btn-add">
            <i class="fas fa-user-plus"></i> Add Designer
        </a>
        <button type="button" class="btn-action" id="refreshBtn">
            <i class="fas fa-sync-alt"></i> Refresh
        </button>
        <button type="button" class="btn-action" id="exportBtn">
            <i class="fas fa-file-excel"></i> Export
        </button>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card-idx warning">
            <i class="fas fa-clock stat-icon"></i>
            <h3 class="mb-0" id="pendingCount">—</h3>
            <small>Pending Review</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-idx success">
            <i class="fas fa-check-circle stat-icon"></i>
            <h3 class="mb-0" id="approvedCount">—</h3>
            <small>Approved</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-idx danger">
            <i class="fas fa-times-circle stat-icon"></i>
            <h3 class="mb-0" id="rejectedCount">—</h3>
            <small>Rejected</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-idx primary">
            <i class="fas fa-users stat-icon"></i>
            <h3 class="mb-0" id="totalCount">—</h3>
            <small>Total Applications</small>
        </div>
    </div>
</div>

<!-- Filter Tabs -->
<ul class="nav nav-tabs mb-3" id="statusTabs">
    <li class="nav-item">
        <a class="nav-link active" href="#" data-filter="all">
            <i class="fas fa-list"></i> All Applications
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#" data-filter="pending">
            <i class="fas fa-clock"></i> Pending
            <span class="badge bg-warning ms-1" id="pendingBadge">0</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#" data-filter="approved">
            <i class="fas fa-check"></i> Approved
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#" data-filter="rejected">
            <i class="fas fa-times"></i> Rejected
        </a>
    </li>
</ul>

<!-- Designers Table -->
<div class="card">
    <div class="card-body">
        <div id="tableError" class="alert alert-danger d-none">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <span id="tableErrorMsg">Error loading designers.</span>
            <button class="btn btn-sm btn-outline-danger ms-3" onclick="loadDesigners()">
                <i class="fas fa-sync-alt"></i> Retry
            </button>
        </div>
        <div class="table-responsive">
            <table class="table table-hover" id="designersTable">
                <thead>
                    <tr>
                        <th width="60">Photo</th>
                        <th>Designer Details</th>
                        <th>Contact</th>
                        <th>Alumni Of</th>
                        <th>Aadhaar</th>
                        <th>Documents</th>
                        <th width="110">Applied On</th>
                        <th width="110">Status</th>
                        <th width="200">Actions</th>
                    </tr>
                </thead>
                <tbody id="designersTableBody">
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <div class="spinner-border text-primary" role="status"></div>
                            <p class="mt-2 text-muted">Loading designers...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- View Designer Modal -->
<div class="modal fade" id="viewDesignerModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-user me-2"></i>Designer Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="designerDetailsContent">
                <div class="text-center py-5"><div class="spinner-border"></div></div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-times-circle me-2"></i>Reject Application</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="rejectDesignerId">
                <div class="mb-3">
                    <label class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="rejectionReason" rows="4" required
                              placeholder="Provide a detailed reason for rejection..."></textarea>
                </div>
                <div class="alert alert-warning mb-0">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    The designer will be notified via email about this rejection.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmRejectBtn">
                    <i class="fas fa-times me-1"></i>Reject Application
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Aadhaar Verification Modal -->
<div class="modal fade" id="aadhaarVerifyModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-id-card me-2"></i>Aadhaar Verification
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" id="aadhaarVerifyBody">
                <div class="text-center py-4">
                    <div class="spinner-border text-warning"></div>
                    <p class="mt-2 text-muted small">Loading Aadhaar details...</p>
                </div>
            </div>
            <div class="modal-footer" id="aadhaarVerifyFooter" style="display:none;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Close
                </button>
                <button type="button" class="btn btn-danger" id="aadhaarFlagBtn">
                    <i class="fas fa-exclamation-triangle me-1"></i>Number Mismatch — Flag
                </button>
                <button type="button" class="btn btn-success" id="aadhaarConfirmBtn">
                    <i class="fas fa-shield-alt me-1"></i>Number Matches — Verify
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Aadhaar Flag Reason Modal -->
<div class="modal fade" id="aadhaarFlagReasonModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-exclamation-triangle me-2"></i>Flag Aadhaar Mismatch
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-warning py-2 mb-3">
                    <i class="fas fa-info-circle me-1"></i>
                    The designer will see this reason on their dashboard and must
                    re-upload their Aadhaar with the correct details.
                </div>
                <label class="form-label">
                    Reason for flagging <span class="text-danger">*</span>
                </label>
                <select class="form-select mb-2" id="flagReasonSelect"
                        onchange="syncFlagReason(this)">
                    <option value="">— Choose a reason —</option>
                    <option value="The Aadhaar number entered does not match the number visible on the uploaded image.">Number doesn't match image</option>
                    <option value="The uploaded image is blurry or unreadable. Please upload a clearer photo.">Image is blurry / unreadable</option>
                    <option value="The name on the Aadhaar card does not match your registered name.">Name mismatch</option>
                    <option value="The date of birth on the Aadhaar card does not match your registered DOB.">DOB mismatch</option>
                    <option value="The uploaded image appears to be edited or tampered with.">Image appears edited / fake</option>
                    <option value="custom">Custom reason…</option>
                </select>
                <textarea class="form-control flag-reason-text" id="flagReasonText" rows="3"
                          placeholder="Type your reason here..."></textarea>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger fw-bold" id="confirmFlagBtn">
                    <i class="fas fa-flag me-1"></i>Flag &amp; Notify Designer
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
let currentFilter            = 'all';
let designersData            = [];
let currentAadhaarDesignerId = null;
let pendingFlagDesignerId    = null;

$(document).ready(function () {
    loadStatistics();
    loadDesigners();

    $('#statusTabs .nav-link').click(function (e) {
        e.preventDefault();
        $('#statusTabs .nav-link').removeClass('active');
        $(this).addClass('active');
        currentFilter = $(this).data('filter');
        renderTable();
    });

    $('#refreshBtn').click(function () {
        $(this).find('i').addClass('fa-spin');
        loadStatistics();
        loadDesigners();
        setTimeout(() => $(this).find('i').removeClass('fa-spin'), 1000);
    });

    $('#exportBtn').click(() => window.location.href = BASE_URL + '/admin/designers/export');

    $('#confirmRejectBtn').click(function () {
        const id     = $('#rejectDesignerId').val();
        const reason = $('#rejectionReason').val().trim();
        if (!reason) { alert('Please provide a rejection reason.'); return; }

        $(this).prop('disabled', true)
               .html('<i class="fas fa-spinner fa-spin me-1"></i>Rejecting...');

        $.ajax({
            url: BASE_URL + '/admin/designers/' + id + '/reject',
            method: 'POST',
            data: { reason },
            dataType: 'json',
            success: function (r) {
                if (r.success) {
                    $('#rejectModal').modal('hide');
                    showToast('Designer rejected successfully', 'success');
                    loadStatistics();
                    loadDesigners();
                } else {
                    alert(r.message || 'Failed to reject');
                }
            },
            error: () => alert('Network error. Please try again.'),
            complete: () => $('#confirmRejectBtn')
                .prop('disabled', false)
                .html('<i class="fas fa-times me-1"></i>Reject Application')
        });
    });

    $('#aadhaarConfirmBtn').click(function () {
        if (!currentAadhaarDesignerId) return;

        $(this).prop('disabled', true)
               .html('<i class="fas fa-spinner fa-spin me-1"></i>Verifying...');

        $.ajax({
            url: BASE_URL + '/admin/designers/' + currentAadhaarDesignerId + '/verify-aadhaar',
            method: 'POST',
            dataType: 'json',
            success: function (r) {
                if (r.success) {
                    $('#aadhaarVerifyModal').modal('hide');
                    showToast('Aadhaar verified successfully!', 'success');
                    loadDesigners();
                    loadStatistics();
                } else {
                    alert(r.message || 'Failed to verify');
                    resetAadhaarVerifyBtn();
                }
            },
            error: () => {
                alert('Network error. Please try again.');
                resetAadhaarVerifyBtn();
            }
        });
    });

    $('#aadhaarFlagBtn').click(function () {
        if (!currentAadhaarDesignerId) return;
        pendingFlagDesignerId = currentAadhaarDesignerId;
        $('#flagReasonSelect').val('');
        $('#flagReasonText').hide().val('');
        $('#aadhaarVerifyModal').modal('hide');
        setTimeout(() => $('#aadhaarFlagReasonModal').modal('show'), 400);
    });

    $('#confirmFlagBtn').click(function () {
        if (!pendingFlagDesignerId) {
            alert('Session error. Please close this modal and try again.');
            return;
        }

        const sel    = $('#flagReasonSelect').val();
        const custom = $('#flagReasonText').val().trim();
        const reason = sel === 'custom' ? custom : sel;

        if (!reason) {
            alert('Please select or enter a reason before flagging.');
            return;
        }

        $(this).prop('disabled', true)
               .html('<i class="fas fa-spinner fa-spin me-1"></i>Flagging...');

        $.ajax({
            url: BASE_URL + '/admin/designers/' + pendingFlagDesignerId + '/flag-aadhaar',
            method: 'POST',
            data: { reason: reason },
            dataType: 'json',
            success: function (r) {
                if (r.success) {
                    $('#aadhaarFlagReasonModal').modal('hide');
                    pendingFlagDesignerId = null;
                    showToast('Aadhaar flagged. Designer will see the reason on their dashboard.', 'warning');
                    loadDesigners();
                    loadStatistics();
                } else {
                    alert(r.message || 'Failed to flag');
                }
            },
            error: () => alert('Network error. Please try again.'),
            complete: () => $('#confirmFlagBtn')
                .prop('disabled', false)
                .html('<i class="fas fa-flag me-1"></i>Flag &amp; Notify Designer')
        });
    });

    $('#aadhaarVerifyModal').on('hidden.bs.modal', function () {
        currentAadhaarDesignerId = null;
        $('#aadhaarVerifyBody').html(
            '<div class="text-center py-4"><div class="spinner-border text-warning"></div></div>'
        );
        $('#aadhaarVerifyFooter').hide();
        resetAadhaarVerifyBtn();
        resetAadhaarFlagBtn();
    });

    $('#aadhaarFlagReasonModal').on('hidden.bs.modal', function () {
        pendingFlagDesignerId    = null;
        currentAadhaarDesignerId = null;
    });

    $('#rejectModal').on('hidden.bs.modal', function () {
        $('#rejectionReason').val('');
        $('#rejectDesignerId').val('');
    });
});

function syncFlagReason(sel) {
    const txt = document.getElementById('flagReasonText');
    if (sel.value === 'custom') {
        txt.style.display = 'block';
        txt.focus();
    } else {
        txt.style.display = 'none';
        txt.value = '';
    }
}

function resetAadhaarVerifyBtn() {
    $('#aadhaarConfirmBtn').prop('disabled', false)
        .html('<i class="fas fa-shield-alt me-1"></i>Number Matches — Verify');
}

function resetAadhaarFlagBtn() {
    $('#aadhaarFlagBtn').prop('disabled', false)
        .html('<i class="fas fa-exclamation-triangle me-1"></i>Number Mismatch — Flag');
}

function loadStatistics() {
    $.ajax({
        url: BASE_URL + '/admin/designers/statistics',
        method: 'GET',
        dataType: 'json',
        success: function (r) {
            if (r.success) {
                $('#pendingCount').text(r.data.pending);
                $('#approvedCount').text(r.data.approved);
                $('#rejectedCount').text(r.data.rejected);
                $('#totalCount').text(r.data.total);
                $('#pendingBadge').text(r.data.pending);
            }
        }
    });
}

function loadDesigners() {
    $('#tableError').addClass('d-none');
    $('#designersTableBody').html(`
        <tr>
            <td colspan="9" class="text-center py-5">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="mt-2 text-muted">Loading designers...</p>
            </td>
        </tr>`);

    $.ajax({
        url: BASE_URL + '/admin/designers/list',
        method: 'GET',
        dataType: 'json',
        success: function (r) {
            if (r.success) {
                designersData = r.data;
                renderTable();
            } else {
                showTableError(r.message || 'Failed to load designers.');
            }
        },
        error: function (xhr) {
            let msg = 'Error loading designers.';
            try {
                const resp = JSON.parse(xhr.responseText);
                msg = resp.message || msg;
            } catch(e) {
                if (xhr.responseText) msg += ' Server: ' + xhr.responseText.substring(0, 200);
            }
            showTableError(msg);
        }
    });
}

function showTableError(msg) {
    $('#tableErrorMsg').text(msg);
    $('#tableError').removeClass('d-none');
    $('#designersTableBody').html('');
}

function renderTable() {
    if ($.fn.DataTable.isDataTable('#designersTable')) {
        $('#designersTable').DataTable().destroy();
    }

    const filtered = currentFilter === 'all'
        ? designersData
        : designersData.filter(d => d.status === currentFilter);

    if (!filtered.length) {
        $('#designersTableBody').html(`
            <tr>
                <td colspan="9" class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3 d-block" style="opacity:0.3;"></i>
                    <p class="text-muted">No ${currentFilter === 'all' ? '' : currentFilter} designers found</p>
                </td>
            </tr>`);
        return;
    }

    let html = '';
    filtered.forEach(d => {
        const photo = d.photo_file
            ? `${BASE_URL}/public/${d.photo_file}`
            : `${BASE_URL}/public/images/default-avatar.png`;

        const qual = d.alumni_of || 'N/A';

        let aadhaarBadge = '<span class="badge bg-secondary">Not Uploaded</span>';
        if (d.aadhaar_number && d.aadhaar_front_file && d.aadhaar_back_file) {
            if (parseInt(d.aadhaar_verified) === 1) {
                aadhaarBadge = '<span class="badge bg-success"><i class="fas fa-check me-1"></i>Verified</span>';
            } else if (d.aadhaar_flag_reason) {
                aadhaarBadge = '<span class="badge bg-danger"><i class="fas fa-flag me-1"></i>Flagged</span>';
            } else {
                aadhaarBadge = '<span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Pending</span>';
            }
        } else if (d.aadhaar_number && d.aadhaar_flagged_at) {
            aadhaarBadge = '<span class="badge bg-danger"><i class="fas fa-exclamation-triangle me-1"></i>Awaiting Re-upload</span>';
        } else if (d.aadhaar_number) {
            aadhaarBadge = '<span class="badge bg-danger">No Images</span>';
        }

        const showAadhaarBtn = d.aadhaar_front_file && d.aadhaar_back_file && !parseInt(d.aadhaar_verified);

        html += `
        <tr>
            <td>
                <img src="${photo}" class="designer-avatar"
                     onerror="this.src='${BASE_URL}/public/images/default-avtar.webp'">
            </td>
            <td>
                <strong>${d.first_name} ${d.middle_name || ''} ${d.last_name}</strong><br>
                <small class="text-muted">
                    <i class="fas fa-birthday-cake me-1"></i>${d.date_of_birth}
                </small>
            </td>
            <td>
                <div><i class="fas fa-envelope me-1 text-muted"></i>${d.email}</div>
                <div><i class="fas fa-phone me-1 text-muted"></i>${d.personal_contact}</div>
                ${d.alternate_contact ? `<div><i class="fas fa-phone-alt me-1 text-muted"></i>${d.alternate_contact}</div>` : ''}
            </td>
            <td>
                <strong>${qual}</strong>
            </td>
            <td>
                ${aadhaarBadge}
                ${d.aadhaar_number ? `<br><small class="text-muted font-monospace">••••-••••-${d.aadhaar_number.slice(-4)}</small>` : ''}
                ${d.aadhaar_flag_reason ? `<br><span class="flag-note"><i class="fas fa-info-circle me-1"></i>${d.aadhaar_flag_reason.substring(0, 45)}…</span>` : ''}
            </td>
            <td>
                <div class="d-flex flex-column gap-1">
                    ${d.signature_file ? `<button class="btn btn-outline-primary btn-sm" onclick="viewDoc('${BASE_URL}/public/${d.signature_file}')"><i class="fas fa-signature me-1"></i>Signature</button>` : ''}
                    ${d.resume_file    ? `<button class="btn btn-outline-danger btn-sm"  onclick="viewDoc('${BASE_URL}/public/${d.resume_file}')"><i class="fas fa-file-pdf me-1"></i>Resume</button>` : ''}
                    ${d.photo_file     ? `<button class="btn btn-outline-success btn-sm" onclick="viewDoc('${BASE_URL}/public/${d.photo_file}')"><i class="fas fa-image me-1"></i>Photo</button>` : ''}
                    ${d.aadhaar_front_file ? `<button class="btn btn-outline-info btn-sm"      onclick="viewDoc('${BASE_URL}/public/${d.aadhaar_front_file}')"><i class="fas fa-id-card me-1"></i>Aadhaar F</button>` : ''}
                    ${d.aadhaar_back_file  ? `<button class="btn btn-outline-secondary btn-sm" onclick="viewDoc('${BASE_URL}/public/${d.aadhaar_back_file}')"><i class="fas fa-id-card me-1"></i>Aadhaar B</button>` : ''}
                </div>
            </td>
            <td>
                <small>${new Date(d.created_at).toLocaleDateString('en-IN', {day:'2-digit', month:'short', year:'numeric'})}</small>
            </td>
            <td>
                ${statusBadge(d.status)}
            </td>
            <td>
                <div class="d-flex flex-column gap-1">
                    <button class="btn btn-outline-primary btn-sm" onclick="viewDesigner(${d.id})">
                        <i class="fas fa-eye me-1"></i>View
                    </button>
                    <a href="${BASE_URL}/admin/designers/${d.id}/edit" class="btn btn-outline-warning btn-sm">
                        <i class="fas fa-edit me-1"></i>Edit
                    </a>
                    ${d.status === 'pending' ? `
                    <button class="btn btn-outline-success btn-sm" onclick="approveDesigner(${d.id})">
                        <i class="fas fa-check me-1"></i>Approve
                    </button>
                    <button class="btn btn-outline-danger btn-sm" onclick="showRejectModal(${d.id})">
                        <i class="fas fa-times me-1"></i>Reject
                    </button>` : ''}
                    ${showAadhaarBtn ? `
                    <button class="btn btn-info btn-sm text-white" onclick="openAadhaarVerify(${d.id})">
                        <i class="fas fa-id-card me-1"></i>Verify Aadhaar
                    </button>` : ''}
                </div>
            </td>
        </tr>`;
    });

    $('#designersTableBody').html(html);
    $('#designersTable').DataTable({
        order: [[6, 'desc']],
        pageLength: 25,
        language: { search: 'Search designers:' },
        columnDefs: [
            { orderable: false, targets: [0, 5, 8] }
        ]
    });
}

function statusBadge(status) {
    const map = {
        pending:  '<span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Pending</span>',
        approved: '<span class="badge bg-success"><i class="fas fa-check me-1"></i>Approved</span>',
        rejected: '<span class="badge bg-danger"><i class="fas fa-times me-1"></i>Rejected</span>',
    };
    return map[status] || `<span class="badge bg-secondary">${status}</span>`;
}

function viewDoc(url) { window.open(url, '_blank'); }

function viewDesigner(id) {
    $('#viewDesignerModal').modal('show');
    $('#designerDetailsContent').html('<div class="text-center py-5"><div class="spinner-border"></div></div>');
    $.ajax({
        url: BASE_URL + '/admin/designers/show/' + id,
        method: 'GET',
        dataType: 'json',
        success: function (r) {
            if (r.success) renderDesignerModal(r.data);
            else $('#designerDetailsContent').html('<div class="alert alert-danger">' + (r.message || 'Error') + '</div>');
        },
        error: () => $('#designerDetailsContent').html('<div class="alert alert-danger">Error loading details</div>')
    });
}

function renderDesignerModal(d) {
    const photo      = d.photo_file ? `${BASE_URL}/public/${d.photo_file}` : `${BASE_URL}/public/images/default-avatar.png`;
    const qual       = d.alumni_of || 'N/A';
    const altCont    = d.alternate_contact || 'N/A';
    const isVerified = parseInt(d.aadhaar_verified) === 1;
    const isFlagged  = !!d.aadhaar_flag_reason && !isVerified;

    const html = `
    <div class="row g-0">
        <div class="col-md-3 text-center p-3 border-end bg-light">
            <img src="${photo}" class="img-fluid rounded mb-3"
                 style="max-height:150px;object-fit:cover;width:100%;border-radius:4px !important;"
                 onerror="this.src='${BASE_URL}/public/images/default-avatar.png'">
            <h6 class="mb-1" style="font-family:'Barlow Condensed',sans-serif;font-weight:700;text-transform:uppercase;">
                ${d.first_name} ${d.middle_name || ''} ${d.last_name}
            </h6>
            <div class="mb-3">${statusBadge(d.status)}</div>
            <a href="${BASE_URL}/admin/designers/${d.id}/edit" class="btn btn-warning btn-sm w-100">
                <i class="fas fa-edit me-1"></i>Edit Designer
            </a>
        </div>
        <div class="col-md-9 p-3">
            <ul class="nav nav-tabs mb-3" id="designerModalTabs">
                <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#mdPersonal">Personal</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#mdContact">Contact</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#mdAadhaar">
                    Aadhaar
                    ${isVerified ? '<i class="fas fa-check-circle text-success ms-1"></i>' : isFlagged ? '<i class="fas fa-flag text-danger ms-1"></i>' : '<i class="fas fa-exclamation-circle text-warning ms-1"></i>'}
                </a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#mdQuals">Qualifications</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#mdProfessional">Professional</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#mdDocs">Documents</a></li>
            </ul>
            <div class="tab-content">

                <div class="tab-pane fade show active" id="mdPersonal">
                    <table class="table table-sm table-borderless">
                        <tr><th width="200">Full Name</th><td>${d.first_name} ${d.middle_name || ''} ${d.last_name}</td></tr>
                        <tr><th>Date of Birth</th><td>${d.date_of_birth}</td></tr>
                    </table>
                </div>

                <div class="tab-pane fade" id="mdContact">
                    <table class="table table-sm table-borderless">
                        <tr><th width="200">Email</th><td>${d.email}</td></tr>
                        <tr><th>Personal Contact</th><td>${d.personal_contact}</td></tr>
                        <tr><th>Alternate Contact</th><td>${altCont}</td></tr>
                        <tr><th>Complete Address</th><td>${d.complete_address}</td></tr>
                        <tr><th>Area / Location</th><td>${d.area_location}</td></tr>
                        <tr><th>City, District</th><td>${d.city}, ${d.district}</td></tr>
                        <tr><th>State</th><td>${d.state}</td></tr>
                        <tr><th>Country</th><td>${d.country}</td></tr>
                        <tr><th>ZIP Code</th><td>${d.zip_code}</td></tr>
                    </table>
                </div>

                <div class="tab-pane fade" id="mdAadhaar">
                    ${isFlagged ? `<div class="alert alert-danger d-flex gap-2 mb-3"><i class="fas fa-flag mt-1 flex-shrink-0"></i><div><strong>Flagged by Admin</strong><br><span style="font-size:.84rem;">${d.aadhaar_flag_reason}</span><br><small class="text-muted">Flagged on: ${new Date(d.aadhaar_flagged_at).toLocaleString('en-IN')}</small></div></div>` : ''}
                    <div class="d-flex align-items-center gap-3 mb-3 p-3 rounded aadhaar-info-strip">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing:.5px;">Aadhaar Number</div>
                            <div class="aadhaar-number-display">
                                ${d.aadhaar_number ? d.aadhaar_number.replace(/(\d{4})(\d{4})(\d{4})/, '$1 $2 $3') : '—'}
                            </div>
                        </div>
                        <div class="ms-auto">
                            ${isVerified ? '<span class="badge bg-success p-2"><i class="fas fa-shield-alt me-1"></i>Verified</span>' : isFlagged ? '<span class="badge bg-danger p-2"><i class="fas fa-flag me-1"></i>Flagged</span>' : '<span class="badge bg-warning p-2"><i class="fas fa-clock me-1"></i>Pending</span>'}
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="fw-semibold small mb-2"><i class="fas fa-id-card me-1 text-primary"></i>Front Side</div>
                            ${d.aadhaar_front_file ? `<div class="aadhaar-img-frame"><img src="${BASE_URL}/public/${d.aadhaar_front_file}" onclick="window.open('${BASE_URL}/public/${d.aadhaar_front_file}','_blank')"></div><a href="${BASE_URL}/public/${d.aadhaar_front_file}" target="_blank" class="btn btn-sm btn-outline-primary mt-2"><i class="fas fa-expand me-1"></i>Full Size</a>` : '<p class="text-muted fst-italic small">Not uploaded</p>'}
                        </div>
                        <div class="col-md-6">
                            <div class="fw-semibold small mb-2"><i class="fas fa-id-card me-1 text-secondary"></i>Back Side</div>
                            ${d.aadhaar_back_file ? `<div class="aadhaar-img-frame"><img src="${BASE_URL}/public/${d.aadhaar_back_file}" onclick="window.open('${BASE_URL}/public/${d.aadhaar_back_file}','_blank')"></div><a href="${BASE_URL}/public/${d.aadhaar_back_file}" target="_blank" class="btn btn-sm btn-outline-secondary mt-2"><i class="fas fa-expand me-1"></i>Full Size</a>` : '<p class="text-muted fst-italic small">Not uploaded</p>'}
                        </div>
                    </div>
                    ${!isVerified && d.aadhaar_front_file ? `<div class="d-flex gap-2 mt-2"><button class="btn btn-success btn-sm" onclick="openAadhaarVerifyFromModal(${d.id})"><i class="fas fa-shield-alt me-1"></i>Open Verify Panel</button></div>` : ''}
                    ${isVerified ? `<div class="alert alert-success py-2 mb-0"><i class="fas fa-check-circle me-1"></i>Aadhaar verified by admin.</div>` : ''}
                    ${!d.aadhaar_front_file && d.aadhaar_flagged_at ? `<div class="alert alert-warning py-2 mb-0"><i class="fas fa-clock me-1"></i>Awaiting designer re-submission since ${new Date(d.aadhaar_flagged_at).toLocaleDateString('en-IN')}.</div>` : ''}
                </div>

                <div class="tab-pane fade" id="mdQuals">
                    <table class="table table-sm table-borderless">
                        <tr><th width="200">Alumni Of</th><td>${qual}</td></tr>
                        <tr><th>Industrial Experience</th><td>${d.industrial_experience || 'N/A'}</td></tr>
                        <tr><th>Fashion Show Participation</th><td>${d.fashion_show_participation || 'N/A'}</td></tr>
                    </table>
                </div>

                <div class="tab-pane fade" id="mdProfessional">
                    <table class="table table-sm table-borderless">
                        <tr><th width="200">Work Portfolio</th><td>${d.work_portfolio ? `<a href="${d.work_portfolio}" target="_blank">View <i class="fas fa-external-link-alt ms-1"></i></a>` : 'N/A'}</td></tr>
                    </table>
                </div>

                <div class="tab-pane fade" id="mdDocs">
                    <div class="row g-3">
                        ${d.signature_file ? `<div class="col-md-4"><div class="card h-100 text-center"><div class="card-body"><i class="fas fa-signature fa-2x text-primary mb-2"></i><h6>Signature</h6><img src="${BASE_URL}/public/${d.signature_file}" class="img-fluid rounded mb-2" style="max-height:80px;"><a href="${BASE_URL}/public/${d.signature_file}" target="_blank" class="btn btn-sm btn-primary d-block"><i class="fas fa-download me-1"></i>Download</a></div></div></div>` : ''}
                        ${d.resume_file    ? `<div class="col-md-4"><div class="card h-100 text-center"><div class="card-body"><i class="fas fa-file-pdf fa-2x text-danger mb-2"></i><h6>Resume</h6><a href="${BASE_URL}/public/${d.resume_file}" target="_blank" class="btn btn-sm btn-danger d-block mb-1"><i class="fas fa-eye me-1"></i>View PDF</a><a href="${BASE_URL}/public/${d.resume_file}" download class="btn btn-sm btn-outline-danger d-block"><i class="fas fa-download me-1"></i>Download</a></div></div></div>` : ''}
                        ${d.photo_file     ? `<div class="col-md-4"><div class="card h-100 text-center"><div class="card-body"><i class="fas fa-image fa-2x text-success mb-2"></i><h6>Professional Photo</h6><img src="${BASE_URL}/public/${d.photo_file}" class="img-fluid rounded mb-2" style="max-height:80px;"><a href="${BASE_URL}/public/${d.photo_file}" target="_blank" class="btn btn-sm btn-success d-block"><i class="fas fa-download me-1"></i>Download</a></div></div></div>` : ''}
                        ${!d.signature_file && !d.resume_file && !d.photo_file ? '<div class="col-12"><p class="text-muted text-center py-3">No documents uploaded yet.</p></div>' : ''}
                    </div>
                </div>

            </div>

            ${d.status === 'pending' ? `
            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <button class="btn btn-success" onclick="approveFromModal(${d.id})">
                    <i class="fas fa-check me-1"></i>Approve Application
                </button>
                <button class="btn btn-danger" onclick="showRejectModal(${d.id})">
                    <i class="fas fa-times me-1"></i>Reject Application
                </button>
            </div>` : ''}

            ${d.status === 'rejected' && d.rejection_reason ? `
            <div class="alert alert-danger mt-3 mb-0">
                <strong>Rejection Reason:</strong> ${d.rejection_reason}
            </div>` : ''}

        </div>
    </div>`;

    $('#designerDetailsContent').html(html);
}

function openAadhaarVerify(id) {
    currentAadhaarDesignerId = id;
    $('#aadhaarVerifyBody').html('<div class="text-center py-4"><div class="spinner-border text-warning"></div><p class="mt-2 text-muted small">Loading...</p></div>');
    $('#aadhaarVerifyFooter').hide();
    $('#aadhaarVerifyModal').modal('show');
    loadAadhaarVerifyData(id);
}

function openAadhaarVerifyFromModal(id) {
    $('#viewDesignerModal').modal('hide');
    setTimeout(() => openAadhaarVerify(id), 400);
}

function loadAadhaarVerifyData(id) {
    $.ajax({
        url: BASE_URL + '/admin/designers/show/' + id,
        method: 'GET',
        dataType: 'json',
        success: function (r) {
            if (r.success) renderAadhaarVerifyModal(r.data);
            else $('#aadhaarVerifyBody').html('<div class="alert alert-danger">' + (r.message || 'Failed to load') + '</div>');
        },
        error: () => $('#aadhaarVerifyBody').html('<div class="alert alert-danger">Network error loading Aadhaar details</div>')
    });
}

function renderAadhaarVerifyModal(d) {
    const isVerified = parseInt(d.aadhaar_verified) === 1;
    const rawNum     = d.aadhaar_number || '';
    const displayNum = rawNum ? rawNum.replace(/(\d{4})(\d{4})(\d{4})/, '$1 $2 $3') : '—';
    const frontUrl   = d.aadhaar_front_file ? BASE_URL + '/public/' + d.aadhaar_front_file : null;
    const backUrl    = d.aadhaar_back_file  ? BASE_URL + '/public/' + d.aadhaar_back_file  : null;

    let html = `
    <div class="d-flex align-items-start gap-3 mb-3 p-3 rounded aadhaar-info-strip">
        <div class="flex-grow-1">
            <div class="text-muted small fw-semibold text-uppercase mb-1">Designer</div>
            <div class="fw-bold">${d.first_name} ${d.middle_name || ''} ${d.last_name}</div>
            <div class="text-muted small mt-1">DOB: <strong>${d.date_of_birth}</strong></div>
        </div>
        <div class="text-end">
            <div class="text-muted small fw-semibold text-uppercase mb-1">Number Entered</div>
            <div class="aadhaar-number-display">${displayNum}</div>
            <div class="mt-1">${isVerified ? '<span class="badge bg-success">Verified</span>' : '<span class="badge bg-warning">Awaiting Verification</span>'}</div>
        </div>
    </div>
    <div class="alert alert-primary py-2 mb-3" style="font-size:.82rem;">
        <i class="fas fa-info-circle me-2"></i>
        <strong>Instructions:</strong> Check that <strong style="font-family:monospace;">${displayNum}</strong> 
        appears on the front image. Verify name and DOB also match. 
        Then click <strong>Verify</strong> or <strong>Flag as Mismatch</strong>.
    </div>
    <div class="row g-3 mb-3">
        <div class="col-12 col-md-6">
            <div class="fw-semibold small mb-2">
                <i class="fas fa-id-card text-primary me-1"></i>Front Side 
                <span class="text-danger fw-normal small">(number is here)</span>
            </div>
            ${frontUrl
                ? `<div class="aadhaar-img-frame aadhaar-img-frame-gold"><img src="${frontUrl}" onclick="window.open('${frontUrl}','_blank')"></div>
                   <div class="mt-2 d-flex gap-2">
                       <a href="${frontUrl}" target="_blank" class="btn btn-sm btn-outline-primary flex-grow-1"><i class="fas fa-search-plus me-1"></i>Full Size</a>
                       <a href="${frontUrl}" download class="btn btn-sm btn-outline-secondary"><i class="fas fa-download"></i></a>
                   </div>`
                : '<div class="alert alert-danger mb-0">Front image not uploaded</div>'
            }
        </div>
        <div class="col-12 col-md-6">
            <div class="fw-semibold small mb-2">
                <i class="fas fa-id-card text-secondary me-1"></i>Back Side
            </div>
            ${backUrl
                ? `<div class="aadhaar-img-frame"><img src="${backUrl}" onclick="window.open('${backUrl}','_blank')"></div>
                   <div class="mt-2 d-flex gap-2">
                       <a href="${backUrl}" target="_blank" class="btn btn-sm btn-outline-secondary flex-grow-1"><i class="fas fa-search-plus me-1"></i>Full Size</a>
                       <a href="${backUrl}" download class="btn btn-sm btn-outline-secondary"><i class="fas fa-download"></i></a>
                   </div>`
                : '<div class="alert alert-warning mb-0">Back image not uploaded</div>'
            }
        </div>
    </div>
    <div class="aadhaar-checklist">
        <p class="aadhaar-checklist-title"><i class="fas fa-clipboard-check me-1"></i>Tick all 4 to enable the Verify button:</p>
        <div class="row g-2">
            <div class="col-md-6">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="chk1">
                    <label class="form-check-label small" for="chk1">Number <strong>${displayNum}</strong> visible on front</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="chk2">
                    <label class="form-check-label small" for="chk2">Name matches <strong>${d.first_name} ${d.last_name}</strong></label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="chk3">
                    <label class="form-check-label small" for="chk3">DOB matches <strong>${d.date_of_birth}</strong></label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="chk4">
                    <label class="form-check-label small" for="chk4">Image is genuine (not blurred/edited)</label>
                </div>
            </div>
        </div>
    </div>`;

    $('#aadhaarVerifyBody').html(html);
    $('#aadhaarVerifyFooter').show();
    $('#aadhaarConfirmBtn').prop('disabled', true);

    if (isVerified) {
        $('#aadhaarConfirmBtn').prop('disabled', true).text('Already Verified');
        $('#aadhaarFlagBtn').prop('disabled', true);
    }

    $('#aadhaarVerifyBody').on('change', '.form-check-input', function () {
        const all = $('#chk1').is(':checked') && $('#chk2').is(':checked') &&
                    $('#chk3').is(':checked') && $('#chk4').is(':checked');
        if (!isVerified) $('#aadhaarConfirmBtn').prop('disabled', !all);
    });
}

function approveDesigner(id) {
    if (!confirm('Approve this designer application?')) return;
    $.ajax({
        url: BASE_URL + '/admin/designers/' + id + '/approve',
        method: 'POST',
        dataType: 'json',
        success: function (r) {
            if (r.success) {
                showToast('Designer approved successfully!', 'success');
                loadStatistics();
                loadDesigners();
            } else {
                alert(r.message || 'Failed to approve');
            }
        },
        error: () => alert('Network error. Please try again.')
    });
}

function approveFromModal(id) {
    $('#viewDesignerModal').modal('hide');
    setTimeout(() => approveDesigner(id), 300);
}

function showRejectModal(id) {
    $('#viewDesignerModal').modal('hide');
    $('#rejectDesignerId').val(id);
    $('#rejectionReason').val('');
    setTimeout(() => $('#rejectModal').modal('show'), 300);
}

function showToast(msg, type = 'success') {
    const toast = $(`
        <div class="pm-toast pm-toast-${type}">
            <span>${msg}</span>
            <button class="pm-toast-close" onclick="$(this).parent().fadeOut(300, function(){ $(this).remove(); })">×</button>
        </div>`);
    $('body').append(toast);
    setTimeout(() => toast.fadeOut(300, () => toast.remove()), 4000);
}
</script>
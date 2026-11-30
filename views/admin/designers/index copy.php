<?php 
ob_start(); 
$pageTitle = 'Designer Applications';
$breadcrumbs = [
    ['title' => 'Designers', 'url' => '']
];
?>

<div class="row mb-3">
    <div class="col-md-6">
        <h4><i class="fas fa-palette"></i> Designer Applications</h4>
    </div>
    <div class="col-md-6 text-end">
        <div class="btn-group">
            <button type="button" class="btn btn-outline-primary" id="refreshBtn">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
            <button type="button" class="btn btn-outline-success" id="exportBtn">
                <i class="fas fa-file-excel"></i> Export
            </button>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card border-warning">
            <div class="card-body text-center">
                <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                <h3 class="mb-0" id="pendingCount">0</h3>
                <small class="text-muted">Pending Review</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-success">
            <div class="card-body text-center">
                <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                <h3 class="mb-0" id="approvedCount">0</h3>
                <small class="text-muted">Approved</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-danger">
            <div class="card-body text-center">
                <i class="fas fa-times-circle fa-2x text-danger mb-2"></i>
                <h3 class="mb-0" id="rejectedCount">0</h3>
                <small class="text-muted">Rejected</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-primary">
            <div class="card-body text-center">
                <i class="fas fa-users fa-2x text-primary mb-2"></i>
                <h3 class="mb-0" id="totalCount">0</h3>
                <small class="text-muted">Total Applications</small>
            </div>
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
            <i class="fas fa-clock"></i> Pending <span class="badge bg-warning" id="pendingBadge">0</span>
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
        <div class="table-responsive">
            <table class="table table-hover" id="designersTable">
                <thead>
                    <tr>
                        <th width="80">Photo</th>
                        <th>Designer Details</th>
                        <th>Contact</th>
                        <th>Qualification</th>
                        <th>Documents</th>
                        <th width="100">Applied On</th>
                        <th width="100">Status</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>
                <tbody id="designersTableBody">
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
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
                <h5 class="modal-title"><i class="fas fa-user"></i> Designer Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="designerDetailsContent">
                <!-- Content loaded via AJAX -->
            </div>
        </div>
    </div>
</div>

<!-- Reject Designer Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-times-circle"></i> Reject Application</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="rejectForm">
                    <input type="hidden" id="rejectDesignerId">
                    <div class="mb-3">
                        <label class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="rejectionReason" rows="4" required placeholder="Please provide a detailed reason for rejection..."></textarea>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> The designer will be notified via email about this rejection.
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmRejectBtn">
                    <i class="fas fa-times"></i> Reject Application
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
let currentFilter = 'all';
let designersData = [];

$(document).ready(function() {
    loadStatistics();
    loadDesigners();
    
    // Filter tabs
    $('#statusTabs .nav-link').click(function(e) {
        e.preventDefault();
        $('#statusTabs .nav-link').removeClass('active');
        $(this).addClass('active');
        currentFilter = $(this).data('filter');
        renderDesignersTable();
    });
    
    // Refresh button
    $('#refreshBtn').click(function() {
        $(this).find('i').addClass('fa-spin');
        loadStatistics();
        loadDesigners();
        setTimeout(() => {
            $(this).find('i').removeClass('fa-spin');
        }, 1000);
    });
    
    // Export button
    $('#exportBtn').click(function() {
        window.location.href = BASE_URL + '/admin/designers/export';
    });
});

function loadStatistics() {
    $.ajax({
        url: BASE_URL + '/admin/designers/statistics',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                $('#pendingCount').text(response.data.pending);
                $('#approvedCount').text(response.data.approved);
                $('#rejectedCount').text(response.data.rejected);
                $('#totalCount').text(response.data.total);
                $('#pendingBadge').text(response.data.pending);
            }
        },
        error: function() {
            console.error('Failed to load statistics');
        }
    });
}

function loadDesigners() {
    $.ajax({
        url: BASE_URL + '/admin/designers/list',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                designersData = response.data;
                renderDesignersTable();
            }
        },
        error: function() {
            $('#designersTableBody').html(`
                <tr>
                    <td colspan="8" class="text-center py-4 text-danger">
                        <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                        <p>Error loading designers. Please refresh the page.</p>
                    </td>
                </tr>
            `);
        }
    });
}

function renderDesignersTable() {
    const filtered = currentFilter === 'all' 
        ? designersData 
        : designersData.filter(d => d.status === currentFilter);
    
    if (filtered.length === 0) {
        $('#designersTableBody').html(`
            <tr>
                <td colspan="8" class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No ${currentFilter === 'all' ? '' : currentFilter} designers found</p>
                </td>
            </tr>
        `);
        return;
    }
    
    let html = '';
    filtered.forEach(designer => {
        const photoUrl = designer.photo_file 
            ? BASE_URL + '/public/' + designer.photo_file 
            : BASE_URL + '/public/images/default-avatar.png';
        
        const statusBadge = getStatusBadge(designer.status);
        const date = new Date(designer.created_at).toLocaleDateString();
        
        html += `
            <tr>
                <td>
                    <img src="${photoUrl}" class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover;" alt="${designer.first_name}" onerror="this.src='${BASE_URL}/public/images/default-avatar.png'">
                </td>
                <td>
                    <strong>${designer.first_name} ${designer.middle_name || ''} ${designer.last_name}</strong>
                    <br>
                    <small class="text-muted">
                        <i class="fas fa-birthday-cake"></i> ${designer.date_of_birth}
                        ${designer.blood_group ? `| <i class="fas fa-tint"></i> ${designer.blood_group}` : ''}
                    </small>
                </td>
                <td>
                    <i class="fas fa-envelope"></i> ${designer.email}<br>
                    <i class="fas fa-phone"></i> ${designer.personal_contact}
                </td>
                <td>
                    <strong>${designer.designer_qualification}</strong><br>
                    <small class="text-muted">${designer.college_board_name}</small>
                </td>
                <td>
                    <div class="btn-group-vertical btn-group-sm">
                        ${designer.signature_file ? '<button class="btn btn-outline-primary btn-sm mb-1" onclick="viewDocument(\'' + BASE_URL + '/public/' + designer.signature_file + '\')"><i class="fas fa-signature"></i> Signature</button>' : ''}
                        ${designer.resume_file ? '<button class="btn btn-outline-info btn-sm mb-1" onclick="viewDocument(\'' + BASE_URL + '/public/' + designer.resume_file + '\')"><i class="fas fa-file-pdf"></i> Resume</button>' : ''}
                        ${designer.photo_file ? '<button class="btn btn-outline-success btn-sm" onclick="viewDocument(\'' + BASE_URL + '/public/' + designer.photo_file + '\')"><i class="fas fa-image"></i> Photo</button>' : ''}
                    </div>
                </td>
                <td>
                    <small>${date}</small>
                </td>
                <td>${statusBadge}</td>
                <td>
                    <div class="btn-group-vertical btn-group-sm">
                        <button class="btn btn-outline-primary mb-1" onclick="viewDesigner(${designer.id})" title="View Details">
                            <i class="fas fa-eye"></i> View
                        </button>
                        ${designer.status === 'pending' ? `
                            <button class="btn btn-outline-success mb-1" onclick="approveDesigner(${designer.id})" title="Approve">
                                <i class="fas fa-check"></i> Approve
                            </button>
                            <button class="btn btn-outline-danger" onclick="showRejectModal(${designer.id})" title="Reject">
                                <i class="fas fa-times"></i> Reject
                            </button>
                        ` : ''}
                    </div>
                </td>
            </tr>
        `;
    });
    
    $('#designersTableBody').html(html);
    
    // Initialize DataTable if not already initialized
    if (!$.fn.DataTable.isDataTable('#designersTable')) {
        $('#designersTable').DataTable({
            order: [[5, 'desc']],
            pageLength: 25,
            language: {
                search: "Search designers:",
                lengthMenu: "Show _MENU_ designers"
            }
        });
    }
}

function getStatusBadge(status) {
    const badges = {
        'pending': '<span class="badge bg-warning"><i class="fas fa-clock"></i> Pending</span>',
        'approved': '<span class="badge bg-success"><i class="fas fa-check"></i> Approved</span>',
        'rejected': '<span class="badge bg-danger"><i class="fas fa-times"></i> Rejected</span>'
    };
    return badges[status] || status;
}

function viewDesigner(id) {
    $('#viewDesignerModal').modal('show');
    $('#designerDetailsContent').html('<div class="text-center py-5"><div class="spinner-border"></div></div>');
    
    // FIXED: Changed from /admin/designers/{id} to /admin/designers/show/{id}
    $.ajax({
        url: BASE_URL + '/admin/designers/show/' + id,
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                renderDesignerDetails(response.data);
            }
        },
        error: function() {
            $('#designerDetailsContent').html('<div class="alert alert-danger">Error loading designer details</div>');
        }
    });
}

function renderDesignerDetails(designer) {
    const photoUrl = designer.photo_file 
        ? BASE_URL + '/public/' + designer.photo_file 
        : BASE_URL + '/public/images/default-avatar.png';
    
    const html = `
        <div class="row">
            <div class="col-md-3 text-center">
                <img src="${photoUrl}" class="img-fluid rounded mb-3" alt="${designer.first_name}" onerror="this.src='${BASE_URL}/public/images/default-avatar.png'">
                <h5>${designer.first_name} ${designer.middle_name || ''} ${designer.last_name}</h5>
                ${getStatusBadge(designer.status)}
            </div>
            <div class="col-md-9">
                <ul class="nav nav-tabs mb-3" id="designerTabs">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#personal">Personal Info</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#contact">Contact & Address</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#qualifications">Qualifications</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#professional">Professional</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#documents">Documents</a>
                    </li>
                </ul>
                
                <div class="tab-content">
                    <!-- Personal Info Tab -->
                    <div class="tab-pane fade show active" id="personal">
                        <table class="table table-borderless">
                            <tr><th width="200">Full Name:</th><td>${designer.first_name} ${designer.middle_name || ''} ${designer.last_name}</td></tr>
                            <tr><th>Date of Birth:</th><td>${designer.date_of_birth}</td></tr>
                            <tr><th>Blood Group:</th><td>${designer.blood_group || 'N/A'}</td></tr>
                            <tr><th>Father's/Husband's Name:</th><td>${designer.father_husband_name}</td></tr>
                            <tr><th>Mother's Name:</th><td>${designer.mother_name}</td></tr>
                            <tr><th>Spouse Name:</th><td>${designer.spouse_name || 'N/A'}</td></tr>
                            <tr><th>Guardian Occupation:</th><td>${designer.guardian_occupation || 'N/A'}</td></tr>
                        </table>
                    </div>
                    
                    <!-- Contact & Address Tab -->
                    <div class="tab-pane fade" id="contact">
                        <table class="table table-borderless">
                            <tr><th width="200">Email:</th><td>${designer.email}</td></tr>
                            <tr><th>Personal Contact:</th><td>${designer.personal_contact}</td></tr>
                            <tr><th>Guardian Contact:</th><td>${designer.guardian_contact || 'N/A'}</td></tr>
                            <tr><th>Complete Address:</th><td>${designer.complete_address}</td></tr>
                            <tr><th>Area/Location:</th><td>${designer.area_location}</td></tr>
                            <tr><th>City, District:</th><td>${designer.city}, ${designer.district}</td></tr>
                            <tr><th>State:</th><td>${designer.state}</td></tr>
                            <tr><th>Country:</th><td>${designer.country}</td></tr>
                            <tr><th>Zip Code:</th><td>${designer.zip_code}</td></tr>
                        </table>
                    </div>
                    
                    <!-- Qualifications Tab -->
                    <div class="tab-pane fade" id="qualifications">
                        <table class="table table-borderless">
                            <tr><th width="200">Designer Qualification:</th><td>${designer.designer_qualification}</td></tr>
                            <tr><th>College/Board:</th><td>${designer.college_board_name}</td></tr>
                            <tr><th>Technical Qualification:</th><td>${designer.technical_qualification || 'N/A'}</td></tr>
                            <tr><th>Institute:</th><td>${designer.institute_name || 'N/A'}</td></tr>
                            <tr><th>Industrial Experience:</th><td>${designer.industrial_experience || 'N/A'}</td></tr>
                            <tr><th>Fashion Show Participation:</th><td>${designer.fashion_show_participation || 'N/A'}</td></tr>
                        </table>
                    </div>
                    
                    <!-- Professional Tab -->
                    <div class="tab-pane fade" id="professional">
                        <table class="table table-borderless">
                            <tr><th width="200">Signature Style:</th><td>${designer.signature_style || 'N/A'}</td></tr>
                            <tr><th>Religion:</th><td>${designer.religion || 'N/A'}</td></tr>
                            <tr><th>Category:</th><td>${designer.category || 'N/A'}</td></tr>
                            <tr><th>Work Portfolio:</th><td>${designer.work_portfolio ? '<a href="' + designer.work_portfolio + '" target="_blank">View Portfolio <i class="fas fa-external-link-alt"></i></a>' : 'N/A'}</td></tr>
                        </table>
                    </div>
                    
                    <!-- Documents Tab -->
                    <div class="tab-pane fade" id="documents">
                        <div class="row">
                            ${designer.signature_file ? `
                                <div class="col-md-4 mb-3">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <i class="fas fa-signature fa-3x text-primary mb-2"></i>
                                            <h6>Signature</h6>
                                            <img src="${BASE_URL}/public/${designer.signature_file}" class="img-fluid rounded mb-2" alt="Signature" style="max-height: 150px;">
                                            <br>
                                            <a href="${BASE_URL}/public/${designer.signature_file}" target="_blank" class="btn btn-sm btn-primary">
                                                <i class="fas fa-download"></i> Download
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            ` : ''}
                            
                            ${designer.resume_file ? `
                                <div class="col-md-4 mb-3">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <i class="fas fa-file-pdf fa-3x text-danger mb-2"></i>
                                            <h6>Resume</h6>
                                            <br>
                                            <a href="${BASE_URL}/public/${designer.resume_file}" target="_blank" class="btn btn-sm btn-danger mb-1">
                                                <i class="fas fa-eye"></i> View PDF
                                            </a>
                                            <br>
                                            <a href="${BASE_URL}/public/${designer.resume_file}" download class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-download"></i> Download
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            ` : ''}
                            
                            ${designer.photo_file ? `
                                <div class="col-md-4 mb-3">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <i class="fas fa-image fa-3x text-success mb-2"></i>
                                            <h6>Professional Photo</h6>
                                            <img src="${BASE_URL}/public/${designer.photo_file}" class="img-fluid rounded mb-2" alt="Photo" style="max-height: 150px;">
                                            <br>
                                            <a href="${BASE_URL}/public/${designer.photo_file}" target="_blank" class="btn btn-sm btn-success">
                                                <i class="fas fa-download"></i> Download
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            ` : ''}
                        </div>
                    </div>
                </div>
                
                ${designer.status === 'pending' ? `
                    <div class="mt-3">
                        <button class="btn btn-success me-2" onclick="approveDesignerFromModal(${designer.id})">
                            <i class="fas fa-check"></i> Approve Application
                        </button>
                        <button class="btn btn-danger" onclick="showRejectModal(${designer.id})">
                            <i class="fas fa-times"></i> Reject Application
                        </button>
                    </div>
                ` : ''}
                
                ${designer.status === 'rejected' && designer.rejection_reason ? `
                    <div class="alert alert-danger mt-3">
                        <strong>Rejection Reason:</strong><br>
                        ${designer.rejection_reason}
                    </div>
                ` : ''}
            </div>
        </div>
    `;
    
    $('#designerDetailsContent').html(html);
}

function viewDocument(fileUrl) {
    window.open(fileUrl, '_blank');
}

function approveDesigner(id) {
    if (!confirm('Are you sure you want to approve this designer application?')) {
        return;
    }
    
    $.ajax({
        url: BASE_URL + '/admin/designers/' + id + '/approve',
        method: 'POST',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                alert('Designer approved successfully!');
                loadStatistics();
                loadDesigners();
            } else {
                alert(response.message || 'Failed to approve designer');
            }
        },
        error: function() {
            alert('Error approving designer');
        }
    });
}

function approveDesignerFromModal(id) {
    $('#viewDesignerModal').modal('hide');
    approveDesigner(id);
}

function showRejectModal(id) {
    $('#viewDesignerModal').modal('hide');
    $('#rejectDesignerId').val(id);
    $('#rejectionReason').val('');
    $('#rejectModal').modal('show');
}

$('#confirmRejectBtn').click(function() {
    const id = $('#rejectDesignerId').val();
    const reason = $('#rejectionReason').val().trim();
    
    if (!reason) {
        alert('Please provide a rejection reason');
        return;
    }
    
    $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Rejecting...');
    
    $.ajax({
        url: BASE_URL + '/admin/designers/' + id + '/reject',
        method: 'POST',
        data: { reason: reason },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                $('#rejectModal').modal('hide');
                alert('Designer rejected successfully');
                loadStatistics();
                loadDesigners();
            } else {
                alert(response.message || 'Failed to reject designer');
            }
        },
        error: function() {
            alert('Error rejecting designer');
        },
        complete: function() {
            $('#confirmRejectBtn').prop('disabled', false).html('<i class="fas fa-times"></i> Reject Application');
        }
    });
});
</script>
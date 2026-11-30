<?php ob_start(); ?>

<div class="container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3">
            <div class="card mb-3">
                <div class="card-body text-center">
                    <?php if ($designer['photo_file']): ?>
                        <img src="<?= BASE_URL ?>/public/<?= htmlspecialchars($designer['photo_file']) ?>" 
                             class="rounded-circle mb-3" 
                             style="width: 120px; height: 120px; object-fit: cover;" 
                             alt="Profile"
                             id="profilePhotoPreview">
                    <?php else: ?>
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3" 
                             style="width: 120px; height: 120px;">
                            <i class="bi bi-person fs-1 text-muted"></i>
                        </div>
                    <?php endif; ?>
                    
                    <h5><?= htmlspecialchars($designer['first_name']) ?> <?= htmlspecialchars($designer['last_name']) ?></h5>
                    <p class="text-muted small mb-2"><?= htmlspecialchars($designer['email']) ?></p>
                    <span class="badge bg-success">Approved Designer</span>
                </div>
            </div>
            
            <div class="list-group">
                <a href="<?= BASE_URL ?>/designer/dashboard" class="list-group-item list-group-item-action">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="<?= BASE_URL ?>/designer/profile" class="list-group-item list-group-item-action active">
                    <i class="bi bi-person"></i> My Profile
                </a>
                <a href="<?= BASE_URL ?>/designer/products" class="list-group-item list-group-item-action">
                    <i class="bi bi-box-seam"></i> My Products
                </a>
                <a href="<?= BASE_URL ?>/designer/orders" class="list-group-item list-group-item-action">
                    <i class="bi bi-cart-check"></i> Orders
                </a>
                <a href="<?= BASE_URL ?>/designer/logout" class="list-group-item list-group-item-action text-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9">
            <!-- Profile Information Card -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-person-circle"></i> Profile Information</h5>
                        <button type="button" class="btn btn-dark btn-sm" id="editProfileBtn">
                            <i class="bi bi-pencil"></i> Edit Profile
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label text-muted small">First Name</label>
                            <p class="mb-0 fw-medium"><?= htmlspecialchars($designer['first_name']) ?></p>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small">Middle Name</label>
                            <p class="mb-0 fw-medium"><?= htmlspecialchars($designer['middle_name'] ?: 'N/A') ?></p>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small">Last Name</label>
                            <p class="mb-0 fw-medium"><?= htmlspecialchars($designer['last_name']) ?></p>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Date of Birth</label>
                            <p class="mb-0 fw-medium"><?= date('d M, Y', strtotime($designer['date_of_birth'])) ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Blood Group</label>
                            <p class="mb-0 fw-medium"><?= htmlspecialchars($designer['blood_group'] ?: 'N/A') ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contact Information Card -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-telephone"></i> Contact Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Email Address</label>
                            <p class="mb-0 fw-medium">
                                <i class="bi bi-envelope"></i> <?= htmlspecialchars($designer['email']) ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Personal Contact</label>
                            <p class="mb-0 fw-medium">
                                <i class="bi bi-phone"></i> <?= htmlspecialchars($designer['personal_contact']) ?>
                            </p>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label text-muted small">Complete Address</label>
                            <p class="mb-0 fw-medium"><?= htmlspecialchars($designer['complete_address']) ?></p>
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label text-muted small">City</label>
                            <p class="mb-0 fw-medium"><?= htmlspecialchars($designer['city']) ?></p>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small">District</label>
                            <p class="mb-0 fw-medium"><?= htmlspecialchars($designer['district']) ?></p>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small">State</label>
                            <p class="mb-0 fw-medium"><?= htmlspecialchars($designer['state']) ?></p>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small">Zip Code</label>
                            <p class="mb-0 fw-medium"><?= htmlspecialchars($designer['zip_code']) ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Qualification Information Card -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-mortarboard"></i> Qualifications & Experience</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Designer Qualification</label>
                            <p class="mb-0 fw-medium"><?= htmlspecialchars($designer['designer_qualification']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">College/Board Name</label>
                            <p class="mb-0 fw-medium"><?= htmlspecialchars($designer['college_board_name']) ?></p>
                        </div>
                        
                        <?php if ($designer['technical_qualification']): ?>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Technical Qualification</label>
                            <p class="mb-0 fw-medium"><?= htmlspecialchars($designer['technical_qualification']) ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($designer['institute_name']): ?>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Institute Name</label>
                            <p class="mb-0 fw-medium"><?= htmlspecialchars($designer['institute_name']) ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($designer['industrial_experience']): ?>
                        <div class="col-12">
                            <label class="form-label text-muted small">Industrial Experience</label>
                            <p class="mb-0 fw-medium"><?= nl2br(htmlspecialchars($designer['industrial_experience'])) ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($designer['fashion_show_participation']): ?>
                        <div class="col-12">
                            <label class="form-label text-muted small">Fashion Show Participation</label>
                            <p class="mb-0 fw-medium"><?= nl2br(htmlspecialchars($designer['fashion_show_participation'])) ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Professional Details Card -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-briefcase"></i> Professional Details</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php if ($designer['signature_style']): ?>
                        <div class="col-md-4">
                            <label class="form-label text-muted small">Signature Style</label>
                            <p class="mb-0 fw-medium"><?= htmlspecialchars($designer['signature_style']) ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($designer['religion']): ?>
                        <div class="col-md-4">
                            <label class="form-label text-muted small">Religion</label>
                            <p class="mb-0 fw-medium"><?= htmlspecialchars($designer['religion']) ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($designer['category']): ?>
                        <div class="col-md-4">
                            <label class="form-label text-muted small">Category</label>
                            <p class="mb-0 fw-medium"><?= htmlspecialchars($designer['category']) ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($designer['work_portfolio']): ?>
                        <div class="col-12">
                            <label class="form-label text-muted small">Work Portfolio</label>
                            <p class="mb-0">
                                <a href="<?= htmlspecialchars($designer['work_portfolio']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-link-45deg"></i> View Portfolio
                                </a>
                            </p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Documents Card -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-file-earmark-text"></i> Uploaded Documents</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php if ($designer['signature_file']): ?>
                        <div class="col-md-4">
                            <div class="border rounded p-3 text-center">
                                <i class="bi bi-signature fs-2 text-primary mb-2"></i>
                                <h6>Signature</h6>
                                <a href="<?= BASE_URL ?>/public/<?= htmlspecialchars($designer['signature_file']) ?>" 
                                   target="_blank" 
                                   class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($designer['resume_file']): ?>
                        <div class="col-md-4">
                            <div class="border rounded p-3 text-center">
                                <i class="bi bi-file-pdf fs-2 text-danger mb-2"></i>
                                <h6>Resume</h6>
                                <a href="<?= BASE_URL ?>/public/<?= htmlspecialchars($designer['resume_file']) ?>" 
                                   target="_blank" 
                                   class="btn btn-sm btn-danger">
                                    <i class="bi bi-download"></i> Download
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($designer['photo_file']): ?>
                        <div class="col-md-4">
                            <div class="border rounded p-3 text-center">
                                <i class="bi bi-image fs-2 text-success mb-2"></i>
                                <h6>Professional Photo</h6>
                                <a href="<?= BASE_URL ?>/public/<?= htmlspecialchars($designer['photo_file']) ?>" 
                                   target="_blank" 
                                   class="btn btn-sm btn-success">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Change Password Card -->
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-lock"></i> Change Password</h5>
                </div>
                <div class="card-body">
                    <form id="changePasswordForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Current Password</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">New Password</label>
                                <input type="password" name="new_password" class="form-control" required minlength="8">
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Update Password
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil"></i> Edit Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editProfileForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <!-- Personal Information -->
                        <div class="col-12">
                            <h6 class="text-primary mb-3"><i class="bi bi-person"></i> Personal Information</h6>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" class="form-control" 
                                   value="<?= htmlspecialchars($designer['first_name']) ?>" required>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Middle Name</label>
                            <input type="text" name="middle_name" class="form-control" 
                                   value="<?= htmlspecialchars($designer['middle_name'] ?: '') ?>">
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" class="form-control" 
                                   value="<?= htmlspecialchars($designer['last_name']) ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                            <input type="date" name="date_of_birth" class="form-control" 
                                   value="<?= htmlspecialchars($designer['date_of_birth']) ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Blood Group</label>
                            <select name="blood_group" class="form-control">
                                <option value="">Select Blood Group</option>
                                <?php 
                                $bloodGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
                                foreach ($bloodGroups as $bg): ?>
                                    <option value="<?= $bg ?>" <?= $designer['blood_group'] == $bg ? 'selected' : '' ?>><?= $bg ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- Family Information -->
                        <div class="col-12 mt-4">
                            <h6 class="text-primary mb-3"><i class="bi bi-people"></i> Family Information</h6>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Father's/Husband's Name <span class="text-danger">*</span></label>
                            <input type="text" name="father_husband_name" class="form-control" 
                                   value="<?= htmlspecialchars($designer['father_husband_name']) ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Mother's Name <span class="text-danger">*</span></label>
                            <input type="text" name="mother_name" class="form-control" 
                                   value="<?= htmlspecialchars($designer['mother_name']) ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Spouse Name</label>
                            <input type="text" name="spouse_name" class="form-control" 
                                   value="<?= htmlspecialchars($designer['spouse_name'] ?: '') ?>">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Guardian Occupation</label>
                            <input type="text" name="guardian_occupation" class="form-control" 
                                   value="<?= htmlspecialchars($designer['guardian_occupation'] ?: '') ?>">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Guardian Contact</label>
                            <input type="tel" name="guardian_contact" class="form-control" 
                                   value="<?= htmlspecialchars($designer['guardian_contact'] ?: '') ?>">
                        </div>
                        
                        <!-- Address Information -->
                        <div class="col-12 mt-4">
                            <h6 class="text-primary mb-3"><i class="bi bi-geo-alt"></i> Address Information</h6>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Complete Address <span class="text-danger">*</span></label>
                            <textarea name="complete_address" class="form-control" rows="3" required><?= htmlspecialchars($designer['complete_address']) ?></textarea>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Area/Location <span class="text-danger">*</span></label>
                            <input type="text" name="area_location" class="form-control" 
                                   value="<?= htmlspecialchars($designer['area_location']) ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">City <span class="text-danger">*</span></label>
                            <input type="text" name="city" class="form-control" 
                                   value="<?= htmlspecialchars($designer['city']) ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">District <span class="text-danger">*</span></label>
                            <input type="text" name="district" class="form-control" 
                                   value="<?= htmlspecialchars($designer['district']) ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">State <span class="text-danger">*</span></label>
                            <input type="text" name="state" class="form-control" 
                                   value="<?= htmlspecialchars($designer['state']) ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Zip Code <span class="text-danger">*</span></label>
                            <input type="text" name="zip_code" class="form-control" 
                                   value="<?= htmlspecialchars($designer['zip_code']) ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Country <span class="text-danger">*</span></label>
                            <input type="text" name="country" class="form-control" 
                                   value="<?= htmlspecialchars($designer['country']) ?>" required>
                        </div>
                        
                        <!-- Qualifications -->
                        <div class="col-12 mt-4">
                            <h6 class="text-primary mb-3"><i class="bi bi-mortarboard"></i> Qualifications</h6>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Designer Qualification <span class="text-danger">*</span></label>
                            <input type="text" name="designer_qualification" class="form-control" 
                                   value="<?= htmlspecialchars($designer['designer_qualification']) ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">College/Board Name <span class="text-danger">*</span></label>
                            <input type="text" name="college_board_name" class="form-control" 
                                   value="<?= htmlspecialchars($designer['college_board_name']) ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Technical Qualification</label>
                            <input type="text" name="technical_qualification" class="form-control" 
                                   value="<?= htmlspecialchars($designer['technical_qualification'] ?: '') ?>">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Institute Name</label>
                            <input type="text" name="institute_name" class="form-control" 
                                   value="<?= htmlspecialchars($designer['institute_name'] ?: '') ?>">
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Industrial Experience</label>
                            <textarea name="industrial_experience" class="form-control" rows="3"><?= htmlspecialchars($designer['industrial_experience'] ?: '') ?></textarea>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Fashion Show Participation</label>
                            <textarea name="fashion_show_participation" class="form-control" rows="3"><?= htmlspecialchars($designer['fashion_show_participation'] ?: '') ?></textarea>
                        </div>
                        
                        <!-- Professional Details -->
                        <div class="col-12 mt-4">
                            <h6 class="text-primary mb-3"><i class="bi bi-briefcase"></i> Professional Details</h6>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Signature Style</label>
                            <input type="text" name="signature_style" class="form-control" 
                                   value="<?= htmlspecialchars($designer['signature_style'] ?: '') ?>">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Work Portfolio URL</label>
                            <input type="url" name="work_portfolio" class="form-control" 
                                   value="<?= htmlspecialchars($designer['work_portfolio'] ?: '') ?>">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Religion</label>
                            <input type="text" name="religion" class="form-control" 
                                   value="<?= htmlspecialchars($designer['religion'] ?: '') ?>">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <input type="text" name="category" class="form-control" 
                                   value="<?= htmlspecialchars($designer['category'] ?: '') ?>">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<script>
$(document).ready(function() {
    // Edit Profile Modal
    $('#editProfileBtn').click(function() {
        $('#editProfileModal').modal('show');
    });
    
    // Edit Profile Form Submit
    $('#editProfileForm').submit(function(e) {
        e.preventDefault();
        
        const formData = $(this).serialize();
        const submitBtn = $(this).find('button[type="submit"]');
        const originalBtnText = submitBtn.html();
        
        submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Updating...');
        
        $.ajax({
            url: BASE_URL + '/designer/profile/update',
            method: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert('Profile updated successfully!');
                    location.reload();
                } else {
                    alert(response.message || 'Failed to update profile');
                    submitBtn.prop('disabled', false).html(originalBtnText);
                }
            },
            error: function(xhr) {
                console.error('Update error:', xhr);
                alert('Error updating profile. Please try again.');
                submitBtn.prop('disabled', false).html(originalBtnText);
            }
        });
    });
    
    // Change Password Form Submit
    $('#changePasswordForm').submit(function(e) {
        e.preventDefault();
        
        const formData = $(this).serialize();
        const submitBtn = $(this).find('button[type="submit"]');
        const originalBtnText = submitBtn.html();
        
        submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Updating...');
        
        $.ajax({
            url: BASE_URL + '/designer/profile/change-password',
            method: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert('Password changed successfully!');
                    $('#changePasswordForm')[0].reset();
                } else {
                    alert(response.message || 'Failed to change password');
                }
                submitBtn.prop('disabled', false).html(originalBtnText);
            },
            error: function(xhr) {
                console.error('Password change error:', xhr);
                alert('Error changing password. Please try again.');
                submitBtn.prop('disabled', false).html(originalBtnText);
            }
        });
    });
});
</script>
<?php 
$pageCss = ['designer', 'style'];
ob_start(); 
?>

<button class="sidebar-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>

<div class="dash-wrap">
    <?php require BASE_PATH . '/views/layouts/designer-sidebar.php'; ?>

    <div class="dash-main">

        <!-- Top Bar -->
        <div class="dash-topbar">
            <h1 class="page-title"><i class="bi bi-person-circle me-2"></i>My Profile</h1>
            <button class="btn btn-sm product-add-btn"
                    onclick="openEditModal()">
                <i class="bi bi-pencil me-1"></i> Edit Profile
            </button>
        </div>

        <div class="dash-body">

            <!-- Profile Header Card -->
            <div class="section-card mb-4">
                <div class="card-body d-flex align-items-center gap-4 flex-wrap">
                    <?php if (!empty($designer['photo_file'])): ?>
                        <img src="<?= BASE_URL ?>/public/<?= htmlspecialchars($designer['photo_file']) ?>"
                             class="profile-avatar" alt="Profile Photo">
                    <?php else: ?>
                        <div class="avatar-placeholder">
                            <i class="bi bi-person"></i>
                        </div>
                    <?php endif; ?>
                    <div>
                        <h4 class="fw-bold mb-1 profile-name-heading">
                            <?= htmlspecialchars($designer['first_name']) ?>
                            <?= !empty($designer['middle_name']) ? htmlspecialchars($designer['middle_name']) . ' ' : '' ?>
                            <?= htmlspecialchars($designer['last_name']) ?>
                        </h4>
                        <div class="text-muted small mb-2">
                            <i class="bi bi-envelope me-1"></i><?= htmlspecialchars($designer['email']) ?>
                            &nbsp;&nbsp;
                            <i class="bi bi-phone me-1"></i><?= htmlspecialchars($designer['personal_contact'] ?? '—') ?>
                        </div>
                        <div class="d-flex gap-2 flex-wrap">
                            <span class="profile-badge profile-badge-approved">
                                <i class="bi bi-patch-check-fill me-1"></i>Approved Designer
                            </span>
                            <?php if (!empty($designer['signature_style'])): ?>
                            <span class="profile-badge profile-badge-style">
                                <?= htmlspecialchars($designer['signature_style']) ?>
                            </span>
                            <?php endif; ?>
                            <?php if (!empty($designer['city'])): ?>
                            <span class="profile-badge profile-badge-location">
                                <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($designer['city']) ?>, <?= htmlspecialchars($designer['state'] ?? '') ?>
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab Navigation -->
            <div class="tab-nav">
                <button class="tab-btn active" onclick="switchTab('personal', this)">
                    <i class="bi bi-person me-1"></i>Personal
                </button>
                <button class="tab-btn" onclick="switchTab('contact', this)">
                    <i class="bi bi-geo-alt me-1"></i>Address
                </button>
                <button class="tab-btn" onclick="switchTab('qualifications', this)">
                    <i class="bi bi-mortarboard me-1"></i>Qualifications
                </button>
                <button class="tab-btn" onclick="switchTab('professional', this)">
                    <i class="bi bi-briefcase me-1"></i>Professional
                </button>
                <button class="tab-btn" onclick="switchTab('documents', this)">
                    <i class="bi bi-file-earmark me-1"></i>Documents
                </button>
                <button class="tab-btn" onclick="switchTab('security', this)">
                    <i class="bi bi-lock me-1"></i>Security
                </button>
            </div>

            <!-- ── Tab: Personal ──────────────────────── -->
            <div class="tab-pane active" id="tab-personal">
                <div class="section-card">
                    <div class="card-head">
                        <h6><i class="bi bi-person me-2"></i>Personal Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <?php
                            $personalFields = [
                                ['First Name',       $designer['first_name']],
                                ['Middle Name',      $designer['middle_name'] ?? null],
                                ['Last Name',        $designer['last_name']],
                                ['Date of Birth',    !empty($designer['date_of_birth']) ? date('d M, Y', strtotime($designer['date_of_birth'])) : null],
                                ['Blood Group',      $designer['blood_group'] ?? null],
                                ['Father / Husband', $designer['father_husband_name'] ?? null],
                                ['Mother\'s Name',   $designer['mother_name'] ?? null],
                                ['Spouse Name',      $designer['spouse_name'] ?? null],
                                ['Guardian Occupation', $designer['guardian_occupation'] ?? null],
                                ['Guardian Contact', $designer['guardian_contact'] ?? null],
                                ['Religion',         $designer['religion'] ?? null],
                                ['Category',         $designer['category'] ?? null],
                            ];
                            foreach ($personalFields as [$label, $value]):
                            ?>
                            <div class="col-6 col-md-4 col-lg-3">
                                <div class="info-label"><?= $label ?></div>
                                <div class="info-value <?= empty($value) ? 'empty' : '' ?>">
                                    <?= empty($value) ? 'Not provided' : htmlspecialchars($value) ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── Tab: Address ──────────────────────── -->
            <div class="tab-pane" id="tab-contact">
                <div class="section-card">
                    <div class="card-head">
                        <h6><i class="bi bi-geo-alt me-2"></i>Address & Contact</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-12 col-md-6">
                                <div class="info-label">Complete Address</div>
                                <div class="info-value"><?= htmlspecialchars($designer['complete_address'] ?? '—') ?></div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="info-label">Area / Location</div>
                                <div class="info-value"><?= htmlspecialchars($designer['area_location'] ?? '—') ?></div>
                            </div>
                            <?php
                            $addrFields = [
                                ['City',    $designer['city'] ?? null],
                                ['District',$designer['district'] ?? null],
                                ['State',   $designer['state'] ?? null],
                                ['Zip Code',$designer['zip_code'] ?? null],
                                ['Country', $designer['country'] ?? null],
                                ['Personal Contact', $designer['personal_contact'] ?? null],
                            ];
                            foreach ($addrFields as [$label, $value]):
                            ?>
                            <div class="col-6 col-md-4 col-lg-3">
                                <div class="info-label"><?= $label ?></div>
                                <div class="info-value <?= empty($value) ? 'empty' : '' ?>">
                                    <?= empty($value) ? 'Not provided' : htmlspecialchars($value) ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── Tab: Qualifications ───────────────── -->
            <div class="tab-pane" id="tab-qualifications">
                <div class="section-card">
                    <div class="card-head">
                        <h6><i class="bi bi-mortarboard me-2"></i>Qualifications & Experience</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <?php
                            $qualFields = [
                                ['Designer Qualification', $designer['designer_qualification'] ?? null],
                                ['College / Board',        $designer['college_board_name'] ?? null],
                                ['Technical Qualification',$designer['technical_qualification'] ?? null],
                                ['Institute Name',         $designer['institute_name'] ?? null],
                            ];
                            foreach ($qualFields as [$label, $value]):
                            ?>
                            <div class="col-6 col-md-4">
                                <div class="info-label"><?= $label ?></div>
                                <div class="info-value <?= empty($value) ? 'empty' : '' ?>">
                                    <?= empty($value) ? 'Not provided' : htmlspecialchars($value) ?>
                                </div>
                            </div>
                            <?php endforeach; ?>

                            <?php if (!empty($designer['industrial_experience'])): ?>
                            <div class="col-12">
                                <div class="info-label">Industrial Experience</div>
                                <div class="info-value"><?= nl2br(htmlspecialchars($designer['industrial_experience'])) ?></div>
                            </div>
                            <?php endif; ?>

                            <?php if (!empty($designer['fashion_show_participation'])): ?>
                            <div class="col-12">
                                <div class="info-label">Fashion Show Participation</div>
                                <div class="info-value"><?= nl2br(htmlspecialchars($designer['fashion_show_participation'])) ?></div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── Tab: Professional ─────────────────── -->
            <div class="tab-pane" id="tab-professional">
                <div class="section-card">
                    <div class="card-head">
                        <h6><i class="bi bi-briefcase me-2"></i>Professional Details</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-6 col-md-4">
                                <div class="info-label">Signature Style</div>
                                <div class="info-value <?= empty($designer['signature_style']) ? 'empty' : '' ?>">
                                    <?= empty($designer['signature_style']) ? 'Not provided' : htmlspecialchars($designer['signature_style']) ?>
                                </div>
                            </div>
                            <div class="col-12 col-md-8">
                                <div class="info-label">Work Portfolio</div>
                                <?php if (!empty($designer['work_portfolio'])): ?>
                                <a href="<?= htmlspecialchars($designer['work_portfolio']) ?>" target="_blank"
                                   class="btn btn-sm btn-outline-primary mt-1 portfolio-link-btn">
                                    <i class="bi bi-box-arrow-up-right me-1"></i> View Portfolio
                                </a>
                                <?php else: ?>
                                <div class="info-value empty">Not provided</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── Tab: Documents ────────────────────── -->
            <div class="tab-pane" id="tab-documents">
                <div class="section-card">
                    <div class="card-head">
                        <h6><i class="bi bi-file-earmark-text me-2"></i>Uploaded Documents</h6>
                    </div>
                    <div class="card-body">
                        <?php
                        $docs = [
                            ['Signature',          $designer['signature_file'] ?? null, 'bi-pen',            'text-primary',   ''],
                            ['Resume / CV',        $designer['resume_file'] ?? null,    'bi-file-pdf',       'text-danger',    ''],
                            ['Professional Photo', $designer['photo_file'] ?? null,     'bi-image',          'text-success',   ''],
                        ];
                        $hasDoc = false;
                        foreach ($docs as $d) { if ($d[1]) $hasDoc = true; }
                        if (!$hasDoc):
                        ?>
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-folder-x empty-state-icon"></i>
                            <p class="mt-2 mb-0 small">No documents uploaded yet</p>
                        </div>
                        <?php else: ?>
                        <div class="row g-3">
                            <?php foreach ($docs as [$docLabel, $docPath, $docIcon, $docColor, $docAction]): ?>
                            <?php if ($docPath): ?>
                            <div class="col-6 col-md-4 col-lg-3">
                                <div class="doc-tile">
                                    <i class="bi <?= $docIcon ?> <?= $docColor ?> d-block mb-2"></i>
                                    <div class="fw-semibold small mb-2"><?= $docLabel ?></div>
                                    <a href="<?= BASE_URL ?>/public/<?= htmlspecialchars($docPath) ?>"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-secondary doc-view-btn">
                                        <i class="bi bi-eye"></i><?= $docAction ?>
                                    </a>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- ── Tab: Security ─────────────────────── -->
            <div class="tab-pane" id="tab-security">
                <div class="section-card">
                    <div class="card-head">
                        <h6><i class="bi bi-lock me-2"></i>Change Password</h6>
                    </div>
                    <div class="card-body">
                        <div class="row justify-content-center">
                            <div class="col-md-6">
                                <div id="pwdAlertBox" class="mb-3"></div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">Current Password</label>
                                    <input type="password" id="currentPwd" class="form-control" placeholder="Enter current password">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">New Password</label>
                                    <input type="password" id="newPwd" class="form-control" placeholder="Min. 8 characters" oninput="checkPwdStrength(this.value)">
                                    <div class="mt-2">
                                        <div class="pwd-strength" id="pwdStrengthBar"></div>
                                        <div class="small text-muted mt-1" id="pwdStrengthLabel"></div>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-semibold small">Confirm New Password</label>
                                    <input type="password" id="confirmPwd" class="form-control" placeholder="Repeat new password">
                                </div>
                                <button onclick="submitPasswordChange()" class="btn w-100 fw-bold pwd-update-btn">
                                    <i class="bi bi-shield-lock me-2"></i>Update Password
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /dash-body -->
    </div><!-- /dash-main -->
</div><!-- /dash-wrap -->

<!-- ── Edit Profile Modal ──────────────────────────────────────── -->
<div class="modal fade" id="editProfileModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0">
            <div class="modal-header border-0 edit-profile-modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil me-2"></i>Edit Profile</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div id="editAlertBox" class="mb-3"></div>

                <!-- Modal Tabs -->
                <ul class="nav nav-tabs mb-4" id="editTabs">
                    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#edit-personal">Personal</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#edit-family">Family</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#edit-address">Address</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#edit-qual">Qualifications</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#edit-professional">Professional</a></li>
                </ul>

                <div class="tab-content" id="editTabContent">

                    <!-- Personal -->
                    <div class="tab-pane fade show active" id="edit-personal">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">First Name <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" id="ef_first_name" class="form-control"
                                       value="<?= htmlspecialchars($designer['first_name']) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Middle Name</label>
                                <input type="text" name="middle_name" id="ef_middle_name" class="form-control"
                                       value="<?= htmlspecialchars($designer['middle_name'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Last Name <span class="text-danger">*</span></label>
                                <input type="text" name="last_name" id="ef_last_name" class="form-control"
                                       value="<?= htmlspecialchars($designer['last_name']) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Date of Birth <span class="text-danger">*</span></label>
                                <input type="date" name="date_of_birth" id="ef_dob" class="form-control"
                                       value="<?= htmlspecialchars($designer['date_of_birth'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Blood Group</label>
                                <select name="blood_group" id="ef_blood_group" class="form-select">
                                    <option value="">Select</option>
                                    <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
                                    <option value="<?= $bg ?>" <?= ($designer['blood_group'] ?? '') === $bg ? 'selected' : '' ?>><?= $bg ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Religion</label>
                                <input type="text" name="religion" id="ef_religion" class="form-control"
                                       value="<?= htmlspecialchars($designer['religion'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Category</label>
                                <input type="text" name="category" id="ef_category" class="form-control"
                                       value="<?= htmlspecialchars($designer['category'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Family -->
                    <div class="tab-pane fade" id="edit-family">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Father's / Husband's Name <span class="text-danger">*</span></label>
                                <input type="text" name="father_husband_name" id="ef_father" class="form-control"
                                       value="<?= htmlspecialchars($designer['father_husband_name'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Mother's Name <span class="text-danger">*</span></label>
                                <input type="text" name="mother_name" id="ef_mother" class="form-control"
                                       value="<?= htmlspecialchars($designer['mother_name'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Spouse Name</label>
                                <input type="text" name="spouse_name" id="ef_spouse" class="form-control"
                                       value="<?= htmlspecialchars($designer['spouse_name'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Guardian Occupation</label>
                                <input type="text" name="guardian_occupation" id="ef_guardian_occ" class="form-control"
                                       value="<?= htmlspecialchars($designer['guardian_occupation'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Guardian Contact</label>
                                <input type="tel" name="guardian_contact" id="ef_guardian_contact" class="form-control"
                                       value="<?= htmlspecialchars($designer['guardian_contact'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="tab-pane fade" id="edit-address">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold small">Complete Address <span class="text-danger">*</span></label>
                                <textarea name="complete_address" id="ef_address" class="form-control" rows="3"><?= htmlspecialchars($designer['complete_address'] ?? '') ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Area / Location <span class="text-danger">*</span></label>
                                <input type="text" name="area_location" id="ef_area" class="form-control"
                                       value="<?= htmlspecialchars($designer['area_location'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">City <span class="text-danger">*</span></label>
                                <input type="text" name="city" id="ef_city" class="form-control"
                                       value="<?= htmlspecialchars($designer['city'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">District <span class="text-danger">*</span></label>
                                <input type="text" name="district" id="ef_district" class="form-control"
                                       value="<?= htmlspecialchars($designer['district'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">State <span class="text-danger">*</span></label>
                                <input type="text" name="state" id="ef_state" class="form-control"
                                       value="<?= htmlspecialchars($designer['state'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Zip Code <span class="text-danger">*</span></label>
                                <input type="text" name="zip_code" id="ef_zip" class="form-control"
                                       value="<?= htmlspecialchars($designer['zip_code'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Country <span class="text-danger">*</span></label>
                                <input type="text" name="country" id="ef_country" class="form-control"
                                       value="<?= htmlspecialchars($designer['country'] ?? 'India') ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Qualifications -->
                    <div class="tab-pane fade" id="edit-qual">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Designer Qualification <span class="text-danger">*</span></label>
                                <input type="text" name="designer_qualification" id="ef_qual" class="form-control"
                                       value="<?= htmlspecialchars($designer['designer_qualification'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">College / Board Name <span class="text-danger">*</span></label>
                                <input type="text" name="college_board_name" id="ef_college" class="form-control"
                                       value="<?= htmlspecialchars($designer['college_board_name'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Technical Qualification</label>
                                <input type="text" name="technical_qualification" id="ef_tech_qual" class="form-control"
                                       value="<?= htmlspecialchars($designer['technical_qualification'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Institute Name</label>
                                <input type="text" name="institute_name" id="ef_institute" class="form-control"
                                       value="<?= htmlspecialchars($designer['institute_name'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small">Industrial Experience</label>
                                <textarea name="industrial_experience" id="ef_experience" class="form-control" rows="3"><?= htmlspecialchars($designer['industrial_experience'] ?? '') ?></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small">Fashion Show Participation</label>
                                <textarea name="fashion_show_participation" id="ef_fashion" class="form-control" rows="3"><?= htmlspecialchars($designer['fashion_show_participation'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Professional -->
                    <div class="tab-pane fade" id="edit-professional">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Signature Style</label>
                                <input type="text" name="signature_style" id="ef_sig_style" class="form-control"
                                       value="<?= htmlspecialchars($designer['signature_style'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Work Portfolio URL</label>
                                <input type="url" name="work_portfolio" id="ef_portfolio" class="form-control"
                                       placeholder="https://..."
                                       value="<?= htmlspecialchars($designer['work_portfolio'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                </div><!-- /tab-content -->
            </div><!-- /modal-body -->

            <div class="modal-footer border-0 px-4">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="saveProfileBtn" onclick="submitProfileUpdate()"
                        class="btn fw-bold save-profile-btn">
                    <i class="bi bi-check-circle me-1"></i>Save Changes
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
// ── Tab switching ────────────────────────────────────
function switchTab(name, btn) {
    document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    btn.classList.add('active');
}

// ── Open edit modal ──────────────────────────────────
function openEditModal() {
    new bootstrap.Modal(document.getElementById('editProfileModal')).show();
}

// ── Collect all edit form fields ─────────────────────
function collectEditData() {
    const fieldMap = {
        first_name: 'ef_first_name', middle_name: 'ef_middle_name', last_name: 'ef_last_name',
        date_of_birth: 'ef_dob', blood_group: 'ef_blood_group', religion: 'ef_religion', category: 'ef_category',
        father_husband_name: 'ef_father', mother_name: 'ef_mother', spouse_name: 'ef_spouse',
        guardian_occupation: 'ef_guardian_occ', guardian_contact: 'ef_guardian_contact',
        complete_address: 'ef_address', area_location: 'ef_area', city: 'ef_city',
        district: 'ef_district', state: 'ef_state', zip_code: 'ef_zip', country: 'ef_country',
        designer_qualification: 'ef_qual', college_board_name: 'ef_college',
        technical_qualification: 'ef_tech_qual', institute_name: 'ef_institute',
        industrial_experience: 'ef_experience', fashion_show_participation: 'ef_fashion',
        signature_style: 'ef_sig_style', work_portfolio: 'ef_portfolio',
    };
    const fd = new FormData();
    for (const [fieldName, elId] of Object.entries(fieldMap)) {
        const el = document.getElementById(elId);
        if (el) fd.append(fieldName, el.value);
    }
    return fd;
}

// ── Submit profile update ────────────────────────────
async function submitProfileUpdate() {
    const btn     = document.getElementById('saveProfileBtn');
    const alertBox = document.getElementById('editAlertBox');
    btn.disabled  = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Saving...';
    alertBox.innerHTML = '';

    try {
        const res  = await fetch('<?= BASE_URL ?>/designer/profile/update', {
            method: 'POST', body: collectEditData()
        });
        const data = await res.json();

        if (data.success) {
            alertBox.innerHTML = `<div class="alert alert-success py-2"><i class="bi bi-check-circle me-2"></i>${data.message}</div>`;
            setTimeout(() => location.reload(), 1200);
        } else {
            alertBox.innerHTML = `<div class="alert alert-danger py-2"><i class="bi bi-exclamation-circle me-2"></i>${data.message}</div>`;
        }
    } catch(e) {
        alertBox.innerHTML = '<div class="alert alert-danger py-2">Network error. Please try again.</div>';
    }

    btn.disabled  = false;
    btn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Save Changes';
}

// ── Password strength checker ────────────────────────
function checkPwdStrength(val) {
    const bar   = document.getElementById('pwdStrengthBar');
    const label = document.getElementById('pwdStrengthLabel');
    if (!val) { bar.style.width = '0'; bar.style.background = '#dee2e6'; label.textContent = ''; return; }
    let score = 0;
    if (val.length >= 8)  score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    const levels = [
        { w:'25%', bg:'#dc3545', txt:'Weak' },
        { w:'50%', bg:'#fd7e14', txt:'Fair' },
        { w:'75%', bg:'#ffc107', txt:'Good' },
        { w:'100%',bg:'#28a745', txt:'Strong' },
    ];
    const lv = levels[score - 1] || levels[0];
    bar.style.width      = lv.w;
    bar.style.background = lv.bg;
    label.textContent    = lv.txt;
    label.style.color    = lv.bg;
}

// ── Change password ──────────────────────────────────
async function submitPasswordChange() {
    const current = document.getElementById('currentPwd').value;
    const newPwd  = document.getElementById('newPwd').value;
    const confirm = document.getElementById('confirmPwd').value;
    const alertBox = document.getElementById('pwdAlertBox');

    if (!current || !newPwd || !confirm) {
        alertBox.innerHTML = '<div class="alert alert-warning py-2 small">All fields are required.</div>';
        return;
    }
    if (newPwd.length < 8) {
        alertBox.innerHTML = '<div class="alert alert-warning py-2 small">New password must be at least 8 characters.</div>';
        return;
    }
    if (newPwd !== confirm) {
        alertBox.innerHTML = '<div class="alert alert-warning py-2 small">New passwords do not match.</div>';
        return;
    }

    const fd = new FormData();
    fd.append('current_password', current);
    fd.append('new_password',     newPwd);

    try {
        const res  = await fetch('<?= BASE_URL ?>/designer/profile/change-password', { method:'POST', body:fd });
        const data = await res.json();

        if (data.success) {
            alertBox.innerHTML = `<div class="alert alert-success py-2"><i class="bi bi-check-circle me-2"></i>${data.message}</div>`;
            document.getElementById('currentPwd').value = '';
            document.getElementById('newPwd').value     = '';
            document.getElementById('confirmPwd').value = '';
            document.getElementById('pwdStrengthBar').style.width = '0';
            document.getElementById('pwdStrengthBar').style.background = '#dee2e6';
            document.getElementById('pwdStrengthLabel').textContent = '';
        } else {
            alertBox.innerHTML = `<div class="alert alert-danger py-2"><i class="bi bi-exclamation-circle me-2"></i>${data.message}</div>`;
        }
    } catch(e) {
        alertBox.innerHTML = '<div class="alert alert-danger py-2">Network error. Please try again.</div>';
    }
}

function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
}
</script>
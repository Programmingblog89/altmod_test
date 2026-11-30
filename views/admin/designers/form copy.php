<?php 
ob_start();

$isEdit      = ($mode === 'edit');
$d           = $designer ?? [];
$pageTitle   = $isEdit ? 'Edit Designer' : 'Add Designer';
$breadcrumbs = [
    ['title' => 'Designers', 'url' => BASE_URL . '/admin/designers'],
    ['title' => $pageTitle,  'url' => ''],
];

// Safe-echo helper — avoids repeating htmlspecialchars everywhere
function dv(array $data, string $key, string $default = ''): string {
    return htmlspecialchars($data[$key] ?? $default, ENT_QUOTES, 'UTF-8');
}

$formAction = $isEdit
    ? BASE_URL . '/admin/designers/' . $d['id'] . '/update'
    : BASE_URL . '/admin/designers/store';
?>

<div class="row mb-3 align-items-center">
    <div class="col">
        <h4>
            <i class="fas <?= $isEdit ? 'fa-user-edit' : 'fa-user-plus' ?>"></i>
            <?= $pageTitle ?>
        </h4>
    </div>
    <div class="col-auto">
        <a href="<?= BASE_URL ?>/admin/designers" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>
</div>

<!-- Alert area -->
<div id="formAlerts"></div>

<form id="designerForm" enctype="multipart/form-data" novalidate>

    <!-- ═══════════════════════════════════════════════════════════
         SECTION 1 — Personal Information
    ════════════════════════════════════════════════════════════ -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white fw-semibold">
            <i class="fas fa-user me-1"></i> Personal Information
        </div>
        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">First Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="first_name"
                           value="<?= dv($d,'first_name') ?>" required>
                    <div class="invalid-feedback" id="err_first_name"></div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Middle Name</label>
                    <input type="text" class="form-control" name="middle_name"
                           value="<?= dv($d,'middle_name') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Last Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="last_name"
                           value="<?= dv($d,'last_name') ?>" required>
                    <div class="invalid-feedback" id="err_last_name"></div>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" name="date_of_birth"
                           value="<?= dv($d,'date_of_birth') ?>" required>
                    <div class="invalid-feedback" id="err_date_of_birth"></div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Blood Group</label>
                    <select class="form-select" name="blood_group">
                        <option value="">Select</option>
                        <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
                            <option value="<?= $bg ?>"
                                <?= ($d['blood_group'] ?? '') === $bg ? 'selected' : '' ?>>
                                <?= $bg ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Religion</label>
                    <input type="text" class="form-control" name="religion"
                           value="<?= dv($d,'religion') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Category</label>
                    <input type="text" class="form-control" name="category"
                           value="<?= dv($d,'category') ?>"
                           placeholder="e.g. General, OBC, SC/ST">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Father's / Husband's Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="father_husband_name"
                           value="<?= dv($d,'father_husband_name') ?>" required>
                    <div class="invalid-feedback" id="err_father_husband_name"></div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Mother's Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="mother_name"
                           value="<?= dv($d,'mother_name') ?>" required>
                    <div class="invalid-feedback" id="err_mother_name"></div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Spouse Name</label>
                    <input type="text" class="form-control" name="spouse_name"
                           value="<?= dv($d,'spouse_name') ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Guardian Occupation</label>
                    <input type="text" class="form-control" name="guardian_occupation"
                           value="<?= dv($d,'guardian_occupation') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Guardian Contact</label>
                    <input type="text" class="form-control" name="guardian_contact"
                           value="<?= dv($d,'guardian_contact') ?>">
                </div>

            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════
         SECTION 2 — Account & Contact
    ════════════════════════════════════════════════════════════ -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white fw-semibold">
            <i class="fas fa-address-card me-1"></i> Account &amp; Contact
        </div>
        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Personal Contact <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="personal_contact"
                           value="<?= dv($d,'personal_contact') ?>" required>
                    <div class="invalid-feedback" id="err_personal_contact"></div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" name="email"
                           value="<?= dv($d,'email') ?>" required>
                    <div class="invalid-feedback" id="err_email"></div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" name="username"
                           value="<?= dv($d,'username') ?>"
                           placeholder="Auto-generated if left blank">
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Password
                        <?php if ($isEdit): ?>
                            <small class="text-muted fw-normal">(leave blank to keep current)</small>
                        <?php else: ?>
                            <span class="text-danger">*</span>
                        <?php endif; ?>
                    </label>
                    <div class="input-group">
                        <input type="password" class="form-control" name="password"
                               id="passwordInput"
                               <?= $isEdit ? '' : 'required' ?>
                               autocomplete="new-password">
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="invalid-feedback" id="err_password"></div>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status" id="statusSelect">
                        <?php
                        $statuses = [
                            'pending'  => 'Pending Review',
                            'approved' => 'Approved',
                            'rejected' => 'Rejected',
                        ];
                        foreach ($statuses as $val => $label): ?>
                            <option value="<?= $val ?>"
                                <?= ($d['status'] ?? 'approved') === $val ? 'selected' : '' ?>>
                                <?= $label ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <!-- placeholder to maintain grid alignment -->
                </div>

                <div class="col-12" id="rejectionReasonWrap"
                     style="display:<?= ($d['status'] ?? '') === 'rejected' ? 'block' : 'none' ?>">
                    <label class="form-label">Rejection Reason</label>
                    <textarea class="form-control" name="rejection_reason" rows="2"
                    ><?= dv($d,'rejection_reason') ?></textarea>
                </div>

            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════
         SECTION 3 — Address
    ════════════════════════════════════════════════════════════ -->
    <div class="card mb-4">
        <div class="card-header bg-secondary text-white fw-semibold">
            <i class="fas fa-map-marker-alt me-1"></i> Address
        </div>
        <div class="card-body">
            <div class="row g-3">

                <div class="col-12">
                    <label class="form-label">Complete Address <span class="text-danger">*</span></label>
                    <textarea class="form-control" name="complete_address" rows="2"
                              required><?= dv($d,'complete_address') ?></textarea>
                    <div class="invalid-feedback" id="err_complete_address"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Area / Location <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="area_location"
                           value="<?= dv($d,'area_location') ?>" required>
                    <div class="invalid-feedback" id="err_area_location"></div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Country <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="country"
                           value="<?= dv($d,'country','India') ?>" required>
                    <div class="invalid-feedback" id="err_country"></div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">State <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="state"
                           value="<?= dv($d,'state') ?>" required>
                    <div class="invalid-feedback" id="err_state"></div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">District <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="district"
                           value="<?= dv($d,'district') ?>" required>
                    <div class="invalid-feedback" id="err_district"></div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">City <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="city"
                           value="<?= dv($d,'city') ?>" required>
                    <div class="invalid-feedback" id="err_city"></div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">ZIP Code <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="zip_code"
                           value="<?= dv($d,'zip_code') ?>" required>
                    <div class="invalid-feedback" id="err_zip_code"></div>
                </div>

            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════
         SECTION 4 — Qualifications
    ════════════════════════════════════════════════════════════ -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white fw-semibold">
            <i class="fas fa-graduation-cap me-1"></i> Qualifications
        </div>
        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Designer Qualification <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="designer_qualification"
                           value="<?= dv($d,'designer_qualification') ?>" required>
                    <div class="invalid-feedback" id="err_designer_qualification"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">College / Board Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="college_board_name"
                           value="<?= dv($d,'college_board_name') ?>" required>
                    <div class="invalid-feedback" id="err_college_board_name"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Technical Qualification</label>
                    <input type="text" class="form-control" name="technical_qualification"
                           value="<?= dv($d,'technical_qualification') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Institute Name</label>
                    <input type="text" class="form-control" name="institute_name"
                           value="<?= dv($d,'institute_name') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Industrial Experience</label>
                    <textarea class="form-control" name="industrial_experience"
                              rows="3"><?= dv($d,'industrial_experience') ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Fashion Show Participation</label>
                    <textarea class="form-control" name="fashion_show_participation"
                              rows="3"><?= dv($d,'fashion_show_participation') ?></textarea>
                </div>

            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════
         SECTION 5 — Professional
    ════════════════════════════════════════════════════════════ -->
    <div class="card mb-4">
        <div class="card-header bg-warning fw-semibold">
            <i class="fas fa-palette me-1"></i> Professional Details
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Signature Style</label>
                    <input type="text" class="form-control" name="signature_style"
                           value="<?= dv($d,'signature_style') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Work Portfolio URL</label>
                    <input type="url" class="form-control" name="work_portfolio"
                           value="<?= dv($d,'work_portfolio') ?>"
                           placeholder="https://...">
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════
         SECTION 6 — Documents & Photo
    ════════════════════════════════════════════════════════════ -->
    <div class="card mb-4">
        <div class="card-header bg-dark text-white fw-semibold">
            <i class="fas fa-paperclip me-1"></i> Documents &amp; Photo
        </div>
        <div class="card-body">
            <div class="row g-4">

                <!-- Photo -->
                <div class="col-md-4">
                    <label class="form-label">Profile Photo</label>
                    <?php if (!empty($d['photo_file'])): ?>
                        <div class="mb-2">
                            <img src="<?= BASE_URL . '/public/' . htmlspecialchars($d['photo_file'], ENT_QUOTES) ?>"
                                 class="img-thumbnail" style="max-height:120px;" alt="Current photo">
                            <small class="d-block text-muted mt-1">Current — upload new to replace</small>
                        </div>
                    <?php endif; ?>
                    <input type="file" class="form-control" name="photo"
                           accept="image/jpeg,image/png">
                    <small class="text-muted">JPG / PNG, max 5 MB</small>
                </div>

                <!-- Signature -->
                <div class="col-md-4">
                    <label class="form-label">Signature Image</label>
                    <?php if (!empty($d['signature_file'])): ?>
                        <div class="mb-2">
                            <img src="<?= BASE_URL . '/public/' . htmlspecialchars($d['signature_file'], ENT_QUOTES) ?>"
                                 class="img-thumbnail" style="max-height:80px;" alt="Current signature">
                            <small class="d-block text-muted mt-1">Current — upload new to replace</small>
                        </div>
                    <?php endif; ?>
                    <input type="file" class="form-control" name="signature"
                           accept="image/jpeg,image/png,image/gif">
                    <small class="text-muted">JPG / PNG / GIF, max 5 MB</small>
                </div>

                <!-- Resume -->
                <div class="col-md-4">
                    <label class="form-label">Resume (PDF)</label>
                    <?php if (!empty($d['resume_file'])): ?>
                        <div class="mb-2">
                            <a href="<?= BASE_URL . '/public/' . htmlspecialchars($d['resume_file'], ENT_QUOTES) ?>"
                               target="_blank" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-file-pdf"></i> View Current Resume
                            </a>
                            <small class="d-block text-muted mt-1">Upload new to replace</small>
                        </div>
                    <?php endif; ?>
                    <input type="file" class="form-control" name="resume" accept="application/pdf">
                    <small class="text-muted">PDF only, max 5 MB</small>
                </div>

            </div>
        </div>
    </div>

    <!-- Submit row -->
    <div class="d-flex gap-2 mb-5">
        <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
            <i class="fas <?= $isEdit ? 'fa-save' : 'fa-plus-circle' ?>"></i>
            <?= $isEdit ? 'Save Changes' : 'Add Designer' ?>
        </button>
        <a href="<?= BASE_URL ?>/admin/designers" class="btn btn-outline-secondary btn-lg">
            <i class="fas fa-times"></i> Cancel
        </a>
    </div>

</form>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script>
const FORM_ACTION = '<?= $formAction ?>';
const IS_EDIT     = <?= $isEdit ? 'true' : 'false' ?>;

$(document).ready(function () {

    // ── Toggle password visibility ─────────────────────────────────────────────
    $('#togglePassword').on('click', function () {
        const $inp = $('#passwordInput');
        const show = $inp.attr('type') === 'password';
        $inp.attr('type', show ? 'text' : 'password');
        $(this).find('i').toggleClass('fa-eye fa-eye-slash');
    });

    // ── Show / hide rejection reason field ─────────────────────────────────────
    $('#statusSelect').on('change', function () {
        $('#rejectionReasonWrap').toggle($(this).val() === 'rejected');
    });

    // ── Form submit via AJAX ───────────────────────────────────────────────────
    $('#designerForm').on('submit', function (e) {
        e.preventDefault();
        clearErrors();

        const $btn     = $('#submitBtn');
        const formData = new FormData(this);

        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

        $.ajax({
            url: FORM_ACTION,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    showAlert('success', res.message || 'Saved successfully');
                    setTimeout(() => {
                        window.location.href = BASE_URL + '/admin/designers';
                    }, 1200);
                } else {
                    if (res.errors) {
                        showFieldErrors(res.errors);
                    } else {
                        showAlert('danger', res.message || 'An error occurred');
                    }
                }
            },
            error: function () {
                showAlert('danger', 'Server error — please try again.');
            },
            complete: function () {
                $btn.prop('disabled', false).html(
                    IS_EDIT
                        ? '<i class="fas fa-save"></i> Save Changes'
                        : '<i class="fas fa-plus-circle"></i> Add Designer'
                );
            }
        });
    });
});

function clearErrors() {
    $('.is-invalid').removeClass('is-invalid');
    $('[id^="err_"]').text('');
    $('#formAlerts').html('');
}

function showFieldErrors(errors) {
    $.each(errors, function (field, msg) {
        $('[name="' + field + '"]').addClass('is-invalid');
        $('#err_' + field).text(msg);
    });
    // Scroll to first error
    const $first = $('.is-invalid').first();
    if ($first.length) {
        $('html, body').animate({ scrollTop: $first.offset().top - 120 }, 300);
    }
}

function showAlert(type, message) {
    $('#formAlerts').html(
        `<div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
         </div>`
    );
    $('html, body').animate({ scrollTop: 0 }, 300);
}
</script>
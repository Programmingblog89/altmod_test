<?php 
$pageCss = ['designer', 'style'];
ob_start();
?>

<div class="dreg-page">
    <div class="dreg-container">

        <!-- Header -->
        <div class="dreg-header">
            <h1>Designer Registration</h1>
            <p>Join our creative community</p>
        </div>

        <!-- Progress Bar -->
        <div class="dreg-progress-tracker">
            <div class="dreg-progress-steps">
                <div class="dreg-progress-line" id="dregProgressLine" style="width:0%"></div>

                <div class="dreg-progress-step dreg-active" data-step="1">
                    <div class="dreg-step-circle">1</div>
                    <div class="dreg-step-label">Personal</div>
                </div>
                <div class="dreg-progress-step" data-step="2">
                    <div class="dreg-step-circle">2</div>
                    <div class="dreg-step-label">Contact</div>
                </div>
                <div class="dreg-progress-step" data-step="3">
                    <div class="dreg-step-circle">3</div>
                    <div class="dreg-step-label">Aadhaar</div>
                </div>
                <div class="dreg-progress-step" data-step="4">
                    <div class="dreg-step-circle">4</div>
                    <div class="dreg-step-label">Qualifications</div>
                </div>
                <div class="dreg-progress-step" data-step="5">
                    <div class="dreg-step-circle">5</div>
                    <div class="dreg-step-label">Professional</div>
                </div>
                <div class="dreg-progress-step" data-step="6">
                    <div class="dreg-step-circle">6</div>
                    <div class="dreg-step-label">Declaration</div>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="dreg-form-card">
            <form id="dregForm" enctype="multipart/form-data">

                <!-- ══════════════════════════════════════
                     STEP 1 — Personal Information
                ══════════════════════════════════════ -->
                <div class="dreg-form-step dreg-active" data-step="1">
                    <h2 class="dreg-step-title">Personal Information</h2>
                    <p class="dreg-step-subtitle">Tell us about yourself</p>

                    <div class="dreg-form-row">
                        <div class="dreg-form-group">
                            <label>First Name <span class="dreg-required">*</span></label>
                            <input type="text" name="first_name" class="dreg-input" required>
                        </div>
                        <div class="dreg-form-group">
                            <label>Middle Name</label>
                            <input type="text" name="middle_name" class="dreg-input">
                        </div>
                        <div class="dreg-form-group">
                            <label>Last Name <span class="dreg-required">*</span></label>
                            <input type="text" name="last_name" class="dreg-input" required>
                        </div>
                    </div>

                    <div class="dreg-form-row">
                        <div class="dreg-form-group">
                            <label>Date of Birth <span class="dreg-required">*</span></label>
                            <input type="date" name="date_of_birth" class="dreg-input" required>
                        </div>
                    </div>
                </div>

                <!-- ══════════════════════════════════════
                     STEP 2 — Contact & Address
                ══════════════════════════════════════ -->
                <div class="dreg-form-step" data-step="2">
                    <h2 class="dreg-step-title">Contact & Address</h2>
                    <p class="dreg-step-subtitle">How can we reach you?</p>

                    <div class="dreg-form-row">
                        <div class="dreg-form-group">
                            <label>Personal Contact Number <span class="dreg-required">*</span></label>
                            <input type="tel" name="personal_contact" class="dreg-input" required
                                   placeholder="+91 XXXXX XXXXX" maxlength="15">
                        </div>
                        <div class="dreg-form-group">
                            <label>Alternate Contact Number</label>
                            <input type="tel" name="alternate_contact" class="dreg-input"
                                   placeholder="+91 XXXXX XXXXX" maxlength="15">
                        </div>
                        <div class="dreg-form-group">
                            <label>Email ID <span class="dreg-required">*</span></label>
                            <input type="email" name="email" class="dreg-input" required>
                        </div>
                    </div>

                    <div class="dreg-form-group">
                        <label>Complete Address <span class="dreg-required">*</span></label>
                        <textarea name="complete_address" class="dreg-input" required
                                  placeholder="House No., Street, Locality..."></textarea>
                    </div>

                    <div class="dreg-form-row">
                        <div class="dreg-form-group">
                            <label>Area / Location <span class="dreg-required">*</span></label>
                            <input type="text" name="area_location" class="dreg-input" required>
                        </div>
                        <div class="dreg-form-group">
                            <label>Country <span class="dreg-required">*</span></label>
                            <select name="country" class="dreg-input" required>
                                <option value="India">India</option>
                            </select>
                        </div>
                    </div>

                    <div class="dreg-form-row">
                        <div class="dreg-form-group">
                            <label>State <span class="dreg-required">*</span></label>
                            <input type="text" name="state" class="dreg-input" required>
                        </div>
                        <div class="dreg-form-group">
                            <label>District <span class="dreg-required">*</span></label>
                            <input type="text" name="district" class="dreg-input" required>
                        </div>
                        <div class="dreg-form-group">
                            <label>City <span class="dreg-required">*</span></label>
                            <input type="text" name="city" class="dreg-input" required>
                        </div>
                        <div class="dreg-form-group">
                            <label>Zip Code <span class="dreg-required">*</span></label>
                            <input type="text" name="zip_code" class="dreg-input" required
                                   maxlength="6" placeholder="6-digit PIN">
                        </div>
                    </div>
                </div>

                <!-- ══════════════════════════════════════
                     STEP 3 — Aadhaar Verification
                ══════════════════════════════════════ -->
                <div class="dreg-form-step" data-step="3">
                    <h2 class="dreg-step-title">Aadhaar Verification</h2>
                    <p class="dreg-step-subtitle">Required for identity & address verification</p>

                    <!-- Info banner -->
                    <div class="dreg-aadhar-info-card">
                        <i class="bi bi-shield-check" style="color:#c9a96e;font-size:1.2rem;flex-shrink:0;margin-top:2px;"></i>
                        <div style="font-size:0.85rem;color:#7a5c2e;line-height:1.6;">
                            <strong>Why we collect Aadhaar?</strong><br>
                            Your Aadhaar details help us verify your identity and address, preventing fraud
                            and ensuring a safe marketplace for all designers and customers.
                            Your data is stored securely and never shared with third parties.
                        </div>
                    </div>

                    <!-- Aadhaar Number -->
                    <div class="dreg-form-group">
                        <label>Aadhaar Number <span class="dreg-required">*</span></label>
                        <input type="text" name="aadhaar_number" id="aadhaarNumber"
                               class="dreg-input" required
                               placeholder="XXXX XXXX XXXX"
                               maxlength="14"
                               oninput="formatAadhaar(this)"
                               autocomplete="off">
                        <small style="color:#aaa;font-size:.75rem;">
                            12-digit Aadhaar number as printed on your card
                        </small>
                    </div>

                    <!-- Upload Aadhaar Front -->
                    <div class="dreg-form-row" style="grid-template-columns:1fr 1fr;">
                        <div class="dreg-form-group">
                            <label>
                                Aadhaar Card — Front <span class="dreg-required">*</span>
                                <small>(Max: 500 KB)</small>
                            </label>
                            <div class="dreg-file-box" onclick="document.getElementById('aadhaarFrontFile').click()">
                                <div class="dreg-upload-icon">🪪</div>
                                <div class="dreg-upload-text">Click to upload front side</div>
                                <div class="dreg-upload-limit">JPG, PNG, PDF • Max 500 KB</div>
                                <input type="file" name="aadhaar_front"
                                       accept="image/jpeg,image/png,application/pdf"
                                       id="aadhaarFrontFile" style="display:none;" required
                                       onchange="dregShowFileName(this, 'aadhaarFrontName', 500*1024)">
                                <div class="dreg-file-selected" id="aadhaarFrontName"></div>
                            </div>
                        </div>

                        <div class="dreg-form-group">
                            <label>
                                Aadhaar Card — Back <span class="dreg-required">*</span>
                                <small>(Max: 500 KB)</small>
                            </label>
                            <div class="dreg-file-box" onclick="document.getElementById('aadhaarBackFile').click()">
                                <div class="dreg-upload-icon">🪪</div>
                                <div class="dreg-upload-text">Click to upload back side</div>
                                <div class="dreg-upload-limit">JPG, PNG, PDF • Max 500 KB</div>
                                <input type="file" name="aadhaar_back"
                                       accept="image/jpeg,image/png,application/pdf"
                                       id="aadhaarBackFile" style="display:none;" required
                                       onchange="dregShowFileName(this, 'aadhaarBackName', 500*1024)">
                                <div class="dreg-file-selected" id="aadhaarBackName"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Privacy note -->
                    <div class="aadhar-privacy-notice">
                        <p style="margin:0;font-size:.78rem;color:#4a6fa5;line-height:1.6;">
                            <i class="bi bi-lock-fill me-1"></i>
                            <strong>Privacy Notice:</strong> Your Aadhaar details are encrypted and stored
                            securely. They are only used for identity verification by our admin team
                            and will not be visible to other users or third parties.
                        </p>
                    </div>
                </div>

                <!-- ══════════════════════════════════════
                     STEP 4 — Qualifications & Experience
                ══════════════════════════════════════ -->
                <div class="dreg-form-step" data-step="4">
                    <h2 class="dreg-step-title">Qualifications & Experience</h2>
                    <p class="dreg-step-subtitle">Your background in fashion design</p>

                    <div class="dreg-form-group">
                        <label>Alumni Of <span class="dreg-required">*</span></label>
                        <input type="text" name="alumni_of" class="dreg-input" required
                               placeholder="e.g. NIFT Delhi, Pearl Academy, IIFT">
                        <small style="color:#aaa;font-size:.75rem;">
                            Name of the institute / college you are an alumni of
                        </small>
                    </div>

                    <div class="dreg-form-group">
                        <label>Industrial Experience <span class="dreg-required">*</span></label>
                        <textarea name="industrial_experience" class="dreg-input" required
                                  placeholder="Describe your work experience in fashion / design industry..."></textarea>
                    </div>

                    <div class="dreg-form-group">
                        <label>Participation in Fashion Shows</label>
                        <textarea name="fashion_show_participation" class="dreg-input"
                                  placeholder="List fashion shows, exhibitions or events you have participated in..."></textarea>
                    </div>
                </div>

                <!-- ══════════════════════════════════════
                     STEP 5 — Professional Details & Uploads
                ══════════════════════════════════════ -->
                <div class="dreg-form-step" data-step="5">
                    <h2 class="dreg-step-title">Professional Details</h2>
                    <p class="dreg-step-subtitle">Showcase your work</p>

                    <div class="dreg-form-group">
                        <label>Latest Work Portfolio (URL)</label>
                        <input type="url" name="work_portfolio" class="dreg-input"
                               placeholder="https://yourportfolio.com">
                    </div>

                    <!-- File Uploads -->
                    <div class="dreg-form-row" style="grid-template-columns:1fr;">
                        <div class="dreg-form-group">
                            <label>Upload Signature <span class="dreg-required">*</span> <small>(Max: 20 KB)</small></label>
                            <div class="dreg-file-box" onclick="document.getElementById('dregSignatureFile').click()">
                                <div class="dreg-upload-icon">📝</div>
                                <div class="dreg-upload-text">Click to upload signature</div>
                                <div class="dreg-upload-limit">JPG, PNG • Max 20 KB</div>
                                <input type="file" name="signature"
                                       accept="image/jpeg,image/png"
                                       id="dregSignatureFile" style="display:none;" required
                                       onchange="dregShowFileName(this, 'dregSignatureName', 20*1024)">
                                <div class="dreg-file-selected" id="dregSignatureName"></div>
                            </div>
                        </div>

                        <div class="dreg-form-group">
                            <label>Resume <span class="dreg-required">*</span> <small>(Max: 500 KB)</small></label>
                            <div class="dreg-file-box" onclick="document.getElementById('dregResumeFile').click()">
                                <div class="dreg-upload-icon">📄</div>
                                <div class="dreg-upload-text">Click to upload resume</div>
                                <div class="dreg-upload-limit">PDF, DOC, DOCX • Max 500 KB</div>
                                <input type="file" name="resume"
                                       accept=".pdf,.doc,.docx"
                                       id="dregResumeFile" style="display:none;" required
                                       onchange="dregShowFileName(this, 'dregResumeName', 500*1024)">
                                <div class="dreg-file-selected" id="dregResumeName"></div>
                            </div>
                        </div>

                        <div class="dreg-form-group">
                            <label>Professional Photo <span class="dreg-required">*</span> <small>(Max: 100 KB)</small></label>
                            <div class="dreg-file-box" onclick="document.getElementById('dregPhotoFile').click()">
                                <div class="dreg-upload-icon">📷</div>
                                <div class="dreg-upload-text">Click to upload photo</div>
                                <div class="dreg-upload-limit">JPG, PNG • Max 100 KB</div>
                                <input type="file" name="photo"
                                       accept="image/jpeg,image/png"
                                       id="dregPhotoFile" style="display:none;" required
                                       onchange="dregShowFileName(this, 'dregPhotoName', 100*1024)">
                                <div class="dreg-file-selected" id="dregPhotoName"></div>
                            </div>
                        </div>
                    </div>

                    <div class="dreg-form-group">
                        <label>Password <span class="dreg-required">*</span></label>
                        <div style="position:relative;">
                            <input type="password" name="password" id="dregPassword"
                                   class="dreg-input" required minlength="8"
                                   placeholder="Minimum 8 characters"
                                   style="padding-right:44px;"
                                   oninput="dregCheckStrength(this.value)">
                            <button type="button" onclick="dregTogglePwd(this)"
                                    style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#aaa;cursor:pointer;font-size:1rem;">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div style="margin-top:8px;">
                            <div style="height:4px;border-radius:4px;background:#e9ecef;overflow:hidden;">
                                <div id="dregStrengthBar" style="height:100%;width:0;border-radius:4px;transition:all .3s;"></div>
                            </div>
                            <div id="dregStrengthText" style="font-size:.72rem;margin-top:4px;color:#aaa;"></div>
                        </div>
                    </div>
                </div>

                <!-- ══════════════════════════════════════
                     STEP 6 — Declaration
                ══════════════════════════════════════ -->
                <div class="dreg-form-step" data-step="6">
                    <h2 class="dreg-step-title">Declaration</h2>
                    <p class="dreg-step-subtitle">Please review and accept</p>

                    <div class="dreg-declaration-box">
                        <h4>Terms & Conditions</h4>
                        <p>I hereby declare that all the information provided by me in this application
                           form is true, complete, and accurate to the best of my knowledge and belief.</p>
                        <p>I understand that any false information or omission of facts — including
                           Aadhaar details — may result in the rejection of my application or
                           termination of services.</p>
                        <p>I consent to ALTmod verifying my Aadhaar details for identity and address
                           verification purposes. I agree to abide by all rules, regulations, and
                           code of conduct set forth by the organisation.</p>

                        <div class="dreg-declaration-check">
                            <input type="checkbox" id="dregAgreeTerms" name="agree_terms" required>
                            <label for="dregAgreeTerms">
                                I agree to the terms and conditions stated above
                                <span class="dreg-required">*</span>
                            </label>
                        </div>

                        <div class="dreg-declaration-check" style="margin-top:10px;">
                            <input type="checkbox" id="dregAgreeAadhaar" name="agree_aadhaar" required>
                            <label for="dregAgreeAadhaar">
                                I consent to Aadhaar-based identity verification
                                <span class="dreg-required">*</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Success Message -->
                <div class="dreg-success" id="dregSuccess">
                    <div class="dreg-success-icon">✓</div>
                    <h2>Registration Submitted!</h2>
                    <p>Your application has been successfully submitted and is under review.<br>
                       You will receive an email notification once your application is approved.</p>
                    <br>
                    <a href="<?= BASE_URL ?>/designer/status" class="dreg-btn dreg-btn-primary">
                        Check Status
                    </a>
                </div>

                <!-- Form Actions -->
                <div class="dreg-form-actions" id="dregFormActions">
                    <button type="button" class="dreg-btn dreg-btn-secondary"
                            id="dregPrevBtn" style="display:none;">Previous</button>
                    <button type="button" class="dreg-btn dreg-btn-primary"
                            id="dregNextBtn">Next</button>
                    <button type="submit" class="dreg-btn dreg-btn-primary"
                            id="dregSubmitBtn" style="display:none;">Submit Application</button>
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
$(document).ready(function () {
    let dregCurrentStep = 1;
    const dregTotalSteps = 6;
    dregUpdateProgress();

    // ── Navigation ──────────────────────────────────────────
    $('#dregNextBtn').click(function () {
        if (dregValidateStep(dregCurrentStep)) {
            dregCurrentStep++;
            dregShowStep(dregCurrentStep);
        }
    });

    $('#dregPrevBtn').click(function () {
        if (dregCurrentStep > 1) {
            dregCurrentStep--;
            dregShowStep(dregCurrentStep);
        }
    });

    // ── Submit ───────────────────────────────────────────────
    $('#dregForm').submit(function (e) {
        e.preventDefault();

        if (!$('#dregAgreeTerms').is(':checked') || !$('#dregAgreeAadhaar').is(':checked')) {
            alert('Please accept all declarations to proceed.');
            return;
        }

        $('#dregSubmitBtn').prop('disabled', true).text('Submitting...');

        $.ajax({
            url: BASE_URL + '/designer/register',
            method: 'POST',
            data: new FormData(this),
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    $('.dreg-form-step').removeClass('dreg-active');
                    $('#dregFormActions').hide();
                    $('#dregSuccess').addClass('dreg-active');
                } else {
                    alert(response.message || 'Registration failed. Please try again.');
                    $('#dregSubmitBtn').prop('disabled', false).text('Submit Application');
                }
            },
            error: function (xhr) {
                let msg = 'Error submitting form. Please try again.';
                try { msg = JSON.parse(xhr.responseText).message || msg; } catch (e) {}
                alert(msg);
                $('#dregSubmitBtn').prop('disabled', false).text('Submit Application');
            }
        });
    });

    // ── Helpers ──────────────────────────────────────────────
    function dregShowStep(step) {
        $('.dreg-form-step').removeClass('dreg-active');
        $(`.dreg-form-step[data-step="${step}"]`).addClass('dreg-active');
        dregUpdateProgress();
        $('#dregPrevBtn').toggle(step > 1);
        $('#dregNextBtn').toggle(step < dregTotalSteps);
        $('#dregSubmitBtn').toggle(step === dregTotalSteps);
        $('html, body').animate({ scrollTop: 0 }, 300);
    }

    function dregUpdateProgress() {
        $('.dreg-progress-step').each(function () {
            const n = parseInt($(this).data('step'));
            $(this).toggleClass('dreg-completed', n < dregCurrentStep)
                   .toggleClass('dreg-active', n === dregCurrentStep)
                   .removeClass(n < dregCurrentStep || n === dregCurrentStep ? '' : 'dreg-active dreg-completed');
        });
        const pct = ((dregCurrentStep - 1) / (dregTotalSteps - 1)) * 100;
        $('#dregProgressLine').css('width', pct + '%');
    }

    function dregValidateStep(step) {
        const stepEl = $(`.dreg-form-step[data-step="${step}"]`);

        // Standard HTML5 validation
        let valid = true;
        stepEl.find('[required]').each(function () {
            if (!this.checkValidity()) { this.reportValidity(); valid = false; return false; }
        });
        if (!valid) return false;

        // Step 3 extra: Aadhaar number digits
        if (step === 3) {
            const raw = $('#aadhaarNumber').val().replace(/\s/g, '');
            if (!/^\d{12}$/.test(raw)) {
                alert('Please enter a valid 12-digit Aadhaar number.');
                $('#aadhaarNumber').focus();
                return false;
            }
            if (!$('#aadhaarFrontFile')[0].files.length) {
                alert('Please upload the front side of your Aadhaar card.');
                return false;
            }
            if (!$('#aadhaarBackFile')[0].files.length) {
                alert('Please upload the back side of your Aadhaar card.');
                return false;
            }
        }

        // Step 5 extra: mandatory file uploads
        if (step === 5) {
            if (!$('#dregSignatureFile')[0].files.length) {
                alert('Please upload your signature.');
                return false;
            }
            if (!$('#dregResumeFile')[0].files.length) {
                alert('Please upload your resume.');
                return false;
            }
            if (!$('#dregPhotoFile')[0].files.length) {
                alert('Please upload your professional photo.');
                return false;
            }
        }

        return true;
    }
});

// ── Aadhaar number formatter (XXXX XXXX XXXX) ───────────────
function formatAadhaar(input) {
    let val = input.value.replace(/\D/g, '').substring(0, 12);
    input.value = val.replace(/(\d{4})(?=\d)/g, '$1 ').trim();
}

// ── File size checker ────────────────────────────────────────
function dregShowFileName(input, targetId, maxSize) {
    const file = input.files[0];
    const el   = document.getElementById(targetId);
    if (!file) { el.textContent = ''; return; }
    if (file.size > maxSize) {
        alert('File "' + file.name + '" exceeds the maximum allowed size of ' + Math.round(maxSize / 1024) + ' KB.');
        input.value = '';
        el.textContent = '';
        return;
    }
    el.textContent = '✓ ' + file.name;
}

// ── Password show/hide ───────────────────────────────────────
function dregTogglePwd(btn) {
    const input = document.getElementById('dregPassword');
    const icon  = btn.querySelector('i');
    input.type     = input.type === 'password' ? 'text' : 'password';
    icon.className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}

// ── Password strength meter ──────────────────────────────────
function dregCheckStrength(val) {
    let score = 0;
    if (val.length >= 8)           score++;
    if (/[A-Z]/.test(val))         score++;
    if (/[0-9]/.test(val))         score++;
    if (/[^A-Za-z0-9]/.test(val))  score++;
    const levels = [
        { w: '25%', c: '#dc3545', l: 'Weak' },
        { w: '50%', c: '#fd7e14', l: 'Fair' },
        { w: '75%', c: '#ffc107', l: 'Good' },
        { w: '100%',c: '#28a745', l: 'Strong' },
    ];
    const lv = levels[score - 1] || { w: '0', c: '#e9ecef', l: '' };
    const bar  = document.getElementById('dregStrengthBar');
    const text = document.getElementById('dregStrengthText');
    bar.style.width      = lv.w;
    bar.style.background = lv.c;
    text.textContent     = lv.l;
    text.style.color     = lv.c;
}
</script>
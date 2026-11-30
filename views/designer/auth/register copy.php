<?php 
$pageCss = ['designer', 'style'];
ob_start();
?>

<div class="designer-registration-page">
    <div class="registration-container">
        <!-- Header -->
        <div class="registration-header">
            <h1>Designer Registration</h1>
            <p>Join our creative community</p>
        </div>

        <!-- Progress Bar -->
        <div class="progress-tracker">
            <div class="progress-steps">
                <div class="progress-line" id="progressLine" style="width: 0%"></div>
                
                <div class="progress-step active" data-step="1">
                    <div class="step-circle">1</div>
                    <div class="step-label">Personal</div>
                </div>
                
                <div class="progress-step" data-step="2">
                    <div class="step-circle">2</div>
                    <div class="step-label">Contact</div>
                </div>
                
                <div class="progress-step" data-step="3">
                    <div class="step-circle">3</div>
                    <div class="step-label">Qualifications</div>
                </div>
                
                <div class="progress-step" data-step="4">
                    <div class="step-circle">4</div>
                    <div class="step-label">Professional</div>
                </div>
                
                <div class="progress-step" data-step="5">
                    <div class="step-circle">5</div>
                    <div class="step-label">Declaration</div>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="registration-form-card">
            <form id="designerRegistrationForm" enctype="multipart/form-data">
                
                <!-- Step 1: Personal Information -->
                <div class="form-step active" data-step="1">
                    <h2 class="step-title">Personal Information</h2>
                    <p class="step-subtitle">Tell us about yourself</p>
                    
                    <div class="form-row-designer">
                        <div class="form-group-designer">
                            <label>First Name <span class="required-field">*</span></label>
                            <input type="text" name="first_name" class="form-input-designer" required>
                        </div>
                        
                        <div class="form-group-designer">
                            <label>Middle Name</label>
                            <input type="text" name="middle_name" class="form-input-designer">
                        </div>
                        
                        <div class="form-group-designer">
                            <label>Last Name <span class="required-field">*</span></label>
                            <input type="text" name="last_name" class="form-input-designer" required>
                        </div>
                    </div>
                    
                    <div class="form-row-designer">
                        <div class="form-group-designer">
                            <label>Date of Birth <span class="required-field">*</span></label>
                            <input type="date" name="date_of_birth" class="form-input-designer" required>
                        </div>
                        
                        <div class="form-group-designer">
                            <label>Blood Group</label>
                            <select name="blood_group" class="form-input-designer">
                                <option value="">Select</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row-designer">
                        <div class="form-group-designer">
                            <label>Father's / Husband's Name <span class="required-field">*</span></label>
                            <input type="text" name="father_husband_name" class="form-input-designer" required>
                        </div>
                        
                        <div class="form-group-designer">
                            <label>Mother's Name <span class="required-field">*</span></label>
                            <input type="text" name="mother_name" class="form-input-designer" required>
                        </div>
                    </div>
                    
                    <div class="form-row-designer">
                        <div class="form-group-designer">
                            <label>Spouse Name</label>
                            <input type="text" name="spouse_name" class="form-input-designer">
                        </div>
                        
                        <div class="form-group-designer">
                            <label>Guardian's Occupation</label>
                            <input type="text" name="guardian_occupation" class="form-input-designer">
                        </div>
                    </div>
                </div>

                <!-- Step 2: Contact & Address -->
                <div class="form-step" data-step="2">
                    <h2 class="step-title">Contact & Address</h2>
                    <p class="step-subtitle">How can we reach you?</p>
                    
                    <div class="form-row-designer">
                        <div class="form-group-designer">
                            <label>Guardian Contact Number</label>
                            <input type="tel" name="guardian_contact" class="form-input-designer" placeholder="+91">
                        </div>
                        
                        <div class="form-group-designer">
                            <label>Personal Contact Number <span class="required-field">*</span></label>
                            <input type="tel" name="personal_contact" class="form-input-designer" required placeholder="+91">
                        </div>
                        
                        <div class="form-group-designer">
                            <label>Email ID <span class="required-field">*</span></label>
                            <input type="email" name="email" class="form-input-designer" required>
                        </div>
                    </div>
                    
                    <div class="form-group-designer">
                        <label>Complete Address <span class="required-field">*</span></label>
                        <textarea name="complete_address" class="form-input-designer" required></textarea>
                    </div>
                    
                    <div class="form-row-designer">
                        <div class="form-group-designer">
                            <label>Area / Location <span class="required-field">*</span></label>
                            <input type="text" name="area_location" class="form-input-designer" required>
                        </div>
                        
                        <div class="form-group-designer">
                            <label>Country <span class="required-field">*</span></label>
                            <select name="country" class="form-input-designer" required>
                                <option value="India">India</option>
                                <option value="USA">USA</option>
                                <option value="UK">UK</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row-designer">
                        <div class="form-group-designer">
                            <label>State <span class="required-field">*</span></label>
                            <input type="text" name="state" class="form-input-designer" required>
                        </div>
                        
                        <div class="form-group-designer">
                            <label>District <span class="required-field">*</span></label>
                            <input type="text" name="district" class="form-input-designer" required>
                        </div>
                        
                        <div class="form-group-designer">
                            <label>City <span class="required-field">*</span></label>
                            <input type="text" name="city" class="form-input-designer" required>
                        </div>
                        
                        <div class="form-group-designer">
                            <label>Zip Code <span class="required-field">*</span></label>
                            <input type="text" name="zip_code" class="form-input-designer" required>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Qualifications & Experience -->
                <div class="form-step" data-step="3">
                    <h2 class="step-title">Qualifications & Experience</h2>
                    <p class="step-subtitle">Your educational background</p>
                    
                    <div class="form-row-designer">
                        <div class="form-group-designer">
                            <label>Designer Qualification <span class="required-field">*</span></label>
                            <input type="text" name="designer_qualification" class="form-input-designer" required>
                        </div>
                        
                        <div class="form-group-designer">
                            <label>Name of College / Board <span class="required-field">*</span></label>
                            <input type="text" name="college_board_name" class="form-input-designer" required>
                        </div>
                    </div>
                    
                    <div class="form-row-designer">
                        <div class="form-group-designer">
                            <label>Technical / Design Qualification</label>
                            <input type="text" name="technical_qualification" class="form-input-designer">
                        </div>
                        
                        <div class="form-group-designer">
                            <label>Name of Institute</label>
                            <input type="text" name="institute_name" class="form-input-designer">
                        </div>
                    </div>
                    
                    <div class="form-group-designer">
                        <label>Industrial Experience</label>
                        <textarea name="industrial_experience" class="form-input-designer" placeholder="Describe your work experience..."></textarea>
                    </div>
                    
                    <div class="form-group-designer">
                        <label>Participation in Fashion Show</label>
                        <textarea name="fashion_show_participation" class="form-input-designer" placeholder="List fashion shows you've participated in..."></textarea>
                    </div>
                </div>

                <!-- Step 4: Professional Details & Uploads -->
                <div class="form-step" data-step="4">
                    <h2 class="step-title">Professional Details</h2>
                    <p class="step-subtitle">Showcase your work</p>
                    
                    <div class="form-row-designer">
                        <div class="form-group-designer">
                            <label>Signature Style</label>
                            <input type="text" name="signature_style" class="form-input-designer" placeholder="e.g., Contemporary, Traditional">
                        </div>
                        
                        <div class="form-group-designer">
                            <label>Religion</label>
                            <select name="religion" class="form-input-designer">
                                <option value="">Select</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Muslim">Muslim</option>
                                <option value="Christian">Christian</option>
                                <option value="Sikh">Sikh</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        
                        <div class="form-group-designer">
                            <label>Category</label>
                            <select name="category" class="form-input-designer">
                                <option value="">Select</option>
                                <option value="General">General</option>
                                <option value="OBC">OBC</option>
                                <option value="SC">SC</option>
                                <option value="ST">ST</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group-designer">
                        <label>Latest Work Portfolio (URL)</label>
                        <input type="url" name="work_portfolio" class="form-input-designer" placeholder="https://...">
                    </div>
                    
                    <!-- File Uploads -->
                    <div class="form-row-designer" style="grid-template-columns: 1fr;">
                        <div class="form-group-designer">
                            <label>Upload Signature <small>(Max: 20 KB)</small></label>
                            <div class="file-upload-box">
                                <div class="upload-icon">📝</div>
                                <div class="upload-text">Click to upload signature</div>
                                <div class="upload-limit">JPG, PNG • Max 20 KB</div>
                                <input type="file" name="signature" accept="image/jpeg,image/png" id="signatureFile">
                                <div class="file-selected" id="signatureFileName"></div>
                            </div>
                        </div>
                        
                        <div class="form-group-designer">
                            <label>Resume <small>(Max: 500 KB)</small></label>
                            <div class="file-upload-box">
                                <div class="upload-icon">📄</div>
                                <div class="upload-text">Click to upload resume</div>
                                <div class="upload-limit">PDF, DOC, DOCX • Max 500 KB</div>
                                <input type="file" name="resume" accept=".pdf,.doc,.docx" id="resumeFile">
                                <div class="file-selected" id="resumeFileName"></div>
                            </div>
                        </div>
                        
                        <div class="form-group-designer">
                            <label>Professional Photo <small>(Max: 100 KB)</small></label>
                            <div class="file-upload-box">
                                <div class="upload-icon">📷</div>
                                <div class="upload-text">Click to upload photo</div>
                                <div class="upload-limit">JPG, PNG • Max 100 KB</div>
                                <input type="file" name="photo" accept="image/jpeg,image/png" id="photoFile">
                                <div class="file-selected" id="photoFileName"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group-designer">
                        <label>Password <span class="required-field">*</span></label>
                        <input type="password" name="password" class="form-input-designer" required minlength="8" placeholder="Minimum 8 characters">
                    </div>
                </div>

                <!-- Step 5: Declaration -->
                <div class="form-step" data-step="5">
                    <h2 class="step-title">Declaration</h2>
                    <p class="step-subtitle">Please review and accept</p>
                    
                    <div class="declaration-container">
                        <h4>Terms & Conditions</h4>
                        <p>I hereby declare that all the information provided by me in this application form is true, complete, and accurate to the best of my knowledge and belief.</p>
                        <p>I understand that any false information or omission of facts may result in the rejection of my application or termination of services.</p>
                        <p>I agree to abide by all rules, regulations, and code of conduct set forth by the organization.</p>
                        
                        <div class="declaration-check">
                            <input type="checkbox" id="agreeTerms" name="agree_terms" required>
                            <label for="agreeTerms">I agree to the terms and conditions stated above <span class="required-field">*</span></label>
                        </div>
                    </div>
                </div>

                <!-- Success Message -->
                <div class="success-container">
                    <div class="success-icon-circle">✓</div>
                    <h2>Registration Submitted!</h2>
                    <p>Your application has been successfully submitted and is under review.<br>You will receive an email notification once your application is approved.</p>
                    <br>
                    <a href="<?= BASE_URL ?>/designer/status" class="btn-designer btn-designer-primary">Check Status</a>
                </div>

                <!-- Form Actions -->
                <div class="form-actions-designer">
                    <button type="button" class="btn-designer btn-designer-secondary" id="prevBtn" style="display: none;">Previous</button>
                    <button type="button" class="btn-designer btn-designer-primary" id="nextBtn">Next</button>
                    <button type="submit" class="btn-designer btn-designer-primary" id="submitBtn" style="display: none;">Submit Application</button>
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
    let currentStep = 1;
    const totalSteps = 5;
    
    updateProgress();
    
    $('#nextBtn').click(function() {
        if (validateStep(currentStep)) {
            if (currentStep < totalSteps) {
                currentStep++;
                showStep(currentStep);
            }
        }
    });
    
    $('#prevBtn').click(function() {
        if (currentStep > 1) {
            currentStep--;
            showStep(currentStep);
        }
    });
    
    $('#signatureFile').change(function() {
        showFileName(this, 'signatureFileName', 20 * 1024);
    });
    
    $('#resumeFile').change(function() {
        showFileName(this, 'resumeFileName', 500 * 1024);
    });
    
    $('#photoFile').change(function() {
        showFileName(this, 'photoFileName', 100 * 1024);
    });
    
    $('#designerRegistrationForm').submit(function(e) {
        e.preventDefault();
        
        if (!$('#agreeTerms').is(':checked')) {
            alert('Please accept the terms and conditions');
            return;
        }
        
        const formData = new FormData(this);
        
        $('#submitBtn').prop('disabled', true).text('Submitting...');
        
        $.ajax({
            url: BASE_URL + '/designer/register',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('.form-step').removeClass('active');
                    $('.form-actions-designer').hide();
                    $('.success-container').addClass('active');
                } else {
                    alert(response.message || 'Registration failed');
                    $('#submitBtn').prop('disabled', false).text('Submit Application');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                console.log('Status:', xhr.status);
                console.log('Response:', xhr.responseText);
                
                let errorMsg = 'Error submitting form. Please try again.';
                if (xhr.responseText) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        errorMsg = response.message || errorMsg;
                    } catch(e) {
                        console.log('Could not parse response');
                    }
                }
                
                alert(errorMsg);
                $('#submitBtn').prop('disabled', false).text('Submit Application');
            }
        });
    });
    
    function showStep(step) {
        $('.form-step').removeClass('active');
        $(`.form-step[data-step="${step}"]`).addClass('active');
        
        updateProgress();
        
        if (step === 1) {
            $('#prevBtn').hide();
        } else {
            $('#prevBtn').show();
        }
        
        if (step === totalSteps) {
            $('#nextBtn').hide();
            $('#submitBtn').show();
        } else {
            $('#nextBtn').show();
            $('#submitBtn').hide();
        }
        
        $('html, body').animate({scrollTop: 0}, 300);
    }
    
    function updateProgress() {
        $('.progress-step').each(function() {
            const stepNum = parseInt($(this).data('step'));
            if (stepNum < currentStep) {
                $(this).addClass('completed').removeClass('active');
            } else if (stepNum === currentStep) {
                $(this).addClass('active').removeClass('completed');
            } else {
                $(this).removeClass('active completed');
            }
        });
        
        const progress = ((currentStep - 1) / (totalSteps - 1)) * 100;
        $('#progressLine').css('width', progress + '%');
    }
    
    function validateStep(step) {
        const currentStepEl = $(`.form-step[data-step="${step}"]`);
        const requiredInputs = currentStepEl.find('[required]');
        
        let isValid = true;
        
        requiredInputs.each(function() {
            if (!this.checkValidity()) {
                this.reportValidity();
                isValid = false;
                return false;
            }
        });
        
        return isValid;
    }
    
    function showFileName(input, targetId, maxSize) {
        const file = input.files[0];
        const target = $('#' + targetId);
        
        if (file) {
            if (file.size > maxSize) {
                alert('File size exceeds maximum limit');
                input.value = '';
                target.text('');
                return;
            }
            target.text('✓ ' + file.name);
        }
    }
});
</script>
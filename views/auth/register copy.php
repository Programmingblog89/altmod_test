<?php ob_start(); ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card auth-card shadow-lg mt-5 mb-5">
                <div class="card-body p-5">
                    <h3 class="text-center mb-1 fw-bold">Create Account</h3>
                    <p class="text-center text-muted mb-4">Join altMod today</p>
                    
                    <!-- Mobile Registration Form -->
                    <div id="mobileRegistrationForm">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Mobile Number</label>
                            <div class="mobile-input-group">
                                <span class="mobile-prefix">+91</span>
                                <input type="text" id="registerMobile" class="form-control mobile-input" 
                                       placeholder="10-digit mobile number" 
                                       maxlength="10" 
                                       pattern="[6-9]{1}[0-9]{9}">
                            </div>
                            <small class="text-muted">Enter 10-digit mobile number</small>
                        </div>
                        
                        <button type="button" id="sendRegisterOTP" class="btn btn-send-otp w-100">
                            Send OTP
                        </button>
                    </div>
                    
                    <!-- OTP Verification Form (Hidden initially) -->
                    <div id="otpVerificationForm" style="display: none;">
                        <div class="text-center mb-3">
                            <p class="mb-2 fw-semibold">Enter OTP</p>
                            <small class="text-muted">OTP sent to +91 <span id="displayMobile"></span></small>
                        </div>
                        
                        <!-- OTP Boxes -->
                        <div class="otp-container">
                            <input type="text" class="otp-box" maxlength="1" data-index="0">
                            <input type="text" class="otp-box" maxlength="1" data-index="1">
                            <input type="text" class="otp-box" maxlength="1" data-index="2">
                            <input type="text" class="otp-box" maxlength="1" data-index="3">
                            <input type="text" class="otp-box" maxlength="1" data-index="4">
                            <input type="text" class="otp-box" maxlength="1" data-index="5">
                        </div>
                        
                        <div class="mb-3 mt-4">
                            <label class="form-label fw-semibold">Your Name</label>
                            <input type="text" id="userName" class="form-control" placeholder="Enter your full name">
                        </div>
                        
                        <button type="button" id="verifyOTP" class="btn btn-verify w-100 mb-2">
                            <i class="bi bi-check-circle me-2"></i> Verify & Register
                        </button>
                        
                        <button type="button" id="changeNumber" class="btn btn-link w-100 text-decoration-none">
                            <i class="bi bi-arrow-left me-1"></i> Change Number
                        </button>
                    </div>

                    <div class="divider-text">
                        <span>OR</span>
                    </div>

                    <?php if (!empty($google_login_url) && $google_login_url !== '#'): ?>
                    <!-- Google Sign Up Button -->
                    <a href="<?= $google_login_url ?>" class="btn google-btn w-100 mb-3">
                        <i class="bi bi-google me-2"></i> Continue with Google
                    </a>
                    <?php endif; ?>
                    
                    <div class="text-center mt-4">
                        <p class="mb-0">Already have an account? <a href="<?= BASE_URL ?>/login" class="fw-semibold text-decoration-none">Login</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<script>

$(document).ready(function() {
    // Auto-focus next OTP box
    $('.otp-box').on('input', function() {
        const $this = $(this);
        const index = parseInt($this.data('index'));
        
        // Only allow numbers
        this.value = this.value.replace(/[^0-9]/g, '');
        
        // Move to next box
        if (this.value.length === 1 && index < 5) {
            $('.otp-box[data-index="' + (index + 1) + '"]').focus();
        }
    });
    
    // Handle backspace
    $('.otp-box').on('keydown', function(e) {
        const $this = $(this);
        const index = parseInt($this.data('index'));
        
        if (e.key === 'Backspace' && this.value === '' && index > 0) {
            $('.otp-box[data-index="' + (index - 1) + '"]').focus();
        }
    });
    
    // Paste OTP
    $('.otp-box').on('paste', function(e) {
        e.preventDefault();
        const pastedData = e.originalEvent.clipboardData.getData('text');
        const digits = pastedData.replace(/[^0-9]/g, '').split('');
        
        $('.otp-box').each(function(index) {
            if (digits[index]) {
                $(this).val(digits[index]);
            }
        });
        
        if (digits.length >= 6) {
            $('.otp-box[data-index="5"]').focus();
        }
    });
    
    // Only allow numbers in mobile input
    $('#registerMobile').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
    
    // Send OTP
    $('#sendRegisterOTP').click(function() {
        const mobile = $('#registerMobile').val().trim();
        
        if (!mobile || !/^[6-9]\d{9}$/.test(mobile)) {
            alert('Please enter a valid 10-digit mobile number starting with 6-9');
            return;
        }
        
        $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Sending...');
        
        $.ajax({
            url: BASE_URL + '/auth/send-registration-otp',
            method: 'POST',
            data: { mobile: mobile },
            dataType: 'json',
            success: function(response) {
                console.log('===== SEND OTP RESPONSE =====');
                console.log(response);
                
                if (response.success) {
                    $('#displayMobile').text(response.mobile);
                    $('#mobileRegistrationForm').hide();
                    $('#otpVerificationForm').show();
                    $('.otp-box').first().focus();
                    
                    // Show OTP in alert and auto-fill
                    if (response.dev_otp) {
                        const otpStr = response.dev_otp.toString();
                        alert('DEV MODE - Your OTP: ' + otpStr);
                        console.log('OTP to enter: ' + otpStr + ' (length: ' + otpStr.length + ')');
                        
                        // Auto-fill OTP boxes
                        const digits = otpStr.split('');
                        $('.otp-box').each(function(index) {
                            $(this).val(digits[index] || '');
                        });
                    }
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                console.error('Response:', xhr.responseText);
                alert('Error sending OTP. Please try again.');
            },
            complete: function() {
                $('#sendRegisterOTP').prop('disabled', false).text('Send OTP');
            }
        });
    });
    
    // Verify OTP
    $('#verifyOTP').click(function() {
        // Collect OTP from boxes
        let otp = '';
        $('.otp-box').each(function() {
            otp += $(this).val();
        });
        
        const name = $('#userName').val().trim();
        
        console.log('===== SUBMITTING OTP =====');
        console.log('OTP: ' + otp + ' (length: ' + otp.length + ')');
        console.log('Name: ' + name);
        
        if (otp.length !== 6) {
            alert('Please enter complete 6-digit OTP');
            return;
        }
        
        if (!name) {
            alert('Please enter your name');
            return;
        }
        
        $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Verifying...');
        
        $.ajax({
            url: BASE_URL + '/auth/verify-registration-otp',
            method: 'POST',
            data: { otp: otp, name: name },
            dataType: 'json',
            success: function(response) {
                console.log('===== VERIFY OTP RESPONSE =====');
                console.log(response);
                
                if (response.debug) {
                    console.log('===== DEBUG INFO =====');
                    console.log(response.debug);
                }
                
                if (response.success) {
                    alert(response.message);
                    window.location.href = response.redirect;
                } else {
                    alert(response.message);
                    if (response.debug) {
                        console.error('Debug Info:');
                        console.error('Submitted OTP: ' + response.debug.submitted_otp);
                        console.error('DB OTP: ' + response.debug.db_otp);
                        console.error('OTP Match: ' + response.debug.otp_match);
                    }
                    // Clear OTP boxes on error
                    $('.otp-box').val('').first().focus();
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                console.error('Response:', xhr.responseText);
                alert('Error verifying OTP. Please try again.');
            },
            complete: function() {
                $('#verifyOTP').prop('disabled', false).html('<i class="bi bi-check-circle me-2"></i> Verify & Register');
            }
        });
    });
    
    // Change Number
    $('#changeNumber').click(function() {
        $('#otpVerificationForm').hide();
        $('#mobileRegistrationForm').show();
        $('.otp-box').val('');
        $('#userName').val('');
        $('#registerMobile').focus();
    });
    
    // Enter key support
    $('#registerMobile').keypress(function(e) {
        if (e.which === 13) $('#sendRegisterOTP').click();
    });
    
    $('#userName').keypress(function(e) {
        if (e.which === 13) $('#verifyOTP').click();
    });
});
</script>
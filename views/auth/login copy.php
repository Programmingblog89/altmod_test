<?php ob_start(); ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card auth-card shadow-lg mt-5 mb-5">
                <div class="card-body p-5">
                    <h3 class="text-center mb-1 fw-bold">Welcome Back</h3>
                    <p class="text-center text-muted mb-4">Login to your account</p>
                    
                    <!-- Mobile OTP Login -->
                    <div id="mobileLoginForm">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Mobile Number</label>
                            <div class="mobile-input-group">
                                <span class="mobile-prefix">+91</span>
                                <input type="text" id="loginMobile" class="form-control mobile-input" 
                                       placeholder="10-digit mobile number" 
                                       maxlength="10" 
                                       pattern="[6-9]{1}[0-9]{9}">
                            </div>
                            <small class="text-muted">Enter your registered mobile number</small>
                        </div>
                        
                        <button type="button" id="sendLoginOTP" class="btn btn-send-otp w-100">
                            Login with OTP
                        </button>
                    </div>
                    
                    <!-- OTP Verification Form (Hidden initially) -->
                    <div id="loginOtpForm" style="display: none;">
                        <div class="text-center mb-3">
                            <p class="mb-2 fw-semibold">Enter OTP</p>
                            <small class="text-muted">OTP sent to +91 <span id="displayLoginMobile"></span></small>
                        </div>
                        
                        <!-- OTP Boxes -->
                        <div class="otp-container">
                            <input type="text" class="otp-box-login" maxlength="1" data-index="0">
                            <input type="text" class="otp-box-login" maxlength="1" data-index="1">
                            <input type="text" class="otp-box-login" maxlength="1" data-index="2">
                            <input type="text" class="otp-box-login" maxlength="1" data-index="3">
                            <input type="text" class="otp-box-login" maxlength="1" data-index="4">
                            <input type="text" class="otp-box-login" maxlength="1" data-index="5">
                        </div>
                        
                        <button type="button" id="verifyLoginOTP" class="btn btn-verify w-100 mb-2 mt-4">
                            <i class="bi bi-check-circle me-2"></i> Verify & Login
                        </button>
                        
                        <button type="button" id="changeLoginNumber" class="btn btn-link w-100 text-decoration-none">
                            <i class="bi bi-arrow-left me-1"></i> Change Number
                        </button>
                    </div>

                    <div class="divider-text">
                        <span>OR</span>
                    </div>

                    <?php if (!empty($google_login_url) && $google_login_url !== '#'): ?>
                    <!-- Google Login Button -->
                    <a href="<?= $google_login_url ?>" class="btn google-btn w-100 mb-3">
                        <i class="bi bi-google me-2"></i> Continue with Google
                    </a>
                
                    <?php endif; ?>


                    
                    <div class="text-center mt-4">
                        <p class="mb-2">Don't have an account? <a href="<?= BASE_URL ?>/register" class="fw-semibold text-decoration-none">Register</a></p>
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
    $('.otp-box-login').on('input', function() {
        const $this = $(this);
        const index = parseInt($this.data('index'));
        
        // Only allow numbers
        this.value = this.value.replace(/[^0-9]/g, '');
        
        // Move to next box
        if (this.value.length === 1 && index < 5) {
            $('.otp-box-login[data-index="' + (index + 1) + '"]').focus();
        }
    });
    
    // Handle backspace
    $('.otp-box-login').on('keydown', function(e) {
        const $this = $(this);
        const index = parseInt($this.data('index'));
        
        if (e.key === 'Backspace' && this.value === '' && index > 0) {
            $('.otp-box-login[data-index="' + (index - 1) + '"]').focus();
        }
    });
    
    // Paste OTP
    $('.otp-box-login').on('paste', function(e) {
        e.preventDefault();
        const pastedData = e.originalEvent.clipboardData.getData('text');
        const digits = pastedData.replace(/[^0-9]/g, '').split('');
        
        $('.otp-box-login').each(function(index) {
            if (digits[index]) {
                $(this).val(digits[index]);
            }
        });
        
        if (digits.length >= 6) {
            $('.otp-box-login[data-index="5"]').focus();
        }
    });
    
    // Only allow numbers in mobile input
    $('#loginMobile').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
    
    // Send Login OTP
    $('#sendLoginOTP').click(function() {
        const mobile = $('#loginMobile').val().trim();
        
        if (!mobile || !/^[6-9]\d{9}$/.test(mobile)) {
            alert('Please enter a valid 10-digit mobile number starting with 6-9');
            return;
        }
        
        $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Sending...');
        
        $.ajax({
            url: BASE_URL + '/auth/send-login-otp',
            method: 'POST',
            data: { mobile: mobile },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#displayLoginMobile').text(response.mobile);
                    $('#mobileLoginForm').hide();
                    $('#loginOtpForm').show();
                    $('.otp-box-login').first().focus();
                    
                    // Show OTP in dev mode
                    if (response.dev_otp) {
                        const otpStr = response.dev_otp.toString();
                        alert('DEV MODE - Your OTP: ' + otpStr);
                        
                        // Auto-fill OTP in dev mode
                        const digits = otpStr.split('');
                        $('.otp-box-login').each(function(index) {
                            $(this).val(digits[index] || '');
                        });
                    }
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                alert('Error sending OTP. Please try again.');
            },
            complete: function() {
                $('#sendLoginOTP').prop('disabled', false).text('Login with OTP');
            }
        });
    });
    
    // Verify Login OTP
    $('#verifyLoginOTP').click(function() {
        // Collect OTP from boxes
        let otp = '';
        $('.otp-box-login').each(function() {
            otp += $(this).val();
        });
        
        if (otp.length !== 6) {
            alert('Please enter complete 6-digit OTP');
            return;
        }
        
        $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Verifying...');
        
        $.ajax({
            url: BASE_URL + '/auth/verify-login-otp',
            method: 'POST',
            data: { otp: otp },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    window.location.href = response.redirect;
                } else {
                    alert(response.message);
                    // Clear OTP boxes on error
                    $('.otp-box-login').val('').first().focus();
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                alert('Error verifying OTP. Please try again.');
            },
            complete: function() {
                $('#verifyLoginOTP').prop('disabled', false).html('<i class="bi bi-check-circle me-2"></i> Verify & Login');
            }
        });
    });
    
    // Change Number
    $('#changeLoginNumber').click(function() {
        $('#loginOtpForm').hide();
        $('#mobileLoginForm').show();
        $('.otp-box-login').val('');
        $('#loginMobile').focus();
    });
    
    // Enter key support
    $('#loginMobile').keypress(function(e) {
        if (e.which === 13) $('#sendLoginOTP').click();
    });
});
</script>
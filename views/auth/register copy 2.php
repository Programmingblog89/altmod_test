<?php ob_start(); ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card auth-card shadow-lg mt-5 mb-5">
                <div class="card-body p-5">
                    <h3 class="text-center mb-1 fw-bold">Create Account</h3>
                    <p class="text-center text-muted mb-4">Join altMod today</p>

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

                    <div id="otpVerificationForm" style="display: none;">
                        <div class="text-center mb-3">
                            <p class="mb-2 fw-semibold">Enter OTP</p>
                            <small class="text-muted">OTP sent to +91 <span id="displayMobile"></span></small>
                        </div>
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

                    <div class="divider-text"><span>OR</span></div>

                    <?php if (!empty($google_login_url) && $google_login_url !== '#'): ?>
                    <a href="<?= $google_login_url ?>" class="btn google-btn w-100 mb-3">
                        <i class="bi bi-google me-2"></i> Continue with Google
                    </a>
                    <?php endif; ?>

                    <div class="text-center mt-4">
                        <p class="mb-0">Already have an account?
                            <a href="<?= BASE_URL ?>/login" class="fw-semibold text-decoration-none">Login</a>
                        </p>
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
$(document).ready(function () {

    /* ══════════════════════════════════════════════════════
       INTENT HANDLERS
    ══════════════════════════════════════════════════════ */

    function handleCartIntent(fallbackRedirect) {
        var intentStr = sessionStorage.getItem('cart_intent');
        if (!intentStr) {
            window.location.href = fallbackRedirect || '<?= BASE_URL ?>/product';
            return;
        }
        var intent;
        try { intent = JSON.parse(intentStr); }
        catch (e) {
            sessionStorage.removeItem('cart_intent');
            window.location.href = fallbackRedirect || '<?= BASE_URL ?>/product';
            return;
        }
        sessionStorage.removeItem('cart_intent');

        setTimeout(function () {
            $.ajax({
                url:  '<?= BASE_URL ?>/user/cart/add',
                type: 'POST',
                data: {
                    product_id: intent.product_id,
                    quantity:   1,
                    price:      intent.price,
                    size_id:    intent.size_id || ''
                },
                dataType: 'json',
                success: function (res) {
                    if (res.success || res.already_in_cart) {
                        sessionStorage.setItem('cart_just_added', '1');
                        window.location.href = '<?= BASE_URL ?>/user/cart';
                    } else if (res.message && res.message.toLowerCase().indexOf('login') !== -1) {
                        setTimeout(function () {
                            $.ajax({
                                url:  '<?= BASE_URL ?>/user/cart/add',
                                type: 'POST',
                                data: {
                                    product_id: intent.product_id,
                                    quantity:   1,
                                    price:      intent.price,
                                    size_id:    intent.size_id || ''
                                },
                                dataType: 'json',
                                success: function (r) {
                                    if (r.success || r.already_in_cart) {
                                        sessionStorage.setItem('cart_just_added', '1');
                                        window.location.href = '<?= BASE_URL ?>/user/cart';
                                    } else {
                                        window.location.href = intent.redirect_back || '<?= BASE_URL ?>/product';
                                    }
                                },
                                error: function () {
                                    window.location.href = intent.redirect_back || '<?= BASE_URL ?>/product';
                                }
                            });
                        }, 800);
                    } else {
                        window.location.href = intent.redirect_back || fallbackRedirect || '<?= BASE_URL ?>/product';
                    }
                },
                error: function () {
                    window.location.href = intent.redirect_back || fallbackRedirect || '<?= BASE_URL ?>/product';
                }
            });
        }, 300);
    }

    function handleWishlistIntent(fallbackRedirect) {
        var intentStr = sessionStorage.getItem('wishlist_intent');
        if (!intentStr) {
            window.location.href = fallbackRedirect || '<?= BASE_URL ?>/product';
            return;
        }
        var intent;
        try { intent = JSON.parse(intentStr); }
        catch (e) {
            sessionStorage.removeItem('wishlist_intent');
            window.location.href = fallbackRedirect || '<?= BASE_URL ?>/product';
            return;
        }
        sessionStorage.removeItem('wishlist_intent');

        setTimeout(function () {
            $.ajax({
                url:  '<?= BASE_URL ?>/user/wishlist/add',
                type: 'POST',
                data: { product_id: intent.product_id },
                dataType: 'json',
                success: function (res) {
                    if (res.success || res.already_in_wishlist) {
                        sessionStorage.setItem('wishlist_just_added', '1');
                    }
                    window.location.href = intent.redirect_back || fallbackRedirect || '<?= BASE_URL ?>/product';
                },
                error: function () {
                    window.location.href = intent.redirect_back || fallbackRedirect || '<?= BASE_URL ?>/product';
                }
            });
        }, 300);
    }

    function handleIntent(fallbackRedirect) {
        var cartIntent     = sessionStorage.getItem('cart_intent');
        var wishlistIntent = sessionStorage.getItem('wishlist_intent');
        if (cartIntent) {
            handleCartIntent(fallbackRedirect);
        } else if (wishlistIntent) {
            handleWishlistIntent(fallbackRedirect);
        } else {
            window.location.href = fallbackRedirect || '<?= BASE_URL ?>/product';
        }
    }

    /* ══════════════════════════════════════════════════════
       OTP BOX NAVIGATION
    ══════════════════════════════════════════════════════ */
    $(document).on('input', '.otp-box', function () {
        this.value = this.value.replace(/[^0-9]/g, '');
        var idx = parseInt($(this).data('index'));
        if (this.value.length === 1 && idx < 5)
            $('.otp-box[data-index="' + (idx + 1) + '"]').focus();
    });
    $(document).on('keydown', '.otp-box', function (e) {
        var idx = parseInt($(this).data('index'));
        if (e.key === 'Backspace' && this.value === '' && idx > 0)
            $('.otp-box[data-index="' + (idx - 1) + '"]').focus();
    });
    $(document).on('paste', '.otp-box', function (e) {
        e.preventDefault();
        var digits = e.originalEvent.clipboardData.getData('text')
                      .replace(/[^0-9]/g, '').split('');
        $('.otp-box').each(function (i) { $(this).val(digits[i] || ''); });
        if (digits.length >= 6) $('.otp-box[data-index="5"]').focus();
    });
    $('#registerMobile').on('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    /* ══════════════════════════════════════════════════════
       WEB OTP API
    ══════════════════════════════════════════════════════ */
    function startWebOTPListener() {
        if (!('OTPCredential' in window)) return;
        var ac = new AbortController();
        window._otpAbortController = ac;
        navigator.credentials.get({ otp: { transport: ['sms'] }, signal: ac.signal })
        .then(function (cred) {
            if (cred && cred.code) {
                var digits = cred.code.split('');
                $('.otp-box').each(function (i) { $(this).val(digits[i] || ''); });
                setTimeout(function () { $('#verifyOTP').click(); }, 300);
            }
        }).catch(function () {});
    }

    /* ══════════════════════════════════════════════════════
       SEND OTP
    ══════════════════════════════════════════════════════ */
    $('#sendRegisterOTP').on('click', function () {
        var mobile = $('#registerMobile').val().trim();
        if (!mobile || !/^[6-9]\d{9}$/.test(mobile)) {
            alert('Please enter a valid 10-digit mobile number starting with 6-9');
            return;
        }
        $(this).prop('disabled', true)
               .html('<span class="spinner-border spinner-border-sm me-2"></span>Sending...');
        $.ajax({
            url:      '<?= BASE_URL ?>/auth/send-registration-otp',
            method:   'POST',
            data:     { mobile: mobile },
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    $('#displayMobile').text(res.mobile);
                    $('#mobileRegistrationForm').hide();
                    $('#otpVerificationForm').show();
                    $('.otp-box').first().focus();
                    startWebOTPListener();
                    if (res.dev_otp) {
                        var digits = res.dev_otp.toString().split('');
                        $('.otp-box').each(function (i) { $(this).val(digits[i] || ''); });
                        console.log('DEV OTP:', res.dev_otp);
                    }
                } else {
                    alert(res.message);
                }
            },
            error: function () { alert('Error sending OTP. Please try again.'); },
            complete: function () {
                $('#sendRegisterOTP').prop('disabled', false).text('Send OTP');
            }
        });
    });

    /* ══════════════════════════════════════════════════════
       VERIFY OTP
    ══════════════════════════════════════════════════════ */
    $('#verifyOTP').on('click', function () {
        var otp = '';
        $('.otp-box').each(function () { otp += $(this).val(); });
        var name = $('#userName').val().trim();
        if (otp.length !== 6) { alert('Please enter complete 6-digit OTP'); return; }
        if (!name)            { alert('Please enter your name'); return; }
        if (window._otpAbortController) window._otpAbortController.abort();

        $(this).prop('disabled', true)
               .html('<span class="spinner-border spinner-border-sm me-2"></span>Verifying...');

        $.ajax({
            url:      '<?= BASE_URL ?>/auth/verify-registration-otp',
            method:   'POST',
            data:     { otp: otp, name: name },
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    if (res.check_intent) {
                        handleIntent(res.redirect);
                    } else {
                        window.location.href = res.redirect || '<?= BASE_URL ?>/product';
                    }
                } else {
                    alert(res.message);
                    $('.otp-box').val('').first().focus();
                }
            },
            error: function () { alert('Error verifying OTP. Please try again.'); },
            complete: function () {
                $('#verifyOTP').prop('disabled', false)
                               .html('<i class="bi bi-check-circle me-2"></i> Verify & Register');
            }
        });
    });

    /* ══════════════════════════════════════════════════════
       CHANGE NUMBER
    ══════════════════════════════════════════════════════ */
    $('#changeNumber').on('click', function () {
        if (window._otpAbortController) window._otpAbortController.abort();
        $('#otpVerificationForm').hide();
        $('#mobileRegistrationForm').show();
        $('.otp-box').val('');
        $('#userName').val('');
        $('#registerMobile').focus();
    });

    $('#registerMobile').keypress(function (e) { if (e.which === 13) $('#sendRegisterOTP').click(); });
    $('#userName').keypress(function (e)        { if (e.which === 13) $('#verifyOTP').click(); });
});
</script>
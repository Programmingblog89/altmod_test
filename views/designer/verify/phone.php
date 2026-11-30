<?php
$pageCss = ['designer', 'style'];
ob_start();
?>

<button class="sidebar-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>

<div class="dash-wrap">
    <?php require BASE_PATH . '/views/layouts/designer-sidebar.php'; ?>

    <div class="dash-main">
        <div class="dash-topbar">
            <h1 class="page-title">
                <i class="bi bi-phone me-2"></i>Verify Phone Number
            </h1>
            <a href="<?= BASE_URL ?>/designer/dashboard" class="btn product-add-btn">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>
        </div>

        <div class="dash-body">
            <div class="verify-wrap">
                <div class="verify-card">
                    <div class="verify-icon"><i class="bi bi-phone-fill"></i></div>
                    <h4 class="text-center fw-bold mb-1">Verify Your Phone</h4>
                    <p class="text-center text-muted small mb-4">
                        We'll send a 6-digit OTP to your registered number
                    </p>

                    <!-- Phone display -->
                    <div class="text-center mb-4 phone-display-box">
                        <div class="phone-display-label">Registered Mobile</div>
                        <div class="phone-display"><?= htmlspecialchars($designer['personal_contact']) ?></div>
                    </div>

                    <div id="alertBox" class="mb-3" style="display:none;"></div>

                    <!-- Step 1: Send OTP -->
                    <div id="stepSend">
                        <button type="button" class="btn-send-otp" id="sendOtpBtn" onclick="sendOTP()">
                            <i class="bi bi-send me-2"></i>Send OTP
                        </button>
                        <p class="otp-helper-text">
                            OTP will be sent via SMS
                        </p>
                    </div>

                    <!-- Step 2: Enter OTP -->
                    <div id="stepVerify" style="display:none;">
                        <p class="text-center text-muted small">
                            Enter the 6-digit OTP sent to your phone
                        </p>
                        <div class="otp-inputs">
                            <input type="text" class="otp-input" maxlength="1" inputmode="numeric" id="o1"
                                   oninput="otpMove(this,null,'o2')" onkeydown="otpKey(event,this,null,'o2')">
                            <input type="text" class="otp-input" maxlength="1" inputmode="numeric" id="o2"
                                   oninput="otpMove(this,'o1','o3')" onkeydown="otpKey(event,this,'o1','o3')">
                            <input type="text" class="otp-input" maxlength="1" inputmode="numeric" id="o3"
                                   oninput="otpMove(this,'o2','o4')" onkeydown="otpKey(event,this,'o2','o4')">
                            <input type="text" class="otp-input" maxlength="1" inputmode="numeric" id="o4"
                                   oninput="otpMove(this,'o3','o5')" onkeydown="otpKey(event,this,'o3','o5')">
                            <input type="text" class="otp-input" maxlength="1" inputmode="numeric" id="o5"
                                   oninput="otpMove(this,'o4','o6')" onkeydown="otpKey(event,this,'o4','o6')">
                            <input type="text" class="otp-input" maxlength="1" inputmode="numeric" id="o6"
                                   oninput="otpMove(this,'o5',null)" onkeydown="otpKey(event,this,'o5',null)">
                        </div>
                        <button type="button" class="btn-verify-otp" id="verifyOtpBtn"
                                onclick="verifyOTP()" disabled>
                            <i class="bi bi-shield-check me-2"></i>Verify OTP
                        </button>
                        <div id="resendTimer"></div>
                        <div class="text-center mt-2">
                            <button type="button" id="resendBtn" onclick="sendOTP(true)" class="resend-otp-link">
                                <i class="bi bi-arrow-repeat me-1"></i>Resend OTP
                            </button>
                        </div>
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
let resendCountdown = null;

async function sendOTP(isResend = false) {
    const btn = document.getElementById('sendOtpBtn');
    if (btn) { btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending...'; }
    document.getElementById('resendBtn').style.display = 'none';
    try {
        const res  = await fetch(BASE_URL + '/designer/verify/phone/send', { method: 'POST' });
        const data = await res.json();
        if (data.success) {
            showAlert(true, 'OTP sent to ' + (data.mobile ? data.mobile.substring(0,5) + 'XXXXX' : 'your phone'));
            document.getElementById('stepSend').style.display   = 'none';
            document.getElementById('stepVerify').style.display = 'block';
            document.getElementById('o1').focus();
            startResendTimer(60);
        } else {
            showAlert(false, data.message || 'Failed to send OTP.');
            if (btn) { btn.disabled = false; btn.innerHTML = '<i class="bi bi-send me-2"></i>Send OTP'; }
        }
    } catch(e) {
        showAlert(false, 'Network error. Please try again.');
        if (btn) { btn.disabled = false; btn.innerHTML = '<i class="bi bi-send me-2"></i>Send OTP'; }
    }
}

function otpMove(input, prevId, nextId) {
    input.value = input.value.replace(/\D/g, '');
    input.classList.toggle('filled', input.value !== '');
    if (input.value && nextId) document.getElementById(nextId).focus();
    checkOtpFilled();
}

function otpKey(e, input, prevId, nextId) {
    if (e.key === 'Backspace' && !input.value && prevId) document.getElementById(prevId).focus();
    if (e.key === 'ArrowLeft'  && prevId) document.getElementById(prevId).focus();
    if (e.key === 'ArrowRight' && nextId) document.getElementById(nextId).focus();
}

function checkOtpFilled() {
    const filled = ['o1','o2','o3','o4','o5','o6'].every(id => document.getElementById(id).value !== '');
    document.getElementById('verifyOtpBtn').disabled = !filled;
}

function getOtpValue() {
    return ['o1','o2','o3','o4','o5','o6'].map(id => document.getElementById(id).value).join('');
}

async function verifyOTP() {
    const btn     = document.getElementById('verifyOtpBtn');
    const otpCode = getOtpValue();
    btn.disabled  = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Verifying...';
    const fd = new FormData();
    fd.append('otp_code', otpCode);
    try {
        const res  = await fetch(BASE_URL + '/designer/verify/phone/verify', { method: 'POST', body: fd });
        const data = await res.json();
        if (data.success) {
            showAlert(true, data.message);
            setTimeout(() => window.location.href = data.redirect || BASE_URL + '/designer/dashboard', 1500);
        } else {
            showAlert(false, data.message || 'Verification failed.');
            ['o1','o2','o3','o4','o5','o6'].forEach(id => {
                const el = document.getElementById(id);
                el.value = ''; el.classList.remove('filled');
            });
            document.getElementById('o1').focus();
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-shield-check me-2"></i>Verify OTP';
        }
    } catch(e) {
        showAlert(false, 'Network error. Please try again.');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-shield-check me-2"></i>Verify OTP';
    }
}

function startResendTimer(seconds) {
    const timerEl   = document.getElementById('resendTimer');
    const resendBtn = document.getElementById('resendBtn');
    resendBtn.style.display = 'none';
    let remaining = seconds;
    clearInterval(resendCountdown);
    resendCountdown = setInterval(() => {
        timerEl.textContent = 'Resend OTP in ' + remaining + 's';
        remaining--;
        if (remaining < 0) {
            clearInterval(resendCountdown);
            timerEl.textContent = '';
            resendBtn.style.display = 'inline-block';
        }
    }, 1000);
}

function showAlert(success, msg) {
    const box = document.getElementById('alertBox');
    box.style.display = 'block';
    box.innerHTML = `<div class="alert alert-${success ? 'success' : 'danger'} d-flex gap-2 py-2 mb-0">
        <i class="bi bi-${success ? 'check' : 'exclamation'}-circle-fill mt-1 flex-shrink-0"></i>
        <div>${msg}</div></div>`;
}

// Handle paste into OTP boxes
document.addEventListener('paste', function(e) {
    if (!e.target.classList.contains('otp-input')) return;
    e.preventDefault();
    const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g,'').substring(0,6);
    const ids = ['o1','o2','o3','o4','o5','o6'];
    pasted.split('').forEach((char, i) => {
        if (ids[i]) { const el = document.getElementById(ids[i]); el.value = char; el.classList.add('filled'); }
    });
    checkOtpFilled();
    const nextIdx = Math.min(pasted.length, 5);
    document.getElementById(ids[nextIdx]).focus();
});

function toggleSidebar() { document.getElementById('sidebar').classList.toggle('open'); }
</script>
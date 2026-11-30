<?php 
$pageCss = ['designer', 'style'];
ob_start(); 
?>

<div class="designer-status-page">
    <div class="status-container">

        <div class="status-header">
            <h1>Set New Password</h1>
            <p>Choose a strong password for your account</p>
        </div>

        <div class="status-card">

            <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert-danger d-flex align-items-start gap-2 mb-4" style="border-radius:4px;">
                    <i class="bi bi-exclamation-circle-fill mt-1"></i>
                    <div><?= htmlspecialchars($_SESSION['error']) ?></div>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <form action="<?= BASE_URL ?>/designer/reset-password" method="POST" id="resetForm">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

                <!-- New Password -->
                <div class="status-form-group">
                    <label>New Password</label>
                    <div style="position:relative;">
                        <input type="password" name="password" id="password"
                               class="status-form-input" required
                               placeholder="At least 8 characters"
                               style="padding-right:44px;"
                               oninput="checkStrength(this.value)">
                        <button type="button" onclick="togglePwd('password', this)"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#aaa;cursor:pointer;padding:0;font-size:1rem;">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <!-- Strength meter -->
                    <div style="margin-top:8px;">
                        <div style="height:4px;border-radius:4px;background:#e9ecef;overflow:hidden;">
                            <div id="strengthBar" style="height:100%;width:0;border-radius:4px;transition:all .3s;"></div>
                        </div>
                        <div id="strengthText" style="font-size:.72rem;margin-top:4px;color:#aaa;"></div>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="status-form-group">
                    <label>Confirm New Password</label>
                    <div style="position:relative;">
                        <input type="password" name="password_confirm" id="password_confirm"
                               class="status-form-input" required
                               placeholder="Re-enter your new password"
                               style="padding-right:44px;"
                               oninput="checkMatch()">
                        <button type="button" onclick="togglePwd('password_confirm', this)"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#aaa;cursor:pointer;padding:0;font-size:1rem;">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div id="matchText" style="font-size:.72rem;margin-top:4px;"></div>
                </div>

                <button type="submit" class="btn-check-status" id="submitBtn">
                    <i class="bi bi-lock-fill me-2"></i>Reset Password
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="text-muted small">
                    <a href="<?= BASE_URL ?>/designer/login">Back to Login</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<script>
function togglePwd(fieldId, btn) {
    const input = document.getElementById(fieldId);
    const icon  = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

function checkStrength(val) {
    const bar  = document.getElementById('strengthBar');
    const text = document.getElementById('strengthText');
    let score  = 0;
    if (val.length >= 8)                    score++;
    if (/[A-Z]/.test(val))                 score++;
    if (/[0-9]/.test(val))                 score++;
    if (/[^A-Za-z0-9]/.test(val))          score++;

    const levels = [
        { w: '25%', color: '#dc3545', label: 'Weak' },
        { w: '50%', color: '#fd7e14', label: 'Fair' },
        { w: '75%', color: '#ffc107', label: 'Good' },
        { w: '100%',color: '#28a745', label: 'Strong' },
    ];
    const lv = levels[score - 1] || { w: '0', color: '#e9ecef', label: '' };
    bar.style.width       = lv.w;
    bar.style.background  = lv.color;
    text.textContent      = lv.label;
    text.style.color      = lv.color;
    checkMatch();
}

function checkMatch() {
    const p1  = document.getElementById('password').value;
    const p2  = document.getElementById('password_confirm').value;
    const txt = document.getElementById('matchText');
    if (!p2) { txt.textContent = ''; return; }
    if (p1 === p2) {
        txt.textContent  = '✓ Passwords match';
        txt.style.color  = '#28a745';
    } else {
        txt.textContent  = '✗ Passwords do not match';
        txt.style.color  = '#dc3545';
    }
}

document.getElementById('resetForm').addEventListener('submit', function(e) {
    const p1 = document.getElementById('password').value;
    const p2 = document.getElementById('password_confirm').value;
    if (p1.length < 8) {
        e.preventDefault();
        alert('Password must be at least 8 characters.');
        return;
    }
    if (p1 !== p2) {
        e.preventDefault();
        alert('Passwords do not match.');
    }
});
</script>
<?php 
$pageCss = ['designer', 'style'];
ob_start(); ?>

<div class="designer-status-page">
    <div class="status-container">

        <div class="status-header">
            <h1>Designer Login</h1>
            <p>Access your designer account</p>
        </div>

        <div class="status-card">

            <?php if (!empty($_SESSION['success'])): ?>
                <div class="alert alert-success d-flex align-items-start gap-2 mb-4" style="border-radius:10px;">
                    <i class="bi bi-check-circle-fill mt-1"></i>
                    <div><?= htmlspecialchars($_SESSION['success']) ?></div>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert-danger d-flex align-items-start gap-2 mb-4" style="border-radius:10px;">
                    <i class="bi bi-exclamation-circle-fill mt-1"></i>
                    <div><?= htmlspecialchars($_SESSION['error']) ?></div>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <form action="<?= BASE_URL ?>/designer/login" method="POST">

                <div class="status-form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="status-form-input" required
                           placeholder="Enter your email"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>

                <div class="status-form-group">
                    <label class="d-flex justify-content-between align-items-center">
                        <span>Password</span>
                        <a href="<?= BASE_URL ?>/designer/forgot-password" class="text_link">
                            Forgot password?
                        </a>
                    </label>
                    <div style="position:relative;">
                        <input type="password" name="password" id="loginPassword"
                               class="status-form-input" required
                               placeholder="Enter your password"
                               style="padding-right:44px;">
                        <button type="button" onclick="toggleLoginPwd(this)"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#aaa;cursor:pointer;padding:0;font-size:1rem;">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-check-status">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="text-muted small">
                    <a href="<?= BASE_URL ?>/designer/register" class="text_link">Apply as Designer</a> |
                    <a href="<?= BASE_URL ?>/designer/status" class="text_link">Check Application Status</a>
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
function toggleLoginPwd(btn) {
    const input = document.getElementById('loginPassword');
    const icon  = btn.querySelector('i');
    if (input.type === 'password') {
        input.type     = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type     = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>
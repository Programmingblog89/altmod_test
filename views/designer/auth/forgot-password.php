<?php 
$pageCss = ['designer', 'style'];
ob_start(); 
?>

<div class="designer-status-page">
    <div class="status-container">

        <div class="status-header">
            <h1>Forgot Password</h1>
            <p>Enter your email and we'll send you a reset link</p>
        </div>

        <div class="status-card">

            <?php if (!empty($_SESSION['success'])): ?>
                <div class="alert alert-success d-flex align-items-start gap-2 mb-4" style="border-radius:4px;">
                    <i class="bi bi-check-circle-fill mt-1"></i>
                    <div><?= htmlspecialchars($_SESSION['success']) ?></div>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert-danger d-flex align-items-start gap-2 mb-4" style="border-radius:4px;">
                    <i class="bi bi-exclamation-circle-fill mt-1"></i>
                    <div><?= htmlspecialchars($_SESSION['error']) ?></div>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <form action="<?= BASE_URL ?>/designer/forgot-password" method="POST">

                <div class="status-form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="status-form-input" required
                           placeholder="Enter your registered email"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>

                <button type="submit" class="btn-check-status">
                    <i class="bi bi-send me-2"></i>Send Reset Link
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="text-muted small">
                    Remember your password?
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
<?php 
$pageCss = ['style'];
ob_start(); 
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card auth-card shadow-lg mt-5 mb-5">
                <div class="card-body p-5">
                    <h3 class="text-center mb-1 fw-bold">Create Account</h3>
                    <p class="text-center text-muted mb-4">Join altMod today</p>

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
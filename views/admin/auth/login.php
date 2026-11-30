<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'AltMod - Admin Login' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/admin.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@600;700;800&display=swap" rel="stylesheet">
</head>
<body class="login-page d-flex align-items-stretch overflow-hidden" style="min-height:100vh;">

<div class="login-left">
    <div class="left-top">
        <img src="<?= BASE_URL ?>/public/images/settings/<?= $settings['site_logo'] ?? 'logo.png' ?>"
             class="left-logo" alt="AltMod">

        <div class="left-tagline">
            <h1>Fashion<br>Redefined<br>By Design.</h1>
            <p>Manage your collections, designers, and orders from one powerful admin panel.</p>
        </div>
    </div>

    <div class="left-bottom">
        <div class="dot active"></div>
        <div class="dot"></div>
        <div class="dot"></div>
    </div>
</div>

<div class="login-right">

    <div class="right-header">
        <div class="welcome">Welcome <span>Back</span></div>
        <p>Sign in to your admin account to continue</p>
    </div>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert-danger">
            <i class="bi bi-exclamation-circle-fill"></i>
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>/auth/login" method="POST">
        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

        <div class="mb-4">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="email@gmail.com" required>
        </div>

        <div class="mb-2">
            <label class="form-label">Password</label>
            <div class="password-wrapper">
                <input type="password" name="password" id="passwordInput" class="form-control" placeholder="••••••••" required>
                <button type="button" class="toggle-password" id="togglePassword" tabindex="-1">
                    <i class="bi bi-eye" id="toggleIcon"></i>
                </button>
            </div>
        </div>

        <div class="form-divider"></div>

        <button type="submit" class="btn-login">
            <i class="bi bi-box-arrow-in-right"></i>
            Sign In to Admin
        </button>
    </form>

    <div class="right-footer">
        &copy; <?= date('Y') ?> AltMod Fashion &mdash; All rights reserved.
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="<?= BASE_URL ?>/public/js/script.js"></script>

<script>
document.getElementById('togglePassword').addEventListener('click', function() {
    var input = document.getElementById('passwordInput');
    var icon  = document.getElementById('toggleIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
});
</script>

</body>
</html>
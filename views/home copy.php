<?php ob_start(); ?>

<div class="container">
    <div class="row mt-5">
        <div class="col-md-12 text-center">
            <h1 class="display-4">Welcome to AltMod</h1>
            <p class="lead">Your Premier Fashion Design E-commerce Platform</p>
            
            <?php if (!isset($_SESSION['user_id'])): ?>
                <div class="mt-4">
                    <a href="<?= BASE_URL ?>/login" class="btn btn-primary btn-lg me-2">Login</a>
                    <a href="<?= BASE_URL ?>/register" class="btn btn-outline-primary btn-lg">Register</a>
                </div>
            <?php else: ?>
                <div class="mt-4">
                    <a href="<?= BASE_URL ?>/dashboard" class="btn btn-primary btn-lg">Go to Dashboard</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <h3>For Users</h3>
                    <p>Browse and purchase exclusive fashion designs from talented designers</p>
                    <a href="<?= BASE_URL ?>/login" class="btn btn-primary">Shop Now</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <h3>For Designers</h3>
                    <p>Showcase your creativity and sell your unique fashion designs</p>
                    <a href="<?= BASE_URL ?>/designer/login" class="btn btn-success">Designer Portal</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <h3>For Admins</h3>
                    <p>Manage the platform, users, and oversee all operations</p>
                    <a href="<?= BASE_URL ?>/auth/login" class="btn btn-danger">Admin Panel</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>
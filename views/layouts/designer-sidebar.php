<?php
$uri      = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$segments = explode('/', trim($uri, '/'));
$current  = $segments[0] ?? '';   // 'designer'
$page     = $segments[1] ?? '';   // 'dashboard', 'products', 'orders', 'profile', 'onboarding', etc.

function sidebarActive(array $pages, string $page): string {
    return in_array($page, $pages) ? 'active' : '';
}
?>

<aside class="dash-sidebar" id="sidebar">
    <nav class="sidebar-nav">
        <div class="nav-section-title">Main</div>

        <a href="<?= BASE_URL ?>/designer/dashboard"
           class="sidebar-link <?= sidebarActive(['dashboard'], $page) ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="<?= BASE_URL ?>/designer/products"
           class="sidebar-link <?= sidebarActive(['products'], $page) ?>">
            <i class="bi bi-box-seam"></i> My Products
        </a>

        <a href="<?= BASE_URL ?>/designer/orders"
           class="sidebar-link <?= sidebarActive(['orders'], $page) ?>">
            <i class="bi bi-cart-check"></i> Orders
        </a>

        <div class="nav-section-title nav-section-spaced">Account</div>

        <a href="<?= BASE_URL ?>/designer/profile"
           class="sidebar-link <?= sidebarActive(['profile'], $page) ?>">
            <i class="bi bi-person-circle"></i> My Profile
        </a>

        <a href="<?= BASE_URL ?>/designer/onboarding/setup"
           class="sidebar-link <?= sidebarActive(['onboarding'], $page) ?>">
            <i class="bi bi-gear"></i> Account Setup
        </a>

        <a href="<?= BASE_URL ?>/designer/logout"
           class="sidebar-link <?= sidebarActive(['logout'], $page) ?>">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>

    </nav>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center gap-2">
            <?php if (!empty($designer['photo_file'])): ?>
                <img src="<?= BASE_URL ?>/public/<?= htmlspecialchars($designer['photo_file']) ?>"
                     class="sidebar-avatar" alt="Photo">
            <?php else: ?>
                <div class="sidebar-avatar-placeholder">
                    <i class="bi bi-person-fill"></i>
                </div>
            <?php endif; ?>

            <div class="sidebar-user-info">
                <div class="sidebar-user-name">
                    <?= htmlspecialchars($designer['first_name'] ?? '') ?>
                </div>
                <div class="sidebar-user-role">Designer</div>
            </div>

            <a href="<?= BASE_URL ?>/designer/logout"
               class="ms-auto sidebar-logout-link"
               title="Logout">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </div>
</aside>
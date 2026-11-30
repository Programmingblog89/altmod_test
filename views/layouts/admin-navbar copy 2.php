<nav class="admin-navbar">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            
            <!-- Left Side -->
            <div class="d-flex align-items-center">
                <button id="sidebarToggleDesktop" class="btn btn-link text-dark d-none d-lg-block">
                    <i class="fas fa-bars"></i>
                </button>
                <h5 class="mb-0 ms-3"><?= $pageTitle ?? 'Dashboard' ?></h5>
            </div>
            
            <!-- Right Side -->
            <div class="d-flex align-items-center gap-3">
                
                <!-- Search -->
                <div class="search-box d-none d-md-block">
                    <input type="text" class="form-control form-control-sm" placeholder="Search...">
                    <i class="fas fa-search"></i>
                </div>
                
                <!-- Notifications -->
                <div class="dropdown">
                    <button class="btn btn-link text-dark position-relative" data-bs-toggle="dropdown">
                        <i class="fas fa-bell fa-lg"></i>
                        <span class="notification-badge">3</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end notification-dropdown">
                        <div class="dropdown-header">
                            <h6 class="mb-0">Notifications</h6>
                        </div>
                        <div class="notification-list">
                            <a href="#" class="dropdown-item">
                                <div class="d-flex">
                                    <div class="notification-icon bg-primary">
                                        <i class="fas fa-shopping-cart"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <p class="mb-0">New order #1234</p>
                                        <small class="text-muted">2 minutes ago</small>
                                    </div>
                                </div>
                            </a>
                            <a href="#" class="dropdown-item">
                                <div class="d-flex">
                                    <div class="notification-icon bg-success">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <p class="mb-0">New user registered</p>
                                        <small class="text-muted">1 hour ago</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <a href="<?= BASE_URL ?>/admin/notifications" class="dropdown-footer">
                            View All Notifications
                        </a>
                    </div>
                </div>
                
                <!-- Messages -->
                <div class="dropdown">
                    <button class="btn btn-link text-dark position-relative" data-bs-toggle="dropdown">
                        <i class="fas fa-envelope fa-lg"></i>
                        <span class="notification-badge">5</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <div class="dropdown-header">
                            <h6 class="mb-0">Messages</h6>
                        </div>
                        <a href="#" class="dropdown-item">
                            <div class="d-flex">
                                <img src="<?= BASE_URL ?>/public/images/avatar.jpg" class="rounded-circle me-2" width="40" height="40">
                                <div>
                                    <p class="mb-0">John Doe</p>
                                    <small class="text-muted">Hello, I have a question...</small>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                
                <!-- User Profile -->
                <div class="dropdown">
                    <button class="btn btn-link text-dark d-flex align-items-center" data-bs-toggle="dropdown">
                        <img src="<?= BASE_URL ?>/public/images/admin-avatar.jpg" 
                             class="rounded-circle me-2" width="35" height="35" 
                             alt="<?= htmlspecialchars($_SESSION['name']) ?>">
                        <span class="d-none d-md-inline"><?= htmlspecialchars($_SESSION['name']) ?></span>
                        <i class="fas fa-chevron-down ms-2"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/profile">
                            <i class="fas fa-user me-2"></i> My Profile
                        </a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/settings">
                            <i class="fas fa-cog me-2"></i> Settings
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/auth/logout">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a></li>
                    </ul>
                </div>
                
            </div>
        </div>
    </div>
</nav>
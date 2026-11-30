<nav class="admin-navbar">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">

            <div class="d-flex align-items-center">
                <div class="brand-bar"></div>
                <button id="sidebarToggleDesktop" class="btn-link d-none d-lg-block">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <rect x="1" y="3" width="14" height="1.5" rx="1" fill="white"/>
                        <rect x="1" y="7.25" width="14" height="1.5" rx="1" fill="white"/>
                        <rect x="1" y="11.5" width="14" height="1.5" rx="1" fill="white"/>
                    </svg>
                </button>
                <h5 class="page-title ms-3"><?= $pageTitle ?? 'Dashboard' ?></h5>
            </div>

            <div class="d-flex align-items-center gap-3">

                <div class="search-box d-none d-md-block">
                    <input type="text" placeholder="Search...">
                    <span class="search-icon">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                            <circle cx="5" cy="5" r="3.5" stroke="white" stroke-width="1.5"/>
                            <line x1="8" y1="8" x2="11" y2="11" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </span>
                </div>

                <div class="dropdown">
                    <button class="icon-btn" data-bs-toggle="dropdown">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M8 1.5C5.51 1.5 3.5 3.51 3.5 6v3.5L2 11h12l-1.5-1.5V6C12.5 3.51 10.49 1.5 8 1.5z" stroke="white" stroke-width="1.4" fill="none"/>
                            <path d="M6.5 13a1.5 1.5 0 003 0" stroke="white" stroke-width="1.4" stroke-linecap="round"/>
                        </svg>
                        <span class="badge">3</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end notification-dropdown">
                        <div class="dropdown-header">Notifications</div>
                        <div class="notification-list">
                            <a href="#" class="notif-item">
                                <div class="notif-icon">
                                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><path d="M1 4l5.5 4L12 4" stroke="white" stroke-width="1.3"/><rect x="1" y="2" width="11" height="9" rx="1.5" stroke="white" stroke-width="1.3"/></svg>
                                </div>
                                <div class="notif-text">
                                    <p>New order #1234</p>
                                    <small>2 minutes ago</small>
                                </div>
                            </a>
                            <a href="#" class="notif-item">
                                <div class="notif-icon success">
                                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><circle cx="6.5" cy="5" r="2.5" stroke="white" stroke-width="1.3"/><path d="M1.5 12c0-2.76 2.24-5 5-5s5 2.24 5 5" stroke="white" stroke-width="1.3" stroke-linecap="round"/></svg>
                                </div>
                                <div class="notif-text">
                                    <p>New user registered</p>
                                    <small>1 hour ago</small>
                                </div>
                            </a>
                        </div>
                        <a href="<?= BASE_URL ?>/admin/notifications" class="dropdown-footer">
                            View All Notifications
                        </a>
                    </div>
                </div>

                <div class="dropdown">
                    <button class="icon-btn" data-bs-toggle="dropdown">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <rect x="1.5" y="2.5" width="13" height="11" rx="1.5" stroke="white" stroke-width="1.4"/>
                            <path d="M1.5 5.5l6.5 4.5 6.5-4.5" stroke="white" stroke-width="1.4" stroke-linecap="round"/>
                        </svg>
                        <span class="badge">5</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <div class="dropdown-header">Messages</div>
                        <a href="#" class="notif-item">
                            <div class="avatar avatar-msg">JD</div>
                            <div class="notif-text">
                                <p>John Doe</p>
                                <small>Hello, I have a question...</small>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="dropdown">
                    <button class="profile-btn d-flex align-items-center" data-bs-toggle="dropdown">
                        <div class="avatar"><?= strtoupper(substr($_SESSION['name'], 0, 2)) ?></div>
                        <span class="profile-name d-none d-md-inline"><?= htmlspecialchars($_SESSION['name']) ?></span>
                        <span class="chevron">▾</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end profile-dropdown">
                        <li><a class="menu-item" href="<?= BASE_URL ?>/admin/profile">
                            <span class="mi-icon">
                                <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><circle cx="6.5" cy="4.5" r="2.5" stroke="currentColor" stroke-width="1.3"/><path d="M1 12c0-3.04 2.46-5.5 5.5-5.5S12 8.96 12 12" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
                            </span>
                            My Profile
                        </a></li>
                        <li><a class="menu-item" href="<?= BASE_URL ?>/admin/settings">
                            <span class="mi-icon">
                                <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><circle cx="6.5" cy="6.5" r="2" stroke="currentColor" stroke-width="1.3"/><path d="M6.5 1v1.5M6.5 10v1.5M1 6.5h1.5M10 6.5h1.5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
                            </span>
                            Settings
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="menu-item logout" href="<?= BASE_URL ?>/auth/logout">
                            <span class="mi-icon">
                                <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><path d="M5 1.5H2a1 1 0 00-1 1v8a1 1 0 001 1h3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/><path d="M9 9.5l3-3-3-3M12 6.5H5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
                            </span>
                            Logout
                        </a></li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</nav>
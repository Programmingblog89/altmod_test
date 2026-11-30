<aside id="sidebar" class="sidebar">
    <div class="sidebar-header">
        <h4 class="mb-0">
            <i class="fas fa-crown text-warning"></i>
            <span>AltMod Admin</span>
        </h4>
    </div>
    
    <div class="sidebar-body">
        <nav class="sidebar-nav">
            
            <!-- Dashboard -->
            <a href="<?= BASE_URL ?>/admin/dashboard" class="nav-item <?= $_SERVER['REQUEST_URI'] == '/admin/dashboard' ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            
            <!-- Products -->
            <div class="nav-item-group">
                <div class="nav-item-header">
                    <i class="fas fa-box"></i>
                    <span>Products</span>
                    <i class="fas fa-chevron-down ms-auto"></i>
                </div>
                <div class="nav-submenu">
                    <a href="<?= BASE_URL ?>/admin/products" class="nav-subitem">
                        <i class="fas fa-list"></i> All Products
                    </a>
                   
                    <a href="<?= BASE_URL ?>/admin/categories" class="nav-subitem">
                        <i class="fas fa-tags"></i> Categories
                    </a>
                    <a href="<?= BASE_URL ?>/admin/subcategories" class="nav-subitem">
                        <i class="fas fa-tags"></i> Sub Categories
                    </a>
                    <a href="<?= BASE_URL ?>/admin/brands" class="nav-subitem">
                        <i class="fas fa-star"></i>
                        <span>Brands</span>
                    </a>
                    <a href="<?= BASE_URL ?>/admin/designer-brands" class="nav-subitem">
                        <i class="fas fa-star"></i>
                        <span>Designer Brands</span>
                    </a>
                    <a class="nav-subitem" href="<?= BASE_URL ?>/admin/sizes">
                        <i class="fas fa-ruler-horizontal"></i> Sizes
                    </a>
                    <a class="nav-subitem" href="<?= BASE_URL ?>/admin/size-charts">
                        <i class="fas fa-ruler-combined"></i> Size Charts
                    </a>
                  
                </div>
            </div>

            <a href="<?= BASE_URL ?>/admin/discounts" class="nav-item">
                <i class="fas fa-percent"></i>
                <span>Discounts</span>
            </a>

            <a href="<?= BASE_URL ?>/admin/banners" class="nav-item">
                <i class="fas fa-images"></i>
                <span>Banners</span>
            </a>

            <div class="nav-item-group">
                <div class="nav-item-header">
                    <i class="fas fa-palette"></i>
                    <span>Customization</span>
                    <i class="fas fa-chevron-down ms-auto"></i>
                </div>
                <div class="nav-submenu">
                    <a href="<?= BASE_URL ?>/admin/customization/categories" class="nav-subitem">
                        <i class="fas fa-layer-group"></i> Categories
                    </a>
                    <a href="<?= BASE_URL ?>/admin/customization/options" class="nav-subitem">
                        <i class="fas fa-sliders-h"></i> Options
                    </a>
                    <a class="nav-subitem" href="<?= BASE_URL ?>/admin/customization/products">
                        <i class="fas fa-palette me-2"></i>Product Customizations
                    </a>
                    <a class="nav-subitem" href="<?= BASE_URL ?>/admin/customization/banners">
                        <i class="fas fa-image me-2"></i> Customizations Banner
                    </a>
                
                </div>
            </div>

            <div class="nav-item-group">
                <div class="nav-item-header">
                    <i class="fas fa-tshirt"></i>
                    <span>Garments</span>
                    <i class="fas fa-chevron-down ms-auto"></i>
                </div>
                <div class="nav-submenu">
                    <a href="<?= BASE_URL ?>/admin/garments/categories" class="nav-subitem">
                        <i class="fas fa-layer-group"></i> G Categories
                    </a>
                    <a href="<?= BASE_URL ?>/admin/garments/subcategories" class="nav-subitem">
                        <i class="fas fa-sliders-h"></i> G Subcategories
                    </a>
                
                </div>
            </div>

            
            <!-- Orders -->
            <a href="<?= BASE_URL ?>/admin/orders" class="nav-item">
                <i class="fas fa-box"></i>
                <span>Orders</span>
            </a>
            
            <!-- Users -->
            <a href="<?= BASE_URL ?>/admin/users" class="nav-item">
                <i class="fas fa-users"></i>
                <span>Users</span>
            </a>
            
            <!-- Designers -->
            <a href="<?= BASE_URL ?>/admin/designers" class="nav-item">
                <i class="fas fa-palette"></i>
                <span>Designers</span>
            </a>
            
            <!-- Shipments -->
            <a href="<?= BASE_URL ?>/admin/shipments" class="nav-item">
                <i class="fas fa-shipping-fast"></i>
                <span>Shipments</span>
            </a>
            
            <!-- Reviews -->
            <a href="<?= BASE_URL ?>/admin/reviews" class="nav-item">
                <i class="fas fa-star"></i> Reviews
                <?php if (($pendingReviews ?? 0) > 0): ?>
                    <span class="badge bg-warning ms-auto"><?= $pendingReviews ?></span>
                <?php endif; ?>
            </a>
            
            <!-- Settings -->
            <a href="<?= BASE_URL ?>/admin/settings" class="nav-item">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
            
        </nav>
    </div>
    
    <div class="sidebar-footer">
        <a href="<?= BASE_URL ?>/" class="btn btn-outline-light btn-sm w-100" target="_blank">
            <i class="fas fa-external-link-alt"></i> View Site
        </a>
    </div>
</aside>

<!-- Sidebar Toggle Button (Mobile) -->
<button id="sidebarToggle" class="sidebar-toggle d-lg-none">
    <i class="fas fa-bars"></i>
</button>
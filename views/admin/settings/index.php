<?php 
ob_start(); 
$pageTitle = 'Settings';
$breadcrumbs = [
    ['title' => 'Settings', 'url' => '']
];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>General Settings</h2>
    <div>
        <button type="button" class="btn btn-outline-secondary me-2" onclick="location.reload()">
            <i class="fas fa-sync-alt"></i> Refresh
        </button>
    </div>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        <?= $_SESSION['success'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <?= $_SESSION['error'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<form action="<?= BASE_URL ?>/admin/settings/update" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
    
    <div class="row">
        <div class="col-lg-3">
            <!-- Settings Navigation -->
            <div class="card sticky-top" style="top: 100px;">
                <div class="card-body">
                    <h6 class="mb-3">Settings Categories</h6>
                    <div class="nav flex-column nav-pills" role="tablist">
                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#general" type="button">
                            <i class="fas fa-cog me-2"></i> General
                        </button>
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#contact" type="button">
                            <i class="fas fa-address-book me-2"></i> Contact
                        </button>
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#social" type="button">
                            <i class="fas fa-share-alt me-2"></i> Social Media
                        </button>
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#business" type="button">
                            <i class="fas fa-briefcase me-2"></i> Business
                        </button>
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#email" type="button">
                            <i class="fas fa-envelope me-2"></i> Email
                        </button>
                         <button class="nav-link" data-bs-toggle="pill" data-bs-target="#banners" type="button">
                            <i class="fas fa-images me-2"></i> Banners
                        </button>
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#seo" type="button">
                            <i class="fas fa-search me-2"></i> SEO
                        </button>
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#system" type="button">
                            <i class="fas fa-server me-2"></i> System
                        </button>
                       
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-9">
            <div class="tab-content">
                
                <!-- General Settings -->
                <div class="tab-pane fade show active" id="general">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-cog me-2"></i> General Settings</h5>
                        </div>
                        <div class="card-body">
                            <?php if (isset($settings['general'])): ?>
                                <?php foreach ($settings['general'] as $setting): ?>
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">
                                            <?= ucwords(str_replace('_', ' ', $setting['setting_key'])) ?>
                                        </label>
                                        
                                        <?php if ($setting['setting_type'] === 'textarea'): ?>
                                            <textarea name="settings[<?= $setting['setting_key'] ?>]" 
                                                      class="form-control" rows="3"><?= htmlspecialchars($setting['setting_value']) ?></textarea>
                                        
                                        <?php elseif ($setting['setting_type'] === 'file'): ?>
                                            
                                            <?php if ($setting['setting_key'] === 'site_logo'): ?>
                                                <input type="file" name="logo" class="form-control" accept="image/*">
                                                <small class="text-muted">Recommended size: 200x60px</small>
                                            
                                            <?php elseif ($setting['setting_key'] === 'site_favicon'): ?>
                                                <input type="file" name="favicon" class="form-control" accept="image/*">
                                                <small class="text-muted">Recommended size: 32x32px or 16x16px</small>
                                            
                                            <?php elseif ($setting['setting_key'] === 'newdrop_thumbnail'): ?>
                                                <input type="file" name="newdrop_thumbnail" class="form-control" accept="image/*">
                                                <small class="text-muted">Site thumbnail for social media sharing (recommended: 1200x630px)</small>
                                            <?php endif; ?>
                                        
                                        <?php else: ?>
                                            <input type="<?= $setting['setting_type'] ?>" 
                                                   name="settings[<?= $setting['setting_key'] ?>]" 
                                                   class="form-control" 
                                                   value="<?= htmlspecialchars($setting['setting_value']) ?>">
                                        <?php endif; ?>
                                        
                                        <small class="text-muted">
                                            Last updated: <?= date('M d, Y H:i', strtotime($setting['updated_at'])) ?>
                                        </small>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Settings -->
                <div class="tab-pane fade" id="contact">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-address-book me-2"></i> Contact Settings</h5>
                        </div>
                        <div class="card-body">
                            <?php if (isset($settings['contact'])): ?>
                                <?php foreach ($settings['contact'] as $setting): ?>
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">
                                            <?= ucwords(str_replace('_', ' ', $setting['setting_key'])) ?>
                                        </label>
                                        <input type="<?= $setting['setting_type'] ?>" 
                                               name="settings[<?= $setting['setting_key'] ?>]" 
                                               class="form-control" 
                                               value="<?= htmlspecialchars($setting['setting_value']) ?>">
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Social Media Settings -->
                <div class="tab-pane fade" id="social">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-share-alt me-2"></i> Social Media Settings</h5>
                        </div>
                        <div class="card-body">
                            <?php if (isset($settings['social'])): ?>
                                <?php foreach ($settings['social'] as $setting): ?>
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">
                                            <i class="fab fa-<?= strtolower(str_replace('_url', '', $setting['setting_key'])) ?> me-2"></i>
                                            <?= ucwords(str_replace('_', ' ', $setting['setting_key'])) ?>
                                        </label>
                                        <input type="url" 
                                               name="settings[<?= $setting['setting_key'] ?>]" 
                                               class="form-control" 
                                               value="<?= htmlspecialchars($setting['setting_value']) ?>"
                                               placeholder="https://">
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Business Settings -->
                <div class="tab-pane fade" id="business">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-briefcase me-2"></i> Business Settings</h5>
                        </div>
                        <div class="card-body">
                            <?php if (isset($settings['business'])): ?>
                                <?php foreach ($settings['business'] as $setting): ?>
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">
                                            <?= ucwords(str_replace('_', ' ', $setting['setting_key'])) ?>
                                        </label>
                                        
                                        <?php if ($setting['setting_type'] === 'textarea'): ?>
                                            <textarea name="settings[<?= $setting['setting_key'] ?>]" 
                                                      class="form-control" rows="4"><?= htmlspecialchars($setting['setting_value']) ?></textarea>
                                        <?php else: ?>
                                            <input type="<?= $setting['setting_type'] ?>" 
                                                   name="settings[<?= $setting['setting_key'] ?>]" 
                                                   class="form-control" 
                                                   value="<?= htmlspecialchars($setting['setting_value']) ?>">
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Email Settings -->
                <div class="tab-pane fade" id="email">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-envelope me-2"></i> Email (SMTP) Settings</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Configure SMTP settings to send emails from the application.
                            </div>
                            
                            <?php if (isset($settings['email'])): ?>
                                <?php foreach ($settings['email'] as $setting): ?>
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">
                                            <?= ucwords(str_replace('_', ' ', $setting['setting_key'])) ?>
                                        </label>
                                        
                                        <?php if ($setting['setting_key'] === 'smtp_password'): ?>
                                            <input type="password" 
                                                   name="settings[<?= $setting['setting_key'] ?>]" 
                                                   class="form-control" 
                                                   value="<?= htmlspecialchars($setting['setting_value']) ?>"
                                                   placeholder="••••••••">
                                        <?php else: ?>
                                            <input type="<?= $setting['setting_type'] ?>" 
                                                   name="settings[<?= $setting['setting_key'] ?>]" 
                                                   class="form-control" 
                                                   value="<?= htmlspecialchars($setting['setting_value']) ?>">
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- SEO Settings -->
                <div class="tab-pane fade" id="seo">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-search me-2"></i> SEO Settings</h5>
                        </div>
                        <div class="card-body">
                            <?php if (isset($settings['seo'])): ?>
                                <?php foreach ($settings['seo'] as $setting): ?>
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">
                                            <?= ucwords(str_replace('_', ' ', $setting['setting_key'])) ?>
                                        </label>
                                        
                                        <?php if ($setting['setting_type'] === 'textarea'): ?>
                                            <textarea name="settings[<?= $setting['setting_key'] ?>]" 
                                                      class="form-control" rows="3"><?= htmlspecialchars($setting['setting_value']) ?></textarea>
                                        <?php else: ?>
                                            <input type="text" 
                                                   name="settings[<?= $setting['setting_key'] ?>]" 
                                                   class="form-control" 
                                                   value="<?= htmlspecialchars($setting['setting_value']) ?>">
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- System Settings -->
                <div class="tab-pane fade" id="system">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-server me-2"></i> System Settings</h5>
                        </div>
                        <div class="card-body">
                            <?php if (isset($settings['system'])): ?>
                                <?php foreach ($settings['system'] as $setting): ?>
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">
                                            <?= ucwords(str_replace('_', ' ', $setting['setting_key'])) ?>
                                        </label>
                                        
                                        <?php if ($setting['setting_type'] === 'boolean'): ?>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" 
                                                       type="checkbox" 
                                                       name="settings[<?= $setting['setting_key'] ?>]" 
                                                       value="1" 
                                                       <?= $setting['setting_value'] == '1' ? 'checked' : '' ?>>
                                                <label class="form-check-label">
                                                    <?= $setting['setting_value'] == '1' ? 'Enabled' : 'Disabled' ?>
                                                </label>
                                            </div>
                                        <?php elseif ($setting['setting_type'] === 'textarea'): ?>
                                            <textarea name="settings[<?= $setting['setting_key'] ?>]" 
                                                      class="form-control" rows="3"><?= htmlspecialchars($setting['setting_value']) ?></textarea>
                                        <?php else: ?>
                                            <input type="text" 
                                                   name="settings[<?= $setting['setting_key'] ?>]" 
                                                   class="form-control" 
                                                   value="<?= htmlspecialchars($setting['setting_value']) ?>">
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            
                            <hr class="my-4">
                            
                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-outline-danger" onclick="clearCache()">
                                    <i class="fas fa-trash me-2"></i> Clear Cache
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Banners Tab (NEW) -->
                <div class="tab-pane fade" id="banners">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="fas fa-images me-2"></i> Site Banners</h5>
                            <a href="<?= BASE_URL ?>/admin/settings/banners/add" class="btn btn-success btn-sm">
                                <i class="fas fa-plus me-2"></i> Add Banner
                            </a>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($banners)): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th style="width: 200px;">Image</th>
                                                <th>Title</th>
                                                <th>URL</th>
                                                <th style="width: 80px;">Order</th>
                                                <th style="width: 100px;">Type</th>
                                                <th style="width: 100px;">Status</th>
                                                <th style="width: 120px;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($banners as $banner): ?>
                                                <tr>
                                                    <td>
                                                        <img src="<?= BASE_URL ?>/public/images/settings/<?= htmlspecialchars($banner['banner_image']) ?>" 
                                                             alt="Banner" 
                                                             class="img-thumbnail"
                                                             style="max-height: 80px; max-width: 180px; object-fit: cover;">
                                                    </td>
                                                    <td>
                                                        <strong><?= htmlspecialchars($banner['banner_title'] ?? 'No Title') ?></strong>
                                                    </td>
                                                    <td>
                                                        <?php if ($banner['banner_url']): ?>
                                                            <a href="<?= htmlspecialchars($banner['banner_url']) ?>" 
                                                               target="_blank" 
                                                               class="text-truncate d-inline-block" 
                                                               style="max-width: 250px;"
                                                               title="<?= htmlspecialchars($banner['banner_url']) ?>">
                                                                <?= htmlspecialchars($banner['banner_url']) ?>
                                                                <i class="fas fa-external-link-alt ms-1 small"></i>
                                                            </a>
                                                        <?php else: ?>
                                                            <span class="text-muted">No URL</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-secondary"><?= $banner['display_order'] ?></span>
                                                    </td>
                                                    <td>
                                                        <?php if ($banner['is_newdrop']): ?>
                                                            <span class="badge bg-success">New Drop</span>
                                                        <?php else: ?>
                                                          **
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($banner['is_active']): ?>
                                                            <span class="badge bg-success">Active</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary">Inactive</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    
                                                    <td>
                                                        <a href="<?= BASE_URL ?>/admin/settings/banners/edit/<?= $banner['id'] ?>" 
                                                           class="btn btn-sm btn-outline-primary"
                                                           title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <form method="POST" 
                                                              action="<?= BASE_URL ?>/admin/settings/banners/delete/<?= $banner['id'] ?>" 
                                                              class="d-inline"
                                                              onsubmit="return confirm('Delete this banner?')">
                                                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-5 text-muted">
                                    <i class="fas fa-images fa-4x mb-3 opacity-25"></i>
                                    <p class="mb-0">No banners added yet. Click "Add Banner" to create your first banner.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
            </div>
            
            <!-- Save Button (Fixed at bottom) -->
            <div class="card mt-4 sticky-bottom">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-info-circle text-muted me-2"></i>
                            <small class="text-muted">Make sure to save your changes before leaving this page</small>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i> Save All Settings
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
function clearCache() {
    if (confirm('Are you sure you want to clear the cache?')) {
        window.location.href = '<?= BASE_URL ?>/admin/settings/clear-cache';
    }
}

// Auto-save indication
let formChanged = false;
document.querySelectorAll('input, textarea, select').forEach(element => {
    element.addEventListener('change', function() {
        formChanged = true;
    });
});

window.addEventListener('beforeunload', function(e) {
    if (formChanged) {
        e.preventDefault();
        e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
    }
});

document.querySelector('form').addEventListener('submit', function() {
    formChanged = false;
});
</script>

<style>
.nav-pills .nav-link {
    color: #666;
    margin-bottom: 5px;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.nav-pills .nav-link:hover {
    background-color: #f8f9fa;
}

.nav-pills .nav-link.active {
    background-color: #007bff;
    color: white;
}

.sticky-top {
    top: 100px;
}

.sticky-bottom {
    position: sticky;
    bottom: 20px;
    z-index: 1000;
}
</style>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>
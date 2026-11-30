<?php 
ob_start(); 
$pageTitle = 'View Size Chart';
$breadcrumbs = [
    ['title' => 'Size Charts', 'url' => '/admin/size-charts'],
    ['title' => 'View Size Chart', 'url' => '']
];
?>
<div class="row">
    <div class="col-lg-10 m-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><?= htmlspecialchars($chart['chart_name']) ?></h5>
                <div>
                    <a href="<?= BASE_URL ?>/admin/size-charts/edit/<?= $chart['id'] ?>" class="btn btn-sm btn-primary">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="<?= BASE_URL ?>/admin/size-charts" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                
                <!-- Chart Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <th width="150">Category:</th>
                                <td>
                                    <?php if ($chart['category_name']): ?>
                                        <span class="badge bg-primary"><?= htmlspecialchars($chart['category_name']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">Not assigned</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Subcategory:</th>
                                <td>
                                    <?php if ($chart['subcategory_name']): ?>
                                        <span class="badge bg-info"><?= htmlspecialchars($chart['subcategory_name']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">Not assigned</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    <?php if ($chart['is_active']): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Inactive</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Description:</th>
                                <td><?= $chart['description'] ? nl2br(htmlspecialchars($chart['description'])) : '<span class="text-muted">No description</span>' ?></td>
                            </tr>
                        </table>
                    </div>
                    
                    <?php if ($chart['chart_image']): ?>
                    <div class="col-md-6">
                        <div class="text-center">
                            <label class="d-block mb-2 fw-bold">Size Chart Image:</label>
                            <img src="<?= BASE_URL ?>/public/images/size_charts/<?= htmlspecialchars($chart['chart_image']) ?>" 
                                 class="img-fluid border rounded" style="max-height: 300px;">
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Measurements Table -->
                <h5 class="border-bottom pb-2 mb-3">
                    <i class="fas fa-ruler-horizontal"></i> Measurements
                </h5>
                
                <?php if (!empty($chart['measurements'])): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Size</th>
                                    <th>Chest</th>
                                    <th>Waist</th>
                                    <th>Hip</th>
                                    <th>Shoulder</th>
                                    <th>Sleeve</th>
                                    <th>Length</th>
                                    <th>Inseam</th>
                                    <th>Neck</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($chart['measurements'] as $measurement): ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars($measurement['size_code']) ?></strong>
                                            <small class="d-block text-muted"><?= htmlspecialchars($measurement['size_name']) ?></small>
                                        </td>
                                        <td><?= htmlspecialchars($measurement['chest'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($measurement['waist'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($measurement['hip'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($measurement['shoulder'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($measurement['sleeve'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($measurement['length'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($measurement['inseam'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($measurement['neck'] ?? '-') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> No measurements have been added to this size chart yet.
                    </div>
                <?php endif; ?>
                
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>
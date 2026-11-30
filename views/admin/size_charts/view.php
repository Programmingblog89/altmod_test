<?php 
ob_start(); 
$pageTitle = 'View Size Chart';
$breadcrumbs = [
    ['title' => 'Size Charts', 'url' => '/admin/size-charts'],
    ['title' => 'View Size Chart', 'url' => '']
];
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@600;700&display=swap');

:root {
    --red: #eb2627;
    --red-dark: #c41f20;
    --black: #000000;
    --white: #ffffff;
    --gray-50: #fafafa;
    --gray-100: #f3f3f3;
    --gray-200: #e8e8e8;
    --gray-400: #a0a0a0;
    --gray-600: #555555;
    --radius: 4px;
}

body, .card, .form-control {
    font-family: 'Barlow', sans-serif;
}

.card {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    background: var(--white);
    overflow: hidden;
}

.card-header {
    background: var(--black);
    padding: 14px 24px;
    border-bottom: none;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.card-header h5 {
    color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 1.15rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.card-header h5::before {
    content: '';
    display: inline-block;
    width: 4px;
    height: 20px;
    background: var(--red);
    border-radius: 2px;
    flex-shrink: 0;
}

.card-header-actions {
    display: flex;
    gap: 8px;
    align-items: center;
}

.btn-edit {
    background: var(--red);
    border: none;
    border-radius: var(--radius);
    color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 0.78rem;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    padding: 7px 16px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background 0.15s;
}

.btn-edit:hover {
    background: var(--red-dark);
    color: var(--white);
}

.btn-back {
    background: transparent;
    border: 1.5px solid #444;
    border-radius: var(--radius);
    color: #ccc;
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 0.78rem;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    padding: 6px 14px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background 0.15s, color 0.15s, border-color 0.15s;
}

.btn-back:hover {
    background: #fff;
    border-color: #fff;
    color: var(--black);
}

.card-body {
    padding: 28px;
    background: var(--white);
}

/* Info table */
.info-table {
    width: 100%;
    font-size: 0.875rem;
    border-collapse: collapse;
}

.info-table tr {
    border-bottom: 1px solid var(--gray-200);
}

.info-table tr:last-child {
    border-bottom: none;
}

.info-table th {
    font-weight: 600;
    font-size: 0.75rem;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--gray-600);
    padding: 10px 14px 10px 0;
    width: 140px;
    vertical-align: top;
    white-space: nowrap;
}

.info-table td {
    padding: 10px 0;
    color: var(--black);
    vertical-align: top;
    font-size: 0.875rem;
}

/* Badges */
.badge {
    border-radius: 2px;
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 600;
    letter-spacing: 0.05em;
    font-size: 0.72rem;
    padding: 3px 9px;
}

.badge.bg-primary { background: var(--red) !important; color: var(--white) !important; }
.badge.bg-info    { background: var(--black) !important; color: var(--white) !important; }
.badge.bg-success { background: #16a34a !important; }
.badge.bg-danger  { background: var(--red) !important; }

.text-muted {
    color: var(--gray-400) !important;
    font-size: 0.85rem;
}

/* Chart image preview */
.chart-image-wrap {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    overflow: hidden;
    display: inline-block;
}

.chart-image-wrap img {
    max-height: 280px;
    display: block;
}

.image-label {
    font-weight: 600;
    font-size: 0.75rem;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--gray-600);
    margin-bottom: 10px;
    display: block;
}

/* Section header */
.section-header {
    background: var(--black);
    padding: 9px 16px;
    margin: 28px -28px 20px -28px;
    display: flex;
    align-items: center;
}

.section-header h5 {
    color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 600;
    font-size: 0.85rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
    border: none;
}

.section-header h5 i {
    color: var(--red);
}

/* Measurements table */
.table {
    font-size: 0.85rem;
    font-family: 'Barlow', sans-serif;
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    overflow: hidden;
    margin: 0;
}

.table thead th {
    background: var(--black);
    color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 600;
    font-size: 0.73rem;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    padding: 10px 12px;
    border: none;
    white-space: nowrap;
}

.table tbody tr {
    border-bottom: 1px solid var(--gray-200);
    transition: background 0.1s;
}

.table tbody tr:last-child {
    border-bottom: none;
}

.table tbody tr:hover {
    background: #fff5f5;
}

.table tbody td {
    padding: 9px 12px;
    vertical-align: middle;
    border: none;
    border-right: 1px solid var(--gray-200);
    color: var(--black);
}

.table tbody td:last-child {
    border-right: none;
}

.table tbody td strong {
    font-size: 0.875rem;
}

.table tbody td small {
    font-size: 0.72rem;
    color: var(--gray-400);
}

/* Empty alert */
.alert-info {
    background: #fff5f5;
    border: 1.5px solid var(--red);
    border-radius: var(--radius);
    color: var(--black);
    font-size: 0.85rem;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.alert-info i {
    color: var(--red);
}

/* Info section divider */
.info-divider {
    height: 1px;
    background: var(--gray-200);
    margin: 0 -28px 28px -28px;
}
</style>

<div class="row">
    <div class="col-lg-10 m-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><?= htmlspecialchars($chart['chart_name']) ?></h5>
                <div class="card-header-actions">
                    <a href="<?= BASE_URL ?>/admin/size-charts/edit/<?= $chart['id'] ?>" class="btn-edit">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="<?= BASE_URL ?>/admin/size-charts" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <table class="info-table">
                            <tr>
                                <th>Category</th>
                                <td>
                                    <?php if ($chart['category_name']): ?>
                                        <span class="badge bg-primary"><?= htmlspecialchars($chart['category_name']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">Not assigned</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Subcategory</th>
                                <td>
                                    <?php if ($chart['subcategory_name']): ?>
                                        <span class="badge bg-info"><?= htmlspecialchars($chart['subcategory_name']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">Not assigned</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <?php if ($chart['is_active']): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Inactive</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td><?= $chart['description'] ? nl2br(htmlspecialchars($chart['description'])) : '<span class="text-muted">No description</span>' ?></td>
                            </tr>
                        </table>
                    </div>
                    
                    <?php if ($chart['chart_image']): ?>
                    <div class="col-md-6">
                        <span class="image-label">Size Chart Image</span>
                        <div class="chart-image-wrap">
                            <img src="<?= BASE_URL ?>/public/images/size_charts/<?= htmlspecialchars($chart['chart_image']) ?>"
                                 class="img-fluid" alt="Size Chart">
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="info-divider"></div>

                <div class="section-header">
                    <h5><i class="fas fa-ruler-horizontal"></i> Measurements</h5>
                </div>
                
                <?php if (!empty($chart['measurements'])): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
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
                                        <td><?= htmlspecialchars($measurement['chest'] ?? '—') ?></td>
                                        <td><?= htmlspecialchars($measurement['waist'] ?? '—') ?></td>
                                        <td><?= htmlspecialchars($measurement['hip'] ?? '—') ?></td>
                                        <td><?= htmlspecialchars($measurement['shoulder'] ?? '—') ?></td>
                                        <td><?= htmlspecialchars($measurement['sleeve'] ?? '—') ?></td>
                                        <td><?= htmlspecialchars($measurement['length'] ?? '—') ?></td>
                                        <td><?= htmlspecialchars($measurement['inseam'] ?? '—') ?></td>
                                        <td><?= htmlspecialchars($measurement['neck'] ?? '—') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert-info">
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
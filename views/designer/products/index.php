<?php 
$pageCss = ['designer', 'style'];
ob_start();
?>

<div class="dash-wrap">

    <!-- ===================== SIDEBAR ===================== -->
    <?php require BASE_PATH . '/views/layouts/designer-sidebar.php'; ?>

    <div class="dash-main">

        <div class="row g-3 mb-4 p-2 products-page-header">
            <div class="col-md-9">
                <h4 class="fw-bold mb-0"><i class="bi bi-box-seam me-2"></i>My Products</h4>
                <p class="text-muted mb-0">Manage your product listings</p>
            </div>
            <div class="col-md-3 text-md-end">
                <a href="<?= BASE_URL ?>/designer/products/add" class="btn btn-sm product-add-btn">
                    <i class="bi bi-plus-lg me-1"></i> Add Product
                </a>
            </div>
        </div>

        <!-- Stats -->
        <div class="row g-3 mb-4 p-2">
            <div class="col-6 col-md-3">
                <div class="stat-box-product stat-box-total">
                    <div class="stat-box-value"><?= $stats['total'] ?? 0 ?></div>
                    <div class="stat-box-label">Total Products</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box-product stat-box-approved">
                    <div class="stat-box-value"><?= $stats['approved'] ?? 0 ?></div>
                    <div class="stat-box-label">Live / Approved</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box-product stat-box-review">
                    <div class="stat-box-value"><?= $stats['under_review'] ?? 0 ?></div>
                    <div class="stat-box-label">Under Review</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box-product stat-box-draft">
                    <div class="stat-box-value"><?= $stats['draft'] ?? 0 ?></div>
                    <div class="stat-box-label">Pending / Draft</div>
                </div>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="mb-4 d-flex flex-wrap gap-2 p-2">
            <button class="filter-tab active" onclick="filterProducts('all', this)">All</button>
            <button class="filter-tab" onclick="filterProducts('live', this)">Live</button>
            <button class="filter-tab" onclick="filterProducts('under_review', this)">Under Review</button>
            <button class="filter-tab" onclick="filterProducts('pending', this)">Draft</button>
            <button class="filter-tab" onclick="filterProducts('rejected', this)">Rejected</button>
        </div>

        <div id="alertBox"></div>

        <?php if (empty($products)): ?>
        <div class="empty-products-state">
            <i class="bi bi-box-seam empty-products-icon"></i>
            <h5 class="empty-products-title">No products yet</h5>
            <p class="empty-products-text">Add your first product to start selling on ALTmod</p>
            <a href="<?= BASE_URL ?>/designer/products/add" class="btn btn-sm product-add-btn">+ Add First Product</a>
        </div>
        <?php else: ?>
        <div class="row g-3 p-2" id="productGrid">
            <?php foreach ($products as $product):
                // Determine display status
                $reviewStatus = $product['review_status'] ?? 'pending';
                $isLive       = (int)$product['is_active'] === 1;
                $displayStatus = $isLive ? 'live' : $reviewStatus;

                $badgeMap = [
                    'live'         => ['badge-live',     'Live'],
                    'under_review' => ['badge-review',   'Under Review'],
                    'pending'      => ['badge-pending',  'Draft'],
                    'rejected'     => ['badge-rejected', 'Rejected'],
                ];
                [$bCls, $bLabel] = $badgeMap[$displayStatus] ?? ['badge-pending', 'Draft'];
            ?>
            <div class="col-md-4 col-lg-4 product-item" data-status="<?= $displayStatus ?>">
                <div class="product-card card">
                    <?php if ($product['primary_image']): ?>
                        <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($product['primary_image']) ?>"
                            class="product-img" alt="<?= htmlspecialchars($product['product_name']) ?>">
                    <?php else: ?>
                        <div class="product-img-placeholder"><i class="bi bi-image"></i></div>
                    <?php endif; ?>

                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <h6 class="mb-0 fw-bold product-card-title">
                                <?= htmlspecialchars($product['product_name']) ?>
                            </h6>
                            <span class="badge-status-sm <?= $bCls ?> ms-1"><?= $bLabel ?></span>
                        </div>

                        <div class="mb-2">
                            <?php if (!empty($product['category_name'])): ?>
                                <span class="product-card-category"><?= htmlspecialchars($product['category_name']) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="product-card-price mb-2">
                            ₹<?= number_format($product['product_price'], 0) ?>
                        </div>

                        <?php if ($displayStatus === 'rejected' && !empty($product['rejection_reason'])): ?>
                        <div class="alert alert-danger p-2 mb-2 product-rejection-note">
                            <strong>Rejected:</strong> <?= htmlspecialchars($product['rejection_reason']) ?>
                        </div>
                        <?php endif; ?>

                        <div class="d-flex gap-2 flex-wrap">
                            <?php if ($displayStatus === 'live'): ?>
                            <a href="<?= BASE_URL ?>/product/<?= $product['product_slug'] ?>" target="_blank"
                            class="btn btn-outline-success btn-sm flex-fill p-2 btn-view-live">View Live</a>

                            <?php elseif ($displayStatus === 'under_review'): ?>
                            <button class="btn btn-outline-secondary btn-sm flex-fill" disabled>Under Review</button>

                            <?php elseif (in_array($displayStatus, ['pending', 'rejected'])): ?>
                            <a href="<?= BASE_URL ?>/designer/products/edit/<?= $product['id'] ?>"
                            class="btn btn-outline-secondary btn-sm flex-fill btn-edit-product">Edit</a>
                            <button class="btn btn-submit-review btn-sm flex-fill"
                                    onclick="submitReview(<?= $product['id'] ?>)">Submit</button>
                            <?php endif; ?>

                            <?php if (!$isLive): ?>
                            <button class="btn btn-outline-danger btn-sm btn-delete-product" title="Delete"
                                    onclick="deleteProduct(<?= $product['id'] ?>)">
                                <i class="bi bi-trash"></i>
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>



<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<script>
function filterProducts(status, btn) {
    document.querySelectorAll('.filter-tab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.product-item').forEach(item => {
        item.style.display = (status === 'all' || item.dataset.status === status) ? '' : 'none';
    });
}

async function submitReview(productId) {
    if (!confirm('Submit this product for ALTmod review?')) return;
    try {
        const res  = await fetch(`<?= BASE_URL ?>/designer/products/submit/${productId}`, { method: 'POST' });
        const data = await res.json();
        showAlert(data.success ? 'success' : 'danger', data.message);
        if (data.success) setTimeout(() => location.reload(), 1200);
    } catch(e) { showAlert('danger', 'Server error'); }
}

async function deleteProduct(productId) {
    if (!confirm('Delete this product? This cannot be undone.')) return;
    try {
        const res  = await fetch(`<?= BASE_URL ?>/designer/products/delete/${productId}`, { method: 'POST' });
        const data = await res.json();
        showAlert(data.success ? 'success' : 'danger', data.message);
        if (data.success) setTimeout(() => location.reload(), 1000);
    } catch(e) { showAlert('danger', 'Server error'); }
}

function showAlert(type, msg) {
    const box = document.getElementById('alertBox');
    box.innerHTML = `<div class="alert alert-${type}"><i class="bi bi-${type==='success'?'check':'exclamation'}-circle me-2"></i>${msg}</div>`;
    setTimeout(() => box.innerHTML = '', 4000);
}
</script>
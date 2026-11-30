<?php 
ob_start(); 
$pageTitle = 'Products';
$breadcrumbs = [
    ['title' => 'Products', 'url' => '']
];

// Count pending for badge
$pendingCount = count(array_filter($products, fn($p) => in_array($p['review_status'] ?? '', ['pending', 'under_review'])));
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Product Management</h2>
    <a href="<?= BASE_URL ?>/admin/products/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Product
    </a>
</div>

<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- TABS -->
<ul class="nav nav-tabs mb-3" id="productTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link <?= ($activeTab ?? 'all') === 'all' ? 'active' : '' ?>"
                id="all-tab" data-bs-toggle="tab" data-bs-target="#tab-all"
                type="button" role="tab">
            <i class="fas fa-box me-1"></i> All Products
            <span class="badge bg-secondary ms-1"><?= count($products) ?></span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link <?= ($activeTab ?? 'all') === 'review' ? 'active' : '' ?>"
                id="review-tab" data-bs-toggle="tab" data-bs-target="#tab-review"
                type="button" role="tab">
            <i class="fas fa-clipboard-check me-1"></i> Review Queue
            <?php if ($pendingCount > 0): ?>
                <span class="badge bg-warning text-dark ms-1"><?= $pendingCount ?></span>
            <?php endif; ?>
        </button>
    </li>
</ul>

<div class="tab-content" id="productTabsContent">

    <!-- ================================================================ -->
    <!-- TAB 1 — ALL PRODUCTS                                             -->
    <!-- ================================================================ -->
    <div class="tab-pane fade <?= ($activeTab ?? 'all') === 'all' ? 'show active' : '' ?>"
         id="tab-all" role="tabpanel">

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="productsTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th>Designer</th>
                                <th>Category</th>
                                <th>Brand</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?= $product['id'] ?></td>
                                    <td>
                                        <?php if (!empty($product['primary_image'])): ?>
                                            <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($product['primary_image']) ?>"
                                                 class="img-thumbnail" width="60" height="60"
                                                 style="object-fit:cover;">
                                        <?php else: ?>
                                            <div class="bg-light text-center d-flex align-items-center justify-content-center"
                                                 style="width:60px;height:60px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($product['product_name']) ?></strong>
                                        <br><small class="text-muted"><?= htmlspecialchars($product['product_slug']) ?></small>
                                    </td>
                                    <td>
                                        <?php if (!empty($product['designer_name'])): ?>
                                            <strong><?= htmlspecialchars($product['designer_name']) ?></strong>
                                        <?php else: ?>
                                            <span class="text-muted">Not assigned</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary"><?= htmlspecialchars($product['category_name'] ?? 'N/A') ?></span>
                                        <?php if (!empty($product['sub_category_name'])): ?>
                                            <br><span class="badge bg-info mt-1"><?= htmlspecialchars($product['sub_category_name']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($product['brand_name'] ?? '-') ?></td>
                                    <td><strong>₹<?= number_format($product['product_price'], 2) ?></strong></td>
                                    <td>
                                        <?php if ($product['stock'] > 10): ?>
                                            <span class="badge bg-success"><?= $product['stock'] ?></span>
                                        <?php elseif ($product['stock'] > 0): ?>
                                            <span class="badge bg-warning text-dark"><?= $product['stock'] ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Out of Stock</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($product['is_active']): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Inactive</span>
                                        <?php endif; ?>
                                        <?php if ($product['is_featured']): ?>
                                            <br><i class="fas fa-star text-warning mt-1" title="Featured"></i>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="<?= BASE_URL ?>/admin/products/edit/<?= $product['id'] ?>"
                                               class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= BASE_URL ?>/admin/products/customizations/<?= $product['id'] ?>"
                                               class="btn btn-sm btn-outline-info" title="Customizations">
                                                <i class="fas fa-palette"></i>
                                            </a>
                                            <button onclick="deleteProduct(<?= $product['id'] ?>)"
                                                    class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div><!-- /tab-all -->

    <!-- ================================================================ -->
    <!-- TAB 2 — REVIEW QUEUE                                             -->
    <!-- ================================================================ -->
    <div class="tab-pane fade <?= ($activeTab ?? 'all') === 'review' ? 'show active' : '' ?>"
         id="tab-review" role="tabpanel">

        <?php
        $pendingProducts = array_filter(
            $products,
            fn($p) => in_array($p['review_status'] ?? '', ['pending', 'under_review'])
        );
        ?>

        <?php if (empty($pendingProducts)): ?>
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-check-circle text-success" style="font-size:3rem;"></i>
                    <h5 class="mt-3 text-muted">No products pending review</h5>
                    <p class="text-muted">All submitted products have been reviewed.</p>
                </div>
            </div>
        <?php else: ?>
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="reviewTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:60px;">Image</th>
                                    <th>Product</th>
                                    <th>Designer</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Submitted</th>
                                    <th>Status</th>
                                    <th class="text-center" style="width:230px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pendingProducts as $p): ?>
                                <tr>
                                    <!-- Thumbnail -->
                                    <td>
                                        <?php if (!empty($p['primary_image'])): ?>
                                            <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($p['primary_image']) ?>"
                                                 alt="<?= htmlspecialchars($p['product_name']) ?>"
                                                 style="width:50px;height:50px;object-fit:cover;border-radius:6px;">
                                        <?php else: ?>
                                            <div class="bg-light d-flex align-items-center justify-content-center rounded"
                                                 style="width:50px;height:50px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Product name -->
                                    <td class="fw-semibold"><?= htmlspecialchars($p['product_name']) ?></td>

                                    <!-- Designer -->
                                    <td>
                                        <i class="fas fa-user text-muted me-1 small"></i>
                                        <?= htmlspecialchars($p['designer_name'] ?? '—') ?>
                                    </td>

                                    <!-- Category -->
                                    <td><?= htmlspecialchars($p['category_name'] ?? 'N/A') ?></td>

                                    <!-- Price -->
                                    <td class="fw-bold text-danger">₹<?= number_format($p['product_price'], 0) ?></td>

                                    <!-- Submitted date -->
                                    <td class="text-muted small">
                                        <?php if (!empty($p['submitted_at'])): ?>
                                            <?= date('d M Y', strtotime($p['submitted_at'])) ?>
                                            <br><span class="text-muted"><?= date('h:i A', strtotime($p['submitted_at'])) ?></span>
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                    </td>

                                    <!-- Status badge -->
                                    <td>
                                        <span class="badge bg-warning text-dark">
                                            <?= ($p['review_status'] ?? '') === 'under_review' ? 'Under Review' : 'Pending' ?>
                                        </span>
                                    </td>

                                    <!-- Actions -->
                                    <td class="text-center">
                                        <div class="d-flex gap-1 justify-content-center flex-wrap">

                                            <!-- View / Edit -->
                                            <a href="<?= BASE_URL ?>/admin/products/edit/<?= $p['id'] ?>"
                                               class="btn btn-outline-secondary btn-sm" target="_blank"
                                               title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <!-- Approve -->
                                            <form method="POST"
                                                  action="<?= BASE_URL ?>/admin/products/approve/<?= $p['id'] ?>"
                                                  onsubmit="return confirm('Approve this product? It will go live immediately.')">
                                                <button type="submit" class="btn btn-success btn-sm" title="Approve">
                                                    <i class="fas fa-check"></i> Approve
                                                </button>
                                            </form>

                                            <!-- Reject toggle -->
                                            <button class="btn btn-danger btn-sm"
                                                    type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#rejectForm_<?= $p['id'] ?>"
                                                    title="Reject">
                                                <i class="fas fa-times"></i> Reject
                                            </button>

                                        </div>

                                        <!-- Collapsible reject form -->
                                        <div class="collapse mt-2" id="rejectForm_<?= $p['id'] ?>">
                                            <form method="POST"
                                                  action="<?= BASE_URL ?>/admin/products/reject/<?= $p['id'] ?>"
                                                  onsubmit="return confirm('Reject this product?')">
                                                <textarea name="rejection_reason"
                                                          class="form-control form-control-sm mb-1"
                                                          rows="2"
                                                          placeholder="Reason for rejection (required)"
                                                          required></textarea>
                                                <button type="submit" class="btn btn-danger btn-sm w-100">
                                                    Confirm Reject
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div><!-- /tab-review -->

</div><!-- /tab-content -->

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script>
$(document).ready(function() {
    // DataTable for All Products tab
    $('#productsTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 25,
        columnDefs: [
            { orderable: false, targets: [1, 9] }
        ]
    });

    // If page loaded after approve/reject, stay on review tab
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('tab') === 'review') {
        const reviewTab = document.getElementById('review-tab');
        if (reviewTab) {
            bootstrap.Tab.getOrCreateInstance(reviewTab).show();
        }
    }
});

function deleteProduct(id) {
    if (confirm('Are you sure you want to delete this product? This action cannot be undone and will delete all related data.')) {
        window.location.href = BASE_URL + '/admin/products/delete/' + id;
    }
}
</script>
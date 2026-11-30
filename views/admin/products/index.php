<?php 
ob_start(); 
$pageTitle = 'Products';
$breadcrumbs = [
    ['title' => 'Products', 'url' => '']
];

$pendingCount = count(array_filter($products, fn($p) => in_array($p['review_status'] ?? '', ['pending', 'under_review'])));
?>

<style>
:root {
    --red:    #eb2627;
    --red-dk: #c41f20;
    --black:  #000000;
    --white:  #ffffff;
    --gray-50:  #f7f7f7;
    --gray-100: #efefef;
    --gray-200: #e0e0e0;
    --gray-400: #a0a0a0;
    --gray-600: #555555;
    --radius: 4px;
}

.pm-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 2px solid var(--red); }
.pm-header h2 { font-size: 1.55rem; font-weight: 700; color: var(--black); letter-spacing: -.3px; margin: 0; }
.pm-header h2 span { color: var(--red); }

.btn-pm-primary { background: var(--red); color: var(--white); border: none; border-radius: var(--radius); padding: 9px 20px; font-size: .85rem; font-weight: 600; letter-spacing: .3px; text-decoration: none; display: inline-flex; align-items: center; gap: 7px; transition: background .18s; }
.btn-pm-primary:hover { background: var(--red-dk); color: var(--white); }

.alert { border-radius: var(--radius); border-left: 4px solid; font-size: .875rem; }
.alert-success { border-color: #198754; background: #f0faf4; color: #155724; }
.alert-danger   { border-color: var(--red); background: #fff5f5; color: #7c1010; }

.nav-tabs { border-bottom: 2px solid var(--gray-200); gap: 4px; }
.nav-tabs .nav-link { border: none; border-radius: var(--radius) var(--radius) 0 0; color: var(--gray-600); font-size: .85rem; font-weight: 600; padding: 10px 20px; background: var(--gray-100); border-bottom: 2px solid transparent; margin-bottom: -2px; transition: color .15s, background .15s; }
.nav-tabs .nav-link:hover { color: var(--red); background: var(--gray-50); }
.nav-tabs .nav-link.active { color: var(--red); background: var(--white); border-bottom: 2px solid var(--red); }

.badge-tab { display: inline-block; padding: 2px 7px; border-radius: 10px; font-size: .72rem; font-weight: 700; vertical-align: middle; margin-left: 5px; }
.badge-tab-count { background: var(--gray-200); color: var(--gray-600); }
.badge-tab-warn  { background: var(--red); color: var(--white); }

.pm-card { background: var(--white); border: 1px solid var(--gray-200); border-radius: var(--radius); overflow: hidden; }

.pm-table { width: 100%; border-collapse: collapse; font-size: .84rem; }
.pm-table thead tr { background: var(--black); color: var(--white); }
.pm-table thead th { padding: 11px 14px; font-weight: 600; font-size: .78rem; letter-spacing: .5px; text-transform: uppercase; white-space: nowrap; border: none; }
.pm-table tbody tr { border-bottom: 1px solid var(--gray-100); transition: background .13s; }
.pm-table tbody tr:last-child { border-bottom: none; }
.pm-table tbody tr:hover { background: #fff8f8; }
.pm-table tbody td { padding: 11px 14px; vertical-align: middle; color: var(--black); }

.pm-thumb { width: 52px; height: 52px; object-fit: cover; border-radius: var(--radius); border: 1px solid var(--gray-200); display: block; }
.pm-thumb-placeholder { width: 52px; height: 52px; border-radius: var(--radius); background: var(--gray-100); border: 1px solid var(--gray-200); display: flex; align-items: center; justify-content: center; color: var(--gray-400); font-size: 1.1rem; }

.pm-product-name { font-weight: 700; color: var(--black); font-size: .875rem; line-height: 1.3; }
.pm-product-slug { font-size: .75rem; color: var(--gray-400); margin-top: 2px; }

.pm-badge { display: inline-block; padding: 3px 9px; border-radius: var(--radius); font-size: .72rem; font-weight: 700; letter-spacing: .3px; }
.pm-badge-active     { background: #e8f8ef; color: #166534; border: 1px solid #bbf7d0; }
.pm-badge-inactive   { background: #fff0f0; color: var(--red); border: 1px solid #fecaca; }
.pm-badge-cat        { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
.pm-badge-sub        { background: #f0f9ff; color: #0369a1; border: 1px solid #bae6fd; }
.pm-badge-stock-ok   { background: #e8f8ef; color: #166534; border: 1px solid #bbf7d0; }
.pm-badge-stock-low  { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
.pm-badge-stock-out  { background: #fff0f0; color: var(--red); border: 1px solid #fecaca; }
.pm-badge-pending    { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
.pm-badge-review     { background: #fff0f0; color: var(--red); border: 1px solid #fecaca; }
.pm-badge-sku        { background: #f3f4f6; color: #374151; border: 1px solid #d1d5db; font-family: monospace; font-size: .73rem; letter-spacing: .3px; }

.btn-act { display: inline-flex; align-items: center; justify-content: center; gap: 5px; padding: 6px 11px; border-radius: var(--radius); font-size: .78rem; font-weight: 600; border: 1.5px solid; cursor: pointer; text-decoration: none; transition: background .15s, color .15s; white-space: nowrap; background: var(--white); }
.btn-act-edit    { border-color: var(--black); color: var(--black); }
.btn-act-edit:hover    { background: var(--black); color: var(--white); }
.btn-act-custom  { border-color: #0369a1; color: #0369a1; }
.btn-act-custom:hover  { background: #0369a1; color: var(--white); }
.btn-act-del     { border-color: var(--red); color: var(--red); }
.btn-act-del:hover     { background: var(--red); color: var(--white); }
.btn-act-view    { border-color: var(--gray-400); color: var(--gray-600); }
.btn-act-view:hover    { background: var(--gray-100); color: var(--black); }
.btn-act-approve { border-color: #166534; color: var(--white); background: #166534; }
.btn-act-approve:hover { background: #14532d; border-color: #14532d; }
.btn-act-reject  { border-color: var(--red); color: var(--white); background: var(--red); }
.btn-act-reject:hover  { background: var(--red-dk); border-color: var(--red-dk); }
.btn-act-confirm { background: var(--red); color: var(--white); border-color: var(--red); width: 100%; justify-content: center; margin-top: 6px; }
.btn-act-confirm:hover { background: var(--red-dk); }

.pm-empty { text-align: center; padding: 60px 20px; }
.pm-empty-icon { font-size: 2.8rem; color: #bbf7d0; margin-bottom: 16px; }
.pm-empty h5 { font-weight: 700; color: var(--black); margin-bottom: 6px; }
.pm-empty p  { color: var(--gray-400); font-size: .875rem; }

.reject-collapse { margin-top: 8px; padding: 10px; background: var(--gray-50); border: 1px solid var(--gray-200); border-radius: var(--radius); text-align: left; }
.reject-collapse textarea { width: 100%; border: 1px solid var(--gray-200); border-radius: var(--radius); padding: 7px 10px; font-size: .8rem; resize: vertical; outline: none; font-family: inherit; }
.reject-collapse textarea:focus { border-color: var(--red); }

.pm-designer  { font-size: .82rem; color: var(--gray-600); }
.pm-designer i { color: var(--gray-400); }
.pm-price     { font-weight: 700; color: var(--red); font-size: .9rem; }
.pm-featured  { color: #f59e0b; font-size: .85rem; margin-left: 4px; }
.pm-date      { font-size: .8rem; color: var(--black); line-height: 1.4; }
.pm-date-sub  { font-size: .73rem; color: var(--gray-400); }
.pm-sku-cell  { font-size: .82rem; color: var(--gray-600); }
.pm-sku-empty { color: var(--gray-400); font-size: .78rem; }

.dataTables_wrapper { padding: 14px; }
.dataTables_wrapper .dataTables_length select,
.dataTables_wrapper .dataTables_filter input { border: 1.5px solid var(--gray-200); border-radius: var(--radius); padding: 5px 10px; font-size: .83rem; outline: none; }
.dataTables_wrapper .dataTables_filter input:focus { border-color: var(--red); }
.dataTables_wrapper .dataTables_info { font-size: .8rem; color: var(--gray-400); }
.dataTables_wrapper .dataTables_paginate .paginate_button.current,
.dataTables_wrapper .dataTables_paginate .paginate_button.current:hover { background: var(--red) !important; color: var(--white) !important; border: none !important; border-radius: var(--radius) !important; }
.dataTables_wrapper .dataTables_paginate .paginate_button:hover { background: var(--gray-100) !important; color: var(--black) !important; border: none !important; border-radius: var(--radius) !important; }
table.dataTable thead th { background: var(--black) !important; color: var(--white) !important; border-bottom: none !important; }
table.dataTable.no-footer { border-bottom: none; }
</style>

<div class="pm-header">
    <h2><span>Product</span> Management</h2>
    <a href="<?= BASE_URL ?>/admin/products/create" class="btn-pm-primary">
        <i class="fas fa-plus"></i> Add New Product
    </a>
</div>

<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show mb-3">
        <?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show mb-3">
        <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<ul class="nav nav-tabs mb-0" id="productTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link <?= ($activeTab ?? 'all') === 'all' ? 'active' : '' ?>"
                id="all-tab" data-bs-toggle="tab" data-bs-target="#tab-all"
                type="button" role="tab">
            <i class="fas fa-box"></i> All Products
            <span class="badge-tab badge-tab-count"><?= count($products) ?></span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link <?= ($activeTab ?? 'all') === 'review' ? 'active' : '' ?>"
                id="review-tab" data-bs-toggle="tab" data-bs-target="#tab-review"
                type="button" role="tab">
            <i class="fas fa-clipboard-check"></i> Review Queue
            <?php if ($pendingCount > 0): ?>
                <span class="badge-tab badge-tab-warn"><?= $pendingCount ?></span>
            <?php endif; ?>
        </button>
    </li>
</ul>

<div class="tab-content" id="productTabsContent">

    <!-- ═══════════════════════════════════════════════════════════ -->
    <!-- TAB 1 — ALL PRODUCTS                                       -->
    <!-- ═══════════════════════════════════════════════════════════ -->
    <div class="tab-pane fade <?= ($activeTab ?? 'all') === 'all' ? 'show active' : '' ?>"
         id="tab-all" role="tabpanel">
        <div class="pm-card">
            <div class="table-responsive">
                <table id="productsTable" class="pm-table table table-hover">
                    <thead>
                        <tr>
                            <th>Serial ID</th>
                            <th>Product ID</th>
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Style No.</th>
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

                                <!-- Product ID (admin-assigned SKU) -->
                                 <td><?= htmlspecialchars($product['id'] ?? 'N/A') ?></td>
                                <td class="pm-sku-cell">
                                    <?php if (!empty($product['product_code'])): ?>
                                        <span class="pm-badge pm-badge-sku">
                                            <?= htmlspecialchars($product['product_code']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="pm-sku-empty">—</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Image -->
                                <td>
                                    <?php if (!empty($product['primary_image'])): ?>
                                        <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($product['primary_image']) ?>"
                                             class="pm-thumb">
                                    <?php else: ?>
                                        <div class="pm-thumb-placeholder">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <!-- Product Name + Slug -->
                                <td>
                                    <div class="pm-product-name">
                                        <?= htmlspecialchars($product['product_name']) ?>
                                    </div>
                                    <div class="pm-product-slug">
                                        <?= htmlspecialchars($product['product_slug']) ?>
                                    </div>
                                </td>

                                <!-- Style No. -->
                                <td class="pm-sku-cell">
                                    <?php if (!empty($product['style_no'])): ?>
                                        <span class="pm-badge pm-badge-sku">
                                            <?= htmlspecialchars($product['style_no']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="pm-sku-empty">—</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Designer -->
                                <td>
                                    <?php if (!empty($product['designer_name'])): ?>
                                        <span class="pm-designer">
                                            <i class="fas fa-user me-1"></i>
                                            <?= htmlspecialchars($product['designer_name']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="pm-designer" style="color:var(--gray-400);">
                                            Not assigned
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- Category / Subcategory -->
                                <!--
                                    FIX: Product::getAll() returns 'category_names' / 'sub_category_names'
                                    (plural, pipe-delimited via GROUP_CONCAT) — NOT 'category_name' /
                                    'sub_category_name' (singular). Reading the singular keys here was
                                    always undefined, so it fell through to 'N/A'. Explode on '||' and
                                    render each tag as its own badge, same pattern as the Review Queue tab.
                                -->
                                <td>
                                    <?php
                                        $catList = !empty($product['category_names'])
                                            ? explode('||', $product['category_names'])
                                            : [];
                                        $subList = !empty($product['sub_category_names'])
                                            ? explode('||', $product['sub_category_names'])
                                            : [];
                                    ?>
                                    <?php if (!empty($catList)): ?>
                                        <?php foreach ($catList as $catName): ?>
                                            <span class="pm-badge pm-badge-cat" style="margin:1px;display:inline-block;">
                                                <?= htmlspecialchars($catName) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="pm-sku-empty">—</span>
                                    <?php endif; ?>

                                    <?php if (!empty($subList)): ?>
                                        <br>
                                        <?php foreach ($subList as $subName): ?>
                                            <span class="pm-badge pm-badge-sub" style="margin-top:4px;margin-right:2px;display:inline-block;">
                                                <?= htmlspecialchars($subName) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </td>

                                <!-- Brand -->
                                <td style="font-size:.82rem;color:var(--gray-600);">
                                    <?= htmlspecialchars($product['brand_name'] ?? '—') ?>
                                </td>

                                <!-- Price -->
                                <td class="pm-price">
                                    ₹<?= number_format($product['product_price'], 2) ?>
                                </td>

                                <!-- Stock -->
                                <td>
                                    <?php if ($product['stock'] > 10): ?>
                                        <span class="pm-badge pm-badge-stock-ok">
                                            <?= $product['stock'] ?>
                                        </span>
                                    <?php elseif ($product['stock'] > 0): ?>
                                        <span class="pm-badge pm-badge-stock-low">
                                            <?= $product['stock'] ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="pm-badge pm-badge-stock-out">Out</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Status -->
                                <td>
                                    <?php if ($product['is_active']): ?>
                                        <span class="pm-badge pm-badge-active">Active</span>
                                    <?php else: ?>
                                        <span class="pm-badge pm-badge-inactive">Inactive</span>
                                    <?php endif; ?>
                                    <?php if ($product['is_featured']): ?>
                                        <i class="fas fa-star pm-featured" title="Featured"></i>
                                    <?php endif; ?>
                                </td>

                                <!-- Actions -->
                                <td>
                                    <div style="display:flex;gap:5px;flex-wrap:wrap;">
                                        <a href="<?= BASE_URL ?>/admin/products/edit/<?= $product['id'] ?>"
                                           class="btn-act btn-act-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?= BASE_URL ?>/admin/products/customizations/<?= $product['id'] ?>"
                                           class="btn-act btn-act-custom" title="Customizations">
                                            <i class="fas fa-palette"></i>
                                        </a>
                                        <button onclick="deleteProduct(<?= $product['id'] ?>)"
                                                class="btn-act btn-act-del" title="Delete">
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

    <!-- ═══════════════════════════════════════════════════════════ -->
    <!-- TAB 2 — REVIEW QUEUE                                       -->
    <!-- ═══════════════════════════════════════════════════════════ -->
    <div class="tab-pane fade <?= ($activeTab ?? 'all') === 'review' ? 'show active' : '' ?>"
         id="tab-review" role="tabpanel">

        <?php
        $pendingProducts = array_filter(
            $products,
            fn($p) => in_array($p['review_status'] ?? '', ['pending', 'under_review'])
        );
        ?>

        <?php if (empty($pendingProducts)): ?>
            <div class="pm-card">
                <div class="pm-empty">
                    <div class="pm-empty-icon"><i class="fas fa-check-circle"></i></div>
                    <h5>All clear — no pending reviews</h5>
                    <p>Every submitted product has been reviewed.</p>
                </div>
            </div>

        <?php else: ?>
            <div class="pm-card">
                <div class="table-responsive">
                    <table class="pm-table table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Product</th>
                                <th>Product ID</th>
                                <th>Style No.</th>
                                <th>Designer</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Submitted</th>
                                <th>Status</th>
                                <th class="text-center" style="width:240px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingProducts as $p): ?>
                            <tr>

                                <!-- Image -->
                                <td>
                                    <?php if (!empty($p['primary_image'])): ?>
                                        <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($p['primary_image']) ?>"
                                             class="pm-thumb">
                                    <?php else: ?>
                                        <div class="pm-thumb-placeholder">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <!-- Product Name -->
                                <td>
                                    <div class="pm-product-name">
                                        <?= htmlspecialchars($p['product_name']) ?>
                                    </div>
                                </td>

                                <!-- Product ID -->
                                <td class="pm-sku-cell">
                                    <?php if (!empty($p['product_code'])): ?>
                                        <span class="pm-badge pm-badge-sku">
                                            <?= htmlspecialchars($p['product_code']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="pm-sku-empty">—</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Style No. -->
                                <td class="pm-sku-cell">
                                    <?php if (!empty($p['style_no'])): ?>
                                        <span class="pm-badge pm-badge-sku">
                                            <?= htmlspecialchars($p['style_no']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="pm-sku-empty">—</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Designer -->
                                <td>
                                    <span class="pm-designer">
                                        <i class="fas fa-user me-1"></i>
                                        <?= htmlspecialchars($p['designer_name'] ?? '—') ?>
                                    </span>
                                </td>

                                <!-- Category / Subcategory -->
                                <!--
                                    FIX: this previously read $product['category_names'] / $product['sub_category_names']
                                    — a leftover reference to the OTHER foreach's loop variable (from the All Products
                                    tab above), not this loop's $p. That meant every row in this tab showed whatever
                                    categories happened to be on the last product from the first loop (or nothing).
                                    Now correctly sourced from $p, the pending product being rendered.
                                -->
                                <td>
                                    <?php
                                        $categoryList    = !empty($p['category_names']) ? explode('||', $p['category_names']) : [];
                                        $subcategoryList = !empty($p['sub_category_names']) ? explode('||', $p['sub_category_names']) : [];
                                    ?>
                                    <?php if (!empty($categoryList)): ?>
                                        <?php foreach ($categoryList as $catName): ?>
                                            <span class="pm-badge pm-badge-cat" style="margin:1px;display:inline-block;">
                                                <?= htmlspecialchars($catName) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="pm-sku-empty">—</span>
                                    <?php endif; ?>

                                    <?php if (!empty($subcategoryList)): ?>
                                        <br>
                                        <?php foreach ($subcategoryList as $subName): ?>
                                            <span class="pm-badge pm-badge-sub" style="margin:1px;display:inline-block;">
                                                <?= htmlspecialchars($subName) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </td>

                                <!-- Price -->
                                <td class="pm-price">
                                    ₹<?= number_format($p['product_price'], 0) ?>
                                </td>

                                <!-- Submitted -->
                                <td>
                                    <?php if (!empty($p['submitted_at'])): ?>
                                        <div class="pm-date">
                                            <?= date('d M Y', strtotime($p['submitted_at'])) ?>
                                        </div>
                                        <div class="pm-date-sub">
                                            <?= date('h:i A', strtotime($p['submitted_at'])) ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="pm-date-sub">—</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Review Status -->
                                <td>
                                    <?php if (($p['review_status'] ?? '') === 'under_review'): ?>
                                        <span class="pm-badge pm-badge-review">Under Review</span>
                                    <?php else: ?>
                                        <span class="pm-badge pm-badge-pending">Pending</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Actions -->
                                <td class="text-center">
                                    <div style="display:flex;gap:5px;justify-content:center;flex-wrap:wrap;">
                                        <a href="<?= BASE_URL ?>/admin/products/edit/<?= $p['id'] ?>"
                                           class="btn-act btn-act-view" target="_blank" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form method="POST"
                                              action="<?= BASE_URL ?>/admin/products/approve/<?= $p['id'] ?>"
                                              onsubmit="return confirm('Approve this product? It will go live immediately.')">
                                            <button type="submit" class="btn-act btn-act-approve">
                                                <i class="fas fa-check"></i> Approve
                                            </button>
                                        </form>
                                        <button class="btn-act btn-act-reject"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#rejectForm_<?= $p['id'] ?>">
                                            <i class="fas fa-times"></i> Reject
                                        </button>
                                    </div>
                                    <div class="collapse" id="rejectForm_<?= $p['id'] ?>">
                                        <div class="reject-collapse">
                                            <form method="POST"
                                                  action="<?= BASE_URL ?>/admin/products/reject/<?= $p['id'] ?>"
                                                  onsubmit="return confirm('Reject this product?')">
                                                <textarea name="rejection_reason" rows="2"
                                                          placeholder="Reason for rejection (required)"
                                                          required></textarea>
                                                <button type="submit" class="btn-act btn-act-confirm">
                                                    Confirm Reject
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>

                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

    </div>

</div>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script>
$(document).ready(function() {
    $('#productsTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 10,
        columnDefs: [
            { orderable: false, targets: [1, 10] }  // Image, Actions
        ]
    });

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('tab') === 'review') {
        const reviewTab = document.getElementById('review-tab');
        if (reviewTab) bootstrap.Tab.getOrCreateInstance(reviewTab).show();
    }
});

function deleteProduct(id) {
    if (confirm('Are you sure you want to delete this product? This action cannot be undone and will delete all related data.')) {
        window.location.href = BASE_URL + '/admin/products/delete/' + id;
    }
}
</script>
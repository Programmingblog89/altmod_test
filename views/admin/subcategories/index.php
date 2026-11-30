<?php
ob_start();
$pageTitle   = 'Sub-Categories';
$breadcrumbs = [
    ['title' => 'Sub-Categories', 'url' => ''],
];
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

.pm-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 2px solid var(--red);
}
.pm-header h2 {
    font-size: 1.55rem;
    font-weight: 700;
    color: var(--black);
    letter-spacing: -.3px;
    margin: 0;
}
.pm-header h2 span { color: var(--red); }

.btn-pm-primary {
    background: var(--red);
    color: var(--white);
    border: none;
    border-radius: var(--radius);
    padding: 9px 20px;
    font-size: .85rem;
    font-weight: 600;
    letter-spacing: .3px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    transition: background .18s;
}
.btn-pm-primary:hover { background: var(--red-dk); color: var(--white); }

.pm-card {
    background: var(--white);
    border: 1px solid var(--gray-200);
    border-radius: var(--radius);
    overflow: hidden;
}

.pm-table { width: 100%; border-collapse: collapse; font-size: .84rem; }
.pm-table thead tr { background: var(--black); color: var(--white); }
.pm-table thead th {
    padding: 11px 14px;
    font-weight: 600;
    font-size: .78rem;
    letter-spacing: .5px;
    text-transform: uppercase;
    white-space: nowrap;
    border: none;
}
.pm-table tbody tr { border-bottom: 1px solid var(--gray-100); transition: background .13s; }
.pm-table tbody tr:last-child { border-bottom: none; }
.pm-table tbody tr:hover { background: #fff8f8; }
.pm-table tbody td { padding: 11px 14px; vertical-align: middle; color: var(--black); }

.pm-thumb {
    width: 52px;
    height: 52px;
    object-fit: cover;
    border-radius: var(--radius);
    border: 1px solid var(--gray-200);
    display: block;
}
.pm-thumb-placeholder {
    width: 52px;
    height: 52px;
    border-radius: var(--radius);
    background: var(--gray-100);
    border: 1px solid var(--gray-200);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--gray-400);
    font-size: 1.1rem;
}

.pm-id { color: var(--gray-400); font-size: .78rem; font-weight: 600; }

.pm-name { font-weight: 700; color: var(--black); font-size: .875rem; }

.pm-badge {
    display: inline-block;
    padding: 3px 9px;
    border-radius: var(--radius);
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .3px;
}
.pm-badge-parent  { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
.pm-badge-has     { background: var(--red); color: var(--white); border: 1px solid var(--red); text-decoration: none; transition: background .15s; }
.pm-badge-has:hover { background: var(--red-dk); color: var(--white); }
.pm-badge-empty   { background: var(--gray-100); color: var(--gray-400); border: 1px solid var(--gray-200); }

.pm-meta { font-size: .8rem; color: var(--gray-600); }
.pm-date { font-size: .8rem; color: var(--gray-600); }

.btn-act {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 6px 11px;
    border-radius: var(--radius);
    font-size: .78rem;
    font-weight: 600;
    border: 1.5px solid;
    cursor: pointer;
    text-decoration: none;
    transition: background .15s, color .15s;
    white-space: nowrap;
    background: var(--white);
}
.btn-act-edit { border-color: var(--black); color: var(--black); }
.btn-act-edit:hover { background: var(--black); color: var(--white); }
.btn-act-del  { border-color: var(--red); color: var(--red); }
.btn-act-del:hover { background: var(--red); color: var(--white); }
.btn-act-disabled {
    border-color: var(--gray-200);
    color: var(--gray-400);
    cursor: not-allowed;
    opacity: .6;
}

/* DataTables overrides */
.dataTables_wrapper { padding: 14px; }
.dataTables_wrapper .dataTables_length select,
.dataTables_wrapper .dataTables_filter input {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    padding: 5px 10px;
    font-size: .83rem;
    outline: none;
}
.dataTables_wrapper .dataTables_filter input:focus { border-color: var(--red); }
.dataTables_wrapper .dataTables_info { font-size: .8rem; color: var(--gray-400); }
.dataTables_wrapper .dataTables_paginate .paginate_button.current,
.dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
    background: var(--red) !important;
    color: var(--white) !important;
    border: none !important;
    border-radius: var(--radius) !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: var(--gray-100) !important;
    color: var(--black) !important;
    border: none !important;
    border-radius: var(--radius) !important;
}
table.dataTable thead th {
    background: var(--black) !important;
    color: var(--white) !important;
    border-bottom: none !important;
}
table.dataTable.no-footer { border-bottom: none; }
</style>

<div class="pm-header">
    <h2>Sub-Category <span>Management</span></h2>
    <a href="<?= BASE_URL ?>/admin/subcategories/create" class="btn-pm-primary">
        <i class="fas fa-plus"></i> Add New Sub-Category
    </a>
</div>

<div class="pm-card">
    <div class="table-responsive">
        <table id="subCategoriesTable" class="pm-table table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Sub-Category Name</th>
                    <th>Parent Category</th>
                    <th>Products</th>
                    <th>Added By</th>
                    <th>Added Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($subCategories as $subCategory):
                    $productCount = (int) ($subCategory['product_count'] ?? 0);
                    $hasProducts  = $productCount > 0;
                ?>
                <tr>
                    <td class="pm-id">#<?= $subCategory['id'] ?></td>

                    <td>
                        <?php if (!empty($subCategory['sub_category_image'])): ?>
                            <img src="<?= BASE_URL ?>/public/images/subcategories/<?= htmlspecialchars($subCategory['sub_category_image']) ?>"
                                 class="pm-thumb"
                                 alt="<?= htmlspecialchars($subCategory['sub_category_name']) ?>">
                        <?php else: ?>
                            <div class="pm-thumb-placeholder"><i class="fas fa-image"></i></div>
                        <?php endif; ?>
                    </td>

                    <td class="pm-name"><?= htmlspecialchars($subCategory['sub_category_name']) ?></td>

                    <td>
                        <span class="pm-badge pm-badge-parent">
                            <?= htmlspecialchars($subCategory['category_name'] ?? 'N/A') ?>
                        </span>
                    </td>

                    <td>
                        <?php if ($hasProducts): ?>
                            <a href="<?= BASE_URL ?>/admin/products?subcategory=<?= $subCategory['id'] ?>"
                               class="pm-badge pm-badge-has"
                               title="View products">
                                <?= $productCount ?> product<?= $productCount !== 1 ? 's' : '' ?>
                            </a>
                        <?php else: ?>
                            <span class="pm-badge pm-badge-empty">0 products</span>
                        <?php endif; ?>
                    </td>

                    <td class="pm-meta"><?= htmlspecialchars($subCategory['added_by_name'] ?? 'Unknown') ?></td>
                    <td class="pm-date"><?= date('M d, Y', strtotime($subCategory['added_date'])) ?></td>

                    <td>
                        <div style="display:flex;gap:5px;">
                            <a href="<?= BASE_URL ?>/admin/subcategories/edit/<?= $subCategory['id'] ?>"
                               class="btn-act btn-act-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>

                            <?php if ($hasProducts): ?>
                                <button type="button"
                                        class="btn-act btn-act-disabled"
                                        title="Cannot delete — <?= $productCount ?> product(s) linked"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        disabled>
                                    <i class="fas fa-trash"></i>
                                </button>
                            <?php else: ?>
                                <button type="button"
                                        class="btn-act btn-act-del"
                                        title="Delete"
                                        onclick="deleteSubCategory(<?= $subCategory['id'] ?>, '<?= htmlspecialchars(addslashes($subCategory['sub_category_name'])) ?>')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script>
$(document).ready(function () {
    $('#subCategoriesTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 25,
        columnDefs: [
            { orderable: false, targets: [1, 7] }
        ]
    });

    $('[data-bs-toggle="tooltip"]').each(function () {
        new bootstrap.Tooltip(this);
    });
});

function deleteSubCategory(id, name) {
    if (confirm('Delete sub-category "' + name + '"?\n\nThis cannot be undone.')) {
        window.location.href = BASE_URL + '/admin/subcategories/delete/' + id;
    }
}
</script>
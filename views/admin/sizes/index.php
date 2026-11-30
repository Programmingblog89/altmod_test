<?php 
ob_start(); 
$pageTitle = 'Size Management';
$breadcrumbs = [
    ['title' => 'Sizes', 'url' => '']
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

body, .card, .form-control, .form-select {
    font-family: 'Barlow', sans-serif;
}

.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
}

.page-header h2 {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 1.5rem;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--black);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.page-header h2::before {
    content: '';
    display: inline-block;
    width: 4px;
    height: 22px;
    background: var(--red);
    border-radius: 2px;
}

.btn-add {
    background: var(--red);
    border: none;
    border-radius: var(--radius);
    color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 0.85rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 10px 20px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    transition: background 0.15s;
}

.btn-add:hover {
    background: var(--red-dark);
    color: var(--white);
}

.card {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    background: var(--white);
    overflow: hidden;
}

.card-body {
    padding: 0;
}

#sizesTable {
    font-size: 0.875rem;
    font-family: 'Barlow', sans-serif;
    width: 100% !important;
    margin: 0 !important;
}

#sizesTable thead tr {
    background: var(--black);
}

#sizesTable thead th {
    background: var(--black);
    color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 600;
    font-size: 0.75rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 12px 14px;
    border: none;
    white-space: nowrap;
}

#sizesTable thead th.sorting_asc::after,
#sizesTable thead th.sorting_desc::after,
#sizesTable thead th.sorting::after {
    color: rgba(255,255,255,0.5) !important;
}

#sizesTable tbody tr {
    border-bottom: 1px solid var(--gray-200);
    transition: background 0.1s;
}

#sizesTable tbody tr:hover {
    background: #fff5f5 !important;
}

#sizesTable tbody td {
    padding: 11px 14px;
    vertical-align: middle;
    border: none;
    color: var(--black);
}

.badge {
    border-radius: 2px;
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 600;
    letter-spacing: 0.05em;
    font-size: 0.72rem;
    padding: 3px 9px;
}

.badge.bg-dark {
    background: var(--black) !important;
    color: var(--white) !important;
}

.badge.bg-success {
    background: #16a34a !important;
}

.badge.bg-danger {
    background: var(--red) !important;
}

.btn-group .btn-sm {
    border-radius: var(--radius) !important;
    font-size: 0.78rem;
    padding: 5px 10px;
    border-width: 1.5px;
    transition: background 0.15s, color 0.15s, border-color 0.15s;
}

.btn-outline-primary {
    border-color: var(--black);
    color: var(--black);
}

.btn-outline-primary:hover {
    background: var(--black);
    border-color: var(--black);
    color: var(--white);
}

.btn-outline-danger {
    border-color: var(--red);
    color: var(--red);
}

.btn-outline-danger:hover {
    background: var(--red);
    border-color: var(--red);
    color: var(--white);
}

.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter,
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate {
    font-family: 'Barlow', sans-serif;
    font-size: 0.83rem;
    color: var(--gray-600);
    padding: 14px 16px;
}

.dataTables_wrapper .dataTables_filter input {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    padding: 6px 10px;
    font-size: 0.85rem;
    font-family: 'Barlow', sans-serif;
    outline: none;
    transition: border-color 0.15s;
    margin-left: 6px;
}

.dataTables_wrapper .dataTables_filter input:focus {
    border-color: var(--red);
}

.dataTables_wrapper .dataTables_length select {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    padding: 5px 8px;
    font-size: 0.85rem;
    font-family: 'Barlow', sans-serif;
    outline: none;
    margin: 0 6px;
}

.dataTables_wrapper .dataTables_paginate .paginate_button {
    border-radius: var(--radius) !important;
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 600;
    font-size: 0.8rem;
    padding: 4px 10px !important;
    border: 1.5px solid var(--gray-200) !important;
    margin: 0 2px;
    color: var(--black) !important;
    transition: background 0.15s, color 0.15s;
}

.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: var(--black) !important;
    border-color: var(--black) !important;
    color: var(--white) !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current,
.dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
    background: var(--red) !important;
    border-color: var(--red) !important;
    color: var(--white) !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
.dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
    color: var(--gray-400) !important;
    background: transparent !important;
    border-color: var(--gray-200) !important;
    cursor: not-allowed;
}

.dataTables_wrapper .dataTables_filter,
.dataTables_wrapper .dataTables_length {
    border-bottom: 1px solid var(--gray-200);
}

.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate {
    border-top: 1px solid var(--gray-200);
}
</style>

<div class="page-header">
    <h2>Size Management</h2>
    <a href="<?= BASE_URL ?>/admin/sizes/create" class="btn-add">
        <i class="fas fa-plus"></i> Add New Size
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="sizesTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Size Name</th>
                        <th>Size Code</th>
                        <th>Sort Order</th>
                        <th>Status</th>
                        <th>Added By</th>
                        <th>Added Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sizes as $size): ?>
                        <tr>
                            <td><?= $size['id'] ?></td>
                            <td><strong><?= htmlspecialchars($size['size_name']) ?></strong></td>
                            <td><span class="badge bg-dark"><?= htmlspecialchars($size['size_code']) ?></span></td>
                            <td><?= $size['sort_order'] ?></td>
                            <td>
                                <?php if ($size['is_active']): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($size['added_by_name'] ?? 'Unknown') ?></td>
                            <td><?= date('M d, Y', strtotime($size['added_date'])) ?></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="<?= BASE_URL ?>/admin/sizes/edit/<?= $size['id'] ?>" 
                                       class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button onclick="deleteSize(<?= $size['id'] ?>)" 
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

<script>
$(document).ready(function() {
    $('#sizesTable').DataTable({
        order: [[3, 'asc']],
        pageLength: 25
    });
});

function deleteSize(id) {
    if (confirm('Are you sure you want to delete this size? This may affect products using this size.')) {
        window.location.href = BASE_URL + '/admin/sizes/delete/' + id;
    }
}
</script>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>
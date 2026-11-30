<?php
ob_start();
$pageTitle = 'Altmod × Isira Banners';
$breadcrumbs = [
    ['title' => 'Altmod × Isira Banner', 'url' => '']
];
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@600;700&display=swap');
:root {
    --red:#eb2627; --red-dark:#c41f20; --black:#000; --white:#fff;
    --gray-50:#fafafa; --gray-100:#f3f3f3; --gray-200:#e8e8e8;
    --gray-400:#a0a0a0; --gray-600:#555; --radius:4px;
}
body,.card,.table{font-family:'Barlow',sans-serif}
.card{border:1.5px solid var(--gray-200);border-radius:var(--radius);background:var(--white);overflow:hidden}
.card-header{background:var(--black);padding:16px 24px;border-bottom:none;display:flex;justify-content:space-between;align-items:center}
.card-header h5{color:var(--white);font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:1.25rem;letter-spacing:.04em;text-transform:uppercase;margin:0}
.btn-primary{background:var(--red);border:1.5px solid var(--red);border-radius:var(--radius);font-family:'Barlow Condensed',sans-serif;font-weight:700;letter-spacing:.06em;text-transform:uppercase;font-size:.85rem;padding:8px 16px;color:#fff}
.btn-primary:hover{background:var(--red-dark);border-color:var(--red-dark);color:#fff}
.table thead th{font-size:.78rem;letter-spacing:.06em;text-transform:uppercase;color:var(--gray-600);border-bottom:1.5px solid var(--gray-200);background:var(--gray-50)}
.banner-thumb{width:120px;height:48px;object-fit:cover;border-radius:3px;border:1px solid var(--gray-200)}
</style>

<?php if (!empty($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible fade show">
    <?= htmlspecialchars($_SESSION['success']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['success']); endif; ?>
<?php if (!empty($_SESSION['error'])): ?>
<div class="alert alert-danger alert-dismissible fade show">
    <?= htmlspecialchars($_SESSION['error']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['error']); endif; ?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Altmod × Isira Banners</h5>
        <a href="<?= BASE_URL ?>/admin/isira/banners/create" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Banner
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle" id="bannersTable">
                <thead>
                    <tr>
                        <th style="width:60px">#</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Sort</th>
                        <th>Status</th>
                        <th style="width:140px">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($banners)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No banners yet.</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($banners as $b): ?>
                    <tr>
                        <td><?= (int)$b['id'] ?></td>
                        <td>
                            <img src="<?= BASE_URL ?>/public/images/isira/banners/<?= htmlspecialchars($b['image']) ?>"
                                 class="banner-thumb" alt="">
                        </td>
                        <td><strong><?= htmlspecialchars($b['name']) ?></strong></td>
                        <td><?= (int)$b['sort_order'] ?></td>
                        <td>
                            <?php if (!empty($b['is_active'])): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= BASE_URL ?>/admin/isira/banners/edit/<?= (int)$b['id'] ?>"
                               class="btn btn-sm btn-outline-dark" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?= BASE_URL ?>/admin/isira/banners/delete/<?= (int)$b['id'] ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Delete this banner?')" title="Delete">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script>
if (typeof $ !== 'undefined' && $.fn.DataTable) {
    $('#bannersTable').DataTable({ order: [[0, 'desc']], pageLength: 25 });
}
</script>
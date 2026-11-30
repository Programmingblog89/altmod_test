<?php
ob_start();
$pageTitle   = 'Garment Subcategories';
$breadcrumbs = [
    ['title' => 'Garments',       'url' => '/admin/garments/categories'],
    ['title' => 'Subcategories',  'url' => '']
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

.pm-banner {
    width: 72px;
    height: 46px;
    object-fit: cover;
    border-radius: var(--radius);
    border: 1px solid var(--gray-200);
    display: block;
}
.pm-banner-placeholder {
    width: 72px;
    height: 46px;
    border-radius: var(--radius);
    background: var(--gray-100);
    border: 1px solid var(--gray-200);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--gray-400);
    font-size: .9rem;
}

.pm-name  { font-weight: 700; color: var(--black); font-size: .875rem; }
.pm-order { font-size: .82rem; color: var(--gray-600); font-weight: 600; }

.pm-badge {
    display: inline-block;
    padding: 3px 9px;
    border-radius: var(--radius);
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .3px;
}
.pm-badge-cat      { background: var(--gray-100); color: var(--gray-600); border: 1px solid var(--gray-200); }
.pm-badge-active   { background: #e8f8ef; color: #166534; border: 1px solid #bbf7d0; }
.pm-badge-inactive { background: var(--gray-100); color: var(--gray-400); border: 1px solid var(--gray-200); }

.btn-act {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 11px;
    border-radius: var(--radius);
    font-size: .78rem;
    font-weight: 600;
    border: 1.5px solid;
    cursor: pointer;
    text-decoration: none;
    transition: background .15s, color .15s;
    background: var(--white);
}
.btn-act-edit { border-color: var(--black); color: var(--black); }
.btn-act-edit:hover { background: var(--black); color: var(--white); }
.btn-act-del  { border-color: var(--red); color: var(--red); }
.btn-act-del:hover { background: var(--red); color: var(--white); }

.pm-empty {
    text-align: center;
    padding: 60px 20px;
}
.pm-empty i  { font-size: 2.8rem; color: var(--gray-200); display: block; margin-bottom: 16px; }
.pm-empty h5 { font-weight: 700; color: var(--black); margin-bottom: 6px; }
.pm-empty p  { color: var(--gray-400); font-size: .875rem; margin-bottom: 20px; }
</style>

<div class="pm-header">
    <h2>Garment <span>Subcategories</span></h2>
    <a href="<?= BASE_URL ?>/admin/garments/subcategories/add" class="btn-pm-primary">
        <i class="fas fa-plus"></i> Add Subcategory
    </a>
</div>

<div class="pm-card">
    <?php if (empty($subcategories)): ?>
        <div class="pm-empty">
            <i class="fas fa-layer-group"></i>
            <h5>No subcategories yet</h5>
            <p>Add your first garment subcategory to get started.</p>
            <a href="<?= BASE_URL ?>/admin/garments/subcategories/add" class="btn-pm-primary">
                <i class="fas fa-plus"></i> Add Subcategory
            </a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="pm-table table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="90">Banner</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th width="80">Order</th>
                        <th width="90">Status</th>
                        <th width="110">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subcategories as $sub): ?>
                        <tr>
                            <td>
                                <?php if (!empty($sub['banner_image'])): ?>
                                    <img src="<?= BASE_URL ?>/public/images/garments/banners/<?= htmlspecialchars($sub['banner_image']) ?>"
                                         alt="<?= htmlspecialchars($sub['name']) ?>"
                                         class="pm-banner">
                                <?php else: ?>
                                    <div class="pm-banner-placeholder">
                                        <i class="fas fa-image"></i>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <td class="pm-name"><?= htmlspecialchars($sub['name']) ?></td>

                            <td>
                                <span class="pm-badge pm-badge-cat">
                                    <?= htmlspecialchars($sub['category_name'] ?? '—') ?>
                                </span>
                            </td>

                            <td class="pm-order"><?= (int)$sub['display_order'] ?></td>

                            <td>
                                <?php if ($sub['is_active']): ?>
                                    <span class="pm-badge pm-badge-active">Active</span>
                                <?php else: ?>
                                    <span class="pm-badge pm-badge-inactive">Inactive</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div style="display:flex;gap:5px;">
                                    <a href="<?= BASE_URL ?>/admin/garments/subcategories/edit/<?= $sub['id'] ?>"
                                       class="btn-act btn-act-edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST"
                                          action="<?= BASE_URL ?>/admin/garments/subcategories/delete/<?= $sub['id'] ?>"
                                          onsubmit="return confirm('Are you sure you want to delete this subcategory?')">
                                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                                        <button type="submit" class="btn-act btn-act-del" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>
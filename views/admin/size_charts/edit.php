<?php 
ob_start(); 
$pageTitle = 'Edit Size Chart';
$breadcrumbs = [
    ['title' => 'Size Charts', 'url' => '/admin/size-charts'],
    ['title' => 'Edit Size Chart', 'url' => '']
];

$measurementsLookup = [];
foreach ($chart['measurements'] as $measurement) {
    $measurementsLookup[$measurement['size_id']] = $measurement;
}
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

.card {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    background: var(--white);
    overflow: hidden;
}

.card-header {
    background: var(--black);
    padding: 16px 24px;
    border-bottom: none;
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

.card-body {
    padding: 28px;
    background: var(--white);
}

.form-label {
    font-weight: 600;
    font-size: 0.78rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--black);
    margin-bottom: 7px;
    display: block;
}

.form-label .text-danger {
    color: var(--red) !important;
}

.form-control,
.form-select {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    font-size: 0.9rem;
    color: var(--black);
    background: var(--white);
    padding: 10px 13px;
    transition: border-color 0.15s;
    font-family: 'Barlow', sans-serif;
}

.form-control:focus,
.form-select:focus {
    border-color: var(--red);
    outline: none;
    box-shadow: none;
    background: var(--white);
}

.form-control::placeholder {
    color: var(--gray-400);
}

.form-control-sm {
    padding: 6px 9px;
    font-size: 0.82rem;
}

.form-control-sm:focus {
    border-color: var(--red);
    outline: none;
    box-shadow: none;
}

small.text-muted {
    font-size: 0.76rem;
    color: var(--gray-600) !important;
    margin-top: 4px;
    display: block;
}

.current-image-wrap {
    margin-top: 10px;
    display: inline-block;
}

.current-image-wrap img {
    max-width: 360px;
    border-radius: var(--radius);
    border: 1.5px solid var(--gray-200);
    display: block;
}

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
}

.section-header h5 i {
    color: var(--red);
}

.alert-info {
    background: #fff5f5;
    border: 1.5px solid var(--red);
    border-radius: var(--radius);
    color: var(--black);
    font-size: 0.85rem;
    padding: 12px 16px;
    margin-bottom: 18px;
}

.alert-info i {
    color: var(--red);
    margin-right: 4px;
}

.table {
    font-size: 0.82rem;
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
    font-size: 0.72rem;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    padding: 9px 10px;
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
    padding: 8px 10px;
    vertical-align: middle;
    border: none;
    border-right: 1px solid var(--gray-200);
}

.table tbody td:last-child {
    border-right: none;
}

.table tbody td strong {
    font-size: 0.85rem;
    color: var(--black);
}

.table tbody td small {
    font-size: 0.72rem;
    color: var(--gray-400);
}

.table-bordered {
    border: 1.5px solid var(--gray-200);
}

input[type="file"].form-control {
    padding: 8px 12px;
    cursor: pointer;
}

input[type="file"].form-control::-webkit-file-upload-button {
    background: var(--black);
    color: var(--white);
    border: none;
    border-radius: 2px;
    padding: 4px 12px;
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    font-size: 0.78rem;
    cursor: pointer;
    margin-right: 10px;
}

.form-check-input {
    border: 1.5px solid var(--gray-400);
    border-radius: 10px;
    cursor: pointer;
}

.form-check-input:checked {
    background-color: var(--red);
    border-color: var(--red);
}

.form-check-input:focus {
    box-shadow: none;
    border-color: var(--red);
}

.form-check-label {
    font-size: 0.88rem;
    font-weight: 500;
    color: var(--black);
    padding-left: 4px;
}

.btn-primary {
    background: var(--red);
    border: 1.5px solid var(--red);
    border-radius: var(--radius);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-size: 0.9rem;
    padding: 10px 24px;
    color: var(--white);
    transition: background 0.15s;
}

.btn-primary:hover,
.btn-primary:focus {
    background: var(--red-dark);
    border-color: var(--red-dark);
    color: var(--white);
    box-shadow: none;
}

.btn-secondary {
    background: transparent;
    border: 1.5px solid var(--black);
    border-radius: var(--radius);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-size: 0.9rem;
    padding: 10px 24px;
    color: var(--black);
    text-decoration: none;
    transition: background 0.15s, color 0.15s;
    display: inline-flex;
    align-items: center;
    gap: 7px;
}

.btn-secondary:hover,
.btn-secondary:focus {
    background: var(--black);
    color: var(--white);
    box-shadow: none;
}

.form-divider {
    height: 1px;
    background: var(--gray-200);
    margin: 24px 0;
}
</style>

<div class="row">
    <div class="col-lg-10 m-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Size Chart</h5>
            </div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/admin/size-charts/update/<?= $chart['id'] ?>" method="POST" enctype="multipart/form-data">
                    
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="mb-4">
                        <label class="form-label">Chart Name <span class="text-danger">*</span></label>
                        <input type="text" name="chart_name" class="form-control" 
                               value="<?= htmlspecialchars($chart['chart_name']) ?>" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Category (Optional)</label>
                            <select name="category_id" id="category_id" class="form-select">
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category['id'] ?>" 
                                            <?= $category['id'] == $chart['category_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($category['category_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Link this size chart to a category</small>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Subcategory (Optional)</label>
                            <select name="subcategory_id" id="subcategory_id" class="form-select">
                                <option value="">Select Subcategory</option>
                                <?php foreach ($subcategories as $subcategory): ?>
                                    <option value="<?= $subcategory['id'] ?>" 
                                            data-category="<?= $subcategory['category_id'] ?>"
                                            <?= $subcategory['id'] == $chart['subcategory_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($subcategory['subcategory_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Link this size chart to a subcategory</small>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($chart['description'] ?? '') ?></textarea>
                    </div>
                    
                    <?php if ($chart['chart_image']): ?>
                        <div class="mb-4">
                            <label class="form-label">Current Chart Image</label>
                            <div class="current-image-wrap">
                                <img src="<?= BASE_URL ?>/public/images/size_charts/<?= htmlspecialchars($chart['chart_image']) ?>" alt="Current Chart">
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="mb-4">
                        <label class="form-label">Change Chart Image</label>
                        <input type="file" name="chart_image" class="form-control" accept="image/*">
                        <small class="text-muted">Leave empty to keep current image. Supported: JPG, PNG, GIF. Max: 5MB</small>
                    </div>
                    
                    <div class="mb-4">
                        <div class="section-header">
                            <h5><i class="fas fa-ruler-horizontal"></i> Size Measurements</h5>
                        </div>

                        <div class="alert-info mb-3">
                            <i class="fas fa-info-circle"></i>
                            <strong>Instructions:</strong> Update measurements for each size. Leave fields blank if not applicable.
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th style="width:100px;">Size</th>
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
                                    <?php foreach ($sizes as $size): 
                                        $measurement = $measurementsLookup[$size['id']] ?? null;
                                    ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($size['size_code']) ?></strong>
                                                <small class="d-block text-muted"><?= htmlspecialchars($size['size_name']) ?></small>
                                            </td>
                                            <td><input type="text" name="sizes[<?= $size['id'] ?>][chest]" class="form-control form-control-sm" value="<?= htmlspecialchars($measurement['chest'] ?? '') ?>"></td>
                                            <td><input type="text" name="sizes[<?= $size['id'] ?>][waist]" class="form-control form-control-sm" value="<?= htmlspecialchars($measurement['waist'] ?? '') ?>"></td>
                                            <td><input type="text" name="sizes[<?= $size['id'] ?>][hip]" class="form-control form-control-sm" value="<?= htmlspecialchars($measurement['hip'] ?? '') ?>"></td>
                                            <td><input type="text" name="sizes[<?= $size['id'] ?>][shoulder]" class="form-control form-control-sm" value="<?= htmlspecialchars($measurement['shoulder'] ?? '') ?>"></td>
                                            <td><input type="text" name="sizes[<?= $size['id'] ?>][sleeve]" class="form-control form-control-sm" value="<?= htmlspecialchars($measurement['sleeve'] ?? '') ?>"></td>
                                            <td><input type="text" name="sizes[<?= $size['id'] ?>][length]" class="form-control form-control-sm" value="<?= htmlspecialchars($measurement['length'] ?? '') ?>"></td>
                                            <td><input type="text" name="sizes[<?= $size['id'] ?>][inseam]" class="form-control form-control-sm" value="<?= htmlspecialchars($measurement['inseam'] ?? '') ?>"></td>
                                            <td><input type="text" name="sizes[<?= $size['id'] ?>][neck]" class="form-control form-control-sm" value="<?= htmlspecialchars($measurement['neck'] ?? '') ?>"></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" 
                                   <?= $chart['is_active'] ? 'checked' : '' ?>>
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>

                    <div class="form-divider"></div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?= BASE_URL ?>/admin/size-charts" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Size Chart
                        </button>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('category_id').addEventListener('change', function() {
    const categoryId = this.value;
    const subcategorySelect = document.getElementById('subcategory_id');
    const subcategoryOptions = subcategorySelect.querySelectorAll('option');
    
    subcategoryOptions.forEach(function(option) {
        if (option.value === '') {
            option.style.display = 'block';
            return;
        }
        if (categoryId === '' || option.dataset.category === categoryId) {
            option.style.display = 'block';
        } else {
            option.style.display = 'none';
        }
    });
    
    const selectedSubcategory = subcategorySelect.options[subcategorySelect.selectedIndex];
    if (selectedSubcategory && selectedSubcategory.dataset.category !== categoryId && categoryId !== '') {
        subcategorySelect.value = '';
    }
});

document.getElementById('category_id').dispatchEvent(new Event('change'));
</script>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>
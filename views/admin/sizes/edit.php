<?php 
ob_start(); 
$pageTitle = 'Edit Size';
$breadcrumbs = [
    ['title' => 'Sizes', 'url' => '/admin/sizes'],
    ['title' => 'Edit Size', 'url' => '']
];
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@600;700&display=swap');

:root {
    --red: #eb2627;
    --red-dark: #c41f20;
    --black: #000000;
    --white: #ffffff;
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
    padding: 28px 28px 24px;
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

.form-control {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    font-size: 0.9rem;
    color: var(--black);
    background: var(--white);
    padding: 10px 13px;
    transition: border-color 0.15s;
    font-family: 'Barlow', sans-serif;
}

.form-control:focus {
    border-color: var(--red);
    outline: none;
    box-shadow: none;
    background: var(--white);
}

.form-control::placeholder {
    color: var(--gray-400);
}

small.text-muted {
    font-size: 0.76rem;
    color: var(--gray-600) !important;
    margin-top: 4px;
    display: block;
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
    <div class="col-lg-8 m-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Size</h5>
            </div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/admin/sizes/update/<?= $size['id'] ?>" method="POST">
                    
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="mb-4">
                        <label class="form-label">Size Name <span class="text-danger">*</span></label>
                        <input type="text" name="size_name" class="form-control" 
                               value="<?= htmlspecialchars($size['size_name']) ?>" required>
                        <small class="text-muted">Full name of the size</small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Size Code <span class="text-danger">*</span></label>
                        <input type="text" name="size_code" class="form-control" 
                               value="<?= htmlspecialchars($size['size_code']) ?>" required 
                               style="text-transform: uppercase;">
                        <small class="text-muted">Short code (e.g., XS, S, M, L, XL, 2XL)</small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" 
                               value="<?= $size['sort_order'] ?>" min="0">
                        <small class="text-muted">Lower numbers appear first</small>
                    </div>
                    
                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" 
                                   <?= $size['is_active'] ? 'checked' : '' ?>>
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>

                    <div class="form-divider"></div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?= BASE_URL ?>/admin/sizes" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Size
                        </button>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>
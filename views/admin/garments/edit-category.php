<?php
ob_start();
$pageTitle   = 'Edit Garment Category';
$breadcrumbs = [
    ['title' => 'Garments',      'url' => '/admin/garments/categories'],
    ['title' => 'Categories',    'url' => '/admin/garments/categories'],
    ['title' => 'Edit Category', 'url' => '']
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

.cat-wrapper { max-width: 780px; margin: 0 auto; }

.cat-card {
    background: var(--white);
    border: 1px solid var(--gray-200);
    border-radius: var(--radius);
    overflow: hidden;
}

.cat-card-header {
    background: var(--black);
    padding: 16px 24px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.cat-card-header h5 {
    color: var(--white);
    font-size: 1rem;
    font-weight: 700;
    margin: 0;
    letter-spacing: .2px;
}
.cat-card-header .header-icon {
    width: 32px; height: 32px;
    background: var(--red);
    border-radius: var(--radius);
    display: flex; align-items: center; justify-content: center;
    color: var(--white); font-size: .85rem; flex-shrink: 0;
}

.cat-card-body { padding: 28px 24px; }

.cat-divider { height: 1px; background: var(--gray-100); margin: 22px 0; }

.cat-form-label {
    font-size: .82rem;
    font-weight: 700;
    color: var(--black);
    letter-spacing: .3px;
    text-transform: uppercase;
    margin-bottom: 7px;
    display: block;
}
.cat-form-label .req { color: var(--red); margin-left: 2px; }
.cat-form-label .opt { color: var(--gray-400); font-size: .75rem; font-weight: 400; text-transform: none; margin-left: 4px; }

.cat-input {
    width: 100%;
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    padding: 10px 13px;
    font-size: .875rem;
    color: var(--black);
    background: var(--white);
    outline: none;
    transition: border-color .18s;
    font-family: inherit;
}
.cat-input:focus { border-color: var(--red); }
.cat-input::placeholder { color: var(--gray-400); }

.field-hint { font-size: .75rem; color: var(--gray-400); margin-top: 4px; }

/* Current logo block */
.cat-current-block {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 14px;
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    background: var(--gray-50);
    margin-bottom: 12px;
}
.cat-current-img {
    width: 72px; height: 72px;
    object-fit: cover;
    border-radius: var(--radius);
    border: 1px solid var(--gray-200);
    flex-shrink: 0;
}
.cat-current-label {
    font-size: .73rem;
    font-weight: 600;
    color: var(--gray-400);
    text-transform: uppercase;
    letter-spacing: .4px;
    margin-bottom: 4px;
}
.cat-current-hint { font-size: .78rem; color: var(--gray-600); }

/* File drop zone */
.cat-file-wrap {
    position: relative;
    border: 1.5px dashed var(--gray-200);
    border-radius: var(--radius);
    padding: 18px;
    text-align: center;
    background: var(--gray-50);
    cursor: pointer;
    transition: border-color .18s, background .18s;
}
.cat-file-wrap:hover { border-color: var(--red); background: #fff8f8; }
.cat-file-wrap input[type="file"] {
    position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;
}
.cat-file-icon  { font-size: 1.4rem; color: var(--gray-400); margin-bottom: 6px; display: block; }
.cat-file-label { font-size: .83rem; color: var(--gray-600); margin-bottom: 3px; }
.cat-file-hint  { font-size: .75rem; color: var(--gray-400); }

/* New preview */
.cat-preview-wrap {
    display: none;
    align-items: center;
    gap: 14px;
    margin-top: 12px;
    padding: 12px 14px;
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    background: var(--gray-50);
}
.cat-preview-wrap.show { display: flex; }
.cat-preview-img {
    width: 72px; height: 72px;
    object-fit: cover;
    border-radius: var(--radius);
    border: 1px solid var(--gray-200);
    flex-shrink: 0;
}
.cat-preview-info { flex: 1; min-width: 0; }
.cat-preview-name { font-size: .82rem; font-weight: 700; color: var(--black); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.cat-preview-size { font-size: .75rem; color: var(--gray-400); margin-top: 2px; }
.btn-remove-img {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 10px; border-radius: var(--radius);
    font-size: .75rem; font-weight: 600;
    border: 1.5px solid var(--red); color: var(--red); background: var(--white);
    cursor: pointer; transition: background .15s, color .15s; flex-shrink: 0;
}
.btn-remove-img:hover { background: var(--red); color: var(--white); }

/* Toggle */
.cat-switch-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 16px;
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    background: var(--gray-50);
    transition: border-color .18s;
}
.cat-switch-row:hover { border-color: var(--gray-400); }
.cat-switch-info { flex: 1; }
.cat-switch-title { font-size: .875rem; font-weight: 700; color: var(--black); margin-bottom: 2px; }
.cat-switch-desc  { font-size: .77rem; color: var(--gray-400); }
.form-check-input {
    width: 2.4em; height: 1.3em; cursor: pointer; flex-shrink: 0;
}
.form-check-input:checked { background-color: var(--red); border-color: var(--red); }
.form-check-input:focus   { border-color: var(--red); outline: none; }

/* Footer */
.cat-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 24px;
    background: var(--gray-50);
    border-top: 1px solid var(--gray-100);
}
.btn-cancel {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 9px 20px; border-radius: var(--radius);
    font-size: .85rem; font-weight: 600;
    color: var(--gray-600); background: var(--white);
    border: 1.5px solid var(--gray-200); text-decoration: none;
    transition: all .15s;
}
.btn-cancel:hover { border-color: var(--black); color: var(--black); background: var(--gray-100); }
.btn-submit {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 9px 22px; border-radius: var(--radius);
    font-size: .85rem; font-weight: 700;
    color: var(--white); background: var(--red);
    border: none; cursor: pointer; letter-spacing: .2px; transition: background .18s;
}
.btn-submit:hover { background: var(--red-dk); }
</style>

<div class="cat-wrapper">
    <div class="cat-card">

        <div class="cat-card-header">
            <div class="header-icon"><i class="fas fa-pen"></i></div>
            <h5>Edit Garment Category</h5>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

            <div class="cat-card-body">

                <!-- Garment Name -->
                <div class="mb-4">
                    <label class="cat-form-label">Garment Name <span class="req">*</span></label>
                    <input type="text" name="name" class="cat-input" required
                           value="<?= htmlspecialchars($category['name']) ?>">
                    <div class="field-hint">This will be displayed to customers.</div>
                </div>

                <!-- Logo Image -->
                <div class="mb-4">
                    <label class="cat-form-label">Logo Image <span class="opt">(optional)</span></label>

                    <?php if (!empty($category['logo_image'])): ?>
                        <div class="cat-current-block">
                            <img src="<?= BASE_URL ?>/public/images/garments/logos/<?= htmlspecialchars($category['logo_image']) ?>"
                                 class="cat-current-img" alt="Current Logo">
                            <div>
                                <div class="cat-current-label">Current logo</div>
                                <div class="cat-current-hint">Upload below to replace it.</div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="cat-file-wrap" id="fileWrap">
                        <input type="file" name="logo_image" id="logoImageInput"
                               accept="image/jpeg,image/jpg,image/png,image/webp">
                        <span class="cat-file-icon"><i class="fas fa-cloud-upload-alt"></i></span>
                        <div class="cat-file-label">Click or drag & drop to <?= !empty($category['logo_image']) ? 'replace' : 'upload' ?> logo</div>
                        <div class="cat-file-hint">JPG, PNG, WEBP &mdash; max 2MB &mdash; square image recommended</div>
                    </div>

                    <div class="cat-preview-wrap" id="logoPreviewWrap">
                        <img id="previewImg" src="" class="cat-preview-img" alt="Preview">
                        <div class="cat-preview-info">
                            <div class="cat-preview-name" id="previewName"></div>
                            <div class="cat-preview-size" id="previewSize"></div>
                        </div>
                        <button type="button" class="btn-remove-img" onclick="clearLogo()">
                            <i class="fas fa-times"></i> Clear
                        </button>
                    </div>
                </div>

                <div class="cat-divider"></div>

                <!-- Display Order -->
                <div class="mb-4">
                    <label class="cat-form-label">Display Order</label>
                    <input type="number" name="display_order" class="cat-input"
                           value="<?= (int)$category['display_order'] ?>" min="0"
                           style="max-width:160px;">
                    <div class="field-hint">Lower numbers appear first.</div>
                </div>

                <!-- Active toggle -->
                <div class="mb-0">
                    <div class="cat-switch-row">
                        <div class="cat-switch-info">
                            <div class="cat-switch-title">Active</div>
                            <div class="cat-switch-desc">Category will be visible to customers</div>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                   <?= $category['is_active'] ? 'checked' : '' ?>>
                        </div>
                    </div>
                </div>

            </div>

            <div class="cat-footer">
                <a href="<?= BASE_URL ?>/admin/garments/categories" class="btn-cancel">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Update Category
                </button>
            </div>

        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script>
document.getElementById('logoImageInput').addEventListener('change', function () {
    if (this.files && this.files[0]) {
        var file   = this.files[0];
        var reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('previewImg').src              = e.target.result;
            document.getElementById('previewName').textContent     = file.name;
            document.getElementById('previewSize').textContent     = (file.size / 1024).toFixed(1) + ' KB';
            document.getElementById('logoPreviewWrap').classList.add('show');
            document.getElementById('fileWrap').style.borderColor = 'var(--red)';
        };
        reader.readAsDataURL(file);
    }
});

function clearLogo() {
    document.getElementById('logoImageInput').value            = '';
    document.getElementById('previewImg').src                  = '';
    document.getElementById('previewName').textContent         = '';
    document.getElementById('previewSize').textContent         = '';
    document.getElementById('logoPreviewWrap').classList.remove('show');
    document.getElementById('fileWrap').style.borderColor      = 'var(--gray-200)';
}
</script>
<?php
ob_start();
$pageTitle   = 'Edit Sub-Category';
$breadcrumbs = [
    ['title' => 'Sub-Categories', 'url' => '/admin/subcategories'],
    ['title' => 'Edit Sub-Category', 'url' => ''],
];
$hasImage = !empty($subCategory['sub_category_image']);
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
    width: 32px;
    height: 32px;
    background: var(--red);
    border-radius: var(--radius);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--white);
    font-size: .85rem;
    flex-shrink: 0;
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

.cat-input,
.cat-select {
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
    appearance: none;
}
.cat-input:focus,
.cat-select:focus { border-color: var(--red); }
.cat-input::placeholder { color: var(--gray-400); }

.cat-select-wrap { position: relative; }
.cat-select-wrap::after {
    content: '\f078';
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    font-size: .7rem;
    color: var(--gray-400);
    position: absolute;
    right: 13px;
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none;
}

/* Current image block */
.cat-current-block {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 14px;
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    background: var(--gray-50);
    margin-bottom: 12px;
    transition: border-color .18s;
}
.cat-current-img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: var(--radius);
    border: 1px solid var(--gray-200);
    flex-shrink: 0;
    transition: opacity .2s, filter .2s;
}
.cat-current-img.faded { opacity: .25; filter: grayscale(100%); }
.cat-current-info { flex: 1; }
.cat-current-label { font-size: .73rem; font-weight: 600; color: var(--gray-400); text-transform: uppercase; letter-spacing: .4px; margin-bottom: 8px; }

.cat-remove-row {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}
.cat-remove-row input[type="checkbox"] {
    width: 15px;
    height: 15px;
    accent-color: var(--red);
    cursor: pointer;
    flex-shrink: 0;
}
.cat-remove-row label {
    font-size: .82rem;
    font-weight: 600;
    color: var(--red);
    cursor: pointer;
    margin: 0;
}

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
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}
.cat-file-icon  { font-size: 1.5rem; color: var(--gray-400); margin-bottom: 6px; display: block; }
.cat-file-label { font-size: .83rem; color: var(--gray-600); margin-bottom: 3px; }
.cat-file-hint  { font-size: .75rem; color: var(--gray-400); }

/* New image preview */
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
    width: 72px;
    height: 72px;
    object-fit: cover;
    border-radius: var(--radius);
    border: 1px solid var(--gray-200);
    flex-shrink: 0;
}
.cat-preview-info { flex: 1; min-width: 0; }
.cat-preview-name { font-size: .82rem; font-weight: 700; color: var(--black); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.cat-preview-size { font-size: .75rem; color: var(--gray-400); margin-top: 2px; }

.btn-remove-img {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 10px;
    border-radius: var(--radius);
    font-size: .75rem;
    font-weight: 600;
    border: 1.5px solid var(--red);
    color: var(--red);
    background: var(--white);
    cursor: pointer;
    transition: background .15s, color .15s;
    flex-shrink: 0;
}
.btn-remove-img:hover { background: var(--red); color: var(--white); }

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
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 20px;
    border-radius: var(--radius);
    font-size: .85rem;
    font-weight: 600;
    color: var(--gray-600);
    background: var(--white);
    border: 1.5px solid var(--gray-200);
    text-decoration: none;
    transition: border-color .15s, color .15s, background .15s;
}
.btn-cancel:hover { border-color: var(--black); color: var(--black); background: var(--gray-100); }

.btn-submit {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 22px;
    border-radius: var(--radius);
    font-size: .85rem;
    font-weight: 700;
    color: var(--white);
    background: var(--red);
    border: none;
    cursor: pointer;
    letter-spacing: .2px;
    transition: background .18s;
}
.btn-submit:hover { background: var(--red-dk); }
</style>

<div class="cat-wrapper">
    <div class="cat-card">

        <div class="cat-card-header">
            <div class="header-icon"><i class="fas fa-folder-open"></i></div>
            <h5>Edit Sub-Category</h5>
        </div>

        <form action="<?= BASE_URL ?>/admin/subcategories/update/<?= $subCategory['id'] ?>"
              method="POST"
              enctype="multipart/form-data">

            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

            <div class="cat-card-body">

                <!-- Parent Category -->
                <div class="mb-4">
                    <label class="cat-form-label">Parent Category <span class="req">*</span></label>
                    <div class="cat-select-wrap">
                        <select name="category_id" class="cat-select" required>
                            <option value="">— Select Category —</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"
                                        <?= $cat['id'] == $subCategory['category_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['category_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Sub-Category Name -->
                <div class="mb-4">
                    <label class="cat-form-label">Sub-Category Name <span class="req">*</span></label>
                    <input type="text" name="sub_category_name" class="cat-input"
                           value="<?= htmlspecialchars($subCategory['sub_category_name']) ?>"
                           required>
                </div>

                <div class="cat-divider"></div>

                <!-- Image -->
                <div class="mb-0">
                    <label class="cat-form-label">Image <span class="opt">(optional)</span></label>

                    <?php if ($hasImage): ?>
                    <div class="cat-current-block" id="existingImageWrap">
                        <img src="<?= BASE_URL ?>/public/images/subcategories/<?= htmlspecialchars($subCategory['sub_category_image']) ?>"
                             class="cat-current-img" id="existingImg" alt="Current image">
                        <div class="cat-current-info">
                            <div class="cat-current-label">Current image</div>
                            <div class="cat-remove-row">
                                <input type="checkbox" name="remove_image" id="removeImage"
                                       value="1" onchange="toggleRemoveImage(this)">
                                <label for="removeImage">
                                    <i class="fas fa-trash me-1"></i> Remove current image
                                </label>
                            </div>
                            <div style="font-size:.75rem;color:var(--gray-400);margin-top:5px;">
                                Upload below to replace, or check to remove entirely.
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="cat-file-wrap" id="fileWrap">
                        <input type="file" name="sub_category_image" id="subCatImageInput" accept="image/*">
                        <span class="cat-file-icon"><i class="fas fa-cloud-upload-alt"></i></span>
                        <div class="cat-file-label">Click or drag & drop to <?= $hasImage ? 'replace' : 'upload' ?> image</div>
                        <div class="cat-file-hint">JPG, PNG, GIF, WebP &mdash; max 2MB</div>
                    </div>

                    <div class="cat-preview-wrap" id="imagePreviewWrap">
                        <img id="imagePreview" src="#" class="cat-preview-img" alt="Preview">
                        <div class="cat-preview-info">
                            <div class="cat-preview-name" id="previewName"></div>
                            <div class="cat-preview-size" id="previewSize"></div>
                        </div>
                        <button type="button" class="btn-remove-img" onclick="clearNewImage()">
                            <i class="fas fa-times"></i> Clear
                        </button>
                    </div>
                </div>

            </div>

            <div class="cat-footer">
                <a href="<?= BASE_URL ?>/admin/subcategories" class="btn-cancel">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Update Sub-Category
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
document.getElementById('subCatImageInput').addEventListener('change', function () {
    if (this.files && this.files[0]) {
        const file   = this.files[0];
        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('imagePreview').src        = e.target.result;
            document.getElementById('previewName').textContent = file.name;
            document.getElementById('previewSize').textContent = (file.size / 1024).toFixed(1) + ' KB';
            document.getElementById('imagePreviewWrap').classList.add('show');
            document.getElementById('fileWrap').style.borderColor = 'var(--red)';
        };
        reader.readAsDataURL(file);
    }
});

function clearNewImage() {
    document.getElementById('subCatImageInput').value         = '';
    document.getElementById('imagePreview').src               = '#';
    document.getElementById('previewName').textContent        = '';
    document.getElementById('previewSize').textContent        = '';
    document.getElementById('imagePreviewWrap').classList.remove('show');
    document.getElementById('fileWrap').style.borderColor     = 'var(--gray-200)';
}

function toggleRemoveImage(checkbox) {
    const img = document.getElementById('existingImg');
    if (checkbox.checked) {
        img.classList.add('faded');
    } else {
        img.classList.remove('faded');
    }
}
</script>
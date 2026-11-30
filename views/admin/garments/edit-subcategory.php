<?php
ob_start();
$pageTitle   = 'Edit Garment Subcategory';
$breadcrumbs = [
    ['title' => 'Garments',         'url' => '/admin/garments/categories'],
    ['title' => 'Subcategories',    'url' => '/admin/garments/subcategories'],
    ['title' => 'Edit Subcategory', 'url' => '']
];
$attachedMap = [];
foreach ($allProducts as $p) {
    if (in_array($p['id'], $attachedProductIds)) {
        $attachedMap[$p['id']] = htmlspecialchars($p['product_name']);
    }
}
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

.cat-wrapper { max-width: 820px; margin: 0 auto; }

.cat-card {
    background: var(--white);
    border: 1px solid var(--gray-200);
    border-radius: var(--radius);
    overflow: hidden;
}

.cat-card-header {
    background: var(--black);
    padding: 16px 24px;
    display: flex; align-items: center; gap: 10px;
}
.cat-card-header h5 {
    color: var(--white); font-size: 1rem; font-weight: 700; margin: 0; letter-spacing: .2px;
}
.cat-card-header .header-icon {
    width: 32px; height: 32px; background: var(--red);
    border-radius: var(--radius);
    display: flex; align-items: center; justify-content: center;
    color: var(--white); font-size: .85rem; flex-shrink: 0;
}

.cat-card-body { padding: 28px 24px; }
.cat-divider   { height: 1px; background: var(--gray-100); margin: 22px 0; }

.cat-form-label {
    font-size: .82rem; font-weight: 700; color: var(--black);
    letter-spacing: .3px; text-transform: uppercase; margin-bottom: 7px; display: block;
}
.cat-form-label .req { color: var(--red); margin-left: 2px; }
.cat-form-label .opt { color: var(--gray-400); font-size: .75rem; font-weight: 400; text-transform: none; margin-left: 4px; }

.cat-input, .cat-select {
    width: 100%;
    border: 1.5px solid var(--gray-200); border-radius: var(--radius);
    padding: 10px 13px; font-size: .875rem; color: var(--black);
    background: var(--white); outline: none;
    transition: border-color .18s; font-family: inherit; appearance: none;
}
.cat-input:focus, .cat-select:focus { border-color: var(--red); }
.cat-input::placeholder { color: var(--gray-400); }

.cat-select-wrap { position: relative; }
.cat-select-wrap::after {
    content: '\f078'; font-family: 'Font Awesome 5 Free'; font-weight: 900;
    font-size: .68rem; color: var(--gray-400);
    position: absolute; right: 13px; top: 50%; transform: translateY(-50%); pointer-events: none;
}

.field-hint { font-size: .75rem; color: var(--gray-400); margin-top: 4px; }

.cat-current-block {
    border: 1.5px solid var(--gray-200); border-radius: var(--radius);
    overflow: hidden; margin-bottom: 12px;
}
.cat-current-block img { display: block; width: 100%; max-height: 180px; object-fit: cover; }
.cat-current-label {
    padding: 6px 10px; font-size: .72rem; font-weight: 600;
    text-transform: uppercase; letter-spacing: .4px; color: var(--gray-400);
    background: var(--gray-50); border-top: 1px solid var(--gray-100);
}

.cat-file-wrap {
    position: relative;
    border: 1.5px dashed var(--gray-200); border-radius: var(--radius);
    padding: 18px; text-align: center; background: var(--gray-50);
    cursor: pointer; transition: border-color .18s, background .18s;
}
.cat-file-wrap:hover { border-color: var(--red); background: #fff8f8; }
.cat-file-wrap input[type="file"] {
    position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;
}
.cat-file-icon  { font-size: 1.4rem; color: var(--gray-400); margin-bottom: 6px; display: block; }
.cat-file-label { font-size: .83rem; color: var(--gray-600); margin-bottom: 3px; }
.cat-file-hint  { font-size: .75rem; color: var(--gray-400); }

.banner-preview-wrap {
    display: none; margin-top: 10px;
    border: 1.5px solid var(--gray-200); border-radius: var(--radius); overflow: hidden;
}
.banner-preview-wrap.show { display: block; }
.banner-preview-wrap img { width: 100%; max-height: 180px; object-fit: cover; display: block; }
.banner-preview-footer {
    padding: 6px 10px; font-size: .72rem; font-weight: 600;
    text-transform: uppercase; letter-spacing: .4px; color: var(--gray-400);
    background: var(--gray-50); border-top: 1px solid var(--gray-100);
    display: flex; align-items: center; justify-content: space-between;
}
.btn-clear-banner {
    font-size: .72rem; font-weight: 600; color: var(--red);
    background: none; border: none; cursor: pointer; padding: 0;
}
.btn-clear-banner:hover { text-decoration: underline; }

.cat-switch-row {
    display: flex; align-items: center; justify-content: space-between;
    padding: 14px 16px; border: 1.5px solid var(--gray-200);
    border-radius: var(--radius); background: var(--gray-50); transition: border-color .18s;
}
.cat-switch-row:hover { border-color: var(--gray-400); }
.cat-switch-info  { flex: 1; }
.cat-switch-title { font-size: .875rem; font-weight: 700; color: var(--black); margin-bottom: 2px; }
.cat-switch-desc  { font-size: .77rem; color: var(--gray-400); }
.form-check-input {
    width: 2.4em; height: 1.3em; cursor: pointer; flex-shrink: 0;
}
.form-check-input:checked { background-color: var(--red); border-color: var(--red); }
.form-check-input:focus   { border-color: var(--red); outline: none; }

.product-section-header {
    display: flex; align-items: baseline; justify-content: space-between; margin-bottom: 10px;
}
.product-section-title {
    font-size: .82rem; font-weight: 700; color: var(--black);
    letter-spacing: .3px; text-transform: uppercase;
}
.product-selected-count { font-size: .78rem; color: var(--gray-400); }
.product-selected-count span { color: var(--red); font-weight: 700; }

.product-search-wrap { position: relative; }
.product-search-wrap i {
    position: absolute; left: 12px; top: 50%;
    transform: translateY(-50%); color: var(--gray-400); font-size: .8rem; pointer-events: none;
}
.product-search {
    width: 100%;
    border: 1.5px solid var(--gray-200); border-radius: var(--radius);
    padding: 9px 13px 9px 36px; font-size: .875rem; color: var(--black);
    background: var(--white); outline: none; font-family: inherit;
    transition: border-color .18s; margin-bottom: 10px;
}
.product-search:focus { border-color: var(--red); }

.selected-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 10px; }
.sel-tag {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 4px 10px; background: var(--black); color: var(--white);
    border-radius: var(--radius); font-size: .75rem; font-weight: 600;
}
.sel-tag button {
    background: none; border: none; color: var(--gray-400);
    cursor: pointer; font-size: .8rem; line-height: 1; padding: 0;
    display: flex; align-items: center; transition: color .15s;
}
.sel-tag button:hover { color: var(--red); }

.product-list-wrap {
    border: 1.5px solid var(--gray-200); border-radius: var(--radius);
    overflow: hidden; max-height: 300px; overflow-y: auto;
}
.product-list-wrap::-webkit-scrollbar { width: 4px; }
.product-list-wrap::-webkit-scrollbar-track { background: var(--gray-50); }
.product-list-wrap::-webkit-scrollbar-thumb { background: var(--gray-200); border-radius: 2px; }

.product-item {
    display: flex; align-items: center; gap: 12px;
    padding: 10px 12px; border-bottom: 1px solid var(--gray-100); transition: background .12s;
}
.product-item:last-child { border-bottom: none; }
.product-item:hover { background: #fff8f8; }

.product-thumb {
    width: 42px; height: 42px; object-fit: cover;
    border-radius: var(--radius); border: 1px solid var(--gray-200); flex-shrink: 0; display: block;
}
.product-thumb-placeholder {
    width: 42px; height: 42px; border-radius: var(--radius);
    background: var(--gray-100); border: 1px solid var(--gray-200);
    display: flex; align-items: center; justify-content: center;
    color: var(--gray-400); font-size: .75rem; flex-shrink: 0;
}
.product-info { flex: 1; min-width: 0; }
.product-name { font-size: .84rem; font-weight: 700; color: var(--black); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.product-meta { font-size: .75rem; color: var(--gray-400); margin-top: 1px; }

.btn-attach {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 12px; border-radius: var(--radius);
    font-size: .75rem; font-weight: 700;
    border: 1.5px solid var(--red); color: var(--red); background: var(--white);
    cursor: pointer; transition: background .15s, color .15s; flex-shrink: 0; white-space: nowrap;
}
.btn-attach:hover { background: var(--red); color: var(--white); }
.btn-attach.added { border-color: #166534; background: #166534; color: var(--white); cursor: default; }

.product-empty { padding: 28px; text-align: center; font-size: .84rem; color: var(--gray-400); }

.cat-footer {
    display: flex; justify-content: space-between; align-items: center;
    padding: 16px 24px; background: var(--gray-50); border-top: 1px solid var(--gray-100);
}
.btn-cancel {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 9px 20px; border-radius: var(--radius);
    font-size: .85rem; font-weight: 600; color: var(--gray-600);
    background: var(--white); border: 1.5px solid var(--gray-200);
    text-decoration: none; transition: all .15s;
}
.btn-cancel:hover { border-color: var(--black); color: var(--black); background: var(--gray-100); }
.btn-submit {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 9px 22px; border-radius: var(--radius);
    font-size: .85rem; font-weight: 700; color: var(--white); background: var(--red);
    border: none; cursor: pointer; letter-spacing: .2px; transition: background .18s;
}
.btn-submit:hover { background: var(--red-dk); }
</style>

<div class="cat-wrapper">
    <div class="cat-card">

        <div class="cat-card-header">
            <div class="header-icon"><i class="fas fa-pen"></i></div>
            <h5>Edit Garment Subcategory</h5>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

            <div class="cat-card-body">

                <!-- Parent Category -->
                <div class="mb-4">
                    <label class="cat-form-label">Garment Category <span class="req">*</span></label>
                    <div class="cat-select-wrap">
                        <select name="garment_category_id" class="cat-select" required>
                            <option value="">— Select Category —</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"
                                    <?= $subcategory['garment_category_id'] == $cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field-hint">Select the parent garment category.</div>
                </div>

                <!-- Subcategory Name -->
                <div class="mb-4">
                    <label class="cat-form-label">Subcategory Name <span class="req">*</span></label>
                    <input type="text" name="name" class="cat-input" required
                           value="<?= htmlspecialchars($subcategory['name']) ?>">
                    <div class="field-hint">This will be displayed to customers.</div>
                </div>

                <!-- Banner Image -->
                <div class="mb-4">
                    <label class="cat-form-label">Banner Image <span class="opt">(optional · 800×400px · max 5MB)</span></label>

                    <?php if (!empty($subcategory['banner_image'])): ?>
                        <div class="cat-current-block">
                            <img src="<?= BASE_URL ?>/public/images/garments/banners/<?= htmlspecialchars($subcategory['banner_image']) ?>"
                                 alt="Current Banner">
                            <div class="cat-current-label">Current banner — leave empty to keep</div>
                        </div>
                    <?php endif; ?>

                    <div class="cat-file-wrap" id="bannerFileWrap">
                        <input type="file" name="banner_image" id="bannerImageInput"
                               accept="image/jpeg,image/jpg,image/png,image/webp">
                        <span class="cat-file-icon"><i class="fas fa-cloud-upload-alt"></i></span>
                        <div class="cat-file-label">Click or drag & drop to <?= !empty($subcategory['banner_image']) ? 'replace' : 'upload' ?> banner</div>
                        <div class="cat-file-hint">JPG, PNG, WEBP &mdash; leave empty to keep current</div>
                    </div>

                    <div class="banner-preview-wrap" id="bannerPreviewWrap">
                        <img id="previewImg" src="" alt="Preview">
                        <div class="banner-preview-footer">
                            <span id="bannerPreviewName"></span>
                            <button type="button" class="btn-clear-banner" onclick="clearBanner()">
                                <i class="fas fa-times me-1"></i>Remove
                            </button>
                        </div>
                    </div>
                </div>

                <div class="cat-divider"></div>

                <!-- Display Order -->
                <div class="mb-4">
                    <label class="cat-form-label">Display Order</label>
                    <input type="number" name="display_order" class="cat-input"
                           value="<?= (int)$subcategory['display_order'] ?>" min="0"
                           style="max-width:160px;">
                    <div class="field-hint">Lower numbers appear first.</div>
                </div>

                <!-- Active toggle -->
                <div class="mb-4">
                    <div class="cat-switch-row">
                        <div class="cat-switch-info">
                            <div class="cat-switch-title">Active</div>
                            <div class="cat-switch-desc">Subcategory will be visible to customers</div>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                   <?= $subcategory['is_active'] ? 'checked' : '' ?>>
                        </div>
                    </div>
                </div>

                <div class="cat-divider"></div>

                <!-- Product Selector -->
                <div class="mb-0">
                    <div class="product-section-header">
                        <div class="product-section-title">Attach Products</div>
                        <div class="product-selected-count"><span id="selectedCount">0</span> selected</div>
                    </div>

                    <div class="product-search-wrap">
                        <i class="fas fa-search"></i>
                        <input type="text" id="productSearch" class="product-search"
                               placeholder="Search by product name or brand…">
                    </div>

                    <div class="selected-tags" id="selectedTags"></div>

                    <div class="product-list-wrap" id="productList">
                        <?php if (empty($allProducts)): ?>
                            <div class="product-empty">No active products found.</div>
                        <?php else: ?>
                            <?php foreach ($allProducts as $product): ?>
                                <div class="product-item"
                                     data-name="<?= strtolower(htmlspecialchars($product['product_name'])) ?>"
                                     data-brand="<?= strtolower(htmlspecialchars($product['brand_name'] ?? '')) ?>">

                                    <?php if (!empty($product['primary_image'])): ?>
                                        <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($product['primary_image']) ?>"
                                             class="product-thumb" alt="">
                                    <?php else: ?>
                                        <div class="product-thumb-placeholder">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    <?php endif; ?>

                                    <div class="product-info">
                                        <div class="product-name"><?= htmlspecialchars($product['product_name']) ?></div>
                                        <div class="product-meta">
                                            <?php if (!empty($product['brand_name'])): ?>
                                                <?= htmlspecialchars($product['brand_name']) ?> &nbsp;·&nbsp;
                                            <?php endif; ?>
                                            ₹<?= number_format($product['product_price'], 0) ?>
                                        </div>
                                    </div>

                                    <button type="button"
                                            class="btn-attach"
                                            data-id="<?= $product['id'] ?>"
                                            data-name="<?= htmlspecialchars($product['product_name']) ?>">
                                        <i class="fas fa-plus"></i> Add
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <div id="hiddenInputs"></div>
                </div>

            </div>

            <div class="cat-footer">
                <a href="<?= BASE_URL ?>/admin/garments/subcategories" class="btn-cancel">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Update Subcategory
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
var selected = <?= json_encode($attachedMap) ?>;

(function () {
    function updateUI() {
        var tags         = document.getElementById('selectedTags');
        var hiddenInputs = document.getElementById('hiddenInputs');
        var countEl      = document.getElementById('selectedCount');

        tags.innerHTML         = '';
        hiddenInputs.innerHTML = '';

        var keys = Object.keys(selected);
        countEl.textContent = keys.length;

        keys.forEach(function (id) {
            var tag       = document.createElement('span');
            tag.className = 'sel-tag';
            tag.innerHTML = escHtml(selected[id]) +
                '<button type="button" data-remove="' + id + '" title="Remove"><i class="fas fa-times"></i></button>';
            tags.appendChild(tag);

            var input   = document.createElement('input');
            input.type  = 'hidden';
            input.name  = 'product_ids[]';
            input.value = id;
            hiddenInputs.appendChild(input);
        });

        document.querySelectorAll('.btn-attach').forEach(function (btn) {
            var pid = btn.getAttribute('data-id');
            if (selected[pid]) {
                btn.classList.add('added');
                btn.innerHTML = '<i class="fas fa-check"></i> Added';
                btn.disabled  = true;
            } else {
                btn.classList.remove('added');
                btn.innerHTML = '<i class="fas fa-plus"></i> Add';
                btn.disabled  = false;
            }
        });
    }

    function escHtml(str) {
        var d = document.createElement('div');
        d.appendChild(document.createTextNode(str));
        return d.innerHTML;
    }

    document.getElementById('productList').addEventListener('click', function (e) {
        var btn = e.target.closest('.btn-attach');
        if (!btn || btn.disabled) return;
        selected[btn.getAttribute('data-id')] = btn.getAttribute('data-name');
        updateUI();
    });

    document.getElementById('selectedTags').addEventListener('click', function (e) {
        var btn = e.target.closest('[data-remove]');
        if (!btn) return;
        delete selected[btn.getAttribute('data-remove')];
        updateUI();
    });

    document.getElementById('productSearch').addEventListener('input', function () {
        var q = this.value.toLowerCase().trim();
        document.querySelectorAll('.product-item').forEach(function (item) {
            var match = !q || item.getAttribute('data-name').includes(q) || item.getAttribute('data-brand').includes(q);
            item.style.display = match ? '' : 'none';
        });
    });

    updateUI();
})();

document.getElementById('bannerImageInput').addEventListener('change', function () {
    if (this.files && this.files[0]) {
        var file   = this.files[0];
        var reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('previewImg').src                   = e.target.result;
            document.getElementById('bannerPreviewName').textContent    = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
            document.getElementById('bannerPreviewWrap').classList.add('show');
            document.getElementById('bannerFileWrap').style.borderColor = 'var(--red)';
        };
        reader.readAsDataURL(file);
    }
});

function clearBanner() {
    document.getElementById('bannerImageInput').value               = '';
    document.getElementById('previewImg').src                       = '';
    document.getElementById('bannerPreviewName').textContent        = '';
    document.getElementById('bannerPreviewWrap').classList.remove('show');
    document.getElementById('bannerFileWrap').style.borderColor     = 'var(--gray-200)';
}
</script>
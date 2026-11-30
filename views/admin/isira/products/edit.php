<?php
ob_start();
$pageTitle = 'Edit Isira Product';
$breadcrumbs = [
    ['title' => 'Isira Products', 'url' => '/admin/isira/products'],
    ['title' => 'Edit Product', 'url' => '']
];
$linkedIds = $linkedIds ?? [];
$images    = $images ?? [];
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@600;700&display=swap');
:root {
    --red:#eb2627; --red-dark:#c41f20; --black:#000; --white:#fff;
    --gray-50:#fafafa; --gray-100:#f3f3f3; --gray-200:#e8e8e8;
    --gray-400:#a0a0a0; --gray-600:#555; --radius:4px;
}
body,.card,.form-control,.form-select{font-family:'Barlow',sans-serif}
.card{border:1.5px solid var(--gray-200);border-radius:var(--radius);background:var(--white);overflow:hidden}
.card-header{background:var(--black);padding:16px 24px;border-bottom:none}
.card-header h5{color:var(--white);font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:1.25rem;letter-spacing:.04em;text-transform:uppercase;margin:0;display:flex;align-items:center;gap:10px}
.card-header h5::before{content:'';display:inline-block;width:4px;height:22px;background:var(--red);border-radius:2px}
.card-body{padding:24px}
.card-footer{background:var(--gray-50);border-top:1.5px solid var(--gray-200);padding:16px 24px}
.section-header{background:var(--black);padding:9px 16px;margin:28px -24px 20px -24px;display:flex;align-items:center}
.section-header h6{color:var(--white);font-family:'Barlow Condensed',sans-serif;font-weight:600;font-size:.85rem;letter-spacing:.08em;text-transform:uppercase;margin:0;display:flex;align-items:center;gap:8px}
.section-header h6 i{color:var(--red)}
.form-label{font-weight:600;font-size:.8rem;letter-spacing:.05em;text-transform:uppercase;color:var(--black);margin-bottom:6px}
.form-label .text-danger{color:var(--red)!important}
.form-control,.form-select{border:1.5px solid var(--gray-200);border-radius:var(--radius);font-size:.9rem;color:var(--black);background:var(--white);padding:9px 13px;transition:border-color .15s}
.form-control:focus,.form-select:focus{border-color:var(--red);outline:none;box-shadow:none}
.form-check-input{border:1.5px solid var(--gray-400);cursor:pointer}
.form-check-input:checked{background-color:var(--red);border-color:var(--red)}
.form-check-input:focus{box-shadow:none;border-color:var(--red)}
.form-switch .form-check-input:checked{background-color:var(--red);border-color:var(--red)}
small.text-muted{font-size:.76rem;color:var(--gray-600)!important;margin-top:4px;display:block}
.btn-primary{background:var(--red);border:1.5px solid var(--red);border-radius:var(--radius);font-family:'Barlow Condensed',sans-serif;font-weight:700;letter-spacing:.08em;text-transform:uppercase;font-size:.9rem;padding:10px 24px;color:var(--white)}
.btn-primary:hover{background:var(--red-dark);border-color:var(--red-dark);color:#fff}
.btn-secondary{background:transparent;border:1.5px solid var(--black);border-radius:var(--radius);font-family:'Barlow Condensed',sans-serif;font-weight:700;letter-spacing:.08em;text-transform:uppercase;font-size:.9rem;padding:10px 24px;color:var(--black)}
.btn-secondary:hover{background:var(--black);color:#fff}
.btn-sm.btn-secondary{padding:6px 12px;font-size:.78rem}
.drop-zone{border:2px dashed var(--gray-200);border-radius:var(--radius);padding:32px 20px;text-align:center;cursor:pointer;transition:border-color .15s,background .15s;position:relative}
.drop-zone:hover,.drop-zone.dragover{border-color:var(--red);background:#fff5f5}
.drop-zone input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%}
.drop-zone i{font-size:2rem;color:var(--gray-400);margin-bottom:10px;display:block}
.image-preview-container{display:flex;flex-wrap:wrap;gap:10px;margin-top:14px}
.image-preview{position:relative;width:100px;height:100px;border:2px solid var(--gray-200);border-radius:var(--radius);overflow:hidden;cursor:pointer}
.image-preview img{width:100%;height:100%;object-fit:cover}
.image-preview.is-primary{border-color:var(--red)}
.existing-img-card{position:relative;width:110px;border:1.5px solid var(--gray-200);border-radius:var(--radius);overflow:hidden;background:var(--white)}
.existing-img-card.is-primary{border-color:var(--red)}
.existing-img-card img{width:100%;height:100px;object-fit:cover;display:block}
.existing-img-actions{padding:6px;text-align:center;background:var(--gray-50);font-size:.72rem}
.altmod-wrap{border:1.5px solid var(--gray-200);border-radius:var(--radius);overflow:hidden}
.altmod-toolbar{display:flex;flex-wrap:wrap;gap:10px;align-items:center;padding:12px;background:var(--gray-50);border-bottom:1.5px solid var(--gray-200)}
.altmod-search{flex:1;min-width:200px;position:relative}
.altmod-search i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--gray-400);font-size:.85rem}
.altmod-search input{width:100%;padding:9px 12px 9px 36px;border:1.5px solid var(--gray-200);border-radius:var(--radius);font-size:.9rem}
.altmod-search input:focus{border-color:var(--red);outline:none}
.altmod-meta{font-size:.78rem;color:var(--gray-600);white-space:nowrap}
.altmod-box{max-height:360px;overflow-y:auto;padding:12px}
.altmod-item{display:flex;align-items:center;gap:8px;padding:8px;margin:0;border:1.5px solid var(--gray-200);border-radius:var(--radius);cursor:pointer;transition:border-color .15s,background .15s;height:100%}
.altmod-item:hover{border-color:var(--red)}
.altmod-item.linked,.altmod-item:has(input:checked){border-color:var(--red);background:#fff5f5}
.altmod-item img,.altmod-item .altmod-ph{width:36px;height:36px;object-fit:cover;border-radius:3px;border:1px solid var(--gray-200);flex-shrink:0}
.altmod-item .altmod-ph{background:var(--gray-100);display:flex;align-items:center;justify-content:center}
.altmod-empty{text-align:center;padding:24px;color:var(--gray-400);font-size:.88rem}
.alert-info{background:#fff5f5;border:1.5px solid var(--red);border-radius:var(--radius);color:var(--black);font-size:.88rem;padding:12px 16px}
</style>

<?php if (!empty($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible fade show mb-3">
    <?= htmlspecialchars($_SESSION['success']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['success']); endif; ?>

<?php if (!empty($_SESSION['error'])): ?>
<div class="alert alert-danger alert-dismissible fade show mb-3">
    <?= htmlspecialchars($_SESSION['error']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['error']); endif; ?>

<div class="row">
    <div class="col-lg-12">
        <form action="<?= BASE_URL ?>/admin/isira/products/update/<?= (int)$product['id'] ?>"
              method="POST" enctype="multipart/form-data" id="isiraProductForm">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
            <input type="hidden" name="primary_image_index" id="primaryImageIndex" value="0">

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Edit Isira Accessory</h5>
                </div>
                <div class="card-body">

                    <!-- BASIC -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-info-circle"></i> Basic Information</h6>
                    </div>
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                   value="<?= htmlspecialchars($product['name']) ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">SKU / Product Code <span class="text-danger">*</span></label>
                            <input type="text" name="sku" class="form-control"
                                   value="<?= htmlspecialchars($product['sku']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select category</option>
                                <?php foreach ($categories as $c): ?>
                                <option value="<?= (int)$c['id'] ?>"
                                    <?= (int)$product['category_id'] === (int)$c['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Material</label>
                            <input type="text" name="material" class="form-control"
                                   value="<?= htmlspecialchars($product['material'] ?? '') ?>"
                                   placeholder="e.g. Sterling Silver, Gold Plated">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Short Description</label>
                            <input type="text" name="short_description" class="form-control" maxlength="500"
                                   value="<?= htmlspecialchars($product['short_description'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- PRICING & STOCK -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-rupee-sign"></i> Pricing &amp; Stock</h6>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Selling Price (₹) <span class="text-danger">*</span></label>
                            <input type="number" name="selling_price" class="form-control" step="0.01" min="0"
                                   value="<?= htmlspecialchars($product['selling_price']) ?>" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">MRP / Strikethrough (₹)</label>
                            <input type="number" name="mrp" class="form-control" step="0.01" min="0"
                                   value="<?= htmlspecialchars($product['mrp'] ?? '') ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Stock Qty</label>
                            <input type="number" name="stock" class="form-control" min="0"
                                   value="<?= (int)$product['stock'] ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Stock Alert Threshold</label>
                            <input type="number" name="stock_alert" class="form-control" min="0"
                                   value="<?= (int)($product['stock_alert'] ?? 5) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="manage_stock" value="1" id="manage_stock"
                                       <?= !empty($product['manage_stock']) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="manage_stock">
                                    <strong>Manage stock automatically</strong>
                                    <br><small class="text-muted">Track stock and show low-stock alerts</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- IMAGES -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-images"></i> Product Images</h6>
                    </div>

                    <?php if (!empty($images)): ?>
                    <div class="mb-3">
                        <label class="form-label">Current Images</label>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($images as $img): ?>
                            <div class="existing-img-card <?= !empty($img['is_primary']) ? 'is-primary' : '' ?>">
                                <img src="<?= BASE_URL ?>/public/images/isira/products/<?= htmlspecialchars($img['image_path']) ?>" alt="">
                                <div class="existing-img-actions">
                                    <?php if (!empty($img['is_primary'])): ?>
                                        <span class="badge bg-primary">Primary</span>
                                    <?php else: ?>
                                        <form action="<?= BASE_URL ?>/admin/isira/products/set-primary-image/<?= (int)$img['id'] ?>"
                                              method="POST" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                            <button type="submit" class="btn btn-sm btn-link p-0"
                                                    style="font-size:.72rem;color:var(--red);">Set primary</button>
                                        </form>
                                    <?php endif; ?>
                                    <br>
                                    <a href="<?= BASE_URL ?>/admin/isira/products/delete-image/<?= (int)$img['id'] ?>"
                                       class="text-danger" style="font-size:.72rem;"
                                       onclick="return confirm('Delete this image?')">Delete</a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Add more images</label>
                        <div class="drop-zone" id="imageDropZone">
                            <input type="file" name="images[]" id="productImages" accept="image/*" multiple>
                            <i class="fas fa-cloud-upload-alt"></i>
                            <div style="font-weight:600;">Drag &amp; drop or click to add images</div>
                            <small class="text-muted">New images are appended in selection order. Max 3MB each.</small>
                        </div>
                        <div id="imagePreviewContainer" class="image-preview-container"></div>
                    </div>

                    <!-- DESCRIPTIONS -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-align-left"></i> Descriptions</h6>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="5"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Care Instructions</label>
                        <textarea name="care_instructions" class="form-control" rows="3"><?= htmlspecialchars($product['care_instructions'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Specification</label>
                        <textarea name="specification" class="form-control" rows="3"><?= htmlspecialchars($product['specification'] ?? '') ?></textarea>
                    </div>

                    <!-- ALTMOD LINKS -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-link"></i> Altmod Product Recommendations</h6>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Attach Altmod products</label>
                        <small class="text-muted mb-2" style="display:block;">
                            Search by name, product code or ID, then tick products.
                        </small>

                        <?php if (empty($altmodProducts)): ?>
                            <div class="alert alert-info mb-0">No active Altmod products found.</div>
                        <?php else: ?>
                        <div class="altmod-wrap">
                            <div class="altmod-toolbar">
                                <div class="altmod-search">
                                    <i class="fas fa-search"></i>
                                    <input type="search" id="altmodSearch"
                                           placeholder="Search products by name, code or #ID…"
                                           autocomplete="off">
                                </div>
                                <span class="altmod-meta">
                                    <span id="altmodVisibleCount"><?= count($altmodProducts) ?></span> shown
                                    · <strong id="altmodSelectedCount"><?= count($linkedIds) ?></strong> selected
                                </span>
                                <button type="button" class="btn btn-sm btn-secondary" onclick="toggleVisibleAltmod(true)">Select visible</button>
                                <button type="button" class="btn btn-sm btn-secondary" onclick="toggleVisibleAltmod(false)">Clear visible</button>
                                <button type="button" class="btn btn-sm btn-secondary" onclick="clearAllAltmod()">Clear all</button>
                            </div>
                            <div class="altmod-box" id="altmodBox">
                                <div class="row g-2" id="altmodGrid">
                                    <?php foreach ($altmodProducts as $ap):
                                        $isLinked = in_array((int)$ap['id'], $linkedIds, true);
                                        $searchText = strtolower(
                                            ($ap['product_name'] ?? '') . ' ' .
                                            ($ap['product_code'] ?? '') . ' ' .
                                            ($ap['id'] ?? '')
                                        );
                                    ?>
                                    <div class="col-md-6 col-lg-4 altmod-col"
                                         data-search="<?= htmlspecialchars($searchText, ENT_QUOTES) ?>">
                                        <label class="altmod-item <?= $isLinked ? 'linked' : '' ?>">
                                            <input type="checkbox"
                                                   name="altmod_product_ids[]"
                                                   value="<?= (int)$ap['id'] ?>"
                                                   class="form-check-input m-0 flex-shrink-0 altmod-cb"
                                                   <?= $isLinked ? 'checked' : '' ?>
                                                   onchange="updateAltmodCounts()">
                                            <?php if (!empty($ap['primary_image'])): ?>
                                                <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($ap['primary_image']) ?>" alt="">
                                            <?php else: ?>
                                                <div class="altmod-ph">
                                                    <i class="fas fa-tshirt" style="font-size:.7rem;color:var(--gray-400);"></i>
                                                </div>
                                            <?php endif; ?>
                                            <span style="font-size:.82rem;line-height:1.3;min-width:0;">
                                                <strong style="display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                                    <?= htmlspecialchars($ap['product_name']) ?>
                                                </strong>
                                                <span class="text-muted" style="font-size:.72rem;">
                                                    #<?= (int)$ap['id'] ?>
                                                    <?php if (!empty($ap['product_code'])): ?>
                                                        · <?= htmlspecialchars($ap['product_code']) ?>
                                                    <?php endif; ?>
                                                    · ₹<?= number_format((float)($ap['product_price'] ?? 0), 0) ?>
                                                </span>
                                            </span>
                                        </label>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="altmod-empty" id="altmodNoResults" style="display:none;">
                                    No products match your search.
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- STATUS -->
                    <div class="section-header">
                        <h6 class="mb-0"><i class="fas fa-toggle-on"></i> Status</h6>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                               <?= !empty($product['is_active']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is_active">
                            <strong>Active</strong>
                            <br><small class="text-muted">Product visible when frontend is enabled</small>
                        </label>
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-between">
                    <a href="<?= BASE_URL ?>/admin/isira/products" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Product
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script>
/* ── Altmod searchable checkboxes ── */
function updateAltmodCounts() {
    const visible = document.querySelectorAll('.altmod-col:not([style*="display: none"])');
    const selected = document.querySelectorAll('.altmod-cb:checked');
    const visEl = document.getElementById('altmodVisibleCount');
    const selEl = document.getElementById('altmodSelectedCount');
    if (visEl) visEl.textContent = visible.length;
    if (selEl) selEl.textContent = selected.length;
}

function filterAltmod() {
    const q = (document.getElementById('altmodSearch')?.value || '').trim().toLowerCase();
    let shown = 0;
    document.querySelectorAll('.altmod-col').forEach(function (col) {
        const hay = col.getAttribute('data-search') || '';
        const match = !q || hay.indexOf(q) !== -1;
        const checked = col.querySelector('.altmod-cb')?.checked;
        const show = match || checked;
        col.style.display = show ? '' : 'none';
        if (show) shown++;
    });
    const empty = document.getElementById('altmodNoResults');
    if (empty) empty.style.display = shown === 0 ? 'block' : 'none';
    updateAltmodCounts();
}

function toggleVisibleAltmod(checked) {
    document.querySelectorAll('.altmod-col').forEach(function (col) {
        if (col.style.display === 'none') return;
        const cb = col.querySelector('.altmod-cb');
        if (cb) cb.checked = checked;
    });
    updateAltmodCounts();
}

function clearAllAltmod() {
    document.querySelectorAll('.altmod-cb').forEach(function (cb) { cb.checked = false; });
    updateAltmodCounts();
}

document.getElementById('altmodSearch')?.addEventListener('input', filterAltmod);
updateAltmodCounts();

/* ── Image drag & drop (new uploads only) ── */
let accumulatedFiles = new DataTransfer();
let primaryIndex = 0;

function rebuildPreviews() {
    const container = document.getElementById('imagePreviewContainer');
    if (!container) return;
    container.innerHTML = '';
    const slots = [];

    Array.from(accumulatedFiles.files).forEach(function (file, i) {
        const div = document.createElement('div');
        div.className = 'image-preview' + (i === primaryIndex ? ' is-primary' : '');
        div.dataset.index = i;
        container.appendChild(div);
        slots.push(div);
    });

    Array.from(accumulatedFiles.files).forEach(function (file, i) {
        const div = slots[i];
        const reader = new FileReader();
        reader.onload = function (e) {
            div.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';

            const badge = document.createElement('span');
            badge.className = 'badge bg-primary';
            badge.style.cssText = 'position:absolute;top:5px;left:5px;font-size:10px;';
            badge.textContent = 'Primary';
            badge.style.display = i === primaryIndex ? 'block' : 'none';
            div.appendChild(badge);

            const setBtn = document.createElement('button');
            setBtn.type = 'button';
            setBtn.textContent = 'Set Primary';
            setBtn.style.cssText = 'position:absolute;bottom:0;left:0;right:0;background:rgba(235,38,39,.88);color:#fff;border:none;font-size:10px;padding:3px 0;display:none;width:100%;cursor:pointer';

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.textContent = '×';
            removeBtn.style.cssText = 'position:absolute;top:3px;right:3px;background:rgba(0,0,0,.75);color:#fff;border:none;border-radius:50%;width:18px;height:18px;font-size:12px;line-height:1;cursor:pointer;display:none;padding:0';

            div.addEventListener('mouseenter', function () {
                if (parseInt(div.dataset.index, 10) !== primaryIndex) setBtn.style.display = 'block';
                removeBtn.style.display = 'block';
            });
            div.addEventListener('mouseleave', function () {
                setBtn.style.display = 'none';
                removeBtn.style.display = 'none';
            });

            setBtn.addEventListener('click', function (ev) {
                ev.stopPropagation();
                primaryIndex = parseInt(div.dataset.index, 10);
                document.getElementById('primaryImageIndex').value = primaryIndex;
                rebuildPreviews();
            });

            removeBtn.addEventListener('click', function (ev) {
                ev.stopPropagation();
                const idx = parseInt(div.dataset.index, 10);
                const newDT = new DataTransfer();
                Array.from(accumulatedFiles.files).forEach(function (f, fi) {
                    if (fi !== idx) newDT.items.add(f);
                });
                accumulatedFiles = newDT;
                if (primaryIndex >= idx && primaryIndex > 0) primaryIndex--;
                if (accumulatedFiles.files.length === 0) primaryIndex = 0;
                document.getElementById('primaryImageIndex').value = primaryIndex;
                document.getElementById('productImages').files = accumulatedFiles.files;
                rebuildPreviews();
            });

            div.appendChild(setBtn);
            div.appendChild(removeBtn);
        };
        reader.readAsDataURL(file);
    });
}

function addFiles(fileList) {
    Array.from(fileList).forEach(function (newFile) {
        if (!newFile.type.startsWith('image/')) return;
        let isDuplicate = false;
        Array.from(accumulatedFiles.files).forEach(function (existing) {
            if (existing.name === newFile.name && existing.size === newFile.size) isDuplicate = true;
        });
        if (!isDuplicate) accumulatedFiles.items.add(newFile);
    });
    document.getElementById('productImages').files = accumulatedFiles.files;
    rebuildPreviews();
}

document.getElementById('productImages')?.addEventListener('change', function (e) {
    addFiles(e.target.files);
});

(function () {
    const zone = document.getElementById('imageDropZone');
    if (!zone) return;
    zone.addEventListener('dragover', function (e) {
        e.preventDefault();
        zone.classList.add('dragover');
    });
    zone.addEventListener('dragleave', function () {
        zone.classList.remove('dragover');
    });
    zone.addEventListener('drop', function (e) {
        e.preventDefault();
        zone.classList.remove('dragover');
        if (e.dataTransfer.files.length) addFiles(e.dataTransfer.files);
    });
})();
</script>
<?php 
$pageCss = ['designer', 'style'];
ob_start(); 
?>

<button class="sidebar-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>

<div class="dash-wrap d-flex">
    <?php require BASE_PATH . '/views/layouts/designer-sidebar.php'; ?>

    <div class="dash-main">
        <div class="dash-topbar">
            <div class="d-flex align-items-center gap-3">
                <a href="<?= BASE_URL ?>/designer/products" class="btn btn-outline-secondary btn-sm">← Back</a>
                <div>
                    <h1 class="page-title">Edit Product</h1>
                    <small class="product-page-subtitle"><?= htmlspecialchars($product['product_name']) ?></small>
                </div>
            </div>
        </div>

        <div class="dash-body">
            <div id="alertBox" class="mb-3"></div>

            <?php if (($product['review_status'] ?? '') === 'under_review'): ?>
            <div class="review-banner">
                <i class="bi bi-clock-history me-2 text-warning"></i>
                <strong>This product is currently under review.</strong>
                You cannot edit it until the review is complete.
            </div>
            <?php endif; ?>

            <?php if (($product['review_status'] ?? '') === 'rejected' && !empty($product['rejection_reason'])): ?>
            <div class="alert alert-danger mb-3">
                <i class="bi bi-x-circle me-2"></i>
                <strong>Rejected:</strong> <?= htmlspecialchars($product['rejection_reason']) ?>
            </div>
            <?php endif; ?>

            <form id="productForm" enctype="multipart/form-data">
                <?php $isLocked = ($product['review_status'] ?? '') === 'under_review'; ?>

                <div class="row g-4">

                    <!-- ═══ LEFT COLUMN ═══════════════════════════════════════ -->
                    <div class="col-lg-8">

                        <!-- Basic Info -->
                        <div class="form-card card p-4 mb-4">
                            <div class="section-title"><i class="bi bi-tag me-1"></i>Basic Information</div>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Product Name <span class="text-danger">*</span></label>
                                    <input type="text" name="product_name" class="form-control"
                                           value="<?= htmlspecialchars($product['product_name']) ?>"
                                           <?= $isLocked ? 'disabled' : '' ?> required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Category <span class="text-danger">*</span></label>
                                    <select name="category_id" id="categorySelect" class="form-select"
                                            <?= $isLocked ? 'disabled' : '' ?> required
                                            onchange="loadSubcategories(this.value)">
                                        <option value="">— Select Category —</option>
                                        <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>"
                                            <?= $product['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cat['category_name']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Sub-Category</label>
                                    <select name="subcategory_id" id="subcategorySelect" class="form-select"
                                            <?= $isLocked ? 'disabled' : '' ?>>
                                        <option value="">— None —</option>
                                        <?php foreach ($subCategories as $sc): ?>
                                        <option value="<?= $sc['id'] ?>"
                                            <?= $product['subcategory_id'] == $sc['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($sc['sub_category_name']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Brand</label>
                                    <select name="brand_id" class="form-select"
                                            <?= $isLocked ? 'disabled' : '' ?>>
                                        <option value="">— No Brand —</option>
                                        <?php foreach ($brands as $brand): ?>
                                        <option value="<?= $brand['id'] ?>"
                                            <?= $product['brand_id'] == $brand['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($brand['name']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php if (empty($brands)): ?>
                                    <div class="form-text text-warning">
                                        <i class="bi bi-info-circle me-1"></i>
                                        No approved brands.
                                        <a href="<?= BASE_URL ?>/designer/onboarding/business">Add a brand →</a>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Product Description <span class="text-danger">*</span></label>
                                    <textarea name="product_description" class="form-control" rows="4"
                                              <?= $isLocked ? 'disabled' : '' ?> required><?= htmlspecialchars($product['product_description'] ?? '') ?></textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">
                                        Meta Description
                                        <small class="text-muted fw-normal">(SEO · max 500 chars)</small>
                                    </label>
                                    <textarea name="meta_description" class="form-control" rows="2"
                                              maxlength="500"
                                              <?= $isLocked ? 'disabled' : '' ?>><?= htmlspecialchars($product['meta_description'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Images -->
                        <div class="form-card card p-4 mb-4">
                            <div class="section-title">
                                <i class="bi bi-images me-1"></i>Product Images
                                <span class="text-muted fw-normal">(max 8 total)</span>
                            </div>

                            <!-- Existing images -->
                            <?php if (!empty($images)): ?>
                            <div class="size-grid-header" style="grid-template-columns: 1fr;">
                                Current Images — click ★ to set primary, 🗑 to remove
                            </div>
                            <div id="existingGrid">
                                <?php foreach ($images as $img): ?>
                                <div class="img-thumb-wrap <?= $img['is_primary'] ? 'primary' : '' ?>"
                                     id="existImg_<?= $img['id'] ?>">
                                    <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($img['image_path']) ?>" alt="">
                                    <?php if ($img['is_primary']): ?>
                                    <span class="primary-badge">★ Primary</span>
                                    <?php endif; ?>
                                    <?php if (!$isLocked): ?>
                                    <div class="img-thumb-actions">
                                        <?php if (!$img['is_primary']): ?>
                                        <button type="button"
                                                onclick="setExistingPrimary(<?= $img['id'] ?>, <?= $product['id'] ?>)"
                                                title="Set as primary">★</button>
                                        <?php endif; ?>
                                        <button type="button"
                                                onclick="deleteExistingImage(<?= $img['id'] ?>, <?= $product['id'] ?>)"
                                                title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>

                            <!-- Add more images -->
                            <?php if (!$isLocked): ?>
                            <?php $remaining = 8 - count($images); ?>
                            <?php if ($remaining > 0): ?>
                            <div class="img-drop-zone" id="dropZone"
                                 onclick="document.getElementById('imageInput').click()"
                                 ondragover="event.preventDefault();this.classList.add('drag-active')"
                                 ondragleave="this.classList.remove('drag-active')"
                                 ondrop="handleDrop(event)">
                                <i class="bi bi-cloud-upload drop-icon" style="font-size:1.7rem;"></i>
                                <p class="mb-0 mt-1 fw-semibold small drop-text">
                                    Add more images (<?= $remaining ?> remaining)
                                </p>
                                <p class="drop-sub-text" style="font-size:.8rem;">
                                    JPG, PNG, WEBP — Max 2 MB each
                                </p>
                            </div>
                            <input type="file" id="imageInput" name="product_images[]"
                                   multiple accept="image/jpeg,image/png,image/webp"
                                   style="display:none;"
                                   onchange="addNewImages(this.files)">
                            <div id="newImgGrid"></div>
                            <?php else: ?>
                            <div class="text-muted small text-center py-2">
                                <i class="bi bi-info-circle me-1"></i>Maximum 8 images reached.
                            </div>
                            <?php endif; ?>
                            <?php endif; ?>

                            <div id="imgError" class="text-danger small mt-2" style="display:none;">
                                <i class="bi bi-exclamation-circle me-1"></i><span></span>
                            </div>
                        </div>

                        <!-- Sizes -->
                        <?php if (!empty($sizes)): ?>
                        <div class="form-card card p-4 mb-4">
                            <div class="section-title"><i class="bi bi-rulers me-1"></i>Available Sizes</div>
                            <?php
                            // Build map of saved sizes
                            $savedSizes = [];
                            foreach ($productSizes as $ps) {
                                $savedSizes[$ps['size_id']] = $ps;
                            }
                            ?>
                            <div class="size-grid-header">
                                <span>Size</span><span>Use</span><span>Stock</span><span>Price Adj (₹)</span>
                            </div>
                            <?php foreach ($sizes as $size):
                                $saved   = $savedSizes[$size['id']] ?? null;
                                $checked = $saved !== null;
                            ?>
                            <div class="size-row <?= $checked ? 'active' : '' ?>"
                                 id="sizeRow_<?= $size['id'] ?>">
                                <span class="size-row-label">
                                    <?= htmlspecialchars($size['size_name'] ?? $size['size_label'] ?? '') ?>
                                </span>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                           name="size_ids[]" value="<?= $size['id'] ?>"
                                           id="sz_<?= $size['id'] ?>"
                                           <?= $checked ? 'checked' : '' ?>
                                           <?= $isLocked ? 'disabled' : '' ?>
                                           onchange="toggleSize(this,'<?= $size['id'] ?>')">
                                </div>
                                <input type="number" name="size_stocks[]"
                                       class="form-control form-control-sm"
                                       placeholder="0" min="0"
                                       value="<?= $saved ? (int)$saved['stock_quantity'] : 0 ?>"
                                       <?= (!$checked || $isLocked) ? 'disabled' : '' ?>
                                       id="szStock_<?= $size['id'] ?>">
                                <input type="number" name="size_price_adj[]"
                                       class="form-control form-control-sm"
                                       placeholder="0" step="0.01"
                                       value="<?= $saved ? (float)$saved['price_adjustment'] : 0 ?>"
                                       <?= (!$checked || $isLocked) ? 'disabled' : '' ?>
                                       id="szAdj_<?= $size['id'] ?>">
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>

                        <!-- Policy & Links -->
                        <div class="form-card card p-4 mb-4">
                            <div class="section-title"><i class="bi bi-info-circle me-1"></i>Policy & Media</div>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Buy & Return Policy</label>
                                    <textarea name="buy_return_policy" class="form-control" rows="3"
                                              <?= $isLocked ? 'disabled' : '' ?>><?= htmlspecialchars($product['buy_return_policy'] ?? '') ?></textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">YouTube Video URL</label>
                                    <input type="url" name="youtube_url" class="form-control"
                                           value="<?= htmlspecialchars($product['youtube_url'] ?? '') ?>"
                                           <?= $isLocked ? 'disabled' : '' ?>
                                           placeholder="https://youtube.com/watch?v=...">
                                </div>
                            </div>
                        </div>

                    </div><!-- /col-lg-8 -->

                    <!-- ═══ RIGHT COLUMN ══════════════════════════════════════ -->
                    <div class="col-lg-4">

                        <!-- Status card -->
                        <div class="form-card card p-4 mb-4">
                            <div class="section-title"><i class="bi bi-activity me-1"></i>Status</div>
                            <?php
                            $rs = $product['review_status'] ?? 'pending';
                            $statusMap = [
                                'pending'      => ['status-pill-pending', 'Draft'],
                                'under_review' => ['status-pill-review', 'Under Review'],
                                'approved'     => ['status-pill-live', 'Live'],
                                'rejected'     => ['status-pill-rejected', 'Rejected'],
                            ];
                            [$sCls, $sLabel] = $statusMap[$rs] ?? ['status-pill-pending', 'Draft'];
                            ?>
                            <span class="status-pill-lg <?= $sCls ?>"><?= $sLabel ?></span>
                            <?php if ($product['is_active']): ?>
                            <div class="mt-2">
                                <a href="<?= BASE_URL ?>/product/<?= $product['product_slug'] ?>"
                                   target="_blank" class="btn btn-outline-success btn-sm w-100 view-live-btn">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>View Live
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>

                        <!-- Pricing -->
                        <div class="form-card card p-4 mb-4">
                            <div class="section-title"><i class="bi bi-currency-rupee me-1"></i>Pricing</div>
                            <div class="mb-3">
                                <label class="form-label">
                                    Selling Price (₹) <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="product_price" class="form-control"
                                       value="<?= htmlspecialchars($product['product_price']) ?>"
                                       min="1" step="1" required
                                       <?= $isLocked ? 'disabled' : '' ?>
                                       oninput="calcPayout(this.value)">
                            </div>
                            <div id="payoutCalc" class="payout-calc-box">
                                <div class="payout-row">
                                    <span>ALTmod commission (25%)</span>
                                    <span id="commissionAmt">₹0</span>
                                </div>
                                <div class="payout-row payout-you-receive">
                                    <span>You receive</span>
                                    <span id="payoutAmt" class="payout-amount-value">₹0</span>
                                </div>
                            </div>
                            <div>
                                <label class="form-label">Total Stock</label>
                                <input type="number" name="stock" class="form-control"
                                       value="<?= (int)($product['stock'] ?? 0) ?>" min="0"
                                       <?= $isLocked ? 'disabled' : '' ?>>
                                <div class="form-text">0 = made-to-order</div>
                            </div>
                        </div>

                        <!-- Save -->
                        <?php if (!$isLocked): ?>
                        <div class="form-card card p-4">
                            <button type="submit" class="btn btn-save w-100 mb-2 py-2 fw-bold">
                                <i class="bi bi-floppy me-1"></i>Update Product
                            </button>
                            <div class="text-muted small text-center">
                                Changes reset status to draft.
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="form-card card p-4 lock-note-box">
                            <i class="bi bi-lock me-1"></i>
                            Editing locked while product is under review.
                        </div>
                        <?php endif; ?>

                    </div><!-- /col-lg-4 -->

                </div><!-- /row -->
            </form>
        </div><!-- /dash-body -->
    </div><!-- /dash-main -->
</div><!-- /dash-wrap -->

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<script>
const PRODUCT_ID = <?= (int)$product['id'] ?>;

// ── Init payout calc with current price ──────────────────────
calcPayout(<?= (float)$product['product_price'] ?>);

function calcPayout(price) {
    price = parseFloat(price) || 0;
    const commission = price * 0.25;
    document.getElementById('commissionAmt').textContent = '₹' + commission.toFixed(0);
    document.getElementById('payoutAmt').textContent     = '₹' + (price - commission).toFixed(0);
    document.getElementById('payoutCalc').style.display  = price > 0 ? 'block' : 'none';
}

// ── Size toggle ───────────────────────────────────────────────
function toggleSize(cb, id) {
    const row   = document.getElementById('sizeRow_'  + id);
    const stock = document.getElementById('szStock_'  + id);
    const adj   = document.getElementById('szAdj_'    + id);
    stock.disabled = !cb.checked;
    adj.disabled   = !cb.checked;
    row.classList.toggle('active', cb.checked);
    if (!cb.checked) { stock.value = 0; adj.value = 0; }
}

// ── Subcategory loader ────────────────────────────────────────
async function loadSubcategories(catId, selectedId) {
    const sel = document.getElementById('subcategorySelect');
    sel.innerHTML = '<option value="">Loading…</option>';
    sel.disabled  = true;
    if (!catId) {
        sel.innerHTML = '<option value="">— Select Category first —</option>';
        sel.disabled  = false;
        return;
    }
    try {
        const res  = await fetch('<?= BASE_URL ?>/designer/products/subcategories?category_id=' + catId);
        const data = await res.json();
        sel.innerHTML = '<option value="">— None —</option>';
        (data.data || []).forEach(sc => {
            const selected = selectedId && sc.id == selectedId ? 'selected' : '';
            sel.innerHTML += `<option value="${sc.id}" ${selected}>${sc.sub_category_name}</option>`;
        });
    } catch(e) {
        sel.innerHTML = '<option value="">Could not load</option>';
    }
    sel.disabled = false;
}

// ── Set existing image as primary ─────────────────────────────
async function setExistingPrimary(imageId, productId) {
    try {
        const fd = new FormData();
        fd.append('image_id',   imageId);
        fd.append('product_id', productId);
        const res  = await fetch('<?= BASE_URL ?>/designer/products/image/set-primary',
            { method:'POST', body:fd });
        const data = await res.json();
        if (data.success) {
            // Update UI — remove all primary badges, add to this one
            document.querySelectorAll('#existingGrid .img-thumb-wrap').forEach(w => {
                w.classList.remove('primary');
                w.querySelector('.primary-badge')?.remove();
                // Show the ★ button if hidden
                const actBtns = w.querySelector('.img-thumb-actions');
                if (actBtns && !actBtns.querySelector('[onclick*="setExistingPrimary"]')) {
                    const starBtn = document.createElement('button');
                    starBtn.type      = 'button';
                    starBtn.title     = 'Set as primary';
                    starBtn.textContent = '★';
                    const id = parseInt(w.id.replace('existImg_',''));
                    starBtn.setAttribute('onclick', `setExistingPrimary(${id}, ${productId})`);
                    actBtns.insertBefore(starBtn, actBtns.firstChild);
                }
            });
            const wrap  = document.getElementById('existImg_' + imageId);
            wrap.classList.add('primary');
            const badge = document.createElement('span');
            badge.className   = 'primary-badge';
            badge.textContent = '★ Primary';
            wrap.appendChild(badge);
            // Remove ★ button from this wrap's actions
            wrap.querySelector('[onclick*="setExistingPrimary"]')?.remove();
            showAlert('success', 'Primary image updated.');
        }
    } catch(e) { showAlert('danger', 'Network error.'); }
}

// ── Delete existing image ─────────────────────────────────────
async function deleteExistingImage(imageId, productId) {
    if (!confirm('Delete this image?')) return;
    try {
        const fd = new FormData();
        fd.append('image_id',   imageId);
        fd.append('product_id', productId);
        const res  = await fetch('<?= BASE_URL ?>/designer/products/image/delete',
            { method:'POST', body:fd });
        const data = await res.json();
        if (data.success) {
            document.getElementById('existImg_' + imageId)?.remove();
            showAlert('success', 'Image removed.');
        } else {
            showAlert('danger', data.message || 'Could not delete image.');
        }
    } catch(e) { showAlert('danger', 'Network error.'); }
}

// ── New images preview ────────────────────────────────────────
let newImageFiles = [];

function addNewImages(files) {
    const existingCount = document.querySelectorAll('#existingGrid .img-thumb-wrap').length;
    const MAX = 8 - existingCount;
    Array.from(files).forEach(f => {
        if (newImageFiles.length >= MAX) {
            showImgError('Maximum ' + MAX + ' more image(s) can be added.');
            return;
        }
        if (f.size > 2 * 1024 * 1024) {
            showImgError(f.name + ' exceeds 2 MB — skipped.');
            return;
        }
        newImageFiles.push(f);
    });
    renderNewGrid();
    syncNewFileInput();
}

function handleDrop(e) {
    e.preventDefault();
    document.getElementById('dropZone').classList.remove('drag-active');
    addNewImages(e.dataTransfer.files);
}

function renderNewGrid() {
    const grid = document.getElementById('newImgGrid');
    if (!grid) return;
    grid.innerHTML = '';
    newImageFiles.forEach((file, idx) => {
        const url  = URL.createObjectURL(file);
        const wrap = document.createElement('div');
        wrap.className = 'new-thumb-wrap';
        wrap.innerHTML = `<img src="${url}" alt="">
            <button type="button" class="new-thumb-remove"
                    onclick="removeNewImage(${idx})">×</button>`;
        grid.appendChild(wrap);
    });
}

function removeNewImage(idx) {
    newImageFiles.splice(idx, 1);
    renderNewGrid();
    syncNewFileInput();
}

function syncNewFileInput() {
    const input = document.getElementById('imageInput');
    if (!input) return;
    const dt = new DataTransfer();
    newImageFiles.forEach(f => dt.items.add(f));
    input.files = dt.files;
}

function showImgError(msg) {
    const el = document.getElementById('imgError');
    if (!el) return;
    el.querySelector('span').textContent = msg;
    el.style.display = 'block';
    setTimeout(() => el.style.display = 'none', 4000);
}

// ── Alert helper ──────────────────────────────────────────────
function showAlert(type, msg) {
    const box = document.getElementById('alertBox');
    box.innerHTML = `<div class="alert alert-${type} alert-dismissible fade show">
        <i class="bi bi-${type==='success'?'check':'exclamation'}-circle me-2"></i>${msg}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>`;
    box.scrollIntoView({ behavior:'smooth', block:'nearest' });
}

// ── Form submit ───────────────────────────────────────────────
document.getElementById('productForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    syncNewFileInput();

    const btn = this.querySelector('[type=submit]');
    btn.disabled  = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Updating…';

    try {
        const res  = await fetch('<?= BASE_URL ?>/designer/products/update/<?= $product['id'] ?>',
            { method:'POST', body: new FormData(this) });
        const data = await res.json();
        if (data.success) {
            showAlert('success', data.message);
            setTimeout(() => window.location.href = '<?= BASE_URL ?>/designer/products', 900);
        } else {
            showAlert('danger', data.message);
            btn.disabled  = false;
            btn.innerHTML = '<i class="bi bi-floppy me-1"></i>Update Product';
        }
    } catch(err) {
        showAlert('danger', 'Server error. Please try again.');
        btn.disabled  = false;
        btn.innerHTML = '<i class="bi bi-floppy me-1"></i>Update Product';
    }
});
</script>
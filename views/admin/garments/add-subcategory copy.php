<?php
ob_start();
$pageTitle   = 'Add Garment Subcategory';
$breadcrumbs = [
    ['title' => 'Garments',        'url' => '/admin/garments/categories'],
    ['title' => 'Subcategories',   'url' => '/admin/garments/subcategories'],
    ['title' => 'Add Subcategory', 'url' => '']
];
?>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Add Garment Subcategory</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                    <div class="mb-3">
                        <label class="form-label">Garment Category <span class="text-danger">*</span></label>
                        <select name="garment_category_id" class="form-select" required>
                            <option value="">— Select Category —</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>">
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Select the parent garment category</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Subcategory Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required
                               placeholder="e.g., T-Shirts, Jeans, Maxi Dress">
                        <small class="text-muted">This will be displayed to customers</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Banner Image <span class="text-danger">*</span></label>
                        <input type="file" name="banner_image" class="form-control" required
                               accept="image/jpeg,image/jpg,image/png,image/webp"
                               onchange="previewBanner(this)">
                        <small class="text-muted">JPG, PNG or WEBP — max 5MB. Recommended: 800×400px</small>
                        <div id="bannerPreview" class="mt-2" style="display:none;">
                            <img id="previewImg" src="" alt="Preview"
                                 class="rounded" style="max-width:100%;max-height:180px;object-fit:cover;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="display_order" class="form-control" value="0" min="0">
                        <small class="text-muted">Lower numbers appear first</small>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>

                    <!-- ══ PRODUCT SELECTOR ══ -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Attach Products</label>
                        <small class="text-muted d-block mb-2">Search and select products to attach to this subcategory</small>

                        <!-- Search box -->
                        <input type="text" id="productSearch" class="form-control mb-2"
                               placeholder="Search products by name or brand...">

                        <!-- Selected products tags -->
                        <div id="selectedTags" class="d-flex flex-wrap gap-2 mb-2"></div>

                        <!-- Product list -->
                        <div id="productList"
                             style="max-height:280px;overflow-y:auto;border:1px solid #dee2e6;border-radius:6px;">
                            <?php if (empty($allProducts)): ?>
                                <p class="text-muted p-3 mb-0">No active products found.</p>
                            <?php else: ?>
                                <?php foreach ($allProducts as $product): ?>
                                    <div class="product-item d-flex align-items-center gap-3 p-2 border-bottom"
                                         data-name="<?= strtolower(htmlspecialchars($product['product_name'])) ?>"
                                         data-brand="<?= strtolower(htmlspecialchars($product['brand_name'] ?? '')) ?>">

                                        <?php if (!empty($product['primary_image'])): ?>
                                            <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($product['primary_image']) ?>"
                                                 alt="" class="rounded"
                                                 style="width:40px;height:40px;object-fit:cover;flex-shrink:0;">
                                        <?php else: ?>
                                            <div class="rounded bg-light d-flex align-items-center justify-content-center"
                                                 style="width:40px;height:40px;flex-shrink:0;">
                                                <i class="fas fa-image text-muted" style="font-size:12px;"></i>
                                            </div>
                                        <?php endif; ?>

                                        <div class="flex-grow-1 min-w-0">
                                            <div class="fw-semibold" style="font-size:13px;">
                                                <?= htmlspecialchars($product['product_name']) ?>
                                            </div>
                                            <div class="text-muted" style="font-size:11px;">
                                                <?php if (!empty($product['brand_name'])): ?>
                                                    <?= htmlspecialchars($product['brand_name']) ?> &nbsp;·&nbsp;
                                                <?php endif; ?>
                                                Rs. <?= number_format($product['product_price'], 0) ?>
                                            </div>
                                        </div>

                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary flex-shrink-0 btn-attach"
                                                data-id="<?= $product['id'] ?>"
                                                data-name="<?= htmlspecialchars($product['product_name']) ?>">
                                            <i class="fas fa-plus"></i> Add
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <small class="text-muted">
                            <span id="selectedCount">0</span> product(s) selected
                        </small>

                        <!-- Hidden inputs injected by JS -->
                        <div id="hiddenInputs"></div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Save Subcategory
                        </button>
                        <a href="<?= BASE_URL ?>/admin/garments/subcategories" class="btn btn-secondary">
                            Cancel
                        </a>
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


<script>
(function () {
    var selected = {}; // id => name

    function updateUI() {
        var tags        = document.getElementById('selectedTags');
        var hiddenInputs = document.getElementById('hiddenInputs');
        var countEl     = document.getElementById('selectedCount');

        tags.innerHTML        = '';
        hiddenInputs.innerHTML = '';

        var keys = Object.keys(selected);
        countEl.textContent = keys.length;

        keys.forEach(function (id) {
            // Tag
            var tag = document.createElement('span');
            tag.className   = 'badge bg-primary d-flex align-items-center gap-1';
            tag.style.fontSize = '12px';
            tag.innerHTML   = htmlspecialchars(selected[id]) +
                '<button type="button" class="btn-close btn-close-white" style="font-size:9px;" data-remove="' + id + '"></button>';
            tags.appendChild(tag);

            // Hidden input
            var input = document.createElement('input');
            input.type  = 'hidden';
            input.name  = 'product_ids[]';
            input.value = id;
            hiddenInputs.appendChild(input);
        });

        // Update Add buttons
        document.querySelectorAll('.btn-attach').forEach(function (btn) {
            var pid = btn.getAttribute('data-id');
            if (selected[pid]) {
                btn.classList.replace('btn-outline-primary', 'btn-success');
                btn.innerHTML = '<i class="fas fa-check"></i> Added';
                btn.disabled  = true;
            } else {
                btn.classList.replace('btn-success', 'btn-outline-primary');
                btn.innerHTML = '<i class="fas fa-plus"></i> Add';
                btn.disabled  = false;
            }
        });
    }

    function htmlspecialchars(str) {
        var d = document.createElement('div');
        d.appendChild(document.createTextNode(str));
        return d.innerHTML;
    }

    // Add product
    document.getElementById('productList').addEventListener('click', function (e) {
        var btn = e.target.closest('.btn-attach');
        if (!btn || btn.disabled) return;
        var id   = btn.getAttribute('data-id');
        var name = btn.getAttribute('data-name');
        selected[id] = name;
        updateUI();
    });

    // Remove tag
    document.getElementById('selectedTags').addEventListener('click', function (e) {
        var btn = e.target.closest('[data-remove]');
        if (!btn) return;
        var id = btn.getAttribute('data-remove');
        delete selected[id];
        updateUI();
    });

    // Search
    document.getElementById('productSearch').addEventListener('input', function () {
        var q     = this.value.toLowerCase().trim();
        var items = document.querySelectorAll('.product-item');
        items.forEach(function (item) {
            var name  = item.getAttribute('data-name');
            var brand = item.getAttribute('data-brand');
            item.style.display = (!q || name.includes(q) || brand.includes(q)) ? '' : 'none';
        });
    });

    updateUI();
})();

function previewBanner(input) {
    var preview = document.getElementById('bannerPreview');
    var img     = document.getElementById('previewImg');
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) { img.src = e.target.result; preview.style.display = 'block'; };
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
    }
}
</script>
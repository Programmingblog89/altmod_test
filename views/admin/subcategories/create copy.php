<?php
ob_start();
$pageTitle   = 'Add New Sub-Category';
$breadcrumbs = [
    ['title' => 'Sub-Categories', 'url' => '/admin/subcategories'],
    ['title' => 'Add New Sub-Category', 'url' => ''],
];
?>

<div class="row">
    <div class="col-lg-11 m-auto">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex align-items-center gap-2">
                <i class="fas fa-folder-plus text-primary"></i>
                <h5 class="mb-0">Add New Sub-Category</h5>
            </div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/admin/subcategories/store"
                      method="POST"
                      enctype="multipart/form-data">

                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                    <!-- Parent Category -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Parent Category <span class="text-danger">*</span>
                        </label>
                        <select name="category_id" class="form-select" required>
                            <option value="">— Select Category —</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>">
                                    <?= htmlspecialchars($cat['category_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Sub-Category Name -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Sub-Category Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="sub_category_name" class="form-control"
                               placeholder="e.g. T-Shirts" required>
                    </div>

                    <!-- Image (optional) -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Image <span class="text-muted fw-normal">(optional)</span>
                        </label>
                        <input type="file" name="sub_category_image" id="subCatImageInput"
                               class="form-control" accept="image/*"
                               onchange="previewImage(this)">
                        <div class="form-text">JPG, PNG, GIF or WebP — max 2 MB</div>

                        <!-- Preview -->
                        <div id="imagePreviewWrap" class="mt-3 d-none">
                            <p class="small text-muted mb-1">Preview:</p>
                            <img id="imagePreview" src="#" alt="Preview"
                                 class="img-thumbnail"
                                 style="width:120px;height:120px;object-fit:cover;">
                            <button type="button" class="btn btn-sm btn-outline-danger ms-2 align-top"
                                    onclick="clearImage()">
                                <i class="fas fa-times"></i> Remove
                            </button>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex justify-content-between">
                        <a href="<?= BASE_URL ?>/admin/subcategories" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Sub-Category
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

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            $('#imagePreview').attr('src', e.target.result);
            $('#imagePreviewWrap').removeClass('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function clearImage() {
    $('#subCatImageInput').val('');
    $('#imagePreviewWrap').addClass('d-none');
    $('#imagePreview').attr('src', '#');
}
</script>
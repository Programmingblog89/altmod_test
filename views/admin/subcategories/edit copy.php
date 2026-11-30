<?php
ob_start();
$pageTitle   = 'Edit Sub-Category';
$breadcrumbs = [
    ['title' => 'Sub-Categories', 'url' => '/admin/subcategories'],
    ['title' => 'Edit Sub-Category', 'url' => ''],
];
$hasImage = !empty($subCategory['sub_category_image']);
?>

<div class="row">
    <div class="col-lg-11 m-auto">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex align-items-center gap-2">
                <i class="fas fa-folder-open text-warning"></i>
                <h5 class="mb-0">Edit Sub-Category</h5>
            </div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>/admin/subcategories/update/<?= $subCategory['id'] ?>"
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
                                <option value="<?= $cat['id'] ?>"
                                        <?= $cat['id'] == $subCategory['category_id'] ? 'selected' : '' ?>>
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
                               value="<?= htmlspecialchars($subCategory['sub_category_name']) ?>"
                               required>
                    </div>

                    <!-- Image -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Image <span class="text-muted fw-normal">(optional)</span>
                        </label>

                        <?php if ($hasImage): ?>
                        <!-- Existing image -->
                        <div class="mb-3 p-3 bg-light rounded border" id="existingImageWrap">
                            <p class="small text-muted mb-2">Current image:</p>
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?= BASE_URL ?>/public/images/subcategories/<?= htmlspecialchars($subCategory['sub_category_image']) ?>"
                                     alt="Current image"
                                     class="img-thumbnail"
                                     style="width:100px;height:100px;object-fit:cover;">
                                <div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox"
                                               name="remove_image" id="removeImage" value="1"
                                               onchange="toggleRemoveImage(this)">
                                        <label class="form-check-label text-danger small" for="removeImage">
                                            <i class="fas fa-trash me-1"></i> Remove current image
                                        </label>
                                    </div>
                                    <small class="text-muted d-block mt-1">
                                        Upload a new image below to replace it.
                                    </small>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <input type="file" name="sub_category_image" id="subCatImageInput"
                               class="form-control" accept="image/*"
                               <?= $hasImage ? '' : '' ?>
                               onchange="previewImage(this)">
                        <div class="form-text">JPG, PNG, GIF or WebP — max 2 MB. Leave blank to keep current image.</div>

                        <!-- New image preview -->
                        <div id="imagePreviewWrap" class="mt-3 d-none">
                            <p class="small text-muted mb-1">New image preview:</p>
                            <img id="imagePreview" src="#" alt="Preview"
                                 class="img-thumbnail"
                                 style="width:120px;height:120px;object-fit:cover;">
                            <button type="button" class="btn btn-sm btn-outline-danger ms-2 align-top"
                                    onclick="clearNewImage()">
                                <i class="fas fa-times"></i> Clear
                            </button>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex justify-content-between">
                        <a href="<?= BASE_URL ?>/admin/subcategories" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Sub-Category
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

function clearNewImage() {
    $('#subCatImageInput').val('');
    $('#imagePreviewWrap').addClass('d-none');
    $('#imagePreview').attr('src', '#');
}

function toggleRemoveImage(checkbox) {
    var $existing = $('#existingImageWrap img');
    if (checkbox.checked) {
        $existing.css({ opacity: 0.3, filter: 'grayscale(100%)' });
    } else {
        $existing.css({ opacity: 1, filter: 'none' });
    }
}
</script>
<?php
ob_start();
$pageTitle = 'Edit Banner';
$breadcrumbs = [
    ['title' => 'Altmod × Isira Banner', 'url' => '/admin/isira/banners'],
    ['title' => 'Edit Banner', 'url' => '']
];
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
.card-header h5{color:var(--white);font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:1.25rem;letter-spacing:.04em;text-transform:uppercase;margin:0}
.card-body{padding:24px}
.card-footer{background:var(--gray-50);border-top:1.5px solid var(--gray-200);padding:16px 24px}
.form-label{font-weight:600;font-size:.8rem;letter-spacing:.05em;text-transform:uppercase;color:var(--black);margin-bottom:6px}
.form-label .text-danger{color:var(--red)!important}
.form-control,.form-select{border:1.5px solid var(--gray-200);border-radius:var(--radius);font-size:.9rem;padding:9px 13px;width:100%}
.form-control:focus,.form-select:focus{border-color:var(--red);outline:none;box-shadow:none}
.form-check-input:checked{background-color:var(--red);border-color:var(--red)}
.btn-primary{background:var(--red);border:1.5px solid var(--red);border-radius:var(--radius);font-family:'Barlow Condensed',sans-serif;font-weight:700;letter-spacing:.08em;text-transform:uppercase;font-size:.9rem;padding:10px 24px;color:#fff}
.btn-primary:hover{background:var(--red-dark);border-color:var(--red-dark);color:#fff}
.btn-secondary{background:transparent;border:1.5px solid var(--black);border-radius:var(--radius);font-family:'Barlow Condensed',sans-serif;font-weight:700;letter-spacing:.08em;text-transform:uppercase;font-size:.9rem;padding:10px 24px;color:var(--black)}
.btn-secondary:hover{background:var(--black);color:#fff}
.file-wrap{border:2px dashed var(--gray-200);border-radius:var(--radius);padding:28px 16px;text-align:center;cursor:pointer;transition:border-color .15s}
.file-wrap:hover{border-color:var(--red)}
.file-wrap input{display:none}
.preview-wrap{display:none;margin-top:14px;text-align:center}
.preview-wrap.show{display:block}
.preview-wrap img{max-width:100%;max-height:180px;border-radius:var(--radius);border:1.5px solid var(--gray-200)}
.current-img{max-width:100%;max-height:160px;border-radius:var(--radius);border:1.5px solid var(--gray-200)}
</style>

<?php if (!empty($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible fade show">
    <?= htmlspecialchars($_SESSION['success']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['success']); endif; ?>
<?php if (!empty($_SESSION['error'])): ?>
<div class="alert alert-danger alert-dismissible fade show">
    <?= htmlspecialchars($_SESSION['error']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['error']); endif; ?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <form action="<?= BASE_URL ?>/admin/isira/banners/update/<?= (int)$banner['id'] ?>"
              method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
            <div class="card">
                <div class="card-header"><h5 class="mb-0">Edit Banner</h5></div>
                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label">Banner Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required
                               value="<?= htmlspecialchars($banner['name']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Current Image</label>
                        <div>
                            <img src="<?= BASE_URL ?>/public/images/isira/banners/<?= htmlspecialchars($banner['image']) ?>"
                                 class="current-img" alt="">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Replace Image <small class="text-muted">(optional)</small></label>
                        <div class="file-wrap" id="fileWrap" onclick="document.getElementById('bannerImageInput').click()">
                            <input type="file" name="image" id="bannerImageInput" accept="image/*">
                            <i class="fas fa-cloud-upload-alt" style="font-size:1.8rem;color:var(--gray-400);display:block;margin-bottom:8px;"></i>
                            <div style="font-weight:600;">Click to upload new image</div>
                            <small class="text-muted">Leave empty to keep current · JPG, PNG, GIF, WEBP · Max 3MB</small>
                        </div>
                        <div class="preview-wrap" id="imagePreviewWrap">
                            <img id="imagePreview" src="#" alt="Preview">
                            <div class="mt-2">
                                <span id="previewName" style="font-size:.8rem;"></span>
                                <button type="button" class="btn btn-sm btn-link text-danger" onclick="clearImage()">Remove</button>
                            </div>
                        </div>
                    </div>

                    <!-- SHOW ON -->
                    <div class="mb-3">
                        <label class="form-label">Show On <span class="text-danger">*</span></label>
                        <select name="show_on" class="form-select" required>
                            <option value="both" <?= (($banner['show_on'] ?? 'both') === 'both') ? 'selected' : '' ?>>Both (Homepage + Accessories)</option>
                            <option value="homepage" <?= (($banner['show_on'] ?? '') === 'homepage') ? 'selected' : '' ?>>Homepage only</option>
                            <option value="accessories" <?= (($banner['show_on'] ?? '') === 'accessories') ? 'selected' : '' ?>>Accessories page only</option>
                        </select>
                        <small class="text-muted d-block mt-1">
                            Choose where this banner is displayed on the storefront.
                        </small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" min="0"
                                   value="<?= (int)$banner['sort_order'] ?>">
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-end">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                       <?= !empty($banner['is_active']) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_active"><strong>Active</strong></label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="<?= BASE_URL ?>/admin/isira/banners" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Banner</button>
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
document.getElementById('bannerImageInput').addEventListener('change', function () {
    if (this.files && this.files[0]) {
        var file = this.files[0];
        var reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('previewName').textContent = file.name;
            document.getElementById('imagePreviewWrap').classList.add('show');
            document.getElementById('fileWrap').style.borderColor = 'var(--red)';
        };
        reader.readAsDataURL(file);
    }
});
function clearImage() {
    document.getElementById('bannerImageInput').value = '';
    document.getElementById('imagePreview').src = '#';
    document.getElementById('previewName').textContent = '';
    document.getElementById('imagePreviewWrap').classList.remove('show');
    document.getElementById('fileWrap').style.borderColor = 'var(--gray-200)';
}
</script>
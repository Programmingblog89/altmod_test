<?php
ob_start();
$pageTitle = 'Edit Isira Category';
$breadcrumbs = [
    ['title' => 'Isira Categories', 'url' => '/admin/isira/categories'],
    ['title' => 'Edit Category', 'url' => '']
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
.card-header h5{color:var(--white);font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:1.25rem;letter-spacing:.04em;text-transform:uppercase;margin:0;display:flex;align-items:center;gap:10px}
.card-header h5::before{content:'';display:inline-block;width:4px;height:22px;background:var(--red);border-radius:2px}
.card-body{padding:24px}
.card-footer{background:var(--gray-50);border-top:1.5px solid var(--gray-200);padding:16px 24px}
.form-label{font-weight:600;font-size:.8rem;letter-spacing:.05em;text-transform:uppercase;color:var(--black);margin-bottom:6px}
.form-label .text-danger{color:var(--red)!important}
.form-control,.form-select{border:1.5px solid var(--gray-200);border-radius:var(--radius);font-size:.9rem;color:var(--black);background:var(--white);padding:9px 13px;transition:border-color .15s}
.form-control:focus,.form-select:focus{border-color:var(--red);outline:none;box-shadow:none}
.form-check-input:checked{background-color:var(--red);border-color:var(--red)}
.form-switch .form-check-input:checked{background-color:var(--red);border-color:var(--red)}
.btn-primary{background:var(--red);border:1.5px solid var(--red);border-radius:var(--radius);font-family:'Barlow Condensed',sans-serif;font-weight:700;letter-spacing:.08em;text-transform:uppercase;font-size:.9rem;padding:10px 24px;color:var(--white)}
.btn-primary:hover{background:var(--red-dark);border-color:var(--red-dark);color:#fff}
.btn-secondary{background:transparent;border:1.5px solid var(--black);border-radius:var(--radius);font-family:'Barlow Condensed',sans-serif;font-weight:700;letter-spacing:.08em;text-transform:uppercase;font-size:.9rem;padding:10px 24px;color:var(--black)}
.btn-secondary:hover{background:var(--black);color:#fff}
.cat-current-block{display:flex;align-items:center;gap:16px;padding:12px;border:1.5px solid var(--gray-200);border-radius:var(--radius);background:var(--gray-50)}
.cat-current-img{width:80px;height:80px;object-fit:cover;border-radius:var(--radius);border:1.5px solid var(--gray-200)}
.drop-zone{border:2px dashed var(--gray-200);border-radius:var(--radius);padding:28px;text-align:center;cursor:pointer;transition:border-color .15s,background .15s;position:relative}
.drop-zone:hover,.drop-zone.dragover{border-color:var(--red);background:#fff5f5}
.drop-zone input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer}
.drop-zone i{font-size:1.6rem;color:var(--gray-400);margin-bottom:8px;display:block}
.preview-new{margin-top:12px;display:none}
.preview-new.show{display:flex;align-items:center;gap:12px}
.preview-new img{width:80px;height:80px;object-fit:cover;border-radius:var(--radius);border:1.5px solid var(--gray-200)}
</style>

<div class="row">
    <div class="mx-auto">
        <form action="<?= BASE_URL ?>/admin/isira/categories/update/<?= (int)$category['id'] ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Edit Isira Category</h5>
                </div>
                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label">Category Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control"
                               value="<?= htmlspecialchars($category['name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($category['description'] ?? '') ?></textarea>
                    </div>

                    <?php if (!empty($category['image'])): ?>
                    <div class="mb-3">
                        <label class="form-label">Current Image</label>
                        <div class="cat-current-block">
                            <img src="<?= BASE_URL ?>/public/images/isira/categories/<?= htmlspecialchars($category['image']) ?>"
                                 class="cat-current-img" alt="">
                            <div>
                                <div style="font-weight:600;font-size:.9rem;">Live image</div>
                                <small class="text-muted">Upload a new image below to replace it.</small>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label"><?= !empty($category['image']) ? 'Change Image' : 'Category Image' ?></label>
                        <div class="drop-zone" id="catDropZone">
                            <input type="file" name="image" id="catImageInput" accept="image/*">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <div style="font-weight:600;font-size:.9rem;">Click or drag &amp; drop to upload</div>
                            <small class="text-muted">JPG, PNG, GIF, WEBP — max 2MB</small>
                        </div>
                        <div class="preview-new" id="newPreview">
                            <img id="newPreviewImg" src="#" alt="">
                            <div>
                                <div id="newPreviewName" style="font-weight:600;font-size:.85rem;"></div>
                                <button type="button" class="btn btn-sm btn-secondary mt-1" onclick="clearCatImage()">
                                    <i class="fas fa-times"></i> Clear
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control"
                               value="<?= (int)($category['sort_order'] ?? 0) ?>" min="0">
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                               <?= !empty($category['is_active']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is_active">
                            <strong>Active</strong>
                            <br><small class="text-muted">Category available for product assignment</small>
                        </label>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="<?= BASE_URL ?>/admin/isira/categories" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Category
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
(function(){
    const zone = document.getElementById('catDropZone');
    const input = document.getElementById('catImageInput');
    const preview = document.getElementById('newPreview');
    const previewImg = document.getElementById('newPreviewImg');
    const previewName = document.getElementById('newPreviewName');

    function showFile(file){
        if(!file || !file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = function(e){
            previewImg.src = e.target.result;
            previewName.textContent = file.name;
            preview.classList.add('show');
            zone.style.borderColor = 'var(--red)';
        };
        reader.readAsDataURL(file);
    }

    input.addEventListener('change', function(){ if(this.files[0]) showFile(this.files[0]); });

    zone.addEventListener('dragover', function(e){ e.preventDefault(); zone.classList.add('dragover'); });
    zone.addEventListener('dragleave', function(){ zone.classList.remove('dragover'); });
    zone.addEventListener('drop', function(e){
        e.preventDefault();
        zone.classList.remove('dragover');
        if(e.dataTransfer.files[0]){
            const dt = new DataTransfer();
            dt.items.add(e.dataTransfer.files[0]);
            input.files = dt.files;
            showFile(e.dataTransfer.files[0]);
        }
    });

    window.clearCatImage = function(){
        input.value = '';
        preview.classList.remove('show');
        previewImg.src = '#';
        zone.style.borderColor = '';
    };
})();
</script>
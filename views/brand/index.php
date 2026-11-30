<?php
$pageCss = ['style'];
ob_start();

$totalBrands = count($brands);
?>

<section class="bd-hero">
        <h1 class="bd-hero-title">All Designer Label</h1>

        <div class="bd-search-wrap">
            <i class="bi bi-search"></i>
            <input type="text"
                   id="brandSearchInput"
                   class="bd-search-input"
                   placeholder="Search Label By Name…"
                   onkeyup="filterBrandDirectory()">
        </div>
</section>

<section class="bd-grid-section">

        <?php if (empty($brands)): ?>
            <div class="text-center py-5">
                <i class="bi bi-shop" style="font-size:4rem;color:#ccc;"></i>
                <h3 class="mt-3">No Brands Yet</h3>
                <p class="text-muted">Check back soon — new designer brands are added regularly.</p>
            </div>
        <?php else: ?>
            <div class="row g-3 g-md-4" id="brandDirectoryGrid">
                <?php foreach ($brands as $b): ?>
                    <div class="col-6 col-md-4 col-lg-3 bd-item"
                         data-name="<?= htmlspecialchars(strtolower($b['name'])) ?>">
                        <a href="<?= BASE_URL ?>/label/<?= htmlspecialchars($b['slug']) ?>" class="bd-card">
                            <div class="bd-logo-wrap">
                                <?php if (!empty($b['brand_logo'])): ?>
                                    <img src="<?= BASE_URL ?>/public/images/brands/<?= htmlspecialchars($b['brand_logo']) ?>"
                                         alt="<?= htmlspecialchars($b['name']) ?>"
                                         class="bd-logo"
                                         loading="lazy">
                                <?php else: ?>
                                    <div class="bd-logo-placeholder">
                                        <?= htmlspecialchars(strtoupper(substr($b['name'], 0, 1))) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="bd-name"><?= htmlspecialchars($b['name']) ?></div>
                            <?php if (!empty($b['brand_description'])): ?>
                                <div class="bd-desc">
                                    <?= htmlspecialchars(mb_strimwidth($b['brand_description'], 0, 72, '…')) ?>
                                </div>
                            <?php endif; ?>
                            <span class="bd-view-link">
                                View Collection <i class="bi bi-arrow-right"></i>
                            </span>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Shown/hidden by JS when search has no matches -->
            <div id="brandNoResults" class="text-center py-5" style="display:none;">
                <i class="bi bi-search" style="font-size:3rem;color:#ccc;"></i>
                <h4 class="mt-3">No brands match your search</h4>
                <p class="text-muted">Try a different name.</p>
            </div>
        <?php endif; ?>

</section>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<script>
function filterBrandDirectory() {
    var query = document.getElementById('brandSearchInput').value.trim().toLowerCase();
    var items = document.querySelectorAll('.bd-item');
    var visibleCount = 0;

    items.forEach(function (item) {
        var name = item.getAttribute('data-name') || '';
        if (name.indexOf(query) !== -1) {
            item.style.display = '';
            visibleCount++;
        } else {
            item.style.display = 'none';
        }
    });

    var noResults = document.getElementById('brandNoResults');
    if (noResults) {
        noResults.style.display = visibleCount === 0 ? '' : 'none';
    }
}
</script>
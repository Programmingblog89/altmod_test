<?php
$pageCss = ['style', 'product'];
ob_start();
?>

<!-- Banner: full width, height free -->
<?php if (!empty($banners)): ?>
<section class="isira-acc-banner-section">
    <div class="isira-acc-banner-outer" id="isiraAccBannerOuter">
        <div class="isira-acc-banner-track" id="isiraAccBannerTrack">
            <?php foreach ($banners as $b): ?>
            <div class="isira-acc-banner-item">
                <img src="<?= BASE_URL ?>/public/images/isira/banners/<?= htmlspecialchars($b['image']) ?>"
                     alt="<?= htmlspecialchars($b['name']) ?>"
                     loading="lazy">
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php if (count($banners) > 1): ?>
    <button type="button" class="isira-acc-nav isira-acc-prev" id="isiraAccPrev" aria-label="Previous">
        <i class="bi bi-chevron-left"></i>
    </button>
    <button type="button" class="isira-acc-nav isira-acc-next" id="isiraAccNext" aria-label="Next">
        <i class="bi bi-chevron-right"></i>
    </button>
    <?php endif; ?>
</section>
<?php endif; ?>

<div class="isira-acc-page">

    <div class="text-center isira-acc-title-wrap">
        <h2 class="isira-acc-page-title">
            Altmod <span class="isira-acc-x">×</span> Isira
        </h2>
        <p class="text-muted isira-acc-sub">Jewellery accessories curated for your look</p>
    </div>

    <!-- Categories: square boxes, free horizontal scroll -->
    <?php if (!empty($categories)): ?>
    <section class="isira-acc-cats-section">
        <div class="isira-acc-cats-header d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h3 class="isira-acc-cats-title mb-0">Accessories <span>Categories</span></h3>
            <a href="<?= BASE_URL ?>/accessories" class="isira-acc-view-all">
                View All Collection <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="isira-acc-cats-scroll">
            <div class="isira-acc-cats-grid">
                <?php foreach ($categories as $cat): ?>
                <a href="<?= BASE_URL ?>/accessories?category=<?= (int)$cat['id'] ?>"
                   class="isira-acc-cat-item <?= ($categoryId ?? 0) == (int)$cat['id'] ? 'active' : '' ?>">
                    <div class="isira-acc-cat-box">
                        <?php if (!empty($cat['image'])): ?>
                            <img src="<?= BASE_URL ?>/public/images/isira/categories/<?= htmlspecialchars($cat['image']) ?>"
                                 alt="<?= htmlspecialchars($cat['name']) ?>">
                        <?php else: ?>
                            <div class="isira-acc-cat-placeholder">
                                <i class="bi bi-gem"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <span class="isira-acc-cat-name"><?= htmlspecialchars($cat['name']) ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Products: same card language as Altmod -->
        <section class="isira-acc-products-section">
        <?php if (empty($products)): ?>
            <div class="text-center py-5">
                <i class="bi bi-bag-x" style="font-size:3rem;color:#ccc;"></i>
                <p class="text-muted mt-2">No products found.</p>
            </div>
        <?php else: ?>
            <div class="row g-3 g-md-4">
                <?php foreach ($products as $product):
                    $hasMrp = !empty($product['mrp']) && (float)$product['mrp'] > (float)$product['selling_price'];
                    $offPct = $hasMrp
                        ? (int)round((((float)$product['mrp'] - (float)$product['selling_price']) / (float)$product['mrp']) * 100)
                        : 0;
                ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="product-card">
                        <div class="product-img-wrapper">
                            <a href="<?= BASE_URL ?>/accessories/product/<?= htmlspecialchars($product['slug']) ?>">
                                <div class="product-img">
                                    <?php if (!empty($product['primary_image'])): ?>
                                        <img src="<?= BASE_URL ?>/public/images/isira/products/<?= htmlspecialchars($product['primary_image']) ?>"
                                             alt="<?= htmlspecialchars($product['name']) ?>"
                                             class="main-img"
                                             loading="lazy">
                                    <?php else: ?>
                                        <img src="https://via.placeholder.com/500x600?text=No+Image"
                                             alt="<?= htmlspecialchars($product['name']) ?>"
                                             class="main-img">
                                    <?php endif; ?>
                                    <?php if ($offPct > 0): ?>
                                        <div class="discount-name-tag"><?= $offPct ?>% OFF</div>
                                    <?php endif; ?>
                                </div>
                            </a>
                            <div class="product-info">
                                <h6 class="product-title">
                                    <a href="<?= BASE_URL ?>/accessories/product/<?= htmlspecialchars($product['slug']) ?>">
                                        <?= htmlspecialchars($product['name']) ?>
                                    </a>
                                </h6>
                                <div class="price-section">
                                    <?php if ($hasMrp): ?>
                                        <div class="price-row">
                                            <span class="current-price">Rs. <?= number_format((float)$product['selling_price'], 0) ?></span>
                                            <span class="original-price">Rs. <?= number_format((float)$product['mrp'], 0) ?></span>
                                            <?php if ($offPct > 0): ?>
                                                <span class="discount-percent">(<?= $offPct ?>% OFF)</span>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="current-price">Rs. <?= number_format((float)$product['selling_price'], 0) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

    
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<script>
(function () {
    var outer = document.getElementById('isiraAccBannerOuter');
    var track = document.getElementById('isiraAccBannerTrack');
    var prev  = document.getElementById('isiraAccPrev');
    var next  = document.getElementById('isiraAccNext');
    if (!outer || !track) return;

    var items = track.querySelectorAll('.isira-acc-banner-item');
    if (items.length < 2) {
        if (prev) prev.style.display = 'none';
        if (next) next.style.display = 'none';
        return;
    }

    var index = 0;
    var MOBILE_BP = 992;

    function isMobile() { return window.innerWidth < MOBILE_BP; }
    function getStep() { return outer.clientWidth || window.innerWidth; }
    function maxIndex() { return Math.max(0, items.length - 1); }

    function update() {
        if (isMobile()) {
            track.style.transform = '';
            return;
        }
        if (index > maxIndex()) index = maxIndex();
        if (index < 0) index = 0;
        track.style.transform = 'translateX(-' + (index * getStep()) + 'px)';
        if (prev) prev.disabled = index <= 0;
        if (next) next.disabled = index >= maxIndex();
    }

    if (prev) prev.addEventListener('click', function () {
        if (isMobile()) return;
        index = Math.max(0, index - 1);
        update();
    });
    if (next) next.addEventListener('click', function () {
        if (isMobile()) return;
        index = Math.min(maxIndex(), index + 1);
        update();
    });

    var t;
    window.addEventListener('resize', function () {
        clearTimeout(t);
        t = setTimeout(update, 150);
    });
    update();
})();
</script>
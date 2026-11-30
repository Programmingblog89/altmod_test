<?php 
$pageCss = ['style', 'product'];
ob_start();

?>
    <div class="" style="padding: 20px 15px;">
        <!-- New Drop Banner Slider -->
        <?php if (!empty($newDropBanners)): ?>
        <section class="newdrop-banner-section">
            <div id="newDropBannerSlider" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
                
                <!-- Indicators/Dots -->
                <div class="carousel-indicators">
                    <?php foreach ($newDropBanners as $index => $banner): ?>
                        <button type="button" 
                                data-bs-target="#newDropBannerSlider" 
                                data-bs-slide-to="<?= $index ?>" 
                                class="<?= $index === 0 ? 'active' : '' ?>" 
                                aria-current="<?= $index === 0 ? 'true' : 'false' ?>" 
                                aria-label="Slide <?= $index + 1 ?>"></button>
                    <?php endforeach; ?>
                </div>

                <!-- Slides -->
                <div class="carousel-inner">
                    <?php foreach ($newDropBanners as $index => $banner): ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>" data-banner-id="<?= $banner['id'] ?>">
                            <?php if ($banner['computed_link'] !== '#'): ?>
                                <a href="<?= htmlspecialchars($banner['computed_link']) ?>" class="banner-link-wrapper">
                            <?php else: ?>
                                <div class="banner-link-wrapper">
                            <?php endif; ?>

                                <picture>
                                    <?php if (!empty($banner['banner_image_mobile'])): ?>
                                        <source media="(max-width: 767px)" 
                                                srcset="<?= BASE_URL ?>/public/images/banners/<?= htmlspecialchars($banner['banner_image_mobile']) ?>">
                                    <?php endif; ?>
                                    <img src="<?= BASE_URL ?>/public/images/banners/<?= htmlspecialchars($banner['banner_image']) ?>" 
                                         class="d-block w-100 banner-slide-image" 
                                         alt="<?= htmlspecialchars($banner['banner_title']) ?>"
                                         loading="<?= $index === 0 ? 'eager' : 'lazy' ?>">
                                </picture>

                            <?php if ($banner['computed_link'] !== '#'): ?>
                                </a>
                            <?php else: ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Navigation Controls -->
                <?php if (count($newDropBanners) > 1): ?>
                    <button class="carousel-control-prev" type="button" data-bs-target="#newDropBannerSlider" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#newDropBannerSlider" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                <?php endif; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- New Drop Product Section -->
        <section class="product-section">
            <div class="row g-4">
                <?php if (!empty($newDropProducts)): ?>
                    <?php foreach ($newDropProducts as $product): ?>
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <?php include BASE_PATH . '/views/components/product-card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <i class="bi bi-info-circle"></i> No new products available at the moment. Check back soon!
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>
       
    </div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var sliderEl = document.getElementById('newDropBannerSlider');
    if (!sliderEl) return;

    var isMobile = window.innerWidth <= 767;

    if (isMobile) {
        // Stop Bootstrap's auto-sliding on mobile
        var carouselInstance = bootstrap.Carousel.getOrCreateInstance(sliderEl, {
            interval: false,
            touch: true
        });
        carouselInstance.pause();
    } else {
        // Ensure auto-sliding is active on desktop
        bootstrap.Carousel.getOrCreateInstance(sliderEl, {
            interval: 5000,
            touch: true
        });
    }
});
</script>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>
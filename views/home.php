<?php
$pageCss = ['style', 'product'];
ob_start(); 
?>


<?php if (!empty($banners)): ?>
<section class="banner-slider-section">
    <div id="homepageBannerSlider" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
        
        <!-- Indicators/Dots -->
        <div class="carousel-indicators">
            <?php foreach ($banners as $index => $banner): ?>
                <button type="button" 
                        data-bs-target="#homepageBannerSlider" 
                        data-bs-slide-to="<?= $index ?>" 
                        class="<?= $index === 0 ? 'active' : '' ?>" 
                        aria-current="<?= $index === 0 ? 'true' : 'false' ?>" 
                        aria-label="Slide <?= $index + 1 ?>"></button>
            <?php endforeach; ?>
        </div>

        <!-- Slides -->
        <div class="carousel-inner">
            <?php foreach ($banners as $index => $banner): 
                $bannerLink = $bannerModel->getBannerLink($banner);
            ?>
                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>" data-banner-id="<?= $banner['id'] ?>">
                    <?php if ($bannerLink !== '#'): ?>
                        <a href="<?= $bannerLink ?>" class="banner-link-wrapper">
                    <?php else: ?>
                        <div class="banner-link-wrapper">
                    <?php endif; ?>
                    
                        <!-- Responsive Images -->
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
                    
                    <?php if ($bannerLink !== '#'): ?>
                        </a>
                    <?php else: ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Navigation Controls -->
        <?php if (count($banners) > 1): ?>
            <button class="carousel-control-prev" type="button" data-bs-target="#homepageBannerSlider" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#homepageBannerSlider" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>



<?php if (!empty($topCategories)): ?>
<section class="category-carousel-section">
    <!-- Section Header with Navigation Arrows -->
    <div class="category-section-header">
         <h3 class="category-section-title">Shop by <span class="category-span">Category</span></h3>
        <!-- Navigation Arrows (Top Right) -->
        <div class="category-nav-arrows">
            <button type="button" class="category-nav-btn category-scroll-left">
                <i class="bi bi-chevron-left"></i>
            </button>
            <button type="button" class="category-nav-btn category-scroll-right">
                <i class="bi bi-chevron-right"></i>
            </button>
        </div>
    </div>
    
    <!-- Scrollable Category Grid -->
    <div class="category-scroll-container">
        <div class="category-grid">
            <?php foreach ($topCategories as $category): ?>
                <a href="<?= BASE_URL ?>/product?categories[]=<?= $category['id'] ?>" class="category-item">
                    <div class="category-box">
                        <?php if (!empty($category['category_image'])): ?>
                            <img src="<?= BASE_URL ?>/public/images/categories/<?= htmlspecialchars($category['category_banner']) ?>" 
                                     alt="<?= htmlspecialchars($category['category_name']) ?>">
                        <?php else: ?>
                            <div class="category-placeholder">
                                <i class="bi bi-image"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>


<?php if (!empty($newArrivals)): ?>
<div class="section-title-wrapper text-center">
    <h3 class="collection-title">Latest Collection</h3>
</div>
<!-- New Arrivals Section -->
<section class="new-arrivals-section">
    <!-- Product Carousel -->
    <div class="products-carousel-wrapper">
        <!-- Products Container -->
        <div class="products-carousel-container" id="newArrivalsContainer">
            <div class="products-carousel" id="newArrivalsCarousel">
                <?php foreach ($newArrivals as $product): ?>
                    <div class="carousel-product-item">
                        <?php include BASE_PATH . '/views/components/product-card.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    
</section>
<?php endif; ?>




    <!-- Feature Section -->
    <section class="feature-section">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 budding-fashion-txt-container">
                <div class="title-with-line">
                    <!-- <div class="decor-line"></div> -->
                    <h2>Design Fresh <span class="budding-fashion-talent">Make It Personal</span></h2>
                </div>
                <p class="featured_p">Where Fresh Designers Meet Real Customers.</p>
                
                <p class="lead mt-4">AltMOD’s motto reflects its purpose: empowering emerging designers to sell original creations, providing customers with affordable customization, and bridging the gap between educational institutions and real industry demand—while celebrating design students, local talent, and craftsmanship.</p>
            </div>
            <div class="col-lg-6 feature-img-container">
                <div class="feature-img">
                    <img src="<?= BASE_URL ?>/public/Assests/Home_Sketch.webp" alt="budding fashion image" class="img-fluid"/>
                </div>
            </div>
        </div>
    </section>



<?php if (!empty($categoryProductSections)): ?>
<?php foreach ($categoryProductSections as $sectionIndex => $section):
    $cat      = $section['category'];
    $products = $section['products'];
    $uid      = 'catSection' . $cat['id'];
    $isEven   = $sectionIndex % 2 === 0;
?>
<section class="cat-product-section" data-section-id="<?= $cat['id'] ?>">

    <div class="cat-section-inner <?= $isEven ? '' : 'cat-section-reverse' ?>">

        <!-- ── LEFT: Fixed Category Image ─────────────────── -->
        <div class="cat-section-image-col">
            <div class="cat-section-image-wrapper">
                <?php if (!empty($cat['category_image'])): ?>
                    <img src="<?= BASE_URL . '/public/images/categories/' . ltrim($cat['category_image'], '/') ?>"
                         alt="<?= htmlspecialchars($cat['category_name']) ?>"
                         class="cat-section-img"
                         loading="lazy">
                <?php else: ?>
                    <div class="cat-section-img-placeholder">
                        <i class="bi bi-image"></i>
                    </div>
                <?php endif; ?>

                <!-- Overlay badge -->
                <div class="cat-section-badge">
                    <a href="<?= BASE_URL ?>/product?category=<?= $cat['id'] ?>"
                       class="cat-section-cta">
                        Explore Now <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- ── RIGHT: Product Carousel ────────────────────── -->
        <div class="cat-section-carousel-col">

            <div class="cat-carousel-wrapper">
                <div class="cat-carousel-viewport" id="<?= $uid ?>Viewport">
                    <div class="cat-carousel-track" id="<?= $uid ?>Track">
                        <?php foreach ($products as $product): ?>
                            <div class="cat-carousel-item">
                                <?php include BASE_PATH . '/views/components/product-card.php'; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Mobile dots -->
            <div class="cat-carousel-dots" id="<?= $uid ?>Dots"></div>

        </div>
    </div>
</section>
<?php endforeach; ?>
<?php endif; ?>
    





    <!-- Theme Section -->
    <?php if (!empty($themeGarment) && !empty($themeGarment['subcategories'])): ?>
<section class="theme-section">
    <div class="text-center">
        <h2 class="section-title d-inline-block">
            <?= htmlspecialchars($themeGarment['name']) ?>
        </h2>
        <p class="text-muted rd-text">Using R &amp; D process</p>
    </div>

    <div class="theme-carousel-container" id="themeCarouselContainer">
        <div class="theme-carousel-track" id="themeCarousel">
            <?php foreach ($themeGarment['subcategories'] as $sub): ?>
                <div class="carousel-theme-item">
                    <a href="<?= BASE_URL ?>/product?garment_sub=<?= $sub['id'] ?>"
                       class="theme-card-link">
                        <div class="theme-card">
                            <?php if (!empty($sub['banner_image'])): ?>
                                <img src="<?= BASE_URL ?>/public/images/garments/banners/<?= htmlspecialchars($sub['banner_image']) ?>"
                                     alt="<?= htmlspecialchars($sub['name']) ?>">
                            <?php else: ?>
                                <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=1200"
                                     alt="<?= htmlspecialchars($sub['name']) ?>">
                            <?php endif; ?>
                            <h3 class="theme-title"><?= htmlspecialchars($sub['name']) ?></h3>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (count($themeGarment['subcategories']) > 1): ?>
            <button type="button" class="theme-nav-btn theme-nav-prev" id="themeScrollLeft">
                <i class="bi bi-chevron-left"></i>
            </button>
            <button type="button" class="theme-nav-btn theme-nav-next" id="themeScrollRight">
                <i class="bi bi-chevron-right"></i>
            </button>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

    
    <!-- Craft Section -->
    <section class="craft-section">
        <div class="craft-card">
            <?php if (!empty($customizationBanner)): ?>
                <div class="text-center">
                    <h2 class="section-title"><?= htmlspecialchars($customizationBanner['title']) ?></h2>
                    <h2 class="section-title-1"><?= htmlspecialchars($customizationBanner['title_2']) ?></h2>
                    <?php if (!empty($customizationBanner['description'])): ?>
                    <p class="lead mt-4 mb-4"><?= nl2br(htmlspecialchars($customizationBanner['description'])) ?></p>
                    <?php endif; ?>
                    <!-- <a href="#" class="btn cta-btn">CUSTOMIZE NOW</a> -->
                </div>
                <div class="craft-img">
                    <img src="<?= BASE_URL ?>/public/images/customizations/banners/<?= htmlspecialchars($customizationBanner['banner_image']) ?>" alt="Customization">
                </div>
            <?php else: ?>

                <div class="text-center">
                    <h2 class="section-title">Craft Your</h2>
                    <h2 class="section-title-1">own unique touch</h2>
                    <p class="lead mt-4 mb-4">Unleash your creativity with our bespoke customization options for dresses. From selecting your preferred fabric <br class="br-none"/> and color to adding personalized embellishments and tailored fits.</p>
                    <!-- <a href="#" class="btn cta-btn">CUSTOMIZE NOW</a> -->
                </div>
                <div class="craft-img">
                    <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=1200" alt="Customization">
                </div>


            <?php endif; ?>
        </div>
    </section>



    <!-- Altmod × Isira Banner Section -->
    <?php if (!empty($isiraBanners)): ?>
    <section class="isira-banner-section">
        <div class="isira-banner-track-outer" id="isiraBannerOuter">
            <div class="isira-banner-track" id="isiraBannerTrack">
                <?php foreach ($isiraBanners as $ib): ?>
                <div class="isira-banner-item">
                    <a href="<?= BASE_URL ?>/accessories" class="isira-banner-link">
                        <img src="<?= BASE_URL ?>/public/images/isira/banners/<?= htmlspecialchars($ib['image']) ?>"
                             alt="<?= htmlspecialchars($ib['name']) ?>"
                             title="<?= htmlspecialchars($ib['name']) ?>"
                             loading="lazy">
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (count($isiraBanners) > 1): ?>
        <button type="button" class="isira-banner-nav isira-banner-prev" id="isiraBannerPrev" aria-label="Previous">
            <i class="bi bi-chevron-left"></i>
        </button>
        <button type="button" class="isira-banner-nav isira-banner-next" id="isiraBannerNext" aria-label="Next">
            <i class="bi bi-chevron-right"></i>
        </button>
        <?php endif; ?>
    </section>
    <?php endif; ?>

    

    <!-- Brand Section -->
    <section class="brand-logo-section">
        <div class="text-center mb-4">
            <h3 class="text-uppercase">Next-Gen <span class="next-gen-break">Brands</span></h3>
            <p class="text-muted">Label crafted by independent fashion designers</p>
        </div>

        <?php if (!empty($designerBrands)): ?>
        <div class="brand-logo-track-outer">
            <div class="brand-logo-track" id="brandLogoTrack">
                <?php foreach ($designerBrands as $brand): ?>
                <div class="brand-logo-item">
                    <a href="<?= BASE_URL ?>/label/<?= htmlspecialchars($brand['slug']) ?>">
                    <img src="<?= BASE_URL ?>/public/images/brands/<?= htmlspecialchars($brand['brand_logo']) ?>"
                        alt="<?= htmlspecialchars($brand['name']) ?>"
                        title="<?= htmlspecialchars($brand['name']) ?>">
                    </a>
                </div>
                <?php endforeach; ?>

                <!-- Static "Next will be you" end card -->
                <div class="brand-logo-item brand-next-you">
                    <a href="<?= BASE_URL ?>/designer/register">
                    <img src="<?= BASE_URL ?>/public/Assests/next-you.jpeg" alt="Next will be you" title="Next will be you">
                    </a>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="<?= BASE_URL ?>/label" class="btn-view-all">
                View All Designer Label <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
        <?php endif; ?>
    </section>

    <!-- Testimonial Section -->
    <section class="testimonial-section">
        <div class="text-center mb-4">
            <h3 class="text-uppercase">What Our <span class="testimonial-break">Clients Say</span></h3>
            <p class="text-muted">Voices from designers &amp; customers</p>
        </div>

        <div class="testimonial-track-outer">
            <div class="testimonial-track" id="testimonialTrack">
                <div class="testimonial-card">
                    <p class="testimonial-quote">“AltMOD gave my designs a real audience. The customization tools and support made launching my label feel possible.”</p>
                    <div class="testimonial-meta">
                        <span class="testimonial-name">Ananya Rao</span>
                        <span class="testimonial-role">Independent Designer</span>
                    </div>
                </div>
                <div class="testimonial-card">
                    <p class="testimonial-quote">“I ordered a custom dress and the fit was perfect. Fresh designs from emerging talent at prices that make sense.”</p>
                    <div class="testimonial-meta">
                        <span class="testimonial-name">Rahul Mehta</span>
                        <span class="testimonial-role">Customer</span>
                    </div>
                </div>
                <div class="testimonial-card">
                    <p class="testimonial-quote">“As a design student, seeing my work live on the platform connected me to actual buyers. The process is smooth and professional.”</p>
                    <div class="testimonial-meta">
                        <span class="testimonial-name">Priya Nair</span>
                        <span class="testimonial-role">Fashion Design Student</span>
                    </div>
                </div>
                <div class="testimonial-card">
                    <p class="testimonial-quote">“Quality craftsmanship and unique pieces. AltMOD bridges the gap between education and the industry beautifully.”</p>
                    <div class="testimonial-meta">
                        <span class="testimonial-name">Vikram Singh</span>
                        <span class="testimonial-role">Boutique Owner</span>
                    </div>
                </div>
                <div class="testimonial-card">
                    <p class="testimonial-quote">“The platform is clean, the brands are authentic, and the customization options let me make every piece my own.”</p>
                    <div class="testimonial-meta">
                        <span class="testimonial-name">Sneha Kapoor</span>
                        <span class="testimonial-role">Customer</span>
                    </div>
                </div>
            </div>
        </div>
    </section>


<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>

<script>
$(document).ready(function() {

    //CATEGORY SCROLL FUNCTIONS
    const $container = $('.category-scroll-container');
    const $leftBtn = $('.category-scroll-left');
    const $rightBtn = $('.category-scroll-right');

    if ($container.length) {
        const scrollAmount = 170;
        let autoScrollInterval;
        let isPaused = false;

        function isMobile() {
            return $(window).width() <= 991;
        }

        function scrollLeft() {
            $container.animate({
                scrollLeft: $container.scrollLeft() - scrollAmount
            }, 400, 'swing', function () {
                updateButtons();
            });
        }

        function scrollRight() {
            $container.animate({
                scrollLeft: $container.scrollLeft() + scrollAmount
            }, 400, 'swing', function () {
                updateButtons();
            });
        }

        function updateButtons() {
            const scrollLeft = $container.scrollLeft();
            const maxScroll = $container[0].scrollWidth - $container[0].clientWidth;
            $leftBtn.prop('disabled', scrollLeft <= 0);
            $rightBtn.prop('disabled', scrollLeft >= maxScroll - 5);
        }

        function doAutoScroll() {
            if (isPaused) return;
            const currentScroll = $container.scrollLeft();
            const maxScroll = $container[0].scrollWidth - $container[0].clientWidth;
            if (currentScroll >= maxScroll - 10) {
                $container.animate({ scrollLeft: 0 }, 600, 'swing', function () { updateButtons(); });
            } else {
                $container.animate({ scrollLeft: currentScroll + scrollAmount }, 600, 'swing', function () { updateButtons(); });
            }
        }

        function startAutoScroll() {
            stopAutoScroll();
            autoScrollInterval = setInterval(doAutoScroll, 3000);
        }

        function stopAutoScroll() {
            if (autoScrollInterval) { clearInterval(autoScrollInterval); autoScrollInterval = null; }
        }

        function restartAutoScroll() {
            stopAutoScroll();
            setTimeout(startAutoScroll, 5000);
        }

        function generateDots() {
            $('.category-dots').remove();
            const itemWidth = 150;
            const totalItems = $('.category-item').length;
            const visibleItems = Math.floor($container[0].clientWidth / itemWidth);
            const dotCount = Math.ceil(totalItems / visibleItems);
            if (dotCount <= 1) return;
            let dotsHtml = '<div class="category-dots">';
            for (let i = 0; i < dotCount; i++) {
                dotsHtml += `<span class="category-dot ${i === 0 ? 'active' : ''}"></span>`;
            }
            dotsHtml += '</div>';
            $('.category-carousel-section').append(dotsHtml);
        }

        function updateDots() {
            const scrollLeft = $container.scrollLeft();
            const maxScroll = $container[0].scrollWidth - $container[0].clientWidth;
            const dotCount = $('.category-dot').length;
            if (dotCount === 0) return;
            const activeIndex = Math.round((scrollLeft / maxScroll) * (dotCount - 1));
            $('.category-dot').removeClass('active');
            $('.category-dot').eq(activeIndex).addClass('active');
        }

        $leftBtn.on('click', function (e) {
            e.preventDefault();
            scrollLeft();
            restartAutoScroll();
        });

        $rightBtn.on('click', function (e) {
            e.preventDefault();
            scrollRight();
            restartAutoScroll();
        });

        $('.category-carousel-section').on('mouseenter', function () {
            if (!isMobile()) { isPaused = true; stopAutoScroll(); }
        });

        $('.category-carousel-section').on('mouseleave', function () {
            if (!isMobile()) { isPaused = false; startAutoScroll(); }
        });

        $container.on('scroll', function () {
            updateButtons();
            if (isMobile()) updateDots();
        });

        $(window).on('resize', function () {
            updateButtons();
            if (isMobile()) {
                stopAutoScroll();
                generateDots();
            } else {
                $('.category-dots').remove();
                const hasScroll = $container[0].scrollWidth > $container[0].clientWidth;
                if (hasScroll) startAutoScroll();
            }
        });

        setTimeout(function () {
            updateButtons();
            const hasScroll = $container[0].scrollWidth > $container[0].clientWidth;
            if (hasScroll) {
                if (isMobile()) { generateDots(); } else { startAutoScroll(); }
            }
        }, 500);
    }


    // NEW ARRIVALS CAROUSEL
    const $arrivalsContainer = $('#newArrivalsContainer');
    const $arrivalsCarousel = $('#newArrivalsCarousel');

    if ($arrivalsContainer.length && $arrivalsCarousel.length) {
        const $arrivalsItems = $arrivalsCarousel.find('.carousel-product-item');
        const arrivalsTotal = $arrivalsItems.length;

        if (arrivalsTotal > 0) {
            let arrivalsPerView = getArrivalsPerView();
            let arrivalsIndex = 0;
            let arrivalsMaxIndex = Math.max(0, arrivalsTotal - arrivalsPerView);
            let arrivalsAutoInterval = null;
            let arrivalsUserActive = false;

            let arrivalsDragging = false;
            let arrivalsStartPos = 0;
            let arrivalsCurrentTranslate = 0;
            let arrivalsPrevTranslate = 0;

            function isArrivalsMobile() {
                return $(window).width() <= 991;
            }

            function getArrivalsPerView() {
                const width = $(window).width();
                if (width < 576) return 1;
                if (width < 768) return 2;
                if (width < 992) return 3;
                return 4;
            }

            function getArrivalsItemWidth() {
                const itemWidth = $arrivalsItems.first().outerWidth();
                const gap = parseFloat($arrivalsCarousel.css('gap')) || 30;
                return itemWidth + gap;
            }

            function generateArrivalsDots() {
                $('.arrivals-dots').remove();
                const dotCount = arrivalsMaxIndex + 1;
                if (dotCount <= 1) return;
                let dotsHtml = '<div class="arrivals-dots">';
                for (let i = 0; i <= arrivalsMaxIndex; i++) {
                    dotsHtml += `<span class="arrivals-dot ${i === 0 ? 'active' : ''}"></span>`;
                }
                dotsHtml += '</div>';
                $('.new-arrivals-section').append(dotsHtml);
                $('.arrivals-dot').on('click', function () {
                    arrivalsIndex = $(this).index();
                    updateArrivalsCarousel();
                    updateArrivalsDots();
                });
            }

            function updateArrivalsDots() {
                $('.arrivals-dot').removeClass('active');
                $('.arrivals-dot').eq(arrivalsIndex).addClass('active');
            }

            function updateArrivalsCarousel(smooth) {
                smooth = smooth !== false;
                const offset = arrivalsIndex * getArrivalsItemWidth();
                if (smooth) {
                    $arrivalsCarousel.removeClass('no-transition');
                } else {
                    $arrivalsCarousel.addClass('no-transition');
                    setTimeout(function () { $arrivalsCarousel.removeClass('no-transition'); }, 50);
                }
                $arrivalsCarousel.css('transform', `translateX(-${offset}px)`);
                if (isArrivalsMobile()) updateArrivalsDots();
            }

            function doArrivalsAutoScroll() {
                if (arrivalsUserActive) return;
                arrivalsIndex++;
                if (arrivalsIndex > arrivalsMaxIndex) arrivalsIndex = 0;
                updateArrivalsCarousel();
            }

            function startArrivalsAutoScroll() {
                if (isArrivalsMobile()) return;
                stopArrivalsAutoScroll();
                arrivalsAutoInterval = setInterval(doArrivalsAutoScroll, 4000);
            }

            function stopArrivalsAutoScroll() {
                if (arrivalsAutoInterval) { clearInterval(arrivalsAutoInterval); arrivalsAutoInterval = null; }
            }

            function getArrivalsPositionX(event) {
                if (event.type.includes('mouse')) return event.pageX;
                return event.originalEvent.touches[0].clientX;
            }

            function handleArrivalsDragStart(event) {
                arrivalsDragging = true;
                arrivalsUserActive = true;
                arrivalsStartPos = getArrivalsPositionX(event);
                $arrivalsCarousel.removeClass('no-transition');
                stopArrivalsAutoScroll();
            }

            function handleArrivalsDragMove(event) {
                if (!arrivalsDragging) return;
                const currentPosition = getArrivalsPositionX(event);
                arrivalsCurrentTranslate = arrivalsPrevTranslate + currentPosition - arrivalsStartPos;
                const maxTranslate = 0;
                const minTranslate = -(arrivalsMaxIndex * getArrivalsItemWidth());
                if (arrivalsCurrentTranslate > maxTranslate) {
                    arrivalsCurrentTranslate = maxTranslate + (arrivalsCurrentTranslate - maxTranslate) * 0.3;
                } else if (arrivalsCurrentTranslate < minTranslate) {
                    arrivalsCurrentTranslate = minTranslate + (arrivalsCurrentTranslate - minTranslate) * 0.3;
                }
                $arrivalsCarousel.css('transform', `translateX(${arrivalsCurrentTranslate}px)`);
            }

            function handleArrivalsDragEnd() {
                if (!arrivalsDragging) return;
                arrivalsDragging = false;
                const movedBy = arrivalsCurrentTranslate - arrivalsPrevTranslate;
                const itemWidth = getArrivalsItemWidth();
                if (movedBy < -itemWidth / 4 && arrivalsIndex < arrivalsMaxIndex) arrivalsIndex += 1;
                else if (movedBy > itemWidth / 4 && arrivalsIndex > 0) arrivalsIndex -= 1;
                updateArrivalsCarousel();
                arrivalsPrevTranslate = -arrivalsIndex * itemWidth;
                setTimeout(function () {
                    arrivalsUserActive = false;
                    if (!isArrivalsMobile()) startArrivalsAutoScroll();
                }, 5000);
            }

            $arrivalsCarousel.on('touchstart', function (e) { handleArrivalsDragStart(e); });
            $arrivalsCarousel.on('touchmove', function (e) { handleArrivalsDragMove(e); });
            $arrivalsCarousel.on('touchend', function () { handleArrivalsDragEnd(); });
            $arrivalsCarousel.on('mousedown', function (e) { e.preventDefault(); handleArrivalsDragStart(e); });
            $arrivalsCarousel.on('mousemove', function (e) { handleArrivalsDragMove(e); });
            $arrivalsCarousel.on('mouseup', function () { handleArrivalsDragEnd(); });
            $arrivalsCarousel.on('mouseleave', function () { if (arrivalsDragging) handleArrivalsDragEnd(); });

            $arrivalsContainer.on('mouseenter', function () {
                if (!isArrivalsMobile()) { arrivalsUserActive = true; stopArrivalsAutoScroll(); }
            });
            $arrivalsContainer.on('mouseleave', function () {
                if (!isArrivalsMobile()) { arrivalsUserActive = false; startArrivalsAutoScroll(); }
            });

            $(document).on('keydown', function (e) {
                if (!$arrivalsContainer.is(':hover')) return;
                if (e.key === 'ArrowLeft' && arrivalsIndex > 0) {
                    arrivalsUserActive = true;
                    arrivalsIndex--;
                    updateArrivalsCarousel();
                    setTimeout(function () { arrivalsUserActive = false; }, 5000);
                } else if (e.key === 'ArrowRight' && arrivalsIndex < arrivalsMaxIndex) {
                    arrivalsUserActive = true;
                    arrivalsIndex++;
                    updateArrivalsCarousel();
                    setTimeout(function () { arrivalsUserActive = false; }, 5000);
                }
            });

            let arrivalsResizeTimeout;
            $(window).on('resize', function () {
                clearTimeout(arrivalsResizeTimeout);
                arrivalsResizeTimeout = setTimeout(function () {
                    const oldPerView = arrivalsPerView;
                    arrivalsPerView = getArrivalsPerView();
                    arrivalsMaxIndex = Math.max(0, arrivalsTotal - arrivalsPerView);
                    if (oldPerView !== arrivalsPerView) arrivalsIndex = Math.min(arrivalsIndex, arrivalsMaxIndex);
                    updateArrivalsCarousel(false);
                    arrivalsPrevTranslate = -arrivalsIndex * getArrivalsItemWidth();
                    if (isArrivalsMobile()) { stopArrivalsAutoScroll(); generateArrivalsDots(); }
                    else { $('.arrivals-dots').remove(); startArrivalsAutoScroll(); }
                }, 250);
            });

            $(document).on('visibilitychange', function () {
                if (document.hidden) { stopArrivalsAutoScroll(); }
                else if (!arrivalsUserActive && !isArrivalsMobile()) { startArrivalsAutoScroll(); }
            });

            updateArrivalsCarousel(false);
            arrivalsPrevTranslate = 0;
            if (isArrivalsMobile()) { generateArrivalsDots(); } else { startArrivalsAutoScroll(); }
        }
    }


    // WE RECOMMEND / CATEGORY PRODUCT SECTIONS CAROUSEL
    function initCatCarousel(section) {
        var catId    = section.dataset.sectionId;
        var uid      = 'catSection' + catId;
        var viewport = document.getElementById(uid + 'Viewport');
        var track    = document.getElementById(uid + 'Track');
        var dotsWrap = document.getElementById(uid + 'Dots');

        if (!track || !viewport) return;

        var items    = Array.from(track.querySelectorAll('.cat-carousel-item'));
        var total    = items.length;
        if (total === 0) return;

        var index    = 0;
        var perView  = getPerView();
        var maxIndex = Math.max(0, total - perView);

        var dragging         = false;
        var startX           = 0;
        var currentTranslate = 0;
        var prevTranslate    = 0;

        var autoInterval = null;
        var userActive   = false;
        var resizeTimer;

        function getPerView() {
            var w = window.innerWidth;
            if (w < 576) return 1;
            if (w < 768) return 2;
            if (w < 992) return 3;
            return 4;
        }

        function isCatMobile() {
            return window.innerWidth <= 991;
        }

        function getItemWidth() {
            if (!items[0]) return 0;
            var gap = parseFloat(getComputedStyle(track).gap) || 30;
            return items[0].offsetWidth + gap;
        }

        function render(smooth) {
            var offset = index * getItemWidth();
            if (smooth === false) {
                track.classList.add('no-transition');
                setTimeout(function () { track.classList.remove('no-transition'); }, 50);
            } else {
                track.classList.remove('no-transition');
            }
            track.style.transform = 'translateX(-' + offset + 'px)';
            updateDots();
        }

        function buildDots() {
            if (!dotsWrap) return;
            dotsWrap.innerHTML = '';
            if (maxIndex < 1) return;
            for (var i = 0; i <= maxIndex; i++) {
                (function (i) {
                    var dot = document.createElement('span');
                    dot.className = 'cat-carousel-dot' + (i === 0 ? ' active' : '');
                    dot.addEventListener('click', function () {
                        index = i;
                        prevTranslate = -index * getItemWidth();
                        render();
                    });
                    dotsWrap.appendChild(dot);
                })(i);
            }
        }

        function updateDots() {
            if (!dotsWrap) return;
            dotsWrap.querySelectorAll('.cat-carousel-dot').forEach(function (d, i) {
                d.classList.toggle('active', i === index);
            });
        }

        // Auto scroll
        function startAuto() {
            if (isCatMobile()) return;
            stopAuto();
            autoInterval = setInterval(function () {
                if (userActive) return;
                index++;
                if (index > maxIndex) index = 0;
                prevTranslate = -index * getItemWidth();
                render();
            }, 4000);
        }

        function stopAuto() {
            if (autoInterval) { clearInterval(autoInterval); autoInterval = null; }
        }

        // Pause on hover
        viewport.addEventListener('mouseenter', function () {
            if (!isCatMobile()) { userActive = true; stopAuto(); }
        });
        viewport.addEventListener('mouseleave', function () {
            if (!isCatMobile()) { userActive = false; startAuto(); }
        });

        // Visibility change
        document.addEventListener('visibilitychange', function () {
            if (document.hidden) { stopAuto(); }
            else if (!userActive && !isCatMobile()) { startAuto(); }
        });

        // Touch
        track.addEventListener('touchstart', function (e) {
            dragging      = true;
            userActive    = true;
            startX        = e.touches[0].clientX;
            prevTranslate = -index * getItemWidth();
            track.classList.add('no-transition');
            stopAuto();
        }, { passive: true });

        track.addEventListener('touchmove', function (e) {
            if (!dragging) return;
            var delta        = e.touches[0].clientX - startX;
            currentTranslate = prevTranslate + delta;
            var min          = -(maxIndex * getItemWidth());
            currentTranslate = Math.min(0, Math.max(min, currentTranslate));
            track.style.transform = 'translateX(' + currentTranslate + 'px)';
        }, { passive: true });

        track.addEventListener('touchend', function (e) {
            if (!dragging) return;
            dragging     = false;
            var delta    = e.changedTouches[0].clientX - startX;
            var iw       = getItemWidth();
            if (delta < -iw / 4 && index < maxIndex) index++;
            else if (delta > iw / 4 && index > 0)    index--;
            prevTranslate = -index * getItemWidth();
            render();
            setTimeout(function () { userActive = false; startAuto(); }, 3000);
        });

        // Mouse drag
        track.addEventListener('mousedown', function (e) {
            e.preventDefault();
            dragging      = true;
            userActive    = true;
            startX        = e.pageX;
            prevTranslate = -index * getItemWidth();
            track.classList.add('no-transition');
            stopAuto();
        });

        window.addEventListener('mousemove', function (e) {
            if (!dragging) return;
            var delta        = e.pageX - startX;
            currentTranslate = prevTranslate + delta;
            var min          = -(maxIndex * getItemWidth());
            currentTranslate = Math.min(0, Math.max(min, currentTranslate));
            track.style.transform = 'translateX(' + currentTranslate + 'px)';
        });

        window.addEventListener('mouseup', function (e) {
            if (!dragging) return;
            dragging     = false;
            var delta    = e.pageX - startX;
            var iw       = getItemWidth();
            if (delta < -iw / 4 && index < maxIndex) index++;
            else if (delta > iw / 4 && index > 0)    index--;
            prevTranslate = -index * getItemWidth();
            render();
            setTimeout(function () { userActive = false; startAuto(); }, 3000);
        });

        // Resize
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function () {
                perView  = getPerView();
                maxIndex = Math.max(0, total - perView);
                index    = Math.min(index, maxIndex);
                prevTranslate = -index * getItemWidth();
                buildDots();
                render(false);
                if (isCatMobile()) { stopAuto(); } else { startAuto(); }
            }, 250);
        });

        // Init
        buildDots();
        render(false);
        if (!isCatMobile()) startAuto();
    }

    document.querySelectorAll('.cat-product-section').forEach(function (section) {
        initCatCarousel(section);
    });


    // BRAND SCROLL
    (function () {
    var track = document.getElementById('brandLogoTrack');
    if (!track) return;

    var outer       = track.parentElement;
    var scrollPos   = 0;
    var speed       = 0.6;
    var raf         = null;
    var paused      = false;
    var duplicated  = false;
    var MOBILE_BP   = 992;

    function isMobile() { return window.innerWidth < MOBILE_BP; }

    // Returns true if the original items already overflow the container
    // i.e. scrolling is actually needed
    function needsScroll() {
        return track.scrollWidth > outer.clientWidth;
    }

    function tick() {
        if (paused || isMobile()) { raf = requestAnimationFrame(tick); return; }

        scrollPos += speed;

        // Reset to 0 when we've scrolled through the original set
        // (duplicates make the second half identical, so it looks seamless)
        var halfway = track.scrollWidth / 2;
        if (scrollPos >= halfway) scrollPos = 0;

        track.style.transform = 'translateX(-' + scrollPos + 'px)';
        raf = requestAnimationFrame(tick);
    }

    function duplicateForLoop() {
        if (duplicated) return;          // never run twice
        duplicated = true;

        var items = Array.from(
            track.querySelectorAll('.brand-logo-item:not(.brand-next-you)')
        );
        var nextYou = track.querySelector('.brand-next-you');

        items.forEach(function (item) {
            var clone = item.cloneNode(true);
            clone.setAttribute('aria-hidden', 'true');
            track.insertBefore(clone, nextYou); // clones go before the end card
        });
    }

    function startDesktop() {
        if (!needsScroll()) return;    // items fit — stay still, no duplication
        duplicateForLoop();
        if (!raf) raf = requestAnimationFrame(tick);
    }

    function applyMobileLayout() {
        track.style.transform = '';
        scrollPos = 0;
    }

    outer.addEventListener('mouseenter', function () { paused = true; });
    outer.addEventListener('mouseleave', function () { paused = false; });

    document.addEventListener('visibilitychange', function () {
        paused = document.hidden;
    });

    var resizeTimer;
    window.addEventListener('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
            if (isMobile()) {
                applyMobileLayout();
                paused = true;
            } else {
                paused = false;
                startDesktop();
            }
        }, 200);
    });

    if (isMobile()) {
        applyMobileLayout();
    } else {
        startDesktop();
    }
})();



    // FEATURED PRODUCTS CAROUSEL
    const $featuredContainer = $('#featuredContainer');
    const $featuredCarousel = $('#featuredCarousel');

    if ($featuredContainer.length && $featuredCarousel.length) {
        const $featuredItems = $featuredCarousel.find('.carousel-product-item');
        const featuredTotal = $featuredItems.length;

        if (featuredTotal > 0) {
            let featuredPerView = getFeaturedPerView();
            let featuredIndex = 0;
            let featuredMaxIndex = Math.max(0, featuredTotal - featuredPerView);
            let featuredAutoInterval = null;
            let featuredUserActive = false;

            let featuredDragging = false;
            let featuredStartPos = 0;
            let featuredCurrentTranslate = 0;
            let featuredPrevTranslate = 0;

            function getFeaturedPerView() {
                const width = $(window).width();
                if (width < 576) return 1;
                if (width < 768) return 2;
                if (width < 992) return 3;
                return 4;
            }

            function getFeaturedItemWidth() {
                const itemWidth = $featuredItems.first().outerWidth();
                const gap = parseFloat($featuredCarousel.css('gap')) || 30;
                return itemWidth + gap;
            }

            function updateFeaturedCarousel(smooth) {
                smooth = smooth !== false;
                const offset = featuredIndex * getFeaturedItemWidth();
                if (smooth) {
                    $featuredCarousel.removeClass('no-transition');
                } else {
                    $featuredCarousel.addClass('no-transition');
                    setTimeout(function () { $featuredCarousel.removeClass('no-transition'); }, 50);
                }
                $featuredCarousel.css('transform', `translateX(-${offset}px)`);
            }

            function doFeaturedAutoScroll() {
                if (featuredUserActive) return;
                featuredIndex++;
                if (featuredIndex > featuredMaxIndex) featuredIndex = 0;
                updateFeaturedCarousel();
            }

            function startFeaturedAutoScroll() {
                stopFeaturedAutoScroll();
                featuredAutoInterval = setInterval(doFeaturedAutoScroll, 4000);
            }

            function stopFeaturedAutoScroll() {
                if (featuredAutoInterval) { clearInterval(featuredAutoInterval); featuredAutoInterval = null; }
            }

            function getFeaturedPositionX(event) {
                if (event.type.includes('mouse')) return event.pageX;
                return event.originalEvent.touches[0].clientX;
            }

            function handleFeaturedDragStart(event) {
                featuredDragging = true;
                featuredUserActive = true;
                featuredStartPos = getFeaturedPositionX(event);
                $featuredCarousel.removeClass('no-transition');
                stopFeaturedAutoScroll();
            }

            function handleFeaturedDragMove(event) {
                if (!featuredDragging) return;
                const currentPosition = getFeaturedPositionX(event);
                featuredCurrentTranslate = featuredPrevTranslate + currentPosition - featuredStartPos;
                const maxTranslate = 0;
                const minTranslate = -(featuredMaxIndex * getFeaturedItemWidth());
                if (featuredCurrentTranslate > maxTranslate) {
                    featuredCurrentTranslate = maxTranslate + (featuredCurrentTranslate - maxTranslate) * 0.3;
                } else if (featuredCurrentTranslate < minTranslate) {
                    featuredCurrentTranslate = minTranslate + (featuredCurrentTranslate - minTranslate) * 0.3;
                }
                $featuredCarousel.css('transform', `translateX(${featuredCurrentTranslate}px)`);
            }

            function handleFeaturedDragEnd() {
                if (!featuredDragging) return;
                featuredDragging = false;
                const movedBy = featuredCurrentTranslate - featuredPrevTranslate;
                const itemWidth = getFeaturedItemWidth();
                if (movedBy < -itemWidth / 4 && featuredIndex < featuredMaxIndex) featuredIndex += 1;
                else if (movedBy > itemWidth / 4 && featuredIndex > 0) featuredIndex -= 1;
                updateFeaturedCarousel();
                featuredPrevTranslate = -featuredIndex * itemWidth;
                setTimeout(function () { featuredUserActive = false; startFeaturedAutoScroll(); }, 5000);
            }

            $featuredCarousel.on('touchstart', function (e) { handleFeaturedDragStart(e); });
            $featuredCarousel.on('touchmove', function (e) { handleFeaturedDragMove(e); });
            $featuredCarousel.on('touchend', function () { handleFeaturedDragEnd(); });
            $featuredCarousel.on('mousedown', function (e) { e.preventDefault(); handleFeaturedDragStart(e); });
            $featuredCarousel.on('mousemove', function (e) { handleFeaturedDragMove(e); });
            $featuredCarousel.on('mouseup', function () { handleFeaturedDragEnd(); });
            $featuredCarousel.on('mouseleave', function () { if (featuredDragging) handleFeaturedDragEnd(); });

            $featuredContainer.on('mouseenter', function () { featuredUserActive = true; stopFeaturedAutoScroll(); });
            $featuredContainer.on('mouseleave', function () { featuredUserActive = false; startFeaturedAutoScroll(); });

            let featuredResizeTimeout;
            $(window).on('resize', function () {
                clearTimeout(featuredResizeTimeout);
                featuredResizeTimeout = setTimeout(function () {
                    const oldPerView = featuredPerView;
                    featuredPerView = getFeaturedPerView();
                    featuredMaxIndex = Math.max(0, featuredTotal - featuredPerView);
                    if (oldPerView !== featuredPerView) featuredIndex = Math.min(featuredIndex, featuredMaxIndex);
                    updateFeaturedCarousel(false);
                    featuredPrevTranslate = -featuredIndex * getFeaturedItemWidth();
                }, 250);
            });

            $(document).on('visibilitychange', function () {
                if (document.hidden) { stopFeaturedAutoScroll(); }
                else if (!featuredUserActive) { startFeaturedAutoScroll(); }
            });

            updateFeaturedCarousel(false);
            featuredPrevTranslate = 0;
            startFeaturedAutoScroll();
        }
    }


    // THEME CAROUSEL
    const $themeContainer = $('#themeCarouselContainer');
    const $themeCarousel  = $('#themeCarousel');

    if ($themeContainer.length && $themeCarousel.length) {
        const $themeItems = $themeCarousel.find('.carousel-theme-item');
        const themeTotal  = $themeItems.length;

        if (themeTotal > 0) {
            let themePerView    = 1;
            let themeIndex      = 0;
            let themeMaxIndex   = Math.max(0, themeTotal - themePerView);
            let themeAutoInterval = null;
            let themeUserActive = false;

            let themeDragging        = false;
            let themeStartPos        = 0;
            let themeCurrentTranslate = 0;
            let themePrevTranslate   = 0;

            function isThemeMobile() {
                return $(window).width() <= 991;
            }

            function getThemeItemWidth() {
                return $themeItems.first().outerWidth();
            }

            function generateThemeDots() {
                $('.theme-dots').remove();
                const dotCount = themeMaxIndex + 1;
                if (dotCount <= 1) return;
                let dotsHtml = '<div class="theme-dots">';
                for (let i = 0; i <= themeMaxIndex; i++) {
                    dotsHtml += `<span class="theme-dot ${i === 0 ? 'active' : ''}"></span>`;
                }
                dotsHtml += '</div>';
                $('.theme-section').append(dotsHtml);
                $('.theme-dot').on('click', function () {
                    themeIndex = $(this).index();
                    updateThemeCarousel();
                    updateThemeDots();
                });
            }

            function updateThemeDots() {
                $('.theme-dot').removeClass('active');
                $('.theme-dot').eq(themeIndex).addClass('active');
            }

            function updateThemeCarousel(smooth) {
                smooth = smooth !== false;
                const offset = themeIndex * getThemeItemWidth();
                if (smooth) {
                    $themeCarousel.removeClass('no-transition');
                } else {
                    $themeCarousel.addClass('no-transition');
                    setTimeout(function () { $themeCarousel.removeClass('no-transition'); }, 50);
                }
                $themeCarousel.css('transform', `translateX(-${offset}px)`);
                $('#themeScrollLeft').prop('disabled', themeIndex <= 0);
                $('#themeScrollRight').prop('disabled', themeIndex >= themeMaxIndex);
                updateThemeDots();
            }

            function doThemeAutoScroll() {
                if (themeUserActive) return;
                themeIndex++;
                if (themeIndex > themeMaxIndex) themeIndex = 0;
                updateThemeCarousel();
            }

            function startThemeAutoScroll() {
                if (isThemeMobile()) return;
                stopThemeAutoScroll();
                themeAutoInterval = setInterval(doThemeAutoScroll, 4000);
            }

            function stopThemeAutoScroll() {
                if (themeAutoInterval) { clearInterval(themeAutoInterval); themeAutoInterval = null; }
            }

            function getThemePositionX(event) {
                if (event.type.includes('mouse')) return event.pageX;
                return event.originalEvent.touches[0].clientX;
            }

            function handleThemeDragStart(event) {
                themeDragging   = true;
                themeUserActive = true;
                themeStartPos   = getThemePositionX(event);
                $themeCarousel.removeClass('no-transition');
                stopThemeAutoScroll();
            }

            function handleThemeDragMove(event) {
                if (!themeDragging) return;
                const currentPosition = getThemePositionX(event);
                themeCurrentTranslate = themePrevTranslate + currentPosition - themeStartPos;
                const maxTranslate = 0;
                const minTranslate = -(themeMaxIndex * getThemeItemWidth());
                if (themeCurrentTranslate > maxTranslate) {
                    themeCurrentTranslate = maxTranslate + (themeCurrentTranslate - maxTranslate) * 0.3;
                } else if (themeCurrentTranslate < minTranslate) {
                    themeCurrentTranslate = minTranslate + (themeCurrentTranslate - minTranslate) * 0.3;
                }
                $themeCarousel.css('transform', `translateX(${themeCurrentTranslate}px)`);
            }

            function handleThemeDragEnd() {
                if (!themeDragging) return;
                themeDragging = false;
                const movedBy   = themeCurrentTranslate - themePrevTranslate;
                const itemWidth = getThemeItemWidth();
                if (movedBy < -itemWidth / 4 && themeIndex < themeMaxIndex) themeIndex += 1;
                else if (movedBy > itemWidth / 4 && themeIndex > 0) themeIndex -= 1;
                updateThemeCarousel();
                themePrevTranslate = -themeIndex * itemWidth;
                setTimeout(function () {
                    themeUserActive = false;
                    if (!isThemeMobile()) startThemeAutoScroll();
                }, 5000);
            }

            $themeCarousel.on('touchstart', function (e) { handleThemeDragStart(e); });
            $themeCarousel.on('touchmove',  function (e) { handleThemeDragMove(e); });
            $themeCarousel.on('touchend',   function ()  { handleThemeDragEnd(); });
            $themeCarousel.on('mousedown',  function (e) { e.preventDefault(); handleThemeDragStart(e); });
            $themeCarousel.on('mousemove',  function (e) { handleThemeDragMove(e); });
            $themeCarousel.on('mouseup',    function ()  { handleThemeDragEnd(); });
            $themeCarousel.on('mouseleave', function ()  { if (themeDragging) handleThemeDragEnd(); });

            $themeContainer.on('mouseenter', function () {
                if (!isThemeMobile()) { themeUserActive = true; stopThemeAutoScroll(); }
            });
            $themeContainer.on('mouseleave', function () {
                if (!isThemeMobile()) { themeUserActive = false; startThemeAutoScroll(); }
            });

            $('#themeScrollLeft').on('click', function () {
                themeUserActive = true;
                if (themeIndex > 0) {
                    themeIndex--;
                    updateThemeCarousel();
                    themePrevTranslate = -themeIndex * getThemeItemWidth();
                }
                setTimeout(function () {
                    themeUserActive = false;
                    if (!isThemeMobile()) startThemeAutoScroll();
                }, 5000);
            });

            $('#themeScrollRight').on('click', function () {
                themeUserActive = true;
                if (themeIndex < themeMaxIndex) {
                    themeIndex++;
                    updateThemeCarousel();
                    themePrevTranslate = -themeIndex * getThemeItemWidth();
                }
                setTimeout(function () {
                    themeUserActive = false;
                    if (!isThemeMobile()) startThemeAutoScroll();
                }, 5000);
            });

            $(document).on('keydown', function (e) {
                if (!$themeContainer.is(':hover')) return;
                if (e.key === 'ArrowLeft' && themeIndex > 0) {
                    themeUserActive = true;
                    themeIndex--;
                    updateThemeCarousel();
                    setTimeout(function () { themeUserActive = false; }, 5000);
                } else if (e.key === 'ArrowRight' && themeIndex < themeMaxIndex) {
                    themeUserActive = true;
                    themeIndex++;
                    updateThemeCarousel();
                    setTimeout(function () { themeUserActive = false; }, 5000);
                }
            });

            let themeResizeTimeout;
            $(window).on('resize', function () {
                clearTimeout(themeResizeTimeout);
                themeResizeTimeout = setTimeout(function () {
                    themeMaxIndex = Math.max(0, themeTotal - themePerView);
                    themeIndex    = Math.min(themeIndex, themeMaxIndex);
                    updateThemeCarousel(false);
                    themePrevTranslate = -themeIndex * getThemeItemWidth();
                    generateThemeDots();
                    updateThemeDots();
                    if (isThemeMobile()) { stopThemeAutoScroll(); } else { startThemeAutoScroll(); }
                }, 250);
            });

            $(document).on('visibilitychange', function () {
                if (document.hidden) { stopThemeAutoScroll(); }
                else if (!themeUserActive && !isThemeMobile()) { startThemeAutoScroll(); }
            });

            updateThemeCarousel(false);
            themePrevTranslate = 0;
            generateThemeDots();
            startThemeAutoScroll();
        }
    }

    // TESTIMONIAL SMOOTH SCROLL
    (function () {
        var track = document.getElementById('testimonialTrack');
        if (!track) return;

        var outer      = track.parentElement;
        var scrollPos  = 0;
        var speed      = 0.45;
        var raf        = null;
        var paused     = false;
        var duplicated = false;

        function needsScroll() {
            return track.scrollWidth > outer.clientWidth;
        }

        function tick() {
            if (!paused) {
                scrollPos += speed;
                var halfway = track.scrollWidth / 2;
                if (scrollPos >= halfway) scrollPos = 0;
                track.style.transform = 'translateX(-' + scrollPos + 'px)';
            }
            raf = requestAnimationFrame(tick);
        }

        function duplicateForLoop() {
            if (duplicated) return;
            duplicated = true;
            var cards = Array.from(track.querySelectorAll('.testimonial-card'));
            cards.forEach(function (card) {
                var clone = card.cloneNode(true);
                clone.setAttribute('aria-hidden', 'true');
                track.appendChild(clone);
            });
        }

        function start() {
            if (!needsScroll()) return;
            duplicateForLoop();
            if (!raf) raf = requestAnimationFrame(tick);
        }

        // Pause on hover (desktop)
        outer.addEventListener('mouseenter', function () { paused = true; });
        outer.addEventListener('mouseleave', function () { paused = false; });

        // Pause while user is touching (mobile)
        outer.addEventListener('touchstart', function () { paused = true; }, { passive: true });
        outer.addEventListener('touchend', function () {
            setTimeout(function () { paused = false; }, 2500);
        }, { passive: true });

        document.addEventListener('visibilitychange', function () {
            paused = document.hidden;
        });

        var resizeTimer;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function () {
                // keep continuous scroll after resize
                if (!duplicated && needsScroll()) {
                    duplicateForLoop();
                }
            }, 200);
        });

        // Always start continuous scroll
        start();
    })();

});

</script>




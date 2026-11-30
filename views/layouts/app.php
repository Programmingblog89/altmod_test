<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $settings['site_name'] ?? 'Altmod' ?></title>
    <?php if (isset($og)): ?>
        <!-- Open Graph (Facebook, WhatsApp, LinkedIn, Instagram) -->
        <meta property="og:type"        content="<?= htmlspecialchars($og['type']) ?>">
        <meta property="og:title"       content="<?= htmlspecialchars($og['title']) ?>">
        <meta property="og:description" content="<?= htmlspecialchars($og['description']) ?>">
        <meta property="og:image"       content="<?= htmlspecialchars($og['image']) ?>">
        <meta property="og:image:width"  content="800">
        <meta property="og:image:height" content="800">
        <meta property="og:url"         content="<?= htmlspecialchars($og['url']) ?>">
        <meta property="og:site_name"   content="AltMod">

        <!-- Product-specific OG (used by FB/Instagram shopping crawlers) -->
        <meta property="product:price:amount"   content="<?= htmlspecialchars($og['price']) ?>">
        <meta property="product:price:currency" content="<?= htmlspecialchars($og['currency']) ?>">
        <meta property="product:availability"   content="<?= htmlspecialchars($og['availability']) ?>">

        <!-- Twitter Card -->
        <meta name="twitter:card"        content="summary_large_image">
        <meta name="twitter:title"       content="<?= htmlspecialchars($og['title']) ?>">
        <meta name="twitter:description" content="<?= htmlspecialchars($og['description']) ?>">
        <meta name="twitter:image"       content="<?= htmlspecialchars($og['image']) ?>">
    <?php else: ?>
        <!-- Default sitewide OG tags for non-product pages -->
        <meta property="og:type"  content="website">
        <meta property="og:title" content="AltMod — Fashion & Design">
        <meta property="og:image" content="<?= BASE_URL ?>/public/images/logo-og.jpg">
        <meta property="og:url"   content="<?= BASE_URL . $_SERVER['REQUEST_URI'] ?>">
    <?php endif; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <?php if (!empty($pageCss)): ?>
        <?php foreach ($pageCss as $css): ?>
            <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/<?= htmlspecialchars($css) ?>.css?v=4.7">
        <?php endforeach; ?>
    <?php endif; ?>

</head>
<body>
    <div class="page-wrapper">

    <?php $isDesigner = isset($_SESSION['designer_id']); ?>

    <header class="main-header">
        <div class="py-3">
            <div class="row align-items-center g-3">

                <!-- Logo -->
                <div class="col-lg-2 col-6">
                    <a href="<?= BASE_URL ?>/" class="logo-text text-decoration-none">
                       <img src="<?= BASE_URL ?>/public/images/settings/<?= $settings['site_logo'] ?? 'logo.png' ?>" class="img-fluid" alt="">
                    </a>
                </div>

                <!-- Search — hidden for designers -->
                <?php if (!$isDesigner): ?>
                <div class="col-lg-4 col-12 order-lg-1 order-3">
                    <div class="search-box">
                        <form action="<?= BASE_URL ?>/product" method="GET">
                            <input type="search" name="search" class="form-control" placeholder="Search for products..." value="<?= $_GET['search'] ?? '' ?>">
                            <div class="search-icons">
                                <button type="submit" style="background: none; border: none; cursor: pointer;">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Right nav — only for guests and regular users, completely hidden for designers -->
                <?php if (!$isDesigner): ?>
                <div class="col-lg-6 col-6 order-lg-2 order-2">
                    <div class="d-flex align-items-center justify-content-end">
                        <nav class="navbar navbar-expand-lg p-0 me-3 d-none d-lg-block">
                            <div class="navbar-collapse">
                                <ul class="navbar-nav">
                                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/customize-now">Customize Now</a></li>
                                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/product">Products</a></li>
                                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/new-drop">New drop</a></li>
                                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/contact-us">Contact</a></li>

                                    <?php if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'user'): ?>
                                        <li class="nav-item dropdown">
                                            <a class="nav-link _dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                                <i class="bi bi-person-circle"></i> Hi, <?= htmlspecialchars(explode(' ', trim($_SESSION['name']))[0]) ?>
                                            </a>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/user/dashboard"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/user/orders"><i class="bi bi-box-seam me-2"></i>My Orders</a></li>
                                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/user/profile"><i class="bi bi-person me-2"></i>Profile</a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/logout"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                                            </ul>
                                        </li>
                                    <?php else: ?>
                                        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/login">Login</a></li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </nav>

                        <div class="d-flex align-items-center gap-3 wishlist-cart">
                            <a href="<?= BASE_URL ?>/user/wishlist" class="position-relative icon-btn <?= (strpos($_SERVER['REQUEST_URI'], '/user/wishlist') !== false) ? 'active' : '' ?>">
                                <i class="bi bi-heart"></i>
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <span class="badge-custom badge bg-danger position-absolute top-0 start-100 translate-middle rounded-pill"
                                          id="wishlistCount" style="display:none;">0</span>
                                <?php endif; ?>
                            </a>
                            <a href="<?= BASE_URL ?>/user/cart" class="position-relative icon-btn <?= (strpos($_SERVER['REQUEST_URI'], '/user/cart') !== false) ? 'active' : '' ?>">
                                <i class="bi bi-bag"></i>
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <span class="badge-custom badge bg-danger position-absolute top-0 start-100 translate-middle rounded-pill"
                                          id="cartCount" style="display:none;">0</span>
                                <?php endif; ?>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endif; // !$isDesigner ?>

            </div>
        </div>
    </header>

    <main class="_py-4 main-content-mobile">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="container">
                <div class="alert alert-danger alert-dismissible fade show alert-custom-danger">
                    <?= htmlspecialchars($_SESSION['error']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="container">
                <div class="alert alert-success alert-dismissible fade show alert-custom-success">
                    <?= htmlspecialchars($_SESSION['success']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?= $content ?? '' ?>
    </main>

    <?php if (!$isDesigner): ?>
    <!-- Mobile Bottom Navigation -->
    <nav class="mobile-bottom-nav d-lg-none">
        <a href="<?= BASE_URL ?>/" class="nav-item <?= ($_SERVER['REQUEST_URI'] === '/' ||
            $_SERVER['REQUEST_URI'] === '/index.php' ||
            $_SERVER['REQUEST_URI'] === '/altmod' ||
            $_SERVER['REQUEST_URI'] === '/altmod/' ||
            $_SERVER['REQUEST_URI'] === '/altmod/index.php') ? 'active' : '' ?>">
            <i class="bi bi-house-door"></i>
        </a>
        <a href="<?= BASE_URL ?>/product" class="nav-item <?= (strpos($_SERVER['REQUEST_URI'], '/product') !== false) ? 'active' : '' ?>">
            <i class="bi bi-grid"></i>
        </a>
        <a href="<?= BASE_URL ?>/new-drop" class="nav-item <?= (strpos($_SERVER['REQUEST_URI'], '/new-drop') !== false) ? 'active' : '' ?>">
            <i class="bi bi-stars"></i>
        </a>
        <a href="<?= BASE_URL ?>/customize-now" class="nav-item <?= (strpos($_SERVER['REQUEST_URI'], '/customize-now') !== false) ? 'active' : '' ?>">
            <i class="bi bi-scissors"></i>
        </a>
        <a href="<?php
            if ($isDesigner):
                echo BASE_URL . '/designer/dashboard';
            elseif (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'user'):
                echo BASE_URL . '/user/dashboard';
            else:
                echo BASE_URL . '/login';
            endif;
        ?>" class="nav-item <?= (strpos($_SERVER['REQUEST_URI'], '/user/') !== false || strpos($_SERVER['REQUEST_URI'], '/designer/') !== false || strpos($_SERVER['REQUEST_URI'], '/login') !== false) ? 'active' : '' ?>">
            <i class="bi bi-person"></i>
        </a>
    </nav>

    <!-- Footer -->
    <footer class="footer-section">
        <div class="container">
            <div class="row g-5 mb-5">
                
                <div class="col-lg-4 col-md-6">
                    <h6 class="footer-title">CORPORATE INFO</h6>
                    <a href="<?= BASE_URL ?>/designer/register" class="footer-link">Career at altMod</a>
                    <a href="<?= BASE_URL ?>/designer/login" class="footer-link">Designer Sign In</a>
                    <a href="<?= BASE_URL ?>/our-story" class="footer-link">Our Story</a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h6 class="footer-title">HELP</h6>
                    <a href="<?= BASE_URL ?>/privacy-policy" class="footer-link">Privacy Policy</a>
                    <a href="<?= BASE_URL ?>/terms-conditions" class="footer-link">Terms & Conditions</a>
                    <a href="<?= BASE_URL ?>/shipping-delivery-policy" class="footer-link">Shipping & Delivery Policy</a>
                    <a href="<?= BASE_URL ?>/return-refund-policy" class="footer-link">Return & Refund Policy</a>
                    <a href="<?= BASE_URL ?>/custom-order-policy" class="footer-link">Custom Order Policy</a>
                    <a href="<?= BASE_URL ?>/contact-us" class="footer-link">Contact Us</a>
                    <a href="<?= BASE_URL ?>/about-us" class="footer-link">About Us</a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <p class="mb-3 signup-p">Sign up a Designer to be a member of the Altmod Family</p>
                    <a href="<?= BASE_URL ?>/designer/register" class="btn-view-all d-inline-block">JOIN US <i class="bi bi-arrow-right ms-2"></i></a>
                </div>
            </div>
            <hr class="border-dark">
            <div class="d-flex justify-content-center gap-3 py-4">
                <a href="https://www.instagram.com/altmod.IN" target="_blank" class="social-icon"><i class="bi bi-instagram"></i></a>
                <a href="#" target="_blank" class="social-icon"><i class="bi bi-youtube"></i></a>
                <a href="#" target="_blank" class="social-icon"><i class="bi bi-twitter-x"></i></a>
                <a href="https://www.facebook.com/profile.php?id=61566567423468" target="_blank" class="social-icon"><i class="fab fa-facebook-f"></i></a>
            </div>
            <div class="text-center text-dark pb-3">
                <small>The content of this site is copyright-protected and is the property of Altmod Pvt. Ltd.</small>
                <div class="mt-3">
                    <img src="<?= BASE_URL ?>/public/images/settings/<?= $settings['site_logo'] ?? 'logo.png' ?>" class="img-fluid" width="180">
                </div>
            </div>
        </div>
    </footer>
    <?php endif; ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="<?= BASE_URL ?>/public/js/script.js"></script>
    <script src="<?= BASE_URL ?>/public/js/filter.js"></script>

    <script>
    var BASE_URL     = '<?= BASE_URL ?>';
    var IS_LOGGED_IN = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;

    toastr.options = {
        "closeButton":   true,
        "progressBar":   true,
        "positionClass": "toast-top-right",
        "timeOut":       "3000"
    };

    /* ══════════════════════════════════════════════════════════════════
       NAVBAR BADGE HELPER
       Uses your existing routes:
         GET /user/cart/count     → { count: N }
         GET /user/wishlist/count → { count: N }
    ══════════════════════════════════════════════════════════════════ */
    function setBadge($badge, count) {
        if (count > 0) {
            $badge.text(count > 99 ? '99+' : count).show();
        } else {
            $badge.hide();
        }
    }

    function updateCartCount() {
        if (!IS_LOGGED_IN) return;
        $.getJSON(BASE_URL + '/user/cart/count', function (res) {
            setBadge($('#cartCount'), parseInt(res.count) || 0);
        });
    }

    function updateWishlistCount() {
        if (!IS_LOGGED_IN) return;
        $.getJSON(BASE_URL + '/user/wishlist/count', function (res) {
            setBadge($('#wishlistCount'), parseInt(res.count) || 0);
        });
    }

    /* Call both on every page load */
    function updateNavbarCounts() {
        updateCartCount();
        updateWishlistCount();
    }

    /* ══════════════════════════════════════════════════════════════════
       STICKY HEADER
    ══════════════════════════════════════════════════════════════════ */
    $(function () {
        var $header      = $('.main-header');
        var headerHeight = $header.outerHeight();
        var $searchCol   = $('.search-box').closest('.col-lg-4');
        var isMobile     = window.matchMedia("(max-width: 991px)").matches;

        $(window).on('scroll', function () {
            if ($(this).scrollTop() > 50) {
                $header.css({ position:'fixed', top:0, left:0, right:0, width:'100%', zIndex:1000, boxShadow:'0 2px 10px rgba(0,0,0,0.1)' });
                $('body').css('padding-top', headerHeight + 'px');
                if (isMobile) $searchCol.slideUp(200);
            } else {
                $header.css({ position:'relative', boxShadow:'0 2px 10px rgba(0,0,0,0.1)' });
                $('body').css('padding-top', '0');
                if (isMobile) $searchCol.slideDown(200);
            }
        });
    });

    /* ══════════════════════════════════════════════════════════════════
       DOCUMENT READY
    ══════════════════════════════════════════════════════════════════ */
    $(document).ready(function () {

        /* Load counts on every page load */
        updateNavbarCounts();

        if (sessionStorage.getItem('cart_just_added')) {
            sessionStorage.removeItem('cart_just_added');
            toastr.success('Product added to cart successfully!');
            updateCartCount();
        }
        if (sessionStorage.getItem('wishlist_just_added')) {
            sessionStorage.removeItem('wishlist_just_added');
            toastr.success('Product added to wishlist successfully!');
            updateWishlistCount();
        }

        /* ══════════════════════════════════════════════════════════════
           WISHLIST BUTTON — single delegated click handler
        ══════════════════════════════════════════════════════════════ */
        $(document).on('click', '.wishlist-btn', function (e) {
            e.preventDefault();
            e.stopPropagation();

            var $btn        = $(this);
            var productId   = parseInt($btn.data('product-id'));
            var productSlug = $btn.data('product-slug') || '';

            if (!productId || isNaN(productId)) {
                console.error('Wishlist: missing product-id on button', $btn[0]);
                toastr.error('Product ID missing. Please refresh the page.');
                return;
            }

            var redirectBack = productSlug
                ? (BASE_URL + '/product/' + productSlug)
                : window.location.href;

            if (!IS_LOGGED_IN) {
                try {
                    sessionStorage.setItem('wishlist_intent', JSON.stringify({
                        product_id:    productId,
                        redirect_back: redirectBack
                    }));
                } catch (err) {
                    console.error('sessionStorage error:', err);
                }
                toastr.info('Please login first to add items to wishlist');
                setTimeout(function () { window.location.href = BASE_URL + '/login'; }, 1500);
                return;
            }

            var $icon = $btn.find('i');
            if ($icon.hasClass('bi-heart-fill')) {
                toastr.info('To remove from wishlist, please visit your wishlist page');
                return;
            }

            var origHtml = $btn.html();
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

            $.ajax({
                url:      BASE_URL + '/user/wishlist/add',
                method:   'POST',
                data:     { product_id: productId },
                dataType: 'json',
                success: function (res) {
                    if (res.success) {
                        $btn.html('<i class="bi bi-heart-fill" style="color:#eb2627"></i>');
                        toastr.success(res.message || 'Added to wishlist!');
                        // Use count from response if present, else re-fetch
                        if (res.wishlist_count !== undefined) {
                            setBadge($('#wishlistCount'), parseInt(res.wishlist_count));
                        } else {
                            updateWishlistCount();
                        }
                    } else if (res.already_in_wishlist) {
                        $btn.html('<i class="bi bi-heart-fill" style="color:#eb2627"></i>');
                        toastr.info(res.message || 'Already in your wishlist');
                        if (res.wishlist_count !== undefined) {
                            setBadge($('#wishlistCount'), parseInt(res.wishlist_count));
                        }
                    } else {
                        $btn.html(origHtml);
                        toastr.error(res.message || 'Failed to add to wishlist');
                    }
                },
                error: function (xhr) {
                    $btn.html(origHtml);
                    console.error('Wishlist AJAX error — status:', xhr.status, 'response:', xhr.responseText);
                    toastr.error('Failed to add to wishlist. Please try again.');
                },
                complete: function () {
                    $btn.prop('disabled', false);
                }
            });
        });


        
    // ALTMOD × ISIRA BANNER — full width slides
    (function () {
        var outer = document.getElementById('isiraBannerOuter');
        var track = document.getElementById('isiraBannerTrack');
        var prev  = document.getElementById('isiraBannerPrev');
        var next  = document.getElementById('isiraBannerNext');
        if (!outer || !track) return;

        var items = track.querySelectorAll('.isira-banner-item');
        if (items.length < 2) {
            if (prev) prev.style.display = 'none';
            if (next) next.style.display = 'none';
            return;
        }

        var index = 0;
        var MOBILE_BP = 992;

        function isMobile() {
            return window.innerWidth < MOBILE_BP;
        }

        function getStep() {
            return outer.clientWidth || window.innerWidth;
        }

        function maxIndex() {
            return Math.max(0, items.length - 1);
        }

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

        if (prev) {
            prev.addEventListener('click', function () {
                if (isMobile()) return;
                index = Math.max(0, index - 1);
                update();
            });
        }
        if (next) {
            next.addEventListener('click', function () {
                if (isMobile()) return;
                index = Math.min(maxIndex(), index + 1);
                update();
            });
        }

        var resizeTimer;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function () {
                if (isMobile()) {
                    track.classList.add('no-transition');
                    track.style.transform = '';
                    setTimeout(function () { track.classList.remove('no-transition'); }, 50);
                } else {
                    update();
                }
            }, 150);
        });

        update();
    })();



    }); // end document.ready
    </script>

</div>
</body>
</html>
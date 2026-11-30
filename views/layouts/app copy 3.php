<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $settings['site_name'] ?? 'altMod' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/product.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

</head>
<body>
    <div class="page-wrapper">
    <header class="main-header">
        <div class="py-3">
            <div class="row align-items-center g-3">
                <div class="col-lg-2 col-6">
                    <a href="<?= BASE_URL ?>/" class="logo-text text-decoration-none">
                       <img src="<?= BASE_URL ?>/public/images/settings/<?= $settings['site_logo'] ?? 'logo.png' ?>" class="img-fluid" alt="">
                    </a>
                </div>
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
                <div class="col-lg-6 col-6 order-lg-2 order-2">
                    <div class="d-flex align-items-center justify-content-end">
                        <nav class="navbar navbar-expand-lg p-0 me-3 d-none d-lg-block">
                            <div class="navbar-collapse">
                                <ul class="navbar-nav">
                                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/our-story">Our story</a></li>
                                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/product">Products</a></li>
                                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/new-drop">New drop</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
                                    
                                    <?php if (isset($_SESSION['designer_id'])): ?>
                                        <!-- DESIGNER MENU -->
                                        <li class="nav-item dropdown">
                                            <a class="nav-link dropdown-toggle" href="#" id="designerDropdown" role="button" data-bs-toggle="dropdown">
                                                <i class="bi bi-palette"></i> <?= htmlspecialchars($_SESSION['designer_name']) ?>
                                            </a>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/designer/dashboard"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/designer/products"><i class="bi bi-box-seam"></i> My Products</a></li>
                                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/designer/profile"><i class="bi bi-person"></i> Profile</a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/designer/logout"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                                            </ul>
                                        </li>
                                    <?php elseif (isset($_SESSION['user_id']) && $_SESSION['role'] === 'user'): ?>
                                        <!-- USER MENU -->
                                        <li class="nav-item dropdown">
                                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                                <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['name']) ?>
                                            </a>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/user/dashboard"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/user/orders"><i class="bi bi-box-seam"></i> My Orders</a></li>
                                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/user/profile"><i class="bi bi-person"></i> Profile</a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/logout"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                                            </ul>
                                        </li>
                                    <?php else: ?>
                                        <!-- NOT LOGGED IN -->
                                        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/login">Login</a></li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </nav>
                        <div class="d-flex align-items-center gap-3 wishlist-cart">
                            <a href="<?= BASE_URL ?>/user/wishlist" class="position-relative icon-btn <?= (strpos($_SERVER['REQUEST_URI'], '/user/wishlist') !== false) ? 'active' : '' ?>">
                                <i class="bi bi-heart"></i>
                            </a>

                            <a href="<?= BASE_URL ?>/user/cart" class="position-relative icon-btn <?= (strpos($_SERVER['REQUEST_URI'], '/user/cart') !== false) ? 'active' : '' ?>">
                                <i class="bi bi-bag"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="_py-4 main-content-mobile">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="container">
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= htmlspecialchars($_SESSION['error']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="container">
                <div class="alert alert-success alert-dismissible fade show">
                    <?= htmlspecialchars($_SESSION['success']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?= $content ?? '' ?>
    </main>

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
        <a href="<?= BASE_URL ?>/our-story" class="nav-item <?= (strpos($_SERVER['REQUEST_URI'], '/our-story') !== false) ? 'active' : '' ?>">
            <i class="bi bi-lightbulb"></i>
        </a>
        <a href="<?php 
            if (isset($_SESSION['designer_id'])): 
                echo BASE_URL . '/designer/dashboard';
            elseif (isset($_SESSION['user_id']) && $_SESSION['role'] === 'user'): 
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
                <div class="col-lg-3 col-md-6">
                    <h6 class="footer-title">SHOP</h6>
                    <a href="#" class="footer-link">Customize Now</a>
                    <a href="#" class="footer-link">Men</a>
                    <a href="#" class="footer-link">Women</a>
                    <a href="#" class="footer-link">Kids</a>
                    <a href="#" class="footer-link">Accessories</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="footer-title">CORPORATE INFO</h6>
                    <a href="<?= BASE_URL ?>/designer/register" class="footer-link">Career at altMod</a>
                    <a href="<?= BASE_URL ?>/designer/login" class="footer-link">Designer Sign In</a>
                    <a href="<?= BASE_URL ?>/our-story" class="footer-link">Our Story</a>
                    <a href="#" class="footer-link">Designer Terms</a>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <h6 class="footer-title">HELP</h6>
                    <a href="#" class="footer-link">Customer Service</a>
                    <a href="#" class="footer-link">My Altmod</a>
                    <a href="#" class="footer-link">Legal & Privacy</a>
                    <a href="#" class="footer-link">Contact</a>
                    <a href="#" class="footer-link">Report a scam</a>
                    <a href="#" class="footer-link">Cookie Notice</a>
                    <a href="#" class="footer-link">Cookie Setting</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <p class="mb-3 signup-p">Sign up a Designer to be a member of the Altmod Family</p>
                    <a href="#" class="btn-view-all d-inline-block">Sign Up <i class="bi bi-arrow-right ms-2"></i></a>
                </div>
            </div>
            <hr class="border-dark">
            <div class="d-flex justify-content-center gap-3 py-4">
                <a href="#" class="social-icon">
                    <i class="bi bi-instagram"></i>
                </a>
                <a href="#" class="social-icon">
                    <i class="bi bi-youtube"></i>
                </a>
                <a href="#" class="social-icon">
                    <i class="bi bi-twitter-x"></i>
                </a>
                <a href="#" class="social-icon">
                    <i class="fab fa-facebook-f"></i>
                </a>
            </div>
            <div class="text-center text-dark pb-3">
                <small>The content of this site is copyright-protected and is the property of Altmod Pvt. Ltd.</small>
                <div class="mt-3">
                    <img src="<?= BASE_URL ?>/public/images/settings/<?= $settings['site_logo'] ?? 'logo.png' ?>" class="img-fluid" width="180">
                </div>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    
    <script src="<?= BASE_URL ?>/public/js/script.js"></script>
    <script src="<?= BASE_URL ?>/public/js/filter.js"></script>

    
    <script>
    var BASE_URL  = '<?= BASE_URL ?>';
    var IS_LOGGED_IN = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;

    toastr.options = {
        "closeButton":   true,
        "progressBar":   true,
        "positionClass": "toast-top-right",
        "timeOut":       "3000"
    };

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

                $header.css({
                    position:'fixed',
                    top:0,
                    left:0,
                    right:0,
                    width:'100%',
                    zIndex:1000,
                    boxShadow:'0 2px 10px rgba(0,0,0,0.1)'
                });

                $('body').css('padding-top', headerHeight + 'px');

                if (isMobile) {
                    $searchCol.slideUp(200); 
                }

            } else {

                $header.css({
                    position:'relative',
                    boxShadow:'0 2px 10px rgba(0,0,0,0.1)'
                });

                $('body').css('padding-top', '0');

                if (isMobile) {
                    $searchCol.slideDown(200);
                }
            }
        });
    });

    /* ══════════════════════════════════════════════════════════════════
       DOCUMENT READY
    ══════════════════════════════════════════════════════════════════ */
    $(document).ready(function () {

        /* ── Show toasts after intent auto-add redirects ── */
        if (sessionStorage.getItem('cart_just_added')) {
            sessionStorage.removeItem('cart_just_added');
            toastr.success('Product added to cart successfully!');
        }
        if (sessionStorage.getItem('wishlist_just_added')) {
            sessionStorage.removeItem('wishlist_just_added');
            toastr.success('Product added to wishlist successfully!');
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

            /* ── Validate product ID ── */
            if (!productId || isNaN(productId)) {
                console.error('Wishlist: missing product-id on button', $btn[0]);
                toastr.error('Product ID missing. Please refresh the page.');
                return;
            }

            var redirectBack = productSlug
                ? (BASE_URL + '/product/' + productSlug)
                : window.location.href;

            /* ── Not logged in — save intent ── */
            if (!IS_LOGGED_IN) {
                try {
                    sessionStorage.setItem('wishlist_intent', JSON.stringify({
                        product_id:    productId,
                        redirect_back: redirectBack
                    }));
                    console.log('Wishlist intent saved:', productId, redirectBack);
                } catch (err) {
                    console.error('sessionStorage error:', err);
                }
                toastr.info('Please login first to add items to wishlist');
                setTimeout(function () {
                    window.location.href = BASE_URL + '/login';
                }, 1500);
                return;
            }

            /* ── Already wishlisted ── */
            var $icon = $btn.find('i');
            if ($icon.hasClass('bi-heart-fill')) {
                toastr.info('To remove from wishlist, please visit your wishlist page');
                return;
            }

            /* ── Add to wishlist ── */
            var origHtml = $btn.html();
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

            console.log('Wishlist AJAX — product_id:', productId, 'url:', BASE_URL + '/user/wishlist/add');

            $.ajax({
                url:      BASE_URL + '/user/wishlist/add',
                method:   'POST',
                data:     { product_id: productId },
                dataType: 'json',
                success: function (res) {
                    console.log('Wishlist response:', res);
                    if (res.success) {
                        $btn.html('<i class="bi bi-heart-fill" style="color:#eb2627"></i>');
                        toastr.success(res.message || 'Added to wishlist!');
                        if (res.wishlist_count !== undefined) {
                            $('.wishlist-count').text(res.wishlist_count);
                        }
                    } else if (res.already_in_wishlist) {
                        $btn.html('<i class="bi bi-heart-fill" style="color:#eb2627"></i>');
                        toastr.info(res.message || 'Already in your wishlist');
                        if (res.wishlist_count !== undefined) {
                            $('.wishlist-count').text(res.wishlist_count);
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

    }); // end document.ready
    </script>
    


</div>
</body>
</html>
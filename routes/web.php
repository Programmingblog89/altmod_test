<?php

// Home
$router->get('/', 'HomeController@index');

// User Routes
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/register', 'AuthController@showRegister');
$router->post('/register', 'AuthController@register');

$router->get('/auth/google/callback', 'AuthController@googleCallback');
$router->get('/logout', 'AuthController@logout');


$router->get('/product', 'ProductController@index');
$router->get('/new-drop', 'DropController@index');
$router->get('/product/{slug}', 'ProductController@show');
$router->get('/our-story', 'HomeController@ourStory');
$router->get('/privacy-policy', 'HomeController@privacyPolicy');
$router->get('/terms-conditions', 'HomeController@termsConditions');
$router->get('/shipping-delivery-policy', 'HomeController@shippingPolicy');
$router->get('/return-refund-policy', 'HomeController@returnPolicy');
$router->get('/custom-order-policy', 'HomeController@customOrderPolicy');
$router->get('/about-us', 'HomeController@aboutUs');
$router->get('/accessories', 'HomeController@accessories');

$router->get('/contact-us', 'ContactController@index');
$router->post('/contact-us/submit', 'ContactController@submit');

$router->get('/label', 'BrandController@index');
$router->get('/label/{slug}', 'BrandController@profile');

//Customization request by user
$router->get('/customize-now', 'CustomDesignController@index');
$router->post('/custom-design/submit', 'CustomDesignController@submit');

// Designer Routes
$router->get('/designer/login', 'DesignerAuthController@showLogin');
$router->post('/designer/login', 'DesignerAuthController@login');
$router->get('/designer/register', 'DesignerController@showRegistration');
$router->post('/designer/register', 'DesignerController@register');
$router->get('/designer/status', 'DesignerController@showStatus');
$router->post('/designer/check-status', 'DesignerController@checkStatus');

// Designer Dashboard
$router->get('/designer/dashboard', 'DesignerAuthController@dashboard');
$router->get('/designer/profile', 'DesignerAuthController@profile');
$router->post('/designer/profile/update', 'DesignerController@updateProfile');
$router->post('/designer/profile/change-password', 'DesignerController@changePassword');
$router->get('/designer/logout', 'DesignerAuthController@logout');

// DESIGNER ONBOARDING
$router->get('/designer/onboarding', 'DesignerOnboardingController@index');
$router->get('/designer/onboarding/business', 'DesignerOnboardingController@showBusiness');
$router->post('/designer/onboarding/business/save', 'DesignerOnboardingController@saveBusiness');
$router->get('/designer/onboarding/bank', 'DesignerOnboardingController@showBank');
$router->post('/designer/onboarding/bank/save', 'DesignerOnboardingController@saveBank');
$router->get('/designer/onboarding/shipping', 'DesignerOnboardingController@showShipping');
$router->post('/designer/onboarding/shipping/save', 'DesignerOnboardingController@saveShipping');
$router->get('/designer/onboarding/agreement', 'DesignerOnboardingController@showAgreement');
$router->post('/designer/onboarding/agreement/sign', 'DesignerOnboardingController@signAgreement');

$router->get('/designer/onboarding/setup', 'DesignerOnboardingController@accountSetup');

$router->get('/designer/aadhaar/resubmit',  'DesignerAuthController@showAadhaarResubmit');
$router->post('/designer/aadhaar/resubmit', 'DesignerAuthController@resubmitAadhaar');

// ── Designer brand routes ─────────────────────────────────────────────────────

$router->get( '/designer/brands/check', 'DesignerBrandController@check');
$router->get( '/designer/brands', 'DesignerBrandController@index');
$router->post('/designer/brands/add', 'DesignerBrandController@add');
$router->post('/designer/brands/delete/{id}', 'DesignerBrandController@delete');


// DESIGNER PRODUCTS
$router->get( '/designer/products', 'DesignerProductController@index');
$router->get( '/designer/products/add', 'DesignerProductController@showAdd');
$router->post('/designer/products/store', 'DesignerProductController@store');
$router->get( '/designer/products/edit/{id}', 'DesignerProductController@showEdit');
$router->post('/designer/products/update/{id}', 'DesignerProductController@update');
$router->post('/designer/products/submit/{id}', 'DesignerProductController@submitReview');
$router->post('/designer/products/delete/{id}', 'DesignerProductController@delete');
$router->get( '/designer/products/subcategories', 'DesignerProductController@getSubcategoriesAjax');
$router->post('/designer/products/image/set-primary', 'DesignerProductController@setImagePrimary');
$router->post('/designer/products/image/delete', 'DesignerProductController@deleteImage');
$router->post('/designer/products/image/reorder', 'DesignerProductController@reorderImages');


// DESIGNER ORDERS
$router->get('/designer/orders', 'DesignerOrderController@index');
$router->get('/designer/orders/{id}', 'DesignerOrderController@detail');
$router->post('/designer/orders/{id}/status', 'DesignerOrderController@updateStatus');


$router->get('/designer/forgot-password', 'DesignerAuthController@showForgotPassword');
$router->post('/designer/forgot-password', 'DesignerAuthController@forgotPassword');
$router->get('/designer/reset-password/{token}', 'DesignerAuthController@showResetPassword');
$router->post('/designer/reset-password', 'DesignerAuthController@resetPassword');

// Email verification
$router->get('/designer/verify/email/send', 'DesignerVerifyController@sendEmailVerification');
$router->get('/designer/verify/email/{token}','DesignerVerifyController@verifyEmail');
 
// Phone / OTP verification
$router->get('/designer/verify/phone', 'DesignerVerifyController@showPhoneVerify');
$router->post('/designer/verify/phone/send', 'DesignerVerifyController@sendPhoneOTP');
$router->post('/designer/verify/phone/verify', 'DesignerVerifyController@verifyPhoneOTP');


$router->get('/designer/{username}', 'DesignerController@profile');


// Banner Tracking Routes
$router->post('/banner/track-view', 'BannerTrackController@trackView');
$router->post('/banner/track-click', 'BannerTrackController@trackClick');

// User Dashboard
$router->get('/user/dashboard', 'UserController@dashboard');
$router->get('/user/profile', 'UserController@profile');
$router->post('/user/profile/update', 'UserController@updateProfile');

// Cart Routes (with /user prefix)
$router->get('/user/cart', 'CartController@index');
$router->get('/user/cart/count', 'CartController@count'); 
$router->post('/user/cart/add', 'CartController@add');
$router->post('/user/cart/update', 'CartController@update');
$router->post('/user/cart/remove', 'CartController@remove');
$router->get('/user/cart/clear', 'CartController@clear');
$router->post('/user/cart/apply-coupon', 'CartController@applyCoupon');
$router->post('/user/cart/remove-coupon', 'CartController@removeCoupon');
$router->post('/user/cart/donation', 'CartController@donation');

// Wishlist Routes (with /user prefix)
$router->get('/user/wishlist', 'WishlistController@index');
$router->get('/user/wishlist/count', 'WishlistController@count');
$router->post('/user/wishlist/add', 'WishlistController@add');
$router->post('/user/wishlist/remove', 'WishlistController@remove');
$router->post('/user/wishlist/moveToCart', 'WishlistController@moveToCart');
$router->get('/user/wishlist/clear', 'WishlistController@clear');

// Checkout Routes (with /user prefix)
$router->get('/user/checkout', 'CheckoutController@index');
$router->post('/user/checkout/process', 'CheckoutController@process');
$router->get('/user/checkout/payment/{orderNumber}', 'CheckoutController@payment');
$router->post('/user/checkout/payment/callback', 'CheckoutController@paymentCallback');
$router->get('/user/checkout/success/{orderNumber}', 'CheckoutController@success');

// Order Routes
$router->get('/user/orders', 'OrderController@index');
$router->get('/user/orders/{id}', 'OrderController@show');
$router->post('/user/orders/{id}/cancel', 'OrderController@cancel');
$router->get('/user/orders/invoice/{id}', 'OrderController@invoice');
$router->get('/user/orders/return/{id}',  'OrderController@returnOrder');
$router->post('/user/orders/return/{id}', 'OrderController@returnOrder');

// Address Routes
$router->get('/user/addresses', 'AddressController@index');
$router->get('/user/addresses/create', 'AddressController@create');
$router->post('/user/addresses/store', 'AddressController@store');
$router->get('/user/addresses/edit/{id}', 'AddressController@edit');
$router->post('/user/addresses/update/{id}', 'AddressController@update');
$router->get('/user/addresses/delete/{id}', 'AddressController@delete');
$router->post('/user/addresses/setDefault', 'AddressController@setDefault');
$router->post('/user/addresses/store-ajax', 'AddressController@storeAjax');

// Review Routes
$router->post('/review/submit', 'ReviewController@submit');
$router->get('/review/product/{id}', 'ReviewController@getReviews');




// Admin Routes
$router->get('/auth/login/admin', 'Admin\AuthController@showLogin');
$router->post('/auth/login', 'Admin\AuthController@login');
$router->get('/auth/logout', 'Admin\AuthController@logout');
$router->get('/auth/google-cart-handler', 'AuthController@googleCartHandler');

// Admin Dashboard
$router->get('/admin/dashboard', 'Admin\DashboardController@index');
// Admin Brand Routes (Add after Admin Products routes)
$router->get('/admin/brands', 'Admin\BrandController@index');
$router->get('/admin/brands/create', 'Admin\BrandController@create');
$router->post('/admin/brands/store', 'Admin\BrandController@store');
$router->get('/admin/brands/edit/{id}', 'Admin\BrandController@edit');
$router->post('/admin/brands/update/{id}', 'Admin\BrandController@update');
$router->get('/admin/brands/delete/{id}', 'Admin\BrandController@delete');

$router->post('/admin/brands/create-global', 'Admin\BrandController@createGlobal');
$router->post('/admin/brands/{id}/approve', 'Admin\BrandController@approveDesignerBrand');
$router->post('/admin/brands/{id}/reject', 'Admin\BrandController@rejectDesignerBrand');

$router->get( '/admin/designer-brands', 'Admin\DesignerBrandController@index');
$router->post('/admin/designer-brands/create-global',  'Admin\DesignerBrandController@createGlobal');
$router->post('/admin/designer-brands/{id}/approve', 'Admin\DesignerBrandController@approve');
$router->post('/admin/designer-brands/{id}/reject', 'Admin\DesignerBrandController@reject');
$router->get( '/admin/designer-brands/{id}/edit', 'Admin\DesignerBrandController@edit');
$router->post('/admin/designer-brands/{id}/update', 'Admin\DesignerBrandController@update');


// Admin Category Routes (Add after Admin Brands routes)
$router->get('/admin/categories', 'Admin\CategoryController@index');
$router->get('/admin/categories/create', 'Admin\CategoryController@create');
$router->post('/admin/categories/store', 'Admin\CategoryController@store');
$router->get('/admin/categories/edit/{id}', 'Admin\CategoryController@edit');
$router->post('/admin/categories/update/{id}', 'Admin\CategoryController@update');
$router->get('/admin/categories/delete/{id}', 'Admin\CategoryController@delete');

// Sub-Category routes
$router->get('/admin/subcategories', 'Admin\SubCategoryController@index');
$router->get('/admin/subcategories/create', 'Admin\SubCategoryController@create');
$router->post('/admin/subcategories/store', 'Admin\SubCategoryController@store');
$router->get('/admin/subcategories/edit/{id}', 'Admin\SubCategoryController@edit');
$router->post('/admin/subcategories/update/{id}', 'Admin\SubCategoryController@update');
$router->get('/admin/subcategories/delete/{id}', 'Admin\SubCategoryController@delete');

$router->post('/admin/categories/update/{id}', 'Admin\CategoryController@update');
$router->get('/admin/categories/delete/{id}', 'Admin\CategoryController@delete');

// Sub-Category Routes
$router->get('/admin/subcategories', 'Admin\SubCategoryController@index');
$router->get('/admin/subcategories/create', 'Admin\SubCategoryController@create');
$router->post('/admin/subcategories/store', 'Admin\SubCategoryController@store');
$router->get('/admin/subcategories/edit/{id}', 'Admin\SubCategoryController@edit');
$router->post('/admin/subcategories/update/{id}', 'Admin\SubCategoryController@update');
$router->get('/admin/subcategories/delete/{id}', 'Admin\SubCategoryController@delete');

// Size Management Routes
$router->get('/admin/sizes', 'Admin\SizeController@index');
$router->get('/admin/sizes/create', 'Admin\SizeController@create');
$router->post('/admin/sizes/store', 'Admin\SizeController@store');
$router->get('/admin/sizes/edit/{id}', 'Admin\SizeController@edit');
$router->post('/admin/sizes/update/{id}', 'Admin\SizeController@update');
$router->get('/admin/sizes/delete/{id}', 'Admin\SizeController@delete');

// Size Chart Management Routes
$router->get('/admin/size-charts', 'Admin\SizeChartController@index');
$router->get('/admin/size-charts/create', 'Admin\SizeChartController@create');
$router->post('/admin/size-charts/store', 'Admin\SizeChartController@store');
$router->get('/admin/size-charts/edit/{id}', 'Admin\SizeChartController@edit');
$router->post('/admin/size-charts/update/{id}', 'Admin\SizeChartController@update');
$router->get('/admin/size-charts/delete/{id}', 'Admin\SizeChartController@delete');
$router->get('/admin/size-charts/view/{id}', 'Admin\SizeChartController@show');

// Product Management Routes
$router->get('/admin/products', 'Admin\ProductController@index');
$router->get('/admin/products/create', 'Admin\ProductController@create');
$router->post('/admin/products/store', 'Admin\ProductController@store');
$router->get('/admin/products/edit/{id}', 'Admin\ProductController@edit');
$router->post('/admin/products/update/{id}', 'Admin\ProductController@update');
$router->get('/admin/products/delete/{id}', 'Admin\ProductController@delete');
$router->get('/admin/products/delete-image/{id}', 'Admin\ProductController@deleteImage');

$router->post('/admin/products/approve/{id}', 'Admin\ProductController@approve');
$router->post('/admin/products/reject/{id}',  'Admin\ProductController@reject');

$router->get('/admin/settings', 'Admin\SettingsController@index');
$router->post('/admin/settings/update', 'Admin\SettingsController@update');
$router->get('/admin/settings/clear-cache', 'Admin\SettingsController@clearCache');
// Settings - Banners
$router->get('/admin/settings/banners/add', 'Admin\SettingsController@addBanner');
$router->post('/admin/settings/banners/add', 'Admin\SettingsController@addBanner');
$router->get('/admin/settings/banners/edit/{id}', 'Admin\SettingsController@editBanner');
$router->post('/admin/settings/banners/edit/{id}', 'Admin\SettingsController@editBanner');
$router->post('/admin/settings/banners/delete/{id}', 'Admin\SettingsController@deleteBanner');


// ── Isira Categories ──
$router->get('/admin/isira/categories', 'Admin\IsiraCategoryController@index');
$router->get('/admin/isira/categories/create', 'Admin\IsiraCategoryController@create');
$router->post('/admin/isira/categories/store', 'Admin\IsiraCategoryController@store');
$router->get('/admin/isira/categories/edit/{id}', 'Admin\IsiraCategoryController@edit');
$router->post('/admin/isira/categories/update/{id}', 'Admin\IsiraCategoryController@update');
$router->get('/admin/isira/categories/delete/{id}', 'Admin\IsiraCategoryController@delete');
$router->get('/admin/isira/products/search-altmod', 'Admin\IsiraProductController@searchAltmod');

// ── Isira Products (Accessories) ──
$router->get('/admin/isira/products', 'Admin\IsiraProductController@index');
$router->get('/admin/isira/products/create', 'Admin\IsiraProductController@create');
$router->post('/admin/isira/products/store', 'Admin\IsiraProductController@store');
$router->get('/admin/isira/products/edit/{id}', 'Admin\IsiraProductController@edit');
$router->post('/admin/isira/products/update/{id}', 'Admin\IsiraProductController@update');
$router->get('/admin/isira/products/delete/{id}', 'Admin\IsiraProductController@delete');
$router->get('/admin/isira/products/delete-image/{id}', 'Admin\IsiraProductController@deleteImage');
$router->post('/admin/isira/products/set-primary-image/{id}', 'Admin\IsiraProductController@setPrimaryImage');

// Isira Banners
$router->get('/admin/isira/banners', 'Admin\IsiraBannerController@index');
$router->get('/admin/isira/banners/create', 'Admin\IsiraBannerController@create');
$router->post('/admin/isira/banners/store', 'Admin\IsiraBannerController@store');
$router->get('/admin/isira/banners/edit/{id}', 'Admin\IsiraBannerController@edit');
$router->post('/admin/isira/banners/update/{id}', 'Admin\IsiraBannerController@update');
$router->get('/admin/isira/banners/delete/{id}', 'Admin\IsiraBannerController@delete');


// Banners
$router->get('/admin/banners', 'Admin\BannerController@index');
$router->get('/admin/banners/create', 'Admin\BannerController@create');
$router->post('/admin/banners/store', 'Admin\BannerController@store');
$router->get('/admin/banners/edit/{id}', 'Admin\BannerController@edit');
$router->post('/admin/banners/update/{id}', 'Admin\BannerController@update');
$router->get('/admin/banners/delete/{id}', 'Admin\BannerController@delete');
$router->get('/admin/banners/toggle-status/{id}', 'Admin\BannerController@toggleStatus');


// Customization routes
$router->get('/admin/customization-requests', 'Admin\CustomizationRequestController@index');
$router->get('/admin/customization-requests/show/{id}', 'Admin\CustomizationRequestController@show');
$router->post('/admin/customization-requests/convert/{id}', 'Admin\CustomizationRequestController@convert');
$router->post('/admin/customization-requests/resend-payment-link/{id}', 'Admin\CustomizationRequestController@resendPaymentLink');
$router->post('/admin/customization-requests/mark-balance-paid/{id}', 'Admin\CustomizationRequestController@markBalancePaid');
$router->post('/webhooks/razorpay/payment-link', 'RazorpayWebhookController@paymentLink');

//Customization Banner
$router->get('/admin/customization/banners', 'Admin\CustomizationController@banners');
$router->get('/admin/customization/banners/add', 'Admin\CustomizationController@addBanner');
$router->post('/admin/customization/banners/add', 'Admin\CustomizationController@addBanner');
$router->get('/admin/customization/banners/edit/{id}', 'Admin\CustomizationController@editBanner');
$router->post('/admin/customization/banners/edit/{id}', 'Admin\CustomizationController@editBanner');
$router->post('/admin/customization/banners/delete/{id}', 'Admin\CustomizationController@deleteBanner');

//Discount
$router->get('/admin/discounts', 'Admin\DiscountController@index');
$router->get('/admin/discounts/create', 'Admin\DiscountController@create');
$router->post('/admin/discounts/store', 'Admin\DiscountController@store');
$router->get('/admin/discounts/edit/{id}', 'Admin\DiscountController@edit');
$router->post('/admin/discounts/update/{id}', 'Admin\DiscountController@update');
$router->post('/admin/discounts/delete/{id}', 'Admin\DiscountController@delete');
$router->post('/admin/discounts/toggle-status/{id}', 'Admin\DiscountController@toggleStatus');

// Designer management pages
$router->get('/admin/designers', 'Admin\DesignerManagementController@index');
$router->get('/admin/designers/list', 'Admin\DesignerManagementController@list');
$router->get('/admin/designers/statistics', 'Admin\DesignerManagementController@statistics');

$router->get('/admin/designers/create', 'Admin\DesignerManagementController@create');
$router->post('/admin/designers/store', 'Admin\DesignerManagementController@store');
$router->get('/admin/designers/{id}/edit', 'Admin\DesignerManagementController@edit');
$router->post('/admin/designers/{id}/update', 'Admin\DesignerManagementController@update');
$router->get('/admin/designers/show/{id}', 'Admin\DesignerManagementController@show');
$router->post('/admin/designers/{id}/approve', 'Admin\DesignerManagementController@approve');
$router->post('/admin/designers/{id}/reject', 'Admin\DesignerManagementController@reject');
$router->get('/admin/designers/export', 'Admin\DesignerManagementController@export');

$router->post('/admin/designers/{id}/verify-aadhaar', 'Admin\DesignerManagementController@verifyAadhaar');
$router->post('/admin/designers/{id}/flag-aadhaar',   'Admin\DesignerManagementController@flagAadhaar');


// Garment Categories
$router->get('/admin/garments/categories', 'Admin\GarmentController@categories');
$router->get('/admin/garments/categories/add', 'Admin\GarmentController@addCategory');
$router->post('/admin/garments/categories/add', 'Admin\GarmentController@addCategory');
$router->get('/admin/garments/categories/edit/{id}', 'Admin\GarmentController@editCategory');
$router->post('/admin/garments/categories/edit/{id}', 'Admin\GarmentController@editCategory');
$router->post('/admin/garments/categories/delete/{id}', 'Admin\GarmentController@deleteCategory');

// Garment Subcategories
$router->get('/admin/garments/subcategories', 'Admin\GarmentController@subcategories');
$router->get('/admin/garments/subcategories/add', 'Admin\GarmentController@addSubcategory');
$router->post('/admin/garments/subcategories/add', 'Admin\GarmentController@addSubcategory');
$router->get('/admin/garments/subcategories/edit/{id}', 'Admin\GarmentController@editSubcategory');
$router->post('/admin/garments/subcategories/edit/{id}', 'Admin\GarmentController@editSubcategory');
$router->post('/admin/garments/subcategories/delete/{id}', 'Admin\GarmentController@deleteSubcategory');

//ORDERS
$router->get('/admin/orders', 'Admin\OrderController@index');
$router->get('/admin/orders/{id}', 'Admin\OrderController@show');
$router->post('/admin/orders/{id}/status', 'Admin\OrderController@updateStatus');
$router->post('/admin/orders/{id}/payment', 'Admin\OrderController@updatePayment');
$router->post('/admin/orders/{id}/return-status', 'Admin\OrderController@updateReturnStatus');
$router->post('/admin/shipments/create/{id}',  'Admin\ShipmentController@create');
$router->get('/admin/shipments/check-pincode', 'Admin\ShipmentController@checkPincode');
$router->get('/admin/shipments/sync-awb/{id}', 'Admin\ShipmentController@syncAwb');
$router->post('/admin/shipments/schedule-pickup/{id}', 'Admin\ShipmentController@schedulePickup');
$router->post('/admin/shipments/cancel/{id}', 'Admin\ShipmentController@cancelShipment');
$router->post('/admin/shipments/schedule-return-pickup/{id}', 'Admin\ShipmentController@scheduleReturnPickup');

$router->post('/admin/orders/complete-production/{id}', 'Admin\OrderController@completeProduction');
$router->post('/admin/orders/resend-balance-link/{id}', 'Admin\OrderController@resendBalanceLink');
$router->post('/admin/orders/mark-balance-collected/{id}', 'Admin\OrderController@markBalanceCollected');
$router->post('/admin/orders/mark-advance-paid/{id}', 'Admin\OrderController@markAdvancePaid');
$router->post('/admin/orders/resend-payment-link/{id}', 'Admin\OrderController@resendPaymentLink');

//USERS
$router->get('/admin/users', 'Admin\UserController@index');
$router->get('/admin/users/{id}', 'Admin\UserController@show');
$router->post('/admin/users/{id}/toggle-status', 'Admin\UserController@toggleStatus');
$router->get('/admin/users/{id}/delete', 'Admin\UserController@delete');

//REVIEWS
$router->get('/admin/reviews', 'Admin\ReviewController@index');
$router->post('/admin/reviews/{id}/approve', 'Admin\ReviewController@approve');
$router->post('/admin/reviews/{id}/reject', 'Admin\ReviewController@reject');
$router->get('/admin/reviews/{id}/delete', 'Admin\ReviewController@delete');

// Shipments
$router->get('/admin/shipments', 'Admin\ShipmentController@index');
$router->post('/admin/shipments/check-courier', 'Admin\ShipmentController@checkCourier');
$router->post('/admin/shipments/create', 'Admin\ShipmentController@create');
$router->post('/admin/shipments/{id}/pickup', 'Admin\ShipmentController@requestPickup');
$router->post('/admin/shipments/{id}/label', 'Admin\ShipmentController@generateLabel');
$router->post('/admin/shipments/{id}/invoice', 'Admin\ShipmentController@generateInvoice');
$router->post('/admin/shipments/{id}/manifest', 'Admin\ShipmentController@generateManifest');
$router->post('/admin/shipments/{id}/track', 'Admin\ShipmentController@track');
$router->post('/admin/shipments/{id}/cancel', 'Admin\ShipmentController@cancel');

$router->get('/admin/contact', 'Admin\AdminContactController@index');
$router->post('/admin/contact/{id}/in-progress', 'Admin\AdminContactController@markInProgress');
$router->post('/admin/contact/{id}/resolve', 'Admin\AdminContactController@resolve');
$router->post('/admin/contact/{id}/reopen', 'Admin\AdminContactController@reopen');
$router->post('/admin/contact/{id}/delete', 'Admin\AdminContactController@delete');


$router->get('/admin/our-story/edit',   'Admin\OurStoryController@edit');
$router->post('/admin/our-story/update','Admin\OurStoryController@update');

// Webhook (PUBLIC — no auth, Shiprocket calls this)
$router->post('/webhook/shiprocket', 'Admin\ShipmentController@webhook');

// // Changed from /admin/designers/{id} to /admin/designers/show/{id}
// $router->get('/admin/designers/show/{id}', 'Admin\DesignerManagementController@show');

// // Designer actions
// $router->post('/admin/designers/{id}/approve', 'Admin\DesignerManagementController@approve');
// $router->post('/admin/designers/{id}/reject', 'Admin\DesignerManagementController@reject');

// // Export
// $router->get('/admin/designers/export', 'Admin\DesignerManagementController@export');


// Products
// $router->get('/products', 'ProductController@index');
// $router->get('/products/{id}', 'ProductController@show');
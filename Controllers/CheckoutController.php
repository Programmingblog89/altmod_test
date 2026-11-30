<?php
// namespace Controllers;

// use Models\Cart;
// use Models\Order;
// use Models\Product;
// use Models\User;
// use Models\Address;
// use Models\Setting;

// class CheckoutController extends Controller {
//     private $cartModel;
//     private $orderModel;
//     private $productModel;
//     private $userModel;
//     private $addressModel;
//     private $settingModel;

//     private const ADMIN_NOTIFICATION_EMAIL = 'web.altmod@gmail.com';

//     public function __construct() {
//         $this->cartModel    = new Cart();
//         $this->orderModel   = new Order();
//         $this->productModel = new Product();
//         $this->userModel    = new User();
//         $this->addressModel = new Address();
//         $this->settingModel = new Setting();
//     }

//     /* ===================== CHECKOUT PAGE ===================== */

//     public function index() {
//         if (!$this->isLoggedIn()) {
//             $_SESSION['error'] = 'Please login to proceed with checkout';
//             $this->redirect('/login');
//         }

//         $userId      = $_SESSION['user_id'];
//         $cartSummary = $this->cartModel->getCartSummary($userId);

//         if ($cartSummary['total_items'] == 0) {
//             $_SESSION['error'] = 'Your cart is empty';
//             $this->redirect('/user/cart');
//         }

//         $user      = $this->userModel->find($userId);
//         $addresses = $this->addressModel->getUserAddresses($userId);
//         $settings  = $this->settingModel->getAllAsArray();

//         $this->view('user/checkout/index', [
//             'title'        => 'Checkout',
//             'cart_summary' => $cartSummary,
//             'user'         => $user,
//             'addresses'    => $addresses,
//             'settings'     => $settings,
//             'csrf_token'   => $this->generateCsrf(),
//         ]);
//     }

//     /* ===================== PROCESS ORDER ===================== */

//     public function process() {
//         if (!$this->isLoggedIn()) {
//             $_SESSION['error'] = 'Please login to proceed';
//             $this->redirect('/login');
//         }
//         if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
//             $this->redirect('/user/checkout');
//         }

//         $this->validateCsrf();

//         $userId      = $_SESSION['user_id'];
//         $cartSummary = $this->cartModel->getCartSummary($userId);

//         if ($cartSummary['total_items'] == 0) {
//             $_SESSION['error'] = 'Your cart is empty';
//             $this->redirect('/user/cart');
//         }

//         // ── Donation ────────────────────────────────────────────────────────
//         $donationAmount = max(0.0, (float) $this->input('donation_amount'));
//         if ($donationAmount > 10000) $donationAmount = 0.0; // sanity cap

//         // ── Online payment discount ──────────────────────────────────────────
//         // Client sends the discount value only when online is selected.
//         // We re-verify server-side: only apply if payment_method === 'online'
//         // AND the posted discount matches what we can compute from cart items.
//         $paymentMethod         = $this->input('payment_method');
//         $postedOnlineDiscount  = max(0.0, (float) $this->input('online_payment_discount'));
//         $onlinePaymentDiscount = 0.0;

//         if ($paymentMethod === 'online' && $postedOnlineDiscount > 0) {
//             // Server-side recompute to prevent tampering
//             $serverDiscount = 0.0;
//             foreach ($cartSummary['items'] as $item) {
//                 $perUnit         = (float)($item['online_payment_discount'] ?? 0);
//                 $serverDiscount += $perUnit * (int)$item['quantity'];
//             }
//             $serverDiscount = round($serverDiscount, 2);

//             // Accept only if posted value matches server calculation (within 1 paisa tolerance)
//             if (abs($postedOnlineDiscount - $serverDiscount) < 0.02) {
//                 $onlinePaymentDiscount = $serverDiscount;
//             }
//             // If tampered, we silently use the correct server value anyway
//             // so legitimate users aren't blocked; just the tampered amount is corrected
//             $onlinePaymentDiscount = $serverDiscount;
//         }

//         // ── Address validation ───────────────────────────────────────────────
//         $selectedAddressId = (int) $this->input('selected_address_id');
//         if ($selectedAddressId && !$this->addressModel->verifyUserAddress($userId, $selectedAddressId)) {
//             $_SESSION['error'] = 'Invalid address selected.';
//             $this->redirect('/user/checkout');
//         }

//         $errors = $this->validateCheckoutForm();
//         if (!empty($errors)) {
//             $_SESSION['errors'] = $errors;
//             $this->redirect('/user/checkout');
//         }

//         $stockError = $this->validateStock($cartSummary['items']);
//         if ($stockError) {
//             $_SESSION['error'] = $stockError;
//             $this->redirect('/user/checkout');
//         }

//         $user = $this->userModel->find($userId);

//         // ── Final total ──────────────────────────────────────────────────────
//         // cart total already includes any product-level discounts + shipping
//         // subtract online payment discount (if applicable), then add donation
//         $finalTotal = $cartSummary['total'] - $onlinePaymentDiscount + $donationAmount;
//         if ($finalTotal < 0) $finalTotal = 0; // safety floor

//         $orderData = [
//             'user_id'                  => $userId,
//             'full_name'                => $this->input('full_name') ?: ($user['name'] ?? ''),
//             'email'                    => $this->input('email'),
//             'phone'                    => $this->input('phone'),
//             'address_line1'            => $this->input('address_line1'),
//             'address_line2'            => $this->input('address_line2'),
//             'city'                     => $this->input('city'),
//             'state'                    => $this->input('state'),
//             'pincode'                  => $this->input('pincode'),
//             'country'                  => $this->input('country') ?: 'India',
//             'subtotal'                 => $cartSummary['subtotal'],
//             'discount_amount'          => $cartSummary['total_savings'],
//             'shipping_charge'          => $cartSummary['shipping_charge'],
//             'online_payment_discount'  => $onlinePaymentDiscount,   // NEW
//             'donation_amount'          => $donationAmount,
//             'total_amount'             => $finalTotal,
//             'payment_method'           => $paymentMethod,
//             'payment_status'           => 'pending',
//             'order_status'             => 'pending',
//             'order_notes'              => $this->input('order_notes'),
//         ];

//         $orderItems = [];
//         foreach ($cartSummary['items'] as $item) {
//             $orderItems[] = [
//                 'product_id'      => $item['product_id'],
//                 'size_id'         => $item['size_id'],
//                 'product_name'    => $item['product_name'],
//                 'size_name'       => $item['size_code'],
//                 'quantity'        => $item['quantity'],
//                 'base_price'      => $item['base_price'],
//                 'discount_amount' => $item['discount_amount'],
//                 'final_price'     => $item['final_price'],
//             ];
//         }

//         $orderId = $this->orderModel->createOrder($orderData, $orderItems);
//         if (!$orderId) {
//             $_SESSION['error'] = 'Failed to place order. Please try again.';
//             $this->redirect('/user/checkout');
//         }

//         $order = $this->orderModel->find($orderId);

//         if ($paymentMethod === 'cod') {
//             $this->updateProductStock($orderItems);
//             $this->cartModel->clearCart($userId);
//             unset($_SESSION['applied_coupon']);
//             $this->orderModel->updateStatus($orderId, 'confirmed');

//             // ── Send order confirmation emails (customer + admin) ───────────
//             $this->sendOrderConfirmationEmail($orderId);

//             $_SESSION['success'] = 'Order placed successfully!';
//             $this->redirect('/user/checkout/success/' . $order['order_number']);
//         } else {
//             $_SESSION['pending_order_id'] = $orderId;
//             $this->redirect('/user/checkout/payment/' . $order['order_number']);
//         }
//     }

//     /* ===================== PAYMENT PAGE ===================== */

//     public function payment($orderNumber) {
//         if (!$this->isLoggedIn()) { $this->redirect('/login'); }

//         $order = $this->orderModel->getByOrderNumber($orderNumber);
        
//         if (!$order || $order['user_id'] != $_SESSION['user_id']) {
//             $_SESSION['error'] = 'Order not found';
//             $this->redirect('/user/orders');
//         }
//         if ($order['payment_status'] === 'paid') {
//             $this->redirect('/user/checkout/success/' . $orderNumber);
//         }

//         $razorpayKeyId     = defined('RAZORPAY_KEY_ID')     ? RAZORPAY_KEY_ID     : '';
//         $razorpayKeySecret = defined('RAZORPAY_KEY_SECRET') ? RAZORPAY_KEY_SECRET : '';
//         // total_amount already includes donation and has online discount deducted
//         $amountPaise       = (int) round($order['total_amount'] * 100);

//         $ch = curl_init('https://api.razorpay.com/v1/orders');
//         curl_setopt_array($ch, [
//             CURLOPT_RETURNTRANSFER => true,
//             CURLOPT_POST           => true,
//             CURLOPT_POSTFIELDS     => json_encode([
//                 'amount'          => $amountPaise,
//                 'currency'        => 'INR',
//                 'receipt'         => $order['order_number'],
//                 'payment_capture' => 1,
//             ]),
//             CURLOPT_USERPWD    => $razorpayKeyId . ':' . $razorpayKeySecret,
//             CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
//         ]);
//         $response = curl_exec($ch);
//         $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
//         curl_close($ch);

//         if ($httpCode !== 200) {
//             error_log('Razorpay order creation failed: ' . $response);
//             $_SESSION['error'] = 'Payment initialization failed. Please try again.';
//             $this->redirect('/user/checkout');
//         }

//         $razorpayOrder = json_decode($response, true);
//         $this->orderModel->update($order['id'], [
//             'razorpay_order_id' => $razorpayOrder['id'],
//             'updated_at'        => date('Y-m-d H:i:s'),
//         ]);

//         $settings = $this->settingModel->getAllAsArray();
//         $this->view('user/checkout/payment', [
//             'title'             => 'Payment',
//             'order'             => $order,
//             'razorpay_order_id' => $razorpayOrder['id'],
//             'razorpay_key_id'   => $razorpayKeyId,
//             'amount_paise'      => $amountPaise,
//             'settings'          => $settings,
//             'csrf_token'        => $this->generateCsrf(),
//         ]);
//     }

//     /* ===================== PAYMENT CALLBACK ===================== */

//     public function paymentCallback() {
//         if (!$this->isLoggedIn()) { $this->redirect('/login'); }
//         if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->redirect('/user/checkout'); }

//         $razorpayKeySecret = defined('RAZORPAY_KEY_SECRET') ? RAZORPAY_KEY_SECRET : '';
//         $paymentId         = $_POST['razorpay_payment_id'] ?? '';
//         $razorpayOrderId   = $_POST['razorpay_order_id']   ?? '';
//         $signature         = $_POST['razorpay_signature']  ?? '';
//         $internalOrderId   = $_POST['order_id']            ?? null;

//         if (!$paymentId || !$razorpayOrderId || !$signature || !$internalOrderId) {
//             $_SESSION['error'] = 'Invalid payment response.';
//             $this->redirect('/user/checkout');
//         }

//         $expected = hash_hmac('sha256', $razorpayOrderId . '|' . $paymentId, $razorpayKeySecret);
//         if (!hash_equals($expected, $signature)) {
//             error_log('Razorpay signature mismatch for order ' . $internalOrderId);
//             $_SESSION['error'] = 'Payment verification failed. Contact support.';
//             $this->redirect('/user/checkout');
//         }

//         $order = $this->orderModel->find((int) $internalOrderId);
//         if (!$order || $order['user_id'] != $_SESSION['user_id']) {
//             $_SESSION['error'] = 'Order not found.';
//             $this->redirect('/user/orders');
//         }

//         $this->orderModel->updatePaymentStatus($order['id'], 'paid', $paymentId);
//         $this->orderModel->updateStatus($order['id'], 'confirmed');

//         $orderDetails = $this->orderModel->getOrderWithItems($order['id']);
//         $this->updateProductStock($orderDetails['items']);
//         $this->cartModel->clearCart($_SESSION['user_id']);
//         unset($_SESSION['applied_coupon'], $_SESSION['pending_order_id']);

//         // ── Send order confirmation emails (customer + admin) ───────────────
//         $this->sendOrderConfirmationEmail($order['id']);

//         $_SESSION['success'] = 'Payment successful! Order confirmed.';
//         $this->redirect('/user/checkout/success/' . $order['order_number']);
//     }

//     /* ===================== SUCCESS PAGE ===================== */

//     public function success($orderNumber) {
//         if (!$this->isLoggedIn()) { $this->redirect('/login'); }

//         $order = $this->orderModel->getByOrderNumber($orderNumber);
//         if (!$order || $order['user_id'] != $_SESSION['user_id']) {
//             $_SESSION['error'] = 'Order not found';
//             $this->redirect('/');
//         }

//         $orderDetails = $this->orderModel->getOrderWithItems($order['id']);
//         $settings  = $this->settingModel->getAllAsArray();
//         $this->view('user/checkout/success', [
//             'title' => 'Order Confirmed',
//             'order' => $orderDetails,
//             'settings'     => $settings,
//         ]);
//     }

//     /* ===================== PRIVATE HELPERS ===================== */

//     private function validateCheckoutForm(): array {
//         $errors = [];

//         if (empty(trim($this->input('address_line1')))) $errors['address_line1'] = 'Address is required';
//         if (empty(trim($this->input('city'))))           $errors['city']          = 'City is required';
//         if (empty(trim($this->input('state'))))          $errors['state']         = 'State is required';

//         $pincode = trim($this->input('pincode'));
//         if (empty($pincode) || !preg_match('/^\d{6}$/', $pincode))
//             $errors['pincode'] = 'Pincode must be 6 digits';

//         $email = trim($this->input('email'));
//         if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL))
//             $errors['email'] = 'Valid email is required';

//         $phone = trim($this->input('phone'));
//         if (empty($phone) || !preg_match('/^\d{10}$/', $phone))
//             $errors['phone'] = 'Phone number must be 10 digits';

//         if (empty($this->input('payment_method')))
//             $errors['payment_method'] = 'Please select a payment method';

//         return $errors;
//     }

//     private function validateStock(array $cartItems): ?string {
//         foreach ($cartItems as $item) {
//             $product = $this->productModel->find($item['product_id']);
//             if (!$product || !$product['is_active']) {
//                 return "Product '{$item['product_name']}' is no longer available";
//             }
//             $available = $this->cartModel->getAvailableStock(
//                 (int) $item['product_id'],
//                 !empty($item['size_id']) ? (int) $item['size_id'] : null
//             );
//             if ($available < $item['quantity']) {
//                 return "Insufficient stock for '{$item['product_name']}'"
//                      . (!empty($item['size_code']) ? " (size: {$item['size_code']})" : '');
//             }
//         }
//         return null;
//     }

//     private function updateProductStock(array $orderItems): void {
//         $this->cartModel->deductStock($orderItems);
//     }

//     /**
//      * Send order confirmation email to the customer, then notify the admin.
//      * Each is wrapped in its own try/catch so a failure in one never blocks
//      * the other, and never blocks the checkout flow itself.
//      */
//     private function sendOrderConfirmationEmail(int $orderId): void {
//         try {
//             $order = $this->orderModel->getOrderWithItems($orderId);

//             if (!$order || empty($order['email'])) {
//                 return;
//             }

//             $settings = $this->settingModel->getAllAsArray();

//             $html = renderEmailTemplate('components/emails/order-confirmation', [
//                 'order'        => $order,
//                 'siteName'     => 'Altmod',
//                 'supportEmail' => defined('SMTP_FROM') ? SMTP_FROM : 'support@altmod.in',
//                 'settings'     => $settings,
//             ]);

//             sendEmail(
//                 $order['email'],
//                 $order['full_name'],
//                 'Order Confirmed — #' . $order['order_number'] . ' | Altmod',
//                 $html
//             );

//         } catch (\Throwable $e) {
//             error_log('Order confirmation email failed for order ' . $orderId . ': ' . $e->getMessage());
//         }

//         // ── Admin notification ──────────────────────────────────────────────
//         $this->sendAdminOrderNotificationEmail($orderId);
//     }

//     /**
//      * Notify the admin by email whenever a new order is placed (COD) or a
//      * payment is confirmed (online) — so admin knows about orders without
//      * having to open the admin panel.
//      */
//     private function sendAdminOrderNotificationEmail(int $orderId): void {
//         try {
//             $order = $this->orderModel->getOrderWithItems($orderId);

//             if (!$order) {
//                 error_log("Admin notification skipped for order {$orderId}: order not found.");
//                 return;
//             }

//             $settings = $this->settingModel->getAllAsArray();

//             $html = renderEmailTemplate('components/emails/admin-order-notification', [
//                 'order'    => $order,
//                 'siteName' => 'Altmod',
//                 'settings' => $settings,
//                 'adminUrl' => rtrim(BASE_URL, '/') . '/admin/orders/' . $order['id'],
//             ]);

//             $sent = sendEmail(
//                 self::ADMIN_NOTIFICATION_EMAIL,
//                 'Admin',
//                 '🔔 New Order — #' . $order['order_number'] . ' | Altmod',
//                 $html
//             );

//             if (!$sent) {
//                 error_log("Admin notification email returned false for order {$orderId} — check the sendEmail() error_log line just above this one for the SMTP-level reason.");
//             }

//         } catch (\Throwable $e) {
//             error_log('Admin order notification email failed for order ' . $orderId . ': ' . $e->getMessage());
//         }
//     }

//     private function isLoggedIn(): bool {
//         return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
//     }
// }



// namespace Controllers;

// use Models\Cart;
// use Models\Order;
// use Models\Product;
// use Models\User;
// use Models\Address;
// use Models\Setting;

// class CheckoutController extends Controller {
//     private $cartModel;
//     private $orderModel;
//     private $productModel;
//     private $userModel;
//     private $addressModel;
//     private $settingModel;

//     private const ADMIN_NOTIFICATION_EMAIL = 'web.altmod@gmail.com';

//     // ── Offers config ──────────────────────────────────────────────────────
//     private const FREE_SHIPPING_THRESHOLD = 1999;  // ₹
//     private const FLAT_SHIPPING_FEE       = 99;    // ₹ — for the "below ₹1,999" note (actual charge still comes from Cart model)
//     private const FIRST_ORDER_DISCOUNT_PCT = 10;   // % of subtotal — auto-applied on a user's first order
//     private const MULTI_BUY_MIN_QTY        = 2;    // total item quantity in cart
//     private const MULTI_BUY_DISCOUNT_PCT   = 10;   // % — computed on subtotal AFTER first-order discount
//     private const PREPAID_DISCOUNT_PCT     = 5;    // % — computed on subtotal AFTER first-order discount

//     public function __construct() {
//         $this->cartModel    = new Cart();
//         $this->orderModel   = new Order();
//         $this->productModel = new Product();
//         $this->userModel    = new User();
//         $this->addressModel = new Address();
//         $this->settingModel = new Setting();
//     }

//     /* ===================== CHECKOUT PAGE ===================== */

//     public function index() {
//         if (!$this->isLoggedIn()) {
//             $_SESSION['error'] = 'Please login to proceed with checkout';
//             $this->redirect('/login');
//         }

//         $userId      = $_SESSION['user_id'];
//         $cartSummary = $this->cartModel->getCartSummary($userId);

//         if ($cartSummary['total_items'] == 0) {
//             $_SESSION['error'] = 'Your cart is empty';
//             $this->redirect('/user/cart');
//         }

//         $user      = $this->userModel->find($userId);
//         $addresses = $this->addressModel->getUserAddresses($userId);
//         $settings  = $this->settingModel->getAllAsArray();

//         $isFirstOrder = $this->orderModel->getOrderCountByUser($userId) === 0;
//         $breakdown    = $this->computeDiscountBreakdown($cartSummary['items'], $cartSummary['subtotal'], $isFirstOrder);
//         $amountToFreeShipping = max(0, self::FREE_SHIPPING_THRESHOLD - $cartSummary['subtotal']);

//         $this->view('user/checkout/index', [
//             'title'                 => 'Checkout',
//             'cart_summary'          => $cartSummary,
//             'user'                  => $user,
//             'addresses'             => $addresses,
//             'settings'              => $settings,
//             'csrf_token'            => $this->generateCsrf(),
//             'isFirstOrder'          => $isFirstOrder,
//             'totalQty'              => $breakdown['total_qty'],
//             'qualifiesMultiBuy'     => $breakdown['qualifies_multi_buy'],
//             'firstOrderDiscount'    => $breakdown['first_order_discount'],
//             'multiBuyDiscount'      => $breakdown['multi_buy_discount'],
//             'prepaidDiscount'       => $breakdown['prepaid_discount'],
//             'amountToFreeShipping'  => $amountToFreeShipping,
//             'freeShippingThreshold' => self::FREE_SHIPPING_THRESHOLD,
//             'flatShippingFee'       => self::FLAT_SHIPPING_FEE,
//         ]);
//     }

//     /* ===================== PROCESS ORDER ===================== */

//     public function process() {
//         if (!$this->isLoggedIn()) {
//             $_SESSION['error'] = 'Please login to proceed';
//             $this->redirect('/login');
//         }
//         if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
//             $this->redirect('/user/checkout');
//         }

//         $this->validateCsrf();

//         $userId      = $_SESSION['user_id'];
//         $cartSummary = $this->cartModel->getCartSummary($userId);

//         if ($cartSummary['total_items'] == 0) {
//             $_SESSION['error'] = 'Your cart is empty';
//             $this->redirect('/user/cart');
//         }

//         // ── Donation ────────────────────────────────────────────────────────
//         $donationAmount = max(0.0, (float) $this->input('donation_amount'));
//         if ($donationAmount > 10000) $donationAmount = 0.0; // sanity cap

//         $paymentMethod = $this->input('payment_method');

//         // ── Discount breakdown — ALWAYS recomputed server-side, ignoring
//         //    anything posted from the client, so nothing here can be tampered
//         //    with. Order: first-order discount off the subtotal first, then
//         //    multi-buy and prepaid are both computed off the REDUCED base
//         //    (subtotal minus first-order discount) — not off each other.
//         $isFirstOrder = $this->orderModel->getOrderCountByUser($userId) === 0;
//         $breakdown    = $this->computeDiscountBreakdown($cartSummary['items'], $cartSummary['subtotal'], $isFirstOrder);

//         $firstOrderDiscount = $breakdown['first_order_discount'];
//         $multiBuyDiscount   = $breakdown['multi_buy_discount'];
//         $onlinePaymentDiscount = ($paymentMethod === 'online') ? $breakdown['prepaid_discount'] : 0.0;

//         // ── Address validation ───────────────────────────────────────────────
//         $selectedAddressId = (int) $this->input('selected_address_id');
//         if ($selectedAddressId && !$this->addressModel->verifyUserAddress($userId, $selectedAddressId)) {
//             $_SESSION['error'] = 'Invalid address selected.';
//             $this->redirect('/user/checkout');
//         }

//         $errors = $this->validateCheckoutForm();
//         if (!empty($errors)) {
//             $_SESSION['errors'] = $errors;
//             $this->redirect('/user/checkout');
//         }

//         $stockError = $this->validateStock($cartSummary['items']);
//         if ($stockError) {
//             $_SESSION['error'] = $stockError;
//             $this->redirect('/user/checkout');
//         }

//         $user = $this->userModel->find($userId);

//         // ── Final total ──────────────────────────────────────────────────────
//         // cart_summary['total'] = subtotal - existing product/cart discounts + shipping
//         // Then subtract the first-order + multi-buy discounts (always, if they
//         // qualify) and the prepaid discount (if online was selected), then add
//         // any donation.
//         $finalTotal = $cartSummary['total'] - $firstOrderDiscount - $multiBuyDiscount - $onlinePaymentDiscount + $donationAmount;
//         if ($finalTotal < 0) $finalTotal = 0; // safety floor

//         $orderData = [
//             'user_id'                  => $userId,
//             'full_name'                => $this->input('full_name') ?: ($user['name'] ?? ''),
//             'email'                    => $this->input('email'),
//             'phone'                    => $this->input('phone'),
//             'address_line1'            => $this->input('address_line1'),
//             'address_line2'            => $this->input('address_line2'),
//             'city'                     => $this->input('city'),
//             'state'                    => $this->input('state'),
//             'pincode'                  => $this->input('pincode'),
//             'country'                  => $this->input('country') ?: 'India',
//             'subtotal'                 => $cartSummary['subtotal'],
//             // existing cart/product-level discounts + first-order + multi-buy,
//             // combined into the existing discount_amount column (no schema change)
//             'discount_amount'          => round($cartSummary['total_savings'] + $firstOrderDiscount + $multiBuyDiscount, 2),
//             'shipping_charge'          => $cartSummary['shipping_charge'],
//             'online_payment_discount'  => $onlinePaymentDiscount,
//             'donation_amount'          => $donationAmount,
//             'total_amount'             => $finalTotal,
//             'payment_method'           => $paymentMethod,
//             'payment_status'           => 'pending',
//             'order_status'             => 'pending',
//             'order_notes'              => $this->input('order_notes'),
//         ];

//         $orderItems = [];
//         foreach ($cartSummary['items'] as $item) {
//             $orderItems[] = [
//                 'product_id'      => $item['product_id'],
//                 'size_id'         => $item['size_id'],
//                 'product_name'    => $item['product_name'],
//                 'size_name'       => $item['size_code'],
//                 'quantity'        => $item['quantity'],
//                 'base_price'      => $item['base_price'],
//                 'discount_amount' => $item['discount_amount'],
//                 'final_price'     => $item['final_price'],
//             ];
//         }

//         $orderId = $this->orderModel->createOrder($orderData, $orderItems);
//         if (!$orderId) {
//             $_SESSION['error'] = 'Failed to place order. Please try again.';
//             $this->redirect('/user/checkout');
//         }

//         $order = $this->orderModel->find($orderId);

//         if ($paymentMethod === 'cod') {
//             $this->updateProductStock($orderItems);
//             $this->cartModel->clearCart($userId);
//             unset($_SESSION['applied_coupon']);
//             $this->orderModel->updateStatus($orderId, 'confirmed');

//             // ── Send order confirmation emails (customer + admin) ───────────
//             $this->sendOrderConfirmationEmail($orderId);

//             $_SESSION['success'] = 'Order placed successfully!';
//             $this->redirect('/user/checkout/success/' . $order['order_number']);
//         } else {
//             $_SESSION['pending_order_id'] = $orderId;
//             $this->redirect('/user/checkout/payment/' . $order['order_number']);
//         }
//     }

//     /* ===================== PAYMENT PAGE ===================== */

//     public function payment($orderNumber) {
//         if (!$this->isLoggedIn()) { $this->redirect('/login'); }

//         $order = $this->orderModel->getByOrderNumber($orderNumber);
        
//         if (!$order || $order['user_id'] != $_SESSION['user_id']) {
//             $_SESSION['error'] = 'Order not found';
//             $this->redirect('/user/orders');
//         }
//         if ($order['payment_status'] === 'paid') {
//             $this->redirect('/user/checkout/success/' . $orderNumber);
//         }

//         $razorpayKeyId     = defined('RAZORPAY_KEY_ID')     ? RAZORPAY_KEY_ID     : '';
//         $razorpayKeySecret = defined('RAZORPAY_KEY_SECRET') ? RAZORPAY_KEY_SECRET : '';
//         // total_amount already includes donation and has online discount deducted
//         $amountPaise       = (int) round($order['total_amount'] * 100);

//         $ch = curl_init('https://api.razorpay.com/v1/orders');
//         curl_setopt_array($ch, [
//             CURLOPT_RETURNTRANSFER => true,
//             CURLOPT_POST           => true,
//             CURLOPT_POSTFIELDS     => json_encode([
//                 'amount'          => $amountPaise,
//                 'currency'        => 'INR',
//                 'receipt'         => $order['order_number'],
//                 'payment_capture' => 1,
//             ]),
//             CURLOPT_USERPWD    => $razorpayKeyId . ':' . $razorpayKeySecret,
//             CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
//         ]);
//         $response = curl_exec($ch);
//         $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
//         curl_close($ch);

//         if ($httpCode !== 200) {
//             error_log('Razorpay order creation failed: ' . $response);
//             $_SESSION['error'] = 'Payment initialization failed. Please try again.';
//             $this->redirect('/user/checkout');
//         }

//         $razorpayOrder = json_decode($response, true);
//         $this->orderModel->update($order['id'], [
//             'razorpay_order_id' => $razorpayOrder['id'],
//             'updated_at'        => date('Y-m-d H:i:s'),
//         ]);

//         $settings = $this->settingModel->getAllAsArray();
//         $this->view('user/checkout/payment', [
//             'title'             => 'Payment',
//             'order'             => $order,
//             'razorpay_order_id' => $razorpayOrder['id'],
//             'razorpay_key_id'   => $razorpayKeyId,
//             'amount_paise'      => $amountPaise,
//             'settings'          => $settings,
//             'csrf_token'        => $this->generateCsrf(),
//         ]);
//     }

//     /* ===================== PAYMENT CALLBACK ===================== */

//     public function paymentCallback() {
//         if (!$this->isLoggedIn()) { $this->redirect('/login'); }
//         if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->redirect('/user/checkout'); }

//         $razorpayKeySecret = defined('RAZORPAY_KEY_SECRET') ? RAZORPAY_KEY_SECRET : '';
//         $paymentId         = $_POST['razorpay_payment_id'] ?? '';
//         $razorpayOrderId   = $_POST['razorpay_order_id']   ?? '';
//         $signature         = $_POST['razorpay_signature']  ?? '';
//         $internalOrderId   = $_POST['order_id']            ?? null;

//         if (!$paymentId || !$razorpayOrderId || !$signature || !$internalOrderId) {
//             $_SESSION['error'] = 'Invalid payment response.';
//             $this->redirect('/user/checkout');
//         }

//         $expected = hash_hmac('sha256', $razorpayOrderId . '|' . $paymentId, $razorpayKeySecret);
//         if (!hash_equals($expected, $signature)) {
//             error_log('Razorpay signature mismatch for order ' . $internalOrderId);
//             $_SESSION['error'] = 'Payment verification failed. Contact support.';
//             $this->redirect('/user/checkout');
//         }

//         $order = $this->orderModel->find((int) $internalOrderId);
//         if (!$order || $order['user_id'] != $_SESSION['user_id']) {
//             $_SESSION['error'] = 'Order not found.';
//             $this->redirect('/user/orders');
//         }

//         $this->orderModel->updatePaymentStatus($order['id'], 'paid', $paymentId);
//         $this->orderModel->updateStatus($order['id'], 'confirmed');

//         $orderDetails = $this->orderModel->getOrderWithItems($order['id']);
//         $this->updateProductStock($orderDetails['items']);
//         $this->cartModel->clearCart($_SESSION['user_id']);
//         unset($_SESSION['applied_coupon'], $_SESSION['pending_order_id']);

//         // ── Send order confirmation emails (customer + admin) ───────────────
//         $this->sendOrderConfirmationEmail($order['id']);

//         $_SESSION['success'] = 'Payment successful! Order confirmed.';
//         $this->redirect('/user/checkout/success/' . $order['order_number']);
//     }

//     /* ===================== SUCCESS PAGE ===================== */

//     public function success($orderNumber) {
//         if (!$this->isLoggedIn()) { $this->redirect('/login'); }

//         $order = $this->orderModel->getByOrderNumber($orderNumber);
//         if (!$order || $order['user_id'] != $_SESSION['user_id']) {
//             $_SESSION['error'] = 'Order not found';
//             $this->redirect('/');
//         }

//         $orderDetails = $this->orderModel->getOrderWithItems($order['id']);
//         $settings  = $this->settingModel->getAllAsArray();
//         $this->view('user/checkout/success', [
//             'title' => 'Order Confirmed',
//             'order' => $orderDetails,
//             'settings'     => $settings,
//         ]);
//     }

//     /* ===================== PRIVATE HELPERS ===================== */

//     /**
//      * Computes the full discount breakdown from a cart's items + subtotal.
//      * Same logic used both for the checkout page preview (index) and the
//      * real charge (process) — single source of truth, can't drift apart.
//      *
//      * Order of operations (matters for the exact numbers):
//      *   1. First-order discount = % of raw subtotal (only if isFirstOrder)
//      *   2. Base after first-order = subtotal - firstOrderDiscount
//      *   3. Multi-buy discount     = % of (base after first-order)
//      *   4. Prepaid discount       = per-product online_payment_discount sum
//      *                               + % of (base after first-order)
//      *      (multi-buy and prepaid are each computed off the SAME reduced
//      *      base — they don't compound on top of each other)
//      */
//     private function computeDiscountBreakdown(array $cartItems, float $subtotal, bool $isFirstOrder): array {
//         $totalQty = array_sum(array_map(fn($i) => (int) $i['quantity'], $cartItems));

//         $firstOrderDiscount = $isFirstOrder
//             ? round($subtotal * (self::FIRST_ORDER_DISCOUNT_PCT / 100), 2)
//             : 0.0;

//         $baseAfterFirstOrder = $subtotal - $firstOrderDiscount;

//         $qualifiesMultiBuy = $totalQty >= self::MULTI_BUY_MIN_QTY;
//         $multiBuyDiscount  = $qualifiesMultiBuy
//             ? round($baseAfterFirstOrder * (self::MULTI_BUY_DISCOUNT_PCT / 100), 2)
//             : 0.0;

//         // Existing per-product online discount (products.online_payment_discount),
//         // same mechanism you already had — preserved as-is, just added to the
//         // new flat prepaid %.
//         $perProductOnlineDiscount = 0.0;
//         foreach ($cartItems as $item) {
//             $perUnit = (float) ($item['online_payment_discount'] ?? 0);
//             $perProductOnlineDiscount += $perUnit * (int) $item['quantity'];
//         }
//         $perProductOnlineDiscount = round($perProductOnlineDiscount, 2);

//         $prepaidExtraDiscount = round($baseAfterFirstOrder * (self::PREPAID_DISCOUNT_PCT / 100), 2);
//         $prepaidDiscount      = round($perProductOnlineDiscount + $prepaidExtraDiscount, 2);

//         return [
//             'total_qty'              => $totalQty,
//             'qualifies_multi_buy'    => $qualifiesMultiBuy,
//             'first_order_discount'   => $firstOrderDiscount,
//             'base_after_first_order' => $baseAfterFirstOrder,
//             'multi_buy_discount'     => $multiBuyDiscount,
//             'prepaid_discount'       => $prepaidDiscount,
//         ];
//     }

//     private function validateCheckoutForm(): array {
//         $errors = [];

//         if (empty(trim($this->input('address_line1')))) $errors['address_line1'] = 'Address is required';
//         if (empty(trim($this->input('city'))))           $errors['city']          = 'City is required';
//         if (empty(trim($this->input('state'))))          $errors['state']         = 'State is required';

//         $pincode = trim($this->input('pincode'));
//         if (empty($pincode) || !preg_match('/^\d{6}$/', $pincode))
//             $errors['pincode'] = 'Pincode must be 6 digits';

//         $email = trim($this->input('email'));
//         if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL))
//             $errors['email'] = 'Valid email is required';

//         $phone = trim($this->input('phone'));
//         if (empty($phone) || !preg_match('/^\d{10}$/', $phone))
//             $errors['phone'] = 'Phone number must be 10 digits';

//         if (empty($this->input('payment_method')))
//             $errors['payment_method'] = 'Please select a payment method';

//         return $errors;
//     }

//     private function validateStock(array $cartItems): ?string {
//         foreach ($cartItems as $item) {
//             $product = $this->productModel->find($item['product_id']);
//             if (!$product || !$product['is_active']) {
//                 return "Product '{$item['product_name']}' is no longer available";
//             }
//             $available = $this->cartModel->getAvailableStock(
//                 (int) $item['product_id'],
//                 !empty($item['size_id']) ? (int) $item['size_id'] : null
//             );
//             if ($available < $item['quantity']) {
//                 return "Insufficient stock for '{$item['product_name']}'"
//                      . (!empty($item['size_code']) ? " (size: {$item['size_code']})" : '');
//             }
//         }
//         return null;
//     }

//     private function updateProductStock(array $orderItems): void {
//         $this->cartModel->deductStock($orderItems);
//     }

//     /**
//      * Send order confirmation email to the customer, then notify the admin.
//      * Each is wrapped in its own try/catch so a failure in one never blocks
//      * the other, and never blocks the checkout flow itself.
//      */
//     private function sendOrderConfirmationEmail(int $orderId): void {
//         try {
//             $order = $this->orderModel->getOrderWithItems($orderId);

//             if (!$order || empty($order['email'])) {
//                 return;
//             }

//             $settings = $this->settingModel->getAllAsArray();

//             $html = renderEmailTemplate('components/emails/order-confirmation', [
//                 'order'        => $order,
//                 'siteName'     => 'Altmod',
//                 'supportEmail' => defined('SMTP_FROM') ? SMTP_FROM : 'support@altmod.in',
//                 'settings'     => $settings,
//             ]);

//             sendEmail(
//                 $order['email'],
//                 $order['full_name'],
//                 'Order Confirmed — #' . $order['order_number'] . ' | Altmod',
//                 $html
//             );

//         } catch (\Throwable $e) {
//             error_log('Order confirmation email failed for order ' . $orderId . ': ' . $e->getMessage());
//         }

//         // ── Admin notification ──────────────────────────────────────────────
//         $this->sendAdminOrderNotificationEmail($orderId);
//     }

//     /**
//      * Notify the admin by email whenever a new order is placed (COD) or a
//      * payment is confirmed (online) — so admin knows about orders without
//      * having to open the admin panel.
//      */
//     private function sendAdminOrderNotificationEmail(int $orderId): void {
//         try {
//             $order = $this->orderModel->getOrderWithItems($orderId);

//             if (!$order) {
//                 error_log("Admin notification skipped for order {$orderId}: order not found.");
//                 return;
//             }

//             $settings = $this->settingModel->getAllAsArray();

//             $html = renderEmailTemplate('components/emails/admin-order-notification', [
//                 'order'    => $order,
//                 'siteName' => 'Altmod',
//                 'settings' => $settings,
//                 'adminUrl' => rtrim(BASE_URL, '/') . '/admin/orders/' . $order['id'],
//             ]);

//             $sent = sendEmail(
//                 self::ADMIN_NOTIFICATION_EMAIL,
//                 'Admin',
//                 '🔔 New Order — #' . $order['order_number'] . ' | Altmod',
//                 $html
//             );

//             if (!$sent) {
//                 error_log("Admin notification email returned false for order {$orderId} — check the sendEmail() error_log line just above this one for the SMTP-level reason.");
//             }

//         } catch (\Throwable $e) {
//             error_log('Admin order notification email failed for order ' . $orderId . ': ' . $e->getMessage());
//         }
//     }

//     private function isLoggedIn(): bool {
//         return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
//     }
// }




namespace Controllers;

use Models\Cart;
use Models\Order;
use Models\Product;
use Models\User;
use Models\Address;
use Models\Setting;
use Helpers\OffersCalculator;

class CheckoutController extends Controller {
    private $cartModel;
    private $orderModel;
    private $productModel;
    private $userModel;
    private $addressModel;
    private $settingModel;

    private const ADMIN_NOTIFICATION_EMAIL = 'web.altmod@gmail.com';

    public function __construct() {
        $this->cartModel    = new Cart();
        $this->orderModel   = new Order();
        $this->productModel = new Product();
        $this->userModel    = new User();
        $this->addressModel = new Address();
        $this->settingModel = new Setting();
    }

    /* ===================== CHECKOUT PAGE ===================== */

    public function index() {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Please login to proceed with checkout';
            $this->redirect('/login');
        }

        $userId      = $_SESSION['user_id'];
        $cartSummary = $this->cartModel->getCartSummary($userId);

        if ($cartSummary['total_items'] == 0) {
            $_SESSION['error'] = 'Your cart is empty';
            $this->redirect('/user/cart');
        }

        $user      = $this->userModel->find($userId);
        $addresses = $this->addressModel->getUserAddresses($userId);
        $settings  = $this->settingModel->getAllAsArray();

        $isFirstOrder = $this->orderModel->getOrderCountByUser($userId) === 0;
        $breakdown    = OffersCalculator::computeDiscountBreakdown(
            $cartSummary['items'], $cartSummary['subtotal'], $isFirstOrder
        );
        $amountToFreeShipping = max(0, OffersCalculator::FREE_SHIPPING_THRESHOLD - $cartSummary['subtotal']);

        $this->view('user/checkout/index', [
            'title'                 => 'Checkout',
            'cart_summary'          => $cartSummary,
            'user'                  => $user,
            'addresses'             => $addresses,
            'settings'              => $settings,
            'csrf_token'            => $this->generateCsrf(),
            'isFirstOrder'          => $isFirstOrder,
            'totalQty'              => $breakdown['total_qty'],
            'qualifiesMultiBuy'     => $breakdown['qualifies_multi_buy'],
            'firstOrderDiscount'    => $breakdown['first_order_discount'],
            'multiBuyDiscount'      => $breakdown['multi_buy_discount'],
            'prepaidDiscount'       => $breakdown['prepaid_discount'],
            'amountToFreeShipping'  => $amountToFreeShipping,
            'freeShippingThreshold' => OffersCalculator::FREE_SHIPPING_THRESHOLD,
            'flatShippingFee'       => OffersCalculator::FLAT_SHIPPING_FEE,
        ]);
    }

    /* ===================== PROCESS ORDER ===================== */

    public function process() {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Please login to proceed';
            $this->redirect('/login');
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/user/checkout');
        }

        $this->validateCsrf();

        $userId      = $_SESSION['user_id'];
        $cartSummary = $this->cartModel->getCartSummary($userId);

        if ($cartSummary['total_items'] == 0) {
            $_SESSION['error'] = 'Your cart is empty';
            $this->redirect('/user/cart');
        }

        // ── Donation ────────────────────────────────────────────────────────
        $donationAmount = max(0.0, (float) $this->input('donation_amount'));
        if ($donationAmount > 10000) $donationAmount = 0.0; // sanity cap

        $paymentMethod = $this->input('payment_method');

        // ── Discount breakdown — ALWAYS recomputed server-side via the
        //    shared OffersCalculator, ignoring anything posted from the
        //    client, so nothing here can be tampered with.
        $isFirstOrder = $this->orderModel->getOrderCountByUser($userId) === 0;
        $breakdown    = OffersCalculator::computeDiscountBreakdown(
            $cartSummary['items'], $cartSummary['subtotal'], $isFirstOrder
        );

        $firstOrderDiscount = $breakdown['first_order_discount'];
        $multiBuyDiscount   = $breakdown['multi_buy_discount'];
        $onlinePaymentDiscount = ($paymentMethod === 'online') ? $breakdown['prepaid_discount'] : 0.0;

        // ── Address validation ───────────────────────────────────────────────
        $selectedAddressId = (int) $this->input('selected_address_id');
        if ($selectedAddressId && !$this->addressModel->verifyUserAddress($userId, $selectedAddressId)) {
            $_SESSION['error'] = 'Invalid address selected.';
            $this->redirect('/user/checkout');
        }

        $errors = $this->validateCheckoutForm();
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $this->redirect('/user/checkout');
        }

        $stockError = $this->validateStock($cartSummary['items']);
        if ($stockError) {
            $_SESSION['error'] = $stockError;
            $this->redirect('/user/checkout');
        }

        $user = $this->userModel->find($userId);

        // ── Final total ──────────────────────────────────────────────────────
        // cart_summary['total'] = subtotal - existing product/cart discounts + shipping
        // Then subtract the first-order + multi-buy discounts (always, if they
        // qualify) and the prepaid discount (if online was selected), then add
        // any donation.
        $finalTotal = $cartSummary['total'] - $firstOrderDiscount - $multiBuyDiscount - $onlinePaymentDiscount + $donationAmount;
        if ($finalTotal < 0) $finalTotal = 0; // safety floor

        $orderData = [
            'user_id'                  => $userId,
            'full_name'                => $this->input('full_name') ?: ($user['name'] ?? ''),
            'email'                    => $this->input('email'),
            'phone'                    => $this->input('phone'),
            'address_line1'            => $this->input('address_line1'),
            'address_line2'            => $this->input('address_line2'),
            'city'                     => $this->input('city'),
            'state'                    => $this->input('state'),
            'pincode'                  => $this->input('pincode'),
            'country'                  => $this->input('country') ?: 'India',
            'subtotal'                 => $cartSummary['subtotal'],
            // existing cart/product-level discounts + first-order + multi-buy,
            // combined into the existing discount_amount column (no schema change)
            'discount_amount'          => round($cartSummary['total_savings'] + $firstOrderDiscount + $multiBuyDiscount, 2),
            'shipping_charge'          => $cartSummary['shipping_charge'],
            'online_payment_discount'  => $onlinePaymentDiscount,
            'donation_amount'          => $donationAmount,
            'total_amount'             => $finalTotal,
            'payment_method'           => $paymentMethod,
            'payment_status'           => 'pending',
            'order_status'             => 'pending',
            'order_notes'              => $this->input('order_notes'),
        ];

        $orderItems = [];
        foreach ($cartSummary['items'] as $item) {
            $orderItems[] = [
                'product_id'      => $item['product_id'],
                'size_id'         => $item['size_id'],
                'product_name'    => $item['product_name'],
                'size_name'       => $item['size_code'],
                'quantity'        => $item['quantity'],
                'base_price'      => $item['base_price'],
                'discount_amount' => $item['discount_amount'],
                'final_price'     => $item['final_price'],
            ];
        }

        $orderId = $this->orderModel->createOrder($orderData, $orderItems);
        if (!$orderId) {
            $_SESSION['error'] = 'Failed to place order. Please try again.';
            $this->redirect('/user/checkout');
        }

        $order = $this->orderModel->find($orderId);

        if ($paymentMethod === 'cod') {
            $this->updateProductStock($orderItems);
            $this->cartModel->clearCart($userId);
            unset($_SESSION['applied_coupon']);
            $this->orderModel->updateStatus($orderId, 'confirmed');

            // ── Send order confirmation emails (customer + admin) ───────────
            $this->sendOrderConfirmationEmail($orderId);

            $_SESSION['success'] = 'Order placed successfully!';
            $this->redirect('/user/checkout/success/' . $order['order_number']);
        } else {
            $_SESSION['pending_order_id'] = $orderId;
            $this->redirect('/user/checkout/payment/' . $order['order_number']);
        }
    }

    /* ===================== PAYMENT PAGE ===================== */

    public function payment($orderNumber) {
        if (!$this->isLoggedIn()) { $this->redirect('/login'); }

        $order = $this->orderModel->getByOrderNumber($orderNumber);
        
        if (!$order || $order['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = 'Order not found';
            $this->redirect('/user/orders');
        }
        if ($order['payment_status'] === 'paid') {
            $this->redirect('/user/checkout/success/' . $orderNumber);
        }

        $razorpayKeyId     = defined('RAZORPAY_KEY_ID')     ? RAZORPAY_KEY_ID     : '';
        $razorpayKeySecret = defined('RAZORPAY_KEY_SECRET') ? RAZORPAY_KEY_SECRET : '';
        // total_amount already includes donation and has online discount deducted
        $amountPaise       = (int) round($order['total_amount'] * 100);

        $ch = curl_init('https://api.razorpay.com/v1/orders');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode([
                'amount'          => $amountPaise,
                'currency'        => 'INR',
                'receipt'         => $order['order_number'],
                'payment_capture' => 1,
            ]),
            CURLOPT_USERPWD    => $razorpayKeyId . ':' . $razorpayKeySecret,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            error_log('Razorpay order creation failed: ' . $response);
            $_SESSION['error'] = 'Payment initialization failed. Please try again.';
            $this->redirect('/user/checkout');
        }

        $razorpayOrder = json_decode($response, true);
        $this->orderModel->update($order['id'], [
            'razorpay_order_id' => $razorpayOrder['id'],
            'updated_at'        => date('Y-m-d H:i:s'),
        ]);

        $settings = $this->settingModel->getAllAsArray();
        $this->view('user/checkout/payment', [
            'title'             => 'Payment',
            'order'             => $order,
            'razorpay_order_id' => $razorpayOrder['id'],
            'razorpay_key_id'   => $razorpayKeyId,
            'amount_paise'      => $amountPaise,
            'settings'          => $settings,
            'csrf_token'        => $this->generateCsrf(),
        ]);
    }

    /* ===================== PAYMENT CALLBACK ===================== */

    public function paymentCallback() {
        if (!$this->isLoggedIn()) { $this->redirect('/login'); }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->redirect('/user/checkout'); }

        $razorpayKeySecret = defined('RAZORPAY_KEY_SECRET') ? RAZORPAY_KEY_SECRET : '';
        $paymentId         = $_POST['razorpay_payment_id'] ?? '';
        $razorpayOrderId   = $_POST['razorpay_order_id']   ?? '';
        $signature         = $_POST['razorpay_signature']  ?? '';
        $internalOrderId   = $_POST['order_id']            ?? null;

        if (!$paymentId || !$razorpayOrderId || !$signature || !$internalOrderId) {
            $_SESSION['error'] = 'Invalid payment response.';
            $this->redirect('/user/checkout');
        }

        $expected = hash_hmac('sha256', $razorpayOrderId . '|' . $paymentId, $razorpayKeySecret);
        if (!hash_equals($expected, $signature)) {
            error_log('Razorpay signature mismatch for order ' . $internalOrderId);
            $_SESSION['error'] = 'Payment verification failed. Contact support.';
            $this->redirect('/user/checkout');
        }

        $order = $this->orderModel->find((int) $internalOrderId);
        if (!$order || $order['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = 'Order not found.';
            $this->redirect('/user/orders');
        }

        $this->orderModel->updatePaymentStatus($order['id'], 'paid', $paymentId);
        $this->orderModel->updateStatus($order['id'], 'confirmed');

        $orderDetails = $this->orderModel->getOrderWithItems($order['id']);
        $this->updateProductStock($orderDetails['items']);
        $this->cartModel->clearCart($_SESSION['user_id']);
        unset($_SESSION['applied_coupon'], $_SESSION['pending_order_id']);

        // ── Send order confirmation emails (customer + admin) ───────────────
        $this->sendOrderConfirmationEmail($order['id']);

        $_SESSION['success'] = 'Payment successful! Order confirmed.';
        $this->redirect('/user/checkout/success/' . $order['order_number']);
    }

    /* ===================== SUCCESS PAGE ===================== */

    public function success($orderNumber) {
        if (!$this->isLoggedIn()) { $this->redirect('/login'); }

        $order = $this->orderModel->getByOrderNumber($orderNumber);
        if (!$order || $order['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = 'Order not found';
            $this->redirect('/');
        }

        $orderDetails = $this->orderModel->getOrderWithItems($order['id']);
        $settings  = $this->settingModel->getAllAsArray();
        $this->view('user/checkout/success', [
            'title' => 'Order Confirmed',
            'order' => $orderDetails,
            'settings'     => $settings,
        ]);
    }

    /* ===================== PRIVATE HELPERS ===================== */

    private function validateCheckoutForm(): array {
        $errors = [];

        if (empty(trim($this->input('address_line1')))) $errors['address_line1'] = 'Address is required';
        if (empty(trim($this->input('city'))))           $errors['city']          = 'City is required';
        if (empty(trim($this->input('state'))))          $errors['state']         = 'State is required';

        $pincode = trim($this->input('pincode'));
        if (empty($pincode) || !preg_match('/^\d{6}$/', $pincode))
            $errors['pincode'] = 'Pincode must be 6 digits';

        $email = trim($this->input('email'));
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL))
            $errors['email'] = 'Valid email is required';

        $phone = trim($this->input('phone'));
        if (empty($phone) || !preg_match('/^\d{10}$/', $phone))
            $errors['phone'] = 'Phone number must be 10 digits';

        if (empty($this->input('payment_method')))
            $errors['payment_method'] = 'Please select a payment method';

        return $errors;
    }

    private function validateStock(array $cartItems): ?string {
        foreach ($cartItems as $item) {
            $product = $this->productModel->find($item['product_id']);
            if (!$product || !$product['is_active']) {
                return "Product '{$item['product_name']}' is no longer available";
            }
            $available = $this->cartModel->getAvailableStock(
                (int) $item['product_id'],
                !empty($item['size_id']) ? (int) $item['size_id'] : null
            );
            if ($available < $item['quantity']) {
                return "Insufficient stock for '{$item['product_name']}'"
                     . (!empty($item['size_code']) ? " (size: {$item['size_code']})" : '');
            }
        }
        return null;
    }

    private function updateProductStock(array $orderItems): void {
        $this->cartModel->deductStock($orderItems);
    }

    /**
     * Send order confirmation email to the customer, then notify the admin.
     * Each is wrapped in its own try/catch so a failure in one never blocks
     * the other, and never blocks the checkout flow itself.
     */
    private function sendOrderConfirmationEmail(int $orderId): void {
        try {
            $order = $this->orderModel->getOrderWithItems($orderId);

            if (!$order || empty($order['email'])) {
                return;
            }

            $settings = $this->settingModel->getAllAsArray();

            $html = renderEmailTemplate('components/emails/order-confirmation', [
                'order'        => $order,
                'siteName'     => 'Altmod',
                'supportEmail' => defined('SMTP_FROM') ? SMTP_FROM : 'support@altmod.in',
                'settings'     => $settings,
            ]);

            sendEmail(
                $order['email'],
                $order['full_name'],
                'Order Confirmed — #' . $order['order_number'] . ' | Altmod',
                $html
            );

        } catch (\Throwable $e) {
            error_log('Order confirmation email failed for order ' . $orderId . ': ' . $e->getMessage());
        }

        // ── Admin notification ──────────────────────────────────────────────
        $this->sendAdminOrderNotificationEmail($orderId);
    }

    /**
     * Notify the admin by email whenever a new order is placed (COD) or a
     * payment is confirmed (online) — so admin knows about orders without
     * having to open the admin panel.
     */
    private function sendAdminOrderNotificationEmail(int $orderId): void {
        try {
            $order = $this->orderModel->getOrderWithItems($orderId);

            if (!$order) {
                error_log("Admin notification skipped for order {$orderId}: order not found.");
                return;
            }

            $settings = $this->settingModel->getAllAsArray();

            $html = renderEmailTemplate('components/emails/admin-order-notification', [
                'order'    => $order,
                'siteName' => 'Altmod',
                'settings' => $settings,
                'adminUrl' => rtrim(BASE_URL, '/') . '/admin/orders/' . $order['id'],
            ]);

            $sent = sendEmail(
                self::ADMIN_NOTIFICATION_EMAIL,
                'Admin',
                '🔔 New Order — #' . $order['order_number'] . ' | Altmod',
                $html
            );

            if (!$sent) {
                error_log("Admin notification email returned false for order {$orderId} — check the sendEmail() error_log line just above this one for the SMTP-level reason.");
            }

        } catch (\Throwable $e) {
            error_log('Admin order notification email failed for order ' . $orderId . ': ' . $e->getMessage());
        }
    }

    private function isLoggedIn(): bool {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
}
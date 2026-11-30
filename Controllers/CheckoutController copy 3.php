<?php
namespace Controllers;

use Models\Cart;
use Models\Order;
use Models\Product;
use Models\User;
use Models\Address;
use Models\Setting;

class CheckoutController extends Controller {
    private $cartModel;
    private $orderModel;
    private $productModel;
    private $userModel;
    private $addressModel;
    private $settingModel;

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

        $this->view('user/checkout/index', [
            'title'        => 'Checkout',
            'cart_summary' => $cartSummary,
            'user'         => $user,
            'addresses'    => $addresses,
            'settings'     => $settings,
            'csrf_token'   => $this->generateCsrf(),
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

        // ── Validate selected address ────────────────────────────
        $selectedAddressId = (int)$this->input('selected_address_id');
        if ($selectedAddressId) {
            // Verify it belongs to this user
            if (!$this->addressModel->verifyUserAddress($userId, $selectedAddressId)) {
                $_SESSION['error'] = 'Invalid address selected.';
                $this->redirect('/user/checkout');
            }
            $addr = $this->addressModel->find($selectedAddressId);
        } else {
            // Address data came from a freshly-saved address (already in DB)
            // or the hidden fields were filled — fall through to manual validation
            $addr = null;
        }

        // ── Build order data from hidden fields ──────────────────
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

        $orderData = [
            'user_id'         => $userId,
            'full_name'       => $this->input('full_name') ?: ($this->userModel->find($userId)['name'] ?? ''),
            'email'           => $this->input('email'),
            'phone'           => $this->input('phone'),
            'address_line1'   => $this->input('address_line1'),
            'address_line2'   => $this->input('address_line2'),
            'city'            => $this->input('city'),
            'state'           => $this->input('state'),
            'pincode'         => $this->input('pincode'),
            'country'         => $this->input('country') ?: 'India',
            'subtotal'        => $cartSummary['subtotal'],
            'discount_amount' => $cartSummary['total_savings'],
            'shipping_charge' => $cartSummary['shipping_charge'],
            'total_amount'    => $cartSummary['total'],
            'payment_method'  => $this->input('payment_method'),
            'payment_status'  => 'pending',
            'order_status'    => 'pending',
            'order_notes'     => $this->input('order_notes'),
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

        if ($orderData['payment_method'] === 'cod') {
            $this->updateProductStock($orderItems);
            $this->cartModel->clearCart($userId);
            unset($_SESSION['applied_coupon']);
            $this->orderModel->updateStatus($orderId, 'confirmed');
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
        $amountPaise       = (int) round($order['total_amount'] * 100);

        $ch = curl_init('https://api.razorpay.com/v1/orders');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode([
                'amount' => $amountPaise, 'currency' => 'INR',
                'receipt' => $order['order_number'], 'payment_capture' => 1,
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
        $paymentId         = $_POST['razorpay_payment_id']  ?? '';
        $razorpayOrderId   = $_POST['razorpay_order_id']    ?? '';
        $signature         = $_POST['razorpay_signature']   ?? '';
        $internalOrderId   = $_POST['order_id']             ?? null;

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

        $order = $this->orderModel->find((int)$internalOrderId);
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
        $this->view('user/checkout/success', [
            'title' => 'Order Confirmed',
            'order' => $orderDetails,
        ]);
    }

    /* ===================== PRIVATE HELPERS ===================== */

    private function validateCheckoutForm(): array {
        $errors = [];

        if (empty(trim($this->input('address_line1')))) {
            $errors['address_line1'] = 'Address is required';
        }
        if (empty(trim($this->input('city')))) {
            $errors['city'] = 'City is required';
        }
        if (empty(trim($this->input('state')))) {
            $errors['state'] = 'State is required';
        }
        $pincode = trim($this->input('pincode'));
        if (empty($pincode) || !preg_match('/^\d{6}$/', $pincode)) {
            $errors['pincode'] = 'Pincode must be 6 digits';
        }

        $email = trim($this->input('email'));
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Valid email is required';
        }
        $phone = trim($this->input('phone'));
        if (empty($phone) || !preg_match('/^\d{10}$/', $phone)) {
            $errors['phone'] = 'Phone number must be 10 digits';
        }
        if (empty($this->input('payment_method'))) {
            $errors['payment_method'] = 'Please select a payment method';
        }

        return $errors;
    }

    private function validateStock(array $cartItems): ?string {
        foreach ($cartItems as $item) {
            $product = $this->productModel->find($item['product_id']);
            if (!$product || !$product['is_active']) {
                return "Product '{$item['product_name']}' is no longer available";
            }
            if ($product['stock'] < $item['quantity']) {
                return "Insufficient stock for '{$item['product_name']}'";
            }
        }
        return null;
    }

    private function updateProductStock(array $orderItems): void {
        foreach ($orderItems as $item) {
            $product = $this->productModel->find($item['product_id']);
            if ($product) {
                $this->productModel->update($item['product_id'], [
                    'stock' => max(0, $product['stock'] - $item['quantity']),
                ]);
            }
        }
    }

    private function isLoggedIn(): bool {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
}


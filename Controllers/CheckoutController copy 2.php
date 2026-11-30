<?php
namespace Controllers;

use Models\Cart;
use Models\Order;
use Models\Product;
use Models\User;
use Models\Setting;

class CheckoutController extends Controller {
    private $cartModel;
    private $orderModel;
    private $productModel;
    private $userModel;
    private $settingModel;
    
    public function __construct() {
        $this->cartModel = new Cart();
        $this->orderModel = new Order();
        $this->productModel = new Product();
        $this->userModel = new User();
        $this->settingModel = new Setting();
    }
    
    /**
     * Display checkout page
     */
    public function index() {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Please login to proceed with checkout';
            $this->redirect('/login');
        }
        
        $userId = $_SESSION['user_id'];
        
        // Get cart summary
        $cartSummary = $this->cartModel->getCartSummary($userId);
        
        // Check if cart is empty
        if ($cartSummary['total_items'] == 0) {
            $_SESSION['error'] = 'Your cart is empty';
            $this->redirect('/user/cart');
        }
        
        // Get user details
        $user = $this->userModel->find($userId);
        
        // Get user's saved addresses (if you have address management)
        // $addresses = $this->addressModel->getUserAddresses($userId);
        $settings = $this->settingModel->getAllAsArray();
        
        $this->view('user/checkout/index', [
            'title' => 'Checkout',
            'cart_summary' => $cartSummary,
            'user' => $user,
            'settings' => $settings,
            'csrf_token' => $this->generateCsrf()
        ]);
    }
    
    /**
     * Process checkout and create order
     */
    public function process() {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Please login to proceed';
            $this->redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/user/checkout');
        }

        $this->validateCsrf();

        $userId = $_SESSION['user_id'];

        $cartSummary = $this->cartModel->getCartSummary($userId);

        if ($cartSummary['total_items'] == 0) {
            $_SESSION['error'] = 'Your cart is empty';
            $this->redirect('/user/cart');
        }

        $errors = $this->validateCheckoutForm();

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old_input'] = $_POST;
            $this->redirect('/user/checkout');
        }

        $stockError = $this->validateStock($cartSummary['items']);
        if ($stockError) {
            $_SESSION['error'] = $stockError;
            $this->redirect('/user/checkout');
        }

        $orderData = [
            'user_id'         => $userId,
            'full_name'       => $this->input('full_name'),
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
            // COD — confirm immediately
            $this->updateProductStock($orderItems);
            $this->cartModel->clearCart($userId);
            unset($_SESSION['applied_coupon']);
            $this->orderModel->updateStatus($orderId, 'confirmed');
            $_SESSION['success'] = 'Order placed successfully!';
            $this->redirect('/user/checkout/success/' . $order['order_number']);
        } else {
            // Online — store order id in session, redirect to Razorpay page
            $_SESSION['pending_order_id'] = $orderId;
            $this->redirect('/user/checkout/payment/' . $order['order_number']);
        }
    }
    
    /**
     * Payment page for online payments
     */
    public function payment($orderNumber) {
        if (!$this->isLoggedIn()) {
            $this->redirect('/login');
        }

        $order = $this->orderModel->getByOrderNumber($orderNumber);

        if (!$order || $order['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = 'Order not found';
            $this->redirect('/user/orders');
        }

        if ($order['payment_status'] === 'paid') {
            $this->redirect('/user/checkout/success/' . $orderNumber);
        }

        // Create Razorpay order via REST API (no SDK needed)
        $razorpayKeyId     = defined('RAZORPAY_KEY_ID')     ? RAZORPAY_KEY_ID     : '';
        $razorpayKeySecret = defined('RAZORPAY_KEY_SECRET') ? RAZORPAY_KEY_SECRET : '';

        // Amount in paise (multiply by 100)
        $amountPaise = (int) round($order['total_amount'] * 100);

        $payload = json_encode([
            'amount'          => $amountPaise,
            'currency'        => 'INR',
            'receipt'         => $order['order_number'],
            'payment_capture' => 1,
        ]);

        $ch = curl_init('https://api.razorpay.com/v1/orders');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_USERPWD        => $razorpayKeyId . ':' . $razorpayKeySecret,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        ]);
        $response        = curl_exec($ch);
        $httpCode        = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            error_log('Razorpay order creation failed: ' . $response);
            $_SESSION['error'] = 'Payment initialization failed. Please try again.';
            $this->redirect('/user/checkout');
        }

        $razorpayOrder = json_decode($response, true);

        // Persist the Razorpay order ID for verification later
        $this->orderModel->update($order['id'], [
            'razorpay_order_id' => $razorpayOrder['id'],
            'updated_at'        => date('Y-m-d H:i:s'),
        ]);

        $settings = $this->settingModel->getAllAsArray();

        $this->view('user/checkout/payment', [
            'title'              => 'Payment',
            'order'              => $order,
            'razorpay_order_id'  => $razorpayOrder['id'],
            'razorpay_key_id'    => $razorpayKeyId,
            'amount_paise'       => $amountPaise,
            'settings'           => $settings,
            'csrf_token'         => $this->generateCsrf(),
        ]);
    }
    
    /**
     * Handle payment callback (Razorpay/PayU webhook)
     */
    public function paymentCallback() {
        if (!$this->isLoggedIn()) {
            $this->redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/user/checkout');
        }

        $razorpayKeySecret    = defined('RAZORPAY_KEY_SECRET') ? RAZORPAY_KEY_SECRET : '';
        $razorpayPaymentId    = $_POST['razorpay_payment_id']    ?? '';
        $razorpayOrderId      = $_POST['razorpay_order_id']      ?? '';
        $razorpaySignature    = $_POST['razorpay_signature']      ?? '';
        $internalOrderId      = $_POST['order_id']               ?? null;

        if (!$razorpayPaymentId || !$razorpayOrderId || !$razorpaySignature || !$internalOrderId) {
            $_SESSION['error'] = 'Invalid payment response.';
            $this->redirect('/user/checkout');
        }

        // Verify HMAC-SHA256 signature
        $expectedSignature = hash_hmac(
            'sha256',
            $razorpayOrderId . '|' . $razorpayPaymentId,
            $razorpayKeySecret
        );

        if (!hash_equals($expectedSignature, $razorpaySignature)) {
            error_log('Razorpay signature mismatch for order ' . $internalOrderId);
            $_SESSION['error'] = 'Payment verification failed. Contact support.';
            $this->redirect('/user/checkout');
        }

        // Signature valid — mark order as paid
        $order = $this->orderModel->find((int) $internalOrderId);

        if (!$order || $order['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = 'Order not found.';
            $this->redirect('/user/orders');
        }

        $this->orderModel->updatePaymentStatus(
            $order['id'],
            'paid',
            $razorpayPaymentId
        );
        $this->orderModel->updateStatus($order['id'], 'confirmed');

        // Now deduct stock and clear cart (deferred from process() for online payments)
        $orderDetails = $this->orderModel->getOrderWithItems($order['id']);
        $this->updateProductStock($orderDetails['items']);
        $this->cartModel->clearCart($_SESSION['user_id']);
        unset($_SESSION['applied_coupon'], $_SESSION['pending_order_id']);

        $_SESSION['success'] = 'Payment successful! Order confirmed.';
        $this->redirect('/user/checkout/success/' . $order['order_number']);
    }
    
    /**
     * Order success page
     */
    public function success($orderNumber) {
        if (!$this->isLoggedIn()) {
            $this->redirect('/login');
        }
        
        $order = $this->orderModel->getByOrderNumber($orderNumber);
        
        if (!$order || $order['user_id'] != $_SESSION['user_id']) {
            $_SESSION['error'] = 'Order not found';
            $this->redirect('/');
        }
        
        // Get order with items
        $orderDetails = $this->orderModel->getOrderWithItems($order['id']);
        
        $this->view('user/checkout/success', [
            'title' => 'Order Confirmed',
            'order' => $orderDetails
        ]);
    }
    
    /**
     * Validate checkout form
     */
    private function validateCheckoutForm() {
        $errors = [];
        
        // Full name
        if (empty(trim($this->input('full_name')))) {
            $errors['full_name'] = 'Full name is required';
        }
        
        // Email
        $email = trim($this->input('email'));
        if (empty($email)) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        }
        
        // Phone
        $phone = trim($this->input('phone'));
        if (empty($phone)) {
            $errors['phone'] = 'Phone number is required';
        } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
            $errors['phone'] = 'Phone number must be 10 digits';
        }
        
        // Address
        if (empty(trim($this->input('address_line1')))) {
            $errors['address_line1'] = 'Address is required';
        }
        
        // City
        if (empty(trim($this->input('city')))) {
            $errors['city'] = 'City is required';
        }
        
        // State
        if (empty(trim($this->input('state')))) {
            $errors['state'] = 'State is required';
        }
        
        // Pincode
        $pincode = trim($this->input('pincode'));
        if (empty($pincode)) {
            $errors['pincode'] = 'Pincode is required';
        } elseif (!preg_match('/^[0-9]{6}$/', $pincode)) {
            $errors['pincode'] = 'Pincode must be 6 digits';
        }
        
        // Payment method
        if (empty($this->input('payment_method'))) {
            $errors['payment_method'] = 'Please select a payment method';
        }
        
        return $errors;
    }
    
    /**
     * Validate stock availability
     */
    private function validateStock($cartItems) {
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
    
    /**
     * Update product stock after order
     */
    private function updateProductStock($orderItems) {
        foreach ($orderItems as $item) {
            $product = $this->productModel->find($item['product_id']);
            
            if ($product) {
                $newStock = $product['stock'] - $item['quantity'];
                $this->productModel->update($item['product_id'], [
                    'stock' => max(0, $newStock)
                ]);
            }
        }
    }
    
    /**
     * Helper method to check if user is logged in
     */
    private function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
}
?>
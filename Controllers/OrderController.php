<?php

namespace Controllers;

use Models\Order;
use Models\OrderItem;
use Models\OrderReturnDetail;
use Models\Setting;

class OrderController extends Controller {
    private $orderModel;
    private $orderItemModel;
    private $returnDetailModel;
    private $settingModel;
    
    public function __construct() {
        $this->orderModel = new Order();
        $this->orderItemModel = new OrderItem();
        $this->returnDetailModel = new OrderReturnDetail();
        $this->settingModel = new Setting();
    }
    
    /**
     * Display all user orders
     */
    public function index() {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Please login to view orders';
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        
        // Get all orders
        $orders = $this->orderModel->getUserOrders($userId);
        $settings = $this->settingModel->getAllAsArray();
        
        $data = [
            'title' => 'My Orders',
            'orders' => $orders,
            'settings' => $settings,
        ];
        
        $this->view('user/orders/index', $data);
    }
    
    /**
     * Display single order details
     */
    public function show($orderId) {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Please login to view order details';
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        
        $settings = $this->settingModel->getAllAsArray();
        // Get order details
        $order = $this->orderModel->getOrderDetails($orderId);
        $returnDetail = $this->returnDetailModel->getByOrderId($orderId);
        
        if (!$order || $order['user_id'] != $userId) {
            $_SESSION['error'] = 'Order not found';
            header('Location: ' . BASE_URL . '/orders');
            exit;
        }
        
        // Get order items
        $orderItems = $this->orderItemModel->getOrderItems($orderId);
        
        $data = [
            'title' => 'Order Details - ' . $order['order_number'],
            'order' => $order,
            'order_items' => $orderItems,
            'settings' => $settings,
            'return_detail' => $returnDetail,
        ];
        
        $this->view('user/orders/show', $data);
    }
    
    /**
     * Cancel order
     */
    public function cancel($orderId) {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Unauthorized';
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        
        // Get order
        $order = $this->orderModel->findById($orderId);
        
        if (!$order || $order['user_id'] != $userId) {
            $_SESSION['error'] = 'Order not found';
            header('Location: ' . BASE_URL . '/orders');
            exit;
        }
        
        // Check if order can be cancelled
        if (!in_array($order['order_status'], ['pending', 'confirmed'])) {
            $_SESSION['error'] = 'This order cannot be cancelled';
            header('Location: ' . BASE_URL . '/orders/' . $orderId);
            exit;
        }
        
        // Cancel order
        if ($this->orderModel->updateOrderStatus($orderId, 'cancelled')) {
            // Restore stock
            $orderItems = $this->orderItemModel->getOrderItems($orderId);
            $productModel = new \Models\Product();
            foreach ($orderItems as $item) {
                $productModel->updateStock($item['product_id'], $item['quantity']);
            }
            
            $_SESSION['success'] = 'Order cancelled successfully';
        } else {
            $_SESSION['error'] = 'Failed to cancel order';
        }
        
        header('Location: ' . BASE_URL . '/orders/' . $orderId);
        exit;
    }
    
    /**
     * Download invoice
     */
    public function invoice($orderId) {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Unauthorized';
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        
        // Get order details
        $order = $this->orderModel->getOrderDetails($orderId);
        
        if (!$order || $order['user_id'] != $userId) {
            $_SESSION['error'] = 'Order not found';
            header('Location: ' . BASE_URL . '/orders');
            exit;
        }
        
        // Get order items
        $orderItems = $this->orderItemModel->getOrderItems($orderId);
        
        $data = [
            'order' => $order,
            'order_items' => $orderItems
        ];
        
        $this->view('user/orders/invoice', $data);
    }


    /**
     * User return request (GET form / POST submit)
     * 3-day window. COD → collect Bank/UPI (validated, stored securely).
     */
    public function returnOrder($orderId) {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Unauthorized';
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $userId = (int) $_SESSION['user_id'];
        $settings = $this->settingModel->getAllAsArray();
        $order  = $this->orderModel->find($orderId);

        if (!$order || (int)$order['user_id'] !== $userId) {
            $_SESSION['error'] = 'Order not found';
            header('Location: ' . BASE_URL . '/user/orders');
            exit;
        }

        if (!$this->orderModel->canReturn($orderId, $userId)) {
            $_SESSION['error'] = 'This order is not eligible for return. Returns are allowed only within 3 days of delivery.';
            header('Location: ' . BASE_URL . '/user/orders/' . $orderId);
            exit;
        }

        // Already submitted return details?
        $existingReturn = $this->returnDetailModel->getByOrderId($orderId);
        if ($existingReturn) {
            $_SESSION['error'] = 'Return request already submitted for this order.';
            header('Location: ' . BASE_URL . '/user/orders/' . $orderId);
            exit;
        }

        $isCod = ($order['payment_method'] ?? '') === 'cod';

        // ── POST ────────────────────────────────────────────────
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $reason = trim($_POST['return_reason'] ?? '');
            $notes  = trim($_POST['return_notes'] ?? '');

            if ($reason === '') {
                $_SESSION['error'] = 'Please select a return reason.';
                header('Location: ' . BASE_URL . '/user/orders/return/' . $orderId);
                exit;
            }

            $refundMethod = null;
            $upiId        = null;
            $holderName   = null;
            $accountNo    = null;
            $ifsc         = null;
            $bankName     = null;

            if ($isCod) {
                $refundMethod = $_POST['refund_method'] ?? '';

                if (!in_array($refundMethod, ['upi', 'bank'], true)) {
                    $_SESSION['error'] = 'Please select UPI or Bank transfer.';
                    header('Location: ' . BASE_URL . '/user/orders/return/' . $orderId);
                    exit;
                }

                if ($refundMethod === 'upi') {
                    $upiId = strtolower(trim($_POST['upi_id'] ?? ''));
                    // UPI format: name@bank (letters, numbers, ., -, _)
                    if (!preg_match('/^[a-z0-9.\-_]{2,256}@[a-z]{2,64}$/i', $upiId)) {
                        $_SESSION['error'] = 'Please enter a valid UPI ID (e.g. name@oksbi).';
                        header('Location: ' . BASE_URL . '/user/orders/return/' . $orderId);
                        exit;
                    }
                } else {
                    $holderName = trim($_POST['account_holder_name'] ?? '');
                    $accountNo  = preg_replace('/\s+/', '', $_POST['account_number'] ?? '');
                    $ifsc       = strtoupper(trim($_POST['ifsc_code'] ?? ''));
                    $bankName   = trim($_POST['bank_name'] ?? '');

                    if ($holderName === '' || strlen($holderName) < 3) {
                        $_SESSION['error'] = 'Please enter valid account holder name.';
                        header('Location: ' . BASE_URL . '/user/orders/return/' . $orderId);
                        exit;
                    }
                    if (!preg_match('/^\d{9,18}$/', $accountNo)) {
                        $_SESSION['error'] = 'Account number must be 9–18 digits only.';
                        header('Location: ' . BASE_URL . '/user/orders/return/' . $orderId);
                        exit;
                    }
                    if (!preg_match('/^[A-Z]{4}0[A-Z0-9]{6}$/', $ifsc)) {
                        $_SESSION['error'] = 'Please enter a valid IFSC code (e.g. SBIN0001234).';
                        header('Location: ' . BASE_URL . '/user/orders/return/' . $orderId);
                        exit;
                    }
                    if ($bankName === '') {
                        $_SESSION['error'] = 'Please enter bank name.';
                        header('Location: ' . BASE_URL . '/user/orders/return/' . $orderId);
                        exit;
                    }
                }
            }

            // 1) Mark order returned
            if (!$this->orderModel->returnOrder($orderId, $reason . ($notes !== '' ? ' | ' . $notes : ''))) {
                $_SESSION['error'] = 'Failed to submit return request. Please try again.';
                header('Location: ' . BASE_URL . '/user/orders/' . $orderId);
                exit;
            }

            // 2) Mark items returned
            $items = $this->orderItemModel->getOrderItems($orderId);
            foreach ($items as $item) {
                $this->orderItemModel->markReturned((int)$item['id']);
            }

            // 3) Save refund details (COD only)
            if ($isCod) {
                $this->returnDetailModel->createForOrder([
                    'order_id'             => $orderId,
                    'user_id'              => $userId,
                    'refund_method'        => $refundMethod,
                    'upi_id'               => $upiId,
                    'account_holder_name'  => $holderName,
                    'account_number'       => $accountNo,
                    'ifsc_code'            => $ifsc,
                    'bank_name'            => $bankName,
                    'return_reason'        => $reason,
                    'return_notes'         => $notes !== '' ? $notes : null,
                ]);
            } else {
                // Online — still store reason for record (optional, no bank fields)
                $this->returnDetailModel->createForOrder([
                    'order_id'      => $orderId,
                    'user_id'       => $userId,
                    'refund_method' => 'upi', // placeholder; refund goes to original method
                    'return_reason' => $reason,
                    'return_notes'  => $notes !== '' ? $notes : null,
                ]);
            }

            $_SESSION['success'] = 'Return request submitted successfully. We will review and process your refund after inspection.';
            header('Location: ' . BASE_URL . '/user/orders/' . $orderId);
            exit;
        }

        // ── GET form 
        $orderItems = $this->orderItemModel->getOrderItems($orderId);

        $data = [
            'title'       => 'Return Order - ' . $order['order_number'],
            'order'       => $order,
            'order_items' => $orderItems,
            'is_cod'      => $isCod,
            'settings' => $settings,
        ];

        $this->view('user/orders/return', $data);
    }



    
    /**
     * Helper method to check if user is logged in
     */
    private function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }




}
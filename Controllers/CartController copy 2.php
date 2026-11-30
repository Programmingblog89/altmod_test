<?php
namespace Controllers;

use Models\Cart;
use Models\Product;
use Models\Setting;

class CartController extends Controller {

    private $cartModel;
    private $productModel;
    private $settingModel;

    public function __construct() {
        $this->cartModel    = new Cart();
        $this->productModel = new Product();
        $this->settingModel = new Setting();
    }

    // =========================================================================
    // Public actions
    // =========================================================================

    /**
     * Cart page
     */
    public function index() {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Please login to view your cart';
            $this->redirect('/login');
        }

        $userId = $_SESSION['user_id'];
        $this->cartModel->validateCart($userId);

        $cartSummary = $this->cartModel->getCartSummary($userId);
        $settings    = $this->settingModel->getAllAsArray();

        $this->view('user/cart/index', [
            'title'        => 'Shopping Cart',
            'cart_items'   => $cartSummary['items'],
            'cart_summary' => $cartSummary,
            'settings'     => $settings,
            'csrf_token'   => $this->generateCsrf(),
        ]);
    }

    /**
     * Add to cart — AJAX POST
     *
     * Business rules
     * ──────────────
     * • Product MUST exist and be active.
     * • If the product has sizes (product_sizes rows), size_id is REQUIRED.
     * • Same product + same size  → returns already_in_cart = true.
     * • Same product + diff size  → new cart row (allowed, different price).
     * • Products without sizes    → one row per product.
     */
    public function add() {
        ob_start();

        try {
            header('Content-Type: application/json');

            // Auth
            if (!$this->isLoggedIn()) {
                ob_clean();
                echo json_encode(['success' => false, 'message' => 'Please login to add items to cart']);
                exit;
            }

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                ob_clean();
                echo json_encode(['success' => false, 'message' => 'Invalid request method']);
                exit;
            }

            // Input
            $productId = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
            $sizeId    = isset($_POST['size_id'])    ? (int) $_POST['size_id']    : null;
            $quantity  = isset($_POST['quantity'])   ? (int) $_POST['quantity']   : 1;
            $userId    = $_SESSION['user_id'];

            if ($productId <= 0) {
                ob_clean();
                echo json_encode(['success' => false, 'message' => 'Product ID is required']);
                exit;
            }

            if ($quantity < 1) {
                ob_clean();
                echo json_encode(['success' => false, 'message' => 'Invalid quantity']);
                exit;
            }

            // Product check
            $product = $this->productModel->find($productId);
            if (!$product || empty($product['is_active'])) {
                ob_clean();
                echo json_encode(['success' => false, 'message' => 'Product not found or unavailable']);
                exit;
            }

            // ── SERVER-SIDE SIZE GATE ─────────────────────────────────────────
            // Ask the Product model whether this product has any size rows.
            // If it does, size_id must be provided by the client.
            $hasSizes = $this->productModel->hasSizes($productId);

            if ($hasSizes && (!$sizeId || $sizeId <= 0)) {
                ob_clean();
                echo json_encode([
                    'success'    => false,
                    'needs_size' => true,
                    'message'    => 'Please select a size before adding to cart',
                ]);
                exit;
            }

            // If a size was sent, verify it actually belongs to this product
            if ($sizeId) {
                if (!$this->productModel->isSizeValid($productId, $sizeId)) {
                    ob_clean();
                    echo json_encode(['success' => false, 'message' => 'Invalid size selected for this product']);
                    exit;
                }
            }

            // Stock check
            if ($product['stock'] < $quantity) {
                ob_clean();
                echo json_encode(['success' => false, 'message' => 'Insufficient stock available']);
                exit;
            }

            // Add — model returns { exists, cart_id, message }
            $result = $this->cartModel->addToCart($userId, $productId, $sizeId, $quantity);
            $count  = $this->cartModel->getItemCount($userId);

            ob_clean();

            if (!$result['cart_id']) {
                echo json_encode(['success' => false, 'message' => 'Failed to add product to cart']);
                exit;
            }

            if ($result['exists']) {
                // Exact duplicate (same product, same size)
                echo json_encode([
                    'success'         => false,
                    'already_in_cart' => true,
                    'message'         => 'This product with the selected size is already in your cart',
                    'cart_count'      => $count,
                ]);
            } else {
                echo json_encode([
                    'success'    => true,
                    'message'    => 'Product added to cart successfully',
                    'cart_count' => $count,
                ]);
            }

        } catch (\Exception $e) {
            ob_clean();
            error_log('CartController::add — ' . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again.']);
        }

        exit;
    }

    /**
     * Update quantity — AJAX POST
     */
    public function update() {
        header('Content-Type: application/json');

        if (!$this->isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $cartId   = isset($_POST['cart_id'])  ? (int) $_POST['cart_id']  : 0;
        $quantity = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 1;
        $userId   = $_SESSION['user_id'];

        if ($cartId <= 0) {
            echo json_encode(['success' => false, 'message' => 'Cart ID is required']);
            exit;
        }

        if ($quantity < 1) {
            echo json_encode(['success' => false, 'message' => 'Invalid quantity']);
            exit;
        }

        $cartItem = $this->cartModel->getByUserAndId($userId, $cartId);
        if (!$cartItem) {
            echo json_encode(['success' => false, 'message' => 'Cart item not found']);
            exit;
        }

        $product = $this->productModel->find($cartItem['product_id']);
        if ($product['stock'] < $quantity) {
            echo json_encode(['success' => false, 'message' => 'Insufficient stock']);
            exit;
        }

        if ($this->cartModel->updateQuantity($cartId, $quantity)) {
            $summary     = $this->cartModel->getCartSummary($userId);
            $updatedItem = null;
            foreach ($summary['items'] as $item) {
                if ($item['id'] == $cartId) { $updatedItem = $item; break; }
            }

            echo json_encode([
                'success'       => true,
                'message'       => 'Cart updated successfully',
                'item_total'    => $updatedItem['item_total']   ?? 0,
                'item_savings'  => $updatedItem['item_savings'] ?? 0,
                'cart_subtotal' => $summary['subtotal'],
                'cart_savings'  => $summary['total_savings'],
                'cart_shipping' => $summary['shipping_charge'],
                'cart_total'    => $summary['total'],
                'cart_count'    => $summary['total_items'],
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update cart']);
        }

        exit;
    }

    /**
     * Remove item — AJAX POST
     */
    public function remove() {
        header('Content-Type: application/json');

        if (!$this->isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $cartId = isset($_POST['cart_id']) ? (int) $_POST['cart_id'] : 0;
        $userId = $_SESSION['user_id'];

        if ($cartId <= 0) {
            echo json_encode(['success' => false, 'message' => 'Cart ID is required']);
            exit;
        }

        if ($this->cartModel->deleteByUserAndId($userId, $cartId)) {
            $count   = $this->cartModel->getItemCount($userId);
            $summary = $this->cartModel->getCartSummary($userId);

            echo json_encode([
                'success'       => true,
                'message'       => 'Product removed from cart',
                'cart_count'    => $count,
                'cart_subtotal' => $summary['subtotal'],
                'cart_savings'  => $summary['total_savings'],
                'cart_shipping' => $summary['shipping_charge'],
                'cart_total'    => $summary['total'],
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to remove product']);
        }

        exit;
    }

    /**
     * Cart item count — AJAX GET (used to refresh nav badge)
     */
    public function count() {
        ob_start();
        try {
            header('Content-Type: application/json');
            $count = $this->isLoggedIn()
                ? $this->cartModel->getItemCount($_SESSION['user_id'])
                : 0;
            ob_clean();
            echo json_encode(['count' => $count]);
        } catch (\Exception $e) {
            ob_clean();
            echo json_encode(['count' => 0]);
        }
        exit;
    }

    /**
     * Apply coupon — AJAX POST
     */
    public function applyCoupon() {
        header('Content-Type: application/json');

        if (!$this->isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $couponCode = trim($_POST['coupon_code'] ?? '');
        if (empty($couponCode)) {
            echo json_encode(['success' => false, 'message' => 'Please enter a coupon code']);
            exit;
        }

        $result = $this->cartModel->applyCoupon($_SESSION['user_id'], $couponCode);

        if ($result['success']) {
            $summary = $this->cartModel->getCartSummary($_SESSION['user_id']);
            echo json_encode([
                'success'       => true,
                'message'       => $result['message'],
                'cart_subtotal' => $summary['subtotal'],
                'cart_savings'  => $summary['total_savings'],
                'cart_total'    => $summary['total'],
            ]);
        } else {
            echo json_encode($result);
        }

        exit;
    }

    /**
     * Remove coupon — AJAX POST
     */
    public function removeCoupon() {
        header('Content-Type: application/json');

        if (!$this->isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        unset($_SESSION['applied_coupon']);
        $summary = $this->cartModel->getCartSummary($_SESSION['user_id']);

        echo json_encode([
            'success'       => true,
            'message'       => 'Coupon removed',
            'cart_subtotal' => $summary['subtotal'],
            'cart_savings'  => $summary['total_savings'],
            'cart_total'    => $summary['total'],
        ]);

        exit;
    }

    /**
     * Clear entire cart — POST → redirect
     */
    public function clear() {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Unauthorized';
            $this->redirect('/login');
        }

        if ($this->cartModel->clearCart($_SESSION['user_id'])) {
            $_SESSION['success'] = 'Cart cleared successfully';
        } else {
            $_SESSION['error'] = 'Failed to clear cart';
        }

        $this->redirect('/user/cart');
    }

    // =========================================================================
    // Private helpers
    // =========================================================================

    private function isLoggedIn(): bool {
        return !empty($_SESSION['user_id']);
    }
}
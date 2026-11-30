<?php
// Controllers/CartController.php
namespace Controllers;

use Models\Cart;
use Models\Product;
use Models\Setting;

class CartController extends Controller {
    private $cartModel;
    private $productModel;
    private $settingModel;
    
    public function __construct() {
        $this->cartModel = new Cart();
        $this->productModel = new Product();
        $this->settingModel = new Setting();
    }
    
    /**
     * Display cart page
     */
    public function index() {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Please login to view your cart';
            $this->redirect('/login');
        }
        
        $userId = $_SESSION['user_id'];
        
        // Validate cart (remove inactive products)
        $this->cartModel->validateCart($userId);
        
        // Get cart summary with discounts
        $cartSummary = $this->cartModel->getCartSummary($userId);
        $settings = $this->settingModel->getAllAsArray();
        
        $this->view('user/cart/index', [
            'title' => 'Shopping Cart',
            'cart_items' => $cartSummary['items'],
            'cart_summary' => $cartSummary,
            'settings' => $settings,
            'csrf_token' => $this->generateCsrf()
        ]);
    }
    
    /**
     * Add to cart (AJAX)
     */
    public function add() {
        ob_start();
        
        try {
            header('Content-Type: application/json');
            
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
            
            $productId = $_POST['product_id'] ?? null;
            $sizeId = $_POST['size_id'] ?? null;
            $quantity = intval($_POST['quantity'] ?? 1);
            $userId = $_SESSION['user_id'];
            
            if (!$productId) {
                ob_clean();
                echo json_encode(['success' => false, 'message' => 'Product ID is required']);
                exit;
            }
            
            if ($quantity < 1) {
                ob_clean();
                echo json_encode(['success' => false, 'message' => 'Invalid quantity']);
                exit;
            }
            
            // Check if product exists and is active
            $product = $this->productModel->find($productId);
            if (!$product || !$product['is_active']) {
                ob_clean();
                echo json_encode(['success' => false, 'message' => 'Product not found']);
                exit;
            }
            
            // Check stock
            if ($product['stock'] < $quantity) {
                ob_clean();
                echo json_encode(['success' => false, 'message' => 'Insufficient stock']);
                exit;
            }
            
            // Add to cart
            $result = $this->cartModel->addToCart($userId, $productId, $sizeId, $quantity);
            
            if ($result['cart_id']) {
                $count = $this->cartModel->getItemCount($userId);
                ob_clean();
                
                if ($result['exists']) {
                    echo json_encode([
                        'success' => false,
                        'already_in_cart' => true,
                        'message' => 'This product is already in your cart',
                        'cart_count' => $count
                    ]);
                } else {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Product added to cart successfully',
                        'cart_count' => $count
                    ]);
                }
            } else {
                ob_clean();
                echo json_encode(['success' => false, 'message' => 'Failed to add product to cart']);
            }
            
        } catch (\Exception $e) {
            ob_clean();
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        
        exit;
    }
    
    /**
     * Update cart quantity (AJAX)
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
        
        $cartId = $_POST['cart_id'] ?? null;
        $quantity = intval($_POST['quantity'] ?? 1);
        $userId = $_SESSION['user_id'];
        
        if (!$cartId) {
            echo json_encode(['success' => false, 'message' => 'Cart ID is required']);
            exit;
        }
        
        if ($quantity < 1) {
            echo json_encode(['success' => false, 'message' => 'Invalid quantity']);
            exit;
        }
        
        // Get cart item
        $cartItem = $this->cartModel->getByUserAndId($userId, $cartId);
        
        if (!$cartItem) {
            echo json_encode(['success' => false, 'message' => 'Cart item not found']);
            exit;
        }
        
        // Check stock
        $product = $this->productModel->find($cartItem['product_id']);
        if ($product['stock'] < $quantity) {
            echo json_encode(['success' => false, 'message' => 'Insufficient stock']);
            exit;
        }
        
        // Update quantity
        $result = $this->cartModel->updateQuantity($cartId, $quantity);
        
        if ($result) {
            // Get updated cart summary
            $cartSummary = $this->cartModel->getCartSummary($userId);
            
            // Find the updated item
            $updatedItem = null;
            foreach ($cartSummary['items'] as $item) {
                if ($item['id'] == $cartId) {
                    $updatedItem = $item;
                    break;
                }
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Cart updated successfully',
                'item_total' => $updatedItem['item_total'] ?? 0,
                'item_savings' => $updatedItem['item_savings'] ?? 0,
                'cart_subtotal' => $cartSummary['subtotal'],
                'cart_savings' => $cartSummary['total_savings'],
                'cart_shipping' => $cartSummary['shipping_charge'],
                'cart_total' => $cartSummary['total'],
                'cart_count' => $cartSummary['total_items']
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update cart']);
        }
        exit;
    }
    
    /**
     * Remove from cart (AJAX)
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
        
        $cartId = $_POST['cart_id'] ?? null;
        $userId = $_SESSION['user_id'];
        
        if (!$cartId) {
            echo json_encode(['success' => false, 'message' => 'Cart ID is required']);
            exit;
        }
        
        $result = $this->cartModel->deleteByUserAndId($userId, $cartId);
        
        if ($result) {
            $count = $this->cartModel->getItemCount($userId);
            $cartSummary = $this->cartModel->getCartSummary($userId);
            
            echo json_encode([
                'success' => true,
                'message' => 'Product removed from cart',
                'cart_count' => $count,
                'cart_subtotal' => $cartSummary['subtotal'],
                'cart_savings' => $cartSummary['total_savings'],
                'cart_shipping' => $cartSummary['shipping_charge'],
                'cart_total' => $cartSummary['total']
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to remove product']);
        }
        exit;
    }

    /**
     * Get cart count (AJAX)
     */
    public function count() {
        ob_start();
        
        try {
            header('Content-Type: application/json');
            
            if (!$this->isLoggedIn()) {
                ob_clean();
                echo json_encode(['count' => 0]);
                exit;
            }
            
            $userId = $_SESSION['user_id'];
            $count = $this->cartModel->getItemCount($userId);
            
            ob_clean();
            echo json_encode(['count' => $count]);
            
        } catch (\Exception $e) {
            ob_clean();
            echo json_encode(['count' => 0]);
        }
        
        exit;
    }
    
    /**
     * Apply coupon code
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
        $userId = $_SESSION['user_id'];
        
        if (empty($couponCode)) {
            echo json_encode(['success' => false, 'message' => 'Please enter a coupon code']);
            exit;
        }
        
        $result = $this->cartModel->applyCoupon($userId, $couponCode);
        
        if ($result['success']) {
            // Get updated cart summary
            $cartSummary = $this->cartModel->getCartSummary($userId);
            
            echo json_encode([
                'success' => true,
                'message' => $result['message'],
                'cart_subtotal' => $cartSummary['subtotal'],
                'cart_savings' => $cartSummary['total_savings'],
                'cart_total' => $cartSummary['total']
            ]);
        } else {
            echo json_encode($result);
        }
        
        exit;
    }
    
    /**
     * Remove coupon
     */
    public function removeCoupon() {
        header('Content-Type: application/json');
        
        if (!$this->isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        
        unset($_SESSION['applied_coupon']);
        
        $userId = $_SESSION['user_id'];
        $cartSummary = $this->cartModel->getCartSummary($userId);
        
        echo json_encode([
            'success' => true,
            'message' => 'Coupon removed',
            'cart_subtotal' => $cartSummary['subtotal'],
            'cart_savings' => $cartSummary['total_savings'],
            'cart_total' => $cartSummary['total']
        ]);
        
        exit;
    }
    
    /**
     * Clear cart
     */
    public function clear() {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = 'Unauthorized';
            $this->redirect('/login');
        }
        
        $userId = $_SESSION['user_id'];
        
        if ($this->cartModel->clearCart($userId)) {
            $_SESSION['success'] = 'Cart cleared successfully';
        } else {
            $_SESSION['error'] = 'Failed to clear cart';
        }
        
        $this->redirect('/user/cart');
    }
    
    /**
     * Helper method to check if user is logged in
     */
    private function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
}
?>
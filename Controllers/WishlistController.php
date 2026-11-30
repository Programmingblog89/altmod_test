<?php
namespace Controllers;

use Models\Wishlist;
use Models\Product;
use Models\Setting;

class WishlistController extends Controller {

    private $wishlistModel;
    private $productModel;
    private $settingModel;

    public function __construct() {
        $this->wishlistModel = new Wishlist();
        $this->productModel  = new Product();
        $this->settingModel  = new Setting();
    }

    /* ===================== WISHLIST PAGE ===================== */
    public function index() {
        if (!$this->isLoggedIn()) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        $userId        = (int)$_SESSION['user_id'];
        $this->wishlistModel->cleanWishlist($userId);
        $wishlistItems = $this->wishlistModel->getUserWishlist($userId);
        $settings      = $this->settingModel->getAllAsArray();
        $this->view('user/wishlist/index', [
            'title'          => 'My Wishlist',
            'wishlist_items' => $wishlistItems,
            'settings'       => $settings,
            'total_items'    => count($wishlistItems)
        ]);
    }

    /* ===================== ADD ===================== */
    public function add() {
        while (ob_get_level() > 0) ob_end_clean();
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-cache, no-store');

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                echo json_encode(['success' => false, 'message' => 'Method not allowed']);
                exit;
            }

            if (!$this->isLoggedIn()) {
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Please login to add items to wishlist']);
                exit;
            }

            $productId = 0;
            if (!empty($_POST['product_id'])) {
                $productId = (int)$_POST['product_id'];
            }

            if (!$productId || $productId <= 0) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Valid Product ID is required',
                    'post'    => $_POST
                ]);
                exit;
            }

            $userId  = (int)$_SESSION['user_id'];
            $product = $this->productModel->find($productId);

            if (!$product) {
                echo json_encode(['success' => false, 'message' => 'Product not found']);
                exit;
            }

            if (empty($product['is_active'])) {
                echo json_encode(['success' => false, 'message' => 'Product is not available']);
                exit;
            }

            $result = $this->wishlistModel->addToWishlist($userId, $productId);
            $count  = $this->wishlistModel->getItemCount($userId);

            if (!empty($result['exists'])) {
                echo json_encode([
                    'success'             => false,
                    'already_in_wishlist' => true,
                    'message'             => 'This product is already in your wishlist',
                    'wishlist_count'      => (int)$count
                ]);
            } else {
                echo json_encode([
                    'success'        => true,
                    'message'        => 'Product added to wishlist successfully',
                    'wishlist_count' => (int)$count,
                    'wishlist_id'    => $result['wishlist_id'] ?? null
                ]);
            }

        } catch (\Throwable $e) {
            error_log('WishlistController::add ERROR: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ]);
        }
        exit;
    }

    /* ===================== REMOVE ===================== */
    public function remove() {
        while (ob_get_level() > 0) ob_end_clean();
        header('Content-Type: application/json; charset=utf-8');

        if (!$this->isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }

        $wishlistId = isset($_POST['wishlist_id']) ? (int)$_POST['wishlist_id'] : 0;
        $userId     = (int)$_SESSION['user_id'];

        if (!$wishlistId) {
            echo json_encode(['success' => false, 'message' => 'Wishlist ID is required']);
            exit;
        }

        if ($this->wishlistModel->deleteByUserAndId($userId, $wishlistId)) {
            echo json_encode([
                'success'        => true,
                'message'        => 'Product removed from wishlist',
                'wishlist_count' => (int)$this->wishlistModel->getItemCount($userId)
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to remove product']);
        }
        exit;
    }

    /* ===================== MOVE TO CART ===================== */
    public function moveToCart() {
        while (ob_get_level() > 0) ob_end_clean();
        header('Content-Type: application/json; charset=utf-8');

        if (!$this->isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }

        $wishlistId = isset($_POST['wishlist_id']) ? (int)$_POST['wishlist_id'] : 0;
        $userId     = (int)$_SESSION['user_id'];

        if (!$wishlistId) {
            echo json_encode(['success' => false, 'message' => 'Wishlist ID is required']);
            exit;
        }

        $wishlistItem = $this->wishlistModel->find($wishlistId);
        if (!$wishlistItem || (int)$wishlistItem['user_id'] !== $userId) {
            echo json_encode(['success' => false, 'message' => 'Wishlist item not found']);
            exit;
        }

        $cartModel  = new \Models\Cart();
        $cartResult = $cartModel->create([
            'user_id'    => $userId,
            'product_id' => (int)$wishlistItem['product_id'],
            'quantity'   => 1,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        if ($cartResult) {
            $this->wishlistModel->delete($wishlistId);
            echo json_encode([
                'success'        => true,
                'message'        => 'Product moved to cart',
                'wishlist_count' => (int)$this->wishlistModel->getItemCount($userId),
                'cart_count'     => (int)$cartModel->getItemCount($userId)
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to move product to cart']);
        }
        exit;
    }

    /* ===================== COUNT ===================== */
    public function count() {
        while (ob_get_level() > 0) ob_end_clean();
        header('Content-Type: application/json; charset=utf-8');
        try {
            $count = $this->isLoggedIn()
                ? (int)$this->wishlistModel->getItemCount((int)$_SESSION['user_id'])
                : 0;
            echo json_encode(['count' => $count]);
        } catch (\Throwable $e) {
            echo json_encode(['count' => 0]);
        }
        exit;
    }

    /* ===================== CLEAR ===================== */
    public function clear() {
        if (!$this->isLoggedIn()) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        $userId = (int)$_SESSION['user_id'];
        if ($this->wishlistModel->clearWishlist($userId)) {
            $_SESSION['success'] = 'Wishlist cleared successfully';
        } else {
            $_SESSION['error'] = 'Failed to clear wishlist';
        }
        header('Location: ' . BASE_URL . '/user/wishlist');
        exit;
    }

    /* ===================== HELPER ===================== */
    private function isLoggedIn(): bool {
        return !empty($_SESSION['user_id']);
    }
}
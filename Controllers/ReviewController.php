<?php
// Controllers/ReviewController.php
namespace Controllers;

use Models\Review;
use Models\Product;

class ReviewController extends Controller {
    private $reviewModel;
    private $productModel;
    
    public function __construct() {
        $this->reviewModel = new Review();
        $this->productModel = new Product();
    }

    /**
     * Submit a new review via AJAX
     */
    public function submit() {
        header('Content-Type: application/json');
        
        // Check if user is logged in
        if (!$this->isLoggedIn()) {
            echo json_encode([
                'success' => false,
                'message' => 'You must be logged in to submit a review.'
            ]);
            return;
        }

        // Validate request method
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid request method.'
            ]);
            return;
        }

        // Get and validate input
        $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
        $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);
        $comment = trim($_POST['comment'] ?? '');

        // Debug logging (remove in production)
        error_log("Review Submission - Product ID: $productId, Rating: $rating");

        // Validation
        $errors = [];

        if (!$productId || $productId <= 0) {
            $errors[] = 'Invalid product ID.';
        }

        if (!$rating || $rating < 1 || $rating > 5) {
            $errors[] = 'Please select a rating between 1 and 5 stars.';
        }

        if (empty($comment)) {
            $errors[] = 'Please write your review.';
        } elseif (strlen($comment) < 10) {
            $errors[] = 'Review must be at least 10 characters long.';
        } elseif (strlen($comment) > 1000) {
            $errors[] = 'Review must not exceed 1000 characters.';
        }

        // Check if product exists
        if ($productId) {
            $product = $this->productModel->find($productId);
            if (!$product) {
                $errors[] = 'Product not found.';
            }
        }

        // Check if user has already reviewed this product
        $userId = $_SESSION['user_id'];
        if ($productId && $this->reviewModel->hasUserReviewed($productId, $userId)) {
            $errors[] = 'You have already reviewed this product.';
        }

        // Return errors if any
        if (!empty($errors)) {
            echo json_encode([
                'success' => false,
                'message' => implode(' ', $errors)
            ]);
            return;
        }

        // Create review
        $reviewData = [
            'product_id' => $productId,
            'user_id' => $userId,
            'rating' => $rating,
            'comment' => htmlspecialchars($comment, ENT_QUOTES, 'UTF-8')
        ];

        try {
            $result = $this->reviewModel->createReview($reviewData);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Thank you! Your review has been submitted and is pending approval.'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to submit review. Please try again.'
                ]);
            }
        } catch (\Exception $e) {
            error_log("Review submission error: " . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'An error occurred. Please try again later.'
            ]);
        }
    }

    /**
     * Get reviews for a product via AJAX
     */
    public function getReviews($productId) {
        header('Content-Type: application/json');
        
        $productId = filter_var($productId, FILTER_VALIDATE_INT);
        
        if (!$productId) {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid product ID.'
            ]);
            return;
        }

        try {
            $reviews = $this->reviewModel->getByProduct($productId);
            $ratingData = $this->reviewModel->getAverageRating($productId);
            $distribution = $this->reviewModel->getRatingDistribution($productId);

            echo json_encode([
                'success' => true,
                'reviews' => $reviews,
                'average_rating' => round($ratingData['avg_rating'], 1),
                'total_reviews' => $ratingData['total_reviews'],
                'distribution' => $distribution
            ]);
        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to load reviews.'
            ]);
        }
    }

    /**
     * Check if user is logged in
     */
    private function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
}
?>
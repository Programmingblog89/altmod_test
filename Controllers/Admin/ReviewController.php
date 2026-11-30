<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\Review;

class ReviewController extends Controller {
    private $reviewModel;

    public function __construct() {
        $this->reviewModel = new Review();
    }

    /**
     * List all reviews with filter
     */
    public function index() {
        $this->checkRole('admin');

        $status  = $_GET['status']  ?? '';
        $rating  = $_GET['rating']  ?? '';
        $search  = $_GET['search']  ?? '';

        $reviews = $this->reviewModel->getFiltered($status, $rating, $search);
        $stats   = $this->reviewModel->getReviewStats();

        $this->view('admin.reviews.index', [
            'reviews' => $reviews,
            'stats'   => $stats,
            'status'  => $status,
            'rating'  => $rating,
            'search'  => $search,
        ]);
    }

    /**
     * Approve a review — AJAX POST
     */
    public function approve($id) {
        $this->checkRole('admin');
        $this->updateReviewStatus($id, 'approved');
    }

    /**
     * Reject a review — AJAX POST
     */
    public function reject($id) {
        $this->checkRole('admin');
        $this->updateReviewStatus($id, 'rejected');
    }

    /**
     * Delete a review
     */
    public function delete($id) {
        $this->checkRole('admin');

        $review = $this->reviewModel->find($id);
        if (!$review) {
            $_SESSION['error'] = 'Review not found';
            $this->redirect('/admin/reviews');
        }

        $result = $this->reviewModel->deleteReview($id);

        if ($result) {
            $_SESSION['success'] = 'Review deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete review';
        }

        $this->redirect('/admin/reviews');
    }

    // ── Private helpers ──────────────────────────────────────────────────────

    private function updateReviewStatus($id, $status) {
        $review = $this->reviewModel->find($id);
        if (!$review) {
            $this->jsonResponse(['success' => false, 'message' => 'Review not found']);
        }

        $result = $this->reviewModel->updateStatus($id, $status);

        if ($result) {
            $this->jsonResponse([
                'success'    => true,
                'message'    => 'Review ' . $status . ' successfully',
                'new_status' => $status,
            ]);
        }
        $this->jsonResponse(['success' => false, 'message' => 'Failed to update review']);
    }

    private function jsonResponse($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
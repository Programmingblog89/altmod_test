<?php
namespace Models;

class Review extends Model {
    protected $table = 'reviews';

    /**
     * Get approved reviews for a product with user details
     */
    public function getByProduct($productId) {
        $sql = "SELECT r.*, u.name as user_name, u.email as user_email
                FROM {$this->table} r
                LEFT JOIN users u ON r.user_id = u.id
                WHERE r.product_id = :product_id AND r.status = 'approved'
                ORDER BY r.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':product_id', $productId, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get average rating for a product
     */
    public function getAverageRating($productId) {
        $sql = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews
                FROM {$this->table}
                WHERE product_id = :product_id AND status = 'approved'";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':product_id', $productId, \PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result ?: ['avg_rating' => 0, 'total_reviews' => 0];
    }

    /**
     * Get rating distribution for a product
     */
    public function getRatingDistribution($productId) {
        $sql = "SELECT rating, COUNT(*) as count
                FROM {$this->table}
                WHERE product_id = :product_id AND status = 'approved'
                GROUP BY rating
                ORDER BY rating DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':product_id', $productId, \PDO::PARAM_INT);
        $stmt->execute();

        $distribution = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        foreach ($stmt->fetchAll(\PDO::FETCH_ASSOC) as $row) {
            $distribution[(int)$row['rating']] = (int)$row['count'];
        }
        return $distribution;
    }

    /**
     * Check if user has already reviewed a product
     */
    public function hasUserReviewed($productId, $userId) {
        $sql  = "SELECT id FROM {$this->table}
                 WHERE product_id = :product_id AND user_id = :user_id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':product_id', $productId, \PDO::PARAM_INT);
        $stmt->bindParam(':user_id',    $userId,    \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC) !== false;
    }

    /**
     * Create a new review
     */
    public function createReview($data) {
        $sql  = "INSERT INTO {$this->table} (product_id, user_id, rating, comment, status, created_at)
                 VALUES (:product_id, :user_id, :rating, :comment, 'pending', NOW())";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':product_id', $data['product_id'], \PDO::PARAM_INT);
        $stmt->bindParam(':user_id',    $data['user_id'],    \PDO::PARAM_INT);
        $stmt->bindParam(':rating',     $data['rating'],     \PDO::PARAM_INT);
        $stmt->bindParam(':comment',    $data['comment'],    \PDO::PARAM_STR);
        return $stmt->execute();
    }

    /**
     * Get all reviews for admin (with user + product)
     */
    public function getAllWithDetails() {
        $sql  = "SELECT r.*,
                        u.name  AS user_name,
                        p.product_name
                 FROM {$this->table} r
                 LEFT JOIN users    u ON r.user_id    = u.id
                 LEFT JOIN products p ON r.product_id = p.id
                 ORDER BY r.created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Update review status
     */
    public function updateStatus($id, $status) {
        $sql  = "UPDATE {$this->table} SET status = :status, updated_at = NOW() WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':status', $status, \PDO::PARAM_STR);
        $stmt->bindParam(':id',     $id,     \PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Delete a review
     */
    public function deleteReview($id) {
        $sql  = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        return $stmt->execute();
    }

    // ── Admin methods ────────────────────────────────────────────────────────

    /**
     * Get reviews with optional status / rating / search filters
     */
    public function getFiltered($status = '', $rating = '', $search = '') {
        $conditions = [];
        $params     = [];

        if (!empty($status)) {
            $conditions[]      = 'r.status = :status';
            $params[':status'] = $status;
        }
        if (!empty($rating)) {
            $conditions[]      = 'r.rating = :rating';
            $params[':rating'] = (int)$rating;
        }
        if (!empty($search)) {
            $conditions[]      = '(p.product_name LIKE :search OR u.name LIKE :search OR r.comment LIKE :search)';
            $params[':search'] = '%' . $search . '%';
        }

        $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

        $sql  = "SELECT r.*,
                        u.name         AS user_name,
                        u.email        AS user_email,
                        p.product_name,
                        p.product_slug,
                        pi.image_path  AS product_image
                 FROM {$this->table} r
                 LEFT JOIN users          u  ON r.user_id    = u.id
                 LEFT JOIN products       p  ON r.product_id = p.id
                 LEFT JOIN product_images pi ON (p.id = pi.product_id AND pi.is_primary = 1)
                 {$where}
                 ORDER BY r.created_at DESC";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Summary stats for admin reviews page
     */
    public function getReviewStats() {
        $sql  = "SELECT
                     COUNT(*)  AS total_reviews,
                     SUM(CASE WHEN status = 'pending'  THEN 1 ELSE 0 END) AS pending_reviews,
                     SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) AS approved_reviews,
                     SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) AS rejected_reviews,
                     ROUND(AVG(rating), 1)                                 AS avg_rating,
                     SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END)           AS five_star,
                     SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END)           AS four_star,
                     SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END)           AS three_star,
                     SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END)           AS two_star,
                     SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END)           AS one_star
                 FROM {$this->table}";
        $stmt = $this->db->query($sql);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}
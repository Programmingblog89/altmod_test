<?php
namespace Models;

class Designer extends Model {

    protected $table = 'designers';

    // ----------------------------------------------------------------
    // Auth
    // ----------------------------------------------------------------

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM designers WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
    }

    public function findByUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM designers WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
    }

    public function emailExists($email) {
        $stmt = $this->db->prepare("SELECT id FROM designers WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        return (bool) $stmt->fetch();
    }

    public function verifyPassword($designerId, $password) {
        $stmt = $this->db->prepare("SELECT password FROM designers WHERE id = ? LIMIT 1");
        $stmt->execute([$designerId]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row && password_verify($password, $row['password']);
    }

    // ----------------------------------------------------------------
    // Registration & Updates
    // ----------------------------------------------------------------

    public function register($data) {
        $data['password']   = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['status']     = 'pending';
        $data['created_at'] = date('Y-m-d H:i:s');

        $cols   = implode(', ', array_map(fn($k) => "`$k`", array_keys($data)));
        $places = implode(', ', array_fill(0, count($data), '?'));
        $stmt   = $this->db->prepare("INSERT INTO designers ($cols) VALUES ($places)");
        $stmt->execute(array_values($data));
        return (int) $this->db->lastInsertId();
    }

    public function updateProfile($designerId, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $set  = implode(', ', array_map(fn($k) => "`$k` = ?", array_keys($data)));
        $vals = array_values($data);
        $vals[] = $designerId;
        $stmt = $this->db->prepare("UPDATE designers SET $set WHERE id = ?");
        return $stmt->execute($vals);
    }

    public function updatePassword($designerId, $newPassword) {
        $stmt = $this->db->prepare(
            "UPDATE designers SET password = ?, updated_at = ? WHERE id = ?"
        );
        return $stmt->execute([
            password_hash($newPassword, PASSWORD_DEFAULT),
            date('Y-m-d H:i:s'),
            $designerId,
        ]);
    }

    public function updateFiles($designerId, $type, $relativePath) {
        $columnMap = [
            'signature'     => 'signature_file',
            'resume'        => 'resume_file',
            'photo'         => 'photo_file',
            'aadhaar_front' => 'aadhaar_front_file',
            'aadhaar_back'  => 'aadhaar_back_file',
        ];

        if (!isset($columnMap[$type])) {
            throw new \InvalidArgumentException("Unknown file type: {$type}");
        }

        $col  = $columnMap[$type];
        $stmt = $this->db->prepare("UPDATE designers SET `{$col}` = ? WHERE id = ?");
        return $stmt->execute([$relativePath, $designerId]);
    }

    // ----------------------------------------------------------------
    // Dashboard Stats
    // ----------------------------------------------------------------

    public function getProductStats($designerId) {
        try {
            $col  = $this->productDesignerColumn();
            $stmt = $this->db->prepare(
                "SELECT
                    COUNT(*) AS total,
                    COUNT(CASE WHEN is_active = 1 THEN 1 END) AS approved,
                    COUNT(CASE WHEN is_active = 0 THEN 1 END) AS draft,
                    0 AS under_review,
                    0 AS rejected
                 FROM products WHERE `{$col}` = ?"
            );
            $stmt->execute([$designerId]);
            $base = $stmt->fetch(\PDO::FETCH_ASSOC) ?: [];

            try {
                $stmt2 = $this->db->prepare(
                    "SELECT prs.review_status, COUNT(*) AS cnt
                     FROM product_review_status prs
                     JOIN products p ON p.id = prs.product_id
                     WHERE p.`{$col}` = ?
                     GROUP BY prs.review_status"
                );
                $stmt2->execute([$designerId]);
                foreach ($stmt2->fetchAll(\PDO::FETCH_ASSOC) as $row) {
                    if ($row['review_status'] === 'under_review') $base['under_review'] = $row['cnt'];
                    if ($row['review_status'] === 'rejected')     $base['rejected']     = $row['cnt'];
                }
            } catch (\Exception $e) {}

            return $base;
        } catch (\Exception $e) {
            error_log("getProductStats error: " . $e->getMessage());
            return ['total' => 0, 'approved' => 0, 'draft' => 0, 'under_review' => 0, 'rejected' => 0];
        }
    }

    public function getOrderStats($designerId) {
        try {
            $stmt = $this->db->prepare(
                "SELECT
                    COUNT(*) AS total_orders,
                    COUNT(CASE WHEN order_status = 'placed'    THEN 1 END) AS new_orders,
                    COUNT(CASE WHEN order_status = 'shipped'   THEN 1 END) AS shipped,
                    COUNT(CASE WHEN order_status = 'delivered' THEN 1 END) AS delivered,
                    COALESCE(SUM(CASE WHEN order_status = 'delivered'
                        THEN designer_payout ELSE 0 END), 0) AS total_earned,
                    COALESCE(SUM(CASE WHEN payout_status = 'pending'
                        AND order_status = 'delivered'
                        THEN designer_payout ELSE 0 END), 0) AS pending_payout
                 FROM orders WHERE designer_id = ?"
            );
            $stmt->execute([$designerId]);
            return $stmt->fetch(\PDO::FETCH_ASSOC) ?: $this->emptyOrderStats();
        } catch (\Exception $e) {
            return $this->emptyOrderStats();
        }
    }

    // ----------------------------------------------------------------
    // Admin methods
    // ----------------------------------------------------------------

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM designers ORDER BY created_at DESC");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getStatistics() {
        $stmt = $this->db->query(
            "SELECT
                COUNT(*) AS total,
                COUNT(CASE WHEN status = 'pending'  THEN 1 END) AS pending,
                COUNT(CASE WHEN status = 'approved' THEN 1 END) AS approved,
                COUNT(CASE WHEN status = 'rejected' THEN 1 END) AS rejected
             FROM designers"
        );
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function approve($designerId, $adminId) {
        $stmt = $this->db->prepare(
            "UPDATE designers
             SET status = 'approved', approved_by = ?, approved_at = NOW(), updated_at = NOW()
             WHERE id = ?"
        );
        return $stmt->execute([$adminId, $designerId]);
    }

    public function reject($designerId, $reason) {
        $stmt = $this->db->prepare(
            "UPDATE designers
             SET status = 'rejected', rejection_reason = ?, updated_at = NOW()
             WHERE id = ?"
        );
        return $stmt->execute([$reason, $designerId]);
    }

    public function contactExists($contact) {
        $stmt = $this->db->prepare(
            "SELECT id FROM designers WHERE personal_contact = ? LIMIT 1"
        );
        $stmt->execute([$contact]);
        return (bool) $stmt->fetch();
    }

    public function contactExistsExcept($contact, $excludeId) {
        $stmt = $this->db->prepare(
            "SELECT id FROM designers WHERE personal_contact = ? AND id != ? LIMIT 1"
        );
        $stmt->execute([$contact, $excludeId]);
        return (bool) $stmt->fetch();
    }

    public function emailExistsExcept($email, $excludeId) {
        $stmt = $this->db->prepare(
            "SELECT id FROM designers WHERE email = ? AND id != ? LIMIT 1"
        );
        $stmt->execute([$email, $excludeId]);
        return (bool) $stmt->fetch();
    }

    public function usernameExists($username) {
        $stmt = $this->db->prepare(
            "SELECT id FROM designers WHERE username = ? LIMIT 1"
        );
        $stmt->execute([$username]);
        return (bool) $stmt->fetch();
    }

    public function adminCreate($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $cols   = implode(', ', array_map(fn($k) => "`{$k}`", array_keys($data)));
        $places = implode(', ', array_fill(0, count($data), '?'));
        $stmt   = $this->db->prepare("INSERT INTO designers ({$cols}) VALUES ({$places})");
        $stmt->execute(array_values($data));
        return (int) $this->db->lastInsertId();
    }

    public function adminUpdate($designerId, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $set    = implode(', ', array_map(fn($k) => "`{$k}` = ?", array_keys($data)));
        $values = array_values($data);
        $values[] = $designerId;
        $stmt = $this->db->prepare("UPDATE designers SET {$set} WHERE id = ?");
        return $stmt->execute($values);
    }

    // ----------------------------------------------------------------
    // Public facing
    // ----------------------------------------------------------------

    public function getApproved() {
        $stmt = $this->db->query(
            "SELECT * FROM designers WHERE status = 'approved' ORDER BY created_at DESC"
        );
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getFeatured($limit = 6) {
        $stmt = $this->db->prepare(
            "SELECT * FROM designers WHERE status = 'approved' ORDER BY created_at DESC LIMIT ?"
        );
        $stmt->bindValue(1, (int)$limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function countApproved() {
        return (int) $this->db->query(
            "SELECT COUNT(*) FROM designers WHERE status = 'approved'"
        )->fetchColumn();
    }

    public function count() {
        return (int) $this->db->query("SELECT COUNT(*) FROM designers")->fetchColumn();
    }

    public function countByStatus($status) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM designers WHERE status = ?");
        $stmt->execute([$status]);
        return (int) $stmt->fetchColumn();
    }

    // ----------------------------------------------------------------
    // Password reset
    // ----------------------------------------------------------------

    public function findByResetToken($token) {
        $stmt = $this->db->prepare(
            "SELECT * FROM designers
             WHERE reset_token = ? AND reset_token_exp > NOW() LIMIT 1"
        );
        $stmt->execute([$token]);
        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
    }

    public function setResetToken($designerId, $token) {
        $stmt = $this->db->prepare(
            "UPDATE designers
             SET reset_token = ?, reset_token_exp = DATE_ADD(NOW(), INTERVAL 1 HOUR)
             WHERE id = ?"
        );
        return $stmt->execute([$token, $designerId]);
    }

    public function clearResetToken($designerId) {
        $stmt = $this->db->prepare(
            "UPDATE designers
             SET reset_token = NULL, reset_token_exp = NULL WHERE id = ?"
        );
        return $stmt->execute([$designerId]);
    }

    // ----------------------------------------------------------------
    // Aadhaar — complete set
    // ----------------------------------------------------------------

    /**
     * ✅ THIS WAS MISSING — caused "Network error" in resubmit
     * Check if an Aadhaar number already exists in the system.
     * Pass $excludeId to allow the same designer to re-use their own number.
     */
    public function aadhaarExists(string $aadhaarNumber, ?int $excludeId = null): bool {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare(
                "SELECT id FROM designers
                 WHERE aadhaar_number = ? AND id != ? LIMIT 1"
            );
            $stmt->execute([$aadhaarNumber, $excludeId]);
        } else {
            $stmt = $this->db->prepare(
                "SELECT id FROM designers WHERE aadhaar_number = ? LIMIT 1"
            );
            $stmt->execute([$aadhaarNumber]);
        }
        return (bool) $stmt->fetch();
    }

    /**
     * Mark Aadhaar as verified by admin.
     */
    public function markAadhaarVerified(int $designerId): bool {
        $stmt = $this->db->prepare(
            "UPDATE designers
             SET aadhaar_verified    = 1,
                 aadhaar_flag_reason = NULL,
                 aadhaar_flagged_at  = NULL,
                 updated_at          = NOW()
             WHERE id = ?"
        );
        return $stmt->execute([$designerId]);
    }

    /**
     * Flag Aadhaar as mismatched — clears uploaded images, stores reason.
     */
    public function flagAadhaarMismatch(int $designerId, string $reason = ''): bool {
        $stmt = $this->db->prepare(
            "UPDATE designers
             SET aadhaar_verified    = 0,
                 aadhaar_front_file  = NULL,
                 aadhaar_back_file   = NULL,
                 aadhaar_flag_reason = ?,
                 aadhaar_flagged_at  = NOW(),
                 updated_at          = NOW()
             WHERE id = ?"
        );
        return $stmt->execute([
            $reason ?: 'Aadhaar number does not match the uploaded image.',
            $designerId
        ]);
    }

    /**
     * Designer re-submits — update number, clear flag so admin can verify again.
     */
    public function resubmitAadhaar(int $designerId, string $aadhaarNumber): bool {
        $stmt = $this->db->prepare(
            "UPDATE designers
             SET aadhaar_number      = ?,
                 aadhaar_verified    = 0,
                 aadhaar_flag_reason = NULL,
                 aadhaar_flagged_at  = NULL,
                 updated_at          = NOW()
             WHERE id = ?"
        );
        return $stmt->execute([$aadhaarNumber, $designerId]);
    }

    /**
     * Save new Aadhaar image paths after re-upload.
     */
    public function updateAadhaarFiles(int $designerId, string $frontPath, string $backPath): bool {
        $stmt = $this->db->prepare(
            "UPDATE designers
             SET aadhaar_front_file = ?,
                 aadhaar_back_file  = ?,
                 updated_at         = NOW()
             WHERE id = ?"
        );
        return $stmt->execute([$frontPath, $backPath, $designerId]);
    }

    /**
     * Check if Aadhaar is flagged and pending re-submission.
     */
    public function isAadhaarFlagged(int $designerId): bool {
        $stmt = $this->db->prepare(
            "SELECT id FROM designers
             WHERE id = ?
               AND aadhaar_flagged_at IS NOT NULL
               AND aadhaar_verified = 0
             LIMIT 1"
        );
        $stmt->execute([$designerId]);
        return (bool) $stmt->fetch();
    }

    // ----------------------------------------------------------------
    // Private helpers
    // ----------------------------------------------------------------

    private function productDesignerColumn() {
        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM `products` LIKE 'designed_by'");
            return $stmt->rowCount() > 0 ? 'designed_by' : 'designer_id';
        } catch (\Exception $e) {
            return 'designed_by';
        }
    }

    private function emptyOrderStats() {
        return [
            'total_orders'   => 0,
            'new_orders'     => 0,
            'shipped'        => 0,
            'delivered'      => 0,
            'total_earned'   => 0,
            'pending_payout' => 0,
        ];
    }


    public function setEmailVerifyToken(int $designerId, string $token): bool {
        $stmt = $this->db->prepare(
            "UPDATE designers
            SET email_verify_token     = ?,
                email_verify_token_exp = DATE_ADD(NOW(), INTERVAL 24 HOUR),
                updated_at             = NOW()
            WHERE id = ?"
        );
        return $stmt->execute([$token, $designerId]);
    }

    public function findByEmailVerifyToken(string $token): ?array {
        $stmt = $this->db->prepare(
            "SELECT * FROM designers
            WHERE email_verify_token = ?
            AND email_verify_token_exp > NOW()
            LIMIT 1"
        );
        $stmt->execute([$token]);
        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
    }

    public function markEmailVerified(int $designerId): bool {
        $stmt = $this->db->prepare(
            "UPDATE designers
            SET email_verified         = 1,
                email_verify_token     = NULL,
                email_verify_token_exp = NULL,
                updated_at             = NOW()
            WHERE id = ?"
        );
        return $stmt->execute([$designerId]);
    }

    public function markPhoneVerified(int $designerId): bool {
        $stmt = $this->db->prepare(
            "UPDATE designers
            SET phone_verified = 1,
                updated_at     = NOW()
            WHERE id = ?"
        );
        return $stmt->execute([$designerId]);
    }

    public function isFullyVerified(int $designerId): bool {
        $stmt = $this->db->prepare(
            "SELECT email_verified, phone_verified FROM designers WHERE id = ? LIMIT 1"
        );
        $stmt->execute([$designerId]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row && (int)$row['email_verified'] === 1 && (int)$row['phone_verified'] === 1;
    }




}
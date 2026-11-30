<?php
namespace Models;

class OTP extends Model
{
    protected $table = 'otps';

    /**
     * Generate OTP
     */
    public function generateOTP($mobile, $purpose = 'registration')
    {
        // Delete old OTPs of same purpose
        $sql = "DELETE FROM {$this->table} WHERE mobile = ? AND purpose = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mobile, $purpose]);

        // Generate 6 digit OTP
        $otpCode = str_pad(rand(100000, 999999), 6, '0', STR_PAD_LEFT);

        // Expiry 10 minutes
        $expiresAt = date('Y-m-d H:i:s', strtotime('+10 minutes'));

        $sql = "INSERT INTO {$this->table}
                (mobile, otp_code, purpose, is_verified, expires_at, created_at)
                VALUES (?, ?, ?, 0, ?, NOW())";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mobile, $otpCode, $purpose, $expiresAt]);

        error_log("OTP GENERATED: {$otpCode} | Mobile: {$mobile} | Purpose: {$purpose}");

        return $otpCode;
    }

    /**
     * Verify OTP
     */
    public function verifyOTP($mobile, $otpCode, $purpose = 'registration')
    {
        $otpCode = trim($otpCode);

        error_log("=== VERIFY OTP START ===");
        error_log("Mobile: {$mobile}, OTP: {$otpCode}, Purpose: {$purpose}");

        $sql = "
            SELECT id, otp_code, is_verified, expires_at
            FROM {$this->table}
            WHERE mobile = ?
              AND purpose = ?
            ORDER BY created_at DESC
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mobile, $purpose]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$row) {
            error_log("OTP NOT FOUND");
            return false;
        }

        $otpMatch   = hash_equals($row['otp_code'], $otpCode);
        $notUsed    = ((int)$row['is_verified'] === 0);
        $notExpired = (strtotime($row['expires_at']) > time());

        error_log("OTP Match: " . ($otpMatch ? 'YES' : 'NO'));
        error_log("Not Used: " . ($notUsed ? 'YES' : 'NO'));
        error_log("Not Expired: " . ($notExpired ? 'YES' : 'NO'));

        if ($otpMatch && $notUsed && $notExpired) {

            // Mark OTP as verified
            $update = "UPDATE {$this->table} SET is_verified = 1 WHERE id = ?";
            $updStmt = $this->db->prepare($update);
            $updStmt->execute([$row['id']]);

            error_log("OTP VERIFIED SUCCESSFULLY");
            return true;
        }

        error_log("OTP VERIFICATION FAILED");
        return false;
    }

    /**
     * Debug helper
     */
    public function getLastOTPForDebug($mobile, $purpose = 'registration')
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE mobile = ? AND purpose = ?
                ORDER BY created_at DESC LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mobile, $purpose]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}

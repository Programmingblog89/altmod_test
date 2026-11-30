<?php
namespace Models;

class User extends Model {
    protected $table = 'users';

    /**
     * Find user by ID
     */
    public function findById($id) {
        return $this->find($id);
    }

    /**
     * Find user by email
     */
    public function findByEmail($email) {
        return $this->where('email', $email);
    }

    /**
     * Find user by phone
     */
    public function findByPhone($phone) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE phone = ? LIMIT 1");
        $stmt->execute([$phone]);
        return $stmt->fetch();
    }

    /**
     * Find user by Google ID
     */
    public function findByGoogleId($googleId) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE google_id = ? LIMIT 1");
        $stmt->execute([$googleId]);
        return $stmt->fetch();
    }

    /**
     * Standard authenticate (for admin/designer)
     */
    public function authenticate($email, $password) {
        $user = $this->findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    /**
     * Register standard user (admin/designer)
     */
    public function register($data) {
        $data['password']   = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['role']       = $data['role'] ?? 'user';
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->create($data);
    }

    /**
     * Register with Mobile OTP
     */
    public function registerWithMobile($mobile, $name = null) {
        return $this->create([
            'phone'           => $mobile,
            'name'            => $name ?? 'User',
            'mobile_verified' => 1,
            'login_type'      => 'mobile_otp',
            'role'            => 'user',
            'created_at'      => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Register with Google
     */
    public function registerWithGoogle($googleData) {
        return $this->create([
            'name'       => $googleData['name'],
            'email'      => $googleData['email'],
            'google_id'  => $googleData['google_id'],
            'login_type' => 'google',
            'role'       => 'user',
            'avatar'     => $googleData['picture'] ?? null,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Update user profile
     */
    public function updateProfile($id, $data) {
        if (isset($data['password']) && empty($data['password'])) {
            unset($data['password']);
        } elseif (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->update($id, $data);
    }

    /**
     * Check if email exists
     */
    public function emailExists($email, $excludeId = null) {
        $sql    = "SELECT COUNT(*) as total FROM {$this->table} WHERE email = ?";
        $params = [$email];
        if ($excludeId) { $sql .= " AND id != ?"; $params[] = $excludeId; }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch()['total'] > 0;
    }

    /**
     * Check if mobile exists
     */
    public function mobileExists($mobile, $excludeId = null) {
        $sql    = "SELECT COUNT(*) as total FROM {$this->table} WHERE phone = ?";
        $params = [$mobile];
        if ($excludeId) { $sql .= " AND id != ?"; $params[] = $excludeId; }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch()['total'] > 0;
    }

    /**
     * Count users by role
     */
    public function countByRole($role) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE role = ?");
        $stmt->execute([$role]);
        return $stmt->fetch()['total'];
    }

    /**
     * Get users by role
     */
    public function getByRole($role) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE role = ? ORDER BY name ASC");
        $stmt->execute([$role]);
        return $stmt->fetchAll();
    }

    /**
     * Get recent users
     */
    public function getRecent($limit = 5) {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY created_at DESC LIMIT " . intval($limit));
        return $stmt->fetchAll();
    }

    // ── Admin methods ────────────────────────────────────────────────────────

    /**
     * Get users with optional role / status / search filters
     */
    public function getFiltered($role = '', $status = '', $search = '') {
        $conditions = [];
        $params     = [];

        if (!empty($role)) {
            $conditions[]    = 'role = :role';
            $params[':role'] = $role;
        }
        if ($status !== '') {
            $conditions[]      = 'is_active = :status';
            $params[':status'] = (int)$status;
        }
        if (!empty($search)) {
            $conditions[]      = '(name LIKE :search OR email LIKE :search OR phone LIKE :search)';
            $params[':search'] = '%' . $search . '%';
        }

        $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
        $sql   = "SELECT * FROM {$this->table} {$where} ORDER BY created_at DESC";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Summary stats for admin users page
     */
    public function getUserStats() {
        $sql  = "SELECT
                     COUNT(*)  AS total_users,
                     SUM(CASE WHEN role       = 'user'       THEN 1 ELSE 0 END) AS total_customers,
                     SUM(CASE WHEN role       = 'designer'   THEN 1 ELSE 0 END) AS total_designers,
                     SUM(CASE WHEN role       = 'admin'      THEN 1 ELSE 0 END) AS total_admins,
                     SUM(CASE WHEN is_active  = 1            THEN 1 ELSE 0 END) AS active_users,
                     SUM(CASE WHEN is_active  = 0            THEN 1 ELSE 0 END) AS inactive_users,
                     SUM(CASE WHEN login_type = 'google'     THEN 1 ELSE 0 END) AS google_users,
                     SUM(CASE WHEN login_type = 'mobile_otp' THEN 1 ELSE 0 END) AS mobile_users,
                     SUM(CASE WHEN DATE(created_at) = CURDATE() THEN 1 ELSE 0 END) AS today_registrations
                 FROM {$this->table}";
        $stmt = $this->db->query($sql);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Get all saved addresses for a user
     */
    public function getUserAddresses($userId) {
        $sql  = "SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get recent orders for a user (last 10)
     */
    public function getUserOrderSummary($userId) {
        $sql  = "SELECT o.*, COUNT(oi.id) AS item_count
                 FROM orders o
                 LEFT JOIN order_items oi ON o.id = oi.order_id
                 WHERE o.user_id = ?
                 GROUP BY o.id
                 ORDER BY o.created_at DESC
                 LIMIT 10";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
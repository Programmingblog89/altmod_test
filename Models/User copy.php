<?php
// Models/User.php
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
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['role'] = $data['role'] ?? 'user';
        $data['created_at'] = date('Y-m-d H:i:s');
       
        return $this->create($data);
    }
    
    /**
     * Register with Mobile OTP
     */
    public function registerWithMobile($mobile, $name = null) {
        $data = [
            'phone' => $mobile,
            'name' => $name ?? 'User',
            'mobile_verified' => 1,
            'login_type' => 'mobile_otp',
            'role' => 'user',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        return $this->create($data);
    }
    
    /**
     * Register with Google
     */
    public function registerWithGoogle($googleData) {
        $data = [
            'name' => $googleData['name'],
            'email' => $googleData['email'],
            'google_id' => $googleData['google_id'],
            'login_type' => 'google',
            'role' => 'user',
            'avatar' => $googleData['picture'] ?? null,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        return $this->create($data);
    }
    
    /**
     * Update user profile
     */
    public function updateProfile($id, $data) {
        if (isset($data['password']) && empty($data['password'])) {
            unset($data['password']);
        } else if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        return $this->update($id, $data);
    }
    
    /**
     * Check if email exists
     */
    public function emailExists($email, $excludeId = null) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE email = ?";
        $params = [$email];
        
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        
        return $result['total'] > 0;
    }
    
    /**
     * Check if mobile exists
     */
    public function mobileExists($mobile, $excludeId = null) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE phone = ?";
        $params = [$mobile];
        
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        
        return $result['total'] > 0;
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
}
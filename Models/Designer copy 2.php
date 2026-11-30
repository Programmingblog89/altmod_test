<?php
// Models/Designer.php
namespace Models;

class Designer extends Model {
    protected $table = 'designers';
    
    // =========================================================================
    // Registration / creation
    // =========================================================================
    
    /**
     * Register new designer — frontend self-registration
     */
    public function register($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['status']   = 'pending';
        
        return $this->create($data);
    }
    
    /**
     * Create designer from admin panel
     * Password and status must already be set by the controller
     */
    public function adminCreate($data) {
        return $this->create($data);
    }
    
    // =========================================================================
    // Admin full update
    // =========================================================================
    
    /**
     * Admin full update — builds a safe dynamic SET clause
     */
    public function adminUpdate($id, $data) {
        $allowed = [
            'username', 'first_name', 'middle_name', 'last_name',
            'date_of_birth', 'blood_group',
            'father_husband_name', 'mother_name', 'spouse_name',
            'guardian_occupation', 'guardian_contact',
            'personal_contact', 'email',
            'complete_address', 'area_location',
            'country', 'state', 'district', 'city', 'zip_code',
            'designer_qualification', 'college_board_name',
            'technical_qualification', 'institute_name',
            'industrial_experience', 'fashion_show_participation',
            'signature_style', 'religion', 'category', 'work_portfolio',
            'password',
            'signature_file', 'resume_file', 'photo_file',
            'status', 'rejection_reason', 'approved_by', 'approved_at',
        ];
        
        $setClauses = [];
        $params     = [];
        
        foreach ($allowed as $col) {
            if (array_key_exists($col, $data)) {
                $setClauses[] = "`{$col}` = ?";
                $params[]     = $data[$col];
            }
        }
        
        if (empty($setClauses)) {
            return false;
        }
        
        $setClauses[] = '`updated_at` = NOW()';
        $params[]     = $id;
        
        $sql  = "UPDATE {$this->table} SET " . implode(', ', $setClauses) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    
    // =========================================================================
    // Existence / uniqueness helpers
    // =========================================================================
    
    /**
     * Check if an e-mail is already taken
     */
    public function emailExists($email) {
        $sql  = "SELECT id FROM {$this->table} WHERE email = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch() !== false;
    }
    
    /**
     * Check if an e-mail is taken by someone other than $excludeId
     */
    public function emailExistsExcept($email, $excludeId) {
        $sql  = "SELECT id FROM {$this->table} WHERE email = ? AND id != ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email, $excludeId]);
        return $stmt->fetch() !== false;
    }
    
    /**
     * Check if a contact number is already taken
     */
    public function contactExists($contact) {
        $sql  = "SELECT id FROM {$this->table} WHERE personal_contact = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$contact]);
        return $stmt->fetch() !== false;
    }
    
    /**
     * Check if a contact number is taken by someone other than $excludeId
     */
    public function contactExistsExcept($contact, $excludeId) {
        $sql  = "SELECT id FROM {$this->table} WHERE personal_contact = ? AND id != ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$contact, $excludeId]);
        return $stmt->fetch() !== false;
    }
    
    /**
     * Check if a username is already taken
     */
    public function usernameExists($username) {
        $sql  = "SELECT id FROM {$this->table} WHERE username = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$username]);
        return $stmt->fetch() !== false;
    }
    
    // =========================================================================
    // Finders
    // =========================================================================
    
    /**
     * Find designer by email
     */
    public function findByEmail($email) {
        $sql  = "SELECT * FROM {$this->table} WHERE email = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Find designer by username
     */
    public function findByUsername($username) {
        $sql  = "SELECT * FROM {$this->table} WHERE username = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$username]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Find designer by ID (alias kept for backwards compatibility)
     */
    public function findById($id) {
        return $this->find($id);
    }
    
    // =========================================================================
    // Profile & password update (used by designers themselves)
    // =========================================================================
    
    /**
     * Update designer profile — excludes email and personal_contact
     */
    public function updateProfile($id, $data) {
        $sql = "UPDATE {$this->table} SET 
                first_name = ?,
                middle_name = ?,
                last_name = ?,
                date_of_birth = ?,
                blood_group = ?,
                father_husband_name = ?,
                mother_name = ?,
                spouse_name = ?,
                guardian_occupation = ?,
                guardian_contact = ?,
                complete_address = ?,
                area_location = ?,
                country = ?,
                state = ?,
                district = ?,
                city = ?,
                zip_code = ?,
                designer_qualification = ?,
                college_board_name = ?,
                technical_qualification = ?,
                institute_name = ?,
                industrial_experience = ?,
                fashion_show_participation = ?,
                signature_style = ?,
                religion = ?,
                category = ?,
                work_portfolio = ?,
                updated_at = NOW()
                WHERE id = ?";
        
        $params = [
            $data['first_name'],
            $data['middle_name'],
            $data['last_name'],
            $data['date_of_birth'],
            $data['blood_group'],
            $data['father_husband_name'],
            $data['mother_name'],
            $data['spouse_name'],
            $data['guardian_occupation'],
            $data['guardian_contact'],
            $data['complete_address'],
            $data['area_location'],
            $data['country'],
            $data['state'],
            $data['district'],
            $data['city'],
            $data['zip_code'],
            $data['designer_qualification'],
            $data['college_board_name'],
            $data['technical_qualification'],
            $data['institute_name'],
            $data['industrial_experience'],
            $data['fashion_show_participation'],
            $data['signature_style'],
            $data['religion'],
            $data['category'],
            $data['work_portfolio'],
            $id,
        ];
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    
    /**
     * Update password
     */
    public function updatePassword($id, $newPassword) {
        $sql  = "UPDATE {$this->table} SET password = ?, updated_at = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([password_hash($newPassword, PASSWORD_DEFAULT), $id]);
    }
    
    /**
     * Verify password
     */
    public function verifyPassword($id, $password) {
        $sql  = "SELECT password FROM {$this->table} WHERE id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$result) {
            return false;
        }
        
        return password_verify($password, $result['password']);
    }
    
    // =========================================================================
    // List queries
    // =========================================================================
    
    /**
     * Get all designers — used by admin list
     */
    public function getAll() {
        $sql = "SELECT id, username, first_name, middle_name, last_name, email, 
                       personal_contact, date_of_birth, blood_group,
                       designer_qualification, college_board_name, 
                       signature_file, resume_file, photo_file,
                       city, state, district,
                       status, created_at
                FROM {$this->table} 
                ORDER BY 
                    CASE status 
                        WHEN 'pending'  THEN 1
                        WHEN 'approved' THEN 2
                        WHEN 'rejected' THEN 3
                    END,
                    created_at DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Get approved designers for homepage (limited)
     */
    public function getApproved($limit = 8) {
        $limit = (int)$limit;
        
        $sql  = "SELECT id, username, first_name, middle_name, last_name, email,
                       designer_qualification, college_board_name,
                       photo_file, city, state, district,
                       signature_style, work_portfolio,
                       approved_at
                FROM {$this->table} 
                WHERE status = 'approved'
                ORDER BY approved_at DESC
                LIMIT {$limit}";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Get all approved designers (listing page)
     */
    public function getAllApproved() {
        $sql  = "SELECT id, username, first_name, middle_name, last_name, email,
                       designer_qualification, college_board_name,
                       technical_qualification, institute_name,
                       industrial_experience, fashion_show_participation,
                       photo_file, city, state, district,
                       signature_style, work_portfolio,
                       approved_at
                FROM {$this->table} 
                WHERE status = 'approved'
                ORDER BY approved_at DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Get pending designers for admin — paginated
     */
    public function getPending($limit = 50, $offset = 0) {
        $limit  = (int)$limit;
        $offset = (int)$offset;
        
        $sql  = "SELECT * FROM {$this->table} 
                WHERE status = 'pending' 
                ORDER BY created_at DESC 
                LIMIT {$limit} OFFSET {$offset}";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    // =========================================================================
    // Status actions
    // =========================================================================
    
    /**
     * Approve designer
     */
    public function approve($id, $adminId) {
        $sql  = "UPDATE {$this->table} 
                SET status = 'approved', approved_by = ?, approved_at = NOW() 
                WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$adminId, $id]);
    }
    
    /**
     * Reject designer
     */
    public function reject($id, $reason) {
        $sql  = "UPDATE {$this->table} 
                SET status = 'rejected', rejection_reason = ? 
                WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$reason, $id]);
    }
    
    // =========================================================================
    // File helper
    // =========================================================================
    
    /**
     * Update a single file column
     */
    public function updateFiles($id, $fileType, $filePath) {
        $column = $fileType . '_file';
        $sql    = "UPDATE {$this->table} SET {$column} = ? WHERE id = ?";
        $stmt   = $this->db->prepare($sql);
        return $stmt->execute([$filePath, $id]);
    }
    
    // =========================================================================
    // Statistics & public profile
    // =========================================================================
    
    /**
     * Get designer count statistics
     */
    public function getStatistics() {
        $sql  = "SELECT 
                    COUNT(CASE WHEN status = 'pending'  THEN 1 END) AS pending,
                    COUNT(CASE WHEN status = 'approved' THEN 1 END) AS approved,
                    COUNT(CASE WHEN status = 'rejected' THEN 1 END) AS rejected,
                    COUNT(*) AS total
                FROM {$this->table}";
        $stmt = $this->db->query($sql);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    
    /**
     * Get a single approved designer's public profile
     */
    public function getPublicProfile($id) {
        $sql  = "SELECT id, username, first_name, middle_name, last_name,
                       designer_qualification, college_board_name,
                       technical_qualification, institute_name,
                       industrial_experience, fashion_show_participation,
                       signature_style, work_portfolio,
                       photo_file, city, state, district,
                       approved_at
                FROM {$this->table} 
                WHERE id = ? AND status = 'approved'
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}
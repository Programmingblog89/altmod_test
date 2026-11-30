<?php
// Models/Address.php
namespace Models;

class Address extends Model {
    protected $table = 'addresses';
    
    /**
     * Get all addresses for a user
     */
    public function getUserAddresses($userId) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE user_id = :user_id 
                ORDER BY is_default DESC, created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get default address for a user
     */
    public function getDefaultAddress($userId) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE user_id = :user_id AND is_default = 1 
                LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetch();
    }
    
    /**
     * Set address as default
     */
    public function setAsDefault($userId, $addressId) {
        // First, remove default from all addresses
        $sql = "UPDATE {$this->table} SET is_default = 0 WHERE user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        
        // Set new default
        $sql = "UPDATE {$this->table} SET is_default = 1 
                WHERE id = :address_id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'address_id' => $addressId,
            'user_id' => $userId
        ]);
    }
    
    /**
     * Verify address belongs to user
     */
    public function verifyUserAddress($userId, $addressId) {
        $sql = "SELECT id FROM {$this->table} 
                WHERE id = :address_id AND user_id = :user_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'address_id' => $addressId,
            'user_id' => $userId
        ]);
        
        return $stmt->fetch() ? true : false;
    }
    
    /**
     * Delete address
     */
    public function deleteUserAddress($userId, $addressId) {
        $sql = "DELETE FROM {$this->table} 
                WHERE id = :address_id AND user_id = :user_id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'address_id' => $addressId,
            'user_id' => $userId
        ]);
    }
}
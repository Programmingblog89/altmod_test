<?php
// Models/Setting.php
namespace Models;

class Setting extends Model {
    protected $table = 'settings';
    
    /**
     * Get all settings
     */
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY setting_group, setting_key");
        return $stmt->fetchAll();
    }
    
    /**
     * Get settings by group
     */
    public function getByGroup($group) {
        $sql = "SELECT * FROM {$this->table} WHERE setting_group = :group ORDER BY setting_key";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':group', $group);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get single setting by key
     */
    public function getByKey($key) {
        $sql = "SELECT * FROM {$this->table} WHERE setting_key = :key LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':key', $key);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    /**
     * Update setting
     */
    public function updateSetting($key, $value, $updatedBy = null) {
        $sql = "UPDATE {$this->table} 
                SET setting_value = :value, 
                    updated_by = :updated_by,
                    updated_at = NOW() 
                WHERE setting_key = :key";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':value', $value);
        $stmt->bindParam(':updated_by', $updatedBy);
        $stmt->bindParam(':key', $key);
        
        return $stmt->execute();
    }
    
    /**
     * Get all settings as key-value array
     */
    public function getAllAsArray() {
        $settings = $this->getAll();
        $result = [];
        
        foreach ($settings as $setting) {
            $result[$setting['setting_key']] = $setting['setting_value'];
        }
        
        return $result;
    }
    
    /**
     * Get settings grouped by category
     */
    public function getGrouped() {
        $settings = $this->getAll();
        $grouped = [];
        
        foreach ($settings as $setting) {
            $group = $setting['setting_group'];
            if (!isset($grouped[$group])) {
                $grouped[$group] = [];
            }
            $grouped[$group][] = $setting;
        }
        
        return $grouped;
    }



    /**
     * Update setting with file (for newdrop_thumbnail)
     */
    public function updateSettingWithFile($key, $value, $updatedBy = null) {
        $sql = "UPDATE {$this->table} 
                SET setting_value = :value, 
                    newdrop_thumbnail = :value,
                    updated_by = :updated_by,
                    updated_at = NOW() 
                WHERE setting_key = :key";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':value', $value);
        $stmt->bindParam(':updated_by', $updatedBy);
        $stmt->bindParam(':key', $key);
        
        return $stmt->execute();
    }




}

?>
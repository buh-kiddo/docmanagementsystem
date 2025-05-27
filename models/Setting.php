<?php
require_once __DIR__ . '/Model.php';

/**
 * Setting Model
 * Handles system settings-related database operations
 */
class Setting extends Model {
    protected $table = 'settings';
    
    /**
     * Get all settings for a company
     * 
     * @param int $companyId Company ID
     * @return array List of settings
     */
    public function getSettingsByCompany($companyId) {
        $sql = "SELECT * FROM {$this->table} WHERE company_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $companyId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Get a specific setting value
     * 
     * @param int $companyId Company ID
     * @param string $key Setting key
     * @return string|null Setting value or null if not found
     */
    public function getSetting($companyId, $key) {
        $sql = "SELECT setting_value FROM {$this->table} WHERE company_id = ? AND setting_key = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('is', $companyId, $key);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['setting_value'];
        }
        
        return null;
    }
    
    /**
     * Update or create a setting
     * 
     * @param int $companyId Company ID
     * @param string $key Setting key
     * @param string $value Setting value
     * @return bool Success status
     */
    public function updateSetting($companyId, $key, $value) {
        // Check if setting exists
        $sql = "SELECT id FROM {$this->table} WHERE company_id = ? AND setting_key = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('is', $companyId, $key);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Update existing setting
            $row = $result->fetch_assoc();
            $sql = "UPDATE {$this->table} SET setting_value = ?, updated_at = NOW() WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('si', $value, $row['id']);
            return $stmt->execute();
        } else {
            // Create new setting
            $sql = "INSERT INTO {$this->table} (company_id, setting_key, setting_value) VALUES (?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('iss', $companyId, $key, $value);
            return $stmt->execute();
        }
    }
    
    /**
     * Delete a setting
     * 
     * @param int $companyId Company ID
     * @param string $key Setting key
     * @return bool Success status
     */
    public function deleteSetting($companyId, $key) {
        $sql = "DELETE FROM {$this->table} WHERE company_id = ? AND setting_key = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('is', $companyId, $key);
        return $stmt->execute();
    }
}

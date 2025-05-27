<?php
require_once __DIR__ . '/Model.php';

/**
 * Admin Model
 * Handles admin-related database operations
 */
class Admin extends Model {
    protected $table = 'admins';
    
    /**
     * Authenticate an admin
     * 
     * @param string $username Username or email
     * @param string $password Password
     * @return array|bool Admin data or false if authentication fails
     */
    public function authenticate($username, $password) {
        $sql = "SELECT * FROM {$this->table} WHERE username = ? OR email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ss', $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $admin = $result->fetch_assoc();
            
            if (password_verify($password, $admin['password'])) {
                // Update last login time
                $this->update($admin['id'], ['last_login' => date('Y-m-d H:i:s')]);
                
                // Remove password before returning admin data
                unset($admin['password']);
                
                return $admin;
            }
        }
        
        return false;
    }
    
    /**
     * Log admin action
     * 
     * @param int $adminId Admin ID
     * @param string $action Action performed
     * @param string $entityType Entity type
     * @param int $entityId Entity ID
     * @param string $details Action details
     * @return bool Success status
     */
    public function logAction($adminId, $action, $entityType, $entityId, $details = '') {
        $sql = "INSERT INTO admin_audit_logs (admin_id, action, entity_type, entity_id, details, ip_address, user_agent) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ississs', $adminId, $action, $entityType, $entityId, $details, $ipAddress, $userAgent);
        
        return $stmt->execute();
    }
}
?>

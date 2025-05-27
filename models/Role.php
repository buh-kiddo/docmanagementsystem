<?php
require_once __DIR__ . '/Model.php';

/**
 * Role Model
 * Handles role-related database operations
 */
class Role extends Model {
    protected $table = 'roles';
    
    /**
     * Get all roles
     */
    public function getAllRoles() {
        return $this->all([], 'name ASC');
    }
    
    /**
     * Get role by name
     */
    public function getRoleByName($name) {
        $sql = "SELECT * FROM {$this->table} WHERE name = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $name);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        
        return null;
    }
    
    /**
     * Get users with a specific role
     */
    public function getUsersWithRole($roleId) {
        $sql = "SELECT u.* FROM users u 
                JOIN user_roles ur ON u.id = ur.user_id 
                WHERE ur.role_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $roleId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        
        return [];
    }
    
    /**
     * Get roles by names
     * 
     * @param array $roleNames Array of role names to retrieve
     * @return array Array of role records
     */
    public function getRolesByNames($roleNames) {
        if (empty($roleNames)) {
            return [];
        }
        
        // Create placeholders for the IN clause
        $placeholders = implode(',', array_fill(0, count($roleNames), '?'));
        
        $sql = "SELECT * FROM {$this->table} WHERE name IN ($placeholders) ORDER BY name ASC";
        
        $stmt = $this->db->prepare($sql);
        
        // Bind parameters dynamically
        $types = str_repeat('s', count($roleNames));
        $stmt->bind_param($types, ...$roleNames);
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        
        return [];
    }
    
    /**
     * Get roles by user ID
     * 
     * @param int $userId User ID to get roles for
     * @return array Array of role records
     */
    public function getRolesByUserId($userId) {
        $sql = "SELECT r.* FROM {$this->table} r 
                JOIN user_roles ur ON r.id = ur.role_id 
                WHERE ur.user_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        
        return [];
    }
}

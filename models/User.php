<?php
require_once __DIR__ . '/Model.php';

/**
 * User Model
 * Handles user-related database operations
 */
class User extends Model {
    protected $table = 'users';
    
    /**
     * Create a new user
     */
    public function createUser($userData) {
        // Hash the password
        $userData['password'] = password_hash($userData['password'], PASSWORD_DEFAULT);
        
        return $this->create($userData);
    }
    
    /**
     * Authenticate a user
     */
    public function authenticate($username, $password) {
        $sql = "SELECT * FROM {$this->table} WHERE username = ? OR email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ss', $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                // Update last login time
                $this->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);
                
                // Remove password before returning user data
                unset($user['password']);
                
                return $user;
            }
        }
        
        return false;
    }
    
    /**
     * Get user roles
     */
    public function getRoles($userId) {
        $sql = "SELECT r.* FROM roles r 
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
    
    /**
     * Check if user has a specific role
     */
    public function hasRole($userId, $roleName) {
        $sql = "SELECT COUNT(*) as count FROM roles r 
                JOIN user_roles ur ON r.id = ur.role_id 
                WHERE ur.user_id = ? AND r.name = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('is', $userId, $roleName);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['count'] > 0;
        }
        
        return false;
    }
    
    /**
     * Assign role to user
     */
    public function assignRole($userId, $roleId) {
        $sql = "INSERT INTO user_roles (user_id, role_id) VALUES (?, ?)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ii', $userId, $roleId);
        
        return $stmt->execute();
    }
    
    /**
     * Remove role from user
     */
    public function removeRole($userId, $roleId) {
        $sql = "DELETE FROM user_roles WHERE user_id = ? AND role_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ii', $userId, $roleId);
        
        return $stmt->execute();
    }
    
    /**
     * Get users by company
     */
    public function getUsersByCompany($companyId) {
        return $this->all(['company_id' => $companyId]);
    }
    
    /**
     * Get managers by company
     * 
     * @param int $companyId Company ID
     * @return array List of managers
     */
    public function getManagersByCompany($companyId) {
        $sql = "SELECT u.* FROM {$this->table} u 
                JOIN user_roles ur ON u.id = ur.user_id 
                JOIN roles r ON ur.role_id = r.id 
                WHERE u.company_id = ? AND r.name = 'manager'
                ORDER BY u.id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $companyId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        
        return [];
    }
    
    /**
     * Count users by company
     * 
     * @param int $companyId Company ID
     * @return int Number of users
     */
    public function countByCompany($companyId) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE company_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $companyId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['count'];
        }
        
        return 0;
    }
    
    /**
     * Remove all roles from a user
     * 
     * @param int $userId User ID
     * @return bool Success status
     */
    public function removeAllRoles($userId) {
        $sql = "DELETE FROM user_roles WHERE user_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $userId);
        
        return $stmt->execute();
    }
    
    /**
     * Update a user with proper handling of company_id and password
     * 
     * @param int $id User ID
     * @param array $data User data to update
     * @return bool Success status
     */
    public function update($id, $data) {
        // Handle password hashing if provided
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        // Ensure company_id is properly set as an integer
        if (isset($data['company_id'])) {
            $data['company_id'] = (int)$data['company_id'];
        }
        
        // Call parent update method
        return parent::update($id, $data);
    }
    
    /**
     * Get users by role
     * 
     * @param string $roleName Role name to filter by
     * @return array List of users with the specified role
     */
    public function getUsersByRole($roleName) {
        $sql = "SELECT u.* FROM {$this->table} u
                JOIN user_roles ur ON u.id = ur.user_id
                JOIN roles r ON ur.role_id = r.id
                WHERE r.name = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $roleName);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $users = [];
        while ($row = $result->fetch_assoc()) {
            // Remove password for security
            unset($row['password']);
            $users[] = $row;
        }
        
        return $users;
    }
}

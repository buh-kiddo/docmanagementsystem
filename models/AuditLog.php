<?php
require_once __DIR__ . '/Model.php';

/**
 * AuditLog Model
 * Handles audit logging functionality
 */
class AuditLog extends Model {
    protected $table = 'audit_logs';
    
    /**
     * Log an action
     */
    public function logAction($userId, $action, $entityType, $entityId, $details = null) {
        // Ensure action is not null
        if ($action === null) {
            $action = 'unknown';
        }
        
        $data = [
            'user_id' => $userId,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'details' => $details,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
        ];
        
        return $this->create($data);
    }
    
    /**
     * Alias for logAction (for backward compatibility)
     */
    public function log($userId, $entityType, $entityId, $action, $details = null) {
        return $this->logAction($userId, $action, $entityType, $entityId, $details);
    }
    
    /**
     * Get logs by company
     */
    public function getLogsByCompany($companyId, $limit = 100, $offset = 0) {
        $sql = "SELECT al.*, u.username, u.first_name, u.last_name 
                FROM {$this->table} al
                LEFT JOIN users u ON al.user_id = u.id
                WHERE u.company_id = ?
                ORDER BY al.created_at DESC
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('iii', $companyId, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        
        return [];
    }
    
    /**
     * Get logs by user
     */
    public function getLogsByUser($userId, $limit = 100, $offset = 0) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE user_id = ?
                ORDER BY created_at DESC
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('iii', $userId, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        
        return [];
    }
    
    /**
     * Get logs by entity
     */
    public function getLogsByEntity($entityType, $entityId, $limit = 100, $offset = 0) {
        $sql = "SELECT al.*, u.username, u.first_name, u.last_name 
                FROM {$this->table} al
                LEFT JOIN users u ON al.user_id = u.id
                WHERE al.entity_type = ? AND al.entity_id = ?
                ORDER BY al.created_at DESC
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('siii', $entityType, $entityId, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        
        return [];
    }
}

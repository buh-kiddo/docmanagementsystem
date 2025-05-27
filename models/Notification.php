<?php
require_once __DIR__ . '/Model.php';

/**
 * Notification Model
 * Handles notification-related database operations
 */
class Notification extends Model {
    protected $table = 'notifications';
    
    /**
     * Check if a similar notification already exists to prevent duplicates
     * 
     * @param int $userId User ID
     * @param string $type Notification type
     * @param int $relatedId Related entity ID
     * @param string $relatedType Related entity type
     * @param int $timeWindowSeconds Time window in seconds to check for duplicates (default: 60)
     * @return bool True if a similar notification exists, false otherwise
     */
    public function similarNotificationExists($userId, $type, $relatedId = null, $relatedType = null, $timeWindowSeconds = 60) {
        // If no related ID or type, we can't check for duplicates effectively
        if ($relatedId === null || $relatedType === null) {
            return false;
        }
        
        // Calculate the time threshold
        $timeThreshold = date('Y-m-d H:i:s', time() - $timeWindowSeconds);
        
        // Build the query
        $sql = "SELECT COUNT(*) as count FROM {$this->table} 
                WHERE user_id = ? 
                AND type = ? 
                AND related_id = ? 
                AND related_type = ? 
                AND created_at >= ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('isiss', $userId, $type, $relatedId, $relatedType, $timeThreshold);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        // If count > 0, a similar notification exists
        return ($row['count'] > 0);
    }
    
    /**
     * Create a new notification (with duplicate prevention)
     */
    public function createNotification($userId, $title, $message, $type, $relatedId = null, $relatedType = null, $targetUrl = null) {
        // Check for similar notifications in the last minute to prevent duplicates
        if ($this->similarNotificationExists($userId, $type, $relatedId, $relatedType)) {
            // Skip creating a duplicate notification
            return true;
        }
        
        $data = [
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'is_read' => 0,
            'related_id' => $relatedId,
            'related_type' => $relatedType
        ];
        
        // Only include target_url if it's provided and the column exists
        // This is a temporary fix until the database is updated
        if ($targetUrl !== null) {
            // Check if target_url column exists
            try {
                $sql = "SHOW COLUMNS FROM {$this->table} LIKE 'target_url'";
                $result = $this->db->query($sql);
                
                if ($result && $result->num_rows > 0) {
                    $data['target_url'] = $targetUrl;
                }
            } catch (Exception $e) {
                // Column doesn't exist, ignore
            }
        }
        
        return $this->create($data);
    }
    
    /**
     * Get unread notifications for a user
     */
    public function getUnreadNotifications($userId) {
        return $this->all(['user_id' => $userId, 'is_read' => 0], 'created_at DESC');
    }
    
    /**
     * Mark notification as read
     */
    public function markAsRead($id) {
        return $this->update($id, ['is_read' => 1]);
    }
    
    /**
     * Mark all notifications as read for a user
     */
    public function markAllAsRead($userId) {
        $sql = "UPDATE {$this->table} SET is_read = 1 WHERE user_id = ? AND is_read = 0";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $userId);
        
        return $stmt->execute();
    }
    
    /**
     * Get notification count for a user
     */
    public function getUnreadCount($userId) {
        return $this->count(['user_id' => $userId, 'is_read' => 0]);
    }
    
    /**
     * Get notification by ID
     * 
     * @param int $id Notification ID
     * @return array|false Notification data or false if not found
     */
    public function getNotification($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return false;
        }
        
        return $result->fetch_assoc();
    }
    
    /**
     * Delete old notifications
     */
    public function deleteOldNotifications($daysOld = 30) {
        $date = date('Y-m-d H:i:s', strtotime("-{$daysOld} days"));
        
        $sql = "DELETE FROM {$this->table} WHERE created_at < ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $date);
        
        return $stmt->execute();
    }
}

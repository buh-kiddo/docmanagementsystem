<?php
require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/Notification.php';

/**
 * DocumentComment Model
 * Handles document comment-related database operations
 */
class DocumentComment extends Model {
    protected $table = 'document_comments';
    
    /**
     * Add a comment to a document
     * 
     * @param int $documentId Document ID
     * @param int $userId User ID
     * @param string $comment Comment text
     * @param string $commentType Comment type (public or internal)
     * @return int|false New comment ID or false if failed
     */
    public function addComment($documentId, $userId, $comment, $commentType = 'public') {
        $sql = "INSERT INTO {$this->table} 
                (document_id, user_id, comment, comment_type, created_at) 
                VALUES (?, ?, ?, ?, NOW())";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('iiss', $documentId, $userId, $comment, $commentType);
        
        if ($stmt->execute()) {
            return $stmt->insert_id;
        }
        
        return false;
    }
    
    /**
     * Get comments for a document
     * 
     * @param int $documentId Document ID
     * @param string $commentType Comment type (public, internal, or all)
     * @return array List of comments
     */
    public function getComments($documentId, $commentType = 'all') {
        $sql = "SELECT c.*, u.first_name, u.last_name
                FROM {$this->table} c
                JOIN users u ON c.user_id = u.id
                WHERE c.document_id = ?";
        
        $params = [$documentId];
        $types = 'i';
        
        if ($commentType !== 'all') {
            $sql .= " AND c.comment_type = ?";
            $params[] = $commentType;
            $types .= 's';
        }
        
        $sql .= " ORDER BY c.created_at ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $comments = [];
        while ($row = $result->fetch_assoc()) {
            $comments[] = $row;
        }
        
        return $comments;
    }
}
?>

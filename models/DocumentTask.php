<?php
/**
 * Document Management System
 * Document Task Model
 */

require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/Notification.php';

/**
 * DocumentTask Model
 * Handles document task-related database operations
 * This model is used for task assignments between users and managers
 */
class DocumentTask extends Model {
    protected $table = 'document_tasks';
    
    /**
     * Create a new document task
     * 
     * @param int $assignedBy User ID who assigned the task
     * @param int $assignedTo User ID to whom the task is assigned
     * @param string $title Task title
     * @param string $description Task description
     * @param string $dueDate Due date for the task (YYYY-MM-DD)
     * @param int $documentTypeId Document type ID (optional)
     * @param int $documentId Related document ID (optional)
     * @return int|false New task ID or false if failed
     */
    public function createTask($assignedBy, $assignedTo, $title, $description, $dueDate, $documentTypeId = null, $documentId = null) {
        $sql = "INSERT INTO {$this->table} 
                (assigned_by, assigned_to, title, description, due_date, document_type_id, document_id, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW())";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('iisssii', $assignedBy, $assignedTo, $title, $description, $dueDate, $documentTypeId, $documentId);
        
        if ($stmt->execute()) {
            $taskId = $stmt->insert_id;
            
            // Create notification for the assigned user
            $notificationModel = new Notification();
            $notificationModel->createNotification(
                $assignedTo,
                'New Task Assigned',
                "You have been assigned a new task: {$title}",
                'task',
                $taskId,
                'document_task',
                '/Document_Management_System/tasks/view.php?id=' . $taskId
            );
            
            return $taskId;
        }
        
        return false;
    }
    
    /**
     * Update task status
     * 
     * @param int $taskId Task ID
     * @param string $status New status (pending, in_progress, completed, rejected)
     * @param string $feedback Feedback message (optional)
     * @return bool Success status
     */
    public function updateTaskStatus($taskId, $status, $feedback = null) {
        $data = [
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($feedback) {
            $data['feedback'] = $feedback;
        }
        
        $success = $this->update($taskId, $data);
        
        if ($success) {
            // Get task details to create notification
            $task = $this->getTask($taskId);
            
            if ($task) {
                $notificationModel = new Notification();
                
                // Notify the task creator or assignee (whoever didn't update the status)
                $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
                $recipientId = ($userId == $task['assigned_by']) ? $task['assigned_to'] : $task['assigned_by'];
                
                // Create a single notification
                $notificationModel->createNotification(
                    $recipientId,
                    'Task Status Updated',
                    "Task '{$task['title']}' status has been updated to {$status}",
                    'task_update',
                    $taskId,
                    'document_task',
                    '/Document_Management_System/tasks/view.php?id=' . $taskId
                );
                
                // If task is completed and has a document, notify assigned user
                if ($status === 'completed' && $task['document_id'] && $recipientId != $task['assigned_to']) {
                    $notificationModel->createNotification(
                        $task['assigned_to'],
                        'Task Completed',
                        "Task '{$task['title']}' has been marked as completed",
                        'task_completed',
                        $taskId,
                        'document_task',
                        '/Document_Management_System/tasks/view.php?id=' . $taskId
                    );
                }
            }
        }
        
        return $success;
    }
    
    /**
     * Get task by ID
     * 
     * @param int $taskId Task ID
     * @return array|false Task data or false if not found
     */
    public function getTask($taskId) {
        $sql = "SELECT t.*, 
                creator.first_name as creator_first_name, creator.last_name as creator_last_name,
                assignee.first_name as assignee_first_name, assignee.last_name as assignee_last_name,
                dt.name as document_type_name, d.document_number, d.title as document_title
                FROM {$this->table} t
                LEFT JOIN users creator ON t.assigned_by = creator.id
                LEFT JOIN users assignee ON t.assigned_to = assignee.id
                LEFT JOIN document_types dt ON t.document_type_id = dt.id
                LEFT JOIN documents d ON t.document_id = d.id
                WHERE t.id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $taskId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return false;
        }
        
        return $result->fetch_assoc();
    }
    
    /**
     * Get tasks assigned to a user
     * 
     * @param int $userId User ID
     * @param string $status Filter by status (optional)
     * @return array List of tasks
     */
    public function getTasksAssignedToUser($userId, $status = null) {
        $sql = "SELECT t.*, 
                creator.first_name as creator_first_name, creator.last_name as creator_last_name,
                dt.name as document_type_name, d.document_number, d.title as document_title
                FROM {$this->table} t
                LEFT JOIN users creator ON t.assigned_by = creator.id
                LEFT JOIN document_types dt ON t.document_type_id = dt.id
                LEFT JOIN documents d ON t.document_id = d.id
                WHERE t.assigned_to = ?";
        
        $params = [$userId];
        $types = 'i';
        
        if ($status) {
            $sql .= " AND t.status = ?";
            $params[] = $status;
            $types .= 's';
        }
        
        $sql .= " ORDER BY t.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $tasks = [];
        while ($row = $result->fetch_assoc()) {
            $tasks[] = $row;
        }
        
        return $tasks;
    }
    
    /**
     * Get tasks assigned by a user
     * 
     * @param int $userId User ID
     * @param string $status Filter by status (optional)
     * @return array List of tasks
     */
    public function getTasksAssignedByUser($userId, $status = null) {
        $sql = "SELECT t.*, 
                assignee.first_name as assignee_first_name, assignee.last_name as assignee_last_name,
                dt.name as document_type_name, d.document_number, d.title as document_title
                FROM {$this->table} t
                LEFT JOIN users assignee ON t.assigned_to = assignee.id
                LEFT JOIN document_types dt ON t.document_type_id = dt.id
                LEFT JOIN documents d ON t.document_id = d.id
                WHERE t.assigned_by = ?";
        
        $params = [$userId];
        $types = 'i';
        
        if ($status) {
            $sql .= " AND t.status = ?";
            $params[] = $status;
            $types .= 's';
        }
        
        $sql .= " ORDER BY t.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $tasks = [];
        while ($row = $result->fetch_assoc()) {
            $tasks[] = $row;
        }
        
        return $tasks;
    }
    
    /**
     * Link a document to a task
     * 
     * @param int $taskId Task ID
     * @param int $documentId Document ID
     * @return bool Success or failure
     */
    public function linkDocumentToTask($taskId, $documentId) {
        $sql = "UPDATE {$this->table} SET document_id = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ii', $documentId, $taskId);
        
        if ($stmt->execute()) {
            // Get task details for notification
            $task = $this->getTask($taskId);
            
            if ($task) {
                // Create notification for the task assignee
                $notificationModel = new Notification();
                $notificationModel->createNotification(
                    $task['assigned_to'],
                    'Document Linked to Task',
                    "A document has been linked to your task: {$task['title']}",
                    'task',
                    $taskId,
                    'document_task',
                    '/Document_Management_System/tasks/view.php?id=' . $taskId
                );
                
                // Create notification for the task creator
                if ($task['assigned_by'] != $task['assigned_to']) {
                    $notificationModel->createNotification(
                        $task['assigned_by'],
                        'Document Linked to Task',
                        "A document has been linked to the task: {$task['title']}",
                        'task',
                        $taskId,
                        'document_task',
                        '/Document_Management_System/tasks/view.php?id=' . $taskId
                    );
                }
            }
            
            return true;
        }
        
        return false;
    }
    
    /**
     * Add a comment to a task
     * 
     * @param int $taskId Task ID
     * @param int $userId User ID
     * @param string $comment Comment text
     * @return int|false New comment ID or false if failed
     */
    public function addTaskComment($taskId, $userId, $comment) {
        $sql = "INSERT INTO document_task_comments 
                (task_id, user_id, comment, created_at) 
                VALUES (?, ?, ?, NOW())";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('iis', $taskId, $userId, $comment);
        
        if ($stmt->execute()) {
            $commentId = $stmt->insert_id;
            
            // Get task details to create notification
            $task = $this->getTask($taskId);
            
            if ($task) {
                $notificationModel = new Notification();
                
                // Determine recipient (if comment by assignee, notify creator and vice versa)
                $recipientId = ($userId == $task['assigned_by']) ? $task['assigned_to'] : $task['assigned_by'];
                
                // Create a single notification
                $notificationModel->createNotification(
                    $recipientId,
                    'New Task Comment',
                    "New comment on task '{$task['title']}'",
                    'task_comment',
                    $taskId,
                    'document_task',
                    '/Document_Management_System/tasks/view.php?id=' . $taskId
                );
            }
            
            return $commentId;
        }
        
        return false;
    }
    
    /**
     * Get comments for a task
     * 
     * @param int $taskId Task ID
     * @return array List of comments
     */
    public function getTaskComments($taskId) {
        $sql = "SELECT c.*, u.first_name, u.last_name
                FROM document_task_comments c
                JOIN users u ON c.user_id = u.id
                WHERE c.task_id = ?
                ORDER BY c.created_at ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $taskId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $comments = [];
        while ($row = $result->fetch_assoc()) {
            $comments[] = $row;
        }
        
        return $comments;
    }
}

<?php
require_once __DIR__ . '/../models/DocumentTask.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/DocumentType.php';
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../models/Notification.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/Controller.php';

/**
 * TaskController
 * Handles document task operations between users and managers
 */
class TaskController extends Controller {
    protected $taskModel;
    protected $userModel;
    protected $documentTypeModel;
    protected $documentModel;
    protected $notificationModel;
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->taskModel = new DocumentTask();
        $this->userModel = new User();
        $this->documentTypeModel = new DocumentType();
        $this->documentModel = new Document();
        $this->notificationModel = new Notification();
    }
    
    /**
     * Display task list
     */
    public function index() {
        Auth::requireLogin();
        
        $userId = Auth::getUserId();
        $isManager = Auth::isManager();
        $isAdmin = Auth::isAdmin();
        
        // Get tasks assigned to the current user
        $tasksAssignedToMe = $this->taskModel->getTasksAssignedToUser($userId);
        
        // Get tasks assigned by the current user (for managers/admins)
        $tasksAssignedByMe = [];
        if ($isManager || $isAdmin) {
            $tasksAssignedByMe = $this->taskModel->getTasksAssignedByUser($userId);
        }
        
        // Get users for task assignment (for managers/admins)
        $users = [];
        if ($isManager || $isAdmin) {
            $companyId = Auth::getCompanyId();
            $users = $this->userModel->getUsersByCompany($companyId);
        }
        
        // Get document types for task creation
        $documentTypes = $this->documentTypeModel->getAllTypes();
        
        return $this->render('tasks/index', [
            'tasksAssignedToMe' => $tasksAssignedToMe,
            'tasksAssignedByMe' => $tasksAssignedByMe,
            'users' => $users,
            'documentTypes' => $documentTypes,
            'isManager' => $isManager,
            'isAdmin' => $isAdmin,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Create a new task
     */
    public function create() {
        Auth::requireLogin();
        
        // Only managers and admins can create tasks
        if (!Auth::isManager() && !Auth::isAdmin()) {
            $this->setFlash('error', 'You do not have permission to create tasks');
            $this->redirect('/Document_Management_System/tasks/index.php');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $assignedBy = Auth::getUserId();
            $assignedTo = isset($_POST['assigned_to']) ? (int)$_POST['assigned_to'] : 0;
            $title = isset($_POST['title']) ? trim($_POST['title']) : '';
            $description = isset($_POST['description']) ? trim($_POST['description']) : '';
            $dueDate = isset($_POST['due_date']) ? trim($_POST['due_date']) : '';
            $documentTypeId = isset($_POST['document_type_id']) ? (int)$_POST['document_type_id'] : null;
            
            // Validate inputs
            $errors = [];
            
            if (empty($assignedTo)) {
                $errors[] = 'Please select a user to assign the task to';
            }
            
            if (empty($title)) {
                $errors[] = 'Task title is required';
            }
            
            if (empty($dueDate)) {
                $errors[] = 'Due date is required';
            } else {
                // Validate date format
                $date = date_create_from_format('Y-m-d', $dueDate);
                if (!$date) {
                    $errors[] = 'Invalid due date format. Please use YYYY-MM-DD';
                }
            }
            
            if (!empty($errors)) {
                $this->setFlash('error', $errors);
                $this->redirect('/Document_Management_System/tasks/index.php');
            }
            
            // Create the task
            $taskId = $this->taskModel->createTask(
                $assignedBy,
                $assignedTo,
                $title,
                $description,
                $dueDate,
                $documentTypeId
            );
            
            if ($taskId) {
                $this->setFlash('success', 'Task created successfully');
                $this->redirect('/Document_Management_System/tasks/view.php?id=' . $taskId);
            } else {
                $this->setFlash('error', 'Failed to create task');
                $this->redirect('/Document_Management_System/tasks/index.php');
            }
        } else {
            $this->redirect('/Document_Management_System/tasks/index.php');
        }
    }
    
    /**
     * View task details
     */
    public function view($id) {
        Auth::requireLogin();
        
        $task = $this->taskModel->getTask($id);
        
        if (!$task) {
            $this->setFlash('error', 'Task not found');
            $this->redirect('/Document_Management_System/tasks/index.php');
        }
        
        // Check if user has access to this task
        $userId = Auth::getUserId();
        if ($task['assigned_to'] != $userId && $task['assigned_by'] != $userId && !Auth::isAdmin()) {
            $this->setFlash('error', 'You do not have permission to view this task');
            $this->redirect('/Document_Management_System/tasks/index.php');
        }
        
        // Get task comments
        $comments = $this->taskModel->getTaskComments($id);
        
        // Get related document if exists
        $document = null;
        if ($task['document_id']) {
            $document = $this->documentModel->getDocument($task['document_id']);
        }
        
        return $this->render('tasks/view', [
            'task' => $task,
            'comments' => $comments,
            'document' => $document,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Update task status
     */
    public function updateStatus($id) {
        Auth::requireLogin();
        
        $task = $this->taskModel->getTask($id);
        
        if (!$task) {
            $this->setFlash('error', 'Task not found');
            $this->redirect('/Document_Management_System/tasks/index.php');
        }
        
        // Check if user has access to update this task
        $userId = Auth::getUserId();
        if ($task['assigned_to'] != $userId && $task['assigned_by'] != $userId && !Auth::isAdmin()) {
            $this->setFlash('error', 'You do not have permission to update this task');
            $this->redirect('/Document_Management_System/tasks/index.php');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $status = isset($_POST['status']) ? trim($_POST['status']) : '';
            $feedback = isset($_POST['feedback']) ? trim($_POST['feedback']) : null;
            
            if (empty($status)) {
                $this->setFlash('error', 'Status is required');
                $this->redirect('/Document_Management_System/tasks/view.php?id=' . $id);
            }
            
            $success = $this->taskModel->updateTaskStatus($id, $status, $feedback);
            
            if ($success) {
                $this->setFlash('success', 'Task status updated successfully');
            } else {
                $this->setFlash('error', 'Failed to update task status');
            }
            
            $this->redirect('/Document_Management_System/tasks/view.php?id=' . $id);
        } else {
            $this->redirect('/Document_Management_System/tasks/view.php?id=' . $id);
        }
    }
    
    /**
     * Add a comment to a task
     */
    public function addComment($id) {
        Auth::requireLogin();
        
        $task = $this->taskModel->getTask($id);
        
        if (!$task) {
            $this->setFlash('error', 'Task not found');
            $this->redirect('/Document_Management_System/tasks/index.php');
        }
        
        // Check if user has access to comment on this task
        $userId = Auth::getUserId();
        if ($task['assigned_to'] != $userId && $task['assigned_by'] != $userId && !Auth::isAdmin()) {
            $this->setFlash('error', 'You do not have permission to comment on this task');
            $this->redirect('/Document_Management_System/tasks/index.php');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
            
            if (empty($comment)) {
                $this->setFlash('error', 'Comment cannot be empty');
                $this->redirect('/Document_Management_System/tasks/view.php?id=' . $id);
            }
            
            $success = $this->taskModel->addTaskComment($id, $userId, $comment);
            
            if ($success) {
                $this->setFlash('success', 'Comment added successfully');
            } else {
                $this->setFlash('error', 'Failed to add comment');
            }
            
            $this->redirect('/Document_Management_System/tasks/view.php?id=' . $id);
        } else {
            $this->redirect('/Document_Management_System/tasks/view.php?id=' . $id);
        }
    }
    
    /**
     * Link a document to a task
     */
    public function linkDocument($id) {
        Auth::requireLogin();
        
        $task = $this->taskModel->getTask($id);
        
        if (!$task) {
            $this->setFlash('error', 'Task not found');
            $this->redirect('/Document_Management_System/tasks/index.php');
        }
        
        // Check if user has access to update this task
        $userId = Auth::getUserId();
        if ($task['assigned_to'] != $userId && $task['assigned_by'] != $userId && !Auth::isAdmin()) {
            $this->setFlash('error', 'You do not have permission to update this task');
            $this->redirect('/Document_Management_System/tasks/index.php');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $documentId = isset($_POST['document_id']) ? (int)$_POST['document_id'] : 0;
            
            if (empty($documentId)) {
                $this->setFlash('error', 'Please select a document');
                $this->redirect('/Document_Management_System/tasks/view.php?id=' . $id);
            }
            
            // Update the task with the document ID
            $success = $this->taskModel->update($id, ['document_id' => $documentId]);
            
            if ($success) {
                // Also update the document to link it to this task
                $this->documentModel->update($documentId, ['document_request_id' => $id]);
                
                $this->setFlash('success', 'Document linked to task successfully');
            } else {
                $this->setFlash('error', 'Failed to link document to task');
            }
            
            $this->redirect('/Document_Management_System/tasks/view.php?id=' . $id);
        } else {
            $this->redirect('/Document_Management_System/tasks/view.php?id=' . $id);
        }
    }
    
    /**
     * Update task status silently (without redirecting)
     * Used for automatic status updates when starting to work on a document
     * 
     * @param int $id Task ID
     * @param string $status New status
     * @return bool Success status
     */
    public function updateStatusSilent($id, $status) {
        Auth::requireLogin();
        
        $task = $this->taskModel->getTask($id);
        
        if (!$task) {
            return false;
        }
        
        // Check if user has access to update this task
        $userId = Auth::getUserId();
        if ($task['assigned_to'] != $userId && $task['assigned_by'] != $userId && !Auth::isAdmin()) {
            return false;
        }
        
        // Auto-generate feedback based on status
        $feedback = '';
        switch ($status) {
            case 'in_progress':
                $feedback = 'Task automatically marked as in progress when starting to work on the document.';
                break;
            case 'completed':
                $feedback = 'Task automatically marked as completed when document was finalized.';
                break;
            case 'rejected':
                $feedback = 'Task automatically marked as rejected.';
                break;
        }
        
        // Update the task status
        return $this->taskModel->updateTaskStatus($id, $status, $feedback);
    }
}

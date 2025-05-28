<?php
/**
 * Document Management System
 * Automatic Task Status Update Handler
 * 
 * This file handles automatically updating a task status when a user
 * starts working on a document directly from a task.
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../controllers/TaskController.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Check if task ID and status are provided
if (isset($_GET['task_id']) && isset($_GET['status'])) {
    // Get task ID and status
    $taskId = (int)$_GET['task_id'];
    $status = $_GET['status'];
    
    // Create controller instance
    $taskController = new TaskController();
    
    // Update task status
    $taskController->updateStatusSilent($taskId, $status);
    
    // Set success message
    $_SESSION['flash']['success'] = 'Task status updated to ' . ucfirst(str_replace('_', ' ', $status));
}

// Redirect to the document creation form
$redirectUrl = '/Document_Management_System/documents/create.php';

// Preserve all GET parameters except task_id and status
$params = [];
foreach ($_GET as $key => $value) {
    if ($key !== 'task_id' && $key !== 'status') {
        $params[] = $key . '=' . urlencode($value);
    }
}

// Add parameters to the redirect URL
if (!empty($params)) {
    $redirectUrl .= '?' . implode('&', $params);
}

// Redirect to the document creation form
header('Location: ' . $redirectUrl);
exit;
?>

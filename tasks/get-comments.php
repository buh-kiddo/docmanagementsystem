<?php
/**
 * Document Management System
 * Get Task Comments API
 * This file provides an API endpoint for retrieving task comments via AJAX
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../controllers/TaskController.php';
require_once __DIR__ . '/../models/DocumentTask.php';
require_once __DIR__ . '/../includes/Auth.php';

// Set content type to JSON
header('Content-Type: application/json');

// Check if user is logged in
if (!Auth::isLoggedIn()) {
    echo json_encode([
        'success' => false,
        'message' => 'Authentication required'
    ]);
    exit;
}

// Check if task ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Task ID is required'
    ]);
    exit;
}

// Get task ID
$id = (int)$_GET['id'];

// Create task model instance
$taskModel = new DocumentTask();

// Get task details
$task = $taskModel->getTask($id);

// Check if task exists
if (!$task) {
    echo json_encode([
        'success' => false,
        'message' => 'Task not found'
    ]);
    exit;
}

// Check if user has access to this task
$userId = Auth::getUserId();
if ($task['assigned_to'] != $userId && $task['assigned_by'] != $userId && !Auth::isAdmin()) {
    echo json_encode([
        'success' => false,
        'message' => 'You do not have permission to view this task'
    ]);
    exit;
}

// Get task comments
$comments = $taskModel->getTaskComments($id);

// Return comments as JSON
echo json_encode([
    'success' => true,
    'comments' => $comments
]);
exit;
?>

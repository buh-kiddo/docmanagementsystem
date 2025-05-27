<?php
/**
 * Document Management System
 * Link Document to Task Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../controllers/TaskController.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Check if task ID is provided
if (!isset($_POST['task_id']) || empty($_POST['task_id'])) {
    $_SESSION['flash']['error'] = 'Task ID is required';
    header('Location: /tasks/index.php');
    exit;
}

// Get task ID
$id = (int)$_POST['task_id'];

// Create controller instance
$taskController = new TaskController();

// Link document to task
$taskController->linkDocument($id);
?>

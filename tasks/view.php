<?php
/**
 * Document Management System
 * Task View Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../controllers/TaskController.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Check if task ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Redirect to tasks index if no ID provided
    header('Location: /tasks/index.php');
    exit;
}

// Get task ID
$id = (int)$_GET['id'];

// Create controller instance
$taskController = new TaskController();

// Show task details
echo $taskController->view($id);
?>

<?php
/**
 * Document Management System
 * Task Creation Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../controllers/TaskController.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Check if user has permission to create tasks (managers and admins only)
if (!Auth::isManager() && !Auth::isAdmin()) {
    $_SESSION['flash']['error'] = 'You do not have permission to create tasks';
    header('Location: /tasks/index.php');
    exit;
}

// Create controller instance
$taskController = new TaskController();

// Handle task creation
$taskController->create();
?>

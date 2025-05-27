<?php
/**
 * Document Management System
 * Tasks Index Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../controllers/TaskController.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Create controller instance
$taskController = new TaskController();

// Show tasks index
echo $taskController->index();
?>

<?php
/**
 * Document Management System
 * Users List Page
 */

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../controllers/UserController.php';

// Check if user is logged in and is admin
if (!Auth::isLoggedIn() || !Auth::isAdmin()) {
    header('Location: /Document_Management_System/login.php');
    exit;
}

// Create controller instance
$userController = new UserController();

// Process the request and echo the output
echo $userController->index();
?>

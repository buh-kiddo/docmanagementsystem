<?php
/**
 * Document Management System
 * User Delete Page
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

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: /Document_Management_System/users/index.php');
    exit;
}

$id = (int)$_GET['id'];

// Create controller instance
$userController = new UserController();

// Process the request
if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {
    // Process user deletion
    $userController->delete($id);
} else {
    // Show user deletion confirmation
    echo $userController->confirmDelete($id);
}
?>

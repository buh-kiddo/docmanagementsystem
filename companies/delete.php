<?php
/**
 * Document Management System
 * Company Delete Page
 */

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../controllers/CompanyController.php';

// Check if user is logged in and is admin
if (!Auth::isLoggedIn() || !Auth::isAdmin()) {
    header('Location: /Document_Management_System/login.php');
    exit;
}

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: /Document_Management_System/companies/index.php');
    exit;
}

$id = (int)$_GET['id'];

// Create controller instance
$companyController = new CompanyController();

// Process the request
if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {
    // Process company deletion
    $companyController->delete($id);
} else {
    // Show company deletion confirmation
    echo $companyController->confirmDelete($id);
}
?>

<?php
/**
 * Document Management System
 * Company View Page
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

// Check if user is logged in
if (!Auth::isLoggedIn()) {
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

// Show company details
echo $companyController->view($id);
?>

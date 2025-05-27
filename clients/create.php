<?php
/**
 * Document Management System
 * Client Creation Page
 */

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../controllers/ClientController.php';

// Check if user is logged in
if (!Auth::isLoggedIn()) {
    header('Location: /Document_Management_System/login.php');
    exit;
}

// Create controller instance
$clientController = new ClientController();

// Process the request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process client creation
    $clientController->store();
} else {
    // Show client creation form
    echo $clientController->create();
}
?>

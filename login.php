<?php
/**
 * Document Management System
 * Login Handler
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/controllers/AuthController.php';

// Create controller instance
$authController = new AuthController();

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process login form
    $authController->login();
} else {
    // Show login form
    echo $authController->showLoginForm();
}

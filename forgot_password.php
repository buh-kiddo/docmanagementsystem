<?php
/**
 * Document Management System
 * Forgot Password Handler
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/controllers/AuthController.php';

// Create controller instance
$authController = new AuthController();

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process forgot password form
    $authController->forgotPassword();
} else {
    // Show forgot password form
    echo $authController->showForgotPasswordForm();
}

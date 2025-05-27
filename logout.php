<?php
/**
 * Document Management System
 * Logout Handler
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/controllers/AuthController.php';

// Create controller instance
$authController = new AuthController();

// Process logout
$authController->logout();

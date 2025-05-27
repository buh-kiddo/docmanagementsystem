<?php
/**
 * Document Management System
 * Main Entry Point
 */

// Start session
session_start();

// Check if user is logged in
require_once __DIR__ . '/includes/Auth.php';

// If user is already logged in, redirect to dashboard
if (Auth::isLoggedIn()) {
    header('Location: /Document_Management_System/dashboard.php');
    exit;
}

// Otherwise, redirect to login page
header('Location: /Document_Management_System/login.php');
exit;

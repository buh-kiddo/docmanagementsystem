<?php
/**
 * Document Management System
 * Dashboard Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Create controller instance
$dashboardController = new DashboardController();

// Show dashboard
echo $dashboardController->index();

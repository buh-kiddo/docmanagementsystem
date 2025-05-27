<?php
/**
 * Document Management System
 * Admin Logout
 */

// Include required files
require_once __DIR__ . '/../includes/AdminAuth.php';

// Logout admin
AdminAuth::logout();

// Redirect to admin login page
header('Location: /Document_Management_System/admin/login.php');
exit;
?>

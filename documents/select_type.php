<?php
// Include necessary files
require_once __DIR__ . '/../config/config.php';

// Initialize session
session_start();
require_once __DIR__ . '/../controllers/Controller.php';
require_once __DIR__ . '/../models/DocumentType.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
if (!Auth::isLoggedIn()) {
    header('Location: /Document_Management_System/login.php');
    exit;
}

// Include the view file
require_once __DIR__ . '/../views/documents/select_type.php';
?>

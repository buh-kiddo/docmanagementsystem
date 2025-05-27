<?php
/**
 * Document Management System
 * Project Info Form
 */

// Include required files
require_once __DIR__ . '/../config/config.php';

// Start session
session_start();
require_once __DIR__ . '/../controllers/Controller.php';
require_once __DIR__ . '/../models/DocumentType.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
if (!Auth::isLoggedIn()) {
    header('Location: /Document_Management_System/login.php');
    exit;
}

// Get document type from URL
$documentType = isset($_GET['document_type']) ? $_GET['document_type'] : null;
$isWalkIn = isset($_GET['is_walk_in']) ? $_GET['is_walk_in'] : false;
$walkInName = isset($_GET['walk_in_name']) ? $_GET['walk_in_name'] : '';
$shippingAddress = isset($_GET['shipping_address']) ? $_GET['shipping_address'] : '';

if (!$documentType) {
    header('Location: /Document_Management_System/documents/select_type.php');
    exit;
}

// Get document type details
$documentTypeModel = new DocumentType();
$documentTypeDetails = $documentTypeModel->getType($documentType);

if (!$documentTypeDetails) {
    $_SESSION['error'] = 'Invalid document type.';
    header('Location: /Document_Management_System/documents/select_type.php');
    exit;
}

// Include the view file
require_once __DIR__ . '/../views/documents/project_info.php';

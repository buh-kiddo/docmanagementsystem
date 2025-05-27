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
$documentType = isset($_GET['type']) ? $_GET['type'] : null;
$isWalkIn = isset($_GET['is_walk_in']) ? $_GET['is_walk_in'] : false;
$walkInName = isset($_GET['walk_in_name']) ? $_GET['walk_in_name'] : '';
$shippingAddress = isset($_GET['shipping_address']) ? $_GET['shipping_address'] : '';

if (!$documentType) {
    header('Location: /Document_Management_System/documents/select_type.php');
    exit;
}

// Helper function to convert string type to type ID
function getDocumentTypeId($typeString) {
    // Convert to lowercase for case-insensitive comparison
    $typeString = strtolower($typeString);
    
    // Map of document type strings to IDs
    $typeMap = [
        'quotation' => 1,
        'purchase_order' => 2,
        'purchase-order' => 2,
        'po' => 2,
        'lpo' => 2,
        'invoice' => 3,
        'receipt' => 4
    ];
    
    // If it's already a numeric ID, return it
    if (is_numeric($typeString)) {
        return (int)$typeString;
    }
    
    // Return the mapped ID or null if not found
    return $typeMap[$typeString] ?? null;
}

// Convert string type to type ID if needed
$documentTypeId = getDocumentTypeId($documentType);

// Get document type details
$documentTypeModel = new DocumentType();
$documentTypeDetails = $documentTypeModel->getType($documentTypeId);

if (!$documentTypeDetails) {
    $_SESSION['error'] = 'Invalid document type.';
    header('Location: /Document_Management_System/documents/select_type.php');
    exit;
}

// Include the view file
require_once __DIR__ . '/../views/documents/project_info.php';

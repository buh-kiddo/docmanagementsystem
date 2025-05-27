<?php
/**
 * Document Management System
 * Document Creation Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../controllers/DocumentController.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Pass shipping address to global scope if it exists
if (isset($_GET['shipping_address']) && !empty($_GET['shipping_address'])) {
    $GLOBALS['shipping_address'] = $_GET['shipping_address'];
}

// Create controller instance
$documentController = new DocumentController();

// Check if form is submitted with document data (from the document form)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_document'])) {
    // Process document creation
    $documentController->store();
} 
// Check if form is submitted with project info (from the project_info.php form)
else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['document_type']) || isset($_POST['document_type_id'])) {
    // Get document type ID
    $documentTypeId = $_POST['document_type_id'] ?? $_POST['document_type'] ?? null;
    
    // Store project info in session if provided
    if (!isset($_POST['skip_project_info']) && isset($_POST['project_reference'])) {
        $_SESSION['project_info'] = [
            'reference' => $_POST['project_reference'] ?? '',
            'project' => $_POST['project_name'] ?? '',
            'description' => $_POST['project_description'] ?? '',
        ];
    }
    
    // Show document creation form using the unified approach
    echo $documentController->create($documentTypeId);
} 
// Direct access to create.php with GET parameters
else if ($_SERVER['REQUEST_METHOD'] === 'GET' && (isset($_GET['type']) || isset($_GET['document_type']))) {
    // Get document type ID
    $documentTypeId = $_GET['type'] ?? $_GET['document_type'] ?? null;
    
    // Show document creation form using the unified approach
    echo $documentController->create($documentTypeId);
}
// No parameters provided, redirect to select_type.php
else {
    header('Location: /Document_Management_System/documents/select_type.php');
    exit;
}

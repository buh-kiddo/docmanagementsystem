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
require_once __DIR__ . '/../models/DocumentType.php';

// Check if user is logged in
Auth::requireLogin();

// Pass shipping address to global scope if it exists
if (isset($_GET['shipping_address']) && !empty($_GET['shipping_address'])) {
    $GLOBALS['shipping_address'] = $_GET['shipping_address'];
}

// Create controller instance
$documentController = new DocumentController();

// Helper function to convert string type to type ID
function getDocumentTypeId($typeString) {
    // Convert to lowercase for case-insensitive comparison
    $typeString = strtolower($typeString);
    
    // Map of document type strings to IDs
    $typeMap = [
        'quotation' => 1,
        'local_purchase_order' => 2,
        'invoice' => 3,
        'delivery_note' => 4,
        'receipt' => 5
    ];
    
    // If it's already a numeric ID, return it
    if (is_numeric($typeString)) {
        return (int)$typeString;
    }
    
    // Return the mapped ID or null if not found
    return $typeMap[$typeString] ?? null;
}

// Debug log file
$debugLogFile = __DIR__ . '/../debug_form_submission.log';
file_put_contents($debugLogFile, "\n\n[" . date('Y-m-d H:i:s') . "] Form submission detected\n", FILE_APPEND);
file_put_contents($debugLogFile, "REQUEST_METHOD: {$_SERVER['REQUEST_METHOD']}\n", FILE_APPEND);
file_put_contents($debugLogFile, "POST data: " . print_r($_POST, true) . "\n", FILE_APPEND);

// Check if form is submitted with document data (from the document form)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_document'])) {
    file_put_contents($debugLogFile, "create_document is set, proceeding with form processing\n", FILE_APPEND);
    
    // Debug the form submission in detail
    file_put_contents($debugLogFile, "POST data details:\n", FILE_APPEND);
    foreach ($_POST as $key => $value) {
        if (is_array($value)) {
            file_put_contents($debugLogFile, "$key: " . print_r($value, true) . "\n", FILE_APPEND);
        } else {
            file_put_contents($debugLogFile, "$key: $value\n", FILE_APPEND);
        }
    }
    
    // Check if we have document_type_id which indicates we're submitting the actual document form
    if (isset($_POST['document_type_id'])) {
        file_put_contents($debugLogFile, "Document form submission detected with document_type_id: {$_POST['document_type_id']}\n", FILE_APPEND);
        // Process document creation for form submission
        $documentController->store();
        exit; // Important: exit after processing to prevent further execution
    }
    // Check if we're coming from the project_info.php form
    else if (isset($_POST['type']) || isset($_POST['document_type'])) {
        // Get document type from either the old or new parameter name
        $documentType = isset($_POST['type']) ? $_POST['type'] : $_POST['document_type'];
        
        // Convert string type to type ID if needed
        $documentTypeId = getDocumentTypeId($documentType);
        
        if ($documentTypeId) {
            // Add the document type to the URL for better user experience
            $typeSlug = $documentType;
            if (is_numeric($documentType)) {
                // If it's a numeric ID, convert it to a slug
                $documentTypeModel = new DocumentType();
                $typeDetails = $documentTypeModel->getType($documentTypeId);
                if ($typeDetails) {
                    $typeSlug = strtolower(str_replace(' ', '_', $typeDetails['name']));
                }
            }
            
            // Redirect to the create page with the type in the URL
            header("Location: /Document_Management_System/documents/create.php?type={$typeSlug}");
            exit;
        } else {
            // Invalid document type
            $_SESSION['flash']['error'] = 'Invalid document type specified';
            header('Location: /Document_Management_System/documents/select_type.php');
            exit;
        }
    } else {
        // Process document creation for form submission
        file_put_contents($debugLogFile, "Fallback document form submission processing\n", FILE_APPEND);
        $documentController->store();
    }
} 
// Check if form is submitted with project info (from the project_info.php form)
else if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['document_type']) || isset($_POST['type']))) {
    // Get document type from either the old or new parameter name
    $documentType = isset($_POST['type']) ? $_POST['type'] : $_POST['document_type'];
    // Store project info in session if provided
    if (!isset($_POST['skip_project_info'])) {
        $_SESSION['project_info'] = [
            'reference' => $_POST['project_reference'] ?? '',
            'project' => $_POST['project_name'] ?? '',
            'description' => $_POST['project_description'] ?? '',
        ];
    }
    
    // Convert string type to type ID if needed
    $documentTypeId = getDocumentTypeId($documentType);
    
    if ($documentTypeId) {
        // Add the document type to the URL for better user experience
        $typeSlug = $documentType;
        if (is_numeric($documentType)) {
            // If it's a numeric ID, convert it to a slug
            $documentTypeModel = new DocumentType();
            $typeDetails = $documentTypeModel->getType($documentTypeId);
            if ($typeDetails) {
                $typeSlug = strtolower(str_replace(' ', '_', $typeDetails['name']));
            }
        }
        
        // Redirect to the create page with the type in the URL
        header("Location: /Document_Management_System/documents/create.php?type={$typeSlug}");
        exit;
    } else {
        // Invalid document type
        $_SESSION['flash']['error'] = 'Invalid document type specified';
        header('Location: /Document_Management_System/documents/select_type.php');
        exit;
    }
} 
// Direct access to create.php with GET parameters
else if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['type'])) {
    // Convert string type to type ID
    $documentTypeId = getDocumentTypeId($_GET['type']);
    
    // Check for task_id and auto_status parameters
    if (isset($_GET['task_id']) && isset($_GET['auto_status'])) {
        $taskId = (int)$_GET['task_id'];
        $status = $_GET['auto_status'];
        
        // Redirect to auto-update-task.php to update the task status
        $redirectUrl = "/Document_Management_System/documents/auto-update-task.php?task_id={$taskId}&status={$status}";
        
        // Add all other GET parameters
        foreach ($_GET as $key => $value) {
            if ($key !== 'task_id' && $key !== 'auto_status') {
                $redirectUrl .= "&{$key}=" . urlencode($value);
            }
        }
        
        header("Location: {$redirectUrl}");
        exit;
    }
    
    if ($documentTypeId) {
        // Show document creation form
        echo $documentController->createDocument($documentTypeId);
    } else {
        // Invalid document type
        $_SESSION['flash']['error'] = 'Invalid document type specified';
        header('Location: /Document_Management_System/documents/select_type.php');
        exit;
    }
}
// No parameters provided, redirect to select_type.php
else {
    header('Location: /Document_Management_System/documents/select_type.php');
    exit;
}

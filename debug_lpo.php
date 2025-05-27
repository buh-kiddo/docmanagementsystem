<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Set up error logging
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_errors.log');

echo "<h1>LPO Debugging</h1>";

// Start session
session_start();

// Include required files
require_once __DIR__ . '/controllers/DocumentController.php';
require_once __DIR__ . '/includes/Auth.php';

// Check if user is logged in
if (!Auth::isLoggedIn()) {
    echo "<p>Error: User not logged in</p>";
    exit;
}

// Document ID to debug
$id = 3; // Change this to the ID of your LPO document

echo "<p>Attempting to load document ID: {$id}</p>";

// Create controller instance
$documentController = new DocumentController();

try {
    // Get document data directly
    $documentModel = new Document();
    $document = $documentModel->getDocumentWithItems($id);
    
    if (!$document) {
        echo "<p>Error: Document not found</p>";
        exit;
    }
    
    echo "<p>Document found. Type ID: {$document['document_type_id']}</p>";
    echo "<p>Document number: {$document['document_number']}</p>";
    
    // Get company data
    if (isset($document['company_id'])) {
        require_once __DIR__ . '/models/Company.php';
        $companyModel = new Company();
        $company = $companyModel->getCompany($document['company_id']);
        echo "<p>Company data retrieved: " . ($company ? "Yes" : "No") . "</p>";
    } else {
        echo "<p>Warning: No company_id in document data</p>";
        $company = [];
    }
    
    // Get items
    echo "<p>Number of items: " . count($document['items']) . "</p>";
    
    // Try to include the LPO view template
    echo "<p>Attempting to include LPO view template...</p>";
    
    // Start output buffering to capture any errors
    ob_start();
    
    // Include the LPO view template
    include __DIR__ . '/views/documents/local_purchase_order/LPO-view_form.php';
    
    // Get the content and clean the buffer
    $content = ob_get_clean();
    
    echo "<p>Template included successfully!</p>";
    
    // Output the content
    echo $content;
    
} catch (Exception $e) {
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "<p>File: " . $e->getFile() . " (Line: " . $e->getLine() . ")</p>";
}

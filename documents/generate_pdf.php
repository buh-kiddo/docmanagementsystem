<?php
/**
 * Document Management System
 * HTML Generation Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../controllers/DocumentController.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../models/Document.php';

// Check if user is logged in
Auth::requireLogin();

// Check if document ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Redirect to documents index with error message
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Document ID is required'];
    header('Location: /Document_Management_System/documents/index.php');
    exit;
}

// Get document ID
$id = (int)$_GET['id'];

// Create controller instance
$documentController = new DocumentController();
$documentModel = new Document();
$document = $documentModel->getDocument($id);

// Check if download parameter is set
$download = isset($_GET['download']) && $_GET['download'] === 'true';

try {
    // Generate HTML file
    $filepath = $documentController->generateHTML($id);
    
    // Get the document number for a better filename
    $filename = basename($filepath);
    
    if (file_exists($filepath)) {
        if ($download) {
            // Set headers for file download
            header('Content-Type: text/html');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Content-Length: ' . filesize($filepath));
            header('Cache-Control: private, max-age=0, must-revalidate');
            header('Pragma: public');
            
            // Output file content
            readfile($filepath);
            exit;
        } else {
            // Redirect to the web-accessible file
            $webPath = '/Document_Management_System/public/documents/' . $filename;
            header('Location: ' . $webPath);
            exit;
        }
    } else {
        throw new Exception("Generated file not found: " . $filepath);
    }
} catch (Exception $e) {
    // Set error message and redirect back to document view
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Failed to generate document: ' . $e->getMessage()];
    header('Location: /Document_Management_System/documents/view.php?id=' . $id);
    exit;
}

<?php
/**
 * Document Management System
 * Update Document Status Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../controllers/DocumentController.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../models/AuditLog.php';

// Check if user is logged in
Auth::requireLogin();

// Create log file for debugging
$logFile = __DIR__ . '/../update_status.log';
file_put_contents($logFile, "Update Status Request - " . date('Y-m-d H:i:s') . "\n", FILE_APPEND);

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Redirect to documents index if not a POST request
    header('Location: /Document_Management_System/documents/index.php');
    exit;
}

// Get document ID and new status
$documentId = isset($_POST['document_id']) ? (int)$_POST['document_id'] : 0;
$newStatus = isset($_POST['status']) ? trim($_POST['status']) : '';

// Log request data
file_put_contents($logFile, "Document ID: {$documentId}\n", FILE_APPEND);
file_put_contents($logFile, "New Status: {$newStatus}\n", FILE_APPEND);

// Validate input
if ($documentId <= 0 || empty($newStatus)) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Invalid request parameters'];
    header('Location: /Document_Management_System/documents/index.php');
    exit;
}

// Validate status value
$validStatuses = ['draft', 'sent', 'approved', 'rejected', 'paid', 'overdue'];
if (!in_array($newStatus, $validStatuses)) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Invalid status value'];
    header('Location: /Document_Management_System/documents/view.php?id=' . $documentId);
    exit;
}

// Get document model
$documentModel = new Document();

// Get document details
$document = $documentModel->getDocument($documentId);

// Check if document exists
if (!$document) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Document not found'];
    header('Location: /Document_Management_System/documents/index.php');
    exit;
}

// Check if user has access to this document
if ($document['company_id'] != Auth::getCompanyId() && !Auth::isAdmin()) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'You do not have permission to update this document'];
    header('Location: /Document_Management_System/documents/index.php');
    exit;
}

// Update document status
try {
    // Update the status in the database
    $result = $documentModel->updateStatus($documentId, $newStatus);
    
    if ($result) {
        // Log the action
        $auditLogModel = new AuditLog();
        $auditLogModel->logAction(
            Auth::getUserId(),
            'update_status',
            'document',
            $documentId,
            'Updated document status from "' . $document['status'] . '" to "' . $newStatus . '"'
        );
        
        // Set success message
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Document status updated successfully'];
        file_put_contents($logFile, "Status updated successfully\n", FILE_APPEND);
    } else {
        // Set error message
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Failed to update document status'];
        file_put_contents($logFile, "Failed to update status\n", FILE_APPEND);
    }
} catch (Exception $e) {
    // Log error
    file_put_contents($logFile, "Error: " . $e->getMessage() . "\n", FILE_APPEND);
    
    // Set error message
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'An error occurred: ' . $e->getMessage()];
}

// Redirect back to document view
header('Location: /Document_Management_System/documents/view.php?id=' . $documentId);
exit;
?>

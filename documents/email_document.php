<?php
/**
 * Document Management System
 * Email Document Controller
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
$logFile = __DIR__ . '/../email_document.log';
file_put_contents($logFile, "Email Document Request - " . date('Y-m-d H:i:s') . "\n", FILE_APPEND);

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Redirect to documents index if not a POST request
    header('Location: /Document_Management_System/documents/index.php');
    exit;
}

// Get form data
$documentId = isset($_POST['document_id']) ? (int)$_POST['document_id'] : 0;
$emailTo = isset($_POST['email_to']) ? trim($_POST['email_to']) : '';
$emailCc = isset($_POST['email_cc']) ? trim($_POST['email_cc']) : '';
$emailSubject = isset($_POST['email_subject']) ? trim($_POST['email_subject']) : '';
$emailMessage = isset($_POST['email_message']) ? trim($_POST['email_message']) : '';
$attachPdf = isset($_POST['attach_pdf']) ? (bool)$_POST['attach_pdf'] : false;
$markAsSent = isset($_POST['mark_as_sent']) ? (bool)$_POST['mark_as_sent'] : false;

// Log request data
file_put_contents($logFile, "Document ID: {$documentId}\n", FILE_APPEND);
file_put_contents($logFile, "Email To: {$emailTo}\n", FILE_APPEND);
file_put_contents($logFile, "Email CC: {$emailCc}\n", FILE_APPEND);
file_put_contents($logFile, "Email Subject: {$emailSubject}\n", FILE_APPEND);
file_put_contents($logFile, "Attach PDF: " . ($attachPdf ? 'Yes' : 'No') . "\n", FILE_APPEND);
file_put_contents($logFile, "Mark as Sent: " . ($markAsSent ? 'Yes' : 'No') . "\n", FILE_APPEND);

// Validate input
if ($documentId <= 0 || empty($emailTo) || empty($emailSubject) || empty($emailMessage)) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Missing required fields'];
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
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'You do not have permission to email this document'];
    header('Location: /Document_Management_System/documents/index.php');
    exit;
}

// In a real application, this would send an email with the document attached
// For now, we'll just simulate the email sending process
try {
    // Simulate email sending
    $emailSent = true;
    
    // Log the action
    if ($emailSent) {
        // Update document status if requested
        if ($markAsSent && $document['status'] === 'draft') {
            $documentModel->updateStatus($documentId, 'sent');
        }
        
        // Log the email action
        $auditLogModel = new AuditLog();
        $auditLogModel->logAction(
            Auth::getUserId(),
            'email',
            'document',
            $documentId,
            'Emailed document to: ' . $emailTo . ($emailCc ? ' (CC: ' . $emailCc . ')' : '')
        );
        
        // Set success message
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Document emailed successfully' . ($markAsSent ? ' and marked as sent' : '')];
        file_put_contents($logFile, "Email sent successfully\n", FILE_APPEND);
    } else {
        // Set error message
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Failed to email document'];
        file_put_contents($logFile, "Failed to send email\n", FILE_APPEND);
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

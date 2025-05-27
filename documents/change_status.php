<?php
/**
 * Document Management System
 * Document Status Change Controller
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

// Check if document ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Return JSON error for AJAX requests
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Document ID is required']);
        exit;
    }
    
    // Redirect to documents index if no ID provided
    header('Location: /Document_Management_System/documents/index.php');
    exit;
}

// Get document ID
$id = (int)$_GET['id'];

// Create controller instance
$documentController = new DocumentController();
$documentModel = new Document();
$auditLogModel = new AuditLog();

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? '';
    $reason = $_POST['reason'] ?? '';
    
    if (empty($status)) {
        // Return JSON error for AJAX requests
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Status is required']);
            exit;
        }
        
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Status is required'
        ];
        header('Location: /Document_Management_System/documents/view.php?id=' . $id);
        exit;
    }
    
    // Get the document
    $document = $documentModel->getDocument($id);
    
    if (!$document) {
        // Return JSON error for AJAX requests
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Document not found']);
            exit;
        }
        
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Document not found'
        ];
        header('Location: /Document_Management_System/documents/index.php');
        exit;
    }
    
    // Check if user has permission to modify this document
    if ($document['company_id'] != Auth::getCompanyId() && !Auth::isAdmin()) {
        // Return JSON error for AJAX requests
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'You do not have permission to modify this document']);
            exit;
        }
        
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'You do not have permission to modify this document'
        ];
        header('Location: /Document_Management_System/documents/index.php');
        exit;
    }
    
    // Update document status
    $success = $documentModel->changeStatus($id, $status);
    
    if ($success) {
        // Log the action
        $logMessage = 'Changed document status to: ' . $status;
        if (!empty($reason)) {
            $logMessage .= ' (Reason: ' . $reason . ')';
            
            // Add a comment with the reason
            $documentModel->addComment($id, Auth::getUserId(), $reason, 'status_change');
        }
        
        $auditLogModel->logAction(
            Auth::getUserId(),
            'status_change',
            'document',
            $id,
            $logMessage
        );
        
        // Return JSON success for AJAX requests
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true, 
                'message' => 'Document status updated successfully',
                'status' => $status,
                'status_formatted' => ucwords(str_replace('_', ' ', $status)),
                'status_badge_class' => getStatusBadgeClass($status)
            ]);
            exit;
        }
        
        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Document status updated successfully'
        ];
    } else {
        // Return JSON error for AJAX requests
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Failed to update document status']);
            exit;
        }
        
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Failed to update document status'
        ];
    }
    
    // Redirect to document view page
    header('Location: /Document_Management_System/documents/view.php?id=' . $id);
    exit;
} else {
    // Redirect to document view page
    header('Location: /Document_Management_System/documents/view.php?id=' . $id);
    exit;
}

/**
 * Get status badge class for different document statuses
 * 
 * @param string $status The document status
 * @return string CSS class for the badge
 */
function getStatusBadgeClass($status) {
    switch ($status) {
        case 'draft':
            return 'secondary';
        case 'pending_approval':
            return 'warning';
        case 'approved':
            return 'success';
        case 'rejected':
            return 'danger';
        case 'archived':
            return 'info';
        case 'paid':
            return 'primary';
        case 'overdue':
            return 'danger';
        case 'delivered':
            return 'success';
        case 'expired':
            return 'dark';
        default:
            return 'secondary';
    }
}

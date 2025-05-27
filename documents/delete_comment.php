<?php
/**
 * Document Management System
 * Delete Comment Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../models/AuditLog.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Check if comment ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Return JSON error for AJAX requests
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Comment ID is required']);
        exit;
    }
    
    // Redirect to documents index if no ID provided
    header('Location: /Document_Management_System/documents/index.php');
    exit;
}

// Get comment ID
$commentId = (int)$_GET['id'];

// Get user ID
$userId = Auth::getUserId();

// Create model instances
$documentModel = new Document();
$auditLogModel = new AuditLog();

// Get the comment details first to log the action
$comment = $documentModel->getComment($commentId);

// Check if comment exists
if (!$comment) {
    // Return JSON error for AJAX requests
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Comment not found']);
        exit;
    }
    
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Comment not found'
    ];
    header('Location: /Document_Management_System/documents/index.php');
    exit;
}

// Delete the comment
$success = $documentModel->deleteComment($commentId, $userId);

if ($success) {
    // Log the action
    $auditLogModel->logAction(
        $userId,
        'delete_comment',
        'document',
        $comment['document_id'],
        'Deleted comment from document: ' . $comment['document_number']
    );
    
    // Return JSON success for AJAX requests
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'Comment deleted successfully']);
        exit;
    }
    
    $_SESSION['flash'] = [
        'type' => 'success',
        'message' => 'Comment deleted successfully'
    ];
} else {
    // Return JSON error for AJAX requests
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Failed to delete comment or you do not have permission']);
        exit;
    }
    
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Failed to delete comment or you do not have permission'
    ];
}

// Redirect back to document view
header('Location: /Document_Management_System/documents/view.php?id=' . $comment['document_id']);
exit;

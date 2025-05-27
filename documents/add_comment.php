<?php
/**
 * Document Management System
 * Add Comment Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../models/AuditLog.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Notification.php';
require_once __DIR__ . '/../includes/Auth.php';

// Set content type based on request type
$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';
if ($isAjax) {
    header('Content-Type: application/json');
}

// Check if user is logged in
Auth::requireLogin();

// Check if this is a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get form data
$documentId = isset($_POST['document_id']) ? (int)$_POST['document_id'] : 0;
$comment = isset($_POST['content']) ? trim($_POST['content']) : '';
$commentType = isset($_POST['comment_type']) && $_POST['comment_type'] === 'review' ? 'review' : 'general';

// For debugging
file_put_contents(__DIR__ . '/../debug_comments.log', "Received comment: '{$comment}' for document ID: {$documentId}, type: {$commentType}\n", FILE_APPEND);

// Validate data
if ($documentId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid document ID']);
    exit;
}

if (empty($comment)) {
    echo json_encode(['success' => false, 'message' => 'Comment cannot be empty']);
    exit;
}

// Get user ID
$userId = Auth::getUserId();

// Create model instances
$documentModel = new Document();
$auditLogModel = new AuditLog();
$userModel = new User();
$notificationModel = new Notification();

// Get the document
$document = $documentModel->getDocument($documentId);

// Check if document exists
if (!$document) {
    echo json_encode(['success' => false, 'message' => 'Document not found']);
    exit;
}

// Check if user has permission to access this document
if ($document['company_id'] != Auth::getCompanyId() && !Auth::isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'You do not have permission to access this document']);
    exit;
}

// Add the comment
$success = $documentModel->addComment($documentId, $userId, $comment, $commentType);

if ($success) {
    // Log the action
    $auditLogModel->logAction(
        $userId,
        'add_comment',
        'document',
        $documentId,
        'Added comment to document: ' . $document['document_number']
    );
    
    // Try to send notifications, but don't let it affect the comment submission
    try {
        // Get current user details
        $currentUser = Auth::getUser();
        $companyId = Auth::getCompanyId();
        $userRole = Auth::getUserRole();
        
        // Only send notifications if the user is not a manager
        if ($userRole !== 'manager' && $userRole !== 'admin') {
            // Get all managers in the company
            $managers = $userModel->getManagersByCompany($companyId);
            
            // Create notification for each manager
            foreach ($managers as $manager) {
                $notificationTitle = 'New Comment on Document';
                $notificationMessage = $currentUser['first_name'] . ' ' . $currentUser['last_name'] . 
                                      ' added a comment to document ' . $document['document_number'] . ': "' . 
                                      (strlen($comment) > 50 ? substr($comment, 0, 50) . '...' : $comment) . '"';
                
                $notificationModel->createNotification(
                    $manager['id'],
                    $notificationTitle,
                    $notificationMessage,
                    'comment',
                    $documentId,
                    'document'
                );
            }
        }
    } catch (Exception $e) {
        // Log the error but don't prevent comment from being added
        file_put_contents(__DIR__ . '/../debug_errors.log', "Error in notification process: {$e->getMessage()}\n" . $e->getTraceAsString() . "\n", FILE_APPEND);
    }
    
    // Handle response based on request type
    if ($isAjax) {
        echo json_encode(['success' => true, 'message' => 'Comment added successfully']);
    } else {
        // Set success message in session with better formatting
        $_SESSION['comment_success'] = 'Your comment has been added successfully.';
        
        // Redirect back to the document view page
        header('Location: /Document_Management_System/documents/view.php?id=' . $documentId);
        exit;
    }
} else {
    // Handle error based on request type
    if ($isAjax) {
        echo json_encode(['success' => false, 'message' => 'Failed to add comment']);
    } else {
        // Set error message in session
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Failed to add comment'
        ];
        
        // Redirect back to the document view page
        header('Location: /Document_Management_System/documents/view.php?id=' . $documentId);
        exit;
    }
}
exit;

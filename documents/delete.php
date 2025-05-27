<?php
/**
 * Document Management System
 * Document Delete Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../controllers/DocumentController.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../models/Document.php';

// Check if user is logged in
Auth::requireLogin();

// Get the current user ID and company ID
$currentUserId = Auth::getUserId();
$currentCompanyId = Auth::getCompanyId();

// Check if document ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Redirect to documents index if no ID provided
    header('Location: /documents/index.php');
    exit;
}

// Get document ID
$id = (int)$_GET['id'];

// Create controller instance
$documentController = new DocumentController();
$documentModel = new Document();

// Check if this is a POST request (confirmation)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Delete document
    $documentController->delete($id);
    exit;
}

// Get document data for confirmation page
$document = $documentModel->getDocument($id);

// Check if document exists
if (!$document) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Document not found'
    ];
    header('Location: /documents/index.php');
    exit;
}

// Check if user has permission to delete this document
$hasPermission = false;

// Admin can delete any document
if (Auth::isAdmin()) {
    $hasPermission = true;
}
// User can delete their own documents
elseif ($document['user_id'] == $currentUserId) {
    $hasPermission = true;
}
// User can delete documents from their company if they have manager role
elseif ($document['company_id'] == $currentCompanyId && Auth::hasRole('manager')) {
    $hasPermission = true;
}

// Redirect if user doesn't have permission
if (!$hasPermission) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'You do not have permission to delete this document'
    ];
    header('Location: /documents/index.php');
    exit;
}

// Set page title
$pageTitle = 'Delete Document - Document Management System';

// Start output buffering
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Delete Document</h1>
</div>

<div class="alert alert-danger">
    <h4 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i> Warning!</h4>
    <p>You are about to permanently delete the following document:</p>
    <ul>
        <li><strong>Document Type:</strong> <?= htmlspecialchars($document['document_type_name']) ?></li>
        <li><strong>Document Number:</strong> <?= htmlspecialchars($document['document_number']) ?></li>
        <li><strong>Client:</strong> <?= htmlspecialchars($document['client_name']) ?></li>
        <li><strong>Issue Date:</strong> <?= date('M d, Y', strtotime($document['issue_date'])) ?></li>
        <li><strong>Total Amount:</strong> <?= number_format($document['total_amount'], 2) ?></li>
    </ul>
    <p class="mb-0">This action cannot be undone. All data associated with this document will be permanently removed.</p>
</div>

<form action="/documents/delete.php?id=<?= $id ?>" method="post" class="mt-4">
    <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" id="confirm-delete" required>
        <label class="form-check-label" for="confirm-delete">
            I understand that this action cannot be undone and want to proceed with deletion.
        </label>
    </div>
    
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-danger">
            <i class="fas fa-trash me-1"></i> Delete Document
        </button>
        <a href="/documents/view.php?id=<?= $id ?>" class="btn btn-secondary">
            <i class="fas fa-times me-1"></i> Cancel
        </a>
    </div>
</form>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../views/layouts/main.php';
?>

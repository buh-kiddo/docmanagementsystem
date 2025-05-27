<?php
/**
 * Document Management System
 * Document Sharing Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../models/AuditLog.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Set page title
$pageTitle = 'Share Document';

// Check if document ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Redirect to documents index if document ID is missing
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Document ID is required'
    ];
    header('Location: /Document_Management_System/documents/index.php');
    exit;
}

// Get document ID
$id = (int)$_GET['id'];

// Create model instance
$documentModel = new Document();

// Get the document
$document = $documentModel->getDocument($id);

// Check if document exists
if (!$document) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Document not found'
    ];
    header('Location: /Document_Management_System/documents/index.php');
    exit;
}

// Check if user has permission to access this document
if ($document['company_id'] != Auth::getCompanyId() && !Auth::isAdmin()) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'You do not have permission to access this document'
    ];
    header('Location: /Document_Management_System/documents/index.php');
    exit;
}

// Get document type
$documentType = $documentModel->getDocumentType($document['document_type_id']);
$document['document_type_name'] = $documentType['name'];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $shareMethod = $_POST['share_method'] ?? '';
    $recipientEmail = $_POST['recipient_email'] ?? '';
    $expiryDate = $_POST['expiry_date'] ?? '';
    $message = $_POST['message'] ?? '';
    $permissions = $_POST['permissions'] ?? [];
    
    // Validate form data
    $errors = [];
    
    if (empty($shareMethod)) {
        $errors[] = 'Share method is required';
    }
    
    if ($shareMethod === 'email' && empty($recipientEmail)) {
        $errors[] = 'Recipient email is required';
    }
    
    if ($shareMethod === 'email' && !filter_var($recipientEmail, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    
    if (empty($permissions)) {
        $errors[] = 'At least one permission must be selected';
    }
    
    // If no errors, process the share request
    if (empty($errors)) {
        // Generate a unique share token
        $shareToken = bin2hex(random_bytes(16));
        
        // Set expiry date if provided, otherwise default to 7 days
        $expiryTimestamp = !empty($expiryDate) 
            ? strtotime($expiryDate) 
            : strtotime('+7 days');
        
        // Convert permissions array to a comma-separated string
        $permissionsString = implode(',', $permissions);
        
        // Save share information to database
        $result = $documentModel->shareDocument(
            $id, 
            Auth::getUserId(), 
            $shareToken, 
            $recipientEmail, 
            date('Y-m-d H:i:s', $expiryTimestamp), 
            $permissionsString,
            $message
        );
        
        if ($result) {
            // Generate share URL
            $shareUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/Document_Management_System/documents/shared.php?token=' . $shareToken;
            
            // Log this action
            $auditLogModel = new AuditLog();
            $auditLogModel->log(
                Auth::getUserId(),
                'document',
                'share',
                $id,
                "Shared document {$document['document_number']} via $shareMethod"
            );
            
            // If email sharing, send the email
            if ($shareMethod === 'email') {
                // Email sending logic would go here
                // For now, we'll just show the share URL
                
                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'Document shared successfully. Share URL: ' . $shareUrl
                ];
            } else {
                // For link sharing, just show the share URL
                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'Document shared successfully. Share URL: ' . $shareUrl
                ];
            }
            
            // Redirect back to the document view
            header('Location: /Document_Management_System/documents/view.php?id=' . $id);
            exit;
        } else {
            $errors[] = 'Failed to share document. Please try again.';
        }
    }
}

// Start output buffering
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        Share Document: <?= htmlspecialchars($document['document_number']) ?>
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="/Document_Management_System/documents/view.php?id=<?= $document['id'] ?>" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Document
            </a>
        </div>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-share-alt me-1"></i>
        Share Document
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <h5>Document Information</h5>
                <p>
                    <strong>Document Type:</strong> <?= htmlspecialchars($document['document_type_name']) ?><br>
                    <strong>Document Number:</strong> <?= htmlspecialchars($document['document_number']) ?><br>
                    <strong>Status:</strong> <?= ucwords(str_replace('_', ' ', $document['status'])) ?><br>
                    <strong>Issue Date:</strong> <?= date('M d, Y', strtotime($document['issue_date'])) ?>
                </p>
            </div>
        </div>
        
        <form action="/Document_Management_System/documents/share.php?id=<?= $id ?>" method="post">
            <div class="mb-3">
                <label for="share_method" class="form-label">Share Method</label>
                <select class="form-select" id="share_method" name="share_method" required>
                    <option value="">Select a share method</option>
                    <option value="email">Email</option>
                    <option value="link">Generate Link</option>
                </select>
            </div>
            
            <div id="email_fields" class="d-none">
                <div class="mb-3">
                    <label for="recipient_email" class="form-label">Recipient Email</label>
                    <input type="email" class="form-control" id="recipient_email" name="recipient_email" placeholder="Enter recipient email">
                </div>
                
                <div class="mb-3">
                    <label for="message" class="form-label">Message (Optional)</label>
                    <textarea class="form-control" id="message" name="message" rows="3" placeholder="Add a message to the recipient"></textarea>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="expiry_date" class="form-label">Expiry Date (Optional)</label>
                <input type="date" class="form-control" id="expiry_date" name="expiry_date" min="<?= date('Y-m-d') ?>">
                <div class="form-text">If not specified, the share will expire in 7 days.</div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Permissions</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="permissions[]" value="view" id="perm_view" checked>
                    <label class="form-check-label" for="perm_view">
                        View Document
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="permissions[]" value="download" id="perm_download">
                    <label class="form-check-label" for="perm_download">
                        Download Document
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="permissions[]" value="comment" id="perm_comment">
                    <label class="form-check-label" for="perm_comment">
                        Add Comments
                    </label>
                </div>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="/Document_Management_System/documents/view.php?id=<?= $id ?>" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Share Document</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const shareMethodSelect = document.getElementById('share_method');
        const emailFields = document.getElementById('email_fields');
        
        // Show/hide email fields based on share method
        shareMethodSelect.addEventListener('change', function() {
            if (this.value === 'email') {
                emailFields.classList.remove('d-none');
                document.getElementById('recipient_email').setAttribute('required', 'required');
            } else {
                emailFields.classList.add('d-none');
                document.getElementById('recipient_email').removeAttribute('required');
            }
        });
    });
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../views/layouts/main.php';
?>

<?php
/**
 * Document Management System
 * Shared Document Access Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../models/AuditLog.php';
require_once __DIR__ . '/../includes/Auth.php';

// Set page title
$pageTitle = 'Shared Document';

// Check if share token is provided
if (!isset($_GET['token']) || empty($_GET['token'])) {
    // Show error if token is missing
    $error = 'Invalid or missing share token';
    $document = null;
    $shareInfo = null;
} else {
    // Get share token
    $token = $_GET['token'];
    
    // Create model instance
    $documentModel = new Document();
    
    // Get share information
    $shareInfo = $documentModel->getShareByToken($token);
    
    // Check if share exists and is valid
    if (!$shareInfo) {
        $error = 'Invalid share token';
        $document = null;
    } elseif (strtotime($shareInfo['expiry_date']) < time()) {
        $error = 'This share link has expired';
        $document = null;
    } else {
        // Get the document
        $document = $documentModel->getDocument($shareInfo['document_id']);
        
        // Check if document exists
        if (!$document) {
            $error = 'Document not found';
            $shareInfo = null;
        } else {
            // Get document items
            $items = $documentModel->getDocumentItems($document['id']);
            $document['items'] = $items;
            
            // Get document type
            $documentType = $documentModel->getDocumentType($document['document_type_id']);
            $document['document_type_name'] = $documentType['name'];
            
            // Get client information
            $clientModel = new Client();
            $client = $clientModel->getClient($document['client_id']);
            $document['client_name'] = $client['name'];
            $document['client_address'] = $client['address'];
            $document['client_phone'] = $client['phone'];
            $document['client_email'] = $client['email'];
            
            // Get company information
            $companyModel = new Company();
            $company = $companyModel->getCompany($document['company_id']);
            $document['company_name'] = $company['name'];
            $document['company_address'] = $company['address'];
            $document['company_phone'] = $company['phone'];
            $document['company_email'] = $company['email'];
            
            // Get permissions
            $permissions = explode(',', $shareInfo['permissions']);
            
            // Log this access
            $auditLogModel = new AuditLog();
            $auditLogModel->log(
                $shareInfo['user_id'],
                'document',
                'shared_access',
                $document['id'],
                "Shared document {$document['document_number']} accessed via share link"
            );
            
            // Update access count
            $documentModel->updateShareAccessCount($shareInfo['id']);
            
            $error = null;
        }
    }
}

// Process comment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_comment') {
    // Check if commenting is allowed
    if ($shareInfo && in_array('comment', explode(',', $shareInfo['permissions']))) {
        // Get form data
        $comment = $_POST['comment'] ?? '';
        
        // Validate comment
        if (empty($comment)) {
            $commentError = 'Comment cannot be empty';
        } else {
            // Add the comment as a guest
            $result = $documentModel->addComment(
                $shareInfo['document_id'],
                0, // Guest user ID (0)
                $comment,
                'shared_link',
                "Guest via shared link ({$shareInfo['recipient_email']})"
            );
            
            if ($result) {
                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'Comment added successfully'
                ];
                // Redirect to refresh the page
                header('Location: /documents/shared.php?token=' . $token);
                exit;
            } else {
                $commentError = 'Failed to add comment. Please try again.';
            }
        }
    } else {
        $commentError = 'You do not have permission to add comments';
    }
}

// Start output buffering
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <?= isset($document) ? htmlspecialchars($document['document_type_name']) . ': ' . htmlspecialchars($document['document_number']) : 'Shared Document' ?>
    </h1>
    <?php if (isset($document) && $shareInfo && in_array('download', explode(',', $shareInfo['permissions']))): ?>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button id="print-document" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-print"></i> Print
            </button>
            <a href="/documents/export.php?id=<?= $document['id'] ?>&format=pdf&token=<?= $token ?>" class="btn btn-sm btn-outline-info">
                <i class="fas fa-file-pdf"></i> Download PDF
            </a>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($error) ?>
    </div>
    
    <div class="text-center mt-4">
        <a href="/Document_Management_System/login.php" class="btn btn-primary">
            <i class="fas fa-sign-in-alt me-2"></i> Login to Access Documents
        </a>
    </div>
<?php elseif (isset($document)): ?>
    <?php if ($shareInfo['message']): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i> 
            <strong>Message from sharer:</strong> <?= nl2br(htmlspecialchars($shareInfo['message'])) ?>
        </div>
    <?php endif; ?>
    
    <div class="alert alert-warning">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-clock me-2"></i> 
                This shared link will expire on <?= date('M d, Y', strtotime($shareInfo['expiry_date'])) ?>
            </div>
            <div>
                <span class="badge bg-<?= getStatusBadgeClass($document['status']) ?>">
                    <?= formatStatus($document['status']) ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Document Details -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-file-alt me-1"></i>
            Document Details
        </div>
        <div class="card-body">
            <div class="document-preview">
                <!-- Company Information -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h3><?= htmlspecialchars($document['company_name']) ?></h3>
                        <p>
                            <?php if (!empty($document['company_address'])): ?>
                                <?= nl2br(htmlspecialchars($document['company_address'])) ?><br>
                            <?php endif; ?>
                            
                            <?php if (!empty($document['company_phone'])): ?>
                                <strong>Phone:</strong> <?= htmlspecialchars($document['company_phone']) ?><br>
                            <?php endif; ?>
                            
                            <?php if (!empty($document['company_email'])): ?>
                                <strong>Email:</strong> <?= htmlspecialchars($document['company_email']) ?>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h4><?= htmlspecialchars($document['document_type_name']) ?></h4>
                        <p>
                            <strong>Date:</strong> <?= date('M d, Y', strtotime($document['issue_date'])) ?><br>
                            <?php if (!empty($document['due_date'])): ?>
                                <strong>Due Date:</strong> <?= date('M d, Y', strtotime($document['due_date'])) ?><br>
                            <?php endif; ?>
                        </p>
                        <h4><?= htmlspecialchars($document['document_number']) ?></h4>
                    </div>
                </div>
                
                <!-- Client Information -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Bill To:</h5>
                        <p>
                            <strong><?= htmlspecialchars($document['client_name']) ?></strong><br>
                            <?php if (!empty($document['client_address'])): ?>
                                <?= nl2br(htmlspecialchars($document['client_address'])) ?><br>
                            <?php endif; ?>
                            
                            <?php if (!empty($document['client_phone'])): ?>
                                <strong>Phone:</strong> <?= htmlspecialchars($document['client_phone']) ?><br>
                            <?php endif; ?>
                            
                            <?php if (!empty($document['client_email'])): ?>
                                <strong>Email:</strong> <?= htmlspecialchars($document['client_email']) ?>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
                
                <!-- Document Title -->
                <?php if (!empty($document['title'])): ?>
                    <div class="row mb-4">
                        <div class="col-12">
                            <h4 class="text-center"><?= htmlspecialchars($document['title']) ?></h4>
                            <?php if (!empty($document['description'])): ?>
                                <p class="text-center"><?= nl2br(htmlspecialchars($document['description'])) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Document Items -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Description</th>
                                        <th class="text-end">Quantity</th>
                                        <th class="text-end">Unit Price</th>
                                        <th class="text-end">Tax (%)</th>
                                        <th class="text-end">Discount (%)</th>
                                        <th class="text-end">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($document['items'] as $index => $item): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><?= nl2br(htmlspecialchars($item['description'])) ?></td>
                                            <td class="text-end"><?= number_format($item['quantity'], 2) ?></td>
                                            <td class="text-end"><?= number_format($item['unit_price'], 2) ?></td>
                                            <td class="text-end"><?= number_format($item['tax_rate'], 2) ?>%</td>
                                            <td class="text-end"><?= number_format($item['discount_rate'], 2) ?>%</td>
                                            <td class="text-end"><?= number_format($item['amount'], 2) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="6" class="text-end"><strong>Subtotal:</strong></td>
                                        <td class="text-end"><?= number_format($document['subtotal'], 2) ?></td>
                                    </tr>
                                    <?php if ($document['discount_amount'] > 0): ?>
                                        <tr>
                                            <td colspan="6" class="text-end"><strong>Discount:</strong></td>
                                            <td class="text-end"><?= number_format($document['discount_amount'], 2) ?></td>
                                        </tr>
                                    <?php endif; ?>
                                    <?php if ($document['tax_amount'] > 0): ?>
                                        <tr>
                                            <td colspan="6" class="text-end"><strong>Tax:</strong></td>
                                            <td class="text-end"><?= number_format($document['tax_amount'], 2) ?></td>
                                        </tr>
                                    <?php endif; ?>
                                    <tr>
                                        <td colspan="6" class="text-end"><strong>Total:</strong></td>
                                        <td class="text-end"><strong><?= number_format($document['total_amount'], 2) ?></strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Notes and Terms -->
                <div class="row">
                    <div class="col-md-6">
                        <?php if (!empty($document['notes'])): ?>
                            <div class="mb-4">
                                <h5>Notes:</h5>
                                <p><?= nl2br(htmlspecialchars($document['notes'])) ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <?php if (!empty($document['terms_conditions'])): ?>
                            <div class="mb-4">
                                <h5>Terms and Conditions:</h5>
                                <p><?= nl2br(htmlspecialchars($document['terms_conditions'])) ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php if ($shareInfo && in_array('comment', explode(',', $shareInfo['permissions']))): ?>
    <!-- Comments Section -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-comments me-1"></i>
            Comments
        </div>
        <div class="card-body">
            <!-- Add Comment Form -->
            <form id="comment-form" action="/documents/shared.php?token=<?= $token ?>" method="post">
                <input type="hidden" name="action" value="add_comment">
                <div class="mb-3">
                    <label for="comment" class="form-label">Add a Comment</label>
                    <textarea class="form-control" id="comment" name="comment" rows="3" required></textarea>
                    <?php if (isset($commentError)): ?>
                        <div class="text-danger"><?= htmlspecialchars($commentError) ?></div>
                    <?php endif; ?>
                </div>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-1"></i> Submit Comment
                    </button>
                </div>
            </form>
            
            <hr>
            
            <!-- Comments List -->
            <?php 
            $comments = $documentModel->getComments($document['id']);
            if (empty($comments)): 
            ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i> No comments yet. Be the first to comment!
                </div>
            <?php else: ?>
                <div class="comments-list">
                    <?php foreach ($comments as $comment): ?>
                        <div class="comment-item card mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <h6 class="card-subtitle mb-2 text-muted">
                                        <?php if ($comment['user_id'] == 0): ?>
                                            <i class="fas fa-user me-1"></i> <?= htmlspecialchars($comment['comment_meta'] ?? 'Guest') ?>
                                        <?php else: ?>
                                            <i class="fas fa-user me-1"></i> <?= htmlspecialchars($comment['first_name'] . ' ' . $comment['last_name']) ?>
                                        <?php endif; ?>
                                    </h6>
                                    <small class="text-muted"><?= date('M d, Y H:i', strtotime($comment['created_at'])) ?></small>
                                </div>
                                <p class="card-text"><?= nl2br(htmlspecialchars($comment['comment'])) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Print button functionality
            const printButton = document.getElementById('print-document');
            if (printButton) {
                printButton.addEventListener('click', function() {
                    window.print();
                });
            }
        });
    </script>
<?php endif; ?>

<?php
// Helper functions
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

function formatStatus($status) {
    return ucwords(str_replace('_', ' ', $status));
}

$content = ob_get_clean();
require_once __DIR__ . '/../views/layouts/main.php';
?>

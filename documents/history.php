<?php
/**
 * Document Management System
 * Document History Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../models/AuditLog.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Check if document ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Redirect to documents index if no ID provided
    header('Location: /Document_Management_System/documents/index.php');
    exit;
}

// Get document ID
$id = (int)$_GET['id'];

// Create model instances
$documentModel = new Document();
$auditLogModel = new AuditLog();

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

// Get document comments
$comments = $documentModel->getComments($id);

// Get audit logs for this document
$auditLogs = $auditLogModel->getLogsByEntity('document', $id);

// Combine comments and audit logs into a single timeline
$timeline = [];

// Add comments to timeline
foreach ($comments as $comment) {
    $timeline[] = [
        'type' => 'comment',
        'subtype' => $comment['comment_type'],
        'user_id' => $comment['user_id'],
        'user_name' => $comment['first_name'] . ' ' . $comment['last_name'],
        'content' => $comment['comment'],
        'date' => $comment['created_at'],
        'id' => $comment['id']
    ];
}

// Add audit logs to timeline
foreach ($auditLogs as $log) {
    $timeline[] = [
        'type' => 'audit',
        'subtype' => $log['action'],
        'user_id' => $log['user_id'],
        'user_name' => $log['first_name'] . ' ' . $log['last_name'],
        'content' => $log['details'],
        'date' => $log['created_at'],
        'id' => $log['id']
    ];
}

// Sort timeline by date (newest first)
usort($timeline, function($a, $b) {
    return strtotime($b['date']) - strtotime($a['date']);
});

// Set page title
$pageTitle = 'Document History - ' . $document['document_number'];

// Start output buffering
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        Document History: <?= htmlspecialchars($document['document_number']) ?>
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="/Document_Management_System/documents/view.php?id=<?= $document['id'] ?>" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Document
            </a>
            <button id="print-history" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-print"></i> Print History
            </button>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-history me-1"></i>
        Document Timeline
    </div>
    <div class="card-body">
        <?php if (empty($timeline)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> No history found for this document.
            </div>
        <?php else: ?>
            <div class="history-timeline">
                <?php foreach ($timeline as $item): ?>
                    <div class="history-item <?= $item['subtype'] ?>">
                        <div class="d-flex justify-content-between">
                            <div>
                                <strong><?= htmlspecialchars($item['user_name']) ?></strong>
                                <?php if ($item['type'] === 'audit'): ?>
                                    <?php if ($item['subtype'] === 'create'): ?>
                                        <span class="badge bg-success ms-2">Created Document</span>
                                    <?php elseif ($item['subtype'] === 'update'): ?>
                                        <span class="badge bg-primary ms-2">Updated Document</span>
                                    <?php elseif ($item['subtype'] === 'status_change'): ?>
                                        <span class="badge bg-info ms-2">Changed Status</span>
                                    <?php elseif ($item['subtype'] === 'generate_pdf'): ?>
                                        <span class="badge bg-secondary ms-2">Generated PDF</span>
                                    <?php elseif ($item['subtype'] === 'delete'): ?>
                                        <span class="badge bg-danger ms-2">Deleted Document</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary ms-2"><?= ucfirst($item['subtype']) ?></span>
                                    <?php endif; ?>
                                <?php elseif ($item['type'] === 'comment'): ?>
                                    <?php if ($item['subtype'] === 'status_change'): ?>
                                        <span class="badge bg-info ms-2">Status Change Comment</span>
                                    <?php elseif ($item['subtype'] === 'system'): ?>
                                        <span class="badge bg-secondary ms-2">System Comment</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary ms-2">Comment</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                            <div class="history-date">
                                <?= date('M d, Y H:i', strtotime($item['date'])) ?>
                            </div>
                        </div>
                        <div class="history-content mt-2">
                            <?= nl2br(htmlspecialchars($item['content'])) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Print button functionality
        const printButton = document.getElementById('print-history');
        if (printButton) {
            printButton.addEventListener('click', function() {
                window.print();
            });
        }
    });
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../views/layouts/main.php';
?>

<?php
/**
 * Document Management System
 * View Document Version Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Check if document ID and version are provided
if (!isset($_GET['id']) || empty($_GET['id']) || !isset($_GET['version']) || empty($_GET['version'])) {
    // Redirect to documents index if parameters are missing
    header('Location: /documents/index.php');
    exit;
}

// Get document ID and version
$id = (int)$_GET['id'];
$versionNumber = (int)$_GET['version'];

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
    header('Location: /documents/index.php');
    exit;
}

// Check if user has permission to access this document
if ($document['company_id'] != Auth::getCompanyId() && !Auth::isAdmin()) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'You do not have permission to access this document'
    ];
    header('Location: /documents/index.php');
    exit;
}

// Get the specific version
$version = $documentModel->getVersion($id, $versionNumber);

// Check if version exists
if (!$version || !isset($version['document_data'])) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Document version not found'
    ];
    header('Location: /documents/versions.php?id=' . $id);
    exit;
}

// Get the version data
$versionData = $version['document_data'];

// Set page title
$pageTitle = 'View Version ' . $versionNumber . ' - ' . $versionData['document_number'];

// Start output buffering
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        Version <?= $versionNumber ?>: <?= htmlspecialchars($versionData['document_number']) ?>
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="/documents/versions.php?id=<?= $id ?>" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Versions
            </a>
            <button id="print-document" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-print"></i> Print
            </button>
            <form action="/documents/versions.php?id=<?= $id ?>" method="post" class="d-inline">
                <input type="hidden" name="action" value="restore">
                <input type="hidden" name="version" value="<?= $versionNumber ?>">
                <button type="submit" class="btn btn-sm btn-outline-warning" onclick="return confirm('Are you sure you want to restore this version?');">
                    <i class="fas fa-undo"></i> Restore This Version
                </button>
            </form>
        </div>
    </div>
</div>

<div class="alert alert-info">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-info-circle me-2"></i> 
            You are viewing version <?= $versionNumber ?> created by 
            <strong><?= htmlspecialchars($version['first_name'] . ' ' . $version['last_name']) ?></strong> 
            on <?= date('M d, Y H:i', strtotime($version['created_at'])) ?>
        </div>
        <div>
            <span class="badge bg-<?= getStatusBadgeClass($versionData['status']) ?>">
                <?= formatStatus($versionData['status']) ?>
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
                    <h3><?= htmlspecialchars($versionData['company_name']) ?></h3>
                    <p>
                        <?php if (!empty($versionData['company_address'])): ?>
                            <?= nl2br(htmlspecialchars($versionData['company_address'])) ?><br>
                        <?php endif; ?>
                        
                        <?php if (!empty($versionData['company_phone'])): ?>
                            <strong>Phone:</strong> <?= htmlspecialchars($versionData['company_phone']) ?><br>
                        <?php endif; ?>
                        
                        <?php if (!empty($versionData['company_email'])): ?>
                            <strong>Email:</strong> <?= htmlspecialchars($versionData['company_email']) ?>
                        <?php endif; ?>
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h4><?= htmlspecialchars($versionData['document_type_name']) ?></h4>
                    <p>
                        <strong>Date:</strong> <?= date('M d, Y', strtotime($versionData['issue_date'])) ?><br>
                        <?php if (!empty($versionData['due_date'])): ?>
                            <strong>Due Date:</strong> <?= date('M d, Y', strtotime($versionData['due_date'])) ?><br>
                        <?php endif; ?>
                    </p>
                    <h4><?= htmlspecialchars($versionData['document_number']) ?></h4>
                </div>
            </div>
            
            <!-- Client Information -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5>Bill To:</h5>
                    <p>
                        <strong><?= htmlspecialchars($versionData['client_name']) ?></strong><br>
                        <?php if (!empty($versionData['client_address'])): ?>
                            <?= nl2br(htmlspecialchars($versionData['client_address'])) ?><br>
                        <?php endif; ?>
                        
                        <?php if (!empty($versionData['client_phone'])): ?>
                            <strong>Phone:</strong> <?= htmlspecialchars($versionData['client_phone']) ?><br>
                        <?php endif; ?>
                        
                        <?php if (!empty($versionData['client_email'])): ?>
                            <strong>Email:</strong> <?= htmlspecialchars($versionData['client_email']) ?>
                        <?php endif; ?>
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>
                        <strong>Created By:</strong> <?= htmlspecialchars($versionData['first_name'] . ' ' . $versionData['last_name']) ?>
                    </p>
                </div>
            </div>
            
            <!-- Document Title -->
            <?php if (!empty($versionData['title'])): ?>
                <div class="row mb-4">
                    <div class="col-12">
                        <h4 class="text-center"><?= htmlspecialchars($versionData['title']) ?></h4>
                        <?php if (!empty($versionData['description'])): ?>
                            <p class="text-center"><?= nl2br(htmlspecialchars($versionData['description'])) ?></p>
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
                                <?php foreach ($versionData['items'] as $index => $item): ?>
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
                                    <td class="text-end"><?= number_format($versionData['subtotal'], 2) ?></td>
                                </tr>
                                <?php if ($versionData['discount_amount'] > 0): ?>
                                    <tr>
                                        <td colspan="6" class="text-end"><strong>Discount:</strong></td>
                                        <td class="text-end"><?= number_format($versionData['discount_amount'], 2) ?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php if ($versionData['tax_amount'] > 0): ?>
                                    <tr>
                                        <td colspan="6" class="text-end"><strong>Tax:</strong></td>
                                        <td class="text-end"><?= number_format($versionData['tax_amount'], 2) ?></td>
                                    </tr>
                                <?php endif; ?>
                                <tr>
                                    <td colspan="6" class="text-end"><strong>Total:</strong></td>
                                    <td class="text-end"><strong><?= number_format($versionData['total_amount'], 2) ?></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Notes and Terms -->
            <div class="row">
                <div class="col-md-6">
                    <?php if (!empty($versionData['notes'])): ?>
                        <div class="mb-4">
                            <h5>Notes:</h5>
                            <p><?= nl2br(htmlspecialchars($versionData['notes'])) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <?php if (!empty($versionData['terms_conditions'])): ?>
                        <div class="mb-4">
                            <h5>Terms and Conditions:</h5>
                            <p><?= nl2br(htmlspecialchars($versionData['terms_conditions'])) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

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

<?php
/**
 * Document Management System
 * Compare Document Versions Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Check if document ID and version numbers are provided
if (!isset($_GET['id']) || empty($_GET['id']) || 
    !isset($_GET['version1']) || empty($_GET['version1']) || 
    !isset($_GET['version2']) || empty($_GET['version2'])) {
    // Redirect to documents index if parameters are missing
    header('Location: /documents/index.php');
    exit;
}

// Get document ID and version numbers
$id = (int)$_GET['id'];
$versionNumber1 = (int)$_GET['version1'];
$versionNumber2 = (int)$_GET['version2'];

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

// Get the versions
$version1 = $documentModel->getVersion($id, $versionNumber1);
$version2 = $documentModel->getVersion($id, $versionNumber2);

// Check if versions exist
if (!$version1 || !isset($version1['document_data']) || !$version2 || !isset($version2['document_data'])) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'One or both document versions not found'
    ];
    header('Location: /documents/versions.php?id=' . $id);
    exit;
}

// Get the version data
$versionData1 = $version1['document_data'];
$versionData2 = $version2['document_data'];

// Set page title
$pageTitle = 'Compare Versions - ' . $document['document_number'];

// Start output buffering
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        Compare Versions: <?= htmlspecialchars($document['document_number']) ?>
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="/documents/versions.php?id=<?= $id ?>" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Versions
            </a>
            <button id="print-comparison" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-print"></i> Print Comparison
            </button>
        </div>
    </div>
</div>

<div class="alert alert-info">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-info-circle me-2"></i> 
            Comparing Version <?= $versionNumber1 ?> (<?= date('M d, Y H:i', strtotime($version1['created_at'])) ?>) 
            with Version <?= $versionNumber2 ?> (<?= date('M d, Y H:i', strtotime($version2['created_at'])) ?>)
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-exchange-alt me-1"></i>
        Document Comparison
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered comparison-table">
                <thead>
                    <tr>
                        <th style="width: 20%">Field</th>
                        <th style="width: 40%">Version <?= $versionNumber1 ?></th>
                        <th style="width: 40%">Version <?= $versionNumber2 ?></th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Document Type -->
                    <tr <?= ($versionData1['document_type_name'] !== $versionData2['document_type_name']) ? 'class="table-warning"' : '' ?>>
                        <td><strong>Document Type</strong></td>
                        <td><?= htmlspecialchars($versionData1['document_type_name']) ?></td>
                        <td><?= htmlspecialchars($versionData2['document_type_name']) ?></td>
                    </tr>
                    
                    <!-- Status -->
                    <tr <?= ($versionData1['status'] !== $versionData2['status']) ? 'class="table-warning"' : '' ?>>
                        <td><strong>Status</strong></td>
                        <td>
                            <span class="badge bg-<?= getStatusBadgeClass($versionData1['status']) ?>">
                                <?= formatStatus($versionData1['status']) ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-<?= getStatusBadgeClass($versionData2['status']) ?>">
                                <?= formatStatus($versionData2['status']) ?>
                            </span>
                        </td>
                    </tr>
                    
                    <!-- Client -->
                    <tr <?= ($versionData1['client_id'] !== $versionData2['client_id']) ? 'class="table-warning"' : '' ?>>
                        <td><strong>Client</strong></td>
                        <td><?= htmlspecialchars($versionData1['client_name']) ?></td>
                        <td><?= htmlspecialchars($versionData2['client_name']) ?></td>
                    </tr>
                    
                    <!-- Title -->
                    <tr <?= ($versionData1['title'] !== $versionData2['title']) ? 'class="table-warning"' : '' ?>>
                        <td><strong>Title</strong></td>
                        <td><?= htmlspecialchars($versionData1['title']) ?></td>
                        <td><?= htmlspecialchars($versionData2['title']) ?></td>
                    </tr>
                    
                    <!-- Description -->
                    <tr <?= ($versionData1['description'] !== $versionData2['description']) ? 'class="table-warning"' : '' ?>>
                        <td><strong>Description</strong></td>
                        <td><?= nl2br(htmlspecialchars($versionData1['description'])) ?></td>
                        <td><?= nl2br(htmlspecialchars($versionData2['description'])) ?></td>
                    </tr>
                    
                    <!-- Issue Date -->
                    <tr <?= ($versionData1['issue_date'] !== $versionData2['issue_date']) ? 'class="table-warning"' : '' ?>>
                        <td><strong>Issue Date</strong></td>
                        <td><?= date('M d, Y', strtotime($versionData1['issue_date'])) ?></td>
                        <td><?= date('M d, Y', strtotime($versionData2['issue_date'])) ?></td>
                    </tr>
                    
                    <!-- Due Date -->
                    <tr <?= ($versionData1['due_date'] !== $versionData2['due_date']) ? 'class="table-warning"' : '' ?>>
                        <td><strong>Due Date</strong></td>
                        <td><?= !empty($versionData1['due_date']) ? date('M d, Y', strtotime($versionData1['due_date'])) : 'N/A' ?></td>
                        <td><?= !empty($versionData2['due_date']) ? date('M d, Y', strtotime($versionData2['due_date'])) : 'N/A' ?></td>
                    </tr>
                    
                    <!-- Subtotal -->
                    <tr <?= ($versionData1['subtotal'] != $versionData2['subtotal']) ? 'class="table-warning"' : '' ?>>
                        <td><strong>Subtotal</strong></td>
                        <td><?= number_format($versionData1['subtotal'], 2) ?></td>
                        <td><?= number_format($versionData2['subtotal'], 2) ?></td>
                    </tr>
                    
                    <!-- Tax Amount -->
                    <tr <?= ($versionData1['tax_amount'] != $versionData2['tax_amount']) ? 'class="table-warning"' : '' ?>>
                        <td><strong>Tax Amount</strong></td>
                        <td><?= number_format($versionData1['tax_amount'], 2) ?></td>
                        <td><?= number_format($versionData2['tax_amount'], 2) ?></td>
                    </tr>
                    
                    <!-- Discount Amount -->
                    <tr <?= ($versionData1['discount_amount'] != $versionData2['discount_amount']) ? 'class="table-warning"' : '' ?>>
                        <td><strong>Discount Amount</strong></td>
                        <td><?= number_format($versionData1['discount_amount'], 2) ?></td>
                        <td><?= number_format($versionData2['discount_amount'], 2) ?></td>
                    </tr>
                    
                    <!-- Total Amount -->
                    <tr <?= ($versionData1['total_amount'] != $versionData2['total_amount']) ? 'class="table-warning"' : '' ?>>
                        <td><strong>Total Amount</strong></td>
                        <td><strong><?= number_format($versionData1['total_amount'], 2) ?></strong></td>
                        <td><strong><?= number_format($versionData2['total_amount'], 2) ?></strong></td>
                    </tr>
                    
                    <!-- Notes -->
                    <tr <?= ($versionData1['notes'] !== $versionData2['notes']) ? 'class="table-warning"' : '' ?>>
                        <td><strong>Notes</strong></td>
                        <td><?= nl2br(htmlspecialchars($versionData1['notes'])) ?></td>
                        <td><?= nl2br(htmlspecialchars($versionData2['notes'])) ?></td>
                    </tr>
                    
                    <!-- Terms and Conditions -->
                    <tr <?= ($versionData1['terms_conditions'] !== $versionData2['terms_conditions']) ? 'class="table-warning"' : '' ?>>
                        <td><strong>Terms and Conditions</strong></td>
                        <td><?= nl2br(htmlspecialchars($versionData1['terms_conditions'])) ?></td>
                        <td><?= nl2br(htmlspecialchars($versionData2['terms_conditions'])) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Items Comparison -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-list me-1"></i>
        Items Comparison
    </div>
    <div class="card-body">
        <?php
        // Compare items
        $items1 = $versionData1['items'];
        $items2 = $versionData2['items'];
        
        // Check if items count has changed
        $itemsChanged = count($items1) !== count($items2);
        
        // If not, check each item for changes
        if (!$itemsChanged) {
            for ($i = 0; $i < count($items1); $i++) {
                if (
                    $items1[$i]['description'] !== $items2[$i]['description'] ||
                    $items1[$i]['quantity'] != $items2[$i]['quantity'] ||
                    $items1[$i]['unit_price'] != $items2[$i]['unit_price'] ||
                    $items1[$i]['tax_rate'] != $items2[$i]['tax_rate'] ||
                    $items1[$i]['discount_rate'] != $items2[$i]['discount_rate'] ||
                    $items1[$i]['amount'] != $items2[$i]['amount']
                ) {
                    $itemsChanged = true;
                    break;
                }
            }
        }
        ?>
        
        <?php if ($itemsChanged): ?>
            <div class="row">
                <div class="col-md-6">
                    <h5>Version <?= $versionNumber1 ?> Items</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Description</th>
                                    <th class="text-end">Quantity</th>
                                    <th class="text-end">Unit Price</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items1 as $index => $item): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= nl2br(htmlspecialchars($item['description'])) ?></td>
                                        <td class="text-end"><?= number_format($item['quantity'], 2) ?></td>
                                        <td class="text-end"><?= number_format($item['unit_price'], 2) ?></td>
                                        <td class="text-end"><?= number_format($item['amount'], 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-6">
                    <h5>Version <?= $versionNumber2 ?> Items</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Description</th>
                                    <th class="text-end">Quantity</th>
                                    <th class="text-end">Unit Price</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items2 as $index => $item): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= nl2br(htmlspecialchars($item['description'])) ?></td>
                                        <td class="text-end"><?= number_format($item['quantity'], 2) ?></td>
                                        <td class="text-end"><?= number_format($item['unit_price'], 2) ?></td>
                                        <td class="text-end"><?= number_format($item['amount'], 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> No changes detected in document items.
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Print button functionality
        const printButton = document.getElementById('print-comparison');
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

<?php
/**
 * Document Management System
 * Approval History Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../models/DocumentApproval.php';
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Set page title
$pageTitle = 'Approval History';

// Get user ID and company ID
$userId = Auth::getUserId();
$companyId = Auth::getCompanyId();
$isAdmin = Auth::isAdmin();

// Create model instances
$approvalModel = new DocumentApproval();

// Get filter parameters
$status = isset($_GET['status']) ? $_GET['status'] : '';
$dateFrom = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$dateTo = isset($_GET['date_to']) ? $_GET['date_to'] : '';
$documentType = isset($_GET['document_type']) ? $_GET['document_type'] : '';

// Get approval history for the current user
$userApprovals = $approvalModel->getUserApprovalHistory($userId, $status, $dateFrom, $dateTo, $documentType);

// Get all approvals for the company if user is admin
$allApprovals = $isAdmin ? $approvalModel->getCompanyApprovalHistory($companyId, $status, $dateFrom, $dateTo, $documentType) : [];

// Get document types for filter
$documentModel = new Document();
$documentTypes = $documentModel->getDocumentTypes($companyId);

// Start output buffering
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-history me-2"></i> Approval History
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="/approvals/index.php" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-check-double"></i> Active Approvals
            </a>
            <a href="/dashboard.php" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>
</div>

<?php if (isset($_SESSION['flash'])): ?>
    <div class="alert alert-<?= $_SESSION['flash']['type'] === 'error' ? 'danger' : $_SESSION['flash']['type'] ?>">
        <?= htmlspecialchars($_SESSION['flash']['message']) ?>
    </div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<!-- Filter Form -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-filter me-1"></i>
        Filter Approvals
    </div>
    <div class="card-body">
        <form action="/approvals/history.php" method="get" class="row g-3">
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">All Statuses</option>
                    <option value="approved" <?= $status === 'approved' ? 'selected' : '' ?>>Approved</option>
                    <option value="rejected" <?= $status === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                    <option value="cancelled" <?= $status === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="document_type" class="form-label">Document Type</label>
                <select class="form-select" id="document_type" name="document_type">
                    <option value="">All Types</option>
                    <?php foreach ($documentTypes as $type): ?>
                        <option value="<?= htmlspecialchars($type) ?>" <?= $documentType === $type ? 'selected' : '' ?>>
                            <?= htmlspecialchars($type) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="date_from" class="form-label">Date From</label>
                <input type="date" class="form-control" id="date_from" name="date_from" value="<?= htmlspecialchars($dateFrom) ?>">
            </div>
            <div class="col-md-3">
                <label for="date_to" class="form-label">Date To</label>
                <input type="date" class="form-control" id="date_to" name="date_to" value="<?= htmlspecialchars($dateTo) ?>">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Apply Filters
                </button>
                <a href="/approvals/history.php" class="btn btn-secondary">
                    <i class="fas fa-undo"></i> Reset Filters
                </a>
            </div>
        </form>
    </div>
</div>

<!-- My Approval History -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-user-check me-1"></i>
        My Approval History
    </div>
    <div class="card-body">
        <?php if (empty($userApprovals)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> No approval history found.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Document</th>
                            <th>Workflow</th>
                            <th>Status</th>
                            <th>Your Role</th>
                            <th>Your Action</th>
                            <th>Action Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($userApprovals as $approval): ?>
                            <tr>
                                <td>
                                    <a href="/documents/view.php?id=<?= $approval['document_id'] ?>">
                                        <?= htmlspecialchars($approval['document_number']) ?>
                                    </a>
                                    <div class="small text-muted"><?= htmlspecialchars($approval['title']) ?></div>
                                </td>
                                <td><?= htmlspecialchars($approval['workflow_name']) ?></td>
                                <td>
                                    <span class="badge bg-<?= getStatusBadgeClass($approval['status']) ?>">
                                        <?= formatStatus($approval['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($approval['started_by'] == $userId): ?>
                                        <span class="badge bg-info">Initiator</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary">Approver</span>
                                        <div class="small text-muted">Step <?= $approval['step_order'] ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($approval['action']): ?>
                                        <span class="badge bg-<?= getActionBadgeClass($approval['action']) ?>">
                                            <?= ucfirst($approval['action']) ?>
                                        </span>
                                        <?php if ($approval['action'] === 'delegate'): ?>
                                            <div class="small text-muted">To: <?= htmlspecialchars($approval['delegate_name']) ?></div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">None</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($approval['action_date']): ?>
                                        <?= date('M d, Y H:i', strtotime($approval['action_date'])) ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="/approvals/view.php?id=<?= $approval['approval_id'] ?>" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if ($isAdmin): ?>
<!-- All Company Approval History (Admin Only) -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-building me-1"></i>
        Company Approval History
    </div>
    <div class="card-body">
        <?php if (empty($allApprovals)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> No company approval history found.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Document</th>
                            <th>Workflow</th>
                            <th>Status</th>
                            <th>Started By</th>
                            <th>Started At</th>
                            <th>Completed At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allApprovals as $approval): ?>
                            <tr>
                                <td>
                                    <a href="/documents/view.php?id=<?= $approval['document_id'] ?>">
                                        <?= htmlspecialchars($approval['document_number']) ?>
                                    </a>
                                    <div class="small text-muted"><?= htmlspecialchars($approval['title']) ?></div>
                                </td>
                                <td><?= htmlspecialchars($approval['workflow_name']) ?></td>
                                <td>
                                    <span class="badge bg-<?= getStatusBadgeClass($approval['status']) ?>">
                                        <?= formatStatus($approval['status']) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($approval['started_by_name']) ?></td>
                                <td><?= date('M d, Y H:i', strtotime($approval['started_at'])) ?></td>
                                <td>
                                    <?php if ($approval['completed_at']): ?>
                                        <?= date('M d, Y H:i', strtotime($approval['completed_at'])) ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="/approvals/view.php?id=<?= $approval['id'] ?>" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Export Options -->
            <div class="mt-3">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-download"></i> Export
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="exportDropdown">
                        <li>
                            <a class="dropdown-item" href="/approvals/export.php?format=csv<?= getFilterQueryString() ?>">
                                <i class="fas fa-file-csv me-2"></i> Export as CSV
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="/approvals/export.php?format=pdf<?= getFilterQueryString() ?>">
                                <i class="fas fa-file-pdf me-2"></i> Export as PDF
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="/approvals/export.php?format=excel<?= getFilterQueryString() ?>">
                                <i class="fas fa-file-excel me-2"></i> Export as Excel
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<?php
// Helper functions
function getStatusBadgeClass($status) {
    switch ($status) {
        case 'pending':
            return 'secondary';
        case 'in_progress':
            return 'primary';
        case 'approved':
            return 'success';
        case 'rejected':
            return 'danger';
        case 'cancelled':
            return 'warning';
        default:
            return 'secondary';
    }
}

function getActionBadgeClass($action) {
    switch ($action) {
        case 'approve':
            return 'success';
        case 'reject':
            return 'danger';
        case 'delegate':
            return 'info';
        default:
            return 'secondary';
    }
}

function formatStatus($status) {
    return ucwords(str_replace('_', ' ', $status));
}

function getFilterQueryString() {
    $query = [];
    
    if (isset($_GET['status']) && !empty($_GET['status'])) {
        $query[] = 'status=' . urlencode($_GET['status']);
    }
    
    if (isset($_GET['document_type']) && !empty($_GET['document_type'])) {
        $query[] = 'document_type=' . urlencode($_GET['document_type']);
    }
    
    if (isset($_GET['date_from']) && !empty($_GET['date_from'])) {
        $query[] = 'date_from=' . urlencode($_GET['date_from']);
    }
    
    if (isset($_GET['date_to']) && !empty($_GET['date_to'])) {
        $query[] = 'date_to=' . urlencode($_GET['date_to']);
    }
    
    return !empty($query) ? '&' . implode('&', $query) : '';
}

$content = ob_get_clean();
require_once __DIR__ . '/../views/layouts/main.php';
?>

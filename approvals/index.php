<?php
/**
 * Document Management System
 * Document Approvals Index Controller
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
$pageTitle = 'Document Approvals';

// Get user ID and company ID
$userId = Auth::getUserId();
$companyId = Auth::getCompanyId();
$isAdmin = Auth::isAdmin();

// Create model instances
$approvalModel = new DocumentApproval();

// Get pending approvals for the current user
$pendingApprovals = $approvalModel->getPendingApprovalsByUser($userId);

// Get all approvals for the company if user is admin
$allApprovals = $isAdmin ? $approvalModel->getApprovalsByCompany($companyId) : [];

// Process actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action === 'process_approval' && isset($_POST['approval_id'], $_POST['approval_action'])) {
        $approvalId = (int)$_POST['approval_id'];
        $approvalAction = $_POST['approval_action'];
        $comments = $_POST['comments'] ?? '';
        $delegatedTo = isset($_POST['delegated_to']) ? (int)$_POST['delegated_to'] : null;
        
        // Process the approval action
        $result = $approvalModel->processApprovalAction(
            $approvalId,
            $userId,
            $approvalAction,
            $comments,
            $delegatedTo
        );
        
        if ($result) {
            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Approval action processed successfully'
            ];
        } else {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Failed to process approval action. Please try again.'
            ];
        }
        
        // Redirect to refresh the page
        header('Location: /approvals/index.php');
        exit;
    } elseif ($action === 'cancel_approval' && isset($_POST['approval_id'])) {
        $approvalId = (int)$_POST['approval_id'];
        $reason = $_POST['reason'] ?? '';
        
        // Cancel the approval process
        $result = $approvalModel->cancelApproval($approvalId, $userId, $reason);
        
        if ($result) {
            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Approval process cancelled successfully'
            ];
        } else {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Failed to cancel approval process. Please try again.'
            ];
        }
        
        // Redirect to refresh the page
        header('Location: /approvals/index.php');
        exit;
    }
}

// Get users for delegation
$userModel = new User();
$users = $userModel->getUsersByCompany($companyId);

// Start output buffering
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-check-double me-2"></i> Document Approvals
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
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

<!-- Pending Approvals -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-clock me-1"></i>
        Pending Approvals
    </div>
    <div class="card-body">
        <?php if (empty($pendingApprovals)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> You have no pending approvals.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Document</th>
                            <th>Workflow</th>
                            <th>Current Step</th>
                            <th>Started By</th>
                            <th>Started At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingApprovals as $approval): ?>
                            <tr>
                                <td>
                                    <a href="/documents/view.php?id=<?= $approval['document_id'] ?>">
                                        <?= htmlspecialchars($approval['document_number']) ?>
                                    </a>
                                    <div class="small text-muted"><?= htmlspecialchars($approval['title']) ?></div>
                                </td>
                                <td><?= htmlspecialchars($approval['workflow_name']) ?></td>
                                <td>
                                    <span class="badge bg-info">Step <?= $approval['current_step'] ?></span>
                                    <?= htmlspecialchars($approval['step_name']) ?>
                                </td>
                                <td><?= htmlspecialchars($approval['first_name'] . ' ' . $approval['last_name']) ?></td>
                                <td><?= date('M d, Y H:i', strtotime($approval['started_at'])) ?></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="/approvals/view.php?id=<?= $approval['id'] ?>" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-success" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#approveModal" 
                                                data-approval-id="<?= $approval['id'] ?>"
                                                data-document-number="<?= htmlspecialchars($approval['document_number']) ?>">
                                            <i class="fas fa-check"></i> Approve
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#rejectModal" 
                                                data-approval-id="<?= $approval['id'] ?>"
                                                data-document-number="<?= htmlspecialchars($approval['document_number']) ?>">
                                            <i class="fas fa-times"></i> Reject
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#delegateModal" 
                                                data-approval-id="<?= $approval['id'] ?>"
                                                data-document-number="<?= htmlspecialchars($approval['document_number']) ?>">
                                            <i class="fas fa-user-friends"></i> Delegate
                                        </button>
                                    </div>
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
<!-- All Approvals (Admin Only) -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-list me-1"></i>
        All Approval Processes
    </div>
    <div class="card-body">
        <?php if (empty($allApprovals)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> No approval processes found.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Document</th>
                            <th>Workflow</th>
                            <th>Status</th>
                            <th>Current Step</th>
                            <th>Started By</th>
                            <th>Started At</th>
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
                                <td><?= $approval['current_step'] ?></td>
                                <td><?= htmlspecialchars($approval['first_name'] . ' ' . $approval['last_name']) ?></td>
                                <td><?= date('M d, Y H:i', strtotime($approval['started_at'])) ?></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="/approvals/view.php?id=<?= $approval['id'] ?>" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <?php if ($approval['status'] === 'in_progress'): ?>
                                            <button type="button" class="btn btn-sm btn-outline-warning" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#cancelModal" 
                                                    data-approval-id="<?= $approval['id'] ?>"
                                                    data-document-number="<?= htmlspecialchars($approval['document_number']) ?>">
                                                <i class="fas fa-ban"></i> Cancel
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="approveModalLabel">Approve Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/approvals/index.php" method="post">
                <input type="hidden" name="action" value="process_approval">
                <input type="hidden" name="approval_id" id="approveApprovalId">
                <input type="hidden" name="approval_action" value="approve">
                
                <div class="modal-body">
                    <p>You are approving document <strong id="approveDocumentNumber"></strong>.</p>
                    
                    <div class="mb-3">
                        <label for="approve_comments" class="form-label">Comments (Optional)</label>
                        <textarea class="form-control" id="approve_comments" name="comments" rows="3"></textarea>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Approve</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectModalLabel">Reject Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/approvals/index.php" method="post">
                <input type="hidden" name="action" value="process_approval">
                <input type="hidden" name="approval_id" id="rejectApprovalId">
                <input type="hidden" name="approval_action" value="reject">
                
                <div class="modal-body">
                    <p>You are rejecting document <strong id="rejectDocumentNumber"></strong>.</p>
                    
                    <div class="mb-3">
                        <label for="reject_comments" class="form-label">Reason for Rejection</label>
                        <textarea class="form-control" id="reject_comments" name="comments" rows="3" required></textarea>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delegate Modal -->
<div class="modal fade" id="delegateModal" tabindex="-1" aria-labelledby="delegateModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="delegateModalLabel">Delegate Approval</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/approvals/index.php" method="post">
                <input type="hidden" name="action" value="process_approval">
                <input type="hidden" name="approval_id" id="delegateApprovalId">
                <input type="hidden" name="approval_action" value="delegate">
                
                <div class="modal-body">
                    <p>You are delegating the approval of document <strong id="delegateDocumentNumber"></strong> to another user.</p>
                    
                    <div class="mb-3">
                        <label for="delegated_to" class="form-label">Delegate To</label>
                        <select class="form-select" id="delegated_to" name="delegated_to" required>
                            <option value="">Select User</option>
                            <?php foreach ($users as $user): ?>
                                <?php if ($user['id'] != $userId): ?>
                                    <option value="<?= $user['id'] ?>">
                                        <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?> (<?= htmlspecialchars($user['email']) ?>)
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="delegate_comments" class="form-label">Comments</label>
                        <textarea class="form-control" id="delegate_comments" name="comments" rows="3" required></textarea>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Delegate</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Cancel Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cancelModalLabel">Cancel Approval Process</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/approvals/index.php" method="post">
                <input type="hidden" name="action" value="cancel_approval">
                <input type="hidden" name="approval_id" id="cancelApprovalId">
                
                <div class="modal-body">
                    <p>You are cancelling the approval process for document <strong id="cancelDocumentNumber"></strong>.</p>
                    <p class="text-danger">This action cannot be undone. The document will be returned to draft status.</p>
                    
                    <div class="mb-3">
                        <label for="cancel_reason" class="form-label">Reason for Cancellation</label>
                        <textarea class="form-control" id="cancel_reason" name="reason" rows="3" required></textarea>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger">Cancel Approval</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Approve modal
        const approveModal = document.getElementById('approveModal');
        if (approveModal) {
            approveModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const approvalId = button.getAttribute('data-approval-id');
                const documentNumber = button.getAttribute('data-document-number');
                
                document.getElementById('approveApprovalId').value = approvalId;
                document.getElementById('approveDocumentNumber').textContent = documentNumber;
            });
        }
        
        // Reject modal
        const rejectModal = document.getElementById('rejectModal');
        if (rejectModal) {
            rejectModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const approvalId = button.getAttribute('data-approval-id');
                const documentNumber = button.getAttribute('data-document-number');
                
                document.getElementById('rejectApprovalId').value = approvalId;
                document.getElementById('rejectDocumentNumber').textContent = documentNumber;
            });
        }
        
        // Delegate modal
        const delegateModal = document.getElementById('delegateModal');
        if (delegateModal) {
            delegateModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const approvalId = button.getAttribute('data-approval-id');
                const documentNumber = button.getAttribute('data-document-number');
                
                document.getElementById('delegateApprovalId').value = approvalId;
                document.getElementById('delegateDocumentNumber').textContent = documentNumber;
            });
        }
        
        // Cancel modal
        const cancelModal = document.getElementById('cancelModal');
        if (cancelModal) {
            cancelModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const approvalId = button.getAttribute('data-approval-id');
                const documentNumber = button.getAttribute('data-document-number');
                
                document.getElementById('cancelApprovalId').value = approvalId;
                document.getElementById('cancelDocumentNumber').textContent = documentNumber;
            });
        }
    });
</script>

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

function formatStatus($status) {
    return ucwords(str_replace('_', ' ', $status));
}

$content = ob_get_clean();
require_once __DIR__ . '/../views/layouts/main.php';
?>

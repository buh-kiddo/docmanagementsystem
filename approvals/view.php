<?php
/**
 * Document Management System
 * View Document Approval Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../models/DocumentApproval.php';
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../models/ApprovalWorkflow.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Check if approval ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Approval ID is required'
    ];
    header('Location: /approvals/index.php');
    exit;
}

// Get approval ID
$approvalId = (int)$_GET['id'];

// Create model instances
$approvalModel = new DocumentApproval();

// Get the approval
$approval = $approvalModel->getApproval($approvalId);

// Check if approval exists
if (!$approval) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Approval not found'
    ];
    header('Location: /approvals/index.php');
    exit;
}

// Get document details
$documentModel = new Document();
$document = $documentModel->getDocument($approval['document_id']);

// Check if user has access to this document
$companyId = Auth::getCompanyId();
$userId = Auth::getUserId();
$isAdmin = Auth::isAdmin();

if ($document['company_id'] != $companyId && !$isAdmin) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'You do not have permission to access this approval'
    ];
    header('Location: /approvals/index.php');
    exit;
}

// Set page title
$pageTitle = 'Approval Process: ' . $approval['document_number'];

// Check if user can take action on this approval
$canTakeAction = false;
$currentStepIndex = $approval['current_step'] - 1; // Convert to 0-based index
$currentStep = $approval['steps'][$currentStepIndex] ?? null;

if ($approval['status'] === 'in_progress' && $currentStep) {
    if ($currentStep['approver_type'] === 'user' && $currentStep['approver_id'] == $userId) {
        $canTakeAction = true;
    } elseif ($currentStep['approver_type'] === 'role') {
        // Check if user has the required role
        $userModel = new User();
        $user = $userModel->getUserById($userId);
        
        if ($user && $user['role_id'] == $currentStep['approver_id']) {
            $canTakeAction = true;
        }
    }
}

// Get users for delegation if user can take action
$users = [];
if ($canTakeAction) {
    $userModel = new User();
    $users = $userModel->getUsersByCompany($companyId);
}

// Process actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action === 'process_approval' && isset($_POST['approval_action']) && $canTakeAction) {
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
        header('Location: /approvals/view.php?id=' . $approvalId);
        exit;
    } elseif ($action === 'cancel_approval' && $isAdmin) {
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
        header('Location: /approvals/view.php?id=' . $approvalId);
        exit;
    }
}

// Start output buffering
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-check-double me-2"></i> Approval Process: <?= htmlspecialchars($approval['document_number']) ?>
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="/approvals/index.php" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Approvals
            </a>
            <a href="/documents/view.php?id=<?= $approval['document_id'] ?>" class="btn btn-sm btn-outline-info">
                <i class="fas fa-file-alt"></i> View Document
            </a>
            <?php if ($isAdmin && $approval['status'] === 'in_progress'): ?>
                <button type="button" class="btn btn-sm btn-outline-warning" 
                        data-bs-toggle="modal" 
                        data-bs-target="#cancelModal">
                    <i class="fas fa-ban"></i> Cancel Approval
                </button>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if (isset($_SESSION['flash'])): ?>
    <div class="alert alert-<?= $_SESSION['flash']['type'] === 'error' ? 'danger' : $_SESSION['flash']['type'] ?>">
        <?= htmlspecialchars($_SESSION['flash']['message']) ?>
    </div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<!-- Approval Details -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-info-circle me-1"></i>
        Approval Details
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h5>Document Information</h5>
                <dl class="row">
                    <dt class="col-sm-4">Document Number</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($approval['document_number']) ?></dd>
                    
                    <dt class="col-sm-4">Title</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($document['title']) ?></dd>
                    
                    <dt class="col-sm-4">Document Status</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-<?= getDocumentStatusBadgeClass($document['status']) ?>">
                            <?= formatStatus($document['status']) ?>
                        </span>
                    </dd>
                </dl>
            </div>
            <div class="col-md-6">
                <h5>Approval Information</h5>
                <dl class="row">
                    <dt class="col-sm-4">Workflow</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($approval['workflow_name']) ?></dd>
                    
                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-<?= getStatusBadgeClass($approval['status']) ?>">
                            <?= formatStatus($approval['status']) ?>
                        </span>
                    </dd>
                    
                    <dt class="col-sm-4">Started By</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($approval['first_name'] . ' ' . $approval['last_name']) ?></dd>
                    
                    <dt class="col-sm-4">Started At</dt>
                    <dd class="col-sm-8"><?= date('M d, Y H:i', strtotime($approval['started_at'])) ?></dd>
                    
                    <?php if ($approval['completed_at']): ?>
                        <dt class="col-sm-4">Completed At</dt>
                        <dd class="col-sm-8"><?= date('M d, Y H:i', strtotime($approval['completed_at'])) ?></dd>
                    <?php endif; ?>
                    
                    <dt class="col-sm-4">Current Step</dt>
                    <dd class="col-sm-8">
                        <?php if ($approval['status'] === 'in_progress'): ?>
                            <span class="badge bg-primary">Step <?= $approval['current_step'] ?></span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Completed</span>
                        <?php endif; ?>
                    </dd>
                </dl>
            </div>
        </div>
    </div>
</div>

<!-- Approval Workflow Steps -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-list-ol me-1"></i>
        Workflow Steps
    </div>
    <div class="card-body">
        <div class="workflow-progress mb-4">
            <div class="progress">
                <?php 
                $totalSteps = count($approval['steps']);
                $completedSteps = $approval['status'] === 'in_progress' ? $approval['current_step'] - 1 : $totalSteps;
                $progressPercentage = $totalSteps > 0 ? ($completedSteps / $totalSteps) * 100 : 0;
                
                $progressClass = 'bg-primary';
                if ($approval['status'] === 'approved') {
                    $progressClass = 'bg-success';
                } elseif ($approval['status'] === 'rejected') {
                    $progressClass = 'bg-danger';
                } elseif ($approval['status'] === 'cancelled') {
                    $progressClass = 'bg-warning';
                }
                ?>
                <div class="progress-bar <?= $progressClass ?>" role="progressbar" style="width: <?= $progressPercentage ?>%;" 
                     aria-valuenow="<?= $progressPercentage ?>" aria-valuemin="0" aria-valuemax="100">
                    <?= $completedSteps ?> of <?= $totalSteps ?> Steps
                </div>
            </div>
        </div>
        
        <div class="workflow-steps">
            <?php foreach ($approval['steps'] as $index => $step): ?>
                <?php 
                $stepStatus = '';
                $stepStatusClass = '';
                
                if ($approval['status'] === 'in_progress') {
                    if ($index + 1 < $approval['current_step']) {
                        $stepStatus = 'Completed';
                        $stepStatusClass = 'success';
                    } elseif ($index + 1 === $approval['current_step']) {
                        $stepStatus = 'Current';
                        $stepStatusClass = 'primary';
                    } else {
                        $stepStatus = 'Pending';
                        $stepStatusClass = 'secondary';
                    }
                } elseif ($approval['status'] === 'approved') {
                    $stepStatus = 'Approved';
                    $stepStatusClass = 'success';
                } elseif ($approval['status'] === 'rejected') {
                    if ($index + 1 < $approval['current_step']) {
                        $stepStatus = 'Completed';
                        $stepStatusClass = 'success';
                    } elseif ($index + 1 === $approval['current_step']) {
                        $stepStatus = 'Rejected';
                        $stepStatusClass = 'danger';
                    } else {
                        $stepStatus = 'Skipped';
                        $stepStatusClass = 'secondary';
                    }
                } elseif ($approval['status'] === 'cancelled') {
                    if ($index + 1 < $approval['current_step']) {
                        $stepStatus = 'Completed';
                        $stepStatusClass = 'success';
                    } else {
                        $stepStatus = 'Cancelled';
                        $stepStatusClass = 'warning';
                    }
                }
                ?>
                <div class="workflow-step">
                    <div class="step-number <?= $stepStatusClass ?>">
                        <?= $index + 1 ?>
                    </div>
                    <div class="step-content">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5><?= htmlspecialchars($step['name']) ?></h5>
                            <span class="badge bg-<?= $stepStatusClass ?>"><?= $stepStatus ?></span>
                        </div>
                        <div class="step-approver mb-2">
                            <span class="badge bg-<?= getApproverBadgeClass($step['approver_type']) ?>">
                                <?= ucfirst($step['approver_type']) ?>
                            </span>
                            <?= htmlspecialchars($step['approver_name']) ?>
                            <?php if (!$step['is_required']): ?>
                                <span class="badge bg-secondary ms-2">Optional</span>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($step['description'])): ?>
                            <div class="step-description text-muted">
                                <?= htmlspecialchars($step['description']) ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php
                        // Find actions for this step
                        $stepActions = array_filter($approval['actions'], function($action) use ($step) {
                            return $action['workflow_step_id'] == $step['id'];
                        });
                        
                        if (!empty($stepActions)):
                        ?>
                            <div class="step-actions mt-2">
                                <h6>Actions:</h6>
                                <?php foreach ($stepActions as $action): ?>
                                    <div class="action-item">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <span class="badge bg-<?= getActionBadgeClass($action['action']) ?>">
                                                    <?= ucfirst($action['action']) ?>
                                                </span>
                                                by <?= htmlspecialchars($action['first_name'] . ' ' . $action['last_name']) ?>
                                                <?php if ($action['action'] === 'delegate'): ?>
                                                    to <?= htmlspecialchars($action['delegate_first_name'] . ' ' . $action['delegate_last_name']) ?>
                                                <?php endif; ?>
                                            </div>
                                            <small class="text-muted"><?= date('M d, Y H:i', strtotime($action['action_date'])) ?></small>
                                        </div>
                                        <?php if (!empty($action['comments'])): ?>
                                            <div class="action-comments mt-1">
                                                <small class="text-muted"><?= nl2br(htmlspecialchars($action['comments'])) ?></small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <?php if ($canTakeAction && $approval['status'] === 'in_progress'): ?>
            <div class="approval-actions mt-4">
                <h5>Take Action</h5>
                <p>You are the approver for the current step. Please take one of the following actions:</p>
                
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-success" 
                            data-bs-toggle="modal" 
                            data-bs-target="#approveModal">
                        <i class="fas fa-check"></i> Approve
                    </button>
                    <button type="button" class="btn btn-danger" 
                            data-bs-toggle="modal" 
                            data-bs-target="#rejectModal">
                        <i class="fas fa-times"></i> Reject
                    </button>
                    <button type="button" class="btn btn-secondary" 
                            data-bs-toggle="modal" 
                            data-bs-target="#delegateModal">
                        <i class="fas fa-user-friends"></i> Delegate
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if ($canTakeAction && $approval['status'] === 'in_progress'): ?>
<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="approveModalLabel">Approve Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/approvals/view.php?id=<?= $approvalId ?>" method="post">
                <input type="hidden" name="action" value="process_approval">
                <input type="hidden" name="approval_action" value="approve">
                
                <div class="modal-body">
                    <p>You are approving document <strong><?= htmlspecialchars($approval['document_number']) ?></strong>.</p>
                    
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
            <form action="/approvals/view.php?id=<?= $approvalId ?>" method="post">
                <input type="hidden" name="action" value="process_approval">
                <input type="hidden" name="approval_action" value="reject">
                
                <div class="modal-body">
                    <p>You are rejecting document <strong><?= htmlspecialchars($approval['document_number']) ?></strong>.</p>
                    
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
            <form action="/approvals/view.php?id=<?= $approvalId ?>" method="post">
                <input type="hidden" name="action" value="process_approval">
                <input type="hidden" name="approval_action" value="delegate">
                
                <div class="modal-body">
                    <p>You are delegating the approval of document <strong><?= htmlspecialchars($approval['document_number']) ?></strong> to another user.</p>
                    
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
<?php endif; ?>

<?php if ($isAdmin && $approval['status'] === 'in_progress'): ?>
<!-- Cancel Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cancelModalLabel">Cancel Approval Process</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/approvals/view.php?id=<?= $approvalId ?>" method="post">
                <input type="hidden" name="action" value="cancel_approval">
                
                <div class="modal-body">
                    <p>You are cancelling the approval process for document <strong><?= htmlspecialchars($approval['document_number']) ?></strong>.</p>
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
<?php endif; ?>

<style>
    .workflow-steps {
        margin-top: 30px;
    }
    
    .workflow-step {
        display: flex;
        margin-bottom: 20px;
        position: relative;
    }
    
    .workflow-step:not(:last-child)::after {
        content: '';
        position: absolute;
        top: 30px;
        left: 15px;
        height: calc(100% - 10px);
        width: 2px;
        background-color: #dee2e6;
    }
    
    .step-number {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background-color: #6c757d;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-right: 15px;
        z-index: 1;
    }
    
    .step-number.success {
        background-color: #28a745;
    }
    
    .step-number.primary {
        background-color: #007bff;
    }
    
    .step-number.danger {
        background-color: #dc3545;
    }
    
    .step-number.warning {
        background-color: #ffc107;
        color: #212529;
    }
    
    .step-content {
        flex: 1;
        background-color: #f8f9fa;
        border-radius: 5px;
        padding: 15px;
        border: 1px solid #dee2e6;
    }
    
    .action-item {
        background-color: #ffffff;
        border-radius: 5px;
        padding: 10px;
        margin-top: 10px;
        border: 1px solid #dee2e6;
    }
</style>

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

function getDocumentStatusBadgeClass($status) {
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

function getApproverBadgeClass($approverType) {
    switch ($approverType) {
        case 'user':
            return 'primary';
        case 'role':
            return 'info';
        case 'department':
            return 'success';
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

$content = ob_get_clean();
require_once __DIR__ . '/../views/layouts/main.php';
?>

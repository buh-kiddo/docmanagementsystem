<?php
/**
 * Document Management System
 * View Approval Workflow Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../models/ApprovalWorkflow.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Check if workflow ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Workflow ID is required'
    ];
    header('Location: /workflows/index.php');
    exit;
}

// Get workflow ID
$workflowId = (int)$_GET['id'];

// Create model instances
$workflowModel = new ApprovalWorkflow();

// Get the workflow
$workflow = $workflowModel->getWorkflow($workflowId);

// Check if workflow exists
if (!$workflow) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Workflow not found'
    ];
    header('Location: /workflows/index.php');
    exit;
}

// Get company ID
$companyId = Auth::getCompanyId();

// Check if user has access to this workflow
if ($workflow['company_id'] != $companyId && !Auth::isAdmin()) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'You do not have permission to access this workflow'
    ];
    header('Location: /workflows/index.php');
    exit;
}

// Get workflow steps
$steps = $workflowModel->getWorkflowSteps($workflowId);

// Set page title
$pageTitle = 'Workflow: ' . $workflow['name'];

// Start output buffering
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-sitemap me-2"></i> <?= htmlspecialchars($workflow['name']) ?>
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="/workflows/index.php" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Workflows
            </a>
            <?php if (Auth::isAdmin()): ?>
                <a href="/workflows/edit.php?id=<?= $workflowId ?>" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-edit"></i> Edit Workflow
                </a>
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

<!-- Workflow Details -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-info-circle me-1"></i>
        Workflow Details
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h5>Basic Information</h5>
                <dl class="row">
                    <dt class="col-sm-4">Name</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($workflow['name']) ?></dd>
                    
                    <dt class="col-sm-4">Description</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($workflow['description']) ?></dd>
                    
                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-<?= $workflow['is_active'] ? 'success' : 'secondary' ?>">
                            <?= $workflow['is_active'] ? 'Active' : 'Inactive' ?>
                        </span>
                    </dd>
                </dl>
            </div>
            <div class="col-md-6">
                <h5>Metadata</h5>
                <dl class="row">
                    <dt class="col-sm-4">Created By</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($workflow['first_name'] . ' ' . $workflow['last_name']) ?></dd>
                    
                    <dt class="col-sm-4">Created At</dt>
                    <dd class="col-sm-8"><?= date('M d, Y H:i', strtotime($workflow['created_at'])) ?></dd>
                    
                    <dt class="col-sm-4">Last Updated</dt>
                    <dd class="col-sm-8"><?= date('M d, Y H:i', strtotime($workflow['updated_at'])) ?></dd>
                    
                    <dt class="col-sm-4">Number of Steps</dt>
                    <dd class="col-sm-8"><?= count($steps) ?></dd>
                </dl>
            </div>
        </div>
    </div>
</div>

<!-- Workflow Steps -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-list-ol me-1"></i>
        Workflow Steps
    </div>
    <div class="card-body">
        <?php if (empty($steps)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> No steps found for this workflow.
            </div>
        <?php else: ?>
            <div class="workflow-diagram mb-4">
                <div class="d-flex flex-nowrap overflow-auto">
                    <?php foreach ($steps as $index => $step): ?>
                        <div class="workflow-step-box <?= $step['is_required'] ? 'required' : 'optional' ?>">
                            <div class="step-number"><?= $step['step_order'] ?></div>
                            <div class="step-content">
                                <h6><?= htmlspecialchars($step['name']) ?></h6>
                                <div class="step-approver">
                                    <span class="badge bg-<?= getApproverBadgeClass($step['approver_type']) ?>">
                                        <?= ucfirst($step['approver_type']) ?>
                                    </span>
                                    <?= htmlspecialchars($step['approver_name']) ?>
                                </div>
                                <?php if (!empty($step['description'])): ?>
                                    <div class="step-description small text-muted">
                                        <?= htmlspecialchars($step['description']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <?php if ($index < count($steps) - 1): ?>
                            <div class="workflow-step-arrow">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Approver</th>
                            <th>Required</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($steps as $step): ?>
                            <tr>
                                <td>
                                    <span class="badge bg-secondary"><?= $step['step_order'] ?></span>
                                </td>
                                <td><?= htmlspecialchars($step['name']) ?></td>
                                <td><?= htmlspecialchars($step['description']) ?></td>
                                <td>
                                    <span class="badge bg-<?= getApproverBadgeClass($step['approver_type']) ?>">
                                        <?= ucfirst($step['approver_type']) ?>
                                    </span>
                                    <?= htmlspecialchars($step['approver_name']) ?>
                                </td>
                                <td>
                                    <?php if ($step['is_required']): ?>
                                        <span class="badge bg-success">Required</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Optional</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .workflow-diagram {
        padding: 20px 0;
    }
    
    .workflow-step-box {
        min-width: 200px;
        max-width: 250px;
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 15px;
        margin: 0 10px;
        position: relative;
        background-color: #f8f9fa;
    }
    
    .workflow-step-box.required {
        border-left: 5px solid #28a745;
    }
    
    .workflow-step-box.optional {
        border-left: 5px solid #6c757d;
    }
    
    .step-number {
        position: absolute;
        top: -10px;
        left: -10px;
        width: 25px;
        height: 25px;
        background-color: #007bff;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }
    
    .workflow-step-arrow {
        display: flex;
        align-items: center;
        color: #6c757d;
        padding: 0 5px;
    }
    
    .step-approver {
        margin-top: 5px;
    }
    
    .step-description {
        margin-top: 10px;
        font-size: 0.9em;
    }
</style>

<?php
// Helper function to get badge class for approver type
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

$content = ob_get_clean();
require_once __DIR__ . '/../views/layouts/main.php';
?>

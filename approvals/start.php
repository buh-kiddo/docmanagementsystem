<?php
/**
 * Document Management System
 * Start Document Approval Controller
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

// Check if document ID is provided
if (!isset($_GET['document_id']) || empty($_GET['document_id'])) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Document ID is required'
    ];
    header('Location: /documents/index.php');
    exit;
}

// Get document ID
$documentId = (int)$_GET['document_id'];

// Create model instances
$documentModel = new Document();
$workflowModel = new ApprovalWorkflow();
$approvalModel = new DocumentApproval();

// Get the document
$document = $documentModel->getDocument($documentId);

// Check if document exists
if (!$document) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Document not found'
    ];
    header('Location: /documents/index.php');
    exit;
}

// Check if user has access to this document
$companyId = Auth::getCompanyId();
$userId = Auth::getUserId();
$isAdmin = Auth::isAdmin();

if ($document['company_id'] != $companyId && !$isAdmin) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'You do not have permission to access this document'
    ];
    header('Location: /documents/index.php');
    exit;
}

// Check if document is already in an approval process
$existingApproval = $approvalModel->getActiveApprovalByDocument($documentId);
if ($existingApproval) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'This document is already in an approval process'
    ];
    header('Location: /documents/view.php?id=' . $documentId);
    exit;
}

// Get available workflows for the company
$workflows = $workflowModel->getWorkflowsByCompany($companyId);

// Set page title
$pageTitle = 'Start Approval Process: ' . $document['document_number'];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['workflow_id'])) {
    $workflowId = (int)$_POST['workflow_id'];
    
    // Validate workflow
    $workflow = $workflowModel->getWorkflow($workflowId);
    if (!$workflow || $workflow['company_id'] != $companyId) {
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Invalid workflow selected'
        ];
    } else {
        // Start the approval process
        $result = $approvalModel->startApproval($documentId, $workflowId, $userId);
        
        if ($result) {
            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Approval process started successfully'
            ];
            header('Location: /documents/view.php?id=' . $documentId);
            exit;
        } else {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Failed to start approval process. Please try again.'
            ];
        }
    }
}

// Start output buffering
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-check-double me-2"></i> Start Approval Process
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="/documents/view.php?id=<?= $documentId ?>" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Document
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

<!-- Document Information -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-file-alt me-1"></i>
        Document Information
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <dl class="row">
                    <dt class="col-sm-4">Document Number</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($document['document_number']) ?></dd>
                    
                    <dt class="col-sm-4">Title</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($document['title']) ?></dd>
                    
                    <dt class="col-sm-4">Type</dt>
                    <dd class="col-sm-8"><?= isset($document['document_type']) ? htmlspecialchars($document['document_type']) : htmlspecialchars($document['document_type_name'] ?? 'Unknown') ?></dd>
                </dl>
            </div>
            <div class="col-md-6">
                <dl class="row">
                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-<?= getDocumentStatusBadgeClass($document['status']) ?>">
                            <?= formatStatus($document['status']) ?>
                        </span>
                    </dd>
                    
                    <dt class="col-sm-4">Created By</dt>
                    <dd class="col-sm-8"><?= isset($document['created_by_name']) ? htmlspecialchars($document['created_by_name']) : htmlspecialchars($document['first_name'] . ' ' . $document['last_name'] ?? 'Unknown') ?></dd>
                    
                    <dt class="col-sm-4">Created At</dt>
                    <dd class="col-sm-8"><?= date('M d, Y H:i', strtotime($document['created_at'])) ?></dd>
                </dl>
            </div>
        </div>
    </div>
</div>

<?php if (empty($workflows)): ?>
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle me-2"></i> No approval workflows found for your company. Please create a workflow first.
        <div class="mt-2">
            <a href="/workflows/create.php" class="btn btn-sm btn-primary">
                <i class="fas fa-plus"></i> Create Workflow
            </a>
        </div>
    </div>
<?php else: ?>
    <!-- Select Workflow -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-list-ol me-1"></i>
            Select Approval Workflow
        </div>
        <div class="card-body">
            <form action="/approvals/start.php?document_id=<?= $documentId ?>" method="post">
                <div class="mb-3">
                    <label for="workflow_id" class="form-label">Approval Workflow</label>
                    <select class="form-select" id="workflow_id" name="workflow_id" required>
                        <option value="">Select a workflow</option>
                        <?php foreach ($workflows as $workflow): ?>
                            <option value="<?= $workflow['id'] ?>">
                                <?= htmlspecialchars($workflow['name']) ?> 
                                (<?= $workflow['step_count'] ?> steps)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div id="workflow-preview" class="mt-4 d-none">
                    <h5>Workflow Preview</h5>
                    <div id="workflow-steps" class="workflow-steps">
                        <!-- Steps will be loaded here via AJAX -->
                        <div class="text-center py-3">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info mt-4">
                    <i class="fas fa-info-circle me-2"></i> Starting an approval process will change the document status to "Pending Approval" and notify the approvers.
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-play-circle"></i> Start Approval Process
                    </button>
                    <a href="/documents/view.php?id=<?= $documentId ?>" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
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
    
    .step-content {
        flex: 1;
        background-color: #f8f9fa;
        border-radius: 5px;
        padding: 15px;
        border: 1px solid #dee2e6;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const workflowSelect = document.getElementById('workflow_id');
        const workflowPreview = document.getElementById('workflow-preview');
        const workflowSteps = document.getElementById('workflow-steps');
        
        workflowSelect.addEventListener('change', function() {
            const workflowId = this.value;
            
            if (workflowId) {
                workflowPreview.classList.remove('d-none');
                
                // Fetch workflow steps via AJAX
                fetch(`/api/workflows/steps.php?workflow_id=${workflowId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.steps.length > 0) {
                            let stepsHtml = '';
                            
                            data.steps.forEach((step, index) => {
                                stepsHtml += `
                                    <div class="workflow-step">
                                        <div class="step-number">${index + 1}</div>
                                        <div class="step-content">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h5>${step.name}</h5>
                                                ${!step.is_required ? '<span class="badge bg-secondary">Optional</span>' : ''}
                                            </div>
                                            <div class="step-approver mb-2">
                                                <span class="badge bg-${getApproverBadgeClass(step.approver_type)}">
                                                    ${step.approver_type.charAt(0).toUpperCase() + step.approver_type.slice(1)}
                                                </span>
                                                ${step.approver_name}
                                            </div>
                                            ${step.description ? `<div class="step-description text-muted">${step.description}</div>` : ''}
                                        </div>
                                    </div>
                                `;
                            });
                            
                            workflowSteps.innerHTML = stepsHtml;
                        } else {
                            workflowSteps.innerHTML = '<div class="alert alert-warning">No steps found for this workflow.</div>';
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching workflow steps:', error);
                        workflowSteps.innerHTML = '<div class="alert alert-danger">Error loading workflow steps. Please try again.</div>';
                    });
            } else {
                workflowPreview.classList.add('d-none');
            }
        });
        
        // Helper function for badge classes
        function getApproverBadgeClass(approverType) {
            switch (approverType) {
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
    });
</script>

<?php
// Helper functions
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

function formatStatus($status) {
    return ucwords(str_replace('_', ' ', $status));
}

$content = ob_get_clean();
require_once __DIR__ . '/../views/layouts/main.php';
?>

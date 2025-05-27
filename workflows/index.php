<?php
/**
 * Document Management System
 * Approval Workflows Index Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../models/ApprovalWorkflow.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Check if user has admin privileges
if (!Auth::isAdmin()) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'You do not have permission to access this page'
    ];
    header('Location: /Document_Management_System/dashboard.php');
    exit;
}

// Set page title
$pageTitle = 'Approval Workflows';

// Create model instance
$workflowModel = new ApprovalWorkflow();

// Get company ID
$companyId = Auth::getCompanyId();

// Get all workflows for the company
$workflows = $workflowModel->getWorkflowsByCompany($companyId);

// Process actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action === 'delete' && isset($_POST['workflow_id'])) {
        $workflowId = (int)$_POST['workflow_id'];
        
        // Delete the workflow
        $result = $workflowModel->deleteWorkflow($workflowId);
        
        if ($result) {
            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Workflow deleted successfully'
            ];
        } else {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Failed to delete workflow. It may be in use by one or more documents.'
            ];
        }
        
        // Redirect to refresh the page
        header('Location: /Document_Management_System/workflows/index.php');
        exit;
    } elseif ($action === 'toggle_status' && isset($_POST['workflow_id'])) {
        $workflowId = (int)$_POST['workflow_id'];
        $isActive = isset($_POST['is_active']) ? (bool)$_POST['is_active'] : false;
        
        // Get the workflow
        $workflow = $workflowModel->getWorkflow($workflowId);
        
        if ($workflow) {
            // Update the workflow status
            $result = $workflowModel->updateWorkflow(
                $workflowId,
                $workflow['name'],
                $workflow['description'],
                $isActive
            );
            
            if ($result) {
                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'Workflow status updated successfully'
                ];
            } else {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Failed to update workflow status'
                ];
            }
        } else {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Workflow not found'
            ];
        }
        
        // Redirect to refresh the page
        header('Location: /Document_Management_System/workflows/index.php');
        exit;
    }
}

// Start output buffering
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-sitemap me-2"></i> Approval Workflows
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="/Document_Management_System/workflows/create.php" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-plus"></i> Create Workflow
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

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-sitemap me-1"></i>
        Approval Workflows
    </div>
    <div class="card-body">
        <?php if (empty($workflows)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> No approval workflows found. Create a workflow to get started.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Steps</th>
                            <th>Created By</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($workflows as $workflow): ?>
                            <tr>
                                <td><?= htmlspecialchars($workflow['name']) ?></td>
                                <td><?= htmlspecialchars($workflow['description']) ?></td>
                                <td><?= $workflow['step_count'] ?></td>
                                <td><?= htmlspecialchars($workflow['first_name'] . ' ' . $workflow['last_name']) ?></td>
                                <td>
                                    <form action="/Document_Management_System/workflows/index.php" method="post" class="d-inline">
                                        <input type="hidden" name="action" value="toggle_status">
                                        <input type="hidden" name="workflow_id" value="<?= $workflow['id'] ?>">
                                        <input type="hidden" name="is_active" value="<?= $workflow['is_active'] ? '0' : '1' ?>">
                                        <button type="submit" class="btn btn-sm btn-<?= $workflow['is_active'] ? 'success' : 'secondary' ?>">
                                            <?= $workflow['is_active'] ? 'Active' : 'Inactive' ?>
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="/Document_Management_System/workflows/view.php?id=<?= $workflow['id'] ?>" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="/Document_Management_System/workflows/edit.php?id=<?= $workflow['id'] ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#deleteWorkflowModal" 
                                                data-workflow-id="<?= $workflow['id'] ?>"
                                                data-workflow-name="<?= htmlspecialchars($workflow['name']) ?>">
                                            <i class="fas fa-trash"></i> Delete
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

<!-- Delete Workflow Modal -->
<div class="modal fade" id="deleteWorkflowModal" tabindex="-1" aria-labelledby="deleteWorkflowModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteWorkflowModalLabel">Delete Workflow</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the workflow <strong id="workflowName"></strong>?</p>
                <p class="text-danger">This action cannot be undone. If the workflow is in use by any documents, it cannot be deleted.</p>
            </div>
            <div class="modal-footer">
                <form action="/Document_Management_System/workflows/index.php" method="post">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="workflow_id" id="workflowIdInput">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Set workflow ID and name in delete modal
        const deleteWorkflowModal = document.getElementById('deleteWorkflowModal');
        if (deleteWorkflowModal) {
            deleteWorkflowModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const workflowId = button.getAttribute('data-workflow-id');
                const workflowName = button.getAttribute('data-workflow-name');
                
                const workflowIdInput = document.getElementById('workflowIdInput');
                const workflowNameElement = document.getElementById('workflowName');
                
                workflowIdInput.value = workflowId;
                workflowNameElement.textContent = workflowName;
            });
        }
    });
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../views/layouts/main.php';
?>

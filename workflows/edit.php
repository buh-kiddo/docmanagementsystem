<?php
/**
 * Document Management System
 * Edit Approval Workflow Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../models/ApprovalWorkflow.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Role.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Check if user has admin privileges
if (!Auth::isAdmin()) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'You do not have permission to access this page'
    ];
    header('Location: /dashboard.php');
    exit;
}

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
$userModel = new User();
$roleModel = new Role();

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
if ($workflow['company_id'] != $companyId) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'You do not have permission to access this workflow'
    ];
    header('Location: /workflows/index.php');
    exit;
}

// Get workflow steps
$steps = $workflowModel->getWorkflowSteps($workflowId);

// Get users for the company (for approver selection)
$users = $userModel->getUsersByCompany($companyId);

// Get roles for the company
$roles = $roleModel->getRoles();

// Set page title
$pageTitle = 'Edit Workflow: ' . $workflow['name'];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_workflow') {
        // Update workflow details
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $isActive = isset($_POST['is_active']) ? (bool)$_POST['is_active'] : false;
        
        // Validate form data
        $errors = [];
        
        if (empty($name)) {
            $errors[] = 'Workflow name is required';
        }
        
        // If no errors, update the workflow
        if (empty($errors)) {
            $result = $workflowModel->updateWorkflow($workflowId, $name, $description, $isActive);
            
            if ($result) {
                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'Workflow updated successfully'
                ];
                
                // Redirect to refresh the page
                header('Location: /workflows/edit.php?id=' . $workflowId);
                exit;
            } else {
                $errors[] = 'Failed to update workflow. Please try again.';
            }
        }
    } elseif ($action === 'add_step') {
        // Add a new step
        $stepName = $_POST['step_name'] ?? '';
        $stepDescription = $_POST['step_description'] ?? '';
        $approverType = $_POST['approver_type'] ?? '';
        $approverId = (int)($_POST['approver_id'] ?? 0);
        $isRequired = isset($_POST['is_required']) ? (bool)$_POST['is_required'] : true;
        
        // Validate form data
        $errors = [];
        
        if (empty($stepName)) {
            $errors[] = 'Step name is required';
        }
        
        if (empty($approverType)) {
            $errors[] = 'Approver type is required';
        }
        
        if ($approverId <= 0) {
            $errors[] = 'Approver is required';
        }
        
        // If no errors, add the step
        if (empty($errors)) {
            $result = $workflowModel->addWorkflowStep(
                $workflowId,
                $stepName,
                $stepDescription,
                $approverType,
                $approverId,
                $isRequired
            );
            
            if ($result) {
                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'Step added successfully'
                ];
                
                // Redirect to refresh the page
                header('Location: /workflows/edit.php?id=' . $workflowId);
                exit;
            } else {
                $errors[] = 'Failed to add step. Please try again.';
            }
        }
    } elseif ($action === 'delete_step' && isset($_POST['step_id'])) {
        // Delete a step
        $stepId = (int)$_POST['step_id'];
        
        $result = $workflowModel->deleteWorkflowStep($stepId);
        
        if ($result) {
            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Step deleted successfully'
            ];
        } else {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Failed to delete step. Please try again.'
            ];
        }
        
        // Redirect to refresh the page
        header('Location: /workflows/edit.php?id=' . $workflowId);
        exit;
    } elseif ($action === 'reorder_steps' && isset($_POST['step_order'])) {
        // Reorder steps
        $stepOrder = json_decode($_POST['step_order'], true);
        
        if (is_array($stepOrder)) {
            $result = $workflowModel->reorderWorkflowSteps($workflowId, $stepOrder);
            
            if ($result) {
                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'Steps reordered successfully'
                ];
            } else {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Failed to reorder steps. Please try again.'
                ];
            }
        } else {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Invalid step order data'
            ];
        }
        
        // Redirect to refresh the page
        header('Location: /workflows/edit.php?id=' . $workflowId);
        exit;
    }
}

// Start output buffering
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-sitemap me-2"></i> Edit Workflow: <?= htmlspecialchars($workflow['name']) ?>
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="/workflows/index.php" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Workflows
            </a>
            <a href="/workflows/view.php?id=<?= $workflowId ?>" class="btn btn-sm btn-outline-info">
                <i class="fas fa-eye"></i> View Workflow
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

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Workflow Details -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-sitemap me-1"></i>
        Workflow Details
    </div>
    <div class="card-body">
        <form action="/workflows/edit.php?id=<?= $workflowId ?>" method="post">
            <input type="hidden" name="action" value="update_workflow">
            
            <div class="mb-3">
                <label for="name" class="form-label">Workflow Name</label>
                <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($workflow['name']) ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($workflow['description']) ?></textarea>
            </div>
            
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" <?= $workflow['is_active'] ? 'checked' : '' ?>>
                <label class="form-check-label" for="is_active">Active</label>
                <div class="form-text">Inactive workflows cannot be used for document approvals.</div>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="submit" class="btn btn-primary">Update Workflow</button>
            </div>
        </form>
    </div>
</div>

<!-- Workflow Steps -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-list-ol me-1"></i>
            Workflow Steps
        </div>
        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addStepModal">
            <i class="fas fa-plus"></i> Add Step
        </button>
    </div>
    <div class="card-body">
        <?php if (empty($steps)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> No steps found for this workflow. Add steps to define the approval process.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Approver</th>
                            <th>Required</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="workflow-steps">
                        <?php foreach ($steps as $step): ?>
                            <tr data-step-id="<?= $step['id'] ?>">
                                <td>
                                    <span class="badge bg-secondary"><?= $step['step_order'] ?></span>
                                    <i class="fas fa-arrows-alt ms-2 handle" style="cursor: move;"></i>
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
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-outline-primary edit-step-btn" 
                                                data-step-id="<?= $step['id'] ?>"
                                                data-step-name="<?= htmlspecialchars($step['name']) ?>"
                                                data-step-description="<?= htmlspecialchars($step['description']) ?>"
                                                data-approver-type="<?= $step['approver_type'] ?>"
                                                data-approver-id="<?= $step['approver_id'] ?>"
                                                data-is-required="<?= $step['is_required'] ? '1' : '0' ?>">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#deleteStepModal" 
                                                data-step-id="<?= $step['id'] ?>"
                                                data-step-name="<?= htmlspecialchars($step['name']) ?>">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Form for reordering steps -->
            <form id="reorderForm" action="/workflows/edit.php?id=<?= $workflowId ?>" method="post" class="d-none">
                <input type="hidden" name="action" value="reorder_steps">
                <input type="hidden" name="step_order" id="stepOrderInput">
            </form>
        <?php endif; ?>
    </div>
</div>

<!-- Add Step Modal -->
<div class="modal fade" id="addStepModal" tabindex="-1" aria-labelledby="addStepModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addStepModalLabel">Add Workflow Step</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/workflows/edit.php?id=<?= $workflowId ?>" method="post">
                <input type="hidden" name="action" value="add_step">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="step_name" class="form-label">Step Name</label>
                        <input type="text" class="form-control" id="step_name" name="step_name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="step_description" class="form-label">Description</label>
                        <textarea class="form-control" id="step_description" name="step_description" rows="2"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="approver_type" class="form-label">Approver Type</label>
                        <select class="form-select" id="approver_type" name="approver_type" required>
                            <option value="">Select Approver Type</option>
                            <option value="user">Specific User</option>
                            <option value="role">Role</option>
                        </select>
                    </div>
                    
                    <div class="mb-3 approver-select user-approver d-none">
                        <label for="user_approver_id" class="form-label">Select User</label>
                        <select class="form-select" id="user_approver_id" name="approver_id">
                            <option value="">Select User</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?= $user['id'] ?>">
                                    <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?> (<?= htmlspecialchars($user['email']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3 approver-select role-approver d-none">
                        <label for="role_approver_id" class="form-label">Select Role</label>
                        <select class="form-select" id="role_approver_id" name="approver_id">
                            <option value="">Select Role</option>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= $role['id'] ?>">
                                    <?= htmlspecialchars($role['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="is_required" name="is_required" value="1" checked>
                        <label class="form-check-label" for="is_required">Required</label>
                        <div class="form-text">If checked, this step must be completed for the approval process to proceed.</div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Step</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Step Modal -->
<div class="modal fade" id="editStepModal" tabindex="-1" aria-labelledby="editStepModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editStepModalLabel">Edit Workflow Step</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/workflows/edit.php?id=<?= $workflowId ?>" method="post">
                <input type="hidden" name="action" value="edit_step">
                <input type="hidden" name="step_id" id="edit_step_id">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_step_name" class="form-label">Step Name</label>
                        <input type="text" class="form-control" id="edit_step_name" name="step_name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_step_description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_step_description" name="step_description" rows="2"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_approver_type" class="form-label">Approver Type</label>
                        <select class="form-select" id="edit_approver_type" name="approver_type" required>
                            <option value="">Select Approver Type</option>
                            <option value="user">Specific User</option>
                            <option value="role">Role</option>
                        </select>
                    </div>
                    
                    <div class="mb-3 edit-approver-select edit-user-approver d-none">
                        <label for="edit_user_approver_id" class="form-label">Select User</label>
                        <select class="form-select" id="edit_user_approver_id" name="approver_id">
                            <option value="">Select User</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?= $user['id'] ?>">
                                    <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?> (<?= htmlspecialchars($user['email']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3 edit-approver-select edit-role-approver d-none">
                        <label for="edit_role_approver_id" class="form-label">Select Role</label>
                        <select class="form-select" id="edit_role_approver_id" name="approver_id">
                            <option value="">Select Role</option>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= $role['id'] ?>">
                                    <?= htmlspecialchars($role['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="edit_is_required" name="is_required" value="1">
                        <label class="form-check-label" for="edit_is_required">Required</label>
                        <div class="form-text">If checked, this step must be completed for the approval process to proceed.</div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Step</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Step Modal -->
<div class="modal fade" id="deleteStepModal" tabindex="-1" aria-labelledby="deleteStepModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteStepModalLabel">Delete Step</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the step <strong id="stepName"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <form action="/workflows/edit.php?id=<?= $workflowId ?>" method="post">
                    <input type="hidden" name="action" value="delete_step">
                    <input type="hidden" name="step_id" id="deleteStepId">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.14.0/Sortable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Approver type selection in Add Step modal
        const approverTypeSelect = document.getElementById('approver_type');
        const userApproverSelect = document.querySelector('.user-approver');
        const roleApproverSelect = document.querySelector('.role-approver');
        
        approverTypeSelect.addEventListener('change', function() {
            const approverType = this.value;
            
            // Hide all approver selects
            document.querySelectorAll('.approver-select').forEach(select => {
                select.classList.add('d-none');
            });
            
            // Show the appropriate approver select
            if (approverType === 'user') {
                userApproverSelect.classList.remove('d-none');
                document.getElementById('user_approver_id').setAttribute('required', 'required');
                document.getElementById('role_approver_id').removeAttribute('required');
            } else if (approverType === 'role') {
                roleApproverSelect.classList.remove('d-none');
                document.getElementById('role_approver_id').setAttribute('required', 'required');
                document.getElementById('user_approver_id').removeAttribute('required');
            }
        });
        
        // Approver type selection in Edit Step modal
        const editApproverTypeSelect = document.getElementById('edit_approver_type');
        const editUserApproverSelect = document.querySelector('.edit-user-approver');
        const editRoleApproverSelect = document.querySelector('.edit-role-approver');
        
        editApproverTypeSelect.addEventListener('change', function() {
            const approverType = this.value;
            
            // Hide all approver selects
            document.querySelectorAll('.edit-approver-select').forEach(select => {
                select.classList.add('d-none');
            });
            
            // Show the appropriate approver select
            if (approverType === 'user') {
                editUserApproverSelect.classList.remove('d-none');
                document.getElementById('edit_user_approver_id').setAttribute('required', 'required');
                document.getElementById('edit_role_approver_id').removeAttribute('required');
            } else if (approverType === 'role') {
                editRoleApproverSelect.classList.remove('d-none');
                document.getElementById('edit_role_approver_id').setAttribute('required', 'required');
                document.getElementById('edit_user_approver_id').removeAttribute('required');
            }
        });
        
        // Edit step button click
        const editStepButtons = document.querySelectorAll('.edit-step-btn');
        const editStepModal = new bootstrap.Modal(document.getElementById('editStepModal'));
        
        editStepButtons.forEach(button => {
            button.addEventListener('click', function() {
                const stepId = this.getAttribute('data-step-id');
                const stepName = this.getAttribute('data-step-name');
                const stepDescription = this.getAttribute('data-step-description');
                const approverType = this.getAttribute('data-approver-type');
                const approverId = this.getAttribute('data-approver-id');
                const isRequired = this.getAttribute('data-is-required') === '1';
                
                // Set form values
                document.getElementById('edit_step_id').value = stepId;
                document.getElementById('edit_step_name').value = stepName;
                document.getElementById('edit_step_description').value = stepDescription;
                document.getElementById('edit_approver_type').value = approverType;
                document.getElementById('edit_is_required').checked = isRequired;
                
                // Show the appropriate approver select
                document.querySelectorAll('.edit-approver-select').forEach(select => {
                    select.classList.add('d-none');
                });
                
                if (approverType === 'user') {
                    editUserApproverSelect.classList.remove('d-none');
                    document.getElementById('edit_user_approver_id').value = approverId;
                } else if (approverType === 'role') {
                    editRoleApproverSelect.classList.remove('d-none');
                    document.getElementById('edit_role_approver_id').value = approverId;
                }
                
                // Show the modal
                editStepModal.show();
            });
        });
        
        // Delete step modal
        const deleteStepModal = document.getElementById('deleteStepModal');
        if (deleteStepModal) {
            deleteStepModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const stepId = button.getAttribute('data-step-id');
                const stepName = button.getAttribute('data-step-name');
                
                const stepIdInput = document.getElementById('deleteStepId');
                const stepNameElement = document.getElementById('stepName');
                
                stepIdInput.value = stepId;
                stepNameElement.textContent = stepName;
            });
        }
        
        // Sortable for reordering steps
        const workflowSteps = document.getElementById('workflow-steps');
        if (workflowSteps) {
            const sortable = new Sortable(workflowSteps, {
                handle: '.handle',
                animation: 150,
                onEnd: function() {
                    // Get the new order of steps
                    const steps = workflowSteps.querySelectorAll('tr');
                    const stepOrder = Array.from(steps).map(step => step.getAttribute('data-step-id'));
                    
                    // Update the step order input
                    document.getElementById('stepOrderInput').value = JSON.stringify(stepOrder);
                    
                    // Submit the form
                    document.getElementById('reorderForm').submit();
                }
            });
        }
    });
</script>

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

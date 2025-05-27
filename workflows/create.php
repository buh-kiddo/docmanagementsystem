<?php
/**
 * Document Management System
 * Create Approval Workflow Controller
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
    header('Location: /Document_Management_System/dashboard.php');
    exit;
}

// Set page title
$pageTitle = 'Create Approval Workflow';

// Get company ID and user ID
$companyId = Auth::getCompanyId();
$userId = Auth::getUserId();

// Create model instances
$userModel = new User();
$roleModel = new Role();

// Get users for the company (for approver selection)
$users = $userModel->getUsersByCompany($companyId);

// Get roles for the company
$roles = $roleModel->getRoles();

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    
    // Validate form data
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Workflow name is required';
    }
    
    // If no errors, create the workflow
    if (empty($errors)) {
        $workflowModel = new ApprovalWorkflow();
        $workflowId = $workflowModel->createWorkflow($name, $description, $companyId, $userId);
        
        if ($workflowId) {
            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Workflow created successfully'
            ];
            
            // Redirect to the workflow edit page to add steps
            header('Location: /Document_Management_System/workflows/edit.php?id=' . $workflowId);
            exit;
        } else {
            $errors[] = 'Failed to create workflow. Please try again.';
        }
    }
}

// Start output buffering
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-sitemap me-2"></i> Create Approval Workflow
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="/Document_Management_System/workflows/index.php" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Workflows
            </a>
        </div>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-sitemap me-1"></i>
        Workflow Details
    </div>
    <div class="card-body">
        <form action="/Document_Management_System/workflows/create.php" method="post">
            <div class="mb-3">
                <label for="name" class="form-label">Workflow Name</label>
                <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($name ?? '') ?>" required>
                <div class="form-text">Enter a descriptive name for this approval workflow.</div>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($description ?? '') ?></textarea>
                <div class="form-text">Provide a description of this workflow and its purpose.</div>
            </div>
            
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> After creating the workflow, you will be able to add approval steps.
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="/Document_Management_System/workflows/index.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Workflow</button>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../views/layouts/main.php';
?>

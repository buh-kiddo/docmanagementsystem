<?php
/**
 * Document Management System
 * API Endpoint for Workflow Steps
 */

// Set content type to JSON
header('Content-Type: application/json');

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../../models/ApprovalWorkflow.php';
require_once __DIR__ . '/../../includes/Auth.php';

// Check if user is logged in
if (!Auth::isLoggedIn()) {
    echo json_encode([
        'success' => false,
        'message' => 'Authentication required'
    ]);
    exit;
}

// Check if workflow ID is provided
if (!isset($_GET['workflow_id']) || empty($_GET['workflow_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Workflow ID is required'
    ]);
    exit;
}

// Get workflow ID
$workflowId = (int)$_GET['workflow_id'];

// Get user company ID
$companyId = Auth::getCompanyId();

// Create model instance
$workflowModel = new ApprovalWorkflow();

// Get the workflow
$workflow = $workflowModel->getWorkflow($workflowId);

// Check if workflow exists and belongs to the user's company
if (!$workflow || $workflow['company_id'] != $companyId) {
    echo json_encode([
        'success' => false,
        'message' => 'Workflow not found or access denied'
    ]);
    exit;
}

// Get workflow steps
$steps = $workflowModel->getWorkflowSteps($workflowId);

// Format steps for response
$formattedSteps = [];
foreach ($steps as $step) {
    // Get approver name based on approver type
    $approverName = '';
    if ($step['approver_type'] === 'user') {
        // Get user name
        $userModel = new User();
        $user = $userModel->getUserById($step['approver_id']);
        if ($user) {
            $approverName = $user['first_name'] . ' ' . $user['last_name'];
        }
    } elseif ($step['approver_type'] === 'role') {
        // Get role name
        $roleModel = new Role();
        $role = $roleModel->getRole($step['approver_id']);
        if ($role) {
            $approverName = $role['name'];
        }
    } elseif ($step['approver_type'] === 'department') {
        // Get department name
        $departmentModel = new Department();
        $department = $departmentModel->getDepartment($step['approver_id']);
        if ($department) {
            $approverName = $department['name'];
        }
    }
    
    $formattedSteps[] = [
        'id' => $step['id'],
        'name' => $step['name'],
        'description' => $step['description'],
        'step_order' => $step['step_order'],
        'approver_type' => $step['approver_type'],
        'approver_id' => $step['approver_id'],
        'approver_name' => $approverName,
        'is_required' => (bool)$step['is_required']
    ];
}

// Return response
echo json_encode([
    'success' => true,
    'workflow' => [
        'id' => $workflow['id'],
        'name' => $workflow['name'],
        'description' => $workflow['description']
    ],
    'steps' => $formattedSteps
]);
?>

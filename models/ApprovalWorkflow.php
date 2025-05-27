<?php
/**
 * Document Management System
 * ApprovalWorkflow Model
 */

require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/User.php';

class ApprovalWorkflow extends Model {
    /**
     * Get all approval workflows for a company
     * 
     * @param int $companyId Company ID
     * @return array List of approval workflows
     */
    public function getWorkflowsByCompany($companyId) {
        $sql = "SELECT w.*, u.first_name, u.last_name, u.email, 
                (SELECT COUNT(*) FROM approval_workflow_steps WHERE workflow_id = w.id) as step_count 
                FROM approval_workflows w
                JOIN users u ON w.created_by = u.id
                WHERE w.company_id = ?
                ORDER BY w.name ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $companyId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Get an approval workflow by ID
     * 
     * @param int $id Workflow ID
     * @return array|false Workflow data or false if not found
     */
    public function getWorkflow($id) {
        $sql = "SELECT w.*, u.first_name, u.last_name, u.email 
                FROM approval_workflows w
                JOIN users u ON w.created_by = u.id
                WHERE w.id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return false;
        }
        
        return $result->fetch_assoc();
    }
    
    /**
     * Create a new approval workflow
     * 
     * @param string $name Workflow name
     * @param string $description Workflow description
     * @param int $companyId Company ID
     * @param int $createdBy User ID who created the workflow
     * @return int|false New workflow ID or false if failed
     */
    public function createWorkflow($name, $description, $companyId, $createdBy) {
        $sql = "INSERT INTO approval_workflows (name, description, company_id, created_by, created_at, updated_at) 
                VALUES (?, ?, ?, ?, NOW(), NOW())";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ssii', $name, $description, $companyId, $createdBy);
        
        if ($stmt->execute()) {
            return $stmt->insert_id;
        }
        
        return false;
    }
    
    /**
     * Update an approval workflow
     * 
     * @param int $id Workflow ID
     * @param string $name Workflow name
     * @param string $description Workflow description
     * @param bool $isActive Whether the workflow is active
     * @return bool True if successful, false otherwise
     */
    public function updateWorkflow($id, $name, $description, $isActive) {
        $sql = "UPDATE approval_workflows 
                SET name = ?, description = ?, is_active = ?, updated_at = NOW() 
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        $active = $isActive ? 1 : 0;
        $stmt->bind_param('ssii', $name, $description, $active, $id);
        
        return $stmt->execute();
    }
    
    /**
     * Delete an approval workflow
     * 
     * @param int $id Workflow ID
     * @return bool True if successful, false otherwise
     */
    public function deleteWorkflow($id) {
        // Check if the workflow is being used by any document approvals
        $sql = "SELECT COUNT(*) as count FROM document_approvals WHERE workflow_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        if ($row['count'] > 0) {
            // Workflow is being used, don't delete
            return false;
        }
        
        // Delete the workflow
        $sql = "DELETE FROM approval_workflows WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        
        return $stmt->execute();
    }
    
    /**
     * Get all steps for a workflow
     * 
     * @param int $workflowId Workflow ID
     * @return array List of workflow steps
     */
    public function getWorkflowSteps($workflowId) {
        $sql = "SELECT s.* FROM approval_workflow_steps s
                WHERE s.workflow_id = ?
                ORDER BY s.step_order ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $workflowId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $steps = $result->fetch_all(MYSQLI_ASSOC);
        
        // Get approver details for each step
        $userModel = new User();
        foreach ($steps as &$step) {
            if ($step['approver_type'] === 'user') {
                $approver = $userModel->getUserById($step['approver_id']);
                $step['approver_name'] = $approver ? $approver['first_name'] . ' ' . $approver['last_name'] : 'Unknown';
            } elseif ($step['approver_type'] === 'role') {
                $role = $this->getRoleById($step['approver_id']);
                $step['approver_name'] = $role ? $role['name'] : 'Unknown Role';
            } elseif ($step['approver_type'] === 'department') {
                $department = $this->getDepartmentById($step['approver_id']);
                $step['approver_name'] = $department ? $department['name'] : 'Unknown Department';
            }
        }
        
        return $steps;
    }
    
    /**
     * Add a step to a workflow
     * 
     * @param int $workflowId Workflow ID
     * @param string $name Step name
     * @param string $description Step description
     * @param string $approverType Type of approver (user, role, department)
     * @param int $approverId ID of the approver
     * @param bool $isRequired Whether the step is required
     * @return int|false New step ID or false if failed
     */
    public function addWorkflowStep($workflowId, $name, $description, $approverType, $approverId, $isRequired = true) {
        // Get the next step order
        $sql = "SELECT COALESCE(MAX(step_order), 0) + 1 as next_order 
                FROM approval_workflow_steps 
                WHERE workflow_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $workflowId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $nextOrder = $row['next_order'];
        
        // Insert the new step
        $sql = "INSERT INTO approval_workflow_steps 
                (workflow_id, step_order, name, description, approver_type, approver_id, is_required, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
        
        $stmt = $this->db->prepare($sql);
        $required = $isRequired ? 1 : 0;
        $stmt->bind_param('iisssii', $workflowId, $nextOrder, $name, $description, $approverType, $approverId, $required);
        
        if ($stmt->execute()) {
            return $stmt->insert_id;
        }
        
        return false;
    }
    
    /**
     * Update a workflow step
     * 
     * @param int $stepId Step ID
     * @param string $name Step name
     * @param string $description Step description
     * @param string $approverType Type of approver (user, role, department)
     * @param int $approverId ID of the approver
     * @param bool $isRequired Whether the step is required
     * @return bool True if successful, false otherwise
     */
    public function updateWorkflowStep($stepId, $name, $description, $approverType, $approverId, $isRequired = true) {
        $sql = "UPDATE approval_workflow_steps 
                SET name = ?, description = ?, approver_type = ?, approver_id = ?, is_required = ? 
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        $required = $isRequired ? 1 : 0;
        $stmt->bind_param('sssiii', $name, $description, $approverType, $approverId, $required, $stepId);
        
        return $stmt->execute();
    }
    
    /**
     * Delete a workflow step
     * 
     * @param int $stepId Step ID
     * @return bool True if successful, false otherwise
     */
    public function deleteWorkflowStep($stepId) {
        // Get the workflow ID and step order
        $sql = "SELECT workflow_id, step_order FROM approval_workflow_steps WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $stepId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return false;
        }
        
        $step = $result->fetch_assoc();
        $workflowId = $step['workflow_id'];
        $stepOrder = $step['step_order'];
        
        // Delete the step
        $sql = "DELETE FROM approval_workflow_steps WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $stepId);
        
        if (!$stmt->execute()) {
            return false;
        }
        
        // Reorder the remaining steps
        $sql = "UPDATE approval_workflow_steps 
                SET step_order = step_order - 1 
                WHERE workflow_id = ? AND step_order > ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ii', $workflowId, $stepOrder);
        
        return $stmt->execute();
    }
    
    /**
     * Reorder workflow steps
     * 
     * @param int $workflowId Workflow ID
     * @param array $stepOrder Array of step IDs in the new order
     * @return bool True if successful, false otherwise
     */
    public function reorderWorkflowSteps($workflowId, $stepOrder) {
        $success = true;
        
        // Start a transaction
        $this->db->begin_transaction();
        
        try {
            foreach ($stepOrder as $order => $stepId) {
                $sql = "UPDATE approval_workflow_steps 
                        SET step_order = ? 
                        WHERE id = ? AND workflow_id = ?";
                
                $stmt = $this->db->prepare($sql);
                $orderIndex = $order + 1; // Make order 1-based
                $stmt->bind_param('iii', $orderIndex, $stepId, $workflowId);
                
                if (!$stmt->execute()) {
                    throw new Exception("Failed to update step order");
                }
            }
            
            // Commit the transaction
            $this->db->commit();
        } catch (Exception $e) {
            // Rollback the transaction
            $this->db->rollback();
            $success = false;
        }
        
        return $success;
    }
    
    /**
     * Get a role by ID
     * 
     * @param int $roleId Role ID
     * @return array|false Role data or false if not found
     */
    private function getRoleById($roleId) {
        $sql = "SELECT * FROM roles WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $roleId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return false;
        }
        
        return $result->fetch_assoc();
    }
    
    /**
     * Get a department by ID
     * 
     * @param int $departmentId Department ID
     * @return array|false Department data or false if not found
     */
    private function getDepartmentById($departmentId) {
        $sql = "SELECT * FROM departments WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $departmentId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return false;
        }
        
        return $result->fetch_assoc();
    }
}
?>

<?php
/**
 * Document Management System
 * DocumentApproval Model
 */

require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/User.php';
require_once __DIR__ . '/Document.php';
require_once __DIR__ . '/ApprovalWorkflow.php';

class DocumentApproval extends Model {
    /**
     * Start a new approval process for a document
     * 
     * @param int $documentId Document ID
     * @param int $workflowId Workflow ID
     * @param int $startedBy User ID who started the approval process
     * @return int|false New approval ID or false if failed
     */
    public function startApproval($documentId, $workflowId, $startedBy) {
        // Check if there's already an active approval process for this document
        $sql = "SELECT id FROM document_approvals 
                WHERE document_id = ? AND status IN ('pending', 'in_progress')";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $documentId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // There's already an active approval process
            return false;
        }
        
        // Start a new approval process
        $sql = "INSERT INTO document_approvals 
                (document_id, workflow_id, current_step, status, started_by, started_at) 
                VALUES (?, ?, 1, 'pending', ?, NOW())";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('iii', $documentId, $workflowId, $startedBy);
        
        if ($stmt->execute()) {
            $approvalId = $stmt->insert_id;
            
            // Update document status to pending_approval
            $documentModel = new Document();
            $documentModel->updateDocumentStatus($documentId, 'pending_approval');
            
            // Log the action
            $this->logApprovalAction($approvalId, $startedBy, 'Approval process started');
            
            return $approvalId;
        }
        
        return false;
    }
    
    /**
     * Get an approval process by ID
     * 
     * @param int $id Approval ID
     * @return array|false Approval data or false if not found
     */
    public function getApproval($id) {
        $sql = "SELECT a.*, d.document_number, d.title, d.status as document_status,
                w.name as workflow_name, u.first_name, u.last_name
                FROM document_approvals a
                JOIN documents d ON a.document_id = d.id
                JOIN approval_workflows w ON a.workflow_id = w.id
                JOIN users u ON a.started_by = u.id
                WHERE a.id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return false;
        }
        
        $approval = $result->fetch_assoc();
        
        // Get the workflow steps
        $workflowModel = new ApprovalWorkflow();
        $approval['steps'] = $workflowModel->getWorkflowSteps($approval['workflow_id']);
        
        // Get the approval actions
        $approval['actions'] = $this->getApprovalActions($id);
        
        return $approval;
    }
    
    /**
     * Get all approvals for a document
     * 
     * @param int $documentId Document ID
     * @return array List of approvals
     */
    public function getApprovalsByDocument($documentId) {
        $sql = "SELECT a.*, w.name as workflow_name, u.first_name, u.last_name
                FROM document_approvals a
                JOIN approval_workflows w ON a.workflow_id = w.id
                JOIN users u ON a.started_by = u.id
                WHERE a.document_id = ?
                ORDER BY a.started_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $documentId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Get all pending approvals for a user
     * 
     * @param int $userId User ID
     * @return array List of pending approvals
     */
    public function getPendingApprovalsByUser($userId) {
        $sql = "SELECT a.*, d.document_number, d.title, w.name as workflow_name,
                s.name as step_name, s.id as step_id
                FROM document_approvals a
                JOIN documents d ON a.document_id = d.id
                JOIN approval_workflows w ON a.workflow_id = w.id
                JOIN approval_workflow_steps s ON a.workflow_id = s.workflow_id AND a.current_step = s.step_order
                WHERE a.status = 'in_progress'
                AND s.approver_type = 'user' AND s.approver_id = ?
                UNION
                SELECT a.*, d.document_number, d.title, w.name as workflow_name,
                s.name as step_name, s.id as step_id
                FROM document_approvals a
                JOIN documents d ON a.document_id = d.id
                JOIN approval_workflows w ON a.workflow_id = w.id
                JOIN approval_workflow_steps s ON a.workflow_id = s.workflow_id AND a.current_step = s.step_order
                JOIN user_roles ur ON ur.user_id = ?
                WHERE a.status = 'in_progress'
                AND s.approver_type = 'role' AND s.approver_id = ur.role_id
                ORDER BY started_at ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ii', $userId, $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Get all approvals for a company
     * 
     * @param int $companyId Company ID
     * @param string $status Filter by status (optional)
     * @return array List of approvals
     */
    public function getApprovalsByCompany($companyId, $status = null) {
        $sql = "SELECT a.*, d.document_number, d.title, w.name as workflow_name,
                u.first_name, u.last_name
                FROM document_approvals a
                JOIN documents d ON a.document_id = d.id
                JOIN approval_workflows w ON a.workflow_id = w.id
                JOIN users u ON a.started_by = u.id
                WHERE d.company_id = ?";
        
        if ($status) {
            $sql .= " AND a.status = ?";
        }
        
        $sql .= " ORDER BY a.started_at DESC";
        
        $stmt = $this->db->prepare($sql);
        
        if ($status) {
            $stmt->bind_param('is', $companyId, $status);
        } else {
            $stmt->bind_param('i', $companyId);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Get active approvals by company
     * 
     * @param int $companyId Company ID
     * @return array List of active approvals
     */
    public function getActiveApprovalsByCompany($companyId) {
        $sql = "SELECT a.*, w.name as workflow_name, u.first_name, u.last_name,
                d.document_number, d.title, d.status as document_status,
                ws.name as current_step_name,
                CASE 
                    WHEN ws.approver_type = 'user' THEN ws.approver_id
                    ELSE NULL
                END as current_approver_id,
                CASE 
                    WHEN ws.approver_type = 'role' THEN ws.approver_id
                    ELSE NULL
                END as current_approver_role_id,
                (SELECT COUNT(*) FROM approval_workflow_steps WHERE workflow_id = a.workflow_id) as total_steps
                FROM document_approvals a
                JOIN documents d ON a.document_id = d.id
                JOIN approval_workflows w ON a.workflow_id = w.id
                JOIN users u ON a.started_by = u.id
                LEFT JOIN approval_workflow_steps ws ON w.id = ws.workflow_id AND ws.step_order = a.current_step
                WHERE d.company_id = ? AND a.status IN ('pending', 'in_progress')
                ORDER BY a.started_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $companyId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Get active approval for a document
     * 
     * @param int $documentId Document ID
     * @return array|false Approval data or false if not found
     */
    public function getActiveApprovalByDocument($documentId) {
        $sql = "SELECT a.*, w.name as workflow_name, u.first_name, u.last_name,
                ws.name as current_step_name,
                CASE 
                    WHEN ws.approver_type = 'user' THEN ws.approver_id
                    ELSE NULL
                END as current_approver_id,
                CASE 
                    WHEN ws.approver_type = 'role' THEN ws.approver_id
                    ELSE NULL
                END as current_approver_role_id,
                (SELECT COUNT(*) FROM approval_workflow_steps WHERE workflow_id = a.workflow_id) as total_steps,
                (SELECT CONCAT(users.first_name, ' ', users.last_name) FROM users WHERE id = 
                    CASE 
                        WHEN ws.approver_type = 'user' THEN ws.approver_id
                        ELSE NULL
                    END
                ) as current_approver_name
                FROM document_approvals a
                JOIN approval_workflows w ON a.workflow_id = w.id
                JOIN users u ON a.started_by = u.id
                LEFT JOIN approval_workflow_steps ws ON w.id = ws.workflow_id AND ws.step_order = a.current_step
                WHERE a.document_id = ? AND a.status IN ('pending', 'in_progress')";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $documentId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return false;
        }
        
        return $result->fetch_assoc();
    }
    
    /**
     * Get approval history for a document
     * 
     * @param int $documentId Document ID
     * @return array List of completed approvals
     */
    public function getApprovalHistoryByDocument($documentId) {
        $sql = "SELECT a.*, w.name as workflow_name, u.first_name, u.last_name
                FROM document_approvals a
                JOIN approval_workflows w ON a.workflow_id = w.id
                JOIN users u ON a.started_by = u.id
                WHERE a.document_id = ? AND a.status NOT IN ('pending', 'in_progress')
                ORDER BY a.started_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $documentId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Process an approval action
     * 
     * @param int $approvalId Approval ID
     * @param int $userId User ID taking the action
     * @param string $action Action (approve, reject, delegate)
     * @param string $comments Comments
     * @param int $delegatedTo User ID to delegate to (if action is delegate)
     * @return bool True if successful, false otherwise
     */
    public function processApprovalAction($approvalId, $userId, $action, $comments = '', $delegatedTo = null) {
        // Get the approval process
        $approval = $this->getApproval($approvalId);
        
        if (!$approval || $approval['status'] !== 'in_progress') {
            return false;
        }
        
        // Get the current step
        $currentStepIndex = $approval['current_step'] - 1; // Convert to 0-based index
        $currentStep = $approval['steps'][$currentStepIndex] ?? null;
        
        if (!$currentStep) {
            return false;
        }
        
        // Check if the user is authorized to take this action
        $isAuthorized = false;
        
        if ($currentStep['approver_type'] === 'user' && $currentStep['approver_id'] == $userId) {
            $isAuthorized = true;
        } elseif ($currentStep['approver_type'] === 'role') {
            // Check if user has the required role
            $userModel = new User();
            $user = $userModel->getUserById($userId);
            
            if ($user && $user['role_id'] == $currentStep['approver_id']) {
                $isAuthorized = true;
            }
        }
        
        if (!$isAuthorized) {
            return false;
        }
        
        // Record the action
        $workflowStepId = $currentStep['id'];
        
        $sql = "INSERT INTO approval_step_actions 
                (document_approval_id, workflow_step_id, user_id, action, comments, delegated_to) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('iiissi', $approvalId, $workflowStepId, $userId, $action, $comments, $delegatedTo);
        
        if (!$stmt->execute()) {
            return false;
        }
        
        // Process the action
        if ($action === 'approve') {
            // Check if this is the last step
            if ($currentStepIndex === count($approval['steps']) - 1) {
                // This is the last step, mark the approval as completed
                $this->completeApproval($approvalId, 'approved');
                
                // Update document status
                $documentModel = new Document();
                $documentModel->updateDocumentStatus($approval['document_id'], 'approved');
            } else {
                // Move to the next step
                $nextStep = $currentStepIndex + 2; // Convert to 1-based index
                $this->updateApprovalStep($approvalId, $nextStep);
            }
            
            // Log the action
            $this->logApprovalAction($approvalId, $userId, "Step {$approval['current_step']} approved: $comments");
        } elseif ($action === 'reject') {
            // Mark the approval as rejected
            $this->completeApproval($approvalId, 'rejected');
            
            // Update document status
            $documentModel = new Document();
            $documentModel->updateDocumentStatus($approval['document_id'], 'rejected');
            
            // Log the action
            $this->logApprovalAction($approvalId, $userId, "Step {$approval['current_step']} rejected: $comments");
        } elseif ($action === 'delegate') {
            // Log the delegation
            $userModel = new User();
            $delegateUser = $userModel->getUserById($delegatedTo);
            $delegateName = $delegateUser ? $delegateUser['first_name'] . ' ' . $delegateUser['last_name'] : 'Unknown';
            
            $this->logApprovalAction($approvalId, $userId, "Step {$approval['current_step']} delegated to $delegateName: $comments");
        }
        
        return true;
    }
    
    /**
     * Update the current step of an approval process
     * 
     * @param int $approvalId Approval ID
     * @param int $step New step number
     * @return bool True if successful, false otherwise
     */
    public function updateApprovalStep($approvalId, $step) {
        $sql = "UPDATE document_approvals 
                SET current_step = ?, status = 'in_progress' 
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ii', $step, $approvalId);
        
        return $stmt->execute();
    }
    
    /**
     * Complete an approval process
     * 
     * @param int $approvalId Approval ID
     * @param string $status Final status (approved, rejected, cancelled)
     * @return bool True if successful, false otherwise
     */
    public function completeApproval($approvalId, $status) {
        $sql = "UPDATE document_approvals 
                SET status = ?, completed_at = NOW() 
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('si', $status, $approvalId);
        
        return $stmt->execute();
    }
    
    /**
     * Cancel an approval process
     * 
     * @param int $approvalId Approval ID
     * @param int $userId User ID cancelling the approval
     * @param string $reason Reason for cancellation
     * @return bool True if successful, false otherwise
     */
    public function cancelApproval($approvalId, $userId, $reason = '') {
        // Get the approval process
        $approval = $this->getApproval($approvalId);
        
        if (!$approval || $approval['status'] !== 'in_progress') {
            return false;
        }
        
        // Cancel the approval
        $sql = "UPDATE document_approvals 
                SET status = 'cancelled', completed_at = NOW() 
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $approvalId);
        
        if (!$stmt->execute()) {
            return false;
        }
        
        // Update document status back to draft
        $documentModel = new Document();
        $documentModel->updateDocumentStatus($approval['document_id'], 'draft');
        
        // Log the action
        $this->logApprovalAction($approvalId, $userId, "Approval process cancelled: $reason");
        
        return true;
    }
    
    /**
     * Get all actions for an approval process
     * 
     * @param int $approvalId Approval ID
     * @return array List of actions
     */
    public function getApprovalActions($approvalId) {
        $sql = "SELECT a.*, u.first_name, u.last_name, u.email,
                s.name as step_name, s.step_order,
                d.first_name as delegate_first_name, d.last_name as delegate_last_name
                FROM approval_step_actions a
                JOIN users u ON a.user_id = u.id
                JOIN approval_workflow_steps s ON a.workflow_step_id = s.id
                LEFT JOIN users d ON a.delegated_to = d.id
                WHERE a.document_approval_id = ?
                ORDER BY a.action_date ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $approvalId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Log an approval action in the audit log
     * 
     * @param int $approvalId Approval ID
     * @param int $userId User ID
     * @param string $action Action description
     * @return bool True if successful, false otherwise
     */
    private function logApprovalAction($approvalId, $userId, $action) {
        // Get the document ID from the approval
        $sql = "SELECT document_id FROM document_approvals WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $approvalId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return false;
        }
        
        $row = $result->fetch_assoc();
        $documentId = $row['document_id'];
        
        // Log the action
        $auditLogModel = new AuditLog();
        return $auditLogModel->log($userId, 'document_approval', $action, $documentId, $action);
    }
}
?>

<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../models/DocumentType.php';
require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../models/Company.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Notification.php';
require_once __DIR__ . '/../models/DocumentApproval.php';
require_once __DIR__ . '/../includes/Auth.php';

/**
 * Dashboard Controller
 * Handles dashboard functionality
 */
class DashboardController extends Controller {
    private $documentModel;
    private $documentTypeModel;
    private $clientModel;
    private $companyModel;
    private $userModel;
    private $notificationModel;
    private $documentApprovalModel;
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->documentModel = new Document();
        $this->documentTypeModel = new DocumentType();
        $this->clientModel = new Client();
        $this->companyModel = new Company();
        $this->userModel = new User();
        $this->notificationModel = new Notification();
        $this->documentApprovalModel = new DocumentApproval();
    }
    
    /**
     * Show dashboard
     */
    public function index() {
        Auth::requireLogin();
        
        $userId = Auth::getUserId();
        $companyId = Auth::getCompanyId();
        
        // Get company data
        $company = $this->companyModel->getCompanyWithStats($companyId);
        
        // Get recent documents
        $recentDocuments = $this->documentModel->getDocumentsByCompany(
            $companyId,
            null,
            null,
            null,
            null,
            null,
            'created_at DESC'
        );
        $recentDocuments = array_slice($recentDocuments, 0, 5);
        
        // Get document counts by type
        $documentCountsByType = $this->documentTypeModel->getDocumentCountsByTypeForCompany($companyId);
        
        // Get document counts by status
        $sql = "SELECT status, COUNT(*) as count FROM documents 
                WHERE company_id = ? 
                GROUP BY status";
        $stmt = $this->documentModel->query($sql, [$companyId]);
        $documentCountsByStatus = $stmt->fetch_all(MYSQLI_ASSOC);
        
        // Get recent clients
        $clients = $this->clientModel->getClientsByCompany($companyId);
        $recentClients = array_slice($clients, 0, 5);
        
        // Get unread notifications
        $unreadNotifications = $this->notificationModel->getUnreadNotifications($userId);
        
        // Get pending approvals for the user
        $pendingApprovals = $this->documentApprovalModel->getPendingApprovalsByUser($userId);
        
        // Get analytics data for charts
        $startDate = date('Y-m-d', strtotime('-30 days'));
        $endDate = date('Y-m-d');
        $analytics = $this->companyModel->getAnalytics($companyId, $startDate, $endDate);
        
        return $this->render('dashboard', [
            'company' => $company,
            'recentDocuments' => $recentDocuments,
            'documentCountsByType' => $documentCountsByType,
            'documentCountsByStatus' => $documentCountsByStatus,
            'recentClients' => $recentClients,
            'unreadNotifications' => $unreadNotifications,
            'pendingApprovals' => $pendingApprovals,
            'analytics' => $analytics,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Show notifications
     */
    public function notifications() {
        Auth::requireLogin();
        
        $userId = Auth::getUserId();
        
        // Get all notifications
        $sql = "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC";
        $stmt = $this->notificationModel->query($sql, [$userId]);
        $notifications = $stmt->fetch_all(MYSQLI_ASSOC);
        
        // Mark all as read
        $this->notificationModel->markAllAsRead($userId);
        
        return $this->render('notifications', [
            'notifications' => $notifications,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Show audit logs
     */
    public function auditLogs() {
        Auth::requireAdmin();
        
        $companyId = Auth::getCompanyId();
        
        // Get audit logs
        require_once __DIR__ . '/../models/AuditLog.php';
        $auditLogModel = new AuditLog();
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 50;
        $offset = ($page - 1) * $limit;
        
        $logs = $auditLogModel->getLogsByCompany($companyId, $limit, $offset);
        
        // Count total logs
        $sql = "SELECT COUNT(*) as count FROM audit_logs al
                LEFT JOIN users u ON al.user_id = u.id
                WHERE u.company_id = ?";
        $stmt = $auditLogModel->query($sql, [$companyId]);
        $result = $stmt->fetch_assoc();
        $totalLogs = $result['count'];
        
        $totalPages = ceil($totalLogs / $limit);
        
        return $this->render('audit_logs', [
            'logs' => $logs,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Show system settings
     */
    public function settings() {
        Auth::requireAdmin();
        
        $companyId = Auth::getCompanyId();
        
        // Get company settings
        $settings = $this->companyModel->getSettings($companyId);
        
        return $this->render('settings', [
            'settings' => $settings,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Update system settings
     */
    public function updateSettings() {
        Auth::requireAdmin();
        
        $companyId = Auth::getCompanyId();
        
        // Get settings from form
        $settings = $_POST['settings'] ?? [];
        
        // Update settings
        foreach ($settings as $key => $value) {
            $this->companyModel->updateSetting($companyId, $key, $value);
        }
        
        // Log the action
        require_once __DIR__ . '/../models/AuditLog.php';
        $auditLogModel = new AuditLog();
        $auditLogModel->logAction(
            Auth::getUserId(),
            'update',
            'settings',
            $companyId,
            'Updated system settings'
        );
        
        $this->setFlash('success', 'Settings updated successfully');
        $this->redirect('/settings.php');
    }
}

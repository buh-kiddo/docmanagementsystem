<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Company.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../models/AuditLog.php';
require_once __DIR__ . '/../includes/Auth.php';

/**
 * Company Controller
 * Handles company management operations
 */
class CompanyController extends Controller {
    private $companyModel;
    private $userModel;
    private $auditLogModel;
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->companyModel = new Company();
        $this->userModel = new User();
        $this->auditLogModel = new AuditLog();
    }
    
    /**
     * List all companies (admin only)
     */
    public function index() {
        Auth::requireAdmin();
        
        // Get all companies
        $companies = $this->companyModel->all();
        
        return $this->render('companies/index', [
            'companies' => $companies,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Show company creation form
     */
    public function create() {
        Auth::requireAdmin();
        
        return $this->render('companies/create', [
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Store a new company
     */
    public function store() {
        Auth::requireAdmin();
        
        // Validate form data
        $name = $_POST['name'] ?? '';
        $address = $_POST['address'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $email = $_POST['email'] ?? '';
        $website = $_POST['website'] ?? '';
        $taxNumber = $_POST['tax_number'] ?? '';
        
        $errors = $this->validate([
            'name' => $name,
            'email' => $email
        ], [
            'name' => 'required',
            'email' => 'required|email'
        ]);
        
        if (!empty($errors)) {
            $this->setFlash('error', 'Please correct the errors in the form');
            $this->setFlash('errors', $errors);
            $this->redirect('/companies/create.php');
        }
        
        // Handle logo upload
        $logoPath = null;
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/companies/';
            
            // Create directory if it doesn't exist
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileName = time() . '_' . basename($_FILES['logo']['name']);
            $uploadFile = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $uploadFile)) {
                $logoPath = $fileName;
            }
        }
        
        // Create company
        $companyData = [
            'name' => $name,
            'address' => $address,
            'phone' => $phone,
            'email' => $email,
            'website' => $website,
            'tax_number' => $taxNumber,
            'logo' => $logoPath
        ];
        
        $companyId = $this->companyModel->create($companyData);
        
        if ($companyId) {
            // Log the action
            $this->auditLogModel->logAction(
                Auth::getUserId(),
                'create',
                'company',
                $companyId,
                'Created company: ' . $name
            );
            
            $this->setFlash('success', 'Company created successfully');
            $this->redirect('/companies/view.php?id=' . $companyId);
        } else {
            $this->setFlash('error', 'Failed to create company');
            $this->redirect('/companies/create.php');
        }
    }
    
    /**
     * Show company details
     */
    public function view($id) {
        Auth::requireLogin();
        
        $company = $this->companyModel->getCompanyWithStats($id);
        
        if (!$company) {
            $this->setFlash('error', 'Company not found');
            $this->redirect('/Document_Management_System/companies/index.php');
        }
        
        // Regular users can only view their own company
        if (!Auth::isAdmin() && $company['id'] != Auth::getCompanyId()) {
            $this->setFlash('error', 'You do not have permission to view this company');
            $this->redirect('/Document_Management_System/dashboard.php');
        }
        
        // Get company users
        $users = $this->userModel->getUsersByCompany($id);
        
        // Add roles to each user
        foreach ($users as &$user) {
            // Get user roles with complete role information
            $userRoles = $this->userModel->getRoles($user['id']);
            // Store the full role objects
            $user['roles'] = $userRoles;
        }
        
        // Get company clients
        $clientModel = new Client();
        $clients = $clientModel->getClientsByCompany($id);
        
        // Get company settings
        $settings = $this->companyModel->getSettings($id);
        
        return $this->render('companies/view', [
            'company' => $company,
            'users' => $users,
            'clients' => $clients,
            'settings' => $settings,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Show company edit form
     */
    public function edit($id) {
        Auth::requireLogin();
        
        $company = $this->companyModel->find($id);
        
        if (!$company) {
            $this->setFlash('error', 'Company not found');
            $this->redirect('/companies/index.php');
        }
        
        // Regular users can only edit their own company
        if (!Auth::isAdmin() && $company['id'] != Auth::getCompanyId()) {
            $this->setFlash('error', 'You do not have permission to edit this company');
            $this->redirect('/dashboard.php');
        }
        
        return $this->render('companies/edit', [
            'company' => $company,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Update a company
     */
    public function update($id) {
        Auth::requireLogin();
        
        $company = $this->companyModel->find($id);
        
        if (!$company) {
            $this->setFlash('error', 'Company not found');
            $this->redirect('/companies/index.php');
        }
        
        // Regular users can only edit their own company
        if (!Auth::isAdmin() && $company['id'] != Auth::getCompanyId()) {
            $this->setFlash('error', 'You do not have permission to edit this company');
            $this->redirect('/dashboard.php');
        }
        
        // Validate form data
        $name = $_POST['name'] ?? '';
        $address = $_POST['address'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $email = $_POST['email'] ?? '';
        $website = $_POST['website'] ?? '';
        $taxNumber = $_POST['tax_number'] ?? '';
        
        $errors = $this->validate([
            'name' => $name,
            'email' => $email
        ], [
            'name' => 'required',
            'email' => 'required|email'
        ]);
        
        if (!empty($errors)) {
            $this->setFlash('error', 'Please correct the errors in the form');
            $this->setFlash('errors', $errors);
            $this->redirect('/companies/edit.php?id=' . $id);
        }
        
        // Handle logo upload or removal
        $logoPath = $company['logo'];
        
        // Check if remove logo checkbox is checked
        if (isset($_POST['remove_logo']) && $_POST['remove_logo'] == 1) {
            $uploadDir = __DIR__ . '/../uploads/companies/';
            // Remove old logo if exists
            if ($logoPath && file_exists($uploadDir . $logoPath)) {
                unlink($uploadDir . $logoPath);
            }
            $logoPath = null; // Set logo path to null
        }
        // Check if a new logo is uploaded
        elseif (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/companies/';
            
            // Create directory if it doesn't exist
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileName = time() . '_' . basename($_FILES['logo']['name']);
            $uploadFile = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $uploadFile)) {
                // Remove old logo if exists
                if ($logoPath && file_exists($uploadDir . $logoPath)) {
                    unlink($uploadDir . $logoPath);
                }
                $logoPath = $fileName;
            }
        }
        
        // Update company
        $companyData = [
            'name' => $name,
            'address' => $address,
            'phone' => $phone,
            'email' => $email,
            'website' => $website,
            'tax_number' => $taxNumber,
            'logo' => $logoPath
        ];
        
        $success = $this->companyModel->update($id, $companyData);
        
        if ($success) {
            // Log the action
            $this->auditLogModel->logAction(
                Auth::getUserId(),
                'update',
                'company',
                $id,
                'Updated company: ' . $name
            );
            
            $this->setFlash('success', 'Company updated successfully');
            $this->redirect('/companies/view.php?id=' . $id);
        } else {
            $this->setFlash('error', 'Failed to update company');
            $this->redirect('/companies/edit.php?id=' . $id);
        }
    }
    
    /**
     * Delete a company
     */
    public function delete($id) {
        Auth::requireAdmin();
        
        $company = $this->companyModel->find($id);
        
        if (!$company) {
            $this->setFlash('error', 'Company not found');
            $this->redirect('/Document_Management_System/companies/index.php');
        }
        
        // Check if company has active users
        $activeUsers = [];
        $users = $this->userModel->getUsersByCompany($id);
        
        foreach ($users as $user) {
            if ($user['status'] === 'active') {
                $activeUsers[] = $user;
            }
        }
        
        if (!empty($activeUsers)) {
            $this->setFlash('error', 'Cannot delete company with active users');
            $this->redirect('/Document_Management_System/companies/view.php?id=' . $id);
        }
        
        $success = $this->companyModel->delete($id);
        
        if ($success) {
            // Delete company logo if exists
            if ($company['logo'] && file_exists(__DIR__ . '/../uploads/companies/' . $company['logo'])) {
                unlink(__DIR__ . '/../uploads/companies/' . $company['logo']);
            }
            
            // Log the action
            $this->auditLogModel->logAction(
                Auth::getUserId(),
                'delete',
                'company',
                $id,
                'Deleted company: ' . $company['name']
            );
            
            $this->setFlash('success', 'Company deleted successfully');
        } else {
            $this->setFlash('error', 'Failed to delete company');
        }
        
        $this->redirect('/Document_Management_System/companies/index.php');
    }
    
    /**
     * Show company deletion confirmation
     */
    public function confirmDelete($id) {
        Auth::requireAdmin();
        
        $company = $this->companyModel->find($id);
        
        if (!$company) {
            $this->setFlash('error', 'Company not found');
            $this->redirect('/Document_Management_System/companies/index.php');
        }
        
        // Get counts for related items
        $userCount = $this->userModel->countByCompany($id);
        $clientModel = new Client();
        $clientCount = $clientModel->countByCompany($id);
        $documentModel = new Document();
        $documentCount = $documentModel->countByCompany($id);
        
        return $this->render('companies/delete', [
            'company' => $company,
            'user_count' => $userCount,
            'client_count' => $clientCount,
            'document_count' => $documentCount,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Show company settings form
     */
    public function settings($id) {
        Auth::requireLogin();
        
        $company = $this->companyModel->find($id);
        
        if (!$company) {
            $this->setFlash('error', 'Company not found');
            $this->redirect('/companies/index.php');
        }
        
        // Regular users can only edit their own company
        if (!Auth::isAdmin() && $company['id'] != Auth::getCompanyId()) {
            $this->setFlash('error', 'You do not have permission to edit this company');
            $this->redirect('/dashboard.php');
        }
        
        // Get company settings
        $settings = $this->companyModel->getSettings($id);
        
        return $this->render('companies/settings', [
            'company' => $company,
            'settings' => $settings,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Update company settings
     */
    public function updateSettings($id) {
        Auth::requireLogin();
        
        $company = $this->companyModel->find($id);
        
        if (!$company) {
            $this->setFlash('error', 'Company not found');
            $this->redirect('/Document_Management_System/companies/index.php');
        }
        
        // Regular users can only edit their own company
        if (!Auth::isAdmin() && $company['id'] != Auth::getCompanyId()) {
            $this->setFlash('error', 'You do not have permission to edit this company');
            $this->redirect('/Document_Management_System/dashboard.php');
        }
        
        // Get setting type from form
        $settingType = $_POST['setting_type'] ?? '';
        
        // Process different setting types
        switch ($settingType) {
            case 'document':
                // Document settings
                $this->companyModel->updateSetting($id, 'document_prefix', $_POST['document_prefix'] ?? '');
                $this->companyModel->updateSetting($id, 'document_next_number', $_POST['document_next_number'] ?? '1');
                $this->companyModel->updateSetting($id, 'document_number_padding', $_POST['document_number_padding'] ?? '0');
                $this->companyModel->updateSetting($id, 'include_year_in_number', isset($_POST['include_year_in_number']) ? '1' : '0');
                break;
                
            case 'email':
                // Email settings
                $this->companyModel->updateSetting($id, 'email_from_name', $_POST['email_from_name'] ?? '');
                $this->companyModel->updateSetting($id, 'email_from_address', $_POST['email_from_address'] ?? '');
                $this->companyModel->updateSetting($id, 'email_signature', $_POST['email_signature'] ?? '');
                $this->companyModel->updateSetting($id, 'use_smtp', isset($_POST['use_smtp']) ? '1' : '0');
                $this->companyModel->updateSetting($id, 'smtp_host', $_POST['smtp_host'] ?? '');
                $this->companyModel->updateSetting($id, 'smtp_port', $_POST['smtp_port'] ?? '587');
                $this->companyModel->updateSetting($id, 'smtp_security', $_POST['smtp_security'] ?? 'tls');
                $this->companyModel->updateSetting($id, 'smtp_username', $_POST['smtp_username'] ?? '');
                
                // Only update password if provided
                if (!empty($_POST['smtp_password']) && $_POST['smtp_password'] !== '********') {
                    $this->companyModel->updateSetting($id, 'smtp_password', $_POST['smtp_password']);
                }
                break;
                
            case 'notification':
                // Notification settings
                $this->companyModel->updateSetting($id, 'notify_document_created', isset($_POST['notify_document_created']) ? '1' : '0');
                $this->companyModel->updateSetting($id, 'notify_document_updated', isset($_POST['notify_document_updated']) ? '1' : '0');
                $this->companyModel->updateSetting($id, 'notify_document_status_changed', isset($_POST['notify_document_status_changed']) ? '1' : '0');
                $this->companyModel->updateSetting($id, 'notify_user_created', isset($_POST['notify_user_created']) ? '1' : '0');
                $this->companyModel->updateSetting($id, 'notify_user_login', isset($_POST['notify_user_login']) ? '1' : '0');
                $this->companyModel->updateSetting($id, 'notify_failed_login', isset($_POST['notify_failed_login']) ? '1' : '0');
                $this->companyModel->updateSetting($id, 'notification_emails', $_POST['notification_emails'] ?? '');
                break;
                
            default:
                // General settings or unknown type
                // Process all POST data as settings
                foreach ($_POST as $key => $value) {
                    // Skip some keys
                    if ($key === 'setting_type') {
                        continue;
                    }
                    
                    $this->companyModel->updateSetting($id, $key, $value);
                }
                break;
        }
        
        // Log the action
        $this->auditLogModel->logAction(
            Auth::getUserId(),
            'update',
            'company_settings',
            $id,
            'Updated company ' . $settingType . ' settings'
        );
        
        $this->setFlash('success', 'Settings updated successfully');
        $this->redirect('/Document_Management_System/companies/settings.php?id=' . $id);
    }
    
    /**
     * Show company analytics
     */
    public function analytics($id) {
        Auth::requireLogin();
        
        $company = $this->companyModel->find($id);
        
        if (!$company) {
            $this->setFlash('error', 'Company not found');
            $this->redirect('/companies/index.php');
        }
        
        // Regular users can only view their own company
        if (!Auth::isAdmin() && $company['id'] != Auth::getCompanyId()) {
            $this->setFlash('error', 'You do not have permission to view this company');
            $this->redirect('/dashboard.php');
        }
        
        // Get date range
        $startDate = $_GET['start_date'] ?? date('Y-m-d', strtotime('-30 days'));
        $endDate = $_GET['end_date'] ?? date('Y-m-d');
        
        // Get analytics data
        $analytics = $this->companyModel->getAnalytics($id, $startDate, $endDate);
        
        return $this->render('companies/analytics', [
            'company' => $company,
            'analytics' => $analytics,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'flash' => $this->getFlash()
        ]);
    }
}

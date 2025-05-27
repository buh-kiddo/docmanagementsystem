<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Role.php';
require_once __DIR__ . '/../models/Company.php';
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../models/AuditLog.php';
require_once __DIR__ . '/../includes/Auth.php';

/**
 * User Controller
 * Handles user management operations
 */
class UserController extends Controller {
    private $userModel;
    private $roleModel;
    private $auditLogModel;
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->userModel = new User();
        $this->roleModel = new Role();
        $this->auditLogModel = new AuditLog();
    }
    
    /**
     * List all users
     */
    public function index() {
        // Check if user is logged in
        Auth::requireLogin();
        
        // Only admins and managers can access user management
        if (!Auth::isAdmin() && !Auth::isManager()) {
            $this->setFlash('error', 'You do not have permission to access this page');
            $this->redirect('/Document_Management_System/dashboard.php');
        }
        
        $companyId = Auth::getCompanyId();
        
        // Get users for the current company
        $users = $this->userModel->getUsersByCompany($companyId);
        
        // Get all roles
        $roles = $this->roleModel->getAllRoles();
        
        // Add roles to each user
        foreach ($users as &$user) {
            // Get user roles with complete role information
            $userRoles = $this->userModel->getRoles($user['id']);
            // Store the full role objects, not just IDs
            $user['roles'] = $userRoles;
        }
        
        return $this->render('users/index', [
            'users' => $users,
            'roles' => $roles,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Show user creation form
     */
    public function create() {
        // Check if user is logged in
        Auth::requireLogin();
        
        // Only admins and managers can create users
        if (!Auth::isAdmin() && !Auth::isManager()) {
            $this->setFlash('error', 'You do not have permission to access this page');
            $this->redirect('/Document_Management_System/dashboard.php');
        }
        
        // Get roles based on user type
        if (Auth::isAdmin()) {
            // Admins can assign any role
            $roles = $this->roleModel->getAllRoles();
        } else {
            // Managers can only assign user role, not admin, manager, or auditor roles
            $roles = $this->roleModel->getRolesByNames(['user']);
        }
        
        // Get companies based on user type
        $companyModel = new Company();
        if (Auth::isAdmin()) {
            // Admins can assign users to any company
            $companies = $companyModel->getAll();
        } else {
            // Managers can only create users for their own company
            $companyId = Auth::getCompanyId();
            $companies = [$companyModel->find($companyId)];
        }
        
        return $this->render('users/create', [
            'roles' => $roles,
            'companies' => $companies,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Store a new user
     */
    public function store() {
        // Check if user is logged in
        Auth::requireLogin();
        
        // Only admins and managers can create users
        if (!Auth::isAdmin() && !Auth::isManager()) {
            $this->setFlash('error', 'You do not have permission to access this page');
            $this->redirect('/Document_Management_System/dashboard.php');
        }
        
        // Handle company ID based on user role
        if (Auth::isAdmin()) {
            // Admins can assign users to any company
            $companyId = isset($_POST['company_id']) && !empty($_POST['company_id']) 
                ? (int)$_POST['company_id'] 
                : Auth::getCompanyId();
        } else {
            // Managers can only create users for their own company
            $companyId = Auth::getCompanyId();
        }
        
        // Validate form data
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $email = $_POST['email'] ?? '';
        $firstName = $_POST['first_name'] ?? '';
        $lastName = $_POST['last_name'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $status = $_POST['status'] ?? 'active';
        $roles = $_POST['roles'] ?? [];
        
        $errors = $this->validate([
            'username' => $username,
            'password' => $password,
            'confirm_password' => $confirmPassword,
            'email' => $email,
            'first_name' => $firstName,
            'last_name' => $lastName
        ], [
            'username' => 'required|min:3|max:50',
            'password' => 'required|min:6',
            'confirm_password' => 'required',
            'email' => 'required|email',
            'first_name' => 'required',
            'last_name' => 'required'
        ]);
        
        // Check if passwords match
        if ($password !== $confirmPassword) {
            $errors['confirm_password'] = 'Passwords do not match';
        }
        
        if (!empty($errors)) {
            $this->setFlash('error', 'Please correct the errors in the form');
            $this->setFlash('errors', $errors);
            $this->redirect('/Document_Management_System/users/create.php');
        }
        
        // Create user
        $userData = [
            'username' => $username,
            'password' => $password, // Will be hashed in the model
            'email' => $email,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'phone' => $phone,
            'company_id' => $companyId,
            'status' => $status
        ];
        
        $userId = $this->userModel->createUser($userData);
        
        if ($userId) {
            // Assign roles
            if (!empty($roles)) {
                // If user is a manager, ensure they can only assign user role (not auditor)
                if (!Auth::isAdmin()) {
                    // Get the allowed role IDs (only user role for managers)
                    $allowedRoles = $this->roleModel->getRolesByNames(['user']);
                    $allowedRoleIds = array_column($allowedRoles, 'id');
                    
                    // Filter out any roles that are not allowed
                    $roles = array_filter($roles, function($roleId) use ($allowedRoleIds) {
                        return in_array($roleId, $allowedRoleIds);
                    });
                }
                
                foreach ($roles as $roleId) {
                    $this->userModel->assignRole($userId, $roleId);
                }
            }
            
            // Log the action
            $this->auditLogModel->logAction(
                Auth::getUserId(),
                'create',
                'user',
                $userId,
                'Created user: ' . $username
            );
            
            $this->setFlash('success', 'User created successfully');
            $this->redirect('/Document_Management_System/users.php');
        } else {
            $this->setFlash('error', 'Failed to create user');
            $this->redirect('/Document_Management_System/users/create.php');
        }
    }
    
    /**
     * Show user details
     */
    public function view($id) {
        // Check if user is logged in
        Auth::requireLogin();
        
        // Only admins and managers can view user profiles
        if (!Auth::isAdmin() && !Auth::isManager()) {
            $this->setFlash('error', 'You do not have permission to access this page');
            $this->redirect('/Document_Management_System/dashboard.php');
        }
        
        // Get user with basic info
        $user = $this->userModel->find($id);
        
        if (!$user) {
            $this->setFlash('error', 'User not found');
            $this->redirect('/Document_Management_System/users/index.php');
        }
        
        // Managers can only view users from their own company
        if (!Auth::isAdmin() && Auth::isManager() && $user['company_id'] != Auth::getCompanyId()) {
            $this->setFlash('error', 'You do not have permission to view this user');
            $this->redirect('/Document_Management_System/users/index.php');
        }
        
        // Get company name if company_id exists
        if (!empty($user['company_id'])) {
            $companyModel = new Company();
            $company = $companyModel->find($user['company_id']);
            if ($company) {
                $user['company_name'] = $company['name'];
            }
        }
        
        // Get user roles
        $userRoles = $this->userModel->getRoles($id);
        $user['roles'] = $userRoles; // Add roles directly to user array
        
        // Get documents created by user
        $documentModel = new Document();
        $documents = $documentModel->getDocumentsByUser($id);
        
        // Get user activity logs
        $activityLogs = $this->auditLogModel->getLogsByUser($id, 10);
        
        return $this->render('users/view', [
            'user' => $user,
            'documents' => $documents,
            'activityLogs' => $activityLogs,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Show user edit form
     */
    public function edit($id) {
        // Check if user is logged in
        Auth::requireLogin();
        
        // Only admins and managers can edit user profiles
        if (!Auth::isAdmin() && !Auth::isManager() && Auth::getUserId() != $id) {
            $this->setFlash('error', 'You do not have permission to access this page');
            $this->redirect('/Document_Management_System/dashboard.php');
        }
        
        // Get user
        $user = $this->userModel->find($id);
        
        if (!$user) {
            $this->setFlash('error', 'User not found');
            $this->redirect('/Document_Management_System/users/index.php');
        }
        
        // Managers can only edit users from their own company
        if (!Auth::isAdmin() && Auth::isManager() && $user['company_id'] != Auth::getCompanyId()) {
            $this->setFlash('error', 'You do not have permission to edit this user');
            $this->redirect('/Document_Management_System/users/index.php');
        }
        
        // Get user roles
        $userRoles = $this->userModel->getRoles($id);
        
        // Get all roles
        $roles = $this->roleModel->getAllRoles();
        
        // Get all companies
        $companyModel = new Company();
        $companies = $companyModel->getAll();
        
        return $this->render('users/edit', [
            'user' => $user,
            'userRoles' => $userRoles,
            'roles' => $roles,
            'companies' => $companies,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Update a user
     */
    public function update($id) {
        // Check if user is logged in
        Auth::requireLogin();
        
        // Only admins and managers can update user profiles
        if (!Auth::isAdmin() && !Auth::isManager() && Auth::getUserId() != $id) {
            $this->setFlash('error', 'You do not have permission to access this page');
            $this->redirect('/Document_Management_System/dashboard.php');
        }
        
        // Get user
        $user = $this->userModel->find($id);
        
        if (!$user) {
            $this->setFlash('error', 'User not found');
            $this->redirect('/Document_Management_System/users/index.php');
        }
        
        // Managers can only update users from their own company
        if (!Auth::isAdmin() && Auth::isManager() && $user['company_id'] != Auth::getCompanyId()) {
            $this->setFlash('error', 'You do not have permission to update this user');
            $this->redirect('/Document_Management_System/users/index.php');
        }
        
        // Validate form data
        $username = $_POST['username'] ?? '';
        $email = $_POST['email'] ?? '';
        $firstName = $_POST['first_name'] ?? '';
        $lastName = $_POST['last_name'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $status = $_POST['status'] ?? 'active';
        $companyId = isset($_POST['company_id']) && !empty($_POST['company_id']) 
            ? (int)$_POST['company_id'] 
            : $user['company_id'];
        
        // Get current user roles if roles not in POST (when manager is editing)
        $currentRoles = [];
        if (!isset($_POST['roles'])) {
            $userRoles = $this->roleModel->getRolesByUserId($id);
            $currentRoles = array_map(function($role) {
                return $role['id'];
            }, $userRoles);
        }
        $roles = $_POST['roles'] ?? $currentRoles;
        
        $errors = $this->validate([
            'username' => $username,
            'email' => $email,
            'first_name' => $firstName,
            'last_name' => $lastName
        ], [
            'username' => 'required|min:3|max:50',
            'email' => 'required|email',
            'first_name' => 'required',
            'last_name' => 'required'
        ]);
        
        if (!empty($errors)) {
            $this->setFlash('error', 'Please correct the errors in the form');
            $this->setFlash('errors', $errors);
            $this->redirect('/Document_Management_System/users.php?action=edit&id=' . $id);
        }
        
        // Update user
        $userData = [
            'username' => $username,
            'email' => $email,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'phone' => $phone,
            'company_id' => $companyId,
            'status' => $status
        ];
        
        // Check if password is being updated
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        if (!empty($password)) {
            if ($password !== $confirmPassword) {
                $this->setFlash('error', 'Passwords do not match');
                $this->redirect('/Document_Management_System/users.php?action=edit&id=' . $id);
            }
            
            $userData['password'] = $password; // Will be hashed in the model
        }
        
        $success = $this->userModel->update($id, $userData);
        
        if ($success) {
            // Update roles
            // First, remove all existing roles
            $this->userModel->removeAllRoles($id);
            
            // Then, assign new roles
            if (!empty($roles)) {
                foreach ($roles as $roleId) {
                    $this->userModel->assignRole($id, $roleId);
                }
            }
            
            // Log the action
            $this->auditLogModel->logAction(
                Auth::getUserId(),
                'update',
                'user',
                $id,
                'Updated user: ' . $username
            );
            
            $this->setFlash('success', 'User updated successfully');
            $this->redirect('/Document_Management_System/users.php?action=view&id=' . $id);
        } else {
            $this->setFlash('error', 'Failed to update user');
            $this->redirect('/Document_Management_System/users.php?action=edit&id=' . $id);
        }
    }
    
    /**
     * Show user deletion confirmation
     */
    public function confirmDelete($id) {
        Auth::requireAdmin();
        
        // Get user
        $user = $this->userModel->find($id);
        
        if (!$user) {
            $this->setFlash('error', 'User not found');
            $this->redirect('/Document_Management_System/users/index.php');
        }
        
        // Get document count
        $documentModel = new Document();
        $documentCount = $documentModel->countByUser($id);
        
        return $this->render('users/delete', [
            'user' => $user,
            'document_count' => $documentCount,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Delete a user
     */
    public function delete($id) {
        Auth::requireAdmin();
        
        $user = $this->userModel->find($id);
        
        if (!$user) {
            $this->setFlash('error', 'User not found');
            $this->redirect('/users/index.php');
        }
        
        // Check if user belongs to the same company
        if ($user['company_id'] != Auth::getCompanyId() && !Auth::isAdmin()) {
            $this->setFlash('error', 'You do not have permission to delete this user');
            $this->redirect('/users/index.php');
        }
        
        // Prevent deleting yourself
        if ($user['id'] == Auth::getUserId()) {
            $this->setFlash('error', 'You cannot delete your own account');
            $this->redirect('/users/index.php');
        }
        
        $success = $this->userModel->delete($id);
        
        if ($success) {
            // Log the action
            $this->auditLogModel->logAction(
                Auth::getUserId(),
                'delete',
                'user',
                $id,
                'Deleted user: ' . $user['username']
            );
            
            $this->setFlash('success', 'User deleted successfully');
        } else {
            $this->setFlash('error', 'Failed to delete user');
        }
        
        $this->redirect('/users/index.php');
    }
    
    /**
     * Show profile page for current user
     */
    public function profile() {
        Auth::requireLogin();
        
        $userId = Auth::getUserId();
        $user = $this->userModel->find($userId);
        
        // Get user roles
        $userRoles = $this->userModel->getRoles($userId);
        
        return $this->render('users/profile', [
            'user' => $user,
            'userRoles' => $userRoles,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Update current user's profile
     */
    public function updateProfile() {
        Auth::requireLogin();
        
        $userId = Auth::getUserId();
        
        // Validate form data
        $email = $_POST['email'] ?? '';
        $firstName = $_POST['first_name'] ?? '';
        $lastName = $_POST['last_name'] ?? '';
        $phone = $_POST['phone'] ?? '';
        
        $errors = $this->validate([
            'email' => $email,
            'first_name' => $firstName,
            'last_name' => $lastName
        ], [
            'email' => 'required|email',
            'first_name' => 'required',
            'last_name' => 'required'
        ]);
        
        if (!empty($errors)) {
            $this->setFlash('error', 'Please correct the errors in the form');
            $this->setFlash('errors', $errors);
            $this->redirect('/users/profile.php');
        }
        
        // Update user
        $userData = [
            'email' => $email,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'phone' => $phone
        ];
        
        // Check if password is being updated
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        if (!empty($currentPassword) && !empty($newPassword)) {
            // Verify current password
            $user = $this->userModel->find($userId);
            
            if (!password_verify($currentPassword, $user['password'])) {
                $this->setFlash('error', 'Current password is incorrect');
                $this->redirect('/users/profile.php');
            }
            
            if ($newPassword !== $confirmPassword) {
                $this->setFlash('error', 'New passwords do not match');
                $this->redirect('/users/profile.php');
            }
            
            $userData['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }
        
        $success = $this->userModel->update($userId, $userData);
        
        if ($success) {
            // Log the action
            $this->auditLogModel->logAction(
                $userId,
                'update',
                'user',
                $userId,
                'Updated profile'
            );
            
            $this->setFlash('success', 'Profile updated successfully');
        } else {
            $this->setFlash('error', 'Failed to update profile');
        }
        
        $this->redirect('/users/profile.php');
    }
}

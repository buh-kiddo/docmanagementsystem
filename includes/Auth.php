<?php
/**
 * Authentication Helper Class
 * Handles user authentication and session management
 */
class Auth {
    /**
     * Start a session if not already started
     */
    private static function startSession() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    /**
     * Login a user
     */
    public static function login($user) {
        self::startSession();
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['company_id'] = $user['company_id'];
        $_SESSION['logged_in'] = true;
        
        // Store user roles in session
        require_once __DIR__ . '/../models/User.php';
        $userModel = new User();
        $roles = $userModel->getRoles($user['id']);
        
        $_SESSION['roles'] = array_map(function($role) {
            return $role['name'];
        }, $roles);
        
        // Log the login action
        require_once __DIR__ . '/../models/AuditLog.php';
        $auditLog = new AuditLog();
        $auditLog->logAction($user['id'], 'login', 'user', $user['id'], 'User logged in');
        
        return true;
    }
    
    /**
     * Logout the current user
     */
    public static function logout() {
        self::startSession();
        
        // Log the logout action if user is logged in
        if (isset($_SESSION['user_id'])) {
            // First check if the user still exists in the database
            require_once __DIR__ . '/../models/User.php';
            $userModel = new User();
            $user = $userModel->find($_SESSION['user_id']);
            
            if ($user) {
                // Only log if the user exists
                require_once __DIR__ . '/../models/AuditLog.php';
                $auditLog = new AuditLog();
                try {
                    $auditLog->logAction($_SESSION['user_id'], 'logout', 'user', $_SESSION['user_id'], 'User logged out');
                } catch (Exception $e) {
                    // Silently handle any errors during logout logging
                    // We don't want to prevent logout if audit logging fails
                }
            }
        }
        
        // Destroy the session
        session_unset();
        session_destroy();
        
        return true;
    }
    
    /**
     * Check if user is logged in
     */
    public static function isLoggedIn() {
        self::startSession();
        
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
    
    /**
     * Get current user ID
     */
    public static function getUserId() {
        self::startSession();
        
        return $_SESSION['user_id'] ?? null;
    }
    
    /**
     * Get current user's company ID
     */
    public static function getCompanyId() {
        self::startSession();
        
        return $_SESSION['company_id'] ?? null;
    }
    
    /**
     * Check if user is logged in (alias for isLoggedIn)
     * This method is added for compatibility with code that expects check() method
     */
    public static function check() {
        return self::isLoggedIn();
    }
    
    /**
     * Check if current user has a specific role
     */
    public static function hasRole($role) {
        self::startSession();
        
        if (!isset($_SESSION['roles'])) {
            return false;
        }
        
        return in_array($role, $_SESSION['roles']);
    }
    
    /**
     * Check if current user is an admin
     */
    public static function isAdmin() {
        return self::hasRole('admin');
    }
    
    /**
     * Check if current user is a manager
     */
    public static function isManager() {
        return self::hasRole('manager');
    }
    
    /**
     * Check if current user is an auditor
     */
    public static function isAuditor() {
        return self::hasRole('auditor');
    }
    
    /**
     * Get current user data
     */
    public static function getUser() {
        if (!self::isLoggedIn()) {
            return null;
        }
        
        require_once __DIR__ . '/../models/User.php';
        $userModel = new User();
        
        return $userModel->find(self::getUserId());
    }
    
    /**
     * Require authentication to access a page
     * Redirects to login page if not authenticated
     */
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header('Location: /Document_Management_System/login.php');
            exit;
        }
    }
    
    /**
     * Require admin role to access a page
     * Redirects to dashboard with error message if not admin
     */
    public static function requireAdmin() {
        self::requireLogin();
        
        if (!self::isAdmin()) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'You do not have permission to access this page.'
            ];
            header('Location: /Document_Management_System/dashboard.php');
            exit;
        }
    }
    
    /**
     * Require manager role or admin role to access a page
     * Redirects to dashboard with error message if not manager or admin
     */
    public static function requireManager() {
        self::requireLogin();
        
        if (!self::isManager() && !self::isAdmin()) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'You do not have permission to access this page.'
            ];
            header('Location: /Document_Management_System/dashboard.php');
            exit;
        }
    }
    
    /**
     * Require specific role to access a page
     * Redirects to dashboard with error message if user doesn't have the role
     */
    public static function requireRole($role) {
        self::requireLogin();
        
        if (!self::hasRole($role)) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'You do not have permission to access this page.'
            ];
            header('Location: /Document_Management_System/dashboard.php');
            exit;
        }
    }
    
    /**
     * Get the primary role of the current user
     * Returns the first role in the following priority: admin, manager, auditor, user
     * 
     * @return string|null The user's primary role or null if not logged in
     */
    public static function getUserRole() {
        self::startSession();
        
        if (!isset($_SESSION['roles']) || empty($_SESSION['roles'])) {
            return null;
        }
        
        $priorityRoles = ['admin', 'manager', 'auditor', 'user'];
        
        foreach ($priorityRoles as $role) {
            if (in_array($role, $_SESSION['roles'])) {
                return $role;
            }
        }
        
        // If no priority role found, return the first role
        return $_SESSION['roles'][0];
    }
}

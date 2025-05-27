<?php
/**
 * Admin Authentication Helper Class
 * Handles admin authentication and session management
 */
class AdminAuth {
    /**
     * Start a session if not already started
     */
    private static function startSession() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    /**
     * Login an admin
     */
    public static function login($admin) {
        self::startSession();
        
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_logged_in'] = true;
        
        // Log the login action
        require_once __DIR__ . '/../models/Admin.php';
        $adminModel = new Admin();
        $adminModel->logAction($admin['id'], 'login', 'admin', $admin['id'], 'Admin logged in');
        
        return true;
    }
    
    /**
     * Logout the current admin
     */
    public static function logout() {
        self::startSession();
        
        // Log the logout action if admin is logged in
        if (isset($_SESSION['admin_id'])) {
            require_once __DIR__ . '/../models/Admin.php';
            $adminModel = new Admin();
            $adminModel->logAction($_SESSION['admin_id'], 'logout', 'admin', $_SESSION['admin_id'], 'Admin logged out');
        }
        
        // Destroy the admin session variables
        unset($_SESSION['admin_id']);
        unset($_SESSION['admin_username']);
        unset($_SESSION['admin_logged_in']);
        
        return true;
    }
    
    /**
     * Check if admin is logged in
     */
    public static function isLoggedIn() {
        self::startSession();
        
        return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
    }
    
    /**
     * Get current admin ID
     */
    public static function getAdminId() {
        self::startSession();
        
        return $_SESSION['admin_id'] ?? null;
    }
    
    /**
     * Get current admin data
     */
    public static function getAdmin() {
        if (!self::isLoggedIn()) {
            return null;
        }
        
        require_once __DIR__ . '/../models/Admin.php';
        $adminModel = new Admin();
        
        return $adminModel->find(self::getAdminId());
    }
    
    /**
     * Require admin authentication to access a page
     * Redirects to admin login page if not authenticated
     */
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header('Location: /Document_Management_System/admin/login.php');
            exit;
        }
    }
}
?>

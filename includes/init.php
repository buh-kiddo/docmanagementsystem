<?php
/**
 * Document Management System
 * Initialization File
 * 
 * This file handles common initialization tasks for the application
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Set error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Include common files
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/../config/database.php';

// Set default timezone
date_default_timezone_set('UTC');

// Define common constants
define('APP_NAME', 'Document Management System');
define('APP_VERSION', '1.0.0');
define('APP_URL', '/Document_Management_System');

// Helper functions
function redirect($url) {
    header("Location: " . APP_URL . $url);
    exit;
}

function getFlashMessages() {
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

function setFlashMessage($type, $message) {
    $_SESSION['flash'][$type] = $message;
}

<?php
/**
 * Document Management System
 * Get Unread Notifications Count API
 * This file provides an API endpoint for retrieving unread notification count via AJAX
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../models/Notification.php';
require_once __DIR__ . '/../includes/Auth.php';

// Set content type to JSON
header('Content-Type: application/json');

// Check if user is logged in
if (!Auth::isLoggedIn()) {
    echo json_encode([
        'success' => false,
        'message' => 'Authentication required'
    ]);
    exit;
}

// Get user ID
$userId = Auth::getUserId();

// Create notification model instance
$notificationModel = new Notification();

// Get unread notification count
$unreadCount = $notificationModel->getUnreadCount($userId);

// Return count as JSON
echo json_encode([
    'success' => true,
    'count' => $unreadCount
]);
exit;
?>

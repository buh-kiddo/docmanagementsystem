<?php
/**
 * Document Management System
 * Get User Documents API
 * This file provides an API endpoint for retrieving user documents via AJAX
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../models/Document.php';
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

// Create document model instance
$documentModel = new Document();

// Get user's documents
$documents = $documentModel->getUserDocuments($userId);

// Return documents as JSON
echo json_encode([
    'success' => true,
    'documents' => $documents
]);
exit;
?>

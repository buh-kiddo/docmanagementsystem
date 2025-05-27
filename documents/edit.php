<?php
/**
 * Document Management System
 * Document Edit Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../controllers/DocumentController.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Check if document ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Redirect to documents index if no ID provided
    header('Location: /documents/index.php');
    exit;
}

// Get document ID
$id = (int)$_GET['id'];

// Create controller instance
$documentController = new DocumentController();

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process document update
    $documentController->update($id);
} else {
    // Show document edit form
    echo $documentController->edit($id);
}

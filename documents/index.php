<?php
/**
 * Document Management System
 * Documents Index Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../controllers/DocumentController.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Get filter parameters from query string
$filters = [];

// Document type filter
if (isset($_GET['document_type']) && !empty($_GET['document_type'])) {
    $filters['document_type'] = $_GET['document_type'];
} elseif (isset($_GET['type']) && !empty($_GET['type'])) {
    // Support for 'type' parameter in URL
    $filters['document_type'] = $_GET['type'];
}

// Status filter
if (isset($_GET['status']) && !empty($_GET['status'])) {
    $filters['status'] = $_GET['status'];
}

// Client filter
if (isset($_GET['client']) && !empty($_GET['client'])) {
    $filters['client'] = $_GET['client'];
}

// Date range filters
if (isset($_GET['start_date']) && !empty($_GET['start_date'])) {
    $filters['start_date'] = $_GET['start_date'];
}

if (isset($_GET['end_date']) && !empty($_GET['end_date'])) {
    $filters['end_date'] = $_GET['end_date'];
}

// Search filter
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $filters['search'] = $_GET['search'];
}

// Create controller instance
$documentController = new DocumentController();

// Show documents index with filters
echo $documentController->index($filters);

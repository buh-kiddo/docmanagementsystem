<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session
session_start();

// Include required files
require_once __DIR__ . '/models/Document.php';
require_once __DIR__ . '/models/Company.php';
require_once __DIR__ . '/includes/Auth.php';

// Document ID to test
$id = 3; // Change this to your LPO document ID

// Get document data
$documentModel = new Document();
$document = $documentModel->getDocumentWithItems($id);

if (!$document) {
    die("Document not found");
}

// Get company data
$companyModel = new Company();
$company = $companyModel->getCompany($document['company_id'] ?? 1);

// Define the getStatusBadgeClass function if not already defined
if (!function_exists('getStatusBadgeClass')) {
    function getStatusBadgeClass($status) {
        switch ($status) {
            case 'draft': return 'secondary';
            case 'sent': return 'primary';
            case 'accepted': return 'success';
            case 'rejected': return 'danger';
            case 'completed': return 'info';
            case 'cancelled': return 'warning';
            case 'expired': return 'dark';
            default: return 'secondary';
        }
    }
}

// Include the LPO view template directly
include __DIR__ . '/views/documents/local_purchase_order/LPO-view_form.php';

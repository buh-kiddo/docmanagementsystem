<?php
/**
 * Document Creation Router
 * This file routes document creation requests to the appropriate document type file
 */

// Check if document type ID is provided
if (!isset($_GET['type']) && !isset($documentTypeId)) {
    // Redirect to document type selection if no type is specified
    header('Location: /Document_Management_System/documents/select_type.php');
    exit;
}

// Get document type ID from GET parameter or from the calling script
$documentTypeId = $documentTypeId ?? $_GET['type'] ?? null;

// Determine which document file to include based on document type
switch ($documentTypeId) {
    case 1: // Quotation
        include __DIR__ . '/create_quotation.php';
        break;
    case 2: // Purchase Order
        include __DIR__ . '/create_purchase_order.php';
        break;
    case 3: // Invoice
        include __DIR__ . '/create_invoice.php';
        break;
    case 4: // Receipt
        include __DIR__ . '/create_receipt.php';
        break;
    default:
        // If document type is not recognized, show error
        require_once __DIR__ . '/document_helper.php';
        echo displayError('Invalid document type');
        exit;
}
?>

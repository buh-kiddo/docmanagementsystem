<?php
/**
 * Purchase Order creation view
 * This file renders the modern purchase order creation form
 */

// Set document type to purchase order (2)
$documentTypeId = 2;

// Include the document helper
require_once __DIR__ . '/document_helper.php';

// Load common document data
$data = loadCommonDocumentData($documentTypeId);

// Check for errors
if (isset($data['error'])) {
    echo displayError($data['error']);
    exit;
}

// Extract data for use in the template
extract($data);

// Include the purchase order form template
include getDocumentTemplatePath($documentTypeId);
?>

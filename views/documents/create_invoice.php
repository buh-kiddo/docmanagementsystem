<?php
/**
 * Invoice creation view
 * This file renders the modern invoice creation form
 */

// Set document type to invoice (3)
$documentTypeId = 3;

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

// Include the invoice form template
include getDocumentTemplatePath($documentTypeId);
?>

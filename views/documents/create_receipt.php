<?php
/**
 * Receipt creation view
 * This file renders the modern receipt creation form
 */

// Set document type to receipt (4)
$documentTypeId = 4;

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

// Include the receipt form template
include getDocumentTemplatePath($documentTypeId);
?>

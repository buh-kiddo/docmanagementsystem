<?php
/**
 * Quotation creation view
 * This file renders the modern quotation creation form
 */

// Set document type to quotation (1)
$documentTypeId = 1;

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

// Include the quotation form template
include getDocumentTemplatePath($documentTypeId);
?>

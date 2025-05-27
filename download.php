<?php
/**
 * Document Download Handler
 * Handles secure downloading of document files
 */
require_once 'config/database.php';
require_once 'includes/Auth.php';
require_once 'models/Document.php';

// Initialize auth
Auth::init();

// Check if user is logged in
Auth::requireLogin();

// Get the document ID and type from the URL
$documentId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$fileType = isset($_GET['type']) ? $_GET['type'] : 'pdf';

// Validate file type
if (!in_array($fileType, ['pdf', 'html'])) {
    die('Invalid file type requested');
}

// Check if document ID is valid
if ($documentId <= 0) {
    die('Invalid document ID');
}

// Get the document
$documentModel = new Document();
$document = $documentModel->getById($documentId);

// Check if document exists
if (!$document) {
    die('Document not found');
}

// Check if user has permission to view this document
$userId = Auth::getUserId();
$companyId = Auth::getCompanyId();

// Only allow access if the document belongs to the user's company
if ($document['company_id'] != $companyId) {
    die('You do not have permission to access this document');
}

// Define the file path
$storageDir = __DIR__ . '/storage/app/documents';
$filename = $document['document_number'] . '.' . $fileType;
$filepath = $storageDir . '/' . $filename;

// Check if file exists
if (!file_exists($filepath)) {
    die('File not found. Please generate the document first.');
}

// Set appropriate headers for file download
header('Content-Description: File Transfer');

if ($fileType == 'pdf') {
    header('Content-Type: application/pdf');
} else {
    header('Content-Type: text/html');
}

// Set the file to be downloaded rather than displayed in browser
header('Content-Disposition: attachment; filename="' . $document['document_type_name'] . ' - ' . $document['document_number'] . '.' . $fileType . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($filepath));

// Clear output buffer
ob_clean();
flush();

// Read the file and output it to the browser
readfile($filepath);
exit;

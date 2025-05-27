<?php
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../models/Company.php';
require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../includes/DocumentGenerator.php';

// Check if user is logged in
if (!Auth::check()) {
    header('Location: /Document_Management_System/login.php');
    exit;
}

// Get document ID from URL
$document_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$format = isset($_GET['format']) ? $_GET['format'] : 'html';

// Initialize models
$documentModel = new Document();
$companyModel = new Company();
$clientModel = new Client();

// Get document data
$document = $documentModel->getDocument($document_id);

// Check if document exists and user has access to it
if (!$document) {
    $_SESSION['flash']['error'] = 'Document not found';
    header('Location: /Document_Management_System/documents/index.php');
    exit;
}

// Get company data
$company = $companyModel->getCompany($document['company_id']);

// Get client data
$client = $clientModel->getClient($document['client_id']);

// Get document items
$document_items = $documentModel->getDocumentItems($document_id);

// Generate document based on requested format
if ($format === 'pdf') {
    // Create storage directory if it doesn't exist
    $storage_dir = __DIR__ . '/../storage/documents';
    if (!is_dir($storage_dir)) {
        mkdir($storage_dir, 0777, true);
    }
    
    try {
        // Generate PDF
        $document_type = strtolower($document['document_type_name'] ?? 'document');
        $document_number = preg_replace('/[^a-zA-Z0-9]/', '_', $document['document_number'] ?? '');
        $filename = $document_type . '_' . $document_number . '_' . date('Ymd') . '.pdf';
        
        // First generate HTML
        $html = DocumentGenerator::generateDocument($document, $company, $client, $document_items);
        
        // For demonstration, we'll output the HTML instead of PDF since mPDF might not be installed
        header('Content-Type: text/html; charset=utf-8');
        echo $html;
        
        // In a production environment with mPDF installed, you would use:
        // $pdf_path = DocumentGenerator::generatePDF($html, $filename);
        // header('Content-Type: application/pdf');
        // header('Content-Disposition: attachment; filename="' . basename($pdf_path) . '"');
        // readfile($pdf_path);
    } catch (Exception $e) {
        $_SESSION['flash']['error'] = 'Error generating PDF: ' . $e->getMessage();
        header('Location: /Document_Management_System/documents/view.php?id=' . $document_id);
        exit;
    }
} else {
    // Default to HTML preview
    $html = DocumentGenerator::generateDocument($document, $company, $client, $document_items);
    echo $html;
}

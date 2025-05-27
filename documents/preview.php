<?php
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../models/Company.php';
require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../models/DocumentType.php';
require_once __DIR__ . '/../includes/DocumentGenerator.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
if (!Auth::check()) {
    header('Location: /Document_Management_System/login.php');
    exit;
}

// Get document ID from URL
$document_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Initialize models
$documentModel = new Document();
$companyModel = new Company();
$clientModel = new Client();
$documentTypeModel = new DocumentType();

// Get document data
$document = $documentModel->getDocument($document_id);

// Check if document exists and user has access to it
if (!$document) {
    $_SESSION['flash']['error'] = 'Document not found';
    header('Location: /Document_Management_System/documents/index.php');
    exit;
}

// Check if user has access to this document
$companyId = Auth::getCompanyId();
if (!Auth::isAdmin() && $document['company_id'] != $companyId) {
    $_SESSION['flash']['error'] = 'You do not have permission to view this document';
    header('Location: /Document_Management_System/documents/index.php');
    exit;
}

// Get company data
$company = $companyModel->getCompany($document['company_id']);

// Get client data
$client = $clientModel->getClient($document['client_id']);

// Get document type
$documentType = $documentTypeModel->getType($document['document_type_id']);

// Enhance document data with document type name
$document['document_type_name'] = $documentType['name'] ?? 'Document';

// Get document items
$document_items = $documentModel->getDocumentItems($document_id);

// Format document items for the template
$formattedItems = [];
foreach ($document_items as $item) {
    $formattedItems[] = [
        'description' => $item['description'],
        'quantity' => $item['quantity'],
        'unit_price' => $item['unit_price'],
        'total' => $item['amount']
    ];
}

// Generate document preview
$html = DocumentGenerator::previewDocument($document, $company, $client, $formattedItems);

// Display the preview
echo $html;

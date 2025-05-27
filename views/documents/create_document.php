<?php
/**
 * Universal Document Creation View
 * This file dynamically renders the appropriate document creation form based on the document type
 */

// Check if document type ID is provided
if (!isset($_GET['type']) && !isset($documentTypeId)) {
    // Redirect to document type selection if no type is specified
    header('Location: /Document_Management_System/documents/select_type.php');
    exit;
}

// Get document type ID from GET parameter or from the calling script
$documentTypeId = $documentTypeId ?? $_GET['type'] ?? null;

// Check if user is logged in
require_once __DIR__ . '/../../includes/Auth.php';
Auth::requireLogin();

// Get document type
require_once __DIR__ . '/../../models/DocumentType.php';
$documentTypeModel = new DocumentType();
$documentType = $documentTypeModel->getType($documentTypeId);

if (!$documentType) {
    // Redirect to document type selection if invalid type is specified
    header('Location: /Document_Management_System/documents/select_type.php');
    exit;
}

// Set document type name
$documentTypeName = $documentType['name'] ?? '';

// Get company data
require_once __DIR__ . '/../../models/Company.php';
$companyModel = new Company();
$company = $companyModel->getCompany(Auth::getCompanyId());

// Get client data for dropdown
require_once __DIR__ . '/../../models/Client.php';
$clientModel = new Client();
$clients = $clientModel->getClientsByCompany(Auth::getCompanyId());

// Generate document number
require_once __DIR__ . '/../../models/Document.php';
$documentModel = new Document();
$documentNumber = $documentModel->generateDocumentNumber($documentTypeId);

// Set default document date to today
$documentDate = date('Y-m-d');

// Get shipping address from URL parameters if available
$shippingAddress = isset($_GET['shipping_address']) ? $_GET['shipping_address'] : '';

// Determine which form template to include based on document type
$formTemplate = '';
switch ($documentTypeId) {
    case 1: // Quotation
        $formTemplate = __DIR__ . '/quotation/Quotation-create_form.php';
        break;
    case 2: // Purchase Order
        $formTemplate = __DIR__ . '/local_purchase_order/LPO-create_form.php';
        break;
    case 3: // Invoice
        $formTemplate = __DIR__ . '/invoice/Invoice-create_form.php';
        break;
    case 4: // Receipt
        $formTemplate = __DIR__ . '/receipt/Receipt-create_form.php';
        break;
    default:
        // Fallback to the standard document form if no specific template exists
        $formTemplate = __DIR__ . '/create.php';
}

// Include the appropriate form template
if (file_exists($formTemplate)) {
    include $formTemplate;
} else {
    // Fallback message if template doesn't exist
    echo '<div class="alert alert-danger">
            <h4>Error: Document Template Not Found</h4>
            <p>The template for this document type could not be found. Please contact your system administrator.</p>
            <a href="/Document_Management_System/documents/select_type.php" class="btn btn-primary">Go Back</a>
          </div>';
}
?>

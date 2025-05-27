<?php
/**
 * Document Helper
 * Contains shared functions and utilities for document creation and management
 */

/**
 * Load common document data needed for all document types
 * 
 * @param int $documentTypeId The document type ID
 * @return array Common data for document creation
 */
function loadCommonDocumentData($documentTypeId) {
    // Check if user is logged in
    require_once __DIR__ . '/../../includes/Auth.php';
    Auth::requireLogin();
    
    // Get document type
    require_once __DIR__ . '/../../models/DocumentType.php';
    $documentTypeModel = new DocumentType();
    $documentType = $documentTypeModel->getType($documentTypeId);
    
    if (!$documentType) {
        return [
            'error' => 'Invalid document type'
        ];
    }
    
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
    
    // Return common data
    return [
        'documentType' => $documentType,
        'documentTypeName' => $documentType['name'] ?? '',
        'documentTypeId' => $documentTypeId,
        'company' => $company,
        'clients' => $clients,
        'documentNumber' => $documentNumber,
        'documentDate' => $documentDate,
        'shippingAddress' => $shippingAddress
    ];
}

/**
 * Get the template path for a document type
 * 
 * @param int $documentTypeId The document type ID
 * @return string Path to the document template
 */
function getDocumentTemplatePath($documentTypeId) {
    switch ($documentTypeId) {
        case 1: // Quotation
            return __DIR__ . '/quotation/Quotation-create_form.php';
        case 2: // Purchase Order
            return __DIR__ . '/local_purchase_order/LPO-create_form.php';
        case 3: // Invoice
            return __DIR__ . '/invoice/Invoice-create_form.php';
        case 4: // Receipt
            return __DIR__ . '/receipt/Receipt-create_form.php';
        default:
            return __DIR__ . '/create.php';
    }
}

/**
 * Display error message
 * 
 * @param string $message Error message to display
 * @return string HTML for error message
 */
function displayError($message) {
    return '<div class="alert alert-danger">
              <h4>Error</h4>
              <p>' . htmlspecialchars($message) . '</p>
              <a href="/Document_Management_System/documents/select_type.php" class="btn btn-primary">Go Back</a>
            </div>';
}
?>

<?php
/**
 * Quotation creation view
 * This file renders the modern quotation creation form
 */

// Set document type to quotation (1)
$documentTypeId = 1;
$documentTypeName = 'Quotation';

// Check if user is logged in
require_once __DIR__ . '/../../includes/Auth.php';
Auth::requireLogin();

// Get company data
require_once __DIR__ . '/../../models/Company.php';
$companyModel = new Company();
$company = $companyModel->getCompany(Auth::getCompanyId());

// Get client data for dropdown
require_once __DIR__ . '/../../models/Client.php';
$clientModel = new Client();
$clients = $clientModel->getClientsByCompany(Auth::getCompanyId());

// Get document type
require_once __DIR__ . '/../../models/DocumentType.php';
$documentTypeModel = new DocumentType();
$documentType = $documentTypeModel->getType($documentTypeId);

// Generate document number
require_once __DIR__ . '/../../models/Document.php';
$documentModel = new Document();
$documentNumber = $documentModel->generateDocumentNumber($documentTypeId);

// Set default document date to today
$documentDate = date('Y-m-d');

// Get shipping address from URL parameters if available
$shippingAddress = isset($_GET['shipping_address']) ? $_GET['shipping_address'] : '';

// Include the quotation form template
include __DIR__ . '/quotation/Quotation-create_form.php';
?>

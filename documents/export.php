<?php
/**
 * Document Management System
 * Document Export Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/PdfGenerator.php';
require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../models/Company.php';
require_once __DIR__ . '/../models/AuditLog.php';

// Check if user is logged in
Auth::requireLogin();

// Check if document ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Redirect to documents index if document ID is missing
    header('Location: /documents/index.php');
    exit;
}

// Get document ID and format
$id = (int)$_GET['id'];
$format = $_GET['format'] ?? 'pdf';

// Create model instance
$documentModel = new Document();

// Get the document
$document = $documentModel->getDocument($id);

// Check if document exists
if (!$document) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Document not found'
    ];
    header('Location: /documents/index.php');
    exit;
}

// Check if user has permission to access this document
if ($document['company_id'] != Auth::getCompanyId() && !Auth::isAdmin()) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'You do not have permission to access this document'
    ];
    header('Location: /documents/index.php');
    exit;
}

// Get document items
$items = $documentModel->getDocumentItems($id);
$document['items'] = $items;

// Get document type
$documentType = $documentModel->getDocumentType($document['document_type_id']);
$document['document_type_name'] = $documentType['name'];

// Get client information
$clientModel = new Client();
$client = $clientModel->getClient($document['client_id']);
$document['client_name'] = $client['name'];
$document['client_address'] = $client['address'];
$document['client_phone'] = $client['phone'];
$document['client_email'] = $client['email'];

// Get company information
$companyModel = new Company();
$company = $companyModel->getCompany($document['company_id']);
$document['company_name'] = $company['name'];
$document['company_address'] = $company['address'];
$document['company_phone'] = $company['phone'];
$document['company_email'] = $company['email'];

// Log this action
$auditLogModel = new AuditLog();
$auditLogModel->log(
    Auth::getUserId(),
    'document',
    'export',
    $id,
    "Exported document {$document['document_number']} in $format format"
);

// Handle different export formats
switch ($format) {
    case 'pdf':
        exportAsPdf($document);
        break;
    case 'csv':
        exportAsCsv($document);
        break;
    case 'json':
        exportAsJson($document);
        break;
    case 'xml':
        exportAsXml($document);
        break;
    default:
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Invalid export format'
        ];
        header('Location: /documents/view.php?id=' . $id);
        exit;
}

/**
 * Export document as PDF
 * 
 * @param array $document Document data
 */
function exportAsPdf($document) {
    // Get company and client data
    require_once __DIR__ . '/../models/Company.php';
    require_once __DIR__ . '/../models/Client.php';
    
    $companyModel = new Company();
    $clientModel = new Client();
    
    $company = $companyModel->getCompany($document['company_id']);
    $client = $clientModel->getClient($document['client_id']);
    $items = $document['items'];
    
    // Start output buffering
    ob_start();
    
    // Include the appropriate template based on document type
    switch ($document['document_type_name']) {
        case 'Invoice':
            include __DIR__ . '/../views/documents/pdf/invoice_template.php';
            break;
        case 'Local Purchase Order':
        case 'LPO':
            include __DIR__ . '/../views/documents/pdf/lpo_template.php';
            break;
        case 'Receipt':
            include __DIR__ . '/../views/documents/pdf/receipt_template.php';
            break;
        case 'Delivery Note':
            include __DIR__ . '/../views/documents/pdf/delivery_note_template.php';
            break;
        case 'Quotation':
            include __DIR__ . '/../views/documents/pdf/quotation_template.php';
            break;
        default:
            // If no specific template exists, generate a generic printable document
            generatePrintableDocument($document, $company, $client, $items);
            break;
    }
    
    // Get the HTML content
    $htmlContent = ob_get_clean();
    
    // Set headers for HTML display
    header('Content-Type: text/html; charset=utf-8');
    
    // Output the HTML content
    echo $htmlContent;
    exit;
}

/**
 * Generate a printable document when no specific template exists
 */
function generatePrintableDocument($document, $company, $client, $items) {
    ?><!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= htmlspecialchars($document['document_type_name']) ?> #<?= htmlspecialchars($document['document_number']) ?></title>
        <style>
            body {
                font-family: Arial, sans-serif;
                line-height: 1.6;
                color: #333;
                max-width: 800px;
                margin: 0 auto;
                padding: 20px;
            }
            .header {
                display: flex;
                justify-content: space-between;
                margin-bottom: 30px;
            }
            .logo {
                max-width: 200px;
                max-height: 100px;
            }
            .document-title {
                font-size: 24px;
                font-weight: bold;
                margin-bottom: 5px;
            }
            .document-number {
                font-size: 16px;
                margin-bottom: 20px;
            }
            .section {
                margin-bottom: 20px;
            }
            .section-title {
                font-weight: bold;
                margin-bottom: 5px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin: 20px 0;
            }
            th, td {
                border: 1px solid #ddd;
                padding: 8px 12px;
                text-align: left;
            }
            th {
                background-color: #f2f2f2;
            }
            .amount-column {
                text-align: right;
            }
            .totals {
                width: 300px;
                margin-left: auto;
            }
            .totals td:first-child {
                text-align: right;
                font-weight: bold;
            }
            .totals td:last-child {
                text-align: right;
            }
            .notes, .terms {
                margin-top: 30px;
            }
            @media print {
                body {
                    padding: 0;
                    margin: 0;
                }
                .print-button {
                    display: none;
                }
            }
        </style>
    </head>
    <body>
        <div class="print-button" style="text-align: right; margin-bottom: 20px;">
            <button onclick="window.print()">Print Document</button>
        </div>
        
        <div class="header">
            <div>
                <?php if (!empty($document['logo_path'])): ?>
                    <img src="<?= htmlspecialchars($document['logo_path']) ?>" alt="Company Logo" class="logo">
                <?php elseif (!empty($company['logo'])): ?>
                    <img src="<?= htmlspecialchars($company['logo']) ?>" alt="Company Logo" class="logo">
                <?php endif; ?>
                <div>
                    <strong><?= htmlspecialchars($company['name']) ?></strong><br>
                    <?= nl2br(htmlspecialchars($company['address'] ?? '')) ?>
                </div>
            </div>
            <div style="text-align: right;">
                <div class="document-title"><?= htmlspecialchars($document['document_type_name']) ?></div>
                <div class="document-number">#<?= htmlspecialchars($document['document_number']) ?></div>
                <div>
                    <strong>Date:</strong> <?= date('F j, Y', strtotime($document['issue_date'])) ?><br>
                    <?php if (!empty($document['due_date'])): ?>
                        <strong>Due Date:</strong> <?= date('F j, Y', strtotime($document['due_date'])) ?><br>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="section">
            <div class="section-title">Bill To:</div>
            <div>
                <strong><?= htmlspecialchars($client['name']) ?></strong><br>
                <?= nl2br(htmlspecialchars($client['address'] ?? '')) ?><br>
                <?php if (!empty($client['email'])): ?>
                    Email: <?= htmlspecialchars($client['email']) ?><br>
                <?php endif; ?>
                <?php if (!empty($client['phone'])): ?>
                    Phone: <?= htmlspecialchars($client['phone']) ?>
                <?php endif; ?>
            </div>
        </div>
        
        <?php if (!empty($document['title'])): ?>
        <div class="section">
            <div class="section-title">Subject:</div>
            <div><?= htmlspecialchars($document['title']) ?></div>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($items)): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Description</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $index => $item): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($item['description']) ?></td>
                    <td><?= number_format($item['quantity'], 2) ?></td>
                    <td class="amount-column">KES <?= number_format($item['unit_price'], 2) ?></td>
                    <td class="amount-column">KES <?= number_format($item['amount'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <table class="totals">
            <tr>
                <td>Subtotal:</td>
                <td>KES <?= number_format($document['subtotal'], 2) ?></td>
            </tr>
            <?php if (!empty($document['discount_amount']) && $document['discount_amount'] > 0): ?>
            <tr>
                <td>Discount:</td>
                <td>KES <?= number_format($document['discount_amount'], 2) ?></td>
            </tr>
            <?php endif; ?>
            <?php if (!empty($document['tax_amount']) && $document['tax_amount'] > 0): ?>
            <tr>
                <td>Tax:</td>
                <td>KES <?= number_format($document['tax_amount'], 2) ?></td>
            </tr>
            <?php endif; ?>
            <tr>
                <td>Total:</td>
                <td><strong>KES <?= number_format($document['total_amount'], 2) ?></strong></td>
            </tr>
        </table>
        <?php endif; ?>
        
        <?php if (!empty($document['notes'])): ?>
        <div class="notes">
            <div class="section-title">Notes:</div>
            <div><?= nl2br(htmlspecialchars($document['notes'])) ?></div>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($document['terms_conditions'])): ?>
        <div class="terms">
            <div class="section-title">Terms & Conditions:</div>
            <div><?= nl2br(htmlspecialchars($document['terms_conditions'])) ?></div>
        </div>
        <?php endif; ?>
    </body>
    </html>
    <?php
}
    exit;

/**
 * Export document as CSV
 * 
 * @param array $document Document data
 */
function exportAsCsv($document) {
    // Set headers for CSV download
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $document['document_number'] . '.csv"');
    
    // Create a file handle for output
    $output = fopen('php://output', 'w');
    
    // Add document header information
    fputcsv($output, ['Document Type', $document['document_type_name']]);
    fputcsv($output, ['Document Number', $document['document_number']]);
    fputcsv($output, ['Status', $document['status']]);
    fputcsv($output, ['Issue Date', $document['issue_date']]);
    fputcsv($output, ['Due Date', $document['due_date'] ?? 'N/A']);
    fputcsv($output, ['Company', $document['company_name']]);
    fputcsv($output, ['Client', $document['client_name']]);
    fputcsv($output, ['Title', $document['title']]);
    fputcsv($output, ['Description', $document['description']]);
    
    // Add a blank line
    fputcsv($output, []);
    
    // Add items header
    fputcsv($output, ['Item', 'Description', 'Quantity', 'Unit Price', 'Tax Rate', 'Discount Rate', 'Amount']);
    
    // Add items
    foreach ($document['items'] as $index => $item) {
        fputcsv($output, [
            $index + 1,
            $item['description'],
            $item['quantity'],
            $item['unit_price'],
            $item['tax_rate'],
            $item['discount_rate'],
            $item['amount']
        ]);
    }
    
    // Add a blank line
    fputcsv($output, []);
    
    // Add totals
    fputcsv($output, ['Subtotal', '', '', '', '', '', $document['subtotal']]);
    if ($document['tax_amount'] > 0) {
        fputcsv($output, ['Tax', '', '', '', '', '', $document['tax_amount']]);
    }
    if ($document['discount_amount'] > 0) {
        fputcsv($output, ['Discount', '', '', '', '', '', $document['discount_amount']]);
    }
    fputcsv($output, ['Total', '', '', '', '', '', $document['total_amount']]);
    
    // Add notes and terms
    if (!empty($document['notes'])) {
        fputcsv($output, []);
        fputcsv($output, ['Notes', $document['notes']]);
    }
    
    if (!empty($document['terms_conditions'])) {
        fputcsv($output, []);
        fputcsv($output, ['Terms and Conditions', $document['terms_conditions']]);
    }
    
    // Close the file handle
    fclose($output);
    exit;
}

/**
 * Export document as JSON
 * 
 * @param array $document Document data
 */
function exportAsJson($document) {
    // Set headers for JSON download
    header('Content-Type: application/json');
    header('Content-Disposition: attachment; filename="' . $document['document_number'] . '.json"');
    
    // Encode the document as JSON
    echo json_encode($document, JSON_PRETTY_PRINT);
    exit;
}

/**
 * Export document as XML
 * 
 * @param array $document Document data
 */
function exportAsXml($document) {
    // Set headers for XML download
    header('Content-Type: application/xml');
    header('Content-Disposition: attachment; filename="' . $document['document_number'] . '.xml"');
    
    // Create a new XML document
    $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><document></document>');
    
    // Add document metadata
    $xml->addChild('document_number', $document['document_number']);
    $xml->addChild('document_type', $document['document_type_name']);
    $xml->addChild('status', $document['status']);
    $xml->addChild('issue_date', $document['issue_date']);
    if (!empty($document['due_date'])) {
        $xml->addChild('due_date', $document['due_date']);
    }
    $xml->addChild('title', $document['title']);
    $xml->addChild('description', $document['description']);
    
    // Add company information
    $company = $xml->addChild('company');
    $company->addChild('name', $document['company_name']);
    $company->addChild('address', $document['company_address']);
    $company->addChild('phone', $document['company_phone']);
    $company->addChild('email', $document['company_email']);
    
    // Add client information
    $client = $xml->addChild('client');
    $client->addChild('name', $document['client_name']);
    $client->addChild('address', $document['client_address']);
    $client->addChild('phone', $document['client_phone']);
    $client->addChild('email', $document['client_email']);
    
    // Add items
    $items = $xml->addChild('items');
    foreach ($document['items'] as $item) {
        $xmlItem = $items->addChild('item');
        $xmlItem->addChild('description', $item['description']);
        $xmlItem->addChild('quantity', $item['quantity']);
        $xmlItem->addChild('unit_price', $item['unit_price']);
        $xmlItem->addChild('tax_rate', $item['tax_rate']);
        $xmlItem->addChild('discount_rate', $item['discount_rate']);
        $xmlItem->addChild('amount', $item['amount']);
    }
    
    // Add financials
    $financials = $xml->addChild('financials');
    $financials->addChild('subtotal', $document['subtotal']);
    $financials->addChild('tax_amount', $document['tax_amount']);
    $financials->addChild('discount_amount', $document['discount_amount']);
    $financials->addChild('total_amount', $document['total_amount']);
    
    // Add notes and terms
    if (!empty($document['notes'])) {
        $xml->addChild('notes', $document['notes']);
    }
    
    if (!empty($document['terms_conditions'])) {
        $xml->addChild('terms_conditions', $document['terms_conditions']);
    }
    
    // Output the XML
    echo $xml->asXML();
    exit;
}
?>

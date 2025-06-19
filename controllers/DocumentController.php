<?php
/**
 * Document Controller
 * Handles document-related operations
 */
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../models/DocumentType.php';
require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../models/Company.php';
require_once __DIR__ . '/../models/DocumentApproval.php';
require_once __DIR__ . '/../models/ApprovalWorkflow.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../includes/PDFGenerator.php';

class DocumentController extends Controller {
    protected $documentModel;
    protected $documentTypeModel;
    protected $clientModel;
    protected $companyModel;
    protected $documentApprovalModel;
    protected $approvalWorkflowModel;
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->documentModel = new Document();
        $this->documentTypeModel = new DocumentType();
        $this->clientModel = new Client();
        $this->companyModel = new Company();
        $this->documentApprovalModel = new DocumentApproval();
        $this->approvalWorkflowModel = new ApprovalWorkflow();
    }
    
    /**
     * Display documents index
     * 
     * @param array $filters Optional filters for documents
     * @return string Rendered view
     */
    public function index($filters = []) {
        Auth::requireLogin();
        
        // Get company ID from session
        $companyId = Auth::getCompanyId();
        
        // Get document types for filter dropdown
        $documentTypes = $this->documentTypeModel->getAllTypes();
        
        // Get clients for filter dropdown
        $clients = $this->clientModel->getClientsByCompany($companyId);
        
        // Apply filters
        $documentTypeId = $filters['document_type'] ?? null;
        $status = $filters['status'] ?? null;
        $clientId = $filters['client'] ?? null;
        $startDate = $filters['start_date'] ?? null;
        $endDate = $filters['end_date'] ?? null;
        $search = $filters['search'] ?? null;
        
        // Get documents based on filters
        $documents = $this->documentModel->getDocumentsByCompany(
            $companyId,
            $status,
            $documentTypeId,
            $clientId,
            $startDate,
            $endDate
        );
        
        // Apply search filter if provided
        if (!empty($search)) {
            $documents = array_filter($documents, function($document) use ($search) {
                // Search in document number, client name, and document title
                return (
                    stripos($document['document_number'], $search) !== false ||
                    stripos($document['client_name'], $search) !== false ||
                    stripos($document['title'], $search) !== false
                );
            });
        }
        
        // Check for active approval processes
        foreach ($documents as &$document) {
            $activeApproval = $this->documentApprovalModel->getActiveApprovalByDocument($document['id']);
            if ($activeApproval) {
                $document['has_active_approval'] = true;
                $document['approval_id'] = $activeApproval['id'];
            } else {
                $document['has_active_approval'] = false;
            }
        }
        
        // Render the view
        return $this->render('documents/index', [
            'documents' => $documents,
            'documentTypes' => $documentTypes,
            'clients' => $clients,
            'filters' => $filters,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Show document creation form
     */
    /**
     * Create document - alias for backward compatibility
     */
    public function createDocument($documentTypeId) {
        return $this->create($documentTypeId);
    }
    
    /**
     * Show document creation form
     */
    public function create($documentTypeId) {
        Auth::requireLogin();
        
        // Get document type
        $documentType = $this->documentTypeModel->getType($documentTypeId);
        
        if (!$documentType) {
            $this->setFlash('error', 'Invalid document type');
            $this->redirect('/documents/select_type.php');
        }
        
        // Get company ID from session
        $companyId = Auth::getCompanyId();
        
        // Get clients for dropdown
        $clients = $this->clientModel->getClientsByCompany($companyId);
        
        // Get company data
        $company = $this->companyModel->getCompany($companyId);
        
        // Generate document number
        $documentNumber = $this->documentModel->generateDocumentNumber($documentTypeId);
        
        // Set default document date to today
        $documentDate = date('Y-m-d');
        
        // Set form action based on document type
        $formAction = "/Document_Management_System/documents/store.php?type={$documentTypeId}";
        
        // Render the appropriate view based on document type
        $viewName = '';
        switch ($documentTypeId) {
            case 1: // Quotation
                $viewName = 'documents/create_quotation';
                break;
            case 2: // Purchase Order
                $viewName = 'documents/create_purchase_order';
                break;
            case 3: // Invoice
                $viewName = 'documents/create_invoice';
                break;
            case 4: // Delivery Note
                $viewName = 'documents/create_delivery_note';
                break;
            case 5: // Receipt
                $viewName = 'documents/create_receipt';
                break;
            default:
                $viewName = 'documents/create';
        }
        
        return $this->render($viewName, [
            'documentType' => $documentType,
            'clients' => $clients,
            'company' => $company,
            'documentNumber' => $documentNumber,
            'documentDate' => $documentDate,
            'formAction' => $formAction,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Store a new document
     */
    public function store($documentTypeId = null) {
        // If documentTypeId is not provided, get it from POST data
        if ($documentTypeId === null) {
            $documentTypeId = $_POST['document_type_id'] ?? null;
            
            if (!$documentTypeId) {
                $this->setFlash('error', 'Document type is required');
                $this->redirect('/documents/select_type.php');
                return;
            }
        }
        Auth::requireLogin();
        
        // Debug log file
        $debugLogFile = __DIR__ . '/../debug_document_creation.log';
        file_put_contents($debugLogFile, "\n\n[" . date('Y-m-d H:i:s') . "] Creating new document of type: {$documentTypeId}\n", FILE_APPEND);
        
        // Log the POST data for debugging
        file_put_contents($debugLogFile, "POST data: " . print_r($_POST, true) . "\n", FILE_APPEND);
        file_put_contents($debugLogFile, "FILES data: " . print_r($_FILES, true) . "\n", FILE_APPEND);
        
        // Validate input
        $userId = Auth::getUserId();
        $companyId = Auth::getCompanyId();
        $clientId = $_POST['client_id'] ?? null;
        
        // Get form data
        $title = $_POST['title'] ?? '';
        // Handle both document_date and issue_date field names
        $documentDate = $_POST['document_date'] ?? $_POST['issue_date'] ?? date('Y-m-d');
        $validUntil = $_POST['valid_until'] ?? null;
        $reference = $_POST['reference'] ?? '';
        $notes = $_POST['notes'] ?? '';
        // Handle both terms and terms_conditions field names
        $terms = $_POST['terms'] ?? $_POST['terms_conditions'] ?? '';
        $fromDetails = $_POST['from_details'] ?? '';
        $toDetails = $_POST['to_details'] ?? '';
        $shipTo = $_POST['ship_to'] ?? '';
        
        // Get line items
        $itemDescriptions = $_POST['item_description'] ?? [];
        $itemQuantities = $_POST['item_quantity'] ?? [];
        $itemUnitPrices = $_POST['item_unit_price'] ?? [];
        $itemTaxRates = $_POST['item_tax_rate'] ?? [];
        $itemDiscountRates = $_POST['item_discount_rate'] ?? [];
        
        // Validation rules based on document type
        $rules = [
            'client_id' => 'required|numeric'
        ];
        
        // Additional validation for specific document types
        if ($documentTypeId == 1) { // Quotation
            $rules = [
                'client_id' => 'required|numeric',
                'title' => 'required',
                'document_date' => 'required'
            ];
        }
        
        // Process items
        // Check if we have direct values from hidden fields first
        $subtotal = isset($_POST['subtotal_value']) ? floatval($_POST['subtotal_value']) : 0;
        $taxAmount = isset($_POST['tax_amount_value']) ? floatval($_POST['tax_amount_value']) : 0;
        $discountAmount = isset($_POST['discount_amount_value']) ? floatval($_POST['discount_amount_value']) : 0;
        $shippingAmount = isset($_POST['shipping_amount_value']) ? floatval($_POST['shipping_amount_value']) : 0;
        $totalAmount = isset($_POST['total_value']) ? floatval($_POST['total_value']) : 0;
        
        // Log the values from hidden fields
        file_put_contents($debugLogFile, "Values from hidden fields:\n", FILE_APPEND);
        file_put_contents($debugLogFile, "- Subtotal: $subtotal\n", FILE_APPEND);
        file_put_contents($debugLogFile, "- Tax Amount: $taxAmount\n", FILE_APPEND);
        file_put_contents($debugLogFile, "- Discount Amount: $discountAmount\n", FILE_APPEND);
        file_put_contents($debugLogFile, "- Shipping Amount: $shippingAmount\n", FILE_APPEND);
        file_put_contents($debugLogFile, "- Total Amount: $totalAmount\n", FILE_APPEND);
        
        // Check for form-level tax, discount, and shipping values
        if (isset($_POST['tax_rate']) && isset($_POST['tax_type'])) {
            $taxRate = floatval(preg_replace('/[^0-9.]/', '', $_POST['tax_rate']));
            $taxType = $_POST['tax_type'];
            
            if ($taxType === 'percentage') {
                // Calculate tax as percentage of subtotal
                file_put_contents($debugLogFile, "Using percentage tax rate: {$taxRate}%\n", FILE_APPEND);
            } else {
                // Fixed amount tax
                $taxAmount = $taxRate;
                file_put_contents($debugLogFile, "Using fixed tax amount: {$taxAmount}\n", FILE_APPEND);
            }
        }
        
        if (isset($_POST['discount_rate']) && isset($_POST['discount_type'])) {
            $discountRate = floatval(preg_replace('/[^0-9.]/', '', $_POST['discount_rate']));
            $discountType = $_POST['discount_type'];
            
            if ($discountType === 'percentage') {
                // Calculate discount as percentage of subtotal
                file_put_contents($debugLogFile, "Using percentage discount rate: {$discountRate}%\n", FILE_APPEND);
            } else {
                // Fixed amount discount
                $discountAmount = $discountRate;
                file_put_contents($debugLogFile, "Using fixed discount amount: {$discountAmount}\n", FILE_APPEND);
            }
        }
        
        if (isset($_POST['shipping_amount'])) {
            // Clean shipping value - remove currency prefix (e.g., "KES 100.00" -> "100.00")
            $cleanShipping = preg_replace('/[^0-9.]/', '', $_POST['shipping_amount']);
            $shippingAmount = floatval($cleanShipping);
            file_put_contents($debugLogFile, "Shipping amount: {$shippingAmount}\n", FILE_APPEND);
        } else if (isset($_POST['shipping'])) { // Backward compatibility
            // Clean shipping value - remove currency prefix (e.g., "KES 100.00" -> "100.00")
            $cleanShipping = preg_replace('/[^0-9.]/', '', $_POST['shipping']);
            $shippingAmount = floatval($cleanShipping);
            file_put_contents($debugLogFile, "Shipping amount (from 'shipping' field): {$shippingAmount}\n", FILE_APPEND);
        }
        
        $items = [];
        for ($i = 0; $i < count($itemDescriptions); $i++) {
            // Skip empty items and default items
            if (empty($itemDescriptions[$i]) || trim(strtolower($itemDescriptions[$i])) === 'default item') continue;
            
            $quantity = floatval($itemQuantities[$i] ?? 1);
            
            // Clean unit price - remove currency prefix (e.g., "KES 100.00" -> "100.00")
            $cleanUnitPrice = preg_replace('/[^0-9.]/', '', $itemUnitPrices[$i]);
            $unitPrice = floatval($cleanUnitPrice);
            
            $taxRate = floatval($itemTaxRates[$i] ?? 0);
            $discountRate = floatval($itemDiscountRates[$i] ?? 0);
            
            // Calculate amount
            $amount = $quantity * $unitPrice;
            
            // Calculate item discount
            $itemDiscount = ($discountRate / 100) * $amount;
            
            // Calculate item tax on amount after discount
            $itemTax = ($taxRate / 100) * ($amount - $itemDiscount);
            
            // Add to running totals if we don't have form-level values
            if (!isset($_POST['tax_rate']) || !isset($_POST['tax_type'])) {
                $taxAmount += $itemTax;
            }
            
            if (!isset($_POST['discount_rate']) || !isset($_POST['discount_type'])) {
                $discountAmount += $itemDiscount;
            }
            
            $items[] = [
                'description' => $itemDescriptions[$i],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'tax_rate' => $taxRate,
                'discount_rate' => $discountRate,
                'amount' => $amount
            ];
        }
        
        // Calculate form-level tax and discount if provided
        if (isset($_POST['tax_rate']) && isset($_POST['tax_type']) && $_POST['tax_type'] === 'percentage') {
            $taxRate = floatval(preg_replace('/[^0-9.]/', '', $_POST['tax_rate']));
            $taxAmount = ($taxRate / 100) * ($subtotal - $discountAmount);
            file_put_contents($debugLogFile, "Calculated tax amount: {$taxAmount} from rate {$taxRate}%\n", FILE_APPEND);
        }
        
        if (isset($_POST['discount_rate']) && isset($_POST['discount_type']) && $_POST['discount_type'] === 'percentage') {
            $discountRate = floatval(preg_replace('/[^0-9.]/', '', $_POST['discount_rate']));
            $discountAmount = ($discountRate / 100) * $subtotal;
            file_put_contents($debugLogFile, "Calculated discount amount: {$discountAmount} from rate {$discountRate}%\n", FILE_APPEND);
        }
        
        // Ensure tax is calculated on the amount after discount
        if (isset($_POST['tax_rate']) && isset($_POST['tax_type']) && $_POST['tax_type'] === 'percentage') {
            $taxRate = floatval(preg_replace('/[^0-9.]/', '', $_POST['tax_rate']));
            $taxableAmount = $subtotal - $discountAmount;
            $taxAmount = ($taxRate / 100) * $taxableAmount;
            file_put_contents($debugLogFile, "Recalculated tax amount: {$taxAmount} from rate {$taxRate}% on taxable amount {$taxableAmount}\n", FILE_APPEND);
        }
        
        // Generate document number
        $documentNumber = $this->documentModel->generateDocumentNumber($documentTypeId);
        
        // Handle logo upload
        $logoPath = null;
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/documents/';
            
            // Create directory if it doesn't exist
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Generate unique filename
            $filename = 'logo_' . time() . '_' . uniqid() . '.' . pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
            $uploadPath = $uploadDir . $filename;
            
            // Move uploaded file
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $uploadPath)) {
                $logoPath = '/uploads/documents/' . $filename;
                file_put_contents($debugLogFile, "Logo uploaded to: {$logoPath}\n", FILE_APPEND);
            } else {
                file_put_contents($debugLogFile, "Failed to upload logo\n", FILE_APPEND);
            }
        } else if (isset($_POST['logo_data']) && !empty($_POST['logo_data'])) {
            // Handle base64 encoded logo data (from JavaScript)
            $logoData = $_POST['logo_data'];
            
            // Extract the base64 encoded image
            if (preg_match('/^data:image\/(\w+);base64,(.+)$/', $logoData, $matches)) {
                $imageType = $matches[1];
                $imageData = base64_decode($matches[2]);
                
                $uploadDir = __DIR__ . '/../uploads/documents/';
                
                // Create directory if it doesn't exist
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                // Generate unique filename
                $filename = 'logo_' . time() . '_' . uniqid() . '.' . $imageType;
                $uploadPath = $uploadDir . $filename;
                
                // Save the image
                if (file_put_contents($uploadPath, $imageData)) {
                    $logoPath = '/uploads/documents/' . $filename;
                    file_put_contents($debugLogFile, "Logo saved from base64 data to: {$logoPath}\n", FILE_APPEND);
                } else {
                    file_put_contents($debugLogFile, "Failed to save logo from base64 data\n", FILE_APPEND);
                }
            }
        }
        
        // Check if the database has a pdf_path column that can be used for logo storage
        $pdfPathExists = false;
        
        // Use a method that safely checks for column existence without directly accessing protected properties
        try {
            $testDocument = [
                'pdf_path' => 'test'
            ];
            $this->documentModel->create($testDocument);
            $pdfPathExists = true;
        } catch (Exception $e) {
            // Column doesn't exist, that's okay
            $pdfPathExists = false;
        }
        
        // Prepare document data
        $documentData = [
            'document_number' => $documentNumber,
            'document_type_id' => $documentTypeId,
            'company_id' => $companyId,
            'client_id' => $clientId,
            'user_id' => $userId,
            'title' => $title,
            'description' => $reference,
            // Use both field names for compatibility
            'document_date' => $documentDate,
            'issue_date' => $documentDate,
            'valid_until' => $validUntil,
            'due_date' => $validUntil,
            'from_details' => $fromDetails,
            'to_details' => $toDetails,
            'ship_to' => $shipTo,
            'notes' => $notes,
            // Use both field names for compatibility
            'terms' => $terms,
            'terms_conditions' => $terms,
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'tax_amount' => $taxAmount,
            'shipping_amount' => $shippingAmount,
            'total_amount' => $totalAmount,
            'status' => 'draft'
        ];
        
        // Add logo_path if it exists
        if ($logoPath) {
            $documentData['logo_path'] = $logoPath;
            
            // Store the logo path in the session for display purposes
            $_SESSION['document_logo_path'] = $logoPath;
            file_put_contents($debugLogFile, "\n[LOGO HANDLING] Storing logo path in session: {$logoPath}\n", FILE_APPEND);
        } else if (isset($_POST['logo_data']) && !empty($_POST['logo_data'])) {
            // Handle logo data from POST
            if (strpos($_POST['logo_data'], 'data:image') === 0) {
                // This is a base64 encoded image
                // Already handled above
            } else {
                // This might be a path to a company logo
                $companyLogoPath = $_POST['logo_data'];
                $_SESSION['document_logo_path'] = $companyLogoPath;
                file_put_contents($debugLogFile, "\n[LOGO HANDLING] Storing company logo path in session: {$companyLogoPath}\n", FILE_APPEND);
            }
        }
        
        // Store additional data in session for display purposes
        $_SESSION['document_additional_data'] = [
            'shipping_amount' => $shippingAmount,
            'discount_type' => $_POST['discount_type'] ?? 'percentage',
            'tax_type' => $_POST['tax_type'] ?? 'percentage'
        ];
        
        // Create document with items
        $documentId = $this->documentModel->createWithItems($documentData, $items);
        
        if ($documentId) {
            // Generate PDF and HTML versions
            try {
                // Get the document with all related data
                $document = $this->documentModel->getDocument($documentId);
                
                // Get company and client data
                $company = $this->companyModel->getCompany($companyId);
                $client = $this->clientModel->getClient($clientId);
                
                // Generate HTML and PDF
                $pdfGenerator = new PDFGenerator($document, $company, $client, $items);
                $filePath = $pdfGenerator->generate();
                
                // Log success
                file_put_contents($debugLogFile, "Generated document at: {$filePath}\n", FILE_APPEND);
                
                // Set success message
                $this->setFlash('success', 'Document created successfully');
            } catch (Exception $e) {
                // Log error
                file_put_contents($debugLogFile, "Error generating document: " . $e->getMessage() . "\n", FILE_APPEND);
                
                // Set warning message
                $this->setFlash('warning', 'Document created but there was an error generating the PDF');
            }
            
            // Redirect to view the document
            $this->redirect("/documents/view.php?id={$documentId}");
        } else {
            // Log error
            file_put_contents($debugLogFile, "Error creating document\n", FILE_APPEND);
            
            // Set error message
            $this->setFlash('error', 'Error creating document');
            
            // Redirect back to create form
            $this->redirect("/documents/create.php?type={$documentTypeId}");
        }
    }
    
    /**
     * View a document
     */
    public function view($id) {
        Auth::requireLogin();
        
        $document = $this->documentModel->getDocument($id);
        
        if (!$document) {
            $this->setFlash('error', 'Document not found');
            $this->redirect('/documents/index.php');
        }
        
        // Check if user has access to this document
        if ($document['company_id'] != Auth::getCompanyId() && !Auth::isAdmin()) {
            $this->setFlash('error', 'You do not have permission to access this document');
            $this->redirect('/documents/index.php');
        }
        
        // Get company data
        require_once __DIR__ . '/../models/Company.php';
        $companyModel = new Company();
        $company = $companyModel->getCompany($document['company_id']);
        
        // Get client data
        $client = $this->clientModel->getClient($document['client_id']);
        
        // Get document items for all document types
        $items = $this->documentModel->getDocumentItems($id);
        
        // Add items to the document array for the view template
        $document['items'] = $items;
        
        // Regenerate the HTML document to ensure it's up to date (only for quotations)
        if ($document['document_type_id'] == 1) { // If it's a quotation
            try {
                // Generate HTML
                $pdfGenerator = new PDFGenerator($document, $company, $client, $items);
                $htmlFilePath = $pdfGenerator->generate();
                
                // Log regeneration
                error_log("Regenerated HTML for document {$document['document_number']} at " . date('Y-m-d H:i:s'));
            } catch (Exception $e) {
                error_log("Error regenerating HTML for document {$document['document_number']}: " . $e->getMessage());
            }
        }
        
        // Get document comments
        $comments = $this->documentModel->getComments($id);
        
        // Get active approval process if exists
        $activeApproval = $this->documentApprovalModel->getActiveApprovalByDocument($id);
        
        // Get available workflows for starting approval
        $workflows = [];
        if (!$activeApproval && $document['status'] === 'draft') {
            $workflows = $this->approvalWorkflowModel->getWorkflowsByCompany(Auth::getCompanyId());
        }
        
        // Get approval history
        $approvalHistory = $this->documentApprovalModel->getApprovalHistoryByDocument($id);
        
        return $this->render('documents/view', [
            'document' => $document,
            'documentModel' => $this->documentModel,
            'company' => $company,
            'client' => $client,
            'items' => $items,
            'comments' => $comments,
            'activeApproval' => $activeApproval,
            'workflows' => $workflows,
            'approvalHistory' => $approvalHistory,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Show document edit form
     */
    public function edit($id) {
        Auth::requireLogin();
        
        $document = $this->documentModel->getDocument($id);
        
        if (!$document) {
            $this->setFlash('error', 'Document not found');
            $this->redirect('/documents/index.php');
        }
        
        // Check if user has access to edit this document
        if ($document['company_id'] != Auth::getCompanyId() && !Auth::isAdmin()) {
            $this->setFlash('error', 'You do not have permission to edit this document');
            $this->redirect('/documents/index.php');
        }
        
        // Get document items
        $items = $this->documentModel->getDocumentItems($id);
        $document['items'] = $items;
        
        // Get document types and clients for dropdowns
        $documentTypes = $this->documentTypeModel->getAllTypes();
        $clients = $this->clientModel->getClientsByCompany($document['company_id']);
        
        return $this->render('documents/edit', [
            'document' => $document,
            'documentTypes' => $documentTypes,
            'clients' => $clients,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Update an existing document
     */
    public function update($id) {
        Auth::requireLogin();
        
        // Debug log file
        $debugLogFile = __DIR__ . '/../debug_document_update.log';
        file_put_contents($debugLogFile, "\n\n[" . date('Y-m-d H:i:s') . "] Updating document ID: {$id}\n", FILE_APPEND);
        
        // Log the POST data for debugging
        file_put_contents($debugLogFile, "POST data: " . print_r($_POST, true) . "\n", FILE_APPEND);
        file_put_contents($debugLogFile, "FILES data: " . print_r($_FILES, true) . "\n", FILE_APPEND);
        
        // Get the existing document
        $document = $this->documentModel->getDocument($id);
        
        if (!$document) {
            $this->setFlash('error', 'Document not found');
            $this->redirect('/documents/index.php');
            return;
        }
        
        // Check if user has access to edit this document
        if ($document['company_id'] != Auth::getCompanyId() && !Auth::isAdmin()) {
            $this->setFlash('error', 'You do not have permission to edit this document');
            $this->redirect('/documents/index.php');
            return;
        }
        
        // Prepare document data for update, preserving existing values when fields are omitted in the edit form
        $documentData = [
            'title' => $_POST['title'] ?? $document['title'],
            'description' => $_POST['description'] ?? $document['description'], // holds reference in earlier versions
            'client_id' => $_POST['client_id'] ?? $document['client_id'],
            // Dates
            'issue_date'    => $_POST['document_date'] ?? $document['issue_date'],
            'due_date'      => $_POST['valid_until'] ?? $document['due_date'],
            // Status
            'status'        => $_POST['status'] ?? $document['status'],
            // Free-text fields
            'notes'             => $_POST['notes'] ?? $document['notes'],
            'terms_conditions'  => $_POST['terms_conditions'] ?? $document['terms_conditions'],
            // Financials – keep previous if not re-submitted
            'subtotal'         => isset($_POST['subtotal'])         ? str_replace(['KES ', ','], '', $_POST['subtotal'])         : $document['subtotal'],
            'discount_amount'  => isset($_POST['discount_amount'])  ? str_replace(['KES ', ','], '', $_POST['discount_amount'])  : $document['discount_amount'],
            'tax_amount'       => isset($_POST['tax_amount'])       ? str_replace(['KES ', ','], '', $_POST['tax_amount'])       : $document['tax_amount'],
            'shipping_amount'  => isset($_POST['shipping_amount'])  ? str_replace(['KES ', ','], '', $_POST['shipping_amount'])  : $document['shipping_amount'],
            'total_amount'     => isset($_POST['total_amount'])     ? str_replace(['KES ', ','], '', $_POST['total_amount'])     : $document['total_amount'],
        ];
        
        // Handle signature image if provided
        if (isset($_POST['signature_image']) && !empty($_POST['signature_image'])) {
            $documentData['signature_image'] = $_POST['signature_image'];
            $documentData['authorized_signature'] = $_POST['authorized_signature'] ?? '';
        }
        
        // Handle logo upload if provided
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/documents/';
            
            // Create directory if it doesn't exist
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Generate unique filename
            $fileName = 'logo_' . uniqid() . '_' . basename($_FILES['logo']['name']);
            $uploadFile = $uploadDir . $fileName;
            
            // Check file type
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            $fileType = $_FILES['logo']['type'];
            
            if (!in_array($fileType, $allowedTypes)) {
                $this->setFlash('error', 'Only JPG, PNG, and GIF images are allowed for logo');
            } elseif ($_FILES['logo']['size'] > 5000000) { // 5MB limit
                $this->setFlash('error', 'Logo file size must be less than 5MB');
            } elseif (move_uploaded_file($_FILES['logo']['tmp_name'], $uploadFile)) {
                $documentData['logo_path'] = '/Document_Management_System/uploads/documents/' . $fileName;
            } else {
                $this->setFlash('error', 'Failed to upload logo');
            }
        }
        
        // Process line items
        $items = [];
        $itemDescriptions = $_POST['item_description'] ?? [];
        $itemQuantities = $_POST['item_quantity'] ?? [];
        $itemUnitPrices = $_POST['item_unit_price'] ?? [];
        $itemAmounts = $_POST['item_amount'] ?? [];
        $itemTaxRates = $_POST['item_tax_rate'] ?? [];
        $itemDiscountRates = $_POST['item_discount_rate'] ?? [];
        
        // Create debug log
        $debugLogFile = __DIR__ . '/../debug_document_controller.log';
        file_put_contents($debugLogFile, "\n\n[" . date('Y-m-d H:i:s') . "] Processing items for document ID: {$id}\n", FILE_APPEND);
        file_put_contents($debugLogFile, "POST data: " . print_r($_POST, true) . "\n", FILE_APPEND);
        file_put_contents($debugLogFile, "FILES data: " . print_r($_FILES, true) . "\n", FILE_APPEND);
        file_put_contents($debugLogFile, "Raw item_description: " . print_r($_POST['item_description'] ?? [], true) . "\n", FILE_APPEND);
        file_put_contents($debugLogFile, "Raw item_quantity: " . print_r($_POST['item_quantity'] ?? [], true) . "\n", FILE_APPEND);
        file_put_contents($debugLogFile, "Raw item_unit_price: " . print_r($_POST['item_unit_price'] ?? [], true) . "\n", FILE_APPEND);
        file_put_contents($debugLogFile, "Raw item_amount: " . print_r($_POST['item_amount'] ?? [], true) . "\n", FILE_APPEND);
        
        // Delete existing items first
        $this->documentModel->deleteDocumentItems($id);
        
        // Prepare new items
        for ($i = 0; $i < count($itemDescriptions); $i++) {
            if (empty($itemDescriptions[$i])) continue;
            
            $items[] = [
                'description' => $itemDescriptions[$i],
                'quantity' => str_replace(',', '', $itemQuantities[$i]),
                'unit_price' => str_replace(['KES ', ','], '', $itemUnitPrices[$i]),
                'tax_rate' => isset($itemTaxRates[$i]) ? str_replace('%', '', $itemTaxRates[$i]) : 0,
                'discount_rate' => isset($itemDiscountRates[$i]) ? str_replace('%', '', $itemDiscountRates[$i]) : 0,
                'amount' => str_replace(['KES ', ','], '', $itemAmounts[$i])
            ];
        }
        
        file_put_contents($debugLogFile, "Items count: " . count($items) . "\n", FILE_APPEND);
        file_put_contents($debugLogFile, "Items data: " . print_r($items, true) . "\n", FILE_APPEND);
        
        // Update document in database
        $success = $this->documentModel->updateWithItems($id, $documentData, $items);
        
        if ($success) {
            // Generate PDF if needed
            if (isset($_POST['generate_pdf']) && $_POST['generate_pdf'] === '1') {
                try {
                    // Get updated document with items
                    $updatedDocument = $this->documentModel->getDocument($id);
                    $updatedItems = $this->documentModel->getDocumentItems($id);
                    $company = $this->companyModel->getCompany($updatedDocument['company_id']);
                    $client = $this->clientModel->getClient($updatedDocument['client_id']);
                    
                    // Generate PDF
                    $pdfGenerator = new PDFGenerator($updatedDocument, $company, $client, $updatedItems);
                    $pdfPath = $pdfGenerator->generatePDF();
                    
                    // Update document with PDF path
                    $this->documentModel->update($id, ['pdf_path' => $pdfPath]);
                } catch (Exception $e) {
                    error_log("Error generating PDF: " . $e->getMessage());
                }
            }
            
            $this->setFlash('success', 'Document updated successfully');
        } else {
            $this->setFlash('error', 'Failed to update document');
        }
        
        // Redirect to document view
        $this->redirect("/documents/view.php?id={$id}");
    }
}

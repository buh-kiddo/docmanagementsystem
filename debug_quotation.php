<?php
/**
 * Document Management System
 * Quotation Debugging Tool
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/Auth.php';
require_once __DIR__ . '/models/Document.php';
require_once __DIR__ . '/models/DocumentType.php';
require_once __DIR__ . '/models/Company.php';
require_once __DIR__ . '/models/Client.php';

// Check if user is logged in
Auth::requireLogin();

// Create debug log file
$debugLogFile = __DIR__ . '/debug_quotation_detailed.log';
file_put_contents($debugLogFile, "\n\n[" . date('Y-m-d H:i:s') . "] Quotation Debugging Tool Started\n", FILE_APPEND);

// Initialize database connection
$conn = getDbConnection();

// Create model instances
$documentModel = new Document();
$documentTypeModel = new DocumentType();
$companyModel = new Company();
$clientModel = new Client();

// Debug functions
function logMessage($message) {
    global $debugLogFile;
    file_put_contents($debugLogFile, $message . "\n", FILE_APPEND);
    // Also output to a separate HTML file for easy viewing
    file_put_contents(__DIR__ . '/debug_output.html', $message . "<br>\n", FILE_APPEND);
}

function checkDatabaseTable($tableName, $conn) {
    logMessage("Checking table structure for: {$tableName}");
    
    // Get table structure
    $result = $conn->query("DESCRIBE {$tableName}");
    if (!$result) {
        logMessage("Error: " . $conn->error);
        return;
    }
    
    echo "<h3>Table Structure: {$tableName}</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    
    $fields = [];
    while ($row = $result->fetch_assoc()) {
        $fields[] = $row['Field'];
        echo "<tr>";
        echo "<td>{$row['Field']}</td>";
        echo "<td>{$row['Type']}</td>";
        echo "<td>{$row['Null']}</td>";
        echo "<td>{$row['Key']}</td>";
        echo "<td>{$row['Default']}</td>";
        echo "<td>{$row['Extra']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    logMessage("Fields in {$tableName}: " . implode(", ", $fields));
    return $fields;
}

function testDocumentNumber() {
    global $documentModel, $debugLogFile;
    
    logMessage("Testing document number generation:");
    
    // Test for Quotation (type 1)
    $documentNumber = $documentModel->generateDocumentNumber(1);
    logMessage("Generated Quotation number: {$documentNumber}");
    
    // Check if the format is correct (QUO-DDMMYY-XXX)
    $pattern = '/^QUO-\d{6}-\d{3}$/';
    if (preg_match($pattern, $documentNumber)) {
        logMessage("Document number format is correct");
    } else {
        logMessage("WARNING: Document number format may be incorrect");
    }
    
    return $documentNumber;
}

function testDocumentCreation() {
    global $documentModel, $debugLogFile, $conn;
    
    logMessage("Testing document creation with minimal data:");
    
    // Get current user and company
    $userId = Auth::getUserId();
    $companyId = Auth::getCompanyId();
    
    // Get a valid client ID
    $clientResult = $conn->query("SELECT id FROM clients WHERE company_id = {$companyId} LIMIT 1");
    $clientId = 1; // Default
    if ($clientResult && $clientResult->num_rows > 0) {
        $clientRow = $clientResult->fetch_assoc();
        $clientId = $clientRow['id'];
    }
    
    // Generate document number
    $documentNumber = testDocumentNumber();
    
    // Create minimal document data
    $documentData = [
        'document_number' => $documentNumber,
        'document_type_id' => 1, // Quotation
        'company_id' => $companyId,
        'client_id' => $clientId,
        'user_id' => $userId,
        'title' => 'Test Quotation',
        'document_date' => date('Y-m-d'),
        'valid_until' => date('Y-m-d', strtotime('+30 days')),
        'status' => 'draft',
        'subtotal' => 100,
        'discount_amount' => 0,
        'tax_amount' => 0,
        'shipping_amount' => 0,
        'total_amount' => 100,
        'notes' => 'Test notes',
        'terms' => 'Test terms',
    ];
    
    // Create a single line item
    $items = [
        [
            'description' => 'Test Item',
            'quantity' => 1,
            'unit_price' => 100,
            'tax_rate' => 0,
            'discount_rate' => 0,
            'amount' => 100
        ]
    ];
    
    logMessage("Document data: " . print_r($documentData, true));
    logMessage("Items data: " . print_r($items, true));
    
    // Try to create the document
    try {
        $documentId = $documentModel->createWithItems($documentData, $items);
        
        if ($documentId) {
            logMessage("SUCCESS: Document created with ID: {$documentId}");
            return true;
        } else {
            logMessage("FAILED: Document creation failed");
            return false;
        }
    } catch (Exception $e) {
        logMessage("EXCEPTION: " . $e->getMessage());
        return false;
    }
}

function checkFormFields() {
    global $debugLogFile;
    
    logMessage("Checking form fields in Quotation-create_form.php:");
    
    $formPath = __DIR__ . '/views/documents/quotation/Quotation-create_form.php';
    if (!file_exists($formPath)) {
        logMessage("ERROR: Form file not found at {$formPath}");
        return;
    }
    
    $formContent = file_get_contents($formPath);
    
    // Check for form tag and method
    if (preg_match('/<form.*?method="(.*?)".*?action="(.*?)".*?>/i', $formContent, $matches)) {
        logMessage("Form method: {$matches[1]}");
        logMessage("Form action: {$matches[2]}");
    } else {
        logMessage("WARNING: Could not find form tag or attributes");
    }
    
    // Check for create_document field
    if (strpos($formContent, 'name="create_document"') !== false) {
        logMessage("create_document field found");
    } else {
        logMessage("WARNING: create_document field not found");
    }
    
    // Check for document_type field
    if (strpos($formContent, 'name="document_type"') !== false) {
        logMessage("document_type field found");
    } else {
        logMessage("WARNING: document_type field not found");
    }
    
    // Check for submit button
    if (preg_match('/<button.*?type="submit".*?name="(.*?)".*?>/i', $formContent, $matches)) {
        logMessage("Submit button found with name: {$matches[1]}");
    } else {
        logMessage("WARNING: Could not find submit button");
    }
}

function checkCreatePhp() {
    global $debugLogFile;
    
    logMessage("Checking create.php logic:");
    
    $createPath = __DIR__ . '/documents/create.php';
    if (!file_exists($createPath)) {
        logMessage("ERROR: create.php file not found at {$createPath}");
        return;
    }
    
    $createContent = file_get_contents($createPath);
    
    // Check for POST handling
    if (strpos($createContent, '$_SERVER[\'REQUEST_METHOD\'] === \'POST\'') !== false) {
        logMessage("POST method check found");
    } else {
        logMessage("WARNING: POST method check not found");
    }
    
    // Check for create_document check
    if (strpos($createContent, 'isset($_POST[\'create_document\'])') !== false) {
        logMessage("create_document check found");
    } else {
        logMessage("WARNING: create_document check not found");
    }
    
    // Check for store method call
    if (strpos($createContent, '$documentController->store()') !== false) {
        logMessage("store() method call found");
    } else {
        logMessage("WARNING: store() method call not found");
    }
}

// Create HTML output file with header
$htmlOutput = "<!DOCTYPE html>
<html>
<head>
    <title>Quotation Debugging Results</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; }
        h2 { color: #555; margin-top: 30px; }
        h3 { color: #666; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .error { color: red; font-weight: bold; }
        .success { color: green; font-weight: bold; }
        .warning { color: orange; font-weight: bold; }
        pre { background-color: #f5f5f5; padding: 10px; overflow: auto; }
    </style>
</head>
<body>
    <h1>Quotation Debugging Tool</h1>
    <p>This page will help identify issues with quotation form submission and document creation.</p>
";

file_put_contents(__DIR__ . '/debug_output.html', $htmlOutput, FILE_APPEND);

// Initialize the output file
file_put_contents(__DIR__ . '/debug_output.html', $htmlOutput);

// Check database tables
file_put_contents(__DIR__ . '/debug_output.html', "<h2>Database Structure</h2>\n", FILE_APPEND);
$documentFields = checkDatabaseTable('documents', $conn);

// Check for document_items table
file_put_contents(__DIR__ . '/debug_output.html', "<h3>Checking for document_items table</h3>\n", FILE_APPEND);
$result = $conn->query("SHOW TABLES LIKE 'document_items'");
if ($result && $result->num_rows > 0) {
    logMessage("document_items table exists");
    $itemsFields = checkDatabaseTable('document_items', $conn);
} else {
    logMessage("WARNING: document_items table does not exist");
}

// Test document number generation
file_put_contents(__DIR__ . '/debug_output.html', "<h2>Document Number Generation</h2>\n", FILE_APPEND);
testDocumentNumber();

// Check form fields
file_put_contents(__DIR__ . '/debug_output.html', "<h2>Form Structure</h2>\n", FILE_APPEND);
checkFormFields();

// Check create.php logic
file_put_contents(__DIR__ . '/debug_output.html', "<h2>Create.php Logic</h2>\n", FILE_APPEND);
checkCreatePhp();

// Test document creation
file_put_contents(__DIR__ . '/debug_output.html', "<h2>Document Creation Test</h2>\n", FILE_APPEND);
testDocumentCreation();

// Final summary
file_put_contents(__DIR__ . '/debug_output.html', "<h2>Debug Log</h2>\n", FILE_APPEND);
file_put_contents(__DIR__ . '/debug_output.html', "<p>A detailed debug log has been created at: {$debugLogFile}</p>\n", FILE_APPEND);
file_put_contents(__DIR__ . '/debug_output.html', "<p>Check the Apache error log for additional PHP errors.</p>\n", FILE_APPEND);

// Provide a link to create a new quotation
file_put_contents(__DIR__ . '/debug_output.html', "<h2>Actions</h2>\n", FILE_APPEND);
file_put_contents(__DIR__ . '/debug_output.html', "<p><a href='/Document_Management_System/documents/create.php?type=quotation' class='btn btn-primary'>Try Creating a Quotation</a></p>\n", FILE_APPEND);

// Close the HTML document
file_put_contents(__DIR__ . '/debug_output.html', "</body>\n</html>", FILE_APPEND);

// Output a message to the console
echo "Debugging complete. View results in debug_output.html";
?>

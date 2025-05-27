<?php
// Test script for logo upload functionality
require_once __DIR__ . '/config/database.php';

// Create log file
$logFile = __DIR__ . '/test_logo_upload.log';
file_put_contents($logFile, "Test Logo Upload - " . date('Y-m-d H:i:s') . "\n", FILE_APPEND);

// Create test logo
$logoPath = null;
$testImage = __DIR__ . '/uploads/test_logo.png';

// Create a simple test image if it doesn't exist
if (!file_exists($testImage)) {
    // Create a 100x100 image
    $im = imagecreatetruecolor(100, 100);
    $textColor = imagecolorallocate($im, 255, 255, 255);
    imagestring($im, 5, 10, 40, 'Test Logo', $textColor);
    imagepng($im, $testImage);
    imagedestroy($im);
    file_put_contents($logFile, "Created test logo at: {$testImage}\n", FILE_APPEND);
}

// Upload directory
$uploadDir = __DIR__ . '/uploads/documents/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Copy test logo to documents folder
$uniqueFilename = 'test_logo_' . uniqid() . '.png';
$uploadPath = $uploadDir . $uniqueFilename;
if (copy($testImage, $uploadPath)) {
    $logoPath = '/Document_Management_System/uploads/documents/' . $uniqueFilename;
    file_put_contents($logFile, "Copied test logo to: {$uploadPath}\n", FILE_APPEND);
    file_put_contents($logFile, "Logo path: {$logoPath}\n", FILE_APPEND);
} else {
    file_put_contents($logFile, "Failed to copy test logo\n", FILE_APPEND);
}

// Get database connection
$db = getDbConnection();

// Create a test document with the logo
if ($logoPath) {
    // Get company ID
    $companyId = 10; // Using Galana Electricals
    
    // Get a client ID
    $clientResult = $db->query("SELECT id FROM clients LIMIT 1");
    $clientId = $clientResult->fetch_assoc()['id'];
    
    // Generate document number
    $documentNumber = 'TEST-' . date('ymd') . '-' . rand(100, 999);
    
    // Insert test document
    $sql = "INSERT INTO documents (
        document_number, document_type_id, company_id, client_id, user_id,
        title, description, issue_date, due_date, subtotal, tax_amount,
        discount_amount, total_amount, status, notes, terms_conditions, logo_path
    ) VALUES (
        ?, 1, ?, ?, 13,
        'Test Document', 'Test Description', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY),
        1000.00, 160.00, 0.00, 1160.00, 'draft', 'Test Notes', 'Test Terms', ?
    )";
    
    $stmt = $db->prepare($sql);
    $stmt->bind_param('siis', $documentNumber, $companyId, $clientId, $logoPath);
    
    if ($stmt->execute()) {
        $documentId = $db->insert_id;
        file_put_contents($logFile, "Created test document #{$documentId} with logo: {$logoPath}\n", FILE_APPEND);
        
        // Add a test item
        $itemSql = "INSERT INTO document_items (
            document_id, description, quantity, unit_price, tax_rate, discount_rate, amount
        ) VALUES (
            ?, 'Test Item', 1.00, 1000.00, 16.00, 0.00, 1000.00
        )";
        
        $itemStmt = $db->prepare($itemSql);
        $itemStmt->bind_param('i', $documentId);
        
        if ($itemStmt->execute()) {
            file_put_contents($logFile, "Added test item to document #{$documentId}\n", FILE_APPEND);
        } else {
            file_put_contents($logFile, "Failed to add test item: " . $itemStmt->error . "\n", FILE_APPEND);
        }
        
        echo "Test document created successfully with ID: {$documentId}. <a href='/Document_Management_System/documents/view.php?id={$documentId}'>View Document</a>";
    } else {
        file_put_contents($logFile, "Failed to create test document: " . $stmt->error . "\n", FILE_APPEND);
        echo "Failed to create test document: " . $stmt->error;
    }
} else {
    echo "Failed to create logo path";
}
?>

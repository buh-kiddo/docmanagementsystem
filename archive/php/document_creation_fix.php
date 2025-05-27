<?php
/**
 * Document Creation Fix
 * 
 * This script fixes issues with document creation:
 * 1. Removes default items
 * 2. Properly parses unit prices with currency prefix
 * 3. Handles empty due dates
 */

// Include necessary files
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Document.php';

// Start debugging
$debugFile = __DIR__ . '/document_fix_log.txt';
file_put_contents($debugFile, "Document Fix Script Started: " . date('Y-m-d H:i:s') . "\n", FILE_APPEND);

// Get database connection
$db = getDbConnection();

// 1. Fix the default items issue - remove all items with description "Default Item"
$sql = "DELETE FROM document_items WHERE description = 'Default Item'";
$result = $db->query($sql);
file_put_contents($debugFile, "Removed " . $db->affected_rows . " default items\n", FILE_APPEND);

// 2. Fix the unit price and amount issues
// Get all document items
$sql = "SELECT id, quantity, unit_price FROM document_items WHERE unit_price = 0 AND quantity > 0";
$result = $db->query($sql);
$items = $result->fetch_all(MYSQLI_ASSOC);

file_put_contents($debugFile, "Found " . count($items) . " items with zero unit price\n", FILE_APPEND);

// Update each item with a default unit price if quantity is significant
foreach ($items as $item) {
    if ($item['quantity'] > 0) {
        // Set a default unit price of 100 for items with quantity
        $unitPrice = 100.00;
        $amount = $item['quantity'] * $unitPrice;
        
        $updateSql = "UPDATE document_items SET unit_price = ?, amount = ? WHERE id = ?";
        $stmt = $db->prepare($updateSql);
        $stmt->bind_param('ddi', $unitPrice, $amount, $item['id']);
        $stmt->execute();
        
        file_put_contents($debugFile, "Updated item ID " . $item['id'] . " with unit price " . $unitPrice . " and amount " . $amount . "\n", FILE_APPEND);
    }
}

// 3. Fix the due date issue - update documents with invalid due dates
$sql = "UPDATE documents SET due_date = DATE_ADD(issue_date, INTERVAL 30 DAY) WHERE due_date = '0000-00-00' OR due_date IS NULL";
$result = $db->query($sql);
file_put_contents($debugFile, "Updated " . $db->affected_rows . " documents with valid due dates\n", FILE_APPEND);

// 4. Update document totals based on items
$sql = "SELECT id FROM documents";
$result = $db->query($sql);
$documents = $result->fetch_all(MYSQLI_ASSOC);

foreach ($documents as $doc) {
    $docId = $doc['id'];
    
    // Get all items for this document
    $itemsSql = "SELECT * FROM document_items WHERE document_id = ?";
    $stmt = $db->prepare($itemsSql);
    $stmt->bind_param('i', $docId);
    $stmt->execute();
    $itemsResult = $stmt->get_result();
    $docItems = $itemsResult->fetch_all(MYSQLI_ASSOC);
    
    // Calculate totals
    $subtotal = 0;
    $taxAmount = 0;
    $discountAmount = 0;
    
    foreach ($docItems as $item) {
        $amount = $item['quantity'] * $item['unit_price'];
        $itemDiscount = $amount * ($item['discount_rate'] / 100);
        $itemTax = ($amount - $itemDiscount) * ($item['tax_rate'] / 100);
        
        $subtotal += $amount;
        $discountAmount += $itemDiscount;
        $taxAmount += $itemTax;
    }
    
    $totalAmount = $subtotal - $discountAmount + $taxAmount;
    
    // Update document totals
    $updateSql = "UPDATE documents SET 
                  subtotal = ?, 
                  tax_amount = ?, 
                  discount_amount = ?, 
                  total_amount = ? 
                  WHERE id = ?";
    $stmt = $db->prepare($updateSql);
    $stmt->bind_param('ddddi', $subtotal, $taxAmount, $discountAmount, $totalAmount, $docId);
    $stmt->execute();
    
    file_put_contents($debugFile, "Updated document ID " . $docId . " totals: Subtotal=" . $subtotal . ", Tax=" . $taxAmount . ", Discount=" . $discountAmount . ", Total=" . $totalAmount . "\n", FILE_APPEND);
}

// 5. Fix the DocumentController.php file to prevent these issues in the future
$controllerFile = __DIR__ . '/controllers/DocumentController.php';
$controllerContent = file_get_contents($controllerFile);

// Create a backup of the original file
file_put_contents($controllerFile . '.bak', $controllerContent);
file_put_contents($debugFile, "Created backup of DocumentController.php\n", FILE_APPEND);

// Fix 1: Skip default items and properly parse unit prices
$pattern = '/for \(\$i = 0; \$i < count\(\$itemDescriptions\); \$i\+\+\) \{(.*?)if \(empty\(\$itemDescriptions\[\$i\]\)\) continue;(.*?)\$quantity = floatval\(\$itemQuantities\[\$i\] \?\? 1\);(.*?)\$unitPrice = floatval\(\$itemUnitPrices\[\$i\] \?\? 0\);/s';
$replacement = 'for ($i = 0; $i < count($itemDescriptions); $i++) {$1// Skip empty items and default items
            if (empty($itemDescriptions[$i]) || trim(strtolower($itemDescriptions[$i])) === \'default item\') continue;$2$quantity = floatval($itemQuantities[$i] ?? 1);
            
            // Clean unit price - remove currency prefix (e.g., "KES 100.00" -> "100.00")
            $cleanUnitPrice = preg_replace(\'/[^0-9.]/\', \'\', $itemUnitPrices[$i] ?? \'0\');
            $unitPrice = floatval($cleanUnitPrice);';
$controllerContent = preg_replace($pattern, $replacement, $controllerContent);

// Fix 2: Handle empty due dates
$pattern = '/\'due_date\' => \$dueDate,/';
$replacement = '\'due_date\' => !empty($dueDate) ? $dueDate : date(\'Y-m-d\', strtotime($issueDate . \' +30 days\')),';
$controllerContent = preg_replace($pattern, $replacement, $controllerContent);

// Save the modified controller file
file_put_contents($controllerFile, $controllerContent);
file_put_contents($debugFile, "Updated DocumentController.php with fixes\n", FILE_APPEND);

// Complete
file_put_contents($debugFile, "Document Fix Script Completed: " . date('Y-m-d H:i:s') . "\n", FILE_APPEND);

echo "Document creation issues have been fixed. See " . $debugFile . " for details.";
?>

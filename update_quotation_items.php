<?php
/**
 * Script to update quotation line items and recalculate totals
 */

// Include database connection
require_once __DIR__ . '/config/database.php';

// Create database connection
$db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

echo "<h2>Updating Quotation Line Items</h2>";

// Get the quotation ID
$sql = "SELECT id FROM documents WHERE document_type_id = 1 LIMIT 1";
$result = $db->query($sql);

if ($result->num_rows > 0) {
    $quotationId = $result->fetch_assoc()['id'];
    echo "<p>Found quotation with ID: " . $quotationId . "</p>";
    
    // Update the first item (Energy Saving Bulbs)
    $unitPrice1 = 250.00; // KES 250 per bulb
    $quantity1 = 500;
    $amount1 = $unitPrice1 * $quantity1;
    
    $updateItem1 = "UPDATE document_items SET 
                    unit_price = ?, 
                    amount = ? 
                    WHERE document_id = ? AND description = 'Energy Saving Bulbs'";
    $stmt1 = $db->prepare($updateItem1);
    $stmt1->bind_param('ddi', $unitPrice1, $amount1, $quotationId);
    
    if ($stmt1->execute()) {
        echo "<p>Updated Energy Saving Bulbs: " . $quantity1 . " x KES " . number_format($unitPrice1, 2) . 
             " = KES " . number_format($amount1, 2) . "</p>";
    } else {
        echo "<p>Error updating first item: " . $stmt1->error . "</p>";
    }
    
    // Update the second item (Bulb Holders)
    $unitPrice2 = 120.00; // KES 120 per holder
    $quantity2 = 450;
    $amount2 = $unitPrice2 * $quantity2;
    
    $updateItem2 = "UPDATE document_items SET 
                    unit_price = ?, 
                    amount = ? 
                    WHERE document_id = ? AND description = 'Bulb Holders'";
    $stmt2 = $db->prepare($updateItem2);
    $stmt2->bind_param('ddi', $unitPrice2, $amount2, $quotationId);
    
    if ($stmt2->execute()) {
        echo "<p>Updated Bulb Holders: " . $quantity2 . " x KES " . number_format($unitPrice2, 2) . 
             " = KES " . number_format($amount2, 2) . "</p>";
    } else {
        echo "<p>Error updating second item: " . $stmt2->error . "</p>";
    }
    
    // Calculate subtotal and total
    $subtotal = $amount1 + $amount2;
    $taxRate = 16.00; // 16% VAT
    $taxAmount = $subtotal * ($taxRate / 100);
    $totalAmount = $subtotal + $taxAmount;
    
    // Update the quotation totals
    $updateQuotation = "UPDATE documents SET 
                        subtotal = ?, 
                        tax_amount = ?, 
                        total_amount = ? 
                        WHERE id = ?";
    $stmt3 = $db->prepare($updateQuotation);
    $stmt3->bind_param('dddi', $subtotal, $taxAmount, $totalAmount, $quotationId);
    
    if ($stmt3->execute()) {
        echo "<p>Updated quotation totals:</p>";
        echo "<ul>";
        echo "<li>Subtotal: KES " . number_format($subtotal, 2) . "</li>";
        echo "<li>Tax (16%): KES " . number_format($taxAmount, 2) . "</li>";
        echo "<li>Total: KES " . number_format($totalAmount, 2) . "</li>";
        echo "</ul>";
    } else {
        echo "<p>Error updating quotation totals: " . $stmt3->error . "</p>";
    }
    
} else {
    echo "<p>No quotations found to update.</p>";
}

echo "<p><a href='/Document_Management_System/documents/index.php'>Return to Documents</a></p>";

// Close connection
$db->close();

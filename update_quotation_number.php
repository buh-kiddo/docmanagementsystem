<?php
/**
 * Script to update existing quotation numbers to the new format (QUO-YYMMDD-XXX)
 */

// Include database connection
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Document.php';

// Create database connection
$db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

echo "<h2>Updating Quotation Numbers</h2>";

// Get all quotations (document_type_id = 1)
$sql = "SELECT id, document_number, issue_date FROM documents WHERE document_type_id = 1";
$result = $db->query($sql);

if ($result->num_rows > 0) {
    echo "<p>Found " . $result->num_rows . " quotation(s) to update.</p>";
    
    // Process each quotation
    while ($row = $result->fetch_assoc()) {
        $id = $row['id'];
        $oldNumber = $row['document_number'];
        $issueDate = $row['issue_date'];
        
        // Parse the issue date to create the new format
        $date = new DateTime($issueDate);
        $datePrefix = $date->format('ymd'); // Format as YYMMDD
        
        // Extract sequence number from old format or use default
        $sequence = 1;
        if (preg_match('/-(\d+)$/', $oldNumber, $matches)) {
            $sequence = (int)$matches[1];
        }
        
        // Format sequence with leading zeros (3 digits)
        $formattedSequence = str_pad($sequence, 3, '0', STR_PAD_LEFT);
        
        // Create new document number in format QUO-YYMMDD-XXX
        $newNumber = "QUO-" . $datePrefix . "-" . $formattedSequence;
        
        // Update the document
        $updateSql = "UPDATE documents SET document_number = ? WHERE id = ?";
        $stmt = $db->prepare($updateSql);
        $stmt->bind_param('si', $newNumber, $id);
        
        if ($stmt->execute()) {
            echo "<p>Updated quotation #" . $id . ": " . $oldNumber . " → " . $newNumber . "</p>";
        } else {
            echo "<p>Error updating quotation #" . $id . ": " . $stmt->error . "</p>";
        }
    }
} else {
    echo "<p>No quotations found to update.</p>";
}

echo "<p><a href='/Document_Management_System/documents/index.php'>Return to Documents</a></p>";

// Close connection
$db->close();

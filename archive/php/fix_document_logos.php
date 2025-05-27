<?php
/**
 * Fix Document Logos
 * 
 * This script fixes issues with document logos not being displayed correctly.
 */

// Include necessary files
require_once __DIR__ . '/config/database.php';

// Start debugging
$debugFile = __DIR__ . '/fix_document_logos.log';
file_put_contents($debugFile, "Fix Document Logos Script Started: " . date('Y-m-d H:i:s') . "\n", FILE_APPEND);

// Get database connection
$db = getDbConnection();

// 1. Fix empty logo paths - convert empty strings to NULL
$sql = "UPDATE documents SET logo_path = NULL WHERE logo_path = ''";
$result = $db->query($sql);
file_put_contents($debugFile, "Updated " . $db->affected_rows . " documents with empty logo paths to NULL\n", FILE_APPEND);

// 2. Check for documents with logos
$sql = "SELECT id, document_number, logo_path FROM documents WHERE logo_path IS NOT NULL";
$result = $db->query($sql);
$documents = $result->fetch_all(MYSQLI_ASSOC);

file_put_contents($debugFile, "Found " . count($documents) . " documents with logos:\n", FILE_APPEND);
foreach ($documents as $doc) {
    file_put_contents($debugFile, "- Document #" . $doc['id'] . " (" . $doc['document_number'] . "): " . $doc['logo_path'] . "\n", FILE_APPEND);
}

// 3. Check for companies with logos
$sql = "SELECT id, name, logo FROM companies WHERE logo IS NOT NULL AND logo != ''";
$result = $db->query($sql);
$companies = $result->fetch_all(MYSQLI_ASSOC);

file_put_contents($debugFile, "Found " . count($companies) . " companies with logos:\n", FILE_APPEND);
foreach ($companies as $company) {
    file_put_contents($debugFile, "- Company #" . $company['id'] . " (" . $company['name'] . "): " . $company['logo'] . "\n", FILE_APPEND);
}

// Complete
file_put_contents($debugFile, "Fix Document Logos Script Completed: " . date('Y-m-d H:i:s') . "\n", FILE_APPEND);

echo "Document logo issues have been fixed. See " . $debugFile . " for details.";
?>

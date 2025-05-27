<?php
/**
 * Document Management System
 * Script to link an existing document to a task
 * This script is designed to be run from the command line
 */

// Create debug log
$debugLogFile = __DIR__ . '/debug_document_task_link.log';
file_put_contents($debugLogFile, 'Document-Task Link Debug Log: ' . date('Y-m-d H:i:s') . "\n", FILE_APPEND);

// Set document and task IDs directly in the script
$documentId = 1; // Document ID for QUO-250507-001
$taskId = 1;     // Task ID #1

// Log the parameters
file_put_contents($debugLogFile, "Linking document ID: {$documentId} to task ID: {$taskId}\n", FILE_APPEND);

// Direct database connection
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'document_management_system';

// Connect to the database
$mysqli = new mysqli($host, $username, $password, $database);

// Check connection
if ($mysqli->connect_error) {
    echo "Connection failed: " . $mysqli->connect_error . "\n";
    file_put_contents($debugLogFile, "Connection failed: " . $mysqli->connect_error . "\n", FILE_APPEND);
    exit;
}

// Verify task exists
$taskQuery = "SELECT * FROM document_tasks WHERE id = ?";
$taskStmt = $mysqli->prepare($taskQuery);
$taskStmt->bind_param('i', $taskId);
$taskStmt->execute();
$taskResult = $taskStmt->get_result();

if ($taskResult->num_rows === 0) {
    echo "Error: Task ID {$taskId} not found\n";
    file_put_contents($debugLogFile, "Error: Task ID {$taskId} not found\n", FILE_APPEND);
    $taskStmt->close();
    $mysqli->close();
    exit;
}

// Verify document exists
$docQuery = "SELECT * FROM documents WHERE id = ?";
$docStmt = $mysqli->prepare($docQuery);
$docStmt->bind_param('i', $documentId);
$docStmt->execute();
$docResult = $docStmt->get_result();

if ($docResult->num_rows === 0) {
    echo "Error: Document ID {$documentId} not found\n";
    file_put_contents($debugLogFile, "Error: Document ID {$documentId} not found\n", FILE_APPEND);
    $docStmt->close();
    $taskStmt->close();
    $mysqli->close();
    exit;
}

// Get document details for logging
$document = $docResult->fetch_assoc();
$documentNumber = $document['document_number'] ?? 'Unknown';

// Link the document to the task directly using SQL
$updateQuery = "UPDATE document_tasks SET document_id = ? WHERE id = ?";
$updateStmt = $mysqli->prepare($updateQuery);
$updateStmt->bind_param('ii', $documentId, $taskId);

if ($updateStmt->execute()) {
    echo "Successfully linked document {$documentId} ({$documentNumber}) to task {$taskId}\n";
    file_put_contents($debugLogFile, "Successfully linked document {$documentId} ({$documentNumber}) to task {$taskId}\n", FILE_APPEND);
} else {
    echo "Failed to link document {$documentId} to task {$taskId}: " . $mysqli->error . "\n";
    file_put_contents($debugLogFile, "Failed to link document {$documentId} to task {$taskId}: " . $mysqli->error . "\n", FILE_APPEND);
}

// Close statements and connection
$updateStmt->close();
$docStmt->close();
$taskStmt->close();
$mysqli->close();

// Output success message
echo "Script completed. Check the debug log for details.\n";
?>

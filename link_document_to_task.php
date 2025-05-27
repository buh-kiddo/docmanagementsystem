<?php
/**
 * Document Management System
 * Script to link an existing document to a task
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/includes/Auth.php';
require_once __DIR__ . '/models/DocumentTask.php';
require_once __DIR__ . '/models/Document.php';
require_once __DIR__ . '/controllers/DocumentController.php';

// Check if user is logged in
Auth::requireLogin();

// Create debug log
$debugLogFile = __DIR__ . '/debug_document_task_link.log';
file_put_contents($debugLogFile, 'Document-Task Link Debug Log: ' . date('Y-m-d H:i:s') . "\n", FILE_APPEND);

// Get document and task IDs from URL parameters
$documentId = isset($_GET['document_id']) ? intval($_GET['document_id']) : null;
$taskId = isset($_GET['task_id']) ? intval($_GET['task_id']) : null;

// Validate parameters
if (!$documentId || !$taskId) {
    echo "Error: Missing document_id or task_id parameters.";
    exit;
}

// Log the parameters
file_put_contents($debugLogFile, "Linking document ID: {$documentId} to task ID: {$taskId}\n", FILE_APPEND);

// Create task model
$taskModel = new DocumentTask();

// Get task details to verify it exists
$task = $taskModel->getTask($taskId);
if (!$task) {
    echo "Error: Task not found.";
    file_put_contents($debugLogFile, "Error: Task ID {$taskId} not found\n", FILE_APPEND);
    exit;
}

// Create document model
$documentModel = new Document();

// Get document details to verify it exists
$document = $documentModel->getDocument($documentId);
if (!$document) {
    echo "Error: Document not found.";
    file_put_contents($debugLogFile, "Error: Document ID {$documentId} not found\n", FILE_APPEND);
    exit;
}

// Link the document to the task
$result = $taskModel->linkDocumentToTask($taskId, $documentId);

if ($result) {
    file_put_contents($debugLogFile, "Successfully linked document {$documentId} to task {$taskId}\n", FILE_APPEND);
    
    // Set flash message
    $_SESSION['flash'] = [
        'type' => 'success',
        'message' => 'Document successfully linked to task.'
    ];
    
    // Redirect to task view
    header("Location: /Document_Management_System/tasks/view.php?id={$taskId}");
    exit;
} else {
    file_put_contents($debugLogFile, "Failed to link document {$documentId} to task {$taskId}\n", FILE_APPEND);
    
    // Set flash message
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Failed to link document to task.'
    ];
    
    // Redirect to task view
    header("Location: /Document_Management_System/tasks/view.php?id={$taskId}");
    exit;
}

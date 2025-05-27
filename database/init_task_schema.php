<?php
/**
 * Task Schema Initialization Script
 * This script creates the document_tasks table and related tables
 */
require_once __DIR__ . '/../config/database.php';

// Get database connection
$conn = getDbConnection();

// Read and execute the task schema update
$sql = file_get_contents(__DIR__ . '/task_schema_update.sql');

// Execute multi query
if ($conn->multi_query($sql)) {
    echo "Task schema initialized successfully!<br>";
    
    // Process all result sets
    do {
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->next_result());
} else {
    echo "Error initializing task schema: " . $conn->error . "<br>";
}

// Close connection
$conn->close();

echo "Task schema setup completed.";

<?php
/**
 * Database Initialization Script
 * This script creates the database and tables for the Document Management System
 */
require_once __DIR__ . '/../config/database.php';

// Get database connection
$conn = getDbConnection();

// Read and execute the SQL schema file
$sql = file_get_contents(__DIR__ . '/schema.sql');

// Execute multi query
if ($conn->multi_query($sql)) {
    echo "Database initialized successfully!<br>";
    
    // Process all result sets
    do {
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->next_result());
} else {
    echo "Error initializing database: " . $conn->error . "<br>";
}

// Close connection
$conn->close();

echo "Database setup completed.";

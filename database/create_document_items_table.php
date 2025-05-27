<?php
/**
 * Create document_items table
 */

// Include database connection
require_once __DIR__ . '/../includes/Database.php';

// Create database connection
$db = new Database();
$conn = $db->getConnection();

// SQL to create document_items table
$sql = "CREATE TABLE IF NOT EXISTS document_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    document_id INT NOT NULL,
    description TEXT NOT NULL,
    quantity DECIMAL(10,2) NOT NULL DEFAULT 0,
    unit_price DECIMAL(10,2) NOT NULL DEFAULT 0,
    tax_rate DECIMAL(5,2) NOT NULL DEFAULT 0,
    discount_rate DECIMAL(5,2) NOT NULL DEFAULT 0,
    amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (document_id) REFERENCES documents(id) ON DELETE CASCADE
)";

// Execute query
if ($conn->query($sql) === TRUE) {
    echo "Table document_items created successfully";
} else {
    echo "Error creating table: " . $conn->error;
}

// Close connection
$conn->close();

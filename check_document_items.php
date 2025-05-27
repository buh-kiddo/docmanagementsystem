<?php
/**
 * Script to check the document_items table in the database
 */

// Include database connection
require_once __DIR__ . '/config/database.php';

// Create database connection
$db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

echo "<h2>Document Items Table Information</h2>";

// Get table structure
echo "<h3>Table Structure</h3>";
$structureSql = "DESCRIBE document_items";
$structureResult = $db->query($structureSql);

if ($structureResult) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    
    while ($row = $structureResult->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . ($row['Default'] === NULL ? 'NULL' : $row['Default']) . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
} else {
    echo "<p>Error getting table structure: " . $db->error . "</p>";
}

// Get sample data
echo "<h3>Sample Data (First 10 Records)</h3>";
$dataSql = "SELECT * FROM document_items LIMIT 10";
$dataResult = $db->query($dataSql);

if ($dataResult) {
    if ($dataResult->num_rows > 0) {
        // Get field names
        $fields = $dataResult->fetch_fields();
        
        echo "<table border='1' cellpadding='5'>";
        
        // Table header
        echo "<tr>";
        foreach ($fields as $field) {
            echo "<th>" . $field->name . "</th>";
        }
        echo "</tr>";
        
        // Reset result pointer
        $dataResult->data_seek(0);
        
        // Table data
        while ($row = $dataResult->fetch_assoc()) {
            echo "<tr>";
            foreach ($row as $value) {
                echo "<td>" . (is_null($value) ? 'NULL' : htmlspecialchars($value)) . "</td>";
            }
            echo "</tr>";
        }
        
        echo "</table>";
    } else {
        echo "<p>No records found in document_items table.</p>";
    }
} else {
    echo "<p>Error getting data: " . $db->error . "</p>";
}

// Count total records
$countSql = "SELECT COUNT(*) as total FROM document_items";
$countResult = $db->query($countSql);

if ($countResult) {
    $count = $countResult->fetch_assoc()['total'];
    echo "<p>Total records in document_items table: " . $count . "</p>";
} else {
    echo "<p>Error counting records: " . $db->error . "</p>";
}

// Check for document items by document type
echo "<h3>Items by Document Type</h3>";
$typeSql = "SELECT dt.name as document_type, COUNT(di.id) as item_count 
            FROM document_items di 
            JOIN documents d ON di.document_id = d.id 
            JOIN document_types dt ON d.document_type_id = dt.id 
            GROUP BY dt.name";
$typeResult = $db->query($typeSql);

if ($typeResult) {
    if ($typeResult->num_rows > 0) {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Document Type</th><th>Item Count</th></tr>";
        
        while ($row = $typeResult->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['document_type'] . "</td>";
            echo "<td>" . $row['item_count'] . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    } else {
        echo "<p>No document items found grouped by type.</p>";
    }
} else {
    echo "<p>Error getting items by document type: " . $db->error . "</p>";
}

echo "<p><a href='/Document_Management_System/documents/index.php'>Return to Documents</a></p>";

// Close connection
$db->close();

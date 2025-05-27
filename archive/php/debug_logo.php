<?php
/**
 * Document Management System
 * Logo Debug Script
 * This script helps diagnose logo display issues
 */

// Create a direct database connection
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'document_management_system';

// Connect to the database
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create debug log file
$debugLogFile = __DIR__ . '/debug_logo.log';
file_put_contents($debugLogFile, 'Logo Debug Log: ' . date('Y-m-d H:i:s') . "\n", FILE_APPEND);

// Check document ID
$documentId = isset($_GET['id']) ? intval($_GET['id']) : 1;

// Get document details
$sql = "SELECT * FROM documents WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $documentId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $document = $result->fetch_assoc();
    
    // Log document details
    file_put_contents($debugLogFile, "Document ID: {$document['id']}\n", FILE_APPEND);
    file_put_contents($debugLogFile, "Document Number: {$document['document_number']}\n", FILE_APPEND);
    file_put_contents($debugLogFile, "Logo Path: " . ($document['logo_path'] ?: 'NULL') . "\n", FILE_APPEND);
    
    // Check if logo file exists
    if (!empty($document['logo_path'])) {
        $logoPath = $document['logo_path'];
        
        // If path starts with /Document_Management_System, make it relative
        if (strpos($logoPath, '/Document_Management_System') === 0) {
            $relativePath = substr($logoPath, strlen('/Document_Management_System'));
            file_put_contents($debugLogFile, "Relative Path: {$relativePath}\n", FILE_APPEND);
            
            // Check if file exists in the relative path
            $fullPath = __DIR__ . $relativePath;
            file_put_contents($debugLogFile, "Full Path: {$fullPath}\n", FILE_APPEND);
            
            if (file_exists($fullPath)) {
                file_put_contents($debugLogFile, "Logo file EXISTS at the full path\n", FILE_APPEND);
            } else {
                file_put_contents($debugLogFile, "Logo file DOES NOT EXIST at the full path\n", FILE_APPEND);
            }
        } else {
            // Check if file exists as is
            $fullPath = __DIR__ . '/' . ltrim($logoPath, '/');
            file_put_contents($debugLogFile, "Full Path (direct): {$fullPath}\n", FILE_APPEND);
            
            if (file_exists($fullPath)) {
                file_put_contents($debugLogFile, "Logo file EXISTS at the direct path\n", FILE_APPEND);
            } else {
                file_put_contents($debugLogFile, "Logo file DOES NOT EXIST at the direct path\n", FILE_APPEND);
            }
        }
    } else {
        file_put_contents($debugLogFile, "No logo path found in the database\n", FILE_APPEND);
    }
} else {
    file_put_contents($debugLogFile, "Document with ID {$documentId} not found\n", FILE_APPEND);
}

// Check uploads directory
$uploadsDir = __DIR__ . '/uploads/documents/';
file_put_contents($debugLogFile, "Checking uploads directory: {$uploadsDir}\n", FILE_APPEND);

if (is_dir($uploadsDir)) {
    file_put_contents($debugLogFile, "Uploads directory exists\n", FILE_APPEND);
    
    // List files in the uploads directory
    $files = scandir($uploadsDir);
    file_put_contents($debugLogFile, "Files in uploads directory: " . implode(', ', $files) . "\n", FILE_APPEND);
} else {
    file_put_contents($debugLogFile, "Uploads directory does not exist\n", FILE_APPEND);
}

// Output success message
echo "Logo debug completed. Check the debug_logo.log file for details.";
?>

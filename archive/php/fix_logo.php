<?php
/**
 * Document Management System
 * Logo Fix Script
 * This script fixes the logo path in the database for documents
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
$debugLogFile = __DIR__ . '/fix_logo.log';
file_put_contents($debugLogFile, 'Logo Fix Log: ' . date('Y-m-d H:i:s') . "\n", FILE_APPEND);

// Get document ID from URL or use default
$documentId = isset($_GET['id']) ? intval($_GET['id']) : 1;

// Check if logo file exists in uploads directory
$uploadsDir = __DIR__ . '/uploads/documents/';
file_put_contents($debugLogFile, "Checking uploads directory: {$uploadsDir}\n", FILE_APPEND);

if (is_dir($uploadsDir)) {
    file_put_contents($debugLogFile, "Uploads directory exists\n", FILE_APPEND);
    
    // List files in the uploads directory
    $files = scandir($uploadsDir);
    $logoFiles = array_filter($files, function($file) {
        return strpos($file, 'logo_') === 0;
    });
    
    file_put_contents($debugLogFile, "Logo files in uploads directory: " . implode(', ', $logoFiles) . "\n", FILE_APPEND);
    
    if (count($logoFiles) > 0) {
        // Get the most recent logo file
        usort($logoFiles, function($a, $b) use ($uploadsDir) {
            return filemtime($uploadsDir . '/' . $b) - filemtime($uploadsDir . '/' . $a);
        });
        
        $latestLogo = reset($logoFiles);
        $logoPath = '/Document_Management_System/uploads/documents/' . $latestLogo;
        
        file_put_contents($debugLogFile, "Using latest logo file: {$latestLogo}\n", FILE_APPEND);
        file_put_contents($debugLogFile, "Full logo path: {$logoPath}\n", FILE_APPEND);
        
        // Update the document with the logo path
        $sql = "UPDATE documents SET logo_path = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('si', $logoPath, $documentId);
        
        if ($stmt->execute()) {
            file_put_contents($debugLogFile, "Successfully updated document {$documentId} with logo path: {$logoPath}\n", FILE_APPEND);
            echo "Success! The logo path has been updated for document #{$documentId}.<br>";
            echo "Logo path: {$logoPath}<br>";
            echo "Please refresh the document view page to see the logo.<br>";
            echo "<a href='/Document_Management_System/documents/view.php?id={$documentId}'>View Document</a>";
        } else {
            file_put_contents($debugLogFile, "Failed to update document: " . $conn->error . "\n", FILE_APPEND);
            echo "Failed to update document: " . $conn->error;
        }
    } else {
        file_put_contents($debugLogFile, "No logo files found in uploads directory\n", FILE_APPEND);
        echo "No logo files found in the uploads directory.";
    }
} else {
    file_put_contents($debugLogFile, "Uploads directory does not exist\n", FILE_APPEND);
    echo "Uploads directory does not exist.";
}

// Close the connection
$conn->close();
?>

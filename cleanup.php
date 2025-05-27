<?php
/**
 * Document Management System
 * System Cleanup Script
 * 
 * This script cleans up temporary files, organizes logs, and ensures
 * the system is clean and organized.
 */

// Start session
session_start();

// This is a standalone cleanup utility that doesn't require authentication
// Display header
echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>System Cleanup Utility</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css'>
</head>
<body>
    <div class='container mt-5'>
        <h1><i class='fas fa-broom me-2'></i> Document Management System - Cleanup Utility</h1>
        <div class='alert alert-info'>
            <p><i class='fas fa-info-circle me-2'></i> This utility will organize log files, archive temporary files, and clean up the system.</p>
        </div>

        <div class='card mb-4'>
            <div class='card-header bg-primary text-white'>
                <i class='fas fa-tasks me-2'></i> Cleanup Progress
            </div>
            <div class='card-body'>
";


// Create logs directory if it doesn't exist
$logsDir = __DIR__ . '/logs';
if (!is_dir($logsDir)) {
    mkdir($logsDir, 0777, true);
    echo "Created logs directory<br>";
}

// Create debug archive directory if it doesn't exist
$debugArchiveDir = __DIR__ . '/logs/debug_archive';
if (!is_dir($debugArchiveDir)) {
    mkdir($debugArchiveDir, 0777, true);
    echo "Created debug archive directory<br>";
}

// Files to be moved to logs directory
$logFiles = [
    'debug_comments.log',
    'debug_document_creation.log',
    'debug_document_creation_detailed.log',
    'debug_document_numbering.log',
    'debug_document_task_link.log',
    'debug_document_update.log',
    'debug_logo.log',
    'debug_quotation_process.log',
    'fix_document_logos.log',
    'fix_logo.log',
    'fix_logo_upload.log',
    'logo_upload_debug.log',
    'test_logo_upload.log',
    'document_fix_log.txt',
    'update_status.log',
    'email_document.log'
];

// Move log files to logs directory
$movedLogs = 0;
foreach ($logFiles as $logFile) {
    $sourcePath = __DIR__ . '/' . $logFile;
    $destPath = $logsDir . '/' . $logFile;
    
    if (file_exists($sourcePath)) {
        if (rename($sourcePath, $destPath)) {
            $movedLogs++;
        } else {
            echo "Failed to move {$logFile} to logs directory<br>";
        }
    }
}
echo "Moved {$movedLogs} log files to logs directory<br>";

// Temporary PHP files to be archived (not deleted, just moved to archive)
$tempPhpFiles = [
    'debug_form_data.php',
    'debug_logo.php',
    'debug_logo_upload.php',
    'document_creation_fix.php',
    'fix_document_logos.php',
    'fix_logo.php',
    'fix_logo_upload.php',
    'fix_syntax_error.php',
    'fix_task_document_link.php',
    'fix_walk_in_clients.php',
    'test_document_creation.php',
    'test_logo_upload.php',
    'test_logout.php',
    'test_walk_in_client.php'
];

// Create PHP archive directory if it doesn't exist
$phpArchiveDir = __DIR__ . '/archive/php';
if (!is_dir($phpArchiveDir)) {
    mkdir($phpArchiveDir, 0777, true);
    echo "Created PHP archive directory<br>";
}

// Move temporary PHP files to archive
$movedPhpFiles = 0;
foreach ($tempPhpFiles as $phpFile) {
    $sourcePath = __DIR__ . '/' . $phpFile;
    $destPath = $phpArchiveDir . '/' . $phpFile;
    
    if (file_exists($sourcePath)) {
        if (rename($sourcePath, $destPath)) {
            $movedPhpFiles++;
        } else {
            echo "Failed to move {$phpFile} to archive<br>";
        }
    }
}
echo "Moved {$movedPhpFiles} temporary PHP files to archive<br>";

// Clean up uploads/debug directory
$debugUploadsDir = __DIR__ . '/uploads/debug';
if (is_dir($debugUploadsDir)) {
    // Move debug uploads to archive
    $debugUploadsArchiveDir = __DIR__ . '/archive/debug_uploads';
    if (!is_dir($debugUploadsArchiveDir)) {
        mkdir($debugUploadsArchiveDir, 0777, true);
        echo "Created debug uploads archive directory<br>";
    }
    
    // Get all files in debug uploads directory
    $debugUploads = glob($debugUploadsDir . '/*');
    $movedDebugUploads = 0;
    
    foreach ($debugUploads as $debugUpload) {
        $fileName = basename($debugUpload);
        $destPath = $debugUploadsArchiveDir . '/' . $fileName;
        
        if (rename($debugUpload, $destPath)) {
            $movedDebugUploads++;
        } else {
            echo "Failed to move {$fileName} to archive<br>";
        }
    }
    
    echo "Moved {$movedDebugUploads} debug uploads to archive<br>";
    
    // Remove debug uploads directory
    if (rmdir($debugUploadsDir)) {
        echo "Removed uploads/debug directory<br>";
    } else {
        echo "Failed to remove uploads/debug directory<br>";
    }
}

// Create a .htaccess file in the logs directory to prevent direct access
$htaccessContent = "# Prevent direct access to log files\nDeny from all";
file_put_contents($logsDir . '/.htaccess', $htaccessContent);
echo "Created .htaccess file in logs directory to prevent direct access<br>";

// Create a .htaccess file in the archive directory to prevent direct access
file_put_contents(__DIR__ . '/archive/.htaccess', $htaccessContent);
echo "Created .htaccess file in archive directory to prevent direct access<br>";

// Determine if any files were actually moved or if system was already clean
$totalFilesMoved = $movedLogs + $movedPhpFiles + ($movedDebugUploads ?? 0);

// Success message with appropriate content based on whether files were moved
echo "</div></div>";

if ($totalFilesMoved > 0) {
    echo "<div class='alert alert-success mt-4'>";
    echo "<h3><i class='fas fa-check-circle me-2'></i> System Cleanup Completed</h3>";
    echo "<p>The system has been cleaned up and organized. {$movedLogs} log files and {$movedPhpFiles} temporary files have been archived.</p>";
    echo "</div>";
} else {
    echo "<div class='alert alert-info mt-4'>";
    echo "<h3><i class='fas fa-info-circle me-2'></i> System Already Clean</h3>";
    echo "<p>No files needed to be moved. The system appears to have been cleaned up already.</p>";
    echo "</div>";
}

// Add maintenance recommendations
echo "<div class='card mt-4 mb-4'>";
echo "<div class='card-header bg-light'><i class='fas fa-tools me-2'></i> Maintenance Recommendations</div>";
echo "<div class='card-body'>";
echo "<ul class='list-group'>";
echo "<li class='list-group-item'><i class='fas fa-database me-2 text-primary'></i> Consider optimizing your database tables periodically</li>";
echo "<li class='list-group-item'><i class='fas fa-trash-alt me-2 text-warning'></i> Review and clean up old documents that are no longer needed</li>";
echo "<li class='list-group-item'><i class='fas fa-shield-alt me-2 text-danger'></i> Regularly update your PHP and MySQL installations for security</li>";
echo "<li class='list-group-item'><i class='fas fa-hdd me-2 text-success'></i> Check your disk space usage and clean up large files if needed</li>";
echo "</ul>";
echo "</div>";
echo "</div>";

// Add links to both admin and user dashboards
echo "<div class='mt-4 mb-5'>";
echo "<a href='/Document_Management_System/dashboard.php' class='btn btn-primary me-2'><i class='fas fa-tachometer-alt me-2'></i> User Dashboard</a>";
echo "<a href='/Document_Management_System/admin/index.php' class='btn btn-secondary'><i class='fas fa-user-shield me-2'></i> Admin Dashboard</a>";
echo "</div>";

// Close HTML tags
echo "</div></body></html>";
?>

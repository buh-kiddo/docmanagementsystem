<?php
/**
 * Fix Logo Upload Functionality
 * 
 * This script provides a form to test and fix the logo upload functionality
 * for documents in the Document Management System.
 */

// Include necessary files
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Document.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Create log file
$logFile = __DIR__ . '/fix_logo_upload.log';
file_put_contents($logFile, "Fix Logo Upload - " . date('Y-m-d H:i:s') . "\n", FILE_APPEND);

// Get database connection
$db = getDbConnection();

// Process form submission
$message = '';
$documentId = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if we're updating an existing document
    if (isset($_POST['document_id']) && !empty($_POST['document_id'])) {
        $documentId = (int)$_POST['document_id'];
        file_put_contents($logFile, "Updating document #{$documentId}\n", FILE_APPEND);
        
        // Handle logo upload
        $logoPath = null;
        
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            // Handle file upload
            $uploadDir = __DIR__ . '/uploads/documents/';
            
            // Create directory if it doesn't exist
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Generate unique filename
            $fileExtension = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
            $uniqueFilename = 'logo_' . uniqid() . '.' . $fileExtension;
            $uploadPath = $uploadDir . $uniqueFilename;
            
            // Move uploaded file
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $uploadPath)) {
                $logoPath = '/Document_Management_System/uploads/documents/' . $uniqueFilename;
                file_put_contents($logFile, "Logo uploaded to: {$logoPath}\n", FILE_APPEND);
            } else {
                file_put_contents($logFile, "Failed to upload logo file\n", FILE_APPEND);
            }
        } else if (isset($_POST['logo_data']) && !empty($_POST['logo_data'])) {
            // Handle base64 encoded logo data
            $logoData = $_POST['logo_data'];
            
            // Extract the base64 encoded image
            if (preg_match('/^data:image\/([a-zA-Z]+);base64,(.+)$/', $logoData, $matches)) {
                $imageType = $matches[1];
                $imageData = base64_decode($matches[2]);
                
                $uploadDir = __DIR__ . '/uploads/documents/';
                
                // Create directory if it doesn't exist
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                // Generate unique filename
                $uniqueFilename = 'logo_' . uniqid() . '.' . $imageType;
                $uploadPath = $uploadDir . $uniqueFilename;
                
                // Save the image
                if (file_put_contents($uploadPath, $imageData)) {
                    $logoPath = '/Document_Management_System/uploads/documents/' . $uniqueFilename;
                    file_put_contents($logFile, "Logo saved from base64 data to: {$logoPath}\n", FILE_APPEND);
                } else {
                    file_put_contents($logFile, "Failed to save logo from base64 data\n", FILE_APPEND);
                }
            }
        }
        
        // Update document logo path
        if ($logoPath) {
            $sql = "UPDATE documents SET logo_path = ? WHERE id = ?";
            $stmt = $db->prepare($sql);
            $stmt->bind_param('si', $logoPath, $documentId);
            
            if ($stmt->execute()) {
                $message = "Logo updated successfully for document #{$documentId}";
                file_put_contents($logFile, "Updated logo path for document #{$documentId}: {$logoPath}\n", FILE_APPEND);
            } else {
                $message = "Failed to update logo: " . $stmt->error;
                file_put_contents($logFile, "Failed to update logo path: " . $stmt->error . "\n", FILE_APPEND);
            }
        } else {
            $message = "No logo data provided";
            file_put_contents($logFile, "No logo data provided for document #{$documentId}\n", FILE_APPEND);
        }
    }
}

// Get recent documents
$documents = [];
$sql = "SELECT d.id, d.document_number, d.logo_path, d.created_at, dt.name as document_type 
        FROM documents d
        LEFT JOIN document_types dt ON d.document_type_id = dt.id
        ORDER BY d.created_at DESC 
        LIMIT 10";
$result = $db->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $documents[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Fix Logo Upload</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        .logo-container {
            border: 2px dashed #ccc;
            border-radius: 5px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            margin-bottom: 20px;
            min-height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logo-preview {
            max-height: 150px;
            max-width: 100%;
            object-fit: contain;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h1>Fix Logo Upload</h1>
        <p class="lead">This tool helps fix logo upload issues for documents.</p>
        
        <?php if (!empty($message)): ?>
            <div class="alert alert-info"><?= $message ?></div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Recent Documents</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Document Number</th>
                                        <th>Type</th>
                                        <th>Created</th>
                                        <th>Logo</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($documents as $doc): ?>
                                        <tr>
                                            <td><?= $doc['id'] ?></td>
                                            <td><?= htmlspecialchars($doc['document_number']) ?></td>
                                            <td><?= htmlspecialchars($doc['document_type']) ?></td>
                                            <td><?= $doc['created_at'] ?></td>
                                            <td>
                                                <?php if (!empty($doc['logo_path'])): ?>
                                                    <img src="<?= htmlspecialchars($doc['logo_path']) ?>" alt="Logo" style="max-height: 40px;">
                                                <?php else: ?>
                                                    <span class="text-muted">No logo</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="#" class="btn btn-sm btn-primary select-document" data-id="<?= $doc['id'] ?>">
                                                    Select
                                                </a>
                                                <a href="/Document_Management_System/documents/view.php?id=<?= $doc['id'] ?>" class="btn btn-sm btn-info" target="_blank">
                                                    View
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Upload Logo</h5>
                    </div>
                    <div class="card-body">
                        <form method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="document_id" class="form-label">Document ID</label>
                                <input type="text" class="form-control" id="document_id" name="document_id" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Logo</label>
                                <div class="logo-container" id="logo-container" onclick="document.getElementById('logo-upload').click()">
                                    <div id="logo-placeholder">
                                        <i class="fas fa-plus me-2"></i> Add Logo
                                    </div>
                                    <img id="logo-preview" class="logo-preview" style="display: none;" alt="Logo Preview">
                                </div>
                                <input type="file" id="logo-upload" name="logo" accept="image/*" class="d-none" onchange="previewLogo(event)">
                                <input type="hidden" id="logo-data-input" name="logo_data">
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100">Update Logo</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Logo preview function
        function previewLogo(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('logo-preview');
                    const placeholder = document.getElementById('logo-placeholder');
                    const logoDataInput = document.getElementById('logo-data-input');
                    
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    placeholder.style.display = 'none';
                    
                    // Store the logo data in the hidden input field
                    if (logoDataInput) {
                        logoDataInput.value = e.target.result;
                        console.log('Logo data stored in hidden input');
                    }
                };
                reader.readAsDataURL(file);
            }
        }
        
        // Select document buttons
        document.querySelectorAll('.select-document').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const documentId = this.getAttribute('data-id');
                document.getElementById('document_id').value = documentId;
            });
        });
    </script>
</body>
</html>

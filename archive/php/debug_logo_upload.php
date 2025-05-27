<?php
// Debug script to check logo upload functionality
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Create a log file
$logFile = __DIR__ . '/logo_upload_debug.log';
file_put_contents($logFile, "Logo Upload Debug - " . date('Y-m-d H:i:s') . "\n", FILE_APPEND);

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Log POST data
    file_put_contents($logFile, "POST Data:\n" . print_r($_POST, true) . "\n", FILE_APPEND);
    
    // Log FILES data
    file_put_contents($logFile, "FILES Data:\n" . print_r($_FILES, true) . "\n", FILE_APPEND);
    
    // Check for logo_data
    if (isset($_POST['logo_data']) && !empty($_POST['logo_data'])) {
        file_put_contents($logFile, "Logo data found in POST (first 100 chars): " . substr($_POST['logo_data'], 0, 100) . "...\n", FILE_APPEND);
        
        // Try to save the logo
        if (preg_match('/^data:image\/([a-zA-Z]+);base64,(.+)$/', $_POST['logo_data'], $matches)) {
            $imageType = $matches[1];
            $imageData = base64_decode($matches[2]);
            
            $uploadDir = __DIR__ . '/uploads/debug/';
            
            // Create directory if it doesn't exist
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Generate unique filename
            $uniqueFilename = 'debug_logo_' . uniqid() . '.' . $imageType;
            $uploadPath = $uploadDir . $uniqueFilename;
            
            // Save the image
            if (file_put_contents($uploadPath, $imageData)) {
                file_put_contents($logFile, "Successfully saved logo to: {$uploadPath}\n", FILE_APPEND);
                echo "<div class='alert alert-success'>Logo saved successfully to {$uploadPath}</div>";
            } else {
                file_put_contents($logFile, "Failed to save logo\n", FILE_APPEND);
                echo "<div class='alert alert-danger'>Failed to save logo</div>";
            }
        } else {
            file_put_contents($logFile, "Invalid logo data format\n", FILE_APPEND);
            echo "<div class='alert alert-danger'>Invalid logo data format</div>";
        }
    } else {
        file_put_contents($logFile, "No logo_data found in POST\n", FILE_APPEND);
    }
    
    // Check for file upload
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        file_put_contents($logFile, "Logo file upload found\n", FILE_APPEND);
        
        $uploadDir = __DIR__ . '/uploads/debug/';
        
        // Create directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        // Generate unique filename
        $fileExtension = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
        $uniqueFilename = 'debug_logo_file_' . uniqid() . '.' . $fileExtension;
        $uploadPath = $uploadDir . $uniqueFilename;
        
        // Move uploaded file
        if (move_uploaded_file($_FILES['logo']['tmp_name'], $uploadPath)) {
            file_put_contents($logFile, "Successfully moved uploaded logo to: {$uploadPath}\n", FILE_APPEND);
            echo "<div class='alert alert-success'>Logo file uploaded successfully to {$uploadPath}</div>";
        } else {
            file_put_contents($logFile, "Failed to move uploaded logo\n", FILE_APPEND);
            echo "<div class='alert alert-danger'>Failed to move uploaded logo</div>";
        }
    } else {
        $error = isset($_FILES['logo']) ? $_FILES['logo']['error'] : 'No file uploaded';
        file_put_contents($logFile, "Logo file upload error: {$error}\n", FILE_APPEND);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Logo Upload Debug</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Logo Upload Debug</h1>
        <p>This form tests the logo upload functionality.</p>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5>Test File Upload</h5>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="logo" class="form-label">Select Logo File</label>
                        <input type="file" name="logo" id="logo" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-primary">Upload File</button>
                </form>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5>Test Base64 Upload</h5>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="logo-preview" class="form-label">Select Logo for Base64</label>
                        <div class="border p-3 mb-2" id="logo-container" onclick="document.getElementById('logo-upload').click()">
                            <div id="logo-placeholder" class="text-center text-muted">
                                <i class="bi bi-plus-circle"></i> Click to add logo
                            </div>
                            <img id="logo-preview" style="max-height: 200px; max-width: 100%; display: none;" alt="Logo Preview">
                            <input type="file" id="logo-upload" style="display: none;" accept="image/*" onchange="previewLogo(event)">
                        </div>
                        <input type="hidden" name="logo_data" id="logo-data-input">
                    </div>
                    <button type="submit" class="btn btn-primary">Upload Base64</button>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        function previewLogo(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('logo-preview');
                    const placeholder = document.getElementById('logo-placeholder');
                    
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    placeholder.style.display = 'none';
                    
                    // Store the base64 data in the hidden input
                    document.getElementById('logo-data-input').value = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>

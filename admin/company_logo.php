<?php
/**
 * Document Management System
 * Company Logo Management
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../models/Admin.php';
require_once __DIR__ . '/../models/Company.php';
require_once __DIR__ . '/../includes/AdminAuth.php';

// Check if admin is logged in
AdminAuth::requireLogin();

// Get admin data
$admin = AdminAuth::getAdmin();

// Get company ID from URL
$companyId = $_GET['id'] ?? null;
$message = '';
$messageType = '';

// Validate company ID
if (!$companyId) {
    header('Location: companies.php');
    exit;
}

// Get company data
$companyModel = new Company();
$company = $companyModel->find($companyId);

if (!$company) {
    header('Location: companies.php');
    exit;
}

// Handle logo upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['remove_logo']) && $_POST['remove_logo'] == 1) {
        // Remove logo
        if (!empty($company['logo'])) {
            $logoPath = __DIR__ . '/../uploads/companies/' . $company['logo'];
            if (file_exists($logoPath)) {
                unlink($logoPath);
            }
            
            // Update company with null logo
            if ($companyModel->update($companyId, ['logo' => null])) {
                $message = 'Company logo removed successfully.';
                $messageType = 'success';
                
                // Refresh company data
                $company = $companyModel->find($companyId);
            } else {
                $message = 'Failed to remove company logo.';
                $messageType = 'danger';
            }
        }
    } elseif (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        // Upload new logo
        $uploadDir = __DIR__ . '/../uploads/companies/';
        
        // Create directory if it doesn't exist
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        // Generate unique filename
        $fileName = time() . '_' . basename($_FILES['logo']['name']);
        $uploadFile = $uploadDir . $fileName;
        
        // Check file type
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $fileType = $_FILES['logo']['type'];
        
        if (!in_array($fileType, $allowedTypes)) {
            $message = 'Invalid file type. Only JPG, PNG, and GIF are allowed.';
            $messageType = 'danger';
        } else {
            // Move uploaded file
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $uploadFile)) {
                // Remove old logo if exists
                if (!empty($company['logo'])) {
                    $oldLogoPath = $uploadDir . $company['logo'];
                    if (file_exists($oldLogoPath)) {
                        unlink($oldLogoPath);
                    }
                }
                
                // Update company with new logo
                if ($companyModel->update($companyId, ['logo' => $fileName])) {
                    $message = 'Company logo uploaded successfully.';
                    $messageType = 'success';
                    
                    // Refresh company data
                    $company = $companyModel->find($companyId);
                } else {
                    $message = 'Failed to update company with new logo.';
                    $messageType = 'danger';
                }
            } else {
                $message = 'Failed to upload logo.';
                $messageType = 'danger';
            }
        }
    }
}

// HTML header
$pageTitle = 'Manage Company Logo';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - Document Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 48px 0 0;
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
        }
        .sidebar-sticky {
            position: relative;
            top: 0;
            height: calc(100vh - 48px);
            padding-top: .5rem;
            overflow-x: hidden;
            overflow-y: auto;
        }
        .nav-link {
            font-weight: 500;
            color: #333;
        }
        .nav-link.active {
            color: #0d6efd;
        }
        .nav-link:hover {
            color: #0d6efd;
        }
        .navbar-brand {
            padding-top: .75rem;
            padding-bottom: .75rem;
            font-size: 1rem;
            background-color: rgba(0, 0, 0, .25);
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .25);
        }
        .logo-container {
            border: 2px dashed #ccc;
            border-radius: 5px;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }
        .logo-preview {
            max-height: 196px;
            max-width: 100%;
            object-fit: contain;
        }
        .logo-placeholder {
            color: #6c757d;
            text-align: center;
        }
    </style>
</head>
<body>
    <header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
        <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#">DMS Admin Panel</a>
        <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="w-100"></div>
        <div class="navbar-nav">
            <div class="nav-item text-nowrap">
                <a class="nav-link px-3" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i> Sign out</a>
            </div>
        </div>
    </header>

    <div class="container-fluid">
        <div class="row">
            <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="companies.php">
                                <i class="fas fa-building me-2"></i>
                                Companies
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="users.php">
                                <i class="fas fa-users me-2"></i>
                                Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="settings.php">
                                <i class="fas fa-cog me-2"></i>
                                System Settings
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="audit_logs.php">
                                <i class="fas fa-history me-2"></i>
                                Audit Logs
                            </a>
                        </li>
                    </ul>

                    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                        <span>Admin Account</span>
                    </h6>
                    <ul class="nav flex-column mb-2">
                        <li class="nav-item">
                            <a class="nav-link" href="profile.php">
                                <i class="fas fa-user-shield me-2"></i>
                                My Profile
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../index.php" target="_blank">
                                <i class="fas fa-external-link-alt me-2"></i>
                                View Site
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><i class="fas fa-building me-2"></i> Manage Company Logo</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="companies.php" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back to Companies
                        </a>
                    </div>
                </div>

                <?php if ($message): ?>
                <div class="alert alert-<?= $messageType ?> alert-dismissible fade show" role="alert">
                    <?= $message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-image me-1"></i>
                                Company Logo for <?= htmlspecialchars($company['name']) ?>
                            </div>
                            <div class="card-body">
                                <form method="post" action="" enctype="multipart/form-data">
                                    <div class="logo-container" id="logo-container" onclick="document.getElementById('logo-upload').click()">
                                        <?php if (!empty($company['logo'])): ?>
                                            <img id="logo-preview" class="logo-preview" src="/Document_Management_System/uploads/companies/<?= htmlspecialchars($company['logo']) ?>" alt="Company Logo">
                                        <?php else: ?>
                                            <div id="logo-placeholder" class="logo-placeholder">
                                                <i class="fas fa-plus fa-2x mb-2"></i>
                                                <p>Click to add company logo</p>
                                                <p class="small text-muted">Recommended size: 400x200 pixels</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <input type="file" id="logo-upload" name="logo" accept="image/jpeg,image/png,image/gif" class="d-none" onchange="previewLogo(event)">
                                    
                                    <div class="d-flex justify-content-between">
                                        <?php if (!empty($company['logo'])): ?>
                                            <button type="submit" name="remove_logo" value="1" class="btn btn-outline-danger">
                                                <i class="fas fa-trash-alt me-1"></i> Remove Logo
                                            </button>
                                        <?php endif; ?>
                                        <button type="submit" class="btn btn-primary ms-auto">
                                            <i class="fas fa-save me-1"></i> Save Logo
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <div class="card-footer">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    This logo will appear on all documents created by this company.
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-info-circle me-1"></i>
                                Company Information
                            </div>
                            <div class="card-body">
                                <dl class="row">
                                    <dt class="col-sm-4">Company Name</dt>
                                    <dd class="col-sm-8"><?= htmlspecialchars($company['name']) ?></dd>
                                    
                                    <dt class="col-sm-4">Email</dt>
                                    <dd class="col-sm-8"><?= htmlspecialchars($company['email'] ?? 'Not set') ?></dd>
                                    
                                    <dt class="col-sm-4">Phone</dt>
                                    <dd class="col-sm-8"><?= htmlspecialchars($company['phone'] ?? 'Not set') ?></dd>
                                    
                                    <dt class="col-sm-4">Website</dt>
                                    <dd class="col-sm-8">
                                        <?php if (!empty($company['website'])): ?>
                                            <a href="<?= htmlspecialchars($company['website']) ?>" target="_blank"><?= htmlspecialchars($company['website']) ?></a>
                                        <?php else: ?>
                                            Not set
                                        <?php endif; ?>
                                    </dd>
                                    
                                    <dt class="col-sm-4">Tax Number</dt>
                                    <dd class="col-sm-8"><?= htmlspecialchars($company['tax_number'] ?? 'Not set') ?></dd>
                                </dl>
                                <a href="companies.php?action=edit&id=<?= $company['id'] ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-edit me-1"></i> Edit Company Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function previewLogo(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                const logoPreview = document.getElementById('logo-preview');
                const logoPlaceholder = document.getElementById('logo-placeholder');
                
                reader.onload = function(e) {
                    // Create image if it doesn't exist
                    if (!logoPreview || logoPreview.tagName !== 'IMG') {
                        const newImg = document.createElement('img');
                        newImg.id = 'logo-preview';
                        newImg.className = 'logo-preview';
                        newImg.alt = 'Company Logo';
                        
                        const container = document.getElementById('logo-container');
                        container.innerHTML = '';
                        container.appendChild(newImg);
                        
                        newImg.src = e.target.result;
                    } else {
                        logoPreview.src = e.target.result;
                        logoPreview.style.display = 'block';
                        
                        if (logoPlaceholder) {
                            logoPlaceholder.style.display = 'none';
                        }
                    }
                };
                
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>

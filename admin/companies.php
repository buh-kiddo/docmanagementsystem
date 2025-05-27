<?php
/**
 * Document Management System
 * Admin Companies Management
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

// Get companies
$companyModel = new Company();
$companies = $companyModel->all([], 'name ASC');

// Handle company actions
$action = $_GET['action'] ?? '';
$companyId = $_GET['id'] ?? null;
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_company']) || isset($_POST['edit_company'])) {
        // Add or edit company
        $companyData = [
            'name' => $_POST['name'] ?? '',
            'address' => $_POST['address'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'email' => $_POST['email'] ?? '',
            'website' => $_POST['website'] ?? '',
            'tax_number' => $_POST['tax_number'] ?? ''
        ];
        
        // Handle logo upload
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/companies/';
            
            // Create directory if it doesn't exist
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileName = time() . '_' . basename($_FILES['logo']['name']);
            $uploadFile = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $uploadFile)) {
                $companyData['logo'] = $fileName;
            }
        }
        
        // Handle logo removal
        if (isset($_POST['remove_logo']) && $_POST['remove_logo'] == 1) {
            $companyData['logo'] = null;
        }
        
        if (isset($_POST['edit_company'])) {
            // Update existing company
            $companyId = $_POST['company_id'] ?? null;
            if ($companyId && $companyModel->update($companyId, $companyData)) {
                $message = 'Company updated successfully.';
                $messageType = 'success';
            } else {
                $message = 'Failed to update company.';
                $messageType = 'danger';
            }
        } else {
            // Add new company
            if ($companyModel->create($companyData)) {
                $message = 'Company added successfully.';
                $messageType = 'success';
            } else {
                $message = 'Failed to add company.';
                $messageType = 'danger';
            }
        }
        
        // Refresh companies list
        $companies = $companyModel->all([], 'name ASC');
    } elseif (isset($_POST['delete_company'])) {
        // Delete company
        $companyId = $_POST['company_id'] ?? null;
        if ($companyId && $companyModel->delete($companyId)) {
            $message = 'Company deleted successfully.';
            $messageType = 'success';
        } else {
            $message = 'Failed to delete company.';
            $messageType = 'danger';
        }
        
        // Refresh companies list
        $companies = $companyModel->all([], 'name ASC');
    }
}

// Get company for editing
$editCompany = null;
if ($action === 'edit' && $companyId) {
    $editCompany = $companyModel->find($companyId);
}

// HTML header
$pageTitle = 'Manage Companies';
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
                    <h1 class="h2"><i class="fas fa-building me-2"></i> Manage Companies</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addCompanyModal">
                            <i class="fas fa-plus me-1"></i> Add Company
                        </button>
                    </div>
                </div>

                <?php if ($message): ?>
                <div class="alert alert-<?= $messageType ?> alert-dismissible fade show" role="alert">
                    <?= $message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Website</th>
                                <th>Tax Number</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($companies)): ?>
                                <tr>
                                    <td colspan="7" class="text-center">No companies found</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($companies as $index => $company): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($company['name']) ?></td>
                                    <td><?= htmlspecialchars($company['email']) ?></td>
                                    <td><?= htmlspecialchars($company['phone']) ?></td>
                                    <td><?= htmlspecialchars($company['website']) ?></td>
                                    <td><?= htmlspecialchars($company['tax_number']) ?></td>
                                    <td>
                                        <a href="?action=edit&id=<?= $company['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit Company">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="company_logo.php?id=<?= $company['id'] ?>" class="btn btn-sm btn-outline-info" title="Manage Logo">
                                            <i class="fas fa-image"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteCompanyModal<?= $company['id'] ?>" title="Delete Company">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        
                                        <!-- Delete Company Modal -->
                                        <div class="modal fade" id="deleteCompanyModal<?= $company['id'] ?>" tabindex="-1" aria-labelledby="deleteCompanyModalLabel<?= $company['id'] ?>" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="deleteCompanyModalLabel<?= $company['id'] ?>">Confirm Delete</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        Are you sure you want to delete the company "<?= htmlspecialchars($company['name']) ?>"?
                                                        <p class="text-danger mt-2">
                                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                                            Warning: This will also delete all users, documents, and data associated with this company.
                                                        </p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <form method="post" action="">
                                                            <input type="hidden" name="company_id" value="<?= $company['id'] ?>">
                                                            <button type="submit" name="delete_company" class="btn btn-danger">Delete Company</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>

    <!-- Add Company Modal -->
    <div class="modal fade" id="addCompanyModal" tabindex="-1" aria-labelledby="addCompanyModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addCompanyModalLabel">Add New Company</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post" action="">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Company Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control" id="address" name="address" rows="2"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>
                        <div class="mb-3">
                            <label for="website" class="form-label">Website</label>
                            <input type="text" class="form-control" id="website" name="website">
                        </div>
                        <div class="mb-3">
                            <label for="tax_number" class="form-label">Tax Number</label>
                            <input type="text" class="form-control" id="tax_number" name="tax_number">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_company" class="btn btn-primary">Add Company</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Company Modal -->
    <?php if ($editCompany): ?>
    <div class="modal fade" id="editCompanyModal" tabindex="-1" aria-labelledby="editCompanyModalLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editCompanyModalLabel">Edit Company</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post" action="">
                    <div class="modal-body">
                        <input type="hidden" name="company_id" value="<?= $editCompany['id'] ?>">
                        <div class="mb-3">
                            <label for="edit_name" class="form-label">Company Name</label>
                            <input type="text" class="form-control" id="edit_name" name="name" value="<?= htmlspecialchars($editCompany['name']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_address" class="form-label">Address</label>
                            <textarea class="form-control" id="edit_address" name="address" rows="2"><?= htmlspecialchars($editCompany['address']) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="edit_phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="edit_phone" name="phone" value="<?= htmlspecialchars($editCompany['phone']) ?>">
                        </div>
                        <div class="mb-3">
                            <label for="edit_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit_email" name="email" value="<?= htmlspecialchars($editCompany['email']) ?>">
                        </div>
                        <div class="mb-3">
                            <label for="edit_website" class="form-label">Website</label>
                            <input type="text" class="form-control" id="edit_website" name="website" value="<?= htmlspecialchars($editCompany['website']) ?>">
                        </div>
                        <div class="mb-3">
                            <label for="edit_tax_number" class="form-label">Tax Number</label>
                            <input type="text" class="form-control" id="edit_tax_number" name="tax_number" value="<?= htmlspecialchars($editCompany['tax_number']) ?>">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="companies.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" name="edit_company" class="btn btn-primary">Update Company</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var editModal = new bootstrap.Modal(document.getElementById('editCompanyModal'));
            editModal.show();
        });
    </script>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

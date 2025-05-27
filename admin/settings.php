<?php
/**
 * Document Management System
 * Admin System Settings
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

// Get models
$companyModel = new Company();

// Handle settings actions
$message = '';
$messageType = '';

// Get system settings
$settings = [];

// Check if settings table exists
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$checkTable = $mysqli->query("SHOW TABLES LIKE 'settings'");
if ($checkTable->num_rows > 0) {
    // Get global settings (not associated with any company)
    $sql = "SELECT * FROM settings WHERE company_id IS NULL";
    $result = $mysqli->query($sql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
    }
}
$mysqli->close();

// Default settings if not found
$defaultSettings = [
    'site_name' => 'Document Management System',
    'site_description' => 'A comprehensive system for managing documents',
    'company_logo' => '',
    'default_language' => 'en',
    'items_per_page' => '10',
    'enable_notifications' => '1',
    'enable_audit_logging' => '1',
    'allow_registration' => '0',
    'maintenance_mode' => '0',
    'maintenance_message' => 'System is currently under maintenance. Please try again later.',
    'smtp_host' => '',
    'smtp_port' => '587',
    'smtp_username' => '',
    'smtp_password' => '',
    'smtp_from_email' => '',
    'smtp_from_name' => 'Document Management System'
];

// Merge with defaults
foreach ($defaultSettings as $key => $value) {
    if (!isset($settings[$key])) {
        $settings[$key] = $value;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    // Create settings table if it doesn't exist
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $createTable = "CREATE TABLE IF NOT EXISTS settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        company_id INT,
        setting_key VARCHAR(100) NOT NULL,
        setting_value TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
        UNIQUE KEY (company_id, setting_key)
    )";
    $mysqli->query($createTable);
    
    // Update settings
    foreach ($_POST['settings'] as $key => $value) {
        // Check if setting exists
        $sql = "SELECT id FROM settings WHERE company_id IS NULL AND setting_key = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('s', $key);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Update existing setting
            $sql = "UPDATE settings SET setting_value = ? WHERE company_id IS NULL AND setting_key = ?";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param('ss', $value, $key);
        } else {
            // Insert new setting
            $sql = "INSERT INTO settings (company_id, setting_key, setting_value) VALUES (NULL, ?, ?)";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param('ss', $key, $value);
        }
        
        $stmt->execute();
    }
    
    $mysqli->close();
    
    $message = 'Settings saved successfully.';
    $messageType = 'success';
    
    // Update settings array
    $settings = $_POST['settings'];
}

// HTML header
$pageTitle = 'System Settings';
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
        .settings-section {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }
        .settings-section h3 {
            margin-bottom: 1.5rem;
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
                            <a class="nav-link" href="companies.php">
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
                            <a class="nav-link active" href="settings.php">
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
                    <h1 class="h2"><i class="fas fa-cog me-2"></i> System Settings</h1>
                </div>

                <?php if ($message): ?>
                <div class="alert alert-<?= $messageType ?> alert-dismissible fade show" role="alert">
                    <?= $message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>

                <form method="post" action="">
                    <div class="card mb-4">
                        <div class="card-header">
                            <ul class="nav nav-tabs card-header-tabs" id="settingsTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab" aria-controls="general" aria-selected="true">General</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="email-tab" data-bs-toggle="tab" data-bs-target="#email" type="button" role="tab" aria-controls="email" aria-selected="false">Email</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab" aria-controls="security" aria-selected="false">Security</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="maintenance-tab" data-bs-toggle="tab" data-bs-target="#maintenance" type="button" role="tab" aria-controls="maintenance" aria-selected="false">Maintenance</button>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="tab-content" id="settingsTabsContent">
                                <!-- General Settings -->
                                <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
                                    <div class="settings-section">
                                        <h3>Site Information</h3>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="site_name" class="form-label">Site Name</label>
                                                    <input type="text" class="form-control" id="site_name" name="settings[site_name]" value="<?= htmlspecialchars($settings['site_name']) ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="site_description" class="form-label">Site Description</label>
                                                    <input type="text" class="form-control" id="site_description" name="settings[site_description]" value="<?= htmlspecialchars($settings['site_description']) ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="company_logo" class="form-label">Company Logo URL</label>
                                            <input type="text" class="form-control" id="company_logo" name="settings[company_logo]" value="<?= htmlspecialchars($settings['company_logo']) ?>">
                                            <small class="text-muted">Enter the URL of your company logo</small>
                                        </div>
                                    </div>
                                    
                                    <div class="settings-section">
                                        <h3>Display Settings</h3>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="default_language" class="form-label">Default Language</label>
                                                    <select class="form-select" id="default_language" name="settings[default_language]">
                                                        <option value="en" <?= $settings['default_language'] === 'en' ? 'selected' : '' ?>>English</option>
                                                        <option value="fr" <?= $settings['default_language'] === 'fr' ? 'selected' : '' ?>>French</option>
                                                        <option value="es" <?= $settings['default_language'] === 'es' ? 'selected' : '' ?>>Spanish</option>
                                                        <option value="de" <?= $settings['default_language'] === 'de' ? 'selected' : '' ?>>German</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="items_per_page" class="form-label">Items Per Page</label>
                                                    <input type="number" class="form-control" id="items_per_page" name="settings[items_per_page]" value="<?= htmlspecialchars($settings['items_per_page']) ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Email Settings -->
                                <div class="tab-pane fade" id="email" role="tabpanel" aria-labelledby="email-tab">
                                    <div class="settings-section">
                                        <h3>SMTP Configuration</h3>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="smtp_host" class="form-label">SMTP Host</label>
                                                    <input type="text" class="form-control" id="smtp_host" name="settings[smtp_host]" value="<?= htmlspecialchars($settings['smtp_host']) ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="smtp_port" class="form-label">SMTP Port</label>
                                                    <input type="text" class="form-control" id="smtp_port" name="settings[smtp_port]" value="<?= htmlspecialchars($settings['smtp_port']) ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="smtp_username" class="form-label">SMTP Username</label>
                                                    <input type="text" class="form-control" id="smtp_username" name="settings[smtp_username]" value="<?= htmlspecialchars($settings['smtp_username']) ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="smtp_password" class="form-label">SMTP Password</label>
                                                    <input type="password" class="form-control" id="smtp_password" name="settings[smtp_password]" value="<?= htmlspecialchars($settings['smtp_password']) ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="smtp_from_email" class="form-label">From Email</label>
                                                    <input type="email" class="form-control" id="smtp_from_email" name="settings[smtp_from_email]" value="<?= htmlspecialchars($settings['smtp_from_email']) ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="smtp_from_name" class="form-label">From Name</label>
                                                    <input type="text" class="form-control" id="smtp_from_name" name="settings[smtp_from_name]" value="<?= htmlspecialchars($settings['smtp_from_name']) ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <button type="button" class="btn btn-outline-primary">Test Email Configuration</button>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Security Settings -->
                                <div class="tab-pane fade" id="security" role="tabpanel" aria-labelledby="security-tab">
                                    <div class="settings-section">
                                        <h3>Security Settings</h3>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="enable_audit_logging" name="settings[enable_audit_logging]" value="1" <?= $settings['enable_audit_logging'] ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="enable_audit_logging">Enable Audit Logging</label>
                                            <div class="form-text">Log all user actions for security and compliance purposes</div>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="enable_notifications" name="settings[enable_notifications]" value="1" <?= $settings['enable_notifications'] ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="enable_notifications">Enable Notifications</label>
                                            <div class="form-text">Send notifications for important events</div>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="allow_registration" name="settings[allow_registration]" value="1" <?= $settings['allow_registration'] ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="allow_registration">Allow User Registration</label>
                                            <div class="form-text">Allow users to register accounts (not recommended for secure environments)</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Maintenance Settings -->
                                <div class="tab-pane fade" id="maintenance" role="tabpanel" aria-labelledby="maintenance-tab">
                                    <div class="settings-section">
                                        <h3>Maintenance Mode</h3>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="maintenance_mode" name="settings[maintenance_mode]" value="1" <?= $settings['maintenance_mode'] ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="maintenance_mode">Enable Maintenance Mode</label>
                                            <div class="form-text">When enabled, only administrators can access the system</div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="maintenance_message" class="form-label">Maintenance Message</label>
                                            <textarea class="form-control" id="maintenance_message" name="settings[maintenance_message]" rows="3"><?= htmlspecialchars($settings['maintenance_message']) ?></textarea>
                                        </div>
                                    </div>
                                    
                                    <div class="settings-section">
                                        <h3>Database Maintenance</h3>
                                        <div class="mb-3">
                                            <button type="button" class="btn btn-outline-primary me-2">Backup Database</button>
                                            <button type="button" class="btn btn-outline-warning">Optimize Database</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" name="save_settings" class="btn btn-primary">Save Settings</button>
                            <button type="reset" class="btn btn-secondary">Reset</button>
                        </div>
                    </div>
                </form>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
/**
 * Document Management System
 * Settings Page
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/includes/Auth.php';
require_once __DIR__ . '/models/Setting.php';

// Check if user is logged in and is admin
if (!Auth::isLoggedIn() || !Auth::isAdmin()) {
    header('Location: /Document_Management_System/login.php');
    exit;
}

// Create model instance
$settingModel = new Setting();

// Get company ID
$companyId = Auth::getUser()['company_id'];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings = [
        'company_name' => $_POST['company_name'] ?? '',
        'company_email' => $_POST['company_email'] ?? '',
        'company_phone' => $_POST['company_phone'] ?? '',
        'company_address' => $_POST['company_address'] ?? '',
        'default_document_footer' => $_POST['default_document_footer'] ?? '',
        'enable_notifications' => isset($_POST['enable_notifications']) ? '1' : '0',
        'enable_audit_logs' => isset($_POST['enable_audit_logs']) ? '1' : '0',
        'document_number_format' => $_POST['document_number_format'] ?? '{TYPE}-{YEAR}-{NUMBER}',
    ];
    
    foreach ($settings as $key => $value) {
        $settingModel->updateSetting($companyId, $key, $value);
    }
    
    // Set flash message
    $_SESSION['flash'] = [
        'success' => 'Settings updated successfully'
    ];
    
    // Redirect to refresh page
    header('Location: /Document_Management_System/settings.php');
    exit;
}

// Get current settings
$settings = $settingModel->getSettingsByCompany($companyId);

// Convert to associative array for easier access
$settingsArray = [];
foreach ($settings as $setting) {
    $settingsArray[$setting['setting_key']] = $setting['setting_value'];
}

// Set page title
$pageTitle = 'System Settings - Document Management System';

// Start output buffering
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">System Settings</h1>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <form method="post" action="/Document_Management_System/settings.php">
                    <ul class="nav nav-tabs" id="settingsTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="company-tab" data-bs-toggle="tab" data-bs-target="#company" type="button" role="tab" aria-controls="company" aria-selected="true">Company</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="documents-tab" data-bs-toggle="tab" data-bs-target="#documents" type="button" role="tab" aria-controls="documents" aria-selected="false">Documents</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="system-tab" data-bs-toggle="tab" data-bs-target="#system" type="button" role="tab" aria-controls="system" aria-selected="false">System</button>
                        </li>
                    </ul>
                    
                    <div class="tab-content p-3 border border-top-0 rounded-bottom" id="settingsTabsContent">
                        <!-- Company Settings -->
                        <div class="tab-pane fade show active" id="company" role="tabpanel" aria-labelledby="company-tab">
                            <div class="mb-3">
                                <label for="company_name" class="form-label">Company Name</label>
                                <input type="text" class="form-control" id="company_name" name="company_name" value="<?= htmlspecialchars($settingsArray['company_name'] ?? '') ?>">
                            </div>
                            <div class="mb-3">
                                <label for="company_email" class="form-label">Company Email</label>
                                <input type="email" class="form-control" id="company_email" name="company_email" value="<?= htmlspecialchars($settingsArray['company_email'] ?? '') ?>">
                            </div>
                            <div class="mb-3">
                                <label for="company_phone" class="form-label">Company Phone</label>
                                <input type="text" class="form-control" id="company_phone" name="company_phone" value="<?= htmlspecialchars($settingsArray['company_phone'] ?? '') ?>">
                            </div>
                            <div class="mb-3">
                                <label for="company_address" class="form-label">Company Address</label>
                                <textarea class="form-control" id="company_address" name="company_address" rows="3"><?= htmlspecialchars($settingsArray['company_address'] ?? '') ?></textarea>
                            </div>
                        </div>
                        
                        <!-- Document Settings -->
                        <div class="tab-pane fade" id="documents" role="tabpanel" aria-labelledby="documents-tab">
                            <div class="mb-3">
                                <label for="document_number_format" class="form-label">Document Number Format</label>
                                <input type="text" class="form-control" id="document_number_format" name="document_number_format" value="<?= htmlspecialchars($settingsArray['document_number_format'] ?? '{TYPE}-{YEAR}-{NUMBER}') ?>">
                                <div class="form-text">Available placeholders: {TYPE}, {YEAR}, {MONTH}, {DAY}, {NUMBER}</div>
                            </div>
                            <div class="mb-3">
                                <label for="default_document_footer" class="form-label">Default Document Footer</label>
                                <textarea class="form-control" id="default_document_footer" name="default_document_footer" rows="3"><?= htmlspecialchars($settingsArray['default_document_footer'] ?? '') ?></textarea>
                            </div>
                        </div>
                        
                        <!-- System Settings -->
                        <div class="tab-pane fade" id="system" role="tabpanel" aria-labelledby="system-tab">
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="enable_notifications" name="enable_notifications" <?= ($settingsArray['enable_notifications'] ?? '1') == '1' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="enable_notifications">Enable Notifications</label>
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="enable_audit_logs" name="enable_audit_logs" <?= ($settingsArray['enable_audit_logs'] ?? '1') == '1' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="enable_audit_logs">Enable Audit Logs</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">Save Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
// Get content
$content = ob_get_clean();

// Include layout
require_once __DIR__ . '/views/layouts/main.php';
?>

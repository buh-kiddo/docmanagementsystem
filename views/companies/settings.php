<?php
// Company settings form
$pageTitle = 'Company Settings - Document Management System';

ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Company Settings: <?= htmlspecialchars($company['name']) ?></h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="/Document_Management_System/companies/view.php?id=<?= $company['id'] ?>" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Company
        </a>
    </div>
</div>

<div class="row">
    <!-- Document Settings -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-file-alt me-1"></i>
                Document Settings
            </div>
            <div class="card-body">
                <form action="/Document_Management_System/companies/settings.php?id=<?= $company['id'] ?>" method="post">
                    <input type="hidden" name="setting_type" value="document">
                    
                    <!-- Document Numbering -->
                    <div class="mb-3">
                        <label for="document_prefix" class="form-label">Document Number Prefix</label>
                        <input type="text" class="form-control" id="document_prefix" name="document_prefix" value="<?= htmlspecialchars($settings['document_prefix'] ?? '') ?>" placeholder="e.g., INV-">
                        <small class="form-text text-muted">This prefix will be added to all document numbers.</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="document_next_number" class="form-label">Next Document Number</label>
                        <input type="number" class="form-control" id="document_next_number" name="document_next_number" value="<?= htmlspecialchars($settings['document_next_number'] ?? '1') ?>" min="1">
                    </div>
                    
                    <div class="mb-3">
                        <label for="document_number_padding" class="form-label">Number Padding</label>
                        <select class="form-select" id="document_number_padding" name="document_number_padding">
                            <option value="0" <?= ($settings['document_number_padding'] ?? 0) == 0 ? 'selected' : '' ?>>No padding (1, 2, 3...)</option>
                            <option value="3" <?= ($settings['document_number_padding'] ?? 0) == 3 ? 'selected' : '' ?>>3 digits (001, 002, 003...)</option>
                            <option value="4" <?= ($settings['document_number_padding'] ?? 0) == 4 ? 'selected' : '' ?>>4 digits (0001, 0002, 0003...)</option>
                            <option value="5" <?= ($settings['document_number_padding'] ?? 0) == 5 ? 'selected' : '' ?>>5 digits (00001, 00002, 00003...)</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="include_year_in_number" name="include_year_in_number" value="1" <?= ($settings['include_year_in_number'] ?? 0) == 1 ? 'checked' : '' ?>>
                            <label class="form-check-label" for="include_year_in_number">
                                Include year in document number (e.g., INV-2023-001)
                            </label>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Document Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Email Settings -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-envelope me-1"></i>
                Email Settings
            </div>
            <div class="card-body">
                <form action="/Document_Management_System/companies/settings.php?id=<?= $company['id'] ?>" method="post">
                    <input type="hidden" name="setting_type" value="email">
                    
                    <!-- Email Configuration -->
                    <div class="mb-3">
                        <label for="email_from_name" class="form-label">From Name</label>
                        <input type="text" class="form-control" id="email_from_name" name="email_from_name" value="<?= htmlspecialchars($settings['email_from_name'] ?? $company['name']) ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="email_from_address" class="form-label">From Email Address</label>
                        <input type="email" class="form-control" id="email_from_address" name="email_from_address" value="<?= htmlspecialchars($settings['email_from_address'] ?? $company['email']) ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="email_signature" class="form-label">Email Signature</label>
                        <textarea class="form-control" id="email_signature" name="email_signature" rows="4"><?= htmlspecialchars($settings['email_signature'] ?? '') ?></textarea>
                    </div>
                    
                    <!-- SMTP Settings -->
                    <h6 class="mt-4">SMTP Settings</h6>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="use_smtp" name="use_smtp" value="1" <?= ($settings['use_smtp'] ?? 0) == 1 ? 'checked' : '' ?>>
                            <label class="form-check-label" for="use_smtp">
                                Use SMTP for sending emails
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="smtp_host" class="form-label">SMTP Host</label>
                        <input type="text" class="form-control" id="smtp_host" name="smtp_host" value="<?= htmlspecialchars($settings['smtp_host'] ?? '') ?>">
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="smtp_port" class="form-label">SMTP Port</label>
                            <input type="number" class="form-control" id="smtp_port" name="smtp_port" value="<?= htmlspecialchars($settings['smtp_port'] ?? '587') ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="smtp_security" class="form-label">Security</label>
                            <select class="form-select" id="smtp_security" name="smtp_security">
                                <option value="tls" <?= ($settings['smtp_security'] ?? 'tls') == 'tls' ? 'selected' : '' ?>>TLS</option>
                                <option value="ssl" <?= ($settings['smtp_security'] ?? 'tls') == 'ssl' ? 'selected' : '' ?>>SSL</option>
                                <option value="none" <?= ($settings['smtp_security'] ?? 'tls') == 'none' ? 'selected' : '' ?>>None</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="smtp_username" class="form-label">SMTP Username</label>
                        <input type="text" class="form-control" id="smtp_username" name="smtp_username" value="<?= htmlspecialchars($settings['smtp_username'] ?? '') ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="smtp_password" class="form-label">SMTP Password</label>
                        <input type="password" class="form-control" id="smtp_password" name="smtp_password" value="<?= !empty($settings['smtp_password']) ? '********' : '' ?>">
                        <small class="form-text text-muted">Leave blank to keep current password</small>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Email Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Notification Settings -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-bell me-1"></i>
        Notification Settings
    </div>
    <div class="card-body">
        <form action="/Document_Management_System/companies/settings.php?id=<?= $company['id'] ?>" method="post">
            <input type="hidden" name="setting_type" value="notification">
            
            <div class="row">
                <div class="col-md-6">
                    <h6>Document Notifications</h6>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="notify_document_created" name="notify_document_created" value="1" <?= ($settings['notify_document_created'] ?? 1) == 1 ? 'checked' : '' ?>>
                            <label class="form-check-label" for="notify_document_created">
                                Notify when a document is created
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="notify_document_updated" name="notify_document_updated" value="1" <?= ($settings['notify_document_updated'] ?? 1) == 1 ? 'checked' : '' ?>>
                            <label class="form-check-label" for="notify_document_updated">
                                Notify when a document is updated
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="notify_document_status_changed" name="notify_document_status_changed" value="1" <?= ($settings['notify_document_status_changed'] ?? 1) == 1 ? 'checked' : '' ?>>
                            <label class="form-check-label" for="notify_document_status_changed">
                                Notify when a document status changes
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <h6>User Notifications</h6>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="notify_user_created" name="notify_user_created" value="1" <?= ($settings['notify_user_created'] ?? 1) == 1 ? 'checked' : '' ?>>
                            <label class="form-check-label" for="notify_user_created">
                                Notify when a user is created
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="notify_user_login" name="notify_user_login" value="1" <?= ($settings['notify_user_login'] ?? 0) == 1 ? 'checked' : '' ?>>
                            <label class="form-check-label" for="notify_user_login">
                                Notify on user login
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="notify_failed_login" name="notify_failed_login" value="1" <?= ($settings['notify_failed_login'] ?? 1) == 1 ? 'checked' : '' ?>>
                            <label class="form-check-label" for="notify_failed_login">
                                Notify on failed login attempts
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <h6 class="mt-3">Notification Recipients</h6>
            <div class="mb-3">
                <label for="notification_emails" class="form-label">Additional Email Recipients</label>
                <input type="text" class="form-control" id="notification_emails" name="notification_emails" value="<?= htmlspecialchars($settings['notification_emails'] ?? '') ?>" placeholder="email1@example.com, email2@example.com">
                <small class="form-text text-muted">Comma-separated list of email addresses to receive notifications</small>
            </div>
            
            <!-- Submit Button -->
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Notification Settings
                </button>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>

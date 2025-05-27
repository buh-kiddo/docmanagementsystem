<?php
// Company deletion confirmation
$pageTitle = 'Delete Company - Document Management System';

ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Delete Company: <?= htmlspecialchars($company['name']) ?></h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="/Document_Management_System/companies/view.php?id=<?= $company['id'] ?>" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Company
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header bg-danger text-white">
        <i class="fas fa-exclamation-triangle me-1"></i>
        Warning: This action cannot be undone
    </div>
    <div class="card-body">
        <div class="alert alert-danger">
            <h5 class="alert-heading">Are you sure you want to delete this company?</h5>
            <p>You are about to delete the company <strong><?= htmlspecialchars($company['name']) ?></strong>. This action cannot be undone and will also delete:</p>
            <ul>
                <li>All users associated with this company</li>
                <li>All clients associated with this company</li>
                <li>All documents and document versions</li>
                <li>All workflows and approvals</li>
            </ul>
            <p>Please confirm that you want to proceed with this deletion.</p>
        </div>
        
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-info-circle me-1"></i>
                Company Information
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th style="width: 30%;">Name:</th>
                        <td><?= htmlspecialchars($company['name']) ?></td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td><?= !empty($company['email']) ? htmlspecialchars($company['email']) : '<em>Not specified</em>' ?></td>
                    </tr>
                    <tr>
                        <th>Users:</th>
                        <td>
                            <span class="badge bg-primary"><?= $user_count ?? 0 ?> users</span>
                        </td>
                    </tr>
                    <tr>
                        <th>Clients:</th>
                        <td>
                            <span class="badge bg-success"><?= $client_count ?? 0 ?> clients</span>
                        </td>
                    </tr>
                    <tr>
                        <th>Documents:</th>
                        <td>
                            <span class="badge bg-info"><?= $document_count ?? 0 ?> documents</span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        
        <form action="/Document_Management_System/companies/delete.php?id=<?= $company['id'] ?>" method="post">
            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="confirm_delete" name="confirm_delete" required>
                    <label class="form-check-label" for="confirm_delete">
                        I understand that this action cannot be undone and all associated data will be permanently deleted.
                    </label>
                </div>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <input type="hidden" name="confirm" value="yes">
                <button type="submit" class="btn btn-danger me-2">
                    <i class="fas fa-trash"></i> Delete Company
                </button>
                <a href="/Document_Management_System/companies/view.php?id=<?= $company['id'] ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>

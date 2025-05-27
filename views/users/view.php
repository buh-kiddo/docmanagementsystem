<?php
// User view
$pageTitle = 'User Details - Document Management System';

ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">User: <?= htmlspecialchars($user['username']) ?></h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <?php if (Auth::isAdmin() || Auth::isManager() || Auth::getCurrentUserId() == $user['id']): ?>
        <a href="/Document_Management_System/users/edit.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-warning me-2">
            <i class="fas fa-edit"></i> Edit
        </a>
        <?php endif; ?>
        <a href="/Document_Management_System/users/index.php" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Users
        </a>
    </div>
</div>

<div class="row">
    <!-- User Information -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-user me-1"></i>
                User Information
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th style="width: 30%;">Username:</th>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                    </tr>
                    <tr>
                        <th>Name:</th>
                        <td><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td><?= !empty($user['phone']) ? htmlspecialchars($user['phone']) : '<em>Not specified</em>' ?></td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <span class="badge bg-<?= $user['status'] === 'active' ? 'success' : 'danger' ?>">
                                <?= ucfirst($user['status']) ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Company:</th>
                        <td>
                            <?php if (!empty($user['company_name'])): ?>
                                <a href="/Document_Management_System/companies/view.php?id=<?= $user['company_id'] ?>">
                                    <?= htmlspecialchars($user['company_name']) ?>
                                </a>
                            <?php else: ?>
                                <em>Not assigned</em>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Roles:</th>
                        <td>
                            <?php if (!empty($user['roles'])): ?>
                                <?php foreach ($user['roles'] as $role): ?>
                                    <span class="badge bg-info me-1"><?= htmlspecialchars($role['name']) ?></span>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <em>No roles assigned</em>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Created:</th>
                        <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                    </tr>
                    <tr>
                        <th>Last Login:</th>
                        <td><?= !empty($user['last_login']) ? date('M d, Y H:i', strtotime($user['last_login'])) : '<em>Never</em>' ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <!-- User Activity -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chart-line me-1"></i>
                Activity
            </div>
            <div class="card-body">
                <?php if (isset($user['activity']) && !empty($user['activity'])): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Action</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($user['activity'] as $activity): ?>
                                    <tr>
                                        <td><?= date('M d, Y H:i', strtotime($activity['timestamp'])) ?></td>
                                        <td><?= htmlspecialchars($activity['action']) ?></td>
                                        <td><?= htmlspecialchars($activity['details']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p>No activity recorded for this user.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- User Documents -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-file-alt me-1"></i>
        Documents Created by User
    </div>
    <div class="card-body">
        <?php if (empty($documents)): ?>
            <div class="alert alert-info">
                No documents created by this user.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Number</th>
                            <th>Type</th>
                            <th>Client</th>
                            <th>Issue Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($documents as $document): ?>
                            <tr>
                                <td>
                                    <a href="/Document_Management_System/documents/view.php?id=<?= $document['id'] ?>">
                                        <?= htmlspecialchars($document['document_number']) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($document['document_type_name']) ?></td>
                                <td>
                                    <a href="/Document_Management_System/clients/view.php?id=<?= $document['client_id'] ?>">
                                        <?= htmlspecialchars($document['client_name']) ?>
                                    </a>
                                </td>
                                <td><?= date('M d, Y', strtotime($document['issue_date'])) ?></td>
                                <td>
                                    <span class="badge bg-<?= getStatusBadgeClass($document['status']) ?>">
                                        <?= formatStatus($document['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="/Document_Management_System/documents/view.php?id=<?= $document['id'] ?>" class="btn btn-primary" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="/Document_Management_System/documents/edit.php?id=<?= $document['id'] ?>" class="btn btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
// Helper functions
function getStatusBadgeClass($status) {
    switch ($status) {
        case 'draft':
            return 'secondary';
        case 'pending_approval':
            return 'warning';
        case 'approved':
            return 'success';
        case 'rejected':
            return 'danger';
        case 'archived':
            return 'info';
        default:
            return 'secondary';
    }
}

function formatStatus($status) {
    return ucwords(str_replace('_', ' ', $status));
}

$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>

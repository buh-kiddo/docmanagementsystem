<?php
// User view
$pageTitle = 'User Details - Document Management System';

ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="/Document_Management_System/users.php" class="text-decoration-none">Users</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($user['username']) ?></li>
            </ol>
        </nav>
        <h1 class="h2 mb-0 d-flex align-items-center">
            <span class="badge bg-primary rounded-pill me-2"><i class="fas fa-user"></i></span>
            <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>
            <span class="badge bg-<?= $user['status'] === 'active' ? 'success' : 'danger' ?> ms-2">
                <?= ucfirst($user['status']) ?>
            </span>
        </h1>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <?php if (Auth::isAdmin() || Auth::isManager() || Auth::getCurrentUserId() == $user['id']): ?>
        <a href="/Document_Management_System/users.php?action=edit&id=<?= $user['id'] ?>" class="btn btn-sm btn-warning me-2">
            <i class="fas fa-edit me-1"></i> Edit
        </a>
        <?php endif; ?>
        <a href="/Document_Management_System/users.php" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-arrow-left me-1"></i> Back to Users
        </a>
    </div>
</div>

<div class="row">
    <!-- User Information -->
    <div class="col-md-6 mb-4">
        <div class="modern-card">
            <h5><i class="fas fa-id-card"></i> User Information</h5>
            
            <div class="field-items-container">
                <!-- Row 1: Username and Full Name -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="field-item">
                            <div class="field-icon"><i class="fas fa-user"></i></div>
                            <div class="field-content">
                                <div class="field-label">Username</div>
                                <div class="field-value"><?= htmlspecialchars($user['username']) ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field-item">
                            <div class="field-icon"><i class="fas fa-user-tag"></i></div>
                            <div class="field-content">
                                <div class="field-label">Full Name</div>
                                <div class="field-value"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Row 2: Email and Phone -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="field-item">
                            <div class="field-icon"><i class="fas fa-envelope"></i></div>
                            <div class="field-content">
                                <div class="field-label">Email Address</div>
                                <div class="field-value"><?= htmlspecialchars($user['email']) ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field-item">
                            <div class="field-icon"><i class="fas fa-phone"></i></div>
                            <div class="field-content">
                                <div class="field-label">Phone Number</div>
                                <div class="field-value"><?= !empty($user['phone']) ? htmlspecialchars($user['phone']) : '<em class="text-muted">Not specified</em>' ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Row 3: Status and Company -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="field-item">
                            <div class="field-icon"><i class="fas fa-toggle-on"></i></div>
                            <div class="field-content">
                                <div class="field-label">Account Status</div>
                                <div class="field-value">
                                    <span class="badge rounded-pill bg-<?= $user['status'] === 'active' ? 'success' : 'danger' ?>">
                                        <i class="fas fa-<?= $user['status'] === 'active' ? 'check-circle' : 'times-circle' ?> me-1"></i>
                                        <?= ucfirst($user['status']) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field-item">
                            <div class="field-icon"><i class="fas fa-building"></i></div>
                            <div class="field-content">
                                <div class="field-label">Company</div>
                                <div class="field-value">
                                    <?php if (!empty($user['company_name'])): ?>
                                        <a href="/Document_Management_System/companies/view.php?id=<?= $user['company_id'] ?>" class="text-decoration-none">
                                            <?= htmlspecialchars($user['company_name']) ?>
                                        </a>
                                    <?php else: ?>
                                        <em class="text-muted">Not assigned</em>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Row 4: User Roles -->
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="field-item">
                            <div class="field-icon"><i class="fas fa-user-shield"></i></div>
                            <div class="field-content">
                                <div class="field-label">User Roles</div>
                                <div class="field-value">
                                    <?php if (!empty($user['roles'])): ?>
                                        <?php foreach ($user['roles'] as $role): ?>
                                            <?php 
                                                $badgeClass = 'bg-secondary';
                                                if ($role['name'] === 'admin') $badgeClass = 'bg-danger';
                                                elseif ($role['name'] === 'manager') $badgeClass = 'bg-success';
                                                elseif ($role['name'] === 'user') $badgeClass = 'bg-primary';
                                                elseif ($role['name'] === 'auditor') $badgeClass = 'bg-warning text-dark';
                                            ?>
                                            <span class="badge rounded-pill <?= $badgeClass ?> me-1">
                                                <?= htmlspecialchars($role['name']) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <em class="text-muted">No roles assigned</em>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Row 5: Account Created and Last Login -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="field-item">
                            <div class="field-icon"><i class="fas fa-calendar-plus"></i></div>
                            <div class="field-content">
                                <div class="field-label">Account Created</div>
                                <div class="field-value"><?= date('M d, Y', strtotime($user['created_at'])) ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field-item">
                            <div class="field-icon"><i class="fas fa-sign-in-alt"></i></div>
                            <div class="field-content">
                                <div class="field-label">Last Login</div>
                                <div class="field-value"><?= !empty($user['last_login']) ? date('M d, Y H:i', strtotime($user['last_login'])) : '<em class="text-muted">Never</em>' ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- User Activity and Documents Column -->
    <div class="col-md-6">
        <!-- User Activity -->
        <div class="modern-card mb-4">
            <h5><i class="fas fa-chart-line"></i> Recent Activity</h5>
            
            <?php if (!empty($activityLogs)): ?>
                <div class="activity-timeline mt-3">
                    <?php foreach ($activityLogs as $log): ?>
                        <div class="activity-item">
                            <div class="activity-icon">
                                <?php 
                                    $iconClass = 'fa-info-circle';
                                    if (stripos($log['action'], 'create') !== false) {
                                        $iconClass = 'fa-plus-circle';
                                    } elseif (stripos($log['action'], 'update') !== false || stripos($log['action'], 'edit') !== false) {
                                        $iconClass = 'fa-edit';
                                    } elseif (stripos($log['action'], 'delete') !== false) {
                                        $iconClass = 'fa-trash';
                                    } elseif (stripos($log['action'], 'login') !== false) {
                                        $iconClass = 'fa-sign-in-alt';
                                    } elseif (stripos($log['action'], 'logout') !== false) {
                                        $iconClass = 'fa-sign-out-alt';
                                    } elseif (stripos($log['action'], 'view') !== false) {
                                        $iconClass = 'fa-eye';
                                    }
                                ?>
                                <i class="fas <?= $iconClass ?>"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-action"><?= htmlspecialchars($log['action']) ?></div>
                                <div class="activity-time small text-muted"><?= date('M d, Y H:i', strtotime($log['created_at'])) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="text-center mt-3">
                    <a href="#" class="btn btn-sm btn-outline-primary">View All Activity</a>
                </div>
            <?php else: ?>
                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle me-2"></i> No activity recorded for this user.
                </div>
            <?php endif; ?>
        </div>

        <!-- User Documents -->
        <div class="modern-card mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5><i class="fas fa-file-alt"></i> Documents Created by User</h5>
                <?php if (!empty($documents)): ?>
                <span class="badge rounded-pill bg-primary"><?= count($documents) ?> Documents</span>
                <?php endif; ?>
            </div>
            
            <?php if (empty($documents)): ?>
                <div class="empty-state p-4 text-center">
                    <div class="empty-state-icon mb-3">
                        <i class="fas fa-file-alt fa-3x text-muted"></i>
                    </div>
                    <h6>No Documents Found</h6>
                    <p class="text-muted">This user hasn't created any documents yet.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-hashtag me-1"></i> Number</th>
                                <th><i class="fas fa-tag me-1"></i> Type</th>
                                <th><i class="fas fa-calendar-alt me-1"></i> Date</th>
                                <th><i class="fas fa-info-circle me-1"></i> Status</th>
                                <th><i class="fas fa-cog me-1"></i> Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($documents as $document): ?>
                                <tr>
                                    <td>
                                        <a href="/Document_Management_System/documents/view.php?id=<?= $document['id'] ?>" class="text-decoration-none fw-bold">
                                            <?= htmlspecialchars($document['document_number']) ?>
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-info text-dark">
                                            <?= htmlspecialchars($document['document_type_name']) ?>
                                        </span>
                                    </td>
                                    <td><?= date('M d, Y', strtotime($document['issue_date'])) ?></td>
                                    <td>
                                        <span class="badge rounded-pill bg-<?= getStatusBadgeClass($document['status']) ?>">
                                            <i class="fas fa-circle me-1 small"></i>
                                            <?= formatStatus($document['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="/Document_Management_System/documents/view.php?id=<?= $document['id'] ?>" class="btn btn-sm btn-primary" title="View Document">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/Document_Management_System/documents/edit.php?id=<?= $document['id'] ?>" class="btn btn-sm btn-warning" title="Edit Document">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if (count($documents) > 5): ?>
                <div class="text-center mt-3">
                    <a href="#" class="btn btn-sm btn-outline-primary">View All Documents</a>
                </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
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

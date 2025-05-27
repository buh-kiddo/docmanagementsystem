<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/models/AuditLog.php';

// Check if user is logged in and is admin
Auth::requireLogin();
Auth::requireAdmin();

// Get the audit log model
$auditLogModel = new AuditLog();

// Get filter parameters
$startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-7 days'));
$endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
$userId = isset($_GET['user_id']) ? (int)$_GET['user_id'] : null;
$actionType = isset($_GET['action_type']) ? $_GET['action_type'] : null;
$entityType = isset($_GET['entity_type']) ? $_GET['entity_type'] : null;

// Get company ID from session
$companyId = $_SESSION['user']['company_id'];

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 20;
$offset = ($page - 1) * $perPage;

// Get audit logs
$auditLogs = $auditLogModel->getAuditLogs(
    $companyId,
    $startDate,
    $endDate,
    $userId,
    $actionType,
    $entityType,
    $perPage,
    $offset
);

// Get total count for pagination
$totalLogs = $auditLogModel->getAuditLogsCount(
    $companyId,
    $startDate,
    $endDate,
    $userId,
    $actionType,
    $entityType
);

$totalPages = ceil($totalLogs / $perPage);

// Get users for filter
$userModel = new User();
$users = $userModel->getAllUsers($companyId);

// Set page title
$pageTitle = 'Audit Logs';

// Include header
ob_start();
?>

<div class="container-fluid">
    <h1 class="h2 mb-4">Audit Logs</h1>
    
    <!-- Filter Form -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Filter Logs</h5>
        </div>
        <div class="card-body">
            <form method="get" class="row g-3">
                <div class="col-md-3">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="<?= htmlspecialchars($startDate) ?>">
                </div>
                <div class="col-md-3">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="<?= htmlspecialchars($endDate) ?>">
                </div>
                <div class="col-md-2">
                    <label for="user_id" class="form-label">User</label>
                    <select class="form-select" id="user_id" name="user_id">
                        <option value="">All Users</option>
                        <?php foreach ($users as $user): ?>
                            <option value="<?= $user['id'] ?>" <?= $userId == $user['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="action_type" class="form-label">Action</label>
                    <select class="form-select" id="action_type" name="action_type">
                        <option value="">All Actions</option>
                        <option value="create" <?= $actionType === 'create' ? 'selected' : '' ?>>Create</option>
                        <option value="update" <?= $actionType === 'update' ? 'selected' : '' ?>>Update</option>
                        <option value="delete" <?= $actionType === 'delete' ? 'selected' : '' ?>>Delete</option>
                        <option value="view" <?= $actionType === 'view' ? 'selected' : '' ?>>View</option>
                        <option value="login" <?= $actionType === 'login' ? 'selected' : '' ?>>Login</option>
                        <option value="logout" <?= $actionType === 'logout' ? 'selected' : '' ?>>Logout</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="entity_type" class="form-label">Entity Type</label>
                    <select class="form-select" id="entity_type" name="entity_type">
                        <option value="">All Types</option>
                        <option value="document" <?= $entityType === 'document' ? 'selected' : '' ?>>Document</option>
                        <option value="user" <?= $entityType === 'user' ? 'selected' : '' ?>>User</option>
                        <option value="client" <?= $entityType === 'client' ? 'selected' : '' ?>>Client</option>
                        <option value="company" <?= $entityType === 'company' ? 'selected' : '' ?>>Company</option>
                        <option value="system" <?= $entityType === 'system' ? 'selected' : '' ?>>System</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Apply Filters</button>
                    <a href="audit_logs.php" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Audit Logs Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Audit Log Entries</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Entity Type</th>
                            <th>Entity ID</th>
                            <th>IP Address</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($auditLogs) > 0): ?>
                            <?php foreach ($auditLogs as $log): ?>
                                <tr class="audit-log-item">
                                    <td><?= date('M d, Y H:i:s', strtotime($log['created_at'])) ?></td>
                                    <td>
                                        <?php if ($log['user_id']): ?>
                                            <?= htmlspecialchars($log['first_name'] . ' ' . $log['last_name']) ?>
                                        <?php else: ?>
                                            <span class="text-muted">System</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php 
                                        $actionClass = '';
                                        switch ($log['action_type']) {
                                            case 'create': $actionClass = 'text-success'; break;
                                            case 'update': $actionClass = 'text-primary'; break;
                                            case 'delete': $actionClass = 'text-danger'; break;
                                            case 'view': $actionClass = 'text-info'; break;
                                            case 'login': $actionClass = 'text-success'; break;
                                            case 'logout': $actionClass = 'text-warning'; break;
                                        }
                                        ?>
                                        <span class="<?= $actionClass ?>">
                                            <?= ucfirst($log['action_type']) ?>
                                        </span>
                                    </td>
                                    <td><?= ucfirst($log['entity_type']) ?></td>
                                    <td>
                                        <?php if ($log['entity_id']): ?>
                                            <?php if ($log['entity_type'] === 'document'): ?>
                                                <a href="/Document_Management_System/documents/view.php?id=<?= $log['entity_id'] ?>">
                                                    <?= $log['entity_id'] ?>
                                                </a>
                                            <?php elseif ($log['entity_type'] === 'user'): ?>
                                                <a href="/Document_Management_System/users/view.php?id=<?= $log['entity_id'] ?>">
                                                    <?= $log['entity_id'] ?>
                                                </a>
                                            <?php elseif ($log['entity_type'] === 'client'): ?>
                                                <a href="/Document_Management_System/clients/view.php?id=<?= $log['entity_id'] ?>">
                                                    <?= $log['entity_id'] ?>
                                                </a>
                                            <?php else: ?>
                                                <?= $log['entity_id'] ?>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($log['ip_address']) ?></td>
                                    <td>
                                        <?php if ($log['details']): ?>
                                            <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#logModal<?= $log['id'] ?>">
                                                View Details
                                            </button>
                                            
                                            <!-- Log Details Modal -->
                                            <div class="modal fade" id="logModal<?= $log['id'] ?>" tabindex="-1" aria-labelledby="logModalLabel<?= $log['id'] ?>" aria-hidden="true">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="logModalLabel<?= $log['id'] ?>">Log Details</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <pre class="bg-light p-3"><?= htmlspecialchars($log['details']) ?></pre>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted">No details</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">No audit logs found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <nav aria-label="Audit logs pagination">
                    <ul class="pagination justify-content-center mt-4">
                        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $page - 1 ?>&start_date=<?= urlencode($startDate) ?>&end_date=<?= urlencode($endDate) ?>&user_id=<?= urlencode($userId ?? '') ?>&action_type=<?= urlencode($actionType ?? '') ?>&entity_type=<?= urlencode($entityType ?? '') ?>">
                                Previous
                            </a>
                        </li>
                        
                        <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>&start_date=<?= urlencode($startDate) ?>&end_date=<?= urlencode($endDate) ?>&user_id=<?= urlencode($userId ?? '') ?>&action_type=<?= urlencode($actionType ?? '') ?>&entity_type=<?= urlencode($entityType ?? '') ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $page + 1 ?>&start_date=<?= urlencode($startDate) ?>&end_date=<?= urlencode($endDate) ?>&user_id=<?= urlencode($userId ?? '') ?>&action_type=<?= urlencode($actionType ?? '') ?>&entity_type=<?= urlencode($entityType ?? '') ?>">
                                Next
                            </a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/views/layouts/main.php';
?>

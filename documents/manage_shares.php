<?php
/**
 * Document Management System
 * Manage Document Shares Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../models/AuditLog.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Set page title
$pageTitle = 'Manage Shared Documents';

// Process actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action === 'delete_share' && isset($_POST['share_id'])) {
        $shareId = (int)$_POST['share_id'];
        $userId = Auth::getUserId();
        
        // Create model instance
        $documentModel = new Document();
        
        // Delete the share
        $result = $documentModel->deleteShare($shareId, $userId);
        
        if ($result) {
            // Log this action
            $auditLogModel = new AuditLog();
            $auditLogModel->log(
                $userId,
                'document',
                'delete_share',
                $shareId,
                "Deleted document share"
            );
            
            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Share deleted successfully'
            ];
        } else {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Failed to delete share. Please try again.'
            ];
        }
        
        // Redirect to refresh the page
        header('Location: /documents/manage_shares.php');
        exit;
    }
}

// Create model instance
$documentModel = new Document();

// Get all shares for the current user's company
$companyId = Auth::getCompanyId();
$userId = Auth::getUserId();
$isAdmin = Auth::isAdmin();

// Get shares based on user role
if ($isAdmin) {
    // Admins can see all shares in the company
    $shares = $documentModel->getSharesByCompany($companyId);
} else {
    // Regular users can only see their own shares
    $shares = $documentModel->getSharesByUser($userId);
}

// Start output buffering
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-share-alt me-2"></i> Manage Shared Documents
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="/documents/index.php" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Documents
            </a>
        </div>
    </div>
</div>

<?php if (isset($_SESSION['flash'])): ?>
    <div class="alert alert-<?= $_SESSION['flash']['type'] === 'error' ? 'danger' : $_SESSION['flash']['type'] ?>">
        <?= htmlspecialchars($_SESSION['flash']['message']) ?>
    </div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-share-alt me-1"></i>
        Shared Documents
    </div>
    <div class="card-body">
        <?php if (empty($shares)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> You haven't shared any documents yet.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Document</th>
                            <th>Shared By</th>
                            <th>Recipient</th>
                            <th>Permissions</th>
                            <th>Expiry Date</th>
                            <th>Access Count</th>
                            <th>Last Accessed</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($shares as $share): ?>
                            <tr>
                                <td>
                                    <a href="/documents/view.php?id=<?= $share['document_id'] ?>">
                                        <?= htmlspecialchars($share['document_number']) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($share['first_name'] . ' ' . $share['last_name']) ?></td>
                                <td>
                                    <?php if ($share['recipient_email']): ?>
                                        <i class="fas fa-envelope me-1"></i> <?= htmlspecialchars($share['recipient_email']) ?>
                                    <?php else: ?>
                                        <i class="fas fa-link me-1"></i> Link Share
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                    $permissions = explode(',', $share['permissions']);
                                    foreach ($permissions as $permission): 
                                        $badgeClass = '';
                                        switch ($permission) {
                                            case 'view':
                                                $badgeClass = 'bg-info';
                                                break;
                                            case 'download':
                                                $badgeClass = 'bg-success';
                                                break;
                                            case 'comment':
                                                $badgeClass = 'bg-warning';
                                                break;
                                            default:
                                                $badgeClass = 'bg-secondary';
                                        }
                                    ?>
                                        <span class="badge <?= $badgeClass ?> me-1"><?= ucfirst($permission) ?></span>
                                    <?php endforeach; ?>
                                </td>
                                <td>
                                    <?= date('M d, Y', strtotime($share['expiry_date'])) ?>
                                    <?php if (strtotime($share['expiry_date']) < time()): ?>
                                        <span class="badge bg-danger">Expired</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $share['access_count'] ?></td>
                                <td>
                                    <?= $share['last_accessed'] ? date('M d, Y H:i', strtotime($share['last_accessed'])) : 'Never' ?>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="/documents/shared.php?token=<?= $share['share_token'] ?>" target="_blank" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#deleteShareModal" 
                                                data-share-id="<?= $share['id'] ?>">
                                            <i class="fas fa-trash"></i> Revoke
                                        </button>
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

<!-- Delete Share Modal -->
<div class="modal fade" id="deleteShareModal" tabindex="-1" aria-labelledby="deleteShareModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteShareModalLabel">Revoke Share Access</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to revoke access to this shared document? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <form action="/documents/manage_shares.php" method="post">
                    <input type="hidden" name="action" value="delete_share">
                    <input type="hidden" name="share_id" id="shareIdInput">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Revoke Access</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Set share ID in delete modal
        const deleteShareModal = document.getElementById('deleteShareModal');
        if (deleteShareModal) {
            deleteShareModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const shareId = button.getAttribute('data-share-id');
                const shareIdInput = document.getElementById('shareIdInput');
                shareIdInput.value = shareId;
            });
        }
    });
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../views/layouts/main.php';
?>

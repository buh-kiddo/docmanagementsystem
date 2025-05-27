<?php
/**
 * Document Management System
 * Document Versions Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../models/AuditLog.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in
Auth::requireLogin();

// Check if document ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Redirect to documents index if no ID provided
    header('Location: /Document_Management_System/documents/index.php');
    exit;
}

// Get document ID
$id = (int)$_GET['id'];

// Create model instances
$documentModel = new Document();
$auditLogModel = new AuditLog();

// Get the document
$document = $documentModel->getDocument($id);

// Check if document exists
if (!$document) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Document not found'
    ];
    header('Location: /Document_Management_System/documents/index.php');
    exit;
}

// Check if user has permission to access this document
if ($document['company_id'] != Auth::getCompanyId() && !Auth::isAdmin()) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'You do not have permission to access this document'
    ];
    header('Location: /Document_Management_System/documents/index.php');
    exit;
}

// Check if this is a POST request for restoring a version
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['version']) && isset($_POST['action']) && $_POST['action'] === 'restore') {
    $versionNumber = (int)$_POST['version'];
    $userId = Auth::getUserId();
    
    // Restore the version
    $success = $documentModel->restoreVersion($id, $versionNumber, $userId);
    
    if ($success) {
        // Log the action
        $auditLogModel->logAction(
            $userId,
            'restore_version',
            'document',
            $id,
            'Restored document to version ' . $versionNumber
        );
        
        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Document restored to version ' . $versionNumber
        ];
    } else {
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Failed to restore document version'
        ];
    }
    
    // Redirect to document view
    header('Location: /Document_Management_System/documents/view.php?id=' . $id);
    exit;
}

// Check if this is a POST request for creating a new version
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $userId = Auth::getUserId();
    
    // Create a new version
    $versionNumber = $documentModel->createVersion($id, $userId);
    
    if ($versionNumber) {
        // Log the action
        $auditLogModel->logAction(
            $userId,
            'create_version',
            'document',
            $id,
            'Created document version ' . $versionNumber
        );
        
        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Document version ' . $versionNumber . ' created successfully'
        ];
    } else {
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Failed to create document version'
        ];
    }
    
    // Redirect to versions page
    header('Location: /Document_Management_System/documents/versions.php?id=' . $id);
    exit;
}

// Get document versions
$versions = $documentModel->getVersions($id);

// Set page title
$pageTitle = 'Document Versions - ' . $document['document_number'];

// Start output buffering
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        Document Versions: <?= htmlspecialchars($document['document_number']) ?>
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="/Document_Management_System/documents/view.php?id=<?= $document['id'] ?>" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Document
            </a>
            <form action="/Document_Management_System/documents/versions.php?id=<?= $document['id'] ?>" method="post" class="d-inline">
                <input type="hidden" name="action" value="create">
                <button type="submit" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-save"></i> Create New Version
                </button>
            </form>
        </div>
    </div>
</div>

<?php if (isset($_SESSION['flash'])): ?>
    <div class="alert alert-<?= $_SESSION['flash']['type'] ?>">
        <?= $_SESSION['flash']['message'] ?>
    </div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-history me-1"></i>
        Document Versions
    </div>
    <div class="card-body">
        <?php if (empty($versions)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> No versions found for this document. Create a version to track changes.
            </div>
        <?php else: ?>
            <!-- Version Comparison Form -->
            <div class="mb-4">
                <h5><i class="fas fa-exchange-alt me-2"></i> Compare Versions</h5>
                <form action="/Document_Management_System/documents/compare_versions.php" method="get" class="row g-3">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <div class="col-md-5">
                        <select name="version1" class="form-select" required>
                            <option value="">Select First Version</option>
                            <?php foreach ($versions as $v): ?>
                                <option value="<?= $v['version_number'] ?>">
                                    Version <?= $v['version_number'] ?> (<?= date('M d, Y H:i', strtotime($v['created_at'])) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <select name="version2" class="form-select" required>
                            <option value="">Select Second Version</option>
                            <?php foreach ($versions as $v): ?>
                                <option value="<?= $v['version_number'] ?>">
                                    Version <?= $v['version_number'] ?> (<?= date('M d, Y H:i', strtotime($v['created_at'])) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Compare</button>
                    </div>
                </form>
            </div>
            
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Version</th>
                            <th>Created By</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($versions as $version): ?>
                            <tr>
                                <td><?= $version['version_number'] ?></td>
                                <td><?= htmlspecialchars($version['first_name'] . ' ' . $version['last_name']) ?></td>
                                <td><?= date('M d, Y H:i', strtotime($version['created_at'])) ?></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="/Document_Management_System/documents/view_version.php?id=<?= $document['id'] ?>&version=<?= $version['version_number'] ?>" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-warning" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#restoreModal" 
                                                data-version="<?= $version['version_number'] ?>">
                                            <i class="fas fa-undo"></i> Restore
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

<!-- Restore Version Modal -->
<div class="modal fade" id="restoreModal" tabindex="-1" aria-labelledby="restoreModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="restoreModalLabel">Restore Document Version</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to restore this document to version <span id="versionNumber"></span>?</p>
                <p class="text-danger">This will create a new version of the current state before restoring, but any unsaved changes will be lost.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="/Document_Management_System/documents/versions.php?id=<?= $document['id'] ?>" method="post">
                    <input type="hidden" name="action" value="restore">
                    <input type="hidden" name="version" id="versionInput">
                    <button type="submit" class="btn btn-warning">Restore Version</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Set version number in restore modal
        const restoreModal = document.getElementById('restoreModal');
        if (restoreModal) {
            restoreModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const version = button.getAttribute('data-version');
                
                const versionNumber = document.getElementById('versionNumber');
                const versionInput = document.getElementById('versionInput');
                
                if (versionNumber) {
                    versionNumber.textContent = version;
                }
                
                if (versionInput) {
                    versionInput.value = version;
                }
            });
        }
    });
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../views/layouts/main.php';
?>

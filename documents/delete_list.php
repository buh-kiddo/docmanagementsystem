<?php
/**
 * Document Management System
 * Document Delete List Controller
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../controllers/DocumentController.php';
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../models/DocumentType.php';

// Check if user is logged in
Auth::requireLogin();

// Check if user is admin
if (!Auth::isAdmin()) {
    $_SESSION['flash']['error'] = 'You do not have permission to delete documents';
    header('Location: /Document_Management_System/documents/index.php');
    exit;
}

// Create controller instance
$documentController = new DocumentController();
$documentModel = new Document();
$documentTypeModel = new DocumentType();

// Get document type filter
$documentTypeId = $_GET['document_type'] ?? null;

// Support for 'type' parameter (e.g., 'quotation' instead of ID)
if (!$documentTypeId && isset($_GET['type'])) {
    $typeName = ucfirst($_GET['type']);
    // Convert underscores to spaces (e.g., 'local_purchase_order' to 'Local Purchase Order')
    $typeName = str_replace('_', ' ', $typeName);
    
    // Look up the document type ID by name
    $typeInfo = $documentTypeModel->getTypeByName($typeName);
    if ($typeInfo) {
        $documentTypeId = $typeInfo['id'];
    }
}

// Process document deletion if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_document'])) {
    $documentId = $_POST['document_id'] ?? null;
    
    if ($documentId) {
        $documentController->delete($documentId);
    }
}

// Get documents based on filter
$documents = [];
if ($documentTypeId) {
    $documents = $documentModel->getDocumentsByType($documentTypeId);
} else {
    $documents = $documentModel->getAllDocuments();
}

// Get document type name if filter is applied
$documentTypeName = '';
if ($documentTypeId) {
    $documentType = $documentTypeModel->find($documentTypeId);
    $documentTypeName = $documentType ? $documentType['name'] : '';
}

// Get flash messages
$flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : [];
unset($_SESSION['flash']);

// Include header
include __DIR__ . '/../views/includes/header.php';
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Delete Documents<?= $documentTypeName ? ' - ' . htmlspecialchars($documentTypeName) : '' ?></h1>
    
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/Document_Management_System/dashboard.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="/Document_Management_System/documents/index.php">Documents</a></li>
        <li class="breadcrumb-item active">Delete Documents</li>
    </ol>
    
    <?php if (isset($flash['success'])): ?>
        <div class="alert alert-success"><?= $flash['success'] ?></div>
    <?php endif; ?>
    
    <?php if (isset($flash['error'])): ?>
        <div class="alert alert-danger"><?= $flash['error'] ?></div>
    <?php endif; ?>
    
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-trash-alt me-1"></i>
            Select Documents to Delete
        </div>
        <div class="card-body">
            <?php if (empty($documents)): ?>
                <div class="alert alert-info">No documents found.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Document Number</th>
                                <th>Title</th>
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
                                    <td><?= htmlspecialchars($document['document_number']) ?></td>
                                    <td><?= htmlspecialchars($document['title']) ?></td>
                                    <td><?= htmlspecialchars($document['document_type_name']) ?></td>
                                    <td><?= htmlspecialchars($document['client_name']) ?></td>
                                    <td><?= htmlspecialchars($document['issue_date']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $document['status'] === 'draft' ? 'secondary' : ($document['status'] === 'sent' ? 'primary' : ($document['status'] === 'approved' ? 'success' : 'danger')) ?>">
                                            <?= ucfirst(htmlspecialchars($document['status'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <form action="/Document_Management_System/documents/delete_list.php<?= $documentTypeId ? '?document_type=' . $documentTypeId : '' ?>" method="post" onsubmit="return confirm('Are you sure you want to delete this document? This action cannot be undone.');">
                                            <input type="hidden" name="document_id" value="<?= $document['id'] ?>">
                                            <div class="btn-group btn-group-sm">
                                                <a href="/Document_Management_System/documents/view.php?id=<?= $document['id'] ?>" class="btn btn-info">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                                <button type="submit" name="delete_document" class="btn btn-danger">
                                                    <i class="fas fa-trash-alt"></i> Delete
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/includes/footer.php'; ?>

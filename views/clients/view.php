<?php
// Client view
$pageTitle = 'Client Details - Document Management System';

ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Client: <?= htmlspecialchars($client['name']) ?></h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="/Document_Management_System/clients/edit.php?id=<?= $client['id'] ?>" class="btn btn-sm btn-warning me-2">
            <i class="fas fa-edit"></i> Edit
        </a>
        <a href="/Document_Management_System/clients/index.php" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Clients
        </a>
    </div>
</div>

<div class="row">
    <!-- Client Information -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle me-1"></i>
                Client Information
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th style="width: 30%;">Name:</th>
                        <td><?= htmlspecialchars($client['name']) ?></td>
                    </tr>
                    <tr>
                        <th>Contact Person:</th>
                        <td><?= !empty($client['contact_person']) ? htmlspecialchars($client['contact_person']) : '<em>Not specified</em>' ?></td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td><?= !empty($client['email']) ? htmlspecialchars($client['email']) : '<em>Not specified</em>' ?></td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td><?= !empty($client['phone']) ? htmlspecialchars($client['phone']) : '<em>Not specified</em>' ?></td>
                    </tr>
                    <tr>
                        <th>Address:</th>
                        <td><?= !empty($client['address']) ? nl2br(htmlspecialchars($client['address'])) : '<em>Not specified</em>' ?></td>
                    </tr>
                    <tr>
                        <th>Tax Number:</th>
                        <td><?= !empty($client['tax_number']) ? htmlspecialchars($client['tax_number']) : '<em>Not specified</em>' ?></td>
                    </tr>
                    <tr>
                        <th>Created:</th>
                        <td><?= date('M d, Y', strtotime($client['created_at'])) ?></td>
                    </tr>
                </table>
                
                <?php if (!empty($client['notes'])): ?>
                    <div class="mt-3">
                        <h6>Notes:</h6>
                        <p><?= nl2br(htmlspecialchars($client['notes'])) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Client Statistics -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chart-pie me-1"></i>
                Statistics
            </div>
            <div class="card-body">
                <?php if (isset($client['document_types']) && !empty($client['document_types'])): ?>
                    <h6>Documents by Type</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Document Type</th>
                                    <th>Count</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($client['document_types'] as $type): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($type['name']) ?></td>
                                        <td><?= $type['count'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p>No documents found for this client.</p>
                <?php endif; ?>
                
                <?php if (isset($client['totals_by_type']) && !empty($client['totals_by_type'])): ?>
                    <h6 class="mt-4">Total Amount by Document Type</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Document Type</th>
                                    <th>Total Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($client['totals_by_type'] as $type): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($type['name']) ?></td>
                                        <td><?= number_format($type['total'], 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Client Documents -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-file-alt me-1"></i>
            Client Documents
        </div>
        <a href="/Document_Management_System/documents/create.php?client_id=<?= $client['id'] ?>" class="btn btn-sm btn-primary">
            <i class="fas fa-plus"></i> Create Document
        </a>
    </div>
    <div class="card-body">
        <?php if (empty($documents)): ?>
            <div class="alert alert-info">
                No documents found for this client. <a href="/Document_Management_System/documents/create.php?client_id=<?= $client['id'] ?>">Create a document</a> for this client.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Number</th>
                            <th>Type</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Amount</th>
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
                                <td><?= date('M d, Y', strtotime($document['issue_date'])) ?></td>
                                <td><?= $document['due_date'] ? date('M d, Y', strtotime($document['due_date'])) : '-' ?></td>
                                <td><?= number_format($document['total_amount'], 2) ?></td>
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

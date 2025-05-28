<?php
// Client view
$pageTitle = 'Client Details - Document Management System';

// Client view page

ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="/Document_Management_System/clients.php" class="text-decoration-none">Clients</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($client['name']) ?></li>
            </ol>
        </nav>
        <h1 class="h2 mb-0 d-flex align-items-center">
            <span class="badge bg-primary rounded-pill me-2"><i class="fas fa-building"></i></span>
            <?= htmlspecialchars($client['name']) ?>
        </h1>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="/Document_Management_System/clients.php?action=edit&id=<?= $client['id'] ?>" class="btn btn-sm btn-primary me-2">
            <i class="fas fa-edit me-1"></i> Edit
        </a>
        <a href="/Document_Management_System/clients.php" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-arrow-left me-1"></i> Back to Clients
        </a>
    </div>
</div>



<!-- Client Summary Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="card-icon" style="background-color: #1cc88a;">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="card-title">Documents</div>
            <div class="card-value"><?= count($documents) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="card-icon" style="background-color: #f6c23e;">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="card-title">Total Revenue</div>
            <div class="card-value">
                <?php 
                $totalRevenue = 0;
                if (!empty($client['totals_by_type'])) {
                    foreach ($client['totals_by_type'] as $type) {
                        $totalRevenue += $type['total_amount'];
                    }
                }
                echo number_format($totalRevenue, 2);
                ?>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="card-icon" style="background-color: #4e73df;">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="card-title">Average Value</div>
            <div class="card-value">
                <?php 
                $avgValue = 0;
                if (count($documents) > 0 && $totalRevenue > 0) {
                    $avgValue = $totalRevenue / count($documents);
                }
                echo number_format($avgValue, 2);
                ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Client Information -->
    <div class="col-md-6 mb-4">
        <div class="modern-card">
            <h5><i class="fas fa-info-circle"></i> Client Details</h5>
            
            <div class="field-item">
                <div class="field-icon"><i class="fas fa-building"></i></div>
                <div class="field-content">
                    <div class="field-label">Name</div>
                    <div class="field-value"><?= htmlspecialchars($client['name']) ?></div>
                </div>
            </div>
            
            <div class="field-item">
                <div class="field-icon"><i class="fas fa-user"></i></div>
                <div class="field-content">
                    <div class="field-label">Contact Person</div>
                    <div class="field-value"><?= !empty($client['contact_person']) ? htmlspecialchars($client['contact_person']) : '<span class="text-muted fst-italic">Not specified</span>' ?></div>
                </div>
            </div>
            
            <div class="field-item">
                <div class="field-icon"><i class="fas fa-envelope"></i></div>
                <div class="field-content">
                    <div class="field-label">Email</div>
                    <div class="field-value"><?= !empty($client['email']) ? htmlspecialchars($client['email']) : '<span class="text-muted fst-italic">Not specified</span>' ?></div>
                </div>
            </div>
            
            <div class="field-item">
                <div class="field-icon"><i class="fas fa-phone"></i></div>
                <div class="field-content">
                    <div class="field-label">Phone</div>
                    <div class="field-value"><?= !empty($client['phone']) ? htmlspecialchars($client['phone']) : '<span class="text-muted fst-italic">Not specified</span>' ?></div>
                </div>
            </div>
            
            <div class="field-item">
                <div class="field-icon"><i class="fas fa-map-marker-alt"></i></div>
                <div class="field-content">
                    <div class="field-label">Address</div>
                    <div class="field-value"><?= !empty($client['address']) ? nl2br(htmlspecialchars($client['address'])) : '<span class="text-muted fst-italic">Not specified</span>' ?></div>
                </div>
            </div>
            
            <div class="field-item">
                <div class="field-icon"><i class="fas fa-receipt"></i></div>
                <div class="field-content">
                    <div class="field-label">Tax Number</div>
                    <div class="field-value"><?= !empty($client['tax_number']) ? htmlspecialchars($client['tax_number']) : '<span class="text-muted fst-italic">Not specified</span>' ?></div>
                </div>
            </div>
            
            <div class="field-item">
                <div class="field-icon"><i class="fas fa-calendar-alt"></i></div>
                <div class="field-content">
                    <div class="field-label">Created</div>
                    <div class="field-value"><?= date('M d, Y', strtotime($client['created_at'])) ?></div>
                </div>
            </div>
            
            <?php if (!empty($client['notes'])): ?>
                <div class="notes-section">
                    <i class="fas fa-comment-alt"></i>
                    <div class="notes-content"><?= nl2br(htmlspecialchars($client['notes'])) ?></div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Client Statistics and Documents Column -->
    <div class="col-md-6 mb-4">
        <!-- Statistics Card -->
        <div class="stats-card mb-4">
            <h5><i class="fas fa-chart-pie"></i> Statistics</h5>
            
            <?php if (isset($client['document_types']) && !empty($client['document_types'])): ?>
                <h6 class="fw-bold mb-3">Documents by Type</h6>
                <div class="table-responsive">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>Document Type</th>
                                <th class="text-end">Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($client['document_types'] as $type): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="badge rounded-pill bg-light text-dark me-2">
                                                <i class="fas fa-file-alt"></i>
                                            </span>
                                            <?= htmlspecialchars($type['name']) ?>
                                        </div>
                                    </td>
                                    <td class="text-end fw-medium"><?= $type['count'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div class="empty-state-content">
                        <h6>No Documents</h6>
                        <p>No documents found for this client.</p>
                    </div>
                </div>
            <?php endif; ?>
                
            <?php if (isset($client['totals_by_type']) && !empty($client['totals_by_type'])): ?>
                <h6 class="fw-bold mt-4 mb-3">Total Amount by Document Type</h6>
                <div class="table-responsive">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>Document Type</th>
                                <th class="text-end">Total Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($client['totals_by_type'] as $type): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="badge rounded-pill bg-light text-dark me-2">
                                                <i class="fas fa-file-invoice-dollar"></i>
                                            </span>
                                            <?= htmlspecialchars($type['name']) ?>
                                        </div>
                                    </td>
                                    <td class="text-end fw-medium"><?= number_format($type['total_amount'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Client Documents Card -->
        <div class="table-card">
            <div class="card-header">
                <h5><i class="fas fa-file-alt"></i> Client Documents</h5>
                <a href="/Document_Management_System/documents/create.php?client_id=<?= $client['id'] ?>" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus me-1"></i> Create Document
                </a>
            </div>
            <div class="card-body">
                <?php if (empty($documents)): ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="empty-state-content">
                            <h6>No documents yet</h6>
                            <p>This client doesn't have any documents. <a href="/Document_Management_System/documents/create.php?client_id=<?= $client['id'] ?>" class="fw-medium">Create a document</a> for this client.</p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="modern-table">
                            <thead>
                                <tr>
                                    <th>Number</th>
                                    <th>Type</th>
                                    <th>Issue Date</th>
                                    <th>Due Date</th>
                                    <th class="text-end">Amount</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($documents as $document): ?>
                                    <tr>
                                        <td>
                                            <a href="/Document_Management_System/documents/view.php?id=<?= $document['id'] ?>" class="text-decoration-none fw-medium">
                                                <?= htmlspecialchars($document['document_number']) ?>
                                            </a>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="badge rounded-pill bg-light text-dark me-2">
                                                    <i class="fas fa-file-alt"></i>
                                                </span>
                                                <?= htmlspecialchars($document['document_type_name']) ?>
                                            </div>
                                        </td>
                                        <td><?= date('M d, Y', strtotime($document['issue_date'])) ?></td>
                                        <td><?= $document['due_date'] ? date('M d, Y', strtotime($document['due_date'])) : '<span class="text-muted">-</span>' ?></td>
                                        <td class="text-end fw-medium"><?= number_format($document['total_amount'], 2) ?></td>
                                        <td>
                                            <span class="badge bg-<?= getStatusBadgeClass($document['status']) ?>">
                                                <?= formatStatus($document['status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="/Document_Management_System/documents/view.php?id=<?= $document['id'] ?>" class="btn btn-sm btn-outline-primary" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="/Document_Management_System/documents/edit.php?id=<?= $document['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit">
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

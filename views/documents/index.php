<?php
// Documents index view
$pageTitle = 'Documents - Document Management System';

// Set a more specific title if a document type is selected
if (isset($filters['document_type']) && !empty($filters['document_type'])) {
    foreach ($documentTypes as $type) {
        if ($type['id'] == $filters['document_type']) {
            $pageTitle = $type['name'] . ' Documents - Document Management System';
            break;
        }
    }
}

ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
    <div>
        <h1 class="h2 mb-0">
            <?php if (isset($filters['document_type']) && !empty($filters['document_type'])): ?>
                <?php foreach ($documentTypes as $type): ?>
                    <?php if ($type['id'] == $filters['document_type']): ?>
                        <i class="fas fa-file-alt me-2 text-primary"></i> <?= htmlspecialchars($type['name']) ?> Documents
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <i class="fas fa-file-alt me-2 text-primary"></i> All Documents
            <?php endif; ?>
        </h1>
        <p class="text-muted mb-0">
            <?php 
            $documentCount = count($documents);
            echo $documentCount . ' ' . ($documentCount == 1 ? 'document' : 'documents') . ' found';
            
            // Add filter description if any filters are applied
            $activeFilters = [];
            if (!empty($filters['document_type'])) $activeFilters[] = 'type';
            if (!empty($filters['status'])) $activeFilters[] = 'status';
            if (!empty($filters['client'])) $activeFilters[] = 'client';
            if (!empty($filters['start_date']) || !empty($filters['end_date'])) $activeFilters[] = 'date';
            if (!empty($_GET['search'])) $activeFilters[] = 'search';
            
            if (!empty($activeFilters)) {
                echo ' with ' . implode(', ', $activeFilters) . ' filters applied';
            }
            ?>
        </p>
    </div>
    <div>
        <a href="/Document_Management_System/documents/select_type.php" class="btn btn-primary">
            <i class="fas fa-plus-circle me-1"></i> Create Document
        </a>
        <button class="btn btn-outline-primary ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?= !empty($activeFilters) ? 'true' : 'false' ?>" aria-controls="filterCollapse">
            <i class="fas fa-filter me-1"></i> Filters
            <?php if (!empty($activeFilters)): ?>
                <span class="badge rounded-pill bg-primary ms-1"><?= count($activeFilters) ?></span>
            <?php endif; ?>
        </button>
        <?php if (!empty($activeFilters)): ?>
            <a href="/Document_Management_System/documents/index.php" class="btn btn-outline-secondary ms-2">
                <i class="fas fa-times me-1"></i> Clear
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Filters Dropdown -->
<div class="position-relative">
    <div class="collapse position-absolute end-0 mt-1" id="filterCollapse" style="z-index: 1000; width: 400px;">
        <div class="card shadow border-0">
            <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="fas fa-filter me-1"></i> Filter Options</span>
                <button type="button" class="btn-close btn-sm" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-label="Close"></button>
            </div>
            <div class="card-body p-3">
                <form action="/Document_Management_System/documents/index.php" method="get" id="filter-form">
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" class="form-control" id="search" name="search" placeholder="Search documents..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="document_type" class="form-label small mb-1">Document Type</label>
                        <select class="form-select form-select-sm" id="document_type" name="document_type">
                            <option value="">All Types</option>
                            <?php foreach ($documentTypes as $type): ?>
                                <option value="<?= $type['id'] ?>" <?= isset($filters['document_type']) && $filters['document_type'] == $type['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($type['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label small mb-1">Status</label>
                        <select class="form-select form-select-sm" id="status" name="status">
                            <option value="">All Statuses</option>
                            <option value="draft" <?= isset($filters['status']) && $filters['status'] == 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="pending_approval" <?= isset($filters['status']) && $filters['status'] == 'pending_approval' ? 'selected' : '' ?>>Pending Approval</option>
                            <option value="approved" <?= isset($filters['status']) && $filters['status'] == 'approved' ? 'selected' : '' ?>>Approved</option>
                            <option value="rejected" <?= isset($filters['status']) && $filters['status'] == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                            <option value="archived" <?= isset($filters['status']) && $filters['status'] == 'archived' ? 'selected' : '' ?>>Archived</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="client" class="form-label small mb-1">Client</label>
                        <select class="form-select form-select-sm" id="client" name="client">
                            <option value="">All Clients</option>
                            <?php foreach ($clients as $client): ?>
                                <option value="<?= $client['id'] ?>" <?= isset($filters['client']) && $filters['client'] == $client['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($client['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-6">
                            <label for="start_date" class="form-label small mb-1">Start Date</label>
                            <input type="date" class="form-control form-control-sm" id="start_date" name="start_date" value="<?= isset($filters['start_date']) ? $filters['start_date'] : '' ?>">
                        </div>
                        <div class="col-6">
                            <label for="end_date" class="form-label small mb-1">End Date</label>
                            <input type="date" class="form-control form-control-sm" id="end_date" name="end_date" value="<?= isset($filters['end_date']) ? $filters['end_date'] : '' ?>">
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="/Document_Management_System/documents/index.php" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-times me-1"></i> Clear
                        </a>
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="fas fa-filter me-1"></i> Apply Filters
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Documents List -->
<div class="card shadow-sm border-0 mt-4">
    <div class="card-header bg-white py-3 d-flex align-items-center">
        <i class="fas fa-file-alt text-primary me-2"></i>
        <h6 class="fw-bold mb-0">Documents List</h6>
    </div>
    <div class="card-body p-0">
        <?php if (empty($documents)): ?>
            <div class="p-4 text-center">
                <div class="text-muted mb-3"><i class="fas fa-file-alt fa-3x"></i></div>
                <p>No documents found matching your criteria.</p>
                <?php if (empty($_GET) || count($activeFilters) == 0): ?>
                    <a href="/Document_Management_System/documents/select_type.php" class="btn btn-primary">
                        <i class="fas fa-plus-circle me-1"></i> Create Your First Document
                    </a>
                <?php else: ?>
                    <a href="/Document_Management_System/documents/index.php" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i> Clear Filters
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0">Number</th>
                            <th class="border-0">Type</th>
                            <th class="border-0">Client</th>
                            <th class="border-0">Issue Date</th>
                            <th class="border-0">Due Date</th>
                            <th class="border-0">Amount</th>
                            <th class="border-0">Status</th>
                            <th class="border-0 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($documents as $document): ?>
                            <tr>
                                <td class="align-middle">
                                    <a href="/Document_Management_System/documents/view.php?id=<?= $document['id'] ?>" class="text-decoration-none fw-medium">
                                        <?= htmlspecialchars($document['document_number']) ?>
                                    </a>
                                    <?php if (isset($document['has_active_approval']) && $document['has_active_approval']): ?>
                                        <span class="badge rounded-pill bg-warning ms-1" title="In approval process">
                                            <i class="fas fa-check-double"></i>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="align-middle">
                                    <span class="badge rounded-pill bg-light text-dark border">
                                        <?= htmlspecialchars($document['document_type_name']) ?>
                                    </span>
                                </td>
                                <td class="align-middle">
                                    <?php if (($document['client_id'] == -1 || empty($document['client_id'])) && !empty($document['to_details'])): ?>
                                        <?php 
                                        // Extract the first line or first part before a comma/newline
                                        $clientName = $document['to_details'];
                                        // First try to get the first line
                                        if (strpos($clientName, "\n") !== false) {
                                            $clientName = trim(explode("\n", $clientName)[0]);
                                        }
                                        // If still too long, try to get the first part before a comma
                                        if (strlen($clientName) > 30 && strpos($clientName, ",") !== false) {
                                            $clientName = trim(explode(",", $clientName)[0]);
                                        }
                                        // Limit to a reasonable length
                                        if (strlen($clientName) > 30) {
                                            $clientName = substr($clientName, 0, 27) . '...';
                                        }
                                        ?>
                                        <span class="text-nowrap">
                                            <?= htmlspecialchars($clientName) ?> <span class="badge bg-light text-secondary border">Walk-in</span>
                                        </span>
                                    <?php elseif ($document['client_id'] == -1 || empty($document['client_id'])): ?>
                                        <span class="text-muted fst-italic">Walk-in client</span>
                                    <?php else: ?>
                                        <span class="text-nowrap"><?= htmlspecialchars($document['client_name']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="align-middle">
                                    <span class="text-nowrap">
                                        <i class="far fa-calendar-alt me-1 text-muted"></i>
                                        <?= date('M d, Y', strtotime($document['issue_date'])) ?>
                                    </span>
                                </td>
                                <td class="align-middle">
                                    <?php if ($document['due_date']): ?>
                                        <span class="text-nowrap">
                                            <i class="far fa-calendar-check me-1 text-muted"></i>
                                            <?= date('M d, Y', strtotime($document['due_date'])) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="align-middle">
                                    <span class="fw-medium">KES <?= number_format($document['total_amount'], 2) ?></span>
                                </td>
                                <td class="align-middle">
                                    <span class="badge bg-<?= getStatusBadgeClass($document['status']) ?> rounded-pill">
                                        <?= formatStatus($document['status']) ?>
                                    </span>
                                </td>
                                <td class="align-middle text-end">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow">
                                            <li>
                                                <a class="dropdown-item" href="/Document_Management_System/documents/view.php?id=<?= $document['id'] ?>">
                                                    <i class="fas fa-eye me-2 text-primary"></i> View Details
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="/Document_Management_System/documents/edit.php?id=<?= $document['id'] ?>">
                                                    <i class="fas fa-edit me-2 text-warning"></i> Edit Document
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="/Document_Management_System/documents/generate_pdf.php?id=<?= $document['id'] ?>">
                                                    <i class="fas fa-file-pdf me-2 text-danger"></i> Generate PDF
                                                </a>
                                            </li>
                                            
                                            <?php if ($document['status'] === 'draft' && (!isset($document['has_active_approval']) || !$document['has_active_approval'])): ?>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item" href="/Document_Management_System/approvals/start.php?document_id=<?= $document['id'] ?>">
                                                        <i class="fas fa-check-double me-2 text-success"></i> Start Approval Process
                                                    </a>
                                                </li>
                                            <?php elseif (isset($document['has_active_approval']) && $document['has_active_approval']): ?>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item" href="/Document_Management_System/approvals/view.php?id=<?= $document['approval_id'] ?>">
                                                        <i class="fas fa-tasks me-2 text-info"></i> View Approval Process
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                            
                                            <?php if (Auth::isAdmin()): ?>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item text-danger" href="/Document_Management_System/documents/delete.php?id=<?= $document['id'] ?>" onclick="return confirmDelete('Are you sure you want to delete this document?');">
                                                        <i class="fas fa-trash me-2"></i> Delete Document
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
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

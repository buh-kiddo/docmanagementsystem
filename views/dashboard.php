<?php
// Dashboard view
$pageTitle = 'Dashboard - Document Management System';
$extraStyles = '
<style>
    .icon-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .display-5 {
        font-size: 2.5rem;
    }
    
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    
    .chart-container {
        position: relative;
        margin: auto;
    }
</style>';

$extraScripts = '
<script>
    // Chart data
    const documentTypesData = {
        labels: ' . json_encode(array_column($documentCountsByType, 'name')) . ',
        data: ' . json_encode(array_column($documentCountsByType, 'count')) . '
    };
    
    const documentStatusData = {
        labels: ' . json_encode(array_column($documentCountsByStatus, 'status')) . ',
        data: ' . json_encode(array_column($documentCountsByStatus, 'count')) . '
    };
    
    // Initialize charts on page load
    document.addEventListener("DOMContentLoaded", function() {
        initializeCharts();
        
        // Add hover effects to cards
        document.querySelectorAll(".card").forEach(card => {
            card.addEventListener("mouseenter", function() {
                this.classList.add("shadow");
            });
            
            card.addEventListener("mouseleave", function() {
                this.classList.remove("shadow");
            });
        });
    });
</script>';

ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
    <div>
        <h1 class="h2 mb-0"><i class="fas fa-tachometer-alt me-2 text-primary"></i>Dashboard</h1>
        <p class="text-muted mb-0">Welcome back, <?= htmlspecialchars(Auth::getUser()['first_name']) ?>! Here's an overview of your document management system.</p>
    </div>
    <div class="d-flex">
        <a href="/Document_Management_System/documents/select_type.php" class="btn btn-primary me-2">
            <i class="fas fa-plus-circle me-1"></i> Create Document
        </a>
        <a href="/Document_Management_System/clients.php?action=create" class="btn btn-outline-primary">
            <i class="fas fa-user-plus me-1"></i> New Client
        </a>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-4 mb-md-0">
        <div class="card shadow-sm border-0 h-100 overflow-hidden">
            <div class="card-body position-relative p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-circle bg-primary text-white">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h6 class="card-title mb-0 ms-3 fw-bold">Documents</h6>
                </div>
                <h2 class="display-5 fw-bold mb-0"><?= $company['document_count'] ?? 0 ?></h2>
                <p class="text-muted mb-0">Total documents in system</p>
                <div class="position-absolute top-0 end-0 p-2">
                    <a href="/Document_Management_System/documents/index.php" class="text-decoration-none small">
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4 mb-md-0">
        <div class="card shadow-sm border-0 h-100 overflow-hidden">
            <div class="card-body position-relative p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-circle bg-success text-white">
                        <i class="fas fa-users"></i>
                    </div>
                    <h6 class="card-title mb-0 ms-3 fw-bold">Clients</h6>
                </div>
                <h2 class="display-5 fw-bold mb-0"><?= $company['client_count'] ?? 0 ?></h2>
                <p class="text-muted mb-0">Active clients</p>
                <div class="position-absolute top-0 end-0 p-2">
                    <a href="/Document_Management_System/clients/index.php" class="text-decoration-none small">
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4 mb-md-0">
        <div class="card shadow-sm border-0 h-100 overflow-hidden">
            <div class="card-body position-relative p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-circle bg-info text-white">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h6 class="card-title mb-0 ms-3 fw-bold">Pending</h6>
                </div>
                <?php
                $pendingCount = 0;
                foreach ($documentCountsByStatus as $status) {
                    if ($status['status'] === 'pending_approval') {
                        $pendingCount = $status['count'];
                        break;
                    }
                }
                ?>
                <h2 class="display-5 fw-bold mb-0"><?= $pendingCount ?></h2>
                <p class="text-muted mb-0">Awaiting approval</p>
                <div class="position-absolute top-0 end-0 p-2">
                    <a href="/Document_Management_System/documents/index.php?status=pending_approval" class="text-decoration-none small">
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4 mb-md-0">
        <div class="card shadow-sm border-0 h-100 overflow-hidden">
            <div class="card-body position-relative p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-circle bg-warning text-white">
                        <i class="fas fa-user"></i>
                    </div>
                    <h6 class="card-title mb-0 ms-3 fw-bold">Users</h6>
                </div>
                <h2 class="display-5 fw-bold mb-0"><?= $company['user_count'] ?? 0 ?></h2>
                <p class="text-muted mb-0">Team members</p>
                <div class="position-absolute top-0 end-0 p-2">
                    <a href="/Document_Management_System/users/index.php" class="text-decoration-none small">
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-md-6 mb-4 mb-md-0">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 d-flex align-items-center">
                <i class="fas fa-chart-pie text-primary me-2"></i>
                <h6 class="fw-bold mb-0">Documents by Type</h6>
            </div>
            <div class="card-body p-4">
                <div class="chart-container" style="position: relative; height:250px;">
                    <canvas id="document-types-chart"></canvas>
                </div>
                <div class="text-center mt-3">
                    <small class="text-muted">Distribution of documents across different document types</small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4 mb-md-0">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 d-flex align-items-center">
                <i class="fas fa-chart-bar text-primary me-2"></i>
                <h6 class="fw-bold mb-0">Documents by Status</h6>
            </div>
            <div class="card-body p-4">
                <div class="chart-container" style="position: relative; height:250px;">
                    <canvas id="document-status-chart"></canvas>
                </div>
                <div class="text-center mt-3">
                    <small class="text-muted">Current status distribution of all documents</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Documents and Clients -->
<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 d-flex flex-row align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <i class="fas fa-file-alt text-primary me-2"></i>
                    <h6 class="fw-bold mb-0">Recent Documents</h6>
                </div>
                <a href="/Document_Management_System/documents/index.php" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    <i class="fas fa-eye me-1"></i> View All
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentDocuments)): ?>
                    <div class="p-4 text-center">
                        <div class="text-muted mb-3"><i class="fas fa-file-alt fa-3x"></i></div>
                        <p>No documents found.</p>
                        <a href="/Document_Management_System/documents/select_type.php" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus-circle me-1"></i> Create Document
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Number</th>
                                    <th class="border-0">Type</th>
                                    <th class="border-0">Client</th>
                                    <th class="border-0">Date</th>
                                    <th class="border-0">Amount</th>
                                    <th class="border-0">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentDocuments as $document): ?>
                                    <tr>
                                        <td class="align-middle">
                                            <a href="/Document_Management_System/documents/view.php?id=<?= $document['id'] ?>" class="text-decoration-none fw-medium">
                                                <?= htmlspecialchars($document['document_number']) ?>
                                            </a>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge rounded-pill bg-light text-dark border">
                                                <?= htmlspecialchars($document['document_type_name']) ?>
                                            </span>
                                        </td>
                                        <td class="align-middle">
                                            <?php if (!empty($document['client_name'])): ?>
                                                <span class="text-nowrap"><?= htmlspecialchars($document['client_name']) ?></span>
                                            <?php elseif (!empty($document['to_details'])): ?>
                                                <span class="text-muted text-nowrap"><?= htmlspecialchars($document['to_details']) ?></span>
                                            <?php else: ?>
                                                <span class="text-muted fst-italic">Walk-in Client</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="align-middle">
                                            <span class="text-nowrap">
                                                <i class="far fa-calendar-alt me-1 text-muted"></i>
                                                <?= date('M d, Y', strtotime($document['issue_date'])) ?>
                                            </span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="fw-medium">KES <?= number_format($document['total_amount'], 2) ?></span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge bg-<?= getStatusBadgeClass($document['status']) ?> rounded-pill">
                                                <?= formatStatus($document['status']) ?>
                                            </span>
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
    
    <div class="col-md-4">
        <!-- Pending Approvals -->
        <?php if (!empty($pendingApprovals)): ?>
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-warning bg-opacity-10 py-3 d-flex flex-row align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <i class="fas fa-bell text-warning me-2"></i>
                    <h6 class="fw-bold mb-0 text-warning">Pending Approvals</h6>
                </div>
                <a href="/Document_Management_System/approvals/index.php" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                    <i class="fas fa-eye me-1"></i> View All
                </a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php foreach ($pendingApprovals as $approval): ?>
                        <a href="/Document_Management_System/approvals/view.php?id=<?= $approval['id'] ?>" class="list-group-item list-group-item-action p-3 border-0 border-bottom">
                            <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                                <h6 class="mb-0 fw-medium"><?= htmlspecialchars($approval['document_number']) ?></h6>
                                <span class="badge rounded-pill bg-warning bg-opacity-10 text-warning">Step <?= $approval['current_step'] ?></span>
                            </div>
                            <p class="mb-1 text-truncate"><?= htmlspecialchars($approval['title']) ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted"><i class="fas fa-project-diagram me-1"></i> <?= htmlspecialchars($approval['workflow_name']) ?></small>
                                <button class="btn btn-sm btn-success rounded-pill">
                                    <i class="fas fa-check me-1"></i> Take Action
                                </button>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 d-flex flex-row align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <i class="fas fa-users text-primary me-2"></i>
                    <h6 class="fw-bold mb-0">Recent Clients</h6>
                </div>
                <a href="/Document_Management_System/clients/index.php" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    <i class="fas fa-eye me-1"></i> View All
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentClients)): ?>
                    <div class="p-4 text-center">
                        <div class="text-muted mb-3"><i class="fas fa-users fa-3x"></i></div>
                        <p>No clients found.</p>
                        <a href="/Document_Management_System/clients/create.php" class="btn btn-sm btn-primary">
                            <i class="fas fa-user-plus me-1"></i> Add Client
                        </a>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recentClients as $client): ?>
                            <a href="/Document_Management_System/clients/view.php?id=<?= $client['id'] ?>" class="list-group-item list-group-item-action p-3 border-0 border-bottom">
                                <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                                    <h6 class="mb-0 fw-medium"><?= htmlspecialchars($client['name']) ?></h6>
                                    <span class="badge rounded-pill bg-light text-dark border">
                                        <i class="far fa-calendar-alt me-1"></i>
                                        <?= date('M d, Y', strtotime($client['created_at'])) ?>
                                    </span>
                                </div>
                                <?php if (!empty($client['contact_person'])): ?>
                                    <p class="mb-1 text-truncate">
                                        <i class="fas fa-user me-1 text-muted"></i>
                                        <?= htmlspecialchars($client['contact_person']) ?>
                                    </p>
                                <?php endif; ?>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-envelope me-1 text-muted small"></i>
                                    <small class="text-muted"><?= htmlspecialchars($client['email']) ?></small>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Notifications -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Notifications</h6>
                <a href="/Document_Management_System/notifications.php" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                <?php if (empty($unreadNotifications)): ?>
                    <p class="text-center">No new notifications.</p>
                <?php else: ?>
                    <div class="list-group">
                        <?php foreach ($unreadNotifications as $notification): ?>
                            <a href="/Document_Management_System/notifications.php?id=<?= $notification['id'] ?>" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1"><?= htmlspecialchars($notification['title']) ?></h6>
                                    <small><?= date('M d, H:i', strtotime($notification['created_at'])) ?></small>
                                </div>
                                <p class="mb-1"><?= htmlspecialchars($notification['message']) ?></p>
                            </a>
                        <?php endforeach; ?>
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
require_once __DIR__ . '/layouts/main.php';
?>

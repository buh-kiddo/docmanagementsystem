<?php
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../models/DocumentType.php';

// Check if user is logged in
Auth::requireLogin();

// Get the document model
$documentModel = new Document();
$documentTypeModel = new DocumentType();

// Get filter parameters
$startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
$endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
$documentTypeId = isset($_GET['document_type_id']) ? (int)$_GET['document_type_id'] : null;
$status = isset($_GET['status']) ? $_GET['status'] : null;

// Get company ID from current user
$user = Auth::getUser();
if (!$user) {
    header('Location: ' . APP_URL . '/login.php');
    exit;
}
$companyId = $user['company_id'];

// If user doesn't have a company_id (like admin), show an error
if (!$companyId) {
    echo '<div class="alert alert-danger">You need to be associated with a company to view document reports.</div>';
    exit;
}

// Get document statistics
$documentStats = $documentModel->getDocumentStatistics($companyId, $startDate, $endDate, $documentTypeId, $status);

// Get document types for filter
$documentTypes = $documentTypeModel->getAllTypes();

// Set page title
$pageTitle = 'Document Reports';

// Include header
ob_start();
?>

<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
        <div>
            <h1 class="h2 mb-0"><i class="fas fa-chart-bar me-2 text-primary"></i> Document Reports</h1>
            <p class="text-muted mb-0">
                <?php 
                // Add filter description if any filters are applied
                $activeFilters = [];
                if (!empty($documentTypeId)) $activeFilters[] = 'document type';
                if (!empty($status)) $activeFilters[] = 'status';
                if ($startDate != date('Y-m-d', strtotime('-30 days')) || $endDate != date('Y-m-d')) $activeFilters[] = 'date';
                
                echo 'Showing data from ' . date('M d, Y', strtotime($startDate)) . ' to ' . date('M d, Y', strtotime($endDate));
                
                if (!empty($activeFilters)) {
                    echo ' with ' . implode(', ', $activeFilters) . ' filters applied';
                }
                ?>
            </p>
        </div>
        <div>
            <a href="/Document_Management_System/reports/clients.php" class="btn btn-outline-primary me-2">
                <i class="fas fa-users me-1"></i> Client Reports
            </a>
            <button class="btn btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?= !empty($activeFilters) ? 'true' : 'false' ?>" aria-controls="filterCollapse">
                <i class="fas fa-filter me-1"></i> Filters
                <?php if (!empty($activeFilters)): ?>
                    <span class="badge rounded-pill bg-primary ms-1"><?= count($activeFilters) ?></span>
                <?php endif; ?>
            </button>
            <?php if (!empty($activeFilters)): ?>
                <a href="documents.php" class="btn btn-outline-secondary ms-2">
                    <i class="fas fa-times me-1"></i> Clear
                </a>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Filters Dropdown -->
    <div class="position-relative mb-4">
        <div class="collapse position-absolute end-0 mt-1 <?= !empty($activeFilters) ? 'show' : '' ?>" id="filterCollapse" style="z-index: 1000; width: 400px;">
            <div class="card shadow border-0">
                <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><i class="fas fa-filter me-1"></i> Filter Options</span>
                    <button type="button" class="btn-close btn-sm" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-label="Close"></button>
                </div>
                <div class="card-body p-3">
                    <form method="get" id="filter-form">
                        <div class="mb-3">
                            <label for="start_date" class="form-label small mb-1">Start Date</label>
                            <input type="date" class="form-control form-control-sm" id="start_date" name="start_date" value="<?= htmlspecialchars($startDate) ?>">
                        </div>
                        <div class="mb-3">
                            <label for="end_date" class="form-label small mb-1">End Date</label>
                            <input type="date" class="form-control form-control-sm" id="end_date" name="end_date" value="<?= htmlspecialchars($endDate) ?>">
                        </div>
                        <div class="mb-3">
                            <label for="document_type_id" class="form-label small mb-1">Document Type</label>
                            <select class="form-select form-select-sm" id="document_type_id" name="document_type_id">
                                <option value="">All Types</option>
                                <?php foreach ($documentTypes as $type): ?>
                                    <option value="<?= $type['id'] ?>" <?= $documentTypeId == $type['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($type['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label small mb-1">Status</label>
                            <select class="form-select form-select-sm" id="status" name="status">
                                <option value="">All Statuses</option>
                                <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
                                <option value="pending_approval" <?= $status === 'pending_approval' ? 'selected' : '' ?>>Pending Approval</option>
                                <option value="approved" <?= $status === 'approved' ? 'selected' : '' ?>>Approved</option>
                                <option value="rejected" <?= $status === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                <option value="archived" <?= $status === 'archived' ? 'selected' : '' ?>>Archived</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-sm btn-primary">
                                <i class="fas fa-search me-1"></i> Apply Filters
                            </button>
                            <a href="documents.php" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-redo me-1"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Documents</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $documentStats['total_count'] ?? 0 ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Approved</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $documentStats['status_counts']['approved'] ?? 0 ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $documentStats['status_counts']['pending_approval'] ?? 0 ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Rejected</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $documentStats['status_counts']['rejected'] ?? 0 ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts -->
    <div class="row mb-4">
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-pie mr-1"></i> Documents by Type
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 300px;">
                        <canvas id="documentsByTypeChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-donut mr-1"></i> Documents by Status
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 300px;">
                        <canvas id="documentsByStatusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Monthly Trend -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-chart-line me-1"></i> Monthly Document Trend
            </h6>
            <div class="btn-group btn-group-sm" role="group" aria-label="Chart Type">
                <button type="button" class="btn btn-outline-primary active" id="showTotalTrend">Total</button>
                <button type="button" class="btn btn-outline-primary" id="showStatusTrend">By Status</button>
            </div>
        </div>
        <div class="card-body">
            <div class="chart-container" style="position: relative; height: 350px;">
                <canvas id="documentTrendChart"></canvas>
            </div>
            <div class="mt-3 small text-center text-muted">
                <div class="d-flex justify-content-center">
                    <div class="px-2"><i class="fas fa-circle text-secondary me-1"></i> Draft</div>
                    <div class="px-2"><i class="fas fa-circle text-warning me-1"></i> Pending</div>
                    <div class="px-2"><i class="fas fa-circle text-success me-1"></i> Approved</div>
                    <div class="px-2"><i class="fas fa-circle text-danger me-1"></i> Rejected</div>
                    <div class="px-2"><i class="fas fa-circle text-info me-1"></i> Archived</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart Initialization -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Documents by Type Chart
    const typeCtx = document.getElementById('documentsByTypeChart').getContext('2d');
    const typeData = <?= json_encode($documentStats['by_type'] ?? []) ?>;
    
    new Chart(typeCtx, {
        type: 'pie',
        data: {
            labels: typeData.map(item => item.name),
            datasets: [{
                data: typeData.map(item => item.count),
                backgroundColor: [
                    '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b',
                    '#5a5c69', '#858796', '#6f42c1', '#20c9a6', '#fd7e14'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                }
            }
        }
    });
    
    // Documents by Status Chart
    const statusCtx = document.getElementById('documentsByStatusChart').getContext('2d');
    const statusData = <?= json_encode($documentStats['by_status'] ?? []) ?>;
    
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: statusData.map(item => {
                const status = item.status.charAt(0).toUpperCase() + item.status.slice(1).replace('_', ' ');
                return status;
            }),
            datasets: [{
                data: statusData.map(item => item.count),
                backgroundColor: [
                    '#6c757d', // draft
                    '#ffc107', // pending_approval
                    '#28a745', // approved
                    '#dc3545', // rejected
                    '#17a2b8'  // archived
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                }
            }
        }
    });
    
    // Monthly Trend Chart
    const trendCtx = document.getElementById('documentTrendChart').getContext('2d');
    const trendData = <?= json_encode($documentStats['monthly_trend'] ?? []) ?>;
    
    // Create chart with total trend initially
    let trendChart = new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: trendData.map(item => item.month),
            datasets: [{
                label: 'Total Documents',
                data: trendData.map(item => item.total),
                borderColor: '#4e73df',
                backgroundColor: 'rgba(78, 115, 223, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    stacked: false,
                    ticks: {
                        precision: 0
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        footer: function(tooltipItems) {
                            // Only show breakdown in total mode
                            if (tooltipItems[0].dataset.label === 'Total Documents') {
                                const dataIndex = tooltipItems[0].dataIndex;
                                const monthData = trendData[dataIndex];
                                
                                let breakdown = '\nBreakdown:\n';
                                breakdown += `Draft: ${monthData.draft}\n`;
                                breakdown += `Pending: ${monthData.pending_approval}\n`;
                                breakdown += `Approved: ${monthData.approved}\n`;
                                breakdown += `Rejected: ${monthData.rejected}\n`;
                                breakdown += `Archived: ${monthData.archived}`;
                                
                                return breakdown;
                            }
                            return '';
                        }
                    }
                }
            }
        }
    });
    
    // Function to show total trend
    function showTotalTrend() {
        trendChart.data.datasets = [{
            label: 'Total Documents',
            data: trendData.map(item => item.total),
            borderColor: '#4e73df',
            backgroundColor: 'rgba(78, 115, 223, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.1
        }];
        
        trendChart.options.scales.y.stacked = false;
        trendChart.update();
        
        document.getElementById('showTotalTrend').classList.add('active');
        document.getElementById('showStatusTrend').classList.remove('active');
    }
    
    // Function to show status breakdown trend
    function showStatusTrend() {
        trendChart.data.datasets = [
            {
                label: 'Draft',
                data: trendData.map(item => item.draft),
                borderColor: '#6c757d',
                backgroundColor: 'rgba(108, 117, 125, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.1
            },
            {
                label: 'Pending',
                data: trendData.map(item => item.pending_approval),
                borderColor: '#ffc107',
                backgroundColor: 'rgba(255, 193, 7, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.1
            },
            {
                label: 'Approved',
                data: trendData.map(item => item.approved),
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.1
            },
            {
                label: 'Rejected',
                data: trendData.map(item => item.rejected),
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220, 53, 69, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.1
            },
            {
                label: 'Archived',
                data: trendData.map(item => item.archived),
                borderColor: '#17a2b8',
                backgroundColor: 'rgba(23, 162, 184, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.1
            }
        ];
        
        trendChart.options.scales.y.stacked = true;
        trendChart.update();
        
        document.getElementById('showTotalTrend').classList.remove('active');
        document.getElementById('showStatusTrend').classList.add('active');
    }
    
    // Add event listeners to buttons
    document.getElementById('showTotalTrend').addEventListener('click', showTotalTrend);
    document.getElementById('showStatusTrend').addEventListener('click', showStatusTrend);
});
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../views/layouts/main.php';
?>

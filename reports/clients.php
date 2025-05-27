<?php
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../models/Document.php';

// Check if user is logged in
Auth::requireLogin();

// Get the client model
$clientModel = new Client();
$documentModel = new Document();

// Get filter parameters
$startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
$endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// Get company ID from current user
$user = Auth::getUser();
if (!$user) {
    header('Location: ' . APP_URL . '/login.php');
    exit;
}
$companyId = $user['company_id'];

// If user doesn't have a company_id (like admin), show an error
if (!$companyId) {
    echo '<div class="alert alert-danger">You need to be associated with a company to view client reports.</div>';
    exit;
}

// Get client statistics
$clientStats = $clientModel->getClientStatistics($companyId, $startDate, $endDate);

// Get top clients by document count
$topClientsByCount = $documentModel->getTopClientsByDocumentCount($companyId, $startDate, $endDate, 10);

// Get top clients by document value
$topClientsByValue = $documentModel->getTopClientsByDocumentValue($companyId, $startDate, $endDate, 10);

// Set page title
$pageTitle = 'Client Reports';

// Include header
ob_start();
?>

<div class="container-fluid">
    <!-- Filter Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0">Client Reports</h1>
            <?php
            // Format date range for display
            $displayStartDate = date('M d, Y', strtotime($startDate));
            $displayEndDate = date('M d, Y', strtotime($endDate));
            ?>
            <p class="text-muted">
                <i class="fas fa-calendar-alt me-1"></i> 
                <?= $displayStartDate ?> - <?= $displayEndDate ?>
            </p>
        </div>
        <div class="dropdown">
            <button class="btn btn-outline-primary dropdown-toggle" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-filter me-1"></i> Filter
            </button>
            <div class="dropdown-menu dropdown-menu-end p-3" style="width: 300px;" aria-labelledby="filterDropdown">
                <form method="get">
                    <div class="mb-3">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="<?= htmlspecialchars($startDate) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="<?= htmlspecialchars($endDate) ?>">
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Apply Filters</button>
                        <a href="clients.php" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-4 mb-md-0">
            <div class="card h-100 border-start border-primary border-4 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h5 class="card-title text-muted mb-0">Total Clients</h5>
                        <div class="card-icon text-primary">
                            <i class="fas fa-users fa-lg"></i>
                        </div>
                    </div>
                    <h3 class="mb-0"><?= $clientStats['total_clients'] ?? 0 ?></h3>
                    <div class="text-muted small mt-2">All clients in your company</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4 mb-md-0">
            <div class="card h-100 border-start border-success border-4 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h5 class="card-title text-muted mb-0">New Clients</h5>
                        <div class="card-icon text-success">
                            <i class="fas fa-user-plus fa-lg"></i>
                        </div>
                    </div>
                    <h3 class="mb-0"><?= $clientStats['new_clients'] ?? 0 ?></h3>
                    <div class="text-muted small mt-2">Added in selected period</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4 mb-md-0">
            <div class="card h-100 border-start border-info border-4 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h5 class="card-title text-muted mb-0">Documents</h5>
                        <div class="card-icon text-info">
                            <i class="fas fa-file-alt fa-lg"></i>
                        </div>
                    </div>
                    <h3 class="mb-0"><?= $clientStats['total_documents'] ?? 0 ?></h3>
                    <div class="text-muted small mt-2">Created in selected period</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4 mb-md-0">
            <div class="card h-100 border-start border-warning border-4 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h5 class="card-title text-muted mb-0">Total Value</h5>
                        <div class="card-icon text-warning">
                            <i class="fas fa-dollar-sign fa-lg"></i>
                        </div>
                    </div>
                    <h3 class="mb-0"><?= number_format($clientStats['total_value'] ?? 0, 2) ?></h3>
                    <div class="text-muted small mt-2">In selected period</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts -->
    <div class="row mb-4">
        <div class="col-md-6 mb-4 mb-md-0">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">Top Clients by Document Count</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">This chart shows which clients have the most documents in the selected period.</p>
                    <?php if (empty($topClientsByCount) || count($topClientsByCount) == 0): ?>
                        <div class="alert alert-info">No client data available for the selected period.</div>
                    <?php else: ?>
                        <div class="chart-container" style="position: relative; height:250px;">
                            <canvas id="topClientsByCountChart"></canvas>
                        </div>
                        <div class="mt-3">
                            <h6 class="text-muted">Top 5 Clients:</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Client</th>
                                            <th class="text-end">Documents</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $displayCount = min(count($topClientsByCount), 5);
                                        for ($i = 0; $i < $displayCount; $i++): 
                                            $client = $topClientsByCount[$i];
                                            // Fix for null client name
                                            $clientName = $client['name'] ?? 'Walk-in Client';
                                        ?>
                                            <tr>
                                                <td><?= htmlspecialchars($clientName) ?></td>
                                                <td class="text-end"><?= $client['document_count'] ?></td>
                                            </tr>
                                        <?php endfor; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4 mb-md-0">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">Top Clients by Document Value</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">This chart shows which clients have the highest total document value in the selected period.</p>
                    <?php if (empty($topClientsByValue) || count($topClientsByValue) == 0): ?>
                        <div class="alert alert-info">No client data available for the selected period.</div>
                    <?php else: ?>
                        <div class="chart-container" style="position: relative; height:250px;">
                            <canvas id="topClientsByValueChart"></canvas>
                        </div>
                        <div class="mt-3">
                            <h6 class="text-muted">Top 5 Clients:</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Client</th>
                                            <th class="text-end">Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $displayCount = min(count($topClientsByValue), 5);
                                        for ($i = 0; $i < $displayCount; $i++): 
                                            $client = $topClientsByValue[$i];
                                            // Fix for null client name
                                            $clientName = $client['name'] ?? 'Walk-in Client';
                                        ?>
                                            <tr>
                                                <td><?= htmlspecialchars($clientName) ?></td>
                                                <td class="text-end"><?= number_format($client['total_value'], 2) ?></td>
                                            </tr>
                                        <?php endfor; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Client Activity -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Client Activity</h5>
            <div class="btn-group btn-group-sm" role="group" aria-label="Chart view options">
                <button type="button" class="btn btn-outline-primary active" id="showClientsBtn">Clients</button>
                <button type="button" class="btn btn-outline-primary" id="showDocumentsBtn">Documents</button>
            </div>
        </div>
        <div class="card-body">
            <div class="chart-container" style="position: relative; height:300px;">
                <canvas id="clientActivityChart"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Top Clients Table -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Top Clients</h5>
            <div class="btn-group">
                <button type="button" class="btn btn-sm btn-outline-primary active" id="showByCount">By Document Count</button>
                <button type="button" class="btn btn-sm btn-outline-primary" id="showByValue">By Document Value</button>
            </div>
        </div>
        <div class="card-body">
            <div id="topClientsByCountTable">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Client</th>
                                <th>Documents</th>
                                <th>Last Document</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (isset($topClientsByCount) && is_array($topClientsByCount)): ?>
                                <?php foreach ($topClientsByCount as $index => $client): 
                                    // Fix for null client name
                                    $clientName = $client['name'] ?? 'Walk-in Client';
                                ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= htmlspecialchars($clientName) ?></td>
                                        <td><?= $client['document_count'] ?></td>
                                        <td><?= $client['last_document_date'] ? date('M d, Y', strtotime($client['last_document_date'])) : 'N/A' ?></td>
                                        <td>
                                            <?php if ($client['id'] > 0): ?>
                                            <a href="/Document_Management_System/clients/view.php?id=<?= $client['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php else: ?>
                                            <span class="text-muted">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">No clients found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div id="topClientsByValueTable" style="display: none;">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Client</th>
                                <th>Documents</th>
                                <th>Total Value</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (isset($topClientsByValue) && is_array($topClientsByValue)): ?>
                                <?php foreach ($topClientsByValue as $index => $client): 
                                    // Fix for null client name
                                    $clientName = $client['name'] ?? 'Walk-in Client';
                                ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= htmlspecialchars($clientName) ?></td>
                                        <td><?= $client['document_count'] ?></td>
                                        <td><?= number_format($client['total_value'], 2) ?></td>
                                        <td>
                                            <?php if ($client['id'] > 0): ?>
                                            <a href="/Document_Management_System/clients/view.php?id=<?= $client['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php else: ?>
                                            <span class="text-muted">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">No clients found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart Initialization -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Top Clients by Count Chart
    const countCtx = document.getElementById('topClientsByCountChart').getContext('2d');
    const countData = <?= json_encode($topClientsByCount ?? []) ?>;
    
    new Chart(countCtx, {
        type: 'bar',
        data: {
            labels: countData.map(item => item.name || 'Walk-in Client'),
            datasets: [{
                label: 'Document Count',
                data: countData.map(item => item.document_count),
                backgroundColor: 'rgba(78, 115, 223, 0.8)',
                borderColor: 'rgba(78, 115, 223, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
    
    // Top Clients by Value Chart
    const valueCtx = document.getElementById('topClientsByValueChart').getContext('2d');
    const valueData = <?= json_encode($topClientsByValue ?? []) ?>;
    
    new Chart(valueCtx, {
        type: 'bar',
        data: {
            labels: valueData.map(item => item.name || 'Walk-in Client'),
            datasets: [{
                label: 'Total Value',
                data: valueData.map(item => item.total_value),
                backgroundColor: 'rgba(28, 200, 138, 0.8)',
                borderColor: 'rgba(28, 200, 138, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
    
    // Client Activity Chart
    const activityCtx = document.getElementById('clientActivityChart').getContext('2d');
    const activityData = <?= json_encode($clientStats['monthly_activity'] ?? []) ?>;
    
    // Create chart with initial client data view
    let clientActivityChart = new Chart(activityCtx, {
        type: 'line',
        data: {
            labels: activityData.map(item => item.month),
            datasets: [{
                label: 'New Clients',
                data: activityData.map(item => item.new_clients),
                borderColor: 'rgba(28, 200, 138, 1)',
                backgroundColor: 'rgba(28, 200, 138, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.1
            }, {
                label: 'Active Clients',
                data: activityData.map(item => item.active_clients),
                borderColor: 'rgba(78, 115, 223, 1)',
                backgroundColor: 'rgba(78, 115, 223, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                }
            },
            hover: {
                mode: 'nearest',
                intersect: true
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
    
    // Toggle between clients and documents view
    document.getElementById('showClientsBtn').addEventListener('click', function() {
        this.classList.add('active');
        document.getElementById('showDocumentsBtn').classList.remove('active');
        
        clientActivityChart.data.datasets = [{
            label: 'New Clients',
            data: activityData.map(item => item.new_clients),
            borderColor: 'rgba(28, 200, 138, 1)',
            backgroundColor: 'rgba(28, 200, 138, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.1
        }, {
            label: 'Active Clients',
            data: activityData.map(item => item.active_clients),
            borderColor: 'rgba(78, 115, 223, 1)',
            backgroundColor: 'rgba(78, 115, 223, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.1
        }];
        
        clientActivityChart.update();
    });
    
    document.getElementById('showDocumentsBtn').addEventListener('click', function() {
        this.classList.add('active');
        document.getElementById('showClientsBtn').classList.remove('active');
        
        clientActivityChart.data.datasets = [{
            label: 'Document Count',
            data: activityData.map(item => item.document_count),
            borderColor: 'rgba(246, 194, 62, 1)',
            backgroundColor: 'rgba(246, 194, 62, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.1
        }, {
            label: 'Document Value',
            data: activityData.map(item => item.document_value),
            borderColor: 'rgba(231, 74, 59, 1)',
            backgroundColor: 'rgba(231, 74, 59, 0.1)',
            borderWidth: 2,
            fill: true,
            yAxisID: 'y1',
            tension: 0.1
        }];
        
        // Add a second y-axis for document value
        clientActivityChart.options.scales.y1 = {
            type: 'linear',
            display: true,
            position: 'right',
            grid: {
                drawOnChartArea: false,
            },
            title: {
                display: true,
                text: 'Document Value'
            }
        };
        
        clientActivityChart.update();
    });
    
    // Toggle between tables
    document.getElementById('showByCount').addEventListener('click', function() {
        document.getElementById('topClientsByCountTable').style.display = 'block';
        document.getElementById('topClientsByValueTable').style.display = 'none';
        this.classList.add('active');
        document.getElementById('showByValue').classList.remove('active');
    });
    
    document.getElementById('showByValue').addEventListener('click', function() {
        document.getElementById('topClientsByCountTable').style.display = 'none';
        document.getElementById('topClientsByValueTable').style.display = 'block';
        this.classList.add('active');
        document.getElementById('showByCount').classList.remove('active');
    });
});
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../views/layouts/main.php';
?>

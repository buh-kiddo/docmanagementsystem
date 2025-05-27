<?php
// Clients index view
$pageTitle = 'Clients - Document Management System';

ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-building me-2 text-primary"></i>Clients</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <button class="btn btn-sm btn-outline-secondary me-2" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="false" aria-controls="filterCollapse">
            <i class="fas fa-filter me-1"></i> Filters
        </button>
        <a href="/Document_Management_System/clients/create.php" class="btn btn-sm btn-primary">
            <i class="fas fa-plus me-1"></i> Create New Client
        </a>
    </div>
</div>

<!-- Filters Dropdown -->
<div class="position-relative">
    <div class="collapse position-absolute end-0 mt-1" id="filterCollapse" style="z-index: 1000; width: 350px;">
        <div class="card shadow border-0">
            <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="fas fa-filter me-1"></i> Filter Options</span>
                <button type="button" class="btn-close btn-sm" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-label="Close"></button>
            </div>
            <div class="card-body p-3">
                <form action="/Document_Management_System/clients.php" method="get" id="filter-form">
                    <input type="hidden" name="action" value="index">
                    <div class="mb-2">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" class="form-control" id="search" name="search" placeholder="Search by name, email, or contact..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label for="status" class="form-label small mb-1">Status</label>
                        <select class="form-select form-select-sm" id="status" name="status">
                            <option value="">All Statuses</option>
                            <option value="active" <?= isset($_GET['status']) && $_GET['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= isset($_GET['status']) && $_GET['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="/Document_Management_System/clients.php?action=index" class="btn btn-sm btn-outline-secondary">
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

<!-- Clients List -->
<div class="card shadow-sm mt-4">
    <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
        <div>
            <i class="fas fa-building me-1 text-primary"></i>
            <span class="fw-bold">Clients List</span>
            <span class="ms-2 text-muted small">(<?= count($clients) ?> total)</span>
        </div>
        <div>
            <div class="btn-group btn-group-sm" role="group" aria-label="View options">
                <button type="button" class="btn btn-outline-secondary active" id="table-view-btn">
                    <i class="fas fa-table"></i>
                </button>
                <button type="button" class="btn btn-outline-secondary" id="card-view-btn">
                    <i class="fas fa-th-large"></i>
                </button>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if (empty($clients)): ?>
            <div class="alert alert-info m-3">
                No clients found. <?php if (empty($_GET)): ?><a href="/Document_Management_System/clients/create.php" class="alert-link">Create your first client</a>.<?php endif; ?>
            </div>
        <?php else: ?>
            <!-- Table View -->
            <div class="table-responsive" id="table-view">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width: 20%">Name</th>
                            <th style="width: 15%">Contact Person</th>
                            <th style="width: 20%">Email</th>
                            <th style="width: 15%">Phone</th>
                            <th style="width: 10%">Documents</th>
                            <th style="width: 10%" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clients as $client): ?>
                            <tr>
                                <td class="ps-3">
                                    <a href="/Document_Management_System/clients.php?action=view&id=<?= $client['id'] ?>" class="text-decoration-none fw-medium">
                                        <?= htmlspecialchars($client['name']) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($client['contact_person'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($client['email'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($client['phone'] ?? '-') ?></td>
                                <td>
                                    <?php if (isset($client['document_count'])): ?>
                                        <span class="badge bg-info"><?= $client['document_count'] ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">0</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-3 position-relative">
                                    <div class="dropup action-dropdown">
                                        <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="actionDropdown<?= $client['id'] ?>" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                                            <i class="fas fa-cog me-1"></i> Actions
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="actionDropdown<?= $client['id'] ?>">
                                            <li><a class="dropdown-item d-flex align-items-center" href="/Document_Management_System/clients.php?action=view&id=<?= $client['id'] ?>">
                                                <i class="fas fa-eye me-2 text-primary"></i>
                                                <span>View Client</span>
                                            </a></li>
                                            <li><a class="dropdown-item d-flex align-items-center" href="/Document_Management_System/clients.php?action=edit&id=<?= $client['id'] ?>">
                                                <i class="fas fa-edit me-2 text-warning"></i>
                                                <span>Edit Client</span>
                                            </a></li>
                                            <?php if (Auth::isAdmin() || Auth::isManager()): ?>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item d-flex align-items-center text-danger" href="/Document_Management_System/clients.php?action=delete&id=<?= $client['id'] ?>" onclick="return confirmDelete('Are you sure you want to delete this client?');">
                                                    <i class="fas fa-trash me-2"></i>
                                                    <span>Delete Client</span>
                                                </a></li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Card View (Hidden by Default) -->
            <div class="row g-3 p-3 d-none" id="card-view">
                <?php foreach ($clients as $client): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span class="fw-bold"><?= htmlspecialchars($client['name']) ?></span>
                                <?php if (isset($client['document_count'])): ?>
                                    <span class="badge bg-info"><?= $client['document_count'] ?> docs</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">0 docs</span>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <p class="card-text mb-1">
                                    <i class="fas fa-user me-2 text-muted"></i>
                                    <?= htmlspecialchars($client['contact_person'] ?? 'No contact person') ?>
                                </p>
                                <p class="card-text mb-1">
                                    <i class="fas fa-envelope me-2 text-muted"></i>
                                    <?= htmlspecialchars($client['email'] ?? 'No email') ?>
                                </p>
                                <p class="card-text mb-1">
                                    <i class="fas fa-phone me-2 text-muted"></i>
                                    <?= htmlspecialchars($client['phone'] ?? 'No phone') ?>
                                </p>
                            </div>
                            <div class="card-footer bg-transparent">
                                <div class="btn-group btn-group-sm w-100">
                                    <a href="/Document_Management_System/clients.php?action=view&id=<?= $client['id'] ?>" class="btn btn-primary">
                                        <i class="fas fa-eye me-1"></i> View
                                    </a>
                                    <a href="/Document_Management_System/clients.php?action=edit&id=<?= $client['id'] ?>" class="btn btn-warning text-white">
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </a>
                                    <?php if (Auth::isAdmin() || Auth::isManager()): ?>
                                        <a href="/Document_Management_System/clients.php?action=delete&id=<?= $client['id'] ?>" class="btn btn-danger" onclick="return confirmDelete('Are you sure you want to delete this client?');">
                                            <i class="fas fa-trash me-1"></i> Delete
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-outline-secondary" disabled>
                                            <i class="fas fa-trash me-1"></i> Delete
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    /* Custom styles for the action dropdown */
    .action-dropdown {
        position: relative;
    }
    
    .action-dropdown .dropdown-menu {
        min-width: 200px;
        border: none;
        border-radius: 0.5rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        padding: 0.5rem 0;
        z-index: 1500 !important;
        margin-bottom: 0.5rem;
    }
    
    /* Ensure dropup menus appear above all other elements */
    .dropup .dropdown-menu {
        position: absolute;
        bottom: 100%;
        top: auto !important;
        margin-bottom: 0.5rem;
        transform: translate3d(0px, 20px, 0px) !important;
    }
    
    .action-dropdown .dropdown-item {
        padding: 0.5rem 1rem;
        transition: background-color 0.2s;
    }
    
    .action-dropdown .dropdown-item:hover {
        background-color: rgba(0, 123, 255, 0.1);
    }
    
    .action-dropdown .dropdown-item.text-danger:hover {
        background-color: rgba(220, 53, 69, 0.1);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // View toggle functionality
        const tableViewBtn = document.getElementById('table-view-btn');
        const cardViewBtn = document.getElementById('card-view-btn');
        const tableView = document.getElementById('table-view');
        const cardView = document.getElementById('card-view');
        
        tableViewBtn.addEventListener('click', function() {
            tableView.classList.remove('d-none');
            cardView.classList.add('d-none');
            tableViewBtn.classList.add('active');
            cardViewBtn.classList.remove('active');
            localStorage.setItem('clientsViewPreference', 'table');
        });
        
        cardViewBtn.addEventListener('click', function() {
            cardView.classList.remove('d-none');
            tableView.classList.add('d-none');
            cardViewBtn.classList.add('active');
            tableViewBtn.classList.remove('active');
            localStorage.setItem('clientsViewPreference', 'card');
        });
        
        // Check for saved preference
        const savedView = localStorage.getItem('clientsViewPreference');
        if (savedView === 'card') {
            cardViewBtn.click();
        }
    });
    
    function confirmDelete(message) {
        return confirm(message);
    }
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>

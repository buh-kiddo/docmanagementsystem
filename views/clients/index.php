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
<div class="table-card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5><i class="fas fa-building"></i> Clients List <span class="ms-2 text-muted small">(<?= count($clients) ?> total)</span></h5>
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
            <div class="empty-state m-4">
                <div class="empty-state-icon">
                    <i class="fas fa-building"></i>
                </div>
                <div class="empty-state-content">
                    <h6>No Clients Found</h6>
                    <p>
                        <?php if (empty($_GET)): ?>
                            You haven't added any clients yet. <a href="/Document_Management_System/clients/create.php">Create your first client</a> to get started.
                        <?php else: ?>
                            No clients match your current filters. <a href="/Document_Management_System/clients.php?action=index">Clear all filters</a> to see all clients.
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        <?php else: ?>
            <!-- Table View -->
            <div class="table-responsive" id="table-view">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th width="18%"><i class="fas fa-building me-1"></i> Name</th>
                            <th width="15%"><i class="fas fa-user me-1"></i> Contact</th>
                            <th width="22%"><i class="fas fa-envelope me-1"></i> Email</th>
                            <th width="15%"><i class="fas fa-phone me-1"></i> Phone</th>
                            <th width="10%"><i class="fas fa-toggle-on me-1"></i> Status</th>
                            <th width="8%" class="text-center"><i class="fas fa-file-alt me-1"></i> Docs</th>
                            <th width="12%" class="text-center"><i class="fas fa-cog me-1"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clients as $client): ?>
                            <tr>
                                <td>
                                    <a href="/Document_Management_System/clients.php?action=view&id=<?= $client['id'] ?>" class="fw-medium">
                                        <?= htmlspecialchars($client['name']) ?>
                                    </a>
                                </td>
                                <td><?= !empty($client['contact_person']) ? htmlspecialchars($client['contact_person']) : '<span class="text-muted fst-italic">Not specified</span>' ?></td>
                                <td><?= !empty($client['email']) ? htmlspecialchars($client['email']) : '<span class="text-muted fst-italic">Not specified</span>' ?></td>
                                <td><?= !empty($client['phone']) ? htmlspecialchars($client['phone']) : '<span class="text-muted fst-italic">Not specified</span>' ?></td>
                                <td>
                                    <?php if (!empty($client['status'])): ?>
                                        <span class="badge rounded-pill <?= $client['status'] === 'active' ? 'bg-success' : 'bg-secondary' ?>">
                                            <?= ucfirst($client['status']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-secondary">Unknown</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if (!empty($client['document_count'])): ?>
                                        <span class="badge rounded-pill bg-primary"><?= $client['document_count'] ?></span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-secondary">0</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <a href="/Document_Management_System/clients.php?action=view&id=<?= $client['id'] ?>" class="btn btn-sm btn-primary" title="View Client">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="/Document_Management_System/clients.php?action=edit&id=<?= $client['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit Client">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <?php if (Auth::isAdmin() || Auth::isManager()): ?>
                                            <a href="/Document_Management_System/clients.php?action=delete&id=<?= $client['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirmDelete('Are you sure you want to delete this client?');" title="Delete Client">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        <?php endif; ?>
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
                        <div class="modern-card h-100">
                            <h5 class="d-flex justify-content-between align-items-center mb-3">
                                <span><?= htmlspecialchars($client['name']) ?></span>
                                <?php if (!empty($client['document_count'])): ?>
                                    <span class="badge rounded-pill bg-primary"><?= $client['document_count'] ?> docs</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill bg-secondary">0 docs</span>
                                <?php endif; ?>
                            </h5>
                            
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
                            
                            <?php if (!empty($client['created_at'])): ?>
                            <div class="field-item">
                                <div class="field-icon"><i class="fas fa-calendar-alt"></i></div>
                                <div class="field-content">
                                    <div class="field-label">Created</div>
                                    <div class="field-value"><?= date('M d, Y', strtotime($client['created_at'])) ?></div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <div class="d-flex gap-2 mt-3 pt-3 border-top">
                                <a href="/Document_Management_System/clients.php?action=view&id=<?= $client['id'] ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye me-1"></i> View
                                </a>
                                <a href="/Document_Management_System/clients.php?action=edit&id=<?= $client['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>
                                <?php if (Auth::isAdmin() || Auth::isManager()): ?>
                                    <a href="/Document_Management_System/clients.php?action=delete&id=<?= $client['id'] ?>" class="btn btn-sm btn-outline-danger ms-auto" onclick="return confirmDelete('Are you sure you want to delete this client?');">
                                        <i class="fas fa-trash me-1"></i> Delete
                                    </a>
                                <?php endif; ?>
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

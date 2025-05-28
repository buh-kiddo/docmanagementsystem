<?php
// Users index view
$pageTitle = 'Users - Document Management System';

ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-users me-2 text-primary"></i>Users</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <button class="btn btn-sm btn-outline-secondary me-2" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="false" aria-controls="filterCollapse">
            <i class="fas fa-filter me-1"></i> Filters
        </button>
        <a href="/Document_Management_System/users/create.php" class="btn btn-sm btn-primary">
            <i class="fas fa-plus me-1"></i> Create New User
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
                <form action="/Document_Management_System/users.php" method="get" id="filter-form">
                    <input type="hidden" name="action" value="index">
                    <div class="mb-2">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" class="form-control form-control-sm border-start-0" id="search" name="search" placeholder="Search users..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label for="role" class="form-label small mb-1">Role</label>
                        <select class="form-select form-select-sm" id="role" name="role">
                            <option value="">All Roles</option>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= $role['id'] ?>" <?= isset($_GET['role']) && $_GET['role'] == $role['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($role['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label small mb-1">Status</label>
                        <select class="form-select form-select-sm" id="status" name="status">
                            <option value="">All Status</option>
                            <option value="active" <?= isset($_GET['status']) && $_GET['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= isset($_GET['status']) && $_GET['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="/Document_Management_System/users.php?action=index" class="btn btn-sm btn-outline-secondary">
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

<!-- Users List -->
<div class="table-card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5><i class="fas fa-users"></i> Users List <span class="ms-2 text-muted small">(<?= count($users) ?> total)</span></h5>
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
        <?php if (empty($users)): ?>
            <div class="empty-state m-4">
                <div class="empty-state-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="empty-state-content">
                    <h6>No Users Found</h6>
                    <p>
                        <?php if (empty($_GET)): ?>
                            You haven't added any users yet. <a href="/Document_Management_System/users/create.php">Create your first user</a> to get started.
                        <?php else: ?>
                            No users match your current filters. <a href="/Document_Management_System/users.php?action=index">Clear all filters</a> to see all users.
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
                            <th width="15%"><i class="fas fa-user me-1"></i> Username</th>
                            <th width="20%"><i class="fas fa-id-card me-1"></i> Name</th>
                            <th width="20%"><i class="fas fa-envelope me-1"></i> Email</th>
                            <th width="12%"><i class="fas fa-user-tag me-1"></i> Role</th>
                            <th width="10%"><i class="fas fa-toggle-on me-1"></i> Status</th>
                            <th width="13%"><i class="fas fa-clock me-1"></i> Last Login</th>
                            <th width="10%" class="text-center"><i class="fas fa-cog me-1"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td>
                                    <a href="/Document_Management_System/users/view.php?id=<?= $user['id'] ?>" class="fw-medium">
                                        <?= htmlspecialchars($user['username']) ?>
                                    </a>
                                </td>
                                <td><?= !empty($user['first_name'] . $user['last_name']) ? htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) : '<span class="text-muted fst-italic">Not specified</span>' ?></td>
                                <td>
                                    <a href="mailto:<?= htmlspecialchars($user['email']) ?>">
                                        <?= htmlspecialchars($user['email']) ?>
                                    </a>
                                </td>
                                <td>
                                    <?php if (!empty($user['roles'])): ?>
                                        <?php foreach ($user['roles'] as $index => $role): ?>
                                            <?php 
                                                $badgeClass = 'bg-secondary';
                                                if ($role['name'] === 'admin') $badgeClass = 'bg-danger';
                                                elseif ($role['name'] === 'manager') $badgeClass = 'bg-success';
                                                elseif ($role['name'] === 'user') $badgeClass = 'bg-primary';
                                                elseif ($role['name'] === 'auditor') $badgeClass = 'bg-warning text-dark';
                                            ?>
                                            <span class="badge rounded-pill <?= $badgeClass ?> me-1"><?= htmlspecialchars($role['name']) ?></span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="text-muted fst-italic">None</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="form-check form-switch" data-user-id="<?= $user['id'] ?>">
                                        <input class="form-check-input status-toggle" type="checkbox" role="switch" 
                                            id="statusToggle<?= $user['id'] ?>" 
                                            <?= $user['status'] === 'active' ? 'checked' : '' ?> 
                                            <?= $user['id'] == Auth::getUserId() ? 'disabled' : '' ?>>
                                        <label class="form-check-label" for="statusToggle<?= $user['id'] ?>">
                                            <span class="badge rounded-pill <?= $user['status'] === 'active' ? 'bg-success' : 'bg-secondary' ?>" data-status="<?= $user['status'] ?>">
                                                <?= ucfirst($user['status']) ?>
                                            </span>
                                        </label>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($user['last_login']): ?>
                                        <span data-bs-toggle="tooltip" title="<?= date('F d, Y H:i:s', strtotime($user['last_login'])) ?>">
                                            <?= date('M d, Y', strtotime($user['last_login'])) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted fst-italic">Never</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <a href="/Document_Management_System/users.php?action=view&id=<?= $user['id'] ?>" class="btn btn-sm btn-primary" title="View Profile">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="/Document_Management_System/users.php?action=edit&id=<?= $user['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit User">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <?php if ($user['id'] != Auth::getUserId()): ?>
                                            <a href="/Document_Management_System/users.php?action=delete&id=<?= $user['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirmDelete('Are you sure you want to delete this user?');" title="Delete User">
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
                <?php foreach ($users as $user): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="modern-card h-100">
                            <h5 class="d-flex justify-content-between align-items-center mb-3">
                                <span><?= htmlspecialchars($user['username']) ?></span>
                                <span class="badge rounded-pill <?= $user['status'] === 'active' ? 'bg-success' : 'bg-secondary' ?>" data-status="<?= $user['status'] ?>">
                                    <?= ucfirst($user['status']) ?>
                                </span>
                            </h5>
                            
                            <div class="field-item">
                                <div class="field-icon"><i class="fas fa-id-card"></i></div>
                                <div class="field-content">
                                    <div class="field-label">Full Name</div>
                                    <div class="field-value"><?= !empty($user['first_name'] . $user['last_name']) ? htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) : '<span class="text-muted fst-italic">Not specified</span>' ?></div>
                                </div>
                            </div>
                            
                            <div class="field-item">
                                <div class="field-icon"><i class="fas fa-envelope"></i></div>
                                <div class="field-content">
                                    <div class="field-label">Email</div>
                                    <div class="field-value"><a href="mailto:<?= htmlspecialchars($user['email']) ?>"><?= htmlspecialchars($user['email']) ?></a></div>
                                </div>
                            </div>
                            
                            <div class="field-item">
                                <div class="field-icon"><i class="fas fa-user-tag"></i></div>
                                <div class="field-content">
                                    <div class="field-label">Roles</div>
                                    <div class="field-value">
                                        <?php if (!empty($user['roles'])): ?>
                                            <?php foreach ($user['roles'] as $index => $role): ?>
                                                <?php 
                                                    $badgeClass = 'bg-secondary';
                                                    if ($role['name'] === 'admin') $badgeClass = 'bg-danger';
                                                    elseif ($role['name'] === 'manager') $badgeClass = 'bg-success';
                                                    elseif ($role['name'] === 'user') $badgeClass = 'bg-primary';
                                                    elseif ($role['name'] === 'auditor') $badgeClass = 'bg-warning text-dark';
                                                ?>
                                                <span class="badge rounded-pill <?= $badgeClass ?> me-1"><?= htmlspecialchars($role['name']) ?></span>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <span class="text-muted fst-italic">None assigned</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="field-item">
                                <div class="field-icon"><i class="fas fa-clock"></i></div>
                                <div class="field-content">
                                    <div class="field-label">Last Login</div>
                                    <div class="field-value"><?= $user['last_login'] ? date('M d, Y', strtotime($user['last_login'])) : '<span class="text-muted fst-italic">Never</span>' ?></div>
                                </div>
                            </div>
                            
                            <div class="d-flex gap-2 mt-3 pt-3 border-top">
                                <a href="/Document_Management_System/users.php?action=view&id=<?= $user['id'] ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye me-1"></i> View
                                </a>
                                <a href="/Document_Management_System/users.php?action=edit&id=<?= $user['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>
                                <?php if ($user['id'] != Auth::getUserId()): ?>
                                    <a href="/Document_Management_System/users.php?action=delete&id=<?= $user['id'] ?>" class="btn btn-sm btn-outline-danger ms-auto" onclick="return confirmDelete('Are you sure you want to delete this user?');">
                                        <i class="fas fa-trash me-1"></i> Delete
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center p-3 border-top">
                <div class="small text-muted">
                    Showing <span class="fw-bold"><?= count($users) ?></span> users
                </div>
                <nav aria-label="User pagination" class="d-flex justify-content-end">
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    /* Custom styles for the users page */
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
    
    .form-check-input.status-toggle {
        cursor: pointer;
    }
    
    .form-check-input.status-toggle:checked {
        background-color: #198754;
        border-color: #198754;
    }
    
    .form-check-input.status-toggle:not(:checked) {
        background-color: #dc3545;
        border-color: #dc3545;
    }
    
    /* Toast notification styling */
    .toast {
        border: none;
        border-radius: 0.5rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    
    .toast-header {
        border-top-left-radius: 0.5rem;
        border-top-right-radius: 0.5rem;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
        
        // Confirm delete function
        window.confirmDelete = function(message) {
            return confirm(message);
        }
        
        // View switching functionality
        const tableViewBtn = document.getElementById('table-view-btn');
        const cardViewBtn = document.getElementById('card-view-btn');
        const tableView = document.getElementById('table-view');
        const cardView = document.getElementById('card-view');
        
        if (tableViewBtn && cardViewBtn) {
            // Switch to table view
            tableViewBtn.addEventListener('click', function() {
                tableView.classList.remove('d-none');
                cardView.classList.add('d-none');
                tableViewBtn.classList.add('active');
                cardViewBtn.classList.remove('active');
                localStorage.setItem('userViewPreference', 'table');
            });
            
            // Switch to card view
            cardViewBtn.addEventListener('click', function() {
                cardView.classList.remove('d-none');
                tableView.classList.add('d-none');
                cardViewBtn.classList.add('active');
                tableViewBtn.classList.remove('active');
                localStorage.setItem('userViewPreference', 'card');
            });
            
            // Check for saved preference
            const savedView = localStorage.getItem('userViewPreference');
            if (savedView === 'card') {
                cardViewBtn.click();
            }
        }
        
        // Status toggle functionality
        const statusToggles = document.querySelectorAll('.status-toggle');
        
        statusToggles.forEach(toggle => {
            toggle.addEventListener('change', function() {
                const userId = this.closest('[data-user-id]').dataset.userId;
                const newStatus = this.checked ? 'active' : 'inactive';
                const statusText = this.closest('.form-check').querySelector('.status-text');
                
                // For demo purposes only - simulate AJAX call
                // In a real implementation, you would send an AJAX request to the server
                // and only update the UI after a successful response
                
                // Update all toggles for the same user (in both views)
                document.querySelectorAll(`[data-user-id="${userId}"] .status-toggle`).forEach(t => {
                    t.checked = this.checked;
                });
                
                // Update all status texts for this user
                document.querySelectorAll(`[data-user-id="${userId}"] .status-text`).forEach(st => {
                    st.textContent = this.checked ? 'Active' : 'Inactive';
                    st.className = `status-text ${this.checked ? 'text-success' : 'text-danger'}`;
                    st.dataset.status = newStatus;
                });
                
                // Show a temporary success message
                const successToast = document.createElement('div');
                successToast.className = 'position-fixed bottom-0 end-0 p-3';
                successToast.style.zIndex = '5';
                successToast.innerHTML = `
                    <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="toast-header ${this.checked ? 'bg-success' : 'bg-danger'} text-white">
                            <i class="fas fa-user-check me-2"></i>
                            <strong class="me-auto">Status Updated</strong>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                        <div class="toast-body">
                            User status has been changed to <strong>${newStatus}</strong>
                        </div>
                    </div>
                `;
                document.body.appendChild(successToast);
                
                // Remove the toast after 3 seconds
                setTimeout(() => {
                    successToast.remove();
                }, 3000);
                
                // In a real implementation, you would have code like this:
                /*
                fetch(`/Document_Management_System/users/update_status.php?id=${userId}&status=${newStatus}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update UI as above
                    } else {
                        // Revert toggle if failed
                        this.checked = !this.checked;
                        // Update UI accordingly
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Revert toggle on error
                    this.checked = !this.checked;
                    // Update UI accordingly
                });
                */
            });
        });
    });
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>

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
<div class="card shadow-sm mt-4">
    <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
        <div>
            <i class="fas fa-users me-1 text-primary"></i>
            <span class="fw-bold">Users List</span>
            <span class="ms-2 text-muted small">(<?= count($users) ?> total)</span>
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
        <?php if (empty($users)): ?>
            <div class="alert alert-info m-3">
                <i class="fas fa-info-circle me-2"></i>
                No users found. <?php if (empty($_GET)): ?><a href="/Document_Management_System/users/create.php" class="alert-link">Create your first user</a>.<?php endif; ?>
            </div>
        <?php else: ?>
            <!-- Table View -->
            <div class="table-responsive" id="table-view">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width: 15%">Username</th>
                            <th style="width: 15%">Name</th>
                            <th style="width: 20%">Email</th>
                            <th style="width: 20%">Roles</th>
                            <th style="width: 10%">Status</th>
                            <th style="width: 10%">Last Login</th>
                            <th class="text-end pe-3" style="width: 10%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td class="ps-3">
                                    <a href="/Document_Management_System/users/view.php?id=<?= $user['id'] ?>" class="text-decoration-none fw-medium">
                                        <?= htmlspecialchars($user['username']) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></td>
                                <td>
                                    <a href="mailto:<?= htmlspecialchars($user['email']) ?>" class="text-decoration-none text-muted">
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
                                                elseif ($role['name'] === 'user') $badgeClass = 'bg-info';
                                                elseif ($role['name'] === 'auditor') $badgeClass = 'bg-warning text-dark';
                                            ?>
                                            <span class="badge <?= $badgeClass ?> me-1"><?= htmlspecialchars($role['name']) ?></span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="text-muted fst-italic">No roles assigned</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="form-check form-switch" data-user-id="<?= $user['id'] ?>">
                                        <input class="form-check-input status-toggle" type="checkbox" role="switch" 
                                            id="statusToggle<?= $user['id'] ?>" 
                                            <?= $user['status'] === 'active' ? 'checked' : '' ?> 
                                            <?= $user['id'] == Auth::getUserId() ? 'disabled' : '' ?>>
                                        <label class="form-check-label" for="statusToggle<?= $user['id'] ?>">
                                            <span class="status-text <?= $user['status'] === 'active' ? 'text-success' : 'text-danger' ?>" data-status="<?= $user['status'] ?>">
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
                                <td class="text-end pe-3 position-relative">
                                    <div class="dropup action-dropdown">
                                        <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="actionDropdown<?= $user['id'] ?>" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                                            <i class="fas fa-cog me-1"></i> Actions
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="actionDropdown<?= $user['id'] ?>">
                                            <li><a class="dropdown-item d-flex align-items-center" href="/Document_Management_System/users.php?action=view&id=<?= $user['id'] ?>">
                                                <i class="fas fa-eye me-2 text-primary"></i>
                                                <span>View Profile</span>
                                            </a></li>
                                            <li><a class="dropdown-item d-flex align-items-center" href="/Document_Management_System/users.php?action=edit&id=<?= $user['id'] ?>">
                                                <i class="fas fa-edit me-2 text-warning"></i>
                                                <span>Edit User</span>
                                            </a></li>
                                            <?php if ($user['id'] != Auth::getUserId()): ?>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item d-flex align-items-center text-danger" href="/Document_Management_System/users.php?action=delete&id=<?= $user['id'] ?>" onclick="return confirmDelete('Are you sure you want to delete this user?');">
                                                    <i class="fas fa-trash me-2"></i>
                                                    <span>Delete User</span>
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
                <?php foreach ($users as $user): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span class="fw-bold"><?= htmlspecialchars($user['username']) ?></span>
                                <div class="form-check form-switch" data-user-id="<?= $user['id'] ?>">
                                    <input class="form-check-input status-toggle" type="checkbox" role="switch" 
                                        id="cardStatusToggle<?= $user['id'] ?>" 
                                        <?= $user['status'] === 'active' ? 'checked' : '' ?> 
                                        <?= $user['id'] == Auth::getUserId() ? 'disabled' : '' ?>>
                                    <span class="status-text visually-hidden" data-status="<?= $user['status'] ?>">
                                        <?= ucfirst($user['status']) ?>
                                    </span>
                                </div>
                            </div>
                            <div class="card-body">
                                <h6 class="card-title"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h6>
                                <p class="card-text small mb-1">
                                    <i class="fas fa-envelope text-muted me-2"></i>
                                    <a href="mailto:<?= htmlspecialchars($user['email']) ?>" class="text-decoration-none text-muted">
                                        <?= htmlspecialchars($user['email']) ?>
                                    </a>
                                </p>
                                <p class="card-text small mb-2">
                                    <i class="fas fa-clock text-muted me-2"></i>
                                    Last login: <?= $user['last_login'] ? date('M d, Y', strtotime($user['last_login'])) : 'Never' ?>
                                </p>
                                <div class="mb-2">
                                    <?php if (!empty($user['roles'])): ?>
                                        <?php foreach ($user['roles'] as $index => $role): ?>
                                            <?php 
                                                $badgeClass = 'bg-secondary';
                                                if ($role['name'] === 'admin') $badgeClass = 'bg-danger';
                                                elseif ($role['name'] === 'manager') $badgeClass = 'bg-success';
                                                elseif ($role['name'] === 'user') $badgeClass = 'bg-info';
                                                elseif ($role['name'] === 'auditor') $badgeClass = 'bg-warning text-dark';
                                            ?>
                                            <span class="badge <?= $badgeClass ?> me-1"><?= htmlspecialchars($role['name']) ?></span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="text-muted fst-italic">No roles assigned</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent">
                                <div class="btn-group btn-group-sm w-100">
                                    <a href="/Document_Management_System/users.php?action=view&id=<?= $user['id'] ?>" class="btn btn-primary">
                                        <i class="fas fa-eye me-1"></i> View
                                    </a>
                                    <a href="/Document_Management_System/users.php?action=edit&id=<?= $user['id'] ?>" class="btn btn-warning text-white">
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </a>
                                    <?php if ($user['id'] != Auth::getUserId()): ?>
                                        <a href="/Document_Management_System/users.php?action=delete&id=<?= $user['id'] ?>" class="btn btn-danger" onclick="return confirmDelete('Are you sure you want to delete this user?');">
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

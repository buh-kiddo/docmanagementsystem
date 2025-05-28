<?php
// User creation form
$pageTitle = 'Create User - Document Management System';

ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="/Document_Management_System/users.php" class="text-decoration-none">Users</a></li>
                <li class="breadcrumb-item active" aria-current="page">Create</li>
            </ol>
        </nav>
        <h1 class="h2 mb-0 d-flex align-items-center">
            <span class="badge bg-primary rounded-pill me-2"><i class="fas fa-user-plus"></i></span>
            Create New User
        </h1>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="/Document_Management_System/users.php" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-arrow-left me-1"></i> Back to Users
        </a>
    </div>
</div>

<div class="modern-card mb-4">
    <h5><i class="fas fa-user-plus"></i> User Information</h5>
        <form action="/Document_Management_System/users/create.php" method="post">
            <!-- Username and Email -->
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <div class="field-item">
                        <div class="field-icon"><i class="fas fa-user"></i></div>
                        <div class="field-content">
                            <div class="field-label">Username <span class="text-danger">*</span></div>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="field-item">
                        <div class="field-icon"><i class="fas fa-envelope"></i></div>
                        <div class="field-content">
                            <div class="field-label">Email Address <span class="text-danger">*</span></div>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Password -->
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <div class="field-item">
                        <div class="field-icon"><i class="fas fa-lock"></i></div>
                        <div class="field-content">
                            <div class="field-label">Password <span class="text-danger">*</span></div>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="field-item">
                        <div class="field-icon"><i class="fas fa-check-circle"></i></div>
                        <div class="field-content">
                            <div class="field-label">Confirm Password <span class="text-danger">*</span></div>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Name -->
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <div class="field-item">
                        <div class="field-icon"><i class="fas fa-id-card"></i></div>
                        <div class="field-content">
                            <div class="field-label">First Name <span class="text-danger">*</span></div>
                            <input type="text" class="form-control" id="first_name" name="first_name" required>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="field-item">
                        <div class="field-icon"><i class="fas fa-id-card"></i></div>
                        <div class="field-content">
                            <div class="field-label">Last Name <span class="text-danger">*</span></div>
                            <input type="text" class="form-control" id="last_name" name="last_name" required>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Phone and Status -->
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <div class="field-item">
                        <div class="field-icon"><i class="fas fa-phone"></i></div>
                        <div class="field-content">
                            <div class="field-label">Phone Number</div>
                            <input type="text" class="form-control" id="phone" name="phone">
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="field-item">
                        <div class="field-icon"><i class="fas fa-toggle-on"></i></div>
                        <div class="field-content">
                            <div class="field-label">Status</div>
                            <select class="form-select" id="status" name="status">
                                <option value="active" selected>Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Company -->
            <div class="mb-4">
                <div class="field-item">
                    <div class="field-icon"><i class="fas fa-building"></i></div>
                    <div class="field-content">
                        <div class="field-label">Company <span class="text-danger">*</span></div>
                        <select class="form-select" id="company_id" name="company_id" required>
                            <option value="">-- Select Company --</option>
                            <?php foreach ($companies as $company): ?>
                                <option value="<?= $company['id'] ?>">
                                    <?= htmlspecialchars($company['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- Roles -->
            <div class="mb-4">
                <div class="field-item">
                    <div class="field-icon"><i class="fas fa-user-tag"></i></div>
                    <div class="field-content">
                        <div class="field-label">Roles <span class="text-danger">*</span></div>
                        <div class="row mt-2">
                            <?php foreach ($roles as $role): ?>
                                <?php 
                                    $badgeClass = 'bg-secondary';
                                    if ($role['name'] === 'admin') $badgeClass = 'bg-danger';
                                    elseif ($role['name'] === 'manager') $badgeClass = 'bg-success';
                                    elseif ($role['name'] === 'user') $badgeClass = 'bg-primary';
                                    elseif ($role['name'] === 'auditor') $badgeClass = 'bg-warning text-dark';
                                ?>
                                <div class="col-md-3 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="roles[]" value="<?= $role['id'] ?>" id="role-<?= $role['id'] ?>">
                                        <label class="form-check-label" for="role-<?= $role['id'] ?>">
                                            <span class="badge rounded-pill <?= $badgeClass ?>"><?= htmlspecialchars($role['name']) ?></span>
                                        </label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Submit Button -->
            <div class="d-flex justify-content-between border-top pt-4 mt-2">
                <a href="/Document_Management_System/users.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Users
                </a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-save me-1"></i> Create User
                </button>
            </div>
        </form>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>

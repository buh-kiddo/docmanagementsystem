<?php
// Company view
$pageTitle = 'Company Details - Document Management System';

ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Company: <?= htmlspecialchars($company['name']) ?></h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <?php if (Auth::isAdmin()): ?>
        <a href="/Document_Management_System/companies/edit.php?id=<?= $company['id'] ?>" class="btn btn-sm btn-warning me-2">
            <i class="fas fa-edit"></i> Edit
        </a>
        <a href="/Document_Management_System/companies/settings.php?id=<?= $company['id'] ?>" class="btn btn-sm btn-info me-2">
            <i class="fas fa-cog"></i> Settings
        </a>
        <?php endif; ?>
        <a href="/Document_Management_System/companies/index.php" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Companies
        </a>
    </div>
</div>

<div class="row">
    <!-- Company Information -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-building me-1"></i>
                Company Information
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <?php if (!empty($company['logo'])): ?>
                        <img src="/Document_Management_System/uploads/companies/<?= basename($company['logo']) ?>" alt="<?= htmlspecialchars($company['name']) ?> Logo" class="img-fluid mb-3" style="max-height: 100px;">
                    <?php else: ?>
                        <div class="bg-light p-3 mb-3 rounded">
                            <i class="fas fa-building fa-3x text-secondary"></i>
                        </div>
                    <?php endif; ?>
                </div>
                
                <table class="table">
                    <tr>
                        <th style="width: 30%;">Name:</th>
                        <td><?= htmlspecialchars($company['name']) ?></td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td><?= !empty($company['email']) ? htmlspecialchars($company['email']) : '<em>Not specified</em>' ?></td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td><?= !empty($company['phone']) ? htmlspecialchars($company['phone']) : '<em>Not specified</em>' ?></td>
                    </tr>
                    <tr>
                        <th>Website:</th>
                        <td>
                            <?php if (!empty($company['website'])): ?>
                                <a href="<?= htmlspecialchars($company['website']) ?>" target="_blank">
                                    <?= htmlspecialchars($company['website']) ?>
                                </a>
                            <?php else: ?>
                                <em>Not specified</em>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Address:</th>
                        <td><?= !empty($company['address']) ? nl2br(htmlspecialchars($company['address'])) : '<em>Not specified</em>' ?></td>
                    </tr>
                    <tr>
                        <th>Tax Number:</th>
                        <td><?= !empty($company['tax_number']) ? htmlspecialchars($company['tax_number']) : '<em>Not specified</em>' ?></td>
                    </tr>
                    <tr>
                        <th>Created:</th>
                        <td><?= date('M d, Y', strtotime($company['created_at'])) ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Company Statistics -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chart-pie me-1"></i>
                Statistics
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4 mb-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5 class="card-title"><?= $company['user_count'] ?? 0 ?></h5>
                                <p class="card-text">Users</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h5 class="card-title"><?= $company['client_count'] ?? 0 ?></h5>
                                <p class="card-text">Clients</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h5 class="card-title"><?= $company['document_count'] ?? 0 ?></h5>
                                <p class="card-text">Documents</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php if (isset($company['document_types']) && !empty($company['document_types'])): ?>
                    <h6 class="mt-4">Documents by Type</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Document Type</th>
                                    <th>Count</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($company['document_types'] as $type): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($type['name']) ?></td>
                                        <td><?= $type['count'] ?></td>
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

<!-- Company Users -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-users me-1"></i>
            Users
        </div>
        <?php if (Auth::isAdmin()): ?>
        <a href="/Document_Management_System/users/create.php?company_id=<?= $company['id'] ?>" class="btn btn-sm btn-primary">
            <i class="fas fa-plus"></i> Add User
        </a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <?php if (empty($users)): ?>
            <div class="alert alert-info">
                No users found for this company.
                <?php if (Auth::isAdmin()): ?>
                <a href="/Document_Management_System/users/create.php?company_id=<?= $company['id'] ?>">Add a user</a> to this company.
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Roles</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td>
                                    <a href="/Document_Management_System/users/view.php?id=<?= $user['id'] ?>">
                                        <?= htmlspecialchars($user['username']) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $user['status'] === 'active' ? 'success' : 'danger' ?>">
                                        <?= ucfirst($user['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!empty($user['roles'])): ?>
                                        <?php foreach ($user['roles'] as $role): ?>
                                            <span class="badge bg-info me-1"><?= htmlspecialchars($role['name']) ?></span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <em>No roles</em>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="/Document_Management_System/users/view.php?id=<?= $user['id'] ?>" class="btn btn-primary" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <?php if (Auth::isAdmin()): ?>
                                        <a href="/Document_Management_System/users/edit.php?id=<?= $user['id'] ?>" class="btn btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <?php endif; ?>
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

<!-- Company Clients -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-user-tie me-1"></i>
            Clients
        </div>
        <a href="/Document_Management_System/clients/create.php?company_id=<?= $company['id'] ?>" class="btn btn-sm btn-primary">
            <i class="fas fa-plus"></i> Add Client
        </a>
    </div>
    <div class="card-body">
        <?php if (empty($clients)): ?>
            <div class="alert alert-info">
                No clients found for this company. <a href="/Document_Management_System/clients/create.php?company_id=<?= $company['id'] ?>">Add a client</a> to this company.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Contact Person</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Documents</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clients as $client): ?>
                            <tr>
                                <td>
                                    <a href="/Document_Management_System/clients/view.php?id=<?= $client['id'] ?>">
                                        <?= htmlspecialchars($client['name']) ?>
                                    </a>
                                </td>
                                <td><?= !empty($client['contact_person']) ? htmlspecialchars($client['contact_person']) : '-' ?></td>
                                <td><?= !empty($client['email']) ? htmlspecialchars($client['email']) : '-' ?></td>
                                <td><?= !empty($client['phone']) ? htmlspecialchars($client['phone']) : '-' ?></td>
                                <td>
                                    <?php if (isset($client['document_count'])): ?>
                                        <span class="badge bg-info"><?= $client['document_count'] ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">0</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="/Document_Management_System/clients/view.php?id=<?= $client['id'] ?>" class="btn btn-primary" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="/Document_Management_System/clients/edit.php?id=<?= $client['id'] ?>" class="btn btn-warning" title="Edit">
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

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>

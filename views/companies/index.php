<?php
// Companies index view
$pageTitle = 'Companies - Document Management System';

ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Companies</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="/Document_Management_System/companies/create.php" class="btn btn-sm btn-primary">
            <i class="fas fa-plus"></i> Create New Company
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-filter me-1"></i>
        Filters
    </div>
    <div class="card-body">
        <form action="/Document_Management_System/companies/index.php" method="get" id="filter-form">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="search" class="form-label">Search</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="search" name="search" placeholder="Search by name, email, or tax number..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-8 mb-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-filter me-1"></i> Apply Filters
                    </button>
                    <a href="/Document_Management_System/companies/index.php" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i> Clear Filters
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Companies List -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-building me-1"></i>
        Companies List
    </div>
    <div class="card-body">
        <?php if (empty($companies)): ?>
            <div class="alert alert-info">
                No companies found. <?php if (empty($_GET)): ?><a href="/Document_Management_System/companies/create.php">Create your first company</a>.<?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Users</th>
                            <th>Documents</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($companies as $company): ?>
                            <tr>
                                <td>
                                    <a href="/Document_Management_System/companies/view.php?id=<?= $company['id'] ?>">
                                        <?= htmlspecialchars($company['name']) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($company['email'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($company['phone'] ?? '-') ?></td>
                                <td>
                                    <?php if (isset($company['user_count'])): ?>
                                        <span class="badge bg-info"><?= $company['user_count'] ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">0</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (isset($company['document_count'])): ?>
                                        <span class="badge bg-info"><?= $company['document_count'] ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">0</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="/Document_Management_System/companies/view.php?id=<?= $company['id'] ?>" class="btn btn-primary" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="/Document_Management_System/companies/edit.php?id=<?= $company['id'] ?>" class="btn btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="/Document_Management_System/companies/settings.php?id=<?= $company['id'] ?>" class="btn btn-info" title="Settings">
                                            <i class="fas fa-cog"></i>
                                        </a>
                                        <?php if (Auth::isAdmin()): ?>
                                            <a href="/Document_Management_System/companies/delete.php?id=<?= $company['id'] ?>" class="btn btn-danger" title="Delete" onclick="return confirmDelete('Are you sure you want to delete this company? This will also delete all associated users, clients, and documents.');">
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
        <?php endif; ?>
    </div>
</div>

<script>
    function confirmDelete(message) {
        return confirm(message);
    }
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>

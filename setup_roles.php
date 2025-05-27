<?php
/**
 * Document Management System
 * Roles Setup Script
 * 
 * This script sets up the basic roles and allows assigning roles to users
 */

// Database configuration
require_once __DIR__ . '/config/database.php';

// Create database connection
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

echo "Connected to database successfully.<br>";

// First, make sure we have the base tables from schema.sql
// Check if the roles table exists
$checkTable = $mysqli->query("SHOW TABLES LIKE 'roles'");
if ($checkTable->num_rows == 0) {
    echo "<strong>Error:</strong> The roles table doesn't exist yet. Please run setup_database.bat first to create the required tables.<br>";
    echo "<a href='index.php'>Return to homepage</a>";
    exit;
}

// Execute the roles setup SQL
$rolesSetupFile = __DIR__ . '/database/setup_roles.sql';
$rolesSetup = file_get_contents($rolesSetupFile);

if (!$rolesSetup) {
    die("Error reading roles setup file: $rolesSetupFile");
}

echo "Read roles setup file successfully.<br>";

// Execute roles setup SQL
if ($mysqli->multi_query($rolesSetup)) {
    echo "Basic roles created successfully.<br>";
    
    // Process all result sets
    do {
        if ($result = $mysqli->store_result()) {
            $result->free();
        }
    } while ($mysqli->more_results() && $mysqli->next_result());
    
    if ($mysqli->error) {
        echo "Error executing roles setup SQL: " . $mysqli->error . "<br>";
    }
} else {
    echo "Error executing roles setup SQL: " . $mysqli->error . "<br>";
}

// Get all users for the form
$users = [];
$usersResult = $mysqli->query("SELECT id, username, first_name, last_name, email FROM users ORDER BY username");
if ($usersResult) {
    while ($row = $usersResult->fetch_assoc()) {
        $users[] = $row;
    }
}

// Get all roles
$roles = [];
$rolesResult = $mysqli->query("SELECT id, name, description FROM roles ORDER BY id");
if ($rolesResult) {
    while ($row = $rolesResult->fetch_assoc()) {
        $roles[] = $row;
    }
}

// Handle form submission to assign roles
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign_role'])) {
    $userId = $_POST['user_id'] ?? 0;
    $roleId = $_POST['role_id'] ?? 0;
    
    if ($userId && $roleId) {
        // Check if role is already assigned
        $checkSql = "SELECT * FROM user_roles WHERE user_id = ? AND role_id = ?";
        $checkStmt = $mysqli->prepare($checkSql);
        $checkStmt->bind_param('ii', $userId, $roleId);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        
        if ($checkResult->num_rows == 0) {
            // Role not assigned yet, assign it
            $assignSql = "INSERT INTO user_roles (user_id, role_id) VALUES (?, ?)";
            $assignStmt = $mysqli->prepare($assignSql);
            $assignStmt->bind_param('ii', $userId, $roleId);
            
            if ($assignStmt->execute()) {
                $message = '<div class="alert alert-success">Role assigned successfully!</div>';
            } else {
                $message = '<div class="alert alert-danger">Error assigning role: ' . $mysqli->error . '</div>';
            }
        } else {
            $message = '<div class="alert alert-warning">This role is already assigned to the user.</div>';
        }
    }
}

// Get current role assignments
$userRoles = [];
$userRolesResult = $mysqli->query("
    SELECT ur.user_id, ur.role_id, u.username, r.name as role_name 
    FROM user_roles ur
    JOIN users u ON ur.user_id = u.id
    JOIN roles r ON ur.role_id = r.id
    ORDER BY u.username, r.name
");

if ($userRolesResult) {
    while ($row = $userRolesResult->fetch_assoc()) {
        $userRoles[] = $row;
    }
}

// Close connection for form display
$mysqli->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Roles - Document Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container py-5">
        <div class="row mb-4">
            <div class="col-md-12">
                <h1 class="mb-4"><i class="fas fa-user-tag me-2"></i> Setup Roles</h1>
                <?= $message ?>
                
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">Available Roles</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Role Name</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($roles as $role): ?>
                                    <tr>
                                        <td><?= $role['id'] ?></td>
                                        <td><span class="badge bg-info"><?= htmlspecialchars($role['name']) ?></span></td>
                                        <td><?= htmlspecialchars($role['description']) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="card-title mb-0">Assign Role to User</h5>
                            </div>
                            <div class="card-body">
                                <form method="post" action="">
                                    <div class="mb-3">
                                        <label for="user_id" class="form-label">Select User</label>
                                        <select class="form-select" id="user_id" name="user_id" required>
                                            <option value="">-- Select User --</option>
                                            <?php foreach ($users as $user): ?>
                                            <option value="<?= $user['id'] ?>">
                                                <?= htmlspecialchars($user['username']) ?> 
                                                (<?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>)
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="role_id" class="form-label">Select Role</label>
                                        <select class="form-select" id="role_id" name="role_id" required>
                                            <option value="">-- Select Role --</option>
                                            <?php foreach ($roles as $role): ?>
                                            <option value="<?= $role['id'] ?>"><?= htmlspecialchars($role['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <button type="submit" name="assign_role" class="btn btn-primary">Assign Role</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="card-title mb-0">Current Role Assignments</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($userRoles)): ?>
                                <p class="text-muted">No roles have been assigned yet.</p>
                                <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Username</th>
                                                <th>Role</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($userRoles as $userRole): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($userRole['username']) ?></td>
                                                <td><span class="badge bg-info"><?= htmlspecialchars($userRole['role_name']) ?></span></td>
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
                
                <div class="mt-4">
                    <a href="index.php" class="btn btn-secondary">Return to Homepage</a>
                    <a href="admin/login.php" class="btn btn-primary">Go to Admin Login</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

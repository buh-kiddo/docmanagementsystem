<?php
// Client edit form
$pageTitle = 'Edit Client - Document Management System';

ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit Client: <?= htmlspecialchars($client['name']) ?></h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="/Document_Management_System/clients/view.php?id=<?= $client['id'] ?>" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Client
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-user me-1"></i>
        Client Information
    </div>
    <div class="card-body">
        <form action="/Document_Management_System/clients/edit.php?id=<?= $client['id'] ?>" method="post">
            <!-- Client Name and Contact Person -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Client Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($client['name']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="contact_person" class="form-label">Contact Person</label>
                    <input type="text" class="form-control" id="contact_person" name="contact_person" value="<?= htmlspecialchars($client['contact_person'] ?? '') ?>">
                </div>
            </div>
            
            <!-- Email and Phone -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($client['email'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($client['phone'] ?? '') ?>">
                </div>
            </div>
            
            <!-- Address -->
            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea class="form-control" id="address" name="address" rows="3"><?= htmlspecialchars($client['address'] ?? '') ?></textarea>
            </div>
            
            <!-- Tax Number and Notes -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tax_number" class="form-label">Tax Number</label>
                    <input type="text" class="form-control" id="tax_number" name="tax_number" value="<?= htmlspecialchars($client['tax_number'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea class="form-control" id="notes" name="notes" rows="3"><?= htmlspecialchars($client['notes'] ?? '') ?></textarea>
                </div>
            </div>
            
            <!-- Submit Button -->
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Client
                </button>
                <a href="/Document_Management_System/clients/view.php?id=<?= $client['id'] ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>

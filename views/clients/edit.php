<?php
// Client edit form
$pageTitle = 'Edit Client - Document Management System';

// Client edit page

ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="/Document_Management_System/clients.php" class="text-decoration-none">Clients</a></li>
                <li class="breadcrumb-item"><a href="/Document_Management_System/clients.php?action=view&id=<?= $client['id'] ?>" class="text-decoration-none"><?= htmlspecialchars($client['name']) ?></a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
        <h1 class="h2 mb-0 d-flex align-items-center">
            <span class="badge bg-primary rounded-pill me-2"><i class="fas fa-pen"></i></span>
            Edit Client Profile
        </h1>
    </div>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="/Document_Management_System/clients.php?action=view&id=<?= $client['id'] ?>" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-arrow-left me-1"></i> Back to Client
        </a>
    </div>
</div>
<!-- Client Edit Form Row -->
<div class="row">
    <div class="col-12">
        <div class="modern-card mb-4">
                <form action="/Document_Management_System/clients.php?action=update&id=<?= $client['id'] ?>" method="post">
                    <!-- Client Name and Contact Person -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <div class="field-item">
                                <div class="field-icon"><i class="fas fa-building"></i></div>
                                <div class="field-content">
                                    <div class="field-label">Client Name <span class="text-danger">*</span></div>
                                    <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($client['name']) ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="field-item">
                                <div class="field-icon"><i class="fas fa-user"></i></div>
                                <div class="field-content">
                                    <div class="field-label">Contact Person</div>
                                    <input type="text" class="form-control" id="contact_person" name="contact_person" value="<?= htmlspecialchars($client['contact_person'] ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Email and Phone -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <div class="field-item">
                                <div class="field-icon"><i class="fas fa-envelope"></i></div>
                                <div class="field-content">
                                    <div class="field-label">Email Address</div>
                                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($client['email'] ?? '') ?>">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="field-item">
                                <div class="field-icon"><i class="fas fa-phone"></i></div>
                                <div class="field-content">
                                    <div class="field-label">Phone Number</div>
                                    <input type="text" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($client['phone'] ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--  Address and Tax Number-->
                    <div class="row mb-4">
                        <!-- Address -->
                        <div class="col-md-6 mb-3">
                            <div class="field-item">
                                <div class="field-icon"><i class="fas fa-map-marker-alt"></i></div>
                                <div class="field-content">
                                    <div class="field-label">Address</div>
                                    <textarea class="form-control" id="address" name="address" rows="2"><?= htmlspecialchars($client['address'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Tax Number -->
                        <div class="col-md-6 mb-3">
                            <div class="field-item">
                                <div class="field-icon"><i class="fas fa-receipt"></i></div>
                                <div class="field-content">
                                    <div class="field-label">Tax Number</div>
                                    <input type="text" class="form-control" id="tax_number" name="tax_number" value="<?= htmlspecialchars($client['tax_number'] ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Notes -->
                    <div class="mb-4">
                        <div class="field-item">
                            <div class="field-icon"><i class="fas fa-sticky-note"></i></div>
                            <div class="field-content">
                                <div class="field-label">Notes</div>
                                <textarea class="form-control" id="notes" name="notes" rows="3"><?= htmlspecialchars($client['notes'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="d-flex justify-content-between border-top pt-4">
                        <a href="/Document_Management_System/clients.php?action=view&id=<?= $client['id'] ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back to Client
                        </a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-1"></i> Update Client
                        </button>
                    </div>
                </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>

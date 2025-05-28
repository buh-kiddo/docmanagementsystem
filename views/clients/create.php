<?php
// Client creation form
$pageTitle = 'Create Client - Document Management System';

// Client creation page

ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-user-plus text-primary me-2"></i>Create New Client</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="/Document_Management_System/clients.php" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-arrow-left me-1"></i> Back to Clients
        </a>
    </div>
</div>

<div class="row">
    <!-- Left column with client icon -->
    <div class="col-md-4 mb-4">
        <div class="modern-card h-100">
            <div class="text-center">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 150px; height: 150px; font-size: 4rem;">
                    <i class="fas fa-building"></i>
                </div>
                <h5 class="card-title">New Client</h5>
                <p class="text-muted">Create a new client record in the system</p>
                <hr>
                <div class="small text-muted">
                    <p class="mb-1"><i class="fas fa-info-circle me-1"></i> Fields marked with <span class="text-danger">*</span> are required</p>
                    <p class="mb-1"><i class="fas fa-file-invoice me-1"></i> Clients can be linked to documents</p>
                    <p class="mb-0"><i class="fas fa-chart-line me-1"></i> Track client activity in reports</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Right column with form -->
    <div class="col-md-8">
        <div class="form-card mb-4">
            <h5><i class="fas fa-user-edit"></i> Client Information</h5>
            <div class="card-body">
                <form action="/Document_Management_System/clients.php?action=store" method="post">
                    <!-- Client Name and Contact Person -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-bold">Client Name <span class="text-danger">*</span></label>
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class="fas fa-building"></i></span>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Enter client name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="contact_person" class="form-label fw-bold">Contact Person</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control" id="contact_person" name="contact_person" placeholder="Primary contact person">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Email and Phone -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-bold">Email</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email" placeholder="client@example.com">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-bold">Phone</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                <input type="text" class="form-control" id="phone" name="phone" placeholder="+1 (123) 456-7890">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Address -->
                    <div class="mb-3">
                        <label for="address" class="form-label fw-bold">Address</label>
                        <div class="input-group mb-3">
                            <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                            <textarea class="form-control" id="address" name="address" rows="3" placeholder="Enter client's physical address"></textarea>
                        </div>
                    </div>
                    
                    <!-- Tax Number and Notes -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="tax_number" class="form-label fw-bold">Tax Number</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class="fas fa-receipt"></i></span>
                                <input type="text" class="form-control" id="tax_number" name="tax_number" placeholder="Tax/VAT identification number">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="notes" class="form-label fw-bold">Notes</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class="fas fa-sticky-note"></i></span>
                                <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Additional information about this client"></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="d-flex justify-content-between border-top pt-3">
                        <a href="/Document_Management_System/clients.php" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-1"></i> Create Client
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>

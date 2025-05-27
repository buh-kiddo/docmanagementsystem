<?php
$pageTitle = 'Project Information - Document Management System';

// Get document type from URL
$documentType = isset($_GET['type']) ? $_GET['type'] : null;
$isWalkIn = isset($_GET['is_walk_in']) ? $_GET['is_walk_in'] : false;
$walkInName = isset($_GET['walk_in_name']) ? $_GET['walk_in_name'] : '';
$shippingAddress = isset($_GET['shipping_address']) ? $_GET['shipping_address'] : '';
$skipTypeSelection = isset($_GET['skip_type_selection']) ? $_GET['skip_type_selection'] : false;

if (!$documentType) {
    header('Location: /Document_Management_System/documents/select_type.php');
    exit;
}

ob_start();
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-project-diagram me-2"></i>Project Information (Optional)
                    </h5>
                </div>
                <div class="card-body">
                    <form action="/Document_Management_System/documents/create.php" method="post">
                        <!-- Hidden fields to pass along -->
                        <input type="hidden" name="type" value="<?= htmlspecialchars($documentType) ?>">
                        <!-- This field is needed for the create.php controller to process the form correctly -->
                        <input type="hidden" name="create_document" value="1">
                        <?php if ($isWalkIn): ?>
                            <input type="hidden" name="is_walk_in" value="1">
                            <input type="hidden" name="walk_in_name" value="<?= htmlspecialchars($walkInName) ?>">
                            <input type="hidden" name="shipping_address" value="<?= htmlspecialchars($shippingAddress) ?>">
                        <?php endif; ?>
                        
                        <?php if ($skipTypeSelection): ?>
                        <!-- Client Type Selection -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_walk_in" name="is_walk_in" value="1" <?= $isWalkIn ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_walk_in">
                                    This is a walk-in client
                                </label>
                            </div>
                            <div class="form-text text-muted">
                                Check this if the client is not registered in the system
                            </div>
                        </div>

                        <!-- Walk-in Client Name (initially hidden) -->
                        <div class="mb-4 <?= $isWalkIn ? '' : 'd-none' ?>" id="walk_in_details">
                            <label for="walk_in_name" class="form-label">Client Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="walk_in_name" name="walk_in_name" value="<?= htmlspecialchars($walkInName) ?>">
                            
                            <!-- Optional Shipping Address -->
                            <div class="mt-3">
                                <label for="shipping_address" class="form-label">Shipping Address (Optional)</label>
                                <textarea class="form-control" id="shipping_address" name="shipping_address" rows="3" placeholder="Enter shipping address if different from billing address"><?= htmlspecialchars($shippingAddress) ?></textarea>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Project Reference -->
                        <div class="mb-3">
                            <label for="project_reference" class="form-label">Project Reference</label>
                            <input type="text" class="form-control" id="project_reference" name="project_reference" 
                                   placeholder="e.g., PRJ-2025-001">
                            <div class="form-text">A unique reference number for this project</div>
                        </div>

                        <!-- Project Name -->
                        <div class="mb-3">
                            <label for="project_name" class="form-label">Project Name</label>
                            <input type="text" class="form-control" id="project_name" name="project_name" 
                                   placeholder="e.g., Website Redesign">
                        </div>

                        <!-- Project Description -->
                        <div class="mb-4">
                            <label for="project_description" class="form-label">Brief Description</label>
                            <textarea class="form-control" id="project_description" name="project_description" 
                                    rows="3" placeholder="Brief description of the project"></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-arrow-right me-2"></i>Continue to Document
                            </button>
                            <a href="/Document_Management_System/documents/select_type.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back
                            </a>
                        </div>

                        <!-- Skip Project Info button -->
                        <div class="text-center mt-3">
                            <button type="submit" name="skip_project_info" value="1" class="btn btn-link" formnovalidate>
                                Skip Project Information
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($skipTypeSelection): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const walkInCheckbox = document.getElementById('is_walk_in');
    const walkInDetails = document.getElementById('walk_in_details');
    const walkInName = document.getElementById('walk_in_name');
    const form = document.querySelector('form');

    if (walkInCheckbox) {
        walkInCheckbox.addEventListener('change', function() {
            walkInDetails.classList.toggle('d-none', !this.checked);
            walkInName.required = this.checked;
        });

        form.addEventListener('submit', function(e) {
            if (walkInCheckbox.checked && !walkInName.value.trim()) {
                e.preventDefault();
                alert('Please enter the walk-in client name');
            }
        });
    }
});
</script>
<?php endif; ?>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>

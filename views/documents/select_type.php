<?php
$pageTitle = 'Select Document Type - Document Management System';
require_once __DIR__ . '/../../models/DocumentType.php';

// Get document types
$documentTypeModel = new DocumentType();
$documentTypes = $documentTypeModel->getAllTypes();

ob_start();
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-file-alt me-2"></i>Select Document Type
                    </h5>
                </div>
                <div class="card-body">
                    <form action="/Document_Management_System/documents/project_info.php" method="get" id="document-type-form">
                        <!-- Document Type Selection -->
                        <div class="mb-4">
                            <label for="document_type" class="form-label">Document Type <span class="text-danger">*</span></label>
                            <select class="form-select" id="document_type" name="type" required>
                                <option value="">Select a document type...</option>
                                <?php foreach ($documentTypes as $type): ?>
                                    <?php 
                                    // Convert document type name to URL-friendly string
                                    $typeSlug = strtolower(str_replace(' ', '_', $type['name']));
                                    ?>
                                    <option value="<?= $typeSlug ?>"><?= htmlspecialchars($type['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Client Type Selection -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_walk_in" name="is_walk_in" value="1">
                                <label class="form-check-label" for="is_walk_in">
                                    This is a walk-in client
                                </label>
                            </div>
                            <div class="form-text text-muted">
                                Check this if the client is not registered in the system
                            </div>
                        </div>

                        <!-- Walk-in Client Name (initially hidden) -->
                        <div class="mb-4 d-none" id="walk_in_details">
                            <label for="walk_in_name" class="form-label">Client Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="walk_in_name" name="walk_in_name">
                            
                            <!-- Optional Shipping Address -->
                            <div class="mt-3">
                                <label for="shipping_address" class="form-label">Shipping Address (Optional)</label>
                                <textarea class="form-control" id="shipping_address" name="shipping_address" rows="3" placeholder="Enter shipping address if different from billing address"></textarea>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-arrow-right me-2"></i>Continue
                            </button>
                            <a href="/Document_Management_System/documents/index.php" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const walkInCheckbox = document.getElementById('is_walk_in');
    const walkInDetails = document.getElementById('walk_in_details');
    const walkInName = document.getElementById('walk_in_name');
    const form = document.getElementById('document-type-form');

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
});
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>

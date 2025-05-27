<?php
// Company edit form
$pageTitle = 'Edit Company - Document Management System';

ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit Company: <?= htmlspecialchars($company['name']) ?></h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="/Document_Management_System/companies/view.php?id=<?= $company['id'] ?>" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Company
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-building me-1"></i>
        Company Information
    </div>
    <div class="card-body">
        <form action="/Document_Management_System/companies/edit.php?id=<?= $company['id'] ?>" method="post" enctype="multipart/form-data">
            <!-- Company Name and Email -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Company Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($company['name']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($company['email'] ?? '') ?>" required>
                </div>
            </div>
            
            <!-- Phone and Website -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($company['phone'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label for="website" class="form-label">Website</label>
                    <input type="url" class="form-control" id="website" name="website" value="<?= htmlspecialchars($company['website'] ?? '') ?>">
                </div>
            </div>
            
            <!-- Company Logo -->
            <div class="row mb-3">
                <div class="col-md-12">
                    <label for="logo" class="form-label">Company Logo</label>
                    <div class="logo-container mb-2" id="logo-container" onclick="document.getElementById('logo').click()" style="cursor: pointer; border: 2px dashed #ccc; border-radius: 5px; height: 150px; display: flex; align-items: center; justify-content: center;">
                        <?php if (!empty($company['logo'])): ?>
                            <img id="logo-preview" src="/Document_Management_System/uploads/companies/<?= htmlspecialchars($company['logo']) ?>" class="img-fluid" style="max-height: 146px; max-width: 100%; object-fit: contain;" alt="Company Logo">
                            <div class="placeholder" id="logo-placeholder" style="display: none;">
                                <div class="text-muted"><i class="fas fa-plus me-2"></i>Change Company Logo</div>
                            </div>
                        <?php else: ?>
                            <div class="placeholder" id="logo-placeholder">
                                <div class="text-muted"><i class="fas fa-plus me-2"></i>Add Company Logo</div>
                            </div>
                            <img id="logo-preview" class="img-fluid" style="max-height: 146px; max-width: 100%; object-fit: contain; display: none;" alt="Company Logo">
                        <?php endif; ?>
                    </div>
                    <input type="file" id="logo" name="logo" accept="image/*" class="d-none" onchange="previewLogo(event)">
                    <small class="text-muted">Upload a company logo (PNG, JPG, or GIF). This logo will appear on documents.</small>
                    <?php if (!empty($company['logo'])): ?>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" id="remove_logo" name="remove_logo" value="1">
                            <label class="form-check-label" for="remove_logo">Remove current logo</label>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Address -->
            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea class="form-control" id="address" name="address" rows="3"><?= htmlspecialchars($company['address'] ?? '') ?></textarea>
            </div>
            
            <!-- Tax Number and Logo -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tax_number" class="form-label">Tax Number</label>
                    <input type="text" class="form-control" id="tax_number" name="tax_number" value="<?= htmlspecialchars($company['tax_number'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label for="logo" class="form-label">Company Logo</label>
                    <?php if (!empty($company['logo'])): ?>
                        <div class="mb-2">
                            <img src="/Document_Management_System/uploads/companies/<?= $company['logo'] ?>" alt="Current Logo" class="img-thumbnail" style="max-height: 100px;">
                        </div>
                    <?php endif; ?>
                    <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                    <small class="form-text text-muted">Leave blank to keep current logo</small>
                </div>
            </div>
            
            <!-- Submit Button -->
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Company
                </button>
                <a href="/Document_Management_System/companies/view.php?id=<?= $company['id'] ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<!-- JavaScript for Logo Preview -->
<script>
function previewLogo(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('logo-preview');
            const placeholder = document.getElementById('logo-placeholder');
            preview.src = e.target.result;
            preview.style.display = 'block';
            placeholder.style.display = 'none';
        }
        reader.readAsDataURL(file);
    }
}
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>

<?php
// Delivery Note Creation Form Template
// This template is specifically for creating new delivery notes
// It provides a full-featured form with all fields editable

// Start output buffering to capture the form content
ob_start();
?>

<div class="container py-4">
  <form method="post" action="/Document_Management_System/documents/create.php" class="needs-validation" enctype="multipart/form-data" novalidate>
    <!-- Hidden Fields -->
    <input type="hidden" name="document_type" value="delivery_note">
    <input type="hidden" name="document_type_id" value="4">
    <input type="hidden" name="to_type" value="client">
    <input type="hidden" name="title" value="Delivery Note">
    <input type="hidden" name="create_document" value="1">
    <div class="document-editor">
      <div class="row mb-4">
        <div class="col-md-5">
          <div class="logo-container <?= !empty($company['logo']) ? 'has-logo' : '' ?>" id="logo-container" onclick="document.getElementById('logo-upload').click()" style="padding-left: 0; margin-left: 0; <?= !empty($company['logo']) ? 'border: none; background-color: transparent;' : '' ?>">
            <?php if (!empty($company['logo'])): ?>
            <img id="logo-preview" src="/Document_Management_System/uploads/companies/<?= htmlspecialchars($company['logo']) ?>" class="img-fluid" style="max-height: 120px; max-width: 100%; object-fit: contain; display: block;" alt="Company Logo">
            <div class="placeholder" id="logo-placeholder" style="display: none;">
              <div class="text-muted"><i class="fas fa-plus me-2"></i>Add Your Logo</div>
            </div>
            <?php else: ?>
            <div class="placeholder" id="logo-placeholder">
              <div class="text-muted"><i class="fas fa-plus me-2"></i>Add Your Logo</div>
            </div>
            <img id="logo-preview" class="img-fluid" style="max-height: 120px; max-width: 100%; object-fit: contain; display: none;" alt="Your Logo">
            <?php endif; ?>
            <input type="file" id="logo-upload" name="company_logo" accept="image/*" style="display: none;">
          </div>
          
          <div class="company-info mt-3">
            <h5 class="mb-3">From</h5>
            <div class="mb-3">
              <input type="text" class="form-control form-control-lg border-0 p-0 fw-bold" name="company_name" value="<?= htmlspecialchars($company['name'] ?? '') ?>" placeholder="Your Company Name" required>
              <div class="invalid-feedback">Please enter your company name</div>
            </div>
            <div class="mb-2">
              <textarea class="form-control border-0 p-0" name="company_address" rows="3" placeholder="Your Address"><?= htmlspecialchars($company['address'] ?? '') ?></textarea>
            </div>
            <div class="row g-2 mb-2">
              <div class="col">
                <input type="text" class="form-control border-0 p-0" name="company_city" value="<?= htmlspecialchars($company['city'] ?? '') ?>" placeholder="City">
              </div>
              <div class="col">
                <input type="text" class="form-control border-0 p-0" name="company_postal_code" value="<?= htmlspecialchars($company['postal_code'] ?? '') ?>" placeholder="Postal Code">
              </div>
            </div>
            <div class="mb-2">
              <input type="text" class="form-control border-0 p-0" name="company_country" value="<?= htmlspecialchars($company['country'] ?? '') ?>" placeholder="Country">
            </div>
            <div class="row g-2 mb-2">
              <div class="col">
                <div class="input-group">
                  <span class="input-group-text border-0 bg-transparent p-0 pe-2"><i class="fas fa-phone text-muted"></i></span>
                  <input type="tel" class="form-control border-0 p-0" name="company_phone" value="<?= htmlspecialchars($company['phone'] ?? '') ?>" placeholder="Phone">
                </div>
              </div>
              <div class="col">
                <div class="input-group">
                  <span class="input-group-text border-0 bg-transparent p-0 pe-2"><i class="fas fa-envelope text-muted"></i></span>
                  <input type="email" class="form-control border-0 p-0" name="company_email" value="<?= htmlspecialchars($company['email'] ?? '') ?>" placeholder="Email">
                </div>
              </div>
            </div>
            <div class="mb-2">
              <div class="input-group">
                <span class="input-group-text border-0 bg-transparent p-0 pe-2"><i class="fas fa-globe text-muted"></i></span>
                <input type="url" class="form-control border-0 p-0" name="company_website" value="<?= htmlspecialchars($company['website'] ?? '') ?>" placeholder="Website">
              </div>
            </div>
          </div>
        </div>
        
        <div class="col-md-7">
          <div class="document-header text-md-end">
            <h1 class="display-4 mb-0 fw-bold text-primary">DELIVERY NOTE</h1>
            <div class="row justify-content-md-end mt-4">
              <div class="col-md-8">
                <div class="row g-3">
                  <div class="col-sm-6">
                    <label for="document_number" class="form-label text-muted">Delivery Note #</label>
                    <input type="text" class="form-control" id="document_number" name="document_number" value="<?= htmlspecialchars($documentNumber ?? '') ?>" required>
                    <div class="invalid-feedback">Please enter a delivery note number</div>
                  </div>
                  <div class="col-sm-6">
                    <label for="issue_date" class="form-label text-muted">Date</label>
                    <input type="date" class="form-control" id="issue_date" name="issue_date" value="<?= htmlspecialchars($documentDate ?? date('Y-m-d')) ?>" required>
                    <div class="invalid-feedback">Please select a date</div>
                  </div>
                  <div class="col-sm-6">
                    <label for="reference_number" class="form-label text-muted">Reference #</label>
                    <input type="text" class="form-control" id="reference_number" name="reference_number" placeholder="Optional">
                  </div>
                  <div class="col-sm-6">
                    <label for="delivery_date" class="form-label text-muted">Delivery Date</label>
                    <input type="date" class="form-control" id="delivery_date" name="delivery_date" value="<?= htmlspecialchars(date('Y-m-d')) ?>">
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <div class="client-info mt-4">
            <h5 class="mb-3 text-md-end">To</h5>
            <div class="border rounded p-3">
              <div class="mb-3">
                <label for="client_id" class="form-label">Client</label>
                <select class="form-select" id="client_id" name="client_id" required>
                  <option value="">Select a client...</option>
                  <?php if (isset($clients) && is_array($clients)): ?>
                    <?php foreach ($clients as $client): ?>
                      <option value="<?= htmlspecialchars($client['id']) ?>"><?= htmlspecialchars($client['name']) ?></option>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </select>
                <div class="invalid-feedback">Please select a client</div>
              </div>
              <div class="mb-3">
                <label for="client_name" class="form-label">Client Name</label>
                <input type="text" class="form-control" id="client_name" name="client_name" placeholder="Client name will appear here" readonly>
              </div>
              <div class="mb-3">
                <label for="client_address" class="form-label">Address</label>
                <textarea class="form-control" id="client_address" name="client_address" rows="3" placeholder="Client address will appear here" readonly></textarea>
              </div>
              <div class="row g-3">
                <div class="col-md-6">
                  <label for="client_email" class="form-label">Email</label>
                  <input type="email" class="form-control" id="client_email" name="client_email" placeholder="Client email will appear here" readonly>
                </div>
                <div class="col-md-6">
                  <label for="client_phone" class="form-label">Phone</label>
                  <input type="tel" class="form-control" id="client_phone" name="client_phone" placeholder="Client phone will appear here" readonly>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <div class="row mb-4">
        <div class="col-12">
          <div class="items-table-container border rounded p-3">
            <h5 class="mb-3">Items</h5>
            <div class="table-responsive">
              <table class="table table-borderless" id="items-table">
                <thead>
                  <tr class="border-bottom">
                    <th style="width: 5%;">#</th>
                    <th style="width: 35%;">Description</th>
                    <th style="width: 15%;">Quantity</th>
                    <th style="width: 15%;">Unit</th>
                    <th style="width: 25%;">Notes</th>
                    <th style="width: 5%;"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr class="item-row">
                    <td>1</td>
                    <td>
                      <input type="text" class="form-control item-description" name="items[0][description]" placeholder="Item description" required>
                      <div class="invalid-feedback">Please enter an item description</div>
                    </td>
                    <td>
                      <input type="number" class="form-control item-quantity" name="items[0][quantity]" min="1" value="1" required>
                      <div class="invalid-feedback">Please enter a quantity</div>
                    </td>
                    <td>
                      <input type="text" class="form-control item-unit" name="items[0][unit]" placeholder="Unit (e.g., pcs)">
                    </td>
                    <td>
                      <input type="text" class="form-control item-notes" name="items[0][notes]" placeholder="Additional notes">
                    </td>
                    <td>
                      <button type="button" class="btn btn-sm btn-outline-danger remove-item" title="Remove Item"><i class="fas fa-times"></i></button>
                    </td>
                  </tr>
                </tbody>
                <tfoot>
                  <tr>
                    <td colspan="6">
                      <button type="button" class="btn btn-sm btn-outline-primary" id="add-item">
                        <i class="fas fa-plus me-1"></i> Add Item
                      </button>
                    </td>
                  </tr>
                </tfoot>
              </table>
            </div>
          </div>
        </div>
      </div>
      
      <div class="row mb-4">
        <div class="col-md-6">
          <div class="mb-3">
            <label for="notes" class="form-label">Notes</label>
            <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Additional notes to the client"></textarea>
          </div>
          <div class="mb-3">
            <label for="terms_conditions" class="form-label">Terms & Conditions</label>
            <textarea class="form-control" id="terms_conditions" name="terms_conditions" rows="3" placeholder="Terms and conditions"><?= htmlspecialchars($company['default_terms'] ?? '') ?></textarea>
          </div>
        </div>
        <div class="col-md-6">
          <div class="delivery-info border rounded p-3 mb-3">
            <h5 class="mb-3">Delivery Information</h5>
            <div class="mb-3">
              <label for="delivery_method" class="form-label">Delivery Method</label>
              <input type="text" class="form-control" id="delivery_method" name="delivery_method" placeholder="e.g., Courier, Pickup, etc.">
            </div>
            <div class="mb-3">
              <label for="tracking_number" class="form-label">Tracking Number</label>
              <input type="text" class="form-control" id="tracking_number" name="tracking_number" placeholder="Optional">
            </div>
            <div class="mb-3">
              <label for="shipping_address" class="form-label">Shipping Address</label>
              <textarea class="form-control" id="shipping_address" name="shipping_address" rows="3" placeholder="If different from client address"></textarea>
            </div>
          </div>
        </div>
      </div>
      
      <div class="row">
        <div class="col-12 text-end">
          <button type="button" class="btn btn-outline-secondary me-2" onclick="window.history.back()">Cancel</button>
          <button type="submit" class="btn btn-primary">Create Delivery Note</button>
        </div>
      </div>
    </div>
  </form>
</div>

<script>
  // Client selection handling
  document.getElementById('client_id').addEventListener('change', function() {
    const clientId = this.value;
    if (!clientId) {
      document.getElementById('client_name').value = '';
      document.getElementById('client_address').value = '';
      document.getElementById('client_email').value = '';
      document.getElementById('client_phone').value = '';
      return;
    }
    
    // In a real application, you would fetch client details via AJAX
    // For this template, we'll simulate it with client data from PHP
    <?php if (isset($clients) && is_array($clients)): ?>
    const clients = <?= json_encode($clients) ?>;
    const selectedClient = clients.find(client => client.id == clientId);
    
    if (selectedClient) {
      document.getElementById('client_name').value = selectedClient.name || '';
      document.getElementById('client_address').value = [
        selectedClient.address || '',
        selectedClient.city || '',
        selectedClient.postal_code || '',
        selectedClient.country || ''
      ].filter(Boolean).join(', ');
      document.getElementById('client_email').value = selectedClient.email || '';
      document.getElementById('client_phone').value = selectedClient.phone || '';
      
      // If shipping address is empty, populate it with client address
      const shippingAddress = document.getElementById('shipping_address');
      if (!shippingAddress.value) {
        shippingAddress.value = document.getElementById('client_address').value;
      }
    }
    <?php endif; ?>
  });
  
  // Add item row
  document.getElementById('add-item').addEventListener('click', function() {
    const itemsTable = document.getElementById('items-table').getElementsByTagName('tbody')[0];
    const itemCount = itemsTable.getElementsByClassName('item-row').length;
    const newRow = document.createElement('tr');
    newRow.className = 'item-row';
    
    newRow.innerHTML = `
      <td>${itemCount + 1}</td>
      <td>
        <input type="text" class="form-control item-description" name="items[${itemCount}][description]" placeholder="Item description" required>
        <div class="invalid-feedback">Please enter an item description</div>
      </td>
      <td>
        <input type="number" class="form-control item-quantity" name="items[${itemCount}][quantity]" min="1" value="1" required>
        <div class="invalid-feedback">Please enter a quantity</div>
      </td>
      <td>
        <input type="text" class="form-control item-unit" name="items[${itemCount}][unit]" placeholder="Unit (e.g., pcs)">
      </td>
      <td>
        <input type="text" class="form-control item-notes" name="items[${itemCount}][notes]" placeholder="Additional notes">
      </td>
      <td>
        <button type="button" class="btn btn-sm btn-outline-danger remove-item" title="Remove Item"><i class="fas fa-times"></i></button>
      </td>
    `;
    
    itemsTable.appendChild(newRow);
    
    // Add event listener to the new remove button
    newRow.querySelector('.remove-item').addEventListener('click', function() {
      removeItem(this);
    });
  });
  
  // Remove item row
  function removeItem(button) {
    const row = button.closest('tr');
    if (document.getElementsByClassName('item-row').length > 1) {
      row.remove();
      renumberItems();
    }
  }
  
  // Add event listeners to existing remove buttons
  document.querySelectorAll('.remove-item').forEach(button => {
    button.addEventListener('click', function() {
      removeItem(this);
    });
  });
  
  // Renumber items after removal
  function renumberItems() {
    const rows = document.getElementsByClassName('item-row');
    for (let i = 0; i < rows.length; i++) {
      rows[i].cells[0].textContent = i + 1;
      
      // Update the name attributes to maintain sequential indices
      const inputs = rows[i].querySelectorAll('input');
      inputs.forEach(input => {
        const name = input.getAttribute('name');
        if (name) {
          input.setAttribute('name', name.replace(/items\[\d+\]/, `items[${i}]`));
        }
      });
    }
  }
  
  // Form validation
  (function() {
    'use strict';
    
    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    const forms = document.querySelectorAll('.needs-validation');
    
    // Loop over them and prevent submission
    Array.from(forms).forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }
        
        form.classList.add('was-validated');
      }, false);
    });
  })();
  
  // Logo upload preview
  document.getElementById('logo-upload').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        const img = new Image();
        img.onload = function() {
          const logoPreview = document.getElementById('logo-preview');
          const logoPlaceholder = document.getElementById('logo-placeholder');
          const logoContainer = document.getElementById('logo-container');
          
          logoPreview.src = e.target.result;
          logoPreview.style.display = 'block';
          logoPlaceholder.style.display = 'none';
          logoContainer.classList.add('has-logo');
          logoContainer.style.border = 'none';
          logoContainer.style.backgroundColor = 'transparent';
          
          // Save to localStorage for persistence across page loads
          try {
            localStorage.setItem('tempLogo', e.target.result);
          } catch (e) {
            console.warn('Could not save logo to localStorage:', e);
          }
        };
        img.src = e.target.result;
      };
      reader.readAsDataURL(file);
    }
  }
</script>

<?php
// Get the form content
$content = ob_get_clean();

// Set the page title
$pageTitle = 'Create Delivery Note';

// Define extra styles for the form
$extraStyles = <<<EOT
<link href="/Document_Management_System/assets/css/document-create_form.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
EOT;

// Include the main layout with header and sidebar
require_once __DIR__ . '/../../layouts/main.php';
?>

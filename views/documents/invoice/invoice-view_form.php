<?php
// Invoice View Form Template
// This template is specifically for viewing invoices in read-only mode
// All form elements are disabled and the form doesn't submit

// Force view mode
$isViewMode = true;
$isEditMode = false;
?>
<!-- Include Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

<style>
  .invoice-editor {
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    padding: 2rem;
    margin-bottom: 2rem;
  }
  
  .logo-container {
    border: 2px dashed #dee2e6;
    border-radius: 8px;
    padding: 1rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
    background-color: #f8f9fa;
    height: 150px;
    width: 150px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
  }
  
  .logo-container:hover {
    background-color: #e9ecef;
  }
  
  .invoice-title {
    font-size: 2rem;
    font-weight: 700;
    text-transform: uppercase;
    color: #343a40;
    margin-bottom: 0.5rem;
    text-align: right;
  }
  
  .invoice-number {
    margin-top: 0.5rem;
  }
  
  .theme-label {
    font-weight: 600;
    color: #495057;
  }
  
  .theme-label.bordered {
    border-bottom: 1px solid #dee2e6;
    padding-bottom: 0.5rem;
    margin-bottom: 0.5rem;
  }
  
  .input-label {
    background-color: transparent;
    border: none;
    border-bottom: 1px solid #ced4da;
    border-radius: 0;
    padding-left: 0;
    font-weight: 600;
  }
  
  .input-label:focus {
    box-shadow: none;
    border-color: #6c757d;
  }
  
  .addon-input {
    display: flex;
    align-items: center;
    margin-bottom: 0.75rem;
  }
  
  .addon-input .input-label {
    width: 40%;
    min-width: 120px;
  }
  
  .addon-input .input-group-addon {
    width: 60%;
  }
  
  .items-table-header {
    background-color: #343a40;
    color: white;
    padding: 0.75rem;
    border-radius: 4px;
  }
  
  .items-table {
    margin-top: 0.5rem;
    margin-bottom: 1rem;
  }
  
  .line-item {
    padding: 0.5rem 0;
    border-bottom: 1px solid #e9ecef;
  }
  
  .logo-preview {
    max-height: 100%;
    max-width: 100%;
    display: none;
  }
  
  .client-suggestion {
    cursor: pointer;
    padding: 8px 12px;
  }
  
  .client-suggestion:hover, .client-suggestion.active {
    background-color: #f0f0f0;
  }
  
  .highlight {
    font-weight: bold;
    color: #0d6efd;
  }
  
  .bg-dark-navy {
    background-color: #102C54 !important;
  }
  
  /* Consistent width for totals section fields */
  .totals-field {
    min-width: 170px;
    width: auto;
    max-width: none;
  }
  

  
  /* Container for totals fields to control growth direction */
  .totals-field-container {
    display: flex;
    justify-content: flex-end;
    width: auto;
    max-width: none;
  }
  
  /* Make the totals section fields align properly */
  .totals-table {
    width: 100%;
  }
  
  .totals-table td:first-child {
    width: 40%;
    text-align: left;
    padding: 8px 0;
  }
  
  .totals-table td:last-child {
    width: 60%;
    text-align: right;
  }
  
  /* Make the totals section grow dynamically */
  .dynamic-totals {
    width: auto !important;
    flex: 0 0 auto !important;
    max-width: none !important;
  }
  
  /* Make the notes section shrink to accommodate */
  .dynamic-notes {
    flex: 1 1 auto !important;
    min-width: 0 !important;
  }
</style>

<div class="container py-4">
  <!-- View-only form - no submission -->
  <div class="view-only-form">
    <div class="invoice-editor">
      <div class="row mb-4">
        <div class="col-md-5">
          <div class="logo-container" id="logo-container" onclick="document.getElementById('logo-upload').click()" style="padding-left: 0; margin-left: 0;">
            <div class="placeholder" id="logo-placeholder">
              <div class="text-muted"><i class="fas fa-plus me-2"></i>Add Your Logo</div>
            </div>
            <img id="logo-preview" class="img-fluid" style="max-height: 480px; max-width: 100%; object-fit: contain; display: none;" alt="Your Logo">
            <input type="file" id="logo-upload" name="logo" accept="image/*" class="d-none" onchange="previewLogo(event)">
          </div>
        </div>
        <div class="col-md-2"></div><!-- Spacer column -->
        <div class="col-md-5">
          <div class="text-end">
            <h1 class="invoice-title">Invoice</h1>
            <div class="invoice-number d-flex justify-content-end mt-2">
              <div class="input-group" style="max-width: 180px;">
                <span class="input-group-text">#</span>
                <?php
                // Get the next document number in the format INV-YYMMDD-XXX
                require_once __DIR__ . '/../../models/Document.php';
                $document = new Document();
                $nextDocNumber = $document->getNextDocumentNumber('INV');
                ?>
                <input class="form-control text-end" type="text" name="document_number" value="<?= $nextDocNumber ?>" id="document_number">
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row mt-5">
        <!-- From section - Aligned with Line Item header -->
        <div class="col-md-6">
          <div class="card mb-2 border-0 shadow-sm" style="margin-left: 0; border-radius: 5px;">
            <div class="card-body" style="padding-left: 0;">
              <h6 class="text-muted mb-1">FROM</h6>
              <textarea class="form-control" rows="1" placeholder="Your company information" name="from_details"><?= htmlspecialchars($company['name'] ?? 'Company Name') ?> </textarea>
              <input type="hidden" id="company_name" value="<?= htmlspecialchars($company['name'] ?? '') ?>" readonly>
            </div>
          </div>

          <div class="row mt-1 g-1">
            <!-- Bill To section - Aligned with Line Item header -->
            <div class="col-6">
              <div class="card mb-2 border-0 shadow-sm" style="margin-left: 0; border-radius: 5px;">
                <div class="card-body py-1 px-1">
                  <input type="text" class="input-label form-control border-0 px-0" value="Bill To:" name="to_title">
                  <div class="position-relative">
                    <input type="text" class="form-control" placeholder="Billing Info" name="to_details" id="client_search" autocomplete="off" required>
                    <div id="client_dropdown" class="position-absolute w-100 shadow-sm" style="display: none; z-index: 1000; max-height: 200px; overflow-y: auto; background: white; border-radius: 5px;"></div>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Ship To section -->
            <div class="col-6">
              <div class="card mb-2 border-0 shadow-sm" style="max-width: 220px;">
                <div class="card-body py-1 px-2">
                  <input type="text" class="input-label form-control border-0 px-0" value="Ship To:" name="ship_to_title">
                  <textarea class="form-control" rows="1" placeholder="Shipping info (optional)" name="ship_to_details"></textarea>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Spacer column -->
        <div class="col-md-1"></div>

        <!-- Invoice Details section -->
        <div class="col-md-5">
          <div class="card border-0 shadow-sm">
            <div class="card-body">
                            
              <!-- Date -->
              <div class="mb-3">
                <div class="input-group justify-content-end">
                  <span class="input-group-text bg-light border-0 text-end" style="width: 120px; margin-right: 5px;">Date</span>
                  <input class="form-control" type="date" name="issue_date" value="<?= date('Y-m-d') ?>" id="issue_date" style="max-width: 180px; border-radius: 5px;">
                </div>
              </div>

              <!-- Payment Terms -->
              <div class="mb-3">
                <div class="input-group justify-content-end">
                  <span class="input-group-text bg-light border-0 text-end" style="width: 120px; margin-right: 7px;">Payment Terms</span>
                  <input class="form-control" type="text" name="payment_terms" value=" " style="max-width: 180px; border-radius: 5px;">
                </div>
              </div>

              <!-- Due Date -->
              <div class="mb-3">
                <div class="input-group justify-content-end">
                  <span class="input-group-text bg-light border-0 text-end" style="width: 120px; margin-right: 5px;">Due Date</span>
                  <input class="form-control" type="date" name="due_date" value="<?= date('Y-m-d', strtotime('+30 days')) ?>" id="due_date" style="max-width: 180px; border-radius: 5px;">
                </div>
              </div>

              <!-- PO Number -->
              <div class="mb-3">
                <div class="input-group justify-content-end">
                  <span class="input-group-text bg-light border-0 text-end" style="width: 120px; margin-right: 5px;">P.O Number</span>
                  <input class="form-control" type="text" name="po_number" id="po_number" placeholder=" " style="max-width: 180px; border-radius: 5px;">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    
    <!-- Hidden fields that controller requires -->
    <input type="hidden" id="description" name="description" value="Invoice" readonly>
  </div>
        
  <!-- Client Selection (Hidden but required) -->
  <div class="d-none">
    <select id="client_id" name="client_id" class="form-select" required>
      <option value="">-- Select Client --</option>
      <?php foreach ($clients as $client): ?>
        <option value="<?= $client['id'] ?>"><?= htmlspecialchars($client['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
        
  <!-- Line Items -->
  <div class="card border-0 shadow-sm mt-4 mb-4">
    <div class="card-body">
      <!-- Line Items Header -->
      <div class="row mb-3 pb-2 bg-dark-navy text-white" style="background-color: #102C54; border-radius: 5px; padding-top: 10px;">
        <div class="col text-white">
          <input type="text" class="form-control-plaintext fw-bold text-white" value="Item" name="item_header" style="background-color: transparent;">
        </div>
        <div class="col-auto text-center" style="min-width: 60px;">
          <input type="text" class="form-control-plaintext fw-bold text-white text-center" value="Qty" name="quantity_header" style="background-color: transparent;">
        </div>
        <div class="col-auto text-center item-rate-header" style="min-width: 100px;">
          <input type="text" class="form-control-plaintext fw-bold text-white text-center" value="Rate" name="unit_cost_header" style="background-color: transparent;">
        </div>
        <div class="col-auto text-center item-amount-header" style="min-width: 100px;">
          <input type="text" class="form-control-plaintext fw-bold text-white text-center" value="Amount" name="amount_header" style="background-color: transparent;">
        </div>
        <!-- Action column (no header) -->
        <div class="col-auto" style="width: 28px;"></div>
      </div>
      
      <!-- Line Items Container -->
      <div id="items-container" class="mb-3">
        <!-- Items will be added here dynamically -->
        <div class="text-center py-4 text-muted" id="empty-line-item">
          <i class="fas fa-info-circle me-2"></i>No items added yet. Click the 'Add Line Item' button to add your first item.
        </div>
      </div>
      
      <!-- Add Line Item Button -->
      <div class="text-start mt-3">
        <button type="button" class="btn btn-outline-primary" id="add-line-item">
          <i class="fas fa-plus me-2"></i>Add Line Item
        </button>
      </div>
    </div>
  </div>
        
  <!-- Totals and Notes Section -->
  <div class="row mt-4">
    <!-- Notes and Terms Section -->
    <div class="col-md-7">
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
          <!-- Notes -->
          <div class="mb-4">
            <label class="form-label fw-bold">Notes</label>
            <textarea class="form-control w-110" placeholder="Notes - any relevant information not already covered." name="notes" id="notes" rows="2" style="min-width: 100%;"></textarea>
          </div>
          
          <!-- Terms -->
          <div>
            <label class="form-label fw-bold">Terms</label>
            <textarea class="form-control w-110" placeholder="Terms and conditions - late fees, payment methods, delivery schedule, etc." name="terms_conditions" id="terms_conditions" rows="2" style="min-width: 105%;"></textarea>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Spacer column -->
    <div class="col-md-1"></div>
    
    <!-- Totals Section -->
    <div class="col-md-4">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <table class="totals-table">
            <tr>
              <td>Subtotal:</td>
              <td><input type="text" class="form-control text-end totals-field" id="subtotal" name="subtotal" value="KES 0.00" readonly></td>
            </tr>
            <tr id="discount-row" style="display: none;">
              <td>Discount:</td>
              <td>
                <div class="input-group">
                  <input type="number" class="form-control text-end totals-field mt-2" step="0.01" id="discount_rate" name="discount_rate" value="0">
                  <span class="input-group-text discount-type mt-2" id="discount-type-toggle" style="cursor: pointer; border-top-right-radius: 5px; border-bottom-right-radius: 5px;">%</span>
                  <input type="hidden" id="discount_type" name="discount_type" value="percentage">
                </div>
              </td>
            </tr>
            <tr id="tax-row" style="display: none;">
              <td>Tax Rate:</td>
              <td>
                <div class="input-group">
                  <input type="number" class="form-control text-end totals-field mt-2" step="0.01" id="tax_rate" name="tax_rate" value="16">
                  <span class="input-group-text tax-type mt-2" id="tax-type-toggle" style="cursor: pointer; border-top-right-radius: 5px; border-bottom-right-radius: 5px;">%</span>
                  <input type="hidden" id="tax_type" name="tax_type" value="percentage">
                </div>
              </td>
            </tr>
            <tr id="shipping-row" style="display: none;">
              <td>Shipping:</td>
              <td><input type="text" class="form-control text-end totals-field mt-2" id="shipping_amount" name="shipping_amount" value="KES 0.00"></td>
            </tr>
            <tr>
              <td colspan="2">
                <div class="d-flex justify-content-between mt-2 mb-2">
                  <button type="button" class="btn btn-sm btn-outline-secondary" id="add-discount">
                    <i class="fas fa-tag me-1"></i> Discount
                  </button>
                  <button type="button" class="btn btn-sm btn-outline-secondary" id="add-tax">
                    <i class="fas fa-percent me-1"></i> Tax
                  </button>
                  <button type="button" class="btn btn-sm btn-outline-secondary" id="add-shipping">
                    <i class="fas fa-truck me-1"></i> Shipping
                  </button>
                </div>
              </td>
            </tr>
            <tr>
              <td colspan="2"><hr></td>
            </tr>
            <tr>
              <td><strong>Total:</strong></td>
              <td><input type="text" class="form-control text-end fw-bold totals-field" id="total_amount" name="total_amount" value="KES 0.00" readonly></td>
            </tr>
            <tr>
              <td>Amount Paid:</td>
              <td><input type="text" class="form-control text-end totals-field mt-2" id="amount_paid" name="amount_paid" value="KES 0.00"></td>
            </tr>
            <tr>
              <td colspan="2"><hr></td>
            </tr>
            <tr>
              <td><strong>Balance Due:</strong></td>
              <td><input type="text" class="form-control text-end fw-bold totals-field" id="balance_due" name="balance_due" value="KES 0.00" readonly></td>
            </tr>
          </table>
        </div>
      </div>
    </div>
  </div>
        
  <!-- Hidden fields -->
  <input type="hidden" id="document_type_id" name="document_type_id" value="3"> <!-- Invoice type -->
  <input type="hidden" id="status" name="status" value="draft">
  <input type="hidden" id="title" name="title" value="Invoice">
  
  <!-- Hidden default line item to ensure form always has at least one item -->
  <div id="default-line-item" class="d-none">
    <input type="hidden" name="item_description[]" value="Default Item">
    <input type="hidden" name="item_quantity[]" value="1">
    <input type="hidden" name="item_unit_price[]" value="0">
    <input type="hidden" name="item_tax_rate[]" value="16">
    <input type="hidden" name="item_discount_rate[]" value="0">
  </div>
  
  <!-- Submit Button -->
  <div class="d-flex justify-content-end mt-4 mb-3">
    <button type="submit" class="btn btn-primary btn-lg">
      <i class="fas fa-save me-2"></i> Create Invoice
    </button>
  </div>
  

  </div> <!-- End of view-only-form -->
</div>

<style>
  /* View-only mode styles */
  .view-only-form input, 
  .view-only-form textarea, 
  .view-only-form select {
    background-color: #f8f9fa;
    pointer-events: none;
    border-color: transparent;
  }
  
  .view-only-form .btn-add-line-item,
  .view-only-form .btn-remove-line-item,
  .view-only-form #logo-container {
    display: none;
  }
  
  .view-only-form .invoice-editor {
    box-shadow: none;
    border: 1px solid #e9ecef;
  }
</style>

<!-- Line Item Template (Hidden) -->
<template id="line-item-template">
  <div class="line-item row mb-3 py-2 border-bottom">
    <div class="col">
      <textarea name="item_description[]" class="form-control" placeholder="Item description" rows="1" style="resize: none; overflow: hidden;" required></textarea>
      <!-- Hidden fields for tax and discount rates -->
      <input type="hidden" name="item_tax_rate[]" value="16" class="item-tax-rate">
      <input type="hidden" name="item_discount_rate[]" value="0" class="item-discount-rate">
    </div>
    <div class="col-auto">
      <input type="text" name="item_quantity[]" class="form-control text-center item-quantity" value="1" style="min-width: 60px; width: auto; padding-left: 10px; padding-right: 10px;" required>
    </div>
    <div class="col-auto">
      <input type="text" name="item_unit_price[]" class="form-control text-end item-price" value="KES 0.00" style="min-width: 100px; width: auto; padding-left: 12px; padding-right: 12px;" required>
    </div>
    <div class="col-auto">
      <input type="text" name="item_amount[]" class="form-control text-end item-total" value="KES 0.00" style="min-width: 100px; width: auto; padding-left: 12px; padding-right: 12px;" readonly>
    </div>
    <div class="col-auto ps-0">
      <button type="button" class="btn btn-sm btn-outline-danger remove-line-item p-1" style="visibility: hidden; width: 28px; height: 28px;">
        <i class="fas fa-times"></i>
      </button>
    </div>
  </div>
</template>

<script>
  // Function to update header widths based on input fields
  function updateHeaderWidths() {
    // Get all line items
    const lineItems = document.querySelectorAll('.line-item');
    if (lineItems.length === 0) return;
    
    // Use the first line item as reference
    const firstItem = lineItems[0];
    
    // Get column elements from the first line item
    const itemCol = firstItem.querySelector('.col');
    const qtyCol = firstItem.querySelector('.item-quantity').closest('.col-auto');
    const rateCol = firstItem.querySelector('.item-price').closest('.col-auto');
    const amountCol = firstItem.querySelector('.item-total').closest('.col-auto');
    const actionCol = firstItem.querySelector('.remove-line-item').closest('.col-auto');
    
    // Get header columns
    const itemHeader = document.querySelector('[name="item_header"]').closest('.col');
    const qtyHeader = document.querySelector('[name="quantity_header"]').closest('.col-auto');
    const rateHeader = document.querySelector('.item-rate-header');
    const amountHeader = document.querySelector('.item-amount-header');
    const actionHeader = document.querySelector('.row.mb-3.pb-2.bg-dark-navy').lastElementChild;
    
    // Update header widths and positions to match input fields
    if (qtyCol && qtyHeader) {
      qtyHeader.style.width = qtyCol.offsetWidth + 'px';
      qtyHeader.style.minWidth = qtyCol.offsetWidth + 'px';
      qtyHeader.style.maxWidth = qtyCol.offsetWidth + 'px';
    }
    
    if (rateCol && rateHeader) {
      rateHeader.style.width = rateCol.offsetWidth + 'px';
      rateHeader.style.minWidth = rateCol.offsetWidth + 'px';
      rateHeader.style.maxWidth = rateCol.offsetWidth + 'px';
    }
    
    if (amountCol && amountHeader) {
      // Make sure Amount is at least as wide as Rate
      const minWidth = Math.max(rateCol.offsetWidth, amountCol.offsetWidth);
      amountHeader.style.width = minWidth + 'px';
      amountHeader.style.minWidth = minWidth + 'px';
      amountHeader.style.maxWidth = minWidth + 'px';
    }
    
    if (actionCol && actionHeader) {
      actionHeader.style.width = actionCol.offsetWidth + 'px';
      actionHeader.style.minWidth = actionCol.offsetWidth + 'px';
      actionHeader.style.maxWidth = actionCol.offsetWidth + 'px';
    }
  }
  
  // Logo preview function
  function previewLogo(event) {
    const file = event.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        const preview = document.getElementById('logo-preview');
        const placeholder = document.getElementById('logo-placeholder');
        const logoContainer = document.getElementById('logo-container');
        
        if (preview) {
          preview.src = e.target.result;
          preview.style.display = 'block'; // Show the image
          
          if (placeholder) {
            placeholder.style.display = 'none'; // Hide the placeholder
          }
          
          // Remove the border from the logo container
          if (logoContainer) {
            logoContainer.style.border = 'none';
            logoContainer.style.backgroundColor = 'transparent';
          }
          
          // Store logo in localStorage for persistence
          localStorage.setItem('invoiceLogoData', e.target.result);
        }
      };
      reader.readAsDataURL(file);
    }
  }
  
  document.addEventListener('DOMContentLoaded', function() {
    // Initialize the form
    // Initialize header widths after a short delay to ensure all elements are rendered
    setTimeout(updateHeaderWidths, 100);
    // Client search autocomplete functionality
    const clientSearch = document.getElementById('client_search');
    const clientDropdown = document.getElementById('client_dropdown');
    const clientSelect = document.getElementById('client_id');
    const clientMap = {};
    
    // Create a map of client names to their details
    if (clientSelect) {
      Array.from(clientSelect.options).forEach(option => {
        if (option.value) {
          clientMap[option.textContent.trim()] = {
            id: option.value,
            name: option.textContent.trim()
          };
        }
      });
    }
    
    // Function to filter and display client suggestions
    function updateClientSuggestions(searchText) {
      // Clear existing suggestions
      clientDropdown.innerHTML = '';
      
      if (searchText.length > 0) {
        // Filter clients based on search text
        const filteredClients = Object.keys(clientMap).filter(clientName => {
          return clientName.toLowerCase().includes(searchText.toLowerCase());
        });
        
        if (filteredClients.length > 0) {
          // Show the dropdown
          clientDropdown.style.display = 'block';
          
          // Add matching clients to dropdown with styling
          filteredClients.forEach(clientName => {
            const item = document.createElement('div');
            item.className = 'px-3 py-2 border-bottom client-suggestion';
            item.textContent = clientName;
            item.style.cursor = 'pointer';
            item.style.transition = 'background-color 0.2s';
            
            // Highlight the matching part
            const index = clientName.toLowerCase().indexOf(searchText.toLowerCase());
            if (index >= 0) {
              const before = clientName.substring(0, index);
              const match = clientName.substring(index, index + searchText.length);
              const after = clientName.substring(index + searchText.length);
              item.innerHTML = before + '<strong>' + match + '</strong>' + after;
            }
            
            // Hover effect
            item.addEventListener('mouseover', function() {
              this.style.backgroundColor = '#f8f9fa';
            });
            
            item.addEventListener('mouseout', function() {
              this.style.backgroundColor = 'white';
            });
            
            // Click event to select client
            item.addEventListener('click', function() {
              clientSearch.value = clientName;
              clientDropdown.style.display = 'none';
              
              // Update the client_id field
              const selectedClient = clientMap[clientName];
              if (selectedClient && clientSelect) {
                clientSelect.value = selectedClient.id;
              }
            });
            
            clientDropdown.appendChild(item);
          });
        } else {
          clientDropdown.style.display = 'none';
        }
      } else {
        clientDropdown.style.display = 'none';
      }
    }
    
    // Event listener for client search input
    if (clientSearch) {
      clientSearch.addEventListener('input', function() {
        updateClientSuggestions(this.value);
      });
      
      // Close dropdown when clicking outside
      document.addEventListener('click', function(e) {
        if (e.target !== clientSearch && e.target !== clientDropdown) {
          clientDropdown.style.display = 'none';
        }
      });
      
      // Handle keyboard navigation
      clientSearch.addEventListener('keydown', function(e) {
        const items = clientDropdown.querySelectorAll('.client-suggestion');
        const activeItem = clientDropdown.querySelector('.client-suggestion.active');
        let index = -1;
        
        if (activeItem) {
          index = Array.from(items).indexOf(activeItem);
        }
        
        // Down arrow
        if (e.key === 'ArrowDown') {
          e.preventDefault();
          if (index < items.length - 1) {
            if (activeItem) activeItem.classList.remove('active');
            items[index + 1].classList.add('active');
            items[index + 1].style.backgroundColor = '#e9ecef';
          }
        }
        
        // Up arrow
        if (e.key === 'ArrowUp') {
          e.preventDefault();
          if (index > 0) {
            if (activeItem) activeItem.classList.remove('active');
            items[index - 1].classList.add('active');
            items[index - 1].style.backgroundColor = '#e9ecef';
          }
        }
        
        // Enter key
        if (e.key === 'Enter' && activeItem) {
          e.preventDefault();
          clientSearch.value = activeItem.textContent.trim();
          clientDropdown.style.display = 'none';
          
          // Update the client_id field
          const selectedClient = clientMap[clientSearch.value];
          if (selectedClient && clientSelect) {
            clientSelect.value = selectedClient.id;
          }
        }
      });
    }
    
    // Check if we have a saved logo and restore it
    const savedLogo = localStorage.getItem('invoiceLogoData');
    if (savedLogo) {
      const preview = document.getElementById('logo-preview');
      const placeholder = document.getElementById('logo-placeholder');
      const logoContainer = document.getElementById('logo-container');
      
      if (preview) {
        preview.src = savedLogo;
        preview.style.display = 'block'; // Show the image
        
        if (placeholder) {
          placeholder.style.display = 'none'; // Hide the placeholder
        }
        
        // Remove the border from the logo container
        if (logoContainer) {
          logoContainer.style.border = 'none';
          logoContainer.style.backgroundColor = 'transparent';
        }
      }
    }
    
    // Line Items
    const itemsContainer = document.getElementById('items-container');
    const addLineItemBtn = document.getElementById('add-line-item');
    const lineItemTemplate = document.getElementById('line-item-template');
    const emptyLineItem = document.getElementById('empty-line-item');
    const form = document.querySelector('form');
    
    // Add line item
    addLineItemBtn.addEventListener('click', function() {
      // Hide empty line item message
      if (emptyLineItem) {
        emptyLineItem.style.display = 'none';
      }
      
      // Clone template
      const newRow = document.importNode(lineItemTemplate.content, true);
      itemsContainer.appendChild(newRow);
      
      // Add event listeners to new row
      const lastRow = itemsContainer.lastElementChild;
      addLineItemListeners(lastRow);
      
      // Update totals
      updateTotals();
    });
    
    // Function to adjust input width based on content
    function adjustInputWidth(input) {
      if (!input) return;
      
      // Create a temporary span to measure text width
      const span = document.createElement('span');
      span.style.position = 'absolute';
      span.style.visibility = 'hidden';
      span.style.whiteSpace = 'pre';
      span.style.font = window.getComputedStyle(input).font;
      span.textContent = input.value || input.placeholder;
      
      document.body.appendChild(span);
      const textWidth = span.getBoundingClientRect().width;
      document.body.removeChild(span);
      
      // Get the current padding
      const computedStyle = window.getComputedStyle(input);
      const paddingLeft = parseFloat(computedStyle.paddingLeft) || 10;
      const paddingRight = parseFloat(computedStyle.paddingRight) || 10;
      const totalPadding = paddingLeft + paddingRight;
      
      // Add extra space for better appearance
      const extraSpace = 10;
      const minWidth = input.classList.contains('item-quantity') ? 60 : 100;
      const newWidth = Math.max(minWidth, textWidth + totalPadding + extraSpace);
      
      // Set the width while preserving padding
      input.style.width = newWidth + 'px';
      
      // Ensure padding is explicitly set and maintained
      if (input.classList.contains('item-quantity')) {
        input.style.paddingLeft = '10px';
        input.style.paddingRight = '10px';
      } else {
        input.style.paddingLeft = '12px';
        input.style.paddingRight = '12px';
      }
    }
    
    // Function to add event listeners to line item row
    function addLineItemListeners(row) {
      const quantityInput = row.querySelector('.item-quantity');
      const priceInput = row.querySelector('.item-price');
      const totalInput = row.querySelector('.item-total');
      const descriptionInput = row.querySelector('textarea[name="item_description[]"]');
      const removeBtn = row.querySelector('.remove-line-item');
      
      // Show/hide remove button on hover
      row.addEventListener('mouseenter', function() {
        if (removeBtn) removeBtn.style.visibility = 'visible';
      });
      
      row.addEventListener('mouseleave', function() {
        if (removeBtn) removeBtn.style.visibility = 'hidden';
      });
      
      // Adjust input widths based on content
      if (quantityInput) {
        quantityInput.addEventListener('input', function() {
          // Only allow numeric values
          this.value = this.value.replace(/[^0-9]/g, '');
          if (this.value === '') this.value = '1';
          
          adjustInputWidth(this);
          calculateLineTotal();
        });
        adjustInputWidth(quantityInput);
      }
      
      if (priceInput) {
        priceInput.addEventListener('input', function() {
          adjustInputWidth(this);
        });
        adjustInputWidth(priceInput);
      }
      
      if (totalInput) {
        adjustInputWidth(totalInput);
      }
      
      // Auto-resize textarea for item description
      if (descriptionInput) {
        const autoResizeTextarea = function() {
          // Reset height to auto to get the correct scrollHeight
          descriptionInput.style.height = 'auto';
          
          // Set the height to match content (scrollHeight includes padding but not border)
          const newHeight = descriptionInput.scrollHeight;
          descriptionInput.style.height = newHeight + 'px';
        };
        
        // Initial resize
        autoResizeTextarea();
        
        // Resize on input
        descriptionInput.addEventListener('input', autoResizeTextarea);
      }
      
      // Format price with KES prefix when input changes
      priceInput.addEventListener('blur', function() {
        const price = parseFloat(this.value) || 0;
        if (!this.value.includes('KES')) {
          this.value = 'KES ' + price.toFixed(2);
        }
      });
      
      // Calculate line total
      function calculateLineTotal() {
        // Extract numeric value from price field (removing KES prefix if present)
        const priceValue = priceInput.value.replace(/[^0-9.]/g, '');
        const quantity = parseFloat(quantityInput.value) || 0;
        const price = parseFloat(priceValue) || 0;
        const total = quantity * price;
        totalInput.value = 'KES ' + total.toFixed(2);
        
        // Adjust the Amount field width to match or exceed the Rate field width
        const priceWidth = priceInput.offsetWidth;
        const minAmountWidth = Math.max(priceWidth, 100); // At least as wide as the Rate field or 100px
        totalInput.style.minWidth = minAmountWidth + 'px';
        
        // Also adjust based on content
        adjustInputWidth(totalInput);
        
        // Update header widths to match input fields
        updateHeaderWidths();
        
        updateTotals();
      }
      
      // Add event listeners
      quantityInput.addEventListener('input', calculateLineTotal);
      priceInput.addEventListener('input', calculateLineTotal);
      removeBtn.addEventListener('click', function() {
        row.remove();
        updateTotals();
        
        // Show empty message if no items left
        if (itemsContainer.children.length === 0 && emptyLineItem) {
          emptyLineItem.style.display = '';
        }
      });
      
      // Initial calculation
      calculateLineTotal();
    }
    
    // Update totals
    function updateTotals() {
      const subtotalInput = document.getElementById('subtotal');
      const taxRateInput = document.getElementById('tax_rate');
      const taxTypeInput = document.getElementById('tax_type');
      const discountInput = document.getElementById('discount_rate');
      const discountTypeInput = document.getElementById('discount_type');
      const shippingInput = document.getElementById('shipping_amount');
      const totalInput = document.getElementById('total_amount');
      const amountPaidInput = document.getElementById('amount_paid');
      const balanceDueInput = document.getElementById('balance_due');
      
      // Get all line item totals
      const lineTotals = [];
      document.querySelectorAll('.item-total').forEach(function(totalField) {
        const value = parseFloat(totalField.value.replace(/[^0-9.]/g, '')) || 0;
        lineTotals.push(value);
      });
      
      // Calculate subtotal
      const subtotal = lineTotals.reduce((sum, total) => sum + total, 0);
      subtotalInput.value = 'KES ' + subtotal.toFixed(2);
      
      // Get tax rate/amount and discount
      const taxValue = parseFloat(taxRateInput.value) || 0;
      const taxType = taxTypeInput.value;
      
      // Only apply discount if the discount row is visible
      const discountRow = document.getElementById('discount-row');
      const discount = discountRow && discountRow.style.display !== 'none' ? 
                      (parseFloat(discountInput.value) || 0) : 0;
      const discountType = discountTypeInput.value;
      
      // Only apply shipping if the shipping row is visible
      const shippingRow = document.getElementById('shipping-row');
      const shipping = shippingRow && shippingRow.style.display !== 'none' ? 
                      (parseFloat(shippingInput.value.replace(/[^0-9.]/g, '')) || 0) : 0;
      
      // Only apply tax if the tax row is visible
      const taxRow = document.getElementById('tax-row');
      let taxAmount = 0;
      if (taxRow && taxRow.style.display !== 'none') {
        if (taxType === 'percentage') {
          // Apply discount before calculating tax, but don't tax shipping
          taxAmount = (subtotal - discount) * (taxValue / 100);
        } else {
          taxAmount = taxValue;
        }
      }
      
      // Calculate discount amount
      let discountAmount = 0;
      if (discountRow && discountRow.style.display !== 'none') {
        if (discountType === 'percentage') {
          discountAmount = subtotal * (discount / 100);
        } else {
          discountAmount = discount;
        }
      }
      
      // Calculate total: subtotal - discount + tax + shipping
      const total = subtotal - discountAmount + taxAmount + shipping;
      totalInput.value = 'KES ' + total.toFixed(2);
      
      // Calculate balance due
      const amountPaid = parseFloat(amountPaidInput.value.replace(/[^0-9.]/g, '')) || 0;
      const balanceDue = total - amountPaid;
      balanceDueInput.value = 'KES ' + balanceDue.toFixed(2);
    }
    
    // Add event listeners for tax, discount, and amount paid
    const taxRateInput = document.getElementById('tax_rate');
    const taxTypeToggle = document.getElementById('tax-type-toggle');
    const taxTypeInput = document.getElementById('tax_type');
    const discountRateInput = document.getElementById('discount_rate');
    const discountTypeToggle = document.getElementById('discount-type-toggle');
    const discountTypeInput = document.getElementById('discount_type');
    const shippingInput = document.getElementById('shipping_amount');
    const amountPaidInput = document.getElementById('amount_paid');
    const addShippingBtn = document.getElementById('add-shipping');
    const addDiscountBtn = document.getElementById('add-discount');
    const addTaxBtn = document.getElementById('add-tax');
    const shippingRow = document.getElementById('shipping-row');
    const discountRow = document.getElementById('discount-row');
    const taxRow = document.getElementById('tax-row');
    
    if (taxRateInput) {
      taxRateInput.addEventListener('input', updateTotals);
    }
    
    if (taxTypeToggle) {
      taxTypeToggle.addEventListener('click', function() {
        if (taxTypeInput.value === 'percentage') {
          taxTypeInput.value = 'amount';
          taxTypeToggle.textContent = 'KES';
          taxRateInput.step = '0.01';
          taxRateInput.value = '0.00';
        } else {
          taxTypeInput.value = 'percentage';
          taxTypeToggle.textContent = '%';
          taxRateInput.step = '0.01';
          taxRateInput.value = '16';
        }
        updateTotals();
      });
    }
    
    if (discountRateInput) {
      discountRateInput.addEventListener('input', function() {
        // Format with KES prefix
        const value = parseFloat(this.value) || 0;
        this.value = value.toFixed(2);
        updateTotals();
      });
    }
    
    if (discountTypeToggle) {
      discountTypeToggle.addEventListener('click', function() {
        if (discountTypeInput.value === 'percentage') {
          discountTypeInput.value = 'amount';
          discountTypeToggle.textContent = 'KES';
          discountRateInput.step = '0.01';
          discountRateInput.value = '0.00';
        } else {
          discountTypeInput.value = 'percentage';
          discountTypeToggle.textContent = '%';
          discountRateInput.step = '0.01';
          discountRateInput.value = '0';
        }
        updateTotals();
      });
    }
    
    if (shippingInput) {
      shippingInput.addEventListener('input', function() {
        // Format with KES prefix
        const value = parseFloat(this.value.replace(/[^0-9.]/g, '')) || 0;
        this.value = 'KES ' + value.toFixed(2);
        updateTotals();
      });
    }
    
    if (amountPaidInput) {
      amountPaidInput.addEventListener('input', function() {
        // Format with KES prefix
        const value = parseFloat(this.value.replace(/[^0-9.]/g, '')) || 0;
        this.value = 'KES ' + value.toFixed(2);
        updateTotals();
      });
    }
    
    if (addShippingBtn) {
      addShippingBtn.addEventListener('click', function() {
        shippingRow.style.display = shippingRow.style.display === 'none' ? '' : 'none';
        updateTotals();
      });
    }
    
    if (addDiscountBtn) {
      addDiscountBtn.addEventListener('click', function() {
        discountRow.style.display = discountRow.style.display === 'none' ? '' : 'none';
        updateTotals();
      });
    }
    
    if (addTaxBtn) {
      addTaxBtn.addEventListener('click', function() {
        taxRow.style.display = taxRow.style.display === 'none' ? '' : 'none';
        updateTotals();
      });
    }
    
    // Initialize with one line item if the button exists
    if (addLineItemBtn) {
      addLineItemBtn.click();
    }
    
    // Form validation
    if (form) {
      form.addEventListener('submit', function(event) {
        // Make sure at least one line item exists
        if (itemsContainer && itemsContainer.children.length === 0) {
          event.preventDefault();
          alert('Please add at least one line item to the invoice.');
          return;
        }
        
        // Check all required fields
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(function(field) {
          if (!field.value.trim()) {
            isValid = false;
            field.classList.add('is-invalid');
          } else {
            field.classList.remove('is-invalid');
          }
        });
        
        if (!isValid) {
          event.preventDefault();
          alert('Please fill in all required fields.');
        }
      });
    }
    
    // Apply consistent padding and auto-resize to totals section fields
    const totalsFields = [
      document.getElementById('subtotal'),
      document.getElementById('tax_rate'),
      document.getElementById('discount_rate'),
      document.getElementById('shipping_amount'),
      document.getElementById('total_amount'),
      document.getElementById('amount_paid'),
      document.getElementById('balance_due')
    ];
    
    totalsFields.forEach(field => {
      if (field) {
        // Initial adjustment
        adjustInputWidth(field);
        
        // Add event listener for input changes
        field.addEventListener('input', function() {
          adjustInputWidth(this);
        });
        
        // Ensure padding is maintained
        field.style.paddingLeft = '12px';
        field.style.paddingRight = '12px';
        
        // For fields with KES prefix, trigger resize when values change
        if (field.id !== 'tax_rate' && field.id !== 'discount_rate') {
          // Force resize on value changes from calculations
          const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
              if (mutation.attributeName === 'value') {
                adjustInputWidth(field);
              }
            });
          });
          
          observer.observe(field, { attributes: true });
        }
      }
    });
  });
  
  // Logo preview function
  function previewLogo(event) {
    const file = event.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        const preview = document.getElementById('logo-preview');
        const placeholder = document.getElementById('logo-placeholder');
        
        // Create a new image to get the dimensions
        const img = new Image();
        img.onload = function() {
          // Set the preview image source
          preview.src = e.target.result;
          preview.style.display = 'block';
          placeholder.style.display = 'none';
          
          // Adjust container if needed for very large images
          const container = document.getElementById('logo-container');
          if (img.width > 500 || img.height > 500) {
            // For large images, ensure they're properly contained
            preview.style.objectFit = 'contain';
          }
        };
        img.src = e.target.result;
      };
      reader.readAsDataURL(file);
    }
  }
</script>

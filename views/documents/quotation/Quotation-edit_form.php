<?php
// Start the session to access session variables (only if not already started)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Quotation Edit Form Template
// This template can be used for both creating and editing quotations
// It pre-populates all fields with existing quotation data when in edit mode

// Check if we're in edit mode
$isEditMode = isset($isEditMode) && $isEditMode === true;
?>
<!-- Include Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
<!-- Include Document Form CSS -->
<link href="/Document_Management_System/assets/css/document-edit_form.css" rel="stylesheet">

<!-- Global JavaScript error handling -->
<script>
  // Global error handler for JavaScript errors
  window.addEventListener('error', function(event) {
    console.error('JavaScript error caught:', event.error);
    // Prevent the error from breaking other functionality
    event.preventDefault();
  });
  
  // Define variables that might be referenced but not defined
  var taxRow = null;
  var discountRow = null;
  
  // Safe element setter - prevents "Cannot set properties of null" errors
  function safeSetValue(elementId, value) {
    const element = document.getElementById(elementId);
    if (element) {
      element.value = value;
    }
  }
  
  // Extend Element prototype with a safe method to set values
  Element.prototype.safeSetValue = function(value) {
    try {
      this.value = value;
    } catch (e) {
      console.error('Error setting value:', e);
    }
  };
  
  // Add a safe querySelector method to handle null results
  Document.prototype.safeQuerySelector = function(selector) {
    const element = this.querySelector(selector);
    return element || { 
      style: {}, 
      classList: { add: function(){}, remove: function(){} },
      addEventListener: function(){},
      value: '',
      safeSetValue: function(){}
    };
  };
</script>

<div class="container py-4">
  <form method="post" action="<?= isset($formAction) ? $formAction : '' ?>" class="needs-validation" novalidate>
    <div class="document-editor">
      <div class="row mb-4">
        <div class="col-md-5">
          <div class="logo-container" id="logo-container" onclick="document.getElementById('logo-upload').click()" style="padding-left: 0; margin-left: 0;">
            <?php
            // DIRECT APPROACH: Force the company logo to display
            $logoPath = null;
            $companyId = null;
            
            // Get company ID from document or default to 1
            if ($isEditMode && !empty($document['company_id'])) {
              $companyId = $document['company_id'];
            } else {
              // Try to get company ID from session
              $companyId = isset($_SESSION['company_id']) ? $_SESSION['company_id'] : 1;
            }
            
            // Log for debugging
            error_log("EDIT FORM - Company ID: " . $companyId);
            
            // DIRECT DATABASE QUERY to get company logo
            try {
              require_once __DIR__ . '/../../../config/database.php';
              $db = getDbConnection();
              
              // Query to get company logo
              $sql = "SELECT logo FROM companies WHERE id = ?";
              $stmt = $db->prepare($sql);
              $stmt->bind_param('i', $companyId);
              $stmt->execute();
              $result = $stmt->get_result();
              
              if ($result && $result->num_rows > 0) {
                $company = $result->fetch_assoc();
                if (!empty($company['logo'])) {
                  $logoPath = '/Document_Management_System/uploads/companies/' . $company['logo'];
                  error_log("EDIT FORM - Found company logo: " . $logoPath);
                }
              }
            } catch (Exception $e) {
              error_log("EDIT FORM - Error getting company logo: " . $e->getMessage());
            }
            
            // Fallback options if direct query fails
            if (empty($logoPath)) {
              // Try document logo_path
              if ($isEditMode && !empty($document['logo_path'])) {
                $logoPath = $document['logo_path'];
                error_log("EDIT FORM - Using logo_path from document: " . $logoPath);
              }
              // Try pdf_path
              else if ($isEditMode && !empty($document['pdf_path']) && 
                      (strpos($document['pdf_path'], 'logo_') !== false || 
                       strpos($document['pdf_path'], 'uploads/documents/') !== false)) {
                $logoPath = $document['pdf_path'];
                error_log("EDIT FORM - Using pdf_path from document: " . $logoPath);
              }
              // Try session
              else if (isset($_SESSION['document_logo_path']) && !empty($_SESSION['document_logo_path'])) {
                $logoPath = $_SESSION['document_logo_path'];
                error_log("EDIT FORM - Using logo path from session: " . $logoPath);
              }
            }
            
            // Force a default logo if all else fails
            if (empty($logoPath)) {
              // Use a default logo as last resort
              $logoPath = '/Document_Management_System/assets/img/default-logo.png';
              error_log('EDIT FORM - Using default logo: ' . $logoPath);
            }
            
            // Log final logo path
            error_log("EDIT FORM - Final logo path: " . ($logoPath ?? 'null'));
            
            // Always show logo container, even if we don't have a logo yet
            ?>
              <?php if (!empty($logoPath)): ?>
              <!-- Logo is available, display it -->
              <div class="placeholder" id="logo-placeholder" style="display: none;">
                <div class="text-muted"><i class="fas fa-plus me-2"></i>Add Your Logo</div>
              </div>
              <img id="logo-preview" class="img-fluid" src="<?= htmlspecialchars($logoPath) ?>" style="max-height: 140px; max-width: 100%; object-fit: contain; display: block;" alt="Company Logo">
              <input type="hidden" name="existing_logo" value="<?= htmlspecialchars($logoPath) ?>">
              <input type="hidden" name="logo_data" value="<?= htmlspecialchars($logoPath) ?>">
              <?php else: ?>
              <!-- No logo available, show placeholder -->
              <div class="placeholder" id="logo-placeholder">
                <div class="text-muted"><i class="fas fa-plus me-2"></i>Add Your Logo</div>
              </div>
              <img id="logo-preview" class="img-fluid" style="max-height: 140px; max-width: 100%; object-fit: contain; display: none;" alt="Your Logo">
              <?php endif; ?>
            <input type="file" id="logo-upload" name="logo" accept="image/*" class="d-none" onchange="previewLogo(event)">
          </div>
        </div>
        <div class="col-md-2"></div><!-- Spacer column -->
        <div class="col-md-5">
          <div class="text-end">
            <h1 class="document-title">Quotation</h1>
            <div class="quotation-number d-flex justify-content-end mt-2">
              <div class="input-group">
                <span class="input-group-text">#</span>
                <?php
                if ($isEditMode) {
                    // Use existing document number in edit mode
                    $docNumber = $document['document_number'];
                } else {
                    // Get the next document number in the format QUO-YYMMDD-XXX
                    require_once __DIR__ . '/../../../models/Document.php';
                    $documentModel = new Document();
                    $docNumber = $documentModel->getNextDocumentNumber('QUO');
                }
                ?>
                <input class="form-control text-end" type="text" name="document_number" value="<?= $docNumber ?>" id="document_number" <?= $isEditMode ? 'readonly' : '' ?>>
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
              <?php
              // Get company name only
              $companyName = '';
              $companyId = null;
              
              // First try to get from document
              if ($isEditMode && isset($document['from_details']) && !empty($document['from_details'])) {
                // Extract just the first line as company name
                $lines = explode("\n", $document['from_details']);
                $companyName = trim($lines[0]);
              }
              // Then try to get from company ID
              else if ($isEditMode && isset($document['company_id']) && !empty($document['company_id'])) {
                $companyId = $document['company_id'];
                
                // Get company name from database
                require_once __DIR__ . '/../../../config/database.php';
                $db = getDbConnection();
                
                // Query to get company name
                $sql = "SELECT name FROM companies WHERE id = ?";
                $stmt = $db->prepare($sql);
                $stmt->bind_param('i', $companyId);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result && $result->num_rows > 0) {
                  $company = $result->fetch_assoc();
                  $companyName = $company['name'];
                }
              }
              // Default to company name if available
              else if (isset($company['name']) && !empty($company['name'])) {
                $companyName = $company['name'];
              }
              // Last resort
              else {
                $companyName = 'Galana';
              }
              
              // Store full company details in a hidden field for reference
              if ($isEditMode && isset($document['company_id']) && !empty($document['company_id'])) {
                $companyId = $document['company_id'];
                $db = isset($db) ? $db : getDbConnection();
                $sql = "SELECT name, address, email, phone FROM companies WHERE id = ?";
                $stmt = $db->prepare($sql);
                $stmt->bind_param('i', $companyId);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result && $result->num_rows > 0) {
                  $company = $result->fetch_assoc();
                  $fullCompanyDetails = $company['name'] . "\n";
                  if (!empty($company['address'])) $fullCompanyDetails .= $company['address'] . "\n";
                  if (!empty($company['phone'])) $fullCompanyDetails .= "Phone: " . $company['phone'] . "\n";
                  if (!empty($company['email'])) $fullCompanyDetails .= "Email: " . $company['email'];
                  echo "<input type='hidden' name='full_company_details' id='full_company_details' value='" . htmlspecialchars($fullCompanyDetails) . "'>";
                }
              }
              ?>
              <textarea class="form-control" rows="1" placeholder="Your company name" name="from_details"><?= htmlspecialchars($companyName) ?></textarea>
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
                    <?php
                    // In edit mode, we need to make sure the client name is displayed
                    $clientName = '';
                    $clientDetails = '';
                    $clientId = null;
                    
                    if ($isEditMode) {
                      // First check if we have to_details
                      if (isset($document['to_details']) && !empty($document['to_details'])) {
                        $clientDetails = $document['to_details'];
                        // Extract first line as client name for the search field
                        $lines = explode("\n", $clientDetails);
                        $clientName = $lines[0];
                      }
                      // Then check if we have client_id
                      else if (isset($document['client_id']) && !empty($document['client_id'])) {
                        $clientId = $document['client_id'];
                        
                        // Get client details from database
                        require_once __DIR__ . '/../../../config/database.php';
                        $db = getDbConnection();
                        
                        // Query to get client details
                        $sql = "SELECT name, address, email, phone FROM clients WHERE id = ?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param('i', $clientId);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        
                        if ($result && $result->num_rows > 0) {
                          $client = $result->fetch_assoc();
                          $clientName = $client['name'];
                          $clientDetails = $client['name'] . "\n";
                          if (!empty($client['address'])) $clientDetails .= $client['address'] . "\n";
                          if (!empty($client['phone'])) $clientDetails .= "Phone: " . $client['phone'] . "\n";
                          if (!empty($client['email'])) $clientDetails .= "Email: " . $client['email'];
                        }
                      }
                      // Try to get client name from the selected client in the clients array
                      else if (isset($clients) && is_array($clients)) {
                        foreach ($clients as $client) {
                          if ($client['id'] == $document['client_id']) {
                            $clientName = $client['name'];
                            $clientDetails = $client['name'];
                            break;
                          }
                        }
                      }
                    }
                    
                    // Store full client details in a hidden field
                    echo "<input type='hidden' name='full_client_details' id='full_client_details' value='" . htmlspecialchars($clientDetails) . "'>";
                    
                    // Add hidden client_id field to preserve client information during updates
                    echo "<input type='hidden' name='client_id' id='client_id' value='" . ($clientId ?? '') . "'>";
                    ?>
                    <input type="text" class="form-control" placeholder="Start typing client name..." name="to_details" id="client_search" autocomplete="off" required value="<?= htmlspecialchars($clientName) ?>">
                    <div id="client_dropdown" class="position-absolute w-100 shadow-sm" style="display: none; z-index: 1000; max-height: 200px; overflow-y: auto; background: white; border-radius: 5px;"></div>
                    <small class="text-muted mt-1 d-block">.</small>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Ship To section -->
            <div class="col-6">
              <div class="card mb-2 border-0 shadow-sm" style="max-width: 220px;">
                <div class="card-body py-1 px-2">
                  <input type="text" class="input-label form-control border-0 px-0" value="Ship To:" name="ship_to_title">
                  <?php
                  // Get shipping address only
                  $shippingAddress = '';
                  
                  // First check document ship_to_details
                  if ($isEditMode && isset($document['ship_to_details']) && !empty($document['ship_to_details'])) {
                    // Extract just the first line as shipping address
                    $lines = explode("\n", $document['ship_to_details']);
                    $shippingAddress = $lines[0]; // Just take the first line (address)
                  }
                  // If empty and we have client details, use address as a starting point
                  else if (empty($shippingAddress) && !empty($clientDetails)) {
                    // Use client address as shipping address
                    $lines = explode("\n", $clientDetails);
                    if (count($lines) > 1) {
                      // Skip the first line (name) and use just the address line
                      $shippingAddress = $lines[1]; // Second line is typically the address
                    }
                  }
                  
                  // Store full shipping details in a hidden field
                  if ($isEditMode && isset($document['ship_to_details']) && !empty($document['ship_to_details'])) {
                    echo "<input type='hidden' name='full_shipping_details' id='full_shipping_details' value='" . htmlspecialchars($document['ship_to_details']) . "'>";
                  }
                  ?>
                  <textarea class="form-control" rows="1" placeholder="Shipping address (optional)" name="ship_to_details"><?= htmlspecialchars($shippingAddress) ?></textarea>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Spacer column -->
        <div class="col-md-1"></div>

        <!-- Quotation Details section -->
        <div class="col-md-5">
          <div class="card border-0 shadow-sm">
            <div class="card-body">
                            
              <!-- Date -->
              <div class="mb-3">
                <div class="input-group justify-content-end">
                  <span class="input-group-text bg-light border-0 text-end" style="width: 120px; margin-right: 5px;">Date</span>
                  <input class="form-control" type="date" name="document_date" value="<?= $isEditMode && isset($document['document_date']) ? date('Y-m-d', strtotime($document['document_date'])) : date('Y-m-d') ?>" id="document_date" style="max-width: 180px; border-radius: 5px;">
                </div>
              </div>

              <!-- Valid Until -->
              <div class="mb-3">
                <div class="input-group justify-content-end">
                  <span class="input-group-text bg-light border-0 text-end" style="width: 120px; margin-right: 5px;">Valid Until</span>
                  <input class="form-control" type="date" name="valid_until" value="<?= $isEditMode && isset($document['due_date']) ? date('Y-m-d', strtotime($document['due_date'])) : date('Y-m-d', strtotime('+30 days')) ?>" id="valid_until" style="max-width: 180px; border-radius: 5px;">
                </div>
              </div>

              <!-- Reference (Optional) -->
              <div class="mb-3">
                <div class="input-group justify-content-end">
                  <span class="input-group-text bg-light border-0 text-end" style="width: 120px; margin-right: 5px;">Reference</span>
                  <input class="form-control" type="text" name="reference" id="reference" placeholder="Optional" value="<?= $isEditMode && isset($document['reference']) ? htmlspecialchars($document['reference']) : '' ?>" style="max-width: 180px; border-radius: 5px;">
                </div>
              </div>

              <!-- Prepared By -->
              <div class="mb-3">
                <div class="input-group justify-content-end">
                  <span class="input-group-text bg-light border-0 text-end" style="width: 120px; margin-right: 5px;">Prepared By</span>
                  <?php
                  // Get current user's details
                  require_once __DIR__ . '/../../../includes/Auth.php';
                  $currentUser = Auth::getUser();
                  $preparedBy = $currentUser ? $currentUser['username'] : '';
                  ?>
                  <input class="form-control" type="text" name="prepared_by" id="prepared_by" value="<?= htmlspecialchars($preparedBy) ?>" style="max-width: 180px; border-radius: 5px;">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    
    <!-- Line Items -->
    <div class="card border-0 shadow-sm mt-4 mb-4">
      <div class="card-body">
        <!-- Line Items Header -->
        <div class="row mb-3 pb-2 bg-dark-navy text-white" style="background-color: #102C54; border-radius: 5px; padding-top: 10px;">
          <div class="col-md-5 text-white">
            <input type="text" class="form-control-plaintext fw-bold text-white" value="Item" name="item_header" style="background-color: transparent;">
          </div>
          <div class="col-md-2 text-center">
            <input type="text" class="form-control-plaintext fw-bold text-white text-center" value="Qty" name="quantity_header" style="background-color: transparent;">
          </div>
          <div class="col-md-2 text-end item-rate-header">
            <input type="text" class="form-control-plaintext fw-bold text-white text-center" value="Rate" name="unit_cost_header" style="background-color: transparent;">
          </div>
          <div class="col-md-2 text-end item-amount-header">
            <input type="text" class="form-control-plaintext fw-bold text-white text-center" value="Amount" name="amount_header" style="background-color: transparent;">
          </div>
          <!-- Action column (no header) -->
          <div class="col-md-1 text-center"></div>
        </div>
        
        <!-- Line Items Container -->
        <div id="items-container" class="mb-3">
          <?php if ($isEditMode && !empty($document['items'])): ?>
            <!-- Display existing items in edit mode -->
            <?php foreach ($document['items'] as $item): ?>
              <div class="line-item row mb-3 py-2 border-bottom">
                <div class="col-md-5">
                  <textarea name="item_description[]" class="form-control" placeholder="Item description" rows="1" style="resize: none; overflow: hidden;" required><?= htmlspecialchars($item['description']) ?></textarea>
                  <!-- Hidden fields for tax and discount rates -->
                  <input type="hidden" name="item_tax_rate[]" value="<?= $item['tax_rate'] ?? 16 ?>" class="item-tax-rate">
                  <input type="hidden" name="item_discount_rate[]" value="<?= $item['discount_rate'] ?? 0 ?>" class="item-discount-rate">
                </div>
                <div class="col-md-2">
                  <input type="number" name="item_quantity[]" class="form-control text-center item-quantity" value="<?= $item['quantity'] ?>" min="1" step="1" required style="width: 100%;">
                </div>
                <div class="col-md-2">
                  <input type="text" name="item_unit_price[]" class="form-control text-end item-price" value="<?= number_format($item['unit_price'], 2, '.', ',') ?>" required style="width: 100%;">
                </div>
                <div class="col-md-2">
                  <input type="text" name="item_amount[]" class="form-control text-end item-total" value="<?= number_format($item['quantity'] * $item['unit_price'], 2, '.', ',') ?>" readonly style="width: 100%;">
                </div>
                <div class="col-md-1 text-center">
                  <button type="button" class="btn btn-sm btn-outline-danger remove-line-item" style="width: 32px; height: 32px; padding: 0;">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <!-- Empty state for new quotations -->
            <div class="text-center py-4 text-muted" id="empty-line-item">
              <i class="fas fa-info-circle me-2"></i>No items added yet. Click the 'Add Line Item' button to add your first item.
            </div>
          <?php endif; ?>
        </div>
        
        <!-- Add Line Item Button -->
        <div class="text-start mt-3">
          <button type="button" class="btn btn-outline-primary" id="add-line-item">
            <i class="fas fa-plus me-2"></i>Add Line Item
          </button>
        </div>
      </div>
    </div>
        
    <!-- Line Item Template (hidden) -->
    <template id="line-item-template">
      <div class="line-item row mb-3 py-2 border-bottom">
        <div class="col-md-5">
          <textarea name="item_description[]" class="form-control" placeholder="Item description" rows="1" style="resize: none; overflow: hidden;" required></textarea>
          <!-- Hidden fields for tax and discount rates -->
          <input type="hidden" name="item_tax_rate[]" value="16" class="item-tax-rate">
          <input type="hidden" name="item_discount_rate[]" value="0" class="item-discount-rate">
        </div>
        <div class="col-md-2">
          <input type="number" name="item_quantity[]" class="form-control text-center item-quantity" value="1" min="1" step="1" required style="width: 100%;">
        </div>
        <div class="col-md-2">
          <input type="text" name="item_unit_price[]" class="form-control text-end item-price" value="0.00" required style="width: 100%;">
        </div>
        <div class="col-md-2">
          <input type="text" name="item_amount[]" class="form-control text-end item-total" value="0.00" readonly style="width: 100%;">
        </div>
        <div class="col-md-1 text-center">
          <button type="button" class="btn btn-sm btn-outline-danger remove-line-item" style="width: 32px; height: 32px; padding: 0;">
            <i class="fas fa-times"></i>
          </button>
        </div>
      </div>
    </template>
        
    <!-- JavaScript to ensure line items are submitted with the form -->
    <script>
      // Global error handler to catch and log JavaScript errors
      window.addEventListener('error', function(event) {
        console.log('JavaScript error caught:', event.error);
      });
      
      // Wait for the DOM to be fully loaded
      document.addEventListener('DOMContentLoaded', function() {
        // Get form elements
        const form = document.querySelector('form');
        const subtotalInput = document.getElementById('subtotal');
        const taxRateInput = document.getElementById('tax_rate');
        const taxTypeInput = document.getElementById('tax_type');
        const taxTypeToggle = document.getElementById('tax-type-toggle');
        const discountRateInput = document.getElementById('discount_rate');
        const discountTypeInput = document.getElementById('discount_type');
        const discountTypeToggle = document.getElementById('discount-type-toggle');
        const shippingInput = document.getElementById('shipping_amount');
        const totalInput = document.getElementById('total_amount');
        const discountAmountField = document.getElementById('discount_amount');
        const taxAmountField = document.getElementById('tax_amount');
        
        // Get container elements
        const itemsContainer = document.getElementById('items-container');
        const addLineItemBtn = document.getElementById('add-line-item');
        const lineItemTemplate = document.getElementById('line-item-template');
        const emptyLineItem = document.getElementById('empty-line-item');
        
        // Get row and button elements
        const taxRow = document.getElementById('tax-row');
        const discountRow = document.getElementById('discount-row');
        const shippingRow = document.getElementById('shipping-row');
        const addTaxBtn = document.getElementById('add-tax');
        const addDiscountBtn = document.getElementById('add-discount');
        const addShippingBtn = document.getElementById('add-shipping');
        
        // Check if we're in edit mode
        const isEditMode = <?= $isEditMode ? 'true' : 'false' ?>;
        
        // Form submission handler
        if (form) {
          form.addEventListener('submit', function(event) {
            // Check if there are any line items
            const lineItems = document.querySelectorAll('.line-item');
            
            if (lineItems.length === 0) {
              // If no line items, add a hidden dummy item to ensure arrays are submitted
              // Create hidden inputs for each line item field
              const descriptionInput = document.createElement('input');
              descriptionInput.type = 'hidden';
              descriptionInput.name = 'item_description[]';
              descriptionInput.value = 'Test Item';
              
              const quantityInput = document.createElement('input');
              quantityInput.type = 'hidden';
              quantityInput.name = 'item_quantity[]';
              quantityInput.value = '1.00';
              
              const unitPriceInput = document.createElement('input');
              unitPriceInput.type = 'hidden';
              unitPriceInput.name = 'item_unit_price[]';
              unitPriceInput.value = '100.00';
              
              const taxRateInput = document.createElement('input');
              taxRateInput.type = 'hidden';
              taxRateInput.name = 'item_tax_rate[]';
              taxRateInput.value = '0.00';
              
              const discountRateInput = document.createElement('input');
              discountRateInput.type = 'hidden';
              discountRateInput.name = 'item_discount_rate[]';
              discountRateInput.value = '0.00';
              
              const amountInput = document.createElement('input');
              amountInput.type = 'hidden';
              amountInput.name = 'item_amount[]';
              amountInput.value = '100.00';
              
              // Append all inputs to the form
              form.appendChild(descriptionInput);
              form.appendChild(quantityInput);
              form.appendChild(unitPriceInput);
              form.appendChild(taxRateInput);
              form.appendChild(discountRateInput);
              form.appendChild(amountInput);
            }
            
            // Update hidden fields for discount and tax amounts
            updateTotals();
            
            // Log the form data for debugging
            console.log('Form data before submission:', new FormData(form));
          });
        }
        
        // Function to update totals and hidden fields
        function updateTotals() {
          try {
            if (!subtotalInput || !totalInput) return;
            
            // Get all line item totals
            const lineTotals = [];
            document.querySelectorAll('.item-total').forEach(function(totalField) {
              // Remove any currency symbols, commas, and other non-numeric characters
              const value = parseFloat(totalField.value.replace(/[^0-9.]/g, '')) || 0;
              lineTotals.push(value);
            });
            
            // Calculate subtotal
            const subtotal = lineTotals.reduce((sum, total) => sum + total, 0);
            
            // Update subtotal display with thousands separator
            subtotalInput.value = subtotal.toLocaleString('en-US', {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
            });
            
            // Get tax rate and discount
            const taxValue = parseFloat(taxRateInput?.value) || 0;
            const discount = parseFloat(discountRateInput?.value) || 0;
            const discountType = discountTypeInput?.value || 'percentage';
            const taxType = taxTypeInput?.value || 'percentage';
            
            // Calculate discount amount
            let discountAmount = 0;
            if (discountRow && discountRow.style.display !== 'none') {
              if (discountType === 'percentage') {
                discountAmount = subtotal * (discount / 100);
              } else {
                discountAmount = discount;
              }
            }
            
            // Calculate tax amount
            let taxAmount = 0;
            if (taxRow && taxRow.style.display !== 'none') {
              if (taxType === 'percentage') {
                // Apply discount before calculating tax
                const taxableAmount = subtotal - discountAmount;
                taxAmount = taxableAmount * (taxValue / 100);
              } else {
                taxAmount = taxValue;
              }
            }
            
            // Get shipping amount
            const shipping = parseFloat(shippingInput?.value.replace(/[^0-9.]/g, '')) || 0;
            
            // Calculate total
            const total = subtotal - discountAmount + taxAmount + shipping;
            
            // Update total display
            totalInput.value = total.toLocaleString('en-US', {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
            });
            
            // Update hidden fields for discount_amount and tax_amount
            if (discountAmountField) {
              discountAmountField.value = discountAmount.toFixed(2);
            }
            
            if (taxAmountField) {
              taxAmountField.value = taxAmount.toFixed(2);
            }
          } catch (error) {
            console.error('Error in updateTotals:', error);
          }
        }
        
        // Add event listeners for tax and discount toggles
        if (taxTypeToggle && taxTypeInput && taxRateInput) {
          taxTypeToggle.addEventListener('click', function() {
            if (taxTypeInput.value === 'percentage') {
              taxTypeInput.value = 'amount';
              taxTypeToggle.textContent = 'KES';
              taxRateInput.value = '0.00';
            } else {
              taxTypeInput.value = 'percentage';
              taxTypeToggle.textContent = '%';
              taxRateInput.value = '16';
            }
            updateTotals();
          });
        }
        
        if (discountTypeToggle && discountTypeInput && discountRateInput) {
          discountTypeToggle.addEventListener('click', function() {
            if (discountTypeInput.value === 'percentage') {
              discountTypeInput.value = 'amount';
              discountTypeToggle.textContent = 'KES';
              discountRateInput.value = '0.00';
            } else {
              discountTypeInput.value = 'percentage';
              discountTypeToggle.textContent = '%';
              discountRateInput.value = '0';
            }
            updateTotals();
          });
        }
        
        // Add event listeners for tax, discount, and shipping buttons
        if (addTaxBtn && taxRow) {
          addTaxBtn.addEventListener('click', function() {
            taxRow.style.display = '';
            this.style.opacity = '0.5';
            updateTotals();
          });
        }
        
        if (addDiscountBtn && discountRow) {
          addDiscountBtn.addEventListener('click', function() {
            discountRow.style.display = '';
            document.getElementById('discount_row_visible').value = 'true';
            if (discountRateInput && parseFloat(discountRateInput.value) === 0) {
              discountRateInput.value = '2';
            }
            this.style.opacity = '0.5';
            updateTotals();
          });
        }
        
        if (addShippingBtn && shippingRow) {
          addShippingBtn.addEventListener('click', function() {
            shippingRow.style.display = '';
            this.style.opacity = '0.5';
            updateTotals();
          });
        }
        
        // Add event listeners for input fields
        if (taxRateInput) {
          taxRateInput.addEventListener('input', updateTotals);
        }
        
        if (discountRateInput) {
          discountRateInput.addEventListener('input', updateTotals);
        }
        
        if (shippingInput) {
          shippingInput.addEventListener('input', function() {
            const value = parseFloat(this.value.replace(/[^0-9.]/g, '')) || 0;
            this.value = value.toFixed(2);
            updateTotals();
          });
        }
        
        // Add line item functionality
        if (addLineItemBtn && itemsContainer && lineItemTemplate) {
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
            if (lastRow) {
              // Get inputs
              const quantityInput = lastRow.querySelector('.item-quantity');
              const priceInput = lastRow.querySelector('.item-price');
              const totalInput = lastRow.querySelector('.item-total');
              const removeBtn = lastRow.querySelector('.remove-line-item');
              
              // Add event listeners
              if (quantityInput && priceInput && totalInput) {
                const calculateLineTotal = function() {
                  const quantity = parseFloat(quantityInput.value) || 0;
                  const price = parseFloat(priceInput.value.replace(/[^0-9.]/g, '')) || 0;
                  const total = quantity * price;
                  
                  totalInput.value = total.toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                  });
                  
                  updateTotals();
                };
                
                quantityInput.addEventListener('input', calculateLineTotal);
                priceInput.addEventListener('input', calculateLineTotal);
                
                if (removeBtn) {
                  removeBtn.addEventListener('click', function() {
                    lastRow.remove();
                    updateTotals();
                    
                    // Show empty message if no items left
                    if (itemsContainer.children.length === 0 && emptyLineItem) {
                      emptyLineItem.style.display = '';
                    }
                  });
                }
                
                // Initial calculation
                calculateLineTotal();
              }
            }
            
            // Update totals
            updateTotals();
          });
        }
        
        // Initialize totals on page load
        updateTotals();
        
        // Add submit event listener to the form
        addSafeEventListener(form, 'submit', function(event) {
          // Check if there are any line items
          const lineItems = document.querySelectorAll('.line-item');
          
          if (lineItems.length === 0) {
            // If no line items, add a hidden dummy item to ensure arrays are submitted
            const container = document.getElementById('items-container');
            
            // Create hidden inputs for each line item field
            const descriptionInput = document.createElement('input');
            descriptionInput.type = 'hidden';
            descriptionInput.name = 'item_description[]';
            descriptionInput.value = document.querySelector('#item_description_0')?.value || 'Test Item';
            
            const quantityInput = document.createElement('input');
            quantityInput.type = 'hidden';
            quantityInput.name = 'item_quantity[]';
            quantityInput.value = document.querySelector('#item_quantity_0')?.value || '1.00';
            
            const unitPriceInput = document.createElement('input');
            unitPriceInput.type = 'hidden';
            unitPriceInput.name = 'item_unit_price[]';
            unitPriceInput.value = document.querySelector('#item_unit_price_0')?.value || '100.00';
            
            const taxRateInput = document.createElement('input');
            taxRateInput.type = 'hidden';
            taxRateInput.name = 'item_tax_rate[]';
            taxRateInput.value = document.querySelector('#item_tax_rate_0')?.value || '0.00';
            
            const discountRateInput = document.createElement('input');
            discountRateInput.type = 'hidden';
            discountRateInput.name = 'item_discount_rate[]';
            discountRateInput.value = document.querySelector('#item_discount_rate_0')?.value || '0.00';
            
            const amountInput = document.createElement('input');
            amountInput.type = 'hidden';
            amountInput.name = 'item_amount[]';
            amountInput.value = document.querySelector('#item_amount_0')?.value || '100.00';
            
            // Append all inputs to the form
            form.appendChild(descriptionInput);
            form.appendChild(quantityInput);
            form.appendChild(unitPriceInput);
            form.appendChild(taxRateInput);
            form.appendChild(discountRateInput);
            form.appendChild(amountInput);
          }
          
          // Log the form data for debugging
          console.log('Form data before submission:', new FormData(form));
        });
        } catch (error) {
          console.error('Error in document ready handler:', error);
        }
      });
    </script>
    
    <!-- Totals and Notes Section -->
    <div class="row mt-4">
      <!-- Notes and Terms Section -->
      <div class="col-md-7">
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-body">
            <!-- Terms -->
            <div>
              <label class="form-label fw-bold">Terms</label>
              <textarea class="form-control w-100" placeholder="Terms and conditions - late fees, payment methods, delivery schedule, etc." name="terms_conditions" id="terms_conditions" rows="2" style="min-width: 100%;"><?= $isEditMode && isset($document['terms_conditions']) ? htmlspecialchars($document['terms_conditions']) : "1. This quotation is valid for 30 days from the date of issue.
2. Prices are subject to change without prior notice.
3. Payment terms: 50% advance, balance upon delivery." ?></textarea>
            </div>

            <!-- Notes -->
            <div class="mb-4">
              <label class="form-label fw-bold">Notes</label>
              <textarea class="form-control w-110" placeholder="Notes - any relevant information not already covered." name="notes" id="notes" rows="3" style="min-width: 100%;"><?= htmlspecialchars($document['notes'] ?? '') ?></textarea>
            </div>
            
            <!-- Authorized Signature -->
            <div class="mb-4">
              <label class="form-label fw-bold">Authorized By</label>
              <?php
              // Get current user
              $currentUser = Auth::getUser();
              $hasSignature = !empty($currentUser['signature_image']);
              $documentHasSignature = !empty($document['signature_image']);
              ?>
              
              <?php if ($hasSignature): ?>
              <!-- Signature placeholder (shown by default if no signature in document) -->
              <div id="signature-placeholder" class="border p-2" style="cursor: pointer; border-radius: 0; <?= $documentHasSignature ? 'display: none;' : '' ?>" title="Click to add your signature">
                <div class="text-muted py-2 px-1">
                  <i class="fas fa-signature me-2"></i> Click to add signature
                </div>
              </div>
              
              <!-- Signature preview (shown when selected or if document already has signature) -->
              <div id="signature-preview" class="mt-2" style="<?= $documentHasSignature ? '' : 'display: none;' ?>">
                <div class="border p-2" style="border-radius: 0;">
                  <div class="d-flex align-items-center">
                    <?php if ($documentHasSignature): ?>
                    <img src="/Document_Management_System/uploads/signatures/<?= $document['signature_image'] ?>" alt="Signature" class="img-fluid" style="max-height: 60px;">
                    <?php else: ?>
                    <img src="/Document_Management_System/uploads/signatures/<?= $currentUser['signature_image'] ?>" alt="Your signature" class="img-fluid" style="max-height: 60px;">
                    <?php endif; ?>
                    <button type="button" class="btn btn-sm btn-outline-danger ms-2" id="removeSignatureBtn" style="border-radius: 0;">
                      <i class="fas fa-times"></i>
                    </button>
                  </div>
                </div>
                <input type="hidden" name="signature_image" id="signature_image" value="<?= $documentHasSignature ? $document['signature_image'] : $currentUser['signature_image'] ?>">
                <input type="hidden" name="authorized_signature" id="authorized_signature" value="<?= $documentHasSignature ? htmlspecialchars($document['authorized_signature']) : htmlspecialchars($currentUser['first_name'] . ' ' . $currentUser['last_name']) ?>">
              </div>
              <?php else: ?>
              <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> <a href="/Document_Management_System/users/profile.php" target="_blank">Upload your signature</a> in your profile to use it in documents.
              </div>
              <?php endif; ?>
            </div>
            
            <script>
              document.addEventListener('DOMContentLoaded', function() {

                <?php if ($hasSignature): ?>
                const signaturePlaceholder = document.getElementById('signature-placeholder');
                const signaturePreview = document.getElementById('signature-preview');
                const removeSignatureBtn = document.getElementById('removeSignatureBtn');
                const signatureImageInput = document.getElementById('signature_image');
                
                if (signaturePlaceholder) {
                  signaturePlaceholder.addEventListener('click', function() {
                    signaturePreview.style.display = 'block';
                    signaturePlaceholder.style.display = 'none';
                    // Set the signature image value when selected
                    signatureImageInput.value = '<?= $currentUser['signature_image'] ?>';
                  });
                }
                
                if (removeSignatureBtn) {
                  removeSignatureBtn.addEventListener('click', function() {
                    signaturePreview.style.display = 'none';
                    signaturePlaceholder.style.display = 'block';
                    // Clear the signature image value when removed
                    signatureImageInput.value = '';
                  });
                }
                <?php endif; ?>
              });
            </script>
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
                <td><input type="text" class="form-control text-end totals-field" id="subtotal" name="subtotal" value="<?= $isEditMode && isset($document['subtotal']) ? number_format($document['subtotal'], 2) : '0.00' ?>" readonly></td>
              </tr>
              <?php
              // Always show discount row when editing a document with discount
              $showDiscountRow = $isEditMode && isset($document['discount_amount']) && $document['discount_amount'] > 0;
              ?>
              <tr id="discount-row" style="<?= $showDiscountRow ? '' : 'display: none;' ?>">
                <td>Discount:</td>
                <td>
                  <div class="input-group">
                    <input type="number" class="form-control text-end totals-field mt-2" step="0.01" id="discount_rate" name="discount_rate" value="<?php
                    // Fix discount rate calculation to use correct value
                    $discountRate = 0;
                    if ($isEditMode && isset($document['discount_amount'])) {
                      if (isset($document['discount_type']) && $document['discount_type'] === 'fixed') {
                        // For fixed discount, just show the amount
                        $discountRate = $document['discount_amount'];
                      } else {
                        // For percentage discount, calculate percentage if subtotal exists
                        if ($document['subtotal'] > 0) {
                          $discountRate = ($document['discount_amount'] / $document['subtotal']) * 100;
                        }
                      }
                    }
                    echo $discountRate;
                    ?>">
                    <span class="input-group-text discount-type mt-2" id="discount-type-toggle" style="cursor: pointer; border-top-right-radius: 5px; border-bottom-right-radius: 5px;"><?= $isEditMode && isset($document['discount_type']) && $document['discount_type'] === 'fixed' ? 'KES' : '%' ?></span>
                    <input type="hidden" id="discount_type" name="discount_type" value="<?= $isEditMode && isset($document['discount_type']) && $document['discount_type'] === 'fixed' ? 'fixed' : 'percentage' ?>">
                  </div>
                </td>
              </tr>
              <?php
              // Always show tax row when editing a document with tax
              $showTaxRow = $isEditMode && isset($document['tax_amount']) && $document['tax_amount'] > 0;
              ?>
              <tr id="tax-row" style="<?= $showTaxRow ? '' : 'display: none;' ?>">
                <td>Tax Rate:</td>
                <td>
                  <div class="input-group">
                    <input type="number" class="form-control text-end totals-field mt-2" step="0.01" id="tax_rate" name="tax_rate" value="<?= $isEditMode && isset($document['tax_amount']) && ($document['subtotal'] - $document['discount_amount']) > 0 ? ($document['tax_amount'] / ($document['subtotal'] - $document['discount_amount']) * 100) : '16' ?>">
                    <span class="input-group-text tax-type mt-2" id="tax-type-toggle" style="cursor: pointer; border-top-right-radius: 5px; border-bottom-right-radius: 5px;">%</span>
                    <input type="hidden" id="tax_type" name="tax_type" value="percentage">
                  </div>
                </td>
              </tr>
              <?php
              // Get shipping amount from the database when editing, or default to 0
              $shippingAmount = 0;
              
              // When editing, always use the exact value stored in the database
              if ($isEditMode && isset($document['shipping_amount'])) {
                $shippingAmount = (float)$document['shipping_amount'];
                error_log("Using shipping amount from database: {$shippingAmount}");
              }
              // For new documents, check session
              else if (isset($_SESSION['document_additional_data']['shipping_amount'])) {
                $shippingAmount = (float)$_SESSION['document_additional_data']['shipping_amount'];
                error_log("Using shipping amount from session: {$shippingAmount}");
              }
              
              // For display in the input field, we need to ensure the shipping amount is properly formatted
              // with thousands separators to match the expected format
              $formattedShippingAmount = number_format($shippingAmount, 2, '.', ',');
              
              // Debug the shipping amount
              error_log("Shipping amount: {$shippingAmount}, Formatted: {$formattedShippingAmount}");
              
              // Determine if shipping row should be displayed
              $showShippingRow = $shippingAmount > 0;
              ?>
              <tr id="shipping-row" style="<?= $showShippingRow ? '' : 'display: none;' ?>">
                <td>Shipping:</td>
                <td><input type="text" class="form-control text-end totals-field mt-2" id="shipping_amount" name="shipping_amount" value="<?= $formattedShippingAmount ?>"></td>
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
                <td><input type="text" class="form-control text-end fw-bold totals-field" id="total_amount" name="total_amount" value="<?= $isEditMode && isset($document['total_amount']) ? number_format($document['total_amount'], 2) : '0.00' ?>" readonly></td>
              </tr>

            </table>
          </div>
        </div>
      </div>
    </div>
        
    <!-- Hidden fields -->
    <input type="hidden" id="document_type_id" name="document_type_id" value="1"> <!-- Quotation type -->
    <input type="hidden" id="status" name="status" value="<?= $isEditMode ? $document['status'] : 'draft' ?>">
    <input type="hidden" id="title" name="title" value="<?= $isEditMode && isset($document['title']) ? htmlspecialchars($document['title']) : 'Quotation' ?>">
    <input type="hidden" id="discount_amount" name="discount_amount" value="<?= $isEditMode && isset($document['discount_amount']) ? $document['discount_amount'] : '0.00' ?>">
    <input type="hidden" id="tax_amount" name="tax_amount" value="<?= $isEditMode && isset($document['tax_amount']) ? $document['tax_amount'] : '0.00' ?>">
    <input type="hidden" id="discount_row_visible" name="discount_row_visible" value="<?= $showDiscountRow ? 'true' : 'false' ?>">
  
    <!-- Submit Buttons -->
    <div class="d-flex justify-content-end mt-4 mb-3 gap-2">
      <button type="button" id="cancel-btn" class="btn btn-outline-secondary btn-lg cancel-btn" onclick="window.location.href='index.php'">
        <i class="fas fa-times me-2"></i> Cancel
      </button>
      <button type="submit" name="save_draft" value="1" class="btn btn-outline-primary btn-lg">
        <i class="fas fa-save me-2"></i> Save Draft
      </button>
      <button type="submit" class="btn btn-primary btn-lg">
        <i class="fas fa-file-invoice me-2"></i> <?= $isEditMode ? 'Update Quotation' : 'Create Quotation' ?>
      </button>
    </div>
  

  </div>
</div>

<script>
  // Global error handler to catch and log JavaScript errors
  window.addEventListener('error', function(event) {
    console.log('JavaScript error caught:', event.error);
  });
  
  document.addEventListener('DOMContentLoaded', function() {
    try {
      // Get form elements
      const form = document.querySelector('form');
      const subtotalInput = document.getElementById('subtotal');
      const taxRateInput = document.getElementById('tax_rate');
      const taxTypeInput = document.getElementById('tax_type');
      const taxTypeToggle = document.getElementById('tax-type-toggle');
      const discountRateInput = document.getElementById('discount_rate');
      const discountTypeInput = document.getElementById('discount_type');
      const discountTypeToggle = document.getElementById('discount-type-toggle');
      const shippingInput = document.getElementById('shipping_amount');
      const totalInput = document.getElementById('total_amount');
      const discountAmountField = document.getElementById('discount_amount');
      const taxAmountField = document.getElementById('tax_amount');
      
      // Get container elements
      const itemsContainer = document.getElementById('items-container');
      const addLineItemBtn = document.getElementById('add-line-item');
      const lineItemTemplate = document.getElementById('line-item-template');
      const emptyLineItem = document.getElementById('empty-line-item');
      
      // Get row and button elements
      const taxRow = document.getElementById('tax-row');
      const discountRow = document.getElementById('discount-row');
      const shippingRow = document.getElementById('shipping-row');
      const addTaxBtn = document.getElementById('add-tax');
      const addDiscountBtn = document.getElementById('add-discount');
      const addShippingBtn = document.getElementById('add-shipping');
      
      // Function to update totals
      function updateTotals() {
        try {
          if (!subtotalInput || !totalInput) return;
          
          // Get all line item totals
          const lineTotals = [];
          document.querySelectorAll('.item-total').forEach(function(totalField) {
            // Remove any currency symbols, commas, and other non-numeric characters
            const value = parseFloat(totalField.value.replace(/[^0-9.]/g, '')) || 0;
            lineTotals.push(value);
          });
          
          // Calculate subtotal
          const subtotal = lineTotals.reduce((sum, total) => sum + total, 0);
          
          // Update subtotal display with thousands separator
          subtotalInput.value = subtotal.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
          });
          
          // Get tax rate and discount
          let taxValue = 0;
          if (taxRateInput) {
            taxValue = parseFloat(taxRateInput.value) || 0;
          }
          
          let discount = 0;
          if (discountRateInput) {
            discount = parseFloat(discountRateInput.value) || 0;
          }
          
          const discountType = discountTypeInput ? discountTypeInput.value : 'percentage';
          const taxType = taxTypeInput ? taxTypeInput.value : 'percentage';
          
          // Calculate discount amount
          let discountAmount = 0;
          if (discountRow && discountRow.style.display !== 'none') {
            if (discountType === 'percentage') {
              discountAmount = subtotal * (discount / 100);
            } else {
              discountAmount = discount;
            }
          }
          
          // Calculate tax amount
          let taxAmount = 0;
          if (taxRow && taxRow.style.display !== 'none') {
            if (taxType === 'percentage') {
              // Apply discount before calculating tax
              const taxableAmount = subtotal - discountAmount;
              taxAmount = taxableAmount * (taxValue / 100);
            } else {
              taxAmount = taxValue;
            }
          }
          
          // Get shipping amount
          let shipping = 0;
          if (shippingInput) {
            shipping = parseFloat(shippingInput.value.replace(/[^0-9.]/g, '')) || 0;
          }
          
          // Calculate total
          const total = subtotal - discountAmount + taxAmount + shipping;
          
          // Update total display
          totalInput.value = total.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
          });
          
          // Update hidden fields for discount_amount and tax_amount
          if (discountAmountField) {
            discountAmountField.value = discountAmount.toFixed(2);
          }
          
          if (taxAmountField) {
            taxAmountField.value = taxAmount.toFixed(2);
          }
        } catch (error) {
          console.error('Error in updateTotals:', error);
        }
      }
      
      // Function to update header widths based on input fields
      function updateHeaderWidths() {
        const lineItems = document.querySelectorAll('.line-item');
        if (!lineItems || lineItems.length === 0) return;
    const itemCol = firstItem.querySelector('.col-md-5');
    const qtyCol = firstItem.querySelector('.item-quantity').closest('.col-md-2');
    const rateCol = firstItem.querySelector('.item-price').closest('.col-md-2');
    const amountCol = firstItem.querySelector('.item-total').closest('.col-md-2');
    const actionCol = firstItem.querySelector('.remove-line-item').closest('.col-md-1');
    
    // Get header columns
    const itemHeader = document.querySelector('[name="item_header"]').closest('.col-md-5');
    const qtyHeader = document.querySelector('[name="quantity_header"]').closest('.col-md-2');
    const rateHeader = document.querySelector('.item-rate-header');
    const amountHeader = document.querySelector('.item-amount-header');
    const actionHeader = document.querySelector('.row.mb-3.pb-2.bg-dark-navy').lastElementChild;
    
    // No need to adjust widths as we're using Bootstrap grid system with consistent column classes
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
        }
      };
      reader.readAsDataURL(file);
    }
      }
      
      // Add event listeners for tax and discount toggles
      if (taxTypeToggle && taxTypeInput && taxRateInput) {
        taxTypeToggle.addEventListener('click', function() {
          if (taxTypeInput.value === 'percentage') {
            taxTypeInput.value = 'amount';
            taxTypeToggle.textContent = 'KES';
            taxRateInput.value = '0.00';
          } else {
            taxTypeInput.value = 'percentage';
            taxTypeToggle.textContent = '%';
            taxRateInput.value = '16';
          }
          updateTotals();
        });
      }
      
      if (discountTypeToggle && discountTypeInput && discountRateInput) {
        discountTypeToggle.addEventListener('click', function() {
          if (discountTypeInput.value === 'percentage') {
            discountTypeInput.value = 'amount';
            discountTypeToggle.textContent = 'KES';
            discountRateInput.value = '0.00';
          } else {
            discountTypeInput.value = 'percentage';
            discountTypeToggle.textContent = '%';
            discountRateInput.value = '0';
          }
          updateTotals();
        });
      }
      
      // Add event listeners for tax, discount, and shipping buttons
      if (addTaxBtn && taxRow) {
        addTaxBtn.addEventListener('click', function() {
          taxRow.style.display = '';
          this.style.opacity = '0.5';
          updateTotals();
        });
      }
      
      if (addDiscountBtn && discountRow) {
        addDiscountBtn.addEventListener('click', function() {
          discountRow.style.display = '';
          if (document.getElementById('discount_row_visible')) {
            document.getElementById('discount_row_visible').value = 'true';
          }
          if (discountRateInput && parseFloat(discountRateInput.value) === 0) {
            discountRateInput.value = '2';
          }
          this.style.opacity = '0.5';
          updateTotals();
        });
      }
      
      if (addShippingBtn && shippingRow) {
        addShippingBtn.addEventListener('click', function() {
          shippingRow.style.display = '';
          this.style.opacity = '0.5';
          updateTotals();
        });
      }
      
      // Add event listeners for input fields
      if (taxRateInput) {
        taxRateInput.addEventListener('input', updateTotals);
      }
      
      if (discountRateInput) {
        discountRateInput.addEventListener('input', updateTotals);
      }
      
      if (shippingInput) {
        shippingInput.addEventListener('input', function() {
          const value = parseFloat(this.value.replace(/[^0-9.]/g, '')) || 0;
          this.value = value.toFixed(2);
          updateTotals();
        });
      }
      
      // Add line item functionality
      if (addLineItemBtn && itemsContainer && lineItemTemplate) {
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
          if (lastRow) {
            // Get inputs
            const quantityInput = lastRow.querySelector('.item-quantity');
            const priceInput = lastRow.querySelector('.item-price');
            const totalInput = lastRow.querySelector('.item-total');
            const removeBtn = lastRow.querySelector('.remove-line-item');
            
            // Add event listeners
            if (quantityInput && priceInput && totalInput) {
              const calculateLineTotal = function() {
                const quantity = parseFloat(quantityInput.value) || 0;
                const price = parseFloat(priceInput.value.replace(/[^0-9.]/g, '')) || 0;
                const total = quantity * price;
                
                totalInput.value = total.toLocaleString('en-US', {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2
                });
                
                updateTotals();
              };
              
              quantityInput.addEventListener('input', calculateLineTotal);
              priceInput.addEventListener('input', calculateLineTotal);
              
              if (removeBtn) {
                removeBtn.addEventListener('click', function() {
                  lastRow.remove();
                  updateTotals();
                  
                  // Show empty message if no items left
                  if (itemsContainer.children.length === 0 && emptyLineItem) {
                    emptyLineItem.style.display = '';
                  }
                });
              }
              
              // Initial calculation
              calculateLineTotal();
            }
          }
          
          // Update totals
          updateTotals();
        });
      }
      
      // Form submission handler
      if (form) {
        form.addEventListener('submit', function(event) {
          // Check if there are any line items
          const lineItems = document.querySelectorAll('.line-item');
          
          if (lineItems.length === 0) {
            // If no line items, add a hidden dummy item to ensure arrays are submitted
            // Create hidden inputs for each line item field
            const descriptionInput = document.createElement('input');
            descriptionInput.type = 'hidden';
            descriptionInput.name = 'item_description[]';
            descriptionInput.value = 'Test Item';
            
            const quantityInput = document.createElement('input');
            quantityInput.type = 'hidden';
            quantityInput.name = 'item_quantity[]';
            quantityInput.value = '1.00';
            
            const unitPriceInput = document.createElement('input');
            unitPriceInput.type = 'hidden';
            unitPriceInput.name = 'item_unit_price[]';
            unitPriceInput.value = '100.00';
            
            const itemTaxRateInput = document.createElement('input');
            itemTaxRateInput.type = 'hidden';
            itemTaxRateInput.name = 'item_tax_rate[]';
            itemTaxRateInput.value = '0.00';
            
            const itemDiscountRateInput = document.createElement('input');
            itemDiscountRateInput.type = 'hidden';
            itemDiscountRateInput.name = 'item_discount_rate[]';
            itemDiscountRateInput.value = '0.00';
            
            const amountInput = document.createElement('input');
            amountInput.type = 'hidden';
            amountInput.name = 'item_amount[]';
            amountInput.value = '100.00';
            
            // Append all inputs to the form
            form.appendChild(descriptionInput);
            form.appendChild(quantityInput);
            form.appendChild(unitPriceInput);
            form.appendChild(itemTaxRateInput);
            form.appendChild(itemDiscountRateInput);
            form.appendChild(amountInput);
          }
          
          // Update hidden fields for discount and tax amounts
          updateTotals();
          
          // Log the form data for debugging
          console.log('Form data before submission:', new FormData(form));
        });
      }
      
      // Add event listeners to existing line items
      document.querySelectorAll('.line-item').forEach(function(row) {
        const quantityInput = row.querySelector('.item-quantity');
        const priceInput = row.querySelector('.item-price');
        const totalInput = row.querySelector('.item-total');
        const removeBtn = row.querySelector('.remove-line-item');
        
        if (quantityInput && priceInput && totalInput) {
          const calculateLineTotal = function() {
            const quantity = parseFloat(quantityInput.value) || 0;
            const price = parseFloat(priceInput.value.replace(/[^0-9.]/g, '')) || 0;
            const total = quantity * price;
            
            totalInput.value = total.toLocaleString('en-US', {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
            });
            
            updateTotals();
          };
          
          quantityInput.addEventListener('input', calculateLineTotal);
          priceInput.addEventListener('input', calculateLineTotal);
          
          if (removeBtn) {
            removeBtn.addEventListener('click', function() {
              row.remove();
              updateTotals();
              
              // Show empty message if no items left
              if (itemsContainer && itemsContainer.children.length === 0 && emptyLineItem) {
                emptyLineItem.style.display = '';
              }
            });
          }
        }
      });
      
      // Initialize totals on page load
      updateTotals();
      updateHeaderWidths();
      
    } catch (error) {
      console.error('Error in document ready handler:', error);
    }
  });
  
  // Initialize the form
    // Initialize header widths after a short delay to ensure all elements are rendered
    setTimeout(updateHeaderWidths, 100);
    // Client search autocomplete functionality
    const clientSearch = document.getElementById('client_search');
    const clientDropdown = document.getElementById('client_dropdown');
    const clientSelect = document.getElementById('client_id');
    const clientMap = {};
    
    // Create a map of client names to their details
    if (clientSelect && clientSelect.options) {
      // Safely convert options to array, handling the case where options might be undefined
      try {
        Array.from(clientSelect.options).forEach(option => {
          if (option.value) {
            clientMap[option.textContent.trim()] = {
              id: option.value,
              name: option.textContent.trim()
            };
          }
        });
      } catch (error) {
        console.error('Error processing client options:', error);
        // Fallback: manually iterate if Array.from fails
        if (clientSelect.options.length > 0) {
          for (let i = 0; i < clientSelect.options.length; i++) {
            const option = clientSelect.options[i];
            if (option.value) {
              clientMap[option.textContent.trim()] = {
                id: option.value,
                name: option.textContent.trim()
              };
            }
          }
        }
      }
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
              if (selectedClient) {
                // Update the hidden client_id field
                const clientIdField = document.getElementById('client_id');
                if (clientIdField) {
                  clientIdField.value = selectedClient.id;
                }
                
                // Also update the select field if it exists
                if (clientSelect) {
                  clientSelect.value = selectedClient.id;
                }
                
                console.log('Selected client ID:', selectedClient.id);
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
    
    // Don't try to restore logo from localStorage when in edit mode with an existing logo
    const logoPreview = document.getElementById('logo-preview');
    const isEditMode = <?= $isEditMode ? 'true' : 'false' ?>;
    const hasExistingLogo = <?= (!empty($document['logo_path'])) ? 'true' : 'false' ?>;
    
    // Only try to restore logo from localStorage if we're not in edit mode or don't have an existing logo
    if (!isEditMode && !hasExistingLogo) {
      // Check if we have a saved logo in localStorage
      const savedLogo = localStorage.getItem('invoiceLogoData');
      if (savedLogo && logoPreview) {
        logoPreview.src = savedLogo;
        logoPreview.style.display = 'block';
        
        const placeholder = document.getElementById('logo-placeholder');
        if (placeholder) {
          placeholder.style.display = 'none';
        }
        
        const logoContainer = document.getElementById('logo-container');
        if (logoContainer) {
          logoContainer.style.border = 'none';
          logoContainer.style.backgroundColor = 'transparent';
        }
      }
    }
    
    // Line Items are already defined at the top
    
    // Add line item
    // Add line item
    addSafeEventListener(addLineItemBtn, 'click', function() {
      // Hide empty line item message
      if (emptyLineItem) {
        emptyLineItem.style.display = 'none';
      }
      
      // Clone template
      if (lineItemTemplate && itemsContainer) {
        const newRow = document.importNode(lineItemTemplate.content, true);
        itemsContainer.appendChild(newRow);
        
        // Add event listeners to new row
        const lastRow = itemsContainer.lastElementChild;
        if (lastRow) {
          addLineItemListeners(lastRow);
        }
        
        // Update totals
        updateTotals();
      }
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
      if (!row) return;
      
      const quantityInput = row.querySelector('.item-quantity');
      const priceInput = row.querySelector('.item-price');
      const totalInput = row.querySelector('.item-total');
      const descriptionInput = row.querySelector('textarea[name="item_description[]"]');
      const removeBtn = row.querySelector('.remove-line-item');
      
      if (!quantityInput || !priceInput || !totalInput) {
        console.log('Warning: Required inputs for line item not found');
        return;
      }
      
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
          // When typing, allow only numbers and decimal point
          this.value = this.value.replace(/[^0-9.]/g, '');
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
      
      // Format price with thousands separators when input changes
      priceInput.addEventListener('blur', function() {
        // Extract numeric value from price field (removing currency prefix and commas)
        const price = parseFloat(this.value.replace(/[^0-9.]/g, '')) || 0;
        // Format with thousands separator
        this.value = price.toLocaleString('en-US', {
          minimumFractionDigits: 2,
          maximumFractionDigits: 2
        });
        // Recalculate line total with the formatted price
        calculateLineTotal();
      });
      
      // Calculate line total
      function calculateLineTotal() {
        // Extract numeric value from price field (removing currency prefix and commas)
        const priceValue = priceInput.value.replace(/[^0-9.]/g, '');
        const quantity = parseFloat(quantityInput.value) || 0;
        const price = parseFloat(priceValue) || 0;
        const total = quantity * price;
        
        console.log(`Line item calculation: ${quantity} × ${price} = ${total}`);
        
        // Format the total with thousands separator
        totalInput.value = total.toLocaleString('en-US', {
          minimumFractionDigits: 2,
          maximumFractionDigits: 2
        });
        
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
      // Check if required elements exist before proceeding
      if (!subtotalInput || !totalInput) {
        console.log('Warning: Required elements for updateTotals not found');
        return;
      }
      
      try {
      
      // Get all line item totals
      const lineTotals = [];
      document.querySelectorAll('.item-total').forEach(function(totalField) {
        // Remove any currency symbols, commas, and other non-numeric characters
        const value = parseFloat(totalField.value.replace(/[^0-9.]/g, '')) || 0;
        lineTotals.push(value);
      });
      
      // Calculate subtotal
      const subtotal = lineTotals.reduce((sum, total) => sum + total, 0);
      
      console.log('Line totals:', lineTotals);
      console.log('Calculated subtotal:', subtotal);
      
      // If we're in edit mode and the line items haven't changed, use the original values
      // But still allow for tax, discount and shipping changes
      if (isEditMode && Math.abs(subtotal - originalSubtotal) < 0.01) {
        console.log('Using original subtotal but allowing tax/discount/shipping changes');
        subtotalInput.value = originalSubtotal.toLocaleString('en-US', {
          minimumFractionDigits: 2,
          maximumFractionDigits: 2
        });
        // Don't return here - continue with calculations for tax/discount/shipping
      }
      
      // Update subtotal display with thousands separator
      subtotalInput.value = subtotal.toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      });
      
      // Get tax rate/amount and discount
      // Use the actual tax rate from the input, default to 0 if not specified
      const taxValue = parseFloat(taxRateInput.value) || 0;
      const taxType = taxTypeInput.value;
      
      console.log(`Tax rate: ${taxValue}%, type: ${taxType}`);
      
      // Only apply discount if the discount row is visible
      const discountRow = document.getElementById('discount-row');
      let discount = 0;
      if (discountRow && discountRow.style.display !== 'none') {
        // Get the actual discount value from the input field
        discount = parseFloat(discountInput.value) || 0;
        
        // Don't force a default value - use what's in the input field
        console.log(`Using discount rate from input: ${discount}%`);
      }
      const discountType = discountTypeInput.value || 'percentage';
      
      console.log(`Discount: ${discount}%, type: ${discountType}`);
      
      // Only apply shipping if the shipping row is visible
      const shippingRow = document.getElementById('shipping-row');
      let shipping = 0;
      
      if (shippingRow && shippingRow.style.display !== 'none') {
        // Always get the shipping amount from the input field
        // Clean the shipping input value (remove currency symbols and commas)
        shipping = parseFloat(shippingInput.value.replace(/[^0-9.]/g, '')) || 0;
        
        console.log(`Shipping amount from input: ${shipping}`);
        
        // If the shipping amount is suspiciously small (e.g., 5 instead of 5000),
        // check if there's an original shipping amount that's much larger
        if (isEditMode && originalShipping > 0 && shipping < 100 && originalShipping > 1000) {
          console.log(`Shipping amount looks too small (${shipping}), using original: ${originalShipping}`);
          shipping = originalShipping;
        }
        
        // Format the shipping input with proper formatting including thousands separators
        if (shipping > 0) {
          shippingInput.value = shipping.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
          });
        }
      }
      
      // Calculate discount amount
      let discountAmount = 0;
      if (discountRow && discountRow.style.display !== 'none') {
        if (discountType === 'percentage') {
          discountAmount = subtotal * (discount / 100);
          console.log(`Calculating discount as percentage: ${discount}% of ${subtotal} = ${discountAmount}`);
        } else {
          // If editing an existing document with a fixed discount amount, preserve it
          if (isEditMode && originalDiscount > 0 && discountType === 'amount') {
            discountAmount = originalDiscount;
            console.log(`Using original fixed discount amount: ${discountAmount}`);
          } else {
            discountAmount = discount;
            console.log(`Using fixed discount amount: ${discountAmount}`);
          }
        }
      }
      
      // Only apply tax if the tax row is visible
      const taxRow = document.getElementById('tax-row');
      let taxAmount = 0;
      if (taxRow && taxRow.style.display !== 'none') {
        if (taxType === 'percentage') {
          // Apply discount before calculating tax, but don't tax shipping
          const taxableAmount = subtotal - discountAmount;
          taxAmount = taxableAmount * (taxValue / 100);
          console.log(`Calculating tax as percentage: ${taxValue}% of ${taxableAmount} = ${taxAmount}`);
        } else {
          // If editing an existing document with a fixed tax amount, preserve it
          if (isEditMode && originalTax > 0 && taxType === 'amount') {
            taxAmount = originalTax;
            console.log(`Using original fixed tax amount: ${taxAmount}`);
          } else {
            taxAmount = taxValue;
            console.log(`Using fixed tax amount: ${taxAmount}`);
          }
        }
      }
      
      // Calculate total: subtotal - discount + tax + shipping
      const total = subtotal - discountAmount + taxAmount + shipping;
      
      // Format total with thousands separator
      totalInput.value = total.toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      });
      
      // Update hidden fields for discount_amount and tax_amount
      const discountAmountField = document.getElementById('discount_amount');
      const taxAmountField = document.getElementById('tax_amount');
      
      if (discountAmountField) {
        discountAmountField.value = discountAmount.toFixed(2);
      }
      
      if (taxAmountField) {
        taxAmountField.value = taxAmount.toFixed(2);
      }
      
      // Log detailed calculation for debugging
      console.log('Detailed calculation:', {
        subtotal: subtotal,
        discountAmount: discountAmount,
        taxAmount: taxAmount,
        shipping: shipping,
        total: total
      });
      
      console.log('Totals updated:', {
        subtotal: subtotal.toFixed(2),
        discount: discountAmount.toFixed(2),
        tax: taxAmount.toFixed(2),
        shipping: shipping.toFixed(2),
        total: total.toFixed(2)
      });
      } catch (error) {
        console.error('Error in updateTotals:', error);
      }
    }
    
    // Tax, discount, and shipping elements are already defined at the top
    
    // Add event listeners for shipping amount
    if (shippingInput && shippingInput.value && parseFloat(shippingInput.value) > 0) {
        // Format with thousands separator for display
        const formattedValue = parseFloat(shippingInput.value).toLocaleString('en-US', {
          minimumFractionDigits: 2,
          maximumFractionDigits: 2
        });
        shippingInput.value = formattedValue;
      }
      
    addSafeEventListener(shippingInput, 'input', function() {
        // When user types, store the raw numeric value
        const rawValue = this.value.replace(/[^0-9.]/g, '');
        const numericValue = parseFloat(rawValue);
        
        if (!isNaN(numericValue)) {
          // Format with thousands separator for display
          const formattedValue = numericValue.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
          });
        }
          this.value = formattedValue;
        }
        
        // Update totals after formatting
        updateTotals();
      });
    }
    
    // Add tax rate input event listener
    addSafeEventListener(taxRateInput, 'input', updateTotals);
    
    addSafeEventListener(discountRateInput, 'input', function() {
        // Format with plain numbers without currency prefix
        const value = parseFloat(this.value) || 0;
        this.value = value.toFixed(2);
        updateTotals();
      });
    }
    
    if (shippingInput) {
    addSafeEventListener(shippingInput, 'input', function() {
        // Format with plain numbers without currency prefix
        const value = parseFloat(this.value.replace(/[^0-9.]/g, '')) || 0;
        this.value = value.toFixed(2);
        updateTotals();
      });
    }
    
    // Toggle type handlers
    addSafeEventListener(taxTypeToggle, 'click', function() {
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
    
    addSafeEventListener(discountTypeToggle, 'click', function() {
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
    
    // Toggle visibility of tax, discount, and shipping rows
    addSafeEventListener(addTaxBtn, 'click', function() {
        if (taxRow) {
          taxRow.style.display = '';
          this.style.opacity = '0.5';
          updateTotals();
        }
      });
    }
    
    addSafeEventListener(addDiscountBtn, 'click', function() {
        if (discountRow) {
          discountRow.style.display = '';
          // Update the hidden field to indicate discount row is visible
          document.getElementById('discount_row_visible').value = 'true';
          // Set default discount to 2% if not already set
          if (parseFloat(discountRateInput.value) === 0) {
            discountRateInput.value = '2';
          }
          this.style.opacity = '0.5';
          updateTotals();
        }
      });
    }
    
    addSafeEventListener(addShippingBtn, 'click', function() {
        if (shippingRow) {
          shippingRow.style.display = '';
          this.style.opacity = '0.5';
          updateTotals();
        }
      });
    }
    
    // If we're in edit mode and there's a discount, make sure the discount row is visible
    if (<?= $showDiscountRow ? 'true' : 'false' ?>) {
      if (discountRow) {
        discountRow.style.display = '';
        document.getElementById('discount_row_visible').value = 'true';
        if (addDiscountBtn) addDiscountBtn.style.opacity = '0.5';
      }
    }
    
    // If we're in edit mode and there's a tax, make sure the tax row is visible
    if (<?= $showTaxRow ? 'true' : 'false' ?>) {
      if (taxRow) {
        taxRow.style.display = '';
        if (addTaxBtn) addTaxBtn.style.opacity = '0.5';
      }
    }
    
    // Update button opacity based on row visibility
    if (taxRow && taxRow.style.display !== 'none' && addTaxBtn) {
      addTaxBtn.style.opacity = '0.5';
    }
    
    if (discountRow && discountRow.style.display !== 'none' && addDiscountBtn) {
      addDiscountBtn.style.opacity = '0.5';
    }
    
    if (shippingRow && shippingRow.style.display !== 'none' && addShippingBtn) {
      addShippingBtn.style.opacity = '0.5';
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
    // All form elements are already defined at the top
    
    const totalsFields = [
      subtotalInput,
      taxRateInput,
      discountRateInput,
      shippingInput,
      totalInput,
      amountPaidInput,
      balanceDueInput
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
        
        // For fields with plain numbers without currency prefix, trigger resize when values change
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

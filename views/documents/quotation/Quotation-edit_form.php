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
<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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
                    ?>
                    <input type="text" class="form-control" placeholder="Start typing client name..." name="client_name" id="client_search" autocomplete="off" required value="<?= htmlspecialchars($clientName) ?>">
                    <input type="hidden" name="to_details" id="to_details" value="<?= htmlspecialchars($clientDetails) ?>">
                    <div id="client_dropdown" class="position-absolute w-100 shadow-sm" style="display: none; z-index: 1000; max-height: 200px; overflow-y: auto; background: white; border-radius: 5px;"></div>
                    <small class="text-muted mt-1 d-block">Select a client from the dropdown</small>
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
        
   <!-- Totals and Notes Section -->
      <div class="row mt-4">
        <!-- Notes and Terms Section -->
        <div class="col-md-7">
          <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
            <!-- Terms -->
            <div class="mb-4">
              <label class="form-label fw-bold">Terms</label>
              <textarea class="form-control w-100" placeholder="Terms and conditions - late fees, payment methods, delivery schedule, etc." name="terms_conditions" id="terms_conditions" rows="2" style="min-width: 100%;"><?= $isEditMode && isset($document['terms_conditions']) ? htmlspecialchars($document['terms_conditions']) : "1. This quotation is valid for 30 days from the date of issue.
2. Prices are subject to change without prior notice.
3. Payment terms: 50% advance, balance upon delivery." ?></textarea>
            </div>

            <!-- Notes -->
            <div class="mb-4">
              <label class="form-label fw-bold">Notes</label>
              <textarea class="form-control w-110" placeholder="Notes - any relevant information not already covered." name="notes" id="notes" rows="4" style="min-width: 100%;"><?= $isEditMode && isset($document['notes']) ? htmlspecialchars($document['notes']) : '' ?></textarea>
            </div>

            <!-- Authorized Signature -->
            <div class="mb-4">
                <label class="form-label fw-bold">Authorized By</label>
                <?php
                // Get current user
                $currentUser = Auth::getUser();
                $hasSignature = !empty($currentUser['signature_image']);
                ?>
                
                <?php if ($hasSignature): ?>
                <!-- Signature placeholder (shown by default) -->
                <div id="signature-placeholder" class="border p-2" style="cursor: pointer; border-radius: 0;" title="Click to add your signature">
                  <div class="text-muted py-2 px-1">
                    <i class="fas fa-signature me-2"></i> Click to add signature
                  </div>
                </div>
                
                <!-- Signature preview (shown when selected) -->
                <div id="signature-preview" class="mt-2" style="display: none;">
                  <div class="border p-2" style="border-radius: 0;">
                    <div class="d-flex align-items-center">
                      <img src="/Document_Management_System/uploads/signatures/<?= $currentUser['signature_image'] ?>" alt="Your signature" class="img-fluid" style="max-height: 60px;">
                      <button type="button" class="btn btn-sm btn-outline-danger ms-2" id="removeSignatureBtn" style="border-radius: 0;">
                        <i class="fas fa-times"></i>
                      </button>
                    </div>
                  </div>
                  <input type="hidden" name="signature_image" id="signature_image" value="">
                  <input type="hidden" name="authorized_signature" value="<?= htmlspecialchars($currentUser['first_name'] . ' ' . $currentUser['last_name']) ?>">
                </div>
                <?php else: ?>
                <div class="alert alert-info">
                  <i class="fas fa-info-circle me-2"></i> <a href="/Document_Management_System/users/profile.php" target="_blank">Upload your signature</a> in your profile to use it in documents.
                </div>
                <?php endif; ?>
              </div>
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
    
      <!-- Spacer column -->
      <div class="col-md-1"></div>
    
      <!-- Totals Section -->
      <div class="col-md-4">
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <table class="totals-table" style="width: 100%; table-layout: fixed;">
                <tr>
                  <td style="width: 35%;">Subtotal:</td>
                  <td style="width: 65%;"><input type="text" class="form-control text-end totals-field" id="subtotal" name="subtotal" value="<?= $isEditMode && isset($document['subtotal']) ? number_format($document['subtotal'], 2) : '0.00' ?>" readonly style="width: 100%;"></td>
                </tr>
              <?php
              // Always show discount row when editing a document with discount
              $showDiscountRow = $isEditMode && isset($document['discount_amount']) && $document['discount_amount'] > 0;
              
              // Fix discount rate calculation to use correct value
              $discountRate = 0;
              // Initialize discount type to percentage by default
              $discountType = 'percentage';
              
              if ($isEditMode && isset($document['discount_amount'])) {
                if (isset($document['discount_type']) && $document['discount_type'] === 'fixed') {
                  // For fixed discount, just show the amount
                  $discountRate = $document['discount_amount'];
                  $discountType = 'fixed';
                } else {
                  // For percentage discount, calculate percentage if subtotal exists
                  if ($document['subtotal'] > 0) {
                    $discountRate = ($document['discount_amount'] / $document['subtotal']) * 100;
                  }
                }
              }
              ?>
              <tr id="discount-row" style="<?= $showDiscountRow ? '' : 'display: none;' ?>">
                  <td style="width: 35%;">Discount:</td>
                  <td style="width: 65%;">
                    <div class="input-group" style="width: 100%;">
                      <input type="number" class="form-control text-end totals-field" step="0.01" id="discount_rate" name="discount_rate" value="<?= $discountRate ?>" style="width: 70%;">
                      <span class="input-group-text discount-type" id="discount-type-toggle" style="cursor: pointer; border-top-right-radius: 5px; border-bottom-right-radius: 5px; width: 30%; background-color: #f8f9fa;"><?= $discountType === 'fixed' ? 'KES' : '%' ?></span>
                      <input type="hidden" id="discount_type" name="discount_type" value="<?= $discountType ?>">
                      <input type="hidden" id="discount_type_select" name="discount_type_select" value="<?= $discountType ?>">
                    </div>
                  </td>
                </tr>
              <?php
              // Always show tax row when editing a document with tax
              $showTaxRow = $isEditMode && isset($document['tax_amount']) && $document['tax_amount'] > 0;
              ?>
              <tr id="tax-row" style="<?= $showTaxRow ? '' : 'display: none;' ?>">
                <td style="width: 35%;">Tax:</td>
                <td style="width: 65%;">
                  <div class="input-group" style="width: 100%;">
                    <?php
                      // Determine tax type
                      $taxType = 'percentage';
                      if ($isEditMode && isset($document['tax_type']) && $document['tax_type'] === 'fixed') {
                        $taxType = 'fixed';
                      }
                      
                      // Calculate tax rate for percentage display
                      $taxRateValue = '16';
                      if ($isEditMode && isset($document['tax_amount']) && ($document['subtotal'] - $document['discount_amount']) > 0) {
                        $taxRateValue = ($document['tax_amount'] / ($document['subtotal'] - $document['discount_amount']) * 100);
                      }
                      
                      // Get tax amount for fixed display
                      $taxAmountValue = '0.00';
                      if ($isEditMode && isset($document['tax_amount'])) {
                        $taxAmountValue = $document['tax_amount'];
                      }
                    ?>
                    <!-- Tax Rate Input (for percentage) -->
                    <input type="number" class="form-control text-end totals-field" step="0.01" id="tax_rate" name="tax_rate" 
                           value="<?= $taxRateValue ?>" style="width: 70%;<?= $taxType === 'fixed' ? ' display: none;' : '' ?>">
                    
                    <!-- Tax Amount Input (for fixed) -->
                    <input type="number" class="form-control text-end totals-field" step="0.01" id="tax_amount_input" name="tax_amount_input" 
                           value="<?= $taxAmountValue ?>" style="width: 70%;<?= $taxType === 'percentage' ? ' display: none;' : '' ?>">
                    
                    <span class="input-group-text tax-type" id="tax-type-toggle" style="cursor: pointer; border-top-right-radius: 5px; border-bottom-right-radius: 5px; width: 30%; background-color: #f8f9fa;"><?= $taxType === 'fixed' ? 'KES' : '%' ?></span>
                    <input type="hidden" id="tax_type" name="tax_type" value="<?= $taxType ?>">
                    <input type="hidden" id="tax_amount_value" name="tax_amount_value" value="<?= $taxAmountValue ?>">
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
                
                // If the shipping amount is suspiciously small (e.g., 5 instead of 5000),
                // check if it might be a formatting issue
                if ($shippingAmount < 100 && $document['total_amount'] > 10000) {
                  // This might be a case where the shipping should be much larger
                  error_log("Shipping amount seems too small compared to total. Original: {$shippingAmount}");
                  
                  // Look for shipping amount in the document notes or other fields
                  if (!empty($document['notes']) && preg_match('/shipping.*?(\d{1,3}(,\d{3})*(\.\d+)?)/i', $document['notes'], $matches)) {
                    $possibleShipping = (float)str_replace(',', '', $matches[1]);
                    if ($possibleShipping > $shippingAmount) {
                      $shippingAmount = $possibleShipping;
                      error_log("Found larger shipping amount in notes: {$shippingAmount}");
                    }
                  }
                }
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
                <td style="width: 35%;">Shipping:</td>
                <td style="width: 65%;"><input type="text" class="form-control text-end totals-field" id="shipping_amount" name="shipping_amount" value="<?= $formattedShippingAmount ?>" style="width: 100%;"></td>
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
                <td style="width: 35%;"><strong>Total:</strong></td>
                <td style="width: 65%;"><input type="text" class="form-control text-end fw-bold totals-field" id="total_amount" name="total_amount" value="<?= $isEditMode && isset($document['total_amount']) ? number_format($document['total_amount'], 2) : '0.00' ?>" readonly style="width: 100%;"></td>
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
    
    <!-- Hidden fields for calculated values -->
    <input type="hidden" id="subtotal_value" name="subtotal_value" value="<?= $isEditMode && isset($document['subtotal']) ? $document['subtotal'] : '0.00' ?>">
    <input type="hidden" id="discount_amount_value" name="discount_amount_value" value="<?= $isEditMode && isset($document['discount_amount']) ? $document['discount_amount'] : '0.00' ?>">
    <input type="hidden" id="tax_amount_value" name="tax_amount_value" value="<?= $isEditMode && isset($document['tax_amount']) ? $document['tax_amount'] : '0.00' ?>">
    <input type="hidden" id="shipping_amount_value" name="shipping_amount_value" value="<?= $isEditMode && isset($document['shipping_amount']) ? $document['shipping_amount'] : '0.00' ?>">
    <input type="hidden" id="total_value" name="total_value" value="<?= $isEditMode && isset($document['total_amount']) ? $document['total_amount'] : '0.00' ?>">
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
  // Global logo preview function (must be outside DOMContentLoaded to be accessible from HTML)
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

  // Function to update header widths based on input fields
  function updateHeaderWidths() {
    const lineItems = document.querySelectorAll('.line-item');
    if (!lineItems || lineItems.length === 0) return;
    
    const firstItem = lineItems[0];
    
    // Get column elements from the first line item
    const itemCol = firstItem.querySelector('.col-md-5');
    const qtyCol = firstItem.querySelector('.item-quantity')?.closest('.col-md-2');
    const rateCol = firstItem.querySelector('.item-price')?.closest('.col-md-2');
    const amountCol = firstItem.querySelector('.item-total')?.closest('.col-md-2');
    const actionCol = firstItem.querySelector('.remove-line-item')?.closest('.col-md-1');
    
    // Get header columns
    const itemHeader = document.querySelector('[name="item_header"]')?.closest('.col-md-5');
    const qtyHeader = document.querySelector('[name="quantity_header"]')?.closest('.col-md-2');
    const rateHeader = document.querySelector('.item-rate-header');
    const amountHeader = document.querySelector('.item-amount-header');
    const actionHeader = document.querySelector('.row.mb-3.pb-2.bg-dark-navy')?.lastElementChild;
  }
  
  // Wait for DOM to be fully loaded before initializing
  document.addEventListener('DOMContentLoaded', function() {
    // Define all UI elements at the beginning
    // Totals section elements
    const taxRow = document.getElementById('tax-row');
    const discountRow = document.getElementById('discount-row');
    const shippingRow = document.getElementById('shipping-row');
    const taxRateInput = document.getElementById('tax_rate');
    const taxTypeInput = document.getElementById('tax_type');
    const discountRateInput = document.getElementById('discount_rate');
    const discountTypeInput = document.getElementById('discount_type');
    const shippingInput = document.getElementById('shipping_amount');
    const subtotalInput = document.getElementById('subtotal');
    const totalInput = document.getElementById('total_amount');
    
    // Button elements
    const addTaxBtn = document.getElementById('add-tax');
    const addDiscountBtn = document.getElementById('add-discount');
    const addShippingBtn = document.getElementById('add-shipping');
    const taxTypeToggle = document.getElementById('tax-type-toggle');
    const discountTypeToggle = document.getElementById('discount-type-toggle');
    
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
                
                // Update the to_details hidden field with client name
                const toDetailsField = document.getElementById('to_details');
                if (toDetailsField) {
                  toDetailsField.value = clientName;
                }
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
    
    // Line Items
    // Defer binding until DOM is fully ready
    document.addEventListener('DOMContentLoaded', function() {
      const itemsContainer = document.getElementById('items-container');
      const addLineItemBtn = document.getElementById('add-line-item');
      const lineItemTemplate = document.getElementById('line-item-template');
      const emptyLineItem = document.getElementById('empty-line-item');
      const form = document.querySelector('form');

      if (!addLineItemBtn || !itemsContainer || !lineItemTemplate) {
        console.warn('Quotation edit JS: required elements not found.');
        return;
      }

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

      // Initial totals calculation when page loads
      if (typeof updateTotals === 'function') {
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
        try {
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
          
          // Store raw values in data attributes for accurate calculations
          totalInput.dataset.rawValue = total.toFixed(2);
          priceInput.dataset.rawValue = price.toFixed(2);
          quantityInput.dataset.rawValue = quantity.toString();
          
          // Adjust the Amount field width to match or exceed the Rate field width
          const priceWidth = priceInput.offsetWidth;
          const minAmountWidth = Math.max(priceWidth, 100); // At least as wide as the Rate field or 100px
          totalInput.style.minWidth = minAmountWidth + 'px';
          
          // Also adjust based on content
          adjustInputWidth(totalInput);
          
          // Update header widths to match input fields
          updateHeaderWidths();
          
          updateTotals();
        } catch (error) {
          console.error('Error in calculateLineTotal:', error);
        }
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
      try {
        const form = document.querySelector('form');
        const subtotalInput = document.getElementById('subtotal');
        const taxRateInput = document.getElementById('tax_rate');
        const taxTypeInput = document.getElementById('tax_type');
        const discountInput = document.getElementById('discount_rate');
        const discountTypeInput = document.getElementById('discount_type');
        const shippingInput = document.getElementById('shipping_amount');
        const totalInput = document.getElementById('total_amount');
        
        // These variables are now defined at the top of the document ready function
        // Table rows used for visibility checks
        const taxRow = document.getElementById('tax-row');
        const discountRow = document.getElementById('discount-row');
        const shippingRow = document.getElementById('shipping-row');
        
        // Check if we're in edit mode with existing values
        const isEditMode = <?= $isEditMode ? 'true' : 'false' ?>;
        const originalTotal = <?= $isEditMode && isset($document['total_amount']) ? floatval($document['total_amount']) : '0' ?>;
        const originalSubtotal = <?= $isEditMode && isset($document['subtotal']) ? floatval($document['subtotal']) : '0' ?>;
        const originalDiscount = <?= $isEditMode && isset($document['discount_amount']) ? floatval($document['discount_amount']) : '0' ?>;
        const originalTax = <?= $isEditMode && isset($document['tax_amount']) ? floatval($document['tax_amount']) : '0' ?>;
        const originalShipping = <?= $isEditMode && isset($document['shipping_amount']) ? floatval($document['shipping_amount']) : '0' ?>;
        
        // Get all line item totals
        const lineTotals = [];
        document.querySelectorAll('.item-total').forEach(function(totalField) {
          // Use the raw value from data attribute if available, otherwise parse the display value
          let value;
          if (totalField.dataset.rawValue) {
            value = parseFloat(totalField.dataset.rawValue) || 0;
          } else {
            // Remove any currency symbols, commas, and other non-numeric characters
            value = parseFloat(totalField.value.replace(/[^0-9.]/g, '')) || 0;
            // Store the raw value for future use
            totalField.dataset.rawValue = value.toFixed(2);
          }
          lineTotals.push(value);
        });
        
        // Calculate subtotal
        const subtotal = lineTotals.reduce((sum, total) => sum + total, 0);
        
        console.log('Line totals:', lineTotals);
        console.log('Calculated subtotal:', subtotal);
        
        // If we're in edit mode and the line items haven't changed, use the original values
        // But still allow for tax, discount and shipping changes
        let subtotalValue = subtotal;
        if (isEditMode && Math.abs(subtotal - originalSubtotal) < 0.01) {
          console.log('Using original subtotal but allowing tax/discount/shipping changes');
          subtotalValue = originalSubtotal;
          subtotalInput.value = originalSubtotal.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
          });
          // Don't return here - continue with calculations for tax/discount/shipping
        } else {
          // Update subtotal display with thousands separator
          subtotalInput.value = subtotal.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
          });
        }
        
        // Store raw subtotal value in data attribute
        subtotalInput.dataset.rawValue = subtotalValue.toFixed(2);
        
        // Create or update hidden field for subtotal
        updateOrCreateHiddenField('subtotal_value', subtotalValue.toFixed(2), form);
        
        // Get tax rate/amount and discount
        // We'll get the actual tax value later when we need it
        const taxType = taxTypeInput.value || 'percentage'; // Default to percentage if not specified
      
      // Get tax value for logging
      let taxValue = 0;
      if (taxRateInput) {
        if (taxType === 'fixed' && taxRateInput.dataset.rawValue) {
          taxValue = parseFloat(taxRateInput.dataset.rawValue) || 0;
        } else {
          taxValue = parseFloat(taxRateInput.value.replace(/[^0-9.]/g, '')) || 0;
        }
      }
      console.log(`Tax rate: ${taxValue}, type: ${taxType}`);
      
      // Only apply discount if the discount row is visible
      let discount = 0;
      if (discountRow && discountRow.style.display !== 'none') {
        // Use the raw value from data attribute if it's a fixed amount, otherwise parse the input value
        if (discountTypeInput.value === 'fixed' && discountInput.dataset.rawValue) {
          discount = parseFloat(discountInput.dataset.rawValue) || 0;
        } else {
          discount = parseFloat(discountInput.value.replace(/[^0-9.]/g, '')) || 0;
        }
      }
      const discountType = discountTypeInput.value || 'percentage';
      
      console.log(`Discount: ${discount}%, type: ${discountType}`);
      
      // Only apply shipping if the shipping row is visible
      let shipping = 0;
      
      if (shippingRow && shippingRow.style.display !== 'none') {
        // First check if this is the initial load in edit mode with a known shipping amount
        if (isEditMode && originalShipping > 0 && !shippingInput.dataset.initialized) {
          // Use the original shipping amount from the database
          shipping = originalShipping;
          console.log(`Using original shipping amount on first load: ${shipping}`);
          
          // Format the shipping input with proper formatting including thousands separators
          shippingInput.value = shipping.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
          });
          
          // Mark as initialized to prevent overriding user changes
          shippingInput.dataset.initialized = 'true';
        } else {
          // Clean the shipping input value (remove currency symbols and commas)
          const rawValue = shippingInput.value.replace(/[^0-9.]/g, '');
          shipping = parseFloat(rawValue) || 0;
          
          console.log(`Shipping amount from input: ${shipping}`);
          
          // If the shipping amount is suspiciously small (e.g., 5 instead of 5000),
          // check if there's an original shipping amount that's much larger
          if (isEditMode && originalShipping > 0 && shipping < 100 && originalShipping > 1000) {
            console.log(`Shipping amount looks too small (${shipping}), using original: ${originalShipping}`);
            shipping = originalShipping;
            
            // Update the input field with the corrected value
            shippingInput.value = shipping.toLocaleString('en-US', {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
            });
          }
        }
        
        // Always ensure the shipping input has proper formatting
        if (shipping > 0 && !shippingInput.value.includes(',')) {
          shippingInput.value = shipping.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
          });
        }
        
        // Store raw shipping value in data attribute
        shippingInput.dataset.rawValue = shipping.toFixed(2);
      }
      
      // Calculate discount amount
      let discountAmount = 0;
      if (discountRow && discountRow.style.display !== 'none') {
        if (discountType === 'percentage') {
          discountAmount = subtotal * (discount / 100);
          console.log(`Calculating discount as percentage: ${discount}% of ${subtotal} = ${discountAmount}`);
        } else {
          // For fixed discount, use the value directly
          discountAmount = discount;
          console.log(`Using fixed discount amount: ${discountAmount}`);
        }
        
        // Store the raw value for calculations, but don't format the input field
        // This prevents parsing errors with commas in numeric fields
        if (discountType === 'fixed') {
          // Store the raw value in a data attribute for calculations
          discountRateInput.dataset.rawValue = parseFloat(discountRateInput.value) || 0;
        }
      }
      
      // Store discount amount in hidden field
      updateOrCreateHiddenField('discount_amount_value', discountAmount.toFixed(2), form);
      
      // Only apply tax if the tax row is visible
      let taxAmount = 0;
      if (taxRow && taxRow.style.display !== 'none') {
        // Get tax value - use raw value from data attribute if it's fixed, otherwise parse input
        let taxValue = 0;
        if (taxType === 'fixed' && taxRateInput.dataset.rawValue) {
          taxValue = parseFloat(taxRateInput.dataset.rawValue) || 0;
        } else {
          taxValue = parseFloat(taxRateInput.value.replace(/[^0-9.]/g, '')) || 0;
        }
        
        if (taxType === 'percentage') {
          // Apply discount before calculating tax, but don't tax shipping
          const taxableAmount = subtotal - discountAmount;
          taxAmount = taxableAmount * (taxValue / 100);
          console.log(`Calculating tax as percentage: ${taxValue}% of ${taxableAmount} = ${taxAmount}`);
        } else {
          // For fixed tax, use the value directly
          taxAmount = taxValue;
          console.log(`Using fixed tax amount: ${taxAmount}`);
        }
        
        // Store the raw value for calculations, but don't format the input field
        // This prevents parsing errors with commas in numeric fields
        if (taxType === 'fixed') {
          // Store the raw value in a data attribute for calculations
          taxRateInput.dataset.rawValue = parseFloat(taxRateInput.value) || 0;
        }
      }
      
      // Update tax amount display
      if (taxAmountDisplay) {
        taxAmountDisplay.value = formatCurrency(taxAmount);
      }
      
      // Update visible tax amount field
      const taxAmountField = document.getElementById('tax_amount');
      if (taxAmountField) {
        taxAmountField.value = formatCurrency(taxAmount);
      }
      
      // Update hidden tax amount field for form submission
      updateOrCreateHiddenField('tax_amount_value', taxAmount.toFixed(2), form);
      
      // Show tax amount row if tax is applied
      const taxAmountRow = document.getElementById('tax-amount-row');
      if (taxAmountRow) {
        taxAmountRow.style.display = taxAmount > 0 ? '' : 'none';
      }
      
      // Store shipping amount in hidden field
      updateOrCreateHiddenField('shipping_amount_value', shipping.toFixed(2), form);
      
      // Calculate total: subtotal - discount + tax + shipping
      const total = subtotal - discountAmount + taxAmount + shipping;
      console.log('Final calculation:', {
        subtotal: subtotal,
        discountType: discountType,
        discountValue: discount,
        discountAmount: discountAmount,
        taxType: taxType,
        taxValue: taxValue,
        taxAmount: taxAmount,
        shipping: shipping,
        total: total
      });
      
      // Store the raw shipping value for calculations
      if (shipping > 0 && shippingInput) {
        shippingInput.dataset.rawValue = shipping.toFixed(2);
      }
      
      // Format total with thousands separator
      totalInput.value = total.toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      });
      
      // Store raw total value in data attribute
      totalInput.dataset.rawValue = total.toFixed(2);
      
      // Store total in hidden field
      updateOrCreateHiddenField('total_value', total.toFixed(2), form);
      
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
    
    // Add event listeners for tax, discount, and amount paid
    // These variables are already defined at the top of the function
    
    // Add event listeners for shipping amount
    if (shippingInput) {
      // Format the shipping amount on load if it has a value
      if (shippingInput.value && parseFloat(shippingInput.value) > 0) {
        // Format with thousands separator for display
        const formattedValue = parseFloat(shippingInput.value).toLocaleString('en-US', {
          minimumFractionDigits: 2,
          maximumFractionDigits: 2
        });
        shippingInput.value = formattedValue;
      }
      
      shippingInput.addEventListener('input', function() {
        try {
          // When user types, store the raw numeric value
          const rawValue = this.value.replace(/[^0-9.]/g, '');
          const numericValue = parseFloat(rawValue);
          
          if (!isNaN(numericValue)) {
            // Format with thousands separator for display
            const formattedValue = numericValue.toLocaleString('en-US', {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
            });
            this.value = formattedValue;
          }
          
          // Update totals after formatting
          updateTotals();
        } catch (error) {
          console.error('Error in shipping input handler:', error);
        }
      });
    }
    
    // Add tax rate input event listener
    if (taxRateInput) {
      taxRateInput.addEventListener('input', updateTotals);
    }
    
    if (discountRateInput) {
      discountRateInput.addEventListener('input', function() {
        // Format with plain numbers without currency prefix
        const value = parseFloat(this.value) || 0;
        this.value = value.toFixed(2);
        updateTotals();
      });
    }
    
    if (shippingInput) {
      shippingInput.addEventListener('input', function() {
        // Format with plain numbers without currency prefix
        const value = parseFloat(this.value.replace(/[^0-9.]/g, '')) || 0;
        this.value = value.toFixed(2);
        updateTotals();
      });
    }
    
    // Toggle type handlers
    // Handle tax type toggle
    if (taxTypeToggle) {
      // Toggle between percentage and fixed amount
      taxTypeToggle.addEventListener('click', function() {
        const currentType = taxTypeInput.value;
        const newType = currentType === 'percentage' ? 'fixed' : 'percentage';
        
        // Update the toggle text
        taxTypeToggle.textContent = newType === 'percentage' ? '%' : 'KES';
        
        // Get the current value
        const currentValue = parseFloat(taxRateInput.value) || 0;
        
        // Calculate taxable amount (subtotal - discount)
        const subtotalValue = parseFloat(document.getElementById('subtotal').dataset.rawValue || 
                            document.getElementById('subtotal').value.replace(/[^0-9.]/g, '')) || 0;
        const discountValue = parseFloat(document.getElementById('discount_amount_value')?.value || 0);
        const taxableAmount = subtotalValue - discountValue;
        
        // Get references to both input fields
        const taxRateField = document.getElementById('tax_rate');
        const taxAmountField = document.getElementById('tax_amount_input');
        
        // Toggle visibility of fields based on type
        if (newType === 'percentage') {
          taxRateField.style.display = '';
          taxAmountField.style.display = 'none';
        } else {
          taxRateField.style.display = 'none';
          taxAmountField.style.display = '';
        }
        
        // Convert the value based on the new type
        if (newType === 'fixed' && currentType === 'percentage') {
          // Convert from percentage to fixed amount
          if (currentValue > 0 && taxableAmount > 0) {
            const fixedAmount = (currentValue / 100) * taxableAmount;
            taxRateInput.value = fixedAmount.toFixed(2);
          }
        } else if (newType === 'percentage' && currentType === 'fixed') {
          // Convert from fixed amount to percentage
          if (currentValue > 0 && taxableAmount > 0) {
            const percentageAmount = (currentValue / taxableAmount) * 100;
            taxRateInput.value = percentageAmount.toFixed(2);
          } else {
            // Default to 16% VAT if converting to percentage
            taxRateInput.value = '16';
          }
        }
        
        // Update the hidden input
        taxTypeInput.value = newType;
        
        // Also update the hidden select value for compatibility
        const taxTypeSelectInput = document.getElementById('tax_type_select');
        if (taxTypeSelectInput) {
          taxTypeSelectInput.value = newType;
        }
        
        // Update totals
        updateTotals();
      });
    }
    
    // Handle discount type toggle
    if (discountTypeToggle) {
      // Toggle between percentage and fixed amount
      discountTypeToggle.addEventListener('click', function() {
        const currentType = discountTypeInput.value;
        const newType = currentType === 'percentage' ? 'fixed' : 'percentage';
        
        // Update the toggle text
        discountTypeToggle.textContent = newType === 'percentage' ? '%' : 'KES';
        
        // Get the current value
        const currentValue = parseFloat(discountRateInput.value) || 0;
        
        // Get the subtotal value
        const subtotalValue = parseFloat(document.getElementById('subtotal').dataset.rawValue || 
                            document.getElementById('subtotal').value.replace(/[^0-9.]/g, '')) || 0;
        
        // Convert the value based on the new type
        if (newType === 'fixed' && currentType === 'percentage') {
          // Convert from percentage to fixed amount
          if (currentValue > 0 && subtotalValue > 0) {
            const fixedAmount = (currentValue / 100) * subtotalValue;
            discountRateInput.value = fixedAmount.toFixed(2);
          }
        } else if (newType === 'percentage' && currentType === 'fixed') {
          // Convert from fixed amount to percentage
          if (currentValue > 0 && subtotalValue > 0) {
            const percentageAmount = (currentValue / subtotalValue) * 100;
            discountRateInput.value = percentageAmount.toFixed(2);
          }
        }
        
        // Update the hidden input
        discountTypeInput.value = newType;
        
        // Also update the hidden select value for compatibility
        const discountTypeSelectInput = document.getElementById('discount_type_select');
        if (discountTypeSelectInput) {
          discountTypeSelectInput.value = newType;
        }
        
        // Update totals
        updateTotals();
      });
    }
    
    
    // Toggle visibility of tax, discount, and shipping rows
    if (addTaxBtn) {
      addTaxBtn.addEventListener('click', function() {
        if (taxRow) {
          taxRow.style.display = '';
          this.style.opacity = '0.5';
          updateTotals();
        }
      });
    }
    
    if (addDiscountBtn) {
      addDiscountBtn.addEventListener('click', function() {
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
    
    if (addShippingBtn) {
      addShippingBtn.addEventListener('click', function() {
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
    
    // Helper function to create or update hidden fields
    function updateOrCreateHiddenField(fieldName, fieldValue, parentElement) {
      try {
        let hiddenField = document.getElementById(fieldName);
        if (!hiddenField) {
          // Create hidden field if it doesn't exist
          hiddenField = document.createElement('input');
          hiddenField.type = 'hidden';
          hiddenField.id = fieldName;
          hiddenField.name = fieldName;
          
          // Append to parent element or form if parent not specified
          if (parentElement) {
            if (typeof parentElement.appendChild === 'function') {
              parentElement.appendChild(hiddenField);
            } else {
              // If parentElement is not a DOM element, append to form
              form.appendChild(hiddenField);
            }
          } else {
            form.appendChild(hiddenField);
          }
        }
        hiddenField.value = fieldValue;
        return hiddenField;
      } catch (error) {
        console.error('Error in updateOrCreateHiddenField:', error);
        return null;
      }
    }
    
    // Form validation and submission handling
    if (form) {
      form.addEventListener('submit', function(event) {
        try {
          // Make sure at least one line item exists
          if (itemsContainer && itemsContainer.children.length === 0) {
            event.preventDefault();
            alert('Please add at least one line item to the quotation.');
            return;
          }
          
          // Update totals one final time before submission
          updateTotals();
          
          // Ensure all calculated values are properly captured in hidden fields
          const subtotalInput = document.getElementById('subtotal');
          const totalInput = document.getElementById('total_amount');
          
          // Get raw values from data attributes or parse from display values
          const subtotalRaw = subtotalInput.dataset.rawValue || parseFloat(subtotalInput.value.replace(/[^0-9.]/g, '')).toFixed(2);
          const totalRaw = totalInput.dataset.rawValue || parseFloat(totalInput.value.replace(/[^0-9.]/g, '')).toFixed(2);
          
          // Update hidden fields with raw values
          updateOrCreateHiddenField('subtotal_value', subtotalRaw, form);
          updateOrCreateHiddenField('total_value', totalRaw, form);
          
          // Get values from other hidden fields
          const discountAmountRaw = document.getElementById('discount_amount_value')?.value || '0.00';
          const taxAmountRaw = document.getElementById('tax_amount_value')?.value || '0.00';
          const shippingAmountRaw = document.getElementById('shipping_amount_value')?.value || '0.00';
          
          // Log form data before submission
          console.log('Form data before submission:', {
            subtotal: subtotalRaw,
            discount: discountAmountRaw,
            tax: taxAmountRaw,
            shipping: shippingAmountRaw,
            total: totalRaw
          });
          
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
        } catch (error) {
          console.error('Error in form submission handler:', error);
        }
      });
    }
    
    // Apply consistent padding and auto-resize to totals section fields
    const fieldIds = ['subtotal', 'tax_rate', 'discount_rate', 'shipping_amount', 'total_amount', 'amount_paid', 'balance_due', 'tax_amount'];
    
    // Process each field if it exists
    fieldIds.forEach(id => {
      const field = document.getElementById(id);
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
        
        // Create a MutationObserver to watch for attribute changes
        if (typeof MutationObserver !== 'undefined') {
          const observer = new MutationObserver(mutations => {
            mutations.forEach(mutation => {
              if (mutation.type === 'attributes' && mutation.attributeName === 'value') {
                adjustInputWidth(field);
              }
            });
          });
          
          observer.observe(field, { attributes: true });
        }
      }
    });
  });
  
  // Logo preview function (global scope)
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

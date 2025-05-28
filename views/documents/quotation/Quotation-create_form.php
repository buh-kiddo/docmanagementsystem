<?php
// Quotation Creation Form Template
// This template is specifically for creating new Quotations
// It provides a full-featured form with all fields editable

// Include Auth class to get user information
require_once __DIR__ . '/../../../includes/Auth.php';
require_once __DIR__ . '/../../../models/User.php';

// Get shipping address from URL parameters if available
$shippingAddress = isset($_GET['shipping_address']) ? $_GET['shipping_address'] : '';

// Enable debugging for form submission
$debug = true;

// Create a debug log file for form submission
if ($debug) {
    $logFile = __DIR__ . '/../../../logs/quotation_form_debug.log';
    $logDir = dirname($logFile);
    
    // Create logs directory if it doesn't exist
    if (!file_exists($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    // Log form submission data
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $logData = "\n\n" . date('Y-m-d H:i:s') . " - Quotation Form Submission\n";
        $logData .= "POST Data:\n" . print_r($_POST, true) . "\n";
        $logData .= "FILES Data:\n" . print_r($_FILES, true) . "\n";
        file_put_contents($logFile, $logData, FILE_APPEND);
    }
}

// Start output buffering to capture the form content
ob_start();
?>

<div class="container-fluid py-4">
  <!-- Client suggestions popup that will be positioned absolutely -->
  <div id="client-suggestions-popup" class="client-suggestions-popup">
    <div id="client-suggestions" class="client-suggestions-content"></div>
  </div>
  
  <!-- Important: enctype="multipart/form-data" is required for file uploads -->
  <form method="post" action="/Document_Management_System/documents/create.php" class="needs-validation" enctype="multipart/form-data" novalidate>
    <!-- Hidden Fields -->
    <input type="hidden" name="document_type" value="Quotation">
    <input type="hidden" name="document_type_id" value="1">
    <input type="hidden" name="title" value="Quotation">
    <input type="hidden" name="to_type" value="client">
    <div class="document-editor">
      <div class="row mb-4">
        <div class="col-md-5">
          <div class="logo-container <?= !empty($company['logo']) ? 'has-logo' : '' ?>" id="logo-container" onclick="document.getElementById('logo-upload').click()" style="padding-left: 0; margin-left: 0; <?= !empty($company['logo']) ? 'border: none; background-color: transparent;' : '' ?>">
            <?php if (!empty($company['logo'])): ?>
            <?php 
              // Check if the logo file actually exists
              $logoPath = $_SERVER['DOCUMENT_ROOT'] . '/Document_Management_System/uploads/companies/' . $company['logo'];
              $logoUrl = file_exists($logoPath) 
                ? '/Document_Management_System/uploads/companies/' . htmlspecialchars($company['logo'])
                : '/Document_Management_System/assets/img/default-logo.png'; // Fallback to default logo
            ?>
            <img id="logo-preview" src="<?= $logoUrl ?>" class="img-fluid" style="max-height: 120px; max-width: 100%; object-fit: contain; display: block;" alt="Company Logo">
            <div class="placeholder" id="logo-placeholder" style="display: none;">
              <div class="text-muted"><i class="fas fa-plus me-2"></i>Add Your Logo</div>
            </div>
            <?php else: ?>
            <div class="placeholder" id="logo-placeholder">
              <div class="text-muted"><i class="fas fa-plus me-2"></i>Add Your Logo</div>
            </div>
            <img id="logo-preview" class="img-fluid" style="max-height: 120px; max-width: 100%; object-fit: contain; display: none;" alt="Your Logo">
            <?php endif; ?>
            <input type="file" id="logo-upload" name="logo" accept="image/*" class="d-none" onchange="previewLogo(event)">
            <!-- Hidden input to store the logo data -->
            <input type="hidden" id="logo-data-input" name="logo_data" value="<?= htmlspecialchars($company['logo'] ?? '') ?>">
          </div>
        </div>
        <div class="col-md-2"></div><!-- Spacer column -->
        <div class="col-md-5">
          <div class="text-end">
            <h1 class="document-title">Quotation</h1>
            <div class="quotation-number d-flex justify-content-end mt-4">
              <div class="input-group">
                <span class="input-group-text">#</span>
                <?php
                // Get the next document number in the format QUO-YYMMDD-XXX
                require_once __DIR__ . '/../../../models/Document.php';
                $document = new Document();
                $nextDocNumber = $document->getNextDocumentNumber('QUO');
                ?>
                <input class="form-control text-end" type="text" name="document_number" value="<?= $nextDocNumber ?>" id="document_number">
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row mt-5">
        <!-- Transaction Details section -->
        <div class="col-md-6">
          <!-- Transaction Details heading -->
          <div class="row mb-4">
            <div class="col-md-12">
              <input type="text" class="form-control-plaintext fw-bold" name="transaction_details_label" value="Transaction Details" style="font-size: 1.25rem; padding: 0;">
            </div>
          </div>
          
          <!-- Bill To section (full width) -->
          <div class="row mb-3">
            <div class="col-md-12">
              <input type="text" class="form-control-plaintext mt-2 mb-1" name="bill_to_heading" value="Bill To:" style="padding: 0;">
              <div class="position-relative">
                <textarea class="form-control" id="to_details" name="to_details" rows="1" placeholder="Start typing to see clients suggestions..." required><?= htmlspecialchars($_GET['walk_in_name'] ?? $_POST['walk_in_name'] ?? '') ?></textarea>
              </div>
              <input type="hidden" name="client_id" id="client_id" value="-1">
            </div>
          </div>
          
          <!-- From and Shipping Address in one row -->
          <div class="row mb-3">
            <!-- From section -->
            <div class="col-md-6">
              <input type="text" class="form-control-plaintext mt-2 mb-1" name="from_label" value="From" style="padding: 0;">
              <textarea class="form-control" rows="1" placeholder="Your Company info..." name="from_details"><?= htmlspecialchars($company['name'] ?? 'Company Name') ?></textarea>
              <input type="hidden" id="company_name" value="<?= htmlspecialchars($company['name'] ?? '')?>" readonly>
            </div>
            
            <!-- Shipping Address section -->
            <div class="col-md-6">
              <input type="text" class="form-control-plaintext mt-2 mb-1" name="shipping_address_label" value="Shipping Address" style="padding: 0;">
              <textarea class="form-control" rows="1" placeholder="Enter shipping address..." name="ship_to_details"><?= htmlspecialchars($shippingAddress) ?></textarea>
            </div>
          </div>
        </div>

        <!-- Document Info -->
        <div class="col-md-6">
          <div class="card mb-2 border-0 shadow-sm" style="border-radius: 5px;">
            <div class="card-header bg-light border-0">
              <input type="text" class="form-control-plaintext fw-bold" name="quotation_details_label" value="Quotation Details" style="font-size: 1.25rem; padding: 0;">
            </div>
            <div class="card-body">

              <div class="row mb-4">

                <div class="col-md-6">
                  <input type="text" class="form-control-plaintext mb-1" name="issue_date_label" value="Issue Date" style="padding: 0;">
                  <input type="date" class="form-control" id="issue_date" name="issue_date" value="<?= date('Y-m-d') ?>" required>
                </div>

                <div class="col-md-6">
                  <input type="text" class="form-control-plaintext mb-1" name="valid_until_label" value="Valid Until" style="padding: 0;">
                  <input type="date" class="form-control" id="valid_until" name="valid_until" value="<?= date('Y-m-d', strtotime('+30 days')) ?>" required>
                </div>

              </div>

              <div class="row mb-3">
                <div class="col-md-6">
                  <input type="text" class="form-control-plaintext mb-1" name="reference_label" value="Reference" style="padding: 0;">
                  <input type="text" class="form-control" id="reference" name="reference" placeholder="Ref number or PO box">
                </div>

                <div class="col-md-6">
                  <input type="text" class="form-control-plaintext mb-1" name="prepared_by_label" value="Prepared By" style="padding: 0;">
                  <?php
                  // Get the current user's name
                  $prepared_by = '';
                  
                  // First check if we can get the username from the session
                  if (!empty($_SESSION['username'])) {
                    $username = $_SESSION['username'];
                    
                    // Use the username as a fallback
                    $prepared_by = $username;
                    
                    // Special case for known user
                    if ($username === 'Davis' || $username === 'davis') {
                      $prepared_by = 'Davis Kivuva';
                    }
                  } else {
                    // If no username in session, try other methods
                    global $loggedInUser;
                    
                    if (isset($loggedInUser) && is_object($loggedInUser)) {
                      if (isset($loggedInUser->first_name) && isset($loggedInUser->last_name)) {
                        $prepared_by = $loggedInUser->first_name . ' ' . $loggedInUser->last_name;
                      }
                    }
                  }
                  ?>
                  <input type="text" class="form-control" id="prepared_by" name="prepared_by" value="<?= htmlspecialchars($prepared_by) ?>">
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
            <div class="col text-white">
              <input type="text" class="form-control-plaintext fw-bold text-white" value="Item" name="item_header" style="background-color: transparent;">
            </div>
            <div class="col-auto text-center quantity-column" style="min-width: 60px;">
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
                        
              <!-- Terms -->
              <div class="mb-4">
                <label class="form-label fw-bold">Terms</label>
                <textarea class="form-control w-100" placeholder="Terms and conditions - late fees, payment methods, delivery schedule, etc." name="terms_conditions" id="terms_conditions" rows="2" style="min-width: 100%;"></textarea>
              </div>
              
              <!-- Notes -->
              <div class="mb-4">
                <label class="form-label fw-bold">Notes</label>
                <textarea class="form-control w-110" placeholder="Notes - any relevant information not already covered." name="notes" id="notes" rows="3" style="min-width: 100%;"></textarea>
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
              <table class="totals-table" style="width: 100%; table-layout: fixed;">
                <tr>
                  <td style="width: 35%;">Subtotal:</td>
                  <td style="width: 65%;"><input type="text" class="form-control text-end totals-field" id="subtotal" name="subtotal" value="KES 0.00" readonly style="width: 100%;"></td>
                </tr>
                <tr id="discount-row" style="display: none;">
                  <td style="width: 35%;">Discount:</td>
                  <td style="width: 65%;">
                    <div class="input-group" style="width: 100%;">
                      <input type="number" class="form-control text-end totals-field mt-2" step="0.01" id="discount_rate" name="discount_rate" value="0" style="width: 70%;">
                      <span class="input-group-text discount-type mt-2" id="discount-type-toggle" style="cursor: pointer; border-top-right-radius: 5px; border-bottom-right-radius: 5px; width: 30%;">%</span>
                      <input type="hidden" id="discount_type" name="discount_type" value="percentage">
                    </div>
                  </td>
                </tr>
                <tr id="tax-row" style="display: none;">
                  <td style="width: 35%;">Tax Rate:</td>
                  <td style="width: 65%;">
                    <div class="input-group" style="width: 100%;">
                      <input type="number" class="form-control text-end totals-field mt-2" step="0.01" id="tax_rate" name="tax_rate" value="16" style="width: 70%;">
                      <span class="input-group-text tax-type mt-2" id="tax-type-toggle" style="cursor: pointer; border-top-right-radius: 5px; border-bottom-right-radius: 5px; width: 30%;">%</span>
                      <input type="hidden" id="tax_type" name="tax_type" value="percentage">
                    </div>
                  </td>
                </tr>
                <tr id="shipping-row" style="display: none;">
                  <td style="width: 35%;">Shipping:</td>
                  <td style="width: 65%;"><input type="text" class="form-control text-end totals-field mt-2" id="shipping_amount" name="shipping_amount" value="KES 0.00" style="width: 100%;"></td>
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
                  <td style="width: 65%;"><input type="text" class="form-control text-end fw-bold totals-field" id="total_amount" name="total_amount" value="KES 0.00" readonly style="width: 100%;"></td>
                </tr>

              </table>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Line Item Template -->
      <template id="line-item-template">
        <div class="row line-item mb-2 align-items-center">
          <div class="col">
            <textarea class="form-control item-description" name="item_description[]" rows="1" placeholder="Item description" required></textarea>
          </div>
          <div class="col-auto" style="min-width: 60px;">
            <input type="text" class="form-control text-center item-quantity" name="item_quantity[]" value="1" required>
          </div>
          <div class="col-auto" style="min-width: 100px;">
            <input type="text" class="form-control text-end item-price" name="item_unit_price[]" value="KES 0.00" required>
          </div>
          <div class="col-auto" style="min-width: 100px;">
            <input type="text" class="form-control text-end item-total" name="item_total[]" value="KES 0.00" readonly data-line-total="0.00">
          </div>
          <div class="col-auto" style="width: 28px;">
            <button type="button" class="btn btn-link text-danger remove-line-item p-0" style="visibility: hidden;">
              <i class="fas fa-times"></i>
            </button>
          </div>
        </div>
      </template>
      
      <!-- Submit Buttons -->
      <div class="row mt-4 mb-4">
        <div class="col-12 text-end">
          <input type="hidden" name="document_type_id" value="1"> 
          <button type="button" class="btn btn-outline-secondary me-2" onclick="window.history.back()">Cancel</button>
          <button type="submit" name="create_document" class="btn btn-primary">Create Quotation</button>
        </div>
      </div>
    </div>
  </form>
</div>

<script>
  //Function to update header widths based on input fields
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
    
    // Ensure the item description column takes the remaining width
    if (itemCol && itemHeader) {
      // Let the item description column naturally take the remaining space
      // by not setting a fixed width, just ensure it's using flex-grow
      itemHeader.style.flex = '1';
      itemCol.style.flex = '1';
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
        const logoDataInput = document.getElementById('logo-data-input');
        
        // Create a new image to get the dimensions
        const img = new Image();
        img.onload = function() {
          // Set the preview image source
          preview.src = e.target.result;
          preview.style.display = 'block';
          placeholder.style.display = 'none';
          
          // Adjust container if needed for very large images
          const logoContainer = document.getElementById('logo-container');
          if (logoContainer) {
            logoContainer.style.border = 'none';
            logoContainer.style.backgroundColor = 'transparent';
          }
          
          // Store the logo data in the hidden input field
          if (logoDataInput) {
            logoDataInput.value = e.target.result;
          }
          
          // Also store in localStorage for persistence across page reloads
          try {
            localStorage.setItem('companyLogo', e.target.result);
          } catch (e) {
            console.warn('Could not save logo to localStorage:', e);
          }
        };
        img.src = e.target.result;
      };
      reader.readAsDataURL(file);
    }
  }
  
  // Check for saved logo in localStorage on page load
  document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, setting up client suggestions');
    
    // Initialize header widths
    setTimeout(updateHeaderWidths, 100);
    
    // Add resize event listener to update header widths when window size changes
    window.addEventListener('resize', updateHeaderWidths);
    
    // Set up MutationObserver to detect changes in input values
    const itemsContainer = document.getElementById('items-container');
    if (itemsContainer) {
      const observer = new MutationObserver(function(mutations) {
        updateHeaderWidths();
      });
      
      observer.observe(itemsContainer, {
        childList: true,
        subtree: true,
        characterData: true,
        attributes: true,
        attributeFilter: ['style', 'value']
      });
    }
    
    const savedLogo = localStorage.getItem('companyLogo');
    if (savedLogo && !document.getElementById('logo-preview').src) {
      const preview = document.getElementById('logo-preview');
      const placeholder = document.getElementById('logo-placeholder');
      const logoDataInput = document.getElementById('logo-data-input');
      
      if (preview && placeholder) {
        preview.src = savedLogo;
        preview.style.display = 'block';
        placeholder.style.display = 'none';
        
        if (logoDataInput) {
          logoDataInput.value = savedLogo;
        }
      }
    }
    
    // Initialize the form
    // Initialize header widths after a short delay to ensure all elements are rendered
    setTimeout(updateHeaderWidths, 100);
    
    // Client search suggestions functionality
    setupClientSuggestions();
    
    // Line Items setup
    setupLineItems();
    
    
  });
  
  
  // Function to set up client suggestions
  function setupClientSuggestions() {
    const toDetailsField = document.getElementById('to_details');
    const clientSuggestions = document.getElementById('client-suggestions');
    const clientSuggestionsPopup = document.getElementById('client-suggestions-popup');
    let currentHighlightedIndex = -1;
    let suggestionItems = [];
    
    if (toDetailsField && clientSuggestions && clientSuggestionsPopup) {
      console.log('Found to_details and client-suggestions elements');
      
      // Function to select a client from suggestions
      function selectClient(item) {
        const id = item.getAttribute('data-id');
        const name = item.getAttribute('data-name');
        const address = item.getAttribute('data-address');
        const email = item.getAttribute('data-email');
        const phone = item.getAttribute('data-phone');
        
        console.log('Selected client:', name);
        
        // Set only the client name in the textarea
        toDetailsField.value = name;
        
        // Set the client ID in the hidden input
        const clientIdInput = document.getElementById('client_id');
        if (clientIdInput) {
          clientIdInput.value = id;
          console.log('Set client_id to:', id);
        }
        
        // Auto-populate the shipping address field with the client's address
        const shippingAddressField = document.querySelector('textarea[name="ship_to_details"]');
        if (shippingAddressField && address) {
          shippingAddressField.value = address;
          console.log('Auto-populated shipping address with:', address);
        }
        
        // Hide the suggestions popup - force immediate hiding
        clientSuggestionsPopup.style.display = 'none';
        document.body.classList.remove('suggestions-open');
        currentHighlightedIndex = -1;
        
        // Focus back on the textarea
        toDetailsField.focus();
        
        // Also call the hide function for completeness
        setTimeout(hideClientSuggestions, 0);
      }
      
      // Function to show client suggestions popup
      function showClientSuggestions() {
        // Position the popup relative to the Bill To field
        const rect = toDetailsField.getBoundingClientRect();
        clientSuggestionsPopup.style.position = 'fixed';
        clientSuggestionsPopup.style.top = (rect.bottom + window.scrollY) + 'px';
        clientSuggestionsPopup.style.left = (rect.left + window.scrollX) + 'px';
        clientSuggestionsPopup.style.width = (rect.width * 0.75) + 'px';
        clientSuggestionsPopup.style.display = 'block';
        
        // Make the page sticky
        document.body.classList.add('suggestions-open');
      }
      
      // Function to hide client suggestions popup
      function hideClientSuggestions() {
        clientSuggestionsPopup.style.display = 'none';
        currentHighlightedIndex = -1;
        
        // Remove the sticky class from the body
        document.body.classList.remove('suggestions-open');
      }
      
      // Update popup position on window resize
      window.addEventListener('resize', function() {
        if (clientSuggestionsPopup.style.display === 'block') {
          showClientSuggestions();
        }
      });
      
      // Function to highlight a suggestion
      function highlightSuggestion(index) {
        // Remove highlight from all items
        suggestionItems.forEach(item => {
          item.classList.remove('highlighted-suggestion');
        });
        
        // Add highlight to the selected item
        if (index >= 0 && index < suggestionItems.length) {
          currentHighlightedIndex = index;
          suggestionItems[index].classList.add('highlighted-suggestion');
          
          // Ensure the highlighted item is visible in the scrollable area
          const container = clientSuggestions;
          const item = suggestionItems[index];
          
          // Check if item is below the visible area
          if (item.offsetTop + item.offsetHeight > container.scrollTop + container.offsetHeight) {
            container.scrollTop = item.offsetTop + item.offsetHeight - container.offsetHeight;
          }
          // Check if item is above the visible area
          else if (item.offsetTop < container.scrollTop) {
            container.scrollTop = item.offsetTop;
          }
        } else {
          currentHighlightedIndex = -1;
        }
      }
      
      // Function to highlight matching text in suggestions
      function highlightMatch(text, searchText) {
        if (!searchText) return text;
        
        const regex = new RegExp(`(${searchText.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi');
        return text.replace(regex, '<strong>$1</strong>');
      }
      
      // Add input and focus event listeners to the to_details field
      toDetailsField.addEventListener('input', function() {
        const searchText = this.value.trim();
        console.log('Input event triggered with text:', searchText);
        
        // Make AJAX request to search for clients
        const searchUrl = `/Document_Management_System/clients/search.php?q=${encodeURIComponent(searchText || '')}`;
        console.log('Fetching from:', searchUrl);
        
        fetch(searchUrl)
          .then(response => {
            console.log('Response status:', response.status);
            return response.json();
          })
          .then(data => {
            // Extract clients from the response
            let clients = Array.isArray(data) ? data : (data.clients || []);
            console.log('Received clients:', clients);
            
            // Clear previous suggestions
            clientSuggestions.innerHTML = '';
            currentHighlightedIndex = -1;
            
            if (clients.length === 0) {
              // No clients found - show fallback text
              const noResults = document.createElement('div');
              noResults.className = 'client-suggestion-empty';
              noResults.textContent = 'No clients found';
              clientSuggestions.appendChild(noResults);
            } else {
              // Display client suggestions
              console.log('Displaying', clients.length, 'client suggestions');
              
              // Create suggestion items
              clients.forEach(client => {
                const item = document.createElement('div');
                item.className = 'client-suggestion-item';
                
                item.setAttribute('data-id', client.id);
                item.setAttribute('data-name', client.name);
                item.setAttribute('data-address', client.address || '');
                item.setAttribute('data-email', client.email || '');
                item.setAttribute('data-phone', client.phone || '');
                
                // Just show the client name without extra details
                item.innerHTML = highlightMatch(client.name, searchText);
                
                // Add hover effect
                item.addEventListener('mouseenter', function() {
                  // Find index of this item
                  const index = Array.from(clientSuggestions.children).indexOf(this);
                  highlightSuggestion(index);
                });
                
                // Add click event
                item.addEventListener('click', function() {
                  selectClient(this);
                });
                
                clientSuggestions.appendChild(item);
              });
            }
            
            // Update the suggestion items array
            suggestionItems = Array.from(clientSuggestions.querySelectorAll('.client-suggestion-item'));
            
            // Only show suggestions if we have results and the field has content
            if (clients.length > 0 && searchText.length > 0) {
              showClientSuggestions();
            } else {
              hideClientSuggestions();
            }
          })
          .catch(error => {
            console.error('Error searching for clients:', error);
            hideClientSuggestions();
          });
      });
      
      // Show suggestions on focus if field has content
      toDetailsField.addEventListener('focus', function() {
        const searchText = this.value.trim();
        if (searchText.length > 0) {
          // Trigger the input event to show suggestions
          this.dispatchEvent(new Event('input'));
        }
      });
      
      // Add keyboard navigation for the field
      toDetailsField.addEventListener('keydown', function(e) {
        switch (e.key) {
          case 'ArrowDown':
            e.preventDefault();
            highlightSuggestion(currentHighlightedIndex + 1);
            break;
            
          case 'ArrowUp':
            e.preventDefault();
            highlightSuggestion(currentHighlightedIndex > 0 ? currentHighlightedIndex - 1 : suggestionItems.length - 1);
            break;
            
          case 'Enter':
            if (currentHighlightedIndex >= 0 && currentHighlightedIndex < suggestionItems.length) {
              e.preventDefault();
              selectClient(suggestionItems[currentHighlightedIndex]);
            }
            break;
            
          case 'Escape':
            hideClientSuggestions();
            break;
        }
      });
      
      // Hide suggestions when clicking outside
      document.addEventListener('click', function(event) {
        if (!toDetailsField.contains(event.target) && !clientSuggestionsPopup.contains(event.target)) {
          hideClientSuggestions();
        }
      });
      
      // Prevent the popup from closing when clicking inside it
      clientSuggestionsPopup.addEventListener('click', function(event) {
        event.stopPropagation();
      });
    }
  }
  
  // Function to set up line items
  function setupLineItems() {
    const itemsContainer = document.getElementById('items-container');
    const addLineItemBtn = document.getElementById('add-line-item');
    const lineItemTemplate = document.getElementById('line-item-template');
    const emptyLineItem = document.getElementById('empty-line-item');
    
    if (addLineItemBtn && lineItemTemplate && itemsContainer) {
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
        calculateDocumentTotal();
        
        // Update header widths
        updateHeaderWidths();
      });
      
      // Add first item if container is empty
      if (itemsContainer.children.length === 0 && emptyLineItem) {
        addLineItemBtn.click();
      }
    }
  }
  
  // Function to add event listeners to line item row
  // Function to adjust input width based on content
  function adjustInputWidth(input) {
    // Create a span to measure text width
    const span = document.createElement('span');
    span.style.visibility = 'hidden';
    span.style.position = 'absolute';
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
    
    // Update header widths after changing input width
    updateHeaderWidths();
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
    
    // Get all line item totals
    const lineTotals = [];
    document.querySelectorAll('.items-total').forEach(function
      (totalField) {
        const value = parseFloat(totalField.value.replace(/[^0-9.]/g, '')) || 0;
      lineTotals.push(value);
      }
    );
        
    // Calculate subtotal
    const subtotal = lineTotals.reduce((sum, total) => sum + total, 0);
    subtotalInput.value = 'KES' + subtotal.toFixed(2);
    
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
  }
  
  // Add event listeners for tax, discount, and amount paid
  const taxRateInput = document.getElementById('tax_rate');
  const taxTypeToggle = document.getElementById('tax-type-toggle');
  const taxTypeInput = document.getElementById('tax_type');
  const discountRateInput = document.getElementById('discount_rate');
  const discountTypeToggle = document.getElementById('discount-type-toggle');
  const discountTypeInput = document.getElementById('discount_type');
  const shippingInput = document.getElementById('shipping_amount');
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
        taxRateInput.step = '10.00';
        taxRateInput.value = '0.00';
      } else {
        taxTypeInput.value = 'percentage';
        taxTypeToggle.textContent = '%';
        taxRateInput.step = '1.00';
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
        discountRateInput.step = '10.0';
        discountRateInput.value = '0.00';
      } else {
        discountTypeInput.value = 'percentage';
        discountTypeToggle.textContent = '%';
        discountRateInput.step = '1.00';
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
  
  // We'll handle these buttons in the fixCalculations function
  // to avoid conflicts with multiple event listeners
  
  
  // Form validation
  const form = document.querySelector('form');
  if (form) {
    console.log('Form found, adding submit event listener');
    form.addEventListener('submit', function(event) {
      console.log('Form submit event triggered');
      
      // Debug form data
      console.log('Form action:', form.action);
      console.log('Form method:', form.method);
      
      // Log all form fields
      const formData = new FormData(form);
      console.log('Form data:');
      for (let [key, value] of formData.entries()) {
        console.log(`${key}: ${value}`);
      }
      // Make sure at least one line item exists
      if (itemsContainer && itemsContainer.children.length === 0) {
        event.preventDefault();
        alert('Please add at least one line item to the quotation.');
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
    document.getElementById('total_amount')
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
</script>

<!-- Fix for calculation issues -->
<script>
  // This script fixes calculation issues in the quotation form
  document.addEventListener('DOMContentLoaded', function() {
    // Fix calculations
    fixCalculations();
  });
  
  function fixCalculations() {
    // Get all necessary elements
    const itemsContainer = document.getElementById('items-container');
    const addLineItemBtn = document.getElementById('add-line-item');
    const subtotalField = document.getElementById('subtotal');
    const totalField = document.getElementById('total_amount');
    const taxRateField = document.getElementById('tax_rate');
    const discountRateField = document.getElementById('discount_rate');
    const shippingField = document.getElementById('shipping_amount');
    
    // Get toggle buttons
    const addTaxBtn = document.getElementById('add-tax');
    const addDiscountBtn = document.getElementById('add-discount');
    const addShippingBtn = document.getElementById('add-shipping');
    
    // Get toggle type buttons
    const taxTypeToggle = document.getElementById('tax-type-toggle');
    const discountTypeToggle = document.getElementById('discount-type-toggle');
    
    // Get rows
    const taxRow = document.getElementById('tax-row');
    const discountRow = document.getElementById('discount-row');
    const shippingRow = document.getElementById('shipping-row');
    
    // Add event listener to recalculate totals when any line item changes
    if (itemsContainer) {
      // Use event delegation to catch all input events in the items container
      itemsContainer.addEventListener('input', function(event) {
        if (event.target.classList.contains('item-quantity') || 
            event.target.classList.contains('item-price')) {
          // Calculate the line total
          const row = event.target.closest('.line-item');
          if (row) {
            calculateRowTotal(row);
          }
        }
      });
      
      // Also listen for changes to tax, discount, and shipping
      if (taxRateField) taxRateField.addEventListener('input', calculateDocumentTotal);
      if (discountRateField) discountRateField.addEventListener('input', calculateDocumentTotal);
      if (shippingField) shippingField.addEventListener('input', calculateDocumentTotal);
      
      // Fix toggle buttons by replacing them with new ones
      if (addTaxBtn && taxRow) {
        // Create a new button to replace the old one
        const newTaxBtn = document.createElement('button');
        newTaxBtn.type = 'button';
        newTaxBtn.className = addTaxBtn.className;
        newTaxBtn.id = addTaxBtn.id;
        newTaxBtn.innerHTML = addTaxBtn.innerHTML;
        
        // Add the event listener to the new button
        newTaxBtn.addEventListener('click', function() {
          taxRow.style.display = taxRow.style.display === 'none' ? '' : 'none';
          updateTotals();
          calculateDocumentTotal();
        });
        
        // Replace the old button with the new one
        addTaxBtn.parentNode.replaceChild(newTaxBtn, addTaxBtn);
      }
      
      if (addDiscountBtn && discountRow) {
        // Create a new button to replace the old one
        const newDiscountBtn = document.createElement('button');
        newDiscountBtn.type = 'button';
        newDiscountBtn.className = addDiscountBtn.className;
        newDiscountBtn.id = addDiscountBtn.id;
        newDiscountBtn.innerHTML = addDiscountBtn.innerHTML;
        
        // Add the event listener to the new button
        newDiscountBtn.addEventListener('click', function() {
          discountRow.style.display = discountRow.style.display === 'none' ? '' : 'none';
          updateTotals();
          calculateDocumentTotal();
        });
        
        // Replace the old button with the new one
        addDiscountBtn.parentNode.replaceChild(newDiscountBtn, addDiscountBtn);
      }
      
      if (addShippingBtn && shippingRow) {
        // Create a new button to replace the old one
        const newShippingBtn = document.createElement('button');
        newShippingBtn.type = 'button';
        newShippingBtn.className = addShippingBtn.className;
        newShippingBtn.id = addShippingBtn.id;
        newShippingBtn.innerHTML = addShippingBtn.innerHTML;
        
        // Add the event listener to the new button
        newShippingBtn.addEventListener('click', function() {
          shippingRow.style.display = shippingRow.style.display === 'none' ? '' : 'none';
          updateTotals();
          calculateDocumentTotal();
        });
        
        // Replace the old button with the new one
        addShippingBtn.parentNode.replaceChild(newShippingBtn, addShippingBtn);
      }
      
      // Fix type toggle buttons
      if (taxTypeToggle) {
        const newTaxTypeToggle = document.createElement('span');
        newTaxTypeToggle.className = taxTypeToggle.className;
        newTaxTypeToggle.id = taxTypeToggle.id;
        newTaxTypeToggle.textContent = taxTypeToggle.textContent;
        newTaxTypeToggle.style = taxTypeToggle.style.cssText;
        
        newTaxTypeToggle.addEventListener('click', function() {
          const taxTypeInput = document.getElementById('tax_type');
          if (taxTypeInput.value === 'percentage') {
            taxTypeInput.value = 'amount';
            this.textContent = 'KES';
            taxRateField.step = '10.00';
            taxRateField.value = '0.00';
          } else {
            taxTypeInput.value = 'percentage';
            this.textContent = '%';
            taxRateField.step = '1.00';
            taxRateField.value = '16';
          }
          updateTotals();
          calculateDocumentTotal();
        });
        
        taxTypeToggle.parentNode.replaceChild(newTaxTypeToggle, taxTypeToggle);
      }
      
      if (discountTypeToggle) {
        const newDiscountTypeToggle = document.createElement('span');
        newDiscountTypeToggle.className = discountTypeToggle.className;
        newDiscountTypeToggle.id = discountTypeToggle.id;
        newDiscountTypeToggle.textContent = discountTypeToggle.textContent;
        newDiscountTypeToggle.style = discountTypeToggle.style.cssText;
        
        newDiscountTypeToggle.addEventListener('click', function() {
          const discountTypeInput = document.getElementById('discount_type');
          if (discountTypeInput.value === 'percentage') {
            discountTypeInput.value = 'amount';
            this.textContent = 'KES';
            discountRateField.step = '10.0';
            discountRateField.value = '0.00';
          } else {
            discountTypeInput.value = 'percentage';
            this.textContent = '%';
            discountRateField.step = '1.00';
            discountRateField.value = '0';
          }
          updateTotals();
          calculateDocumentTotal();
        });
        
        discountTypeToggle.parentNode.replaceChild(newDiscountTypeToggle, discountTypeToggle);
      }
      
      // Initial calculation
      calculateDocumentTotal();
    }
    
    // Override the add line item button to ensure calculations work
    if (addLineItemBtn) {
      const originalClick = addLineItemBtn.onclick;
      addLineItemBtn.onclick = function(event) {
        if (originalClick) originalClick.call(this, event);
        
        // Wait a moment for the DOM to update
        setTimeout(function() {
          const rows = itemsContainer.querySelectorAll('.line-item');
          if (rows.length > 0) {
            const lastRow = rows[rows.length - 1];
            setupRowCalculations(lastRow);
          }
          calculateDocumentTotal();
        }, 100);
      };
      
      // Set up calculations for existing rows
      const existingRows = itemsContainer.querySelectorAll('.line-item');
      existingRows.forEach(setupRowCalculations);
    }
  }
  
  function setupRowCalculations(row) {
    const quantityInput = row.querySelector('.item-quantity');
    const priceInput = row.querySelector('.item-price');
    
    if (quantityInput && priceInput) {
      quantityInput.addEventListener('input', function() { calculateRowTotal(row); });
      priceInput.addEventListener('input', function() { calculateRowTotal(row); });
      
      // Initial calculation
      calculateRowTotal(row);
    }
  }
  
  function calculateRowTotal(row) {
    const quantityInput = row.querySelector('.item-quantity');
    const priceInput = row.querySelector('.item-price');
    const totalInput = row.querySelector('.item-total');
    
    if (quantityInput && priceInput && totalInput) {
      // Extract numeric values
      const quantity = parseFloat(quantityInput.value) || 0;
      const priceText = priceInput.value.replace(/[^0-9.]/g, '');
      const price = parseFloat(priceText) || 0;
      
      // Calculate total
      const total = quantity * price;
      
      // Format and display
      totalInput.value = 'KES ' + total.toFixed(2);
      
      // Store raw value for calculations
      totalInput.setAttribute('data-value', total.toFixed(2));
      
      // Update document totals
      calculateDocumentTotal();
    }
  }
  
  function calculateDocumentTotal() {
    // Get all line totals
    const totalInputs = document.querySelectorAll('.item-total');
    let subtotal = 0;
    
    // Sum up all line totals
    totalInputs.forEach(function(input) {
      // Get value from data attribute if available, otherwise parse from display value
      const value = input.hasAttribute('data-value') ? 
        parseFloat(input.getAttribute('data-value')) : 
        parseFloat(input.value.replace(/[^0-9.]/g, '')) || 0;
      
      subtotal += value;
    });
    
    // Update subtotal field
    const subtotalField = document.getElementById('subtotal');
    if (subtotalField) {
      subtotalField.value = 'KES ' + subtotal.toFixed(2);
      
      // Update hidden field with raw value
      const subtotalValueField = document.getElementById('subtotal_value');
      if (!subtotalValueField) {
        // Create hidden field if it doesn't exist
        const hiddenField = document.createElement('input');
        hiddenField.type = 'hidden';
        hiddenField.id = 'subtotal_value';
        hiddenField.name = 'subtotal_value';
        hiddenField.value = subtotal.toFixed(2);
        subtotalField.parentNode.appendChild(hiddenField);
      } else {
        subtotalValueField.value = subtotal.toFixed(2);
      }
    }
    
    // Get tax, discount, and shipping values
    const taxRow = document.getElementById('tax-row');
    const discountRow = document.getElementById('discount-row');
    const shippingRow = document.getElementById('shipping-row');
    
    const taxRateField = document.getElementById('tax_rate');
    const taxTypeField = document.getElementById('tax_type');
    const discountRateField = document.getElementById('discount_rate');
    const discountTypeField = document.getElementById('discount_type');
    const shippingField = document.getElementById('shipping_amount');
    
    // Calculate discount
    let discountAmount = 0;
    if (discountRow && discountRow.style.display !== 'none' && discountRateField) {
      const discountRate = parseFloat(discountRateField.value) || 0;
      const discountType = discountTypeField ? discountTypeField.value : 'percentage';
      
      if (discountType === 'percentage') {
        discountAmount = subtotal * (discountRate / 100);
      } else {
        discountAmount = discountRate;
      }
      
      // Update hidden field with raw discount amount value
      const discountAmountValueField = document.getElementById('discount_amount_value');
      if (!discountAmountValueField) {
        // Create hidden field if it doesn't exist
        const hiddenField = document.createElement('input');
        hiddenField.type = 'hidden';
        hiddenField.id = 'discount_amount_value';
        hiddenField.name = 'discount_amount_value';
        hiddenField.value = discountAmount.toFixed(2);
        document.querySelector('form').appendChild(hiddenField);
      } else {
        discountAmountValueField.value = discountAmount.toFixed(2);
      }
    }
    
    // Calculate tax
    let taxAmount = 0;
    if (taxRow && taxRow.style.display !== 'none' && taxRateField) {
      const taxRate = parseFloat(taxRateField.value) || 0;
      const taxType = taxTypeField ? taxTypeField.value : 'percentage';
      const taxableAmount = subtotal - discountAmount;
      
      if (taxType === 'percentage') {
        taxAmount = taxableAmount * (taxRate / 100);
      } else {
        taxAmount = taxRate;
      }
      
      // Update hidden field with raw tax amount value
      const taxAmountValueField = document.getElementById('tax_amount_value');
      if (!taxAmountValueField) {
        // Create hidden field if it doesn't exist
        const hiddenField = document.createElement('input');
        hiddenField.type = 'hidden';
        hiddenField.id = 'tax_amount_value';
        hiddenField.name = 'tax_amount_value';
        hiddenField.value = taxAmount.toFixed(2);
        document.querySelector('form').appendChild(hiddenField);
      } else {
        taxAmountValueField.value = taxAmount.toFixed(2);
      }
    }
    
    // Get shipping amount
    let shippingAmount = 0;
    if (shippingRow && shippingRow.style.display !== 'none' && shippingField) {
      const shippingText = shippingField.value.replace(/[^0-9.]/g, '');
      shippingAmount = parseFloat(shippingText) || 0;
      
      // Update hidden field with raw shipping amount value
      const shippingAmountValueField = document.getElementById('shipping_amount_value');
      if (!shippingAmountValueField) {
        // Create hidden field if it doesn't exist
        const hiddenField = document.createElement('input');
        hiddenField.type = 'hidden';
        hiddenField.id = 'shipping_amount_value';
        hiddenField.name = 'shipping_amount_value';
        hiddenField.value = shippingAmount.toFixed(2);
        document.querySelector('form').appendChild(hiddenField);
      } else {
        shippingAmountValueField.value = shippingAmount.toFixed(2);
      }
    }
    
    // Calculate total
    const total = subtotal - discountAmount + taxAmount + shippingAmount;
    
    // Update total field
    const totalField = document.getElementById('total_amount');
    if (totalField) {
      totalField.value = 'KES ' + total.toFixed(2);
      
      // Update hidden field with raw total value
      const totalValueField = document.getElementById('total_value');
      if (!totalValueField) {
        // Create hidden field if it doesn't exist
        const hiddenField = document.createElement('input');
        hiddenField.type = 'hidden';
        hiddenField.id = 'total_value';
        hiddenField.name = 'total_value';
        hiddenField.value = total.toFixed(2);
        document.querySelector('form').appendChild(hiddenField);
      } else {
        totalValueField.value = total.toFixed(2);
      }
    }
    
    console.log('Document calculation:', {
      subtotal: subtotal.toFixed(2),
      discount: discountAmount.toFixed(2),
      tax: taxAmount.toFixed(2),
      shipping: shippingAmount.toFixed(2),
      total: total.toFixed(2)
    });
  }
</script>

<?php
// Get the form content
$content = ob_get_clean();

// Set the page title
$pageTitle = 'Create Quotation';

// Define extra styles for the form
$extraStyles = <<<EOT
<link href="/Document_Management_System/assets/css/document-create_form.css" rel="stylesheet">
EOT;

// Include the main layout with header and sidebar
require_once __DIR__ . '/../../layouts/main.php';
?>

<?php
// Receipt Creation Form Template
// This template is specifically for creating new Receipts
// It provides a full-featured form with all fields editable

// Start output buffering to capture the form content
ob_start();
?>

<div class="container py-4">
  <!-- Important: enctype="multipart/form-data" is required for file uploads -->
  <form method="post" action="/Document_Management_System/documents/create.php" class="needs-validation" enctype="multipart/form-data" novalidate>
    <!-- Hidden Fields -->
    <input type="hidden" name="document_type" value="Receipt">
    <input type="hidden" name="document_type_id" value="5">
    <input type="hidden" name="client_id" value="0">
    <input type="hidden" name="title" value="Receipt">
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
            <input type="file" id="logo-upload" name="logo" accept="image/*" class="d-none" onchange="previewLogo(event)">
            <!-- Hidden input to store the logo data -->
            <input type="hidden" id="logo-data-input" name="logo_data" value="<?= htmlspecialchars($company['logo'] ?? '') ?>">
          </div>
        </div>
        <div class="col-md-2"></div><!-- Spacer column -->
        <div class="col-md-5">
          <div class="text-end">
            <h1 class="document-title">Receipt</h1>
            <div class="receipt-number d-flex justify-content-end mt-2">
              <div class="input-group">
                <span class="input-group-text">#</span>
                <?php
                // Get the next document number in the format RCT-YYMMDD-XXX
                require_once __DIR__ . '/../../../models/Document.php';
                $document = new Document();
                $nextDocNumber = $document->getNextDocumentNumber('RCT');
                ?>
                <input class="form-control text-end" type="text" name="document_number" value="<?= $nextDocNumber ?>" id="document_number">
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row mt-5">
        <!-- Received From section -->
        <div class="col-md-6">
          <div class="card mb-2 border-0 shadow-sm" style="border-radius: 5px;">
            <div class="card-header bg-light border-0">
              <h5 class="mb-0">Received From</h5>
            </div>
            <div class="card-body">
              <textarea class="form-control" id="to_details" name="to_details" rows="3" placeholder="Enter client/payer details here" required></textarea>
              <div id="client-suggestions" class="list-group mt-1" style="display: none;"></div>
            </div>
          </div>
          
          <!-- From section -->
          <div class="row mt-2 g-1">
            <div class="col-12">
              <div class="card mb-2 border-0 shadow-sm" style="border-radius: 5px;">
                <div class="card-body py-1 px-2">
                  <h6 class="text-muted mb-1">From</h6>
                  <textarea class="form-control" rows="1" placeholder="Your Company info..." name="from_details"><?= htmlspecialchars($company['name'] ?? 'Company Name') ?></textarea>
                  <input type="hidden" id="company_name" value="<?= htmlspecialchars($company['name'] ?? '')?>" readonly>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Receipt Info -->
        <div class="col-md-6">
          <div class="card mb-2 border-0 shadow-sm" style="border-radius: 5px;">
            <div class="card-header bg-light border-0">
              <h5 class="mb-0">Receipt Details</h5>
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <label for="document_date" class="col-sm-4 col-form-label">Date</label>
                <div class="col-sm-8">
                  <input type="date" class="form-control" id="document_date" name="document_date" value="<?= date('Y-m-d') ?>" required>
                </div>
              </div>
              <div class="row mb-3">
                <label for="reference" class="col-sm-4 col-form-label">Reference</label>
                <div class="col-sm-8">
                  <input type="text" class="form-control" id="reference" name="reference" placeholder="Invoice reference if applicable">
                </div>
              </div>
              <div class="row mb-3">
                <label for="payment_method" class="col-sm-4 col-form-label">Payment Method</label>
                <div class="col-sm-8">
                  <select class="form-select" id="payment_method" name="payment_method">
                    <option value="Cash">Cash</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                    <option value="Check">Check</option>
                    <option value="Credit Card">Credit Card</option>
                    <option value="Mobile Money">Mobile Money</option>
                    <option value="Other">Other</option>
                  </select>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Payment Details -->
      <div class="card border-0 shadow-sm mt-4 mb-4">
        <div class="card-body">
          <h5 class="mb-3">Payment Details</h5>
          
          <div class="row mb-3">
            <label for="amount_paid" class="col-sm-3 col-form-label">Amount Paid</label>
            <div class="col-sm-9">
              <div class="input-group">
                <span class="input-group-text">KES</span>
                <input type="text" class="form-control" id="amount_paid" name="amount_paid" placeholder="0.00" required>
              </div>
            </div>
          </div>
          
          <div class="row mb-3">
            <label for="amount_in_words" class="col-sm-3 col-form-label">Amount in Words</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" id="amount_in_words" name="amount_in_words" placeholder="e.g. Ten Thousand Shillings Only">
            </div>
          </div>
          
          <div class="row mb-3">
            <label for="payment_for" class="col-sm-3 col-form-label">Payment For</label>
            <div class="col-sm-9">
              <textarea class="form-control" id="payment_for" name="payment_for" rows="2" placeholder="Description of what this payment is for"></textarea>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Notes Section -->
      <div class="row mt-4">
        <div class="col-md-12">
          <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
              <!-- Notes -->
              <div class="mb-4">
                <label class="form-label fw-bold">Notes</label>
                <textarea class="form-control w-110" placeholder="Additional notes about this receipt" name="notes" id="notes" rows="3" style="min-width: 100%;"></textarea>
              </div>
              
              <!-- Signatures -->
              <div class="row mt-4">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">Received By</label>
                    <input type="text" class="form-control" name="received_by" placeholder="Name of person receiving payment">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label">Authorized Signature</label>
                    <input type="text" class="form-control" name="authorized_by" placeholder="Name of authorizing person">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Submit Button -->
      <div class="row mt-4">
        <div class="col-12 text-end">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save me-2"></i>Save Receipt
          </button>
        </div>
      </div>
    </div>
  </form>
</div>

<script>
  // Function to update header widths based on input fields
  function updateHeaderWidths() {
    // Get all line items
    const lineItems = document.querySelectorAll('.line-item');
    if (!lineItems.length) return;
    
    // Get header elements
    const itemHeader = document.querySelector('.item-header');
    const qtyHeader = document.querySelector('.qty-header');
    const priceHeader = document.querySelector('.price-header');
    const amountHeader = document.querySelector('.amount-header');
    const actionHeader = document.querySelector('.action-header');
    
    // Get first line item columns
    const firstItem = lineItems[0];
    const itemCol = firstItem.querySelector('.item-description')?.parentElement;
    const qtyCol = firstItem.querySelector('.item-quantity')?.parentElement;
    const priceCol = firstItem.querySelector('.item-price')?.parentElement;
    const amountCol = firstItem.querySelector('.item-total')?.parentElement;
    const actionCol = firstItem.querySelector('.item-actions');
    
    // Set header widths based on column widths
    if (qtyCol && qtyHeader) {
      const minWidth = Math.max(qtyCol.offsetWidth, 80);
      qtyHeader.style.width = minWidth + 'px';
      qtyHeader.style.minWidth = minWidth + 'px';
      qtyHeader.style.maxWidth = minWidth + 'px';
    }
    
    if (priceCol && priceHeader) {
      const minWidth = Math.max(priceCol.offsetWidth, 100);
      priceHeader.style.width = minWidth + 'px';
      priceHeader.style.minWidth = minWidth + 'px';
      priceHeader.style.maxWidth = minWidth + 'px';
    }
    
    if (amountCol && amountHeader) {
      const minWidth = Math.max(amountCol.offsetWidth, 100);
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
      itemHeader.style.flex = '1';
      itemCol.style.flex = '1';
    }
  }
  
  document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, setting up client suggestions');
    
    // Initialize header widths after a short delay to ensure all elements are rendered
    setTimeout(updateHeaderWidths, 100);
    
    // Add resize event listener to update header widths when window size changes
    window.addEventListener('resize', updateHeaderWidths);
    
    // Check for saved logo in localStorage
    const savedLogo = localStorage.getItem('companyLogo');
    if (savedLogo && !document.getElementById('logo-preview').src) {
      const preview = document.getElementById('logo-preview');
      const placeholder = document.getElementById('logo-placeholder');
      const logoDataInput = document.getElementById('logo-data-input');
      
      if (preview && placeholder) {
        preview.src = savedLogo;
        preview.style.display = 'block';
        placeholder.style.display = 'none';
        
        // Also update the container styling
        const logoContainer = document.getElementById('logo-container');
        if (logoContainer) {
          logoContainer.style.border = 'none';
          logoContainer.style.backgroundColor = 'transparent';
        }
        
        if (logoDataInput) {
          logoDataInput.value = savedLogo;
        }
      }
    }
    
    setupClientSuggestions();
    setupAmountInWords();
  });
  
  function setupClientSuggestions() {
    const toDetailsField = document.getElementById('to_details');
    const clientSuggestions = document.getElementById('client-suggestions');
    
    if (toDetailsField && clientSuggestions) {
      // Fetch clients from the server
      fetch('/Document_Management_System/api/clients.php')
        .then(response => response.json())
        .then(clients => {
          // Add input event listener to the to_details field
          toDetailsField.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            
            // Clear previous suggestions
            clientSuggestions.innerHTML = '';
            
            // If query is empty, hide suggestions
            if (query.length < 2) {
              clientSuggestions.style.display = 'none';
              return;
            }
            
            // Filter clients based on query
            const filteredClients = clients.filter(client => 
              client.name.toLowerCase().includes(query) || 
              (client.contact_person && client.contact_person.toLowerCase().includes(query))
            );
            
            // Display suggestions
            if (filteredClients.length > 0) {
              filteredClients.forEach(client => {
                const suggestion = document.createElement('div');
                suggestion.className = 'list-group-item list-group-item-action';
                suggestion.textContent = client.name;
                suggestion.addEventListener('click', function() {
                  toDetailsField.value = client.name + '\n' + (client.address || '');
                  clientSuggestions.style.display = 'none';
                  
                  // Set client_id if it exists
                  const clientIdField = document.getElementById('client_id');
                  if (clientIdField) {
                    clientIdField.value = client.id;
                  }
                });
                clientSuggestions.appendChild(suggestion);
              });
              clientSuggestions.style.display = 'block';
            } else {
              clientSuggestions.style.display = 'none';
            }
          });
          
          // Hide suggestions when clicking outside
          document.addEventListener('click', function(e) {
            if (e.target !== toDetailsField && e.target !== clientSuggestions) {
              clientSuggestions.style.display = 'none';
            }
          });
        })
        .catch(error => console.error('Error fetching clients:', error));
    }
  }
  
  function setupAmountInWords() {
    const amountPaidField = document.getElementById('amount_paid');
    const amountInWordsField = document.getElementById('amount_in_words');
    
    if (amountPaidField && amountInWordsField) {
      amountPaidField.addEventListener('input', function() {
        // Format with KES prefix
        let value = this.value.replace(/[^0-9.]/g, '');
        value = parseFloat(value) || 0;
        this.value = value.toFixed(2);
        
        // Convert to words
        if (value > 0) {
          const words = numberToWords(value);
          amountInWordsField.value = words + ' Shillings Only';
        } else {
          amountInWordsField.value = '';
        }
      });
    }
  }
  
  // Simple number to words conversion for demo
  function numberToWords(num) {
    const ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
    const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
    
    if (num < 20) return ones[num];
    
    if (num < 100) {
      return tens[Math.floor(num / 10)] + (num % 10 ? ' ' + ones[num % 10] : '');
    }
    
    if (num < 1000) {
      return ones[Math.floor(num / 100)] + ' Hundred' + (num % 100 ? ' and ' + numberToWords(num % 100) : '');
    }
    
    if (num < 1000000) {
      return numberToWords(Math.floor(num / 1000)) + ' Thousand' + (num % 1000 ? ' ' + numberToWords(num % 1000) : '');
    }
    
    return numberToWords(Math.floor(num / 1000000)) + ' Million' + (num % 1000000 ? ' ' + numberToWords(num % 1000000) : '');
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
          if (placeholder) {
            placeholder.style.display = 'none';
          }
          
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
</script>

<?php
// Get the form content
$content = ob_get_clean();

// Set the page title
$pageTitle = 'Create Receipt';

// Define extra styles for the form
$extraStyles = <<<EOT
<link href="/Document_Management_System/assets/css/document-create_form.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
EOT;

// Include the main layout with header and sidebar
require_once __DIR__ . '/../../layouts/main.php';
?>

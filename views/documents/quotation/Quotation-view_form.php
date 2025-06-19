<?php
// Quotation View Form Template
// This template is specifically for viewing quotations in read-only mode
?>
<!-- Include Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
<!-- Include Document Form CSS -->
<link href="/Document_Management_System/assets/css/document-view_form.css" rel="stylesheet">

<div class="container py-4">
  <div class="view-only-form">
    <div class="document-editor">
      <div class="row mb-4">
        <div class="col-md-5">
          <?php
          // DIRECT APPROACH: Force the company logo to display
          // Get the company ID from the document
          $companyId = $document['company_id'] ?? 1; // Default to company ID 1 if not set
          
          // Get the company logo directly from the database
          require_once __DIR__ . '/../../../config/database.php';
          $db = getDbConnection();
          
          // Query to get company logo
          $sql = "SELECT logo FROM companies WHERE id = ?";
          $stmt = $db->prepare($sql);
          $stmt->bind_param('i', $companyId);
          $stmt->execute();
          $result = $stmt->get_result();
          
          $logoPath = null;
          if ($result && $result->num_rows > 0) {
            $company = $result->fetch_assoc();
            if (!empty($company['logo'])) {
              // Construct the full path to the company logo
              $logoPath = '/Document_Management_System/uploads/companies/' . $company['logo'];
              error_log('DIRECT APPROACH: Found company logo: ' . $logoPath);
            }
          }
          
          // If still no logo, try session
          if (empty($logoPath) && isset($_SESSION['document_logo_path']) && !empty($_SESSION['document_logo_path'])) {
            $logoPath = $_SESSION['document_logo_path'];
          }
          
          // If still no logo, try document fields
          if (empty($logoPath) && !empty($document['logo_path'])) {
            $logoPath = $document['logo_path'];
          } else if (empty($logoPath) && !empty($document['pdf_path']) && 
                    (strpos($document['pdf_path'], 'logo_') !== false || 
                     strpos($document['pdf_path'], 'uploads/documents/') !== false)) {
            $logoPath = $document['pdf_path'];
          }
          
          // Force a default logo if all else fails
          if (empty($logoPath)) {
            // Use a default logo as last resort
            $logoPath = '/Document_Management_System/assets/img/default-logo.png';
          }
          ?>
          <div class="logo-container" style="padding-left: 0; margin-left: 0; border: none; border-radius: 0; background-color: transparent;">
            <img src="<?= htmlspecialchars($logoPath) ?>" class="img-fluid" style="max-height: 140px; max-width: 100%; object-fit: contain; border-radius: 0;" alt="Company Logo">
          </div>
        </div>
        <div class="col-md-2"></div><!-- Spacer column -->
        <div class="col-md-5">
          <div class="text-end">
            <h1 class="document-title">Quotation</h1>
            <div class="quotation-number d-flex justify-content-end mt-2">
              <div class="input-group">
                <span class="input-group-text">#</span>
                <input class="form-control text-end" type="text" value="<?= htmlspecialchars($document['document_number']) ?>" readonly>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row mt-5">
        <!-- From section - Aligned with Line Item header -->
        <div class="col-md-6">
        <!-- From section -->
        <div class="mb-3">
            <div class="d-flex align-items-center">
                <span class="text-muted fw-bold me-2" style="min-width: 80px;">FROM: </span>
                <div class="form-control bg-light py-2"><?= htmlspecialchars($document['from_details'] ?? $document['company_name'] ?? '') ?></div>
            </div>
        </div>

        <!-- Address sections -->
        <div class="mt-2">
            <!-- Bill To section -->
            <div class="mb-3">
              <div class="mb-3">
                <div class="d-flex align-items-center">
                  <span class="text-muted fw-bold me-2" style="min-width: 80px;">Bill To: </span>
                  <?php
                  // Check for client information in multiple possible locations
                  $clientInfo = '';
                  
                  // First check to_details (for walk-in clients)
                  if (!empty($document['to_details'])) {
                    $clientInfo = $document['to_details'];
                  }
                  // Then check client_name (for registered clients)
                  else if (!empty($document['client_name'])) {
                    $clientInfo = $document['client_name'];
                  }
                  // Check session for additional data
                  else if (isset($_SESSION['document_additional_data']['to_details']) && !empty($_SESSION['document_additional_data']['to_details'])) {
                    $clientInfo = $_SESSION['document_additional_data']['to_details'];
                  }
                  // Fallback for walk-in clients with no name
                  else {
                    $clientInfo = 'Walk-in Client';
                  }
                  ?>
                  <div class="form-control bg-light py-2"><?= nl2br(htmlspecialchars($clientInfo)) ?></div>
                </div>
              </div>
            </div>
            
            <!-- Ship To section -->
            <?php
            // Determine Shipping Address with layered fallbacks
            $shippingAddress = '';
            // Primary: explicit ship_to_details column
            if (!empty($document['ship_to_details'])) {
              $shippingAddress = $document['ship_to_details'];
            }
            // Secondary: generic ship_to column (legacy)
            elseif (!empty($document['ship_to'])) {
              $shippingAddress = $document['ship_to'];
            }
            // Tertiary: session temp data (during creation)
            elseif (isset($_SESSION['document_additional_data']['ship_to_details']) && !empty($_SESSION['document_additional_data']['ship_to_details'])) {
              $shippingAddress = $_SESSION['document_additional_data']['ship_to_details'];
            }
            // Quaternary: include address embedded inside description/reference (rare)
            elseif (!empty($document['description']) && strpos($document['description'], '\n') !== false) {
              // Attempt to extract last line as address heuristically
              $lines = array_filter(array_map('trim', explode("\n", $document['description'])));
              $shippingAddress = end($lines);
            }
            
            if (!empty($shippingAddress)):
            ?>
            <!-- Ship To section -->
            <div class="mb-3">
              <div class="d-flex align-items-center">
                <span class="text-muted fw-bold me-2" style="min-width: 80px;">Ship To: </span>
                <div class="form-control bg-light py-2"><?= nl2br(htmlspecialchars($shippingAddress)) ?></div>
              </div>
            </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- Spacer column -->
        <div class="col-md-1"></div>

        <!-- Quotation Details section -->
        <div class="col-md-5">
          <!-- Date -->
          <div class="mb-3">
            <div class="d-flex align-items-center justify-content-end">
              <span class="text-muted fw-bold me-2" style="min-width: 100px; white-space: nowrap;">Date: </span>
              <div class="form-control bg-light py-2"><?= date('Y-m-d', strtotime($document['issue_date'])) ?></div>
            </div>
          </div>

          <!-- Valid Until -->
          <div class="mb-3">
            <div class="d-flex align-items-center justify-content-end">
              <span class="text-muted fw-bold me-2" style="min-width: 100px; white-space: nowrap;">Valid Until: </span>
              <div class="form-control bg-light py-2"><?= !empty($document['due_date']) && strtotime($document['due_date']) > 0 ? date('Y-m-d', strtotime($document['due_date'])) : date('Y-m-d', strtotime('+30 days')) ?></div>
            </div>
          </div>

          <!-- Reference (Optional) -->
          <?php
            $referenceValue = '';
            if (!empty($document['reference'])) {
              $referenceValue = $document['reference'];
            } elseif (!empty($document['description'])) {
              // Fallback to description for older entries
              $referenceValue = $document['description'];
            }
          ?>
          <?php if (!empty($referenceValue)): ?>
            <div class="mb-3">
              <div class="d-flex align-items-center justify-content-end">
                <span class="text-muted fw-bold me-2" style="min-width: 100px; white-space: nowrap;">Reference: </span>
                <div class="form-control bg-light py-2"><?= htmlspecialchars($referenceValue) ?></div>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    
      <!-- Line Items -->
      <div class="card border-0 shadow-sm mt-4 mb-4">
        <div class="card-body">
          <!-- Line Items Header -->
          <div class="row mb-3 pb-2 bg-dark-navy text-white" style="background-color: #102C54; border-radius: 5px; padding-top: 10px;">
            <div class="col-md-6 text-white">
              <div class="form-control-plaintext fw-bold text-white ps-2">Item</div>
            </div>
            <div class="col-md-2 text-center">
              <div class="form-control-plaintext fw-bold text-white text-center">Qty</div>
            </div>
            <div class="col-md-2 text-center">
              <div class="form-control-plaintext fw-bold text-white text-center">Rate</div>
            </div>
            <div class="col-md-2 text-center">
              <div class="form-control-plaintext fw-bold text-white text-center">Amount</div>
            </div>
          </div>
          
          <!-- Line Items Container -->
          <div id="items-container" class="mb-3">
            <?php if (!empty($document['items'])): ?>
              <?php foreach ($document['items'] as $item): ?>
                <div class="line-item row mb-3 py-2 border-bottom">
                  <div class="col-md-6">
                    <div class="form-control bg-light"><?= nl2br(htmlspecialchars($item['description'])) ?></div>
                  </div>
                  <div class="col-md-2 text-center">
                    <div class="form-control text-center bg-light"><?= number_format((float)$item['quantity'], 2) ?></div>
                  </div>
                  <div class="col-md-2">
                    <div class="form-control text-end bg-light" style="white-space: nowrap; overflow: hidden;">KES <?= number_format((float)$item['unit_price'], 2) ?></div>
                  </div>
                  <div class="col-md-2">
                    <div class="form-control text-end bg-light" style="white-space: nowrap; overflow: hidden;">KES <?= number_format((float)$item['quantity'] * (float)$item['unit_price'], 2) ?></div>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="text-center py-4 text-muted">
                <i class="fas fa-info-circle me-2"></i>No items in this quotation.
              </div>
            <?php endif; ?>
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
              <?php if (!empty($document['terms_conditions'])): ?>
              <div class="mb-4">
                <label class="form-label fw-bold">Terms</label>
                <div class="form-control bg-light"><?= nl2br(htmlspecialchars($document['terms_conditions'])) ?></div>
              </div>
              <?php endif; ?>

              <!-- Notes -->
              <?php if (!empty($document['notes'])): ?>
              <div class="mb-4">
                <label class="form-label fw-bold">Notes</label>
                <div class="form-control bg-light"><?= nl2br(htmlspecialchars($document['notes'])) ?></div>
              </div>
              <?php endif; ?>

            </div>
          </div>
        </div>

        <!-- Spacer column -->
        <div class="col-md-1"></div>

        <!-- Totals Section -->
        <div class="col-md-4">
          <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
              <table class="totals-table">
                <!-- Subtotal -->
                <tr>
                  <td>Subtotal</td>
                  <td>
                    <div class="totals-field-container">
                      <div class="form-control totals-field text-end bg-light">KES <?= number_format((float)$document['subtotal'], 2) ?></div>
                    </div>
                  </td>
                </tr>

                <!-- Discount (if applicable) -->
                <?php if (isset($document['discount_amount']) && $document['discount_amount'] > 0): ?>
                <tr>
                  <td>Discount</td>
                  <td>
                    <div class="totals-field-container">
                      <div class="form-control totals-field text-end bg-light">KES <?= number_format((float)$document['discount_amount'], 2) ?></div>
                    </div>
                  </td>
                </tr>
                <?php endif; ?>

                <!-- Tax (if applicable) -->
                <?php if (isset($document['tax_amount']) && $document['tax_amount'] > 0): ?>
                <tr>
                  <td>Tax</td>
                  <td>
                    <div class="totals-field-container">
                      <div class="form-control totals-field text-end bg-light">KES <?= number_format((float)$document['tax_amount'], 2) ?></div>
                    </div>
                  </td>
                </tr>
                <?php endif; ?>
                
                <!-- Shipping (if applicable) -->
                <?php 
                // Get shipping amount from multiple possible sources
                $shippingAmount = 0;
                
                // First check document shipping_amount
                if (isset($document['shipping_amount']) && (float)$document['shipping_amount'] > 0) {
                    $shippingAmount = (float)$document['shipping_amount'];
                }
                // Then check session for shipping amount
                else if (isset($_SESSION['document_additional_data']['shipping_amount']) && 
                         (float)$_SESSION['document_additional_data']['shipping_amount'] > 0) {
                    $shippingAmount = (float)$_SESSION['document_additional_data']['shipping_amount'];
                }
                ?>
                <?php if ($shippingAmount > 0): ?>
                <tr>
                  <td>Shipping</td>
                  <td>
                    <div class="totals-field-container">
                      <div class="form-control totals-field text-end bg-light">KES <?= number_format($shippingAmount, 2) ?></div>
                    </div>
                  </td>
                </tr>
                <?php endif; ?>

                <!-- Total -->
                <tr>
                  <td class="pt-2"><strong>Total</strong></td>
                  <td class="pt-2">
                    <div class="totals-field-container">
                      <div class="form-control totals-field text-end bg-light fw-bold fs-5">KES <?= number_format((float)$document['total_amount'], 2) ?></div>
                    </div>
                  </td>
                </tr>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Prepared By and Signature Section -->
      <div class="row mt-5 mb-4">
        <div class="col-md-6">
          <!-- Prepared By -->
          <div class="mb-3">
            <div class="d-flex flex-column">
              <span class="text-muted fw-bold mb-3 text-center">Prepared By:</span>
                <div class="pt-4 text-center"><?= htmlspecialchars($document['first_name'] . ' ' . $document['last_name']) ?></div>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <!-- Signature Section -->
          <div class="mb-3">
            <div class="d-flex flex-column">
              <span class="text-muted fw-bold mb-3 text-center">Authorized Signature:</span>
              <div class="text-center">
              <?php
                // Determine signature file
                $signatureFile = '';
                if (!empty($document['signature_image'])) {
                  $signatureFile = $document['signature_image'];
                } elseif (!empty($document['signature'])) { // fallback legacy column
                  $signatureFile = $document['signature'];
                }
                // Normalize path: store only filename in DB, so prepend base path here
                if (!empty($signatureFile)) {
                  $signaturePath = (strpos($signatureFile, '/Document_Management_System') === 0)
                    ? $signatureFile
                    : '/Document_Management_System/uploads/signatures/' . $signatureFile;
                }
                ?>
                <?php if (!empty($signatureFile) && file_exists($_SERVER['DOCUMENT_ROOT'] . $signaturePath)): ?>
                  <img src="<?= htmlspecialchars($signaturePath) ?>" alt="Authorized Signature" class="img-fluid" style="max-height: 80px;">
                <?php else: ?>
                  <div class="signature-line mb-2" style="border-bottom:1px solid #ccc; height:40px;"></div>
                <?php endif; ?>
              <?php if (!empty($document['authorized_signature'])): ?>
                <div class="mt-1 fw-bold"><?= htmlspecialchars($document['authorized_signature']) ?></div>
              <?php endif; ?>
            </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="d-flex justify-content-end mt-4 mb-3 gap-2 no-print">
        <a href="/Document_Management_System/documents/edit.php?id=<?= $document['id'] ?>" class="btn btn-outline-primary btn-lg">
          <i class="fas fa-edit me-2"></i> Edit
        </a>
        <a href="/Document_Management_System/documents/export.php?id=<?= $document['id'] ?>&format=pdf" class="btn btn-outline-dark btn-lg">
          <i class="fas fa-file-pdf me-2"></i> Export as PDF
        </a>
        <button type="button" class="btn btn-primary btn-lg" onclick="openPublicDocumentPrint()">
          <i class="fas fa-print me-2"></i> Print
        </button>
        <script>
          function openPublicDocumentPrint() {
            const documentNumber = '<?= htmlspecialchars($document['document_number']) ?>';
            const publicUrl = '/Document_Management_System/public/documents/' + documentNumber + '.html';
            const printWindow = window.open(publicUrl, '_blank');
            if (printWindow) {
              // Wait for the page to load before triggering print
              printWindow.addEventListener('load', function() {
                printWindow.print();
              });
            } else {
              alert('Please allow pop-ups to print the document');
            }
          }
        </script>
      </div>
    </div>
  </div>
</div>
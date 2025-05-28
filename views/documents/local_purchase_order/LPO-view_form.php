<?php
/**
 * Document Management System
 * LPO View Form
 */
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
            $companyData = $result->fetch_assoc();
            if (!empty($companyData['logo'])) {
              // Construct the full path to the company logo
              $logoPath = '/Document_Management_System/uploads/companies/' . $companyData['logo'];
            }
          }
          
          // If still no logo, try document fields
          if (empty($logoPath) && !empty($document['logo_path'])) {
            $logoPath = $document['logo_path'];
          } else if (empty($logoPath) && !empty($document['pdf_path'])) {
            $logoPath = $document['pdf_path'];
          }
          
          // Force a default logo if all else fails
          if (empty($logoPath)) {
            // Use a default logo as last resort
            $logoPath = '/Document_Management_System/assets/img/default-logo.png';
          }
          ?>
          <div class="logo-container" style="padding-left: 0; margin-left: 0;">
            <img src="<?= htmlspecialchars($logoPath) ?>" class="img-fluid" style="max-height: 140px; max-width: 100%; object-fit: contain;" alt="Company Logo">
          </div>
        </div>
        <div class="col-md-2"></div><!-- Spacer column -->
        <div class="col-md-5">
          <div class="text-end">
            <h1 class="document-title">Local Purchase Order</h1>
            <div class="lpo-number d-flex justify-content-end mt-2">
              <div class="input-group">
                <span class="input-group-text">#</span>
                <input class="form-control text-end" type="text" value="<?= htmlspecialchars($document['document_number']) ?>" readonly>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row mt-5">
        <div class="col-md-12">
          <div class="row g-3">
            <!-- Left Column: FROM and Supplier -->
            <div class="col-md-6">
              <!-- FROM Row -->
              <div class="mb-3">
                <div class="d-flex align-items-center">
                  <span class="text-muted fw-bold me-2" style="min-width: 80px;">FROM</span>
                  <div class="form-control bg-light py-2"><?= htmlspecialchars($company['name']) ?></div>
                </div>
              </div>
              
              <!-- Supplier Row -->
              <div class="mb-3">
                <?php
                $clientInfo = '';
                if (!empty($document['to_details'])) {
                  $clientInfo = $document['to_details'];
                } elseif (!empty($document['client_name'])) {
                  $clientInfo = $document['client_name'];
                  if (!empty($client['address'])) {
                    $clientInfo .= "\n" . $client['address'];
                  }
                  if (!empty($client['phone'])) {
                    $clientInfo .= "\nPhone: " . $client['phone'];
                  }
                  if (!empty($client['email'])) {
                    $clientInfo .= "\nEmail: " . $client['email'];
                  }
                } else {
                  $clientInfo = 'Supplier information not available';
                }
                ?>
                <div class="d-flex align-items-center">
                  <span class="text-muted fw-bold me-2" style="min-width: 80px;">Supplier:</span>
                  <div class="form-control bg-light py-2"><?= nl2br(htmlspecialchars($clientInfo)) ?></div>
                </div>
              </div>
              
              <!-- Delivery Row (if available) -->
              <?php
              // Check for shipping address
              $shippingAddress = '';
              if (!empty($document['ship_to_details'])) {
                $shippingAddress = $document['ship_to_details'];
              }
              
              if (!empty($shippingAddress)):
              ?>
              <div class="mb-3">
                <div class="d-flex align-items-center">
                  <span class="text-muted fw-bold me-2" style="min-width: 80px;">Delivery:</span>
                  <div class="form-control bg-light py-2"><?= nl2br(htmlspecialchars($shippingAddress)) ?></div>
                </div>
              </div>
              <?php endif; ?>
            </div>
            
            <!-- Right Column: Dates and Reference -->
            <div class="col-md-6">
              <!-- Issue Date Row -->
              <div class="mb-3">
                <div class="d-flex align-items-center">
                  <span class="text-muted fw-bold me-2" style="min-width: 110px;">Issue Date:</span>
                  <div class="form-control bg-light py-2"><?= isset($document['document_date']) ? date('d/m/Y', strtotime($document['document_date'])) : 'Not specified' ?></div>
                </div>
              </div>
              
              <!-- Delivery Date Row -->
              <div class="mb-3">
                <div class="d-flex align-items-center">
                  <span class="text-muted fw-bold me-2" style="min-width: 110px;">Delivery Date:</span>
                  <div class="form-control bg-light py-2"><?= date('d/m/Y', strtotime($document['due_date'])) ?></div>
                </div>
              </div>

              <!-- Reference Row (if available) -->
              <?php if (!empty($document['reference'])): ?>
              <div class="mb-3">
                <div class="d-flex align-items-center">
                  <span class="text-muted fw-bold me-2" style="min-width: 110px;">Reference:</span>
                  <div class="form-control bg-light py-2"><?= htmlspecialchars($document['reference']) ?></div>
                </div>
              </div>
              <?php endif; ?>
              
              <!-- Prepared By Row (if available) -->
              <?php if (!empty($document['prepared_by'])): ?>
              <div class="mb-3">
                <div class="d-flex align-items-center">
                  <span class="text-muted fw-bold me-2" style="min-width: 110px;">Prepared By:</span>
                  <div class="form-control bg-light py-2"><?= htmlspecialchars($document['prepared_by']) ?></div>
                </div>
              </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Line Items -->
      <div class="card border-0 shadow-sm mt-4 mb-4">
        <div class="card-body">
          <!-- Line Items Container with Headers -->
          <div class="mb-3">
            <!-- Line Items Header -->
            <div class="row g-0 mb-2 bg-dark-navy text-white" style="background-color: #102C54; border-radius: 5px; padding: 10px 15px;">
              <div class="col-5 text-white">
                <div class="fw-bold">Item</div>
              </div>
              <div class="col-2 text-center">
                <div class="fw-bold">Qty</div>
              </div>
              <div class="col-2 text-end">
                <div class="fw-bold">Rate</div>
              </div>
              <div class="col-3 text-end">
                <div class="fw-bold">Amount</div>
              </div>
            </div>
            
            <!-- Line Items -->
            <?php if (!empty($items)): ?>
              <?php foreach ($items as $index => $item): ?>
                <div class="row g-2 mb-3 align-items-center">
                  <div class="col-5">
                    <div class="form-control bg-light h-100"><?= nl2br(htmlspecialchars($item['description'])) ?></div>
                  </div>
                  <div class="col-2">
                    <div class="form-control text-center bg-light"><?= number_format((float)$item['quantity'], 2) ?></div>
                  </div>
                  <div class="col-2">
                    <div class="form-control text-end bg-light">KES <?= number_format((float)$item['unit_price'], 2) ?></div>
                  </div>
                  <div class="col-3">
                    <div class="form-control text-end bg-light">KES <?= number_format((float)$item['amount'], 2) ?></div>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="text-center py-4 text-muted">
                <i class="fas fa-info-circle me-2"></i>No items in this order.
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
            <div class="card-body p-0">
              <div class="d-flex justify-content-between p-2 border-bottom">
                <span class="fw-bold">Subtotal:</span>
                <span>KES <?= number_format($document['subtotal'], 2) ?></span>
              </div>
              
              <?php if (!empty($document['discount_amount']) && $document['discount_amount'] > 0): ?>
              <div class="d-flex justify-content-between p-2 border-bottom">
                <span>Discount:</span>
                <span>KES <?= number_format($document['discount_amount'], 2) ?></span>
              </div>
              <?php endif; ?>
              
              <?php if (!empty($document['tax_amount']) && $document['tax_amount'] > 0): ?>
              <div class="d-flex justify-content-between p-2 border-bottom">
                <span>Tax:</span>
                <span>KES <?= number_format($document['tax_amount'], 2) ?></span>
              </div>
              <?php endif; ?>
              
              <?php if (!empty($document['shipping_amount']) && $document['shipping_amount'] > 0): ?>
              <div class="d-flex justify-content-between p-2 border-bottom">
                <span>Shipping:</span>
                <span>KES <?= number_format($document['shipping_amount'], 2) ?></span>
              </div>
              <?php endif; ?>
              
              <div class="d-flex justify-content-between p-2 bg-light" style="border-radius: 0 0 5px 5px;">
                <span class="fw-bold">Total:</span>
                <span class="fw-bold">KES <?= number_format($document['total_amount'], 2) ?></span>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Signature Section -->
      <div class="row mt-4 mb-4">
        <div class="col-12">
          <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark-navy text-white py-2">
              <h5 class="mb-0 text-center">Authorization</h5>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="border-bottom pb-2 mb-2 mt-5 text-center">
                    <?php 
                    // Check if there's a signature image for the authorizer
                    $authorizedBy = !empty($document['authorized_by']) ? $document['authorized_by'] : '';
                    $authorizedById = null;
                    
                    // If we have a user ID for the authorizer, try to get their signature
                    if (!empty($document['authorized_by_id'])) {
                        $authorizedById = $document['authorized_by_id'];
                        require_once __DIR__ . '/../../../models/User.php';
                        $userModel = new User();
                        $authorizedSignature = $userModel->getUserSignature($authorizedById);
                        
                        if (!empty($authorizedSignature)) {
                            echo '<img src="/Document_Management_System/' . htmlspecialchars($authorizedSignature) . '" alt="Authorized Signature" class="img-fluid" style="max-height: 60px;">';
                        } else {
                            echo htmlspecialchars($authorizedBy);
                        }
                    } else {
                        if (!empty($authorizedBy)) {
                            echo htmlspecialchars($authorizedBy);
                        } else {
                            echo '______________________________________________';
                        }
                    }
                    ?>
                  </div>
                  <div class="text-muted text-center">Authorized Signature</div>
                </div>
                <div class="col-md-6 text-md-end">
                  <div class="border-bottom pb-2 mb-2 mt-5 text-center">
                    <?php if (!empty($document['received_by'])): ?>
                      <?= htmlspecialchars($document['received_by']) ?>
                    <?php else: ?>
                      <?php 
                      // If we have client info, use that for the received by field
                      if (!empty($document['client_name'])) {
                          echo htmlspecialchars($document['client_name']);
                      } else {
                          echo '______________________________________________';
                      }
                      ?>
                    <?php endif; ?>
                  </div>
                  <div class="text-muted text-center">Received By</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
/**
 * Helper function to get the appropriate badge class based on status
 */
if (!function_exists('getStatusBadgeClass')) {
    function getStatusBadgeClass($status) {
        switch ($status) {
            case 'draft':
                return 'secondary';
            case 'sent':
                return 'primary';
            case 'accepted':
                return 'success';
            case 'rejected':
                return 'danger';
            case 'completed':
                return 'info';
            case 'cancelled':
                return 'warning';
            case 'expired':
                return 'dark';
            default:
                return 'secondary';
        }
    }
}
?>

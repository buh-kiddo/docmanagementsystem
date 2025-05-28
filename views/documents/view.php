<?php
// Document view page
$pageTitle = 'View Document - Document Management System';

// Get document types
require_once __DIR__ . '/../../models/DocumentType.php';
$documentTypeModel = new DocumentType();
$documentTypes = $documentTypeModel->getAllTypes();

// Get document type name
$documentTypeName = '';
foreach ($documentTypes as $type) {
    if ($type['id'] == $document['document_type_id']) {
        $documentTypeName = $type['name'];
        break;
    }
}

// Add custom styles for the view page
$extraStyles = <<<EOT
<style>
    .view-document-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    .document-header {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 18px 24px;
        margin-bottom: 24px;
        box-shadow: 0 3px 6px rgba(0,0,0,0.08);
        border-left: 4px solid #4e73df;
    }
    .document-header h1 {
        margin-bottom: 0;
        color: #343a40;
        font-weight: 600;
    }
    .document-number {
        color: #4e73df;
        font-size: 1.1rem;
    }
    .document-header .badge {
        font-size: 0.85rem;
        padding: 0.4rem 0.6rem;
        font-weight: 500;
    }
    .action-buttons {
        display: flex;
        gap: 12px;
    }
    
    /* Print styles */
    @media print {
        /* Hide elements not needed for printing */
        .no-print, .no-print * {
            display: none !important;
        }
        
        /* Basic print styling */
        body {
            background: white !important;
            font-size: 12pt;
            color: black !important;
        }
        
        .view-document-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        
        .card-body {
            padding: 0 !important;
        }
        
        /* Remove page margins */
        @page {
            margin: 1cm;
        }
        
        /* Hide URL and date from footer */
        html {
            height: 100%;
        }
    }
</style>
EOT;

// Start output buffering
ob_start();
?>

<div class="view-document-container">
    <!-- Document Header -->
    <div class="document-header d-flex justify-content-between align-items-center no-print">
        <div>
            <h1 class="h3">
                <i class="fas fa-file-alt me-2"></i> <?= htmlspecialchars($documentTypeName) ?>
            </h1>
            <div class="mt-2">
                <span class="document-number me-3">#<?= htmlspecialchars($document['document_number']) ?></span>
                <?php
                $statusClass = '';
                switch ($document['status']) {
                    case 'draft':
                        $statusClass = 'bg-secondary';
                        break;
                    case 'sent':
                        $statusClass = 'bg-primary';
                        break;
                    case 'paid':
                        $statusClass = 'bg-success';
                        break;
                    case 'overdue':
                        $statusClass = 'bg-danger';
                        break;
                    default:
                        $statusClass = 'bg-info';
                }
                ?>
                <div class="dropdown d-inline-block">                
                    <span class="badge <?= $statusClass ?> dropdown-toggle" id="statusDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                        <?= ucfirst(htmlspecialchars($document['status'])) ?>
                    </span>
                    <ul class="dropdown-menu" aria-labelledby="statusDropdown">
                        <li><a class="dropdown-item <?= $document['status'] === 'draft' ? 'active' : '' ?>" href="#" data-status="draft">Draft</a></li>
                        <li><a class="dropdown-item <?= $document['status'] === 'sent' ? 'active' : '' ?>" href="#" data-status="sent">Sent</a></li>
                        <li><a class="dropdown-item <?= $document['status'] === 'approved' ? 'active' : '' ?>" href="#" data-status="approved">Approved</a></li>
                        <li><a class="dropdown-item <?= $document['status'] === 'rejected' ? 'active' : '' ?>" href="#" data-status="rejected">Rejected</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item <?= $document['status'] === 'paid' ? 'active' : '' ?>" href="#" data-status="paid">Paid</a></li>
                        <li><a class="dropdown-item <?= $document['status'] === 'overdue' ? 'active' : '' ?>" href="#" data-status="overdue">Overdue</a></li>
                    </ul>
                </div>
                <?php if (!empty($document['client_name'])): ?>
                    <span class="ms-3 text-muted">
                        <i class="fas fa-user me-1"></i> <?= htmlspecialchars($document['client_name']) ?>
                    </span>
                <?php endif; ?>
                <?php if (!empty($document['document_date'])): ?>
                    <span class="ms-3 text-muted">
                        <i class="fas fa-calendar-alt me-1"></i> <?= date('M j, Y', strtotime($document['document_date'])) ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>
        <div class="action-buttons">
            <a href="/Document_Management_System/documents/edit.php?id=<?= $document['id'] ?>" class="btn btn-outline-primary">
                <i class="fas fa-edit me-1"></i> Edit
            </a>
            <a href="mailto:?subject=<?= urlencode($documentTypeName . ' - ' . $document['document_number']) ?>&body=<?= urlencode('Please find attached ' . $documentTypeName . ' ' . $document['document_number'] . '.') ?>" class="btn btn-outline-primary">
                <i class="fas fa-envelope me-1"></i> Email
            </a>
            <a href="/Document_Management_System/documents/generate_pdf.php?id=<?= $document['id'] ?>" class="btn btn-outline-dark" target="_blank">
                <i class="fas fa-file me-1"></i> View as Document
            </a>
            <a href="/Document_Management_System/documents/generate_pdf.php?id=<?= $document['id'] ?>&download=true" class="btn btn-outline-success">
                <i class="fas fa-download me-1"></i> Download
            </a>
            <button type="button" class="btn btn-primary" onclick="window.print()">
                <i class="fas fa-print me-1"></i> Print
            </button>
            <button type="button" class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#documentHistoryModal">
                <i class="fas fa-history me-1"></i> History
            </button>
            <a href="/Document_Management_System/documents/index.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to List
            </a>
        </div>
    </div>

    <?php if ($document['document_type_id'] == 1): ?>  <!-- Quotation -->
        <!-- Quotation View Form -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-0">
                <?php 
                // Get company data for the document
                if (isset($document['company_id'])) {
                    require_once __DIR__ . '/../../models/Company.php';
                    $companyModel = new Company();
                    $company = $companyModel->getCompany($document['company_id']);
                } else {
                    $company = [];
                }
                
                // Include the quotation view template
                include __DIR__ . '/quotation/quotation-view_form.php'; 
                ?>
            </div>
        </div>
    <?php elseif ($document['document_type_id'] == 3): ?>  <!-- Invoice -->
        <!-- Invoice View Form -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-0">
                <?php 
                // Get company data for the document
                if (isset($document['company_id'])) {
                    require_once __DIR__ . '/../../models/Company.php';
                    $companyModel = new Company();
                    $company = $companyModel->getCompany($document['company_id']);
                } else {
                    $company = [];
                }
                
                // Include the invoice view template
                include __DIR__ . '/invoice/invoice-view_form.php'; 
                ?>
            </div>
        </div>
    <?php elseif ($document['document_type_id'] == 2): ?>  <!-- LPO -->
        <!-- LPO View Form -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-0">
                <?php 
                // Get company data for the document
                if (isset($document['company_id'])) {
                    require_once __DIR__ . '/../../models/Company.php';
                    $companyModel = new Company();
                    $company = $companyModel->getCompany($document['company_id']);
                } else {
                    $company = [];
                }
                
                // Define the getStatusBadgeClass function if not already defined
                if (!function_exists('getStatusBadgeClass')) {
                    function getStatusBadgeClass($status) {
                        switch ($status) {
                            case 'draft': return 'secondary';
                            case 'sent': return 'primary';
                            case 'accepted': return 'success';
                            case 'rejected': return 'danger';
                            case 'completed': return 'info';
                            case 'cancelled': return 'warning';
                            case 'expired': return 'dark';
                            default: return 'secondary';
                        }
                    }
                }
                
                // Include the LPO view template
                include __DIR__ . '/local_purchase_order/LPO-view_form.php'; 
                ?>
            </div>
        </div>
    <?php else: ?>  <!-- Standard Document -->
        <!-- Standard Document View -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header">
                <i class="fas fa-file-alt me-1"></i>
                Document Information
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5 class="mb-3">Document Details</h5>
                        <table class="table table-borderless">
                            <tr>
                                <th style="width: 150px;">Document Number:</th>
                                <td><?= htmlspecialchars($document['document_number']) ?></td>
                            </tr>
                            <tr>
                                <th>Title:</th>
                                <td><?= htmlspecialchars($document['title']) ?></td>
                            </tr>
                            <tr>
                                <th>Type:</th>
                                <td><?= htmlspecialchars($documentTypeName) ?></td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td><span class="badge <?= $statusClass ?>"><?= ucfirst(htmlspecialchars($document['status'])) ?></span></td>
                            </tr>
                            <tr>
                                <th>Date:</th>
                                <td><?= date('F j, Y', strtotime($document['document_date'])) ?></td>
                            </tr>
                            <?php if (!empty($document['due_date'])): ?>
                            <tr>
                                <th>Valid Until:</th>
                                <td><?= date('F j, Y', strtotime($document['due_date'])) ?></td>
                            </tr>
                            <?php endif; ?>
                            <?php if (!empty($document['reference'])): ?>
                            <tr>
                                <th>Reference:</th>
                                <td><?= htmlspecialchars($document['reference']) ?></td>
                            </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5 class="mb-3">Client Information</h5>
                        <table class="table table-borderless">
                            <tr>
                                <th style="width: 150px;">Client:</th>
                                <td><?= htmlspecialchars($document['client_name']) ?></td>
                            </tr>
                            <?php if (!empty($document['client_email'])): ?>
                            <tr>
                                <th>Email:</th>
                                <td><?= htmlspecialchars($document['client_email']) ?></td>
                            </tr>
                            <?php endif; ?>
                            <?php if (!empty($document['client_phone'])): ?>
                            <tr>
                                <th>Phone:</th>
                                <td><?= htmlspecialchars($document['client_phone']) ?></td>
                            </tr>
                            <?php endif; ?>
                            <?php if (!empty($document['client_address'])): ?>
                            <tr>
                                <th>Address:</th>
                                <td><?= nl2br(htmlspecialchars($document['client_address'])) ?></td>
                            </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
                
                <?php if (!empty($document['description'])): ?>
                <div class="mb-4">
                    <h5 class="mb-3">Description</h5>
                    <div class="p-3 bg-light rounded">
                        <?= nl2br(htmlspecialchars($document['description'])) ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <h5 class="mb-3">Document Items</h5>
                <?php if (!empty($document['items'])): ?>
                <div class="table-responsive mb-4">
                    <table class="table table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th style="width: 50%;">Description</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($document['items'] as $item): ?>
                            <tr>
                                <td><?= nl2br(htmlspecialchars($item['description'])) ?></td>
                                <td class="text-center"><?= htmlspecialchars($item['quantity']) ?></td>
                                <td class="text-end">KES <?= number_format($item['unit_price'], 2) ?></td>
                                <td class="text-end">KES <?= number_format($item['quantity'] * $item['unit_price'], 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                                <td class="text-end">KES <?= number_format($document['subtotal'], 2) ?></td>
                            </tr>
                            <?php if (!empty($document['discount_amount']) && $document['discount_amount'] > 0): ?>
                            <tr>
                                <td colspan="3" class="text-end">Discount:</td>
                                <td class="text-end">KES <?= number_format($document['discount_amount'], 2) ?></td>
                            </tr>
                            <?php endif; ?>
                            <?php if (!empty($document['tax_amount']) && $document['tax_amount'] > 0): ?>
                            <tr>
                                <td colspan="3" class="text-end">Tax:</td>
                                <td class="text-end">KES <?= number_format($document['tax_amount'], 2) ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td class="text-end"><strong>KES <?= number_format($document['total_amount'], 2) ?></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <?php else: ?>
                <div class="alert alert-info">No items in this document.</div>
                <?php endif; ?>
                
                <?php if (!empty($document['notes'])): ?>
                <div class="mb-4">
                    <h5 class="mb-3">Notes</h5>
                    <div class="p-3 bg-light rounded">
                        <?= nl2br(htmlspecialchars($document['notes'])) ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <h5 class="mb-3">Terms & Conditions</h5>
                <?php if (!empty($document['terms_conditions'])): ?>
                <div class="mb-4">
                    <div class="p-3 bg-light rounded">
                        <?= nl2br(htmlspecialchars($document['terms_conditions'])) ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Comments Section -->
<div class="card border-0 shadow-sm mb-4 mt-4 no-print">
    <div class="card-header bg-light">
        <h5 class="mb-0"><i class="fas fa-comments me-2"></i>Comments & Notes</h5>
    </div>
    <div class="card-body">
        <!-- Existing Comments -->
        <div class="comments-container mb-4">
            <?php if (!empty($comments)): ?>
                <?php foreach ($comments as $comment): ?>
                    <div class="comment-item mb-3 p-3 border-start border-3 <?= $comment['user_id'] == Auth::getUserId() ? 'border-primary' : 'border-secondary' ?>" style="background-color: #f8f9fa; border-radius: 5px;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <strong><?= htmlspecialchars($comment['first_name'] . ' ' . $comment['last_name']) ?></strong>
                                <span class="badge bg-secondary ms-2"><?= $comment['comment_type'] === 'general' ? 'External' : ucfirst($comment['comment_type']) ?></span>
                            </div>
                            <small class="text-muted"><?= date('M j, Y g:i A', strtotime($comment['created_at'])) ?></small>
                        </div>
                        <div class="comment-content">
                            <?= nl2br(htmlspecialchars($comment['comment'])) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-info">No comments yet.</div>
            <?php endif; ?>
        </div>
        
        <!-- Comment Success Message -->
        <?php if (isset($_SESSION['comment_success'])): ?>
        <div id="localCommentSuccess" class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> <strong>Success!</strong> <?= $_SESSION['comment_success'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['comment_success']); ?>
        <?php endif; ?>
        
        <!-- Add Comment Form -->
        <form id="commentForm" method="post" action="/Document_Management_System/documents/add_comment.php" class="comment-form">
            <input type="hidden" name="document_id" value="<?= $document['id'] ?>">
            <div class="mb-3">
                <label for="comment_content" class="form-label">Add a Comment</label>
                <textarea class="form-control" id="comment_content" name="content" rows="3" required></textarea>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="comment_type" name="comment_type" value="review" checked>
                <label class="form-check-label" for="comment_type">
                    Internal Note (only visible to your team)
                </label>
            </div>
            <div id="commentError" class="alert alert-danger d-none"></div>
            <div id="commentSuccess" class="alert alert-success d-none">Comment added successfully!</div>
            <button type="submit" class="btn btn-primary" id="addCommentBtn">Add Comment</button>
        </form>
    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusUpdateModal" tabindex="-1" aria-labelledby="statusUpdateModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="statusUpdateModalLabel">Update Document Status</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Are you sure you want to change the status to <strong id="newStatusText"></strong>?</p>
        <form id="statusUpdateForm" method="post" action="/Document_Management_System/documents/update_status.php">
          <input type="hidden" name="document_id" value="<?= $document['id'] ?>">
          <input type="hidden" name="status" id="newStatusInput">
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="confirmStatusUpdate">Update Status</button>
      </div>
    </div>
  </div>
</div>

<script>
// Status update functionality
document.addEventListener('DOMContentLoaded', function() {
    // Get all status dropdown items
    const statusItems = document.querySelectorAll('.dropdown-item[data-status]');
    const statusUpdateModal = new bootstrap.Modal(document.getElementById('statusUpdateModal'));
    const newStatusText = document.getElementById('newStatusText');
    const newStatusInput = document.getElementById('newStatusInput');
    const statusUpdateForm = document.getElementById('statusUpdateForm');
    const confirmStatusUpdate = document.getElementById('confirmStatusUpdate');
    
    // Add click event to each status item
    statusItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const status = this.getAttribute('data-status');
            
            // Update modal content
            newStatusText.textContent = status.charAt(0).toUpperCase() + status.slice(1);
            newStatusInput.value = status;
            
            // Show the modal
            statusUpdateModal.show();
        });
    });
    
    // Handle form submission
    confirmStatusUpdate.addEventListener('click', function() {
        statusUpdateForm.submit();
    });
});
</script>

<!-- Email Document Modal -->
<div class="modal fade" id="emailDocumentModal" tabindex="-1" aria-labelledby="emailDocumentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="emailDocumentModalLabel">Email Document</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="emailDocumentForm" method="post" action="/Document_Management_System/documents/email_document.php">
          <input type="hidden" name="document_id" value="<?= $document['id'] ?>">
          
          <div class="mb-3">
            <label for="email_to" class="form-label">To</label>
            <input type="email" class="form-control" id="email_to" name="email_to" value="<?= !empty($document['client_email']) ? htmlspecialchars($document['client_email']) : '' ?>" required>
            <small class="text-muted">Separate multiple email addresses with commas</small>
          </div>
          
          <div class="mb-3">
            <label for="email_cc" class="form-label">CC</label>
            <input type="email" class="form-control" id="email_cc" name="email_cc" multiple>
          </div>
          
          <div class="mb-3">
            <label for="email_subject" class="form-label">Subject</label>
            <input type="text" class="form-control" id="email_subject" name="email_subject" value="<?= htmlspecialchars($documentTypeName) ?> #<?= htmlspecialchars($document['document_number']) ?>" required>
          </div>
          
          <div class="mb-3">
            <label for="email_message" class="form-label">Message</label>
            <textarea class="form-control" id="email_message" name="email_message" rows="5" required>Dear Client,

Please find attached <?= strtolower(htmlspecialchars($documentTypeName)) ?> #<?= htmlspecialchars($document['document_number']) ?>.

If you have any questions, please don't hesitate to contact us.

Best regards,
<?= htmlspecialchars($document['first_name'] . ' ' . $document['last_name']) ?>
<?= htmlspecialchars($document['company_name']) ?></textarea>
          </div>
          
          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="attach_pdf" name="attach_pdf" value="1" checked>
            <label class="form-check-label" for="attach_pdf">
              Attach PDF version
            </label>
          </div>
          
          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="mark_as_sent" name="mark_as_sent" value="1" checked>
            <label class="form-check-label" for="mark_as_sent">
              Mark document as "Sent" after sending email
            </label>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="sendEmailBtn">Send Email</button>
      </div>
    </div>
  </div>
</div>

<!-- Document History Modal -->
<div class="modal fade" id="documentHistoryModal" tabindex="-1" aria-labelledby="documentHistoryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="documentHistoryModalLabel">Document History</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Date & Time</th>
                <th>User</th>
                <th>Action</th>
                <th>Details</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              // Get document history from audit log
              require_once __DIR__ . '/../../models/AuditLog.php';
              $auditLogModel = new AuditLog();
              $documentHistory = $auditLogModel->getLogsByEntity('document', $document['id']);
              
              if (!empty($documentHistory)):
                foreach ($documentHistory as $historyItem):
              ?>
              <tr>
                <td><?= date('M j, Y g:i A', strtotime($historyItem['created_at'])) ?></td>
                <td><?= htmlspecialchars($historyItem['first_name'] . ' ' . $historyItem['last_name']) ?></td>
                <td>
                  <?php 
                  $actionClass = '';
                  switch ($historyItem['action']) {
                    case 'create':
                      $actionClass = 'bg-success';
                      break;
                    case 'update':
                    case 'update_status':
                      $actionClass = 'bg-primary';
                      break;
                    case 'delete':
                      $actionClass = 'bg-danger';
                      break;
                    case 'email':
                      $actionClass = 'bg-info';
                      break;
                    default:
                      $actionClass = 'bg-secondary';
                  }
                  ?>
                  <span class="badge <?= $actionClass ?>"><?= ucfirst(str_replace('_', ' ', $historyItem['action'])) ?></span>
                </td>
                <td><?= htmlspecialchars($historyItem['details'] ?? 'No details available') ?></td>
              </tr>
              <?php 
                endforeach;
              else:
              ?>
              <tr>
                <td colspan="4" class="text-center">No history available</td>
              </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
// Email document functionality
document.addEventListener('DOMContentLoaded', function() {
    const sendEmailBtn = document.getElementById('sendEmailBtn');
    const emailDocumentForm = document.getElementById('emailDocumentForm');
    
    if (sendEmailBtn && emailDocumentForm) {
        sendEmailBtn.addEventListener('click', function() {
            if (emailDocumentForm.checkValidity()) {
                emailDocumentForm.submit();
            } else {
                emailDocumentForm.reportValidity();
            }
        });
    }
    
    // Comment form submission
    const commentForm = document.getElementById('commentForm');
    const commentError = document.getElementById('commentError');
    const commentSuccess = document.getElementById('commentSuccess');
    const commentContent = document.getElementById('comment_content');
    const addCommentBtn = document.getElementById('addCommentBtn');
    const commentsContainer = document.querySelector('.comments-container');
    
    if (commentForm) {
        commentForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Disable the submit button to prevent multiple submissions
            if (addCommentBtn) {
                addCommentBtn.disabled = true;
                addCommentBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...';
            }
            
            // Hide previous messages
            commentError.classList.add('d-none');
            commentSuccess.classList.add('d-none');
            
            // Validate form
            if (!commentContent.value.trim()) {
                commentError.textContent = 'Comment cannot be empty';
                commentError.classList.remove('d-none');
                
                // Re-enable the submit button
                if (addCommentBtn) {
                    addCommentBtn.disabled = false;
                    addCommentBtn.textContent = 'Add Comment';
                }
                return;
            }
            
            // Use traditional form submission instead of AJAX
            commentForm.submit();
        });
    }
    
    // Auto-dismiss success message after 5 seconds
    const localCommentSuccess = document.getElementById('localCommentSuccess');
    if (localCommentSuccess) {
        setTimeout(function() {
            const closeBtn = localCommentSuccess.querySelector('.btn-close');
            if (closeBtn) {
                closeBtn.click();
            } else {
                localCommentSuccess.classList.add('fade');
                setTimeout(function() {
                    localCommentSuccess.style.display = 'none';
                }, 150);
            }
        }, 5000); // 5 seconds
    }
    
    // Document history modal
    const documentHistoryModal = new bootstrap.Modal(document.getElementById('documentHistoryModal'));
    
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Auto-hide flash messages
    if (document.querySelector('.alert-dismissible')) {
        setTimeout(function() {
            const flashAlert = document.querySelector('.alert-dismissible');
            if (flashAlert) {
                const alertInstance = bootstrap.Alert.getInstance(flashAlert);
                if (alertInstance) {
                    alertInstance.close();
                } else {
                    // Fallback if the Alert instance doesn't exist
                    flashAlert.classList.add('fade');
                    setTimeout(function() {
                        flashAlert.style.display = 'none';
                    }, 150);
                }
            }
        }, 5000); // 5 seconds
    }
});
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>
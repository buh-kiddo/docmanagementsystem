<?php
// Document edit page
$pageTitle = 'Edit Document - Document Management System';

// Get document type name
$documentTypeName = '';
foreach ($documentTypes as $type) {
    if ($type['id'] == $document['document_type_id']) {
        $documentTypeName = $type['name'];
        break;
    }
}

// Add custom styles for the edit page
$extraStyles = <<<EOT
<style>
    .edit-document-container {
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
    .action-buttons .btn {
        padding: 0.5rem 1rem;
        font-weight: 500;
    }
    .section-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: #343a40;
    }
    .document-item-row {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 16px;
        border: 1px solid #e9ecef;
    }
    .remove-item-btn {
        color: #dc3545;
        cursor: pointer;
        font-size: 0.9rem;
    }
    .remove-item-btn:hover {
        text-decoration: underline;
    }
    .add-item-btn {
        background-color: #f8f9fa;
        border: 1px dashed #ced4da;
        border-radius: 8px;
        padding: 12px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
    }
    .add-item-btn:hover {
        background-color: #e9ecef;
    }
</style>
EOT;

// Start output buffering
ob_start();
?>

<div class="edit-document-container">
    <!-- Document Header -->
    <div class="document-header d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3">
                <i class="fas fa-edit me-2"></i> Edit <?= htmlspecialchars($documentTypeName) ?>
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
                <span class="badge <?= $statusClass ?>"><?= ucfirst(htmlspecialchars($document['status'])) ?></span>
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
            <a href="/Document_Management_System/documents/view.php?id=<?= $document['id'] ?>" class="btn btn-outline-primary">
                <i class="fas fa-eye me-1"></i> View
            </a>
            <a href="/Document_Management_System/documents/index.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to List
            </a>
        </div>
    </div>

    <?php if ($document['document_type_id'] == 1): ?>  <!-- Quotation -->
        <!-- Quotation Edit Form -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-0">
                <form action="/Document_Management_System/documents/edit.php?id=<?= $document['id'] ?>" method="post" id="edit-quotation-form" class="needs-validation" novalidate>
                    <input type="hidden" name="edit_document" value="1">
                    <input type="hidden" name="document_id" value="<?= $document['id'] ?>">
                    
                    <?php 
                    // Get company information
                    require_once __DIR__ . '/../../models/Company.php';
                    $companyModel = new Company();
                    $company = $companyModel->getCompany(Auth::getCompanyId());
                    if (!$company) {
                        $company = [];
                    }
                    
                    // Set isEditMode flag to true for the quotation form
                    $isEditMode = true;
                    
                    // Include the quotation form template
                    include __DIR__ . '/quotation/quotation-edit_form.php'; 
                    ?>
                </form>
            </div>
        </div>
    <?php elseif ($document['document_type_id'] == 3): ?>  <!-- Invoice -->
        <!-- Invoice Edit Form -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-0">
                <form action="/Document_Management_System/documents/edit.php?id=<?= $document['id'] ?>" method="post" id="edit-invoice-form" class="needs-validation" novalidate>
                    <input type="hidden" name="edit_document" value="1">
                    <input type="hidden" name="document_id" value="<?= $document['id'] ?>">
                    
                    <?php 
                    // Get company information
                    require_once __DIR__ . '/../../models/Company.php';
                    $companyModel = new Company();
                    $company = $companyModel->getCompany(Auth::getCompanyId());
                    if (!$company) {
                        $company = [];
                    }
                    
                    // Set isEditMode flag to true for the invoice form
                    $isEditMode = true;
                    
                    // Include the invoice form template
                    include __DIR__ . '/invoice/invoice-edit_form.php'; 
                    ?>
                </form>
            </div>
        </div>
    <?php elseif ($document['document_type_id'] == 2): ?>  <!-- LPO -->
        <!-- LPO Edit Form -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-0">
                <form action="/Document_Management_System/documents/edit.php?id=<?= $document['id'] ?>" method="post" id="edit-lpo-form" class="needs-validation" novalidate>
                    <input type="hidden" name="edit_document" value="1">
                    <input type="hidden" name="document_id" value="<?= $document['id'] ?>">
                    
                    <?php 
                    // Get company information
                    require_once __DIR__ . '/../../models/Company.php';
                    $companyModel = new Company();
                    $company = $companyModel->getCompany(Auth::getCompanyId());
                    if (!$company) {
                        $company = [];
                    }
                    
                    // Set isEditMode flag to true for the LPO form
                    $isEditMode = true;
                    
                    // Include the LPO edit form template
                    include __DIR__ . '/local_purchase_order/LPO-edit_form.php'; 
                    ?>
                </form>
            </div>
        </div>
    <?php else: ?>  <!-- Standard Document -->
        <!-- Standard Document Form -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header">
                <i class="fas fa-file-alt me-1"></i>
                Document Information
            </div>
            <div class="card-body">
                <form action="/Document_Management_System/documents/edit.php?id=<?= $document['id'] ?>" method="post" class="needs-validation" novalidate>
                    <input type="hidden" name="edit_document" value="1">
                    <input type="hidden" name="document_id" value="<?= $document['id'] ?>">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($document['title']) ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label for="document_number" class="form-label">Document Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="document_number" name="document_number" value="<?= htmlspecialchars($document['document_number']) ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="draft" <?= $document['status'] == 'draft' ? 'selected' : '' ?>>Draft</option>
                                <option value="sent" <?= $document['status'] == 'sent' ? 'selected' : '' ?>>Sent</option>
                                <option value="accepted" <?= $document['status'] == 'accepted' ? 'selected' : '' ?>>Accepted</option>
                                <option value="rejected" <?= $document['status'] == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                <option value="expired" <?= $document['status'] == 'expired' ? 'selected' : '' ?>>Expired</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                            <select class="form-select" id="client_id" name="client_id" required>
                                <option value="">-- Select Client --</option>
                                <?php foreach ($clients as $client): ?>
                                    <option value="<?= $client['id'] ?>" <?= $client['id'] == $document['client_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($client['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="document_date" class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="document_date" name="document_date" value="<?= date('Y-m-d', strtotime($document['document_date'])) ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label for="valid_until" class="form-label">Valid Until</label>
                            <input type="date" class="form-control" id="valid_until" name="valid_until" value="<?= !empty($document['valid_until']) ? date('Y-m-d', strtotime($document['valid_until'])) : '' ?>">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($document['description']) ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="reference" class="form-label">Reference</label>
                            <input type="text" class="form-control" id="reference" name="reference" value="<?= htmlspecialchars($document['reference']) ?>">
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h5 class="section-title">Document Items</h5>
                    
                    <div id="items-container">
                        <?php foreach ($document['items'] as $index => $item): ?>
                            <div class="document-item-row">
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label">Description <span class="text-danger">*</span></label>
                                        <textarea class="form-control" name="item_description[]" rows="2" required><?= htmlspecialchars($item['description']) ?></textarea>
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <label class="form-label">Quantity <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" name="item_quantity[]" min="1" step="1" value="<?= $item['quantity'] ?>" required>
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <label class="form-label">Unit Price <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">KES</span>
                                            <input type="number" class="form-control" name="item_unit_price[]" min="0" step="0.01" value="<?= $item['unit_price'] ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <label class="form-label">Amount</label>
                                        <div class="input-group">
                                            <span class="input-group-text">KES</span>
                                            <input type="text" class="form-control" value="<?= number_format($item['quantity'] * $item['unit_price'], 2) ?>" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-end mt-2">
                                    <a href="javascript:void(0)" class="remove-item-btn text-danger">
                                        <i class="fas fa-trash-alt me-1"></i> Remove Item
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="add-item-btn mt-3 mb-4" id="add-item-btn">
                        <i class="fas fa-plus me-1"></i> Add Item
                    </div>
                    
                    <template id="item-template">
                        <div class="document-item-row">
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control" name="item_description[]" rows="2" required></textarea>
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label class="form-label">Quantity <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="item_quantity[]" min="1" step="1" value="1" required>
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label class="form-label">Unit Price <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">KES</span>
                                        <input type="number" class="form-control" name="item_unit_price[]" min="0" step="0.01" value="0.00" required>
                                    </div>
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label class="form-label">Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-text">KES</span>
                                        <input type="text" class="form-control" value="0.00" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end mt-2">
                                <a href="javascript:void(0)" class="remove-item-btn text-danger">
                                    <i class="fas fa-trash-alt me-1"></i> Remove Item
                                </a>
                            </div>
                        </div>
                    </template>
                    
                    <hr class="my-4">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"><?= htmlspecialchars($document['notes']) ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-body">
                                    <table class="totals-table w-100">
                                        <tr>
                                            <td>Subtotal: </td>
                                            <td><input type="text" class="form-control text-end totals-field" id="subtotal" name="subtotal" value="KES <?= number_format($document['subtotal'], 2) ?>" readonly></td>
                                        </tr>
                                        <tr id="discount-row" style="<?= $document['discount_amount'] > 0 ? '' : 'display: none;' ?>" class="hoverable-row">
                                            <td>Discount: </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="input-group flex-grow-1">
                                                        <input type="number" class="form-control text-end totals-field mt-2" step="0.01" id="discount_rate" name="discount_rate" value="<?= $document['discount_amount'] > 0 ? ($document['subtotal'] > 0 ? ($document['discount_amount'] / $document['subtotal'] * 100) : 0) : 0 ?>">
                                                        <span class="input-group-text discount-type mt-2" id="discount-type-toggle" style="cursor: pointer; border-top-right-radius: 5px; border-bottom-right-radius: 5px;">%</span>
                                                        <input type="hidden" id="discount_type" name="discount_type" value="percentage">
                                                    </div>
                                                    <button type="button" class="btn btn-sm btn-outline-danger ms-2 mt-2 close-discount action-button" style="width: 32px; height: 32px; padding: 0; visibility: hidden;">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr id="tax-row" style="<?= $document['tax_amount'] > 0 ? '' : 'display: none;' ?>" class="hoverable-row">
                                            <td>Tax Rate: </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="input-group flex-grow-1">
                                                        <input type="number" class="form-control text-end totals-field mt-2" step="0.01" id="tax_rate" name="tax_rate" value="<?= $document['tax_amount'] > 0 ? ($document['subtotal'] - $document['discount_amount'] > 0 ? ($document['tax_amount'] / ($document['subtotal'] - $document['discount_amount']) * 100) : 0) : 16 ?>">
                                                        <span class="input-group-text tax-type mt-2" id="tax-type-toggle" style="cursor: pointer; border-top-right-radius: 5px; border-bottom-right-radius: 5px;">%</span>
                                                        <input type="hidden" id="tax_type" name="tax_type" value="percentage">
                                                    </div>
                                                    <button type="button" class="btn btn-sm btn-outline-danger ms-2 mt-2 close-tax action-button" style="width: 32px; height: 32px; padding: 0; visibility: hidden;">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">
                                                <div class="d-flex justify-content-between mt-2 mb-2">
                                                    <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1" id="add-discount" style="width: 100px; font-size: 0.85rem;">
                                                        <i class="fas fa-tag me-1"></i> Discount
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1" id="add-tax" style="width: 80px; font-size: 0.85rem;">
                                                        <i class="fas fa-percent me-1"></i> Tax
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2"><hr></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Total:</strong></td>
                                            <td><input type="text" class="form-control text-end fw-bold totals-field" id="total_amount" name="total_amount" value="KES <?= number_format($document['total_amount'], 2) ?>" readonly></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="terms" class="form-label">Terms & Conditions</label>
                            <textarea class="form-control" id="terms" name="terms" rows="3"><?= htmlspecialchars($document['terms']) ?></textarea>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end mt-4">
                        <a href="/Document_Management_System/documents/index.php" class="btn btn-outline-secondary me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Document</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php
$content = ob_get_clean();

// Add custom JavaScript for the document edit form
$extraScripts = <<<EOT
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Item management
    const itemsContainer = document.getElementById('items-container');
    const addItemBtn = document.getElementById('add-item-btn');
    const itemTemplate = document.getElementById('item-template');
    
    // Add item functionality
    if (addItemBtn && itemTemplate) {
        addItemBtn.addEventListener('click', function() {
            const newItem = document.importNode(itemTemplate.content, true);
            itemsContainer.appendChild(newItem);
            
            // Add event listeners to the new item
            const newItemRow = itemsContainer.lastElementChild;
            addItemEvents(newItemRow);
            updateTotals();
        });
    }
    
    // Add event listeners to existing items
    const existingItems = itemsContainer.querySelectorAll('.document-item-row');
    existingItems.forEach(function(item) {
        addItemEvents(item);
    });
    
    // Function to add event listeners to an item row
    function addItemEvents(itemRow) {
        const removeBtn = itemRow.querySelector('.remove-item-btn');
        const quantityInput = itemRow.querySelector('input[name="item_quantity[]"]');
        const priceInput = itemRow.querySelector('input[name="item_unit_price[]"]');
        const amountInput = itemRow.querySelector('input[readonly]');
        
        if (removeBtn) {
            removeBtn.addEventListener('click', function() {
                itemRow.remove();
                updateTotals();
            });
        }
        
        if (quantityInput && priceInput && amountInput) {
            quantityInput.addEventListener('input', function() {
                updateItemAmount(quantityInput, priceInput, amountInput);
                updateTotals();
            });
            
            priceInput.addEventListener('input', function() {
                updateItemAmount(quantityInput, priceInput, amountInput);
                updateTotals();
            });
        }
    }
    
    // Function to update an item's amount
    function updateItemAmount(quantityInput, priceInput, amountInput) {
        const quantity = parseFloat(quantityInput.value) || 0;
        const price = parseFloat(priceInput.value) || 0;
        const amount = quantity * price;
        
        amountInput.value = 'KES ' + amount.toFixed(2);
    }
    
    // Function to update totals
    function updateTotals() {
        const quantityInputs = document.querySelectorAll('input[name="item_quantity[]"]');
        const priceInputs = document.querySelectorAll('input[name="item_unit_price[]"]');
        const subtotalInput = document.getElementById('subtotal');
        const totalInput = document.getElementById('total_amount');
        const discountRateInput = document.getElementById('discount_rate');
        const taxRateInput = document.getElementById('tax_rate');
        const discountRow = document.getElementById('discount-row');
        const taxRow = document.getElementById('tax-row');
        
        // Calculate subtotal
        let subtotal = 0;
        for (let i = 0; i < quantityInputs.length; i++) {
            const quantity = parseFloat(quantityInputs[i].value) || 0;
            const price = parseFloat(priceInputs[i].value) || 0;
            subtotal += quantity * price;
        }
        
        // Update subtotal display
        if (subtotalInput) {
            subtotalInput.value = 'KES ' + subtotal.toFixed(2);
        }
        
        // Calculate discount
        let discountAmount = 0;
        if (discountRow && discountRow.style.display !== 'none' && discountRateInput) {
            const discountRate = parseFloat(discountRateInput.value) || 0;
            discountAmount = subtotal > 0 ? subtotal * (discountRate / 100) : 0;
        }
        
        // Calculate tax
        let taxAmount = 0;
        if (taxRow && taxRow.style.display !== 'none' && taxRateInput) {
            const taxRate = parseFloat(taxRateInput.value) || 0;
            const taxBase = subtotal - discountAmount;
            taxAmount = taxBase > 0 ? taxBase * (taxRate / 100) : 0;
        }
        
        // Calculate total
        const total = subtotal - discountAmount + taxAmount;
        
        // Update total display
        if (totalInput) {
            totalInput.value = 'KES ' + total.toFixed(2);
        }
    }
    
    // Tax and discount toggle functionality
    const addTaxBtn = document.getElementById('add-tax');
    const addDiscountBtn = document.getElementById('add-discount');
    const closeTaxBtn = document.querySelector('.close-tax');
    const closeDiscountBtn = document.querySelector('.close-discount');
    
    if (addTaxBtn && taxRow) {
        addTaxBtn.addEventListener('click', function() {
            taxRow.style.display = '';
            updateTotals();
        });
    }
    
    if (addDiscountBtn && discountRow) {
        addDiscountBtn.addEventListener('click', function() {
            discountRow.style.display = '';
            updateTotals();
        });
    }
    
    if (closeTaxBtn && taxRow) {
        closeTaxBtn.addEventListener('click', function() {
            taxRow.style.display = 'none';
            if (taxRateInput) {
                taxRateInput.value = 0;
            }
            updateTotals();
        });
    }
    
    if (closeDiscountBtn && discountRow) {
        closeDiscountBtn.addEventListener('click', function() {
            discountRow.style.display = 'none';
            if (discountRateInput) {
                discountRateInput.value = 0;
            }
            updateTotals();
        });
    }
    
    // Add hover effect to show/hide close buttons
    const hoverableRows = document.querySelectorAll('.hoverable-row');
    hoverableRows.forEach(function(row) {
        const closeBtn = row.querySelector('.action-button');
        
        if (closeBtn) {
            row.addEventListener('mouseenter', function() {
                closeBtn.style.visibility = 'visible';
            });
            
            row.addEventListener('mouseleave', function() {
                closeBtn.style.visibility = 'hidden';
            });
        }
    });
    
    // Initialize totals on page load
    updateTotals();
    
    // Tax and discount rate input event listeners
    if (taxRateInput) {
        taxRateInput.addEventListener('input', updateTotals);
    }
    
    if (discountRateInput) {
        discountRateInput.addEventListener('input', updateTotals);
    }
});
</script>
EOT;

require_once __DIR__ . '/../layouts/main.php';
?>
<?php
// Document creation form
$pageTitle = isset($documentTypeName) ? 'Create New ' . $documentTypeName . ' - Document Management System' : 'Create Document - Document Management System';

// Add extra scripts for document form
$extraScripts = '';

// Only include the document items script for standard documents
if (!isset($selectedDocumentType) || $selectedDocumentType != '3') {
    $extraScripts .= '
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Initialize document form
        setupDocumentItemsForm();
        
        // Add first item row if none exists
        if (document.querySelectorAll(".line-item").length === 0) {
            document.getElementById("add-item-button").click();
        }
        
        // Add hover event listeners to show/hide action buttons
        const hoverableRows = document.querySelectorAll(".hoverable-row");
        hoverableRows.forEach(row => {
            row.addEventListener("mouseenter", function() {
                const actionButton = this.querySelector(".action-button");
                if (actionButton) actionButton.style.visibility = "visible";
            });
            
            row.addEventListener("mouseleave", function() {
                const actionButton = this.querySelector(".action-button");
                if (actionButton) actionButton.style.visibility = "hidden";
            });
        });
        
        // Add event listeners for tax and discount buttons
        const addTaxBtn = document.getElementById("add-tax");
        const addDiscountBtn = document.getElementById("add-discount");
        const taxRow = document.getElementById("tax-row");
        const discountRow = document.getElementById("discount-row");
        const closeTaxBtn = document.querySelector(".close-tax");
        const closeDiscountBtn = document.querySelector(".close-discount");
        
        // Function to show tax row and hide tax button
        if (addTaxBtn && taxRow && closeTaxBtn) {
            addTaxBtn.addEventListener("click", function() {
                taxRow.style.display = "table-row";
                this.style.display = "none";
                updateTotals();
            });
            
            // Close tax button functionality
            closeTaxBtn.addEventListener("click", function() {
                taxRow.style.display = "none";
                addTaxBtn.style.display = "inline-block";
                updateTotals();
            });
        }
        
        // Function to show discount row and hide discount button
        if (addDiscountBtn && discountRow && closeDiscountBtn) {
            addDiscountBtn.addEventListener("click", function() {
                discountRow.style.display = "table-row";
                this.style.display = "none";
                updateTotals();
            });
            
            // Close discount button functionality
            closeDiscountBtn.addEventListener("click", function() {
                discountRow.style.display = "none";
                addDiscountBtn.style.display = "inline-block";
                updateTotals();
            });
        }
        
        // Toggle between percentage and fixed amount for tax and discount
        const taxTypeToggle = document.getElementById("tax-type-toggle");
        const discountTypeToggle = document.getElementById("discount-type-toggle");
        
        if (taxTypeToggle) {
            taxTypeToggle.addEventListener("click", function() {
                const taxType = document.getElementById("tax_type");
                if (taxType.value === "percentage") {
                    taxType.value = "fixed";
                    this.textContent = "KES";
                } else {
                    taxType.value = "percentage";
                    this.textContent = "%";
                }
                updateTotals();
            });
        }
        
        if (discountTypeToggle) {
            discountTypeToggle.addEventListener("click", function() {
                const discountType = document.getElementById("discount_type");
                if (discountType.value === "percentage") {
                    discountType.value = "fixed";
                    this.textContent = "KES";
                } else {
                    discountType.value = "percentage";
                    this.textContent = "%";
                }
                updateTotals();
            });
        }
    });
</script>
';
}

ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <?php if (isset($documentTypeName)): ?>
            <i class="fas fa-file-alt me-2"></i> Create New <?= htmlspecialchars($documentTypeName) ?>
        <?php else: ?>
            <i class="fas fa-file-alt me-2"></i> Create New Document
        <?php endif; ?>
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <?php if (isset($selectedDocumentType)): ?>
            <a href="/Document_Management_System/documents/index.php?document_type=<?= $selectedDocumentType ?>" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to <?= htmlspecialchars($documentTypeName) ?> Documents
            </a>
        <?php else: ?>
            <a href="/Document_Management_System/documents/index.php" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Documents
            </a>
        <?php endif; ?>
    </div>
</div>

<?php if (isset($selectedDocumentType) && $selectedDocumentType == '1'): ?>
    <!-- Custom Quotation Form -->
    <form action="/Document_Management_System/documents/create.php" method="post" enctype="multipart/form-data">
        <?php 
        // Get company information
        require_once __DIR__ . '/../../models/Company.php';
        $companyModel = new Company();
        // Make sure we're using the correct method name
        $company = $companyModel->getCompany(Auth::getCompanyId());
        // If company is null, create an empty array to avoid errors
        if (!$company) {
            $company = [];
        }
        
        // Include the quotation form template
        include __DIR__ . '/quotation/Quotation-create_form.php'; 
        ?>
    </form>
<?php elseif (isset($selectedDocumentType) && $selectedDocumentType == '2'): ?>
    <!-- Custom LPO Form -->
    <form action="/Document_Management_System/documents/create.php" method="post" enctype="multipart/form-data">
        <?php 
        // Get company information
        require_once __DIR__ . '/../../models/Company.php';
        $companyModel = new Company();
        // Make sure we're using the correct method name
        $company = $companyModel->getCompany(Auth::getCompanyId());
        // If company is null, create an empty array to avoid errors
        if (!$company) {
            $company = [];
        }
        
        // Include the LPO form template
        include __DIR__ . '/local_purchase_order/LPO-create_form.php'; 
        ?>
    </form>
<?php elseif (isset($selectedDocumentType) && $selectedDocumentType == '3'): ?>
    <!-- Custom Invoice Form -->
    <form action="/Document_Management_System/documents/create.php" method="post" enctype="multipart/form-data">
        <?php 
        // Get company information
        require_once __DIR__ . '/../../models/Company.php';
        $companyModel = new Company();
        // Make sure we're using the correct method name
        $company = $companyModel->getCompany(Auth::getCompanyId());
        // If company is null, create an empty array to avoid errors
        if (!$company) {
            $company = [];
        }
        
        // Include the invoice form template
        include __DIR__ . '/invoice/Invoice-create_form.php'; 
        ?>
    </form>
<?php else: ?>
    <!-- Standard Document Form -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-file-alt me-1"></i>
            Document Information
        </div>
        <div class="card-body">
            <form action="/Document_Management_System/documents/create.php" method="post">
                <!-- Document Type and Client -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="document_type_id" class="form-label">Document Type <span class="text-danger">*</span></label>
                        <select class="form-select" id="document_type_id" name="document_type_id" required>
                            <option value="">Select Document Type</option>
                            <?php foreach ($documentTypes as $type): ?>
                                <option value="<?= $type['id'] ?>" <?= isset($selectedDocumentType) && $selectedDocumentType == $type['id'] ? 'selected' : '' ?>><?= htmlspecialchars($type['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                        <select class="form-select" id="client_id" name="client_id" required>
                            <option value="">Select Client</option>
                            <?php foreach ($clients as $client): ?>
                                <option value="<?= $client['id'] ?>"><?= htmlspecialchars($client['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <!-- Title and Description -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="col-md-6">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="draft" selected>Draft</option>
                            <option value="pending_approval">Pending Approval</option>
                            <option value="approved">Approved</option>
                        </select>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                </div>
                
                <!-- Dates -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="issue_date" class="form-label">Issue Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="issue_date" name="issue_date" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="due_date" class="form-label">Due Date</label>
                        <input type="date" class="form-control" id="due_date" name="due_date">
                    </div>
                </div>
                
                <!-- Document Items -->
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
                        <div id="document-items" class="mb-3">
                            <!-- Items will be added here dynamically -->
                            <div class="text-center py-4 text-muted" id="empty-line-item">
                                <i class="fas fa-info-circle me-2"></i>No items added yet. Click the 'Add Item' button to add your first item.
                            </div>
                        </div>
                        
                        <!-- Add Line Item Button -->
                        <div class="text-start mt-3">
                            <button type="button" class="btn btn-outline-primary" id="add-item-button">
                                <i class="fas fa-plus me-2"></i>Add Item
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Item Template (hidden) -->
                <template id="item-template">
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
                            <button type="button" class="btn btn-sm btn-outline-danger remove-item p-1" style="visibility: hidden; width: 28px; height: 28px;">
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
                                <!-- Notes -->
                                <div class="mb-4">
                                    <h5 class="mb-3">Notes</h5>
                                    <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Add notes visible to your client"></textarea>
                                </div>
                                
                                <!-- Terms -->
                                <div>
                                    <h5 class="mb-3">Terms & Conditions</h5>
                                    <textarea class="form-control" id="terms_conditions" name="terms_conditions" rows="3" placeholder="Add your terms and conditions">1. This document is valid for 30 days from the date of issue.
2. Prices are subject to change without prior notice.
3. Payment terms: 50% advance, balance upon delivery.</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Spacer column -->
                    <div class="col-md-1"></div>
                    
                    <!-- Totals Section -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-body">
                                <table class="totals-table w-100">
                                    <tr>
                                        <td>Subtotal: </td>
                                        <td><input type="text" class="form-control text-end totals-field" id="subtotal" name="subtotal" value="KES 0.00" readonly></td>
                                    </tr>
                                    <tr id="discount-row" style="display: none;" class="hoverable-row">
                                        <td>Discount: </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="input-group flex-grow-1">
                                                    <input type="number" class="form-control text-end totals-field mt-2" step="0.01" id="discount_rate" name="discount_rate" value="0">
                                                    <span class="input-group-text discount-type mt-2" id="discount-type-toggle" style="cursor: pointer; border-top-right-radius: 5px; border-bottom-right-radius: 5px;">%</span>
                                                    <input type="hidden" id="discount_type" name="discount_type" value="percentage">
                                                </div>
                                                <button type="button" class="btn btn-sm btn-outline-danger ms-2 mt-2 close-discount action-button" style="width: 32px; height: 32px; padding: 0; visibility: hidden;">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr id="tax-row" style="display: none;" class="hoverable-row">
                                        <td>Tax Rate: </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="input-group flex-grow-1">
                                                    <input type="number" class="form-control text-end totals-field mt-2" step="0.01" id="tax_rate" name="tax_rate" value="16">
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
                                        <td><input type="text" class="form-control text-end fw-bold totals-field" id="total_amount" name="total_amount" value="KES 0.00" readonly></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Submit Buttons -->
                <div class="row mt-4 mb-4">
                    <div class="col-12 d-flex justify-content-between">
                        <a href="/Document_Management_System/documents/index.php" class="btn btn-outline-secondary cancel-btn">
                            <i class="fas fa-times me-1"></i> Cancel
                        </a>
                        <style>
                            .cancel-btn:hover {
                                background-color: #dc3545 !important;
                                color: white !important;
                                border-color: #dc3545 !important;
                            }
                        </style>
                        <div>
                            <button type="submit" name="save_draft" value="1" class="btn btn-secondary me-2">
                                <i class="fas fa-save me-1"></i> Save as Draft
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-1"></i> Create Document
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>

<script>
// Function to set up the document items form
function setupDocumentItemsForm() {
    const itemsContainer = document.getElementById('document-items');
    const addItemButton = document.getElementById('add-item-button');
    const itemTemplate = document.getElementById('item-template');
    const emptyLineItem = document.getElementById('empty-line-item');
    
    // Format currency as KES
    function formatCurrency(amount) {
        return 'KES ' + parseFloat(amount).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }
    
    // Parse currency string to get numeric value
    function parseCurrency(currencyString) {
        if (!currencyString) return 0;
        return parseFloat(currencyString.replace(/[^0-9.-]+/g, '')) || 0;
    }
    
    // Function to add a new item row
    function addItemRow() {
        if (emptyLineItem) {
            emptyLineItem.style.display = 'none';
        }
        
        // Clone the template
        const newRow = document.importNode(itemTemplate.content, true);
        itemsContainer.appendChild(newRow);
        
        // Get the newly added row
        const rows = itemsContainer.querySelectorAll('.line-item');
        const currentRow = rows[rows.length - 1];
        
        // Add event listeners to the new row
        setupRowEventListeners(currentRow);
        
        // Auto-resize the textarea
        const textarea = currentRow.querySelector('textarea');
        if (textarea) {
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });
            // Initial height adjustment
            textarea.style.height = 'auto';
            textarea.style.height = (textarea.scrollHeight) + 'px';
        }
        
        return currentRow;
    }
    
    // Function to set up event listeners for a row
    function setupRowEventListeners(row) {
        const quantityInput = row.querySelector('.item-quantity');
        const priceInput = row.querySelector('.item-price');
        const totalInput = row.querySelector('.item-total');
        const removeButton = row.querySelector('.remove-item');
        
        // Format price input on blur
        if (priceInput) {
            priceInput.addEventListener('focus', function() {
                this.value = parseCurrency(this.value);
            });
            
            priceInput.addEventListener('blur', function() {
                this.value = formatCurrency(this.value || 0);
                calculateRowTotal(row);
                updateTotals();
            });
        }
        
        // Update calculations when quantity changes
        if (quantityInput) {
            quantityInput.addEventListener('input', function() {
                calculateRowTotal(row);
                updateTotals();
            });
        }
        
        // Show remove button on hover
        row.addEventListener('mouseenter', function() {
            if (removeButton) removeButton.style.visibility = 'visible';
        });
        
        row.addEventListener('mouseleave', function() {
            if (removeButton) removeButton.style.visibility = 'hidden';
        });
        
        // Remove row when button is clicked
        if (removeButton) {
            removeButton.addEventListener('click', function() {
                row.remove();
                updateTotals();
                
                // Show empty line item message if no items left
                const remainingRows = itemsContainer.querySelectorAll('.line-item');
                if (remainingRows.length === 0 && emptyLineItem) {
                    emptyLineItem.style.display = 'block';
                }
            });
        }
    }
    
    // Calculate the total for a row
    function calculateRowTotal(row) {
        const quantity = parseFloat(row.querySelector('.item-quantity').value) || 0;
        const price = parseCurrency(row.querySelector('.item-price').value) || 0;
        const total = quantity * price;
        
        row.querySelector('.item-total').value = formatCurrency(total);
        return total;
    }
    
    // Add event listener to the add item button
    if (addItemButton) {
        addItemButton.addEventListener('click', addItemRow);
    }
    
    // Function to update all totals
    window.updateTotals = function() {
        const rows = itemsContainer.querySelectorAll('.line-item');
        let subtotal = 0;
        
        // Calculate subtotal from all rows
        rows.forEach(row => {
            subtotal += parseCurrency(row.querySelector('.item-total').value);
        });
        
        // Update subtotal display
        const subtotalField = document.getElementById('subtotal');
        if (subtotalField) subtotalField.value = formatCurrency(subtotal);
        
        // Calculate tax if applicable
        let taxAmount = 0;
        const taxRow = document.getElementById('tax-row');
        if (taxRow && taxRow.style.display !== 'none') {
            const taxRate = parseFloat(document.getElementById('tax_rate').value) || 0;
            const taxType = document.getElementById('tax_type').value;
            
            if (taxType === 'percentage') {
                taxAmount = subtotal * (taxRate / 100);
            } else {
                taxAmount = taxRate;
            }
        }
        
        // Calculate discount if applicable
        let discountAmount = 0;
        const discountRow = document.getElementById('discount-row');
        if (discountRow && discountRow.style.display !== 'none') {
            const discountRate = parseFloat(document.getElementById('discount_rate').value) || 0;
            const discountType = document.getElementById('discount_type').value;
            
            if (discountType === 'percentage') {
                discountAmount = subtotal * (discountRate / 100);
            } else {
                discountAmount = discountRate;
            }
        }
        
        // Calculate total
        const total = subtotal + taxAmount - discountAmount;
        
        // Update total field
        const totalField = document.getElementById('total_amount');
        if (totalField) totalField.value = formatCurrency(total);
        
        // Update hidden fields for form submission
        document.querySelector('input[name="subtotal"]').value = formatCurrency(subtotal);
        document.querySelector('input[name="tax_amount"]') ? document.querySelector('input[name="tax_amount"]').value = formatCurrency(taxAmount) : null;
        document.querySelector('input[name="discount_amount"]') ? document.querySelector('input[name="discount_amount"]').value = formatCurrency(discountAmount) : null;
        document.querySelector('input[name="total_amount"]').value = formatCurrency(total);
    }
    
    // Initialize with one row if container is empty
    if (itemsContainer && itemsContainer.querySelectorAll('.line-item').length === 0) {
        addItemRow();
    }
    
    // Set up existing rows if any
    const existingRows = itemsContainer.querySelectorAll('.line-item');
    existingRows.forEach(row => {
        setupRowEventListeners(row);
    });
    
    // Initial calculation of totals
    updateTotals();
}
</script>

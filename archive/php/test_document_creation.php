<?php
// Include necessary files
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/DocumentController.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set up debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Create a debug log file
$debugLogFile = __DIR__ . '/debug_document_creation_test.log';
file_put_contents($debugLogFile, "=== Document Creation Test: " . date('Y-m-d H:i:s') . " ===\n", FILE_APPEND);

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Log all POST data
    file_put_contents($debugLogFile, "\nPOST Data:\n" . print_r($_POST, true) . "\n", FILE_APPEND);
    
    // Process form submission
    $controller = new DocumentController();
    $result = $controller->store();
    
    // Log the result
    file_put_contents($debugLogFile, "\nResult: " . ($result ? 'Success' : 'Failed') . "\n", FILE_APPEND);
    
    // Redirect to the document list page if successful
    if ($result) {
        echo "<div class='alert alert-success'>Document created successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Failed to create document. Check the debug log for details.</div>";
    }
}

// Get database connection for form options
$db = getDbConnection();

// Get document types
$documentTypesQuery = "SELECT * FROM document_types";
$documentTypesResult = $db->query($documentTypesQuery);
$documentTypes = $documentTypesResult->fetch_all(MYSQLI_ASSOC);

// Get clients
$clientsQuery = "SELECT * FROM clients";
$clientsResult = $db->query($clientsQuery);
$clients = $clientsResult->fetch_all(MYSQLI_ASSOC);

// Get companies
$companiesQuery = "SELECT * FROM companies";
$companiesResult = $db->query($companiesQuery);
$companies = $companiesResult->fetch_all(MYSQLI_ASSOC);

// Page title
$pageTitle = 'Test Document Creation';

// Start output buffering
ob_start();
?>

<div class="container mt-4">
    <h1>Test Document Creation</h1>
    <p class="text-muted">This form is for testing the document creation process.</p>
    
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Document Information</h5>
        </div>
        <div class="card-body">
            <form action="" method="post" id="test-document-form">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="document_type_id" class="form-label">Document Type</label>
                        <select name="document_type_id" id="document_type_id" class="form-select" required>
                            <option value="">Select Document Type</option>
                            <?php foreach ($documentTypes as $type): ?>
                                <option value="<?= $type['id'] ?>"><?= htmlspecialchars($type['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="client_id" class="form-label">Client</label>
                        <select name="client_id" id="client_id" class="form-select" required>
                            <option value="">Select Client</option>
                            <?php foreach ($clients as $client): ?>
                                <option value="<?= $client['id'] ?>"><?= htmlspecialchars($client['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="company_id" class="form-label">Company</label>
                        <select name="company_id" id="company_id" class="form-select" required>
                            <option value="">Select Company</option>
                            <?php foreach ($companies as $company): ?>
                                <option value="<?= $company['id'] ?>"><?= htmlspecialchars($company['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" name="title" id="title" class="form-control" value="Test Document" required>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="issue_date" class="form-label">Issue Date</label>
                        <input type="date" name="issue_date" id="issue_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="due_date" class="form-label">Due Date</label>
                        <input type="date" name="due_date" id="due_date" class="form-control" value="<?= date('Y-m-d', strtotime('+30 days')) ?>">
                    </div>
                </div>
                
                <hr>
                <h5>Line Items</h5>
                
                <div id="items-container">
                    <!-- Line items will be added here -->
                </div>
                
                <button type="button" id="add-item-btn" class="btn btn-outline-primary mb-3">
                    <i class="fas fa-plus"></i> Add Item
                </button>
                
                <hr>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea name="notes" id="notes" class="form-control" rows="3">Test notes</textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="terms_conditions" class="form-label">Terms & Conditions</label>
                        <textarea name="terms_conditions" id="terms_conditions" class="form-control" rows="3">Test terms and conditions</textarea>
                    </div>
                </div>
                
                <div class="text-end">
                    <button type="submit" class="btn btn-primary">Create Document</button>
                </div>
            </form>
        </div>
    </div>
</div>

<template id="item-template">
    <div class="line-item mb-3 p-3 border rounded">
        <div class="row mb-2">
            <div class="col-md-12">
                <label class="form-label">Description</label>
                <input type="text" name="item_description[]" class="form-control" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <label class="form-label">Quantity</label>
                <input type="number" name="item_quantity[]" class="form-control item-quantity" value="1" min="0" step="0.01" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Unit Price</label>
                <div class="input-group">
                    <span class="input-group-text">KES</span>
                    <input type="number" name="item_unit_price[]" class="form-control item-price" value="0" min="0" step="0.01" required>
                </div>
            </div>
            <div class="col-md-2">
                <label class="form-label">Tax Rate (%)</label>
                <input type="number" name="item_tax_rate[]" class="form-control item-tax" value="16" min="0" max="100">
            </div>
            <div class="col-md-2">
                <label class="form-label">Discount (%)</label>
                <input type="number" name="item_discount_rate[]" class="form-control item-discount" value="0" min="0" max="100">
            </div>
            <div class="col-md-2">
                <label class="form-label">Amount</label>
                <div class="input-group">
                    <span class="input-group-text">KES</span>
                    <input type="text" name="item_amount[]" class="form-control item-amount" value="0" readonly>
                </div>
            </div>
        </div>
        <div class="text-end mt-2">
            <button type="button" class="btn btn-sm btn-danger remove-item-btn">
                <i class="fas fa-trash"></i> Remove
            </button>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const itemsContainer = document.getElementById('items-container');
    const addItemBtn = document.getElementById('add-item-btn');
    const itemTemplate = document.getElementById('item-template');
    
    // Function to add a new line item
    function addLineItem() {
        const newItem = document.importNode(itemTemplate.content, true);
        itemsContainer.appendChild(newItem);
        
        // Add event listeners to the new item
        const lastItem = itemsContainer.lastElementChild;
        
        const quantityInput = lastItem.querySelector('.item-quantity');
        const priceInput = lastItem.querySelector('.item-price');
        const taxInput = lastItem.querySelector('.item-tax');
        const discountInput = lastItem.querySelector('.item-discount');
        const amountInput = lastItem.querySelector('.item-amount');
        const removeBtn = lastItem.querySelector('.remove-item-btn');
        
        // Calculate amount when quantity or price changes
        function calculateAmount() {
            const quantity = parseFloat(quantityInput.value) || 0;
            const price = parseFloat(priceInput.value) || 0;
            const amount = quantity * price;
            amountInput.value = amount.toFixed(2);
        }
        
        quantityInput.addEventListener('input', calculateAmount);
        priceInput.addEventListener('input', calculateAmount);
        
        // Remove item when remove button is clicked
        removeBtn.addEventListener('click', function() {
            lastItem.remove();
        });
        
        // Initial calculation
        calculateAmount();
    }
    
    // Add item button click event
    addItemBtn.addEventListener('click', addLineItem);
    
    // Add one item by default
    addLineItem();
});
</script>

<?php
// Get the content from the output buffer
$content = ob_get_clean();

// Include the layout
require_once __DIR__ . '/views/layouts/main.php';
?>

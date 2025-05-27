// Document Items Management
function setupDocumentItemsForm() {
    // Add form submission handler
    const form = document.getElementById('quotation-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            // Get all line items
            const items = document.querySelectorAll('.line-item');
            if (items.length === 0) {
                e.preventDefault();
                alert('Please add at least one item to the quotation.');
                return false;
            }
            
            // Validate required fields
            const requiredFields = form.querySelectorAll('[required]');
            let hasErrors = false;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    hasErrors = true;
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            if (hasErrors) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return false;
            }
        });
    }
    const itemsContainer = document.getElementById('document-items');
    const addItemButton = document.getElementById('add-item-button');
    const itemTemplate = document.getElementById('item-template');
    const emptyLineItem = document.getElementById('empty-line-item');
    let itemCount = 0;

    // Function to update all totals
    window.updateTotals = function() {
        const rows = itemsContainer.querySelectorAll('.line-item');
        let subtotal = 0;
        
        // Calculate subtotal from all rows
        rows.forEach(row => {
            const quantity = parseFloat(row.querySelector('.item-quantity').value) || 0;
            const price = parseFloat(row.querySelector('.item-price').value) || 0;
            const total = quantity * price;
            row.querySelector('.item-total').value = total.toFixed(2);
            subtotal += total;
        });

        // Update subtotal
        document.getElementById('subtotal').value = subtotal.toFixed(2);

        // Calculate tax if applicable
        const taxRow = document.getElementById('tax-row');
        let taxAmount = 0;
        if (taxRow && taxRow.style.display !== 'none') {
            const taxRate = parseFloat(document.getElementById('tax_rate').value) || 0;
            const taxType = document.getElementById('tax_type').value;
            taxAmount = taxType === 'percentage' ? (subtotal * taxRate / 100) : taxRate;
            document.getElementById('tax_amount').value = taxAmount.toFixed(2);
        }

        // Calculate discount if applicable
        const discountRow = document.getElementById('discount-row');
        let discountAmount = 0;
        if (discountRow && discountRow.style.display !== 'none') {
            const discountRate = parseFloat(document.getElementById('discount_rate').value) || 0;
            const discountType = document.getElementById('discount_type').value;
            discountAmount = discountType === 'percentage' ? (subtotal * discountRate / 100) : discountRate;
            document.getElementById('discount_amount').value = discountAmount.toFixed(2);
        }

        // Calculate final total
        const total = subtotal + taxAmount - discountAmount;
        document.getElementById('total').value = total.toFixed(2);
    };

    // Function to add a new line item
    function addLineItem() {
        // Remove empty line item message if it exists
        const emptyMessage = itemsContainer.querySelector('#no-items-message');
        if (emptyMessage) {
            emptyMessage.remove();
        }

        // Clone the template
        const template = itemTemplate.content.cloneNode(true);
        const newRow = template.querySelector('.line-item');
        
        // Update indices
        const inputs = newRow.querySelectorAll('[name*="{index}"]');
        inputs.forEach(input => {
            input.name = input.name.replace('{index}', itemCount);
        });

        // Add event listeners to the new row
        const quantityInput = newRow.querySelector('.item-quantity');
        const priceInput = newRow.querySelector('.item-price');
        const deleteButton = newRow.querySelector('.delete-item');

        quantityInput.addEventListener('input', updateTotals);
        priceInput.addEventListener('input', updateTotals);
        deleteButton.addEventListener('click', () => {
            newRow.remove();
            if (itemsContainer.querySelectorAll('.line-item').length === 0) {
                showEmptyMessage();
            }
            updateTotals();
        });

        // Add the new row to the container
        itemsContainer.appendChild(newRow);
        itemCount++;
        updateTotals();
    }

    // Function to show empty message
    function showEmptyMessage() {
        const emptyMessage = emptyLineItem.content.cloneNode(true);
        itemsContainer.appendChild(emptyMessage);
    }

    // Add event listener to the add item button
    addItemButton.addEventListener('click', addLineItem);

    // Initialize with empty message if no items
    if (itemsContainer.children.length === 0) {
        showEmptyMessage();
    }

    // Add event listeners for tax and discount inputs
    const taxRate = document.getElementById('tax_rate');
    const discountRate = document.getElementById('discount_rate');

    if (taxRate) {
        taxRate.addEventListener('input', updateTotals);
    }

    if (discountRate) {
        discountRate.addEventListener('input', updateTotals);
    }
}

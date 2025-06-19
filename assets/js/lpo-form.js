// LPO Form JavaScript
document.addEventListener('DOMContentLoaded', function() {
    setupLineItems();
    setupCalculations();
    setupClientSuggestions();
});

// Function to set up line items functionality
function setupLineItems() {
    const itemsContainer = document.getElementById('items-container');
    const addLineItemBtn = document.getElementById('add-line-item');
    const emptyMessage = document.getElementById('empty-line-item');
    const template = document.getElementById('line-item-template');

    if (!itemsContainer || !addLineItemBtn || !template) {
        console.error('Required elements not found');
        return;
    }

    // Add line item button click handler
    addLineItemBtn.addEventListener('click', () => addLineItem());

    // Function to add a new line item
    function addLineItem() {
        // Hide empty message
        if (emptyMessage) {
            emptyMessage.style.display = 'none';
        }

        // Clone the template
        const clone = template.content.cloneNode(true);
        const row = clone.querySelector('.line-item');
        
        // Add event listeners to the new row
        setupRowListeners(row);
        
        // Show remove button if there's more than one item
        const items = itemsContainer.querySelectorAll('.line-item');
        if (items.length > 0) {
            items.forEach(item => {
                item.querySelector('.remove-line-item').style.visibility = 'visible';
            });
            row.querySelector('.remove-line-item').style.visibility = 'visible';
        }
        
        itemsContainer.appendChild(row);
        updateHeaderWidths();
        updateTotals();

        // Focus on the new item's description field
        row.querySelector('.item-description').focus();
    }
}

// Function to set up calculations
function setupCalculations() {
    const form = document.querySelector('form');
    if (!form) return;

    // Setup event delegation for all calculation-related inputs
    form.addEventListener('input', function(event) {
        const target = event.target;
        
        if (target.classList.contains('item-quantity') || 
            target.classList.contains('item-price')) {
            updateRowTotal(target.closest('.line-item'));
            updateTotals();
        } else if (['tax_rate', 'discount_rate', 'shipping'].includes(target.id)) {
            updateTotals();
        }
    });
}

// Function to set up row listeners
function setupRowListeners(row) {
    const quantityInput = row.querySelector('.item-quantity');
    const priceInput = row.querySelector('.item-price');
    const removeBtn = row.querySelector('.remove-line-item');

    // Format quantity input
    if (quantityInput) {
        quantityInput.addEventListener('input', function() {
            let value = this.value.replace(/[^0-9]/g, '');
            value = value === '' ? '1' : value;
            this.value = value;
            updateRowTotal(row);
        });
    }

    // Format price input
    if (priceInput) {
        priceInput.addEventListener('input', function() {
            let value = this.value.replace(/[^0-9.]/g, '');
            value = parseFloat(value) || 0;
            this.value = 'KES ' + value.toFixed(2);
            updateRowTotal(row);
        });
    }

    // Remove button handler
    if (removeBtn) {
        removeBtn.addEventListener('click', function() {
            const container = row.parentElement;
            row.remove();
            
            // Show empty message if no items left
            if (container.children.length === 0) {
                const emptyMessage = document.getElementById('empty-line-item');
                if (emptyMessage) {
                    emptyMessage.style.display = 'block';
                }
            } else if (container.children.length === 1) {
                // Hide remove button on last item
                container.querySelector('.remove-line-item').style.visibility = 'hidden';
            }
            
            updateTotals();
            updateHeaderWidths();
        });
    }
}

// Function to update a single row's total
function updateRowTotal(row) {
    const quantityInput = row.querySelector('.item-quantity');
    const priceInput = row.querySelector('.item-price');
    const totalInput = row.querySelector('.item-total');
    
    if (!quantityInput || !priceInput || !totalInput) return;
    
    const quantity = parseInt(quantityInput.value) || 0;
    const price = parseFloat(priceInput.value.replace(/[^0-9.]/g, '')) || 0;
    const total = quantity * price;
    
    totalInput.value = 'KES ' + total.toFixed(2);
}

// Function to update all totals
function updateTotals() {
    const itemsContainer = document.getElementById('items-container');
    const subtotalInput = document.getElementById('subtotal');
    const taxRateInput = document.getElementById('tax_rate');
    const taxAmountInput = document.getElementById('tax_amount');
    const discountInput = document.getElementById('discount_rate');
    const discountAmountInput = document.getElementById('discount_amount');
    const shippingInput = document.getElementById('shipping');
    const totalInput = document.getElementById('total');
    
    if (!itemsContainer || !subtotalInput || !totalInput) return;
    
    // Calculate subtotal
    let subtotal = 0;
    itemsContainer.querySelectorAll('.item-total').forEach(input => {
        subtotal += parseFloat(input.value.replace(/[^0-9.]/g, '')) || 0;
    });
    
    // Update subtotal
    subtotalInput.value = 'KES ' + subtotal.toFixed(2);
    
    // Calculate tax
    const taxRate = parseFloat(taxRateInput?.value || 0) / 100;
    const taxAmount = subtotal * taxRate;
    if (taxAmountInput) {
        taxAmountInput.value = 'KES ' + taxAmount.toFixed(2);
    }
    
    // Calculate discount
    const discountRate = parseFloat(discountInput?.value || 0) / 100;
    const discountAmount = subtotal * discountRate;
    if (discountAmountInput) {
        discountAmountInput.value = 'KES ' + discountAmount.toFixed(2);
    }
    
    // Get shipping
    const shipping = parseFloat(shippingInput?.value?.replace(/[^0-9.]/g, '') || 0);
    
    // Calculate total
    const total = subtotal + taxAmount - discountAmount + shipping;
    totalInput.value = 'KES ' + total.toFixed(2);
}

// Function to update header widths
function updateHeaderWidths() {
    const lineItems = document.querySelectorAll('.line-item');
    if (lineItems.length === 0) return;
    
    const firstItem = lineItems[0];
    const headers = document.querySelectorAll('.items-header-row .col, .items-header-row .col-auto');
    const columns = firstItem.querySelectorAll('.col, .col-auto');
    
    headers.forEach((header, index) => {
        if (columns[index]) {
            const width = columns[index].offsetWidth;
            header.style.width = width + 'px';
            header.style.minWidth = width + 'px';
            header.style.maxWidth = width + 'px';
        }
    });
}

// Function to set up client suggestions
function setupClientSuggestions() {
    const toDetailsField = document.getElementById('to_details');
    const clientSuggestions = document.getElementById('client-suggestions');
    const clientIdHidden = document.getElementById('client_id_hidden');
    
    if (!toDetailsField || !clientSuggestions) return;
    
    toDetailsField.addEventListener('input', function() {
        const query = this.value.trim();
        if (query.length < 2) {
            clientSuggestions.innerHTML = '';
            return;
        }
        
        // Fetch client suggestions from server
        fetch(`/Document_Management_System/api/search_clients.php?q=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(clients => {
                clientSuggestions.innerHTML = '';
                clients.forEach(client => {
                    const div = document.createElement('div');
                    div.className = 'client-suggestion';
                    div.textContent = client.name;
                    div.addEventListener('click', () => {
                        toDetailsField.value = client.name;
                        if (clientIdHidden) {
                            clientIdHidden.value = client.id;
                        }
                        clientSuggestions.innerHTML = '';
                    });
                    clientSuggestions.appendChild(div);
                });
            })
            .catch(error => console.error('Error fetching client suggestions:', error));
    });
    
    // Hide suggestions when clicking outside
    document.addEventListener('click', function(event) {
        if (!toDetailsField.contains(event.target)) {
            clientSuggestions.innerHTML = '';
        }
    });
}

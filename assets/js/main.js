/**
 * Document Management System - Main JavaScript
 */

// Document ready function
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Initialize popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
    
    // Document item form handling
    setupDocumentItemsForm();
    
    // Document status change handling
    setupStatusChangeForm();
    
    // Search functionality
    setupSearch();
    
    // Date range picker initialization
    setupDateRangePicker();
    
    // Chart initialization
    initializeCharts();
});

/**
 * Setup document items form
 */
function setupDocumentItemsForm() {
    const addItemButton = document.getElementById('add-item-button');
    const itemsContainer = document.getElementById('items-container');
    const itemTemplate = document.getElementById('item-template');
    
    if (addItemButton && itemsContainer && itemTemplate) {
        addItemButton.addEventListener('click', function() {
            const newRow = document.importNode(itemTemplate.content, true);
            const rowCount = itemsContainer.querySelectorAll('.document-item-row').length;
            
            // Update input names with the correct index
            const inputs = newRow.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                const name = input.getAttribute('name');
                if (name) {
                    input.setAttribute('name', name.replace('__index__', rowCount));
                    input.setAttribute('id', name.replace('__index__', rowCount));
                }
            });
            
            // Add remove button functionality
            const removeButton = newRow.querySelector('.remove-item-button');
            if (removeButton) {
                removeButton.addEventListener('click', function() {
                    this.closest('.document-item-row').remove();
                    updateTotals();
                });
            }
            
            // Add change event listeners for calculations
            const quantityInput = newRow.querySelector('[name^="item_quantity"]');
            const unitPriceInput = newRow.querySelector('[name^="item_unit_price"]');
            const taxRateInput = newRow.querySelector('[name^="item_tax_rate"]');
            const discountRateInput = newRow.querySelector('[name^="item_discount_rate"]');
            
            [quantityInput, unitPriceInput, taxRateInput, discountRateInput].forEach(input => {
                if (input) {
                    input.addEventListener('change', function() {
                        updateRowTotal(this.closest('.document-item-row'));
                        updateTotals();
                    });
                }
            });
            
            itemsContainer.appendChild(newRow);
        });
        
        // Initialize existing rows
        const existingRows = itemsContainer.querySelectorAll('.document-item-row');
        existingRows.forEach(row => {
            const removeButton = row.querySelector('.remove-item-button');
            if (removeButton) {
                removeButton.addEventListener('click', function() {
                    this.closest('.document-item-row').remove();
                    updateTotals();
                });
            }
            
            const quantityInput = row.querySelector('[name^="item_quantity"]');
            const unitPriceInput = row.querySelector('[name^="item_unit_price"]');
            const taxRateInput = row.querySelector('[name^="item_tax_rate"]');
            const discountRateInput = row.querySelector('[name^="item_discount_rate"]');
            
            [quantityInput, unitPriceInput, taxRateInput, discountRateInput].forEach(input => {
                if (input) {
                    input.addEventListener('change', function() {
                        updateRowTotal(this.closest('.document-item-row'));
                        updateTotals();
                    });
                }
            });
        });
    }
}

/**
 * Update row total
 */
function updateRowTotal(row) {
    const quantityInput = row.querySelector('[name^="item_quantity"]');
    const unitPriceInput = row.querySelector('[name^="item_unit_price"]');
    const taxRateInput = row.querySelector('[name^="item_tax_rate"]');
    const discountRateInput = row.querySelector('[name^="item_discount_rate"]');
    const rowTotalSpan = row.querySelector('.row-total');
    
    if (quantityInput && unitPriceInput && rowTotalSpan) {
        const quantity = parseFloat(quantityInput.value) || 0;
        const unitPrice = parseFloat(unitPriceInput.value) || 0;
        const taxRate = parseFloat(taxRateInput.value) || 0;
        const discountRate = parseFloat(discountRateInput.value) || 0;
        
        const amount = quantity * unitPrice;
        const discount = amount * (discountRate / 100);
        const tax = (amount - discount) * (taxRate / 100);
        const total = amount - discount + tax;
        
        rowTotalSpan.textContent = total.toFixed(2);
    }
}

/**
 * Update document totals
 */
function updateTotals() {
    const rows = document.querySelectorAll('.document-item-row');
    let subtotal = 0;
    let taxTotal = 0;
    let discountTotal = 0;
    
    rows.forEach(row => {
        const quantityInput = row.querySelector('[name^="item_quantity"]');
        const unitPriceInput = row.querySelector('[name^="item_unit_price"]');
        const taxRateInput = row.querySelector('[name^="item_tax_rate"]');
        const discountRateInput = row.querySelector('[name^="item_discount_rate"]');
        
        if (quantityInput && unitPriceInput) {
            const quantity = parseFloat(quantityInput.value) || 0;
            const unitPrice = parseFloat(unitPriceInput.value) || 0;
            const taxRate = parseFloat(taxRateInput.value) || 0;
            const discountRate = parseFloat(discountRateInput.value) || 0;
            
            const amount = quantity * unitPrice;
            const discount = amount * (discountRate / 100);
            const tax = (amount - discount) * (taxRate / 100);
            
            subtotal += amount;
            discountTotal += discount;
            taxTotal += tax;
        }
    });
    
    const grandTotal = subtotal - discountTotal + taxTotal;
    
    const subtotalElement = document.getElementById('subtotal');
    const taxTotalElement = document.getElementById('tax-total');
    const discountTotalElement = document.getElementById('discount-total');
    const grandTotalElement = document.getElementById('grand-total');
    
    if (subtotalElement) subtotalElement.textContent = subtotal.toFixed(2);
    if (taxTotalElement) taxTotalElement.textContent = taxTotal.toFixed(2);
    if (discountTotalElement) discountTotalElement.textContent = discountTotal.toFixed(2);
    if (grandTotalElement) grandTotalElement.textContent = grandTotal.toFixed(2);
    
    // Update hidden fields for form submission
    const subtotalInput = document.querySelector('input[name="subtotal"]');
    const taxTotalInput = document.querySelector('input[name="tax_amount"]');
    const discountTotalInput = document.querySelector('input[name="discount_amount"]');
    const grandTotalInput = document.querySelector('input[name="total_amount"]');
    
    if (subtotalInput) subtotalInput.value = subtotal.toFixed(2);
    if (taxTotalInput) taxTotalInput.value = taxTotal.toFixed(2);
    if (discountTotalInput) discountTotalInput.value = discountTotal.toFixed(2);
    if (grandTotalInput) grandTotalInput.value = grandTotal.toFixed(2);
}

/**
 * Setup document status change form
 */
function setupStatusChangeForm() {
    const statusForm = document.getElementById('status-form');
    const statusSelect = document.getElementById('status-select');
    const statusSubmitButton = document.getElementById('status-submit');
    
    if (statusForm && statusSelect && statusSubmitButton) {
        statusSelect.addEventListener('change', function() {
            statusSubmitButton.disabled = false;
        });
    }
}

/**
 * Setup search functionality
 */
function setupSearch() {
    const searchInput = document.getElementById('search-input');
    const searchForm = document.getElementById('search-form');
    
    if (searchInput && searchForm) {
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                searchForm.submit();
            }
        });
    }
}

/**
 * Setup date range picker
 */
function setupDateRangePicker() {
    const startDateInput = document.getElementById('start-date');
    const endDateInput = document.getElementById('end-date');
    
    if (startDateInput && endDateInput) {
        // Add min/max constraints
        startDateInput.addEventListener('change', function() {
            endDateInput.min = this.value;
        });
        
        endDateInput.addEventListener('change', function() {
            startDateInput.max = this.value;
        });
    }
}

/**
 * Initialize charts
 */
function initializeCharts() {
    // Document types chart
    const documentTypesChart = document.getElementById('document-types-chart');
    if (documentTypesChart && typeof documentTypesData !== 'undefined') {
        new Chart(documentTypesChart, {
            type: 'pie',
            data: {
                labels: documentTypesData.labels,
                datasets: [{
                    data: documentTypesData.data,
                    backgroundColor: [
                        '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: {
                    position: 'bottom'
                }
            }
        });
    }
    
    // Document status chart
    const documentStatusChart = document.getElementById('document-status-chart');
    if (documentStatusChart && typeof documentStatusData !== 'undefined') {
        new Chart(documentStatusChart, {
            type: 'bar',
            data: {
                labels: documentStatusData.labels,
                datasets: [{
                    label: 'Documents by Status',
                    data: documentStatusData.data,
                    backgroundColor: '#4e73df'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }]
                }
            }
        });
    }
    
    // Monthly totals chart
    const monthlyTotalsChart = document.getElementById('monthly-totals-chart');
    if (monthlyTotalsChart && typeof monthlyTotalsData !== 'undefined') {
        new Chart(monthlyTotalsChart, {
            type: 'line',
            data: {
                labels: monthlyTotalsData.labels,
                datasets: [{
                    label: 'Monthly Totals',
                    data: monthlyTotalsData.data,
                    borderColor: '#1cc88a',
                    backgroundColor: 'rgba(28, 200, 138, 0.1)',
                    pointBackgroundColor: '#1cc88a',
                    pointBorderColor: '#fff',
                    pointRadius: 4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            callback: function(value) {
                                return '$' + value;
                            }
                        }
                    }]
                },
                tooltips: {
                    callbacks: {
                        label: function(tooltipItem, data) {
                            return '$' + tooltipItem.yLabel.toFixed(2);
                        }
                    }
                }
            }
        });
    }
}

/**
 * Show loading spinner
 */
function showSpinner(message = 'Loading...') {
    const spinner = document.createElement('div');
    spinner.className = 'spinner-overlay';
    spinner.innerHTML = `
        <div class="spinner-container">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <div class="spinner-text">${message}</div>
        </div>
    `;
    document.body.appendChild(spinner);
}

/**
 * Hide loading spinner
 */
function hideSpinner() {
    const spinner = document.querySelector('.spinner-overlay');
    if (spinner) {
        spinner.remove();
    }
}

/**
 * Format currency
 */
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(amount);
}

/**
 * Format date
 */
function formatDate(dateString) {
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    }).format(date);
}

/**
 * Confirm delete
 */
function confirmDelete(message = 'Are you sure you want to delete this item?') {
    return confirm(message);
}

/**
 * Print document
 */
function printDocument() {
    window.print();
}

/**
 * Generate PDF
 */
function generatePDF(documentId) {
    showSpinner('Generating PDF...');
    window.location.href = `/documents/generate_pdf.php?id=${documentId}`;
}

/**
 * Client search autocomplete
 */
function setupClientAutocomplete() {
    const clientSelect = document.getElementById('client-select');
    
    if (clientSelect) {
        $(clientSelect).select2({
            placeholder: 'Search for a client...',
            minimumInputLength: 2,
            ajax: {
                url: '/clients/search.php',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        term: params.term
                    };
                },
                processResults: function(data) {
                    return {
                        results: data.results
                    };
                },
                cache: true
            }
        });
    }
}

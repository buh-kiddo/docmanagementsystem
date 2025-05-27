<?php
/**
 * Test Walk-in Client Script
 * 
 * This script tests the walk-in client functionality by simulating a form submission
 * for a walk-in client quotation.
 */

require_once __DIR__ . '/controllers/DocumentController.php';

// Create a test document for a walk-in client
$controller = new DocumentController();

// Simulate POST data for a walk-in client quotation
$_POST = [
    'document_type_id' => 1, // Quotation
    'client_id' => -1, // Walk-in client
    'title' => 'Test Walk-in Client Quotation',
    'issue_date' => date('Y-m-d'),
    'valid_until' => date('Y-m-d', strtotime('+30 days')),
    'to_details' => 'Test Walk-in Client',
    'item_description' => ['Test Item'],
    'item_quantity' => [1],
    'item_unit_price' => ['100.00'],
    'subtotal' => 100.00,
    'total_amount' => 100.00
];

// Call the store method to create the document
$controller->store();

echo "Test completed. Check the debug_document_creation.log file for results.";

<?php
// Client search endpoint
require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../includes/Auth.php';

// Ensure user is logged in
Auth::requireLogin();

// Get search query
$query = $_GET['q'] ?? '';

// Validate query
if (empty($query)) {
    echo json_encode([]);
    exit;
}

// Get company ID from authenticated user
$companyId = Auth::getCompanyId();

// Search for clients
$clientModel = new Client();
$clients = $clientModel->searchClients($query, $companyId);

// Add debug info
$debug = [
    'query' => $query,
    'company_id' => $companyId,
    'client_count' => count($clients),
    'timestamp' => date('Y-m-d H:i:s')
];

// Return results as JSON with debug info
header('Content-Type: application/json');
echo json_encode([
    'clients' => $clients,
    'debug' => $debug
]);

<?php
/**
 * Fix Walk-in Clients Script
 * 
 * This script fixes issues with walk-in client quotations not being saved properly.
 * It updates the necessary files to ensure walk-in clients are handled correctly.
 */

echo "Starting walk-in client fix script...\n";

// 1. Update Model.php to handle client_id = -1 as NULL
$modelPath = __DIR__ . '/models/Model.php';
$modelContent = file_get_contents($modelPath);

// Check if the file exists and we can read it
if ($modelContent === false) {
    die("Error: Could not read Model.php file.\n");
}

// Add code to handle walk-in clients in the create method
$createMethodPattern = '/public function create\(\$data\) \{(.*?)if \(\$result\) \{/s';
$createMethodReplacement = 'public function create($data) {
        // Process walk-in clients (client_id = -1) to use NULL instead
        if (isset($data[\'client_id\']) && $data[\'client_id\'] == -1) {
            $data[\'client_id\'] = null;
        }
        
        $fields = array_keys($data);
        $values = array_values($data);
        
        $escapedValues = array_map(function($value) {
            if ($value === null) {
                return \'NULL\';
            } else {
                return "\'" . $this->db->real_escape_string($value) . "\'";
            }
        }, $values);
        
        $sql = "INSERT INTO {$this->table} (" . implode(\', \', $fields) . ") VALUES (" . implode(\', \', $escapedValues) . ")";
        
        // Debug SQL query
        file_put_contents(__DIR__ . \'/../debug_document_creation.log\', "\nSQL Query: {$sql}\n", FILE_APPEND);
        
        // Execute query and capture any error
        $result = $this->db->query($sql);
        if (!$result) {
            file_put_contents(__DIR__ . \'/../debug_document_creation.log\', "\nSQL Error: {$this->db->error}\n", FILE_APPEND);
        }
        
        if ($result) {';

// Update the Model.php file
$updatedModelContent = preg_replace($createMethodPattern, $createMethodReplacement, $modelContent);
if ($updatedModelContent !== $modelContent) {
    file_put_contents($modelPath, $updatedModelContent);
    echo "✓ Updated Model.php to handle walk-in clients properly.\n";
} else {
    echo "✗ Failed to update Model.php or no changes needed.\n";
}

// 2. Update DocumentController.php to improve walk-in client handling
$controllerPath = __DIR__ . '/controllers/DocumentController.php';
$controllerContent = file_get_contents($controllerPath);

// Check if the file exists and we can read it
if ($controllerContent === false) {
    die("Error: Could not read DocumentController.php file.\n");
}

// Find the validation code section
$validationPattern = '/\/\/ Special handling for walk-in clients \(client_id = -1\)(.*?)else \{(.*?)\};/s';
$validationReplacement = '// Special handling for walk-in clients (client_id = -1 or empty)
        if (($clientId == -1 || $clientId === \'0\' || empty($clientId)) && !empty($toDetails)) {
            // This is a walk-in client, so we don\'t need to validate client_id
            $validationRules = [
                \'document_type_id\' => \'required|numeric\',
                \'title\' => \'required\',
                \'issue_date\' => \'required\'
            ];
            
            // Ensure client_id is set to -1 for walk-in clients
            $clientId = -1;
            
            // Log that we\'re handling a walk-in client
            file_put_contents($debugLogFile, "Handling walk-in client with details: {$toDetails}\n", FILE_APPEND);
        } else {
            $validationRules = [
                \'document_type_id\' => \'required|numeric\',
                \'client_id\' => \'required|numeric\',
                \'title\' => \'required\',
                \'issue_date\' => \'required\'
            ];
        };';

// Update the DocumentController.php file
$updatedControllerContent = preg_replace($validationPattern, $validationReplacement, $controllerContent);
if ($updatedControllerContent !== $controllerContent) {
    file_put_contents($controllerPath, $updatedControllerContent);
    echo "✓ Updated DocumentController.php to improve walk-in client handling.\n";
} else {
    // Try a different approach with a more specific pattern
    $validationPattern = '/\/\/ Special handling for walk-in clients \(client_id = -1\)\s+if \(\$clientId == -1 && !empty\(\$toDetails\)\) \{(.*?)else \{(.*?)\}/s';
    $validationReplacement = '// Special handling for walk-in clients (client_id = -1 or empty)
        if (($clientId == -1 || $clientId === \'0\' || empty($clientId)) && !empty($toDetails)) {
            // This is a walk-in client, so we don\'t need to validate client_id
            $validationRules = [
                \'document_type_id\' => \'required|numeric\',
                \'title\' => \'required\',
                \'issue_date\' => \'required\'
            ];
            
            // Ensure client_id is set to -1 for walk-in clients
            $clientId = -1;
            
            // Log that we\'re handling a walk-in client
            file_put_contents($debugLogFile, "Handling walk-in client with details: {$toDetails}\n", FILE_APPEND);
        } else {';
    
    $updatedControllerContent = preg_replace($validationPattern, $validationReplacement, $controllerContent);
    if ($updatedControllerContent !== $controllerContent) {
        file_put_contents($controllerPath, $updatedControllerContent);
        echo "✓ Updated DocumentController.php to improve walk-in client handling (using alternative pattern).\n";
    } else {
        echo "✗ Failed to update DocumentController.php - please update manually.\n";
        echo "Please modify the validation section in DocumentController.php to handle walk-in clients better.\n";
    }
}

// 3. Update Quotation-create_form.php to ensure consistent client_id handling
$formPath = __DIR__ . '/views/documents/quotation/Quotation-create_form.php';
$formContent = file_get_contents($formPath);

// Check if the file exists and we can read it
if ($formContent === false) {
    die("Error: Could not read Quotation-create_form.php file.\n");
}

// Remove the duplicate client_id field if it exists
$duplicateClientIdPattern = '/<input type="hidden" name="client_id" value="0">/';
$updatedFormContent = preg_replace($duplicateClientIdPattern, '', $formContent);

if ($updatedFormContent !== $formContent) {
    file_put_contents($formPath, $updatedFormContent);
    echo "✓ Removed duplicate client_id field from Quotation-create_form.php.\n";
} else {
    echo "✓ No duplicate client_id field found in Quotation-create_form.php.\n";
}

// 4. Create a test script to verify the fix
$testScriptPath = __DIR__ . '/test_walk_in_client.php';
$testScriptContent = '<?php
/**
 * Test Walk-in Client Script
 * 
 * This script tests the walk-in client functionality by simulating a form submission
 * for a walk-in client quotation.
 */

require_once __DIR__ . \'/controllers/DocumentController.php\';

// Create a test document for a walk-in client
$controller = new DocumentController();

// Simulate POST data for a walk-in client quotation
$_POST = [
    \'document_type_id\' => 1, // Quotation
    \'client_id\' => -1, // Walk-in client
    \'title\' => \'Test Walk-in Client Quotation\',
    \'issue_date\' => date(\'Y-m-d\'),
    \'valid_until\' => date(\'Y-m-d\', strtotime(\'+30 days\')),
    \'to_details\' => \'Test Walk-in Client\',
    \'item_description\' => [\'Test Item\'],
    \'item_quantity\' => [1],
    \'item_unit_price\' => [\'100.00\'],
    \'subtotal\' => 100.00,
    \'total_amount\' => 100.00
];

// Call the store method to create the document
$controller->store();

echo "Test completed. Check the debug_document_creation.log file for results.";
';

file_put_contents($testScriptPath, $testScriptContent);
echo "✓ Created test script at test_walk_in_client.php.\n";

echo "\nWalk-in client fix script completed.\n";
echo "Please run this script to apply the fixes and then test creating a quotation for a walk-in client.\n";

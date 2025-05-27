<?php
/**
 * Fix Syntax Error Script
 * 
 * This script fixes the syntax error in DocumentController.php
 */

echo "Starting syntax error fix script...\n";

$filePath = __DIR__ . '/controllers/DocumentController.php';
$fileContent = file_get_contents($filePath);

if ($fileContent === false) {
    die("Error: Could not read DocumentController.php file.\n");
}

// Create a backup of the original file
$backupPath = $filePath . '.backup.' . date('YmdHis');
file_put_contents($backupPath, $fileContent);
echo "✓ Created backup at: " . basename($backupPath) . "\n";

// The issue is likely related to our previous fix that didn't properly close something
// Let's fix the validation section that we modified earlier

// Look for our modified section
$pattern = '/\/\/ Special handling for walk-in clients \(client_id = -1 or empty\)(.*?)file_put_contents\(\$debugLogFile(.*?)\);(.*?)else \{(.*?)\}/s';

if (preg_match($pattern, $fileContent, $matches)) {
    // Found the section we modified
    echo "✓ Found the modified section that might be causing the issue.\n";
    
    // Fix the section by ensuring proper syntax
    $replacement = '// Special handling for walk-in clients (client_id = -1 or empty)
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
        }';
    
    $fixedContent = preg_replace($pattern, $replacement, $fileContent);
    
    if ($fixedContent !== $fileContent) {
        file_put_contents($filePath, $fixedContent);
        echo "✓ Fixed the syntax in the modified section.\n";
    } else {
        echo "✗ Failed to replace the problematic section.\n";
    }
} else {
    // If we can't find the specific section, let's try a more general approach
    echo "✗ Could not find the specific section we modified.\n";
    echo "Attempting a general fix...\n";
    
    // Let's check the entire file for any obvious syntax errors
    // Specifically looking for missing closing braces or semicolons
    
    // Split the file into lines
    $lines = explode("\n", $fileContent);
    
    // Check each line for potential issues
    $fixedLines = [];
    $inComment = false;
    $braceCount = 0;
    
    foreach ($lines as $i => $line) {
        $lineNum = $i + 1;
        $fixedLines[] = $line;
        
        // Skip comment lines
        if (preg_match('/^\s*\/\//', $line) || preg_match('/^\s*\*/', $line)) {
            continue;
        }
        
        // Track multi-line comments
        if (strpos($line, '/*') !== false) {
            $inComment = true;
        }
        if (strpos($line, '*/') !== false) {
            $inComment = false;
        }
        if ($inComment) {
            continue;
        }
        
        // Count braces
        $braceCount += substr_count($line, '{') - substr_count($line, '}');
        
        // Check for missing semicolons before function declarations
        if ($lineNum == 417 || $lineNum == 418) {
            echo "Checking line $lineNum: " . trim($line) . "\n";
        }
        
        // If we're near line 418 and there's a syntax issue, fix it
        if ($lineNum >= 410 && $lineNum <= 417) {
            // Check if this is the end of a function without a proper closing brace
            if (preg_match('/^\s*\}\s*$/', $line) && $lineNum == 412) {
                echo "Found potential issue at line $lineNum\n";
                
                // If we're missing a closing brace, add it
                if ($braceCount != 0) {
                    $fixedLines[] = '}';
                    $braceCount--;
                    echo "✓ Added missing closing brace after line $lineNum\n";
                }
            }
        }
    }
    
    // If we fixed anything, save the file
    $fixedContent = implode("\n", $fixedLines);
    if ($fixedContent !== $fileContent) {
        file_put_contents($filePath, $fixedContent);
        echo "✓ Applied general syntax fixes.\n";
    } else {
        echo "✗ No general syntax issues found to fix.\n";
        
        // Last resort: manually fix the specific area around line 418
        $startLine = max(0, 418 - 20);
        $endLine = min(count($lines), 418 + 20);
        
        echo "Attempting to fix the specific area around line 418...\n";
        echo "Here's the content around line 418:\n";
        
        for ($i = $startLine; $i < $endLine; $i++) {
            echo ($i + 1) . ": " . $lines[$i] . "\n";
        }
        
        // Try to fix the specific issue around line 418
        // The issue is likely a missing closing brace before the view function
        if (trim($lines[417]) == "public function view(\$id) {") {
            // Check if line 412 is the end of the previous function
            if (trim($lines[411]) == "}" && trim($lines[412]) == "}") {
                echo "Found potential issue: Extra closing brace at line 412\n";
                
                // Remove the extra closing brace
                unset($lines[412]);
                $fixedContent = implode("\n", $lines);
                file_put_contents($filePath, $fixedContent);
                echo "✓ Removed extra closing brace at line 412.\n";
            } else {
                echo "✗ Could not identify the specific issue around line 418.\n";
            }
        }
    }
}

// Verify the fix
echo "\nVerifying the fix...\n";
$output = [];
$returnVar = 0;
exec('php -l ' . $filePath, $output, $returnVar);

if ($returnVar === 0) {
    echo "✓ Syntax error fixed successfully!\n";
} else {
    echo "✗ Syntax error still exists. Manual intervention required.\n";
    echo implode("\n", $output) . "\n";
    
    // Restore from backup if fix failed
    file_put_contents($filePath, file_get_contents($backupPath));
    echo "✓ Restored from backup due to failed fix.\n";
    
    echo "\nPlease manually edit the file to fix the syntax error.\n";
    echo "The error is around line 418: " . trim($lines[417]) . "\n";
    echo "Check for missing closing braces or semicolons before this line.\n";
}

echo "\nScript completed.\n";

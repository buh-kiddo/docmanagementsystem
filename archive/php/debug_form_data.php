<?php
// Debug script to see what's being submitted in the form
// Place this at the top of your document creation handler

// Log all POST data
file_put_contents(__DIR__ . '/debug_form_submission.log', 
    "Form submission at " . date('Y-m-d H:i:s') . "\n" .
    "POST data:\n" . 
    print_r($_POST, true) . 
    "\n\nFILES data:\n" . 
    print_r($_FILES, true) . 
    "\n\n------------------------\n\n", 
    FILE_APPEND
);

// Continue with normal processing
echo "Debug information has been logged to debug_form_submission.log";
?>

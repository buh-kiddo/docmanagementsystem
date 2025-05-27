<?php
/**
 * Helper Functions
 * Common utility functions used throughout the application
 */

/**
 * Format currency values
 * 
 * @param float $amount The amount to format
 * @param string $currency The currency code (default: USD)
 * @return string Formatted currency string
 */
function formatCurrency($amount, $currency = 'USD') {
    $currencies = [
        'USD' => ['symbol' => '$', 'decimals' => 2, 'thousands_sep' => ',', 'decimals_sep' => '.'],
        'EUR' => ['symbol' => '€', 'decimals' => 2, 'thousands_sep' => '.', 'decimals_sep' => ','],
        'GBP' => ['symbol' => '£', 'decimals' => 2, 'thousands_sep' => ',', 'decimals_sep' => '.'],
        'KES' => ['symbol' => 'KSh', 'decimals' => 2, 'thousands_sep' => ',', 'decimals_sep' => '.'],
        'NGN' => ['symbol' => '₦', 'decimals' => 2, 'thousands_sep' => ',', 'decimals_sep' => '.'],
        'ZAR' => ['symbol' => 'R', 'decimals' => 2, 'thousands_sep' => ',', 'decimals_sep' => '.'],
    ];
    
    $currencyInfo = $currencies[$currency] ?? $currencies['USD'];
    
    return $currencyInfo['symbol'] . number_format(
        $amount, 
        $currencyInfo['decimals'], 
        $currencyInfo['decimals_sep'], 
        $currencyInfo['thousands_sep']
    );
}

/**
 * Format a date in the preferred format
 * 
 * @param string $date The date string to format
 * @param string $format The format to use (default: 'M d, Y')
 * @return string Formatted date string
 */
function formatDate($date, $format = 'M d, Y') {
    if (empty($date)) {
        return '';
    }
    
    return date($format, strtotime($date));
}

/**
 * Get status badge class for different document statuses
 * 
 * @param string $status The document status
 * @return string CSS class for the badge
 */
function getStatusBadgeClass($status) {
    switch ($status) {
        case 'draft':
            return 'secondary';
        case 'pending_approval':
            return 'warning';
        case 'approved':
            return 'success';
        case 'rejected':
            return 'danger';
        case 'archived':
            return 'info';
        case 'paid':
            return 'primary';
        case 'overdue':
            return 'danger';
        case 'delivered':
            return 'success';
        case 'expired':
            return 'dark';
        default:
            return 'secondary';
    }
}

/**
 * Format document status for display
 * 
 * @param string $status The document status
 * @return string Formatted status string
 */
function formatStatus($status) {
    return ucwords(str_replace('_', ' ', $status));
}

/**
 * Generate a unique document number
 * 
 * @param string $prefix The prefix for the document number
 * @param int $companyId The company ID
 * @return string Unique document number
 */
function generateDocumentNumber($prefix, $companyId) {
    $date = date('Ymd');
    $random = mt_rand(1000, 9999);
    
    return $prefix . '-' . $companyId . '-' . $date . '-' . $random;
}

/**
 * Sanitize input to prevent XSS attacks
 * 
 * @param string $input The input to sanitize
 * @return string Sanitized input
 */
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Check if a user has permission for a specific action
 * 
 * @param string $permission The permission to check
 * @param array $userPermissions The user's permissions
 * @return bool Whether the user has the permission
 */
function hasPermission($permission, $userPermissions) {
    return in_array($permission, $userPermissions);
}

/**
 * Get file extension from a filename
 * 
 * @param string $filename The filename
 * @return string The file extension
 */
function getFileExtension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

/**
 * Check if a file is an allowed type
 * 
 * @param string $filename The filename to check
 * @param array $allowedTypes Array of allowed file extensions
 * @return bool Whether the file is an allowed type
 */
function isAllowedFileType($filename, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx']) {
    $extension = getFileExtension($filename);
    return in_array($extension, $allowedTypes);
}

/**
 * Generate a random string
 * 
 * @param int $length The length of the string to generate
 * @return string Random string
 */
function generateRandomString($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';
    
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
    }
    
    return $randomString;
}

/**
 * Calculate the total amount for a document
 * 
 * @param array $items Array of document items
 * @return array Associative array with subtotal, tax, discount, and total
 */
function calculateDocumentTotal($items) {
    $subtotal = 0;
    $taxAmount = 0;
    $discountAmount = 0;
    
    foreach ($items as $item) {
        $lineTotal = $item['quantity'] * $item['unit_price'];
        $itemDiscount = $lineTotal * ($item['discount_rate'] / 100);
        $lineSubtotal = $lineTotal - $itemDiscount;
        $itemTax = $lineSubtotal * ($item['tax_rate'] / 100);
        
        $subtotal += $lineTotal;
        $discountAmount += $itemDiscount;
        $taxAmount += $itemTax;
    }
    
    $total = $subtotal - $discountAmount + $taxAmount;
    
    return [
        'subtotal' => $subtotal,
        'tax_amount' => $taxAmount,
        'discount_amount' => $discountAmount,
        'total_amount' => $total
    ];
}

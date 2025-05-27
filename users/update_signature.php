<?php
/**
 * Document Management System
 * Update User Signature
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../models/User.php';

// Check if user is logged in
if (!Auth::isLoggedIn()) {
    header('Location: /Document_Management_System/login.php');
    exit;
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /Document_Management_System/users/profile.php');
    exit;
}

// Get current user
$userId = Auth::getUserId();
$userModel = new User();

// Create signatures directory if it doesn't exist
$uploadDir = __DIR__ . '/../uploads/signatures/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Process the signature
$signatureImage = null;
$errors = [];

// Handle file upload
if (isset($_FILES['signature_image']) && $_FILES['signature_image']['error'] === UPLOAD_ERR_OK) {
    // Generate unique filename
    $fileName = uniqid('signature_') . '_' . basename($_FILES['signature_image']['name']);
    $uploadFile = $uploadDir . $fileName;
    
    // Check file type
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $fileType = $_FILES['signature_image']['type'];
    
    if (!in_array($fileType, $allowedTypes)) {
        $errors[] = 'Only JPG, PNG, and GIF images are allowed';
    } elseif ($_FILES['signature_image']['size'] > 5000000) { // 5MB limit
        $errors[] = 'File size must be less than 5MB';
    } elseif (move_uploaded_file($_FILES['signature_image']['tmp_name'], $uploadFile)) {
        $signatureImage = $fileName;
    } else {
        $errors[] = 'Failed to upload signature image';
    }
}
// Handle canvas signature data
elseif (isset($_POST['signature_data']) && !empty($_POST['signature_data'])) {
    // The data URL contains the file data as a base64 encoded string
    $dataUrl = $_POST['signature_data'];
    
    // Extract the base64 encoded image data
    $encodedData = substr($dataUrl, strpos($dataUrl, ',') + 1);
    $decodedData = base64_decode($encodedData);
    
    // Generate a unique filename
    $fileName = uniqid('signature_') . '.png';
    $uploadFile = $uploadDir . $fileName;
    
    // Save the image
    if (file_put_contents($uploadFile, $decodedData)) {
        $signatureImage = $fileName;
    } else {
        $errors[] = 'Failed to save drawn signature';
    }
} else {
    $errors[] = 'No signature provided';
}

// If there are errors, redirect back with error message
if (!empty($errors)) {
    $_SESSION['flash'] = [
        'error' => implode(', ', $errors)
    ];
    header('Location: /Document_Management_System/users/profile.php');
    exit;
}

// Update user data with new signature
$userData = [
    'signature_image' => $signatureImage
];

// Update user in database
$success = $userModel->update($userId, $userData);

if ($success) {
    $_SESSION['flash'] = [
        'success' => 'Signature updated successfully'
    ];
} else {
    $_SESSION['flash'] = [
        'error' => 'Failed to update signature'
    ];
}

// Redirect back to profile page
header('Location: /Document_Management_System/users/profile.php');
exit;

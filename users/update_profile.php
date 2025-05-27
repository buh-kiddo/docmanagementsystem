<?php
/**
 * Document Management System
 * Update User Profile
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

// Process form data
$firstName = $_POST['first_name'] ?? '';
$lastName = $_POST['last_name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';

// Validate input
$errors = [];

if (empty($firstName)) {
    $errors[] = 'First name is required';
}

if (empty($lastName)) {
    $errors[] = 'Last name is required';
}

if (empty($email)) {
    $errors[] = 'Email is required';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email is not valid';
}

// Handle profile image upload
$profileImage = null;
if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = __DIR__ . '/../uploads/profiles/';
    
    // Create directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    // Generate unique filename
    $fileName = uniqid('profile_') . '_' . basename($_FILES['profile_image']['name']);
    $uploadFile = $uploadDir . $fileName;
    
    // Check file type
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $fileType = $_FILES['profile_image']['type'];
    
    if (!in_array($fileType, $allowedTypes)) {
        $errors[] = 'Only JPG, PNG, and GIF images are allowed';
    } elseif ($_FILES['profile_image']['size'] > 5000000) { // 5MB limit
        $errors[] = 'File size must be less than 5MB';
    } elseif (move_uploaded_file($_FILES['profile_image']['tmp_name'], $uploadFile)) {
        $profileImage = $fileName;
    } else {
        $errors[] = 'Failed to upload image';
    }
}

// If there are errors, redirect back with error message
if (!empty($errors)) {
    $_SESSION['flash'] = [
        'error' => implode(', ', $errors)
    ];
    header('Location: /Document_Management_System/users/profile.php');
    exit;
}

// Update user data
$userData = [
    'first_name' => $firstName,
    'last_name' => $lastName,
    'email' => $email,
    'phone' => $phone
];

// Add profile image if uploaded
if ($profileImage) {
    $userData['profile_image'] = $profileImage;
}

// Update user in database
$success = $userModel->update($userId, $userData);

if ($success) {
    $_SESSION['flash'] = [
        'success' => 'Profile updated successfully'
    ];
} else {
    $_SESSION['flash'] = [
        'error' => 'Failed to update profile'
    ];
}

// Redirect back to profile page
header('Location: /Document_Management_System/users/profile.php');
exit;

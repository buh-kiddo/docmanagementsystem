<?php
/**
 * Document Management System
 * Change User Password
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
$user = $userModel->find($userId);

// Process form data
$currentPassword = $_POST['current_password'] ?? '';
$newPassword = $_POST['new_password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

// Validate input
$errors = [];

if (empty($currentPassword)) {
    $errors[] = 'Current password is required';
} elseif (!password_verify($currentPassword, $user['password'])) {
    $errors[] = 'Current password is incorrect';
}

if (empty($newPassword)) {
    $errors[] = 'New password is required';
} elseif (strlen($newPassword) < 6) {
    $errors[] = 'New password must be at least 6 characters';
}

if ($newPassword !== $confirmPassword) {
    $errors[] = 'New passwords do not match';
}

// If there are errors, redirect back with error message
if (!empty($errors)) {
    $_SESSION['flash'] = [
        'error' => implode(', ', $errors)
    ];
    header('Location: /Document_Management_System/users/profile.php');
    exit;
}

// Update password in database
$userData = [
    'password' => password_hash($newPassword, PASSWORD_DEFAULT)
];

$success = $userModel->update($userId, $userData);

if ($success) {
    $_SESSION['flash'] = [
        'success' => 'Password changed successfully'
    ];
} else {
    $_SESSION['flash'] = [
        'error' => 'Failed to change password'
    ];
}

// Redirect back to profile page
header('Location: /Document_Management_System/users/profile.php');
exit;

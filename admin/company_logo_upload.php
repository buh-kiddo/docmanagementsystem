<?php
/**
 * Document Management System
 * Company Logo Upload Handler
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../models/Admin.php';
require_once __DIR__ . '/../models/Company.php';
require_once __DIR__ . '/../includes/AdminAuth.php';

// Check if admin is logged in
AdminAuth::requireLogin();

// Get admin data
$admin = AdminAuth::getAdmin();

// Initialize response
$response = [
    'success' => false,
    'message' => 'No action taken',
    'logo_url' => ''
];

// Handle logo upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $companyId = $_POST['company_id'] ?? null;
    
    if (!$companyId) {
        $response['message'] = 'Company ID is required';
        echo json_encode($response);
        exit;
    }
    
    $companyModel = new Company();
    $company = $companyModel->find($companyId);
    
    if (!$company) {
        $response['message'] = 'Company not found';
        echo json_encode($response);
        exit;
    }
    
    // Handle logo removal
    if (isset($_POST['remove_logo']) && $_POST['remove_logo'] == 1) {
        // Remove old logo if exists
        if (!empty($company['logo'])) {
            $oldLogoPath = __DIR__ . '/../uploads/companies/' . $company['logo'];
            if (file_exists($oldLogoPath)) {
                unlink($oldLogoPath);
            }
        }
        
        // Update company with null logo
        $companyModel->update($companyId, ['logo' => null]);
        
        $response['success'] = true;
        $response['message'] = 'Logo removed successfully';
        echo json_encode($response);
        exit;
    }
    
    // Handle logo upload
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../uploads/companies/';
        
        // Create directory if it doesn't exist
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        // Generate unique filename
        $fileName = time() . '_' . basename($_FILES['logo']['name']);
        $uploadFile = $uploadDir . $fileName;
        
        // Check file type
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $fileType = $_FILES['logo']['type'];
        
        if (!in_array($fileType, $allowedTypes)) {
            $response['message'] = 'Invalid file type. Only JPG, PNG, and GIF are allowed.';
            echo json_encode($response);
            exit;
        }
        
        // Move uploaded file
        if (move_uploaded_file($_FILES['logo']['tmp_name'], $uploadFile)) {
            // Remove old logo if exists
            if (!empty($company['logo'])) {
                $oldLogoPath = $uploadDir . $company['logo'];
                if (file_exists($oldLogoPath)) {
                    unlink($oldLogoPath);
                }
            }
            
            // Update company with new logo
            $companyModel->update($companyId, ['logo' => $fileName]);
            
            $response['success'] = true;
            $response['message'] = 'Logo uploaded successfully';
            $response['logo_url'] = '/Document_Management_System/uploads/companies/' . $fileName;
            echo json_encode($response);
            exit;
        } else {
            $response['message'] = 'Failed to upload logo';
            echo json_encode($response);
            exit;
        }
    } else {
        $response['message'] = 'No file uploaded or upload error';
        echo json_encode($response);
        exit;
    }
}

// If we get here, no valid action was taken
echo json_encode($response);

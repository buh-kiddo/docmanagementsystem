<?php
/**
 * Document Management System
 * User Profile Page
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/../includes/Auth.php';
require_once __DIR__ . '/../controllers/UserController.php';

// Check if user is logged in
if (!Auth::isLoggedIn()) {
    header('Location: /Document_Management_System/login.php');
    exit;
}

// Create controller instance
$userController = new UserController();

// Get current user
$user = Auth::getUser();

// Set page title
$pageTitle = 'My Profile - Document Management System';

// Start output buffering
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">My Profile</h1>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-body text-center">
                <?php if (!empty($user['profile_image'])): ?>
                    <img src="/Document_Management_System/uploads/profiles/<?= $user['profile_image'] ?>" alt="Profile Image" class="rounded-circle img-fluid" style="width: 150px;">
                <?php else: ?>
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 150px; height: 150px; font-size: 4rem;">
                        <?= strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)) ?>
                    </div>
                <?php endif; ?>
                <h5 class="my-3"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h5>
                <p class="text-muted mb-1"><?= htmlspecialchars($user['username']) ?></p>
                <p class="text-muted mb-4"><?= htmlspecialchars($user['email']) ?></p>
                <div class="d-flex justify-content-center mb-2">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editProfileModal">Edit Profile</button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-3">
                        <p class="mb-0">Full Name</p>
                    </div>
                    <div class="col-sm-9">
                        <p class="text-muted mb-0"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-sm-3">
                        <p class="mb-0">Email</p>
                    </div>
                    <div class="col-sm-9">
                        <p class="text-muted mb-0"><?= htmlspecialchars($user['email']) ?></p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-sm-3">
                        <p class="mb-0">Phone</p>
                    </div>
                    <div class="col-sm-9">
                        <p class="text-muted mb-0"><?= htmlspecialchars($user['phone'] ?? 'Not set') ?></p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-sm-3">
                        <p class="mb-0">Username</p>
                    </div>
                    <div class="col-sm-9">
                        <p class="text-muted mb-0"><?= htmlspecialchars($user['username']) ?></p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-sm-3">
                        <p class="mb-0">Last Login</p>
                    </div>
                    <div class="col-sm-9">
                        <p class="text-muted mb-0"><?= $user['last_login'] ? date('F j, Y, g:i a', strtotime($user['last_login'])) : 'Never' ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Your Signature</h5>
                <div class="row mb-3">
                    <div class="col-md-12 text-center">
                        <?php if (!empty($user['signature_image'])): ?>
                            <img src="/Document_Management_System/uploads/signatures/<?= $user['signature_image'] ?>" alt="Signature" class="img-fluid mb-3" style="max-height: 100px;">
                            <p class="text-muted">This signature will be used in your documents</p>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i> You haven't uploaded a signature yet. Upload one to use in your documents.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadSignatureModal">
                    <?= !empty($user['signature_image']) ? 'Change Signature' : 'Upload Signature' ?>
                </button>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Change Password</h5>
                <form action="/Document_Management_System/users/change_password.php" method="post">
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>
                    <div class="mb-3">
                        <label for="new_password" class="form-label">New Password</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" required>
                    </div>
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Change Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="/Document_Management_System/users/update_profile.php" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="first_name" class="form-label">First Name</label>
                        <input type="text" class="form-control" id="first_name" name="first_name" value="<?= htmlspecialchars($user['first_name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input type="text" class="form-control" id="last_name" name="last_name" value="<?= htmlspecialchars($user['last_name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label for="profile_image" class="form-label">Profile Image</label>
                        <input type="file" class="form-control" id="profile_image" name="profile_image">
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Upload Signature Modal -->
<div class="modal fade" id="uploadSignatureModal" tabindex="-1" aria-labelledby="uploadSignatureModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadSignatureModalLabel">Upload Signature</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="/Document_Management_System/users/update_signature.php" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="signature_image" class="form-label">Upload Signature Image</label>
                        <input type="file" class="form-control" id="signature_image" name="signature_image" accept="image/jpeg,image/png,image/gif" required>
                        <div class="form-text">Upload an image of your signature (JPG, PNG, or GIF). This will be used in your documents.</div>
                    </div>
                    <button type="submit" class="btn btn-primary">Upload Signature</button>
                </form>
                
                <hr class="my-4">
                
                <h6>Draw Your Signature</h6>
                <div class="border rounded p-3 mb-3">
                    <canvas id="signatureCanvas" width="450" height="200" style="border: 1px solid #ddd; width: 100%; height: 200px;"></canvas>
                    <div class="d-flex justify-content-between mt-2">
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="clearSignature">Clear</button>
                        <button type="button" class="btn btn-primary btn-sm" id="saveSignature">Use This Signature</button>
                    </div>
                </div>
                
                <form id="canvasSignatureForm" action="/Document_Management_System/users/update_signature.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="signature_data" id="signature_data">
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const canvas = document.getElementById('signatureCanvas');
        const ctx = canvas.getContext('2d');
        let isDrawing = false;
        
        // Set canvas background to white
        ctx.fillStyle = '#fff';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        
        // Set up drawing style
        ctx.lineWidth = 2;
        ctx.lineCap = 'round';
        ctx.strokeStyle = '#000';
        
        // Mouse events
        canvas.addEventListener('mousedown', startDrawing);
        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('mouseup', stopDrawing);
        canvas.addEventListener('mouseout', stopDrawing);
        
        // Touch events for mobile
        canvas.addEventListener('touchstart', function(e) {
            e.preventDefault();
            const touch = e.touches[0];
            const mouseEvent = new MouseEvent('mousedown', {
                clientX: touch.clientX,
                clientY: touch.clientY
            });
            canvas.dispatchEvent(mouseEvent);
        });
        
        canvas.addEventListener('touchmove', function(e) {
            e.preventDefault();
            const touch = e.touches[0];
            const mouseEvent = new MouseEvent('mousemove', {
                clientX: touch.clientX,
                clientY: touch.clientY
            });
            canvas.dispatchEvent(mouseEvent);
        });
        
        canvas.addEventListener('touchend', function(e) {
            e.preventDefault();
            const mouseEvent = new MouseEvent('mouseup');
            canvas.dispatchEvent(mouseEvent);
        });
        
        // Clear signature button
        document.getElementById('clearSignature').addEventListener('click', function() {
            ctx.fillStyle = '#fff';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
        });
        
        // Save signature button
        document.getElementById('saveSignature').addEventListener('click', function() {
            const signatureData = canvas.toDataURL('image/png');
            document.getElementById('signature_data').value = signatureData;
            document.getElementById('canvasSignatureForm').submit();
        });
        
        function startDrawing(e) {
            isDrawing = true;
            draw(e);
        }
        
        function draw(e) {
            if (!isDrawing) return;
            
            const rect = canvas.getBoundingClientRect();
            const scaleX = canvas.width / rect.width;
            const scaleY = canvas.height / rect.height;
            
            ctx.beginPath();
            ctx.moveTo(lastX, lastY);
            ctx.lineTo((e.clientX - rect.left) * scaleX, (e.clientY - rect.top) * scaleY);
            ctx.stroke();
            
            [lastX, lastY] = [(e.clientX - rect.left) * scaleX, (e.clientY - rect.top) * scaleY];
        }
        
        function stopDrawing() {
            isDrawing = false;
        }
        
        // Initialize last position variables
        let [lastX, lastY] = [0, 0];
        
        canvas.addEventListener('mousedown', function(e) {
            const rect = canvas.getBoundingClientRect();
            const scaleX = canvas.width / rect.width;
            const scaleY = canvas.height / rect.height;
            [lastX, lastY] = [(e.clientX - rect.left) * scaleX, (e.clientY - rect.top) * scaleY];
        });
    });
</script>

<?php
// Get content
$content = ob_get_clean();

// Include layout
require_once __DIR__ . '/../views/layouts/main.php';
?>

<?php
/**
 * Document Management System
 * Notifications Page
 */

// Start session
session_start();

// Include required files
require_once __DIR__ . '/includes/Auth.php';
require_once __DIR__ . '/models/Notification.php';
require_once __DIR__ . '/models/AuditLog.php';

// Check if user is logged in
Auth::requireLogin();

// Create model instances
$notificationModel = new Notification();
$auditLogModel = new AuditLog();

// Get current user ID
$userId = Auth::getUserId();

// Handle marking notification as read
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $notificationId = (int)$_GET['id'];
    $notification = $notificationModel->getNotification($notificationId);
    
    // Check if notification exists and belongs to current user
    if ($notification && $notification['user_id'] == $userId) {
        // Mark as read
        $notificationModel->markAsRead($notificationId);
        
        // Log the action
        $auditLogModel->log(
            $userId,
            'read',
            'notification',
            $notificationId,
            'Notification marked as read'
        );
        
        // Redirect to target URL if exists
        if (!empty($notification['target_url'])) {
            // Make sure the URL starts with a slash
            $targetUrl = $notification['target_url'];
            if (strpos($targetUrl, 'http') !== 0 && strpos($targetUrl, '/') !== 0) {
                $targetUrl = '/' . $targetUrl;
            }
            
            header('Location: ' . $targetUrl);
            exit;
        }
    }
}

// Handle mark all as read
if (isset($_GET['mark_all_read']) && $_GET['mark_all_read'] == 1) {
    $notificationModel->markAllAsRead($userId);
    
    // Log the action
    $auditLogModel->log(
        $userId,
        'notification',
        null,
        'read_all',
        'All notifications marked as read'
    );
    
    // Redirect back to notifications page
    header('Location: /Document_Management_System/notifications.php');
    exit;
}

// Get all notifications for the current user
// Using the all() method from the base Model class since getNotificationsByUser doesn't exist
$notifications = $notificationModel->all(['user_id' => $userId], 'created_at DESC');

// Set page title
$pageTitle = 'Notifications - Document Management System';

// Start output buffering
ob_start();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Notifications</h1>
    <?php if (!empty($notifications)): ?>
        <a href="/Document_Management_System/notifications.php?mark_all_read=1" class="btn btn-sm btn-outline-secondary">
            Mark All as Read
        </a>
    <?php endif; ?>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <?php if (empty($notifications)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i> You have no notifications.
                    </div>
                <?php else: ?>
                    <div class="list-group">
                        <?php foreach ($notifications as $notification): ?>
                            <a href="/Document_Management_System/notifications.php?id=<?= $notification['id'] ?>" 
                               class="list-group-item list-group-item-action <?= $notification['is_read'] ? '' : 'list-group-item-primary' ?>">
                                <div class="d-flex w-100 justify-content-between">
                                    <h5 class="mb-1">
                                        <?php if (!$notification['is_read']): ?>
                                            <span class="badge bg-primary me-2">New</span>
                                        <?php endif; ?>
                                        <?= htmlspecialchars($notification['title']) ?>
                                    </h5>
                                    <small><?= date('M d, Y H:i', strtotime($notification['created_at'])) ?></small>
                                </div>
                                <p class="mb-1"><?= htmlspecialchars($notification['message']) ?></p>
                                <small>
                                    <?php if ($notification['is_read']): ?>
                                        <i class="fas fa-check-circle text-success me-1"></i> Read
                                    <?php else: ?>
                                        <i class="fas fa-circle text-primary me-1"></i> Unread
                                    <?php endif; ?>
                                </small>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
// Get output buffer contents
$content = ob_get_clean();

// Include layout
require_once __DIR__ . '/views/layouts/main.php';
?>

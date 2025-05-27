<?php
require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../models/Notification.php';

$user = Auth::getUser();
$notificationModel = new Notification();
$unreadCount = $notificationModel->getUnreadCount(Auth::getUserId() ?: 0);
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="/Document_Management_System/dashboard.php">
            <i class="fas fa-file-alt me-2"></i>
            Document Management System
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <!-- Notifications link -->
                <li class="nav-item">
                    <a class="nav-link" href="/Document_Management_System/notifications.php" title="Notifications">
                        <i class="fas fa-bell"> </i> Notifications
                        <span class="badge bg-danger notification-badge" <?= $unreadCount > 0 ? '' : 'style="display: none;"' ?>><?= $unreadCount ?></span>
                    </a>
                </li>
                
                <!-- Settings link (admin only) -->
                <?php if (Auth::isAdmin()): ?>
                <li class="nav-item">
                    <a class="nav-link" href="/Document_Management_System/settings.php" title="Settings">
                        <i class="fas fa-cog"></i>
                    </a>
                </li>
                <?php endif; ?>
                <!-- Direct profile link with user name -->
                <li class="nav-item">
                    <a class="nav-link" href="/Document_Management_System/users/profile.php" title="View your profile">
                        <i class="fas fa-user-circle me-1"></i> <?= $user ? htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) : 'Profile' ?>
                    </a>
                </li>
                <!-- Direct logout link -->
                <li class="nav-item">
                    <a class="nav-link" href="/Document_Management_System/logout.php" title="Logout">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Add notification refresh script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-refresh notifications every 15 seconds
        setInterval(refreshNotifications, 15000);
        
        function refreshNotifications() {
            fetch('/Document_Management_System/api/get-notifications-count.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateNotificationBadge(data.count);
                    }
                })
                .catch(error => {
                    console.error('Error refreshing notifications:', error);
                });
        }
        
        function updateNotificationBadge(count) {
            const badge = document.querySelector('.notification-badge');
            if (badge) {
                if (count > 0) {
                    badge.textContent = count;
                    badge.style.display = '';
                } else {
                    badge.style.display = 'none';
                }
            }
        }
    });
</script>

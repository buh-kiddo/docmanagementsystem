<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Document Management System' ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/Document_Management_System/assets/css/style.css">
    <link rel="stylesheet" href="/Document_Management_System/assets/css/modern-cards.css">
    
    <?php if (isset($customCss)): ?>
        <?= $customCss ?>
    <?php endif; ?>
    
    <?php if (isset($extraStyles)): ?>
        <?= $extraStyles ?>
    <?php endif; ?>
</head>
<body>
    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <?php if (!empty($flash)): ?>
                    <?php foreach ($flash as $type => $message): ?>
                        <?php if (is_array($message)): ?>
                            <?php foreach ($message as $msg): ?>
                                <div class="alert alert-<?= $type === 'error' ? 'danger' : $type ?> alert-dismissible fade show auto-dismiss" role="alert">
                                    <?= $msg ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="alert alert-<?= $type === 'error' ? 'danger' : $type ?> alert-dismissible fade show auto-dismiss" role="alert">
                                <?= $message ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <?= $content ?>
            </main>
        </div>
    </div>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom JS -->
    <script src="/Document_Management_System/assets/js/main.js"></script>
    <script src="/Document_Management_System/assets/js/dropdown-fix.js"></script>
    
    <script>
    // Auto-dismiss alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize all dropdowns
        var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
        var dropdownList = dropdownElementList.map(function(dropdownToggleEl) {
            return new bootstrap.Dropdown(dropdownToggleEl);
        });
        
        // Add click event handlers to dropdown toggles
        document.querySelectorAll('.dropdown-toggle').forEach(function(element) {
            element.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                bootstrap.Dropdown.getOrCreateInstance(element).toggle();
            });
        });
        
        // Auto-dismiss alerts
        const autoDismissAlerts = document.querySelectorAll('.alert.auto-dismiss');
        
        autoDismissAlerts.forEach(function(alert) {
            setTimeout(function() {
                const closeBtn = alert.querySelector('.btn-close');
                if (closeBtn) {
                    closeBtn.click();
                } else {
                    // Use Bootstrap's Alert API safely
                    try {
                        const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                        if (bsAlert && typeof bsAlert.close === 'function') {
                            bsAlert.close();
                        } else {
                            // Fallback if Bootstrap Alert API is not available
                            alert.classList.remove('show');
                            setTimeout(function() {
                                alert.style.display = 'none';
                            }, 150);
                        }
                    } catch (e) {
                        // Fallback if there's an error with Bootstrap Alert API
                        alert.classList.remove('show');
                        setTimeout(function() {
                            alert.style.display = 'none';
                        }, 150);
                    }
                }
            }, 5000); // 5 seconds
        });
    });
    </script>
    
    <?php if (isset($extraScripts)): ?>
        <?= $extraScripts ?>
    <?php endif; ?>
</body>
</html>

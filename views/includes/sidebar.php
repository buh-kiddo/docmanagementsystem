<?php
require_once __DIR__ . '/../../includes/Auth.php';
?>

<style>
    /* Global styles to hide all scrollbars in the sidebar */
    #sidebar, #sidebar *, #documentsSubmenu, #allDocumentsSubmenu, [id^="docTypeSubmenu"] {
        -ms-overflow-style: none !important;
        scrollbar-width: none !important;
        overflow-x: hidden !important;
    }
    
    #sidebar::-webkit-scrollbar, 
    #sidebar *::-webkit-scrollbar, 
    #documentsSubmenu::-webkit-scrollbar, 
    #allDocumentsSubmenu::-webkit-scrollbar, 
    [id^="docTypeSubmenu"]::-webkit-scrollbar {
        display: none !important;
        width: 0 !important;
        height: 0 !important;
    }
    
    /* Ensure no overflow in submenus */
    .collapse, .collapsing {
        overflow: hidden !important;
    }
</style>

<nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse" style="overflow-x: hidden !important; overflow-y: auto !important;">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>" href="/Document_Management_System/dashboard.php">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    Dashboard
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/clients/') !== false ? 'active' : '' ?>" href="/Document_Management_System/clients/index.php">
                    <i class="fas fa-users me-2"></i>
                    Clients
                </a>
            </li>
            
            <?php if (Auth::isAdmin() || Auth::isManager()): ?>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'users.php' ? 'active' : '' ?>" href="/Document_Management_System/users.php">
                        <i class="fas fa-user me-2"></i>
                        Users
                    </a>
                </li>
            <?php endif; ?>
            
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/tasks/') !== false ? 'active' : '' ?>" href="/Document_Management_System/tasks/index.php">
                    <i class="fas fa-tasks me-2"></i>
                    Tasks
                </a>
            </li>
            
            <?php if (Auth::isAdmin()): ?>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/companies/') !== false ? 'active' : '' ?>" href="/Document_Management_System/companies/index.php">
                        <i class="fas fa-building me-2"></i>
                        Companies
                    </a>
                </li>
            <?php endif; ?>
            
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/documents/') !== false ? 'active' : '' ?>" href="#" data-bs-toggle="collapse" data-bs-target="#documentsSubmenu" aria-expanded="<?= strpos($_SERVER['REQUEST_URI'], '/documents/') !== false ? 'true' : 'false' ?>">
                    <i class="fas fa-file-alt"></i>
                    <span>Documents</span>
                </a>
                <div class="collapse <?= strpos($_SERVER['REQUEST_URI'], '/documents/') !== false ? 'show' : '' ?>" id="documentsSubmenu">
                    <ul class="nav flex-column pl-3">
                        <li class="nav-item">
                            <a class="nav-link all-documents-link" href="/Document_Management_System/documents/index.php" data-bs-toggle="collapse" data-bs-target="#allDocumentsSubmenu" aria-expanded="<?= $_SERVER['REQUEST_URI'] === '/Document_Management_System/documents/index.php' && !isset($_GET['document_type']) ? 'true' : 'false' ?>">
                                <i class="fas fa-list"></i> All Documents
                            </a>
                            <div class="collapse <?= $_SERVER['REQUEST_URI'] === '/Document_Management_System/documents/index.php' && !isset($_GET['document_type']) || $_SERVER['REQUEST_URI'] === '/Document_Management_System/documents/create.php' || $_SERVER['REQUEST_URI'] === '/Document_Management_System/documents/manage_shares.php' ? 'show' : '' ?>" id="allDocumentsSubmenu">
                                <ul class="nav flex-column pl-3">
                                    <li class="nav-item ms-3">
                                        <a class="nav-link <?= $_SERVER['REQUEST_URI'] === '/Document_Management_System/documents/index.php' && !isset($_GET['document_type']) ? 'active' : '' ?>" href="/Document_Management_System/documents/index.php">
                                            <i class="fas fa-eye"></i> View Documents
                                        </a>
                                    </li>
                                    <li class="nav-item ms-3">
                                        <a class="nav-link <?= $_SERVER['REQUEST_URI'] === '/Document_Management_System/documents/manage_shares.php' ? 'active' : '' ?>" href="/Document_Management_System/documents/manage_shares.php">
                                            <i class="fas fa-share-alt"></i> Shared Documents
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <?php
                        // Get document types from database
                        require_once __DIR__ . '/../../models/DocumentType.php';
                        $documentTypeModel = new DocumentType();
                        $documentTypes = $documentTypeModel->getAllTypes();
                        
                        // Display document type links
                        foreach ($documentTypes as $type): ?>
                            <li class="nav-item document-type-item" data-type-id="<?= $type['id'] ?>">
                                <?php
                                // Convert document type name to URL-friendly string
                                $typeSlug = strtolower(str_replace(' ', '_', $type['name']));
                                ?>
                                <a class="nav-link document-type-link" href="/Document_Management_System/documents/index.php?document_type=<?= $type['id'] ?>" data-bs-toggle="collapse" data-bs-target="#docTypeSubmenu<?= $type['id'] ?>" aria-expanded="<?= (isset($_GET['type']) && $_GET['type'] == $typeSlug) || (isset($_GET['document_type']) && $_GET['document_type'] == $type['id']) ? 'true' : 'false' ?>">
                                    <i class="fas fa-file-alt"></i> <?= htmlspecialchars($type['name']) ?>
                                </a>
                                <div class="collapse <?= (isset($_GET['type']) && $_GET['type'] == $typeSlug) || (isset($_GET['document_type']) && $_GET['document_type'] == $type['id']) ? 'show' : '' ?>" id="docTypeSubmenu<?= $type['id'] ?>">
                                    <ul class="nav flex-column pl-3">
                                        <li class="nav-item ms-3">
                                            <?php
                                            // Convert document type name to URL-friendly string if not already done
                                            if (!isset($typeSlug)) {
                                                $typeSlug = strtolower(str_replace(' ', '_', $type['name']));
                                            }
                                            ?>
                                            <a class="nav-link <?= isset($_GET['document_type']) && $_GET['document_type'] == $type['id'] && $_SERVER['PHP_SELF'] !== '/Document_Management_System/documents/create.php' ? 'active' : '' ?>" href="/Document_Management_System/documents/index.php?document_type=<?= $type['id'] ?>">
                                                <i class="fas fa-eye"></i> View Documents
                                            </a>
                                        </li>
                                        <li class="nav-item ms-3">
                                            <?php
                                            // Convert document type name to URL-friendly string
                                            $typeSlug = strtolower(str_replace(' ', '_', $type['name']));
                                            ?>
                                            <a class="nav-link <?= isset($_GET['type']) && $_GET['type'] == $typeSlug && $_SERVER['PHP_SELF'] === '/Document_Management_System/documents/project_info.php' ? 'active' : '' ?>" href="/Document_Management_System/documents/project_info.php?type=<?= $type['id'] ?>&skip_type_selection=1">
                                                <i class="fas fa-plus-circle"></i> Create New
                                            </a>
                                        </li>
                                        <li class="nav-item ms-3">
                                            <?php
                                            // Convert document type name to URL-friendly string if not already done
                                            if (!isset($typeSlug)) {
                                                $typeSlug = strtolower(str_replace(' ', '_', $type['name']));
                                            }
                                            ?>
                                            <a class="nav-link" href="/Document_Management_System/documents/delete_list.php?document_type=<?= $type['id'] ?>">
                                                <i class="fas fa-trash-alt"></i> Delete Document
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </li>
        </ul>
        
        <!-- Document Types are now in the Documents submenu -->
        
        <?php if (Auth::isAdmin() || Auth::isManager()): ?>
            <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                <span>Reports</span>
            </h6>
            
            <ul class="nav flex-column mb-2">
                <li class="nav-item">
                    <a class="nav-link" href="/Document_Management_System/reports/documents.php">
                        <i class="fas fa-chart-bar me-2"></i>
                        Document Reports
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="/Document_Management_System/reports/clients.php">
                        <i class="fas fa-chart-pie me-2"></i>
                        Client Reports
                    </a>
                </li>
                
                <?php if (Auth::isAdmin()): ?>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'audit_logs.php' ? 'active' : '' ?>" href="/Document_Management_System/audit_logs.php">
                        <i class="fas fa-history me-2"></i>
                        Audit Logs
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        <?php endif; ?>
    </div>
</nav>

<script>
// Initialize document type click handlers
document.addEventListener('DOMContentLoaded', function() {
    // Get all document type links
    const documentTypeLinks = document.querySelectorAll('.document-type-link');
    
    // Add click event listener to each document type link
    documentTypeLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Don't prevent default as Bootstrap will handle the collapse
            
            // Toggle the collapse state
            const typeId = this.closest('.document-type-item').dataset.typeId;
            const submenu = document.getElementById(`docTypeSubmenu${typeId}`);
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            
            // Update the aria-expanded attribute
            this.setAttribute('aria-expanded', !isExpanded);
            
            // Bootstrap will handle the actual toggling of the submenu
        });
    });
    
    // Handle All Documents link click
    const allDocumentsLink = document.querySelector('.all-documents-link');
    if (allDocumentsLink) {
        allDocumentsLink.addEventListener('click', function(e) {
            // Don't prevent default as Bootstrap will handle the collapse
            
            // Toggle the collapse state
            const submenu = document.getElementById('allDocumentsSubmenu');
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            
            // Update the aria-expanded attribute
            this.setAttribute('aria-expanded', !isExpanded);
            
            // Bootstrap will handle the actual toggling of the submenu
        });
    }
    
    // Check if we're on a document type page and show the appropriate action buttons
    const urlParams = new URLSearchParams(window.location.search);
    const docTypeParam = urlParams.get('document_type');
    
    if (docTypeParam) {
        // Show all action buttons for this document type
        const createNewItem = document.querySelector(`.create-new-item[data-type-id="${docTypeParam}"]`);
        const viewDocumentsItem = document.querySelector(`.view-documents-item[data-type-id="${docTypeParam}"]`);
        const deleteDocumentItem = document.querySelector(`.delete-document-item[data-type-id="${docTypeParam}"]`);
        
        if (createNewItem) createNewItem.style.display = 'block';
        if (viewDocumentsItem) viewDocumentsItem.style.display = 'block';
        if (deleteDocumentItem) deleteDocumentItem.style.display = 'block';
    } else {
        // If no document type is selected, hide all action buttons
        document.querySelectorAll('.create-new-item, .view-documents-item, .delete-document-item').forEach(item => {
            item.style.display = 'none';
        });
    }
});
</script>

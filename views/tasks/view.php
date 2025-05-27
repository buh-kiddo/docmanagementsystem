<?php
// Task View Page
$pageTitle = 'View Task';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Task Details</h1>
        <a href="/Document_Management_System/tasks/index.php" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Tasks
        </a>
    </div>

    <div class="row">
        <!-- Task Details -->
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Task #<?= $task['id'] ?></h6>
                    <span class="badge <?php
                        switch ($task['status']) {
                            case 'pending':
                                echo 'bg-warning';
                                break;
                            case 'in_progress':
                                echo 'bg-info';
                                break;
                            case 'completed':
                                echo 'bg-success';
                                break;
                            case 'rejected':
                                echo 'bg-danger';
                                break;
                        }
                    ?>"><?= ucfirst($task['status']) ?></span>
                </div>
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($task['title']) ?></h5>
                    
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <p><strong>Assigned By:</strong> <?= htmlspecialchars($task['creator_first_name'] . ' ' . $task['creator_last_name']) ?></p>
                            <p><strong>Assigned To:</strong> <?= htmlspecialchars($task['assignee_first_name'] . ' ' . $task['assignee_last_name']) ?></p>
                            <p><strong>Created On:</strong> <?= date('d/m/Y H:i', strtotime($task['created_at'])) ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Due Date:</strong> <?= date('d/m/Y', strtotime($task['due_date'])) ?></p>
                            <p><strong>Document Type:</strong> <?= $task['document_type_name'] ? htmlspecialchars($task['document_type_name']) : 'N/A' ?></p>
                            <p><strong>Status:</strong> <?= ucfirst($task['status']) ?></p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h6 class="font-weight-bold">Description</h6>
                        <div class="p-3 bg-light rounded">
                            <?= nl2br(htmlspecialchars($task['description'] ?? 'No description provided.')) ?>
                        </div>
                    </div>

                    <?php if (!empty($task['feedback'])): ?>
                    <div class="mt-4">
                        <h6 class="font-weight-bold">Feedback</h6>
                        <div class="p-3 bg-light rounded">
                            <?= nl2br(htmlspecialchars($task['feedback'])) ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Document Information Section -->
                    <?php 
                    // Determine if a document is linked to this task
                    $hasDocument = false;
                    $documentId = null;
                    $documentTitle = null;
                    $documentNumber = null;
                    $documentTypeName = null;
                    
                    // Check if document object exists from controller
                    if ($document) {
                        $hasDocument = true;
                        $documentId = $document['id'];
                        $documentTitle = $document['title'];
                        $documentNumber = $document['document_number'];
                        $documentTypeName = $document['document_type_name'] ?? 'Document';
                    } 
                    // Fallback to task document_id if document object doesn't exist
                    elseif (!empty($task['document_id'])) {
                        $hasDocument = true;
                        $documentId = $task['document_id'];
                        $documentTitle = $task['document_title'] ?? 'View Document';
                        $documentNumber = $task['document_number'] ?? '';
                        $documentTypeName = $task['document_type_name'] ?? 'Document';
                    }
                    ?>
                    
                    <?php if ($hasDocument): ?>
                    <div class="mt-4">
                        <h6 class="font-weight-bold">Linked Document</h6>
                        <div class="p-3 bg-light rounded">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="mb-0"><strong><?= htmlspecialchars($documentTypeName) ?> #<?= htmlspecialchars($documentNumber) ?></strong></p>
                                    <p class="mb-0 text-muted"><?= htmlspecialchars($documentTitle) ?></p>
                                </div>
                                <a href="/Document_Management_System/documents/view.php?id=<?= $documentId ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye me-1"></i> View Document
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Action Buttons -->
                    <div class="mt-4">
                        <!-- Start Working Button -->
                        <?php if ($task['status'] === 'pending' && $task['assigned_to'] == Auth::getUserId()): ?>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#updateStatusModal" data-status="in_progress">
                            <i class="fas fa-play me-2"></i>Start Working
                        </button>
                        <?php endif; ?>

                        <!-- Mark as Completed Button -->
                        <?php if (($task['status'] === 'in_progress' || $task['status'] === 'rejected') && $task['assigned_to'] == Auth::getUserId()): ?>
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#updateStatusModal" data-status="completed">
                            <i class="fas fa-check me-2"></i>Mark as Completed
                        </button>
                        <?php endif; ?>

                        <!-- Document Management Buttons -->
                        <?php if ($hasDocument): ?>
                            <!-- Document exists - show buttons based on task status -->
                            <?php if ($task['status'] === 'rejected' && $task['assigned_to'] == Auth::getUserId()): ?>
                                <!-- For rejected tasks, show Edit Document button -->
                                <a href="/Document_Management_System/documents/edit.php?id=<?= $documentId ?>" class="btn btn-warning">
                                    <i class="fas fa-edit me-2"></i>Edit Document
                                </a>
                                
                                <!-- Also show View Document button for reference -->
                                <a href="/Document_Management_System/documents/view.php?id=<?= $documentId ?>" class="btn btn-outline-info">
                                    <i class="fas fa-eye me-2"></i>View Document
                                </a>
                            <?php else: ?>
                                <!-- For non-rejected tasks with documents, only show View Document -->
                                <a href="/Document_Management_System/documents/view.php?id=<?= $documentId ?>" class="btn btn-info">
                                    <i class="fas fa-eye me-2"></i>View Document
                                </a>
                            <?php endif; ?>
                        <?php else: ?>
                            <!-- No document exists yet - show Create/Link buttons -->
                            <?php if ($task['document_type_id'] && $task['assigned_to'] == Auth::getUserId()): ?>
                                <?php if ($task['status'] === 'rejected'): ?>
                                    <!-- For rejected tasks without documents, show Create Document as primary action -->
                                    <a href="/Document_Management_System/documents/create.php?task_id=<?= $task['id'] ?>&document_type_id=<?= $task['document_type_id'] ?>" class="btn btn-warning">
                                        <i class="fas fa-file-alt me-2"></i>Create Document
                                    </a>
                                <?php else: ?>
                                    <!-- For non-rejected tasks without documents -->
                                    <a href="/Document_Management_System/documents/create.php?task_id=<?= $task['id'] ?>&document_type_id=<?= $task['document_type_id'] ?>" class="btn btn-info">
                                        <i class="fas fa-file-alt me-2"></i>Create Document
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>

                            <?php if ($task['assigned_to'] == Auth::getUserId()): ?>
                                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#linkDocumentModal">
                                    <i class="fas fa-link me-2"></i>Link Existing Document
                                </button>
                            <?php endif; ?>
                        <?php endif; ?>

                        <!-- Request Revisions Button -->
                        <?php if ($task['assigned_by'] == Auth::getUserId() && $task['status'] === 'completed'): ?>
                        <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#updateStatusModal" data-status="rejected">
                            <i class="fas fa-undo me-2"></i>Request Revisions
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Comments Section -->
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Communication</h6>
                </div>
                <div class="card-body">
                    <div class="comments-container" style="max-height: 400px; overflow-y: auto;">
                        <?php if (empty($comments)): ?>
                            <div class="text-center text-muted py-3">
                                <i class="fas fa-comments fa-2x mb-2"></i>
                                <p>No comments yet. Start the conversation!</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($comments as $comment): ?>
                                <div class="comment mb-3 p-3 <?= $comment['user_id'] == Auth::getUserId() ? 'bg-light text-right' : 'border-left border-primary' ?>" style="border-radius: 8px;">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <strong><?= htmlspecialchars($comment['first_name'] . ' ' . $comment['last_name']) ?></strong>
                                        <small class="text-muted"><?= date('d/m/Y H:i', strtotime($comment['created_at'])) ?></small>
                                    </div>
                                    <div>
                                        <?= nl2br(htmlspecialchars($comment['comment'])) ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <!-- Comment Form -->
                    <form action="/Document_Management_System/tasks/add-comment.php" method="post" class="mt-3" id="comment-form">
                        <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                        <div class="form-group">
                            <textarea class="form-control" name="comment" rows="3" placeholder="Add a comment..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary mt-2 w-100">
                            <i class="fas fa-paper-plane me-2"></i>Send
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Update Status Modal -->
    <div class="modal fade" id="updateStatusModal" tabindex="-1" aria-labelledby="updateStatusModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="/Document_Management_System/tasks/update-status.php" method="post">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateStatusModalLabel">Update Task Status</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                        <input type="hidden" name="status" id="status-input">
                        
                        <div class="mb-3">
                            <label for="feedback" class="form-label">Feedback (Optional)</label>
                            <textarea class="form-control" id="feedback" name="feedback" rows="3" placeholder="Provide any feedback or comments about this status update"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Link Document Modal -->
    <div class="modal fade" id="linkDocumentModal" tabindex="-1" aria-labelledby="linkDocumentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="/Document_Management_System/tasks/link-document.php" method="post">
                    <div class="modal-header">
                        <h5 class="modal-title" id="linkDocumentModalLabel">Link Existing Document</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                        
                        <div class="mb-3">
                            <label for="document_id" class="form-label">Select Document</label>
                            <select class="form-select" id="document_id" name="document_id" required>
                                <option value="">Select a Document</option>
                                <!-- This would be populated with AJAX or server-side with available documents -->
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Link Document</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Set status value when modal is opened
        const updateStatusModal = document.getElementById('updateStatusModal');
        if (updateStatusModal) {
            updateStatusModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const status = button.getAttribute('data-status');
                const statusInput = document.getElementById('status-input');
                statusInput.value = status;
                
                // Update modal title based on status
                const modalTitle = this.querySelector('.modal-title');
                if (status === 'in_progress') {
                    modalTitle.textContent = 'Start Working on Task';
                } else if (status === 'completed') {
                    modalTitle.textContent = 'Mark Task as Completed';
                } else if (status === 'rejected') {
                    modalTitle.textContent = 'Request Revisions';
                }
            });
        }
        
        // Scroll to bottom of comments container
        const commentsContainer = document.querySelector('.comments-container');
        if (commentsContainer) {
            commentsContainer.scrollTop = commentsContainer.scrollHeight;
        }
        
        // Auto-refresh comments every 10 seconds
        setInterval(refreshComments, 10000);
        
        // Auto-refresh task details every 15 seconds
        setInterval(refreshTaskDetails, 15000);
        
        // Handle comment form submission with AJAX
        const commentForm = document.getElementById('comment-form');
        if (commentForm) {
            commentForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                
                fetch('/Document_Management_System/tasks/add-comment.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    // Clear the comment textarea
                    this.querySelector('textarea').value = '';
                    
                    // Refresh comments
                    refreshComments();
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            });
        }
        
        // Load documents when link document modal is opened
        const linkDocumentModal = document.getElementById('linkDocumentModal');
        if (linkDocumentModal) {
            linkDocumentModal.addEventListener('show.bs.modal', function() {
                const documentSelect = document.getElementById('document_id');
                
                // Clear existing options except the first one
                while (documentSelect.options.length > 1) {
                    documentSelect.remove(1);
                }
                
                // Add loading option
                const loadingOption = document.createElement('option');
                loadingOption.textContent = 'Loading documents...';
                loadingOption.disabled = true;
                documentSelect.appendChild(loadingOption);
                
                // Fetch documents from API
                fetch('/Document_Management_System/api/get-user-documents.php')
                    .then(response => response.json())
                    .then(data => {
                        // Remove loading option
                        documentSelect.remove(documentSelect.options.length - 1);
                        
                        if (data.success && data.documents.length > 0) {
                            // Add documents to select
                            data.documents.forEach(doc => {
                                const option = document.createElement('option');
                                option.value = doc.id;
                                option.textContent = `${doc.document_type_name} #${doc.document_number} - ${doc.title}`;
                                documentSelect.appendChild(option);
                            });
                        } else {
                            // No documents found
                            const noDocsOption = document.createElement('option');
                            noDocsOption.textContent = 'No documents available';
                            noDocsOption.disabled = true;
                            documentSelect.appendChild(noDocsOption);
                        }
                    })
                    .catch(error => {
                        console.error('Error loading documents:', error);
                        // Show error message
                        documentSelect.remove(documentSelect.options.length - 1);
                        const errorOption = document.createElement('option');
                        errorOption.textContent = 'Error loading documents';
                        errorOption.disabled = true;
                        documentSelect.appendChild(errorOption);
                    });
            });
        }
        
        // Function to refresh comments
        function refreshComments() {
            const taskId = <?= $task['id'] ?>;
            
            fetch(`/Document_Management_System/tasks/get-comments.php?id=${taskId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateCommentsContainer(data.comments);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }
        
        // Function to update comments container
        function updateCommentsContainer(comments) {
            const commentsContainer = document.querySelector('.comments-container');
            if (!commentsContainer) return;
            
            if (comments.length === 0) {
                commentsContainer.innerHTML = `
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-comments fa-2x mb-2"></i>
                        <p>No comments yet. Start the conversation!</p>
                    </div>
                `;
                return;
            }
            
            const currentUserId = <?= Auth::getUserId() ?>;
            let html = '';
            
            comments.forEach(comment => {
                const isCurrentUser = comment.user_id == currentUserId;
                const date = new Date(comment.created_at);
                const formattedDate = `${date.getDate()}/${date.getMonth() + 1}/${date.getFullYear()} ${date.getHours()}:${String(date.getMinutes()).padStart(2, '0')}`;
                
                html += `
                    <div class="comment mb-3 p-3 ${isCurrentUser ? 'bg-light text-right' : 'border-left border-primary'}" style="border-radius: 8px;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong>${comment.first_name} ${comment.last_name}</strong>
                            <small class="text-muted">${formattedDate}</small>
                        </div>
                        <div>
                            ${comment.comment.replace(/\n/g, '<br>')}
                        </div>
                    </div>
                `;
            });
            
            commentsContainer.innerHTML = html;
            commentsContainer.scrollTop = commentsContainer.scrollHeight;
        }
        
        // Function to refresh task details including linked document
        function refreshTaskDetails() {
            const taskId = <?= $task['id'] ?>;
            
            fetch(`/Document_Management_System/api/get-task-details.php?id=${taskId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateTaskDetails(data.task);
                    }
                })
                .catch(error => {
                    console.error('Error refreshing task details:', error);
                });
        }
        
        // Function to update task details in the UI
        function updateTaskDetails(task) {
            // Update document link if available
            const documentLinkContainer = document.getElementById('linked-document-container');
            if (documentLinkContainer) {
                if (task.document_id) {
                    // Document is linked
                    let documentHtml = `
                        <div class="alert alert-info">
                            <i class="fas fa-file-alt me-2"></i>
                            <strong>Linked Document:</strong> 
                            <a href="/Document_Management_System/documents/view.php?id=${task.document_id}" class="alert-link">
                                ${task.document_type_name || 'Document'} #${task.document_number || ''} - ${task.document_title || 'View Document'}
                            </a>
                        </div>
                    `;
                    documentLinkContainer.innerHTML = documentHtml;
                } else {
                    // No document linked
                    documentLinkContainer.innerHTML = '';
                }
            }
            
            // Update status badges
            const statusBadge = document.getElementById('task-status-badge');
            if (statusBadge && task.status) {
                statusBadge.className = 'badge ' + getStatusBadgeClass(task.status);
                statusBadge.textContent = getStatusText(task.status);
            }
        }
        
        // Helper function to get status badge class
        function getStatusBadgeClass(status) {
            switch(status) {
                case 'pending': return 'bg-warning';
                case 'in_progress': return 'bg-primary';
                case 'completed': return 'bg-success';
                case 'rejected': return 'bg-danger';
                default: return 'bg-secondary';
            }
        }
        
        // Helper function to get status text
        function getStatusText(status) {
            switch(status) {
                case 'pending': return 'Pending';
                case 'in_progress': return 'In Progress';
                case 'completed': return 'Completed';
                case 'rejected': return 'Revisions Needed';
                default: return status.charAt(0).toUpperCase() + status.slice(1).replace('_', ' ');
            }
        }
    });
</script>

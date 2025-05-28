<?php
// Task View Page
$pageTitle = 'View Task';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
        <div>
            <h1 class="h2 mb-0 d-flex align-items-center">
                <span class="badge bg-primary rounded-pill me-2"><i class="fas fa-tasks"></i></span>
                Task Details
            </h1>
            <p class="text-muted mt-2 mb-0">Viewing details for Task #<?= $task['id'] ?></p>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="/Document_Management_System/tasks/index.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Tasks
            </a>
        </div>
    </div>

    <div class="row equal-height-row">
        <!-- Task Details -->
        <div class="col-md-8">
            <div class="modern-card mb-4">
                <?php
                // Calculate if task is overdue
                $dueDate = new DateTime($task['due_date']);
                $today = new DateTime();
                $isOverdue = ($task['status'] !== 'completed' && $task['status'] !== 'cancelled' && $dueDate < $today);
                
                // Determine status class and icon
                $statusClass = '';
                $statusIcon = '';
                switch ($task['status']) {
                    case 'pending':
                        $statusClass = 'bg-warning';
                        $statusIcon = 'fa-clock';
                        break;
                    case 'in_progress':
                        $statusClass = 'bg-info';
                        $statusIcon = 'fa-spinner';
                        break;
                    case 'completed':
                        $statusClass = 'bg-success';
                        $statusIcon = 'fa-check-circle';
                        break;
                    case 'rejected':
                        $statusClass = 'bg-danger';
                        $statusIcon = 'fa-times-circle';
                        break;
                    default:
                        $statusClass = 'bg-secondary';
                        $statusIcon = 'fa-question-circle';
                }
                ?>
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="badge rounded-pill bg-primary me-2">
                            <i class="fas fa-hashtag"></i>
                        </span>
                        <h5 class="m-0 fw-bold">Task #<?= $task['id'] ?></h5>
                    </div>
                    <div>
                        <?php if ($isOverdue): ?>
                            <span class="badge rounded-pill bg-danger me-2">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                Overdue
                            </span>
                        <?php endif; ?>
                        <span id="task-status-badge" class="badge rounded-pill <?= $statusClass ?>">
                            <i class="fas <?= $statusIcon ?> me-1"></i>
                            <?= ucfirst(str_replace('_', ' ', $task['status'])) ?>
                        </span>
                    </div>
                </div>
                <div class="card-body p-4 d-flex flex-column">
                    <h4 class="card-title mb-4 fw-bold"><?= htmlspecialchars($task['title']) ?></h4>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="field-item mb-3">
                                <div class="field-icon"><i class="fas fa-user-edit"></i></div>
                                <div class="field-content">
                                    <div class="field-label">Assigned By</div>
                                    <div class="field-value"><?= htmlspecialchars($task['creator_first_name'] . ' ' . $task['creator_last_name']) ?></div>
                                </div>
                            </div>
                            <div class="field-item mb-3">
                                <div class="field-icon"><i class="fas fa-user"></i></div>
                                <div class="field-content">
                                    <div class="field-label">Assigned To</div>
                                    <div class="field-value"><?= htmlspecialchars($task['assignee_first_name'] . ' ' . $task['assignee_last_name']) ?></div>
                                </div>
                            </div>
                            <div class="field-item mb-3">
                                <div class="field-icon"><i class="fas fa-calendar-plus"></i></div>
                                <div class="field-content">
                                    <div class="field-label">Created On</div>
                                    <div class="field-value"><?= date('M d, Y H:i', strtotime($task['created_at'])) ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="field-item mb-3">
                                <div class="field-icon"><i class="fas fa-calendar-alt"></i></div>
                                <div class="field-content">
                                    <div class="field-label">Due Date</div>
                                    <div class="field-value <?= $isOverdue ? 'text-danger fw-bold' : '' ?>">
                                        <?= date('M d, Y', strtotime($task['due_date'])) ?>
                                        <?php if ($isOverdue): ?>
                                            <small class="text-danger ms-2">(Overdue)</small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="field-item mb-3">
                                <div class="field-icon"><i class="fas fa-file-alt"></i></div>
                                <div class="field-content">
                                    <div class="field-label">Document Type</div>
                                    <div class="field-value">
                                        <?php if ($task['document_type_name']): ?>
                                            <span class="badge bg-info text-dark">
                                                <?= htmlspecialchars($task['document_type_name']) ?>
                                            </span>
                                        <?php else: ?>
                                            <em class="text-muted">Not specified</em>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="field-item mb-3">
                                <div class="field-icon"><i class="fas <?= $statusIcon ?>"></i></div>
                                <div class="field-content">
                                    <div class="field-label">Status</div>
                                    <div class="field-value">
                                        <span class="badge <?= $statusClass ?>">
                                            <?= ucfirst(str_replace('_', ' ', $task['status'])) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="description-section mb-4">
                        <h6 class="section-title">
                            <i class="fas fa-align-left me-2"></i>Description
                        </h6>
                        <div class="description-content p-3 bg-light rounded">
                            <?= nl2br(htmlspecialchars($task['description'] ?? 'No description provided.')) ?>
                        </div>
                    </div>

                    <?php if (!empty($task['feedback'])): ?>
                    <div class="feedback-section mb-4">
                        <h6 class="section-title">
                            <i class="fas fa-comment-dots me-2"></i>Feedback
                        </h6>
                        <div class="feedback-content p-3 bg-light rounded border-start border-warning border-4">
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
                    
                    <!-- Document Link -->
                    <div id="linked-document-container" class="mb-4">
                        <?php if ($hasDocument): ?>
                        <div class="document-link-card">
                            <div class="document-link-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="document-link-content">
                                <h6 class="document-link-title">Linked Document</h6>
                                <div class="document-link-details">
                                    <a href="/Document_Management_System/documents/view.php?id=<?= $documentId ?>" class="document-link">
                                        <span class="badge bg-info text-dark me-2"><?= htmlspecialchars($documentTypeName) ?></span>
                                        <?php if ($documentNumber): ?>
                                            <span class="document-number">#<?= htmlspecialchars($documentNumber) ?></span>
                                        <?php endif; ?>
                                        <span class="document-title"><?= htmlspecialchars($documentTitle) ?></span>
                                    </a>
                                </div>
                                <div class="document-link-actions mt-2">
                                    <a href="/Document_Management_System/documents/view.php?id=<?= $documentId ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye me-1"></i> View
                                    </a>
                                    <a href="/Document_Management_System/documents/edit.php?id=<?= $documentId ?>" class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Action Buttons -->
                    <div class="action-buttons-container">
                        <!-- Start Working Button -->
                        <?php if ($task['status'] === 'pending' && $task['assigned_to'] == Auth::getUserId()): ?>
                        <?php if ($task['document_type_id']): ?>
                        <!-- If task has a document type, redirect directly to document creation -->
                        <?php 
                        // Get document type name for URL - ensure it matches one of the expected types
                        $documentTypeName = strtolower($task['document_type_name'] ?? 'quotation');
                        
                        // Map document type names to the expected URL slugs
                        $typeMap = [
                            'quotation' => 'quotation',
                            'invoice' => 'invoice',
                            'delivery note' => 'delivery_note',
                            'receipt' => 'receipt',
                            'local purchase order' => 'local_purchase_order'
                        ];
                        
                        // Use the mapped type or default to the original name with underscores
                        $typeSlug = $typeMap[$documentTypeName] ?? strtolower(str_replace(' ', '_', $documentTypeName));
                        ?>
                        <a href="/Document_Management_System/documents/create.php?type=<?= $typeSlug ?>&task_id=<?= $task['id'] ?>&auto_status=in_progress" class="btn btn-primary btn-with-icon">
                            <div class="btn-icon-container bg-primary-dark">
                                <i class="fas fa-play"></i>
                            </div>
                            <span class="btn-text">Start Working</span>
                        </a>
                        <?php else: ?>
                        <!-- If no document type, use the modal to just update status -->
                        <button type="button" class="btn btn-primary btn-with-icon" data-bs-toggle="modal" data-bs-target="#updateStatusModal" data-status="in_progress">
                            <div class="btn-icon-container bg-primary-dark">
                                <i class="fas fa-play"></i>
                            </div>
                            <span class="btn-text">Start Working</span>
                        </button>
                        <?php endif; ?>
                        <?php endif; ?>

                        <!-- Mark as Completed Button -->
                        <?php if (($task['status'] === 'in_progress' || $task['status'] === 'rejected') && $task['assigned_to'] == Auth::getUserId()): ?>
                        <button type="button" class="btn btn-success btn-with-icon" data-bs-toggle="modal" data-bs-target="#updateStatusModal" data-status="completed">
                            <div class="btn-icon-container bg-success-dark">
                                <i class="fas fa-check"></i>
                            </div>
                            <span class="btn-text">Mark as Completed</span>
                        </button>
                        <?php endif; ?>

                        <!-- Document Management Buttons -->
                        <?php if (!$hasDocument): ?>
                            <!-- No document exists yet - show Create/Link buttons -->
                            <?php if ($task['document_type_id'] && $task['assigned_to'] == Auth::getUserId()): ?>
                                <?php if ($task['status'] === 'in_progress' || $task['status'] === 'rejected'): ?>
                                    <a href="/Document_Management_System/documents/create.php?task_id=<?= $task['id'] ?>&document_type_id=<?= $task['document_type_id'] ?>" class="btn btn-info btn-with-icon">
                                        <div class="btn-icon-container bg-info-dark">
                                            <i class="fas fa-file-alt"></i>
                                        </div>
                                        <span class="btn-text">Create Document</span>
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>

                            <?php if ($task['assigned_to'] == Auth::getUserId()): ?>
                                <button type="button" class="btn btn-outline-primary btn-with-icon" data-bs-toggle="modal" data-bs-target="#linkDocumentModal">
                                    <div class="btn-icon-container">
                                        <i class="fas fa-link"></i>
                                    </div>
                                    <span class="btn-text">Link Existing Document</span>
                                </button>
                            <?php endif; ?>
                        <?php endif; ?>

                        <!-- Request Revisions Button -->
                        <?php if ($task['assigned_by'] == Auth::getUserId() && $task['status'] === 'completed'): ?>
                        <button type="button" class="btn btn-warning btn-with-icon" data-bs-toggle="modal" data-bs-target="#updateStatusModal" data-status="rejected">
                            <div class="btn-icon-container bg-warning-dark">
                                <i class="fas fa-undo"></i>
                            </div>
                            <span class="btn-text">Request Revisions</span>
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Comments Section -->
        <div class="col-md-4">
            <div class="modern-card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0 fw-bold">Communication</h5>
                    <span class="badge rounded-pill bg-light text-dark">
                        <?= count($comments) ?>
                    </span>
                </div>
                <div class="card-body p-3">
                    <div class="comments-container" style="max-height: 400px; overflow-y: auto;">
                        <?php if (empty($comments)): ?>
                            <div class="empty-comments text-center py-4">
                                <p class="text-muted mb-0">No comments yet. Start the conversation!</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($comments as $comment): ?>
                                <?php $isCurrentUser = $comment['user_id'] == Auth::getUserId(); ?>
                                <div class="comment-item mb-3 <?= $isCurrentUser ? 'comment-mine' : 'comment-other' ?>">
                                    <div class="comment-header d-flex justify-content-between align-items-center mb-2">
                                        <span class="comment-username fw-medium"><?= htmlspecialchars($comment['first_name'] . ' ' . $comment['last_name']) ?></span>
                                        <span class="comment-time text-muted small"><?= date('M d, Y H:i', strtotime($comment['created_at'])) ?></span>
                                    </div>
                                    <div class="comment-body p-3 rounded">
                                        <?= nl2br(htmlspecialchars($comment['comment'])) ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <!-- Comment Form -->
                    <form action="/Document_Management_System/tasks/add-comment.php" method="post" class="comment-form mt-3" id="comment-form">
                        <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                        <div class="form-group mb-2">
                            <textarea class="form-control" name="comment" rows="3" placeholder="Add a comment..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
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

<style>
/* Modern card styling */
.modern-card {
    border-radius: 0.5rem;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    background-color: #fff;
    border: 1px solid rgba(0, 0, 0, 0.125);
    overflow: hidden;
    margin-bottom: 1.5rem;
}

.modern-card .card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid rgba(0, 0, 0, 0.125);
    padding: 1rem;
}

/* Field item styling */
.field-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.field-icon {
    width: 36px;
    height: 36px;
    background-color: #f8f9fa;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    color: #6c757d;
    flex-shrink: 0;
}

.field-content {
    flex-grow: 1;
}

.field-label {
    font-size: 0.875rem;
    color: #6c757d;
    margin-bottom: 0.25rem;
}

.field-value {
    font-weight: 500;
}

/* Section title styling */
.section-title {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 0.75rem;
    color: #495057;
    display: flex;
    align-items: center;
}

/* Document link card styling */
.document-link-card {
    display: flex;
    background-color: #f8f9fa;
    border-radius: 0.5rem;
    padding: 1rem;
    margin-bottom: 1rem;
}

.document-link-icon {
    width: 48px;
    height: 48px;
    background-color: #e9ecef;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    color: #6c757d;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.document-link-content {
    flex-grow: 1;
}

.document-link-title {
    font-size: 0.875rem;
    color: #6c757d;
    margin-bottom: 0.5rem;
}

.document-link-details {
    margin-bottom: 0.5rem;
}

.document-link {
    text-decoration: none;
    color: #495057;
    font-weight: 500;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
}

.document-number {
    font-weight: 600;
    margin-right: 0.5rem;
}

.document-title {
    color: #6c757d;
}

/* Action buttons styling */
.action-buttons-container {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    margin-top: 1.5rem;
}

.btn-with-icon {
    display: flex;
    align-items: center;
    padding: 0;
    overflow: hidden;
    border-radius: 0.375rem;
}

.btn-icon-container {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
}

.bg-primary-dark {
    background-color: rgba(0, 0, 0, 0.15);
}

.bg-success-dark {
    background-color: rgba(0, 0, 0, 0.15);
}

.bg-info-dark {
    background-color: rgba(0, 0, 0, 0.15);
}

.bg-warning-dark {
    background-color: rgba(0, 0, 0, 0.15);
}

.btn-text {
    padding: 0.375rem 0.75rem;
}

/* Equal height columns */
.equal-height-row {
    display: flex;
    flex-wrap: wrap;
}

.equal-height-row > [class*='col-'] {
    display: flex;
    flex-direction: column;
}

.equal-height-row .modern-card {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.equal-height-row .card-body {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.equal-height-row .comments-container {
    flex: 1;
    overflow-y: auto;
}

/* Communication styling */
.comment-item {
    margin-bottom: 1rem;
}

.comment-mine .comment-body {
    background-color: #e3f2fd;
    border-radius: 0.5rem;
    border-top-right-radius: 0;
}

.comment-other .comment-body {
    background-color: #f8f9fa;
    border-radius: 0.5rem;
    border-top-left-radius: 0;
    border-left: 3px solid #007bff;
}

.comment-username {
    font-weight: 500;
}

.comment-time {
    font-size: 0.75rem;
}

.empty-comments {
    padding: 2rem 1rem;
    text-align: center;
    color: #6c757d;
}

.comment-form textarea {
    border-radius: 0.5rem;
    resize: none;
    border: 1px solid #ced4da;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.comment-form textarea:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}
</style>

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
                const commentText = this.querySelector('textarea').value;
                
                if (!commentText.trim()) {
                    return; // Don't submit empty comments
                }
                
                // Immediately add the new comment to the UI
                const commentsContainer = document.querySelector('.comments-container');
                const currentUserId = <?= Auth::getUserId() ?>;
                const currentUserName = '<?= htmlspecialchars(Auth::getUser()['first_name'] . ' ' . Auth::getUser()['last_name']) ?>';
                
                // Remove empty state if it exists
                const emptyState = commentsContainer.querySelector('.text-center.text-muted.py-3');
                if (emptyState) {
                    emptyState.remove();
                }
                
                // Create and append the new comment element
                const now = new Date();
                const formattedDate = `${now.getDate()} ${['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'][now.getMonth()]}, ${now.getFullYear()} ${now.getHours()}:${String(now.getMinutes()).padStart(2, '0')}`;
                
                const newCommentHtml = `
                    <div class="comment-item mb-3 comment-mine">
                        <div class="comment-header d-flex justify-content-between align-items-center mb-2">
                            <span class="comment-username fw-medium">${currentUserName}</span>
                            <span class="comment-time text-muted small">${formattedDate}</span>
                        </div>
                        <div class="comment-body p-3 rounded">
                            ${commentText.replace(/\n/g, '<br>')}
                        </div>
                    </div>
                `;
                
                commentsContainer.insertAdjacentHTML('beforeend', newCommentHtml);
                
                // Scroll to the new comment
                commentsContainer.scrollTop = commentsContainer.scrollHeight;
                
                // Clear the comment textarea
                this.querySelector('textarea').value = '';
                
                // Send the comment to the server in the background
                fetch('/Document_Management_System/tasks/add-comment.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        console.error('Error saving comment:', data.message);
                        // Optionally show an error message to the user
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Optionally show an error message to the user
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

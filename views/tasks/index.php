<?php
// Tasks Index View
$pageTitle = 'Document Tasks';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
        <div>
            <h1 class="h2 mb-0 d-flex align-items-center">
                <span class="badge bg-primary rounded-pill me-2"><i class="fas fa-tasks"></i></span>
                Document Tasks
            </h1>
        </div>
        <?php if (Auth::isManager() || Auth::isAdmin()): ?>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTaskModal">
                <i class="fas fa-plus me-2"></i>Create New Task
            </button>
        </div>
        <?php endif; ?>
    </div>

    <!-- Task Tabs -->
    <ul class="nav nav-tabs nav-tabs-modern mb-4" id="taskTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="assigned-to-me-tab" data-bs-toggle="tab" data-bs-target="#assigned-to-me" type="button" role="tab" aria-controls="assigned-to-me" aria-selected="true">
                <i class="fas fa-inbox me-2"></i>Assigned to Me 
                <span class="badge rounded-pill bg-primary ms-2"><?= count($tasksAssignedToMe) ?></span>
            </button>
        </li>
        <?php if (Auth::isManager() || Auth::isAdmin()): ?>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="assigned-by-me-tab" data-bs-toggle="tab" data-bs-target="#assigned-by-me" type="button" role="tab" aria-controls="assigned-by-me" aria-selected="false">
                <i class="fas fa-paper-plane me-2"></i>Assigned by Me 
                <span class="badge rounded-pill bg-secondary ms-2"><?= count($tasksAssignedByMe) ?></span>
            </button>
        </li>
        <?php endif; ?>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="taskTabsContent">
        <!-- Tasks Assigned to Me -->
        <div class="tab-pane fade show active" id="assigned-to-me" role="tabpanel" aria-labelledby="assigned-to-me-tab">
            <?php if (empty($tasksAssignedToMe)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="empty-state-content">
                        <h6>No Tasks Assigned</h6>
                        <p>You don't have any tasks assigned to you at the moment.</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="modern-card mb-4">
                    <div class="table-responsive">
                        <table class="modern-table">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-hashtag me-1"></i> ID</th>
                                    <th><i class="fas fa-tasks me-1"></i> Title</th>
                                    <th><i class="fas fa-user me-1"></i> Assigned By</th>
                                    <th><i class="fas fa-file-alt me-1"></i> Document Type</th>
                                    <th><i class="fas fa-calendar-alt me-1"></i> Due Date</th>
                                    <th><i class="fas fa-info-circle me-1"></i> Status</th>
                                    <th><i class="fas fa-cog me-1"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tasksAssignedToMe as $task): ?>
                                    <?php
                                    // Calculate if task is overdue
                                    $dueDate = new DateTime($task['due_date']);
                                    $today = new DateTime();
                                    $isOverdue = ($task['status'] !== 'completed' && $task['status'] !== 'cancelled' && $dueDate < $today);
                                    
                                    // Determine row class based on status and due date
                                    $rowClass = $isOverdue ? 'table-danger' : '';
                                    ?>
                                    <tr class="<?= $rowClass ?>">
                                        <td><?= $task['id'] ?></td>
                                        <td>
                                            <a href="/Document_Management_System/tasks/view.php?id=<?= $task['id'] ?>" class="text-decoration-none fw-medium">
                                                <?= htmlspecialchars($task['title']) ?>
                                            </a>
                                            <?php if ($isOverdue): ?>
                                                <span class="badge rounded-pill bg-danger ms-2">Overdue</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="badge rounded-pill bg-light text-dark me-2">
                                                    <i class="fas fa-user"></i>
                                                </span>
                                                <?= htmlspecialchars($task['creator_first_name'] . ' ' . $task['creator_last_name']) ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if ($task['document_type_name']): ?>
                                                <span class="badge bg-info text-dark">
                                                    <?= htmlspecialchars($task['document_type_name']) ?>
                                                </span>
                                            <?php else: ?>
                                                <em class="text-muted">N/A</em>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="badge rounded-pill <?= $isOverdue ? 'bg-danger' : 'bg-light text-dark' ?> me-2">
                                                    <i class="fas fa-calendar-alt"></i>
                                                </span>
                                                <?= date('M d, Y', strtotime($task['due_date'])) ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php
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
                                                case 'cancelled':
                                                    $statusClass = 'bg-danger';
                                                    $statusIcon = 'fa-times-circle';
                                                    break;
                                                default:
                                                    $statusClass = 'bg-secondary';
                                                    $statusIcon = 'fa-question-circle';
                                            }
                                            ?>
                                            <span class="badge rounded-pill <?= $statusClass ?>">
                                                <i class="fas <?= $statusIcon ?> me-1"></i>
                                                <?= ucfirst(str_replace('_', ' ', $task['status'])) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="/Document_Management_System/tasks/view.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-outline-primary" title="View Task">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <?php if ($task['status'] === 'pending' || $task['status'] === 'in_progress'): ?>
                                                <a href="/Document_Management_System/tasks/update_status.php?id=<?= $task['id'] ?>&status=completed" class="btn btn-sm btn-outline-success" title="Mark as Completed">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if (Auth::isManager() || Auth::isAdmin()): ?>
        <!-- Tasks Assigned by Me -->
        <div class="tab-pane fade" id="assigned-by-me" role="tabpanel" aria-labelledby="assigned-by-me-tab">
            <?php if (empty($tasksAssignedByMe)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-paper-plane"></i>
                    </div>
                    <div class="empty-state-content">
                        <h6>No Tasks Assigned</h6>
                        <p>You haven't assigned any tasks to others yet.</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="modern-card mb-4">
                    <div class="table-responsive">
                        <table class="modern-table">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-hashtag me-1"></i> ID</th>
                                    <th><i class="fas fa-tasks me-1"></i> Title</th>
                                    <th><i class="fas fa-user me-1"></i> Assigned To</th>
                                    <th><i class="fas fa-file-alt me-1"></i> Document Type</th>
                                    <th><i class="fas fa-calendar-alt me-1"></i> Due Date</th>
                                    <th><i class="fas fa-info-circle me-1"></i> Status</th>
                                    <th><i class="fas fa-cog me-1"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tasksAssignedByMe as $task): ?>
                                    <?php
                                    // Calculate if task is overdue
                                    $dueDate = new DateTime($task['due_date']);
                                    $today = new DateTime();
                                    $isOverdue = ($task['status'] !== 'completed' && $task['status'] !== 'cancelled' && $dueDate < $today);
                                    
                                    // Determine row class based on status and due date
                                    $rowClass = $isOverdue ? 'table-danger' : '';
                                    ?>
                                    <tr class="<?= $rowClass ?>">
                                        <td><?= $task['id'] ?></td>
                                        <td>
                                            <a href="/Document_Management_System/tasks/view.php?id=<?= $task['id'] ?>" class="text-decoration-none fw-medium">
                                                <?= htmlspecialchars($task['title']) ?>
                                            </a>
                                            <?php if ($isOverdue): ?>
                                                <span class="badge rounded-pill bg-danger ms-2">Overdue</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="badge rounded-pill bg-light text-dark me-2">
                                                    <i class="fas fa-user"></i>
                                                </span>
                                                <?= htmlspecialchars($task['assignee_first_name'] . ' ' . $task['assignee_last_name']) ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if ($task['document_type_name']): ?>
                                                <span class="badge bg-info text-dark">
                                                    <?= htmlspecialchars($task['document_type_name']) ?>
                                                </span>
                                            <?php else: ?>
                                                <em class="text-muted">N/A</em>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="badge rounded-pill <?= $isOverdue ? 'bg-danger' : 'bg-light text-dark' ?> me-2">
                                                    <i class="fas fa-calendar-alt"></i>
                                                </span>
                                                <?= date('M d, Y', strtotime($task['due_date'])) ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php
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
                                                case 'cancelled':
                                                    $statusClass = 'bg-danger';
                                                    $statusIcon = 'fa-times-circle';
                                                    break;
                                                default:
                                                    $statusClass = 'bg-secondary';
                                                    $statusIcon = 'fa-question-circle';
                                            }
                                            ?>
                                            <span class="badge rounded-pill <?= $statusClass ?>">
                                                <i class="fas <?= $statusIcon ?> me-1"></i>
                                                <?= ucfirst(str_replace('_', ' ', $task['status'])) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="/Document_Management_System/tasks/view.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-outline-primary" title="View Task">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="/Document_Management_System/tasks/edit.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Edit Task">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    <?php if (Auth::isManager() || Auth::isAdmin()): ?>
    <!-- Create Task Modal -->
    <div class="modal fade" id="createTaskModal" tabindex="-1" aria-labelledby="createTaskModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="/Document_Management_System/tasks/create.php" method="post">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="createTaskModalLabel">
                            <i class="fas fa-plus-circle me-2"></i>Create New Task
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="form-field">
                                    <div class="form-field-icon">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="form-field-content">
                                        <label for="assigned_to" class="form-label">Assign To</label>
                                        <select class="form-select" id="assigned_to" name="assigned_to" required>
                                            <option value="">Select User</option>
                                            <?php foreach ($users as $user): ?>
                                                <option value="<?= $user['id'] ?>"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="form-field">
                                    <div class="form-field-icon">
                                        <i class="fas fa-heading"></i>
                                    </div>
                                    <div class="form-field-content">
                                        <label for="title" class="form-label">Task Title</label>
                                        <input type="text" class="form-control" id="title" name="title" required placeholder="Enter task title">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="form-field">
                                    <div class="form-field-icon">
                                        <i class="fas fa-align-left"></i>
                                    </div>
                                    <div class="form-field-content">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Enter task description"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="form-field">
                                    <div class="form-field-icon">
                                        <i class="fas fa-file-alt"></i>
                                    </div>
                                    <div class="form-field-content">
                                        <label for="document_type_id" class="form-label">Document Type</label>
                                        <select class="form-select" id="document_type_id" name="document_type_id">
                                            <option value="">Select Document Type (Optional)</option>
                                            <?php foreach ($documentTypes as $type): ?>
                                                <option value="<?= $type['id'] ?>"><?= htmlspecialchars($type['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="form-field">
                                    <div class="form-field-icon">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <div class="form-field-content">
                                        <label for="due_date" class="form-label">Due Date</label>
                                        <input type="date" class="form-control" id="due_date" name="due_date" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check me-1"></i>Create Task
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
/* Modern empty state styling */
.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 3rem 1rem;
    text-align: center;
    background-color: #f8f9fa;
    border-radius: 0.5rem;
    margin-bottom: 1.5rem;
}

.empty-state-icon {
    font-size: 3rem;
    color: #6c757d;
    margin-bottom: 1rem;
    background-color: #e9ecef;
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.empty-state-content h6 {
    font-size: 1.25rem;
    margin-bottom: 0.5rem;
    font-weight: 600;
}

.empty-state-content p {
    color: #6c757d;
    max-width: 400px;
}

/* Modern table styling */
.modern-card {
    border-radius: 0.5rem;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    background-color: #fff;
    border: 1px solid rgba(0, 0, 0, 0.125);
    overflow: hidden;
}

.modern-table {
    width: 100%;
    margin-bottom: 0;
    color: #212529;
    border-collapse: collapse;
}

.modern-table th {
    padding: 1rem;
    background-color: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.5px;
}

.modern-table td {
    padding: 1rem;
    vertical-align: middle;
    border-bottom: 1px solid #dee2e6;
}

.modern-table tbody tr:last-child td {
    border-bottom: none;
}

.modern-table tbody tr:hover {
    background-color: #f8f9fa;
}

/* Modern form field styling */
.form-field {
    display: flex;
    align-items: flex-start;
    margin-bottom: 0.5rem;
}

.form-field-icon {
    width: 40px;
    height: 40px;
    background-color: #f8f9fa;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    color: #6c757d;
    flex-shrink: 0;
}

.form-field-content {
    flex-grow: 1;
}

.form-field-content .form-label {
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #495057;
}

/* Modern tabs styling */
.nav-tabs-modern {
    border-bottom: 1px solid #dee2e6;
}

.nav-tabs-modern .nav-link {
    margin-bottom: -1px;
    border: 1px solid transparent;
    border-top-left-radius: 0.25rem;
    border-top-right-radius: 0.25rem;
    padding: 0.75rem 1.25rem;
    font-weight: 500;
}

.nav-tabs-modern .nav-link:hover {
    border-color: #e9ecef #e9ecef #dee2e6;
}

.nav-tabs-modern .nav-link.active {
    color: #495057;
    background-color: #fff;
    border-color: #dee2e6 #dee2e6 #fff;
    font-weight: 600;
}
</style>

<script>
    // Set default due date to 7 days from now
    document.addEventListener('DOMContentLoaded', function() {
        const dueDateInput = document.getElementById('due_date');
        if (dueDateInput) {
            const today = new Date();
            const nextWeek = new Date(today);
            nextWeek.setDate(today.getDate() + 7);
            
            const year = nextWeek.getFullYear();
            const month = String(nextWeek.getMonth() + 1).padStart(2, '0');
            const day = String(nextWeek.getDate()).padStart(2, '0');
            
            dueDateInput.value = `${year}-${month}-${day}`;
        }
    });
</script>

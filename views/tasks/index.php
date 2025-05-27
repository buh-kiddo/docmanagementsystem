<?php
// Tasks Index View
$pageTitle = 'Document Tasks';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Document Tasks</h1>
        <?php if (Auth::isManager() || Auth::isAdmin()): ?>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTaskModal">
            <i class="fas fa-plus me-2"></i>Create New Task
        </button>
        <?php endif; ?>
    </div>

    <!-- Task Tabs -->
    <ul class="nav nav-tabs mb-4" id="taskTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="assigned-to-me-tab" data-bs-toggle="tab" data-bs-target="#assigned-to-me" type="button" role="tab" aria-controls="assigned-to-me" aria-selected="true">
                Assigned to Me <span class="badge bg-primary ms-2"><?= count($tasksAssignedToMe) ?></span>
            </button>
        </li>
        <?php if (Auth::isManager() || Auth::isAdmin()): ?>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="assigned-by-me-tab" data-bs-toggle="tab" data-bs-target="#assigned-by-me" type="button" role="tab" aria-controls="assigned-by-me" aria-selected="false">
                Assigned by Me <span class="badge bg-secondary ms-2"><?= count($tasksAssignedByMe) ?></span>
            </button>
        </li>
        <?php endif; ?>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="taskTabsContent">
        <!-- Tasks Assigned to Me -->
        <div class="tab-pane fade show active" id="assigned-to-me" role="tabpanel" aria-labelledby="assigned-to-me-tab">
            <?php if (empty($tasksAssignedToMe)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>No tasks assigned to you.
                </div>
            <?php else: ?>
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Assigned By</th>
                                        <th>Document Type</th>
                                        <th>Due Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($tasksAssignedToMe as $task): ?>
                                        <tr>
                                            <td><?= $task['id'] ?></td>
                                            <td><?= htmlspecialchars($task['title']) ?></td>
                                            <td><?= htmlspecialchars($task['creator_first_name'] . ' ' . $task['creator_last_name']) ?></td>
                                            <td><?= $task['document_type_name'] ? htmlspecialchars($task['document_type_name']) : 'N/A' ?></td>
                                            <td><?= date('d/m/Y', strtotime($task['due_date'])) ?></td>
                                            <td>
                                                <?php
                                                $statusClass = '';
                                                switch ($task['status']) {
                                                    case 'pending':
                                                        $statusClass = 'bg-warning';
                                                        break;
                                                    case 'in_progress':
                                                        $statusClass = 'bg-info';
                                                        break;
                                                    case 'completed':
                                                        $statusClass = 'bg-success';
                                                        break;
                                                    case 'rejected':
                                                        $statusClass = 'bg-danger';
                                                        break;
                                                }
                                                ?>
                                                <span class="badge <?= $statusClass ?>"><?= ucfirst($task['status']) ?></span>
                                            </td>
                                            <td>
                                                <a href="/Document_Management_System/tasks/view.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if (Auth::isManager() || Auth::isAdmin()): ?>
        <!-- Tasks Assigned by Me -->
        <div class="tab-pane fade" id="assigned-by-me" role="tabpanel" aria-labelledby="assigned-by-me-tab">
            <?php if (empty($tasksAssignedByMe)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>You haven't assigned any tasks yet.
                </div>
            <?php else: ?>
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Assigned To</th>
                                        <th>Document Type</th>
                                        <th>Due Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($tasksAssignedByMe as $task): ?>
                                        <tr>
                                            <td><?= $task['id'] ?></td>
                                            <td><?= htmlspecialchars($task['title']) ?></td>
                                            <td><?= htmlspecialchars($task['assignee_first_name'] . ' ' . $task['assignee_last_name']) ?></td>
                                            <td><?= $task['document_type_name'] ? htmlspecialchars($task['document_type_name']) : 'N/A' ?></td>
                                            <td><?= date('d/m/Y', strtotime($task['due_date'])) ?></td>
                                            <td>
                                                <?php
                                                $statusClass = '';
                                                switch ($task['status']) {
                                                    case 'pending':
                                                        $statusClass = 'bg-warning';
                                                        break;
                                                    case 'in_progress':
                                                        $statusClass = 'bg-info';
                                                        break;
                                                    case 'completed':
                                                        $statusClass = 'bg-success';
                                                        break;
                                                    case 'rejected':
                                                        $statusClass = 'bg-danger';
                                                        break;
                                                }
                                                ?>
                                                <span class="badge <?= $statusClass ?>"><?= ucfirst($task['status']) ?></span>
                                            </td>
                                            <td>
                                                <a href="/Document_Management_System/tasks/view.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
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
                    <div class="modal-header">
                        <h5 class="modal-title" id="createTaskModalLabel">Create New Task</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="assigned_to" class="form-label">Assign To</label>
                            <select class="form-select" id="assigned_to" name="assigned_to" required>
                                <option value="">Select User</option>
                                <?php foreach ($users as $user): ?>
                                    <option value="<?= $user['id'] ?>"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="title" class="form-label">Task Title</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="document_type_id" class="form-label">Document Type</label>
                                <select class="form-select" id="document_type_id" name="document_type_id">
                                    <option value="">Select Document Type (Optional)</option>
                                    <?php foreach ($documentTypes as $type): ?>
                                        <option value="<?= $type['id'] ?>"><?= htmlspecialchars($type['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="due_date" class="form-label">Due Date</label>
                                <input type="date" class="form-control" id="due_date" name="due_date" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Task</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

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

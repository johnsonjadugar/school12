<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Students Management</h1>
        <p class="text-muted">Manage student records and information</p>
    </div>
    <a href="/admin/students/create" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add New Student
    </a>
</div>

<!-- Filters and Search -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Search</label>
                <input type="text"
                       class="form-control"
                       id="search"
                       name="search"
                       value="<?php echo htmlspecialchars($search ?? ''); ?>"
                       placeholder="Name, Scholar No, Admission No">
            </div>
            <div class="col-md-3">
                <label for="class_id" class="form-label">Class</label>
                <select class="form-select auto-submit" id="class_id" name="class_id">
                    <option value="">All Classes</option>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?php echo $class['id']; ?>"
                                <?php echo ($class_id == $class['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($class['class_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-outline-primary d-block">
                    <i class="fas fa-search me-1"></i>Filter
                </button>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <a href="?export=csv" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-download me-1"></i>CSV
                    </a>
                    <a href="?export=pdf" class="btn btn-outline-danger btn-sm">
                        <i class="fas fa-file-pdf me-1"></i>PDF
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Students Table -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Students (<?php echo number_format($pagination['total']); ?>)</h5>
    </div>
    <div class="card-body p-0">
        <?php if (!empty($students)): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="studentsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Photo</th>
                            <th>Scholar No</th>
                            <th>Name</th>
                            <th>Class</th>
                            <th>Admission Date</th>
                            <th>Contact</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($student['photo_path'])): ?>
                                        <img src="<?php echo htmlspecialchars($student['photo_path']); ?>"
                                             alt="Photo"
                                             class="rounded-circle"
                                             width="40"
                                             height="40"
                                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiNFNUU3RUIiLz4KPHBhdGggZD0iTTIwIDE4QzIxLjEwNDYgMTggMjIgMTkuMTA0NiAyMiAyMEMyMiA4LjMzMzMgMjAuNjY2NyA3IDIwIDdDMTkuMzMzMyA3IDE4IDguMzMzMyAxOCA5QzE4IDIwIDE5LjEwNDYgMjAgMjAgMjBaTTIwIDI0QzIzLjMxMzcgMjQgMjYgMjEuNjg2MyAyNiAxOEMyNiAxNC4zMTM3IDIzLjMxMzcgMTIgMjAgMTJDMTYuNjg2MyAxMiAxNCAxNC4zMTM3IDE0IDE4QzE0IDIxLjY4NjMgMTYuNjg2MyAyNCAyMCAyNFoiIGZpbGw9IiM5Q0EzQUYiLz4KPHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMjAiIGZpbGw9IiNFNUU3RUIiLz4KPHBhdGggZD0iTTIwIDE4QzIxLjEwNDYgMTggMjIgMTkuMTA0NiAyMiAyMEMyMiA4LjMzMzMgMjAuNjY2NyA3IDIwIDdDMTkuMzMzMyA3IDE4IDguMzMzMyAxOCA5QzE4IDIwIDE5LjEwNDYgMjAgMjAgMjBaTTIwIDI0QzIzLjMxMzcgMjQgMjYgMjEuNjg2MyAyNiAxOEMyNiAxNC4zMTM3IDIzLjMxMzcgMTIgMjAgMTJDMTYuNjg2MyAxMiAxNCAxNC4zMTM3IDE0IDE4QzE0IDIxLjY4NjMgMTYuLjg2MyAyNCAyMCAyNFoiIGZpbGw9IiM5Q0EzQUYiLz4KPC9zdmc+Cg=='">
                                    <?php else: ?>
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="fas fa-user text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($student['scholar_number']); ?></td>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></div>
                                    <small class="text-muted">Adm: <?php echo htmlspecialchars($student['admission_number']); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($student['class_name'] . ' - ' . $student['section_name']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($student['admission_date'])); ?></td>
                                <td>
                                    <?php if (!empty($student['mobile'])): ?>
                                        <i class="fas fa-phone text-success me-1"></i><?php echo htmlspecialchars($student['mobile']); ?>
                                    <?php else: ?>
                                        <span class="text-muted">Not provided</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $student['is_active'] ? 'success' : 'secondary'; ?>">
                                        <?php echo $student['is_active'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="/admin/students/<?php echo $student['id']; ?>"
                                           class="btn btn-sm btn-outline-primary"
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="/admin/students/<?php echo $student['id']; ?>/edit"
                                           class="btn btn-sm btn-outline-warning"
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="/admin/students/<?php echo $student['id']; ?>/delete" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this student? This action cannot be undone.')">
                                            <input type="hidden" name="csrf_token" value="<?php echo $this->security->getCSRFToken(); ?>">
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No Students Found</h5>
                <p class="text-muted">Try adjusting your search criteria or add new students.</p>
                <a href="/admin/students/create" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add First Student
                </a>
            </div>
        <?php endif; ?>
    </div>

    <?php if (!empty($students) && $pagination['total_pages'] > 1): ?>
        <div class="card-footer">
            <nav aria-label="Students pagination">
                <ul class="pagination justify-content-center mb-0">
                    <?php if ($pagination['current_page'] > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $pagination['current_page'] - 1; ?>&search=<?php echo urlencode($search); ?>&class_id=<?php echo $class_id; ?>">
                                Previous
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php for ($i = max(1, $pagination['current_page'] - 2); $i <= min($pagination['total_pages'], $pagination['current_page'] + 2); $i++): ?>
                        <li class="page-item <?php echo $i === $pagination['current_page'] ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&class_id=<?php echo $class_id; ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $pagination['current_page'] + 1; ?>&search=<?php echo urlencode($search); ?>&class_id=<?php echo $class_id; ?>">
                                Next
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    <?php endif; ?>
</div>

<script>
// Initialize DataTable for better UX
$(document).ready(function() {
    $('#studentsTable').DataTable({
        "pageLength": 25,
        "responsive": true,
        "order": [[2, "asc"]], // Sort by name
        "columnDefs": [
            { "orderable": false, "targets": [0, 7] } // Don't sort photo and actions columns
        ],
        "language": {
            "search": "Quick search:",
            "lengthMenu": "Show _MENU_ students per page",
            "info": "Showing _START_ to _END_ of _TOTAL_ students",
            "infoEmpty": "No students found",
            "infoFiltered": "(filtered from _MAX_ total students)"
        }
    });
});
</script>
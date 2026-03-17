<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="section-title mb-1">Students</h2>
        <p class="list-summary mb-0">Track student records with filters, pagination, and soft-delete aware management.</p>
    </div>
    <div class="d-flex gap-2">
        <?php if (has_permission('students.export')): ?>
            <a href="<?= e(url('students_export', $filters)) ?>" class="btn btn-outline-secondary">
                <i class="bi bi-download me-2"></i>Export CSV
            </a>
        <?php endif; ?>
        <?php if (has_permission('students.create')): ?>
            <a href="<?= e(url('student_create')) ?>" class="btn btn-primary">
                <i class="bi bi-person-plus me-2"></i>Add Student
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="module-card mb-4">
    <div class="card-body p-4">
        <form method="get" action="index.php" class="row g-3 align-items-end">
            <input type="hidden" name="route" value="students">
            <div class="col-md-4">
                <label for="search" class="form-label">Search</label>
                <input type="text" id="search" name="search" class="form-control" value="<?= e($filters['search']) ?>" placeholder="Name, roll number, or department">
            </div>
            <div class="col-md-3">
                <label for="department_id" class="form-label">Department</label>
                <select id="department_id" name="department_id" class="form-select">
                    <option value="">All departments</option>
                    <?php foreach ($departments as $department): ?>
                        <option value="<?= e((string) $department['id']) ?>" <?= selected($filters['department_id'], (string) $department['id']) ?>><?= e($department['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="class_id" class="form-label">Class</label>
                <select id="class_id" name="class_id" class="form-select">
                    <option value="">All classes</option>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?= e((string) $class['id']) ?>" <?= selected($filters['class_id'], (string) $class['id']) ?>><?= e($class['department_name'] . ' - ' . $class['name'] . ' (Sem ' . $class['semester_number'] . ' ' . $class['section'] . ')') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">All statuses</option>
                    <option value="active" <?= selected($filters['status'], 'active') ?>>Active</option>
                    <option value="inactive" <?= selected($filters['status'], 'inactive') ?>>Inactive</option>
                    <option value="graduated" <?= selected($filters['status'], 'graduated') ?>>Graduated</option>
                    <option value="suspended" <?= selected($filters['status'], 'suspended') ?>>Suspended</option>
                </select>
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary">Apply Filters</button>
                <a href="<?= e(url('students')) ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="module-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                <tr>
                    <th>Roll Number</th>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Class</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php if (!empty($students)): ?>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?= e($student['roll_number']) ?></td>
                            <td>
                                <div class="fw-semibold"><?= e($student['first_name'] . ' ' . $student['last_name']) ?></div>
                                <div class="small text-muted"><?= e(format_date($student['admission_date'])) ?></div>
                            </td>
                            <td><?= e($student['department_name']) ?></td>
                            <td><?= e($student['class_name']) ?> (Sem <?= e((string) $student['semester_number']) ?> <?= e($student['section']) ?>)</td>
                            <td><?= e($student['email']) ?></td>
                            <td><?= status_badge($student['status']) ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="<?= e(url('student_view', ['id' => $student['id']])) ?>" class="btn btn-sm btn-outline-secondary">View</a>
                                    <?php if (has_permission('students.edit')): ?>
                                        <a href="<?= e(url('student_edit', ['id' => $student['id']])) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <?php endif; ?>
                                    <?php if (has_permission('students.delete')): ?>
                                        <form method="post" action="<?= e(url('student_delete')) ?>" class="d-inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= e((string) $student['id']) ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm="Soft delete this student record?">Delete</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">No students match the current filters.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
    <div class="list-summary">Showing page <?= e((string) $page) ?> of <?= e((string) $totalPages) ?> • <?= e((string) $totalRows) ?> total records</div>
    <?php if ($totalPages > 1): ?>
        <nav aria-label="Student pagination">
            <ul class="pagination mb-0">
                <?php foreach (paginate_links($page, $totalPages) as $link): ?>
                    <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
                        <a class="page-link" href="<?= e($link['url']) ?>"><?= e($link['label']) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>

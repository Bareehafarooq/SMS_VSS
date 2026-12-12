<?php
$statusLabels = [
    'active' => ['label' => 'Active', 'icon' => 'bi-check-circle'],
    'inactive' => ['label' => 'Inactive', 'icon' => 'bi-pause-circle'],
    'graduated' => ['label' => 'Graduated', 'icon' => 'bi-mortarboard'],
    'suspended' => ['label' => 'Suspended', 'icon' => 'bi-exclamation-triangle'],
];
$allStatusTotal = array_sum($statusCounts);
$hasFilters = $filters['search'] !== '' || $filters['department_id'] !== '' || $filters['class_id'] !== '' || $filters['status'] !== '';
$exportParams = array_merge($filters, ['sort' => $sort, 'dir' => $direction]);
?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="section-title mb-1">Students</h2>
        <p class="list-summary mb-0">Search, filter and sort student records. Click a column heading to change the order.</p>
    </div>
    <div class="d-flex gap-2">
        <?php if (has_permission('students.export')): ?>
            <a href="<?= e(url('students_export', $exportParams)) ?>" class="btn btn-outline-secondary" title="Download the current filtered list as CSV">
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

<div class="status-chips d-flex flex-wrap gap-2 mb-3" role="group" aria-label="Filter by status">
    <a href="<?= e(current_url(['status' => null, 'page' => null])) ?>" class="status-chip <?= $filters['status'] === '' ? 'active' : '' ?>">
        <i class="bi bi-people"></i> All <span class="chip-count"><?= e((string) $allStatusTotal) ?></span>
    </a>
    <?php foreach ($statusLabels as $statusKey => $statusInfo): ?>
        <a href="<?= e(current_url(['status' => $statusKey, 'page' => null])) ?>" class="status-chip status-chip-<?= e($statusKey) ?> <?= $filters['status'] === $statusKey ? 'active' : '' ?>">
            <i class="bi <?= e($statusInfo['icon']) ?>"></i> <?= e($statusInfo['label']) ?> <span class="chip-count"><?= e((string) ($statusCounts[$statusKey] ?? 0)) ?></span>
        </a>
    <?php endforeach; ?>
</div>

<div class="module-card mb-4">
    <div class="card-body p-4">
        <form method="get" action="index.php" class="row g-3 align-items-end">
            <input type="hidden" name="route" value="students">
            <input type="hidden" name="sort" value="<?= e($sort) ?>">
            <input type="hidden" name="dir" value="<?= e($direction) ?>">
            <div class="col-md-4">
                <label for="search" class="form-label">Search</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" id="search" name="search" class="form-control" value="<?= e($filters['search']) ?>" placeholder="Name, roll number, email or department">
                </div>
            </div>
            <div class="col-md-3">
                <label for="department_id" class="form-label">Department</label>
                <select id="department_id" name="department_id" class="form-select" data-class-filter="class_id">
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
                        <option value="<?= e((string) $class['id']) ?>" data-department="<?= e((string) $class['department_id']) ?>" <?= selected($filters['class_id'], (string) $class['id']) ?>><?= e($class['department_name'] . ' - ' . $class['name'] . ' (Sem ' . $class['semester_number'] . ' ' . $class['section'] . ')') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">All statuses</option>
                    <?php foreach ($statusLabels as $statusKey => $statusInfo): ?>
                        <option value="<?= e($statusKey) ?>" <?= selected($filters['status'], $statusKey) ?>><?= e($statusInfo['label']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary"><i class="bi bi-funnel me-1"></i>Apply Filters</button>
                <a href="<?= e(url('students')) ?>" class="btn btn-outline-secondary"><i class="bi bi-x-circle me-1"></i>Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="module-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 students-table">
                <thead>
                <tr>
                    <th><?= sort_header('roll_number', 'Roll Number', $sort, $direction) ?></th>
                    <th><?= sort_header('name', 'Student', $sort, $direction) ?></th>
                    <th><?= sort_header('department', 'Department / Class', $sort, $direction) ?></th>
                    <th><?= sort_header('admission_date', 'Admitted', $sort, $direction) ?></th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php if (!empty($students)): ?>
                    <?php foreach ($students as $student): ?>
                        <?php $fullName = $student['first_name'] . ' ' . $student['last_name']; ?>
                        <tr>
                            <td class="fw-semibold text-nowrap"><?= e($student['roll_number']) ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="avatar-circle <?= e(avatar_class($student['roll_number'])) ?>" aria-hidden="true"><?= e(initials($student['first_name'], $student['last_name'])) ?></span>
                                    <div>
                                        <a href="<?= e(url('student_view', ['id' => $student['id']])) ?>" class="fw-semibold text-decoration-none text-reset"><?= e($fullName) ?></a>
                                        <?php if (!empty($student['email'])): ?>
                                            <div class="small"><a href="mailto:<?= e($student['email']) ?>" class="text-muted text-decoration-none"><?= e($student['email']) ?></a></div>
                                        <?php else: ?>
                                            <div class="small text-muted">No email on record</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div><?= e($student['department_name']) ?></div>
                                <div class="small text-muted"><?= e($student['class_name']) ?> (Sem <?= e((string) $student['semester_number']) ?> <?= e($student['section']) ?>)</div>
                            </td>
                            <td class="text-nowrap"><?= e(format_date($student['admission_date'])) ?></td>
                            <td><?= status_badge($student['status']) ?></td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?= e(url('student_view', ['id' => $student['id']])) ?>" class="btn btn-sm btn-outline-secondary" title="View profile"><i class="bi bi-eye me-1"></i>View</a>
                                    <?php if (has_permission('students.edit')): ?>
                                        <a href="<?= e(url('student_edit', ['id' => $student['id']])) ?>" class="btn btn-sm btn-outline-primary" title="Edit student"><i class="bi bi-pencil me-1"></i>Edit</a>
                                    <?php endif; ?>
                                    <?php if (has_permission('students.delete')): ?>
                                        <form method="post" action="<?= e(url('student_delete')) ?>" class="d-inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= e((string) $student['id']) ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove from active list" data-confirm="<?= e('Remove ' . $fullName . ' (' . $student['roll_number'] . ') from the active student list? The record is kept in the database (soft delete).') ?>"><i class="bi bi-trash me-1"></i>Delete</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-person-x fs-2 d-block mb-2"></i>
                            <?php if ($hasFilters): ?>
                                No students match the current filters.
                                <div class="mt-2"><a href="<?= e(url('students')) ?>" class="btn btn-sm btn-outline-secondary">Clear filters</a></div>
                            <?php else: ?>
                                No student records yet.
                                <?php if (has_permission('students.create')): ?>
                                    <div class="mt-2"><a href="<?= e(url('student_create')) ?>" class="btn btn-sm btn-primary">Add the first student</a></div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
    <div class="list-summary"><?= e(showing_range($page, $perPage, $totalRows)) ?> • Page <?= e((string) $page) ?> of <?= e((string) $totalPages) ?></div>
    <?php if ($totalPages > 1): ?>
        <nav aria-label="Student pagination">
            <ul class="pagination mb-0">
                <?php foreach (paginate_window($page, $totalPages) as $link): ?>
                    <li class="page-item <?= $link['active'] ? 'active' : '' ?> <?= $link['disabled'] ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= e($link['url']) ?>" <?= $link['active'] ? 'aria-current="page"' : '' ?>><?= e($link['label']) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>

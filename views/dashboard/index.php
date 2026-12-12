<?php
$hour = (int) date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
$displayName = trim((string) ($currentUser['full_name'] ?? ''));

$statusMeta = [
    'active' => ['label' => 'Active', 'class' => 'bg-success'],
    'inactive' => ['label' => 'Inactive', 'class' => 'bg-secondary'],
    'graduated' => ['label' => 'Graduated', 'class' => 'bg-primary'],
    'suspended' => ['label' => 'Suspended', 'class' => 'bg-warning'],
];

$quickActions = array_filter([
    ['label' => 'Add Student', 'icon' => 'bi-person-plus', 'route' => 'student_create', 'permission' => 'students.create'],
    ['label' => 'Student List', 'icon' => 'bi-people', 'route' => 'students', 'permission' => 'students.view'],
    ['label' => 'Enrollments', 'icon' => 'bi-journal-plus', 'route' => 'enrollments', 'permission' => 'enrollments.manage'],
    ['label' => 'Enter Marks', 'icon' => 'bi-pencil-square', 'route' => 'marks', 'permission' => 'marks.manage'],
    ['label' => 'Export CSV', 'icon' => 'bi-download', 'route' => 'students_export', 'permission' => 'students.export'],
    ['label' => 'Reports', 'icon' => 'bi-bar-chart', 'route' => 'reports', 'permission' => 'reports.view'],
], static fn (array $action): bool => has_permission($action['permission']));
?>
<div class="welcome-banner module-card mb-4">
    <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2 class="h4 fw-bold mb-1"><?= e($greeting) ?><?= $displayName !== '' ? ', ' . e($displayName) : '' ?></h2>
            <p class="mb-0 text-muted">
                <i class="bi bi-calendar3 me-1"></i><?= e(date('l, d F Y')) ?>
                <span class="mx-2">•</span>
                Signed in as <span class="badge bg-light text-dark border"><?= e(ucfirst((string) ($currentUser['role_slug'] ?? 'user'))) ?></span>
            </p>
        </div>
        <?php if (!empty($quickActions)): ?>
            <div class="d-flex flex-wrap gap-2">
                <?php foreach (array_slice($quickActions, 0, 3) as $action): ?>
                    <a href="<?= e(url($action['route'])) ?>" class="btn btn-sm btn-outline-primary"><i class="bi <?= e($action['icon']) ?> me-1"></i><?= e($action['label']) ?></a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="row g-4 mb-4">
    <?php foreach ($stats as $stat): ?>
        <?php $statLink = !empty($stat['route']) && (empty($stat['permission']) || has_permission($stat['permission'])) ? url($stat['route']) : null; ?>
        <div class="col-md-6 col-xl-4">
            <?php if ($statLink): ?><a href="<?= e($statLink) ?>" class="stats-card-link" title="Open <?= e($stat['label']) ?>"><?php endif; ?>
            <div class="stats-card h-100 p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-uppercase text-muted fw-semibold mb-2"><?= e($stat['label']) ?></div>
                        <div class="display-6 fw-bold mb-0"><?= e((string) $stat['value']) ?></div>
                    </div>
                    <div class="icon-wrap">
                        <i class="bi <?= e($stat['icon']) ?>"></i>
                    </div>
                </div>
                <?php if ($statLink): ?>
                    <div class="small text-primary mt-2 stats-card-more">View details <i class="bi bi-arrow-right"></i></div>
                <?php endif; ?>
            </div>
            <?php if ($statLink): ?></a><?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<?php if (has_role('student')): ?>
    <div class="row g-4">
        <div class="col-xl-4">
            <div class="module-card h-100">
                <div class="card-header card-header-clean p-4">
                    <h2 class="h5 mb-0"><i class="bi bi-person-badge me-2"></i>My Academic Profile</h2>
                </div>
                <div class="card-body p-4">
                    <?php if ($studentProfile): ?>
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="avatar-circle avatar-lg <?= e(avatar_class($studentProfile['roll_number'])) ?>" aria-hidden="true"><?= e(initials($studentProfile['first_name'], $studentProfile['last_name'])) ?></span>
                            <div>
                                <div class="fw-semibold"><?= e($studentProfile['first_name'] . ' ' . $studentProfile['last_name']) ?></div>
                                <div class="small text-muted"><?= e($studentProfile['roll_number']) ?></div>
                            </div>
                        </div>
                        <dl class="row mb-3">
                            <dt class="col-sm-5">Department</dt>
                            <dd class="col-sm-7"><?= e($studentProfile['department_name']) ?></dd>
                            <dt class="col-sm-5">Class</dt>
                            <dd class="col-sm-7"><?= e($studentProfile['class_name']) ?> (Sem <?= e((string) $studentProfile['semester_number']) ?>)</dd>
                            <dt class="col-sm-5">Status</dt>
                            <dd class="col-sm-7"><?= status_badge($studentProfile['status']) ?></dd>
                        </dl>
                        <div class="row g-2 text-center">
                            <div class="col-4">
                                <div class="mini-stat p-2">
                                    <div class="small text-muted">Average</div>
                                    <div class="fw-bold"><?= $studentSummary['average'] !== null ? e(number_format($studentSummary['average'], 1)) . '%' : '-' ?></div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="mini-stat p-2">
                                    <div class="small text-muted">Grade</div>
                                    <div class="fw-bold"><?= e($studentSummary['grade']) ?></div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="mini-stat p-2">
                                    <div class="small text-muted">Pending</div>
                                    <div class="fw-bold"><?= e((string) $studentSummary['pending']) ?></div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="empty-state p-4 text-center text-muted">No student profile is linked to this login.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-xl-8">
            <div class="module-card h-100">
                <div class="card-header card-header-clean p-4">
                    <h2 class="h5 mb-0"><i class="bi bi-award me-2"></i>Latest Marks</h2>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Class</th>
                                <th>Marks</th>
                                <th style="min-width: 140px;">Score</th>
                                <th>Grade</th>
                                <th>Updated</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if (!empty($studentMarks)): ?>
                                <?php foreach ($studentMarks as $row): ?>
                                    <?php $percent = percentage_of($row['marks_obtained'], $row['max_marks']); ?>
                                    <tr>
                                        <td><?= e($row['subject_name']) ?> <div class="small text-muted"><?= e($row['subject_code']) ?></div></td>
                                        <td><?= e($row['class_name']) ?> <div class="small text-muted">Sem <?= e((string) $row['semester_number']) ?></div></td>
                                        <td class="text-nowrap"><?= e($row['marks_obtained'] !== null ? $row['marks_obtained'] . ' / ' . $row['max_marks'] : 'Pending') ?></td>
                                        <td>
                                            <?php if ($percent !== null): ?>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="progress flex-grow-1" style="height: 8px;" role="progressbar" aria-valuenow="<?= e((string) $percent) ?>" aria-valuemin="0" aria-valuemax="100">
                                                        <div class="progress-bar <?= e(progress_class($percent)) ?>" style="width: <?= e((string) min(100, $percent)) ?>%"></div>
                                                    </div>
                                                    <span class="small fw-semibold"><?= e(number_format($percent, 0)) ?>%</span>
                                                </div>
                                            <?php else: ?>
                                                <span class="small text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= e($row['grade'] ?? '-') ?></td>
                                        <td><?= e(format_datetime($row['updated_at'] ?? null)) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center py-4 text-muted">No marks have been published yet.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php elseif (has_role('teacher')): ?>
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="module-card">
                <div class="card-header card-header-clean p-4 d-flex justify-content-between align-items-center">
                    <h2 class="h5 mb-0"><i class="bi bi-journal-bookmark me-2"></i>Assigned Classes and Subjects</h2>
                    <?php if (has_permission('marks.manage')): ?>
                        <a href="<?= e(url('marks')) ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square me-1"></i>Enter Marks</a>
                    <?php endif; ?>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                            <tr>
                                <th>Department</th>
                                <th>Class</th>
                                <th>Subject</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if (!empty($teacherAssignments)): ?>
                                <?php foreach ($teacherAssignments as $assignment): ?>
                                    <tr>
                                        <td><?= e($assignment['department_name']) ?></td>
                                        <td><?= e($assignment['class_name']) ?> - Sem <?= e((string) $assignment['semester_number']) ?> <?= e($assignment['section']) ?></td>
                                        <td><?= e($assignment['subject_name']) ?> <div class="small text-muted"><?= e($assignment['subject_code']) ?></div></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center py-4 text-muted">No assignments available.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="module-card h-100">
                <div class="card-header card-header-clean p-4">
                    <h2 class="h5 mb-0"><i class="bi bi-people me-2"></i>Recent Students in Scope</h2>
                </div>
                <div class="card-body">
                    <?php if (!empty($recentStudents)): ?>
                        <?php foreach ($recentStudents as $student): ?>
                            <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="avatar-circle <?= e(avatar_class($student['roll_number'])) ?>" aria-hidden="true"><?= e(initials($student['first_name'], $student['last_name'])) ?></span>
                                    <div>
                                        <div class="fw-semibold"><?= e($student['first_name'] . ' ' . $student['last_name']) ?></div>
                                        <div class="small text-muted"><?= e($student['roll_number']) ?> • <?= e($student['department_name']) ?></div>
                                    </div>
                                </div>
                                <a href="<?= e(url('student_view', ['id' => $student['id']])) ?>" class="btn btn-sm btn-outline-primary">View</a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state p-4 text-center text-muted">No assigned students found.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <?php if (!empty($insights)): ?>
        <?php
        $statusCounts = $insights['statusCounts'];
        $statusTotal = max(1, array_sum($statusCounts));
        $departmentCounts = $insights['departmentCounts'];
        $departmentMax = max(1, ...array_map(static fn (array $row): int => (int) $row['total_students'], $departmentCounts ?: [['total_students' => 0]]));
        ?>
        <div class="row g-4 mb-4">
            <div class="col-lg-6">
                <div class="module-card h-100">
                    <div class="card-header card-header-clean p-4 d-flex justify-content-between align-items-center">
                        <h2 class="h5 mb-0"><i class="bi bi-pie-chart me-2"></i>Students by Status</h2>
                        <span class="badge bg-light text-dark border"><?= e((string) $insights['newThisMonth']) ?> added this month</span>
                    </div>
                    <div class="card-body p-4">
                        <div class="progress mb-3" style="height: 18px;" aria-label="Students by status">
                            <?php foreach ($statusMeta as $key => $meta): ?>
                                <?php $count = (int) ($statusCounts[$key] ?? 0); ?>
                                <?php if ($count > 0): ?>
                                    <div class="progress-bar <?= e($meta['class']) ?>" style="width: <?= e((string) round($count / $statusTotal * 100, 2)) ?>%" title="<?= e($meta['label'] . ': ' . $count) ?>"></div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                        <div class="row g-2">
                            <?php foreach ($statusMeta as $key => $meta): ?>
                                <?php $count = (int) ($statusCounts[$key] ?? 0); ?>
                                <div class="col-12 col-sm-6">
                                    <a href="<?= e(url('students', ['status' => $key])) ?>" class="status-legend d-flex align-items-center justify-content-between p-2 text-decoration-none text-reset">
                                        <span><span class="legend-dot <?= e($meta['class']) ?>"></span><?= e($meta['label']) ?></span>
                                        <span class="fw-semibold"><?= e((string) $count) ?> <span class="text-muted small">(<?= e((string) round($count / $statusTotal * 100)) ?>%)</span></span>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="module-card h-100">
                    <div class="card-header card-header-clean p-4">
                        <h2 class="h5 mb-0"><i class="bi bi-building me-2"></i>Students per Department</h2>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($departmentCounts)): ?>
                            <?php foreach ($departmentCounts as $row): ?>
                                <?php $total = (int) $row['total_students']; ?>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span class="fw-semibold"><?= e($row['department_name']) ?></span>
                                        <span class="text-muted"><?= e((string) $total) ?> student<?= $total === 1 ? '' : 's' ?></span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-primary" style="width: <?= e((string) round($total / $departmentMax * 100, 2)) ?>%"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-state p-4 text-center text-muted">No departments found.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if (count($quickActions) > 0): ?>
        <div class="module-card mb-4">
            <div class="card-header card-header-clean p-4">
                <h2 class="h5 mb-0"><i class="bi bi-lightning-charge me-2"></i>Quick Actions</h2>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <?php foreach ($quickActions as $action): ?>
                        <div class="col-6 col-md-4 col-xl-2">
                            <a href="<?= e(url($action['route'])) ?>" class="quick-action d-flex flex-column align-items-center justify-content-center text-center p-3 h-100 text-decoration-none">
                                <i class="bi <?= e($action['icon']) ?> fs-3 mb-2"></i>
                                <span class="small fw-semibold"><?= e($action['label']) ?></span>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-12">
            <div class="module-card">
                <div class="card-header card-header-clean p-4 d-flex justify-content-between align-items-center">
                    <h2 class="h5 mb-0"><i class="bi bi-person-plus me-2"></i>Recent Student Additions</h2>
                    <?php if (has_permission('students.view')): ?>
                        <a href="<?= e(url('students')) ?>" class="btn btn-sm btn-primary">View Students</a>
                    <?php endif; ?>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                            <tr>
                                <th>Student</th>
                                <th>Department</th>
                                <th>Class</th>
                                <th>Added</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if (!empty($recentStudents)): ?>
                                <?php foreach ($recentStudents as $student): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="avatar-circle avatar-sm <?= e(avatar_class($student['roll_number'])) ?>" aria-hidden="true"><?= e(initials($student['first_name'], $student['last_name'])) ?></span>
                                                <div>
                                                    <?php if (has_permission('students.view')): ?>
                                                        <a href="<?= e(url('student_view', ['id' => $student['id']])) ?>" class="fw-semibold text-decoration-none text-reset"><?= e($student['first_name'] . ' ' . $student['last_name']) ?></a>
                                                    <?php else: ?>
                                                        <span class="fw-semibold"><?= e($student['first_name'] . ' ' . $student['last_name']) ?></span>
                                                    <?php endif; ?>
                                                    <div class="small text-muted"><?= e($student['roll_number']) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?= e($student['department_name']) ?></td>
                                        <td><?= e($student['class_name']) ?> (Sem <?= e((string) $student['semester_number']) ?>)</td>
                                        <td class="text-nowrap"><?= e(format_datetime($student['created_at'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center py-4 text-muted">No student records available.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

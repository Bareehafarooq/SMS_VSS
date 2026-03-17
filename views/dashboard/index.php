<div class="row g-4 mb-4">
    <?php foreach ($stats as $stat): ?>
        <div class="col-md-6 col-xl-4">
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
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php if (has_role('student')): ?>
    <div class="row g-4">
        <div class="col-xl-4">
            <div class="module-card h-100">
                <div class="card-header card-header-clean p-4">
                    <h2 class="h5 mb-0">My Academic Profile</h2>
                </div>
                <div class="card-body p-4">
                    <?php if ($studentProfile): ?>
                        <dl class="row mb-0">
                            <dt class="col-sm-5">Roll Number</dt>
                            <dd class="col-sm-7"><?= e($studentProfile['roll_number']) ?></dd>
                            <dt class="col-sm-5">Department</dt>
                            <dd class="col-sm-7"><?= e($studentProfile['department_name']) ?></dd>
                            <dt class="col-sm-5">Class</dt>
                            <dd class="col-sm-7"><?= e($studentProfile['class_name']) ?> (Sem <?= e((string) $studentProfile['semester_number']) ?>)</dd>
                            <dt class="col-sm-5">Status</dt>
                            <dd class="col-sm-7"><?= status_badge($studentProfile['status']) ?></dd>
                        </dl>
                    <?php else: ?>
                        <div class="empty-state p-4 text-center text-muted">No student profile is linked to this login.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-xl-8">
            <div class="module-card h-100">
                <div class="card-header card-header-clean p-4">
                    <h2 class="h5 mb-0">Latest Marks</h2>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Class</th>
                                <th>Marks</th>
                                <th>Grade</th>
                                <th>Updated</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if (!empty($studentMarks)): ?>
                                <?php foreach ($studentMarks as $row): ?>
                                    <tr>
                                        <td><?= e($row['subject_name']) ?> <div class="small text-muted"><?= e($row['subject_code']) ?></div></td>
                                        <td><?= e($row['class_name']) ?> <div class="small text-muted">Sem <?= e((string) $row['semester_number']) ?></div></td>
                                        <td><?= e($row['marks_obtained'] !== null ? $row['marks_obtained'] . ' / ' . $row['max_marks'] : 'Pending') ?></td>
                                        <td><?= e($row['grade'] ?? '-') ?></td>
                                        <td><?= e(format_datetime($row['updated_at'] ?? null)) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-4 text-muted">No marks have been published yet.</td></tr>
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
                <div class="card-header card-header-clean p-4">
                    <h2 class="h5 mb-0">Assigned Classes and Subjects</h2>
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
                    <h2 class="h5 mb-0">Recent Students in Scope</h2>
                </div>
                <div class="card-body">
                    <?php if (!empty($recentStudents)): ?>
                        <?php foreach ($recentStudents as $student): ?>
                            <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                                <div>
                                    <div class="fw-semibold"><?= e($student['first_name'] . ' ' . $student['last_name']) ?></div>
                                    <div class="small text-muted"><?= e($student['roll_number']) ?> • <?= e($student['department_name']) ?></div>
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
    <div class="row g-4">
        <div class="col-xl-7">
            <div class="module-card">
                <div class="card-header card-header-clean p-4 d-flex justify-content-between align-items-center">
                    <h2 class="h5 mb-0">Recent Student Additions</h2>
                    <?php if (has_permission('students.view')): ?>
                        <a href="<?= e(url('students')) ?>" class="btn btn-sm btn-primary">View Students</a>
                    <?php endif; ?>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                            <tr>
                                <th>Roll Number</th>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Class</th>
                                <th>Added</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if (!empty($recentStudents)): ?>
                                <?php foreach ($recentStudents as $student): ?>
                                    <tr>
                                        <td><?= e($student['roll_number']) ?></td>
                                        <td><?= e($student['first_name'] . ' ' . $student['last_name']) ?></td>
                                        <td><?= e($student['department_name']) ?></td>
                                        <td><?= e($student['class_name']) ?> (Sem <?= e((string) $student['semester_number']) ?>)</td>
                                        <td><?= e(format_datetime($student['created_at'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-4 text-muted">No student records available.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="module-card h-100">
                <div class="card-header card-header-clean p-4">
                    <h2 class="h5 mb-0">Recent Activity</h2>
                </div>
                <div class="card-body">
                    <?php if (!empty($recentLogs)): ?>
                        <?php foreach ($recentLogs as $log): ?>
                            <div class="border-bottom py-3">
                                <div class="fw-semibold"><?= e(ucwords(str_replace('_', ' ', $log['action']))) ?></div>
                                <div class="small text-muted"><?= e($log['full_name'] ?? 'System') ?> • <?= e(format_datetime($log['created_at'])) ?></div>
                                <div class="small"><?= e($log['entity_type']) ?> #<?= e((string) $log['entity_id']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state p-4 text-center text-muted">No activity logs available.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

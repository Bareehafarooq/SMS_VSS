<div class="row g-4">
    <div class="col-xl-4">
        <div class="module-card h-100">
            <div class="card-header card-header-clean p-4">
                <h2 class="h5 mb-0">Account Profile</h2>
            </div>
            <div class="card-body p-4">
                <dl class="row mb-0">
                    <dt class="col-sm-5">Full Name</dt>
                    <dd class="col-sm-7"><?= e($user['full_name']) ?></dd>
                    <dt class="col-sm-5">Username</dt>
                    <dd class="col-sm-7"><?= e($user['username']) ?></dd>
                    <dt class="col-sm-5">Email</dt>
                    <dd class="col-sm-7"><?= e($user['email']) ?></dd>
                    <dt class="col-sm-5">Role</dt>
                    <dd class="col-sm-7"><?= e($user['role_name']) ?></dd>
                    <dt class="col-sm-5">Status</dt>
                    <dd class="col-sm-7"><?= status_badge($user['status']) ?></dd>
                    <dt class="col-sm-5">Last Login</dt>
                    <dd class="col-sm-7"><?= e(format_datetime($user['last_login_at'])) ?></dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-xl-8">
        <?php if ($studentProfile): ?>
            <div class="module-card mb-4">
                <div class="card-header card-header-clean p-4">
                    <h2 class="h5 mb-0">Linked Student Record</h2>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6"><strong>Roll Number:</strong> <?= e($studentProfile['roll_number']) ?></div>
                        <div class="col-md-6"><strong>Department:</strong> <?= e($studentProfile['department_name']) ?></div>
                        <div class="col-md-6"><strong>Class:</strong> <?= e($studentProfile['class_name']) ?> (Sem <?= e((string) $studentProfile['semester_number']) ?> <?= e($studentProfile['section']) ?>)</div>
                        <div class="col-md-6"><strong>Status:</strong> <?= status_badge($studentProfile['status']) ?></div>
                    </div>
                </div>
            </div>

            <div class="module-card mb-4">
                <div class="card-header card-header-clean p-4">
                    <h2 class="h5 mb-0">My Enrollments</h2>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Status</th>
                                <th>Enrolled At</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($studentEnrollments as $enrollment): ?>
                                <tr>
                                    <td><?= e($enrollment['subject_name']) ?> <div class="small text-muted"><?= e($enrollment['subject_code']) ?></div></td>
                                    <td><?= status_badge($enrollment['status']) ?></td>
                                    <td><?= e(format_datetime($enrollment['enrolled_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="module-card">
                <div class="card-header card-header-clean p-4">
                    <h2 class="h5 mb-0">My Marks</h2>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Marks</th>
                                <th>Grade</th>
                                <th>Teacher</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($studentMarks as $mark): ?>
                                <tr>
                                    <td><?= e($mark['subject_name']) ?></td>
                                    <td><?= e($mark['marks_obtained'] !== null ? $mark['marks_obtained'] . ' / ' . $mark['max_marks'] : 'Pending') ?></td>
                                    <td><?= e($mark['grade'] ?? '-') ?></td>
                                    <td><?= e($mark['teacher_name'] ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php elseif (has_role('teacher')): ?>
            <div class="module-card">
                <div class="card-header card-header-clean p-4">
                    <h2 class="h5 mb-0">My Teaching Assignments</h2>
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
                                        <td><?= e($assignment['class_name']) ?> (Sem <?= e((string) $assignment['semester_number']) ?> <?= e($assignment['section']) ?>)</td>
                                        <td><?= e($assignment['subject_name']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center py-4 text-muted">No teaching assignments found.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="module-card">
                <div class="card-body p-5 text-center text-muted">
                    No linked student profile or teacher assignments are available for this account.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

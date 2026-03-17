<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="section-title mb-1"><?= e($student['first_name'] . ' ' . $student['last_name']) ?></h2>
        <p class="list-summary mb-0"><?= e($student['roll_number']) ?> • <?= e($student['department_name']) ?> • <?= e($student['class_name']) ?> (Sem <?= e((string) $student['semester_number']) ?> <?= e($student['section']) ?>)</p>
    </div>
    <div class="d-flex gap-2">
        <?php if (has_permission('students.edit')): ?>
            <a href="<?= e(url('student_edit', ['id' => $student['id']])) ?>" class="btn btn-primary">Edit Student</a>
        <?php endif; ?>
        <a href="<?= e(url('students')) ?>" class="btn btn-outline-secondary">Back to Students</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="module-card h-100">
            <div class="card-header card-header-clean p-4">
                <h3 class="h5 mb-0">Profile Details</h3>
            </div>
            <div class="card-body p-4">
                <dl class="row mb-0">
                    <dt class="col-sm-5">Status</dt>
                    <dd class="col-sm-7"><?= status_badge($student['status']) ?></dd>
                    <dt class="col-sm-5">DOB</dt>
                    <dd class="col-sm-7"><?= e(format_date($student['date_of_birth'])) ?></dd>
                    <dt class="col-sm-5">Admission</dt>
                    <dd class="col-sm-7"><?= e(format_date($student['admission_date'])) ?></dd>
                    <dt class="col-sm-5">Email</dt>
                    <dd class="col-sm-7"><?= e($student['email']) ?></dd>
                    <dt class="col-sm-5">Phone</dt>
                    <dd class="col-sm-7"><?= e($student['phone']) ?></dd>
                    <dt class="col-sm-5">Address</dt>
                    <dd class="col-sm-7"><?= e($student['address']) ?></dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="module-card mb-4">
            <div class="card-header card-header-clean p-4">
                <h3 class="h5 mb-0">Enrollments</h3>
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
                        <?php if (!empty($enrollments)): ?>
                            <?php foreach ($enrollments as $enrollment): ?>
                                <tr>
                                    <td><?= e($enrollment['subject_name']) ?> <div class="small text-muted"><?= e($enrollment['subject_code']) ?></div></td>
                                    <td><?= status_badge($enrollment['status']) ?></td>
                                    <td><?= e(format_datetime($enrollment['enrolled_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="text-center py-4 text-muted">No enrollments found.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="module-card">
            <div class="card-header card-header-clean p-4">
                <h3 class="h5 mb-0">Marks</h3>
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
                        <?php if (!empty($marks)): ?>
                            <?php foreach ($marks as $mark): ?>
                                <tr>
                                    <td><?= e($mark['subject_name']) ?></td>
                                    <td><?= e($mark['marks_obtained'] !== null ? $mark['marks_obtained'] . ' / ' . $mark['max_marks'] : 'Pending') ?></td>
                                    <td><?= e($mark['grade'] ?? '-') ?></td>
                                    <td><?= e($mark['teacher_name'] ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center py-4 text-muted">No marks available.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

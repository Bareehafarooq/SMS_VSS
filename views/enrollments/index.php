<div class="row g-4">
    <div class="col-xl-4">
        <div class="module-card">
            <div class="card-header card-header-clean p-4">
                <h2 class="h5 mb-0">Create Enrollment</h2>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($errors['general'])): ?>
                    <div class="alert alert-danger"><?= e($errors['general']) ?></div>
                <?php endif; ?>
                <form method="post" action="<?= e(url('enrollment_create')) ?>" class="needs-validation" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="student_id" class="form-label">Student</label>
                        <select id="student_id" name="student_id" class="form-select<?= error_class($errors, 'student_id') ?>" required>
                            <option value="">Select student</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?= e((string) $student['id']) ?>" <?= selected($formData['student_id'], (string) $student['id']) ?>><?= e($student['roll_number'] . ' - ' . $student['first_name'] . ' ' . $student['last_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= error_text($errors, 'student_id') ?>
                    </div>
                    <div class="mb-3">
                        <label for="class_id" class="form-label">Class</label>
                        <select id="class_id" name="class_id" class="form-select<?= error_class($errors, 'class_id') ?>" required>
                            <option value="">Select class</option>
                            <?php foreach ($classes as $class): ?>
                                <option value="<?= e((string) $class['id']) ?>" <?= selected($formData['class_id'], (string) $class['id']) ?>><?= e($class['department_name'] . ' - ' . $class['name'] . ' (Sem ' . $class['semester_number'] . ' ' . $class['section'] . ')') ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= error_text($errors, 'class_id') ?>
                    </div>
                    <div class="mb-3">
                        <label for="subject_id" class="form-label">Subject</label>
                        <select id="subject_id" name="subject_id" class="form-select<?= error_class($errors, 'subject_id') ?>" required>
                            <option value="">Select subject</option>
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?= e((string) $subject['id']) ?>" <?= selected($formData['subject_id'], (string) $subject['id']) ?>><?= e($subject['code'] . ' - ' . $subject['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= error_text($errors, 'subject_id') ?>
                    </div>
                    <div class="mb-4">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select<?= error_class($errors, 'status') ?>" required>
                            <option value="active" <?= selected($formData['status'], 'active') ?>>Active</option>
                            <option value="dropped" <?= selected($formData['status'], 'dropped') ?>>Dropped</option>
                        </select>
                        <?= error_text($errors, 'status') ?>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Save Enrollment</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-xl-8">
        <div class="module-card mb-4">
            <div class="card-body p-4">
                <form method="get" action="index.php" class="row g-3 align-items-end">
                    <input type="hidden" name="route" value="enrollments">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" id="search" name="search" class="form-control" value="<?= e($filters['search']) ?>" placeholder="Student or subject">
                    </div>
                    <div class="col-md-3">
                        <label for="filter_class_id" class="form-label">Class</label>
                        <select id="filter_class_id" name="class_id" class="form-select">
                            <option value="">All classes</option>
                            <?php foreach ($classes as $class): ?>
                                <option value="<?= e((string) $class['id']) ?>" <?= selected($filters['class_id'], (string) $class['id']) ?>><?= e($class['name'] . ' (Sem ' . $class['semester_number'] . ' ' . $class['section'] . ')') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filter_subject_id" class="form-label">Subject</label>
                        <select id="filter_subject_id" name="subject_id" class="form-select">
                            <option value="">All subjects</option>
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?= e((string) $subject['id']) ?>" <?= selected($filters['subject_id'], (string) $subject['id']) ?>><?= e($subject['code']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-outline-primary w-100">Apply</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="module-card">
            <div class="card-header card-header-clean p-4">
                <h2 class="h5 mb-0">Enrollment Records</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                        <tr>
                            <th>Student</th>
                            <th>Class</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Marks</th>
                            <th class="text-end">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($enrollments)): ?>
                            <?php foreach ($enrollments as $row): ?>
                                <tr>
                                    <td><?= e($row['roll_number'] . ' - ' . $row['first_name'] . ' ' . $row['last_name']) ?></td>
                                    <td><?= e($row['class_name']) ?> (Sem <?= e((string) $row['semester_number']) ?> <?= e($row['section']) ?>)</td>
                                    <td><?= e($row['subject_name']) ?> <div class="small text-muted"><?= e($row['subject_code']) ?></div></td>
                                    <td><?= status_badge($row['status']) ?></td>
                                    <td><?= e($row['marks_obtained'] !== null ? $row['marks_obtained'] . ' / ' . $row['max_marks'] : 'Pending') ?></td>
                                    <td class="text-end">
                                        <form method="post" action="<?= e(url('enrollment_delete')) ?>" class="d-inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= e((string) $row['id']) ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm="Delete this enrollment record?">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center py-4 text-muted">No enrollments found.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

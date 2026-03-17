<div class="row g-4">
    <div class="col-xl-4">
        <div class="module-card">
            <div class="card-header card-header-clean p-4">
                <h2 class="h5 mb-0">Assign Teacher</h2>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($errors['general'])): ?>
                    <div class="alert alert-danger"><?= e($errors['general']) ?></div>
                <?php endif; ?>

                <form method="post" class="needs-validation" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="teacher_user_id" class="form-label">Teacher</label>
                        <select id="teacher_user_id" name="teacher_user_id" class="form-select<?= error_class($errors, 'teacher_user_id') ?>" required>
                            <option value="">Select teacher</option>
                            <?php foreach ($teachers as $teacher): ?>
                                <option value="<?= e((string) $teacher['id']) ?>" <?= selected($formData['teacher_user_id'], (string) $teacher['id']) ?>><?= e($teacher['full_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= error_text($errors, 'teacher_user_id') ?>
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
                    <div class="mb-4">
                        <label for="subject_id" class="form-label">Subject</label>
                        <select id="subject_id" name="subject_id" class="form-select<?= error_class($errors, 'subject_id') ?>" required>
                            <option value="">Select subject</option>
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?= e((string) $subject['id']) ?>" <?= selected($formData['subject_id'], (string) $subject['id']) ?>><?= e($subject['code'] . ' - ' . $subject['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= error_text($errors, 'subject_id') ?>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Create Assignment</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-xl-8">
        <div class="module-card">
            <div class="card-header card-header-clean p-4">
                <h2 class="h5 mb-0">Teacher Assignments</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                        <tr>
                            <th>Teacher</th>
                            <th>Department</th>
                            <th>Class</th>
                            <th>Subject</th>
                            <th class="text-end">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($assignments)): ?>
                            <?php foreach ($assignments as $assignment): ?>
                                <tr>
                                    <td><?= e($assignment['teacher_name']) ?></td>
                                    <td><?= e($assignment['department_name']) ?></td>
                                    <td><?= e($assignment['class_name']) ?> (Sem <?= e((string) $assignment['semester_number']) ?> <?= e($assignment['section']) ?>)</td>
                                    <td><?= e($assignment['subject_name']) ?> <div class="small text-muted"><?= e($assignment['subject_code']) ?></div></td>
                                    <td class="text-end">
                                        <form method="post" action="<?= e(url('teacher_assignment_delete')) ?>" class="d-inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= e((string) $assignment['id']) ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm="Remove this teacher assignment?">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">No teacher assignments found.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

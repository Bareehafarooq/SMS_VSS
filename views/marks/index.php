<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="section-title mb-1">Marks Entry</h2>
        <p class="list-summary mb-0">Teachers can update marks only for their assigned class-subject combinations. Admins can review all records.</p>
    </div>
</div>

<div class="module-card mb-4">
    <div class="card-body p-4">
        <form method="get" action="index.php" class="row g-3 align-items-end">
            <input type="hidden" name="route" value="marks">
            <div class="col-md-4">
                <label for="search" class="form-label">Search</label>
                <input type="text" id="search" name="search" class="form-control" value="<?= e($filters['search']) ?>" placeholder="Student or subject">
            </div>
            <?php if (has_role('teacher')): ?>
                <div class="col-md-4">
                    <label for="class_id" class="form-label">Assigned Class</label>
                    <select id="class_id" name="class_id" class="form-select">
                        <option value="">All assigned classes</option>
                        <?php foreach ($assignedOptions as $option): ?>
                            <option value="<?= e((string) $option['class_id']) ?>" <?= selected($filters['class_id'], (string) $option['class_id']) ?>><?= e($option['class_name'] . ' (Sem ' . $option['semester_number'] . ' ' . $option['section'] . ')') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="subject_id" class="form-label">Assigned Subject</label>
                    <select id="subject_id" name="subject_id" class="form-select">
                        <option value="">All assigned subjects</option>
                        <?php foreach ($assignedOptions as $option): ?>
                            <option value="<?= e((string) $option['subject_id']) ?>" <?= selected($filters['subject_id'], (string) $option['subject_id']) ?>><?= e($option['subject_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php else: ?>
                <div class="col-md-4">
                    <label for="class_id" class="form-label">Class</label>
                    <select id="class_id" name="class_id" class="form-select">
                        <option value="">All classes</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?= e((string) $class['id']) ?>" <?= selected($filters['class_id'], (string) $class['id']) ?>><?= e($class['name'] . ' (Sem ' . $class['semester_number'] . ' ' . $class['section'] . ')') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="subject_id" class="form-label">Subject</label>
                    <select id="subject_id" name="subject_id" class="form-select">
                        <option value="">All subjects</option>
                        <?php foreach ($subjects as $subject): ?>
                            <option value="<?= e((string) $subject['id']) ?>" <?= selected($filters['subject_id'], (string) $subject['id']) ?>><?= e($subject['code'] . ' - ' . $subject['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">Apply</button>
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
                    <th>Student</th>
                    <th>Class</th>
                    <th>Subject</th>
                    <th>Enrollment</th>
                    <th>Marks Form</th>
                </tr>
                </thead>
                <tbody>
                <?php if (!empty($rows)): ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?= e($row['roll_number'] . ' - ' . $row['first_name'] . ' ' . $row['last_name']) ?></td>
                            <td><?= e($row['class_name']) ?> (Sem <?= e((string) $row['semester_number']) ?> <?= e($row['section']) ?>)</td>
                            <td><?= e($row['subject_name']) ?> <div class="small text-muted"><?= e($row['subject_code']) ?></div></td>
                            <td><?= status_badge($row['status']) ?></td>
                            <td>
                                <form method="post" action="<?= e(url('mark_save')) ?>" class="row gy-2 gx-2 align-items-end">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="enrollment_id" value="<?= e((string) $row['id']) ?>">
                                    <div class="col-md-3">
                                        <label class="form-label small">Marks</label>
                                        <input type="number" step="0.01" min="0" name="marks_obtained" class="form-control form-control-sm" value="<?= e((string) ($row['marks_obtained'] ?? '')) ?>" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Max</label>
                                        <input type="number" step="0.01" min="1" name="max_marks" class="form-control form-control-sm" value="<?= e((string) ($row['max_marks'] ?? '100')) ?>" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small">Remarks</label>
                                        <input type="text" name="remarks" class="form-control form-control-sm" value="<?= e($row['remarks'] ?? '') ?>" maxlength="255">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-sm btn-primary w-100">Save</button>
                                    </div>
                                    <div class="col-12">
                                        <span class="small text-muted">Current grade: <?= e($row['grade'] ?? '-') ?></span>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">No enrollment records available for marks entry.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

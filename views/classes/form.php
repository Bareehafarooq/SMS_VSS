<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="section-title mb-1"><?= e($formTitle) ?></h2>
        <p class="list-summary mb-0">Keep class names, semester numbers, sections, and academic years consistent.</p>
    </div>
    <a href="<?= e(url('classes')) ?>" class="btn btn-outline-secondary">Back to Classes</a>
</div>

<div class="module-card">
    <div class="card-body p-4">
        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-danger"><?= e($errors['general']) ?></div>
        <?php endif; ?>

        <form method="post" class="needs-validation" novalidate>
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="department_id" class="form-label">Department</label>
                    <select id="department_id" name="department_id" class="form-select<?= error_class($errors, 'department_id') ?>" required>
                        <option value="">Select department</option>
                        <?php foreach ($departments as $department): ?>
                            <option value="<?= e((string) $department['id']) ?>" <?= selected($formData['department_id'], (string) $department['id']) ?>><?= e($department['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= error_text($errors, 'department_id') ?>
                </div>
                <div class="col-md-4">
                    <label for="name" class="form-label">Class Name</label>
                    <input type="text" id="name" name="name" class="form-control<?= error_class($errors, 'name') ?>" value="<?= e($formData['name']) ?>" required>
                    <?= error_text($errors, 'name') ?>
                </div>
                <div class="col-md-2">
                    <label for="semester_number" class="form-label">Semester</label>
                    <input type="number" id="semester_number" name="semester_number" class="form-control<?= error_class($errors, 'semester_number') ?>" value="<?= e($formData['semester_number']) ?>" min="1" max="12" required>
                    <?= error_text($errors, 'semester_number') ?>
                </div>
                <div class="col-md-2">
                    <label for="section" class="form-label">Section</label>
                    <input type="text" id="section" name="section" class="form-control<?= error_class($errors, 'section') ?>" value="<?= e($formData['section']) ?>" maxlength="20" required>
                    <?= error_text($errors, 'section') ?>
                </div>
                <div class="col-md-4">
                    <label for="academic_year" class="form-label">Academic Year</label>
                    <input type="text" id="academic_year" name="academic_year" class="form-control<?= error_class($errors, 'academic_year') ?>" value="<?= e($formData['academic_year']) ?>" placeholder="2025-2026" required>
                    <?= error_text($errors, 'academic_year') ?>
                </div>
                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select<?= error_class($errors, 'status') ?>" required>
                        <option value="active" <?= selected($formData['status'], 'active') ?>>Active</option>
                        <option value="inactive" <?= selected($formData['status'], 'inactive') ?>>Inactive</option>
                    </select>
                    <?= error_text($errors, 'status') ?>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Save Class</button>
                <a href="<?= e(url('classes')) ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

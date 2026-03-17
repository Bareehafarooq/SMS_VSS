<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="section-title mb-1"><?= e($formTitle) ?></h2>
        <p class="list-summary mb-0">Map subject definitions to the correct department and class before saving.</p>
    </div>
    <a href="<?= e(url('subjects')) ?>" class="btn btn-outline-secondary">Back to Subjects</a>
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
                    <label for="class_id" class="form-label">Class</label>
                    <select id="class_id" name="class_id" class="form-select<?= error_class($errors, 'class_id') ?>" required>
                        <option value="">Select class</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?= e((string) $class['id']) ?>" <?= selected($formData['class_id'], (string) $class['id']) ?>><?= e($class['department_name'] . ' - ' . $class['name'] . ' (Sem ' . $class['semester_number'] . ' ' . $class['section'] . ')') ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= error_text($errors, 'class_id') ?>
                </div>
                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select<?= error_class($errors, 'status') ?>" required>
                        <option value="active" <?= selected($formData['status'], 'active') ?>>Active</option>
                        <option value="inactive" <?= selected($formData['status'], 'inactive') ?>>Inactive</option>
                    </select>
                    <?= error_text($errors, 'status') ?>
                </div>
                <div class="col-md-6">
                    <label for="name" class="form-label">Subject Name</label>
                    <input type="text" id="name" name="name" class="form-control<?= error_class($errors, 'name') ?>" value="<?= e($formData['name']) ?>" required>
                    <?= error_text($errors, 'name') ?>
                </div>
                <div class="col-md-3">
                    <label for="code" class="form-label">Code</label>
                    <input type="text" id="code" name="code" class="form-control<?= error_class($errors, 'code') ?>" value="<?= e($formData['code']) ?>" required>
                    <?= error_text($errors, 'code') ?>
                </div>
                <div class="col-md-3">
                    <label for="credit_hours" class="form-label">Credit Hours</label>
                    <input type="number" step="0.5" min="0.5" max="10" id="credit_hours" name="credit_hours" class="form-control<?= error_class($errors, 'credit_hours') ?>" value="<?= e($formData['credit_hours']) ?>" required>
                    <?= error_text($errors, 'credit_hours') ?>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Save Subject</button>
                <a href="<?= e(url('subjects')) ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

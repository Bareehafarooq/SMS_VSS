<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="section-title mb-1"><?= e($formTitle) ?></h2>
        <p class="list-summary mb-0">Set the department name, code, description, and current status.</p>
    </div>
    <a href="<?= e(url('departments')) ?>" class="btn btn-outline-secondary">Back to Departments</a>
</div>

<div class="module-card">
    <div class="card-body p-4">
        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-danger"><?= e($errors['general']) ?></div>
        <?php endif; ?>

        <form method="post" class="needs-validation" novalidate>
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Department Name</label>
                    <input type="text" id="name" name="name" class="form-control<?= error_class($errors, 'name') ?>" value="<?= e($formData['name']) ?>" required>
                    <?= error_text($errors, 'name') ?>
                </div>
                <div class="col-md-3">
                    <label for="code" class="form-label">Code</label>
                    <input type="text" id="code" name="code" class="form-control<?= error_class($errors, 'code') ?>" value="<?= e($formData['code']) ?>" maxlength="20" required>
                    <?= error_text($errors, 'code') ?>
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select<?= error_class($errors, 'status') ?>" required>
                        <option value="active" <?= selected($formData['status'], 'active') ?>>Active</option>
                        <option value="inactive" <?= selected($formData['status'], 'inactive') ?>>Inactive</option>
                    </select>
                    <?= error_text($errors, 'status') ?>
                </div>
                <div class="col-12">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="4"><?= e($formData['description'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Save Department</button>
                <a href="<?= e(url('departments')) ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="section-title mb-1"><?= e($formTitle) ?></h2>
        <p class="list-summary mb-0">Configure user identity, role assignment, status, and password settings.</p>
    </div>
    <a href="<?= e(url('users')) ?>" class="btn btn-outline-secondary">Back to Users</a>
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
                    <label for="full_name" class="form-label">Full Name</label>
                    <input type="text" id="full_name" name="full_name" class="form-control<?= error_class($errors, 'full_name') ?>" value="<?= e($formData['full_name']) ?>" required>
                    <?= error_text($errors, 'full_name') ?>
                </div>
                <div class="col-md-6">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name="username" class="form-control<?= error_class($errors, 'username') ?>" value="<?= e($formData['username']) ?>" required>
                    <?= error_text($errors, 'username') ?>
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control<?= error_class($errors, 'email') ?>" value="<?= e($formData['email']) ?>" required>
                    <?= error_text($errors, 'email') ?>
                </div>
                <div class="col-md-3">
                    <label for="role_id" class="form-label">Role</label>
                    <select id="role_id" name="role_id" class="form-select<?= error_class($errors, 'role_id') ?>" required>
                        <option value="">Select role</option>
                        <?php foreach ($roles as $role): ?>
                            <option value="<?= e((string) $role['id']) ?>" <?= selected($formData['role_id'], (string) $role['id']) ?>><?= e($role['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= error_text($errors, 'role_id') ?>
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select<?= error_class($errors, 'status') ?>" required>
                        <option value="active" <?= selected($formData['status'], 'active') ?>>Active</option>
                        <option value="inactive" <?= selected($formData['status'], 'inactive') ?>>Inactive</option>
                    </select>
                    <?= error_text($errors, 'status') ?>
                </div>

                <?php if (!$isEdit): ?>
                    <div class="col-md-6">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control<?= error_class($errors, 'password') ?>" minlength="8" required>
                        <?= error_text($errors, 'password') ?>
                    </div>
                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control<?= error_class($errors, 'password_confirmation') ?>" minlength="8" required>
                        <?= error_text($errors, 'password_confirmation') ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Save User</button>
                <a href="<?= e(url('users')) ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

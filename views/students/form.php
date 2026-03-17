<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="section-title mb-1"><?= e($formTitle) ?></h2>
        <p class="list-summary mb-0">Use structured validation to keep student records consistent and audit-friendly.</p>
    </div>
    <a href="<?= e(url('students')) ?>" class="btn btn-outline-secondary">Back to Students</a>
</div>

<div class="module-card">
    <div class="card-body p-4">
        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-danger"><?= e($errors['general']) ?></div>
        <?php endif; ?>

        <form method="post" class="needs-validation" novalidate>
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="roll_number" class="form-label">Roll Number</label>
                    <input type="text" id="roll_number" name="roll_number" class="form-control<?= error_class($errors, 'roll_number') ?>" value="<?= e($formData['roll_number']) ?>" required>
                    <?= error_text($errors, 'roll_number') ?>
                </div>
                <div class="col-md-3">
                    <label for="first_name" class="form-label">First Name</label>
                    <input type="text" id="first_name" name="first_name" class="form-control<?= error_class($errors, 'first_name') ?>" value="<?= e($formData['first_name']) ?>" required>
                    <?= error_text($errors, 'first_name') ?>
                </div>
                <div class="col-md-3">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" id="last_name" name="last_name" class="form-control<?= error_class($errors, 'last_name') ?>" value="<?= e($formData['last_name']) ?>" required>
                    <?= error_text($errors, 'last_name') ?>
                </div>
                <div class="col-md-3">
                    <label for="gender" class="form-label">Gender</label>
                    <select id="gender" name="gender" class="form-select<?= error_class($errors, 'gender') ?>" required>
                        <option value="">Select</option>
                        <option value="Male" <?= selected($formData['gender'], 'Male') ?>>Male</option>
                        <option value="Female" <?= selected($formData['gender'], 'Female') ?>>Female</option>
                        <option value="Other" <?= selected($formData['gender'], 'Other') ?>>Other</option>
                    </select>
                    <?= error_text($errors, 'gender') ?>
                </div>
                <div class="col-md-3">
                    <label for="date_of_birth" class="form-label">Date of Birth</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" class="form-control<?= error_class($errors, 'date_of_birth') ?>" value="<?= e($formData['date_of_birth']) ?>" required>
                    <?= error_text($errors, 'date_of_birth') ?>
                </div>
                <div class="col-md-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control<?= error_class($errors, 'email') ?>" value="<?= e($formData['email']) ?>">
                    <?= error_text($errors, 'email') ?>
                </div>
                <div class="col-md-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" id="phone" name="phone" class="form-control<?= error_class($errors, 'phone') ?>" value="<?= e($formData['phone']) ?>">
                    <?= error_text($errors, 'phone') ?>
                </div>
                <div class="col-md-3">
                    <label for="admission_date" class="form-label">Admission Date</label>
                    <input type="date" id="admission_date" name="admission_date" class="form-control<?= error_class($errors, 'admission_date') ?>" value="<?= e($formData['admission_date']) ?>" required>
                    <?= error_text($errors, 'admission_date') ?>
                </div>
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
                        <option value="graduated" <?= selected($formData['status'], 'graduated') ?>>Graduated</option>
                        <option value="suspended" <?= selected($formData['status'], 'suspended') ?>>Suspended</option>
                    </select>
                    <?= error_text($errors, 'status') ?>
                </div>
                <div class="col-12">
                    <label for="address" class="form-label">Address</label>
                    <textarea id="address" name="address" rows="3" class="form-control"><?= e($formData['address']) ?></textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Save Student</button>
                <a href="<?= e(url('students')) ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

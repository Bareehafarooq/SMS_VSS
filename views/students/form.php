<?php
$req = '<span class="text-danger" aria-hidden="true">*</span>';
$cancelUrl = !empty($isEdit) && !empty($student['id']) ? url('student_view', ['id' => $student['id']]) : url('students');
?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="section-title mb-1"><?= e($formTitle) ?></h2>
        <p class="list-summary mb-0">
            <?php if (!empty($isEdit) && !empty($student)): ?>
                Editing <strong><?= e($student['first_name'] . ' ' . $student['last_name']) ?></strong> (<?= e($student['roll_number']) ?>)
                • Last updated <?= e(format_datetime($student['updated_at'] ?? null)) ?>
            <?php else: ?>
                Fields marked <?= $req ?> are required. The class list follows the selected department.
            <?php endif; ?>
        </p>
    </div>
    <a href="<?= e(url('students')) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back to Students</a>
</div>

<div class="module-card">
    <div class="card-body p-4">
        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-danger"><?= e($errors['general']) ?></div>
        <?php endif; ?>

        <?php $fieldErrors = array_diff_key($errors, ['general' => true]); ?>
        <?php if (!empty($fieldErrors)): ?>
            <div class="alert alert-warning d-flex gap-2 align-items-start">
                <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                <div>Please correct the <?= e((string) count($fieldErrors)) ?> highlighted field<?= count($fieldErrors) === 1 ? '' : 's' ?> below and save again.</div>
            </div>
        <?php endif; ?>

        <form method="post" class="needs-validation" novalidate>
            <?= csrf_field() ?>

            <h3 class="form-section-title"><i class="bi bi-person me-2"></i>Personal Details</h3>
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label for="roll_number" class="form-label">Roll Number <?= $req ?></label>
                    <input type="text" id="roll_number" name="roll_number" class="form-control<?= error_class($errors, 'roll_number') ?>" value="<?= e($formData['roll_number']) ?>" placeholder="e.g. CSE25001" maxlength="30" required>
                    <?= error_text($errors, 'roll_number') ?>
                    <div class="form-text">Must be unique. Saved in capitals.</div>
                </div>
                <div class="col-md-3">
                    <label for="first_name" class="form-label">First Name <?= $req ?></label>
                    <input type="text" id="first_name" name="first_name" class="form-control<?= error_class($errors, 'first_name') ?>" value="<?= e($formData['first_name']) ?>" maxlength="80" required>
                    <?= error_text($errors, 'first_name') ?>
                </div>
                <div class="col-md-3">
                    <label for="last_name" class="form-label">Last Name <?= $req ?></label>
                    <input type="text" id="last_name" name="last_name" class="form-control<?= error_class($errors, 'last_name') ?>" value="<?= e($formData['last_name']) ?>" maxlength="80" required>
                    <?= error_text($errors, 'last_name') ?>
                </div>
                <div class="col-md-3">
                    <label for="gender" class="form-label">Gender <?= $req ?></label>
                    <select id="gender" name="gender" class="form-select<?= error_class($errors, 'gender') ?>" required>
                        <option value="">Select</option>
                        <option value="Male" <?= selected($formData['gender'], 'Male') ?>>Male</option>
                        <option value="Female" <?= selected($formData['gender'], 'Female') ?>>Female</option>
                        <option value="Other" <?= selected($formData['gender'], 'Other') ?>>Other</option>
                    </select>
                    <?= error_text($errors, 'gender') ?>
                </div>
                <div class="col-md-3">
                    <label for="date_of_birth" class="form-label">Date of Birth <?= $req ?></label>
                    <input type="date" id="date_of_birth" name="date_of_birth" class="form-control<?= error_class($errors, 'date_of_birth') ?>" value="<?= e($formData['date_of_birth']) ?>" max="<?= e(date('Y-m-d')) ?>" required>
                    <?= error_text($errors, 'date_of_birth') ?>
                </div>
            </div>

            <h3 class="form-section-title"><i class="bi bi-telephone me-2"></i>Contact Information</h3>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control<?= error_class($errors, 'email') ?>" value="<?= e($formData['email']) ?>" placeholder="name@example.com" maxlength="120">
                    <?= error_text($errors, 'email') ?>
                </div>
                <div class="col-md-4">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="tel" id="phone" name="phone" class="form-control<?= error_class($errors, 'phone') ?>" value="<?= e($formData['phone']) ?>" placeholder="e.g. 03001234567" maxlength="20">
                    <?= error_text($errors, 'phone') ?>
                </div>
                <div class="col-12">
                    <label for="address" class="form-label">Address</label>
                    <textarea id="address" name="address" rows="3" class="form-control"><?= e($formData['address']) ?></textarea>
                </div>
            </div>

            <h3 class="form-section-title"><i class="bi bi-mortarboard me-2"></i>Academic Placement</h3>
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="admission_date" class="form-label">Admission Date <?= $req ?></label>
                    <input type="date" id="admission_date" name="admission_date" class="form-control<?= error_class($errors, 'admission_date') ?>" value="<?= e($formData['admission_date']) ?>" required>
                    <?= error_text($errors, 'admission_date') ?>
                </div>
                <div class="col-md-3">
                    <label for="department_id" class="form-label">Department <?= $req ?></label>
                    <select id="department_id" name="department_id" class="form-select<?= error_class($errors, 'department_id') ?>" data-class-filter="class_id" required>
                        <option value="">Select department</option>
                        <?php foreach ($departments as $department): ?>
                            <option value="<?= e((string) $department['id']) ?>" <?= selected($formData['department_id'], (string) $department['id']) ?>><?= e($department['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= error_text($errors, 'department_id') ?>
                </div>
                <div class="col-md-4">
                    <label for="class_id" class="form-label">Class <?= $req ?></label>
                    <select id="class_id" name="class_id" class="form-select<?= error_class($errors, 'class_id') ?>" required>
                        <option value="">Select class</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?= e((string) $class['id']) ?>" data-department="<?= e((string) $class['department_id']) ?>" <?= selected($formData['class_id'], (string) $class['id']) ?>><?= e($class['department_name'] . ' - ' . $class['name'] . ' (Sem ' . $class['semester_number'] . ' ' . $class['section'] . ')') ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= error_text($errors, 'class_id') ?>
                </div>
                <div class="col-md-2">
                    <label for="status" class="form-label">Status <?= $req ?></label>
                    <select id="status" name="status" class="form-select<?= error_class($errors, 'status') ?>" required>
                        <option value="active" <?= selected($formData['status'], 'active') ?>>Active</option>
                        <option value="inactive" <?= selected($formData['status'], 'inactive') ?>>Inactive</option>
                        <option value="graduated" <?= selected($formData['status'], 'graduated') ?>>Graduated</option>
                        <option value="suspended" <?= selected($formData['status'], 'suspended') ?>>Suspended</option>
                    </select>
                    <?= error_text($errors, 'status') ?>
                </div>
            </div>

            <h3 class="form-section-title mt-4"><i class="bi bi-key me-2"></i>Student Portal Login</h3>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="user_id" class="form-label">Linked login account</label>
                    <select id="user_id" name="user_id" class="form-select<?= error_class($errors, 'user_id') ?>">
                        <option value="">No login account (student cannot sign in)</option>
                        <?php foreach (($studentLogins ?? []) as $login): ?>
                            <option value="<?= e((string) $login['id']) ?>" <?= selected($formData['user_id'] ?? '', (string) $login['id']) ?>>
                                <?= e($login['full_name'] . ' (' . $login['username'] . ')' . ($login['status'] !== 'active' ? ' - ' . $login['status'] : '')) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?= error_text($errors, 'user_id') ?>
                    <div class="form-text">
                        Optional. Links this record to a user with the <strong>Student</strong> role so the student can sign in and see their own marks.
                        <?php if (empty($studentLogins)): ?>
                            No unlinked Student accounts exist yet<?php if (has_permission('users.manage')): ?> &ndash; <a href="<?= e(url('user_create')) ?>">create one under Users</a><?php endif; ?>.
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle me-1"></i>Save Student</button>
                <a href="<?= e($cancelUrl) ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

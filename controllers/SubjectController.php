<?php

declare(strict_types=1);

function subjects_index(): void
{
    require_permission_guard('subjects.manage');

    render('subjects/index', [
        'pageTitle' => 'Subjects',
        'subjects' => find_subjects(),
    ]);
}

function subjects_create(): void
{
    require_permission_guard('subjects.manage');

    $formData = [
        'department_id' => '',
        'class_id' => '',
        'name' => '',
        'code' => '',
        'credit_hours' => '3.0',
        'status' => 'active',
    ];
    $errors = [];

    if (is_post()) {
        verify_csrf_or_abort();
        $formData = subjects_form_data();
        $errors = subjects_validate($formData);

        if (empty($errors)) {
            try {
                $subjectId = create_subject([
                    'department_id' => (int) $formData['department_id'],
                    'class_id' => (int) $formData['class_id'],
                    'name' => $formData['name'],
                    'code' => strtoupper($formData['code']),
                    'credit_hours' => (float) $formData['credit_hours'],
                    'status' => $formData['status'],
                ]);
                create_audit_log((int) auth_user()['id'], 'create', 'subjects', $subjectId, [
                    'message' => 'Created subject.',
                ]);
                set_flash('success', 'Subject created successfully.');
                redirect('subjects');
            } catch (Throwable $throwable) {
                error_log($throwable->getMessage());
                $errors['general'] = 'Unable to create the subject.';
            }
        }
    }

    render('subjects/form', [
        'pageTitle' => 'Create Subject',
        'formTitle' => 'Create Subject',
        'formData' => $formData,
        'errors' => $errors,
        'departments' => find_departments('active'),
        'classes' => find_classes(),
        'isEdit' => false,
    ]);
}

function subjects_edit(): void
{
    require_permission_guard('subjects.manage');

    $subjectId = (int) ($_GET['id'] ?? 0);
    $subject = find_subject_by_id($subjectId);

    if (!$subject) {
        abort(404, 'Subject not found.');
    }

    $formData = [
        'department_id' => (string) $subject['department_id'],
        'class_id' => (string) $subject['class_id'],
        'name' => $subject['name'],
        'code' => $subject['code'],
        'credit_hours' => (string) $subject['credit_hours'],
        'status' => $subject['status'],
    ];
    $errors = [];

    if (is_post()) {
        verify_csrf_or_abort();
        $formData = subjects_form_data();
        $errors = subjects_validate($formData, $subjectId);

        if (empty($errors)) {
            try {
                update_subject($subjectId, [
                    'department_id' => (int) $formData['department_id'],
                    'class_id' => (int) $formData['class_id'],
                    'name' => $formData['name'],
                    'code' => strtoupper($formData['code']),
                    'credit_hours' => (float) $formData['credit_hours'],
                    'status' => $formData['status'],
                ]);
                create_audit_log((int) auth_user()['id'], 'update', 'subjects', $subjectId, [
                    'message' => 'Updated subject.',
                ]);
                set_flash('success', 'Subject updated successfully.');
                redirect('subjects');
            } catch (Throwable $throwable) {
                error_log($throwable->getMessage());
                $errors['general'] = 'Unable to update the subject.';
            }
        }
    }

    render('subjects/form', [
        'pageTitle' => 'Edit Subject',
        'formTitle' => 'Edit Subject',
        'formData' => $formData,
        'errors' => $errors,
        'departments' => find_departments(),
        'classes' => find_classes(),
        'isEdit' => true,
    ]);
}

function subjects_form_data(): array
{
    return [
        'department_id' => normalize_string($_POST['department_id'] ?? ''),
        'class_id' => normalize_string($_POST['class_id'] ?? ''),
        'name' => normalize_string($_POST['name'] ?? ''),
        'code' => strtoupper(normalize_string($_POST['code'] ?? '')),
        'credit_hours' => normalize_string($_POST['credit_hours'] ?? '3.0'),
        'status' => normalize_string($_POST['status'] ?? 'active'),
    ];
}

function subjects_validate(array $formData, ?int $subjectId = null): array
{
    $errors = [];

    validate_required($errors, 'department_id', $formData['department_id'], 'Department is required.');
    validate_required($errors, 'class_id', $formData['class_id'], 'Class is required.');
    validate_required($errors, 'name', $formData['name'], 'Subject name is required.');
    validate_required($errors, 'code', $formData['code'], 'Subject code is required.');
    validate_numeric_range($errors, 'credit_hours', $formData['credit_hours'], 0.5, 10, 'Credit hours must be between 0.5 and 10.');
    validate_in($errors, 'status', $formData['status'], ['active', 'inactive'], 'Invalid status selected.');

    $department = $formData['department_id'] !== '' ? find_department_by_id((int) $formData['department_id']) : null;
    $class = $formData['class_id'] !== '' ? find_class_by_id((int) $formData['class_id']) : null;

    if (!$department) {
        $errors['department_id'] = 'Selected department does not exist.';
    }

    if (!$class) {
        $errors['class_id'] = 'Selected class does not exist.';
    } elseif ($department && (int) $class['department_id'] !== (int) $department['id']) {
        $errors['class_id'] = 'The selected class does not belong to the chosen department.';
    }

    if ($formData['code'] !== '' && subject_code_exists($formData['code'], $subjectId)) {
        $errors['code'] = 'This subject code already exists.';
    }

    return $errors;
}

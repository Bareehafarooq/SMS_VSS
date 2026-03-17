<?php

declare(strict_types=1);

function classes_index(): void
{
    require_permission_guard('classes.manage');

    render('classes/index', [
        'pageTitle' => 'Classes',
        'classes' => find_classes(),
    ]);
}

function classes_create(): void
{
    require_permission_guard('classes.manage');

    $formData = [
        'department_id' => '',
        'name' => '',
        'semester_number' => '',
        'section' => '',
        'academic_year' => '',
        'status' => 'active',
    ];
    $errors = [];

    if (is_post()) {
        verify_csrf_or_abort();
        $formData = classes_form_data();
        $errors = classes_validate($formData);

        if (empty($errors)) {
            try {
                $classId = create_class([
                    'department_id' => (int) $formData['department_id'],
                    'name' => $formData['name'],
                    'semester_number' => (int) $formData['semester_number'],
                    'section' => $formData['section'],
                    'academic_year' => $formData['academic_year'],
                    'status' => $formData['status'],
                ]);
                create_audit_log((int) auth_user()['id'], 'create', 'classes', $classId, [
                    'message' => 'Created class.',
                ]);
                set_flash('success', 'Class created successfully.');
                redirect('classes');
            } catch (Throwable $throwable) {
                error_log($throwable->getMessage());
                $errors['general'] = 'Unable to create the class.';
            }
        }
    }

    render('classes/form', [
        'pageTitle' => 'Create Class',
        'formTitle' => 'Create Class',
        'formData' => $formData,
        'errors' => $errors,
        'departments' => find_departments('active'),
        'isEdit' => false,
    ]);
}

function classes_edit(): void
{
    require_permission_guard('classes.manage');

    $classId = (int) ($_GET['id'] ?? 0);
    $class = find_class_by_id($classId);

    if (!$class) {
        abort(404, 'Class not found.');
    }

    $formData = [
        'department_id' => (string) $class['department_id'],
        'name' => $class['name'],
        'semester_number' => (string) $class['semester_number'],
        'section' => $class['section'],
        'academic_year' => $class['academic_year'],
        'status' => $class['status'],
    ];
    $errors = [];

    if (is_post()) {
        verify_csrf_or_abort();
        $formData = classes_form_data();
        $errors = classes_validate($formData, $classId);

        if (empty($errors)) {
            try {
                update_class($classId, [
                    'department_id' => (int) $formData['department_id'],
                    'name' => $formData['name'],
                    'semester_number' => (int) $formData['semester_number'],
                    'section' => $formData['section'],
                    'academic_year' => $formData['academic_year'],
                    'status' => $formData['status'],
                ]);
                create_audit_log((int) auth_user()['id'], 'update', 'classes', $classId, [
                    'message' => 'Updated class.',
                ]);
                set_flash('success', 'Class updated successfully.');
                redirect('classes');
            } catch (Throwable $throwable) {
                error_log($throwable->getMessage());
                $errors['general'] = 'Unable to update the class.';
            }
        }
    }

    render('classes/form', [
        'pageTitle' => 'Edit Class',
        'formTitle' => 'Edit Class',
        'formData' => $formData,
        'errors' => $errors,
        'departments' => find_departments(),
        'isEdit' => true,
    ]);
}

function classes_form_data(): array
{
    return [
        'department_id' => normalize_string($_POST['department_id'] ?? ''),
        'name' => normalize_string($_POST['name'] ?? ''),
        'semester_number' => normalize_string($_POST['semester_number'] ?? ''),
        'section' => strtoupper(normalize_string($_POST['section'] ?? '')),
        'academic_year' => normalize_string($_POST['academic_year'] ?? ''),
        'status' => normalize_string($_POST['status'] ?? 'active'),
    ];
}

function classes_validate(array $formData, ?int $classId = null): array
{
    $errors = [];

    validate_required($errors, 'department_id', $formData['department_id'], 'Department is required.');
    validate_required($errors, 'name', $formData['name'], 'Class name is required.');
    validate_required($errors, 'semester_number', $formData['semester_number'], 'Semester is required.');
    validate_required($errors, 'section', $formData['section'], 'Section is required.');
    validate_required($errors, 'academic_year', $formData['academic_year'], 'Academic year is required.');
    validate_in($errors, 'status', $formData['status'], ['active', 'inactive'], 'Invalid status selected.');
    validate_numeric_range($errors, 'semester_number', $formData['semester_number'], 1, 12, 'Semester must be between 1 and 12.');

    if (!preg_match('/^\d{4}-\d{4}$/', $formData['academic_year'])) {
        $errors['academic_year'] = 'Academic year must follow the YYYY-YYYY format.';
    }

    if ($formData['department_id'] !== '' && !find_department_by_id((int) $formData['department_id'])) {
        $errors['department_id'] = 'Selected department does not exist.';
    }

    if (
        $formData['department_id'] !== ''
        && $formData['name'] !== ''
        && $formData['semester_number'] !== ''
        && $formData['section'] !== ''
        && $formData['academic_year'] !== ''
        && class_duplicate_exists(
            (int) $formData['department_id'],
            $formData['name'],
            (int) $formData['semester_number'],
            $formData['section'],
            $formData['academic_year'],
            $classId
        )
    ) {
        $errors['general'] = 'A class with the same department, semester, section, and academic year already exists.';
    }

    return $errors;
}

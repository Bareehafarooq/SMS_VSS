<?php

declare(strict_types=1);

function departments_index(): void
{
    require_permission_guard('departments.manage');

    render('departments/index', [
        'pageTitle' => 'Departments',
        'departments' => find_departments(),
    ]);
}

function departments_create(): void
{
    require_permission_guard('departments.manage');

    $formData = [
        'name' => '',
        'code' => '',
        'description' => '',
        'status' => 'active',
    ];
    $errors = [];

    if (is_post()) {
        verify_csrf_or_abort();
        $formData = departments_form_data();
        $errors = departments_validate($formData);

        if (empty($errors)) {
            try {
                $departmentId = create_department($formData);
                create_audit_log((int) auth_user()['id'], 'create', 'departments', $departmentId, [
                    'message' => 'Created department.',
                ]);
                set_flash('success', 'Department created successfully.');
                redirect('departments');
            } catch (Throwable $throwable) {
                error_log($throwable->getMessage());
                $errors['general'] = 'Unable to create the department.';
            }
        }
    }

    render('departments/form', [
        'pageTitle' => 'Create Department',
        'formTitle' => 'Create Department',
        'formData' => $formData,
        'errors' => $errors,
        'isEdit' => false,
    ]);
}

function departments_edit(): void
{
    require_permission_guard('departments.manage');

    $departmentId = (int) ($_GET['id'] ?? 0);
    $department = find_department_by_id($departmentId);

    if (!$department) {
        abort(404, 'Department not found.');
    }

    $formData = [
        'name' => $department['name'],
        'code' => $department['code'],
        'description' => $department['description'],
        'status' => $department['status'],
    ];
    $errors = [];

    if (is_post()) {
        verify_csrf_or_abort();
        $formData = departments_form_data();
        $errors = departments_validate($formData, $departmentId);

        if (empty($errors)) {
            try {
                update_department($departmentId, $formData);
                create_audit_log((int) auth_user()['id'], 'update', 'departments', $departmentId, [
                    'message' => 'Updated department.',
                ]);
                set_flash('success', 'Department updated successfully.');
                redirect('departments');
            } catch (Throwable $throwable) {
                error_log($throwable->getMessage());
                $errors['general'] = 'Unable to update the department.';
            }
        }
    }

    render('departments/form', [
        'pageTitle' => 'Edit Department',
        'formTitle' => 'Edit Department',
        'formData' => $formData,
        'errors' => $errors,
        'isEdit' => true,
    ]);
}

function departments_form_data(): array
{
    return [
        'name' => normalize_string($_POST['name'] ?? ''),
        'code' => strtoupper(normalize_string($_POST['code'] ?? '')),
        'description' => nullable_string($_POST['description'] ?? null),
        'status' => normalize_string($_POST['status'] ?? 'active'),
    ];
}

function departments_validate(array $formData, ?int $departmentId = null): array
{
    $errors = [];

    validate_required($errors, 'name', $formData['name'], 'Department name is required.');
    validate_required($errors, 'code', $formData['code'], 'Department code is required.');
    validate_in($errors, 'status', $formData['status'], ['active', 'inactive'], 'Invalid status selected.');

    if ($formData['code'] !== '' && department_code_exists($formData['code'], $departmentId)) {
        $errors['code'] = 'This department code already exists.';
    }

    return $errors;
}

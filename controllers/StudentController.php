<?php

declare(strict_types=1);

function students_index(): void
{
    require_permission_guard('students.view');

    global $app;
    $currentUser = auth_user();
    $page = max(1, (int) ($_GET['page'] ?? 1));
    $perPage = (int) $app['pagination']['per_page'];
    $filters = [
        'search' => normalize_string($_GET['search'] ?? ''),
        'department_id' => normalize_string($_GET['department_id'] ?? ''),
        'class_id' => normalize_string($_GET['class_id'] ?? ''),
        'status' => normalize_string($_GET['status'] ?? ''),
    ];
    [$sort, $direction] = students_sort_from_request();

    $totalRows = count_students($filters, $currentUser);
    $totalPages = (int) max(1, ceil($totalRows / $perPage));
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;

    render('students/index', [
        'pageTitle' => 'Students',
        'students' => find_students_paginated($filters, $perPage, $offset, $currentUser, $sort, $direction),
        'departments' => find_departments('active'),
        'classes' => find_classes(),
        'filters' => $filters,
        'sort' => $sort,
        'direction' => $direction,
        'statusCounts' => count_students_by_status($filters, $currentUser),
        'page' => $page,
        'perPage' => $perPage,
        'totalPages' => $totalPages,
        'totalRows' => $totalRows,
    ]);
}

function students_create(): void
{
    require_permission_guard('students.create');

    $formData = students_form_data();
    $errors = [];

    if (is_post()) {
        verify_csrf_or_abort();
        $formData = students_form_data();
        $errors = students_validate($formData);

        if (empty($errors)) {
            try {
                $studentId = create_student([
                    'user_id' => $formData['user_id'] !== '' ? (int) $formData['user_id'] : null,
                    'roll_number' => $formData['roll_number'],
                    'first_name' => $formData['first_name'],
                    'last_name' => $formData['last_name'],
                    'date_of_birth' => $formData['date_of_birth'],
                    'gender' => $formData['gender'],
                    'email' => $formData['email'] !== '' ? $formData['email'] : null,
                    'phone' => $formData['phone'] !== '' ? $formData['phone'] : null,
                    'address' => $formData['address'] !== '' ? $formData['address'] : null,
                    'department_id' => (int) $formData['department_id'],
                    'class_id' => (int) $formData['class_id'],
                    'admission_date' => $formData['admission_date'],
                    'status' => $formData['status'],
                ]);

                create_audit_log((int) auth_user()['id'], 'create', 'students', $studentId, [
                    'message' => 'Created student record.',
                    'roll_number' => $formData['roll_number'],
                ]);

                set_flash('success', 'Student created successfully.');
                redirect('students');
            } catch (Throwable $throwable) {
                error_log($throwable->getMessage());
                $errors['general'] = 'Unable to create the student record.';
            }
        }
    }

    render('students/form', [
        'pageTitle' => 'Create Student',
        'formTitle' => 'Create Student',
        'formData' => $formData,
        'errors' => $errors,
        'departments' => find_departments('active'),
        'classes' => find_classes(),
        'studentLogins' => find_student_login_options(),
        'isEdit' => false,
    ]);
}

function students_view(): void
{
    require_permission_guard('students.view');

    $studentId = (int) ($_GET['id'] ?? 0);
    $student = find_student_by_id($studentId, auth_user());

    if (!$student) {
        abort(404, 'Student not found or not accessible.');
    }

    $marks = find_marks_for_student($studentId, auth_user());

    render('students/view', [
        'pageTitle' => 'Student Profile',
        'student' => $student,
        'enrollments' => find_enrollments(['student_id' => $studentId], auth_user()),
        'marks' => $marks,
        'marksSummary' => marks_summary($marks),
    ]);
}

function students_edit(): void
{
    require_permission_guard('students.edit');

    $studentId = (int) ($_GET['id'] ?? 0);
    $student = find_student_by_id($studentId);

    if (!$student) {
        abort(404, 'Student not found.');
    }

    $formData = [
        'user_id' => $student['user_id'] !== null ? (string) $student['user_id'] : '',
        'roll_number' => $student['roll_number'],
        'first_name' => $student['first_name'],
        'last_name' => $student['last_name'],
        'date_of_birth' => $student['date_of_birth'],
        'gender' => $student['gender'],
        'email' => $student['email'],
        'phone' => $student['phone'],
        'address' => $student['address'],
        'department_id' => (string) $student['department_id'],
        'class_id' => (string) $student['class_id'],
        'admission_date' => $student['admission_date'],
        'status' => $student['status'],
    ];
    $errors = [];

    if (is_post()) {
        verify_csrf_or_abort();
        $formData = students_form_data();
        $errors = students_validate($formData, $studentId);

        if (empty($errors)) {
            try {
                update_student($studentId, [
                    'user_id' => $formData['user_id'] !== '' ? (int) $formData['user_id'] : null,
                    'roll_number' => $formData['roll_number'],
                    'first_name' => $formData['first_name'],
                    'last_name' => $formData['last_name'],
                    'date_of_birth' => $formData['date_of_birth'],
                    'gender' => $formData['gender'],
                    'email' => $formData['email'] !== '' ? $formData['email'] : null,
                    'phone' => $formData['phone'] !== '' ? $formData['phone'] : null,
                    'address' => $formData['address'] !== '' ? $formData['address'] : null,
                    'department_id' => (int) $formData['department_id'],
                    'class_id' => (int) $formData['class_id'],
                    'admission_date' => $formData['admission_date'],
                    'status' => $formData['status'],
                ]);

                create_audit_log((int) auth_user()['id'], 'update', 'students', $studentId, [
                    'message' => 'Updated student record.',
                    'roll_number' => $formData['roll_number'],
                ]);

                set_flash('success', 'Student updated successfully.');
                redirect('students');
            } catch (Throwable $throwable) {
                error_log($throwable->getMessage());
                $errors['general'] = 'Unable to update the student record.';
            }
        }
    }

    render('students/form', [
        'pageTitle' => 'Edit Student',
        'formTitle' => 'Edit Student',
        'formData' => $formData,
        'errors' => $errors,
        'departments' => find_departments(),
        'classes' => find_classes(),
        'studentLogins' => find_student_login_options($studentId),
        'isEdit' => true,
        'student' => $student,
    ]);
}

function students_delete(): void
{
    require_permission_guard('students.delete');

    if (!is_post()) {
        redirect('students');
    }

    verify_csrf_or_abort();
    $studentId = (int) ($_POST['id'] ?? 0);
    $student = find_student_by_id($studentId);

    if (!$student) {
        set_flash('danger', 'Student not found.');
        redirect('students');
    }

    soft_delete_student($studentId, (int) auth_user()['id']);
    create_audit_log((int) auth_user()['id'], 'soft_delete', 'students', $studentId, [
        'message' => 'Soft deleted student record.',
        'roll_number' => $student['roll_number'],
    ]);

    set_flash('success', 'Student removed from the active list.');
    redirect('students');
}

function students_export(): void
{
    require_permission_guard('students.export');

    [$sort, $direction] = students_sort_from_request();
    $rows = find_students_for_export([
        'search' => normalize_string($_GET['search'] ?? ''),
        'department_id' => normalize_string($_GET['department_id'] ?? ''),
        'class_id' => normalize_string($_GET['class_id'] ?? ''),
        'status' => normalize_string($_GET['status'] ?? ''),
    ], auth_user(), $sort, $direction);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=students_export.csv');

    $output = fopen('php://output', 'wb');
    fputcsv($output, ['Roll Number', 'Name', 'Department', 'Class', 'Semester', 'Section', 'Email', 'Phone', 'Status']);

    foreach ($rows as $row) {
        fputcsv($output, [
            $row['roll_number'],
            trim($row['first_name'] . ' ' . $row['last_name']),
            $row['department_name'],
            $row['class_name'],
            $row['semester_number'],
            $row['section'],
            $row['email'],
            $row['phone'],
            $row['status'],
        ]);
    }

    fclose($output);
    exit;
}

/**
 * Reads ?sort= and ?dir= from the URL and falls back to "newest first"
 * when the value is not one of the whitelisted options.
 */
function students_sort_from_request(): array
{
    $sort = normalize_string($_GET['sort'] ?? 'created_at');
    $direction = strtolower(normalize_string($_GET['dir'] ?? 'desc'));

    if (!array_key_exists($sort, student_sort_options())) {
        $sort = 'created_at';
    }

    if (!in_array($direction, ['asc', 'desc'], true)) {
        $direction = 'desc';
    }

    return [$sort, $direction];
}

function students_form_data(): array
{
    return [
        'user_id' => normalize_string($_POST['user_id'] ?? ''),
        'roll_number' => strtoupper(normalize_string($_POST['roll_number'] ?? '')),
        'first_name' => normalize_string($_POST['first_name'] ?? ''),
        'last_name' => normalize_string($_POST['last_name'] ?? ''),
        'date_of_birth' => normalize_string($_POST['date_of_birth'] ?? ''),
        'gender' => normalize_string($_POST['gender'] ?? ''),
        'email' => normalize_string($_POST['email'] ?? ''),
        'phone' => normalize_string($_POST['phone'] ?? ''),
        'address' => normalize_string($_POST['address'] ?? ''),
        'department_id' => normalize_string($_POST['department_id'] ?? ''),
        'class_id' => normalize_string($_POST['class_id'] ?? ''),
        'admission_date' => normalize_string($_POST['admission_date'] ?? ''),
        'status' => normalize_string($_POST['status'] ?? 'active'),
    ];
}

function students_validate(array $formData, ?int $studentId = null): array
{
    $errors = [];

    validate_required($errors, 'roll_number', $formData['roll_number'], 'Roll number is required.');
    validate_required($errors, 'first_name', $formData['first_name'], 'First name is required.');
    validate_required($errors, 'last_name', $formData['last_name'], 'Last name is required.');
    validate_required($errors, 'date_of_birth', $formData['date_of_birth'], 'Date of birth is required.');
    validate_required($errors, 'gender', $formData['gender'], 'Gender is required.');
    validate_required($errors, 'department_id', $formData['department_id'], 'Department is required.');
    validate_required($errors, 'class_id', $formData['class_id'], 'Class is required.');
    validate_required($errors, 'admission_date', $formData['admission_date'], 'Admission date is required.');
    validate_date($errors, 'date_of_birth', $formData['date_of_birth'], 'Date of birth must be a valid date.');
    validate_date($errors, 'admission_date', $formData['admission_date'], 'Admission date must be a valid date.');
    validate_in($errors, 'gender', $formData['gender'], ['Male', 'Female', 'Other'], 'Invalid gender selected.');
    validate_in($errors, 'status', $formData['status'], ['active', 'inactive', 'graduated', 'suspended'], 'Invalid status selected.');
    validate_email($errors, 'email', $formData['email'], 'Please enter a valid email address.');
    validate_phone($errors, 'phone', $formData['phone'], 'Please enter a valid phone number.');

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

    if ($formData['roll_number'] !== '' && student_roll_exists($formData['roll_number'], $studentId)) {
        $errors['roll_number'] = 'This roll number is already in use.';
    }

    if ($formData['email'] !== '' && student_email_exists($formData['email'], $studentId)) {
        $errors['email'] = 'This student email is already in use.';
    }

    // Optional link to a Student-role login account (lets the student sign in and see their own record).
    if ($formData['user_id'] !== '') {
        $linkError = ctype_digit($formData['user_id'])
            ? student_login_link_error((int) $formData['user_id'], $studentId)
            : 'Selected login account does not exist.';

        if ($linkError !== null) {
            $errors['user_id'] = $linkError;
        }
    }

    return $errors;
}

<?php

declare(strict_types=1);

function enrollments_index(): void
{
    require_permission_guard('enrollments.manage');

    $filters = [
        'search' => normalize_string($_GET['search'] ?? ''),
        'student_id' => normalize_string($_GET['student_id'] ?? ''),
        'class_id' => normalize_string($_GET['class_id'] ?? ''),
        'subject_id' => normalize_string($_GET['subject_id'] ?? ''),
        'status' => normalize_string($_GET['status'] ?? ''),
    ];

    render('enrollments/index', [
        'pageTitle' => 'Enrollments',
        'enrollments' => find_enrollments($filters),
        'students' => find_student_options(),
        'classes' => find_classes(),
        'subjects' => find_subjects(),
        'filters' => $filters,
        'formData' => [
            'student_id' => '',
            'class_id' => '',
            'subject_id' => '',
            'status' => 'active',
        ],
        'errors' => [],
    ]);
}

function enrollments_create(): void
{
    require_permission_guard('enrollments.manage');

    if (!is_post()) {
        redirect('enrollments');
    }

    verify_csrf_or_abort();
    $formData = [
        'student_id' => normalize_string($_POST['student_id'] ?? ''),
        'class_id' => normalize_string($_POST['class_id'] ?? ''),
        'subject_id' => normalize_string($_POST['subject_id'] ?? ''),
        'status' => normalize_string($_POST['status'] ?? 'active'),
    ];
    $errors = enrollments_validate($formData);

    if (!empty($errors)) {
        render('enrollments/index', [
            'pageTitle' => 'Enrollments',
            'enrollments' => find_enrollments(),
            'students' => find_student_options(),
            'classes' => find_classes(),
            'subjects' => find_subjects(),
            'filters' => [
                'search' => '',
                'student_id' => '',
                'class_id' => '',
                'subject_id' => '',
                'status' => '',
            ],
            'formData' => $formData,
            'errors' => $errors,
        ]);
    }

    try {
        $enrollmentId = create_enrollment([
            'student_id' => (int) $formData['student_id'],
            'class_id' => (int) $formData['class_id'],
            'subject_id' => (int) $formData['subject_id'],
            'enrolled_by' => (int) auth_user()['id'],
            'status' => $formData['status'],
        ]);

        create_audit_log((int) auth_user()['id'], 'create', 'enrollments', $enrollmentId, [
            'message' => 'Created student enrollment.',
        ]);

        set_flash('success', 'Enrollment created successfully.');
        redirect('enrollments');
    } catch (Throwable $throwable) {
        error_log($throwable->getMessage());
        set_flash('danger', 'Unable to create the enrollment.');
        redirect('enrollments');
    }
}

function enrollments_delete(): void
{
    require_permission_guard('enrollments.manage');

    if (!is_post()) {
        redirect('enrollments');
    }

    verify_csrf_or_abort();
    $enrollmentId = (int) ($_POST['id'] ?? 0);
    delete_enrollment($enrollmentId);

    create_audit_log((int) auth_user()['id'], 'delete', 'enrollments', $enrollmentId, [
        'message' => 'Deleted enrollment.',
    ]);

    set_flash('success', 'Enrollment deleted.');
    redirect('enrollments');
}

function enrollments_validate(array $formData): array
{
    $errors = [];

    validate_required($errors, 'student_id', $formData['student_id'], 'Student is required.');
    validate_required($errors, 'class_id', $formData['class_id'], 'Class is required.');
    validate_required($errors, 'subject_id', $formData['subject_id'], 'Subject is required.');
    validate_in($errors, 'status', $formData['status'], ['active', 'dropped'], 'Invalid status selected.');

    $student = $formData['student_id'] !== '' ? find_student_by_id((int) $formData['student_id']) : null;
    $class = $formData['class_id'] !== '' ? find_class_by_id((int) $formData['class_id']) : null;
    $subject = $formData['subject_id'] !== '' ? find_subject_by_id((int) $formData['subject_id']) : null;

    if (!$student) {
        $errors['student_id'] = 'Selected student does not exist.';
    }

    if (!$class) {
        $errors['class_id'] = 'Selected class does not exist.';
    }

    if (!$subject) {
        $errors['subject_id'] = 'Selected subject does not exist.';
    } elseif ($class && (int) $subject['class_id'] !== (int) $class['id']) {
        $errors['subject_id'] = 'The selected subject does not belong to the chosen class.';
    }

    if ($student && $class && (int) $student['class_id'] !== (int) $class['id']) {
        $errors['class_id'] = 'The selected class does not match the student profile.';
    }

    if (
        $student
        && $class
        && $subject
        && enrollment_exists((int) $student['id'], (int) $class['id'], (int) $subject['id'])
    ) {
        $errors['general'] = 'This student is already enrolled in the selected subject.';
    }

    return $errors;
}

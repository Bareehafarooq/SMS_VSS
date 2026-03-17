<?php

declare(strict_types=1);

function marks_index(): void
{
    require_permission_guard('marks.manage');

    $currentUser = auth_user();
    $filters = [
        'search' => normalize_string($_GET['search'] ?? ''),
        'class_id' => normalize_string($_GET['class_id'] ?? ''),
        'subject_id' => normalize_string($_GET['subject_id'] ?? ''),
        'status' => normalize_string($_GET['status'] ?? ''),
    ];

    render('marks/index', [
        'pageTitle' => 'Marks Entry',
        'rows' => find_enrollments($filters, $currentUser),
        'classes' => has_role('teacher') ? [] : find_classes(),
        'subjects' => has_role('teacher') ? [] : find_subjects(),
        'assignedOptions' => has_role('teacher') ? find_assigned_class_subjects((int) $currentUser['id']) : [],
        'filters' => $filters,
    ]);
}

function marks_save(): void
{
    require_permission_guard('marks.manage');

    if (!is_post()) {
        redirect('marks');
    }

    verify_csrf_or_abort();
    $currentUser = auth_user();
    $enrollmentId = (int) ($_POST['enrollment_id'] ?? 0);
    $enrollment = find_enrollment_by_id($enrollmentId, has_role('teacher') ? $currentUser : null);

    if (!$enrollment) {
        set_flash('danger', 'Enrollment not found or not accessible.');
        redirect('marks');
    }

    if (has_role('teacher') && !teacher_can_manage_enrollment((int) $currentUser['id'], $enrollmentId)) {
        redirect('access_denied');
    }

    $marksObtained = normalize_string($_POST['marks_obtained'] ?? '');
    $maxMarks = normalize_string($_POST['max_marks'] ?? '100');
    $remarks = normalize_string($_POST['remarks'] ?? '');
    $errors = [];

    validate_required($errors, 'marks_obtained', $marksObtained, 'Marks are required.');
    validate_required($errors, 'max_marks', $maxMarks, 'Maximum marks are required.');
    validate_numeric_range($errors, 'marks_obtained', $marksObtained, 0, 1000, 'Marks must be numeric and positive.');
    validate_numeric_range($errors, 'max_marks', $maxMarks, 1, 1000, 'Maximum marks must be greater than zero.');

    if (empty($errors) && (float) $marksObtained > (float) $maxMarks) {
        $errors['marks_obtained'] = 'Marks cannot exceed the maximum marks.';
    }

    if (!empty($errors)) {
        set_flash('danger', reset($errors));
        redirect('marks');
    }

    try {
        save_mark([
            'enrollment_id' => $enrollmentId,
            'teacher_user_id' => (int) $currentUser['id'],
            'marks_obtained' => (float) $marksObtained,
            'max_marks' => (float) $maxMarks,
            'remarks' => $remarks !== '' ? $remarks : null,
        ]);

        create_audit_log((int) $currentUser['id'], 'update', 'marks', $enrollmentId, [
            'message' => 'Saved marks for enrollment.',
            'marks_obtained' => (float) $marksObtained,
        ]);

        set_flash('success', 'Marks saved successfully.');
    } catch (Throwable $throwable) {
        error_log($throwable->getMessage());
        set_flash('danger', 'Unable to save the marks right now.');
    }

    redirect('marks');
}

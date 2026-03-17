<?php

declare(strict_types=1);

function teacher_assignments_index(): void
{
    require_permission_guard('teacher_assignments.manage');

    $formData = [
        'teacher_user_id' => '',
        'class_id' => '',
        'subject_id' => '',
    ];
    $errors = [];

    if (is_post()) {
        verify_csrf_or_abort();
        $formData = [
            'teacher_user_id' => normalize_string($_POST['teacher_user_id'] ?? ''),
            'class_id' => normalize_string($_POST['class_id'] ?? ''),
            'subject_id' => normalize_string($_POST['subject_id'] ?? ''),
        ];
        $errors = teacher_assignments_validate($formData);

        if (empty($errors)) {
            try {
                $assignmentId = create_teacher_assignment([
                    'teacher_user_id' => (int) $formData['teacher_user_id'],
                    'class_id' => (int) $formData['class_id'],
                    'subject_id' => (int) $formData['subject_id'],
                    'assigned_by' => (int) auth_user()['id'],
                ]);

                create_audit_log((int) auth_user()['id'], 'create', 'teacher_assignments', $assignmentId, [
                    'message' => 'Assigned teacher to class and subject.',
                ]);

                set_flash('success', 'Teacher assignment created successfully.');
                redirect('teacher_assignments');
            } catch (Throwable $throwable) {
                error_log($throwable->getMessage());
                $errors['general'] = 'Unable to create the teacher assignment.';
            }
        }
    }

    render('teacher_assignments/index', [
        'pageTitle' => 'Teacher Assignments',
        'assignments' => find_teacher_assignments(),
        'teachers' => find_teacher_users(),
        'classes' => find_classes(),
        'subjects' => find_subjects(),
        'formData' => $formData,
        'errors' => $errors,
    ]);
}

function teacher_assignments_delete(): void
{
    require_permission_guard('teacher_assignments.manage');

    if (!is_post()) {
        redirect('teacher_assignments');
    }

    verify_csrf_or_abort();
    $assignmentId = (int) ($_POST['id'] ?? 0);
    delete_teacher_assignment($assignmentId);

    create_audit_log((int) auth_user()['id'], 'delete', 'teacher_assignments', $assignmentId, [
        'message' => 'Removed teacher assignment.',
    ]);

    set_flash('success', 'Teacher assignment removed.');
    redirect('teacher_assignments');
}

function teacher_assignments_validate(array $formData): array
{
    $errors = [];

    validate_required($errors, 'teacher_user_id', $formData['teacher_user_id'], 'Teacher is required.');
    validate_required($errors, 'class_id', $formData['class_id'], 'Class is required.');
    validate_required($errors, 'subject_id', $formData['subject_id'], 'Subject is required.');

    $teacher = $formData['teacher_user_id'] !== '' ? find_user_by_id((int) $formData['teacher_user_id']) : null;
    $class = $formData['class_id'] !== '' ? find_class_by_id((int) $formData['class_id']) : null;
    $subject = $formData['subject_id'] !== '' ? find_subject_by_id((int) $formData['subject_id']) : null;

    if (!$teacher || $teacher['role_slug'] !== 'teacher' || $teacher['status'] !== 'active') {
        $errors['teacher_user_id'] = 'Selected teacher is invalid or inactive.';
    }

    if (!$class) {
        $errors['class_id'] = 'Selected class does not exist.';
    }

    if (!$subject) {
        $errors['subject_id'] = 'Selected subject does not exist.';
    } elseif ($class && (int) $subject['class_id'] !== (int) $class['id']) {
        $errors['subject_id'] = 'The selected subject does not belong to the chosen class.';
    }

    if (
        $formData['teacher_user_id'] !== ''
        && $formData['class_id'] !== ''
        && $formData['subject_id'] !== ''
        && teacher_assignment_exists((int) $formData['teacher_user_id'], (int) $formData['class_id'], (int) $formData['subject_id'])
    ) {
        $errors['general'] = 'This teacher is already assigned to the selected class and subject.';
    }

    return $errors;
}

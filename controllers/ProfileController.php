<?php

declare(strict_types=1);

function profile_index(): void
{
    require_permission_guard('profile.view_own');

    $currentUser = auth_user();
    $studentProfile = find_student_by_user_id((int) $currentUser['id']);

    render('profile/index', [
        'pageTitle' => 'My Profile',
        'user' => $currentUser,
        'studentProfile' => $studentProfile,
        'studentMarks' => $studentProfile ? find_marks_for_student((int) $studentProfile['id'], $currentUser) : [],
        'studentEnrollments' => $studentProfile ? find_enrollments(['student_id' => (int) $studentProfile['id']], $currentUser) : [],
        'teacherAssignments' => has_role('teacher') ? find_teacher_assignments((int) $currentUser['id']) : [],
    ]);
}

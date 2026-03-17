<?php

declare(strict_types=1);

function dashboard_index(): void
{
    ensure_authenticated();
    require_permission_guard('dashboard.view');

    $currentUser = auth_user();
    $studentProfile = null;
    $studentMarks = [];
    $teacherAssignments = [];

    if ($currentUser['role_slug'] === 'student') {
        $studentProfile = find_student_by_user_id((int) $currentUser['id']);
        if ($studentProfile) {
            $studentMarks = find_marks_for_student((int) $studentProfile['id'], $currentUser);
        }
    }

    if ($currentUser['role_slug'] === 'teacher') {
        $teacherAssignments = find_teacher_assignments((int) $currentUser['id']);
    }

    render('dashboard/index', [
        'pageTitle' => 'Dashboard',
        'stats' => find_dashboard_stats($currentUser),
        'recentStudents' => find_recent_students(5, $currentUser['role_slug'] === 'student' ? $currentUser : ($currentUser['role_slug'] === 'teacher' ? $currentUser : null)),
        'recentLogs' => $currentUser['role_slug'] === 'student' ? [] : find_recent_audit_logs(8),
        'studentProfile' => $studentProfile,
        'studentMarks' => $studentMarks,
        'teacherAssignments' => $teacherAssignments,
    ]);
}

<?php

declare(strict_types=1);

function reports_index(): void
{
    require_permission_guard('reports.view');

    $studentId = (int) ($_GET['student_id'] ?? 0);
    $student = $studentId > 0 ? find_student_by_id($studentId) : null;

    render('reports/index', [
        'pageTitle' => 'Reports',
        'studentsByDepartment' => find_student_counts_by_department(),
        'studentsByClass' => find_student_counts_by_class(),
        'studentOptions' => find_student_options(),
        'selectedStudent' => $student,
        'marksReport' => $student ? find_marks_for_student((int) $student['id'], auth_user()) : [],
        'recentLogs' => find_recent_audit_logs(12),
    ]);
}

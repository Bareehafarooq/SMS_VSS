<?php

declare(strict_types=1);

function find_dashboard_stats(array $user): array
{
    if ($user['role_slug'] === 'teacher') {
        return [
            [
                'label' => 'Assigned Students',
                'value' => count_teacher_students((int) $user['id']),
                'icon' => 'bi-people',
                'route' => 'students',
                'permission' => 'students.view',
            ],
            [
                'label' => 'Assigned Subjects',
                'value' => count_teacher_assignments_for_teacher((int) $user['id']),
                'icon' => 'bi-journal-bookmark',
            ],
            [
                'label' => 'Marks Entered',
                'value' => count_marks_entered_by_teacher((int) $user['id']),
                'icon' => 'bi-pencil-square',
                'route' => 'marks',
                'permission' => 'marks.manage',
            ],
        ];
    }

    if ($user['role_slug'] === 'student') {
        $student = find_student_by_user_id((int) $user['id']);
        $studentId = $student ? (int) $student['id'] : 0;

        return [
            [
                'label' => 'My Enrollments',
                'value' => $studentId > 0 ? count_student_enrollments($studentId) : 0,
                'icon' => 'bi-journal-check',
            ],
            [
                'label' => 'Published Marks',
                'value' => $studentId > 0 ? count_marks_for_student($studentId) : 0,
                'icon' => 'bi-award',
            ],
            [
                'label' => 'Current Class',
                'value' => $student ? ('Sem ' . $student['semester_number']) : '-',
                'icon' => 'bi-mortarboard',
            ],
        ];
    }

    return [
        [
            'label' => 'Total Students',
            'value' => count_students(),
            'icon' => 'bi-people-fill',
            'route' => 'students',
            'permission' => 'students.view',
        ],
        [
            'label' => 'Total Teachers',
            'value' => count_users_by_role_slug('teacher'),
            'icon' => 'bi-person-video3',
            'route' => 'users',
            'permission' => 'users.manage',
        ],
        [
            'label' => 'Total Staff',
            'value' => count_users_by_role_slug('staff'),
            'icon' => 'bi-person-badge',
            'route' => 'users',
            'permission' => 'users.manage',
        ],
        [
            'label' => 'Total Departments',
            'value' => count(find_departments()),
            'icon' => 'bi-building',
            'route' => 'departments',
            'permission' => 'departments.manage',
        ],
        [
            'label' => 'Active Users',
            'value' => count_active_users(),
            'icon' => 'bi-shield-check',
            'route' => 'users',
            'permission' => 'users.manage',
        ],
    ];
}

/**
 * Extra figures for the admin / staff dashboard: students by status,
 * students by department and how many students were added this month.
 * Uses existing model functions where possible.
 */
function find_admin_dashboard_insights(): array
{
    $statement = db()->query(
        "SELECT COUNT(*)
         FROM students
         WHERE deleted_at IS NULL
           AND created_at >= DATE_FORMAT(CURRENT_DATE, '%Y-%m-01')"
    );

    return [
        'statusCounts' => count_students_by_status(),
        'departmentCounts' => find_student_counts_by_department(),
        'newThisMonth' => (int) $statement->fetchColumn(),
    ];
}

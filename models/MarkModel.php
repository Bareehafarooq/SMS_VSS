<?php

declare(strict_types=1);

function save_mark(array $data): void
{
    $grade = grade_from_score((float) $data['marks_obtained'], (float) $data['max_marks']);

    $statement = db()->prepare(
        'INSERT INTO marks (enrollment_id, teacher_user_id, marks_obtained, max_marks, grade, remarks)
         VALUES (:enrollment_id, :teacher_user_id, :marks_obtained, :max_marks, :grade, :remarks)
         ON DUPLICATE KEY UPDATE
             teacher_user_id = VALUES(teacher_user_id),
             marks_obtained = VALUES(marks_obtained),
             max_marks = VALUES(max_marks),
             grade = VALUES(grade),
             remarks = VALUES(remarks)'
    );
    $statement->execute([
        'enrollment_id' => $data['enrollment_id'],
        'teacher_user_id' => $data['teacher_user_id'],
        'marks_obtained' => $data['marks_obtained'],
        'max_marks' => $data['max_marks'],
        'grade' => $grade,
        'remarks' => $data['remarks'],
    ]);
}

function find_marks_for_student(int $studentId, ?array $user = null): array
{
    $sql = 'SELECT e.id AS enrollment_id,
                   sub.name AS subject_name,
                   sub.code AS subject_code,
                   c.name AS class_name,
                   c.semester_number,
                   c.section,
                   e.status AS enrollment_status,
                   m.marks_obtained,
                   m.max_marks,
                   m.grade,
                   m.remarks,
                   m.updated_at,
                   teacher.full_name AS teacher_name
            FROM enrollments e
            INNER JOIN subjects sub ON sub.id = e.subject_id
            INNER JOIN classes c ON c.id = e.class_id
            LEFT JOIN marks m ON m.enrollment_id = e.id
            LEFT JOIN users teacher ON teacher.id = m.teacher_user_id
            WHERE e.student_id = :student_id';
    $params = ['student_id' => $studentId];

    if ($user !== null && $user['role_slug'] === 'teacher') {
        $sql .= ' AND EXISTS (
            SELECT 1
            FROM teacher_assignments ta
            WHERE ta.teacher_user_id = :teacher_user_id
              AND ta.class_id = e.class_id
              AND ta.subject_id = e.subject_id
        )';
        $params['teacher_user_id'] = (int) $user['id'];
    }

    $sql .= ' ORDER BY c.semester_number, sub.name';

    $statement = db()->prepare(
        $sql
    );
    $statement->execute($params);

    return $statement->fetchAll();
}

function count_marks_entered_by_teacher(int $teacherUserId): int
{
    $statement = db()->prepare('SELECT COUNT(*) FROM marks WHERE teacher_user_id = :teacher_user_id');
    $statement->execute(['teacher_user_id' => $teacherUserId]);

    return (int) $statement->fetchColumn();
}

function count_marks_for_student(int $studentId): int
{
    $statement = db()->prepare(
        'SELECT COUNT(*)
         FROM marks m
         INNER JOIN enrollments e ON e.id = m.enrollment_id
         WHERE e.student_id = :student_id'
    );
    $statement->execute(['student_id' => $studentId]);

    return (int) $statement->fetchColumn();
}

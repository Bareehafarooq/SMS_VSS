<?php

declare(strict_types=1);

function enrollment_visibility_sql(?array $user): array
{
    if ($user === null) {
        return ['', []];
    }

    if ($user['role_slug'] === 'teacher') {
        return [
            ' AND EXISTS (
                SELECT 1
                FROM teacher_assignments ta
                WHERE ta.teacher_user_id = :teacher_user_id
                  AND ta.class_id = e.class_id
                  AND ta.subject_id = e.subject_id
            )',
            ['teacher_user_id' => (int) $user['id']],
        ];
    }

    if ($user['role_slug'] === 'student') {
        return [
            ' AND st.user_id = :student_user_id',
            ['student_user_id' => (int) $user['id']],
        ];
    }

    return ['', []];
}

function find_teacher_assignments(?int $teacherUserId = null): array
{
    $sql = 'SELECT ta.*,
                   u.full_name AS teacher_name,
                   c.name AS class_name,
                   c.semester_number,
                   c.section,
                   s.name AS subject_name,
                   s.code AS subject_code,
                   d.name AS department_name
            FROM teacher_assignments ta
            INNER JOIN users u ON u.id = ta.teacher_user_id
            INNER JOIN classes c ON c.id = ta.class_id
            INNER JOIN subjects s ON s.id = ta.subject_id
            INNER JOIN departments d ON d.id = c.department_id
            WHERE 1 = 1';
    $params = [];

    if ($teacherUserId !== null) {
        $sql .= ' AND ta.teacher_user_id = :teacher_user_id';
        $params['teacher_user_id'] = $teacherUserId;
    }

    $sql .= ' ORDER BY u.full_name, d.name, c.semester_number, s.name';

    $statement = db()->prepare($sql);
    $statement->execute($params);

    return $statement->fetchAll();
}

function teacher_assignment_exists(int $teacherUserId, int $classId, int $subjectId): bool
{
    $statement = db()->prepare(
        'SELECT COUNT(*)
         FROM teacher_assignments
         WHERE teacher_user_id = :teacher_user_id
           AND class_id = :class_id
           AND subject_id = :subject_id'
    );
    $statement->execute([
        'teacher_user_id' => $teacherUserId,
        'class_id' => $classId,
        'subject_id' => $subjectId,
    ]);

    return (int) $statement->fetchColumn() > 0;
}

function create_teacher_assignment(array $data): int
{
    $statement = db()->prepare(
        'INSERT INTO teacher_assignments (teacher_user_id, class_id, subject_id, assigned_by)
         VALUES (:teacher_user_id, :class_id, :subject_id, :assigned_by)'
    );
    $statement->execute([
        'teacher_user_id' => $data['teacher_user_id'],
        'class_id' => $data['class_id'],
        'subject_id' => $data['subject_id'],
        'assigned_by' => $data['assigned_by'],
    ]);

    return (int) db()->lastInsertId();
}

function delete_teacher_assignment(int $id): void
{
    $statement = db()->prepare('DELETE FROM teacher_assignments WHERE id = :id');
    $statement->execute(['id' => $id]);
}

function find_assigned_class_subjects(int $teacherUserId): array
{
    $statement = db()->prepare(
        'SELECT ta.class_id, ta.subject_id, c.name AS class_name, c.semester_number, c.section, s.name AS subject_name
         FROM teacher_assignments ta
         INNER JOIN classes c ON c.id = ta.class_id
         INNER JOIN subjects s ON s.id = ta.subject_id
         WHERE ta.teacher_user_id = :teacher_user_id
         ORDER BY c.semester_number, s.name'
    );
    $statement->execute(['teacher_user_id' => $teacherUserId]);

    return $statement->fetchAll();
}

function find_enrollments(array $filters = [], ?array $user = null): array
{
    $sql = 'SELECT e.*,
                   st.roll_number,
                   st.first_name,
                   st.last_name,
                   st.status AS student_status,
                   c.name AS class_name,
                   c.semester_number,
                   c.section,
                   sub.name AS subject_name,
                   sub.code AS subject_code,
                   d.name AS department_name,
                   m.id AS mark_id,
                   m.marks_obtained,
                   m.max_marks,
                   m.grade,
                   m.remarks,
                   teacher.full_name AS mark_teacher_name
            FROM enrollments e
            INNER JOIN students st ON st.id = e.student_id AND st.deleted_at IS NULL
            INNER JOIN classes c ON c.id = e.class_id
            INNER JOIN departments d ON d.id = c.department_id
            INNER JOIN subjects sub ON sub.id = e.subject_id
            LEFT JOIN marks m ON m.enrollment_id = e.id
            LEFT JOIN users teacher ON teacher.id = m.teacher_user_id
            WHERE 1 = 1';
    $params = [];

    if (!empty($filters['search'])) {
        $sql .= ' AND (
            st.roll_number LIKE :search_roll
            OR CONCAT(st.first_name, " ", st.last_name) LIKE :search_name
            OR sub.name LIKE :search_subject
        )';
        $searchValue = '%' . $filters['search'] . '%';
        $params['search_roll'] = $searchValue;
        $params['search_name'] = $searchValue;
        $params['search_subject'] = $searchValue;
    }

    if (!empty($filters['student_id'])) {
        $sql .= ' AND e.student_id = :student_id';
        $params['student_id'] = (int) $filters['student_id'];
    }

    if (!empty($filters['class_id'])) {
        $sql .= ' AND e.class_id = :class_id';
        $params['class_id'] = (int) $filters['class_id'];
    }

    if (!empty($filters['subject_id'])) {
        $sql .= ' AND e.subject_id = :subject_id';
        $params['subject_id'] = (int) $filters['subject_id'];
    }

    if (!empty($filters['status'])) {
        $sql .= ' AND e.status = :status';
        $params['status'] = $filters['status'];
    }

    [$visibilitySql, $visibilityParams] = enrollment_visibility_sql($user);
    $sql .= $visibilitySql;
    $params = array_merge($params, $visibilityParams);
    $sql .= ' ORDER BY e.updated_at DESC, st.roll_number';

    $statement = db()->prepare($sql);
    $statement->execute($params);

    return $statement->fetchAll();
}

function find_enrollment_by_id(int $id, ?array $user = null): ?array
{
    $sql = 'SELECT e.*,
                   st.roll_number,
                   st.first_name,
                   st.last_name,
                   st.status AS student_status,
                   c.name AS class_name,
                   c.semester_number,
                   c.section,
                   sub.name AS subject_name,
                   sub.code AS subject_code,
                   d.name AS department_name,
                   m.id AS mark_id,
                   m.marks_obtained,
                   m.max_marks,
                   m.grade,
                   m.remarks,
                   teacher.full_name AS mark_teacher_name
            FROM enrollments e
            INNER JOIN students st ON st.id = e.student_id AND st.deleted_at IS NULL
            INNER JOIN classes c ON c.id = e.class_id
            INNER JOIN departments d ON d.id = c.department_id
            INNER JOIN subjects sub ON sub.id = e.subject_id
            LEFT JOIN marks m ON m.enrollment_id = e.id
            LEFT JOIN users teacher ON teacher.id = m.teacher_user_id
            WHERE e.id = :id';
    $params = ['id' => $id];

    [$visibilitySql, $visibilityParams] = enrollment_visibility_sql($user);
    $sql .= $visibilitySql . ' LIMIT 1';
    $params = array_merge($params, $visibilityParams);

    $statement = db()->prepare($sql);
    $statement->execute($params);
    $row = $statement->fetch();

    return $row ?: null;
}

function enrollment_exists(int $studentId, int $classId, int $subjectId): bool
{
    $statement = db()->prepare(
        'SELECT COUNT(*)
         FROM enrollments
         WHERE student_id = :student_id
           AND class_id = :class_id
           AND subject_id = :subject_id'
    );
    $statement->execute([
        'student_id' => $studentId,
        'class_id' => $classId,
        'subject_id' => $subjectId,
    ]);

    return (int) $statement->fetchColumn() > 0;
}

function create_enrollment(array $data): int
{
    $statement = db()->prepare(
        'INSERT INTO enrollments (student_id, class_id, subject_id, enrolled_by, status)
         VALUES (:student_id, :class_id, :subject_id, :enrolled_by, :status)'
    );
    $statement->execute([
        'student_id' => $data['student_id'],
        'class_id' => $data['class_id'],
        'subject_id' => $data['subject_id'],
        'enrolled_by' => $data['enrolled_by'],
        'status' => $data['status'],
    ]);

    return (int) db()->lastInsertId();
}

function delete_enrollment(int $id): void
{
    $statement = db()->prepare('DELETE FROM enrollments WHERE id = :id');
    $statement->execute(['id' => $id]);
}

function teacher_can_manage_enrollment(int $teacherUserId, int $enrollmentId): bool
{
    $statement = db()->prepare(
        'SELECT COUNT(*)
         FROM enrollments e
         INNER JOIN teacher_assignments ta
             ON ta.class_id = e.class_id
            AND ta.subject_id = e.subject_id
         WHERE e.id = :enrollment_id
           AND ta.teacher_user_id = :teacher_user_id'
    );
    $statement->execute([
        'enrollment_id' => $enrollmentId,
        'teacher_user_id' => $teacherUserId,
    ]);

    return (int) $statement->fetchColumn() > 0;
}

function count_teacher_assignments_for_teacher(int $teacherUserId): int
{
    $statement = db()->prepare('SELECT COUNT(*) FROM teacher_assignments WHERE teacher_user_id = :teacher_user_id');
    $statement->execute(['teacher_user_id' => $teacherUserId]);

    return (int) $statement->fetchColumn();
}

function count_teacher_students(int $teacherUserId): int
{
    $statement = db()->prepare(
        'SELECT COUNT(DISTINCT e.student_id)
         FROM enrollments e
         INNER JOIN teacher_assignments ta
             ON ta.class_id = e.class_id
            AND ta.subject_id = e.subject_id
         WHERE ta.teacher_user_id = :teacher_user_id'
    );
    $statement->execute(['teacher_user_id' => $teacherUserId]);

    return (int) $statement->fetchColumn();
}

function count_student_enrollments(int $studentId): int
{
    $statement = db()->prepare(
        "SELECT COUNT(*)
         FROM enrollments
         WHERE student_id = :student_id
           AND status = 'active'"
    );
    $statement->execute(['student_id' => $studentId]);

    return (int) $statement->fetchColumn();
}

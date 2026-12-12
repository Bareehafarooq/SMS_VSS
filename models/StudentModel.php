<?php

declare(strict_types=1);

function student_visibility_sql(?array $user): array
{
    if ($user === null) {
        return ['', []];
    }

    if ($user['role_slug'] === 'teacher') {
        return [
            ' AND EXISTS (
                SELECT 1
                FROM enrollments e
                INNER JOIN teacher_assignments ta
                    ON ta.class_id = e.class_id
                   AND ta.subject_id = e.subject_id
                WHERE e.student_id = s.id
                  AND ta.teacher_user_id = :teacher_user_id
            )',
            ['teacher_user_id' => (int) $user['id']],
        ];
    }

    if ($user['role_slug'] === 'student') {
        return [
            ' AND s.user_id = :student_user_id',
            ['student_user_id' => (int) $user['id']],
        ];
    }

    return ['', []];
}

/**
 * Builds the WHERE fragment for the student list filters (search, department,
 * class, status). Shared by the list, the count and the status summary so
 * they always agree. Search now also matches the student's email.
 */
function student_filter_sql(array $filters, bool $includeStatus = true): array
{
    $sql = '';
    $params = [];

    if (!empty($filters['search'])) {
        $sql .= ' AND (
            s.roll_number LIKE :search_roll
            OR CONCAT(s.first_name, " ", s.last_name) LIKE :search_name
            OR d.name LIKE :search_department
            OR s.email LIKE :search_email
        )';
        $searchValue = '%' . $filters['search'] . '%';
        $params['search_roll'] = $searchValue;
        $params['search_name'] = $searchValue;
        $params['search_department'] = $searchValue;
        $params['search_email'] = $searchValue;
    }

    if (!empty($filters['department_id'])) {
        $sql .= ' AND s.department_id = :department_id';
        $params['department_id'] = (int) $filters['department_id'];
    }

    if (!empty($filters['class_id'])) {
        $sql .= ' AND s.class_id = :class_id';
        $params['class_id'] = (int) $filters['class_id'];
    }

    if ($includeStatus && !empty($filters['status'])) {
        $sql .= ' AND s.status = :status';
        $params['status'] = $filters['status'];
    }

    return [$sql, $params];
}

/**
 * Whitelisted sort options for the student list. Only these keys can reach
 * the ORDER BY clause, so user input is never placed into SQL directly.
 */
function student_sort_options(): array
{
    return [
        'roll_number' => 's.roll_number',
        'name' => 's.first_name, s.last_name',
        'department' => 'department_name',
        'admission_date' => 's.admission_date',
        'created_at' => 's.created_at',
    ];
}

function student_order_sql(string $sort, string $direction): string
{
    $options = student_sort_options();
    $column = $options[$sort] ?? $options['created_at'];
    $direction = strtolower($direction) === 'asc' ? 'ASC' : 'DESC';

    // Apply the direction to every column in the sort key, then add a stable tie-breaker.
    $parts = array_map(static fn (string $part): string => trim($part) . ' ' . $direction, explode(',', $column));

    return ' ORDER BY ' . implode(', ', $parts) . ', s.id ' . $direction;
}

function count_students(array $filters = [], ?array $user = null): int
{
    $sql = 'SELECT COUNT(DISTINCT s.id)
            FROM students s
            INNER JOIN departments d ON d.id = s.department_id
            INNER JOIN classes c ON c.id = s.class_id
            WHERE s.deleted_at IS NULL';
    $params = [];

    [$visibilitySql, $visibilityParams] = student_visibility_sql($user);
    $sql .= $visibilitySql;
    $params = array_merge($params, $visibilityParams);

    [$filterSql, $filterParams] = student_filter_sql($filters);
    $sql .= $filterSql;
    $params = array_merge($params, $filterParams);

    $statement = db()->prepare($sql);
    $statement->execute($params);

    return (int) $statement->fetchColumn();
}

function find_students_paginated(array $filters, int $limit, int $offset, ?array $user = null, string $sort = 'created_at', string $direction = 'desc'): array
{
    $sql = 'SELECT DISTINCT s.*,
                   d.name AS department_name,
                   c.name AS class_name,
                   c.semester_number,
                   c.section
            FROM students s
            INNER JOIN departments d ON d.id = s.department_id
            INNER JOIN classes c ON c.id = s.class_id
            WHERE s.deleted_at IS NULL';
    $params = [];

    [$visibilitySql, $visibilityParams] = student_visibility_sql($user);
    $sql .= $visibilitySql;
    $params = array_merge($params, $visibilityParams);

    [$filterSql, $filterParams] = student_filter_sql($filters);
    $sql .= $filterSql;
    $params = array_merge($params, $filterParams);

    $sql .= student_order_sql($sort, $direction) . ' LIMIT :limit_rows OFFSET :offset_rows';

    $statement = db()->prepare($sql);
    foreach ($params as $key => $value) {
        $statement->bindValue(':' . $key, $value);
    }
    $statement->bindValue(':limit_rows', $limit, PDO::PARAM_INT);
    $statement->bindValue(':offset_rows', $offset, PDO::PARAM_INT);
    $statement->execute();

    return $statement->fetchAll();
}

function find_students_for_export(array $filters = [], ?array $user = null, string $sort = 'created_at', string $direction = 'desc'): array
{
    $totalRows = count_students($filters, $user);

    return find_students_paginated($filters, max($totalRows, 1), 0, $user, $sort, $direction);
}

function find_student_by_id(int $id, ?array $user = null): ?array
{
    $sql = 'SELECT s.*,
                   d.name AS department_name,
                   c.name AS class_name,
                   c.semester_number,
                   c.section,
                   lu.username AS login_username,
                   lu.status AS login_status
            FROM students s
            INNER JOIN departments d ON d.id = s.department_id
            INNER JOIN classes c ON c.id = s.class_id
            LEFT JOIN users lu ON lu.id = s.user_id
            WHERE s.id = :id
              AND s.deleted_at IS NULL';
    $params = ['id' => $id];

    [$visibilitySql, $visibilityParams] = student_visibility_sql($user);
    $sql .= $visibilitySql . ' LIMIT 1';
    $params = array_merge($params, $visibilityParams);

    $statement = db()->prepare($sql);
    $statement->execute($params);
    $student = $statement->fetch();

    return $student ?: null;
}

function find_student_by_user_id(int $userId): ?array
{
    $statement = db()->prepare(
        'SELECT s.*,
                d.name AS department_name,
                c.name AS class_name,
                c.semester_number,
                c.section
         FROM students s
         INNER JOIN departments d ON d.id = s.department_id
         INNER JOIN classes c ON c.id = s.class_id
         WHERE s.user_id = :user_id
           AND s.deleted_at IS NULL
         LIMIT 1'
    );
    $statement->execute(['user_id' => $userId]);
    $student = $statement->fetch();

    return $student ?: null;
}

function find_student_options(): array
{
    $statement = db()->query(
        "SELECT id, roll_number, first_name, last_name
         FROM students
         WHERE deleted_at IS NULL
         ORDER BY roll_number"
    );

    return $statement->fetchAll();
}

function create_student(array $data): int
{
    $statement = db()->prepare(
        'INSERT INTO students (
            user_id, roll_number, first_name, last_name, date_of_birth, gender,
            email, phone, address, department_id, class_id, admission_date, status
         ) VALUES (
            :user_id, :roll_number, :first_name, :last_name, :date_of_birth, :gender,
            :email, :phone, :address, :department_id, :class_id, :admission_date, :status
         )'
    );
    $statement->execute([
        'user_id' => $data['user_id'],
        'roll_number' => $data['roll_number'],
        'first_name' => $data['first_name'],
        'last_name' => $data['last_name'],
        'date_of_birth' => $data['date_of_birth'],
        'gender' => $data['gender'],
        'email' => $data['email'],
        'phone' => $data['phone'],
        'address' => $data['address'],
        'department_id' => $data['department_id'],
        'class_id' => $data['class_id'],
        'admission_date' => $data['admission_date'],
        'status' => $data['status'],
    ]);

    return (int) db()->lastInsertId();
}

function update_student(int $id, array $data): void
{
    $statement = db()->prepare(
        'UPDATE students
         SET user_id = :user_id,
             roll_number = :roll_number,
             first_name = :first_name,
             last_name = :last_name,
             date_of_birth = :date_of_birth,
             gender = :gender,
             email = :email,
             phone = :phone,
             address = :address,
             department_id = :department_id,
             class_id = :class_id,
             admission_date = :admission_date,
             status = :status
         WHERE id = :id'
    );
    $statement->execute([
        'user_id' => $data['user_id'],
        'roll_number' => $data['roll_number'],
        'first_name' => $data['first_name'],
        'last_name' => $data['last_name'],
        'date_of_birth' => $data['date_of_birth'],
        'gender' => $data['gender'],
        'email' => $data['email'],
        'phone' => $data['phone'],
        'address' => $data['address'],
        'department_id' => $data['department_id'],
        'class_id' => $data['class_id'],
        'admission_date' => $data['admission_date'],
        'status' => $data['status'],
        'id' => $id,
    ]);
}

function soft_delete_student(int $id, int $deletedBy): void
{
    $statement = db()->prepare(
        'UPDATE students
         SET deleted_at = NOW(), deleted_by = :deleted_by
         WHERE id = :id'
    );
    $statement->execute([
        'deleted_by' => $deletedBy,
        'id' => $id,
    ]);
}

function student_roll_exists(string $rollNumber, ?int $excludeId = null): bool
{
    $sql = 'SELECT COUNT(*) FROM students WHERE roll_number = :roll_number';
    $params = ['roll_number' => $rollNumber];

    if ($excludeId !== null) {
        $sql .= ' AND id <> :exclude_id';
        $params['exclude_id'] = $excludeId;
    }

    $statement = db()->prepare($sql);
    $statement->execute($params);

    return (int) $statement->fetchColumn() > 0;
}

function student_email_exists(string $email, ?int $excludeId = null): bool
{
    $sql = 'SELECT COUNT(*) FROM students WHERE email = :email';
    $params = ['email' => $email];

    if ($excludeId !== null) {
        $sql .= ' AND id <> :exclude_id';
        $params['exclude_id'] = $excludeId;
    }

    $statement = db()->prepare($sql);
    $statement->execute($params);

    return (int) $statement->fetchColumn() > 0;
}

function find_recent_students(int $limit = 5, ?array $user = null): array
{
    $totalRows = max($limit, 1);

    return find_students_paginated([], $totalRows, 0, $user);
}

function find_student_counts_by_department(): array
{
    $statement = db()->query(
        'SELECT d.name AS department_name, COUNT(s.id) AS total_students
         FROM departments d
         LEFT JOIN students s ON s.department_id = d.id AND s.deleted_at IS NULL
         GROUP BY d.id, d.name
         ORDER BY total_students DESC, d.name'
    );

    return $statement->fetchAll();
}

function find_student_counts_by_class(): array
{
    $statement = db()->query(
        'SELECT c.name AS class_name,
                c.semester_number,
                c.section,
                d.name AS department_name,
                COUNT(s.id) AS total_students
         FROM classes c
         INNER JOIN departments d ON d.id = c.department_id
         LEFT JOIN students s ON s.class_id = c.id AND s.deleted_at IS NULL
         GROUP BY c.id, c.name, c.semester_number, c.section, d.name
         ORDER BY d.name, c.semester_number, c.section'
    );

    return $statement->fetchAll();
}

/**
 * Number of students per status (active, inactive, graduated, suspended),
 * respecting the current search/department/class filters and the user's
 * visibility scope. The status filter itself is ignored so every chip
 * shows its own total.
 */
function count_students_by_status(array $filters = [], ?array $user = null): array
{
    $counts = ['active' => 0, 'inactive' => 0, 'graduated' => 0, 'suspended' => 0];

    $sql = 'SELECT s.status, COUNT(DISTINCT s.id) AS total
            FROM students s
            INNER JOIN departments d ON d.id = s.department_id
            INNER JOIN classes c ON c.id = s.class_id
            WHERE s.deleted_at IS NULL';

    [$visibilitySql, $params] = student_visibility_sql($user);
    $sql .= $visibilitySql;

    [$filterSql, $filterParams] = student_filter_sql($filters, false);
    $sql .= $filterSql . ' GROUP BY s.status';
    $params = array_merge($params, $filterParams);

    $statement = db()->prepare($sql);
    $statement->execute($params);

    foreach ($statement->fetchAll() as $row) {
        $counts[$row['status']] = (int) $row['total'];
    }

    return $counts;
}

/**
 * Login accounts (users with the Student role) that can be linked to a
 * student record. An account already linked to another student is left
 * out; the account already linked to $studentId (when editing) is kept.
 */
function find_student_login_options(?int $studentId = null): array
{
    $statement = db()->prepare(
        "SELECT u.id, u.full_name, u.username, u.status
         FROM users u
         INNER JOIN roles r ON r.id = u.role_id
         WHERE r.slug = 'student'
           AND NOT EXISTS (
               SELECT 1 FROM students s
               WHERE s.user_id = u.id
                 AND s.id <> :student_id
           )
         ORDER BY u.full_name"
    );
    $statement->execute(['student_id' => $studentId ?? 0]);

    return $statement->fetchAll();
}

/**
 * Returns an error message when $userId cannot be linked to the student,
 * or null when the link is allowed.
 */
function student_login_link_error(int $userId, ?int $studentId = null): ?string
{
    $statement = db()->prepare(
        "SELECT r.slug,
                (SELECT COUNT(*) FROM students s WHERE s.user_id = u.id AND s.id <> :student_id) AS linked_elsewhere
         FROM users u
         INNER JOIN roles r ON r.id = u.role_id
         WHERE u.id = :user_id
         LIMIT 1"
    );
    $statement->execute(['user_id' => $userId, 'student_id' => $studentId ?? 0]);
    $row = $statement->fetch();

    if (!$row) {
        return 'Selected login account does not exist.';
    }

    if ($row['slug'] !== 'student') {
        return 'Only accounts with the Student role can be linked to a student record.';
    }

    if ((int) $row['linked_elsewhere'] > 0) {
        return 'This login account is already linked to another student record.';
    }

    return null;
}

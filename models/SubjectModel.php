<?php

declare(strict_types=1);

function find_subjects(?int $classId = null, ?int $departmentId = null, ?string $status = null): array
{
    $sql = 'SELECT s.*, d.name AS department_name, c.name AS class_name, c.semester_number, c.section
            FROM subjects s
            INNER JOIN departments d ON d.id = s.department_id
            INNER JOIN classes c ON c.id = s.class_id
            WHERE 1 = 1';
    $params = [];

    if ($classId !== null) {
        $sql .= ' AND s.class_id = :class_id';
        $params['class_id'] = $classId;
    }

    if ($departmentId !== null) {
        $sql .= ' AND s.department_id = :department_id';
        $params['department_id'] = $departmentId;
    }

    if ($status !== null && $status !== '') {
        $sql .= ' AND s.status = :status';
        $params['status'] = $status;
    }

    $sql .= ' ORDER BY d.name, c.semester_number, s.name';

    $statement = db()->prepare($sql);
    $statement->execute($params);

    return $statement->fetchAll();
}

function find_subject_by_id(int $id): ?array
{
    $statement = db()->prepare(
        'SELECT s.*, d.name AS department_name, c.name AS class_name
         FROM subjects s
         INNER JOIN departments d ON d.id = s.department_id
         INNER JOIN classes c ON c.id = s.class_id
         WHERE s.id = :id
         LIMIT 1'
    );
    $statement->execute(['id' => $id]);
    $subject = $statement->fetch();

    return $subject ?: null;
}

function create_subject(array $data): int
{
    $statement = db()->prepare(
        'INSERT INTO subjects (department_id, class_id, name, code, credit_hours, status)
         VALUES (:department_id, :class_id, :name, :code, :credit_hours, :status)'
    );
    $statement->execute([
        'department_id' => $data['department_id'],
        'class_id' => $data['class_id'],
        'name' => $data['name'],
        'code' => $data['code'],
        'credit_hours' => $data['credit_hours'],
        'status' => $data['status'],
    ]);

    return (int) db()->lastInsertId();
}

function update_subject(int $id, array $data): void
{
    $statement = db()->prepare(
        'UPDATE subjects
         SET department_id = :department_id,
             class_id = :class_id,
             name = :name,
             code = :code,
             credit_hours = :credit_hours,
             status = :status
         WHERE id = :id'
    );
    $statement->execute([
        'department_id' => $data['department_id'],
        'class_id' => $data['class_id'],
        'name' => $data['name'],
        'code' => $data['code'],
        'credit_hours' => $data['credit_hours'],
        'status' => $data['status'],
        'id' => $id,
    ]);
}

function subject_code_exists(string $code, ?int $excludeId = null): bool
{
    $sql = 'SELECT COUNT(*) FROM subjects WHERE code = :code';
    $params = ['code' => $code];

    if ($excludeId !== null) {
        $sql .= ' AND id <> :exclude_id';
        $params['exclude_id'] = $excludeId;
    }

    $statement = db()->prepare($sql);
    $statement->execute($params);

    return (int) $statement->fetchColumn() > 0;
}

<?php

declare(strict_types=1);

function find_classes(?int $departmentId = null, ?string $status = null): array
{
    $sql = 'SELECT c.*, d.name AS department_name, d.code AS department_code
            FROM classes c
            INNER JOIN departments d ON d.id = c.department_id
            WHERE 1 = 1';
    $params = [];

    if ($departmentId !== null) {
        $sql .= ' AND c.department_id = :department_id';
        $params['department_id'] = $departmentId;
    }

    if ($status !== null && $status !== '') {
        $sql .= ' AND c.status = :status';
        $params['status'] = $status;
    }

    $sql .= ' ORDER BY d.name, c.semester_number, c.section';

    $statement = db()->prepare($sql);
    $statement->execute($params);

    return $statement->fetchAll();
}

function find_class_by_id(int $id): ?array
{
    $statement = db()->prepare(
        'SELECT c.*, d.name AS department_name
         FROM classes c
         INNER JOIN departments d ON d.id = c.department_id
         WHERE c.id = :id
         LIMIT 1'
    );
    $statement->execute(['id' => $id]);
    $class = $statement->fetch();

    return $class ?: null;
}

function create_class(array $data): int
{
    $statement = db()->prepare(
        'INSERT INTO classes (department_id, name, semester_number, section, academic_year, status)
         VALUES (:department_id, :name, :semester_number, :section, :academic_year, :status)'
    );
    $statement->execute([
        'department_id' => $data['department_id'],
        'name' => $data['name'],
        'semester_number' => $data['semester_number'],
        'section' => $data['section'],
        'academic_year' => $data['academic_year'],
        'status' => $data['status'],
    ]);

    return (int) db()->lastInsertId();
}

function update_class(int $id, array $data): void
{
    $statement = db()->prepare(
        'UPDATE classes
         SET department_id = :department_id,
             name = :name,
             semester_number = :semester_number,
             section = :section,
             academic_year = :academic_year,
             status = :status
         WHERE id = :id'
    );
    $statement->execute([
        'department_id' => $data['department_id'],
        'name' => $data['name'],
        'semester_number' => $data['semester_number'],
        'section' => $data['section'],
        'academic_year' => $data['academic_year'],
        'status' => $data['status'],
        'id' => $id,
    ]);
}

function class_duplicate_exists(int $departmentId, string $name, int $semesterNumber, string $section, string $academicYear, ?int $excludeId = null): bool
{
    $sql = 'SELECT COUNT(*)
            FROM classes
            WHERE department_id = :department_id
              AND name = :name
              AND semester_number = :semester_number
              AND section = :section
              AND academic_year = :academic_year';
    $params = [
        'department_id' => $departmentId,
        'name' => $name,
        'semester_number' => $semesterNumber,
        'section' => $section,
        'academic_year' => $academicYear,
    ];

    if ($excludeId !== null) {
        $sql .= ' AND id <> :exclude_id';
        $params['exclude_id'] = $excludeId;
    }

    $statement = db()->prepare($sql);
    $statement->execute($params);

    return (int) $statement->fetchColumn() > 0;
}

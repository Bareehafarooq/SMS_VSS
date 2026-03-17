<?php

declare(strict_types=1);

function find_departments(?string $status = null): array
{
    $sql = 'SELECT * FROM departments WHERE 1 = 1';
    $params = [];

    if ($status !== null && $status !== '') {
        $sql .= ' AND status = :status';
        $params['status'] = $status;
    }

    $sql .= ' ORDER BY name';

    $statement = db()->prepare($sql);
    $statement->execute($params);

    return $statement->fetchAll();
}

function find_department_by_id(int $id): ?array
{
    $statement = db()->prepare('SELECT * FROM departments WHERE id = :id LIMIT 1');
    $statement->execute(['id' => $id]);
    $department = $statement->fetch();

    return $department ?: null;
}

function create_department(array $data): int
{
    $statement = db()->prepare(
        'INSERT INTO departments (name, code, description, status)
         VALUES (:name, :code, :description, :status)'
    );
    $statement->execute([
        'name' => $data['name'],
        'code' => $data['code'],
        'description' => $data['description'],
        'status' => $data['status'],
    ]);

    return (int) db()->lastInsertId();
}

function update_department(int $id, array $data): void
{
    $statement = db()->prepare(
        'UPDATE departments
         SET name = :name,
             code = :code,
             description = :description,
             status = :status
         WHERE id = :id'
    );
    $statement->execute([
        'name' => $data['name'],
        'code' => $data['code'],
        'description' => $data['description'],
        'status' => $data['status'],
        'id' => $id,
    ]);
}

function department_code_exists(string $code, ?int $excludeId = null): bool
{
    $sql = 'SELECT COUNT(*) FROM departments WHERE code = :code';
    $params = ['code' => $code];

    if ($excludeId !== null) {
        $sql .= ' AND id <> :exclude_id';
        $params['exclude_id'] = $excludeId;
    }

    $statement = db()->prepare($sql);
    $statement->execute($params);

    return (int) $statement->fetchColumn() > 0;
}

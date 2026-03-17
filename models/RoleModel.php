<?php

declare(strict_types=1);

function find_all_roles(): array
{
    $statement = db()->query('SELECT id, name, slug FROM roles ORDER BY name');

    return $statement->fetchAll();
}

function find_role_by_id(int $id): ?array
{
    $statement = db()->prepare('SELECT id, name, slug FROM roles WHERE id = :id LIMIT 1');
    $statement->execute(['id' => $id]);
    $role = $statement->fetch();

    return $role ?: null;
}

function find_permissions_for_user(int $userId): array
{
    $statement = db()->prepare(
        'SELECT p.slug
         FROM users u
         INNER JOIN roles r ON r.id = u.role_id
         INNER JOIN role_permissions rp ON rp.role_id = r.id
         INNER JOIN permissions p ON p.id = rp.permission_id
         WHERE u.id = :user_id'
    );
    $statement->execute(['user_id' => $userId]);

    return array_column($statement->fetchAll(), 'slug');
}

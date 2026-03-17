<?php

declare(strict_types=1);

function find_user_for_login(string $identifier): ?array
{
    $statement = db()->prepare(
        'SELECT u.*, r.name AS role_name, r.slug AS role_slug
         FROM users u
         INNER JOIN roles r ON r.id = u.role_id
         WHERE (u.username = :username_identifier OR u.email = :email_identifier)
         LIMIT 1'
    );
    $statement->execute([
        'username_identifier' => $identifier,
        'email_identifier' => $identifier,
    ]);
    $user = $statement->fetch();

    return $user ?: null;
}

function find_user_by_id(int $id): ?array
{
    $statement = db()->prepare(
        'SELECT u.*, r.name AS role_name, r.slug AS role_slug
         FROM users u
         INNER JOIN roles r ON r.id = u.role_id
         WHERE u.id = :id
         LIMIT 1'
    );
    $statement->execute(['id' => $id]);
    $user = $statement->fetch();

    return $user ?: null;
}

function update_user_last_login(int $userId): void
{
    $statement = db()->prepare('UPDATE users SET last_login_at = NOW() WHERE id = :id');
    $statement->execute(['id' => $userId]);
}

function find_users(string $search = '', ?int $roleId = null, ?string $status = null): array
{
    $sql = 'SELECT u.*, r.name AS role_name
            FROM users u
            INNER JOIN roles r ON r.id = u.role_id
            WHERE 1 = 1';
    $params = [];

    if ($search !== '') {
        $sql .= ' AND (
            u.full_name LIKE :search_name
            OR u.username LIKE :search_username
            OR u.email LIKE :search_email
        )';
        $searchValue = '%' . $search . '%';
        $params['search_name'] = $searchValue;
        $params['search_username'] = $searchValue;
        $params['search_email'] = $searchValue;
    }

    if ($roleId !== null) {
        $sql .= ' AND u.role_id = :role_id';
        $params['role_id'] = $roleId;
    }

    if ($status !== null && $status !== '') {
        $sql .= ' AND u.status = :status';
        $params['status'] = $status;
    }

    $sql .= ' ORDER BY u.created_at DESC';

    $statement = db()->prepare($sql);
    $statement->execute($params);

    return $statement->fetchAll();
}

function create_user(array $data): int
{
    $statement = db()->prepare(
        'INSERT INTO users (role_id, full_name, username, email, password_hash, status)
         VALUES (:role_id, :full_name, :username, :email, :password_hash, :status)'
    );
    $statement->execute([
        'role_id' => $data['role_id'],
        'full_name' => $data['full_name'],
        'username' => $data['username'],
        'email' => $data['email'],
        'password_hash' => $data['password_hash'],
        'status' => $data['status'],
    ]);

    return (int) db()->lastInsertId();
}

function update_user(int $userId, array $data): void
{
    $statement = db()->prepare(
        'UPDATE users
         SET role_id = :role_id,
             full_name = :full_name,
             username = :username,
             email = :email,
             status = :status
         WHERE id = :id'
    );
    $statement->execute([
        'role_id' => $data['role_id'],
        'full_name' => $data['full_name'],
        'username' => $data['username'],
        'email' => $data['email'],
        'status' => $data['status'],
        'id' => $userId,
    ]);
}

function update_user_password(int $userId, string $passwordHash): void
{
    $statement = db()->prepare('UPDATE users SET password_hash = :password_hash WHERE id = :id');
    $statement->execute([
        'password_hash' => $passwordHash,
        'id' => $userId,
    ]);
}

function update_user_status(int $userId, string $status): void
{
    $statement = db()->prepare('UPDATE users SET status = :status WHERE id = :id');
    $statement->execute([
        'status' => $status,
        'id' => $userId,
    ]);
}

function username_exists(string $username, ?int $excludeId = null): bool
{
    $sql = 'SELECT COUNT(*) FROM users WHERE username = :username';
    $params = ['username' => $username];

    if ($excludeId !== null) {
        $sql .= ' AND id <> :exclude_id';
        $params['exclude_id'] = $excludeId;
    }

    $statement = db()->prepare($sql);
    $statement->execute($params);

    return (int) $statement->fetchColumn() > 0;
}

function user_email_exists(string $email, ?int $excludeId = null): bool
{
    $sql = 'SELECT COUNT(*) FROM users WHERE email = :email';
    $params = ['email' => $email];

    if ($excludeId !== null) {
        $sql .= ' AND id <> :exclude_id';
        $params['exclude_id'] = $excludeId;
    }

    $statement = db()->prepare($sql);
    $statement->execute($params);

    return (int) $statement->fetchColumn() > 0;
}

function find_teacher_users(): array
{
    $statement = db()->prepare(
        'SELECT u.id, u.full_name
         FROM users u
         INNER JOIN roles r ON r.id = u.role_id
         WHERE r.slug = :role_slug AND u.status = :status
         ORDER BY u.full_name'
    );
    $statement->execute([
        'role_slug' => 'teacher',
        'status' => 'active',
    ]);

    return $statement->fetchAll();
}

function count_users_by_role_slug(string $roleSlug): int
{
    $statement = db()->prepare(
        'SELECT COUNT(*)
         FROM users u
         INNER JOIN roles r ON r.id = u.role_id
         WHERE r.slug = :role_slug'
    );
    $statement->execute(['role_slug' => $roleSlug]);

    return (int) $statement->fetchColumn();
}

function count_active_users(): int
{
    $statement = db()->query("SELECT COUNT(*) FROM users WHERE status = 'active'");

    return (int) $statement->fetchColumn();
}

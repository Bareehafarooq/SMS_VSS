<?php

declare(strict_types=1);

function is_login_throttled(string $identifier, string $ipAddress, int $limit, int $lockMinutes): bool
{
    $threshold = date('Y-m-d H:i:s', strtotime('-' . $lockMinutes . ' minutes'));

    $statement = db()->prepare(
        'SELECT COUNT(*) AS failed_attempts
         FROM login_attempts
         WHERE username = :username
           AND ip_address = :ip_address
           AND success = 0
           AND attempted_at >= :threshold'
    );
    $statement->bindValue(':username', $identifier);
    $statement->bindValue(':ip_address', $ipAddress);
    $statement->bindValue(':threshold', $threshold);
    $statement->execute();

    $failedAttempts = (int) $statement->fetchColumn();

    return $failedAttempts >= $limit;
}

function record_login_attempt(string $identifier, string $ipAddress, bool $success): void
{
    $statement = db()->prepare(
        'INSERT INTO login_attempts (username, ip_address, success) VALUES (:username, :ip_address, :success)'
    );
    $statement->execute([
        'username' => $identifier,
        'ip_address' => $ipAddress,
        'success' => $success ? 1 : 0,
    ]);
}

function clear_login_attempts(string $identifier, string $ipAddress): void
{
    $statement = db()->prepare(
        'DELETE FROM login_attempts WHERE username = :username AND ip_address = :ip_address'
    );
    $statement->execute([
        'username' => $identifier,
        'ip_address' => $ipAddress,
    ]);
}

<?php

declare(strict_types=1);

function create_audit_log(?int $userId, string $action, string $entityType, ?int $entityId = null, array $details = []): void
{
    $statement = db()->prepare(
        'INSERT INTO audit_logs (user_id, action, entity_type, entity_id, details)
         VALUES (:user_id, :action, :entity_type, :entity_id, :details)'
    );
    $statement->execute([
        'user_id' => $userId,
        'action' => $action,
        'entity_type' => $entityType,
        'entity_id' => $entityId,
        'details' => !empty($details) ? json_encode($details, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : null,
    ]);
}

function find_recent_audit_logs(int $limit = 10): array
{
    $statement = db()->prepare(
        'SELECT a.*, u.full_name
         FROM audit_logs a
         LEFT JOIN users u ON u.id = a.user_id
         ORDER BY a.created_at DESC
         LIMIT :limit_rows'
    );
    $statement->bindValue(':limit_rows', $limit, PDO::PARAM_INT);
    $statement->execute();

    return $statement->fetchAll();
}

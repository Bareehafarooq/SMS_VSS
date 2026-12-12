<?php

declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    global $app;

    $config = $app['db'];
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        $config['host'],
        $config['port'],
        $config['name'],
        $config['charset']
    );

    try {
        $pdo = new PDO($dsn, $config['user'], $config['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        // Keep MySQL's clock in step with PHP's timezone (config/app.php).
        // The MySQL container runs in UTC, so without this NOW() and
        // CURRENT_TIMESTAMP would be 5 hours behind Pakistan time.
        $pdo->exec("SET time_zone = '" . (new DateTimeImmutable())->format('P') . "'");
    } catch (PDOException $exception) {
        error_log('Database connection error: ' . $exception->getMessage());
        throw new RuntimeException('Database connection failed. Please verify your database settings in config/app.php.');
    }

    return $pdo;
}

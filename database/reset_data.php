<?php

/**
 * Clean-start script for the Student Management System.
 *
 * Deletes ALL application data (users, students, departments, classes,
 * subjects, enrollments, marks, teacher assignments, audit logs and login
 * attempts) and creates ONE new administrator account that you choose.
 *
 * Kept: roles, permissions and role_permissions, because the login and
 * access-control system needs them to work.
 *
 * Run it inside the app container (from the project folder):
 *     docker compose exec app php database/reset_data.php
 *
 * The same command also creates the first admin on a brand-new, empty
 * database (for example after the database volume has been recreated).
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    // This file sits inside the web root, so never let it run from a browser.
    http_response_code(404);
    exit;
}

$app = require dirname(__DIR__) . '/config/app.php';
date_default_timezone_set($app['timezone']);
require dirname(__DIR__) . '/config/database.php';

function ask(string $question, bool $hidden = false): string
{
    echo $question;

    if ($hidden && DIRECTORY_SEPARATOR === '/') {
        shell_exec('stty -echo 2>/dev/null');
        $answer = fgets(STDIN);
        shell_exec('stty echo 2>/dev/null');
        echo PHP_EOL;
    } else {
        $answer = fgets(STDIN);
    }

    return trim((string) $answer);
}

function fail(string $message): void
{
    fwrite(STDERR, PHP_EOL . 'ERROR: ' . $message . PHP_EOL);
    exit(1);
}

echo PHP_EOL . '=== Student Management System: clean start ===' . PHP_EOL . PHP_EOL;

try {
    $pdo = db();
    $databaseName = (string) $pdo->query('SELECT DATABASE()')->fetchColumn();
} catch (Throwable $throwable) {
    fail('Could not connect to the database. Is the db container running and healthy? (' . $throwable->getMessage() . ')');
}

$adminRoleId = $pdo->query("SELECT id FROM roles WHERE slug = 'admin' LIMIT 1")->fetchColumn();
if (!$adminRoleId) {
    fail('The roles table has no "admin" role. Load database/seed.sql first.');
}

$dataTables = [
    'marks', 'enrollments', 'teacher_assignments', 'students', 'subjects',
    'classes', 'departments', 'audit_logs', 'login_attempts', 'users',
];

echo 'Database: ' . $databaseName . PHP_EOL . PHP_EOL;
echo 'Current records that will be DELETED:' . PHP_EOL;
foreach ($dataTables as $table) {
    $count = (int) $pdo->query('SELECT COUNT(*) FROM `' . $table . '`')->fetchColumn();
    printf("  %-20s %d%s", $table, $count, PHP_EOL);
}
echo PHP_EOL . 'Roles and permissions are kept.' . PHP_EOL;
echo 'Tip: run .\\scripts\\backup.ps1 first if you might want the old data back.' . PHP_EOL . PHP_EOL;

if (ask('Type RESET (in capitals) to continue: ') !== 'RESET') {
    echo 'Cancelled. Nothing was changed.' . PHP_EOL;
    exit(0);
}

echo PHP_EOL . '--- New administrator account ---' . PHP_EOL;
$fullName = ask('Full name: ');
$username = ask('Username: ');
$email = ask('Email: ');
$password = ask('Password (min 8 characters, hidden): ', true);
$confirm = ask('Confirm password: ', true);

$problems = [];
if ($fullName === '' || mb_strlen($fullName) > 120) {
    $problems[] = 'Full name is required (max 120 characters).';
}
if (!preg_match('/^[A-Za-z0-9._-]{3,50}$/', $username)) {
    $problems[] = 'Username must be 3-50 characters: letters, numbers, dot, dash or underscore.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
    $problems[] = 'Email address is not valid.';
}
if (strlen($password) < 8) {
    $problems[] = 'Password must be at least 8 characters.';
}
if ($password !== $confirm) {
    $problems[] = 'Passwords do not match.';
}
if ($problems !== []) {
    fail(implode(PHP_EOL . '       ', $problems) . PHP_EOL . 'Nothing was changed. Run the command again.');
}

try {
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
    foreach ($dataTables as $table) {
        // TRUNCATE also resets the ID counters, so new records start from 1.
        $pdo->exec('TRUNCATE TABLE `' . $table . '`');
    }
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

    $statement = $pdo->prepare(
        'INSERT INTO users (role_id, full_name, username, email, password_hash, status)
         VALUES (:role_id, :full_name, :username, :email, :password_hash, :status)'
    );
    $statement->execute([
        'role_id' => (int) $adminRoleId,
        'full_name' => $fullName,
        'username' => $username,
        'email' => $email,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'status' => 'active',
    ]);
} catch (Throwable $throwable) {
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
    fail('Reset failed: ' . $throwable->getMessage() . PHP_EOL . 'Run the command again to finish creating the admin account.');
}

// Remove any uploaded profile images from the old data (keep the .gitkeep placeholder).
$uploadDir = dirname(__DIR__) . '/public/uploads/profile-images';
$removedFiles = 0;
if (is_dir($uploadDir)) {
    foreach (glob($uploadDir . '/*') ?: [] as $file) {
        if (is_file($file) && basename($file) !== '.gitkeep' && @unlink($file)) {
            $removedFiles++;
        }
    }
}

echo PHP_EOL . 'Done.' . PHP_EOL;
echo '  - All application data deleted.' . PHP_EOL;
echo '  - Uploaded images removed: ' . $removedFiles . PHP_EOL;
echo '  - Admin account created: ' . $username . ' (' . $email . ')' . PHP_EOL . PHP_EOL;
echo 'Log in at http://localhost:8080 and add departments, classes, subjects, users and students.' . PHP_EOL;

<?php

declare(strict_types=1);

return [
    'app_name' => 'Student Management System',
    'timezone' => 'Asia/Calcutta',
    'developer' => [
        'name' => 'Archee Arjun',
        'github' => 'https://github.com/archeearjun',
        'linkedin' => 'https://www.linkedin.com/in/archeearjun',
    ],
    'db' => [
        'host' => getenv('SMS_DB_HOST') ?: '127.0.0.1',
        'port' => getenv('SMS_DB_PORT') ?: '3306',
        'name' => getenv('SMS_DB_NAME') ?: 'student_management_system',
        'user' => getenv('SMS_DB_USER') ?: 'root',
        'pass' => getenv('SMS_DB_PASS') ?: '',
        'charset' => 'utf8mb4',
    ],
    'security' => [
        'session_name' => 'sms_session',
        'csrf_token_name' => '_token',
        'login_max_attempts' => 5,
        'login_lock_minutes' => 15,
    ],
    'pagination' => [
        'per_page' => 10,
    ],
];

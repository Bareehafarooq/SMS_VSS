<?php

declare(strict_types=1);

$app = require dirname(__DIR__) . '/config/app.php';

date_default_timezone_set($app['timezone']);
error_reporting(E_ALL);
ini_set('display_errors', '0');

set_exception_handler(static function (Throwable $throwable): void {
    error_log($throwable->getMessage());

    if (!headers_sent()) {
        http_response_code(500);
    }

    $useAppLayout = function_exists('auth_check') && auth_check();

    render('errors/error', [
        'pageTitle' => 'Application Error',
        'statusCode' => 500,
        'message' => 'An unexpected error occurred. Please try again or check the application logs.',
    ], $useAppLayout ? 'app' : 'auth');
});

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name($app['security']['session_name']);
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once dirname(__DIR__) . '/includes/helpers.php';
require_once dirname(__DIR__) . '/includes/csrf.php';
require_once dirname(__DIR__) . '/includes/validation.php';
require_once dirname(__DIR__) . '/config/database.php';

$modelFiles = [
    'RoleModel.php',
    'AuthModel.php',
    'UserModel.php',
    'DepartmentModel.php',
    'ClassModel.php',
    'SubjectModel.php',
    'StudentModel.php',
    'EnrollmentModel.php',
    'MarkModel.php',
    'AuditLogModel.php',
    'DashboardModel.php',
];

foreach ($modelFiles as $modelFile) {
    $path = dirname(__DIR__) . '/models/' . $modelFile;
    if (file_exists($path)) {
        require_once $path;
    }
}

require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/middleware/auth.php';
require_once dirname(__DIR__) . '/middleware/permission.php';

$controllerFiles = [
    'AuthController.php',
    'DashboardController.php',
    'UserController.php',
    'StudentController.php',
    'DepartmentController.php',
    'ClassController.php',
    'SubjectController.php',
    'TeacherAssignmentController.php',
    'EnrollmentController.php',
    'MarkController.php',
    'ReportController.php',
    'ProfileController.php',
    'ErrorController.php',
];

foreach ($controllerFiles as $controllerFile) {
    $path = dirname(__DIR__) . '/controllers/' . $controllerFile;
    if (file_exists($path)) {
        require_once $path;
    }
}

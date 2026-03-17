<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';

$routes = require app_path('config/routes.php');
$route = isset($_GET['route']) ? trim((string) $_GET['route']) : '';

if ($route === '') {
    $route = auth_check() ? 'dashboard' : 'login';
}

if (!isset($routes[$route])) {
    abort(404, 'The page you are looking for could not be found.');
}

$action = $routes[$route];

if (!function_exists($action)) {
    abort(500, 'The requested route is not configured correctly.');
}

call_user_func($action);

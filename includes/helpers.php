<?php

declare(strict_types=1);

function app_path(string $path = ''): string
{
    $basePath = dirname(__DIR__);

    return $path === '' ? $basePath : $basePath . '/' . ltrim($path, '/');
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function is_post(): bool
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function redirect(string $route, array $params = []): void
{
    header('Location: ' . url($route, $params));
    exit;
}

function url(string $route, array $params = []): string
{
    $params = array_merge(['route' => $route], $params);

    return 'index.php?' . http_build_query($params);
}

function current_url(array $overrides = []): string
{
    $params = array_merge($_GET, $overrides);
    $params = array_filter($params, static fn ($value) => $value !== null && $value !== '');

    return 'index.php?' . http_build_query($params);
}

function asset_url(string $path): string
{
    return ltrim($path, '/');
}

function render(string $view, array $data = [], string $layout = 'app'): void
{
    global $app;

    $viewFile = app_path('views/' . $view . '.php');
    $layoutFile = app_path('views/layouts/' . $layout . '.php');

    if (!file_exists($viewFile) || !file_exists($layoutFile)) {
        http_response_code(500);
        exit('View rendering error.');
    }

    extract($data, EXTR_SKIP);
    $contentView = $viewFile;
    $currentUser = function_exists('auth_user') ? auth_user() : null;
    $flashes = get_flashes();
    $pageTitle = $data['pageTitle'] ?? 'Student Management System';
    $appConfig = $app;

    require $layoutFile;
    exit;
}

function partial(string $view, array $data = []): void
{
    $viewFile = app_path('views/' . $view . '.php');

    if (!file_exists($viewFile)) {
        return;
    }

    extract($data, EXTR_SKIP);
    require $viewFile;
}

function abort(int $statusCode, string $message = ''): void
{
    http_response_code($statusCode);

    $defaultMessage = match ($statusCode) {
        403 => 'You do not have permission to access this page.',
        404 => 'The page you requested was not found.',
        default => 'An unexpected error occurred.',
    };

    render('errors/error', [
        'pageTitle' => 'Error',
        'statusCode' => $statusCode,
        'message' => $message !== '' ? $message : $defaultMessage,
    ], auth_check() ? 'app' : 'auth');
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash_messages'][] = [
        'type' => $type,
        'message' => $message,
    ];
}

function get_flashes(): array
{
    $messages = $_SESSION['flash_messages'] ?? [];
    unset($_SESSION['flash_messages']);

    return $messages;
}

function old(array $data, string $key, mixed $default = ''): mixed
{
    return $data[$key] ?? $default;
}

function selected(mixed $value, mixed $expected): string
{
    return (string) $value === (string) $expected ? 'selected' : '';
}

function checked(mixed $value, mixed $expected): string
{
    return (string) $value === (string) $expected ? 'checked' : '';
}

function route_is(array|string $routes): bool
{
    $routes = is_array($routes) ? $routes : [$routes];
    $currentRoute = $_GET['route'] ?? (auth_check() ? 'dashboard' : 'login');

    return in_array($currentRoute, $routes, true);
}

function error_class(array $errors, string $field): string
{
    return isset($errors[$field]) ? ' is-invalid' : '';
}

function error_text(array $errors, string $field): string
{
    return isset($errors[$field]) ? '<div class="invalid-feedback">' . e($errors[$field]) . '</div>' : '';
}

function request_ip(): string
{
    foreach (['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $key) {
        if (!empty($_SERVER[$key])) {
            return trim(explode(',', (string) $_SERVER[$key])[0]);
        }
    }

    return '0.0.0.0';
}

function format_datetime(?string $value, string $format = 'd M Y h:i A'): string
{
    if (empty($value)) {
        return '-';
    }

    return date($format, strtotime($value));
}

function format_date(?string $value, string $format = 'd M Y'): string
{
    if (empty($value)) {
        return '-';
    }

    return date($format, strtotime($value));
}

function status_badge(string $status): string
{
    $status = strtolower($status);
    $class = match ($status) {
        'active' => 'success',
        'inactive' => 'secondary',
        'graduated' => 'primary',
        'suspended' => 'warning',
        'dropped' => 'danger',
        default => 'light text-dark',
    };

    return '<span class="badge bg-' . $class . '">' . e(ucfirst($status)) . '</span>';
}

function paginate_links(int $page, int $totalPages, array $baseParams = []): array
{
    $links = [];

    for ($index = 1; $index <= $totalPages; $index++) {
        $links[] = [
            'label' => (string) $index,
            'url' => current_url(array_merge($baseParams, ['page' => $index])),
            'active' => $index === $page,
        ];
    }

    return $links;
}

function normalize_string(?string $value): string
{
    return trim((string) $value);
}

function nullable_string(?string $value): ?string
{
    $value = normalize_string($value);

    return $value === '' ? null : $value;
}

function array_pick(array $source, array $keys): array
{
    $result = [];

    foreach ($keys as $key) {
        $result[$key] = $source[$key] ?? null;
    }

    return $result;
}

function grade_from_score(float $score, float $maxMarks = 100.0): string
{
    if ($maxMarks <= 0.0) {
        return 'N/A';
    }

    $percentage = ($score / $maxMarks) * 100;

    return match (true) {
        $percentage >= 90 => 'A+',
        $percentage >= 80 => 'A',
        $percentage >= 70 => 'B',
        $percentage >= 60 => 'C',
        $percentage >= 50 => 'D',
        default => 'F',
    };
}

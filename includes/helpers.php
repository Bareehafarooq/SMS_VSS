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

/*
|--------------------------------------------------------------------------
| UI helpers added for the ITL-422 customisation
|--------------------------------------------------------------------------
| Small, dependency-free helpers used by the improved dashboard and
| student pages. Existing functions above are unchanged.
*/

function initials(?string $firstName, ?string $lastName = ''): string
{
    $hasMb = function_exists('mb_substr');
    $first = trim((string) $firstName);
    $last = trim((string) $lastName);
    $result = $hasMb
        ? mb_strtoupper(mb_substr($first, 0, 1) . mb_substr($last, 0, 1))
        : strtoupper(substr($first, 0, 1) . substr($last, 0, 1));

    return $result !== '' ? $result : '?';
}

function avatar_class(?string $seed): string
{
    $palette = ['avatar-blue', 'avatar-green', 'avatar-purple', 'avatar-orange', 'avatar-teal', 'avatar-pink'];

    return $palette[abs(crc32((string) $seed)) % count($palette)];
}

function age_from_date(?string $dateOfBirth): ?int
{
    if (empty($dateOfBirth)) {
        return null;
    }

    try {
        $dob = new DateTimeImmutable($dateOfBirth);
    } catch (Exception) {
        return null;
    }

    $today = new DateTimeImmutable('today');

    return $dob > $today ? null : $dob->diff($today)->y;
}

function percentage_of(mixed $obtained, mixed $maximum): ?float
{
    if ($obtained === null || $obtained === '' || $maximum === null || (float) $maximum <= 0.0) {
        return null;
    }

    return round(((float) $obtained / (float) $maximum) * 100, 1);
}

function progress_class(?float $percentage): string
{
    return match (true) {
        $percentage === null => 'bg-secondary',
        $percentage >= 80 => 'bg-success',
        $percentage >= 60 => 'bg-info',
        $percentage >= 50 => 'bg-warning',
        default => 'bg-danger',
    };
}

/**
 * Summarise a list of mark rows (as returned by find_marks_for_student()).
 * Only rows that already have marks are counted towards the average.
 */
function marks_summary(array $marks): array
{
    $obtainedTotal = 0.0;
    $maximumTotal = 0.0;
    $graded = 0;

    foreach ($marks as $row) {
        if (($row['marks_obtained'] ?? null) === null || (float) ($row['max_marks'] ?? 0) <= 0.0) {
            continue;
        }

        $obtainedTotal += (float) $row['marks_obtained'];
        $maximumTotal += (float) $row['max_marks'];
        $graded++;
    }

    $average = $maximumTotal > 0.0 ? round(($obtainedTotal / $maximumTotal) * 100, 1) : null;

    return [
        'subjects' => count($marks),
        'graded' => $graded,
        'pending' => count($marks) - $graded,
        'average' => $average,
        'grade' => $average !== null ? grade_from_score($average) : '-',
    ];
}

/**
 * Compact pagination: first, last, current +/- $window, with gaps and prev/next.
 * Each item: ['label', 'url', 'active', 'disabled'].
 */
function paginate_window(int $page, int $totalPages, int $window = 2): array
{
    if ($totalPages <= 1) {
        return [];
    }

    $items = [[
        'label' => '‹ Prev',
        'url' => current_url(['page' => max(1, $page - 1)]),
        'active' => false,
        'disabled' => $page <= 1,
    ]];

    $previous = 0;
    for ($index = 1; $index <= $totalPages; $index++) {
        $inWindow = $index === 1 || $index === $totalPages || abs($index - $page) <= $window;
        if (!$inWindow) {
            continue;
        }

        if ($previous > 0 && $index - $previous > 1) {
            $items[] = ['label' => '…', 'url' => '#', 'active' => false, 'disabled' => true];
        }

        $items[] = [
            'label' => (string) $index,
            'url' => current_url(['page' => $index]),
            'active' => $index === $page,
            'disabled' => false,
        ];
        $previous = $index;
    }

    $items[] = [
        'label' => 'Next ›',
        'url' => current_url(['page' => min($totalPages, $page + 1)]),
        'active' => false,
        'disabled' => $page >= $totalPages,
    ];

    return $items;
}

function showing_range(int $page, int $perPage, int $totalRows): string
{
    if ($totalRows === 0) {
        return 'No records found';
    }

    $from = (($page - 1) * $perPage) + 1;
    $to = min($totalRows, $page * $perPage);

    return sprintf('Showing %d–%d of %d records', $from, $to, $totalRows);
}

/**
 * Builds a link for a sortable table header. Clicking the active column
 * toggles the direction; any other column starts ascending.
 */
function sort_header(string $column, string $label, string $currentSort, string $currentDir): string
{
    $isActive = $currentSort === $column;
    $nextDir = $isActive && $currentDir === 'asc' ? 'desc' : 'asc';
    $icon = $isActive
        ? ($currentDir === 'asc' ? 'bi-sort-up' : 'bi-sort-down')
        : 'bi-arrow-down-up opacity-25';

    return sprintf(
        '<a href="%s" class="sort-link%s">%s <i class="bi %s"></i></a>',
        e(current_url(['sort' => $column, 'dir' => $nextDir, 'page' => 1])),
        $isActive ? ' active' : '',
        e($label),
        $icon
    );
}

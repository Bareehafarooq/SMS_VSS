<?php

declare(strict_types=1);

function csrf_token(): string
{
    global $app;

    $tokenKey = $app['security']['csrf_token_name'];

    if (empty($_SESSION[$tokenKey])) {
        $_SESSION[$tokenKey] = bin2hex(random_bytes(32));
    }

    return $_SESSION[$tokenKey];
}

function csrf_field(): string
{
    global $app;

    return sprintf(
        '<input type="hidden" name="%s" value="%s">',
        e($app['security']['csrf_token_name']),
        e(csrf_token())
    );
}

function validate_csrf(): bool
{
    global $app;

    $tokenKey = $app['security']['csrf_token_name'];
    $submitted = $_POST[$tokenKey] ?? '';
    $stored = $_SESSION[$tokenKey] ?? '';

    return is_string($submitted) && is_string($stored) && hash_equals($stored, $submitted);
}

function verify_csrf_or_abort(): void
{
    if (!validate_csrf()) {
        abort(403, 'Your session token is invalid or has expired. Please try again.');
    }
}

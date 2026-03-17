<?php

declare(strict_types=1);

function auth_check(): bool
{
    return !empty($_SESSION['auth_user_id']);
}

function auth_user(): ?array
{
    static $user = null;

    if (!auth_check()) {
        return null;
    }

    if ($user !== null) {
        return $user;
    }

    $authUser = find_user_by_id((int) $_SESSION['auth_user_id']);

    if (!$authUser || $authUser['status'] !== 'active') {
        logout_user();
        return null;
    }

    $authUser['permissions'] = find_permissions_for_user((int) $authUser['id']);
    $user = $authUser;

    return $user;
}

function attempt_login(string $identifier, string $password): array
{
    global $app;

    $ipAddress = request_ip();
    $limit = (int) $app['security']['login_max_attempts'];
    $minutes = (int) $app['security']['login_lock_minutes'];

    if (is_login_throttled($identifier, $ipAddress, $limit, $minutes)) {
        return ['success' => false, 'message' => 'Too many failed login attempts. Please try again later.'];
    }

    $user = find_user_for_login($identifier);

    if (!$user || !password_verify($password, $user['password_hash'])) {
        record_login_attempt($identifier, $ipAddress, false);
        return ['success' => false, 'message' => 'Invalid username/email or password.'];
    }

    if ($user['status'] !== 'active') {
        return ['success' => false, 'message' => 'This account is inactive. Contact the administrator.'];
    }

    clear_login_attempts($identifier, $ipAddress);
    record_login_attempt($identifier, $ipAddress, true);
    login_user($user);

    update_user_last_login((int) $user['id']);
    create_audit_log((int) $user['id'], 'login', 'users', (int) $user['id'], [
        'message' => 'User logged in successfully.',
        'ip_address' => $ipAddress,
    ]);

    return ['success' => true, 'message' => 'Login successful.'];
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['auth_user_id'] = (int) $user['id'];
}

function logout_user(): void
{
    $user = auth_user();

    if ($user) {
        create_audit_log((int) $user['id'], 'logout', 'users', (int) $user['id'], [
            'message' => 'User logged out.',
        ]);
    }

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}

function has_role(string $roleSlug): bool
{
    $user = auth_user();

    return $user !== null && $user['role_slug'] === $roleSlug;
}

function has_any_role(array $roles): bool
{
    $user = auth_user();

    return $user !== null && in_array($user['role_slug'], $roles, true);
}

function has_permission(string $permissionSlug): bool
{
    $user = auth_user();

    if ($user === null) {
        return false;
    }

    return in_array($permissionSlug, $user['permissions'], true);
}

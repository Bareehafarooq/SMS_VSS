<?php

declare(strict_types=1);

function require_permission_guard(string $permissionSlug): void
{
    ensure_authenticated();

    if (!has_permission($permissionSlug)) {
        redirect('access_denied');
    }
}

function require_role_guard(array|string $roles): void
{
    ensure_authenticated();
    $roles = is_array($roles) ? $roles : [$roles];

    if (!has_any_role($roles)) {
        redirect('access_denied');
    }
}

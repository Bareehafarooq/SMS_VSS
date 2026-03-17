<?php

declare(strict_types=1);

function users_index(): void
{
    require_permission_guard('users.manage');

    $search = normalize_string($_GET['search'] ?? '');
    $roleId = nullable_string($_GET['role_id'] ?? null);
    $status = nullable_string($_GET['status'] ?? null);

    render('users/index', [
        'pageTitle' => 'User Management',
        'users' => find_users($search, $roleId !== null ? (int) $roleId : null, $status),
        'roles' => find_all_roles(),
        'filters' => [
            'search' => $search,
            'role_id' => $roleId,
            'status' => $status,
        ],
    ]);
}

function users_create(): void
{
    require_permission_guard('users.manage');

    $formData = [
        'full_name' => '',
        'username' => '',
        'email' => '',
        'role_id' => '',
        'status' => 'active',
        'password' => '',
        'password_confirmation' => '',
    ];
    $errors = [];

    if (is_post()) {
        verify_csrf_or_abort();
        $formData = users_form_data();
        $errors = users_validate($formData);

        if (empty($errors)) {
            try {
                $userId = create_user([
                    'role_id' => (int) $formData['role_id'],
                    'full_name' => $formData['full_name'],
                    'username' => $formData['username'],
                    'email' => $formData['email'],
                    'password_hash' => password_hash($formData['password'], PASSWORD_DEFAULT),
                    'status' => $formData['status'],
                ]);

                create_audit_log((int) auth_user()['id'], 'create', 'users', $userId, [
                    'message' => 'Created a new user account.',
                    'username' => $formData['username'],
                ]);

                set_flash('success', 'User created successfully.');
                redirect('users');
            } catch (Throwable $throwable) {
                error_log($throwable->getMessage());
                $errors['general'] = 'Unable to create the user at the moment.';
            }
        }
    }

    render('users/form', [
        'pageTitle' => 'Create User',
        'formTitle' => 'Create User',
        'formData' => $formData,
        'errors' => $errors,
        'roles' => find_all_roles(),
        'isEdit' => false,
    ]);
}

function users_edit(): void
{
    require_permission_guard('users.manage');

    $userId = (int) ($_GET['id'] ?? 0);
    $user = find_user_by_id($userId);

    if (!$user) {
        abort(404, 'User not found.');
    }

    $formData = [
        'full_name' => $user['full_name'],
        'username' => $user['username'],
        'email' => $user['email'],
        'role_id' => (string) $user['role_id'],
        'status' => $user['status'],
    ];
    $errors = [];

    if (is_post()) {
        verify_csrf_or_abort();
        $formData = users_form_data(false);
        $errors = users_validate($formData, $userId, false);

        if (empty($errors)) {
            try {
                update_user($userId, [
                    'role_id' => (int) $formData['role_id'],
                    'full_name' => $formData['full_name'],
                    'username' => $formData['username'],
                    'email' => $formData['email'],
                    'status' => $formData['status'],
                ]);

                create_audit_log((int) auth_user()['id'], 'update', 'users', $userId, [
                    'message' => 'Updated user account details.',
                ]);

                set_flash('success', 'User updated successfully.');
                redirect('users');
            } catch (Throwable $throwable) {
                error_log($throwable->getMessage());
                $errors['general'] = 'Unable to update the user at the moment.';
            }
        }
    }

    render('users/form', [
        'pageTitle' => 'Edit User',
        'formTitle' => 'Edit User',
        'formData' => $formData,
        'errors' => $errors,
        'roles' => find_all_roles(),
        'isEdit' => true,
        'user' => $user,
    ]);
}

function users_toggle_status(): void
{
    require_permission_guard('users.manage');

    if (!is_post()) {
        redirect('users');
    }

    verify_csrf_or_abort();
    $userId = (int) ($_POST['id'] ?? 0);
    $status = normalize_string($_POST['status'] ?? '');
    $user = find_user_by_id($userId);

    if (!$user) {
        set_flash('danger', 'User not found.');
        redirect('users');
    }

    if ((int) auth_user()['id'] === $userId && $status !== 'active') {
        set_flash('danger', 'You cannot deactivate your own account.');
        redirect('users');
    }

    if (!in_array($status, ['active', 'inactive'], true)) {
        set_flash('danger', 'Invalid status selected.');
        redirect('users');
    }

    update_user_status($userId, $status);
    create_audit_log((int) auth_user()['id'], 'status_change', 'users', $userId, [
        'message' => 'Changed user status.',
        'status' => $status,
    ]);

    set_flash('success', 'User status updated.');
    redirect('users');
}

function users_reset_password(): void
{
    require_permission_guard('users.manage');

    if (!is_post()) {
        redirect('users');
    }

    verify_csrf_or_abort();
    $userId = (int) ($_POST['id'] ?? 0);
    $password = (string) ($_POST['password'] ?? '');
    $passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');
    $user = find_user_by_id($userId);

    if (!$user) {
        set_flash('danger', 'User not found.');
        redirect('users');
    }

    if (strlen($password) < 8) {
        set_flash('danger', 'Password must be at least 8 characters long.');
        redirect('users');
    }

    if ($password !== $passwordConfirmation) {
        set_flash('danger', 'Password confirmation does not match.');
        redirect('users');
    }

    update_user_password($userId, password_hash($password, PASSWORD_DEFAULT));
    create_audit_log((int) auth_user()['id'], 'password_reset', 'users', $userId, [
        'message' => 'Reset a user password.',
    ]);

    set_flash('success', 'Password reset successfully.');
    redirect('users');
}

function users_form_data(bool $includePassword = true): array
{
    $data = [
        'full_name' => normalize_string($_POST['full_name'] ?? ''),
        'username' => normalize_string($_POST['username'] ?? ''),
        'email' => normalize_string($_POST['email'] ?? ''),
        'role_id' => normalize_string($_POST['role_id'] ?? ''),
        'status' => normalize_string($_POST['status'] ?? 'active'),
    ];

    if ($includePassword) {
        $data['password'] = (string) ($_POST['password'] ?? '');
        $data['password_confirmation'] = (string) ($_POST['password_confirmation'] ?? '');
    }

    return $data;
}

function users_validate(array $formData, ?int $userId = null, bool $requirePassword = true): array
{
    $errors = [];

    validate_required($errors, 'full_name', $formData['full_name'], 'Full name is required.');
    validate_required($errors, 'username', $formData['username'], 'Username is required.');
    validate_required($errors, 'email', $formData['email'], 'Email is required.');
    validate_required($errors, 'role_id', $formData['role_id'], 'Role is required.');
    validate_email($errors, 'email', $formData['email'], 'Please enter a valid email address.');
    validate_in($errors, 'status', $formData['status'], ['active', 'inactive'], 'Invalid status selected.');

    if ($formData['role_id'] !== '' && !find_role_by_id((int) $formData['role_id'])) {
        $errors['role_id'] = 'Selected role does not exist.';
    }

    if ($formData['username'] !== '' && username_exists($formData['username'], $userId)) {
        $errors['username'] = 'This username is already in use.';
    }

    if ($formData['email'] !== '' && user_email_exists($formData['email'], $userId)) {
        $errors['email'] = 'This email address is already in use.';
    }

    if ($requirePassword) {
        validate_required($errors, 'password', $formData['password'] ?? '', 'Password is required.');
        if (!empty($formData['password']) && strlen((string) $formData['password']) < 8) {
            $errors['password'] = 'Password must be at least 8 characters long.';
        }

        if (($formData['password'] ?? '') !== ($formData['password_confirmation'] ?? '')) {
            $errors['password_confirmation'] = 'Password confirmation does not match.';
        }
    }

    return $errors;
}

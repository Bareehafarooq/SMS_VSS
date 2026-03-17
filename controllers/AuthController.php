<?php

declare(strict_types=1);

function auth_login(): void
{
    ensure_guest();

    $formData = [
        'identifier' => '',
        'password' => '',
    ];
    $errors = [];

    if (is_post()) {
        verify_csrf_or_abort();

        $formData['identifier'] = normalize_string($_POST['identifier'] ?? '');
        $formData['password'] = (string) ($_POST['password'] ?? '');

        validate_required($errors, 'identifier', $formData['identifier'], 'Username or email is required.');
        validate_required($errors, 'password', $formData['password'], 'Password is required.');

        if (empty($errors)) {
            $result = attempt_login($formData['identifier'], $formData['password']);

            if ($result['success']) {
                set_flash('success', 'Welcome back.');
                redirect('dashboard');
            }

            $errors['general'] = $result['message'];
        }
    }

    render('auth/login', [
        'pageTitle' => 'Login',
        'formData' => $formData,
        'errors' => $errors,
    ], 'auth');
}

function auth_logout(): void
{
    ensure_authenticated();

    if (!is_post()) {
        redirect('dashboard');
    }

    verify_csrf_or_abort();
    global $app;

    logout_user();

    session_name($app['security']['session_name']);
    session_start();

    set_flash('success', 'You have been logged out.');
    redirect('login');
}

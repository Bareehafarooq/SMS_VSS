<?php

declare(strict_types=1);

function ensure_guest(): void
{
    if (auth_check()) {
        redirect('dashboard');
    }
}

function ensure_authenticated(): void
{
    if (!auth_check()) {
        set_flash('warning', 'Please log in to continue.');
        redirect('login');
    }
}

<?php

declare(strict_types=1);

function errors_access_denied(): void
{
    http_response_code(403);
    render('errors/access_denied', [
        'pageTitle' => 'Access Denied',
        'message' => 'You do not have permission to access this page.',
    ], auth_check() ? 'app' : 'auth');
}

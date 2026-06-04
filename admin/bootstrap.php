<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';

if (session_status() === PHP_SESSION_NONE) {
    session_name(ADMIN_SESSION_NAME);
    session_start();
}

function admin_logged_in(): bool
{
    return !empty($_SESSION['admin_user_id']);
}

function admin_require_login(): void
{
    if (!admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function admin_user(): ?string
{
    return $_SESSION['admin_username'] ?? null;
}

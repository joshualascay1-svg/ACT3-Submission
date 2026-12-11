<?php
// auth.php – ACTIVITY 2. Include on EVERY protected page.
declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';   // db + helpers + session_start()

function require_login(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

function require_role(string ...$roles): void
{
    require_login();

    $role = $_SESSION['role'] ?? '';
    if (!in_array($role, $roles, true)) {
        http_response_code(403);
        require __DIR__ . '/403.php';
        exit;
    }
}
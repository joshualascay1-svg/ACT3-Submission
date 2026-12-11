<?php
// logout.php – ACTIVITY 1
// Goal: FULLY destroy the session so the old session ID becomes useless.
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

// TODO 1: Clear all session variables.
session_unset();
$_SESSION = [];

// TODO 2: Delete the session cookie in the browser.
$p = session_get_cookie_params();
setcookie(
    session_name(),
    '',
    time() - 42000,
    $p['path'],
    $p['domain'],
    (bool) $p['secure'],
    (bool) $p['httponly']
);

// TODO 3: Destroy the session on the server.
session_destroy();

// TODO 4: Redirect to login.php – and stop the script with exit.
header('Location: login.php');
exit;
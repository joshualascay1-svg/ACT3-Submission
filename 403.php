<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
http_response_code(403);
$pageTitle = '403 Forbidden';
$dashboardUrl = defined('BASE_URL') ? BASE_URL . '/dashboard.php' : 'dashboard.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>403 Forbidden</title>
    <?php if (defined('BASE_URL')): ?>
        <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/style.css">
    <?php endif; ?>
</head>
<body>
    <main class="container">
        <section class="card">
            <h1>403 – Access Denied</h1>
            <p>Sorry, you do not have permission to view this page.</p>
            <p><a href="<?= e($dashboardUrl) ?>">Go back to dashboard</a></p>
        </section>
    </main>
</body>
</html>
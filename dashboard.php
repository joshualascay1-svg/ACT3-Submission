<?php
declare(strict_types=1);
require __DIR__ . '/auth.php';
require_login();

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h1>Dashboard</h1>
    <p>Welcome, <strong><?= e($_SESSION['username'] ?? '') ?></strong>!</p>
    <p>Role: <span class="badge"><?= e($_SESSION['role'] ?? '') ?></span></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
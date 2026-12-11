<?php
// login.php – ACTIVITY 1
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Invalid username or password.';
    } else {
        // Fetch user using a prepared statement (also includes bonus lockout columns)
        $stmt = $conn->prepare(
            'SELECT id, username, password_hash, role, failed_attempts, locked_until
             FROM users
             WHERE username = ?
             LIMIT 1'
        );
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        // Check if account is currently locked
        $isLocked = false;
        if ($user && !empty($user['locked_until'])) {
            $lockedTimestamp = strtotime((string) $user['locked_until']);
            if ($lockedTimestamp !== false && $lockedTimestamp > time()) {
                $isLocked = true;
            }
        }

        if ($isLocked) {
            // Keep the exact same generic error message per handout instructions
            $error = 'Invalid username or password.';
        } elseif ($user && password_verify($password, (string) $user['password_hash'])) {
            // Successful login: reset lockout counters, regenerate session ID, store session data
            $resetStmt = $conn->prepare(
                'UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE id = ?'
            );
            $userId = (int) $user['id'];
            $resetStmt->bind_param('i', $userId);
            $resetStmt->execute();
            $resetStmt->close();

            session_regenerate_id(true);
            $_SESSION['user_id']  = $userId;
            $_SESSION['username'] = (string) $user['username'];
            $_SESSION['role']     = (string) $user['role'];

            header('Location: dashboard.php');
            exit;
        } else {
            // Failed login: increment failed_attempts and lock for 15 minutes at 5 attempts
            if ($user) {
                $attempts = ((int) ($user['failed_attempts'] ?? 0)) + 1;
                $userId = (int) $user['id'];

                if ($attempts >= 5) {
                    $lockStmt = $conn->prepare(
                        'UPDATE users
                         SET failed_attempts = ?, locked_until = DATE_ADD(NOW(), INTERVAL 15 MINUTE)
                         WHERE id = ?'
                    );
                    $lockStmt->bind_param('ii', $attempts, $userId);
                } else {
                    $lockStmt = $conn->prepare(
                        'UPDATE users SET failed_attempts = ? WHERE id = ?'
                    );
                    $lockStmt->bind_param('ii', $attempts, $userId);
                }
                $lockStmt->execute();
                $lockStmt->close();
            }

            $error = 'Invalid username or password.';
        }
    }
}

$pageTitle = 'Log In';
require __DIR__ . '/includes/header.php';
?>
<section class="card narrow">
    <h1>Log in</h1>

    <?php if ($msg = flash()): ?>
        <p class="flash"><?= e($msg) ?></p>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <ul class="errors">
            <li><?= e($error) ?></li>
        </ul>
    <?php endif; ?>

    <form method="post" action="login.php" novalidate>
        <label>Username
            <input type="text" name="username" value="<?= e($username) ?>" required autofocus>
        </label>
        <label>Password
            <input type="password" name="password" required autocomplete="current-password">
        </label>
        <button type="submit">Log in</button>
    </form>
    <p class="muted">No account yet? <a href="register.php">Create one</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
<?php
// register.php – ACTIVITY 1
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

$errors   = [];
$username = '';
$email    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm  = (string) ($_POST['confirm_password'] ?? '');

    // 1. Validate inputs
    if ($username === '') {
        $errors[] = 'Username is required.';
    } elseif (strlen($username) > 30) {
        $errors[] = 'Username must not exceed 30 characters.';
    } elseif (!preg_match('/^[A-Za-z0-9_]+$/', $username)) {
        $errors[] = 'Username may only contain letters, numbers, and underscores.';
    }

    if ($email === '') {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if ($password === '') {
        $errors[] = 'Password is required.';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long.';
    }

    if ($confirm === '' || $password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    // 2. Check if username or email already exists using a prepared statement
    if (empty($errors)) {
        $checkStmt = $conn->prepare(
            'SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1'
        );
        $checkStmt->bind_param('ss', $username, $email);
        $checkStmt->execute();
        $existing = $checkStmt->get_result()->fetch_assoc();
        $checkStmt->close();

        if ($existing) {
            $errors[] = 'Username or email is already taken.';
        }
    }

    // 3. Hash password and insert new user with default role 'student'
    if (empty($errors)) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $role         = 'student';

        $insertStmt = $conn->prepare(
            'INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)'
        );
        $insertStmt->bind_param('ssss', $username, $email, $passwordHash, $role);

        if ($insertStmt->execute()) {
            $insertStmt->close();
            flash('Registration successful. Please log in.');
            header('Location: login.php');
            exit;
        } else {
            $errors[] = 'Unable to register account right now. Please try again.';
            $insertStmt->close();
        }
    }
}

$pageTitle = 'Register';
require __DIR__ . '/includes/header.php';
?>
<section class="card narrow">
    <h1>Create an account</h1>

    <?php if (!empty($errors)): ?>
        <ul class="errors">
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="register.php" novalidate>
        <label>Username
            <input type="text" name="username" value="<?= e($username) ?>" required autofocus>
        </label>
        <label>Email
            <input type="email" name="email" value="<?= e($email) ?>" required>
        </label>
        <label>Password
            <input type="password" name="password" required autocomplete="new-password">
        </label>
        <label>Confirm Password
            <input type="password" name="confirm_password" required autocomplete="new-password">
        </label>
        <button type="submit">Register</button>
    </form>
    <p class="muted">Already have an account? <a href="login.php">Log in</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
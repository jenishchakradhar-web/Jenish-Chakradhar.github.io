<?php
require __DIR__ . '/connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } elseif (mb_strlen($username) > 50) {
        $error = 'Username must be 50 characters or fewer.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );
            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}

$pageTitle = 'Register - Dada Learns';
require __DIR__ . '/header.php';
?>
<main>
    <section>
        <h2>Register</h2>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post" action="register.php">
            <label for="username">Username</label>
            <input type="text" id="username" name="username"
                   placeholder="Username" maxlength="50" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   placeholder="Password" required>

            <button type="submit">Register</button>
        </form>
        <p>Already registered? <a href="login.php">Login here</a>.</p>
    </section>
</main>
<?php require __DIR__ . '/footer.php'; ?>

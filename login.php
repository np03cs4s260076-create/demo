<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: index.php');
        exit;
    }
    $error = 'Incorrect username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - NextLevel Learning</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="brand">
            <h1>NextLevel Learning</h1>
            <p>5CS045 Full Stack Web Development</p>
        </div>
        <nav>
            <a href="index.php">Home</a>
            <a href="add.php">Add Resource</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </nav>
    </header>
    <main class="form-page">
        <section>
            <h2>Login</h2>
            <?php if ($error): ?>
                <p class="errors"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <form method="post" class="crud-form">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" maxlength="50" autocomplete="username" required>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
                <div class="form-actions"><button type="submit">Login</button></div>
            </form>
        </section>
    </main>
    <footer>
        <p>&copy; 2026 NextLevel Learning | Made with Love â¤ï¸ Kamal Yadav</p>
    </footer>
</body>
</html>

<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - StudyHub</title>
  <link rel="stylesheet" href="week2.css">
</head>
<body>

  <header>
    <h1>StudyHub</h1>
    <p>Create an Account</p>
    <nav>
      <ul>
        <li><a href="index.php">Courses</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
      </ul>
    </nav>
  </header>

  <div class="main-grid">
    <main>
      <section>
        <h2>Register</h2>

        <?php if ($error): ?>
          <p class="errors"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post" class="crud-form">
          <input type="text" name="username" placeholder="Username">
          <input type="password" name="password" placeholder="Password">
          <button type="submit">Register</button>
        </form>
      </section>
    </main>
  </div>

  <footer>
    <p>StudyHub</p>
  </footer>

</body>
</html>
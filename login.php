<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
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
  <title>Login - StudyHub</title>
  <link rel="stylesheet" href="week2.css">
</head>
<body>

  <header>
    <h1>StudyHub</h1>
    <p>Login to Your Account</p>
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
        <h2>Login</h2>

        <?php if ($error): ?>
          <p class="errors"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post" class="crud-form">
          <input type="text" name="username" placeholder="Username">
          <input type="password" name="password" placeholder="Password">
          <button type="submit">Login</button>
        </form>
      </section>
    </main>
  </div>

  <footer>
    <p>StudyHub</p>
  </footer>

</body>
</html>
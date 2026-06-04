<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

if (admin_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim((string) ($_POST['username'] ?? ''));
    $pass = (string) ($_POST['password'] ?? '');
    try {
        $st = db()->prepare('SELECT id, username, password_hash FROM admin_users WHERE username = ? LIMIT 1');
        $st->execute([$user]);
        $row = $st->fetch();
        if ($row && password_verify($pass, $row['password_hash'])) {
            $_SESSION['admin_user_id'] = (int) $row['id'];
            $_SESSION['admin_username'] = $row['username'];
            header('Location: index.php');
            exit;
        }
        $error = 'Invalid username or password.';
    } catch (Throwable $e) {
        $error = 'Database error. Run database/install.php first.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,100..900;1,100..900&family=Source+Serif+4:ital,opsz,wght@0,8..144,200..900;1,8..144,200..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/admin.css">
</head>
<body class="admin-login-body">
  <div class="admin-login-card">
    <div class="admin-login-brand">
      <span class="eyebrow">Content Management</span>
      <h1>Admin Sign In</h1>
      <p class="muted">Thiru. Dayanidhi Maran — Official site</p>
    </div>
    <?php if ($error !== ''): ?>
      <div class="admin-alert admin-alert-error"><?= h($error) ?></div>
    <?php endif; ?>
    <form method="post" class="admin-form">
      <label>Username</label>
      <input type="text" name="username" required autocomplete="username" autofocus>
      <label>Password</label>
      <input type="password" name="password" required autocomplete="current-password">
      <button type="submit" class="admin-btn admin-btn-primary">Sign in</button>
    </form>
  </div>
</body>
</html>

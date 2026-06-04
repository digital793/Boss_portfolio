<?php
/**
 * One-time setup: http://localhost/boss_web_home/database/install.php
 * Creates database, tables, default admin (admin / Admin@2026).
 */
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/config.php';

header('Content-Type: text/html; charset=utf-8');

$errors = [];
$done = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['run'])) {
    try {
        $pdoRoot = new PDO(
            'mysql:host=' . DB_HOST . ';charset=' . DB_CHARSET,
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $dbName = str_replace('`', '``', DB_NAME);
        $pdoRoot->exec('CREATE DATABASE IF NOT EXISTS `' . $dbName . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        $pdoRoot->exec('USE `' . $dbName . '`');

        $schema = file_get_contents(__DIR__ . '/schema.sql');
        if ($schema === false) {
            throw new RuntimeException('schema.sql not found');
        }
        $pdoRoot->exec('SET FOREIGN_KEY_CHECKS=0');
        foreach (preg_split('/;\s*\R/', $schema) as $stmt) {
            $stmt = trim($stmt);
            if ($stmt === '' || str_starts_with($stmt, '--')) {
                continue;
            }
            $pdoRoot->exec($stmt);
        }
        $pdoRoot->exec('SET FOREIGN_KEY_CHECKS=1');

        $hash = password_hash('Admin@2026', PASSWORD_DEFAULT);
        $st = $pdoRoot->prepare('INSERT INTO admin_users (username, password_hash) VALUES (?, ?) ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash)');
        $st->execute(['admin', $hash]);

        $done = true;
    } catch (Throwable $e) {
        $errors[] = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Database install</title>
  <style>
    body { font-family: system-ui, sans-serif; max-width: 560px; margin: 2rem auto; padding: 0 1rem; }
    .ok { color: #166534; }
    .err { color: #991b1b; }
    button { padding: 0.6rem 1.2rem; cursor: pointer; }
  </style>
</head>
<body>
  <h1>Boss Web — DB install</h1>
  <?php if ($done): ?>
    <p class="ok">Done. Admin login: <strong>admin</strong> / <strong>Admin@2026</strong></p>
    <p>Remove or restrict <code>database/install.php</code> after use.</p>
    <p><a href="../admin/login.php">Admin login</a></p>
  <?php else: ?>
    <?php foreach ($errors as $e): ?>
      <p class="err"><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endforeach; ?>
    <p>Edit <code>includes/config.php</code> if needed, then run:</p>
    <form method="post">
      <button type="submit" name="run" value="1">Create database &amp; tables</button>
    </form>
  <?php endif; ?>
</body>
</html>

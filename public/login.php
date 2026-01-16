<?php
declare(strict_types=1);

$config = require __DIR__ . '/../src/config.php';
session_name($config['session_name']);
session_start();

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/flash.php';

db(); // init DB

if (!empty($_SESSION['user'])) {
  header('Location: /php-task-manager/public/index.php');
  exit;
}

$flash = flash_get();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim((string)($_POST['username'] ?? ''));
  $password = (string)($_POST['password'] ?? '');

  if ($username === '' || $password === '') {
    $error = 'Molim upiši korisničko ime i lozinku.';
  } else {
    $stmt = db()->prepare('SELECT id, username, password_hash, is_admin FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
      $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'username' => (string)$user['username'],
        'is_admin' => (int)$user['is_admin'],
      ];
      flash_set('success', 'Prijava uspješna.');
      header('Location: /php-task-manager/public/index.php');
      exit;
    } else {
      $error = 'Neispravno korisničko ime ili lozinka.';
    }
  }
}
?>
<!doctype html>
<html lang="hr">
<head>
  <meta charset="utf-8">
  <title>Prijava</title>
  <link rel="stylesheet" href="/php-task-manager/public/style.css">
</head>
<body class="container">
  <h1>Prijava</h1>

  <?php if ($flash): ?>
    <div class="alert <?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['msg']) ?></div>
  <?php endif; ?>

  <?php if ($error): ?>
    <div class="alert error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="post" class="card">
    <label>Korisničko ime</label>
    <input name="username" autocomplete="username" required>

    <label>Lozinka</label>
    <input name="password" type="password" autocomplete="current-password" required>

    <button type="submit">Prijavi se</button>
  </form>
</body>
</html>

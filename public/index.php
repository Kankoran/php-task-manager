<?php
declare(strict_types=1);

$config = require __DIR__ . '/../src/config.php';
session_name($config['session_name']);
session_start();

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/auth.php';
require __DIR__ . '/../src/flash.php';

require_login();

$userId = current_user_id();

$stmt = db()->prepare('SELECT id, title, created_at FROM tasks WHERE user_id = ? ORDER BY id DESC');
$stmt->execute([$userId]);
$tasks = $stmt->fetchAll();

$flash = flash_get();
$isAdmin = (int)($_SESSION['user']['is_admin'] ?? 0) === 1;
?>
<!doctype html>
<html lang="hr">
<head>
  <meta charset="utf-8">
  <title>Task Manager</title>
  <link rel="stylesheet" href="/php-task-manager/public/style.css">
</head>
<body class="container">
  <header class="row">
    <h1>Task Manager</h1>
    <div>
      <a class="btn" href="/php-task-manager/public/snake.php">Snake</a>
      <a class="btn" href="/php-task-manager/public/leaderboard.php">Leaderboard</a>

      <?php if ($isAdmin): ?>
        <a class="btn" href="/php-task-manager/public/users.php">Korisnici</a>
      <?php endif; ?>

      <span class="muted">Korisnik: <?= htmlspecialchars($_SESSION['user']['username']) ?></span>
      <a class="btn" href="/php-task-manager/public/logout.php">Odjava</a>
    </div>
  </header>

  <?php if ($flash): ?>
    <div class="alert <?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['msg']) ?></div>
  <?php endif; ?>

  <section class="card">
    <h2>Dodaj zadatak</h2>
    <form method="post" action="/php-task-manager/public/add_task.php" class="row">
      <input name="title" placeholder="Npr. Predati projekt" required maxlength="200">
      <button type="submit">Dodaj</button>
    </form>
  </section>

  <section class="card">
    <h2>Moji zadaci</h2>

    <?php if (!$tasks): ?>
      <p class="muted">Nema zadataka. Dodaj prvi gore.</p>
    <?php else: ?>
      <ul class="list">
        <?php foreach ($tasks as $t): ?>
          <li class="item">
            <span><?= htmlspecialchars($t['title']) ?></span>
            <small class="muted"><?= htmlspecialchars($t['created_at']) ?></small>
            <a class="danger"
               href="/php-task-manager/public/delete_task.php?id=<?= (int)$t['id'] ?>"
               onclick="return confirm('Obrisati zadatak?')">Obriši</a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>
</body>
</html>

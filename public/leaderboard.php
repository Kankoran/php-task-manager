<?php
declare(strict_types=1);

$config = require __DIR__ . '/../src/config.php';
session_name($config['session_name']);
session_start();

require __DIR__ . '/../src/auth.php';
require __DIR__ . '/../src/db.php';
require_login();

$stmt = db()->query("
  SELECT u.username, s.score, s.created_at
  FROM scores s
  JOIN users u ON u.id = s.user_id
  ORDER BY s.score DESC, s.created_at DESC
  LIMIT 10
");
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html lang="hr">
<head>
  <meta charset="utf-8">
  <title>Leaderboard</title>
  <link rel="stylesheet" href="/php-task-manager/public/style.css">
</head>
<body class="container">
  <header class="row">
    <h1>Leaderboard (Top 10)</h1>
    <div>
      <a class="btn" href="/php-task-manager/public/snake.php">Snake</a>
      <a class="btn" href="/php-task-manager/public/index.php">Nazad</a>
    </div>
  </header>

  <section class="card">
    <?php if (!$rows): ?>
      <p class="muted">Nema rezultata još.</p>
    <?php else: ?>
      <table style="width:100%; border-collapse: collapse;">
        <thead>
          <tr>
            <th style="text-align:left; padding:8px;">#</th>
            <th style="text-align:left; padding:8px;">Korisnik</th>
            <th style="text-align:left; padding:8px;">Score</th>
            <th style="text-align:left; padding:8px;">Vrijeme</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $i => $r): ?>
            <tr>
              <td style="padding:8px; border-top:1px solid #eee;"><?= $i + 1 ?></td>
              <td style="padding:8px; border-top:1px solid #eee;"><?= htmlspecialchars($r['username']) ?></td>
              <td style="padding:8px; border-top:1px solid #eee;"><?= (int)$r['score'] ?></td>
              <td style="padding:8px; border-top:1px solid #eee;"><?= htmlspecialchars($r['created_at']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </section>
</body>
</html>

<?php
declare(strict_types=1);

$config = require __DIR__ . '/../src/config.php';
session_name($config['session_name']);
session_start();

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/auth.php';
require __DIR__ . '/../src/flash.php';

require_admin();

$flash = flash_get();
$error = '';

// KREIRANJE KORISNIKA
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim((string)($_POST['username'] ?? ''));
  $password = (string)($_POST['password'] ?? '');
  $isAdmin  = isset($_POST['is_admin']) ? 1 : 0;

  if ($username === '' || $password === '') {
    $error = 'Username i password su obavezni.';
  } elseif (mb_strlen($username) < 3 || mb_strlen($username) > 30) {
    $error = 'Username mora imati 3–30 znakova.';
  } elseif (mb_strlen($password) < 6) {
    $error = 'Lozinka mora imati barem 6 znakova.';
  } else {
    $hash = password_hash($password, PASSWORD_BCRYPT);

    try {
      $stmt = db()->prepare(
        'INSERT INTO users (username, password_hash, is_admin) VALUES (?, ?, ?)'
      );
      $stmt->execute([$username, $hash, $isAdmin]);

      flash_set('success', 'Korisnik uspješno kreiran.');
      header('Location: /php-task-manager/public/users.php');
      exit;
    } catch (PDOException $e) {
      $error = 'Korisničko ime već postoji.';
    }
  }
}

// LISTA KORISNIKA
$stmt = db()->query(
  'SELECT id, username, is_admin, created_at FROM users ORDER BY id DESC'
);
$users = $stmt->fetchAll();

$currentId = (int)($_SESSION['user']['id'] ?? 0);
?>
<!doctype html>
<html lang="hr">
<head>
  <meta charset="utf-8">
  <title>Upravljanje korisnicima</title>
  <link rel="stylesheet" href="/php-task-manager/public/style.css">
</head>
<body class="container">

  <header class="row">
    <h1>Upravljanje korisnicima</h1>
    <div>
      <a class="btn" href="/php-task-manager/public/index.php">Nazad</a>
      <a class="btn" href="/php-task-manager/public/logout.php">Odjava</a>
    </div>
  </header>

  <?php if ($flash): ?>
    <div class="alert <?= htmlspecialchars($flash['type']) ?>">
      <?= htmlspecialchars($flash['msg']) ?>
    </div>
  <?php endif; ?>

  <?php if ($error): ?>
    <div class="alert error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <!-- KREIRANJE KORISNIKA -->
  <section class="card">
    <h2>Kreiraj korisnika</h2>

    <form method="post">
      <label>Username</label>
      <input name="username" required maxlength="30">

      <label>Password</label>
      <input name="password" type="password" required minlength="6">

      <label style="display:flex; gap:8px; align-items:center; margin-top:10px;">
        <input type="checkbox" name="is_admin" value="1">
        Admin
      </label>

      <div style="margin-top:12px;">
        <button type="submit">Kreiraj</button>
      </div>
    </form>
  </section>

  <!-- LISTA KORISNIKA -->
  <section class="card">
    <h2>Postojeći korisnici</h2>

    <?php if (!$users): ?>
      <p class="muted">Nema korisnika.</p>
    <?php else: ?>
      <table style="width:100%; border-collapse: collapse;">
        <thead>
          <tr>
            <th style="padding:8px; text-align:left;">ID</th>
            <th style="padding:8px; text-align:left;">Username</th>
            <th style="padding:8px; text-align:left;">Admin</th>
            <th style="padding:8px; text-align:left;">Kreiran</th>
            <th style="padding:8px; text-align:left;">Akcija</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <?php $uid = (int)$u['id']; ?>
            <tr>
              <td style="padding:8px; border-top:1px solid #eee;">
                <?= $uid ?>
              </td>
              <td style="padding:8px; border-top:1px solid #eee;">
                <?= htmlspecialchars($u['username']) ?>
              </td>
              <td style="padding:8px; border-top:1px solid #eee;">
                <?= ((int)$u['is_admin'] === 1) ? 'DA' : 'NE' ?>
              </td>
              <td style="padding:8px; border-top:1px solid #eee;">
                <?= htmlspecialchars($u['created_at']) ?>
              </td>
              <td style="padding:8px; border-top:1px solid #eee;">
                <?php if ($uid === $currentId): ?>
                  <span class="muted">—</span>
                <?php else: ?>
                  <a class="danger"
                     href="/php-task-manager/public/delete_user.php?id=<?= $uid ?>"
                     onclick="return confirm('Obrisati korisnika i sve njegove podatke?')">
                    Obriši
                  </a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </section>

</body>
</html>

<?php
declare(strict_types=1);

$config = require __DIR__ . '/../src/config.php';
session_name($config['session_name']);
session_start();

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/auth.php';
require __DIR__ . '/../src/flash.php';

require_login();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
  flash_set('error', 'Neispravan ID.');
  header('Location: /php-task-manager/public/index.php');
  exit;
}

$stmt = db()->prepare('DELETE FROM tasks WHERE id = ? AND user_id = ?');
$stmt->execute([$id, current_user_id()]);

flash_set('success', 'Zadatak obrisan.');
header('Location: /php-task-manager/public/index.php');
exit;

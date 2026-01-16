<?php
declare(strict_types=1);

$config = require __DIR__ . '/../src/config.php';
session_name($config['session_name']);
session_start();

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/auth.php';
require __DIR__ . '/../src/flash.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: /php-task-manager/public/index.php');
  exit;
}

$title = trim((string)($_POST['title'] ?? ''));
if ($title === '') {
  flash_set('error', 'Naslov zadatka ne smije biti prazan.');
  header('Location: /php-task-manager/public/index.php');
  exit;
}

$stmt = db()->prepare('INSERT INTO tasks (user_id, title) VALUES (?, ?)');
$stmt->execute([current_user_id(), $title]);

flash_set('success', 'Zadatak dodan.');
header('Location: /php-task-manager/public/index.php');
exit;

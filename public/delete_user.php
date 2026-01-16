<?php
declare(strict_types=1);

$config = require __DIR__ . '/../src/config.php';
session_name($config['session_name']);
session_start();

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/auth.php';
require __DIR__ . '/../src/flash.php';

require_admin();

$targetId = (int)($_GET['id'] ?? 0);
if ($targetId <= 0) {
  flash_set('error', 'Neispravan ID korisnika.');
  header('Location: /php-task-manager/public/users.php');
  exit;
}

$currentId = (int)($_SESSION['user']['id'] ?? 0);
if ($targetId === $currentId) {
  flash_set('error', 'Ne možeš obrisati trenutno prijavljenog admina.');
  header('Location: /php-task-manager/public/users.php');
  exit;
}

// brisanje korisnika (cascade briše tasks/scores)
$stmt = db()->prepare('DELETE FROM users WHERE id = ?');
$stmt->execute([$targetId]);

flash_set('success', 'Korisnik obrisan.');
header('Location: /php-task-manager/public/users.php');
exit;

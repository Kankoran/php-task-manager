<?php
declare(strict_types=1);

$config = require __DIR__ . '/../src/config.php';
session_name($config['session_name']);
session_start();

header('Content-Type: application/json; charset=utf-8');

require __DIR__ . '/../src/auth.php';
require __DIR__ . '/../src/db.php';

if (empty($_SESSION['user'])) {
  http_response_code(401);
  echo json_encode(['ok' => false, 'error' => 'Niste prijavljeni.']);
  exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw ?: '', true);

$score = (int)($data['score'] ?? -1);
if ($score < 0 || $score > 1000000) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'error' => 'Neispravan score.']);
  exit;
}

$stmt = db()->prepare('INSERT INTO scores (user_id, score) VALUES (?, ?)');
$stmt->execute([(int)$_SESSION['user']['id'], $score]);

echo json_encode(['ok' => true]);

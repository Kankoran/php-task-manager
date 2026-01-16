<?php
declare(strict_types=1);

function db(): PDO {
  static $pdo = null;
  if ($pdo instanceof PDO) return $pdo;

  $config = require __DIR__ . '/config.php';
  $path = $config['db']['path'];

  $dir = dirname($path);
  if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
  }

  $pdo = new PDO('sqlite:' . $path, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);

  $pdo->exec('PRAGMA foreign_keys = ON');

  // provjeri da sve tablice postoje
  $requiredTables = ['users', 'tasks', 'scores'];
  foreach ($requiredTables as $table) {
    if (!sqlite_table_exists($pdo, $table)) {
      init_sqlite_schema($pdo);
      seed_demo_user($pdo);
      break;
    }
  }

  return $pdo;
}

function sqlite_table_exists(PDO $pdo, string $table): bool {
  $stmt = $pdo->prepare(
    "SELECT name FROM sqlite_master WHERE type='table' AND name=?"
  );
  $stmt->execute([$table]);
  return (bool)$stmt->fetchColumn();
}

function init_sqlite_schema(PDO $pdo): void {
  $schemaPath = __DIR__ . '/../sql/schema_sqlite.sql';
  $sql = file_get_contents($schemaPath);
  if ($sql === false) {
    throw new RuntimeException('Ne mogu pročitati schema_sqlite.sql');
  }
  $pdo->exec($sql);
}

function seed_demo_user(PDO $pdo): void {
  $username = 'admin';
  $password = 'admin123';
  $hash = password_hash($password, PASSWORD_BCRYPT);

  // neće puknuti ako već postoji
  $stmt = $pdo->prepare(
    'INSERT OR IGNORE INTO users (username, password_hash, is_admin)
     VALUES (?, ?, 1)'
  );
  $stmt->execute([$username, $hash]);
}

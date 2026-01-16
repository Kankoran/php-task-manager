<?php
declare(strict_types=1);

require __DIR__ . '/../src/db.php';

$pdo = db();

echo "<pre>";
echo "DB file: " . realpath(__DIR__ . '/../data/app.sqlite') . PHP_EOL;
echo "Schema file: " . realpath(__DIR__ . '/../sql/schema_sqlite.sql') . PHP_EOL;
echo PHP_EOL;

$rows = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name")->fetchAll();
echo "Tables:" . PHP_EOL;
foreach ($rows as $r) {
  echo "- " . $r['name'] . PHP_EOL;
}
echo "</pre>";

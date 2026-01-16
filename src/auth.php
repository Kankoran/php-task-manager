<?php
declare(strict_types=1);

function require_login(): void {
  if (empty($_SESSION['user'])) {
    header('Location: /php-task-manager/public/login.php');
    exit;
  }
}

function require_admin(): void {
  require_login();
  if ((int)($_SESSION['user']['is_admin'] ?? 0) !== 1) {
    http_response_code(403);
    echo "403 Forbidden";
    exit;
  }
}

function current_user_id(): int {
  return (int)($_SESSION['user']['id'] ?? 0);
}

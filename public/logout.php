<?php
declare(strict_types=1);

$config = require __DIR__ . '/../src/config.php';
session_name($config['session_name']);
session_start();

session_destroy();
header('Location: /php-task-manager/public/login.php');
exit;

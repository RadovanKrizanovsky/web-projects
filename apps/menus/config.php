<?php
require __DIR__ . '/../../config/bootstrap.php';

$hostname = appEnv('DB_MENU_HOST', 'localhost');
$username = appEnv('DB_MENU_USER', '*input username*');
$password = appEnv('DB_MENU_PASS', '*input password*');
$dbname = appEnv('DB_MENU_NAME', 'zadanieDva');
?>
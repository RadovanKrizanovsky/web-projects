<?php
require __DIR__ . '/../../config/bootstrap.php';

$hostname = appEnv('DB_OLY_HOST', 'localhost');
$username = appEnv('DB_OLY_USER', '*input username*');
$password = appEnv('DB_OLY_PASS', '*input password*');
$dbname = appEnv('DB_OLY_NAME', 'olympic_games');
?>
<?php
require __DIR__ . '/../../config/bootstrap.php';

$hostname = appEnv('DB_GEO_HOST', 'localhost');
$username = appEnv('DB_GEO_USER', '*input username*');
$password = appEnv('DB_GEO_PASS', '*input password*');
$dbname = appEnv('DB_GEO_NAME', 'zadanieStyri');
?>
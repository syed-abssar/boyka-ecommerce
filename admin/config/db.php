<?php
declare(strict_types=1);

$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: '';
$dbName = getenv('DB_NAME') ?: 'boyka';
$dbPort = (int)(getenv('DB_PORT') ?: 3306);

$mysqli = @new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
if ($mysqli->connect_errno) {
  http_response_code(500);
  echo 'Database connection failed: ' . htmlspecialchars($mysqli->connect_error);
  exit;
}

$mysqli->set_charset('utf8mb4');
?>



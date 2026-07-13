<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

function require_login(): void {
  if (empty($_SESSION['admin_id'])) {
    header('Location: /boyka/admin/login.php');
    exit;
  }
}

function attempt_login(mysqli $mysqli, string $username, string $password): bool {
  $stmt = $mysqli->prepare('SELECT id, username, password FROM admin WHERE username = ? LIMIT 1');
  if (!$stmt) return false;
  $stmt->bind_param('s', $username);
  $stmt->execute();
  $res = $stmt->get_result();
  $row = $res->fetch_assoc();
  $stmt->close();

  if (!$row) return false;

  $hash = (string)($row['password'] ?? '');
  $valid = password_verify($password, $hash);
  if (!$valid) return false;

  $_SESSION['admin_id'] = (int)$row['id'];
  $_SESSION['admin_username'] = (string)$row['username'];
  session_regenerate_id(true);
  return true;
}
?>



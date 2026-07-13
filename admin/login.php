<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = (string)($_POST['password'] ?? '');
  if ($username === '' || $password === '') {
    $errors[] = 'Username and password are required';
  } else if (!attempt_login($mysqli, $username, $password)) {
    $errors[] = 'Invalid credentials';
  } else {
    header('Location: /boyka/admin/index.php');
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BOYKA Admin · Login</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{--bg:#f8fafc;--muted:#475569;--text:#0f172a;--brand:#7c3aed;--brand-2:#06b6d4}
    *{box-sizing:border-box}body{margin:0;font-family:'Inter',system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;background:linear-gradient(135deg,#f8fafc,#eef2ff 45%,#e0e7ff);color:var(--text)}
    .wrap{min-height:100vh;display:grid;place-items:center;padding:24px}
    .card{width:100%;max-width:420px;background:#ffffffcc;backdrop-filter:blur(8px);border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 10px 30px rgba(2,6,23,.08);padding:22px}
    .title{font-weight:700;margin-bottom:6px}
    .subtitle{color:#64748b;margin-bottom:16px}
    .field{margin:12px 0}
    label{display:block;color:#64748b;margin-bottom:6px}
    input{width:100%;padding:12px 12px;border-radius:12px;border:1px solid #e2e8f0;background:#fff;color:#0f172a}
    .btn{display:inline-block;background:linear-gradient(135deg,var(--brand),var(--brand-2));padding:10px 14px;border-radius:10px;color:#fff;text-decoration:none;border:0;cursor:pointer;width:100%;font-weight:600}
    .error{background:#fee2e2;border:1px solid #fecaca;color:#7f1d1d;padding:10px 12px;border-radius:10px;margin-bottom:10px}
  </style>
  </head>
  <body>
    <div class="wrap">
      <form class="card" method="post">
        <div class="title">BOYKA Admin</div>
        <div class="subtitle">Sign in to continue</div>
        <?php if ($errors): ?>
          <div class="error"><?php echo htmlspecialchars(implode(' · ', $errors)); ?></div>
        <?php endif; ?>
        <div class="field">
          <label for="username">Username</label>
          <input id="username" name="username" placeholder="admin" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" />
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input id="password" name="password" type="password" placeholder="••••••••" />
        </div>
        <div class="field">
          <button class="btn" type="submit">Login</button>
        </div>
      </form>
    </div>
  </body>
  </html>


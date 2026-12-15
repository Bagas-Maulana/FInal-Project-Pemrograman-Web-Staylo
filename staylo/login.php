<?php
require 'config.php';
if (!empty($_SESSION['user'])) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $st->execute([trim($_POST['username'] ?? '')]);
    $u = $st->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['id'], 'nama' => $u['nama']];
        header('Location: dashboard.php'); exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk | Staylo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head><body>
<div class="login-wrap"><div class="card login-card p-4">
  <h1 class="h2 mb-1">Staylo</h1>
  <p class="text-muted">Masuk untuk mengelola reservasi hotel.</p>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="needs-validation" novalidate>
    <input type="hidden" name="csrf" value="<?= csrf() ?>">
    <div class="mb-3"><label class="form-label">Username</label>
      <input name="username" class="form-control" required autofocus>
      <div class="invalid-feedback">Username wajib diisi.</div></div>
    <div class="mb-3"><label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" required>
      <div class="invalid-feedback">Password wajib diisi.</div></div>
    <button class="btn btn-primary w-100">Masuk</button>
  </form>
</div></div>
<script src="assets/js/app.js"></script>
</body></html>

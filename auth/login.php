<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $stmt = db()->prepare('SELECT * FROM users WHERE username = :username');
    $stmt->execute(['username' => trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = $user;
        header('Location: ../pages/admin/dashboard.php');
        exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login - Garage Motor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/css/app.css" rel="stylesheet">
</head>
<body class="login-page">
<main class="container d-flex align-items-center justify-content-center min-vh-100">
  <div class="glass login-card col-12 col-md-5 col-lg-4 p-4">
    <div class="text-center mb-4"><i class="bi bi-lightning-charge-fill text-danger fs-1"></i><h1 class="h3 mt-2">GARAGE MOTOR</h1><p class="text-secondary">Panel Operasional Showroom</p></div>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <label class="form-label">Username</label><input class="form-control mb-3" name="username" required autofocus>
      <label class="form-label">Password</label><input class="form-control mb-4" type="password" name="password" required>
      <button class="btn btn-crf w-100">MASUK <i class="bi bi-arrow-right"></i></button>
    </form>
  </div>
</main>
</body>
</html>

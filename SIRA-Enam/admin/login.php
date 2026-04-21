<?php
require_once '../config.php';
if (isAdmin()) { header('Location: index.php'); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = sanitize($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    $s = $pdo->prepare("SELECT * FROM admin_users WHERE username=? AND aktif=1");
    $s->execute([$u]);
    $adm = $s->fetch();
    if ($adm && password_verify($p, $adm['password'])) {
        $_SESSION['admin_id']   = $adm['id'];
        $_SESSION['admin_name'] = $adm['nama_lengkap'];
        $_SESSION['admin_role'] = $adm['role'];
        header('Location: index.php'); exit;
    } else {
        $err = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login Admin — SIMANTRI</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh">
<div class="col-11 col-sm-8 col-md-5 col-lg-4">
  <div class="card border-0 shadow-lg" style="border-radius:16px;overflow:hidden">
    <div class="card-header text-white text-center py-4" style="background:linear-gradient(135deg,#1a56db,#0f3460)">
      <i class="bi bi-hospital-fill fs-1"></i>
      <h5 class="mt-2 mb-0 fw-bold"><?= FASKES_NAME ?></h5>
      <small class="opacity-75">Panel Administrasi SIMANTRI</small>
    </div>
    <div class="card-body p-4">
      <?php if ($err): ?>
        <div class="alert alert-danger py-2">
          <i class="bi bi-exclamation-circle me-2"></i><?= $err ?>
        </div>
      <?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label fw-medium">Username</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label fw-medium">Password</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
          </div>
        </div>
        <button type="submit" class="btn btn-primary w-100 btn-lg fw-semibold">
          <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
        </button>
      </form>
    </div>
  </div>
  <div class="text-center mt-3">
    <a href="../index.php" class="text-muted small">
      <i class="bi bi-arrow-left me-1"></i>Kembali ke Pendaftaran
    </a>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
//Usuario: admin contraseña: congreso2026
require_once '../includes/init.php';

if (isset($_SESSION['admin_ok']) && $_SESSION['admin_ok']) {
    header('Location: panel.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['usuario']  ?? '');
    $p = trim($_POST['password'] ?? '');
    if ($u === ADMIN_USER && $p === ADMIN_PASS) {
        $_SESSION['admin_ok']   = true;
        $_SESSION['admin_user'] = $u;
        header('Location: panel.php');
        exit;
    }
    $error = 'Usuario o contraseña incorrectos.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin — Congreso 2026</title>
<style>
*    { box-sizing:border-box; margin:0; padding:0; }
body { min-height:100vh; display:flex; align-items:center; justify-content:center;
       background: linear-gradient(135deg,#1a1a2e 0%,#16213e 50%,#0f3460 100%);
       font-family: Arial, sans-serif; }
.card{ background:white; padding:44px 40px; border-radius:14px;
       box-shadow:0 10px 40px rgba(0,0,0,0.4); width:100%; max-width:380px; }
.lock{ text-align:center; font-size:46px; margin-bottom:12px; }
h1   { text-align:center; font-size:20px; color:#222; margin-bottom:4px; }
.sub { text-align:center; color:#888; font-size:13px; margin-bottom:28px; }
label{ display:block; font-weight:bold; font-size:13px; color:#444; margin-bottom:6px; }
input{ width:100%; padding:12px; border:1px solid #ccc; border-radius:7px;
       font-size:15px; margin-bottom:18px; }
input:focus{ border-color:#00bcd4; outline:none; }
.btn { width:100%; background:#1a1a2e; color:white; padding:13px;
       border:none; border-radius:7px; font-size:16px; cursor:pointer; }
.btn:hover{ background:#00bcd4; }
.err { background:#ffe0e0; color:#c00; padding:11px; border-radius:6px;
       margin-bottom:18px; font-size:14px; text-align:center; }
.back{ text-align:center; margin-top:18px; }
.back a{ color:#00bcd4; text-decoration:none; font-size:13px; }
</style>
</head>
<body>
<div class="card">
  <div class="lock">🔐</div>
  <h1>Panel de Administración</h1>
  <p class="sub">Congreso Internacional de Tecnología 2026</p>

  <?php if ($error): ?>
  <div class="err">⚠️ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST">
    <label>Usuario</label>
    <input type="text" name="usuario" required autofocus
           value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>">
    <label>Contraseña</label>
    <input type="password" name="password" required>
    <button type="submit" class="btn">Entrar →</button>
  </form>
  <div class="back"><a href="../index.html">← Volver al sitio</a></div>
</div>

<style>
.campo-error { border-color: #e53935 !important; background: #fff5f5 !important; }
.msg-error   { color: #c00; font-size: 12px; margin-top: 4px; display: block; }
</style>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Validación del lado del cliente -->
<script src="../js/validacion.js"></script>

</body>
</html>


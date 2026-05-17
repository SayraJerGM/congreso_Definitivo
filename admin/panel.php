<?php
require_once '../includes/init.php';

// Proteger con sesión
if (!isset($_SESSION['admin_ok']) || !$_SESSION['admin_ok']) {
    header('Location: login.php');
    exit;
}

$db  = getDB();
$sec = $_GET['s'] ?? 'dashboard';

// ── Estadísticas ─────────────────────────────────────────────
$n_part  = (int)$db->query("SELECT COUNT(*) c FROM participantes WHERE paypal_status='COMPLETED'")->fetch_assoc()['c'];
$n_pon   = (int)$db->query("SELECT COUNT(*) c FROM ponentes      WHERE paypal_status='COMPLETED'")->fetch_assoc()['c'];
$total   = $n_part + $n_pon;
$ingresos= (float)$db->query("SELECT COALESCE(SUM(monto),0) t FROM participantes WHERE paypal_status='COMPLETED'")->fetch_assoc()['t']
         + (float)$db->query("SELECT COALESCE(SUM(monto),0) t FROM ponentes      WHERE paypal_status='COMPLETED'")->fetch_assoc()['t'];

$participantes = $db->query("SELECT * FROM participantes ORDER BY fecha_registro DESC")->fetch_all(MYSQLI_ASSOC);
$ponentes      = $db->query("SELECT * FROM ponentes      ORDER BY fecha_registro DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel Admin — Congreso 2026</title>
<style>
/* ── Reset & base ── */
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,sans-serif;background:#f0f2f5;color:#333;}
a{text-decoration:none;}

/* ── Sidebar ── */
.sidebar{position:fixed;left:0;top:0;height:100vh;width:230px;
         background:#1a1a2e;color:white;display:flex;flex-direction:column;z-index:50;}
.sb-header{padding:24px 20px;background:#12122a;border-bottom:1px solid #2a2a4a;}
.sb-header h2{font-size:15px;color:#00bcd4;}
.sb-header p {font-size:12px;color:#aaa;margin-top:3px;}
.sb-nav a{display:flex;align-items:center;gap:10px;padding:13px 20px;
          color:#bbb;border-left:3px solid transparent;font-size:14px;transition:.2s;}
.sb-nav a:hover,.sb-nav a.act{background:rgba(0,188,212,.12);color:white;border-left-color:#00bcd4;}
.sb-footer{margin-top:auto;padding:16px 20px;border-top:1px solid #2a2a4a;font-size:12px;color:#666;}
.sb-footer a{color:#ff4081;}

/* ── Main ── */
.main{margin-left:230px;padding:28px;min-height:100vh;}
.page-title{font-size:22px;font-weight:bold;color:#222;margin-bottom:22px;}

/* ── Stats ── */
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:28px;}
.stat{background:white;padding:20px;border-radius:10px;
      box-shadow:0 2px 8px rgba(0,0,0,.07);border-top:4px solid;}
.stat.azul  {border-color:#2196f3;}
.stat.verde {border-color:#4caf50;}
.stat.naranja{border-color:#ff9800;}
.stat.morado{border-color:#9c27b0;}
.stat-n{font-size:30px;font-weight:bold;color:#222;}
.stat-l{font-size:12px;color:#888;margin-top:3px;}

/* ── Card ── */
.card{background:white;border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,.07);
      margin-bottom:26px;overflow:hidden;}
.card-head{padding:16px 20px;border-bottom:1px solid #eee;
           display:flex;justify-content:space-between;align-items:center;}
.card-head h3{font-size:15px;color:#222;}
.badge{background:#00bcd4;color:white;padding:2px 10px;border-radius:20px;font-size:12px;}
.link-sec{color:#00bcd4;font-size:13px;}

/* ── Table ── */
.tbl-wrap{overflow-x:auto;}
table{width:100%;border-collapse:collapse;}
th{background:#f8f9fa;padding:11px 14px;text-align:left;font-size:11px;
   color:#666;text-transform:uppercase;border-bottom:2px solid #eee;}
td{padding:11px 14px;border-bottom:1px solid #f2f2f2;font-size:13px;}
tr:hover td{background:#fafafa;}
.ok  {color:#2e7d32;font-weight:bold;}
.pend{color:#e65100;}
.tipo-b{padding:2px 9px;border-radius:20px;font-size:11px;font-weight:bold;display:inline-block;}
.tp-ponencia{background:#e3f2fd;color:#1565c0;}
.tp-memoria {background:#f3e5f5;color:#6a1b9a;}
.btn-sm{background:#00bcd4;color:white;padding:3px 9px;border-radius:4px;font-size:11px;}
.empty{text-align:center;color:#aaa;padding:30px;font-size:14px;}

/* ── Export buttons ── */
.exp-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px;max-width:500px;}
.exp-card{background:white;border-radius:10px;padding:28px;text-align:center;
          box-shadow:0 2px 8px rgba(0,0,0,.07);}
.exp-icon{font-size:42px;margin-bottom:10px;}
.exp-card h3{margin-bottom:6px;color:#222;}
.exp-card p{color:#888;font-size:12px;margin-bottom:14px;}
.btn-exp{background:#4caf50;color:white;padding:9px 20px;
         border-radius:6px;font-size:14px;display:inline-block;}
.btn-exp:hover{background:#2e7d32;}

/* ── Responsive ── */
@media(max-width:900px){
  .sidebar{width:56px;}
  .sb-header h2,.sb-header p,.sb-nav a span,.sb-footer{display:none;}
  .sb-nav a{justify-content:center;padding:14px;}
  .main{margin-left:56px;}
  .stats{grid-template-columns:repeat(2,1fr);}
}
@media(max-width:600px){
  .stats{grid-template-columns:1fr;}
  .main{padding:14px;}
}
</style>
</head>
<body>

<!-- ═══ SIDEBAR ═══ -->
<div class="sidebar">
  <div class="sb-header">
    <h2>🏛️ Congreso 2026</h2>
    <p>Administración</p>
  </div>
  <nav class="sb-nav">
    <a href="panel.php?s=dashboard"     class="<?= $sec==='dashboard'?'act':'' ?>"><span>📊</span><span>Dashboard</span></a>
    <a href="panel.php?s=participantes" class="<?= $sec==='participantes'?'act':'' ?>"><span>👥</span><span>Participantes</span></a>
    <a href="panel.php?s=ponentes"      class="<?= $sec==='ponentes'?'act':'' ?>"><span>🎤</span><span>Ponentes</span></a>
    <a href="panel.php?s=exportar"      class="<?= $sec==='exportar'?'act':'' ?>"><span>📥</span><span>Exportar</span></a>
  </nav>
  <div class="sb-footer">
    <p style="margin-bottom:6px;"><?= htmlspecialchars($_SESSION['admin_user']) ?></p>
    <a href="logout.php">🚪 Salir</a>
  </div>
</div>

<!-- ═══ MAIN ═══ -->
<div class="main">

<?php if ($sec === 'dashboard'): ?>
<!-- ── DASHBOARD ── -->
<div class="page-title">📊 Dashboard</div>

<div class="stats">
  <div class="stat azul">
    <div class="stat-n"><?= $total ?></div>
    <div class="stat-l">Total asistentes</div>
  </div>
  <div class="stat verde">
    <div class="stat-n"><?= $n_part ?></div>
    <div class="stat-l">Participantes</div>
  </div>
  <div class="stat naranja">
    <div class="stat-n"><?= $n_pon ?></div>
    <div class="stat-l">Ponentes</div>
  </div>
  <div class="stat morado">
    <div class="stat-n">$<?= number_format($ingresos,0) ?></div>
    <div class="stat-l">Ingresos USD</div>
  </div>
</div>

<!-- Participantes recientes -->
<div class="card">
  <div class="card-head">
    <h3>Últimos participantes</h3>
    <a href="panel.php?s=participantes" class="link-sec">Ver todos →</a>
  </div>
  <div class="tbl-wrap">
  <table>
    <tr><th>Folio</th><th>Nombre</th><th>Correo</th><th>Institución</th><th>Fecha</th><th>Estado</th></tr>
    <?php foreach(array_slice($participantes,0,5) as $r): ?>
    <tr>
      <td>P-<?= str_pad($r['id'],5,'0',STR_PAD_LEFT) ?></td>
      <td><?= htmlspecialchars($r['nombre']) ?></td>
      <td><?= htmlspecialchars($r['correo']) ?></td>
      <td><?= htmlspecialchars($r['institucion']) ?></td>
      <td><?= date('d/m/Y',strtotime($r['fecha_registro'])) ?></td>
      <td><?= $r['paypal_status']==='COMPLETED'?'<span class="ok">✓ Pagado</span>':'<span class="pend">Pendiente</span>' ?></td>
    </tr>
    <?php endforeach; ?>
    <?php if(empty($participantes)): ?><tr><td colspan="6" class="empty">Sin participantes aún</td></tr><?php endif; ?>
  </table>
  </div>
</div>

<!-- Ponentes recientes -->
<div class="card">
  <div class="card-head">
    <h3>Últimos ponentes</h3>
    <a href="panel.php?s=ponentes" class="link-sec">Ver todos →</a>
  </div>
  <div class="tbl-wrap">
  <table>
    <tr><th>Folio</th><th>Nombre</th><th>Institución</th><th>Tipo</th><th>Archivo</th><th>Estado</th></tr>
    <?php foreach(array_slice($ponentes,0,5) as $r): ?>
    <tr>
      <td>S-<?= str_pad($r['id'],5,'0',STR_PAD_LEFT) ?></td>
      <td><?= htmlspecialchars($r['nombre']) ?></td>
      <td><?= htmlspecialchars($r['institucion']) ?></td>
      <td><span class="tipo-b tp-<?= $r['tipo_envio'] ?>"><?= ucfirst($r['tipo_envio']) ?></span></td>
      <td><?= $r['archivo_nombre'] ? '<span class="ok">✓ Sí</span>' : '—' ?></td>
      <td><?= $r['paypal_status']==='COMPLETED'?'<span class="ok">✓ Pagado</span>':'<span class="pend">Pendiente</span>' ?></td>
    </tr>
    <?php endforeach; ?>
    <?php if(empty($ponentes)): ?><tr><td colspan="6" class="empty">Sin ponentes aún</td></tr><?php endif; ?>
  </table>
  </div>
</div>

<?php elseif ($sec === 'participantes'): ?>
<!-- ── PARTICIPANTES ── -->
<div class="page-title">👥 Participantes <span class="badge"><?= count($participantes) ?></span></div>
<div class="card">
  <div class="card-head">
    <h3>Todos los participantes registrados</h3>
    <a href="exportar.php?tipo=participantes" class="link-sec" style="color:#4caf50;">📥 Exportar CSV</a>
  </div>
  <div class="tbl-wrap">
  <table>
    <tr><th>Folio</th><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Institución</th><th>Monto</th><th>Fecha</th><th>Estado</th><th>Recibo</th></tr>
    <?php foreach($participantes as $r): ?>
    <tr>
      <td>P-<?= str_pad($r['id'],5,'0',STR_PAD_LEFT) ?></td>
      <td><?= htmlspecialchars($r['nombre']) ?></td>
      <td><?= htmlspecialchars($r['correo']) ?></td>
      <td><?= htmlspecialchars($r['telefono']) ?></td>
      <td><?= htmlspecialchars($r['institucion']) ?></td>
      <td>$<?= number_format($r['monto'],2) ?></td>
      <td><?= date('d/m/Y H:i',strtotime($r['fecha_registro'])) ?></td>
      <td><?= $r['paypal_status']==='COMPLETED'?'<span class="ok">✓ Pagado</span>':'<span class="pend">Pendiente</span>' ?></td>
      <td><?= $r['recibo_generado'] ? '<span class="ok">✓</span>' : '—' ?></td>
    </tr>
    <?php endforeach; ?>
    <?php if(empty($participantes)): ?><tr><td colspan="9" class="empty">Sin registros</td></tr><?php endif; ?>
  </table>
  </div>
</div>

<?php elseif ($sec === 'ponentes'): ?>
<!-- ── PONENTES ── -->
<div class="page-title">🎤 Ponentes <span class="badge"><?= count($ponentes) ?></span></div>
<div class="card">
  <div class="card-head">
    <h3>Todos los ponentes registrados</h3>
    <a href="exportar.php?tipo=ponentes" class="link-sec" style="color:#4caf50;">📥 Exportar CSV</a>
  </div>
  <div class="tbl-wrap">
  <table>
    <tr><th>Folio</th><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Institución</th><th>Tipo</th><th>Archivo</th><th>Monto</th><th>Fecha</th><th>Estado</th></tr>
    <?php foreach($ponentes as $r): ?>
    <tr>
      <td>S-<?= str_pad($r['id'],5,'0',STR_PAD_LEFT) ?></td>
      <td><?= htmlspecialchars($r['nombre']) ?></td>
      <td><?= htmlspecialchars($r['correo']) ?></td>
      <td><?= htmlspecialchars($r['telefono']) ?></td>
      <td><?= htmlspecialchars($r['institucion']) ?></td>
      <td><span class="tipo-b tp-<?= $r['tipo_envio'] ?>"><?= ucfirst($r['tipo_envio']) ?></span></td>
      <td>
        <?php if($r['archivo_nombre']): ?>
          <a href="../uploads/<?= urlencode($r['archivo_nombre']) ?>" target="_blank" class="btn-sm">Ver</a>
        <?php else: ?>—<?php endif; ?>
      </td>
      <td>$<?= number_format($r['monto'],2) ?></td>
      <td><?= date('d/m/Y H:i',strtotime($r['fecha_registro'])) ?></td>
      <td><?= $r['paypal_status']==='COMPLETED'?'<span class="ok">✓ Pagado</span>':'<span class="pend">Pendiente</span>' ?></td>
    </tr>
    <?php endforeach; ?>
    <?php if(empty($ponentes)): ?><tr><td colspan="10" class="empty">Sin registros</td></tr><?php endif; ?>
  </table>
  </div>
</div>

<?php elseif ($sec === 'exportar'): ?>
<!-- ── EXPORTAR ── -->
<div class="page-title">📥 Exportar datos</div>
<div class="exp-grid">
  <div class="exp-card">
    <div class="exp-icon">👥</div>
    <h3>Participantes</h3>
    <p><?= $n_part ?> registros con pago confirmado</p>
    <a href="exportar.php?tipo=participantes" class="btn-exp">Descargar CSV</a>
  </div>
  <div class="exp-card">
    <div class="exp-icon">🎤</div>
    <h3>Ponentes</h3>
    <p><?= $n_pon ?> registros con pago confirmado</p>
    <a href="exportar.php?tipo=ponentes" class="btn-exp">Descargar CSV</a>
  </div>
</div>
<?php endif; ?>

</div><!-- /main -->
</body>
</html>

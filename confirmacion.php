<?php
require_once 'includes/init.php';

if (!isset($_SESSION['nuevo_id']) || $_SESSION['nuevo_tipo'] !== 'ponente') {
    header('Location: registro.php');
    exit;
}

$id = (int)$_SESSION['nuevo_id'];
$db = getDB();
$stmt = $db->prepare("SELECT * FROM ponentes WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$p) { die('Registro no encontrado.'); }

unset($_SESSION['nuevo_id'], $_SESSION['nuevo_tipo']);

$folio = 'S-' . str_pad($p['id'], 5, '0', STR_PAD_LEFT);
$fecha = date('d/m/Y H:i', strtotime($p['fecha_registro']));
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Confirmación Ponente — <?= $folio ?></title>
<link rel="stylesheet" href="css/estilos.css">
<style>
body         { background: #e8f5e9; }
.wrap        { max-width: 680px; margin: 35px auto; padding: 20px; }
.card-ok     { background: white; border-radius: 12px; padding: 38px;
               box-shadow: 0 4px 20px rgba(0,0,0,0.12); border-top: 5px solid #4caf50; }
.check-icon  { text-align: center; font-size: 64px; margin-bottom: 10px; }
h2           { text-align: center; color: #2e7d32; margin-bottom: 5px; }
.subtitulo   { text-align: center; color: #777; font-size: 14px; margin-bottom: 28px; }
.campo       { display: flex; padding: 10px 0; border-bottom: 1px solid #f0f0f0; font-size: 15px; }
.c-label     { font-weight: bold; color: #555; width: 45%; }
.c-val       { color: #222; width: 55%; word-break: break-all; }
.folio-box   { background: #e8f5e9; border: 2px solid #4caf50; border-radius: 8px;
               padding: 14px; text-align: center; margin: 22px 0; }
.folio-box span { font-size: 22px; font-weight: bold; color: #2e7d32; }
.aviso       { background: #fff3cd; border: 1px solid #ffc107; border-radius: 7px;
               padding: 12px 16px; font-size: 13px; color: #856404; margin-top: 18px; }
.acciones    { display: flex; gap: 12px; margin-top: 22px; flex-wrap: wrap; }
.btn-imprimir{ background: #00bcd4; color: white; padding: 11px 24px;
               border: none; border-radius: 7px; font-size: 15px; cursor: pointer; }
.btn-inicio  { background: #222; color: white; padding: 11px 24px;
               border-radius: 7px; text-decoration: none; font-size: 15px; display:inline-block; }
@media print { .acciones { display:none; } body { background:white; } }
</style>
</head>
<body>
<div class="wrap">
<div class="card-ok">
  <div class="check-icon">✅</div>
  <h2>¡Registro completado con éxito!</h2>
  <p class="subtitulo">Tu pago fue procesado y tu registro como ponente está confirmado.</p>

  <div class="folio-box">
    Número de folio: <span><?= $folio ?></span>
  </div>

  <div class="campo"><span class="c-label">Nombre</span>          <span class="c-val"><?= htmlspecialchars($p['nombre']) ?></span></div>
  <div class="campo"><span class="c-label">Correo</span>          <span class="c-val"><?= htmlspecialchars($p['correo']) ?></span></div>
  <div class="campo"><span class="c-label">Teléfono</span>        <span class="c-val"><?= htmlspecialchars($p['telefono']) ?></span></div>
  <div class="campo"><span class="c-label">Institución</span>     <span class="c-val"><?= htmlspecialchars($p['institucion']) ?></span></div>
  <div class="campo"><span class="c-label">Tipo</span>            <span class="c-val">Ponente — <?= ucfirst($p['tipo_envio']) ?></span></div>
  <div class="campo"><span class="c-label">Archivo entregado</span><span class="c-val">✓ <?= htmlspecialchars($p['archivo_nombre']) ?></span></div>
  <div class="campo"><span class="c-label">Monto pagado</span>    <span class="c-val" style="font-weight:bold;color:#00bcd4;">$<?= number_format($p['monto'],2) ?> USD</span></div>
  <div class="campo"><span class="c-label">N° Orden PayPal</span> <span class="c-val"><?= htmlspecialchars($p['paypal_order_id']) ?></span></div>
  <div class="campo"><span class="c-label">Fecha</span>           <span class="c-val"><?= $fecha ?></span></div>

  <div class="aviso">
    📧 El comité del congreso revisará tu <?= $p['tipo_envio'] ?> y se comunicará contigo
    al correo <strong><?= htmlspecialchars($p['correo']) ?></strong>.
    Guarda tu folio <strong><?= $folio ?></strong> para seguimiento.
  </div>

  <div class="acciones">
    <button class="btn-imprimir" onclick="window.print()">🖨️ Imprimir / Guardar PDF</button>
    <a href="index.html" class="btn-inicio">🏠 Volver al inicio</a>
  </div>
</div>
</div>
</body>
</html>

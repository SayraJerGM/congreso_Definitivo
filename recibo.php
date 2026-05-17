<?php
require_once 'includes/init.php';

if (!isset($_SESSION['nuevo_id']) || $_SESSION['nuevo_tipo'] !== 'participante') {
    header('Location: registro.php');
    exit;
}

$id = (int)$_SESSION['nuevo_id'];
$db = getDB();
$stmt = $db->prepare("SELECT * FROM participantes WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$p) { die('Registro no encontrado.'); }

// Marcar recibo como generado
$db->query("UPDATE participantes SET recibo_generado=1 WHERE id=$id");

// Limpiar sesión de registro
unset($_SESSION['nuevo_id'], $_SESSION['nuevo_tipo']);

$folio = 'P-' . str_pad($p['id'], 5, '0', STR_PAD_LEFT);
$fecha = date('d/m/Y H:i', strtotime($p['fecha_registro']));
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recibo de Pago — <?= $folio ?></title>
<link rel="stylesheet" href="css/estilos.css">
<style>
/* ---- Estilos pantalla ---- */
body           { background: #e8eaf6; }
.wrap          { max-width: 700px; margin: 30px auto; padding: 20px; }
.acciones      { display: flex; gap: 12px; margin-bottom: 18px; flex-wrap: wrap; }
.btn-imprimir  { background: #00bcd4; color: white; padding: 11px 24px;
                 border: none; border-radius: 7px; font-size: 15px; cursor: pointer; }
.btn-inicio    { background: #222; color: white; padding: 11px 24px;
                 border-radius: 7px; text-decoration: none; font-size: 15px; display:inline-block; }
/* ---- Recibo ---- */
.recibo        { background: white; border: 1px solid #ddd; border-radius: 10px;
                 overflow: hidden; font-family: Arial, sans-serif; }
.rec-header    { background: #1a1a2e; color: white; padding: 28px 35px; }
.rec-header h1 { margin: 0; font-size: 20px; }
.rec-header p  { margin: 4px 0 0; font-size: 13px; color: #aad4e8; }
.rec-body      { padding: 30px 35px; }
.folio-row     { display: flex; justify-content: space-between; align-items: flex-start;
                 margin-bottom: 22px; }
.folio-num     { font-size: 22px; font-weight: bold; color: #222; }
.folio-sub     { color: #888; font-size: 13px; }
.sello-pagado  { display: inline-block; border: 3px solid #2e7d32; color: #2e7d32;
                 font-size: 18px; font-weight: bold; padding: 6px 18px;
                 transform: rotate(-8deg); letter-spacing: 2px; border-radius: 4px; }
.campo         { display: flex; padding: 10px 0; border-bottom: 1px solid #f0f0f0; font-size: 15px; }
.campo:last-child{ border-bottom: none; }
.c-label       { font-weight: bold; color: #555; width: 42%; }
.c-val         { color: #222; width: 58%; word-break: break-all; }
.monto-grande  { font-size: 20px; font-weight: bold; color: #00bcd4; }
.rec-footer    { background: #f8f9fa; padding: 14px 35px; font-size: 12px;
                 color: #888; border-top: 1px solid #eee; }
/* ---- Impresión ---- */
@media print {
  body          { background: white; }
  .wrap         { margin: 0; padding: 0; }
  .acciones     { display: none; }
  .recibo       { border: 1px solid #ccc; border-radius: 0; box-shadow: none; }
  .rec-header   { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
}
</style>
</head>
<body>
<div class="wrap">

  <!-- Botones (no se imprimen) -->
  <div class="acciones">
    <button class="btn-imprimir" onclick="window.print()">🖨️ Imprimir / Guardar como PDF</button>
    <a href="index.html" class="btn-inicio">🏠 Volver al inicio</a>
  </div>

  <!-- RECIBO -->
  <div class="recibo">
    <div class="rec-header">
      <h1>Congreso Internacional de Tecnología 2026</h1>
      <p>Recibo oficial de pago — Participante</p>
    </div>

    <div class="rec-body">
      <div class="folio-row">
        <div>
          <div class="folio-num">Folio: <?= $folio ?></div>
          <div class="folio-sub">Guarda este número para cualquier aclaración</div>
        </div>
        <div class="sello-pagado">✓ PAGADO</div>
      </div>

      <div class="campo"><span class="c-label">Nombre</span>        <span class="c-val"><?= htmlspecialchars($p['nombre']) ?></span></div>
      <div class="campo"><span class="c-label">Correo</span>        <span class="c-val"><?= htmlspecialchars($p['correo']) ?></span></div>
      <div class="campo"><span class="c-label">Teléfono</span>      <span class="c-val"><?= htmlspecialchars($p['telefono']) ?></span></div>
      <div class="campo"><span class="c-label">Institución</span>   <span class="c-val"><?= htmlspecialchars($p['institucion']) ?></span></div>
      <div class="campo"><span class="c-label">Tipo de registro</span><span class="c-val">Participante</span></div>
      <div class="campo"><span class="c-label">Monto pagado</span>  <span class="c-val monto-grande">$<?= number_format($p['monto'],2) ?> USD</span></div>
      <div class="campo"><span class="c-label">N° Orden PayPal</span><span class="c-val"><?= htmlspecialchars($p['paypal_order_id']) ?></span></div>
      <div class="campo"><span class="c-label">Fecha de pago</span> <span class="c-val"><?= $fecha ?></span></div>
      <div class="campo"><span class="c-label">Estado</span>        <span class="c-val" style="color:#2e7d32;font-weight:bold;">COMPLETADO</span></div>
    </div>

    <div class="rec-footer">
      Este documento es comprobante oficial de tu registro y pago al
      Congreso Internacional de Tecnología 2026. •
      Para guardar como PDF: Imprimir → Destino: Guardar como PDF.
    </div>
  </div>

</div>
</body>
</html>

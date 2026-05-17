<?php
require_once 'includes/init.php';

// Si no hay registro en sesion, volver al formulario
if (!isset($_SESSION['registro'])) {
    header('Location: registro.php');
    exit;
}

$reg   = $_SESSION['registro'];
$monto = number_format($reg['monto'], 2, '.', '');
$tipo_label = ($reg['tipo'] === 'ponente') ? 'Ponente' : 'Participante';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pago — Congreso 2026</title>
<link rel="stylesheet" href="css/estilos.css">
<style>
.contenido      { padding: 40px 20px; max-width: 560px; margin: auto; }
.resumen        { background: white; border-radius: 12px; padding: 28px;
                  box-shadow: 0 4px 18px rgba(0,0,0,0.13); margin-bottom: 25px; }
.resumen h3     { margin: 0 0 18px; color: #222; font-size: 18px;
                  border-bottom: 2px solid #00bcd4; padding-bottom: 10px; }
.fila           { display: flex; padding: 9px 0; border-bottom: 1px solid #f0f0f0;
                  font-size: 15px; }
.fila:last-child{ border-bottom: none; }
.fila-label     { font-weight: bold; color: #555; width: 45%; }
.fila-valor     { color: #222; width: 55%; word-break: break-all; }
.monto-total    { font-size: 22px; color: #00bcd4; font-weight: bold; }
.badge-sandbox  { background: #fff3cd; color: #856404; padding: 10px 14px;
                  border-radius: 7px; font-size: 13px; margin-bottom: 18px;
                  border: 1px solid #ffc107; }
#paypal-btn-wrap{ min-height: 50px; }
.spinner        { text-align: center; color: #888; padding: 18px; font-size: 14px; }
</style>
</head>
<body>

<header class="header">
<h1>Pago del Congreso</h1>
<nav class="menu">
  <a href="index.html">Inicio</a>
  <a href="programa.html">Programa</a>
  <a href="ponencias.html">Ponencias</a>
  <a href="memoria.html">Memoria</a>
  <a href="registro.php">Registro</a>
  <a href="pagos.html">Pagos</a>
</nav>
</header>

<section class="contenido">
<h2>Confirmar y Pagar</h2>



<div class="resumen">
  <h3>Resumen de tu registro</h3>
  <div class="fila"><span class="fila-label">Nombre</span>     <span class="fila-valor"><?= htmlspecialchars($reg['nombre']) ?></span></div>
  <div class="fila"><span class="fila-label">Correo</span>     <span class="fila-valor"><?= htmlspecialchars($reg['correo']) ?></span></div>
  <div class="fila"><span class="fila-label">Teléfono</span>   <span class="fila-valor"><?= htmlspecialchars($reg['telefono']) ?></span></div>
  <div class="fila"><span class="fila-label">Institución</span><span class="fila-valor"><?= htmlspecialchars($reg['institucion']) ?></span></div>
  <div class="fila"><span class="fila-label">Tipo</span>       <span class="fila-valor"><?= $tipo_label ?></span></div>
  <?php if ($reg['tipo'] === 'ponente'): ?>
  <div class="fila"><span class="fila-label">Presentación</span><span class="fila-valor"><?= ucfirst($reg['tipo_envio']) ?></span></div>
  <div class="fila"><span class="fila-label">Archivo</span>    <span class="fila-valor">✓ <?= htmlspecialchars($reg['archivo_nombre']) ?></span></div>
  <?php endif; ?>
  <div class="fila">
    <span class="fila-label">Total</span>
    <span class="fila-valor monto-total">$<?= $monto ?> USD</span>
  </div>
</div>

<div id="paypal-btn-wrap">
  <div class="spinner">⏳ Cargando botón de pago…</div>
</div>

</section>

<footer>
  <p>© 2026 Congreso Internacional de Tecnología</p>
</footer>

<!-- PayPal JS SDK -->
<script src="https://www.paypal.com/sdk/js?client-id=<?= PAYPAL_CLIENT_ID ?>&currency=USD&intent=capture"></script>
<script>
paypal.Buttons({
  style: { layout:'vertical', color:'blue', shape:'rect', label:'pay' },

  createOrder: function(data, actions) {
    return actions.order.create({
      purchase_units: [{
        description: 'Congreso Internacional Tecnología 2026 - <?= $tipo_label ?>',
        amount: { value: '<?= $monto ?>', currency_code: 'USD' }
      }]
    });
  },

  onApprove: function(data, actions) {
    return actions.order.capture().then(function(details) {
      // Mostrar indicador de procesando
      document.getElementById('paypal-btn-wrap').innerHTML =
        '<div class="spinner">✅ Pago recibido. Guardando registro…</div>';

      // Enviar al servidor
      fetch('procesar_pago.php', {
        method: 'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify({
          orderID : data.orderID,
          status  : details.status
        })
      })
      .then(r => r.json())
      .then(res => {
        if (res.success) {
          window.location.href = res.redirect;
        } else {
          alert('Error al guardar el registro: ' + res.message);
          document.getElementById('paypal-btn-wrap').innerHTML =
            '<p style="color:red;">Ocurrió un error. Contacta al organizador.</p>';
        }
      })
      .catch(function(e) {
        alert('Error de red al procesar. Guarda tu número de orden: ' + data.orderID);
      });
    });
  },

  onError: function(err) {
    console.error(err);
    alert('Error con PayPal. Recarga la página e intenta de nuevo.');
  }
}).render('#paypal-btn-wrap');
</script>
</body>
</html>

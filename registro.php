<?php
require_once 'includes/init.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre      = trim($_POST['nombre']      ?? '');
    $correo      = trim($_POST['correo']      ?? '');
    $telefono    = trim($_POST['telefono']    ?? '');
    $institucion = trim($_POST['institucion'] ?? '');
    $tipo        = trim($_POST['tipo']        ?? '');   // participante | ponente
    $tipo_envio  = trim($_POST['tipo_envio']  ?? '');   // ponencia | memoria

    // --- Validaciones ---
    if (!$nombre || !$correo || !$telefono || !$institucion || !$tipo) {
        $error = 'Por favor completa todos los campos obligatorios.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = 'El correo electrónico no es válido.';
    } elseif ($tipo === 'ponente' && !$tipo_envio) {
        $error = 'Selecciona si presentarás ponencia o memoria.';
    } elseif ($tipo === 'ponente' && empty($_FILES['archivo']['name'])) {
        $error = 'Los ponentes deben subir su archivo.';
    } else {
        $archivo_nombre = '';
        $archivo_ruta   = '';

        // --- Subida de archivo para ponentes ---
        if ($tipo === 'ponente') {
            $ext_ok  = ['pdf','doc','docx','ppt','pptx'];
            $orig    = $_FILES['archivo']['name'];
            $tmp     = $_FILES['archivo']['tmp_name'];
            $ext     = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
            $tamano  = $_FILES['archivo']['size'];

            if (!in_array($ext, $ext_ok)) {
                $error = 'Solo se aceptan archivos PDF, Word (.doc/.docx) o PowerPoint (.ppt/.pptx).';
            } elseif ($tamano > 10 * 1024 * 1024) {
                $error = 'El archivo no debe superar 10 MB.';
            } else {
                $archivo_nombre = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $orig);
                $archivo_ruta   = 'uploads/' . $archivo_nombre;
                if (!move_uploaded_file($tmp, __DIR__ . '/uploads/' . $archivo_nombre)) {
                    $error = 'Error al subir archivo. Verifica permisos de la carpeta uploads/ en el servidor.';
                }
            }
        }

        if (!$error) {
            // Guardar en sesión y redirigir al pago
            $_SESSION['registro'] = [
                'nombre'         => $nombre,
                'correo'         => $correo,
                'telefono'       => $telefono,
                'institucion'    => $institucion,
                'tipo'           => $tipo,
                'tipo_envio'     => $tipo_envio,
                'archivo_nombre' => $archivo_nombre,
                'archivo_ruta'   => $archivo_ruta,
                'monto'          => ($tipo === 'ponente') ? PRECIO_PONENTE : PRECIO_PARTICIPANTE,
            ];
            header('Location: pago.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registro - Congreso 2026</title>
<link rel="stylesheet" href="css/estilos.css">
<style>
.contenido        { padding: 40px 20px; max-width: 620px; margin: auto; }
.card-form        { background: white; padding: 35px; border-radius: 12px;
                    box-shadow: 0 4px 18px rgba(0,0,0,0.15); }
.form-group       { margin-bottom: 18px; display: flex; flex-direction: column; gap: 6px; }
.form-group label { font-weight: bold; color: #333; font-size: 14px; }
.form-group input,
.form-group select{ padding: 11px; border-radius: 7px; border: 1px solid #ccc;
                    font-size: 15px; transition: border-color .2s; }
.form-group input:focus,
.form-group select:focus { border-color: #00bcd4; outline: none; }
.ponente-extra    { display: none; background: #f0f8ff; border-radius: 8px;
                    padding: 18px; margin-top: 5px; border: 1px solid #b3e0f2; }
.alerta-error     { background: #ffe0e0; color: #c00; padding: 14px;
                    border-radius: 8px; margin-bottom: 18px; font-size: 14px; }
.precio-badge     { display: inline-block; background: #00bcd4; color: white;
                    padding: 3px 12px; border-radius: 20px; font-size: 13px;
                    font-weight: bold; margin-left: 8px; vertical-align: middle; }
.btn-submit       { background: #222; color: white; padding: 14px 30px;
                    border: none; border-radius: 8px; font-size: 16px;
                    cursor: pointer; width: 100%; margin-top: 8px; transition: background .2s; }
.btn-submit:hover { background: #00bcd4; }
</style>
</head>
<body>

<header class="header">
<h1>Registro al Congreso</h1>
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
<h2>Formulario de Registro</h2>

<?php if ($error): ?>
<div class="alerta-error">⚠️ <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form class="card-form" method="POST" enctype="multipart/form-data" id="regForm">

  <div class="form-group">
    <label>Nombre completo *</label>
    <input type="text" name="nombre" required placeholder="Ej: María García López"
           value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
  </div>

  <div class="form-group">
    <label>Correo electrónico *</label>
    <input type="email" name="correo" required placeholder="correo@ejemplo.com"
           value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>">
  </div>

  <div class="form-group">
    <label>Teléfono *</label>
    <input type="tel" name="telefono" required placeholder="871 123 4567"
           value="<?= htmlspecialchars($_POST['telefono'] ?? '') ?>">
  </div>

  <div class="form-group">
    <label>Institución *</label>
    <input type="text" name="institucion" required placeholder="Universidad / Empresa"
           value="<?= htmlspecialchars($_POST['institucion'] ?? '') ?>">
  </div>

  <div class="form-group">
    <label>
      Tipo de registro *
      <span class="precio-badge" id="precioBadge">$<?= PRECIO_PARTICIPANTE ?> USD</span>
    </label>
    <select name="tipo" id="tipo" required onchange="togglePonente(this.value)">
      <option value="">-- Selecciona --</option>
      <option value="participante" <?= (($_POST['tipo']??'')=='participante'?'selected':'') ?>>
        Participante — $<?= PRECIO_PARTICIPANTE ?> USD</option>
      <option value="ponente" <?= (($_POST['tipo']??'')=='ponente'?'selected':'') ?>>
        Ponente — $<?= PRECIO_PONENTE ?> USD</option>
    </select>
  </div>

  <!-- Sección exclusiva para ponentes -->
  <div class="ponente-extra" id="ponenteExtra">
    <div class="form-group" style="margin-bottom:12px;">
      <label>Tipo de presentación *</label>
      <select name="tipo_envio" id="tipo_envio">
        <option value="">-- Selecciona --</option>
        <option value="ponencia" <?= (($_POST['tipo_envio']??'')=='ponencia'?'selected':'') ?>>Ponencia</option>
        <option value="memoria"  <?= (($_POST['tipo_envio']??'')=='memoria' ?'selected':'') ?>>Memoria</option>
      </select>
    </div>
    <div class="form-group" style="margin-bottom:0;">
      <label>Subir archivo (PDF, Word, PPT — máx. 10 MB) *</label>
      <input type="file" name="archivo" id="archivo"
             accept=".pdf,.doc,.docx,.ppt,.pptx">
    </div>
  </div>

  <button type="submit" class="btn-submit">Continuar al pago →</button>
</form>
</section>

<footer>
  <p>© 2026 Congreso Internacional de Tecnología</p>
</footer>

<style>
.campo-error { border-color: #e53935 !important; background: #fff5f5 !important; }
.msg-error   { color: #c00; font-size: 12px; margin-top: 3px; display: block; }
</style>

<!-- jQuery (requerido por el proyecto) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Validación del lado del cliente -->
<script src="js/validacion.js"></script>

<script>
function togglePonente(val) {
  var extra = document.getElementById('ponenteExtra');
  var badge = document.getElementById('precioBadge');
  var envio = document.getElementById('tipo_envio');
  var arch  = document.getElementById('archivo');
  if (val === 'ponente') {
    extra.style.display = 'block';
    badge.textContent   = '$<?= PRECIO_PONENTE ?> USD';
    envio.required = true;
    arch.required  = true;
  } else {
    extra.style.display = 'none';
    badge.textContent   = '$<?= PRECIO_PARTICIPANTE ?> USD';
    envio.required = false;
    arch.required  = false;
  }
}
window.onload = function() {
  var v = document.getElementById('tipo').value;
  if (v) togglePonente(v);
};
</script>
</body>
</html>

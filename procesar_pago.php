<?php
require_once 'includes/init.php';
header('Content-Type: application/json');

// Solo POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success'=>false,'message'=>'Método no permitido']);
    exit;
}

// Verificar sesión activa
if (!isset($_SESSION['registro'])) {
    echo json_encode(['success'=>false,'message'=>'Sesión expirada. Vuelve a registrarte.']);
    exit;
}

$input   = json_decode(file_get_contents('php://input'), true);
$orderID = trim($input['orderID'] ?? '');
$status  = trim($input['status']  ?? '');

if (!$orderID || $status !== 'COMPLETED') {
    echo json_encode(['success'=>false,'message'=>'Pago no completado correctamente.']);
    exit;
}

// Verificar con la API de PayPal
if (!verificarConPayPal($orderID)) {
    echo json_encode(['success'=>false,'message'=>'No se pudo verificar el pago con PayPal.']);
    exit;
}

$reg      = $_SESSION['registro'];
$db       = getDB();
$redirect = '';

if ($reg['tipo'] === 'participante') {
    $stmt = $db->prepare(
        "INSERT INTO participantes
         (nombre, correo, telefono, institucion, paypal_order_id, paypal_status, monto)
         VALUES (?,?,?,?,?,'COMPLETED',?)"
    );
    $stmt->bind_param('sssssd',
        $reg['nombre'], $reg['correo'], $reg['telefono'],
        $reg['institucion'], $orderID, $reg['monto']
    );
    $stmt->execute();
    $_SESSION['nuevo_id']   = $db->insert_id;
    $_SESSION['nuevo_tipo'] = 'participante';
    $stmt->close();
    $redirect = 'recibo.php';

} else {
    $stmt = $db->prepare(
        "INSERT INTO ponentes
         (nombre, correo, telefono, institucion, tipo_envio,
          archivo_nombre, archivo_ruta, paypal_order_id, paypal_status, monto)
         VALUES (?,?,?,?,?,?,?,'COMPLETED',?,'COMPLETED',?)"
    );
    // Nota: paypal_status está fijo como COMPLETED y monto al final
    $stmt = $db->prepare(
        "INSERT INTO ponentes
         (nombre, correo, telefono, institucion, tipo_envio,
          archivo_nombre, archivo_ruta, paypal_order_id, paypal_status, monto)
         VALUES (?,?,?,?,?,?,?,?,'COMPLETED',?)"
    );
    $stmt->bind_param('ssssssssd',
        $reg['nombre'], $reg['correo'], $reg['telefono'],
        $reg['institucion'], $reg['tipo_envio'],
        $reg['archivo_nombre'], $reg['archivo_ruta'],
        $orderID, $reg['monto']
    );
    $stmt->execute();
    $_SESSION['nuevo_id']   = $db->insert_id;
    $_SESSION['nuevo_tipo'] = 'ponente';
    $stmt->close();
    $redirect = 'confirmacion.php';
}

// Limpiar datos de registro de la sesión (mantener id y tipo para la siguiente página)
unset($_SESSION['registro']);

echo json_encode(['success'=>true, 'redirect'=>$redirect]);

// ─────────────────────────────────────────────────────────────
function verificarConPayPal($orderID) {
    $base = (PAYPAL_MODE === 'sandbox')
          ? 'https://api-m.sandbox.paypal.com'
          : 'https://api-m.paypal.com';

    // 1. Obtener token
    $ch = curl_init($base . '/v1/oauth2/token');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => 'grant_type=client_credentials',
        CURLOPT_USERPWD        => PAYPAL_CLIENT_ID . ':' . PAYPAL_SECRET,
        CURLOPT_HTTPHEADER     => ['Accept: application/json','Accept-Language: en_US'],
        CURLOPT_SSL_VERIFYPEER => true,
    ]);
    $resp  = json_decode(curl_exec($ch), true);
    curl_close($ch);
    $token = $resp['access_token'] ?? '';
    if (!$token) return false;

    // 2. Consultar la orden
    $ch2 = curl_init($base . '/v2/checkout/orders/' . $orderID);
    curl_setopt_array($ch2, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token,
        ],
        CURLOPT_SSL_VERIFYPEER => true,
    ]);
    $order = json_decode(curl_exec($ch2), true);
    curl_close($ch2);

    return ($order['status'] ?? '') === 'COMPLETED';
}

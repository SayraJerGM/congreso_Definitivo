<?php
require_once '../includes/init.php';

// Solo admin
if (!isset($_SESSION['admin_ok']) || !$_SESSION['admin_ok']) {
    header('Location: login.php');
    exit;
}

$tipo = $_GET['tipo'] ?? '';
if (!in_array($tipo, ['participantes','ponentes'])) {
    die('Tipo inválido');
}

$db = getDB();
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $tipo . '_' . date('Y-m-d') . '.csv"');

$out = fopen('php://output', 'w');
// BOM para Excel
fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));

if ($tipo === 'participantes') {
    fputcsv($out, ['Folio','Nombre','Correo','Teléfono','Institución','Monto','N° Orden PayPal','Estado','Recibo','Fecha']);
    $rows = $db->query("SELECT * FROM participantes ORDER BY fecha_registro DESC");
    while ($r = $rows->fetch_assoc()) {
        fputcsv($out, [
            'P-' . str_pad($r['id'],5,'0',STR_PAD_LEFT),
            $r['nombre'], $r['correo'], $r['telefono'], $r['institucion'],
            '$' . number_format($r['monto'],2) . ' USD',
            $r['paypal_order_id'],
            $r['paypal_status'],
            $r['recibo_generado'] ? 'Generado' : 'No',
            $r['fecha_registro'],
        ]);
    }
} else {
    fputcsv($out, ['Folio','Nombre','Correo','Teléfono','Institución','Tipo','Archivo','Monto','N° Orden PayPal','Estado','Fecha']);
    $rows = $db->query("SELECT * FROM ponentes ORDER BY fecha_registro DESC");
    while ($r = $rows->fetch_assoc()) {
        fputcsv($out, [
            'S-' . str_pad($r['id'],5,'0',STR_PAD_LEFT),
            $r['nombre'], $r['correo'], $r['telefono'], $r['institucion'],
            ucfirst($r['tipo_envio']),
            $r['archivo_nombre'],
            '$' . number_format($r['monto'],2) . ' USD',
            $r['paypal_order_id'],
            $r['paypal_status'],
            $r['fecha_registro'],
        ]);
    }
}
fclose($out);

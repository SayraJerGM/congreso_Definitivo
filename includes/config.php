<?php
// ============================================================
//  CONFIGURACION - Congreso Internacional de Tecnología 2026
// ============================================================

// Base de datos - Clever Cloud
define('DB_HOST', 'brvoyvs6kxrsduy6l5dl-mysql.services.clever-cloud.com');
define('DB_NAME', 'brvoyvs6kxrsduy6l5dl');
define('DB_USER', 'uy8wizpoqzsuwbzc');
define('DB_PASS', 'NOXYaAqNUSYhd7XoPnUq');
define('DB_PORT', '3306');

// PayPal Sandbox
define('PAYPAL_CLIENT_ID', 'AZNRLvCnFsWCFbvCO3o_Cm-esITygAVqhwcABNTl8fz8nobwfdW3cAgVnBT9KvH59-OiBomj_EDoTCAP');
define('PAYPAL_SECRET',    'EOTevVDUgZipIG3rw_DdX4tGefnquBz_eHxqBf7Cjb_JjNgTpCOoumGIo4x6K29cjl28EAinhleY5c0e');
define('PAYPAL_MODE',      'sandbox');

// Precios
define('PRECIO_PARTICIPANTE', 50);
define('PRECIO_PONENTE',      100);

// Admin
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'congreso2026');

date_default_timezone_set('America/Mexico_City');

// Conexión BD
function getDB() {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, (int)DB_PORT);
        if ($conn->connect_error) {
            die('<div style="font-family:Arial;padding:30px;background:#ffe0e0;color:#c00;border-radius:8px;margin:20px;">
                <strong>Error de conexión a la base de datos:</strong><br>' . $conn->connect_error . '
                </div>');
        }
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}



CREATE TABLE IF NOT EXISTS participantes (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nombre          VARCHAR(150)  NOT NULL,
    correo          VARCHAR(150)  NOT NULL,
    telefono        VARCHAR(25)   NOT NULL,
    institucion     VARCHAR(200)  NOT NULL,
    paypal_order_id VARCHAR(120)  DEFAULT NULL,
    paypal_status   VARCHAR(50)   DEFAULT 'pendiente',
    monto           DECIMAL(10,2) DEFAULT 50.00,
    recibo_generado TINYINT(1)    DEFAULT 0,
    fecha_registro  DATETIME      DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS ponentes (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nombre          VARCHAR(150)  NOT NULL,
    correo          VARCHAR(150)  NOT NULL,
    telefono        VARCHAR(25)   NOT NULL,
    institucion     VARCHAR(200)  NOT NULL,
    tipo_envio      ENUM('ponencia','memoria') NOT NULL,
    archivo_nombre  VARCHAR(255)  DEFAULT NULL,
    archivo_ruta    VARCHAR(255)  DEFAULT NULL,
    paypal_order_id VARCHAR(120)  DEFAULT NULL,
    paypal_status   VARCHAR(50)   DEFAULT 'pendiente',
    monto           DECIMAL(10,2) DEFAULT 100.00,
    fecha_registro  DATETIME      DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

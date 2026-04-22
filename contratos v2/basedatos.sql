CREATE DATABASE gestion_empresa;
USE gestion_empresa;

-- Tabla usuarios para autenticación
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Tabla clientes
CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    telefono VARCHAR(20),
    direccion TEXT
);

-- Tabla productos
CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL
);

-- Tabla contratos
CREATE TABLE contratos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    descripcion TEXT,
    fecha_inicio DATE,
    fecha_fin DATE,
    estado ENUM('activo', 'finalizado', 'cancelado') DEFAULT 'activo',
    FOREIGN KEY (cliente_id) REFERENCES clientes(id)
);

-- Tabla ventas
CREATE TABLE ventas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL DEFAULT 1,
    fecha_venta DATE NOT NULL,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);

-- Insertar usuario admin (password: admin123)
INSERT INTO usuarios (username, password) VALUES (
  'admin',
  -- Hashear con PHP password_hash('admin123', PASSWORD_DEFAULT)
  '$2y$10$TpnxH.ttVhCqxXcYMC/yQueeG3LStq1kxCztM.pvNhwREhxiXFPVa'
);

-- Contrato de operador para pasarela
CREATE TABLE contratos_pasarela (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    cuenta_destino VARCHAR(120) NOT NULL,
    pais_base VARCHAR(80) NOT NULL,
    comision_porcentaje DECIMAL(5,2) NOT NULL DEFAULT 1.00,
    terminos_aceptados TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Registro de operaciones de pasarela
CREATE TABLE transacciones_pasarela (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    proveedor ENUM('tropipay', 'cubapay') NOT NULL,
    referencia_ingreso VARCHAR(120) NOT NULL,
    moneda VARCHAR(8) NOT NULL DEFAULT 'USD',
    monto_original DECIMAL(12,2) NOT NULL,
    comision_cobrada DECIMAL(12,2) NOT NULL,
    total_cobrado DECIMAL(12,2) NOT NULL,
    descuento_envio DECIMAL(12,2) NOT NULL,
    monto_enviado DECIMAL(12,2) NOT NULL,
    pais_destino VARCHAR(80) NOT NULL,
    banco_destino VARCHAR(120) NOT NULL,
    cuenta_destino VARCHAR(120) NOT NULL,
    estado ENUM('procesada', 'error') NOT NULL,
    referencia_proveedor VARCHAR(150),
    respuesta_proveedor TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

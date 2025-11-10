-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS joyeria_diamante;
USE joyeria_diamante;

-- Crear la tabla clientes
CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cedula VARCHAR(10) UNIQUE NOT NULL,
    nombre VARCHAR(50) NOT NULL,
    apellidos VARCHAR(50) NOT NULL,
    fecha_nacimiento DATE,
    direccion VARCHAR(100),
    telefono VARCHAR(20) NOT NULL,
    correo VARCHAR(100),
    ciudad VARCHAR(50),
    codigo_postal VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Crear la tabla proveedores
CREATE TABLE proveedores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nit VARCHAR(20) UNIQUE NOT NULL,
    nombre_empresa VARCHAR(100) NOT NULL,
    nombre_contacto VARCHAR(100),
    telefono VARCHAR(20) NOT NULL,
    correo VARCHAR(100),
    direccion VARCHAR(150),
    ciudad VARCHAR(50),
    pais VARCHAR(50) DEFAULT 'Colombia',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Crear la tabla joyas
CREATE TABLE joyas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    tipo ENUM('Anillo', 'Collar', 'Pulsera', 'Aretes', 'Reloj', 'Dije', 'Cadena', 'Otro') NOT NULL,
    material ENUM('Oro', 'Plata', 'Platino', 'Oro Blanco', 'Oro Rosa') NOT NULL,
    quilates DECIMAL(4,2) NOT NULL,
    peso_gramos DECIMAL(8,2),
    piedras VARCHAR(200),
    valor_compra DECIMAL(12,2) NOT NULL,
    valor_venta DECIMAL(12,2) NOT NULL,
    stock INT NOT NULL DEFAULT 1,
    proveedor_id INT NOT NULL,
    descripcion TEXT,
    imagen_url VARCHAR(255),
    estado ENUM('Disponible', 'Vendido', 'Apartado', 'Reparacion') DEFAULT 'Disponible',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (proveedor_id) REFERENCES proveedores(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

-- Crear la tabla ventas
CREATE TABLE ventas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    joya_id INT NOT NULL,
    cantidad INT NOT NULL DEFAULT 1,
    precio_unitario DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    descuento DECIMAL(12,2) DEFAULT 0,
    total DECIMAL(12,2) NOT NULL,
    fecha_venta TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    metodo_pago ENUM('Efectivo', 'Tarjeta', 'Transferencia', 'Mixto') DEFAULT 'Efectivo',
    observaciones TEXT,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    FOREIGN KEY (joya_id) REFERENCES joyas(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

-- Índices para mejorar rendimiento
CREATE INDEX idx_cliente_cedula ON clientes(cedula);
CREATE INDEX idx_proveedor_nit ON proveedores(nit);
CREATE INDEX idx_joya_codigo ON joyas(codigo);
CREATE INDEX idx_joya_tipo ON joyas(tipo);
CREATE INDEX idx_joya_estado ON joyas(estado);
CREATE INDEX idx_venta_fecha ON ventas(fecha_venta);

-- Insertar algunos proveedores de ejemplo
INSERT INTO proveedores (nit, nombre_empresa, nombre_contacto, telefono, correo, direccion, ciudad, pais) VALUES
('900123456-7', 'Oro y Plata S.A.S', 'Carlos Mendoza', '3001234567', 'contacto@oroyplata.com', 'Calle 10 #20-30', 'Bogotá', 'Colombia'),
('900987654-3', 'Diamantes del Caribe', 'María López', '3009876543', 'ventas@diamantescaribe.com', 'Carrera 5 #15-25', 'Cartagena', 'Colombia'),
('900456789-1', 'Joyas Internacionales Ltda', 'Jorge Ramírez', '3004567890', 'info@joyasinternacionales.com', 'Avenida 80 #45-12', 'Medellín', 'Colombia');
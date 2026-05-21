-- Script SQL para crear la base de datos de Masajes Pro
-- Ejecutar en MySQL para implementación completa

CREATE DATABASE IF NOT EXISTS masajes_pro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE masajes_pro;

-- Tabla de usuarios/clientes
CREATE TABLE clientes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) UNIQUE NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('activo', 'inactivo') DEFAULT 'activo'
);

-- Tabla de servicios
CREATE TABLE servicios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL,
    duracion_minutos INT,
    estado ENUM('activo', 'inactivo') DEFAULT 'activo'
);

-- Tabla de citas
CREATE TABLE citas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cliente_id INT NOT NULL,
    servicio_id INT NOT NULL,
    fecha_cita DATE NOT NULL,
    hora_cita TIME NOT NULL,
    comentarios TEXT,
    estado ENUM('pendiente', 'confirmada', 'completada', 'cancelada') DEFAULT 'pendiente',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    FOREIGN KEY (servicio_id) REFERENCES servicios(id),
    UNIQUE KEY unique_cita (cliente_id, fecha_cita, hora_cita)
);

-- Tabla de contactos
CREATE TABLE contactos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    asunto VARCHAR(200) NOT NULL,
    mensaje TEXT NOT NULL,
    estado ENUM('nuevo', 'leído', 'respondido') DEFAULT 'nuevo',
    fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45)
);

-- Insertar servicios predefinidos
INSERT INTO servicios (nombre, descripcion, precio, duracion_minutos) VALUES
('Masaje Relajante', 'Relájate y suelta toda la tensión con nuestro masaje corporal completo. Ideal para aliviar el estrés.', 50.00, 60),
('Masaje Deportivo', 'Diseñado para atletas y personas activas. Mejora la recuperación muscular y la flexibilidad.', 60.00, 60),
('Masaje Terapéutico', 'Terapia especializada para aliviar dolores crónicos y mejorar la circulación sanguínea.', 70.00, 90),
('Masaje en Pareja', 'Vive la experiencia de relajación junto con tu ser querido en nuestras salas especiales.', 120.00, 90);

-- Crear índices para optimizar búsquedas
CREATE INDEX idx_cliente_correo ON clientes(correo);
CREATE INDEX idx_cliente_telefono ON clientes(telefono);
CREATE INDEX idx_cita_fecha ON citas(fecha_cita);
CREATE INDEX idx_cita_cliente ON citas(cliente_id);
CREATE INDEX idx_contacto_fecha ON contactos(fecha_envio);
CREATE INDEX idx_contacto_estado ON contactos(estado);

-- Vista para ver citas próximas
CREATE VIEW citas_proximas AS
SELECT 
    c.id as cita_id,
    cl.nombre as cliente_nombre,
    cl.telefono as cliente_telefono,
    cl.correo as cliente_correo,
    s.nombre as servicio_nombre,
    s.precio,
    c.fecha_cita,
    c.hora_cita,
    c.comentarios,
    c.estado
FROM citas c
JOIN clientes cl ON c.cliente_id = cl.id
JOIN servicios s ON c.servicio_id = s.id
WHERE c.fecha_cita >= CURDATE() AND c.estado IN ('pendiente', 'confirmada')
ORDER BY c.fecha_cita, c.hora_cita;

-- Vista para ver estadísticas
CREATE VIEW estadisticas AS
SELECT 
    COUNT(DISTINCT cl.id) as total_clientes,
    COUNT(DISTINCT c.id) as total_citas,
    COUNT(DISTINCT CASE WHEN c.estado = 'completada' THEN c.id END) as citas_completadas,
    SUM(CASE WHEN c.estado = 'completada' THEN s.precio ELSE 0 END) as ingresos_totales
FROM clientes cl
LEFT JOIN citas c ON cl.id = c.cliente_id
LEFT JOIN servicios s ON c.servicio_id = s.id;

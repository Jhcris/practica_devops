-- Base de datos del sitio "Hotel Paraíso"
CREATE DATABASE IF NOT EXISTS hotel;
USE hotel;

-- Tabla de habitaciones
CREATE TABLE IF NOT EXISTS habitaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    tipo VARCHAR(50) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    capacidad INT NOT NULL,
    imagen VARCHAR(255),
    disponible TINYINT(1) DEFAULT 1
);

-- Tabla de reservas
CREATE TABLE IF NOT EXISTS reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_habitacion INT NOT NULL,
    nombre_cliente VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telefono VARCHAR(30),
    fecha_entrada DATE NOT NULL,
    fecha_salida DATE NOT NULL,
    fecha_reserva DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_habitacion) REFERENCES habitaciones(id)
);

-- Tabla de mensajes de contacto
CREATE TABLE IF NOT EXISTS contacto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    mensaje TEXT NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Datos de ejemplo
INSERT INTO habitaciones (nombre, tipo, descripcion, precio, capacidad, imagen, disponible) VALUES
('Habitación Estándar', 'Estandar', 'Habitación cómoda con cama matrimonial, WiFi y TV por cable.', 45.00, 2, 'img/estandar.jpg', 1),
('Habitación Doble', 'Doble', 'Dos camas individuales, ideal para amigos o familia, baño privado.', 60.00, 2, 'img/doble.jpg', 1),
('Suite Junior', 'Suite', 'Amplia suite con sala de estar, minibar y vista a la ciudad.', 95.00, 3, 'img/suite.jpg', 1),
('Suite Presidencial', 'Suite', 'La mejor experiencia: jacuzzi, terraza privada y servicio VIP.', 180.00, 4, 'img/presidencial.jpg', 1);

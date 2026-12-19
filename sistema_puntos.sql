-- 1. Crear la base de datos
CREATE DATABASE IF NOT EXISTS sistema_puntos
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

-- 2. Seleccionar la base de datos
USE sistema_puntos;

-- 3. Crear la tabla de registros
CREATE TABLE IF NOT EXISTS registros (
    numero INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    puntos INT NOT NULL DEFAULT 0,
    actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 4. Insertar los 6 registros iniciales
INSERT INTO registros (nombre, puntos) VALUES
('Ana', 85),
('Luis', 92),
('Sofía', 78),
('Mateo', 95),
('Valeria', 88),
('Diego', 81);

-- 5. Crear la tabla de usuarios para el login
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. Insertar usuario administrador por defecto
-- Usuario: admin | Contraseña: password
INSERT INTO usuarios (usuario, password) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

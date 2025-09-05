-- Base de datos: mini_crm
CREATE DATABASE IF NOT EXISTS `mini_crm` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `mini_crm`;

CREATE TABLE IF NOT EXISTS `roles` (
  `id` TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `roles` (`id`,`name`) VALUES (1,'admin'),(2,'manager'),(3,'user')
ON DUPLICATE KEY UPDATE name = VALUES(name);

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role_id` TINYINT UNSIGNED NOT NULL DEFAULT 3,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `leads` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150),
  `phone` VARCHAR(50),
  `status` ENUM('new','contacted','qualified','lost') DEFAULT 'new',
  `assigned_to` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT INTO users (name, email, password, role_id) VALUES
('Juan Pérez', 'admin@gmail.com', '$2y$10$EHJch5g6g4VA8vLmIG5shei/ObeYQ/D8DxULap9Oi5MBJVVIDriSS', 1),
('María Gómez', 'manager@gmail.com', '$2y$10$EHJch5g6g4VA8vLmIG5shei/ObeYQ/D8DxULap9Oi5MBJVVIDriSS', 2);

-- Usuarios de prueba

-- Admin

-- Nombre: Juan Pérez

-- Email: admin@gmail.com

-- Contraseña: 12345

-- Manager

-- Nombre: María Gómez

-- Email: manager@gmail.com

-- Contraseña: 12345
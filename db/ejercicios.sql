-- Crea la base de datos y la tabla de usuarios para el login
CREATE DATABASE IF NOT EXISTS `ejercicios` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ejercicios`;

-- Tabla de usuarios
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
);

-- Tabla de contactos (agenda) para CRUD en MySQL
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(120) NOT NULL,
  `telefono` VARCHAR(40) NULL,
  `celular` VARCHAR(40) NULL,
  `email` VARCHAR(120) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
);

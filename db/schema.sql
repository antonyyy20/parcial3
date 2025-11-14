CREATE DATABASE IF NOT EXISTS `itech_event`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `itech_event`;

-- Tabla de países de residencia
CREATE TABLE IF NOT EXISTS `countries` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `country_name` VARCHAR(120) NOT NULL,
    `nationality` VARCHAR(120) NOT NULL
) ENGINE=InnoDB;

INSERT INTO `countries` (`country_name`, `nationality`) VALUES
('Argentina', 'Argentina'),
('Bolivia', 'Boliviana'),
('Chile', 'Chilena'),
('Colombia', 'Colombiana'),
('Paraguay', 'Paraguaya'),
('Perú', 'Peruana'),
('Uruguay', 'Uruguaya'),
('Venezuela', 'Venezolana')
ON DUPLICATE KEY UPDATE
    `country_name` = VALUES(`country_name`),
    `nationality` = VALUES(`nationality`);

-- Áreas o temas de interés tecnológico
CREATE TABLE IF NOT EXISTS `interest_topics` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `topic_name` VARCHAR(150) NOT NULL
) ENGINE=InnoDB;

INSERT INTO `interest_topics` (`topic_name`) VALUES
('Inteligencia Artificial'),
('Desarrollo Web Full Stack'),
('Ciberseguridad'),
('Computación en la Nube'),
('Análisis de Datos'),
('Aplicaciones Móviles')
ON DUPLICATE KEY UPDATE
    `topic_name` = VALUES(`topic_name`);

-- Datos del inscriptor
CREATE TABLE IF NOT EXISTS `registrations` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `first_name` VARCHAR(80) NOT NULL,
    `last_name` VARCHAR(80) NOT NULL,
    `age` TINYINT UNSIGNED NOT NULL,
    `gender` ENUM('Femenino', 'Masculino', 'Prefiero no decirlo') NOT NULL,
    `country_id` INT UNSIGNED NOT NULL,
    `nationality` VARCHAR(120) NOT NULL,
    `interest_topic_id` INT UNSIGNED NOT NULL,
    `email` VARCHAR(150) DEFAULT NULL,
    `phone` VARCHAR(40) DEFAULT NULL,
    `contact_email` TINYINT(1) NOT NULL DEFAULT 0,
    `contact_phone` TINYINT(1) NOT NULL DEFAULT 0,
    `observations` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_reg_country` FOREIGN KEY (`country_id`) REFERENCES `countries`(`id`),
    CONSTRAINT `fk_reg_interest` FOREIGN KEY (`interest_topic_id`) REFERENCES `interest_topics`(`id`)
) ENGINE=InnoDB;

-- Vista de reporte
CREATE OR REPLACE VIEW `vw_registration_report` AS
SELECT
    r.id,
    r.first_name,
    r.last_name,
    r.age,
    r.gender,
    c.country_name,
    r.nationality,
    i.topic_name AS interest_topic,
    r.email,
    r.phone,
    r.contact_email,
    r.contact_phone,
    r.observations,
    r.created_at
FROM registrations r
INNER JOIN countries c ON r.country_id = c.id
INNER JOIN interest_topics i ON r.interest_topic_id = i.id;


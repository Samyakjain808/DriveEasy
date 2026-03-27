-- ============================================================
--  Car Rental Agency — Full Database Schema
--  Compatible: MySQL 5.7+ / MariaDB 10.3+
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- ─────────────────────────────────────────────
--  Create & Select Database
-- ─────────────────────────────────────────────
CREATE DATABASE IF NOT EXISTS `car_rental`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `car_rental`;

-- ─────────────────────────────────────────────
--  Table: users
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `users` (
    `id`         INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(120)     NOT NULL,
    `email`      VARCHAR(180)     NOT NULL,
    `password`   VARCHAR(255)     NOT NULL,  -- bcrypt hash
    `role`       ENUM('customer','agency') NOT NULL DEFAULT 'customer',
    `created_at` TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
--  Table: cars
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `cars` (
    `id`               INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `agency_id`        INT UNSIGNED     NOT NULL,
    `model`            VARCHAR(150)     NOT NULL,
    `vehicle_number`   VARCHAR(30)      NOT NULL,
    `seating_capacity` TINYINT UNSIGNED NOT NULL CHECK (`seating_capacity` BETWEEN 1 AND 20),
    `rent_per_day`     DECIMAL(10,2)    NOT NULL CHECK (`rent_per_day` > 0),
    `created_at`       TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`       TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_cars_vehicle_number` (`vehicle_number`),
    CONSTRAINT `fk_cars_agency`
        FOREIGN KEY (`agency_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
--  Table: bookings
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `bookings` (
    `id`           INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `user_id`      INT UNSIGNED     NOT NULL,
    `car_id`       INT UNSIGNED     NOT NULL,
    `start_date`   DATE             NOT NULL,
    `days`         TINYINT UNSIGNED NOT NULL CHECK (`days` > 0),
    `total_amount` DECIMAL(10,2)    NOT NULL CHECK (`total_amount` > 0),
    `status`       ENUM('confirmed','cancelled') NOT NULL DEFAULT 'confirmed',
    `created_at`   TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_bookings_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_bookings_car`
        FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    -- Overlap prevention index (used by overlap check query)
    INDEX `idx_bookings_car_dates` (`car_id`, `start_date`, `days`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
--  Demo Seed Data (optional — DELETE if unused)
-- ─────────────────────────────────────────────
-- Password for all demo accounts is: Password@123
-- Hash generated with PHP: password_hash('Password@123', PASSWORD_BCRYPT)

INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Demo Agency',    'agency@demo.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agency'),
('Demo Customer',  'customer@demo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer');

INSERT INTO `cars` (`agency_id`, `model`, `vehicle_number`, `seating_capacity`, `rent_per_day`) VALUES
(1, 'Toyota Camry 2023',  'MH-12-AB-1234', 5, 2500.00),
(1, 'Honda City 2022',    'MH-14-CD-5678', 5, 1800.00),
(1, 'Maruti Swift 2023',  'MH-01-EF-9012', 5, 1200.00),
(1, 'Mahindra Thar 2023', 'MH-02-GH-3456', 5, 3500.00),
(1, 'Hyundai Creta 2022', 'MH-04-IJ-7890', 5, 2200.00);

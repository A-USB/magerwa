-- =====================================================
-- MAGERWA Vehicle Tracking Management System
-- Run this file in phpMyAdmin BEFORE starting the app
-- =====================================================

CREATE DATABASE IF NOT EXISTS magerwa_vts
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE magerwa_vts;

-- -------------------------
-- Admins
-- -------------------------
CREATE TABLE IF NOT EXISTS admins (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    names       VARCHAR(255)  NOT NULL,
    email       VARCHAR(255)  NOT NULL UNIQUE,
    phone       VARCHAR(20)   NOT NULL,
    national_id VARCHAR(50)   NOT NULL UNIQUE,
    password    VARCHAR(255)  NOT NULL COMMENT 'bcrypt hash',
    created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------
-- Clients
-- -------------------------
CREATE TABLE IF NOT EXISTS clients (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    names       VARCHAR(255)  NOT NULL,
    national_id VARCHAR(50)   NOT NULL UNIQUE,
    telephone   VARCHAR(20)   NOT NULL,
    address     TEXT          NOT NULL,
    created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------
-- Vehicles
-- -------------------------
CREATE TABLE IF NOT EXISTS vehicles (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    chassis_number      VARCHAR(100)   NOT NULL UNIQUE,
    manufacture_company VARCHAR(255)   NOT NULL,
    manufacture_year    YEAR           NOT NULL,
    price               DECIMAL(15,2)  NOT NULL,
    model_name          VARCHAR(255)   NOT NULL,
    created_at          TIMESTAMP      DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------
-- Vehicle Registrations (linkage)
-- -------------------------
CREATE TABLE IF NOT EXISTS vehicle_registrations (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_id   INT         NOT NULL,
    client_id    INT         NOT NULL,
    plate_number VARCHAR(20) NOT NULL UNIQUE,
    linked_at    TIMESTAMP   DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_vehicle FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE,
    CONSTRAINT fk_client  FOREIGN KEY (client_id)  REFERENCES clients(id)  ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------
-- Default Admin Account
-- Email:    admin@magerwa.rw
-- Password: Admin@1234
-- -------------------------
INSERT IGNORE INTO admins (names, email, phone, national_id, password)
VALUES (
    'MAGERWA Admin',
    'admin@magerwa.rw',
    '+250788000000',
    '1199880012345678',
    '$2y$12$wfxW6rvgm1d2QbXfSjloReT1RXSTju7gZ3N34wAzvHF4r2HGQVsOe'
);

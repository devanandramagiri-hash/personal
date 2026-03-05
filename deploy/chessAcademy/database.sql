-- Chess Academy Database Schema
-- Version: 1.0
-- Created: 2026

CREATE DATABASE IF NOT EXISTS daawmbyl_chess CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE daawmbyl_chess;

-- =============================================
-- TABLE: roles
-- =============================================
CREATE TABLE roles (
    id TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO roles (id, name) VALUES (1, 'admin'), (2, 'user');

-- =============================================
-- TABLE: users
-- =============================================
CREATE TABLE users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    role_id TINYINT UNSIGNED NOT NULL DEFAULT 2,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    age TINYINT UNSIGNED NOT NULL,
    skill_level ENUM('Beginner','Intermediate','Advanced') NOT NULL DEFAULT 'Beginner',
    avatar VARCHAR(255) DEFAULT NULL,
    reset_token VARCHAR(64) DEFAULT NULL,
    reset_expires DATETIME DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_email (email),
    KEY idx_role (role_id),
    CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin account (password: Admin@123)
INSERT INTO users (role_id, name, email, phone, password, age, skill_level) VALUES
(1, 'Admin', 'admin@chessacademy.com', '9999999999',
 '$2y$12$8EmjY5YIVol4pv6ttOBdduF3fdXHRBJ5xUnbr/6.MOja0XP.LjKCy', 30, 'Advanced');

-- =============================================
-- TABLE: tournaments
-- =============================================
CREATE TABLE tournaments (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    entry_fee DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    max_participants SMALLINT UNSIGNED NOT NULL DEFAULT 100,
    tournament_type ENUM('Online','Offline') NOT NULL DEFAULT 'Online',
    upi_id VARCHAR(100) NOT NULL DEFAULT 'chessacademy@upi',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_by INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_active (is_active),
    KEY idx_start_date (start_date),
    CONSTRAINT fk_tournaments_admin FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- TABLE: discount_codes
-- =============================================
CREATE TABLE discount_codes (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    code VARCHAR(50) NOT NULL UNIQUE,
    discount_type ENUM('Flat','Percentage') NOT NULL DEFAULT 'Flat',
    value DECIMAL(10,2) NOT NULL,
    expiry_date DATE NOT NULL,
    max_usage INT UNSIGNED NOT NULL DEFAULT 100,
    used_count INT UNSIGNED NOT NULL DEFAULT 0,
    tournament_id INT UNSIGNED DEFAULT NULL COMMENT 'NULL means applicable to all',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_by INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_code (code),
    KEY idx_tournament (tournament_id),
    CONSTRAINT fk_discount_tournament FOREIGN KEY (tournament_id) REFERENCES tournaments(id) ON DELETE SET NULL,
    CONSTRAINT fk_discount_admin FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- TABLE: registrations
-- =============================================
CREATE TABLE registrations (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    tournament_id INT UNSIGNED NOT NULL,
    discount_code_id INT UNSIGNED DEFAULT NULL,
    original_fee DECIMAL(10,2) NOT NULL,
    discount_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    final_fee DECIMAL(10,2) NOT NULL,
    status ENUM('Pending','Confirmed','Cancelled') NOT NULL DEFAULT 'Pending',
    registered_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uk_user_tournament (user_id, tournament_id),
    KEY idx_user (user_id),
    KEY idx_tournament (tournament_id),
    CONSTRAINT fk_reg_user FOREIGN KEY (user_id) REFERENCES users(id),
    CONSTRAINT fk_reg_tournament FOREIGN KEY (tournament_id) REFERENCES tournaments(id),
    CONSTRAINT fk_reg_discount FOREIGN KEY (discount_code_id) REFERENCES discount_codes(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- TABLE: payments
-- =============================================
CREATE TABLE payments (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    registration_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    tournament_id INT UNSIGNED NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    upi_ref VARCHAR(100) DEFAULT NULL,
    screenshot_path VARCHAR(255) DEFAULT NULL,
    status ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
    admin_note TEXT DEFAULT NULL,
    reviewed_by INT UNSIGNED DEFAULT NULL,
    reviewed_at DATETIME DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_registration (registration_id),
    KEY idx_user (user_id),
    KEY idx_status (status),
    CONSTRAINT fk_payment_registration FOREIGN KEY (registration_id) REFERENCES registrations(id),
    CONSTRAINT fk_payment_user FOREIGN KEY (user_id) REFERENCES users(id),
    CONSTRAINT fk_payment_tournament FOREIGN KEY (tournament_id) REFERENCES tournaments(id),
    CONSTRAINT fk_payment_reviewer FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- TABLE: discount_usage
-- =============================================
CREATE TABLE discount_usage (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    discount_code_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    registration_id INT UNSIGNED NOT NULL,
    used_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uk_discount_registration (discount_code_id, registration_id),
    CONSTRAINT fk_du_discount FOREIGN KEY (discount_code_id) REFERENCES discount_codes(id),
    CONSTRAINT fk_du_user FOREIGN KEY (user_id) REFERENCES users(id),
    CONSTRAINT fk_du_registration FOREIGN KEY (registration_id) REFERENCES registrations(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- TABLE: admin_logs
-- =============================================
CREATE TABLE admin_logs (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    admin_id INT UNSIGNED NOT NULL,
    action VARCHAR(255) NOT NULL,
    entity_type VARCHAR(50) DEFAULT NULL,
    entity_id INT UNSIGNED DEFAULT NULL,
    details TEXT DEFAULT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_admin (admin_id),
    KEY idx_created (created_at),
    CONSTRAINT fk_log_admin FOREIGN KEY (admin_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

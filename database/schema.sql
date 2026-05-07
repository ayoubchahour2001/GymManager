-- ============================================================
-- GYM MANAGER — Schema SQL completo
-- Compatible con MySQL 8.0+ / MariaDB 10.5+
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS payments, reservations, classes, trainers, users, roles;
SET FOREIGN_KEY_CHECKS = 1;

-- ─────────────────────────────────────────
-- TABLA: roles
-- ─────────────────────────────────────────
CREATE TABLE roles (
    role_id    TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_name  VARCHAR(20) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO roles (role_name) VALUES ('admin'), ('trainer'), ('client');

-- ─────────────────────────────────────────
-- TABLA: users
-- ─────────────────────────────────────────
CREATE TABLE users (
    user_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_id       TINYINT UNSIGNED NOT NULL DEFAULT 3,
    name          VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone         VARCHAR(20),
    avatar        VARCHAR(255),
    active        TINYINT(1) NOT NULL DEFAULT 1,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(role_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Admin por defecto (password: Admin1234!)
INSERT INTO users (role_id, name, email, password_hash) VALUES
(1, 'Administrador', 'admin@gymmanager.com',
 '$2y$12$Efs/78.Ej0msa53ThSoBW.JfnASJNBIkI9Rg3cHMNPAkg6Z1Q.A9K');

-- ─────────────────────────────────────────
-- TABLA: trainers
-- ─────────────────────────────────────────
CREATE TABLE trainers (
    trainer_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id          INT UNSIGNED NOT NULL UNIQUE,
    specialization   VARCHAR(100) NOT NULL,
    bio              TEXT,
    experience_years TINYINT UNSIGNED DEFAULT 0,
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_trainers_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─────────────────────────────────────────
-- TABLA: classes
-- ─────────────────────────────────────────
CREATE TABLE classes (
    class_id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    trainer_id       INT UNSIGNED NOT NULL,
    name             VARCHAR(100) NOT NULL,
    description      TEXT,
    capacity         TINYINT UNSIGNED NOT NULL DEFAULT 20,
    price            DECIMAL(8,2) NOT NULL DEFAULT 0.00,
    duration_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 60,
    schedule         DATETIME NOT NULL,
    location         VARCHAR(100) DEFAULT 'Sala Principal',
    active           TINYINT(1) NOT NULL DEFAULT 1,
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_classes_trainer FOREIGN KEY (trainer_id) REFERENCES trainers(trainer_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─────────────────────────────────────────
-- TABLA: reservations
-- ─────────────────────────────────────────
CREATE TABLE reservations (
    reservation_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id        INT UNSIGNED NOT NULL,
    class_id       INT UNSIGNED NOT NULL,
    status         ENUM('confirmed','cancelled','pending') NOT NULL DEFAULT 'confirmed',
    reserved_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_user_class (user_id, class_id),
    CONSTRAINT fk_res_user  FOREIGN KEY (user_id)  REFERENCES users(user_id)   ON DELETE CASCADE,
    CONSTRAINT fk_res_class FOREIGN KEY (class_id) REFERENCES classes(class_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─────────────────────────────────────────
-- TABLA: payments
-- ─────────────────────────────────────────
CREATE TABLE payments (
    payment_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id        INT UNSIGNED NOT NULL,
    amount         DECIMAL(8,2) NOT NULL,
    payment_method ENUM('card','cash','transfer') NOT NULL DEFAULT 'card',
    status         ENUM('completed','pending','failed','refunded') NOT NULL DEFAULT 'completed',
    description    VARCHAR(255),
    payment_date   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pay_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ============================================================
-- FUNCIÓN: GetAvailableSpots(class_id)
-- Retorna plazas disponibles para una clase
-- ============================================================
DELIMITER $$
CREATE FUNCTION GetAvailableSpots(p_class_id INT UNSIGNED)
RETURNS TINYINT
READS SQL DATA
DETERMINISTIC
BEGIN
    DECLARE v_capacity      TINYINT;
    DECLARE v_reservations  TINYINT;
    SELECT capacity INTO v_capacity FROM classes WHERE class_id = p_class_id;
    SELECT COUNT(*) INTO v_reservations
    FROM reservations
    WHERE class_id = p_class_id AND status = 'confirmed';
    RETURN GREATEST(0, v_capacity - v_reservations);
END$$
DELIMITER ;


-- ============================================================
-- PROCEDIMIENTO ALMACENADO: CreateReservation
-- Crea reserva validando duplicados y plazas disponibles
-- p_result: 0=OK, 1=ya reservado, 2=sin plazas, 3=clase inactiva
-- ============================================================
DELIMITER $$
CREATE PROCEDURE CreateReservation(
    IN  p_user_id  INT UNSIGNED,
    IN  p_class_id INT UNSIGNED,
    OUT p_result   TINYINT
)
BEGIN
    DECLARE v_spots    TINYINT;
    DECLARE v_active   TINYINT(1);
    DECLARE v_exists   TINYINT;

    -- Verificar clase activa
    SELECT active INTO v_active FROM classes WHERE class_id = p_class_id;
    IF v_active = 0 THEN
        SET p_result = 3;
    ELSE
        -- Verificar duplicado
        SELECT COUNT(*) INTO v_exists
        FROM reservations
        WHERE user_id = p_user_id AND class_id = p_class_id AND status != 'cancelled';

        IF v_exists > 0 THEN
            SET p_result = 1;
        ELSE
            -- Verificar plazas
            SET v_spots = GetAvailableSpots(p_class_id);
            IF v_spots <= 0 THEN
                SET p_result = 2;
            ELSE
                INSERT INTO reservations (user_id, class_id, status)
                VALUES (p_user_id, p_class_id, 'confirmed');
                SET p_result = 0;
            END IF;
        END IF;
    END IF;
END$$
DELIMITER ;


-- ============================================================
-- VISTAS para consultas con JOIN
-- ============================================================

-- Vista: clases con entrenador y plazas disponibles
CREATE OR REPLACE VIEW view_classes_detail AS
SELECT
    c.class_id,
    c.name             AS class_name,
    c.description,
    c.capacity,
    c.price,
    c.duration_minutes,
    c.schedule,
    c.location,
    c.active,
    t.trainer_id,
    u.name             AS trainer_name,
    t.specialization,
    COUNT(r.reservation_id) AS reservations_count,
    GREATEST(0, c.capacity - COUNT(r.reservation_id)) AS available_spots
FROM classes c
JOIN trainers t ON c.trainer_id = t.trainer_id
JOIN users u    ON t.user_id    = u.user_id
LEFT JOIN reservations r ON r.class_id = c.class_id AND r.status = 'confirmed'
GROUP BY c.class_id;

-- Vista: reservas con datos de usuario y clase
CREATE OR REPLACE VIEW view_reservations_detail AS
SELECT
    r.reservation_id,
    r.status,
    r.reserved_at,
    u.user_id,
    u.name    AS user_name,
    u.email   AS user_email,
    c.class_id,
    c.name    AS class_name,
    c.schedule,
    c.location,
    ut.name   AS trainer_name
FROM reservations r
JOIN users u    ON r.user_id    = u.user_id
JOIN classes c  ON r.class_id   = c.class_id
JOIN trainers t ON c.trainer_id = t.trainer_id
JOIN users ut   ON t.user_id    = ut.user_id;

CREATE DATABASE IF NOT EXISTS cards_system
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE cards_system;

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(255) NULL,
    buyer_code VARCHAR(255) NULL,
    name VARCHAR(255) NOT NULL,
    first_name VARCHAR(255) NULL,
    middle_name VARCHAR(255) NULL,
    last_name VARCHAR(255) NULL,
    email VARCHAR(254) NULL,
    mobile_number VARCHAR(25) NULL,
    customer_type ENUM('regular', 'vip', 'premium_vip') NOT NULL DEFAULT 'regular',
    membership_expires_at DATE NULL,
    role ENUM('seller', 'buyer') NOT NULL,
    store_name VARCHAR(255) NULL,
    password_hash VARCHAR(255) NOT NULL,
    seller_id BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_buyer_code (buyer_code),
    KEY idx_users_seller_role (seller_id, role),
    CONSTRAINT fk_users_seller
        FOREIGN KEY (seller_id) REFERENCES users (id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE users
    ADD COLUMN IF NOT EXISTS customer_type ENUM('regular', 'vip', 'premium_vip') NOT NULL DEFAULT 'regular' AFTER name;
ALTER TABLE users
    ADD COLUMN IF NOT EXISTS mobile_number VARCHAR(255) NULL AFTER name;
ALTER TABLE users
    ADD COLUMN IF NOT EXISTS email VARCHAR(255) NULL AFTER name;
ALTER TABLE users
    ADD COLUMN IF NOT EXISTS first_name VARCHAR(255) NULL AFTER name;
ALTER TABLE users
    ADD COLUMN IF NOT EXISTS middle_name VARCHAR(255) NULL AFTER first_name;
ALTER TABLE users
    ADD COLUMN IF NOT EXISTS last_name VARCHAR(255) NULL AFTER middle_name;
ALTER TABLE users
    ADD COLUMN IF NOT EXISTS membership_expires_at DATE NULL AFTER customer_type;

UPDATE users
SET membership_expires_at = CASE customer_type
    WHEN 'vip' THEN DATE_ADD(CURRENT_DATE, INTERVAL 2 YEAR)
    WHEN 'premium_vip' THEN DATE_ADD(CURRENT_DATE, INTERVAL 5 YEAR)
    ELSE NULL
END
WHERE role = 'buyer' AND membership_expires_at IS NULL AND customer_type IN ('vip', 'premium_vip');

CREATE TABLE IF NOT EXISTS device_cards (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    buyer_id BIGINT UNSIGNED NOT NULL,
    seller_id BIGINT UNSIGNED NOT NULL,
    device_type VARCHAR(40) NOT NULL DEFAULT 'Other',
    model VARCHAR(120) NOT NULL,
    serial_number VARCHAR(100) NOT NULL,
    purchase_date DATE NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_device_cards_serial_number (serial_number),
    KEY idx_device_cards_buyer_created (buyer_id, created_at),
    KEY idx_device_cards_seller_created (seller_id, created_at),
    CONSTRAINT fk_device_cards_buyer
        FOREIGN KEY (buyer_id) REFERENCES users (id)
        ON DELETE CASCADE,
    CONSTRAINT fk_device_cards_seller
        FOREIGN KEY (seller_id) REFERENCES users (id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS audit_logs (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    seller_id BIGINT UNSIGNED NULL,
    actor_user_id BIGINT UNSIGNED NULL,
    actor_name VARCHAR(255) NOT NULL,
    actor_role VARCHAR(20) NOT NULL,
    environment VARCHAR(100) NULL,
    action VARCHAR(60) NOT NULL,
    entity_type VARCHAR(40) NULL,
    entity_id BIGINT UNSIGNED NULL,
    summary VARCHAR(500) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_audit_logs_seller_created (seller_id, created_at, id),
    KEY idx_audit_logs_actor_created (actor_user_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DELETE FROM users
WHERE username = 'seller_demo'
   OR buyer_code = 'BUYER-1001'
   OR (buyer_code BETWEEN 'SAMPLE-2001' AND 'SAMPLE-2010');

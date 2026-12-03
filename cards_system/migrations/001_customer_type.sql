USE cards_system;

ALTER TABLE users
    ADD COLUMN IF NOT EXISTS customer_type ENUM('regular', 'vip', 'premium_vip') NOT NULL DEFAULT 'regular' AFTER name;

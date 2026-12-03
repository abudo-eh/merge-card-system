USE cards_system;

ALTER TABLE users
    ADD COLUMN IF NOT EXISTS first_name VARCHAR(120) NULL AFTER name;

ALTER TABLE users
    ADD COLUMN IF NOT EXISTS middle_name VARCHAR(120) NULL AFTER first_name;

ALTER TABLE users
    ADD COLUMN IF NOT EXISTS last_name VARCHAR(120) NULL AFTER middle_name;

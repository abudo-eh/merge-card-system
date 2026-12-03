USE cards_system;

ALTER TABLE users
    ADD COLUMN IF NOT EXISTS email VARCHAR(254) NULL AFTER name;

USE cards_system;

ALTER TABLE audit_logs
    DROP COLUMN IF EXISTS ip_address;

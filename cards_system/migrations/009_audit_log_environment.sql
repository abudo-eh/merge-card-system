USE cards_system;

ALTER TABLE audit_logs
    ADD COLUMN IF NOT EXISTS environment VARCHAR(100) NULL AFTER actor_role;

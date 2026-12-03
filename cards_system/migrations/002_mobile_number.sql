USE cards_system;

ALTER TABLE users
    ADD COLUMN IF NOT EXISTS mobile_number VARCHAR(25) NULL AFTER name;

UPDATE users
SET mobile_number = '+639171000101'
WHERE buyer_code = 'BUYER-1001' AND mobile_number IS NULL;

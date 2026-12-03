USE cards_system;

ALTER TABLE users
    ADD COLUMN IF NOT EXISTS membership_expires_at DATE NULL AFTER customer_type;

UPDATE users
SET membership_expires_at = CASE customer_type
    WHEN 'vip' THEN DATE_ADD(CURRENT_DATE, INTERVAL 2 YEAR)
    WHEN 'premium_vip' THEN DATE_ADD(CURRENT_DATE, INTERVAL 5 YEAR)
    ELSE NULL
END
WHERE role = 'buyer' AND membership_expires_at IS NULL AND customer_type IN ('vip', 'premium_vip');

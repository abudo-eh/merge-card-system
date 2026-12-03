USE cards_system;

ALTER TABLE device_cards
    ADD COLUMN IF NOT EXISTS device_type VARCHAR(40) NOT NULL DEFAULT 'Other' AFTER seller_id;

UPDATE device_cards
SET device_type = CASE
    WHEN LOWER(model) LIKE '%smartphone%' OR LOWER(model) LIKE '%phone%' THEN 'Smartphone'
    WHEN LOWER(model) LIKE '%laptop%' THEN 'Laptop'
    WHEN LOWER(model) LIKE '%tablet%' OR LOWER(model) LIKE '% tab %' THEN 'Tablet'
    WHEN LOWER(model) LIKE '%watch%' THEN 'Smartwatch'
    WHEN LOWER(model) LIKE '%bud%' OR LOWER(model) LIKE '%headphone%' OR LOWER(model) LIKE '%earphone%' THEN 'Audio device'
    WHEN LOWER(model) LIKE '%desktop%' THEN 'Desktop'
    WHEN LOWER(model) LIKE '%camera%' THEN 'Camera'
    WHEN LOWER(model) LIKE '%console%' THEN 'Gaming console'
    ELSE 'Other'
END
WHERE device_type = 'Other';

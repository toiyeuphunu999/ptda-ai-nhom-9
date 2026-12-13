-- Repair customer tiers for existing installations.
-- Run once after migrations 002-017, after backing up the database.

INSERT INTO customer_tiers
    (code, name, min_spending, discount_percent, description)
VALUES
    ('regular', 'Khách hàng thường', 0, 0, 'Khách hàng mới hoặc chưa đạt điều kiện VIP'),
    ('vip', 'Khách hàng VIP', 2000000, 5, 'Khách hàng có tổng chi tiêu từ 2.000.000 đồng')
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    min_spending = VALUES(min_spending),
    discount_percent = VALUES(discount_percent),
    description = VALUES(description);

UPDATE users AS users_table
INNER JOIN (
    SELECT id
    FROM customer_tiers
    WHERE code = 'regular'
    LIMIT 1
) AS regular_tier ON 1 = 1
LEFT JOIN customer_tiers AS current_tier
    ON current_tier.id = users_table.customer_tier_id
SET users_table.customer_tier_id = regular_tier.id
WHERE users_table.role = 'customer'
  AND current_tier.id IS NULL;

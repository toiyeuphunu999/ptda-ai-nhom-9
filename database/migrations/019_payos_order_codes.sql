-- Store a unique numeric order code for each PayOS payment link.
-- Run once after migration 018 and back up the database first.

ALTER TABLE payments
    ADD COLUMN payos_order_code BIGINT UNSIGNED NULL AFTER order_id,
    ADD UNIQUE KEY uq_payments_payos_order_code (payos_order_code);

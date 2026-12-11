-- Report 1:
SET @product_id = 1;
SELECT
 p.product_id,
 p.product_name,
 ph.action,
 ph.action_date,
 ph.old_price,
 ph.new_price
FROM Product p
JOIN PurchaseHistory ph
 ON p.product_id = ph.product_id
WHERE p.product_id = @product_id
 AND ph.old_price IS NOT NULL
 AND ph.new_price IS NOT NULL
 AND ph.old_price <> ph.new_price
ORDER BY ph.action_date, ph.history_id;
-- Set date range
SET @start_date = '2026-09-01';
SET @end_date = '2026-10-31';
-- Report 2:
WITH price_at_start AS (
 SELECT
 p.product_id,
 p.product_name,
 (
 SELECT ph.new_price
 FROM PurchaseHistory ph
 WHERE ph.product_id = p.product_id
 AND ph.action_date <= @start_date
 AND ph.new_price IS NOT NULL
 ORDER BY ph.action_date DESC, ph.history_id DESC
 LIMIT 1
 ) AS start_price
 FROM Product p
),
period_prices AS (
 SELECT product_id, start_price AS price
 FROM price_at_start
 WHERE start_price IS NOT NULL
 UNION ALL
 SELECT
 ph.product_id,
 ph.new_price AS price
 FROM PurchaseHistory ph
 WHERE ph.action_date >= @start_date
 AND ph.action_date < DATE_ADD(@end_date, INTERVAL 1 DAY)
 AND ph.new_price IS NOT NULL
)
SELECT
 p.product_id,
 p.product_name,
 MIN(pp.price) AS lowest_price,
 MAX(pp.price) AS highest_price
FROM Product p
LEFT JOIN period_prices pp
 ON p.product_id = pp.product_id
GROUP BY p.product_id, p.product_name
ORDER BY p.product_id;
-- Report 3:
SELECT
 p.product_id,
 p.product_name,
 COALESCE(
 SUM(
 CASE
 WHEN o.order_id IS NOT NULL THEN oi.quantity
 ELSE 0
 END
 ), 0
 ) AS quantity_sold
FROM Product p
LEFT JOIN OrderItem oi
 ON p.product_id = oi.product_id
LEFT JOIN Orders o
 ON oi.order_id = o.order_id
 AND o.order_status <> 'Cancelled'
 AND o.order_date >= @start_date
 AND o.order_date < DATE_ADD(@end_date, INTERVAL 1 DAY)
GROUP BY p.product_id, p.product_name
ORDER BY p.product_id;
-- Report 4:
SELECT
 product_id,
 product_name,
 in_stock,
 stock_threshold,
 (stock_threshold - in_stock) AS quantity_needed
FROM Product
WHERE in_stock < stock_threshold
ORDER BY product_id;

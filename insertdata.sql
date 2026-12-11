SET @reset_sample_data = TRUE;
DELETE FROM CartItem;
DELETE FROM OrderItem;
DELETE FROM PurchaseHistory;
DELETE FROM Orders;
DELETE FROM Product;
DELETE FROM Customer;
DELETE FROM Category;
DELETE FROM Employee;
SET @reset_sample_data = NULL;
-- EMPLOYEES
CALL create_employee(100, 'mstone',
 SHA2('temporarypassword1', 256), 'mstone@example.com');
CALL create_employee(101, 'jrivera',
 SHA2('temporarypassword2', 256), 'jrivera@example.com');
-- Employee 101 must change their temporary password
UPDATE Employee
SET must_change_password = TRUE
WHERE employee_id = 101;
UPDATE Employee
SET must_change_password = FALSE
WHERE employee_id = 100;
-- CATEGORIES
CALL insert_category('Grocery', 'Food and beverages');
CALL insert_category('Household', 'Household supplies');
CALL insert_category('Clothing', 'Clothing and accessories');
CALL insert_category('Electronics', 'Electronic devices');
-- PRODUCTS
CALL insert_product(1, 'Oranges (3 lb bag)',
 'Fresh oranges sold in a 3-pound bag',
 4.50, 15, 40, 'oranges.jpg', FALSE, 'Grocery', 100);
CALL insert_product(2, 'Apples (2 lb bag)',
 'Fresh apples sold in a 2-pound bag',
 3.50, 10, 20, 'apples.jpg', FALSE, 'Grocery', 100);
CALL insert_product(3, 'Coffee (12 oz)',
 'Ground coffee in a 12-ounce package',
 8.00, 5, 15, 'coffee.jpg', FALSE, 'Grocery', 100);
CALL insert_product(4, 'Cooking Pot',
 'Durable cooking pot for everyday kitchen use',
 75.00, 5, 20, 'cooking_pot.jpg', FALSE, 'Household', 100);
CALL insert_product(5, 'Dish Soap',
 'Liquid dish soap for cleaning dishes',
 3.00, 10, 30, 'dish_soap.jpg', FALSE, 'Household', 100);
CALL insert_product(6, 'Ceramic Mug',
 'Ceramic mug for hot and cold beverages',
 12.00, 6, 18, 'ceramic_mug.jpg', FALSE, 'Household', 100);
CALL insert_product(7, 'Winter Hat',
 'Warm knitted hat for cold weather',
 18.00, 5, 15, 'winter_hat.jpg', FALSE, 'Clothing', 100);
CALL insert_product(8, 'T-Shirt',
 'Casual short-sleeved cotton T-shirt',
 15.00, 8, 25, 't_shirt.jpg', FALSE, 'Clothing', 100);
CALL insert_product(9, 'Bluetooth Speaker',
 'Portable wireless Bluetooth speaker',
 40.00, 4, 12, 'bluetooth_speaker.jpg', FALSE, 'Electronics', 100);
CALL insert_product(10, 'Old MP3 Player',
 'Discontinued portable music player',
 30.00, 3, 5, 'mp3_player.jpg', FALSE, 'Electronics', 100);
-- INITIAL PRODUCT HISTORY DATES
UPDATE PurchaseHistory
SET action_date = '2026-09-01 00:00:00'
WHERE action = 'INSERT';
-- PRICE HISTORY (11-15)
INSERT INTO PurchaseHistory VALUES
(11, 1, 'UPDATE', '2026-09-20 00:00:00',
 4.50, 5.00, 30, 30, 'Employee', 100, NULL),
(12, 1, 'UPDATE', '2026-10-01 00:00:00',
 5.00, 5.50, 20, 20, 'Employee', 100, NULL),
(13, 4, 'UPDATE', '2026-09-25 00:00:00',
 75.00, 80.00, 19, 19, 'Employee', 100, NULL),
(14, 2, 'UPDATE', '2026-10-05 00:00:00',
 3.50, 4.00, 13, 13, 'Employee', 100, NULL),
(15, 9, 'UPDATE', '2026-10-10 00:00:00',
 40.00, 45.00, 11, 11, 'Employee', 100, NULL);
-- CUSTOMERS
INSERT INTO Customer VALUES
(300, 'bear', SHA2('bearpassword', 256),
'Alex', 'Bear', 'bear@example.com', '10 Oak St');
INSERT INTO Customer VALUES
(301, 'fox', SHA2('foxpassword', 256),
'Taylor', 'Fox', 'fox@example.com', '101 Main St');
INSERT INTO Customer VALUES
(302, 'owl', SHA2('owlpassword', 256),
'Casey', 'Owl', 'owl@example.com', '202 Pine St');
-- CARTS
INSERT INTO CartItem VALUES (300, 7, 1);
INSERT INTO CartItem VALUES (300, 4, 1);
INSERT INTO CartItem VALUES (300, 1, 3);
INSERT INTO CartItem VALUES (301, 5, 2);
INSERT INTO CartItem VALUES (301, 6, 1);
-- ORDERS
INSERT INTO Orders VALUES
(1, 'Delivered', '2026-09-15 09:00:00', 300, 138.00),
(2, 'Shipped', '2026-09-18 10:00:00', 301, 16.50),
(3, 'Delivered', '2026-09-22 11:00:00', 300, 58.00),
(4, 'Processing', '2026-09-26 12:00:00', 302, 83.00),
(5, 'Delivered', '2026-09-29 13:00:00', 300, 32.00),
(6, 'Shipped', '2026-10-02 14:00:00', 301, 66.00),
(7, 'Processing', '2026-10-05 15:00:00', 302, 29.00),
(8, 'Delivered', '2026-10-08 16:00:00', 300, 78.50),
(9, 'Shipped', '2026-10-12 17:00:00', 301, 95.00),
(10, 'Cancelled', '2026-10-15 18:00:00', 302, 15.00);
-- ORDER ITEMS
INSERT INTO OrderItem VALUES
(1, 1, 10, 4.50),
(1, 4, 1, 75.00),
(1, 7, 1, 18.00),
(2, 2, 3, 3.50),
(2, 5, 2, 3.00),
(3, 1, 10, 5.00),
(3, 3, 1, 8.00),
(4, 4, 1, 80.00),
(4, 5, 1, 3.00),
(5, 2, 4, 3.50),
(5, 7, 1, 18.00),
(6, 7, 2, 18.00),
(6, 8, 2, 15.00),
(7, 2, 5, 4.00),
(7, 5, 3, 3.00),
(8, 1, 7, 5.50),
(8, 9, 1, 40.00),
(9, 4, 1, 80.00),
(9, 8, 1, 15.00),
(10, 1, 2, 5.50),
(10, 2, 1, 4.00);
-- ORDER STOCK HISTORY (16-36)
INSERT INTO PurchaseHistory VALUES
(16, 1, 'PURCHASE', '2026-09-15 09:00:00',
 4.50, 4.50, 40, 30, 'Customer', 300, 1),
(17, 4, 'PURCHASE', '2026-09-15 09:00:00',
 75.00, 75.00, 20, 19, 'Customer', 300, 1),
(18, 7, 'PURCHASE', '2026-09-15 09:00:00',
 18.00, 18.00, 15, 14, 'Customer', 300, 1),
(19, 2, 'PURCHASE', '2026-09-18 10:00:00',
 3.50, 3.50, 20, 17, 'Customer', 301, 2),
(20, 5, 'PURCHASE', '2026-09-18 10:00:00',
 3.00, 3.00, 30, 28, 'Customer', 301, 2),
(21, 1, 'PURCHASE', '2026-09-22 11:00:00',
 5.00, 5.00, 30, 20, 'Customer', 300, 3),
(22, 3, 'PURCHASE', '2026-09-22 11:00:00',
 8.00, 8.00, 15, 14, 'Customer', 300, 3),
(23, 4, 'PURCHASE', '2026-09-26 12:00:00',
 80.00, 80.00, 19, 18, 'Customer', 302, 4),
(24, 5, 'PURCHASE', '2026-09-26 12:00:00',
 3.00, 3.00, 28, 27, 'Customer', 302, 4),
(25, 2, 'PURCHASE', '2026-09-29 13:00:00',
 3.50, 3.50, 17, 13, 'Customer', 300, 5),
(26, 7, 'PURCHASE', '2026-09-29 13:00:00',
 18.00, 18.00, 14, 13, 'Customer', 300, 5),
(27, 7, 'PURCHASE', '2026-10-02 14:00:00',
 18.00, 18.00, 13, 11, 'Customer', 301, 6),
(28, 8, 'PURCHASE', '2026-10-02 14:00:00',
 15.00, 15.00, 25, 23, 'Customer', 301, 6),
(29, 2, 'PURCHASE', '2026-10-05 15:00:00',
 4.00, 4.00, 13, 8, 'Customer', 302, 7),
(30, 5, 'PURCHASE', '2026-10-05 15:00:00',
 3.00, 3.00, 27, 24, 'Customer', 302, 7),
(31, 1, 'PURCHASE', '2026-10-08 16:00:00',
 5.50, 5.50, 20, 13, 'Customer', 300, 8),
(32, 9, 'PURCHASE', '2026-10-08 16:00:00',
 40.00, 40.00, 12, 11, 'Customer', 300, 8),
(33, 4, 'PURCHASE', '2026-10-12 17:00:00',
 80.00, 80.00, 18, 17, 'Customer', 301, 9),
(34, 8, 'PURCHASE', '2026-10-12 17:00:00',
 15.00, 15.00, 23, 22, 'Customer', 301, 9),
(35, 1, 'PURCHASE', '2026-10-15 18:00:00',
 5.50, 5.50, 13, 11, 'Customer', 302, 10),
(36, 2, 'PURCHASE', '2026-10-15 18:00:00',
 4.00, 4.00, 8, 7, 'Customer', 302, 10);
-- RESTOCK HISTORY (37)
INSERT INTO PurchaseHistory VALUES
(37, 5, 'RESTOCK', '2026-10-06 10:00:00',
 3.00, 3.00, 24, 34, 'Employee', 100, NULL);
-- CANCELED ORDER RETURNS (38-39)
INSERT INTO PurchaseHistory VALUES
(38, 1, 'RETURN', '2026-10-16 10:00:00',
 5.50, 5.50, 11, 13, 'Customer', 302, 10),
(39, 2, 'RETURN', '2026-10-16 10:00:00',
 4.00, 4.00, 7, 8, 'Customer', 302, 10);
-- DISCONTINUATION HISTORY (40)
INSERT INTO PurchaseHistory VALUES
(40, 10, 'UPDATE', '2026-10-20 10:00:00',
 30.00, 30.00, 5, 5, 'Employee', 100, NULL);
-- FINAL PRODUCT INVENTORY AND PRICES
SET @sample_history_loading = TRUE;
UPDATE Product SET price = 5.50, in_stock = 13
WHERE product_id = 1;
UPDATE Product SET price = 4.00, in_stock = 8
WHERE product_id = 2;
UPDATE Product SET price = 8.00, in_stock = 14
WHERE product_id = 3;
UPDATE Product SET price = 80.00, in_stock = 17
WHERE product_id = 4;
UPDATE Product SET price = 3.00, in_stock = 34
WHERE product_id = 5;
UPDATE Product SET price = 12.00, in_stock = 18
WHERE product_id = 6;
UPDATE Product SET price = 18.00, in_stock = 11
WHERE product_id = 7;
UPDATE Product SET price = 15.00, in_stock = 22
WHERE product_id = 8;
UPDATE Product SET price = 45.00, in_stock = 11
WHERE product_id = 9;
UPDATE Product
SET price = 30.00, in_stock = 5, discontinued = TRUE
WHERE product_id = 10;
SET @sample_history_loading = NULL;
SELECT * FROM Employee;
SELECT * FROM Customer;
SELECT * FROM Category;
SELECT * FROM Product;
SELECT * FROM Orders;
SELECT * FROM OrderItem;
SELECT * FROM CartItem;
SELECT * FROM PurchaseHistory;
SELECT
 product_id,
 product_name,
 price,
 in_stock,
 stock_threshold,
 discontinued
FROM Product
ORDER BY product_id;
SELECT
 o.order_id,
 o.order_date,
 o.order_status,
 o.customer_id,
 o.total,
 SUM(oi.quantity * oi.ordered_price) AS calculated_total
FROM Orders o
JOIN OrderItem oi ON o.order_id = oi.order_id
GROUP BY
 o.order_id,
 o.order_date,
 o.order_status,
 o.customer_id,
 o.total
ORDER BY o.order_id;
SELECT * FROM OrderItem ORDER BY order_id, product_id;
SELECT * FROM CartItem ORDER BY customer_id, product_id;
SELECT * FROM CartItem ORDER BY customer_id, product_id;
SELECT * FROM Employee ORDER BY employee_id;
SELECT * FROM Category ORDER BY category_name;
SELECT * FROM Customer ORDER BY customer_id;
Employee
Customer
Category
Product
Order
OrderItem
PurchaseHistory

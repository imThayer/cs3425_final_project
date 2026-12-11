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
SHOW TRIGGERS;
CALL create_employee(
 100,
 'mstone',
 '1b8e471b18314d31fa4bcc03fc99c62f9cf9126ae045e29cc8894fee73741453',
 'mstone@example.com'
);
CALL insert_category(
 'Grocery',
 'Food and grocery products'
);
SELECT * FROM Employee;
SELECT * FROM Category;
CALL insert_product(
 11,
 'Bananas',
 'Fresh bananas',
 2.50,
 5,
 20,
 NULL,
 FALSE,
 'Grocery',
 100
);
SELECT * FROM Product
WHERE product_id = 11;
SELECT * FROM PurchaseHistory
WHERE product_id = 11;
CALL log_product_update(
 11,
 2.50,
 3.00,
 20,
 15,
 100
);
SELECT * FROM PurchaseHistory
WHERE product_id = 11;
UPDATE Product
SET product_id = 12
WHERE product_id = 11;
SHOW TRIGGERS;
DELETE FROM Product
WHERE product_id = 11;
INSERT INTO Customer (
 customer_id,
 username,
 password,
 first_name,
 last_name,
 customer_email,
 address
)
VALUES (
 300,
 'testuser',
 SHA2('testpassword', 256),
 'Test',
 'User',
 'testuser@example.com',
 '123 Test Street'
);
SELECT * FROM Product;
SELECT * FROM Customer;
SELECT * FROM CartItem;
CALL checkout(302);
INSERT INTO CartItem (customer_id, product_id, quantity)
VALUES (300, 11, 1);
CALL checkout(300);
-- 1. Check the new order
SELECT * FROM Orders
ORDER BY order_id DESC
LIMIT 1;
-- 2. Check the order item
SELECT * FROM OrderItem
ORDER BY order_id DESC
LIMIT 1;
-- 3. Check banana stock
SELECT product_id, product_name, in_stock
FROM Product
WHERE product_id = 11;
-- 4. Check purchase history
SELECT * FROM PurchaseHistory
ORDER BY history_id DESC
LIMIT 1;
-- 5. Check that the cart was cleared
SELECT * FROM CartItem
WHERE customer_id = 300;
SHOW TRIGGERS;
UPDATE Product
SET price = 2.75
WHERE product_id = 11;
SELECT *
FROM PurchaseHistory
WHERE product_id = 11
ORDER BY history_id DESC
LIMIT 1;
UPDATE Product
SET price = 2.50
WHERE product_id = 11;
UPDATE Product
SET in_stock = 20
WHERE product_id = 11;
SELECT *
FROM PurchaseHistory
WHERE product_id = 11
ORDER BY history_id DESC
LIMIT 1;
UPDATE Product
SET in_stock = 19
WHERE product_id = 11;
UPDATE Product
SET product_id = 12
WHERE product_id = 11;
DELETE FROM Product
WHERE product_id = 11;
INSERT INTO CartItem (customer_id, product_id, quantity)
VALUES (300, 11, 1);
CALL checkout(300);
SELECT history_id, product_id, action, action_date,
 old_price, new_price, old_stock, new_stock,
 party_type, party_id, order_id
FROM PurchaseHistory
WHERE product_id = 11
ORDER BY history_id DESC
LIMIT 3;
INSERT INTO CartItem (customer_id, product_id, quantity)
VALUES (300, 11, 19);
CALL checkout(300);
-- Check banana stock
SELECT product_id, in_stock
FROM Product
WHERE product_id = 11;
-- Check that the cart item remains
SELECT * FROM CartItem
WHERE customer_id = 300;
-- Check the latest order
SELECT * FROM Orders
ORDER BY order_id DESC
LIMIT 1;
DELETE FROM CartItem
WHERE customer_id = 300 AND product_id = 11;
SELECT * FROM CartItem
WHERE customer_id = 300;
UPDATE Product
SET discontinued = TRUE
WHERE product_id = 11;
INSERT INTO CartItem (customer_id, product_id, quantity)
VALUES (300, 11, 1);
CALL checkout(300);
UPDATE Product
SET discontinued = FALSE
WHERE product_id = 11;
DELETE FROM CartItem
WHERE customer_id = 300 AND product_id = 11;
SELECT history_id, product_id, action, old_price, new_price,
 old_stock, new_stock, action_date
FROM PurchaseHistory
WHERE product_id = 11
ORDER BY history_id DESC;
SHOW TRIGGERS;
